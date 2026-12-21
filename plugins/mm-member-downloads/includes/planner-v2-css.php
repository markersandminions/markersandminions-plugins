<?php
/**
 * Markers and Minions Member Downloads: Weekly Planner (new version), styles.
 * Moved here from WPCode snippets on Nov 17 2026. Loaded by planner-v2.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* MM Planner v2 - styles. Only printed by MM Planner v2 - core. */
if ( ! function_exists( 'mm_pv2_css' ) ) {
function mm_pv2_css() {
return <<<'MMCSS'
#mmpv2{--t:#397E83;--td:#2E6A6E;--dk:#1F2A2B;--tx:#2B3536;--mu:#5B6B6C;--bd:#DCEAEA;--lt:#E8F4F4;--bg:#F7FBFB;--pk:#F297AE;--pkbg:#FCE8EE;--pkd:#8A3350;--yl:#FFF8E6;font-family:Outfit,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--tx);font-size:16px;line-height:1.45;max-width:1280px;margin:0 auto;padding:8px 0 40px}
#mmpv2 *{box-sizing:border-box}
#mmpv2 button{font-family:inherit;cursor:pointer;-webkit-tap-highlight-color:transparent}
#mmpv2 button:disabled{opacity:.5;cursor:not-allowed}
#mmpv2 :focus-visible{outline:3px solid var(--t);outline-offset:2px;border-radius:8px}
#mmpv2 input[type=text],#mmpv2 textarea,#mmpv2 select{font:inherit;color:var(--tx);border:1.5px solid var(--bd);border-radius:10px;padding:10px 12px;background:#fff;width:100%;min-height:44px}
#mmpv2 textarea{resize:vertical}
#mmpv2 input:focus,#mmpv2 textarea:focus,#mmpv2 select:focus{border-color:var(--t);outline:none;box-shadow:0 0 0 3px rgba(57,126,131,.18)}
#mmpv2 .pv2-sr,#mmpv2 .pv2-hp{position:absolute!important;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;padding:0;margin:-1px;border:0}
#mmpv2 .pv2-stack{display:flex;flex-direction:column;gap:22px}
#mmpv2 .pv2-wrap{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
#mmpv2 .pv2-between{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
#mmpv2 .pv2-between.top{align-items:flex-start;flex-wrap:nowrap}
#mmpv2 .pv2-h1{font-size:30px;line-height:1.15;font-weight:700;color:var(--dk);margin:0}
#mmpv2 .pv2-h1.wk{font-size:28px;margin:0 4px}
#mmpv2 .pv2-h2{font-size:20px;font-weight:700;color:var(--dk);margin:0 0 2px}
#mmpv2 .pv2-h3{font-size:20px;font-weight:700;color:var(--dk)}
#mmpv2 .pv2-sub{font-size:17px;color:var(--mu);margin:6px 0 0}
#mmpv2 .pv2-small{font-size:14px;color:var(--mu);display:block}
#mmpv2 .pv2-label{font-weight:600;color:var(--dk);font-size:16px;display:block;margin-bottom:8px}
#mmpv2 .pv2-label span{font-weight:400;color:var(--mu)}
#mmpv2 .pv2-labelrow{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:baseline}
#mmpv2 .pv2-teal{color:var(--t);font-weight:600}
#mmpv2 .pv2-teal.b{display:block;margin-top:6px}
#mmpv2 .pv2-card{background:#fff;border:1.5px solid var(--bd);border-radius:22px;padding:28px 32px;box-shadow:0 6px 24px rgba(31,42,43,.06);max-width:860px;margin:0 auto}
#mmpv2 .pv2-steps{list-style:none;display:flex;gap:8px;padding:0;margin:0 0 26px;flex-wrap:wrap}
#mmpv2 .pv2-steps li{display:flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;font-size:15px;font-weight:600;background:var(--bg);color:var(--mu);border:1.5px solid var(--bd)}
#mmpv2 .pv2-steps li.cur{background:var(--t);color:#fff;border-color:var(--t)}
#mmpv2 .pv2-steps li.done{background:var(--lt);color:var(--t);border-color:var(--lt)}
#mmpv2 .pv2-steps .n{width:22px;height:22px;border-radius:50%;background:#fff;color:var(--t);display:inline-flex;align-items:center;justify-content:center;font-size:13px}
#mmpv2 .pv2-steps li.todo .n{background:var(--bd);color:var(--mu)}
#mmpv2 .pv2-lockline{display:flex;gap:14px;align-items:center;flex-wrap:wrap;background:var(--bg);border:1.5px solid var(--bd);border-radius:14px;padding:14px 16px;color:var(--mu);font-size:15px}
#mmpv2 .pv2-lockname{display:inline-flex;gap:8px;align-items:center;font-weight:700;color:var(--dk);font-size:17px}
#mmpv2 .pv2-unit{width:52px;height:52px;border-radius:14px;border:1.5px solid var(--bd);background:#fff;font-size:18px;font-weight:700;color:var(--dk)}
#mmpv2 .pv2-unit.on,#mmpv2 .pv2-ed.on{background:var(--t);border-color:var(--t);color:#fff}
#mmpv2 .pv2-eds{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:10px}
#mmpv2 .pv2-ed{min-height:52px;border-radius:14px;border:1.5px solid var(--bd);background:#fff;font-size:16px;font-weight:600;color:var(--dk);text-align:left;padding:10px 14px}
#mmpv2 .pv2-note{background:var(--yl);border:1.5px solid #F2DFAE;border-radius:14px;padding:12px 16px;font-size:15px;margin-bottom:10px}
#mmpv2 .pv2-link{background:none;border:0;padding:4px 2px;color:var(--t);font-weight:600;font-size:15px;text-decoration:underline;text-underline-offset:3px}
#mmpv2 .pv2-link.big{font-size:16px}
#mmpv2 .pv2-link.xs{font-size:13px;padding:2px 0}
#mmpv2 .pv2-chips{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:10px}
#mmpv2 .pv2-chip{display:flex;justify-content:space-between;align-items:center;gap:8px;min-height:54px;padding:10px 16px;border:1.5px solid var(--bd);border-radius:14px;background:#fff;font-size:16px;font-weight:600;color:var(--dk);text-align:left}
#mmpv2 .pv2-chip.on{background:var(--lt);border-color:var(--t);color:var(--t)}
#mmpv2 .pv2-chipname{display:inline-flex;gap:10px;align-items:center}
#mmpv2 .pv2-dot{width:12px;height:12px;border-radius:50%;display:inline-block;flex:none}
#mmpv2 .pv2-dot.lg{width:14px;height:14px}
#mmpv2 .pv2-dash{min-height:48px;padding:10px 18px;border:2px dashed var(--t);border-radius:14px;background:#fff;color:var(--t);font-weight:700;font-size:16px}
#mmpv2 .pv2-dash.sm{min-height:38px;padding:6px 14px;font-size:14px}
#mmpv2 .pv2-soft{background:var(--bg);border:1.5px solid var(--bd);border-radius:16px;padding:16px 18px;display:flex;flex-direction:column;gap:12px}
#mmpv2 .pv2-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:10px 20px;border-radius:12px;border:1.5px solid var(--t);background:var(--t);color:#fff;font-weight:700;font-size:16px;text-decoration:none}
#mmpv2 .pv2-btn:hover:not(:disabled){background:var(--td)}
#mmpv2 .pv2-btn.lg{min-height:52px;padding:12px 30px;font-size:17px}
#mmpv2 .pv2-btn.sm{min-height:40px;padding:8px 14px;font-size:15px}
#mmpv2 .pv2-btn.ghost{background:#fff;color:var(--t)}
#mmpv2 .pv2-btn.ghost:hover:not(:disabled){background:var(--lt)}
#mmpv2 .pv2-msg{background:var(--yl);border:1.5px solid #F2DFAE;border-radius:12px;padding:10px 14px;font-size:15px}
#mmpv2 .pv2-msg.err{background:var(--pkbg);border-color:#F4C2D0;color:var(--pkd)}
#mmpv2 .pv2-newrow{display:flex;gap:8px;align-items:center;flex-wrap:wrap;width:100%}
#mmpv2 .pv2-newrow input{flex:1 1 200px}
#mmpv2 .pv2-newrow .pv2-label{width:100%;margin:0}
#mmpv2 .pv2-nav{display:flex;justify-content:space-between;align-items:center;margin-top:28px;padding-top:20px;border-top:1.5px solid var(--bd)}
#mmpv2 .pv2-understood{background:var(--lt);border-radius:14px;padding:14px 18px;display:flex;flex-direction:column;gap:4px;font-size:15px}
#mmpv2 .pv2-understood strong{color:var(--t);font-size:16px}
#mmpv2 .pv2-order{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:10px}
#mmpv2 .pv2-item{display:flex;flex-wrap:wrap;align-items:center;gap:12px;background:#fff;border:1.5px solid var(--bd);border-radius:14px;padding:8px 12px;transition:transform .12s;touch-action:auto}
#mmpv2 .pv2-item.dragging{transition:none;box-shadow:0 10px 28px rgba(31,42,43,.18);border-color:var(--t);position:relative;z-index:5}
#mmpv2 .pv2-handle{width:44px;height:44px;border:0;border-radius:10px;background:var(--bg);color:var(--mu);display:inline-flex;align-items:center;justify-content:center;touch-action:none;cursor:grab!important}
#mmpv2 .pv2-itemname{flex:1 1 160px;font-weight:600;color:var(--dk)}
#mmpv2 .pv2-time{display:flex;align-items:center;gap:8px;font-size:14px;color:var(--mu)}
#mmpv2 .pv2-time input{width:96px!important}
#mmpv2 .pv2-iconbtn{width:42px;height:42px;border-radius:12px;border:1.5px solid var(--bd);background:#fff;color:var(--tx);display:inline-flex;align-items:center;justify-content:center;flex:none}
#mmpv2 .pv2-iconbtn.sm{width:36px;height:36px;border:0;background:transparent;color:var(--mu)}
#mmpv2 .pv2-iconbtn.lg{width:46px;height:46px}
#mmpv2 .pv2-rot{width:100%;padding:4px 0 6px 56px}
#mmpv2 .pv2-rotgrid{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-top:6px}
#mmpv2 .pv2-rotgrid label{font-size:13px;color:var(--mu);display:flex;flex-direction:column;gap:4px}
#mmpv2 .pv2-daybtn,#mmpv2 .pv2-skip,#mmpv2 .pv2-pill{min-height:42px;padding:8px 16px;border-radius:999px;border:1.5px solid var(--bd);background:#fff;font-weight:600;font-size:15px;color:var(--dk)}
#mmpv2 .pv2-daybtn.on,#mmpv2 .pv2-pill.on{background:var(--t);border-color:var(--t);color:#fff}
#mmpv2 .pv2-skip.on{background:var(--pkbg);border-color:var(--pk);color:var(--pkd);text-decoration:line-through}
#mmpv2 .pv2-pill.strong{background:var(--yl);border-color:#E5C46B}
#mmpv2 .pv2-shortday{display:flex;flex-direction:column;gap:6px}
#mmpv2 .pv2-fills{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
#mmpv2 .pv2-fill{display:flex;flex-direction:column;align-items:flex-start;gap:8px;text-align:left;padding:20px;border:1.5px solid var(--bd);border-radius:18px;background:#fff;color:var(--tx);min-height:210px}
#mmpv2 .pv2-fill:hover:not(:disabled){border-color:var(--t);box-shadow:0 6px 18px rgba(57,126,131,.12)}
#mmpv2 .pv2-fill.rec{border-color:var(--t);border-width:2px}
#mmpv2 .pv2-ficon{width:46px;height:46px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center}
#mmpv2 .pv2-ficon.teal{background:var(--lt);color:var(--t)}
#mmpv2 .pv2-ficon.pink{background:var(--pkbg);color:var(--pkd)}
#mmpv2 .pv2-ficon.grey{background:#EEF1F1;color:var(--mu)}
#mmpv2 .pv2-ftitle{font-size:19px;font-weight:700;color:var(--dk)}
#mmpv2 .pv2-ftext{font-size:15px;color:var(--mu);flex:1}
#mmpv2 .pv2-tag{font-size:13px;font-weight:700;border-radius:999px;padding:4px 10px}
#mmpv2 .pv2-tag.teal{background:var(--lt);color:var(--t)}
#mmpv2 .pv2-tag.pink{background:var(--pkbg);color:var(--pkd)}
#mmpv2 .pv2-admin{background:#FFF8E6;border:1.5px dashed #D9A21F;border-radius:14px;padding:10px 14px;margin:0 0 18px;font-size:14px;display:flex;flex-direction:column;gap:6px}
#mmpv2 .pv2-admin-row{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
#mmpv2 .pv2-admin .pv2-pill{min-height:34px;padding:4px 12px;font-size:13px}
#mmpv2 .pv2-admin select{width:auto!important;min-height:34px!important;padding:4px 8px!important}
#mmpv2 .pv2-admin input[type=text]{width:200px!important;min-height:34px!important;padding:4px 8px!important}
#mmpv2 .pv2-weekhead{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
#mmpv2 .pv2-planline{color:var(--mu);font-size:16px;margin-top:6px;display:flex;flex-wrap:wrap;gap:6px;align-items:center}
#mmpv2 .pv2-planline .pv2-pill{min-height:36px;padding:4px 14px;font-size:14px;margin-left:6px}
#mmpv2 .pv2-tools{display:flex;gap:10px;align-items:center;position:relative;flex-wrap:wrap}
#mmpv2 .pv2-menu{position:absolute;right:0;top:54px;z-index:30;background:#fff;border:1.5px solid var(--bd);border-radius:16px;box-shadow:0 14px 34px rgba(31,42,43,.16);padding:8px;min-width:250px;display:flex;flex-direction:column}
#mmpv2 .pv2-menuhead{font-size:13px;font-weight:700;color:var(--mu);padding:6px 12px;text-transform:uppercase;letter-spacing:.04em}
#mmpv2 .pv2-menu button{background:none;border:0;text-align:left;padding:12px;border-radius:10px;font-size:16px;color:var(--dk);font-weight:500}
#mmpv2 .pv2-menu button:hover{background:var(--bg)}
#mmpv2 .pv2-menu button.danger{color:#B4234A;border-top:1px solid var(--bd);border-radius:0 0 10px 10px;margin-top:4px}
#mmpv2 .pv2-tray{background:#fff;border:1.5px solid var(--bd);border-radius:16px;padding:6px 14px}
#mmpv2 .pv2-trayhead{width:100%;display:flex;justify-content:space-between;align-items:center;background:none;border:0;padding:8px 0;font-weight:700;color:var(--dk);font-size:16px;min-height:40px}
#mmpv2 .pv2-tray .pv2-wrap{padding:6px 0 12px}
#mmpv2 .pv2-traychip{display:inline-flex;gap:8px;align-items:center;padding:8px 12px;border-radius:999px;font-size:14px;font-weight:600;color:var(--dk)}
#mmpv2 .pv2-panel{border-radius:18px;padding:18px 20px;display:flex;flex-direction:column;gap:12px}
#mmpv2 .pv2-panel.pink{background:#FFF6F8;border:1.5px solid #F4C2D0}
#mmpv2 .pv2-panel.teal{background:var(--bg);border:1.5px solid var(--bd)}
#mmpv2 .pv2-done{background:var(--lt);color:var(--t);font-weight:600;border-radius:12px;padding:14px}
#mmpv2 .pv2-files{display:flex;flex-direction:column;gap:6px;max-height:420px;overflow:auto;padding-right:4px}
#mmpv2 .pv2-file{display:flex;gap:12px;align-items:flex-start;background:#fff;border:1.5px solid var(--bd);border-radius:12px;padding:10px 14px;cursor:pointer}
#mmpv2 .pv2-file input{width:20px;height:20px;margin-top:2px;accent-color:var(--t);flex:none}
#mmpv2 .pv2-file > span{display:flex;flex-direction:column;gap:2px}
#mmpv2 .pv2-file.dis{cursor:default;flex-direction:column;gap:2px;background:#FAFBFB;color:var(--mu)}
#mmpv2 .pv2-before{font-size:13px;font-weight:600;color:var(--t)}
#mmpv2 .pv2-filefoot{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap;border-top:1.5px solid var(--bd);padding-top:12px}
#mmpv2 .pv2-filefoot > span{display:flex;flex-direction:column;gap:2px}
#mmpv2 .pv2-warn{color:#B4234A;font-weight:600;font-size:15px}
#mmpv2 .pv2-links{display:flex;flex-wrap:wrap;gap:8px}
#mmpv2 .pv2-banner{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;border-radius:16px;padding:12px 16px;background:var(--lt)}
#mmpv2 .pv2-banner.ai{background:var(--pkbg)}
#mmpv2 .pv2-banner.none{background:#F1F4F4}
#mmpv2 .pv2-banner > div{display:flex;flex-direction:column;font-size:15px;color:var(--mu);max-width:760px}
#mmpv2 .pv2-banner strong{color:var(--dk);font-size:16px}
#mmpv2 .pv2-empty{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;border:2px dashed var(--bd);border-radius:16px;padding:14px 18px;font-weight:600;color:var(--dk)}
#mmpv2 .pv2-viewsw{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
#mmpv2 .pv2-viewsw .pv2-small{display:inline;margin-right:4px}
#mmpv2 .pv2-gridwrap{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:16px}
#mmpv2 .pv2-grid{min-width:940px;display:flex;flex-direction:column;gap:6px}
#mmpv2 .pv2-grow{display:grid;grid-template-columns:170px repeat(5,minmax(150px,1fr));gap:6px}
#mmpv2 .pv2-dayhead{background:var(--t);color:#fff;border-radius:12px;padding:8px 10px;font-weight:700;display:flex;flex-direction:column;gap:2px}
#mmpv2 .pv2-dayhead span{font-size:12px;font-weight:500;color:#F0F8F8;min-height:14px}
#mmpv2 .pv2-dayhead .pv2-link{color:#fff;text-align:left}
#mmpv2 .pv2-dayhead.off{background:#7A8788}
#mmpv2 .pv2-rowname{display:flex;gap:10px;align-items:stretch;background:#fff;border:1.5px solid var(--bd);border-radius:12px;padding:10px;font-weight:700;color:var(--dk);font-size:15px}
#mmpv2 .pv2-rowname span:not(.pv2-bar){display:block;font-size:12px;font-weight:500;color:var(--mu)}
#mmpv2 .pv2-bar{width:5px;border-radius:4px;flex:none}
#mmpv2 .pv2-cell{border-radius:12px;padding:8px;display:flex;flex-direction:column;gap:6px;min-height:84px;font-size:14px}
#mmpv2 .pv2-cell.dim{border:1.5px dashed var(--bd)}
#mmpv2 .pv2-cell.extra{background:#FFF6F8;border:1.5px solid #F4C2D0}
#mmpv2 .pv2-muted{color:#8A9899;font-size:14px;font-style:italic}
#mmpv2 .pv2-muted.b{font-weight:600;font-style:normal}
#mmpv2 .pv2-own{color:var(--mu);font-size:14px}
#mmpv2 .pv2-rotlabel{font-weight:700;color:var(--dk)}
#mmpv2 .pv2-res{display:inline-flex;justify-content:space-between;align-items:flex-start;gap:6px;background:rgba(255,255,255,.85);border-radius:9px;padding:6px 6px 6px 9px;font-size:14px;font-weight:600;color:var(--dk);text-decoration:none;line-height:1.3}
#mmpv2 .pv2-res a{color:var(--dk);text-decoration:none}
#mmpv2 .pv2-res a:hover{text-decoration:underline}
#mmpv2 .pv2-res.pink{background:#fff}
#mmpv2 .pv2-res.warn{background:var(--yl);border:1.5px solid #E5C46B}
#mmpv2 .pv2-links .pv2-res{background:#fff;border:1.5px solid var(--bd);padding:8px 12px}
#mmpv2 .pv2-rm{border:0;background:transparent;color:var(--mu);width:24px;height:24px;padding:0;display:inline-flex;align-items:center;justify-content:center;flex:none;border-radius:6px}
#mmpv2 .pv2-rm svg{width:14px;height:14px}
#mmpv2 .pv2-lesson{background:rgba(255,255,255,.85);border-radius:9px;padding:6px 9px;font-size:13px;white-space:pre-wrap}
#mmpv2 .pv2-lesson span{font-weight:700;color:var(--pkd);font-size:12px;display:block}
#mmpv2 .pv2-add{align-self:flex-start;border:1.5px dashed rgba(31,42,43,.25);background:rgba(255,255,255,.6);color:var(--dk);border-radius:9px;padding:5px 12px;font-weight:700;font-size:14px;min-height:34px;margin-top:auto}
#mmpv2 .pv2-phone{display:flex;flex-direction:column;gap:10px;max-width:520px}
#mmpv2 .pv2-tabs{display:grid;grid-template-columns:repeat(5,1fr);gap:6px}
#mmpv2 .pv2-tabs button{min-height:46px;border-radius:12px;border:1.5px solid var(--bd);background:#fff;font-weight:700;color:var(--dk)}
#mmpv2 .pv2-tabs button.on{background:var(--t);border-color:var(--t);color:#fff}
#mmpv2 .pv2-dcard{border-radius:14px;padding:12px;display:flex;flex-direction:column;gap:8px}
#mmpv2 .pv2-dcard.extra{background:#FFF6F8;border:1.5px solid #F4C2D0}
#mmpv2 .pv2-ideas{display:flex;flex-direction:column;gap:12px;margin-top:6px}
#mmpv2 .pv2-ideagrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px}
#mmpv2 .pv2-idea{background:#fff;border:1.5px solid var(--bd);border-radius:16px;padding:14px;display:flex;flex-direction:column;gap:6px;align-items:flex-start}
#mmpv2 .pv2-ideatag{font-size:12px;font-weight:700;color:var(--pkd);background:var(--pkbg);border-radius:999px;padding:3px 10px}
#mmpv2 .pv2-ideatitle{font-weight:700;color:var(--dk);flex:1}
#mmpv2 .pv2-overlay{position:fixed;inset:0;background:rgba(31,42,43,.45);z-index:99999;display:flex;align-items:center;justify-content:center;padding:16px}
#mmpv2 .pv2-dialog{background:#fff;border-radius:20px;width:100%;max-width:620px;max-height:90vh;display:flex;flex-direction:column;gap:12px;padding:20px;box-shadow:0 20px 50px rgba(0,0,0,.25)}
#mmpv2 .pv2-search{display:flex;align-items:center;gap:8px;border:1.5px solid var(--bd);border-radius:12px;padding:0 12px;color:var(--mu)}
#mmpv2 .pv2-search input{border:0!important;box-shadow:none!important;padding-left:0!important}
#mmpv2 .pv2-picklist{overflow:auto;flex:1;display:flex;flex-direction:column;gap:14px;min-height:120px}
#mmpv2 .pv2-pickgroup{display:flex;flex-direction:column;gap:6px}
#mmpv2 .pv2-cap{font-size:13px;font-weight:700;color:var(--mu);text-transform:uppercase;letter-spacing:.04em}
#mmpv2 .pv2-pickitem{display:flex;justify-content:space-between;align-items:center;gap:10px;text-align:left;background:#fff;border:1.5px solid var(--bd);border-radius:12px;padding:10px 14px;min-height:52px;color:var(--dk)}
#mmpv2 .pv2-pickitem:hover{border-color:var(--t);background:var(--bg)}
#mmpv2 .pv2-pickitem > span:first-child{display:flex;flex-direction:column}
#mmpv2 .pv2-shopbox{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;background:var(--yl);border-radius:12px;padding:10px 14px;font-size:14px}
#mmpv2 .pv2-shopbtn{background:#fff;border:1.5px solid #E5C46B;border-radius:10px;padding:8px 14px;font-weight:700;color:var(--dk);text-decoration:none}
#mmpv2 .pv2-ownnote{border-top:1.5px solid var(--bd);padding-top:10px}
#mmpv2 .pv2-toast{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);background:var(--dk);color:#fff;padding:12px 20px;border-radius:12px;font-weight:600;z-index:99999;max-width:90vw}
@media (max-width:900px){#mmpv2 .pv2-fills{grid-template-columns:1fr}#mmpv2 .pv2-fill{min-height:0}#mmpv2 .pv2-card{padding:22px 20px}}
@media (max-width:1000px) and (min-width:701px){#mmpv2 .pv2-grid{min-width:720px}#mmpv2 .pv2-grow{grid-template-columns:118px repeat(5,minmax(118px,1fr))}}
@media (max-width:700px){
#mmpv2{font-size:15px;padding:8px 14px 40px}
#mmpv2 .pv2-h1{font-size:24px}#mmpv2 .pv2-h1.wk{font-size:21px}
#mmpv2 .pv2-card{padding:18px 14px;border-radius:18px}
#mmpv2 .pv2-steps li{padding:6px 10px;font-size:13px}
#mmpv2 .pv2-chips,#mmpv2 .pv2-eds{grid-template-columns:1fr}
#mmpv2 .pv2-rot{padding-left:0}
#mmpv2 .pv2-rotgrid{grid-template-columns:repeat(2,1fr)}
#mmpv2 .pv2-tools{width:100%}
#mmpv2 .pv2-tools .pv2-btn{flex:1 1 auto}
#mmpv2 .pv2-menu{left:0;right:auto;top:auto;bottom:calc(100% + 6px)}
#mmpv2 .pv2-nav .pv2-btn.lg{padding:12px 20px}
#mmpv2 .pv2-dialog{max-height:94vh;padding:16px}
}
#pv2-print{display:none}
@media print{
html.pv2-printing body *{visibility:hidden!important}
html.pv2-printing #pv2-print,html.pv2-printing #pv2-print *{visibility:visible!important}
html.pv2-printing #pv2-print{display:block!important;position:absolute;left:0;top:0;width:100%;color:#000;background:#fff}
@page{size:landscape;margin:12mm}
}

#mmpv2 button{box-shadow:none;text-transform:none;letter-spacing:normal;line-height:1.25;white-space:normal;text-shadow:none;border-radius:12px}
#mmpv2 button:hover,#mmpv2 button:focus{box-shadow:none}
#mmpv2 .pv2-unit{padding:0}
#mmpv2 svg{flex:none}
#mmpv2 .pv2-handle,#mmpv2 .pv2-iconbtn,#mmpv2 .pv2-rm{padding:0}
#mmpv2 .pv2-trayhead .pv2-small{display:inline}
#mmpv2 .pv2-prep{background:#FFF8EC;border:1.5px solid #F1DFC0;border-radius:14px;padding:10px 14px;display:flex;flex-direction:column;gap:6px}
#mmpv2 .pv2-prep .pv2-wrap{gap:6px}
#mmpv2 .pv2-prep .pv2-res{background:#fff;border:1.5px solid #F1DFC0}
#mmpv2 .pv2-res>span{display:flex;flex-direction:column;gap:2px;min-width:0}
#mmpv2 .pv2-trialtag{font-size:12px;font-weight:600;color:#8A5A00}
#mmpv2 .pv2-res.trial{outline:1.5px dashed #E0B85A;outline-offset:-1.5px}
#mmpv2 .pv2-note.trial{margin-bottom:0}
#mmpv2 .pv2-elabox{border:1.5px solid var(--bd);background:var(--bg);border-radius:16px;padding:14px}
#mmpv2 .pv2-item.ela{background:var(--lt);border-color:#B9D9DA}
#mmpv2 .pv2-parts{list-style:none;margin:0;padding:0 0 0 44px;width:100%;display:flex;flex-direction:column;gap:6px}
#mmpv2 .pv2-parts li{display:flex;flex-wrap:wrap;align-items:center;gap:10px;background:#fff;border:1.5px solid var(--bd);border-radius:12px;padding:6px 10px}
#mmpv2 .pv2-parts .pv2-partname{flex:1 1 140px;font-weight:600;color:var(--dk)}
#mmpv2 .pv2-partadd{width:100%;padding-left:44px;align-items:center}
#mmpv2 .pv2-partadd .pv2-small{display:inline}
#mmpv2 .pv2-cell.ela{background:var(--bg);border:1.5px solid var(--bd)}
#mmpv2 .pv2-part{border-radius:10px;padding:6px 8px;border-left:4px solid var(--t);display:flex;flex-direction:column;gap:6px}
#mmpv2 .pv2-part .pv2-partname{font-weight:700;font-size:13px;color:var(--dk)}
#mmpv2 .pv2-dcard.ela{background:var(--bg);border:1.5px solid var(--bd)}
#mmpv2 .pv2-add{white-space:nowrap}
#mmpv2 .pv2-fed{margin-bottom:10px}
#mmpv2 .pv2-nuask{margin-bottom:12px}
#mmpv2 .pv2-nuask .pv2-wrap{margin-top:8px;align-items:center}
html.pv2-modal #wp-ai-studio-container{display:none!important}
@media (max-width:700px){#mmpv2{padding-bottom:96px}#mmpv2 .pv2-parts,#mmpv2 .pv2-partadd{padding-left:0}}
@media print{#mmpv2 .pv2-part{border:1px solid #ccc;border-left-width:4px}}
#mmpv2 .pv2-res,#mmpv2 .pv2-res a{hyphens:auto;-webkit-hyphens:auto}
#mmpv2 .pv2-cell.ela{padding:6px}
#mmpv2 .pv2-part{padding:6px 4px 6px 6px}
#mmpv2 .pv2-part .pv2-res{padding:5px 3px 5px 7px;gap:2px}
#mmpv2 .pv2-res a{font-size:inherit;font-weight:inherit;line-height:inherit}
#mmpv2 .pv2-grid .pv2-rm{width:20px;margin-right:-2px}
@media (max-width:1200px){#mmpv2 .pv2-grid .pv2-res{font-size:13px;padding:5px 2px 5px 7px;gap:2px}#mmpv2 .pv2-cell.ela{padding:4px}#mmpv2 .pv2-part{padding:5px 3px 5px 5px;border-left-width:3px}}
@media (max-width:1000px) and (min-width:701px){#mmpv2 .pv2-grid{min-width:860px}#mmpv2 .pv2-grow{grid-template-columns:110px repeat(5,minmax(144px,1fr))}}
#mmpv2 .pv2-gtag{display:inline-block;flex:0 0 auto;align-self:flex-start;font-size:11px;font-weight:700;line-height:1;padding:3px 6px;border-radius:999px;border:1.5px solid var(--t);color:#145252;background:#fff;letter-spacing:.02em;margin:1px 0 2px}
#mmpv2 .pv2-gtag.g2{border-color:#D9775A;color:#9A4528}
#mmpv2 .pv2-gtag.gb{border-color:#6F63C4;color:#4B3FA0}
#mmpv2 .pv2-gswitch{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}
#mmpv2 .pv2-gswitch .pv2-pill{min-height:36px;padding:4px 14px;font-size:14px}
#mmpv2 .pv2-fileg{margin:10px 0 2px}
@media print{.pv2-gtag{border-color:#333!important;color:#000!important}}
MMCSS;
}
}
