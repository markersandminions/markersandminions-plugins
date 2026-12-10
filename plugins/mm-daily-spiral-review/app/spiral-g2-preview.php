<?php defined( "ABSPATH" ) || exit; ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daily Spiral Review</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&family=Fredoka:wght@500;600;700&display=swap">
<style>
:root{--teal:#77CDD0;--deep:#397E83;--pink:#ED758A;--pink2:#F297AE;--yellow:#FBEA81;--lav:#C9B8F0;--mint:#A8DDA0;--ink:#1f2a2b;--soft:#5d6a6b;--bg:#F6FBFB;--card:#fff;--line:#E2E8E8;--ui:"Outfit",system-ui,sans-serif;--btn:"Poppins",system-ui,sans-serif;--fun:"Fredoka","Outfit",system-ui,sans-serif}
*{box-sizing:border-box}
html,body{margin:0;height:100%;background:linear-gradient(135deg,#E9F7F7,#FDEFF2);font-family:var(--ui);color:var(--ink);overflow:hidden}
#wrap{position:fixed;inset:0;overflow:hidden}
#stage{width:1280px;height:720px;position:absolute;left:0;top:0;transform-origin:0 0}
button{font-family:var(--btn);cursor:pointer}
.screen{position:absolute;inset:0;display:none}
.screen.on{display:block}
/* decorative blobs */
.blob{position:absolute;border-radius:50%;filter:blur(1px);opacity:.55;pointer-events:none}
/* ---------- home ---------- */
#home{padding:40px 56px}
.htop{display:flex;align-items:center;gap:14px}
.logo{width:58px;height:58px;border-radius:18px;background:var(--pink);display:grid;place-items:center;font-size:30px;box-shadow:0 8px 20px rgba(237,117,138,.35)}
.htitle{font-family:var(--fun);font-weight:700;font-size:44px;line-height:1}
.hsub{color:var(--soft);font-size:19px;margin:16px 0 26px;max-width:760px;line-height:1.45}
.hicons{margin-left:auto;display:flex;gap:10px}
.round{width:46px;height:46px;border-radius:50%;border:2px solid rgba(57,126,131,.25);background:#fff;color:var(--deep);font-size:20px;font-weight:700;display:grid;place-items:center}
.round:hover{border-color:var(--deep)}
.panel{background:rgba(255,255,255,.85);border-radius:26px;padding:22px 26px;box-shadow:0 10px 30px rgba(57,126,131,.08)}
.lbl{font-family:var(--btn);font-weight:600;font-size:13px;letter-spacing:.12em;text-transform:uppercase;color:var(--pink);margin-bottom:10px}
.units{display:grid;grid-template-columns:repeat(10,1fr);gap:8px}
.unit{border:2px solid var(--line);background:#fff;border-radius:14px;padding:10px 4px;font-family:var(--ui);font-weight:600;font-size:16px;color:var(--ink)}
.unit small{display:block;font-family:var(--btn);font-weight:500;font-size:10px;color:var(--soft);margin-top:2px}
.unit.on{border-color:var(--deep);background:#E4F5F5}
.unit[disabled]{opacity:.45;cursor:not-allowed}
.progbtn{border:0;background:#E4F5F5;color:var(--deep);border-radius:999px;padding:4px 12px;font-family:var(--btn);font-weight:600;font-size:13px;letter-spacing:0;text-transform:none;margin-left:6px}
.demobar[hidden]{display:none}
body:has(#play.on) .ownerlink, body:has(#done.on) .ownerlink{display:none}
.demobar{display:flex;align-items:center;gap:14px;justify-content:space-between;background:#FFF6CC;border-radius:16px;padding:10px 16px;margin:-6px 0 14px;font-size:15px}
.go.small{font-size:16px;padding:10px 20px;flex:none}
.unit.locked,.week.locked{opacity:.6;cursor:pointer}
.utopic{color:var(--soft);font-size:15px;margin:10px 0 0}
.weeks{display:flex;gap:10px;margin:18px 0 12px}
.week{border:0;border-radius:999px;padding:9px 18px;background:#fff;font-weight:600;font-size:15px;color:var(--deep);box-shadow:inset 0 0 0 2px rgba(57,126,131,.25)}
.week.on{background:var(--deep);color:#fff;box-shadow:none}
.week small{font-weight:500;opacity:.8;margin-left:6px}
.days{display:grid;grid-template-columns:repeat(5,1fr);gap:12px}
.day{position:relative;border:0;border-radius:20px;padding:24px 10px;background:#fff;box-shadow:0 4px 14px rgba(0,0,0,.06);font-family:var(--fun);font-size:24px;font-weight:600;color:var(--ink);transition:transform .15s}
.day:hover{transform:translateY(-3px)}
.day.on{background:var(--yellow);box-shadow:0 6px 18px rgba(201,154,18,.25)}
.day .done{position:absolute;top:8px;right:10px;font-size:15px;color:var(--deep)}
.strip{display:flex;gap:6px;justify-content:center;margin-top:8px}
.strip i{width:20px;height:20px;border-radius:6px;display:grid;place-items:center;font-size:11px;font-style:normal}
.playbig{margin-top:22px;display:flex;align-items:center;gap:18px}
.go{border:0;border-radius:999px;background:var(--pink);color:#fff;font-weight:700;font-size:24px;padding:16px 40px;box-shadow:0 10px 24px rgba(237,117,138,.4);transition:transform .15s}
.go:hover{transform:scale(1.04)}
.stdnote{color:var(--soft);font-size:15px}
.stdnote b{color:var(--deep)}
/* ---------- play ---------- */
#play{padding:22px 28px}
.ptop{display:flex;align-items:center;gap:14px;height:52px}
.where{font-family:var(--btn);font-weight:600;font-size:15px;color:var(--deep)}
.prog{display:flex;gap:8px;margin-left:auto;margin-right:auto}
.pip{width:46px;height:46px;border-radius:14px;background:#fff;display:grid;place-items:center;font-size:20px;box-shadow:0 2px 8px rgba(0,0,0,.06);position:relative;transition:all .25s;opacity:.6}
.pip.cur{opacity:1;transform:scale(1.12);box-shadow:0 0 0 3px var(--deep)}
.pip.ok{opacity:1}
.pip.ok::after{content:"✓";position:absolute;right:-6px;top:-6px;width:20px;height:20px;border-radius:50%;background:var(--deep);color:#fff;font-size:12px;display:grid;place-items:center;font-weight:700}
.pbody{display:grid;grid-template-columns:1fr 300px;gap:22px;margin-top:16px;height:612px}
.pbody.nostd{grid-template-columns:1fr}
.qcard{background:#fff;border-radius:30px;box-shadow:0 14px 40px rgba(57,126,131,.12);padding:26px 32px 22px;position:relative;display:flex;flex-direction:column;overflow:hidden}
.qhead{display:flex;align-items:center;gap:10px}
.badge{display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:7px 16px;font-family:var(--btn);font-weight:700;font-size:15px;color:var(--ink)}
.spiral{font-family:var(--btn);font-size:13px;font-weight:600;color:var(--soft);background:#F1F5F5;border-radius:999px;padding:6px 12px}
.timer{margin-left:auto;width:54px;height:54px;position:relative}
.timer svg{width:54px;height:54px;transform:rotate(-90deg)}
.timer b{position:absolute;inset:0;display:grid;place-items:center;font-family:var(--fun);font-size:20px}
.passage{margin-top:16px;background:#FFF9D9;border-radius:20px;padding:16px 22px;font-size:23px;line-height:1.45;white-space:pre-line}
.passage.poem{font-family:var(--fun);font-size:24px;line-height:1.5}
.two{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px}
.two .passage{margin-top:0;font-size:21px}
.two h4{margin:0 0 6px;font-family:var(--btn);font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:var(--pink)}
.prompt{font-family:var(--ui);font-weight:600;font-size:34px;line-height:1.2;margin:18px 0 0}
.answers{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:auto;padding-top:18px}
.ans{position:relative;display:flex;align-items:center;gap:14px;border:0;border-radius:22px;padding:14px 18px;min-height:86px;text-align:left;font-family:var(--ui);font-weight:600;font-size:24px;line-height:1.2;color:var(--ink);box-shadow:0 6px 0 rgba(0,0,0,.12);transition:transform .15s, opacity .3s, box-shadow .15s;animation:pop .45s cubic-bezier(.3,1.4,.5,1) both}
.ans:hover:not([disabled]){transform:translateY(-3px);box-shadow:0 9px 0 rgba(0,0,0,.12)}
.ans:active:not([disabled]){transform:translateY(3px);box-shadow:0 2px 0 rgba(0,0,0,.12)}
.ans .shp{flex:none;width:46px;height:46px;border-radius:14px;background:rgba(255,255,255,.65);display:grid;place-items:center;font-size:22px}
.ans.a0{background:#9EDDE0}.ans.a1{background:#F7A9B8}.ans.a2{background:#FCEE9A}.ans.a3{background:#D6C9F5}
.ans.small{font-size:20px}.ans.tiny{font-size:17px}
.ans.right{transform:scale(1.04);box-shadow:0 0 0 5px #2E9E6A,0 10px 24px rgba(46,158,106,.35);opacity:1;z-index:2}
.ans.right .shp{background:#2E9E6A;color:#fff}
.ans.wrong{animation:shake .45s;opacity:.4}
.ans.dim{opacity:.3}
.answers.solved{grid-template-columns:1fr;justify-items:center;padding-bottom:96px}
.answers.solved .ans.dim{display:none}
.answers.solved .ans.right{width:70%;animation:none}
.taps.solved{padding-bottom:90px}
.ans[disabled]{cursor:default}
.taps{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin:auto 0;padding:10px 0}
.tw{border:0;border-radius:18px;background:#F1F5F5;padding:14px 20px;font-family:var(--ui);font-weight:600;font-size:34px;color:var(--ink);box-shadow:0 5px 0 rgba(0,0,0,.1);animation:pop .45s cubic-bezier(.3,1.4,.5,1) both;transition:transform .15s,opacity .3s}
.tw:hover:not([disabled]){transform:translateY(-3px);background:var(--yellow)}
.tw.right{background:#2E9E6A;color:#fff;transform:scale(1.1)}
.tw.wrong{animation:shake .45s;opacity:.35}
.tw[disabled]{cursor:default}
.feedback{position:absolute;left:0;right:0;bottom:0;padding:16px 30px;display:none;align-items:center;gap:16px;z-index:5}
.feedback.show{display:flex;animation:fbup .4s cubic-bezier(.3,1.3,.5,1)}
@keyframes fbup{from{transform:translateY(100%)}to{transform:none}}
.toast{position:absolute;top:18px;left:50%;transform:translateX(-50%);background:#c23b55;color:#fff;font-family:var(--fun);font-weight:600;font-size:24px;padding:10px 26px;border-radius:999px;box-shadow:0 8px 20px rgba(194,59,85,.35);pointer-events:none;z-index:6;animation:pop .35s cubic-bezier(.3,1.4,.5,1);transition:opacity .4s}
.toast.out{opacity:0}
.feedback.good{background:#DDF4E8}
.feedback.bad{background:#FFE6EA}
.fbig{font-family:var(--fun);font-weight:700;font-size:32px;flex:none}
.feedback.good .fbig{color:#227a52}.feedback.bad .fbig{color:#c23b55}
.fwhy{font-size:19px;line-height:1.35;flex:1}
.next{border:0;border-radius:999px;background:var(--deep);color:#fff;font-weight:700;font-size:20px;padding:13px 28px;flex:none}
.side{display:flex;flex-direction:column;gap:14px}
.std{background:#fff;border-radius:26px;padding:20px 22px;box-shadow:0 10px 30px rgba(57,126,131,.1)}
.std .lbl{margin-bottom:6px}
.scode{font-family:var(--fun);font-weight:700;font-size:30px;color:var(--deep);line-height:1.1;word-break:break-word}
.stext{font-size:15.5px;line-height:1.45;color:var(--soft);margin-top:8px}
.sset{font-family:var(--btn);font-size:12px;color:var(--soft);margin-top:10px}
.std input,.std textarea{width:100%;font:inherit;border:1.5px solid var(--line);border-radius:10px;padding:8px 10px;margin-top:6px}
.std textarea{min-height:90px;resize:vertical;font-size:14px}
.skill{background:rgba(255,255,255,.75);border-radius:22px;padding:16px 20px}
.skill b{display:block;font-size:19px;margin-top:2px}
.tools{margin-top:auto;display:flex;flex-direction:column;gap:10px}
.tool{border:2px solid rgba(57,126,131,.25);background:#fff;color:var(--deep);border-radius:16px;padding:11px 14px;font-weight:600;font-size:15px;text-align:left;display:flex;align-items:center;gap:10px}
.tool:hover{border-color:var(--deep)}
/* ---------- done ---------- */
#done{display:none;text-align:center;padding-top:70px}
#done.on{display:block}
.dtitle{font-family:var(--fun);font-weight:700;font-size:64px;margin:0}
.stars{font-size:64px;letter-spacing:6px;margin:16px 0}
.stars span{display:inline-block;animation:starpop .6s cubic-bezier(.3,1.5,.5,1) both;filter:grayscale(1) opacity(.35)}
.stars span.on{filter:none}
.dsub{font-size:24px;color:var(--soft)}
.dlist{display:flex;gap:12px;justify-content:center;margin:28px 0}
.dli{background:#fff;border-radius:20px;padding:14px 16px;width:190px;box-shadow:0 6px 18px rgba(0,0,0,.06);font-size:15px}
.dli .ic{font-size:28px}
.dli b{display:block;margin-top:4px}
.dli em{font-style:normal;color:var(--soft);font-size:13px}
.drow{display:flex;gap:14px;justify-content:center}
.ghostb{border:2px solid var(--deep);background:#fff;color:var(--deep);border-radius:999px;font-weight:700;font-size:20px;padding:14px 30px}
/* ---------- dialogs ---------- */
.dlg{position:absolute;inset:0;background:rgba(31,42,43,.4);display:none;place-items:center;z-index:50}
.dlg.on{display:grid}
.dbox{background:#fff;border-radius:28px;padding:28px 32px;width:720px;max-height:640px;overflow:auto;box-shadow:0 30px 80px rgba(0,0,0,.3)}
.dbox h2{margin:0 0 6px;font-family:var(--fun);font-size:32px}
.opt{display:flex;flex-wrap:wrap;gap:8px;margin:8px 0 18px}
.opt button{border:2px solid var(--line);background:#fff;border-radius:999px;padding:9px 16px;font-weight:600;font-size:15px;color:var(--ink)}
.opt button.on{border-color:var(--deep);background:#E4F5F5;color:var(--deep)}
.dbox p{font-size:16px;line-height:1.5;color:var(--soft);margin:4px 0 12px}
.dbox details{border:1.5px solid var(--line);border-radius:14px;padding:12px 16px;margin:8px 0}
.dbox summary{font-weight:600;cursor:pointer;font-size:17px}
.dclose{border:0;border-radius:999px;background:var(--pink);color:#fff;font-weight:700;font-size:18px;padding:12px 28px;margin-top:8px}
#confetti{position:absolute;inset:0;pointer-events:none;z-index:40}
@keyframes pop{from{opacity:0;transform:scale(.85) translateY(14px)}to{opacity:1;transform:none}}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-10px)}40%{transform:translateX(10px)}60%{transform:translateX(-7px)}80%{transform:translateX(7px)}}
@keyframes starpop{from{transform:scale(0) rotate(-40deg)}to{transform:none}}
@keyframes slidein{from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:none}}
.qcard.enter{animation:slidein .45s cubic-bezier(.3,1.2,.5,1)}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style></head><body>
<div id="wrap"><div id="stage">
  <div class="blob" style="width:260px;height:260px;background:#FBEA81;left:-80px;top:-90px"></div>
  <div class="blob" style="width:200px;height:200px;background:#F7A9B8;right:-60px;bottom:-70px"></div>

  <section class="screen on" id="home">
    <div class="htop"><div class="logo">🌀</div><div class="htitle">Daily Spiral Review</div>
      <div class="hicons"><button class="round" id="setBtn" title="Settings" aria-label="Settings">⚙</button><button class="round" id="helpBtn" title="Help" aria-label="Help">?</button><button class="round" id="fsBtn" title="Full screen" aria-label="Full screen">⛶</button></div></div>
    <p class="hsub">Five quick questions a day: spelling and phonics, grammar, writing, comprehension and vocabulary. Every day circles back to skills your class has already learned.</p>
    <div class="panel">
      <div class="demobar" id="demoBar" hidden><span><b>Free preview:</b> play all of Unit 1 Week 1. The full year has every day of all 10 units.</span><button class="go small" data-buy="1">Get the full year</button></div>
      <div class="lbl" id="gradeLbl">Pick a unit</div>
      <div class="units" id="units"></div>
      <p class="utopic" id="utopic"></p>
      <div class="weeks" id="weeks"></div>
      <div class="days" id="days"></div>
      <div class="playbig"><button class="go" id="goBtn">▶ Play</button><span class="stdnote" id="stdNote"></span><button class="tool" id="printWeekBtn" style="margin-left:auto" hidden>🖨 Print this week's results</button></div>
    </div>
  </section>

  <section class="screen" id="play">
    <div class="ptop">
      <button class="round" id="homeBtn" title="Back to days" aria-label="Back to days">⌂</button>
      <span class="where" id="where"></span>
      <div class="prog" id="prog"></div>
      <button class="round" id="soundBtn" title="Sound on or off" aria-label="Sound">🔊</button>
      <button class="round" id="fsBtn2" title="Full screen" aria-label="Full screen">⛶</button>
    </div>
    <div class="pbody" id="pbody">
      <div class="qcard" id="qcard"></div>
      <aside class="side" id="side"></aside>
    </div>
  </section>

  <section class="screen" id="done"></section>

  <canvas id="confetti" width="1280" height="720"></canvas>

  <div class="dlg" id="setDlg"><div class="dbox" role="dialog" aria-modal="true" aria-labelledby="setH">
    <h2 id="setH">Settings</h2>
    <div class="lbl">My reading program</div>
    <div class="opt" id="optProg"></div>
    <p>The days follow your program's order of skills.</p>
    <div class="lbl">Standards on the slides</div>
    <div class="opt" id="optSet"></div>
    <p id="ownNote"></p>
    <div class="lbl">Show the standard panel</div>
    <div class="opt" id="optShow"></div>
    <div class="lbl">Think time before answering</div>
    <div class="opt" id="optTime"></div>
    <div class="lbl">After a wrong answer</div>
    <div class="opt" id="optRetry"></div>
    <div class="lbl">Sounds</div>
    <div class="opt" id="optSound"></div>
    <div class="lbl">Back up my progress</div>
    <p>Your finished days, results, settings and standard codes are saved in this browser. Clearing cookies and site data, a private window, or a school computer that wipes itself at logout will erase them. A backup file keeps them safe and moves them to another computer.</p>
    <div class="opt"><button id="bkSave">💾 Save a backup file</button><button id="bkOpen">📂 Open a backup file</button></div>
    <input type="file" id="bkFile" accept=".json,application/json" hidden>
    <p id="bkMsg" style="color:var(--deep);font-weight:600"></p>
    <button class="dclose" data-close>Done</button>
  </div></div>

  <div class="dlg" id="gradeDlg"><div class="dbox" role="dialog" aria-modal="true" aria-labelledby="gradeH" style="text-align:center">
    <h2 id="gradeH">Switch grade</h2>
    <p style="font-size:18px">Each grade keeps its own progress and results.</p>
    <div id="gradeList" style="margin:12px 0"></div>
    <button class="dclose" data-close>Cancel</button>
  </div></div>
  <div class="dlg" id="buyDlg"><div class="dbox" role="dialog" aria-modal="true" aria-labelledby="buyH" style="text-align:center">
    <div style="font-size:56px">🌀</div>
    <h2 id="buyH">Get the whole year</h2>
    <p style="font-size:19px">You're playing the free preview. The full Daily Spiral Review has five slides for every day of the school year: all 10 units, 150 days, with printable results and your standards on every slide.</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin:10px 0"><a class="go" id="buyLink" style="text-decoration:none">Get full access</a></div>
    <p><a id="loginLink" style="color:var(--deep);font-weight:600">Already bought it? Log in</a></p>
    <button class="dclose" data-close style="background:#fff;color:var(--deep);border:2px solid var(--deep)">Keep playing the preview</button>
  </div></div>
  <div class="dlg" id="helpDlg"><div class="dbox" role="dialog" aria-modal="true" aria-labelledby="helpH">
    <h2 id="helpH">How it works</h2>
    <details open><summary>Running it with your class</summary><p>Pick the unit, week and day, then tap Play. Project it and let students answer on whiteboards or with fingers (1, 2, 3, 4), then tap the answer they pick. Right answers celebrate and explain why. Wrong answers shake so students can try again. You can also tap <b>Show the answer</b> any time.</p></details>
    <details><summary>Why is it called spiral review?</summary><p>Each day mixes in skills from earlier weeks, so students keep practicing them long after the lesson. Every slide shows where its skill comes from, like "From Week 1". Early in the year you will see a few warm ups that review last year's skills.</p></details>
    <details><summary>Picking your program</summary><p>Tap your program name at the top of the home screen (or open Settings). The questions practice the same grade level skills either way, but the days follow your program's order, so the review matches what you have actually taught. Benchmark Advance teachers can pick 2022 or 2026, or Florida 2026. Everyone else can pick Any curriculum. More programs are on the way.</p></details>
    <details><summary>Picking your standards</summary><p>Open Settings and choose Common Core, Florida B.E.S.T. or Texas TEKS. Teaching somewhere else? Choose My own standards, then type your code on any slide. It is saved for that skill all year.</p></details>
    <details><summary>Will it remember where we left off?</summary><p>Yes. When you finish a day, the next time you open the Daily Spiral Review it is ready on the next day. Finished days get a check mark. This is saved in the browser you use, so use the same computer and browser each day.</p></details>
    <details><summary>What if I clear my browser?</summary><p>Clearing cookies and site data erases your finished days, results and settings in this browser. So does a private window, or a school computer that wipes itself when you log out. The questions themselves are never lost, so you can always pick your week and day again. To keep your progress, open Settings and tap Save a backup file once a week, then Open a backup file to bring it back.</p></details>
    <details><summary>Printing results</summary><p>At the end of each day, tap Print today's results. On the home screen, tap Print this week's results for a one page summary of the week. Printouts are black and white and list each skill, its standard, and whether the class got it on the first try.</p></details>
    <details><summary>Keyboard shortcuts</summary><p>1, 2, 3, 4 pick an answer. Enter or the right arrow goes to the next slide. A shows the answer. F turns full screen on or off.</p></details>
    <p id="verLine">Version: October 7, 2026</p>
    <p style="font-size:13px;color:var(--soft)">Common Core State Standards © Copyright 2010. National Governors Association Center for Best Practices and Council of Chief State School Officers. All rights reserved. Markers and Minions is an independent company and is not affiliated with, sponsored by, or endorsed by Benchmark Education Company or any other curriculum publisher.</p>
    <button class="dclose" data-close>Done</button>
  </div></div>
</div></div>
<script>
const GRADE=2;const STRANDS={"P":{"n":"Spelling & Phonics","icon":"🔤","c":"#77CDD0"},"G":{"n":"Grammar","icon":"✏️","c":"#FBEA81"},"W":{"n":"Writing","icon":"📝","c":"#F297AE"},"C":{"n":"Comprehension","icon":"📖","c":"#C9B8F0"},"V":{"n":"Vocabulary","icon":"🔍","c":"#A8DDA0"}};const SETS={"ccss":"Common Core","best":"Florida B.E.S.T.","teks":"Texas TEKS","own":"My own standards"};const STD={"p_short":{"n":"Short vowels, blends and digraphs","ccss":["RF.2.3a","Distinguish long and short vowels when reading regularly spelled one-syllable words."],"best":["ELA.2.F.1.3b","Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: b. Decode regularly spelled two-syllable words with long and short vowels."],"teks":["2.2(B)(i)","Decoding words with short, long, or variant vowels, trigraphs, and blends."]},"g_simple":{"n":"Complete simple sentences","ccss":["L.2.1f","Produce, expand, and rearrange complete simple and compound sentences (e.g., The boy watched the movie; The little boy watched the movie; The action movie was watched by the little boy)."],"best":["ELA.2.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["2.11(D)(i)","Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."]},"g_kinds":{"n":"Kinds of sentences","ccss":["L.2.1","Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."],"best":["ELA.2.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["2.11(D)(x)","Edit drafts using standard English conventions, including end punctuation, apostrophes in contractions, and commas with items in a series and in dates."]},"g_contract":{"n":"Contractions","ccss":["L.2.2c","Use an apostrophe to form contractions and frequently occurring possessives."],"best":["ELA.2.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["2.11(D)(x)","Edit drafts using standard English conventions, including end punctuation, apostrophes in contractions, and commas with items in a series and in dates."]},"g_possess":{"n":"Possessive nouns","ccss":["L.2.2c","Use an apostrophe to form contractions and frequently occurring possessives."],"best":["ELA.2.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["2.11(D)(iii)","Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."]},"w_sources":{"n":"Gather information from sources","ccss":["W.2.8","Recall information from experiences or gather information from provided sources to answer a question."],"best":["ELA.2.C.4.1","Participate in research to gather information to answer a question about a single topic using multiple sources."],"teks":["2.13(C)","Identify and gather relevant sources and information to answer the questions."]},"w_facts":{"n":"Facts and details","ccss":["W.2.2","Write informative/explanatory texts in which they introduce a topic, use facts and definitions to develop points, and provide a concluding statement or section."],"best":["ELA.2.C.1.4","Write expository texts about a topic, using a source, providing an introduction, facts, transitions, and a conclusion."],"teks":["2.11(B)(ii)","Develop drafts into a focused piece of writing by developing an idea with specific and relevant details."]},"w_organize":{"n":"Plan and organize","ccss":["W.2.5","With guidance and support from adults and peers, focus on a topic and strengthen writing as needed by revising and editing."],"best":["ELA.2.C.1.5","Improve writing as needed by planning, revising, and editing with guidance and support from adults and feedback from peers."],"teks":["2.11(B)(i)","Develop drafts into a focused piece of writing by organizing with structure."]},"c_askq":{"n":"Ask and answer questions","ccss":["RI.2.1","Ask and answer such questions as who, what, where, when, why, and how to demonstrate understanding of key details in a text."],"best":["ELA.2.R.2.2","Identify the central idea and relevant details in a text."],"teks":["2.6(B)","Generate questions about text before, during, and after reading to deepen understanding and gain information."]},"c_main":{"n":"Main topic and key details","ccss":["RI.2.2","Identify the main topic of a multiparagraph text as well as the focus of specific paragraphs within the text."],"best":["ELA.2.R.2.2","Identify the central idea and relevant details in a text."],"teks":["2.9(D)(i)","Recognize characteristics and structures of informational text, including the central idea and supporting evidence with adult assistance."]},"c_features":{"n":"Text features and images","ccss":["RI.2.7","Explain how specific images (e.g., a diagram showing how a machine works) contribute to and clarify a text."],"best":["ELA.2.R.2.1","Explain how text features—including titles, headings, captions, graphs, maps, glossaries, and/or illustrations—contribute to the meaning of texts."],"teks":["2.9(D)(ii)","Recognize characteristics and structures of informational text, including features and graphics to locate and gain information."]},"c_recount":{"n":"Recount and retell stories","ccss":["RL.2.2","Recount stories, including fables and folktales from diverse cultures, and determine their central message, lesson, or moral."],"best":["ELA.2.R.3.2a","Retell a text to enhance comprehension: a. Use main story elements in a logical sequence for a literary text."],"teks":["2.7(D)","Retell and paraphrase texts in ways that maintain meaning and logical order."]},"c_structure":{"n":"Story structure and story elements","ccss":["RL.2.5","Describe the overall structure of a story, including describing how the beginning introduces the story and the ending concludes the action."],"best":["ELA.2.R.1.1","Identify plot structure and describe main story elements in a literary text."],"teks":["2.8(C)","Describe and understand plot elements, including the main events, the conflict, and the resolution, for texts read aloud and independently."]},"v_context":{"n":"Use context clues","ccss":["L.2.4a","Use sentence-level context as a clue to the meaning of a word or phrase."],"best":["ELA.2.V.1.3","Identify and use context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."],"teks":["2.3(B)","Use context within and beyond a sentence to determine the meaning of unfamiliar words."]}};const SKILLS={"p_short":{"s":"P","n":"Short vowels, blends and digraphs","std":"p_short"},"g_simple":{"s":"G","n":"Complete simple sentences","std":"g_simple"},"g_kinds":{"s":"G","n":"Kinds of sentences","std":"g_kinds"},"g_contract":{"s":"G","n":"Contractions","std":"g_contract"},"g_possess":{"s":"G","n":"Possessive nouns","std":"g_possess"},"w_sources":{"s":"W","n":"Gather information from sources","std":"w_sources"},"w_facts":{"s":"W","n":"Facts and details","std":"w_facts"},"w_organize":{"s":"W","n":"Plan and organize","std":"w_organize"},"c_askq":{"s":"C","n":"Ask and answer questions","std":"c_askq"},"c_main":{"s":"C","n":"Main topic and key details","std":"c_main"},"c_features":{"s":"C","n":"Text features and images","std":"c_features"},"c_recount":{"s":"C","n":"Recount and retell stories","std":"c_recount"},"c_structure":{"s":"C","n":"Story structure and story elements","std":"c_structure"},"v_context":{"s":"V","n":"Use context clues","std":"v_context"}};const BANK=[{"k":"p_short","p":"Which word has the f sound spelled ph?","c":["graph","grab","gram","grass"],"a":0,"w":"In graph, the letters p and h work together to make the f sound."},{"k":"p_short","p":"Which word is spelled correctly?","c":["fetch","fech","fetsh","fettch"],"a":0,"w":"After a short vowel, the ch sound at the end is often spelled tch, as in fetch."},{"k":"p_short","p":"Which spelling finishes the sentence?","x":"The big rock would not ______.","c":["budge","buj","budj","bugde"],"a":0,"w":"After a short vowel, the j sound at the end is spelled dge, as in budge."},{"k":"p_short","p":"Which word begins with a blend?","c":["stand","shop","chest","this"],"a":0,"w":"In stand, you can hear both s and t. In sh, ch, and th, two letters make one new sound."},{"k":"p_short","p":"Which word has the short e sound, as in bed?","c":["chest","cheek","chase","chime"],"a":0,"w":"Chest has one e closed in by consonants, so it says short e."},{"k":"g_simple","p":"Which is a complete sentence?","c":["The frog jumped into the pond.","Jumped into the pond.","The frog in the pond.","Into the pond with a splash."],"a":0,"w":"It has a naming part (The frog) and a telling part (jumped into the pond)."},{"k":"g_simple","p":"Which group of words is NOT a complete sentence?","c":["The big red barn.","The cows eat hay.","Birds sing in the morning.","Mom bakes bread."],"a":0,"w":"The big red barn has a naming part, but it has no telling part."},{"k":"g_simple","p":"What is the naming part of this sentence?","x":"My little brother kicked the ball.","c":["My little brother","kicked the ball","the ball","kicked"],"a":0,"w":"The naming part tells who the sentence is about: my little brother."},{"k":"g_simple","p":"What is the telling part of this sentence?","x":"The busy bees buzzed around the flowers.","c":["buzzed around the flowers","The busy bees","the flowers","The busy bees buzzed"],"a":0,"w":"The telling part tells what the bees did: buzzed around the flowers."},{"k":"g_simple","p":"Which naming part completes the sentence?","x":"______ swim in the ocean.","c":["Dolphins","Splash and play","Very fast","In the waves"],"a":0,"w":"Dolphins tells who swims, so it is the naming part the sentence needs."},{"k":"g_kinds","p":"What kind of sentence is this?","x":"Where did you put my backpack?","c":["a question","a statement","an exclamation","not a sentence"],"a":0,"w":"It asks something and ends with a question mark, so it is a question."},{"k":"g_kinds","p":"Which end mark does this sentence need?","x":"The library opens at nine","c":[". (period)","? (question mark)","! (exclamation point)",", (comma)"],"a":0,"w":"This sentence tells a fact, so it is a statement. Statements end with a period."},{"k":"g_kinds","p":"Which sentence is a question?","c":["Can owls see in the dark?","Owls can see in the dark.","Owls hunt at night!","I saw an owl."],"a":0,"w":"A question asks something and ends with a question mark."},{"k":"g_kinds","p":"Which sentence is an exclamation?","c":["We won the big game!","We played a game.","Did we win the game?","The game is today."],"a":0,"w":"An exclamation shows strong feeling and ends with an exclamation point."},{"k":"g_kinds","p":"Which sentence has the correct end mark?","c":["Do spiders have eight legs?","Do spiders have eight legs.","Do spiders have eight legs!","Do spiders have eight legs,"],"a":0,"w":"This sentence asks something, so it needs a question mark."},{"k":"g_contract","p":"What is the contraction for do not?","c":["don't","dont","do'nt","d'not"],"a":0,"w":"Don't joins do and not. The apostrophe takes the place of the o in not."},{"k":"g_contract","p":"Which two words make the contraction we're?","c":["we are","we were","we will","we would"],"a":0,"w":"We're is short for we are. The apostrophe takes the place of the a."},{"k":"g_contract","p":"Which contraction completes the sentence?","x":"I ______ wait for the field trip!","c":["can't","cant","ca'nt","cann't"],"a":0,"w":"Can't is short for cannot. It needs an apostrophe where letters were left out."},{"k":"g_contract","p":"Which contraction is spelled correctly?","c":["isn't","is'nt","isnt","isn'ot"],"a":0,"w":"Isn't joins is and not. The apostrophe goes where the o in not was taken out."},{"k":"g_contract","p":"What two words make they'll?","c":["they will","they all","they tell","they are"],"a":0,"w":"They'll is short for they will. The apostrophe takes the place of wi."},{"k":"g_possess","p":"Which shows that the bone belongs to the dog?","c":["the dog's bone","the dogs bone","the dogs' bone","the dog bone's"],"a":0,"w":"For one owner, add an apostrophe and s: the dog's bone."},{"k":"g_possess","p":"Which word completes the sentence?","x":"Three girls hung up their coats. The ______ coats are on the hooks.","c":["girls'","girl's","girls","girls's"],"a":0,"w":"There are three girls. When a plural noun ends in s, just add an apostrophe: girls'."},{"k":"g_possess","p":"What does the bird's nest mean?","c":["the nest that belongs to one bird","the nest that belongs to many birds","many nests in a tree","a bird that sits in a nest"],"a":0,"w":"The apostrophe and s after bird show that one bird owns the nest."},{"k":"g_possess","p":"Which sentence uses a possessive noun correctly?","c":["Ben's bike has a flat tire.","Bens bike has a flat tire.","Ben's' bike has a flat tire.","Bens' bike has a flat tire."],"a":0,"w":"The bike belongs to Ben, so we add an apostrophe and s: Ben's."},{"k":"g_possess","p":"Which shows the toys that belong to the babies?","c":["the babies' toys","the baby's toys","the babies's toys","the babys' toys"],"a":0,"w":"Babies is plural and ends in s, so we just add an apostrophe: babies'."},{"k":"w_sources","p":"Which source would best help you learn what koalas eat?","c":["A book about koalas","A book about trains","A map of our town","A song about the ocean"],"a":0,"w":"A book about koalas will have facts about them, like what they eat."},{"k":"w_sources","p":"Which note is the best short way to save this fact?","x":"Fact from a book: Sea turtles lay their eggs in the sand on the beach.","c":["sea turtles: lay eggs in beach sand","turtles are so cool","sand is hot","fun beach trip"],"a":0,"w":"Good notes are short and keep the important words from the fact."},{"k":"w_sources","p":"What fact can Lena write down from the video?","x":"Lena watched a video about frogs. In the video, a tadpole slowly grew legs and lost its tail.","c":["Tadpoles grow legs as they change into frogs.","Frogs can fly over ponds.","Tadpoles grow feathers.","Frogs are born with fur."],"a":0,"w":"The video showed a tadpole growing legs, so that is a fact Lena learned from it."},{"k":"w_sources","p":"What fact can you gather from this picture?","x":"The picture shows a squirrel holding an acorn in its paws and burying it in the dirt.","c":["The squirrel is burying an acorn.","The squirrel is swimming in a lake.","The squirrel is eating a carrot.","The squirrel is asleep in a nest."],"a":0,"w":"The picture shows the squirrel putting an acorn in the dirt."},{"k":"w_sources","p":"Jay is writing about how to plant a seed. He planted beans with his grandpa last spring. Where can Jay get information?","c":["From his own memory of planting beans","From a story about a dragon","From a menu at a restaurant","From a poster about soccer"],"a":0,"w":"Writers can use what they remember from real life. Jay already planted beans, so he knows the steps."},{"k":"w_facts","p":"Which detail fits this topic?","x":"Topic: How sharks find food","c":["Sharks can smell blood in the water from far away.","My brother has a toy shark.","The beach has soft white sand.","Whales sing songs to each other."],"a":0,"w":"The topic is how sharks find food. A strong sense of smell helps them find it."},{"k":"w_facts","p":"Which sentence does NOT belong?","x":"Cactus plants grow in the desert. They store water in their thick stems. My favorite color is green. Their sharp spines protect them.","c":["My favorite color is green.","Cactus plants grow in the desert.","They store water in their thick stems.","Their sharp spines protect them."],"a":0,"w":"All the other sentences tell about cactus plants. A favorite color is off topic."},{"k":"w_facts","p":"Which detail best tells more about the topic sentence?","x":"Topic sentence: Firefighters have many jobs.","c":["They put out fires and help people who are hurt.","Fire trucks are often red.","I want a red bike.","My dad cooks on the grill."],"a":0,"w":"The topic is the jobs firefighters do. This detail names two of those jobs."},{"k":"w_facts","p":"Which detail would add the most to this paragraph?","x":"Elephants are huge animals. They are the biggest animals on land. ______","c":["Their big ears help them stay cool.","I saw a movie last night.","Mice are tiny animals.","My uncle drives a truck."],"a":0,"w":"This detail tells another fact about elephants, so it develops the topic."},{"k":"w_facts","p":"Which fact would help a report about the sun?","c":["The sun gives Earth light and heat.","I like to eat sunflower seeds.","My friend wears sunglasses.","Sunday is a day of the weekend."],"a":0,"w":"The other choices have the word \"sun\" in them, but only this one is a fact about the sun."},{"k":"w_organize","p":"In a piece about making a sandwich, which step goes first?","c":["Get out two slices of bread.","Eat the sandwich.","Cut the sandwich in half.","Put the top slice on."],"a":0,"w":"You need the bread before you can do any of the other steps."},{"k":"w_organize","p":"Which word belongs in Box 3 to keep the plan in order?","x":"Plan for a report on seasons:\nBox 1: Spring\nBox 2: Summer\nBox 3: ______\nBox 4: Winter","c":["Fall","Monday","Rain","Snowman"],"a":0,"w":"The seasons go spring, summer, fall, then winter."},{"k":"w_organize","p":"Which detail goes with this main point?","x":"Main point: Frogs are good jumpers.","c":["Their strong back legs push them far.","Frogs lay eggs in water.","Some frogs are bright green.","Frogs eat flies."],"a":0,"w":"The point is about jumping. Strong back legs explain how frogs jump."},{"k":"w_organize","p":"Which detail should go under Point 2?","x":"Point 1: What cats eat\nPoint 2: Where cats sleep","c":["Many cats nap in sunny spots.","Cats eat fish and meat.","Some cat food is crunchy.","Cats lick their bowls clean."],"a":0,"w":"Point 2 is about where cats sleep. Napping in sunny spots tells where."},{"k":"w_organize","p":"What should a writer do before writing a first draft?","c":["Plan the ideas and put them in order","Draw the final cover","Make the final neat copy","Share it with the whole school"],"a":0,"w":"Planning first helps a writer know what to say and in what order."},{"k":"c_askq","p":"Where did Lena and her dad go?","x":"Lena and her dad went to the lake on Saturday. They brought a red kite. The wind was strong, so the kite flew high above the trees. Lena laughed and held the string tight.","c":["to the lake","to the park","to the beach","to the zoo"],"a":0,"w":"The first sentence says they went to the lake."},{"k":"c_askq","p":"When does story hour start?","x":"The town library has a story hour every Tuesday. It starts at four o'clock. Kids sit on soft mats while Mr. Ortiz reads aloud. After the stories, each child may pick one book to take home.","c":["at four o'clock","at noon","at six o'clock","at nine o'clock"],"a":0,"w":"The text says story hour starts at four o'clock."},{"k":"c_askq","p":"Why don't mice hear owls coming?","x":"Most owls hunt at night. Their big eyes help them see in the dark. Their soft feathers let them fly without making noise. This way, mice do not hear them coming.","c":["Owls have soft feathers that make no noise.","Owls have big eyes that see well.","Owls hunt only during the day.","Mice sleep all night long."],"a":0,"w":"Soft feathers let owls fly quietly, so mice cannot hear them."},{"k":"c_askq","p":"How did Sam care for his seeds each day?","x":"Sam wanted to grow beans. He filled a cup with soil. He pushed three seeds into the dirt. He set the cup in a sunny window and gave it water every morning.","c":["He gave them water every morning.","He dug them up to look at them.","He moved them to a dark closet.","He planted new seeds each day."],"a":0,"w":"The text says Sam gave the cup water every morning."},{"k":"c_askq","p":"Which question does this text answer?","x":"Honeybees live together in a hive. The queen bee lays the eggs. Worker bees gather nectar from flowers and make honey. They also keep the hive clean.","c":["What do worker bees do?","How long do bees live?","What color are bee eggs?","Where do bees go in winter?"],"a":0,"w":"The text tells that worker bees gather nectar, make honey, and keep the hive clean."},{"k":"c_main","p":"What is the main topic?","x":"Beavers are busy builders. They cut down small trees with their strong teeth. They use the sticks and mud to build dams across streams. Behind a dam, beavers build a home called a lodge.","c":["how beavers build","what beavers eat","how streams flow","how trees grow"],"a":0,"w":"Every sentence tells about something beavers build, like dams and lodges."},{"k":"c_main","p":"Which detail from the text supports the main topic?","x":"Frogs can live on land and in water. In the water, they swim with their strong back legs. On land, they hop to get around.","c":["They swim with their strong back legs.","They are green or brown.","They eat flies and bugs.","They lay many eggs."],"a":0,"w":"The topic is how frogs live on land and in water. Swimming with strong legs tells how they get around in water."},{"k":"c_main","p":"What is this paragraph mostly about?","x":"Some animals sleep all winter. This is called hibernation. A groundhog digs a burrow and curls up inside. Its heart beats very slowly. It lives off its body fat until spring.","c":["animals that sleep all winter","animals that hunt for food","how spring begins","animals that fly south"],"a":0,"w":"The paragraph is about hibernation, or sleeping all winter. The groundhog is an example."},{"k":"c_main","p":"Which sentence tells the main idea?","x":"Firefighters do many jobs. They put out fires in homes and forests. They help people who are hurt in car crashes. They also visit schools to teach kids about fire safety.","c":["Firefighters do many jobs.","They put out fires in homes and forests.","They help people who are hurt.","They visit schools to teach kids."],"a":0,"w":"The first sentence tells the main idea. The other sentences are key details that name the jobs."},{"k":"c_main","p":"What is the central idea?","x":"Penguins are birds, but they cannot fly. Their wings work like flippers. Penguins use them to swim fast in the ocean. They dive deep to catch fish.","c":["Penguins are birds that swim instead of fly.","Penguins live where it is cold.","Fish swim fast in the ocean.","All birds can fly high."],"a":0,"w":"Each detail tells how penguins use their wings to swim, not to fly."},{"k":"c_features","p":"What does the heading tell you?","x":"Heading: How Seeds Travel\nSome seeds float on water. Some seeds stick to animal fur. Other seeds are carried by the wind.","c":["what the section is about","who wrote the book","what page you are on","what a word means"],"a":0,"w":"A heading tells what a section is about. This section is about how seeds travel."},{"k":"c_features","p":"Why is the word chrysalis in bold print?","x":"In a book about butterflies, one word is in bold print: \"A caterpillar makes a chrysalis.\" At the back of the book there is a glossary.","c":["It is an important word you can look up in the glossary.","It is the name of the author.","It is the title of the book.","It is a word that rhymes."],"a":0,"w":"Bold words are important words. You can find what they mean in the glossary."},{"k":"c_features","p":"What does the caption add?","x":"The picture shows a sea turtle swimming. The caption under it says: \"A green sea turtle can hold its breath for hours while it rests.\"","c":["a fact about the turtle in the picture","the name of the book","the page number","a list of other books"],"a":0,"w":"A caption tells about the picture. This one gives a fact about the turtle."},{"k":"c_features","p":"On which page should you start reading about fish?","x":"Table of Contents\nDogs .......... 2\nCats .......... 8\nFish .......... 14\nBirds .......... 20","c":["page 14","page 2","page 8","page 20"],"a":0,"w":"The table of contents shows that the part about fish starts on page 14."},{"k":"c_features","p":"How does the diagram help the reader?","x":"A diagram shows a plant. Labels point to its parts: flower, leaf, stem, and roots. The roots are drawn under the ground.","c":["It shows and names the parts of a plant.","It tells a story about a plant.","It shows how to cook a plant.","It lists books about plants."],"a":0,"w":"A diagram uses a picture and labels to show the parts of something."},{"k":"c_recount","p":"Which retells the story in order?","x":"Mia planted a sunflower seed in May. She watered it every day. By July, the plant was taller than her. In August, a big yellow flower opened, and birds came to eat the seeds.","c":["Mia planted a seed, watered it, it grew tall, and it bloomed.","The flower bloomed, Mia planted a seed, and it grew tall.","Birds ate seeds, Mia watered it, and she planted a seed.","Mia watered a flower, then planted a seed in May."],"a":0,"w":"The story goes from planting, to watering, to growing tall, to blooming."},{"k":"c_recount","p":"What happened in the middle?","x":"Owen's class went on a trip to the aquarium. First, they saw sharks in a big tank. Then they touched a starfish. At the end, they ate lunch by the dolphin pool.","c":["They touched a starfish.","They saw sharks.","They ate lunch.","They rode the bus home."],"a":0,"w":"First they saw sharks, then they touched a starfish, and last they ate lunch."},{"k":"c_recount","p":"How does the story end?","x":"Benny the bear woke up hungry. He walked to the river to catch fish, but the water was too fast. Then he smelled berries on a hill. He ate berries until his tummy was full.","c":["Benny eats berries until he is full.","Benny catches a big fish.","Benny wakes up hungry.","Benny falls asleep by the river."],"a":0,"w":"The last sentence tells the ending. Benny eats berries until he is full."},{"k":"c_recount","p":"Who are the characters, and what is the setting?","x":"On a snowy morning at the farm, Lily and her grandpa fed the cows. Then they cleared snow from the path. Afterward, they drank hot cocoa by the fire.","c":["Lily and Grandpa at a farm on a snowy morning","Lily and her mom at school on a sunny day","Grandpa and the cows at a beach","Lily and a friend in a city at night"],"a":0,"w":"The first sentence names the characters and tells where and when the story happens."},{"k":"c_recount","p":"What happens at the beginning?","x":"Pablo could not find his soccer cleats before the big game. He searched his room and the car. Finally, his sister found them on the porch. Pablo got to the field just in time.","c":["Pablo cannot find his cleats.","Pablo's sister finds the cleats.","Pablo gets to the field.","Pablo scores a goal."],"a":0,"w":"The story begins with Pablo's problem. He cannot find his cleats."},{"k":"c_structure","p":"What does this beginning tell the reader?","x":"Once there was a mouse named Pip who lived in a big red barn. Pip loved cheese more than anything.","c":["who the main character is and where he lives","how the story ends","how the problem gets solved","why the barn is red"],"a":0,"w":"A beginning often introduces the main character and the setting."},{"k":"c_structure","p":"How does the ending wrap up the story?","x":"Kim's kitten was missing all day. She searched the yard and called its name. At bedtime, she heard a tiny meow. The kitten was asleep in her laundry basket. Kim hugged it and smiled.","c":["Kim finds her kitten and is happy.","Kim starts looking for her kitten.","Kim gets a new kitten.","Kim calls her friend."],"a":0,"w":"The ending solves the problem. Kim finds the kitten and smiles."},{"k":"c_structure","p":"What is the problem in the story?","x":"Max wanted to build a sandcastle, but the sand was too dry. It kept falling apart. His sister showed him how to add water. Then the castle stood tall.","c":["The dry sand keeps falling apart.","Max's sister is too busy.","The castle is too tall.","Max has no bucket."],"a":0,"w":"Max's castle keeps falling apart because the sand is dry. That is the problem."},{"k":"c_structure","p":"How is the problem solved?","x":"The class fish tank was dirty, and the water looked green. The students made a plan. Each day, one student would help Ms. Ray clean the glass. Soon, the water was clear again.","c":["Students take turns helping clean the tank.","The fish are moved to a pond.","Ms. Ray buys a new tank.","The students add green water."],"a":0,"w":"The students take turns cleaning, and the water becomes clear."},{"k":"c_structure","p":"What is the setting?","x":"The waves crashed on the shore. Seagulls called overhead. Nina dug her toes into the warm sand and watched a crab scurry by.","c":["a beach","a forest","a city park","a farm"],"a":0,"w":"Waves, seagulls, sand, and a crab are clues that the story is at a beach."},{"k":"v_context","p":"What does drowsy mean?","x":"The puppy was so drowsy after playing that it curled up and fell asleep.","c":["sleepy","hungry","noisy","angry"],"a":0,"w":"The puppy curled up and fell asleep, so drowsy must mean sleepy."},{"k":"v_context","p":"What does famished mean?","x":"Sam was famished. He had not eaten since breakfast, and his stomach growled.","c":["very hungry","very tired","very cold","very happy"],"a":0,"w":"Sam had not eaten since breakfast and his stomach growled. Those clues show famished means very hungry."},{"k":"v_context","p":"Use the second sentence as a clue. What does narrow mean?","x":"The path was narrow. Only one person could walk on it at a time.","c":["not wide","very long","very muddy","not safe"],"a":0,"w":"Only one person could fit on the path at a time, so it was not wide."},{"k":"v_context","p":"What does survive mean in this sentence?","x":"A cactus can survive in the desert because it stores water in its thick stem.","c":["stay alive","grow flowers","get lost","dry up"],"a":0,"w":"The cactus stores water so it can keep living in the dry desert. Survive means stay alive."},{"k":"v_context","p":"What does fetch mean?","x":"Mom asked me to fetch the broom, so I ran to the closet and brought it back.","c":["go get and bring back","sweep the floor","hide away","break"],"a":0,"w":"I ran to get the broom and brought it back. That is what fetch means."}];const TOPICS=["","","","","","","","","",""];const PROGRAMS={"bnat":{"n":"Benchmark Advance 2022 or 2026","short":"Benchmark 2022/2026","units":[{"topic":"","weeks":[{"P":["p_short"],"G":["g_simple","g_kinds","g_contract","g_possess"],"W":["w_sources","w_facts","w_organize"],"C":["c_askq","c_main","c_features","c_recount","c_structure"],"V":["v_context"]}]},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""}]},"bfl":{"n":"Benchmark Advance Florida 2026","short":"Benchmark Florida 2026","units":[{"topic":"","weeks":[{"P":["p_short"],"G":["g_simple","g_kinds","g_contract","g_possess"],"W":["w_sources","w_facts","w_organize"],"C":["c_askq","c_main","c_features","c_recount","c_structure"],"V":["v_context"]}]},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""}]},"any":{"n":"Any curriculum (a typical grade 2 order)","short":"Grade 2 order","units":[{"topic":"","weeks":[{"P":["p_short"],"G":["g_simple","g_kinds","g_contract","g_possess"],"W":["w_sources","w_facts","w_organize"],"C":["c_askq","c_main","c_features","c_recount","c_structure"],"V":["v_context"]}]},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""}]}};const COMING=[];
</script>
<script>
const $ = id => document.getElementById(id);
const esc = s => String(s ?? "").replace(/[&<>"]/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));
const GR = (typeof GRADE !== "undefined") ? GRADE : 3;
/* storage names never change: Grade 3 keeps the original names so nobody loses progress */
const KEY = (window.MM && window.MM.demo && !window.MM.beta) ? (GR === 3 ? "mm-spiral-review-preview" : `mm-spiral-review-g${GR}-preview`) : (GR === 3 ? "mm-spiral-review-v1" : `mm-spiral-review-g${GR}-v1`);
let P = {grade:GR, prog:"bnat", unit:0, week:0, day:0, set:"ccss", show:true, time:0, retry:true, sound:true, own:{}, done:{}};
try { Object.assign(P, JSON.parse(localStorage.getItem(KEY) || "{}")); } catch(e) {}
const save = () => { try { localStorage.setItem(KEY, JSON.stringify(P)); } catch(e) {} };
if(!PROGRAMS[P.prog]) P.prog = "bnat";
const PR = () => PROGRAMS[P.prog], U = () => PR().units[P.unit];
const MM = window.MM || {}, DEMO = !!MM.demo;
const BETA = (typeof BETA_UNIT !== "undefined") ? BETA_UNIT : -1, OPEN = BETA >= 0 ? BETA : 0;
if(DEMO && P.unit !== OPEN){ P.unit = OPEN; P.week = 0; P.day = 0; }
if(DEMO && BETA < 0){ P.week = 0; }
/* ---------- the spiral engine: builds every day from the program's weekly skills ---------- */
const ORDER = ["P","G","W","C","V"], PLANS = {};
function plan(pid){
  if(PLANS[pid]) return PLANS[pid];
  if(typeof PRE !== "undefined") return PLANS[pid] = PROGRAMS[pid].units.map((u, i) => i === BETA ? PRE[pid] : null);
  const prog = PROGRAMS[pid], intro = {}, last = {}, used = {}, byK = {};
  BANK.forEach(q => (byK[q.k] = byK[q.k] || []).push(q));
  let t = 0;
  const out = prog.units.map((u, ui) => !u.weeks ? null : u.weeks.map((wk, wi) => {
    const gw = ui * 3 + wi;
    ORDER.forEach(s => wk[s].forEach(k => { if(intro[k] === undefined) intro[k] = gw; }));
    return [0,1,2,3,4].map(d => ORDER.map((s, si) => {
      const cur = wk[s], fresh = cur.filter(k => intro[k] === gw);
      const past = Object.keys(intro).filter(k => SKILLS[k].s === s && intro[k] < gw);
      const now = fresh.length ? fresh : cur;
      const nCur = Math.min(3, fresh.length + 1);   /* new skills show up in the last days of the week */
      const wantCur = d >= 5 - nCur;
      const pool = wantCur ? (now.length ? now : past) : (past.length ? past : now);
      const k = pool.slice().sort((a, b) => ((last[a] ?? -1) - (last[b] ?? -1)) || (pool.indexOf(a) - pool.indexOf(b)))[0];
      last[k] = t++;
      const list = byK[k], i = (used[k] = (used[k] ?? -1) + 1) % list.length;
      return Object.assign({}, list[i], {s, f: cur.includes(k) ? "This week" : `From Week ${intro[k] + 1}`});
    }));
  }));
  return PLANS[pid] = out;
}
const DAYS = () => plan(P.prog)[P.unit];
const SHAPES = ["▲","◆","●","■"];

/* ---------- scale the 1280x720 stage to the window ---------- */
function fit(){ const s = Math.min(innerWidth / 1280, innerHeight / 720); $("stage").style.transform = `translate(${(innerWidth - 1280 * s) / 2}px, ${(innerHeight - 720 * s) / 2}px) scale(${s})`; }
addEventListener("resize", fit); fit();

/* ---------- sound ---------- */
let ac = null;
function tone(seq){ if(!P.sound) return; try{ ac = ac || new (window.AudioContext || window.webkitAudioContext)(); seq.forEach(([f, t, d, type]) => { const o = ac.createOscillator(), g = ac.createGain(); o.type = type || "sine"; o.frequency.value = f; const s = ac.currentTime + t; g.gain.setValueAtTime(.0001, s); g.gain.exponentialRampToValueAtTime(.22, s + .02); g.gain.exponentialRampToValueAtTime(.0001, s + d); o.connect(g).connect(ac.destination); o.start(s); o.stop(s + d + .05); }); }catch(e){} }
const sRight = () => tone([[660,0,.25],[880,.1,.25],[1320,.2,.45]]);
const sWrong = () => tone([[220,0,.25,"triangle"],[180,.15,.35,"triangle"]]);
const sDone = () => tone([[523,0,.3],[659,.15,.3],[784,.3,.3],[1047,.45,.7]]);
const sTick = () => tone([[1000,0,.06,"square"]]);

/* ---------- confetti ---------- */
function confetti(n = 90){
  if(matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  const cv = $("confetti"), ctx = cv.getContext("2d"), cols = ["#77CDD0","#ED758A","#FBEA81","#C9B8F0","#A8DDA0","#397E83"];
  const bits = Array.from({length:n}, () => ({x:640 + (Math.random()-.5)*300, y:330, vx:(Math.random()-.5)*16, vy:-Math.random()*15-5, r:5+Math.random()*6, c:cols[Math.floor(Math.random()*cols.length)], a:Math.random()*6}));
  let f = 0; (function step(){ ctx.clearRect(0,0,1280,720); bits.forEach(b => { b.x += b.vx; b.y += b.vy; b.vy += .5; b.a += .2; ctx.save(); ctx.translate(b.x,b.y); ctx.rotate(b.a); ctx.fillStyle = b.c; ctx.fillRect(-b.r,-b.r/2,b.r*2,b.r); ctx.restore(); }); if(++f < 100) requestAnimationFrame(step); else ctx.clearRect(0,0,1280,720); })();
}

/* ---------- stable shuffle so the right answer is not always first ---------- */
function rng(seed){ let h = 2166136261; for(const ch of seed) h = Math.imul(h ^ ch.charCodeAt(0), 16777619); return () => { h ^= h << 13; h ^= h >>> 17; h ^= h << 5; return ((h >>> 0) % 10000) / 10000; }; }
function order(q, id){ const idx = q.c.map((_, i) => i); if(q.t === "tap") return idx; const r = rng(id); for(let i = idx.length - 1; i > 0; i--){ const j = Math.floor(r() * (i + 1)); [idx[i], idx[j]] = [idx[j], idx[i]]; } return idx; }

/* ---------- home ---------- */
const dayKey = (u, w, d) => `${P.prog}-${P.grade}-${u}-${w}-${d}`;
function renderHome(){
  const gl = (MM.grades || []).length > 1 ? `<button class="progbtn" id="gradeBtn">Grade ${GR} ⇄</button>` : `Grade ${GR}`;
  $("gradeLbl").innerHTML = `${gl} · <button class="progbtn" id="progBtn">${esc(PR().n)} ✎</button>`;
  $("verLine").textContent = `Version: October 7, 2026 (Grade ${GR}, all units)`;
  $("units").innerHTML = PR().units.map((u, i) => DEMO && i !== OPEN
    ? `<button class="unit locked" data-buy="1">U${i + 1}<small>🔒 Full year</small></button>`
    : `<button class="unit ${i === P.unit ? "on" : ""}" data-unit="${i}" ${u.weeks ? "" : "disabled"}>U${i + 1}<small>${u.weeks ? (DEMO ? (BETA >= 0 ? "Beta" : "Preview") : "Ready") : "Soon"}</small></button>`).join("");
  $("demoBar").hidden = !DEMO;
  if(BETA >= 0) $("demoBar").querySelector("span").innerHTML = `<b>Beta tester:</b> Unit ${BETA + 1} is open for you${MM.beta && MM.beta.until ? " until " + esc(MM.beta.until) : ""}. Thank you for testing!`;
  const u = U(), bench = P.prog !== "any";
  $("utopic").innerHTML = `<b>Unit ${P.unit + 1}</b> · Weeks ${P.unit*3 + 1} to ${P.unit*3 + 3} of the school year${bench && u.topic ? ` · ${esc(u.topic)}` : ""}`;
  $("weeks").innerHTML = (u.weeks || []).map((_, i) => `<button class="week ${i === P.week ? "on" : ""}" data-week="${i}">Week ${i + 1}<small>(week ${P.unit*3 + i + 1} of 30)</small></button>`).join("")
    + (DEMO && BETA < 0 ? `<button class="week locked" data-buy="1">Week 2 🔒</button><button class="week locked" data-buy="1">Week 3 🔒</button>` : "");
  const days = u.weeks ? DAYS()[P.week] : [];
  $("days").innerHTML = days.map((qs, i) => `<button class="day ${i === P.day ? "on" : ""}" data-day="${i}">Day ${i + 1}${P.done[dayKey(P.unit, P.week, i)] ? '<span class="done">✓ done</span>' : ""}<div class="strip">${qs.map(q => `<i style="background:${STRANDS[q.s].c}">${STRANDS[q.s].icon}</i>`).join("")}</div></button>`).join("");
  $("goBtn").textContent = `▶ Play Week ${P.week + 1}, Day ${P.day + 1}`;
  $("printWeekBtn").hidden = ![0,1,2,3,4].some(d => P.res && P.res[dayKey(P.unit, P.week, d)]);
  $("stdNote").innerHTML = P.show ? `Showing <b>${esc(SETS[P.set])}</b> on every slide · change in Settings ⚙` : `Standard panel is off · turn it on in Settings ⚙`;
}

/* ---------- play ---------- */
let S = null;   // current session
function startDay(){
  const qs = DAYS()[P.week][P.day];
  S = {qs, i:0, first:qs.map(() => null), tries:0, answered:false, timer:null, left:0};
  $("home").classList.remove("on"); $("done").classList.remove("on"); $("play").classList.add("on");
  showQ();
}
const stdKey = q => q.std || SKILLS[q.k].std;
function stdFor(q){
  const sk = STD[stdKey(q)];
  if(P.set === "own"){ const o = P.own[stdKey(q)] || {}; return {code:o.code || "", text:o.text || "", own:true}; }
  const [code, text] = sk[P.set] || sk.ccss; return {code, text};
}
function renderSide(q){
  const st = stdFor(q), sk = SKILLS[q.k];
  $("pbody").classList.toggle("nostd", !P.show);
  $("side").innerHTML = (P.show ? `<div class="std"><div class="lbl">Standard</div>${st.own
      ? `<input id="ownCode" value="${esc(st.code)}" placeholder="Type your code"><textarea id="ownText" placeholder="Type the standard (optional)">${esc(st.text)}</textarea><div class="sset">Saved for "${esc(STD[stdKey(q)].n)}" all year</div>`
      : `<div class="scode">${esc(st.code)}</div><div class="stext">${esc(st.text)}</div><div class="sset">${esc(SETS[P.set])}</div>`}</div>` : "")
    + `<div class="skill"><div class="lbl" style="margin:0">Skill</div><b>${esc(sk.n)}</b></div>
      <div class="tools"><button class="tool" id="revealBtn">👀 Show the answer</button><button class="tool" id="skipBtn">⏭ Skip this slide</button></div>`;
}
function showQ(){
  const q = S.qs[S.i], st = STRANDS[q.s], id = `${dayKey(P.unit, P.week, P.day)}-${S.i}`;
  S.ord = order(q, id); S.answered = false; S.tries = 0; clearInterval(S.timer);
  $("where").textContent = `Unit ${P.unit + 1} · Week ${P.week + 1} · Day ${P.day + 1}`;
  $("prog").innerHTML = S.qs.map((x, i) => `<div class="pip ${i === S.i ? "cur" : ""} ${S.first[i] !== null && i !== S.i ? "ok" : ""}" style="background:${STRANDS[x.s].c}" title="${STRANDS[x.s].n}">${STRANDS[x.s].icon}</div>`).join("");
  $("soundBtn").textContent = P.sound ? "🔊" : "🔇";
  let passage = "";
  if(Array.isArray(q.x)) passage = `<div class="two">${q.x.map(t => `<div class="passage"><h4>${esc(t.h)}</h4>${esc(t.t)}</div>`).join("")}</div>`;
  else if(q.x) passage = `<div class="passage ${q.x.includes("\n") ? "poem" : ""}">${esc(q.x)}</div>`;
  const longest = Math.max(...q.c.map(c => c.length));
  const size = longest > 44 ? "tiny" : longest > 30 ? "small" : "";
  const ansHTML = q.t === "tap"
    ? `<div class="taps">${q.c.map((w, i) => `<button class="tw" data-pick="${i}" style="animation-delay:${i*50}ms">${esc(w)}</button>`).join("")}</div>`
    : `<div class="answers">${S.ord.map((ci, k) => `<button class="ans a${k} ${size}" data-pick="${ci}" style="animation-delay:${120 + k*70}ms"><span class="shp">${SHAPES[k]}</span><span>${esc(q.c[ci])}</span></button>`).join("")}</div>`;
  const card = $("qcard");
  card.classList.remove("enter"); void card.offsetWidth; card.classList.add("enter");
  card.innerHTML = `<div class="qhead"><span class="badge" style="background:${st.c}">${st.icon} ${st.n}</span><span class="spiral">🌀 ${esc(q.f)}</span>${P.time ? `<div class="timer" id="timer"><svg viewBox="0 0 54 54"><circle cx="27" cy="27" r="23" fill="none" stroke="#EEF3F3" stroke-width="6"/><circle id="tring" cx="27" cy="27" r="23" fill="none" stroke="#ED758A" stroke-width="6" stroke-linecap="round" stroke-dasharray="144.5" stroke-dashoffset="0"/></svg><b id="tnum">${P.time}</b></div>` : ""}</div>
    ${passage}<div class="prompt">${esc(q.p)}</div>${ansHTML}
    <div class="feedback" id="fb"></div>`;
  fitCard();
  renderSide(q);
  if(P.time) startTimer();
}
/* shrink long passages so everything fits on the slide */
function fitCard(){
  const card = $("qcard"); let guard = 0;
  const pass = [...card.querySelectorAll(".passage")], pr = card.querySelector(".prompt");
  while(card.scrollHeight > card.clientHeight + 1 && guard++ < 12){
    pass.forEach(p => p.style.fontSize = (parseFloat(getComputedStyle(p).fontSize) - 1.5) + "px");
    pr.style.fontSize = Math.max(24, parseFloat(getComputedStyle(pr).fontSize) - 1.5) + "px";
  }
}
function startTimer(){
  S.left = P.time;
  S.timer = setInterval(() => {
    S.left--; const ring = $("tring"), num = $("tnum"); if(!ring) return clearInterval(S.timer);
    ring.style.strokeDashoffset = 144.5 * (1 - S.left / P.time); num.textContent = Math.max(0, S.left);
    if(S.left <= 3 && S.left > 0) sTick();
    if(S.left <= 0){ clearInterval(S.timer); num.textContent = "⏰"; }
  }, 1000);
}
function pick(ci, btn){
  if(S.answered) return;
  const q = S.qs[S.i];
  if(ci === q.a){
    S.answered = true; clearInterval(S.timer);
    if(S.first[S.i] === null) S.first[S.i] = S.tries === 0;
    btn.classList.add("right");
    document.querySelectorAll("[data-pick]").forEach(b => { b.disabled = true; if(b !== btn) b.classList.add("dim"); });
    solved(); sRight(); confetti();
    feedback(true, q.w);
  } else {
    S.tries++; if(S.first[S.i] === null) S.first[S.i] = false;
    btn.classList.add("wrong"); btn.disabled = true; sWrong();
    if(!P.retry){ reveal(false); return; }
    toast("Not quite. Try again!");
  }
}
function solved(){ const a = document.querySelector(".answers, .taps"); if(a) setTimeout(() => a.classList.add("solved"), 450); }
function toast(text){
  const old = document.querySelector(".toast"); if(old) old.remove();
  const t = document.createElement("div"); t.className = "toast"; t.textContent = text; $("qcard").appendChild(t);
  setTimeout(() => t.classList.add("out"), 1500); setTimeout(() => t.remove(), 1900);
}
function feedback(good, text){
  if(good){ const t = document.querySelector(".toast"); if(t) t.remove(); }
  const fb = $("fb"), last = S.i === S.qs.length - 1;
  fb.className = "feedback show " + (good ? "good" : "bad");
  fb.innerHTML = `<div class="fbig">${good ? ["Yes!","You got it!","Nice work!","Correct!","Way to go!"][S.i % 5] : "Oops!"}</div><div class="fwhy">${esc(text)}</div>${good ? `<button class="next" id="nextBtn">${last ? "Finish 🎉" : "Next ➜"}</button>` : ""}`;
}
function reveal(celebrate = true){
  const q = S.qs[S.i]; if(S.answered) return;
  if(S.first[S.i] === null) S.first[S.i] = false;
  const btn = document.querySelector(`[data-pick="${q.a}"]`);
  S.answered = true; clearInterval(S.timer);
  btn.classList.add("right");
  document.querySelectorAll("[data-pick]").forEach(b => { b.disabled = true; if(b !== btn) b.classList.add("dim"); });
  solved(); if(celebrate) sRight();
  feedback(true, q.w);
}
function next(){
  if(S.i < S.qs.length - 1){ S.i++; showQ(); return; }
  finish();
}
function finish(){
  clearInterval(S.timer);
  const key = dayKey(P.unit, P.week, P.day);
  P.done[key] = true;
  P.res = P.res || {};
  P.res[key] = {date:new Date().toISOString(), unit:P.unit, week:P.week, day:P.day, items:S.qs.map((q, i) => ({s:q.s, k:q.k, std:stdKey(q), p:q.p, ans:q.c[q.a], first:S.first[i] === true, f:q.f}))};
  S.played = {unit:P.unit, week:P.week, day:P.day, key};
  /* open on the next day next time */
  if(P.day < 4) P.day++; else if(P.week < U().weeks.length - 1){ P.week++; P.day = 0; }
  save();
  const score = S.first.filter(x => x === true).length;
  const msg = score === 5 ? "Perfect! Every answer on the first try!" : score >= 3 ? "Great thinking today!" : "Good practice! These skills will come back again.";
  const lastDay = !DEMO && S.played.day === 4 && S.played.week === U().weeks.length - 1;
  $("play").classList.remove("on"); const d = $("done"); d.classList.add("on");
  d.innerHTML = `<h1 class="dtitle">${score === 5 ? "Spiral superstars! 🌟" : "Day " + (S.played.day + 1) + " done!"}</h1>
    <div class="stars">${S.first.map((x, i) => `<span class="${x ? "on" : ""}" style="animation-delay:${200 + i*150}ms">⭐</span>`).join("")}</div>
    <div class="dsub">${score} of 5 on the first try · ${msg}</div>
    <div class="dlist">${S.qs.map((q, i) => `<div class="dli"><div class="ic">${STRANDS[q.s].icon}</div><b>${esc(SKILLS[q.k].n)}</b><em>${S.first[i] ? "First try" : "Practiced"} · ${esc(q.f)}</em></div>`).join("")}</div>
    <div class="drow"><button class="ghostb" id="againBtn">↺ Play again</button>${lastDay ? "" : `<button class="go" id="nextDayBtn">${DEMO && S.played.day === 4 && (BETA < 0 || S.played.week === 2) ? (BETA < 0 ? "Unlock Week 2 ➜" : "Unlock the full year ➜") : "Next day ➜"}</button>`}<button class="ghostb" id="home2Btn">⌂ All days</button></div>
    <div class="drow" style="margin-top:14px"><button class="tool" id="printDayBtn" style="width:auto">🖨 Print today's results</button></div>`;
  sDone(); setTimeout(() => confetti(160), 250);
}
/* ---------- black and white results printout ---------- */
function codeFor(stdk){ if(P.set === "own") return (P.own[stdk] || {}).code || ""; const sk = STD[stdk]; return (sk[P.set] || sk.ccss)[0]; }
function printResults(keys, label){
  const days = keys.map(k => P.res[k]).filter(Boolean); if(!days.length) return;
  const mark = b => b ? "✓" : "○";
  const fmt = iso => new Date(iso).toLocaleDateString(undefined, {weekday:"short", month:"short", day:"numeric"});
  let body = "";
  if(days.length > 1){
    const bySkill = {};
    days.forEach(d => d.items.forEach(it => { const b = bySkill[it.k] = bySkill[it.k] || {s:it.s, std:it.std, n:0, ok:0}; b.n++; if(it.first) b.ok++; }));
    body += `<h2>The week at a glance</h2><table><tr><th>Day</th>${ORDER.map(s => `<th>${STRANDS[s].n}</th>`).join("")}<th>First try</th></tr>
      ${days.map(d => `<tr><td>Day ${d.day + 1}<br><small>${fmt(d.date)}</small></td>${ORDER.map(s => { const it = d.items.find(x => x.s === s); return `<td class="c">${it ? mark(it.first) : ""}</td>`; }).join("")}<td class="c">${d.items.filter(x => x.first).length} of 5</td></tr>`).join("")}</table>
      <h2>Skills practiced</h2><table><tr><th>Area</th><th>Skill</th><th>Standard</th><th>Practiced</th><th>First try</th></tr>
      ${Object.entries(bySkill).sort((a, b) => ORDER.indexOf(a[1].s) - ORDER.indexOf(b[1].s)).map(([k, b]) => `<tr><td>${STRANDS[b.s].n}</td><td>${esc(SKILLS[k].n)}</td><td>${esc(codeFor(b.std))}</td><td class="c">${b.n}</td><td class="c">${b.ok} of ${b.n}</td></tr>`).join("")}</table>`;
  }
  body += days.map(d => `<h2>Day ${d.day + 1} · ${fmt(d.date)} · ${d.items.filter(x => x.first).length} of 5 on the first try</h2>
    <table><tr><th>Area</th><th>Skill</th><th>Standard</th><th>Question</th><th>Answer</th><th>First try</th></tr>
    ${d.items.map(it => `<tr><td>${STRANDS[it.s].n}<br><small>${esc(it.f)}</small></td><td>${esc(SKILLS[it.k].n)}</td><td>${esc(codeFor(it.std))}</td><td>${esc(it.p)}</td><td>${esc(it.ans)}</td><td class="c big">${mark(it.first)}</td></tr>`).join("")}</table>`).join("");
  const html = `<!doctype html><html><head><meta charset="utf-8"><title>Spiral Review Results</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap">
<style>body{font-family:Outfit,Arial,sans-serif;color:#000;margin:28px;font-size:12.5px}h1{font-size:22px;margin:0}p.sub{margin:4px 0 2px}p.key{margin:0 0 10px;color:#333}h2{font-size:15px;margin:18px 0 6px;border-bottom:1.5px solid #000;padding-bottom:3px}
table{width:100%;border-collapse:collapse;page-break-inside:avoid}th,td{border:1px solid #000;padding:5px 6px;text-align:left;vertical-align:top}th{background:#eee;font-weight:600}td.c{text-align:center}td.big{font-size:16px}small{color:#333}
.foot{margin-top:16px;font-size:11px;display:flex;justify-content:space-between}@page{margin:.5in}@media print{body{margin:0}th{background:#eee!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}}</style></head>
<body><h1>Daily Spiral Review Results</h1><p class="sub"><b>Grade ${GR} · ${esc(PR().n)} · ${esc(label)}</b> · Standards: ${esc(SETS[P.set])}</p>
<p class="key">✓ = the class picked the right answer on the first try &nbsp; ○ = practiced (needed another try, or the answer was shown)</p>${body}
<div class="foot"><span>Class: ______________________</span><span>Markers and Minions</span></div>
<script>window.onload=()=>setTimeout(()=>window.print(),400)<\/script></body></html>`;
  const url = URL.createObjectURL(new Blob([html], {type:"text/html"}));
  const w = window.open(url, "_blank");
  if(!w){ const a = document.createElement("a"); a.href = url; a.download = "Spiral Review Results.html"; a.click(); }
}
/* owner only: switch between the owner view and what visitors see */
if(MM.admin){ const l = document.createElement("a"); l.className = "ownerlink"; l.href = MM.admin.url; l.textContent = MM.admin.label;
  l.style.cssText = "position:fixed;left:12px;bottom:10px;z-index:50;font:600 13px Outfit,sans-serif;color:#397E83;background:#fff;border:1px solid #cfe5e6;border-radius:999px;padding:6px 12px;text-decoration:none";
  document.body.appendChild(l); }
function openGrades(){
  $("gradeList").innerHTML = MM.grades.map(g => `<button class="go" style="margin:6px" data-grade="${esc(g.url)}">Grade ${g.g}${g.owned ? "" : " (free preview)"}${g.g === GR ? " ✓" : ""}</button>`).join("");
  $("gradeDlg").classList.add("on");
}
function openBuy(){
  if(BETA >= 0) $("buyDlg").querySelector("p").textContent = `Thanks for testing Unit ${BETA + 1}! The full Daily Spiral Review has five slides for every day of the school year: all 10 units, 150 days, with printable results and your standards on every slide.`;
  $("buyLink").href = MM.buy || "#"; $("loginLink").href = MM.login || "#"; $("loginLink").parentElement.hidden = !MM.login || !!MM.loggedIn;
  $("buyDlg").classList.add("on");
}
function goHome(){ clearInterval(S && S.timer); $("play").classList.remove("on"); $("done").classList.remove("on"); $("home").classList.add("on"); renderHome(); }

/* ---------- settings ---------- */
function opt(id, list, cur, set){ $(id).innerHTML = list.map(([v, n]) => `<button class="${String(v) === String(cur) ? "on" : ""}" data-v="${v}">${n}</button>`).join(""); $(id).onclick = e => { const b = e.target.closest("button"); if(!b) return; set(b.dataset.v); save(); renderSettings(); }; }
function renderSettings(){
  opt("optProg", Object.entries(PROGRAMS).map(([k, v]) => [k, v.n]), P.prog, v => { P.prog = v; P.week = 0; P.day = 0; if(!PROGRAMS[v].units[P.unit].weeks) P.unit = 0; if(v === "bfl" && P.set === "ccss") P.set = "best"; });

  opt("optSet", Object.entries(SETS), P.set, v => P.set = v);
  $("ownNote").textContent = P.set === "own" ? "Type your own code on the standard panel of any slide. It stays with that skill all year, so you only type it once." : "Teaching in another state? Choose My own standards and type your codes.";
  opt("optShow", [["true","On"],["false","Off"]], P.show, v => P.show = v === "true");
  opt("optTime", [[0,"Off"],[10,"10 seconds"],[20,"20 seconds"],[30,"30 seconds"]], P.time, v => P.time = +v);
  opt("optRetry", [["true","Let them try again"],["false","Show the right answer"]], P.retry, v => P.retry = v === "true");
  opt("optSound", [["true","On"],["false","Off"]], P.sound, v => P.sound = v === "true");
}

/* ---------- events ---------- */
document.addEventListener("click", e => {
  const b = e.target.closest("button"); if(!b) return;
  if(b.dataset.buy){ openBuy(); return; }
  if(b.id === "gradeBtn"){ openGrades(); return; }
  if(b.dataset.grade){ location.href = b.dataset.grade; return; }
  if(b.dataset.unit){ P.unit = +b.dataset.unit; P.week = 0; P.day = 0; save(); renderHome(); return; }
  if(b.dataset.week){ P.week = +b.dataset.week; P.day = 0; save(); renderHome(); return; }
  if(b.dataset.day){ P.day = +b.dataset.day; save(); renderHome(); return; }
  if(b.dataset.pick !== undefined){ pick(+b.dataset.pick, b); return; }
  if(b.dataset.close !== undefined){ b.closest(".dlg").classList.remove("on"); renderHome(); if(S && $("play").classList.contains("on")) renderSide(S.qs[S.i]); return; }
  switch(b.id){
    case "goBtn": startDay(); break;
    case "nextBtn": next(); break;
    case "revealBtn": reveal(); break;
    case "skipBtn": if(S.first[S.i] === null) S.first[S.i] = false; next(); break;
    case "homeBtn": case "home2Btn": goHome(); break;
    case "againBtn": Object.assign(P, {unit:S.played.unit, week:S.played.week, day:S.played.day}); save(); startDay(); break;
    case "nextDayBtn": if(DEMO && S.played.day === 4 && (BETA < 0 || S.played.week === 2)){ openBuy(); break; } startDay(); break;
    case "printDayBtn": printResults([S.played.key], `Unit ${S.played.unit + 1} · Week ${S.played.week + 1} · Day ${S.played.day + 1}`); break;
    case "printWeekBtn": printResults([0,1,2,3,4].map(d => dayKey(P.unit, P.week, d)).filter(k => P.res && P.res[k]), `Unit ${P.unit + 1} · Week ${P.week + 1}`); break;
    case "bkSave": {
      const day = new Date().toISOString().slice(0,10);
      const a = document.createElement("a"); a.href = URL.createObjectURL(new Blob([JSON.stringify({type:"markers-and-minions-spiral-review", saved:new Date().toISOString(), data:P})], {type:"application/json"}));
      a.download = `My Spiral Review progress ${day}.json`; a.click();
      $("bkMsg").textContent = `Saved to your Downloads folder. Keep it in Google Drive or email it to yourself.`; break; }
    case "bkOpen": $("bkFile").click(); break;
    case "setBtn": case "progBtn": $("bkMsg").textContent = ""; renderSettings(); $("setDlg").classList.add("on"); break;
    case "helpBtn": $("helpDlg").classList.add("on"); break;
    case "soundBtn": P.sound = !P.sound; save(); b.textContent = P.sound ? "🔊" : "🔇"; break;
    case "fsBtn": case "fsBtn2": toggleFS(); break;
  }
});
$("bkFile").addEventListener("change", e => {
  const f = e.target.files[0]; if(!f) return;
  const rd = new FileReader();
  rd.onload = () => {
    try { const d = JSON.parse(rd.result); if(d.type !== "markers-and-minions-spiral-review" || !d.data) throw 0;
      Object.assign(P, d.data); if(!PROGRAMS[P.prog]) P.prog = "bnat"; save(); renderSettings(); renderHome();
      $("bkMsg").textContent = "Your progress is back. You're on Week " + (P.week + 1) + ", Day " + (P.day + 1) + ".";
    } catch(err) { $("bkMsg").textContent = "That file isn't a Spiral Review backup."; }
    e.target.value = "";
  };
  rd.readAsText(f);
});
document.addEventListener("input", e => {
  if(!S) return; const q = S.qs[S.i];
  if(e.target.id === "ownCode" || e.target.id === "ownText"){ P.own[stdKey(q)] = {code:$("ownCode").value, text:$("ownText").value}; save(); }
});
function toggleFS(){ if(document.fullscreenElement) document.exitFullscreen().catch(() => {}); else document.documentElement.requestFullscreen().catch(() => {}); }
document.addEventListener("keydown", e => {
  if(e.target.matches("input,textarea")) return;
  if(e.key === "f" || e.key === "F"){ toggleFS(); return; }
  if(!$("play").classList.contains("on")) return;
  if(["1","2","3","4"].includes(e.key)){ const btns = [...document.querySelectorAll("[data-pick]")]; const b = btns[+e.key - 1]; if(b && !b.disabled) pick(+b.dataset.pick, b); }
  if((e.key === "Enter" || e.key === "ArrowRight") && S.answered) next();
  if(e.key === "a" || e.key === "A") reveal();
});
renderHome();
</script>
</body></html>
