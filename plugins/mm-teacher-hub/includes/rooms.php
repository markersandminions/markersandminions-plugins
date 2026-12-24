<?php
/**
 * The rooms of the MM Teacher Hub. Order and words live here so they are easy to change.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * tier: "free" rooms are open to every free account, "sub" rooms are for subscribers.
 */
function mmth_rooms() {
	$rooms = array(
		'library'   => array(
			'label' => 'Library',
			'sub'   => 'Every resource for your grade',
			'tier'  => 'sub',
			'title' => 'Every resource for your grade',
			'desc'  => 'Your Member Library, organized by unit and week, with downloads straight from the site.',
			'items' => array( 'All the resources for your grade', 'Change my grade', 'New units as they are added' ),
			'cta'   => 'Open the Library',
			'link'  => mmth_link( 'url_library' ),
			'demo'  => mmth_link( 'demo_library' ),
			'image' => mmth_img( 'library' ),
		),
		'copy'      => array(
			'label' => 'Copy Room',
			'sub'   => mmth_link( 'url_editing' ) ? 'Center Builder and Editing Practice' : 'Center Builder: print your centers',
			'tier'  => 'sub',
			'title' => 'Build it, print it',
			'desc'  => 'Make differentiated centers by spelling pattern and print three support levels at once.',
			'items' => array_values( array_filter( array(
				'Center Builder',
				'Comprehension organizer builder',
				mmth_link( 'url_editing' ) ? 'Editing Practice' : '',
				'Swap in your own word list',
			) ) ),
			'cta'   => 'Start building',
			'link'  => mmth_link( 'url_copy' ),
			'demo'  => mmth_link( 'demo_copy' ),
			'image' => mmth_img( 'center-builder' ),
		),
		'planning'  => array(
			'label' => 'Planning Table',
			'sub'   => mmth_link( 'url_pacing' ) ? 'Weekly Planner and Pacing Planner' : 'Weekly Planner: plan your week',
			'tier'  => 'sub',
			'title' => 'Map out your week',
			'desc'  => 'Plan the week and fit your units into the real minutes and days you have.',
			'items' => array_values( array_filter( array(
				'Weekly Planner with Plan my week',
				mmth_link( 'url_pacing' ) ? 'Pacing Planner' : '',
				'Your plans save on your own device',
			) ) ),
			'cta'   => 'Plan my week',
			'link'  => mmth_link( 'url_planning' ),
			'demo'  => mmth_link( 'demo_planning' ),
			'image' => mmth_img( 'weekly-planner' ),
		),
		'office'    => array(
			'label' => 'Front Office',
			'sub'   => 'Your account and grade',
			'tier'  => 'free',
			'title' => 'Stop by the front desk',
			'desc'  => 'Your account, your grade and your downloads all live here.',
			'items' => array( 'Your account and grade', 'Orders and downloads', 'Questions? Email Toluca anytime' ),
			'cta'   => 'Go to my account',
			'link'  => mmth_link( 'url_account' ),
			'demo'  => '',
			'image' => mmth_img( '' ),
		),
		'freebies'  => array(
			'label' => 'Freebie Table',
			'sub'   => 'Something new every month',
			'tier'  => 'free',
			'title' => 'Grab a freebie',
			'desc'  => 'A fresh pick each month. Create your account and download the current one.',
            'items' => array( 'A new freebie each month', 'Download it straight from this room' ),
			'cta'   => 'Browse the table',
			'link'  => mmth_link( 'url_freebies' ),
			'demo'  => '',
			'image' => mmth_img( 'freebie-table' ),
		),
		'fivebm'    => array(
			'label' => 'Five Days: Benchmark',
			'sub'   => 'One free resource a day',
			'tier'  => 'free',
			'title' => 'Five days of Benchmark freebies',
			'desc'  => 'One of my most popular Benchmark Advance resources lands in your inbox each day for five days, so you can try them with your own class.',
			'items' => array(),
			'days'  => mmth_five_days( 'bm' ),
			'cta'   => 'Send me Day 1',
			'link'  => mmth_link( 'url_fivebm' ),
			'demo'  => '',
			'image' => '',
		),
		'dsr'       => array(
			'label' => 'Daily Spiral Review',
			'sub'   => 'Free week, any unit',
			'tier'  => 'free',
			'title' => 'Try a free week of Daily Spiral Review',
			'desc'  => 'Pick any grade, unit and week and play it with your class. Five quick questions a day that circle back to skills you have already taught.',
			'items' => array( 'Grades 1 to 5', 'Pick any unit and any week', 'Spelling, grammar, writing, comprehension and vocabulary' ),
			'cta'   => 'Choose my free week',
			'link'  => mmth_link( 'url_dsr' ),
			'demo'  => '',
			'image' => mmth_img( 'fd-dsr' ),
		),
		'fivemath'  => array(
			'label' => 'Five Days: Math',
			'sub'   => 'One free resource a day',
			'tier'  => 'free',
			'title' => 'Five days of math freebies',
			'desc'  => 'A free math resource each day for five days, from a pre-assessment and a groups planner to a game, task cards and daily review. Grades 1 to 5.',
			'items' => array(),
			'days'  => mmth_five_days( 'math' ),
			'cta'   => 'Send me Day 1',
			'link'  => mmth_link( 'url_fivemath' ),
			'demo'  => '',
			'image' => '',
		),
		'classroom' => array(
			'label' => 'Classroom',
			'sub'   => 'Classroom Display for your board',
			'tier'  => 'sub',
			'title' => 'Put it on the board',
			'desc'  => 'Classroom Display puts your lesson on the big screen with timers and widgets.',
			'items' => array( 'Lesson display themes', 'Timers and widgets', 'Quick checks' ),
			'cta'   => 'Open Classroom Display',
			'link'  => mmth_link( 'url_classroom' ),
			'demo'  => mmth_link( 'demo_classroom' ),
			'image' => mmth_img( 'classroom-display' ),
		),
		'lounge'    => array(
			'label' => 'The Thinking Space',
			'sub'   => 'Plan whole units alongside me',
			'tier'  => 'ts',
			'title' => 'Plan real units with me',
			'desc'  => 'The Thinking Space is my planning membership for ELA teachers. We use the curriculum you already have, so your week fits the minutes you really have.',
			'items' => array( 'Watch a full unit get planned', 'Print a strategy to use tomorrow', 'See where your week runs over' ),
			'cta'   => 'Go to The Thinking Space',
			'link'  => mmth_link( 'url_lounge' ),
			'demo'  => '',
			'image' => '',
		),
	);
	return apply_filters( 'mmth_rooms', $rooms );
}

/** The five freebies in each Five Days sequence, day by day. */
function mmth_five_days( $which ) {
	$when = array( 'Arrives today', 'Arrives tomorrow', 'Arrives in two days', 'Arrives in three days', 'Arrives in four days' );
	$sets = array(
		'bm'   => array(
			array( 'Word Work Pamphlets', 'Spelling, vocabulary and grammar practice. Grades 1 to 6.' ),
			array( 'Close Reading Companions', 'A skill based organizer and an Apply It question. Grades 1 to 5.' ),
			array( 'Planned For Me', 'Unit 1 lesson plans and an anchor chart. Grades K to 5.' ),
			array( 'Teaching Slides', 'Editable, distraction free lesson slides. Grades K to 6.' ),
			array( 'Writing Booklets', 'The whole week of writing in one booklet. Grades K to 6.' ),
		),
		'math' => array(
			array( 'Math Pre-Assessment', 'Three questions that help you sort your groups. Grades 1 to 5.' ),
			array( 'Math Groups Planner', 'Plan your three groups and your week on paper.' ),
			array( 'A Partner Math Game', 'Practice on the same skill while you teach a group.' ),
			array( 'Leveled Task Cards', 'Eight cards at three levels, with an answer key.' ),
			array( 'Math Daily Spiral Review', 'Five days of warm-up questions to play on your board.' ),
		),
	);
	$out = array();
	foreach ( $sets[ $which ] as $i => $d ) {
		$out[] = array(
			'n'     => $i + 1,
			'name'  => $d[0],
			'what'  => $d[1],
			'when'  => $when[ $i ],
			'image' => mmth_img( 'fd-' . $which . '-' . ( $i + 1 ) ),
		);
	}
	return $out;
}

/** Cards for the My Tools tab. */
function mmth_tools() {
	$tools = array(
		array( 'Member Library', 'Every resource for your grade, organized by unit and week.', 'sub', 'url_library', 'demo_library', 'library' ),
		array( 'Center Builder', 'Print centers in three support levels for spelling, comprehension, writing, vocabulary and grammar.', 'sub', 'url_copy', 'demo_copy', 'center-builder' ),
		array( 'Editing Practice', 'Build editing practice your class can work through.', 'sub', 'url_editing', '', 'editing-practice' ),
		array( 'Weekly Planner', 'Drag your subjects into each day and fill the week from your library.', 'sub', 'url_planning', 'demo_planning', 'weekly-planner' ),
		array( 'Pacing Planner', 'Fit your units into the real minutes and days you have.', 'sub', 'url_pacing', '', 'pacing-planner' ),
		array( 'Classroom Display', 'Put your lesson on the big screen with widgets like a reward jar.', 'sub', 'url_classroom', 'demo_classroom', 'classroom-display' ),
		array( 'Freebie Table', 'A new freebie every month, free for every account.', 'free', 'url_freebies', '', 'freebie-table' ),
	);
	$out = array();
	foreach ( $tools as $t ) {
		$link = mmth_link( $t[3] );
		if ( ! $link ) {
			continue; // Tools without a link yet stay hidden.
		}
		$out[] = array(
			'name'  => $t[0],
			'desc'  => $t[1],
			'tier'  => $t[2],
			'link'  => $link,
			'demo'  => $t[4] ? mmth_link( $t[4] ) : '',
			'image' => mmth_img( $t[5] ),
		);
	}
	return apply_filters( 'mmth_tools', $out );
}

/**
 * Picture for a tool: a link saved in settings (img_<name>) wins, otherwise the
 * screenshot that ships with the plugin in assets/img/<name>.jpg, otherwise none.
 */
function mmth_img( $name ) {
	if ( ! $name ) {
		return '';
	}
	$custom = mmth_link( 'img_' . str_replace( '-', '_', $name ) );
	if ( $custom ) {
		return $custom;
	}
	return file_exists( MMTH_DIR . 'assets/img/' . $name . '.jpg' ) ? MMTH_URL . 'assets/img/' . $name . '.jpg?v=' . MMTH_VERSION : '';
}
