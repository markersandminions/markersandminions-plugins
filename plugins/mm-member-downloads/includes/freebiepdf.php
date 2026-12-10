<?php
/**
 * Small PDF reader and page cutter for the pick-your-week freebies.
 *
 * Reads a PDF (classic xref tables, xref streams, object streams, incremental updates),
 * gives the text on each page, and writes a new PDF that holds only chosen pages
 * (from one or more source files). Only the objects the chosen pages actually use are copied,
 * so nothing from the rest of the unit is hidden inside the cut file.
 * No outside libraries. Encrypted PDFs are refused (the caller falls back to the old freebie).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MMMD_Pdf_Error extends Exception {}

class MMMD_Pdf {
	private $d;              // whole file bytes
	private $xref = array(); // num => array( type 1: array(1, offset, gen) | type 2: array(2, stmnum, index) )
	private $cache = array();
	private $objstm = array();
	public $trailer = array();
	private $pages = null;   // list of array( 'num' => n, 'dict' => dict with inherited attrs filled )
	private $page_nums = array();
	private $pages_nodes = array();
	private $font_cache = array();

	const WS = " \t\n\r\f\0";
	const DELIM = "()<>[]{}/%";

	public static function from_file( $path ) {
		$d = @file_get_contents( $path ); // phpcs:ignore
		if ( false === $d ) {
			throw new MMMD_Pdf_Error( 'Cannot read file' );
		}
		return new self( $d );
	}

	public function __construct( $bytes ) {
		$this->d = $bytes;
		$start   = strpos( $bytes, '%PDF-' );
		if ( false === $start || $start > 1024 ) {
			throw new MMMD_Pdf_Error( 'Not a PDF' );
		}
		if ( $start > 0 ) { // junk before header: offsets are relative to %PDF
			$this->d = substr( $bytes, $start );
		}
		try {
			$this->load_xref();
		} catch ( MMMD_Pdf_Error $e ) {
			$this->rebuild_xref();
		}
		if ( empty( $this->trailer['Root'] ) ) {
			$this->rebuild_xref();
		}
		if ( isset( $this->trailer['Encrypt'] ) ) {
			throw new MMMD_Pdf_Error( 'Encrypted PDF' );
		}
	}

	/* ---------- lexer / parser ---------- */

	private function skip_ws( $s, &$p ) {
		$n = strlen( $s );
		while ( $p < $n ) {
			$c = $s[ $p ];
			if ( false !== strpos( self::WS, $c ) ) {
				$p++;
			} elseif ( '%' === $c ) {
				while ( $p < $n && "\n" !== $s[ $p ] && "\r" !== $s[ $p ] ) {
					$p++;
				}
			} else {
				break;
			}
		}
	}

	private function read_token( $s, &$p ) {
		$n = strlen( $s );
		$b = $p;
		while ( $p < $n && false === strpos( self::WS . self::DELIM, $s[ $p ] ) ) {
			$p++;
		}
		return substr( $s, $b, $p - $b );
	}

	private function read_literal( $s, &$p ) {
		$n     = strlen( $s );
		$b     = $p;
		$depth = 0;
		while ( $p < $n ) {
			$c = $s[ $p ];
			if ( '\\' === $c ) {
				$p += 2;
				continue;
			}
			if ( '(' === $c ) {
				$depth++;
			} elseif ( ')' === $c ) {
				$depth--;
				if ( 0 === $depth ) {
					$p++;
					break;
				}
			}
			$p++;
		}
		return substr( $s, $b, $p - $b );
	}

	/**
	 * Values: null | array('b',bool) | array('n','raw') | array('/','Name') | array('s','(raw)') | array('h','<raw>')
	 * | array('a',list) | array('d',map) | array('r',num,gen) | array('k','keyword')
	 */
	public function parse( $s, &$p ) {
		$this->skip_ws( $s, $p );
		$n = strlen( $s );
		if ( $p >= $n ) {
			throw new MMMD_Pdf_Error( 'Unexpected end' );
		}
		$c = $s[ $p ];
		if ( '/' === $c ) {
			$p++;
			return array( '/', $this->read_token( $s, $p ) );
		}
		if ( '(' === $c ) {
			return array( 's', $this->read_literal( $s, $p ) );
		}
		if ( '<' === $c ) {
			if ( isset( $s[ $p + 1 ] ) && '<' === $s[ $p + 1 ] ) {
				$p  += 2;
				$map = array();
				while ( true ) {
					$this->skip_ws( $s, $p );
					if ( $p >= $n ) {
						throw new MMMD_Pdf_Error( 'Unclosed dict' );
					}
					if ( '>' === $s[ $p ] ) {
						$p += 2;
						break;
					}
					$k = $this->parse( $s, $p );
					if ( '/' !== $k[0] ) {
						throw new MMMD_Pdf_Error( 'Bad dict key' );
					}
					$v = $this->parse( $s, $p );
					if ( is_array( $v ) && 'k' === $v[0] ) {
						throw new MMMD_Pdf_Error( 'Bad dict value' );
					}
					$map[ $k[1] ] = $v;
				}
				return array( 'd', $map );
			}
			$e = strpos( $s, '>', $p );
			if ( false === $e ) {
				throw new MMMD_Pdf_Error( 'Unclosed hex' );
			}
			$raw = substr( $s, $p, $e - $p + 1 );
			$p   = $e + 1;
			return array( 'h', $raw );
		}
		if ( '[' === $c ) {
			$p++;
			$list = array();
			while ( true ) {
				$this->skip_ws( $s, $p );
				if ( $p >= $n ) {
					throw new MMMD_Pdf_Error( 'Unclosed array' );
				}
				if ( ']' === $s[ $p ] ) {
					$p++;
					break;
				}
				$list[] = $this->parse( $s, $p );
			}
			return array( 'a', $list );
		}
		if ( false !== strpos( ')>]}{', $c ) ) {
			$p++;
			return array( 'k', $c );
		}
		$t = $this->read_token( $s, $p );
		if ( '' === $t ) {
			$p++;
			return array( 'k', $c );
		}
		if ( preg_match( '/^[+-]?(\d+\.?\d*|\.\d+)$/', $t ) ) {
			if ( ctype_digit( $t ) ) { // maybe "num gen R"
				$q = $p;
				$this->skip_ws( $s, $q );
				$t2 = $this->read_token( $s, $q );
				if ( '' !== $t2 && ctype_digit( $t2 ) ) {
					$this->skip_ws( $s, $q );
					if ( $q < $n && 'R' === $s[ $q ] && ( $q + 1 >= $n || false !== strpos( self::WS . self::DELIM, $s[ $q + 1 ] ) ) ) {
						$p = $q + 1;
						return array( 'r', (int) $t, (int) $t2 );
					}
				}
			}
			return array( 'n', $t );
		}
		if ( 'true' === $t || 'false' === $t ) {
			return array( 'b', 'true' === $t );
		}
		if ( 'null' === $t ) {
			return null;
		}
		return array( 'k', $t );
	}

	/* ---------- xref ---------- */

	private function load_xref() {
		$tail = substr( $this->d, -2048 );
		$pos  = strrpos( $tail, 'startxref' );
		if ( false === $pos ) {
			throw new MMMD_Pdf_Error( 'No startxref' );
		}
		$p = $pos + 9;
		$this->skip_ws( $tail, $p );
		$off  = (int) $this->read_token( $tail, $p );
		$seen = array();
		$first = true;
		while ( $off > 0 && ! isset( $seen[ $off ] ) ) {
			$seen[ $off ] = 1;
			$trailer      = $this->read_xref_section( $off );
			if ( $first ) {
				$this->trailer = $trailer;
				$first         = false;
			}
			if ( isset( $trailer['XRefStm'] ) ) {
				$this->read_xref_section( (int) $trailer['XRefStm'][1] );
			}
			$off = isset( $trailer['Prev'] ) ? (int) $trailer['Prev'][1] : 0;
		}
	}

	private function add_xref( $num, $entry ) {
		if ( ! isset( $this->xref[ $num ] ) ) {
			$this->xref[ $num ] = $entry;
		}
	}

	private function read_xref_section( $off ) {
		$s = $this->d;
		$p = $off;
		$this->skip_ws( $s, $p );
		if ( 'xref' === substr( $s, $p, 4 ) ) {
			$p += 4;
			while ( true ) {
				$this->skip_ws( $s, $p );
				if ( 'trailer' === substr( $s, $p, 7 ) ) {
					$p += 7;
					$t  = $this->parse( $s, $p );
					return $t[1];
				}
				$start = (int) $this->read_token( $s, $p );
				$this->skip_ws( $s, $p );
				$count = (int) $this->read_token( $s, $p );
				for ( $i = 0; $i < $count; $i++ ) {
					$this->skip_ws( $s, $p );
					$o = $this->read_token( $s, $p );
					$this->skip_ws( $s, $p );
					$g = $this->read_token( $s, $p );
					$this->skip_ws( $s, $p );
					$f = $this->read_token( $s, $p );
					if ( 'n' === $f ) {
						$this->add_xref( $start + $i, array( 1, (int) $o, (int) $g ) );
					} else {
						$this->add_xref( $start + $i, array( 0 ) );
					}
				}
				if ( $p >= strlen( $s ) ) {
					throw new MMMD_Pdf_Error( 'Bad xref table' );
				}
			}
		}
		// xref stream
		$obj = $this->read_object_at( $off );
		if ( ! is_array( $obj ) || 'st' !== $obj[0] ) {
			throw new MMMD_Pdf_Error( 'Bad xref stream' );
		}
		$dict = $obj[1];
		$data = $this->decode_stream( $obj );
		$w    = array_map( function ( $v ) {
			return (int) $v[1];
		}, $dict['W'][1] );
		$size = (int) $dict['Size'][1];
		$idx  = isset( $dict['Index'] ) ? array_map( function ( $v ) {
			return (int) $v[1];
		}, $dict['Index'][1] ) : array( 0, $size );
		$row  = $w[0] + $w[1] + $w[2];
		$q    = 0;
		for ( $k = 0; $k + 1 < count( $idx ); $k += 2 ) {
			for ( $i = 0; $i < $idx[ $k + 1 ]; $i++ ) {
				if ( $q + $row > strlen( $data ) ) {
					break 2;
				}
				$f = array();
				$x = $q;
				foreach ( $w as $wi ) {
					$v = 0;
					for ( $j = 0; $j < $wi; $j++ ) {
						$v = ( $v << 8 ) | ord( $data[ $x++ ] );
					}
					$f[] = $v;
				}
				$type = $w[0] ? $f[0] : 1;
				$num  = $idx[ $k ] + $i;
				if ( 1 === $type ) {
					$this->add_xref( $num, array( 1, $f[1], $f[2] ) );
				} elseif ( 2 === $type ) {
					$this->add_xref( $num, array( 2, $f[1], $f[2] ) );
				} else {
					$this->add_xref( $num, array( 0 ) );
				}
				$q += $row;
			}
		}
		return $dict;
	}

	/* Broken file: find every "N G obj" and the last trailer / catalog. */
	private function rebuild_xref() {
		$this->xref  = array();
		$this->cache = array();
		if ( preg_match_all( '/(?<![0-9])(\d+)\s+(\d+)\s+obj\b/', $this->d, $m, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $m[1] as $i => $hit ) {
				$this->xref[ (int) $hit[0] ] = array( 1, $m[0][ $i ][1], (int) $m[2][ $i ][0] );
			}
		}
		$trailer = array();
		if ( preg_match_all( '/trailer\s*<</', $this->d, $tm, PREG_OFFSET_CAPTURE ) ) {
			$last = end( $tm[0] );
			$p    = $last[1] + 7;
			try {
				$t       = $this->parse( $this->d, $p );
				$trailer = $t[1];
			} catch ( MMMD_Pdf_Error $e ) {
				$trailer = array();
			}
		}
		// Object streams found in the scan.
		foreach ( array_keys( $this->xref ) as $num ) {
			$o = $this->get( $num );
			if ( is_array( $o ) && 'st' === $o[0] && isset( $o[1]['Type'] ) && 'ObjStm' === $o[1]['Type'][1] ) {
				try {
					$this->load_objstm( $num );
					foreach ( $this->objstm[ $num ] as $inner => $_ ) {
						if ( ! isset( $this->xref[ $inner ] ) ) {
							$this->xref[ $inner ] = array( 2, $num, 0 );
						}
					}
				} catch ( MMMD_Pdf_Error $e ) {
					continue;
				}
			}
			if ( empty( $trailer['Root'] ) && is_array( $o ) && 'd' === $o[0] && isset( $o[1]['Type'] ) && 'Catalog' === $o[1]['Type'][1] ) {
				$trailer['Root'] = array( 'r', $num, 0 );
			}
		}
		if ( empty( $trailer['Root'] ) ) {
			foreach ( array_keys( $this->xref ) as $num ) {
				$o = $this->get( $num );
				if ( is_array( $o ) && 'd' === $o[0] && isset( $o[1]['Type'] ) && 'Catalog' === $o[1]['Type'][1] ) {
					$trailer['Root'] = array( 'r', $num, 0 );
				}
			}
		}
		if ( empty( $trailer['Root'] ) ) {
			throw new MMMD_Pdf_Error( 'No catalog' );
		}
		$this->trailer = $trailer;
	}

	/* ---------- objects ---------- */

	private function read_object_at( $off ) {
		$s = $this->d;
		$p = $off;
		$this->skip_ws( $s, $p );
		$this->read_token( $s, $p ); // num
		$this->skip_ws( $s, $p );
		$this->read_token( $s, $p ); // gen
		$this->skip_ws( $s, $p );
		if ( 'obj' !== substr( $s, $p, 3 ) ) {
			throw new MMMD_Pdf_Error( 'Bad object at ' . $off );
		}
		$p  += 3;
		$val = $this->parse( $s, $p );
		$q   = $p;
		$this->skip_ws( $s, $q );
		if ( is_array( $val ) && 'd' === $val[0] && 'stream' === substr( $s, $q, 6 ) ) {
			$q += 6;
			if ( "\r" === $s[ $q ] ) {
				$q++;
			}
			if ( "\n" === $s[ $q ] ) {
				$q++;
			}
			$len = isset( $val[1]['Length'] ) ? $val[1]['Length'] : null;
			if ( is_array( $len ) && 'r' === $len[0] ) {
				$lo  = $this->get( $len[1] );
				$len = $lo;
			}
			$l  = ( is_array( $len ) && 'n' === $len[0] ) ? (int) $len[1] : -1;
			$ok = false;
			if ( $l >= 0 && $q + $l <= strlen( $s ) ) {
				$r = $q + $l;
				$this->skip_ws( $s, $r );
				$ok = ( 'endstream' === substr( $s, $r, 9 ) );
			}
			if ( ! $ok ) {
				$e = strpos( $s, 'endstream', $q );
				if ( false === $e ) {
					throw new MMMD_Pdf_Error( 'No endstream' );
				}
				$l = $e - $q;
				if ( $l > 0 && "\n" === $s[ $q + $l - 1 ] ) {
					$l--;
				}
				if ( $l > 0 && "\r" === $s[ $q + $l - 1 ] ) {
					$l--;
				}
			}
			return array( 'st', $val[1], substr( $s, $q, $l ) );
		}
		return $val;
	}

	private function load_objstm( $num ) {
		if ( isset( $this->objstm[ $num ] ) ) {
			return;
		}
		$st = $this->get( $num );
		if ( ! is_array( $st ) || 'st' !== $st[0] ) {
			throw new MMMD_Pdf_Error( 'Bad object stream' );
		}
		$data  = $this->decode_stream( $st );
		$n     = (int) $st[1]['N'][1];
		$first = (int) $st[1]['First'][1];
		$p     = 0;
		$list  = array();
		for ( $i = 0; $i < $n; $i++ ) {
			$this->skip_ws( $data, $p );
			$o = (int) $this->read_token( $data, $p );
			$this->skip_ws( $data, $p );
			$off       = (int) $this->read_token( $data, $p );
			$list[ $o ] = $first + $off;
		}
		$this->objstm[ $num ] = $list;
		$this->cache[ 'stm' . $num ] = $data;
	}

	public function get( $num ) {
		if ( array_key_exists( $num, $this->cache ) ) {
			return $this->cache[ $num ];
		}
		$this->cache[ $num ] = null; // guards loops
		if ( ! isset( $this->xref[ $num ] ) ) {
			return null;
		}
		$e = $this->xref[ $num ];
		try {
			if ( 1 === $e[0] ) {
				$v = $this->read_object_at( $e[1] );
			} elseif ( 2 === $e[0] ) {
				$this->load_objstm( $e[1] );
				$data = $this->cache[ 'stm' . $e[1] ];
				if ( ! isset( $this->objstm[ $e[1] ][ $num ] ) ) {
					return null;
				}
				$p = $this->objstm[ $e[1] ][ $num ];
				$v = $this->parse( $data, $p );
			} else {
				$v = null;
			}
		} catch ( MMMD_Pdf_Error $ex ) {
			$v = null;
		}
		if ( is_array( $v ) && 'k' === $v[0] ) {
			$v = null;
		}
		$this->cache[ $num ] = $v;
		return $v;
	}

	public function resolve( $v, $depth = 0 ) {
		while ( is_array( $v ) && 'r' === $v[0] && $depth++ < 20 ) {
			$v = $this->get( $v[1] );
		}
		return $v;
	}

	/* ---------- streams ---------- */

	public function decode_stream( $st ) {
		$dict    = $st[1];
		$data    = $st[2];
		$filters = isset( $dict['Filter'] ) ? $this->resolve( $dict['Filter'] ) : null;
		$parms   = isset( $dict['DecodeParms'] ) ? $this->resolve( $dict['DecodeParms'] ) : null;
		if ( null === $filters ) {
			return $data;
		}
		$fl = ( '/' === $filters[0] ) ? array( $filters ) : $filters[1];
		$pl = ( null === $parms ) ? array() : ( ( 'd' === $parms[0] ) ? array( $parms ) : $parms[1] );
		foreach ( $fl as $i => $f ) {
			$f  = $this->resolve( $f );
			$pm = isset( $pl[ $i ] ) ? $this->resolve( $pl[ $i ] ) : null;
			switch ( $f[1] ) {
				case 'FlateDecode':
				case 'Fl':
					$out = @gzuncompress( $data ); // phpcs:ignore
					if ( false === $out ) {
						$out = @gzinflate( substr( $data, 2 ) ); // phpcs:ignore
					}
					if ( false === $out ) {
						throw new MMMD_Pdf_Error( 'Flate failed' );
					}
					$data = $this->unpredict( $out, $pm );
					break;
				case 'ASCIIHexDecode':
				case 'AHx':
					$h    = preg_replace( '/[^0-9A-Fa-f]/', '', strstr( $data, '>', true ) !== false ? strstr( $data, '>', true ) : $data );
					$data = pack( 'H*', strlen( $h ) % 2 ? $h . '0' : $h );
					break;
				case 'ASCII85Decode':
				case 'A85':
					$data = $this->a85( $data );
					break;
				default:
					throw new MMMD_Pdf_Error( 'Unsupported filter ' . $f[1] );
			}
		}
		return $data;
	}

	private function unpredict( $data, $pm ) {
		if ( ! is_array( $pm ) || 'd' !== $pm[0] || ! isset( $pm[1]['Predictor'] ) ) {
			return $data;
		}
		$pred = (int) $pm[1]['Predictor'][1];
		if ( $pred < 10 ) {
			return $data;
		}
		$cols   = isset( $pm[1]['Columns'] ) ? (int) $pm[1]['Columns'][1] : 1;
		$colors = isset( $pm[1]['Colors'] ) ? (int) $pm[1]['Colors'][1] : 1;
		$bpc    = isset( $pm[1]['BitsPerComponent'] ) ? (int) $pm[1]['BitsPerComponent'][1] : 8;
		$bpp    = max( 1, intdiv( $colors * $bpc, 8 ) );
		$rowlen = intdiv( $cols * $colors * $bpc + 7, 8 );
		$out    = '';
		$prev   = str_repeat( "\0", $rowlen );
		$n      = strlen( $data );
		for ( $p = 0; $p + 1 + $rowlen <= $n; $p += $rowlen + 1 ) {
			$t   = ord( $data[ $p ] );
			$row = substr( $data, $p + 1, $rowlen );
			for ( $i = 0; $i < $rowlen; $i++ ) {
				$a = $i >= $bpp ? ord( $row[ $i - $bpp ] ) : 0;
				$b = ord( $prev[ $i ] );
				$c = $i >= $bpp ? ord( $prev[ $i - $bpp ] ) : 0;
				$x = ord( $row[ $i ] );
				switch ( $t ) {
					case 1:
						$x += $a;
						break;
					case 2:
						$x += $b;
						break;
					case 3:
						$x += intdiv( $a + $b, 2 );
						break;
					case 4:
						$pp = $a + $b - $c;
						$pa = abs( $pp - $a );
						$pb = abs( $pp - $b );
						$pc = abs( $pp - $c );
						$x += ( $pa <= $pb && $pa <= $pc ) ? $a : ( $pb <= $pc ? $b : $c );
						break;
				}
				$row[ $i ] = chr( $x & 0xff );
			}
			$out .= $row;
			$prev = $row;
		}
		return $out;
	}

	private function a85( $s ) {
		$s   = preg_replace( '/\s+/', '', $s );
		$e   = strpos( $s, '~>' );
		$s   = false === $e ? $s : substr( $s, 0, $e );
		$s   = 0 === strpos( $s, '<~' ) ? substr( $s, 2 ) : $s;
		$out = '';
		$buf = array();
		$len = strlen( $s );
		for ( $i = 0; $i < $len; $i++ ) {
			if ( 'z' === $s[ $i ] && ! $buf ) {
				$out .= "\0\0\0\0";
				continue;
			}
			$buf[] = ord( $s[ $i ] ) - 33;
			if ( 5 === count( $buf ) ) {
				$v = 0;
				foreach ( $buf as $b ) {
					$v = $v * 85 + $b;
				}
				$out .= pack( 'N', $v );
				$buf  = array();
			}
		}
		if ( $buf ) {
			$k = count( $buf );
			while ( count( $buf ) < 5 ) {
				$buf[] = 84;
			}
			$v = 0;
			foreach ( $buf as $b ) {
				$v = $v * 85 + $b;
			}
			$out .= substr( pack( 'N', $v ), 0, $k - 1 );
		}
		return $out;
	}

	/* ---------- pages ---------- */

	private function load_pages() {
		if ( null !== $this->pages ) {
			return;
		}
		$this->pages = array();
		$root        = $this->resolve( $this->trailer['Root'] );
		if ( ! is_array( $root ) || 'd' !== $root[0] || ! isset( $root[1]['Pages'] ) ) {
			throw new MMMD_Pdf_Error( 'No page tree' );
		}
		$this->walk( $root[1]['Pages'], array(), 0 );
		if ( ! $this->pages ) {
			throw new MMMD_Pdf_Error( 'No pages' );
		}
	}

	private function walk( $ref, $inherit, $depth ) {
		if ( $depth > 64 || ! is_array( $ref ) || 'r' !== $ref[0] || isset( $this->pages_nodes[ $ref[1] ] ) || isset( $this->page_nums[ $ref[1] ] ) ) {
			return;
		}
		$node = $this->get( $ref[1] );
		if ( ! is_array( $node ) || 'd' !== $node[0] ) {
			return;
		}
		$d    = $node[1];
		$type = isset( $d['Type'] ) ? $d['Type'][1] : ( isset( $d['Kids'] ) ? 'Pages' : 'Page' );
		foreach ( array( 'Resources', 'MediaBox', 'CropBox', 'Rotate' ) as $k ) {
			if ( isset( $d[ $k ] ) ) {
				$inherit[ $k ] = $d[ $k ];
			}
		}
		if ( 'Pages' === $type ) {
			$this->pages_nodes[ $ref[1] ] = 1;
			$kids                         = $this->resolve( isset( $d['Kids'] ) ? $d['Kids'] : null );
			if ( is_array( $kids ) && 'a' === $kids[0] ) {
				foreach ( $kids[1] as $k ) {
					$this->walk( $k, $inherit, $depth + 1 );
				}
			}
			return;
		}
		foreach ( $inherit as $k => $v ) {
			if ( ! isset( $d[ $k ] ) ) {
				$d[ $k ] = $v;
			}
		}
		$this->page_nums[ $ref[1] ] = count( $this->pages );
		$this->pages[]              = array( 'num' => $ref[1], 'dict' => $d );
	}

	public function page_count() {
		$this->load_pages();
		return count( $this->pages );
	}

	public function page( $i ) {
		$this->load_pages();
		return isset( $this->pages[ $i ] ) ? $this->pages[ $i ] : null;
	}

	public function is_page_obj( $num ) {
		$this->load_pages();
		return isset( $this->page_nums[ $num ] ) || isset( $this->pages_nodes[ $num ] );
	}

	/* ---------- text ---------- */

	/** Plain text of one page (0-based), best effort. */
	public function page_text( $i ) {
		$pg = $this->page( $i );
		if ( ! $pg ) {
			return '';
		}
		$out = array();
		try {
			$this->content_text( $this->contents_bytes( $pg['dict'] ), $this->resolve( isset( $pg['dict']['Resources'] ) ? $pg['dict']['Resources'] : null ), $out, 0 );
		} catch ( MMMD_Pdf_Error $e ) {
			// Keep whatever we got.
			unset( $e );
		}
		$t = implode( '', $out );
		$t = preg_replace( '/[ \t\x{00A0}]+/u', ' ', $t );
		return trim( preg_replace( '/\s*\n\s*/', "\n", $t ) );
	}

	private function contents_bytes( $dict ) {
		$c = isset( $dict['Contents'] ) ? $dict['Contents'] : null;
		$parts = array();
		if ( is_array( $c ) && 'r' === $c[0] ) {
			$c = $this->resolve( $c );
		}
		if ( is_array( $c ) && 'st' === $c[0] ) {
			$parts[] = $c;
		} elseif ( is_array( $c ) && 'a' === $c[0] ) {
			foreach ( $c[1] as $x ) {
				$x = $this->resolve( $x );
				if ( is_array( $x ) && 'st' === $x[0] ) {
					$parts[] = $x;
				}
			}
		}
		$b = '';
		foreach ( $parts as $st ) {
			try {
				$b .= $this->decode_stream( $st ) . "\n";
			} catch ( MMMD_Pdf_Error $e ) {
				unset( $e );
			}
		}
		return $b;
	}

	private function font_decoder( $res, $name ) {
		if ( ! is_array( $res ) || 'd' !== $res[0] || ! isset( $res[1]['Font'] ) ) {
			return null;
		}
		$fonts = $this->resolve( $res[1]['Font'] );
		if ( ! is_array( $fonts ) || 'd' !== $fonts[0] || ! isset( $fonts[1][ $name ] ) ) {
			return null;
		}
		$fref = $fonts[1][ $name ];
		$key  = ( 'r' === $fref[0] ) ? 'r' . $fref[1] : null;
		if ( $key && isset( $this->font_cache[ $key ] ) ) {
			return $this->font_cache[ $key ];
		}
		$f   = $this->resolve( $fref );
		$dec = array( 'width' => 1, 'map' => null, 'cs' => array() );
		if ( is_array( $f ) && 'd' === $f[0] ) {
			$sub = isset( $f[1]['Subtype'] ) ? $f[1]['Subtype'][1] : '';
			if ( 'Type0' === $sub ) {
				$dec['width'] = 2;
			}
			if ( isset( $f[1]['ToUnicode'] ) ) {
				$tu = $this->resolve( $f[1]['ToUnicode'] );
				if ( is_array( $tu ) && 'st' === $tu[0] ) {
					try {
						$this->parse_cmap( $this->decode_stream( $tu ), $dec );
					} catch ( MMMD_Pdf_Error $e ) {
						unset( $e );
					}
				}
			}
		}
		if ( $key ) {
			$this->font_cache[ $key ] = $dec;
		}
		return $dec;
	}

	private static function utf16( $hex ) {
		$b = pack( 'H*', $hex );
		if ( strlen( $b ) % 2 ) {
			return chr( hexdec( $hex ) );
		}
		$s = @mb_convert_encoding( $b, 'UTF-8', 'UTF-16BE' ); // phpcs:ignore
		return false === $s ? '' : $s;
	}

	private function parse_cmap( $s, &$dec ) {
		$map = array();
		if ( preg_match_all( '/begincodespacerange(.*?)endcodespacerange/s', $s, $m ) ) {
			foreach ( $m[1] as $blk ) {
				if ( preg_match_all( '/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]+)>/', $blk, $r ) ) {
					foreach ( $r[1] as $k => $lo ) {
						$dec['cs'][] = array( strlen( $lo ) / 2, hexdec( $lo ), hexdec( $r[2][ $k ] ) );
					}
				}
			}
		}
		if ( preg_match_all( '/beginbfchar(.*?)endbfchar/s', $s, $m ) ) {
			foreach ( $m[1] as $blk ) {
				if ( preg_match_all( '/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]*)>/', $blk, $r ) ) {
					foreach ( $r[1] as $k => $src ) {
						$map[ strtolower( $src ) ] = self::utf16( $r[2][ $k ] );
					}
				}
			}
		}
		if ( preg_match_all( '/beginbfrange(.*?)endbfrange/s', $s, $m ) ) {
			foreach ( $m[1] as $blk ) {
				if ( preg_match_all( '/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]+)>\s*(<[0-9A-Fa-f]*>|\[[^\]]*\])/', $blk, $r ) ) {
					foreach ( $r[1] as $k => $lo ) {
						$w  = strlen( $lo );
						$a  = hexdec( $lo );
						$b  = hexdec( $r[2][ $k ] );
						$ds = $r[3][ $k ];
						if ( $b - $a > 5000 ) {
							continue;
						}
						if ( '[' === $ds[0] ) {
							preg_match_all( '/<([0-9A-Fa-f]*)>/', $ds, $dl );
							foreach ( $dl[1] as $j => $hx ) {
								$map[ str_pad( dechex( $a + $j ), $w, '0', STR_PAD_LEFT ) ] = self::utf16( $hx );
							}
						} else {
							$hx   = substr( $ds, 1, -1 );
							$base = hexdec( substr( $hx, -4 ) );
							$pre  = substr( $hx, 0, -4 );
							for ( $c = $a; $c <= $b; $c++ ) {
								$map[ str_pad( dechex( $c ), $w, '0', STR_PAD_LEFT ) ] = self::utf16( $pre . str_pad( dechex( $base + $c - $a ), 4, '0', STR_PAD_LEFT ) );
							}
						}
					}
				}
			}
		}
		$dec['map'] = $map;
		if ( $dec['cs'] ) {
			$lens = array_unique( array_map( function ( $c ) {
				return $c[0];
			}, $dec['cs'] ) );
			if ( 1 === count( $lens ) ) {
				$dec['width'] = (int) reset( $lens );
			} else {
				$dec['width'] = 0; // variable, use codespace ranges
			}
		}
	}

	public static function string_bytes( $v ) {
		if ( 'h' === $v[0] ) {
			$h = preg_replace( '/[^0-9A-Fa-f]/', '', $v[1] );
			return pack( 'H*', strlen( $h ) % 2 ? $h . '0' : $h );
		}
		$s   = substr( $v[1], 1, -1 );
		$out = '';
		$n   = strlen( $s );
		for ( $i = 0; $i < $n; $i++ ) {
			$c = $s[ $i ];
			if ( '\\' !== $c ) {
				$out .= $c;
				continue;
			}
			$i++;
			if ( $i >= $n ) {
				break;
			}
			$c   = $s[ $i ];
			$esc = array( 'n' => "\n", 'r' => "\r", 't' => "\t", 'b' => "\x08", 'f' => "\f" );
			if ( isset( $esc[ $c ] ) ) {
				$out .= $esc[ $c ];
			} elseif ( ctype_digit( $c ) && $c < '8' ) {
				$o = $c;
				while ( strlen( $o ) < 3 && $i + 1 < $n && ctype_digit( $s[ $i + 1 ] ) && $s[ $i + 1 ] < '8' ) {
					$o .= $s[ ++$i ];
				}
				$out .= chr( octdec( $o ) & 0xff );
			} elseif ( "\r" === $c ) {
				if ( $i + 1 < $n && "\n" === $s[ $i + 1 ] ) {
					$i++;
				}
			} elseif ( "\n" !== $c ) {
				$out .= $c;
			}
		}
		return $out;
	}

	private function decode_text( $bytes, $dec ) {
		if ( ! $dec || null === $dec['map'] ) {
			if ( $dec && 2 === $dec['width'] ) {
				return ''; // Type0 font without ToUnicode: unreadable
			}
			$t = @mb_convert_encoding( $bytes, 'UTF-8', 'Windows-1252' ); // phpcs:ignore
			return false === $t ? '' : $t;
		}
		$out = '';
		$n   = strlen( $bytes );
		$i   = 0;
		while ( $i < $n ) {
			$w = $dec['width'];
			if ( 0 === $w ) {
				$w = 1;
				for ( $l = 1; $l <= 4 && $i + $l <= $n; $l++ ) {
					$code = hexdec( bin2hex( substr( $bytes, $i, $l ) ) );
					foreach ( $dec['cs'] as $cs ) {
						if ( $cs[0] === $l && $code >= $cs[1] && $code <= $cs[2] ) {
							$w = $l;
							break 2;
						}
					}
				}
			}
			$hex = bin2hex( substr( $bytes, $i, $w ) );
			if ( isset( $dec['map'][ $hex ] ) ) {
				$out .= $dec['map'][ $hex ];
			} elseif ( 1 === $w ) {
				$out .= chr( hexdec( $hex ) ) === "\0" ? '' : mb_convert_encoding( chr( hexdec( $hex ) ), 'UTF-8', 'Windows-1252' );
			}
			$i += $w;
		}
		return $out;
	}

	private function content_text( $bytes, $res, &$out, $depth ) {
		if ( $depth > 3 || '' === $bytes ) {
			return;
		}
		$p     = 0;
		$n     = strlen( $bytes );
		$stack = array();
		$font  = null;
		$guard = 0;
		while ( $p < $n && $guard++ < 2000000 ) {
			$this->skip_ws( $bytes, $p );
			if ( $p >= $n ) {
				break;
			}
			try {
				$v = $this->parse( $bytes, $p );
			} catch ( MMMD_Pdf_Error $e ) {
				break;
			}
			if ( ! is_array( $v ) || 'k' !== $v[0] ) {
				$stack[] = $v;
				if ( count( $stack ) > 64 ) {
					array_shift( $stack );
				}
				continue;
			}
			$op = $v[1];
			if ( 'BI' === $op ) { // skip inline image
				$e = strpos( $bytes, 'EI', $p );
				$p = false === $e ? $n : $e + 2;
			} elseif ( 'Tf' === $op && count( $stack ) >= 2 ) {
				$nm   = $stack[ count( $stack ) - 2 ];
				$font = ( is_array( $nm ) && '/' === $nm[0] ) ? $this->font_decoder( $res, $nm[1] ) : null;
			} elseif ( 'Tj' === $op || "'" === $op || '"' === $op ) {
				$s = end( $stack );
				if ( is_array( $s ) && ( 's' === $s[0] || 'h' === $s[0] ) ) {
					$out[] = ( "'" === $op || '"' === $op ? "\n" : ' ' ) . $this->decode_text( self::string_bytes( $s ), $font );
				}
			} elseif ( 'TJ' === $op ) {
				$a = end( $stack );
				if ( is_array( $a ) && 'a' === $a[0] ) {
					$t = ' ';
					foreach ( $a[1] as $x ) {
						if ( is_array( $x ) && ( 's' === $x[0] || 'h' === $x[0] ) ) {
							$t .= $this->decode_text( self::string_bytes( $x ), $font );
						} elseif ( is_array( $x ) && 'n' === $x[0] && (float) $x[1] < -250 ) {
							$t .= ' ';
						}
					}
					$out[] = $t;
				}
			} elseif ( 'T*' === $op || 'ET' === $op ) {
				$out[] = "\n";
			} elseif ( ( 'Td' === $op || 'TD' === $op ) && count( $stack ) >= 2 ) {
				$ty    = $stack[ count( $stack ) - 1 ];
				$out[] = ( is_array( $ty ) && 'n' === $ty[0] && abs( (float) $ty[1] ) > 0.01 ) ? "\n" : ' ';
			} elseif ( 'Tm' === $op ) {
				$out[] = ' ';
			} elseif ( 'Do' === $op ) {
				$nm = end( $stack );
				if ( is_array( $nm ) && '/' === $nm[0] && is_array( $res ) && 'd' === $res[0] && isset( $res[1]['XObject'] ) ) {
					$xo = $this->resolve( $res[1]['XObject'] );
					if ( is_array( $xo ) && 'd' === $xo[0] && isset( $xo[1][ $nm[1] ] ) ) {
						$x = $this->resolve( $xo[1][ $nm[1] ] );
						if ( is_array( $x ) && 'st' === $x[0] && isset( $x[1]['Subtype'] ) && 'Form' === $x[1]['Subtype'][1] ) {
							$xr = isset( $x[1]['Resources'] ) ? $this->resolve( $x[1]['Resources'] ) : $res;
							try {
								$this->content_text( $this->decode_stream( $x ), $xr, $out, $depth + 1 );
							} catch ( MMMD_Pdf_Error $e ) {
								unset( $e );
							}
						}
					}
				}
			}
			$stack = array();
		}
	}

	/* ---------- writer ---------- */

	/**
	 * Write a new PDF holding only the given pages.
	 * $picks: list of array( MMMD_Pdf $src, int $page_index ). $title: optional document title.
	 * Returns the PDF bytes.
	 */
	public static function cut( $picks, $title = '' ) {
		$w = new MMMD_Pdf_Writer();
		return $w->build( $picks, $title );
	}

	/* used by the writer */
	public function raw_get( $num ) {
		return $this->get( $num );
	}
}

class MMMD_Pdf_Writer {
	private $objs = array();   // newnum => serialized body
	private $map = array();    // srcid:num => newnum
	private $queue = array();
	private $next = 1;
	private $srcs = array();
	private $keep = array();   // srcid => array( pagenum => 1 ) selected pages
	private $pages_num;

	private function sid( $src ) {
		$id = spl_object_id( $src );
		$this->srcs[ $id ] = $src;
		return $id;
	}

	private function alloc( $sid, $num ) {
		$k = $sid . ':' . $num;
		if ( ! isset( $this->map[ $k ] ) ) {
			$this->map[ $k ] = $this->next++;
			$this->queue[]   = array( $sid, $num );
		}
		return $this->map[ $k ];
	}

	public function build( $picks, $title ) {
		if ( ! $picks ) {
			throw new MMMD_Pdf_Error( 'No pages chosen' );
		}
		$this->pages_num = $this->next++;
		$catalog         = $this->next++;
		$kids            = array();
		$page_dicts      = array();
		foreach ( $picks as $pk ) {
			list( $src, $idx ) = $pk;
			$sid = $this->sid( $src );
			$pg  = $src->page( $idx );
			if ( ! $pg ) {
				throw new MMMD_Pdf_Error( 'Missing page ' . $idx );
			}
			$this->keep[ $sid ][ $pg['num'] ] = 1;
		}
		foreach ( $picks as $pk ) {
			list( $src, $idx ) = $pk;
			$sid = $this->sid( $src );
			$pg  = $src->page( $idx );
			$k   = $sid . ':' . $pg['num'];
			if ( isset( $this->map[ $k ] ) ) { // same page twice: write a fresh copy
				$num = $this->next++;
			} else {
				$num             = $this->next++;
				$this->map[ $k ] = $num;
			}
			$kids[]         = $num;
			$page_dicts[]   = array( $sid, $num, $pg['dict'] );
		}
		foreach ( $page_dicts as $pd ) {
			list( $sid, $num, $d ) = $pd;
			unset( $d['Parent'], $d['B'], $d['Thumb'], $d['PieceInfo'], $d['StructParents'], $d['Tabs'] );
			$d['Parent']      = array( 'r', $this->pages_num, 0 );
			$this->objs[ $num ] = $this->ser( array( 'd', $d ), $sid, true );
		}
		while ( $this->queue ) {
			list( $sid, $onum ) = array_shift( $this->queue );
			$num = $this->map[ $sid . ':' . $onum ];
			$v   = $this->srcs[ $sid ]->raw_get( $onum );
			if ( is_array( $v ) && 'st' === $v[0] ) {
				$d           = $v[1];
				$d['Length'] = array( 'n', (string) strlen( $v[2] ) );
				$this->objs[ $num ] = $this->ser( array( 'd', $d ), $sid ) . "\nstream\n" . $v[2] . "\nendstream";
			} else {
				$this->objs[ $num ] = $this->ser( $v, $sid );
			}
		}
		$this->objs[ $this->pages_num ] = '<< /Type /Pages /Kids [' . implode( ' ', array_map( function ( $n ) {
			return $n . ' 0 R';
		}, $kids ) ) . '] /Count ' . count( $kids ) . ' >>';
		$this->objs[ $catalog ] = '<< /Type /Catalog /Pages ' . $this->pages_num . ' 0 R >>';
		$info = 0;
		if ( '' !== $title ) {
			$info                = $this->next++;
			$this->objs[ $info ] = '<< /Title ' . self::text_string( $title ) . ' /Producer (Markers and Minions) >>';
		}
		ksort( $this->objs );
		$out  = "%PDF-1.7\n%\xE2\xE3\xCF\xD3\n";
		$offs = array();
		foreach ( $this->objs as $n => $body ) {
			$offs[ $n ] = strlen( $out );
			$out       .= $n . " 0 obj\n" . $body . "\nendobj\n";
		}
		$size = $this->next;
		$x    = strlen( $out );
		$out .= "xref\n0 " . $size . "\n0000000000 65535 f \n";
		for ( $i = 1; $i < $size; $i++ ) {
			$out .= isset( $offs[ $i ] ) ? sprintf( "%010d 00000 n \n", $offs[ $i ] ) : "0000000000 65535 f \n";
		}
		$out .= 'trailer << /Size ' . $size . ' /Root ' . $catalog . ' 0 R' . ( $info ? ' /Info ' . $info . ' 0 R' : '' ) . " >>\nstartxref\n" . $x . "\n%%EOF\n";
		return $out;
	}

	public static function text_string( $s ) {
		$b = "\xFE\xFF" . mb_convert_encoding( $s, 'UTF-16BE', 'UTF-8' );
		return '<' . strtoupper( bin2hex( $b ) ) . '>';
	}

	private function ser( $v, $sid, $top_page = false ) {
		if ( null === $v ) {
			return 'null';
		}
		switch ( $v[0] ) {
			case 'b':
				return $v[1] ? 'true' : 'false';
			case 'n':
				return $v[1];
			case '/':
				return '/' . $v[1];
			case 's':
			case 'h':
				return $v[1];
			case 'a':
				$parts = array();
				foreach ( $v[1] as $x ) {
					$parts[] = $this->ser( $x, $sid );
				}
				return '[' . implode( ' ', $parts ) . ']';
			case 'd':
				$parts = array();
				foreach ( $v[1] as $k => $x ) {
					if ( $top_page && 'Parent' === $k ) {
						$parts[] = '/Parent ' . $x[1] . ' 0 R';
						continue;
					}
					$parts[] = '/' . $k . ' ' . $this->ser( $x, $sid );
				}
				return '<< ' . implode( ' ', $parts ) . ' >>';
			case 'r':
				$src = $this->srcs[ $sid ];
				if ( $src->is_page_obj( $v[1] ) ) {
					// Only pages we keep may be pointed at; never pull in another page or the old page tree.
					if ( isset( $this->keep[ $sid ][ $v[1] ] ) && isset( $this->map[ $sid . ':' . $v[1] ] ) ) {
						return $this->map[ $sid . ':' . $v[1] ] . ' 0 R';
					}
					return 'null';
				}
				$t = $src->raw_get( $v[1] );
				if ( null === $t ) {
					return 'null';
				}
				return $this->alloc( $sid, $v[1] ) . ' 0 R';
			case 'k':
				return 'null';
		}
		return 'null';
	}
}
