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
const GRADE = 2;
/* Daily Spiral Review content, Grade 2. All passages and questions are original. */
const STRANDS = {
  P:{n:"Spelling & Phonics", icon:"🔤", c:"#77CDD0"},
  G:{n:"Grammar", icon:"✏️", c:"#FBEA81"},
  W:{n:"Writing", icon:"📝", c:"#F297AE"},
  C:{n:"Comprehension", icon:"📖", c:"#C9B8F0"},
  V:{n:"Vocabulary", icon:"🔍", c:"#A8DDA0"}
};
const SETS = {ccss:"Common Core", best:"Florida B.E.S.T.", teks:"Texas TEKS", own:"My own standards"};
const STD = {
 "p_short": {
  "n": "Short vowels, blends and digraphs",
  "ccss": [
   "RF.2.3a",
   "Distinguish long and short vowels when reading regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.2.F.1.3b",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: b. Decode regularly spelled two-syllable words with long and short vowels."
  ],
  "teks": [
   "2.2(B)(i)",
   "Decoding words with short, long, or variant vowels, trigraphs, and blends."
  ]
 },
 "p_syll": {
  "n": "Closed and open syllables",
  "ccss": [
   "RF.2.3c",
   "Decode regularly spelled two-syllable words with long vowels."
  ],
  "best": [
   "ELA.2.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: c. Decode words with open (e.g., hi, baby, moment) and closed (e.g., bag, sunshine, chop) syllables and consonant -le (e.g., purple, circle, stumble)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_longa": {
  "n": "Long a spellings",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_longo": {
  "n": "Long o spellings",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_longe": {
  "n": "Long e spellings",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_longi": {
  "n": "Long i spellings",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_longu": {
  "n": "Long u spellings",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_ar": {
  "n": "r controlled ar",
  "ccss": [
   "L.2.2d",
   "Generalize learned spelling patterns when writing words (e.g., cage → badge; boy → boil)."
  ],
  "best": [
   "ELA.2.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_er": {
  "n": "r controlled er, ir, ur",
  "ccss": [
   "L.2.2d",
   "Generalize learned spelling patterns when writing words (e.g., cage → badge; boy → boil)."
  ],
  "best": [
   "ELA.2.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_or": {
  "n": "r controlled or, oar, ore",
  "ccss": [
   "L.2.2d",
   "Generalize learned spelling patterns when writing words (e.g., cage → badge; boy → boil)."
  ],
  "best": [
   "ELA.2.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_ear": {
  "n": "r controlled ear, eer, ere",
  "ccss": [
   "L.2.2d",
   "Generalize learned spelling patterns when writing words (e.g., cage → badge; boy → boil)."
  ],
  "best": [
   "ELA.2.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_air": {
  "n": "r controlled air, are, ear, ere",
  "ccss": [
   "L.2.2d",
   "Generalize learned spelling patterns when writing words (e.g., cage → badge; boy → boil)."
  ],
  "best": [
   "ELA.2.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_vce": {
  "n": "VCe syllables",
  "ccss": [
   "RF.2.3a",
   "Distinguish long and short vowels when reading regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.2.F.1.3b",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: b. Decode regularly spelled two-syllable words with long and short vowels."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_cle": {
  "n": "Consonant le syllables",
  "ccss": [
   "L.2.2d",
   "Generalize learned spelling patterns when writing words (e.g., cage → badge; boy → boil)."
  ],
  "best": [
   "ELA.2.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: c. Decode words with open (e.g., hi, baby, moment) and closed (e.g., bag, sunshine, chop) syllables and consonant -le (e.g., purple, circle, stumble)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_oi": {
  "n": "Vowel teams oi and oy",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_ou": {
  "n": "Vowel teams ou and ow",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_longoo": {
  "n": "The oo sound in too",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_shortoo": {
  "n": "The oo sound in book",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_aw": {
  "n": "The aw sound: a, al, aw, au",
  "ccss": [
   "RF.2.3b",
   "Know spelling-sound correspondences for additional common vowel teams."
  ],
  "best": [
   "ELA.2.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Decode words with variable vowel teams (e.g., oo, ea, ou) and vowel diphthongs (e.g., oi, oy, ow)."
  ],
  "teks": [
   "2.2(C)(i)",
   "Spelling one-syllable and multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_compound": {
  "n": "Compound words",
  "ccss": [
   "L.2.2d",
   "Generalize learned spelling patterns when writing words (e.g., cage → badge; boy → boil)."
  ],
  "best": [
   "ELA.2.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."
  ],
  "teks": [
   "2.2(C)(iii)",
   "Spelling compound words, contractions, and common abbreviations."
  ]
 },
 "p_inflect": {
  "n": "Endings ed and ing with spelling changes",
  "ccss": [
   "RF.2.3d",
   "Decode words with common prefixes and suffixes."
  ],
  "best": [
   "ELA.2.F.1.3d",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: d. Decode words with common prefixes and suffixes."
  ],
  "teks": [
   "2.2(C)(vi)",
   "Spelling words with prefixes, including un-, re-, and dis-, and inflectional endings, including -s, -es, -ed, -ing, -er, and -est."
  ]
 },
 "p_related": {
  "n": "Related root words",
  "ccss": [
   "L.2.4c",
   "Use a known root word as a clue to the meaning of an unknown word with the same root (e.g., addition, additional)."
  ],
  "best": [
   "ELA.2.V.1.2",
   "Identify and use base words and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "2.2(C)(iv)",
   "Spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_irrplural": {
  "n": "Spelling irregular plurals",
  "ccss": [
   "L.2.1b",
   "Form and use frequently occurring irregular plural nouns (e.g., feet, children, teeth, mice, fish)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "p_eror": {
  "n": "Suffixes er and or",
  "ccss": [
   "RF.2.3d",
   "Decode words with common prefixes and suffixes."
  ],
  "best": [
   "ELA.2.F.1.3d",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: d. Decode words with common prefixes and suffixes."
  ],
  "teks": [
   "2.2(C)(vi)",
   "Spelling words with prefixes, including un-, re-, and dis-, and inflectional endings, including -s, -es, -ed, -ing, -er, and -est."
  ]
 },
 "p_erest": {
  "n": "Suffixes er and est",
  "ccss": [
   "RF.2.3d",
   "Decode words with common prefixes and suffixes."
  ],
  "best": [
   "ELA.2.F.1.3d",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: d. Decode words with common prefixes and suffixes."
  ],
  "teks": [
   "2.2(C)(vi)",
   "Spelling words with prefixes, including un-, re-, and dis-, and inflectional endings, including -s, -es, -ed, -ing, -er, and -est."
  ]
 },
 "p_yly": {
  "n": "Suffixes y and ly",
  "ccss": [
   "RF.2.3d",
   "Decode words with common prefixes and suffixes."
  ],
  "best": [
   "ELA.2.F.1.3d",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: d. Decode words with common prefixes and suffixes."
  ],
  "teks": [
   "2.3(C)",
   "Identify the meaning of and use words with affixes un-, re-, -ly, -er, and -est (comparative and superlative), and -ion/tion/sion."
  ]
 },
 "p_schwa": {
  "n": "Schwa a",
  "ccss": [
   "RF.2.3e",
   "Identify words with inconsistent but common spelling-sound correspondences."
  ],
  "best": [
   "ELA.2.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."
  ],
  "teks": [
   "2.2(C)(iv)",
   "Spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_silent": {
  "n": "Silent letters gn, kn, wr, mb",
  "ccss": [
   "RF.2.3e",
   "Identify words with inconsistent but common spelling-sound correspondences."
  ],
  "best": [
   "ELA.2.F.1.3e",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: e. Decode words with silent letter combinations (e.g., knight, comb, island, ghost)."
  ],
  "teks": [
   "2.2(C)(ii)",
   "Spelling words with silent letters such as knife and gnat."
  ]
 },
 "p_possess": {
  "n": "Spelling possessives",
  "ccss": [
   "L.2.2c",
   "Use an apostrophe to form contractions and frequently occurring possessives."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(xi)",
   "Edit drafts using standard English conventions, including correct spelling of words with grade-appropriate orthographic patterns and rules and high-frequency words."
  ]
 },
 "p_prefix": {
  "n": "Prefixes un, re, dis",
  "ccss": [
   "RF.2.3d",
   "Decode words with common prefixes and suffixes."
  ],
  "best": [
   "ELA.2.F.1.3d",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: d. Decode words with common prefixes and suffixes."
  ],
  "teks": [
   "2.2(C)(vi)",
   "Spelling words with prefixes, including un-, re-, and dis-, and inflectional endings, including -s, -es, -ed, -ing, -er, and -est."
  ]
 },
 "p_fulless": {
  "n": "Suffixes ful and less",
  "ccss": [
   "RF.2.3d",
   "Decode words with common prefixes and suffixes."
  ],
  "best": [
   "ELA.2.F.1.3d",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: d. Decode words with common prefixes and suffixes."
  ],
  "teks": [
   "2.2(C)(iv)",
   "Spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "g_simple": {
  "n": "Complete simple sentences",
  "ccss": [
   "L.2.1f",
   "Produce, expand, and rearrange complete simple and compound sentences (e.g., The boy watched the movie; The little boy watched the movie; The action movie was watched by the little boy)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(i)",
   "Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."
  ]
 },
 "g_kinds": {
  "n": "Kinds of sentences",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(x)",
   "Edit drafts using standard English conventions, including end punctuation, apostrophes in contractions, and commas with items in a series and in dates."
  ]
 },
 "g_contract": {
  "n": "Contractions",
  "ccss": [
   "L.2.2c",
   "Use an apostrophe to form contractions and frequently occurring possessives."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(x)",
   "Edit drafts using standard English conventions, including end punctuation, apostrophes in contractions, and commas with items in a series and in dates."
  ]
 },
 "g_possess": {
  "n": "Possessive nouns",
  "ccss": [
   "L.2.2c",
   "Use an apostrophe to form contractions and frequently occurring possessives."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_caps": {
  "n": "Capitalize proper nouns",
  "ccss": [
   "L.2.2a",
   "Capitalize holidays, product names, and geographic names."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_quote": {
  "n": "Quotation marks",
  "ccss": [
   "L.2.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_irrpast": {
  "n": "Irregular past tense verbs",
  "ccss": [
   "L.2.1d",
   "Form and use the past tense of frequently occurring irregular verbs (e.g., sat, hid, told)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(ii)",
   "Edit drafts using standard English conventions, including past, present, and future verb tense."
  ]
 },
 "g_tenses": {
  "n": "Present and past tense verbs",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(ii)",
   "Edit drafts using standard English conventions, including past, present, and future verb tense."
  ]
 },
 "g_linking": {
  "n": "Linking verbs",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(ii)",
   "Edit drafts using standard English conventions, including past, present, and future verb tense."
  ]
 },
 "g_plural": {
  "n": "Singular and plural nouns",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_irrplural": {
  "n": "Irregular plural nouns",
  "ccss": [
   "L.2.1b",
   "Form and use frequently occurring irregular plural nouns (e.g., feet, children, teeth, mice, fish)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_collective": {
  "n": "Collective nouns",
  "ccss": [
   "L.2.1a",
   "Use collective nouns (e.g., group)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_reflexive": {
  "n": "Reflexive pronouns",
  "ccss": [
   "L.2.1c",
   "Use reflexive pronouns (e.g., myself, ourselves)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including subjective, objective, and possessive cases."
  ]
 },
 "g_pronoun": {
  "n": "Subject and object pronouns",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including subjective, objective, and possessive cases."
  ]
 },
 "g_adjadv": {
  "n": "Adjectives and adverbs",
  "ccss": [
   "L.2.1e",
   "Use adjectives and adverbs, and choose between them depending on what is to be modified."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(iv)",
   "Edit drafts using standard English conventions, including adjectives, including articles."
  ]
 },
 "g_interj": {
  "n": "Interjections",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_compound": {
  "n": "Compound sentences",
  "ccss": [
   "L.2.1f",
   "Produce, expand, and rearrange complete simple and compound sentences (e.g., The boy watched the movie; The little boy watched the movie; The action movie was watched by the little boy)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(viii)",
   "Edit drafts using standard English conventions, including coordinating conjunctions to form compound subjects and predicates."
  ]
 },
 "g_series": {
  "n": "Commas in a series",
  "ccss": [
   "L.2.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(x)",
   "Edit drafts using standard English conventions, including end punctuation, apostrophes in contractions, and commas with items in a series and in dates."
  ]
 },
 "g_consist": {
  "n": "Keep verb tense the same",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(ii)",
   "Edit drafts using standard English conventions, including past, present, and future verb tense."
  ]
 },
 "g_sva": {
  "n": "Subject and verb agreement",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(i)",
   "Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."
  ]
 },
 "g_frag": {
  "n": "Fragments and run ons",
  "ccss": [
   "L.2.1f",
   "Produce, expand, and rearrange complete simple and compound sentences (e.g., The boy watched the movie; The little boy watched the movie; The action movie was watched by the little boy)."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(i)",
   "Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."
  ]
 },
 "g_address": {
  "n": "Commas in direct address",
  "ccss": [
   "L.2.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_lettercomma": {
  "n": "Commas in letters",
  "ccss": [
   "L.2.2b",
   "Use commas in greetings and closings of letters."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(ix)",
   "Edit drafts using standard English conventions, including capitalization of months, days of the week, and the salutation and conclusion of a letter."
  ]
 },
 "g_perfect": {
  "n": "Perfect verb tenses",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(ii)",
   "Edit drafts using standard English conventions, including past, present, and future verb tense."
  ]
 },
 "g_progressive": {
  "n": "Progressive verb tenses",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(ii)",
   "Edit drafts using standard English conventions, including past, present, and future verb tense."
  ]
 },
 "g_formal": {
  "n": "Formal and informal English",
  "ccss": [
   "L.2.3a",
   "Compare formal and informal uses of English."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(C)",
   "Revise drafts by adding, deleting, or rearranging words, phrases, or sentences."
  ]
 },
 "g_prep": {
  "n": "Prepositions and prepositional phrases",
  "ccss": [
   "L.2.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.2.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "2.11(D)(vi)",
   "Edit drafts using standard English conventions, including prepositions and prepositional phrases."
  ]
 },
 "w_sources": {
  "n": "Gather information from sources",
  "ccss": [
   "W.2.8",
   "Recall information from experiences or gather information from provided sources to answer a question."
  ],
  "best": [
   "ELA.2.C.4.1",
   "Participate in research to gather information to answer a question about a single topic using multiple sources."
  ],
  "teks": [
   "2.13(C)",
   "Identify and gather relevant sources and information to answer the questions."
  ]
 },
 "w_facts": {
  "n": "Facts and details",
  "ccss": [
   "W.2.2",
   "Write informative/explanatory texts in which they introduce a topic, use facts and definitions to develop points, and provide a concluding statement or section."
  ],
  "best": [
   "ELA.2.C.1.4",
   "Write expository texts about a topic, using a source, providing an introduction, facts, transitions, and a conclusion."
  ],
  "teks": [
   "2.11(B)(ii)",
   "Develop drafts into a focused piece of writing by developing an idea with specific and relevant details."
  ]
 },
 "w_organize": {
  "n": "Plan and organize",
  "ccss": [
   "W.2.5",
   "With guidance and support from adults and peers, focus on a topic and strengthen writing as needed by revising and editing."
  ],
  "best": [
   "ELA.2.C.1.5",
   "Improve writing as needed by planning, revising, and editing with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "2.11(B)(i)",
   "Develop drafts into a focused piece of writing by organizing with structure."
  ]
 },
 "w_topic": {
  "n": "Introduce the topic",
  "ccss": [
   "W.2.2",
   "Write informative/explanatory texts in which they introduce a topic, use facts and definitions to develop points, and provide a concluding statement or section."
  ],
  "best": [
   "ELA.2.C.1.4",
   "Write expository texts about a topic, using a source, providing an introduction, facts, transitions, and a conclusion."
  ],
  "teks": [
   "2.12(B)",
   "Compose informational texts, including procedural texts and reports."
  ]
 },
 "w_end": {
  "n": "Write a conclusion",
  "ccss": [
   "W.2.2",
   "Write informative/explanatory texts in which they introduce a topic, use facts and definitions to develop points, and provide a concluding statement or section."
  ],
  "best": [
   "ELA.2.C.1.4",
   "Write expository texts about a topic, using a source, providing an introduction, facts, transitions, and a conclusion."
  ],
  "teks": [
   "2.11(B)(i)",
   "Develop drafts into a focused piece of writing by organizing with structure."
  ]
 },
 "w_edit": {
  "n": "Edit and revise",
  "ccss": [
   "W.2.5",
   "With guidance and support from adults and peers, focus on a topic and strengthen writing as needed by revising and editing."
  ],
  "best": [
   "ELA.2.C.1.5",
   "Improve writing as needed by planning, revising, and editing with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "2.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "w_evidence": {
  "n": "Use text evidence",
  "ccss": [
   "W.2.8",
   "Recall information from experiences or gather information from provided sources to answer a question."
  ],
  "best": [
   "ELA.2.C.1.3",
   "Write opinions about a topic or text with reasons supported by details from a source, use transitions, and provide a conclusion."
  ],
  "teks": [
   "2.7(C)",
   "Use text evidence to support an appropriate response."
  ]
 },
 "w_opinion": {
  "n": "State an opinion",
  "ccss": [
   "W.2.1",
   "Write opinion pieces in which they introduce the topic or book they are writing about, state an opinion, supply reasons that support the opinion, use linking words (e.g., because, and, also) to connect opinion and reasons, and provide a concluding statement or section."
  ],
  "best": [
   "ELA.2.C.1.3",
   "Write opinions about a topic or text with reasons supported by details from a source, use transitions, and provide a conclusion."
  ],
  "teks": [
   "2.7(B)",
   "Write brief comments on literary or informational texts that demonstrate an understanding of the text."
  ]
 },
 "w_reasons": {
  "n": "Reasons that support an opinion",
  "ccss": [
   "W.2.1",
   "Write opinion pieces in which they introduce the topic or book they are writing about, state an opinion, supply reasons that support the opinion, use linking words (e.g., because, and, also) to connect opinion and reasons, and provide a concluding statement or section."
  ],
  "best": [
   "ELA.2.C.1.3",
   "Write opinions about a topic or text with reasons supported by details from a source, use transitions, and provide a conclusion."
  ],
  "teks": [
   "2.7(C)",
   "Use text evidence to support an appropriate response."
  ]
 },
 "w_link": {
  "n": "Linking and transition words",
  "ccss": [
   "W.2.1",
   "Write opinion pieces in which they introduce the topic or book they are writing about, state an opinion, supply reasons that support the opinion, use linking words (e.g., because, and, also) to connect opinion and reasons, and provide a concluding statement or section."
  ],
  "best": [
   "ELA.2.C.1.3",
   "Write opinions about a topic or text with reasons supported by details from a source, use transitions, and provide a conclusion."
  ],
  "teks": [
   "2.11(C)",
   "Revise drafts by adding, deleting, or rearranging words, phrases, or sentences."
  ]
 },
 "w_describe": {
  "n": "Descriptive and sensory words",
  "ccss": [
   "W.2.3",
   "Write narratives in which they recount a well-elaborated event or short sequence of events, include details to describe actions, thoughts, and feelings, use temporal words to signal event order, and provide a sense of closure."
  ],
  "best": [
   "ELA.2.C.1.5",
   "Improve writing as needed by planning, revising, and editing with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "2.11(C)",
   "Revise drafts by adding, deleting, or rearranging words, phrases, or sentences."
  ]
 },
 "w_fluency": {
  "n": "Sentence fluency",
  "ccss": [
   "W.2.5",
   "With guidance and support from adults and peers, focus on a topic and strengthen writing as needed by revising and editing."
  ],
  "best": [
   "ELA.2.C.1.5",
   "Improve writing as needed by planning, revising, and editing with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "2.11(C)",
   "Revise drafts by adding, deleting, or rearranging words, phrases, or sentences."
  ]
 },
 "w_vocab": {
  "n": "Precise topic words",
  "ccss": [
   "L.2.6",
   "Use words and phrases acquired through conversations, reading and being read to, and responding to texts, including using adjectives and adverbs to describe (e.g., When other kids are happy that makes me happy)."
  ],
  "best": [
   "ELA.2.V.1.1",
   "Use grade-level academic vocabulary appropriately in speaking and writing."
  ],
  "teks": [
   "2.7(F)",
   "Respond using newly acquired vocabulary as appropriate."
  ]
 },
 "w_seq": {
  "n": "Sequence of events",
  "ccss": [
   "W.2.3",
   "Write narratives in which they recount a well-elaborated event or short sequence of events, include details to describe actions, thoughts, and feelings, use temporal words to signal event order, and provide a sense of closure."
  ],
  "best": [
   "ELA.2.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events, transitions, and an ending."
  ],
  "teks": [
   "2.12(A)",
   "Compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_narr": {
  "n": "Characters in a narrative",
  "ccss": [
   "W.2.3",
   "Write narratives in which they recount a well-elaborated event or short sequence of events, include details to describe actions, thoughts, and feelings, use temporal words to signal event order, and provide a sense of closure."
  ],
  "best": [
   "ELA.2.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events, transitions, and an ending."
  ],
  "teks": [
   "2.12(A)",
   "Compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_narrend": {
  "n": "A strong ending",
  "ccss": [
   "W.2.3",
   "Write narratives in which they recount a well-elaborated event or short sequence of events, include details to describe actions, thoughts, and feelings, use temporal words to signal event order, and provide a sense of closure."
  ],
  "best": [
   "ELA.2.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events, transitions, and an ending."
  ],
  "teks": [
   "2.12(A)",
   "Compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_temporal": {
  "n": "Time order words",
  "ccss": [
   "W.2.3",
   "Write narratives in which they recount a well-elaborated event or short sequence of events, include details to describe actions, thoughts, and feelings, use temporal words to signal event order, and provide a sense of closure."
  ],
  "best": [
   "ELA.2.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events, transitions, and an ending."
  ],
  "teks": [
   "2.12(A)",
   "Compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_letter": {
  "n": "Narrative letters",
  "ccss": [
   "W.2.3",
   "Write narratives in which they recount a well-elaborated event or short sequence of events, include details to describe actions, thoughts, and feelings, use temporal words to signal event order, and provide a sense of closure."
  ],
  "best": [
   "ELA.2.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events, transitions, and an ending."
  ],
  "teks": [
   "2.12(C)",
   "Compose correspondence such as thank you notes or letters."
  ]
 },
 "w_present": {
  "n": "Plan a presentation",
  "ccss": [
   "SL.2.5",
   "Create audio recordings of stories or poems; add drawings or other visual displays to stories or recounts of experiences when appropriate to clarify ideas, thoughts, and feelings."
  ],
  "best": [
   "ELA.2.C.5.1",
   "Use one or more multimedia element(s) to enhance oral or written tasks."
  ],
  "teks": [
   "2.13(G)",
   "Use an appropriate mode of delivery, whether written, oral, or multimodal, to present results."
  ]
 },
 "w_acrostic": {
  "n": "Acrostic poems",
  "ccss": [
   "RL.2.4",
   "Describe how words and phrases (e.g., regular beats, alliteration, rhymes, repeated lines) supply rhythm and meaning in a story, poem, or song."
  ],
  "best": [
   "ELA.2.C.1.5",
   "Improve writing as needed by planning, revising, and editing with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "2.12(A)",
   "Compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_kinds": {
  "n": "Kinds of writing",
  "ccss": [
   "RI.2.6",
   "Identify the main purpose of a text, including what the author wants to answer, explain, or describe."
  ],
  "best": [
   "ELA.2.R.2.3",
   "Explain an author's purpose in an informational text."
  ],
  "teks": [
   "2.10(A)",
   "Discuss the author's purpose for writing text."
  ]
 },
 "c_askq": {
  "n": "Ask and answer questions",
  "ccss": [
   "RI.2.1",
   "Ask and answer such questions as who, what, where, when, why, and how to demonstrate understanding of key details in a text."
  ],
  "best": [
   "ELA.2.R.2.2",
   "Identify the central idea and relevant details in a text."
  ],
  "teks": [
   "2.6(B)",
   "Generate questions about text before, during, and after reading to deepen understanding and gain information."
  ]
 },
 "c_main": {
  "n": "Main topic and key details",
  "ccss": [
   "RI.2.2",
   "Identify the main topic of a multiparagraph text as well as the focus of specific paragraphs within the text."
  ],
  "best": [
   "ELA.2.R.2.2",
   "Identify the central idea and relevant details in a text."
  ],
  "teks": [
   "2.9(D)(i)",
   "Recognize characteristics and structures of informational text, including the central idea and supporting evidence with adult assistance."
  ]
 },
 "c_features": {
  "n": "Text features and images",
  "ccss": [
   "RI.2.7",
   "Explain how specific images (e.g., a diagram showing how a machine works) contribute to and clarify a text."
  ],
  "best": [
   "ELA.2.R.2.1",
   "Explain how text features—including titles, headings, captions, graphs, maps, glossaries, and/or illustrations—contribute to the meaning of texts."
  ],
  "teks": [
   "2.9(D)(ii)",
   "Recognize characteristics and structures of informational text, including features and graphics to locate and gain information."
  ]
 },
 "c_infer": {
  "n": "Draw inferences",
  "ccss": [
   "RL.2.1",
   "Ask and answer such questions as who, what, where, when, why, and how to demonstrate understanding of key details in a text."
  ],
  "best": [
   "ELA.2.R.2.2",
   "Identify the central idea and relevant details in a text."
  ],
  "teks": [
   "2.6(F)",
   "Make inferences and use evidence to support understanding."
  ]
 },
 "c_important": {
  "n": "Important and unimportant details",
  "ccss": [
   "RI.2.2",
   "Identify the main topic of a multiparagraph text as well as the focus of specific paragraphs within the text."
  ],
  "best": [
   "ELA.2.R.2.2",
   "Identify the central idea and relevant details in a text."
  ],
  "teks": [
   "2.6(G)",
   "Evaluate details read to determine key ideas."
  ]
 },
 "c_summ": {
  "n": "Summarize",
  "ccss": [
   "RI.2.2",
   "Identify the main topic of a multiparagraph text as well as the focus of specific paragraphs within the text."
  ],
  "best": [
   "ELA.2.R.3.2b",
   "Retell a text to enhance comprehension: b. Use the central idea and relevant details for an informational text."
  ],
  "teks": [
   "2.6(H)",
   "Synthesize information to create new understanding."
  ]
 },
 "c_connect": {
  "n": "Connect events and steps in order",
  "ccss": [
   "RI.2.3",
   "Describe the connection between a series of historical events, scientific ideas or concepts, or steps in technical procedures in a text."
  ],
  "best": [
   "ELA.2.R.3.2b",
   "Retell a text to enhance comprehension: b. Use the central idea and relevant details for an informational text."
  ],
  "teks": [
   "2.9(D)(iii)",
   "Recognize characteristics and structures of informational text, including organizational patterns such as chronological order and cause and effect stated explicitly."
  ]
 },
 "c_purpose": {
  "n": "Author's purpose",
  "ccss": [
   "RI.2.6",
   "Identify the main purpose of a text, including what the author wants to answer, explain, or describe."
  ],
  "best": [
   "ELA.2.R.2.3",
   "Explain an author's purpose in an informational text."
  ],
  "teks": [
   "2.10(A)",
   "Discuss the author's purpose for writing text."
  ]
 },
 "c_opinion": {
  "n": "Author's opinion and reasons",
  "ccss": [
   "RI.2.8",
   "Describe how reasons support specific points the author makes in a text."
  ],
  "best": [
   "ELA.2.R.2.4",
   "Explain an author's opinion(s) and supporting evidence."
  ],
  "teks": [
   "2.9(E)(i)",
   "Recognize characteristics of persuasive text, including stating what the author is trying to persuade the reader to think or do."
  ]
 },
 "c_two": {
  "n": "Compare two texts on one topic",
  "ccss": [
   "RI.2.9",
   "Compare and contrast the most important points presented by two texts on the same topic."
  ],
  "best": [
   "ELA.2.R.3.3",
   "Compare and contrast important details presented by two texts on the same topic or theme."
  ],
  "teks": [
   "2.6(E)",
   "Make connections to personal experiences, ideas in other texts, and society."
  ]
 },
 "c_recount": {
  "n": "Recount and retell stories",
  "ccss": [
   "RL.2.2",
   "Recount stories, including fables and folktales from diverse cultures, and determine their central message, lesson, or moral."
  ],
  "best": [
   "ELA.2.R.3.2a",
   "Retell a text to enhance comprehension: a. Use main story elements in a logical sequence for a literary text."
  ],
  "teks": [
   "2.7(D)",
   "Retell and paraphrase texts in ways that maintain meaning and logical order."
  ]
 },
 "c_structure": {
  "n": "Story structure and story elements",
  "ccss": [
   "RL.2.5",
   "Describe the overall structure of a story, including describing how the beginning introduces the story and the ending concludes the action."
  ],
  "best": [
   "ELA.2.R.1.1",
   "Identify plot structure and describe main story elements in a literary text."
  ],
  "teks": [
   "2.8(C)",
   "Describe and understand plot elements, including the main events, the conflict, and the resolution, for texts read aloud and independently."
  ]
 },
 "c_theme": {
  "n": "Central message and theme",
  "ccss": [
   "RL.2.2",
   "Recount stories, including fables and folktales from diverse cultures, and determine their central message, lesson, or moral."
  ],
  "best": [
   "ELA.2.R.1.2",
   "Identify and explain a theme of a literary text."
  ],
  "teks": [
   "2.8(A)",
   "Discuss topics and determine theme using text evidence with adult assistance."
  ]
 },
 "c_charresp": {
  "n": "How characters respond",
  "ccss": [
   "RL.2.3",
   "Describe how characters in a story respond to major events and challenges."
  ],
  "best": [
   "ELA.2.R.1.1",
   "Identify plot structure and describe main story elements in a literary text."
  ],
  "teks": [
   "2.8(B)",
   "Describe the main character's (characters') internal and external traits."
  ]
 },
 "c_illus": {
  "n": "Illustrations and words in a story",
  "ccss": [
   "RL.2.7",
   "Use information gained from the illustrations and words in a print or digital text to demonstrate understanding of its characters, setting, or plot."
  ],
  "best": [
   "ELA.2.R.2.1",
   "Explain how text features—including titles, headings, captions, graphs, maps, glossaries, and/or illustrations—contribute to the meaning of texts."
  ],
  "teks": [
   "2.10(C)",
   "Discuss the author's use of print and graphic features to achieve specific purposes."
  ]
 },
 "c_pov": {
  "n": "Characters' points of view",
  "ccss": [
   "RL.2.6",
   "Acknowledge differences in the points of view of characters, including by speaking in a different voice for each character when reading dialogue aloud."
  ],
  "best": [
   "ELA.2.R.1.3",
   "Identify different characters' perspectives in a literary text."
  ],
  "teks": [
   "2.8(B)",
   "Describe the main character's (characters') internal and external traits."
  ]
 },
 "c_compstory": {
  "n": "Compare stories and characters",
  "ccss": [
   "RL.2.9",
   "Compare and contrast two or more versions of the same story (e.g., Cinderella stories) by different authors or from different cultures."
  ],
  "best": [
   "ELA.2.R.3.3",
   "Compare and contrast important details presented by two texts on the same topic or theme."
  ],
  "teks": [
   "2.6(E)",
   "Make connections to personal experiences, ideas in other texts, and society."
  ]
 },
 "c_poetry": {
  "n": "Rhyme, rhythm and structure in poems",
  "ccss": [
   "RL.2.4",
   "Describe how words and phrases (e.g., regular beats, alliteration, rhymes, repeated lines) supply rhythm and meaning in a story, poem, or song."
  ],
  "best": [
   "ELA.2.R.1.4",
   "Identify rhyme schemes in poems."
  ],
  "teks": [
   "2.9(B)",
   "Explain visual patterns and structures in a variety of poems."
  ]
 },
 "v_context": {
  "n": "Use context clues",
  "ccss": [
   "L.2.4a",
   "Use sentence-level context as a clue to the meaning of a word or phrase."
  ],
  "best": [
   "ELA.2.V.1.3",
   "Identify and use context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "2.3(B)",
   "Use context within and beyond a sentence to determine the meaning of unfamiliar words."
  ]
 },
 "v_shades": {
  "n": "Shades of meaning",
  "ccss": [
   "L.2.5b",
   "Distinguish shades of meaning among closely related verbs (e.g., toss, throw, hurl) and closely related adjectives (e.g., thin, slender, skinny, scrawny)."
  ],
  "best": [
   "ELA.2.V.1.3",
   "Identify and use context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "2.3(D)",
   "Identify, use, and explain the meaning of antonyms, synonyms, idioms, and homographs in context."
  ]
 },
 "v_compound": {
  "n": "Meaning of compound words",
  "ccss": [
   "L.2.4d",
   "Use knowledge of the meaning of individual words to predict the meaning of compound words (e.g., birdhouse, lighthouse, housefly; bookshelf, notebook, bookmark)."
  ],
  "best": [
   "ELA.2.V.1.2",
   "Identify and use base words and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "2.2(B)(iv)",
   "Decoding compound words, contractions, and common abbreviations."
  ]
 },
 "v_affix": {
  "n": "Prefixes, suffixes and base words",
  "ccss": [
   "L.2.4b",
   "Determine the meaning of the new word formed when a known prefix is added to a known word (e.g., happy/unhappy, tell/retell)."
  ],
  "best": [
   "ELA.2.V.1.2",
   "Identify and use base words and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "2.3(C)",
   "Identify the meaning of and use words with affixes un-, re-, -ly, -er, and -est (comparative and superlative), and -ion/tion/sion."
  ]
 },
 "v_root": {
  "n": "Root words",
  "ccss": [
   "L.2.4c",
   "Use a known root word as a clue to the meaning of an unknown word with the same root (e.g., addition, additional)."
  ],
  "best": [
   "ELA.2.V.1.2",
   "Identify and use base words and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "2.3(C)",
   "Identify the meaning of and use words with affixes un-, re-, -ly, -er, and -est (comparative and superlative), and -ion/tion/sion."
  ]
 },
 "v_reallife": {
  "n": "Words in real life",
  "ccss": [
   "L.2.5a",
   "Identify real-life connections between words and their use (e.g., describe foods that are spicy or juicy)."
  ],
  "best": [
   "ELA.2.V.1.3",
   "Identify and use context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "2.7(F)",
   "Respond using newly acquired vocabulary as appropriate."
  ]
 },
 "v_multi": {
  "n": "Multiple meaning words",
  "ccss": [
   "L.2.4",
   "Determine or clarify the meaning of unknown and multiple-meaning words and phrases based on grade 2 reading and content, choosing flexibly from an array of strategies."
  ],
  "best": [
   "ELA.2.V.1.3",
   "Identify and use context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "2.3(D)",
   "Identify, use, and explain the meaning of antonyms, synonyms, idioms, and homographs in context."
  ]
 },
 "v_dict": {
  "n": "Dictionaries and glossaries",
  "ccss": [
   "L.2.4e",
   "Use glossaries and beginning dictionaries, both print and digital, to determine or clarify the meaning of words and phrases."
  ],
  "best": [
   "ELA.2.V.1.3",
   "Identify and use context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "2.3(A)",
   "Use print or digital resources to determine meaning and pronunciation of unknown words."
  ]
 },
 "v_rhythm": {
  "n": "Words that add rhythm and meaning",
  "ccss": [
   "RL.2.4",
   "Describe how words and phrases (e.g., regular beats, alliteration, rhymes, repeated lines) supply rhythm and meaning in a story, poem, or song."
  ],
  "best": [
   "ELA.2.R.1.4",
   "Identify rhyme schemes in poems."
  ],
  "teks": [
   "2.10(D)",
   "Discuss the use of descriptive, literal, and figurative language."
  ]
 },
 "v_imagery": {
  "n": "Imagery",
  "ccss": [
   "RL.2.4",
   "Describe how words and phrases (e.g., regular beats, alliteration, rhymes, repeated lines) supply rhythm and meaning in a story, poem, or song."
  ],
  "best": [
   "ELA.2.V.1.3",
   "Identify and use context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "2.10(D)",
   "Discuss the use of descriptive, literal, and figurative language."
  ]
 },
 "v_simile": {
  "n": "Similes",
  "ccss": [
   "RL.2.4",
   "Describe how words and phrases (e.g., regular beats, alliteration, rhymes, repeated lines) supply rhythm and meaning in a story, poem, or song."
  ],
  "best": [
   "ELA.2.R.3.1",
   "Identify and explain similes, idioms, and alliteration in text(s)."
  ],
  "teks": [
   "2.10(D)",
   "Discuss the use of descriptive, literal, and figurative language."
  ]
 },
 "v_idiom": {
  "n": "Idioms",
  "ccss": [
   "L.2.4",
   "Determine or clarify the meaning of unknown and multiple-meaning words and phrases based on grade 2 reading and content, choosing flexibly from an array of strategies."
  ],
  "best": [
   "ELA.2.R.3.1",
   "Identify and explain similes, idioms, and alliteration in text(s)."
  ],
  "teks": [
   "2.3(D)",
   "Identify, use, and explain the meaning of antonyms, synonyms, idioms, and homographs in context."
  ]
 },
 "v_alliter": {
  "n": "Alliteration",
  "ccss": [
   "RL.2.4",
   "Describe how words and phrases (e.g., regular beats, alliteration, rhymes, repeated lines) supply rhythm and meaning in a story, poem, or song."
  ],
  "best": [
   "ELA.2.R.3.1",
   "Identify and explain similes, idioms, and alliteration in text(s)."
  ],
  "teks": [
   "2.10(D)",
   "Discuss the use of descriptive, literal, and figurative language."
  ]
 },
 "v_onomat": {
  "n": "Sound words and repetition",
  "ccss": [
   "RL.2.4",
   "Describe how words and phrases (e.g., regular beats, alliteration, rhymes, repeated lines) supply rhythm and meaning in a story, poem, or song."
  ],
  "best": [
   "ELA.2.R.1.4",
   "Identify rhyme schemes in poems."
  ],
  "teks": [
   "2.10(F)",
   "Identify and explain the use of repetition."
  ]
 }
};
/* skills are what programs put in order; std is the standard key shown on the slide */
const SKILLS = {
 "p_short": {
  "s": "P",
  "n": "Short vowels, blends and digraphs",
  "std": "p_short"
 },
 "p_syll": {
  "s": "P",
  "n": "Closed and open syllables",
  "std": "p_syll"
 },
 "p_longa": {
  "s": "P",
  "n": "Long a spellings",
  "std": "p_longa"
 },
 "p_longo": {
  "s": "P",
  "n": "Long o spellings",
  "std": "p_longo"
 },
 "p_longe": {
  "s": "P",
  "n": "Long e spellings",
  "std": "p_longe"
 },
 "p_longi": {
  "s": "P",
  "n": "Long i spellings",
  "std": "p_longi"
 },
 "p_longu": {
  "s": "P",
  "n": "Long u spellings",
  "std": "p_longu"
 },
 "p_ar": {
  "s": "P",
  "n": "r controlled ar",
  "std": "p_ar"
 },
 "p_er": {
  "s": "P",
  "n": "r controlled er, ir, ur",
  "std": "p_er"
 },
 "p_or": {
  "s": "P",
  "n": "r controlled or, oar, ore",
  "std": "p_or"
 },
 "p_ear": {
  "s": "P",
  "n": "r controlled ear, eer, ere",
  "std": "p_ear"
 },
 "p_air": {
  "s": "P",
  "n": "r controlled air, are, ear, ere",
  "std": "p_air"
 },
 "p_vce": {
  "s": "P",
  "n": "VCe syllables",
  "std": "p_vce"
 },
 "p_cle": {
  "s": "P",
  "n": "Consonant le syllables",
  "std": "p_cle"
 },
 "p_oi": {
  "s": "P",
  "n": "Vowel teams oi and oy",
  "std": "p_oi"
 },
 "p_ou": {
  "s": "P",
  "n": "Vowel teams ou and ow",
  "std": "p_ou"
 },
 "p_longoo": {
  "s": "P",
  "n": "The oo sound in too",
  "std": "p_longoo"
 },
 "p_shortoo": {
  "s": "P",
  "n": "The oo sound in book",
  "std": "p_shortoo"
 },
 "p_aw": {
  "s": "P",
  "n": "The aw sound: a, al, aw, au",
  "std": "p_aw"
 },
 "p_compound": {
  "s": "P",
  "n": "Compound words",
  "std": "p_compound"
 },
 "p_inflect": {
  "s": "P",
  "n": "Endings ed and ing with spelling changes",
  "std": "p_inflect"
 },
 "p_related": {
  "s": "P",
  "n": "Related root words",
  "std": "p_related"
 },
 "p_irrplural": {
  "s": "P",
  "n": "Spelling irregular plurals",
  "std": "p_irrplural"
 },
 "p_eror": {
  "s": "P",
  "n": "Suffixes er and or",
  "std": "p_eror"
 },
 "p_erest": {
  "s": "P",
  "n": "Suffixes er and est",
  "std": "p_erest"
 },
 "p_yly": {
  "s": "P",
  "n": "Suffixes y and ly",
  "std": "p_yly"
 },
 "p_schwa": {
  "s": "P",
  "n": "Schwa a",
  "std": "p_schwa"
 },
 "p_silent": {
  "s": "P",
  "n": "Silent letters gn, kn, wr, mb",
  "std": "p_silent"
 },
 "p_possess": {
  "s": "P",
  "n": "Spelling possessives",
  "std": "p_possess"
 },
 "p_prefix": {
  "s": "P",
  "n": "Prefixes un, re, dis",
  "std": "p_prefix"
 },
 "p_fulless": {
  "s": "P",
  "n": "Suffixes ful and less",
  "std": "p_fulless"
 },
 "g_simple": {
  "s": "G",
  "n": "Complete simple sentences",
  "std": "g_simple"
 },
 "g_kinds": {
  "s": "G",
  "n": "Kinds of sentences",
  "std": "g_kinds"
 },
 "g_contract": {
  "s": "G",
  "n": "Contractions",
  "std": "g_contract"
 },
 "g_possess": {
  "s": "G",
  "n": "Possessive nouns",
  "std": "g_possess"
 },
 "g_caps": {
  "s": "G",
  "n": "Capitalize proper nouns",
  "std": "g_caps"
 },
 "g_quote": {
  "s": "G",
  "n": "Quotation marks",
  "std": "g_quote"
 },
 "g_irrpast": {
  "s": "G",
  "n": "Irregular past tense verbs",
  "std": "g_irrpast"
 },
 "g_tenses": {
  "s": "G",
  "n": "Present and past tense verbs",
  "std": "g_tenses"
 },
 "g_linking": {
  "s": "G",
  "n": "Linking verbs",
  "std": "g_linking"
 },
 "g_plural": {
  "s": "G",
  "n": "Singular and plural nouns",
  "std": "g_plural"
 },
 "g_irrplural": {
  "s": "G",
  "n": "Irregular plural nouns",
  "std": "g_irrplural"
 },
 "g_collective": {
  "s": "G",
  "n": "Collective nouns",
  "std": "g_collective"
 },
 "g_reflexive": {
  "s": "G",
  "n": "Reflexive pronouns",
  "std": "g_reflexive"
 },
 "g_pronoun": {
  "s": "G",
  "n": "Subject and object pronouns",
  "std": "g_pronoun"
 },
 "g_adjadv": {
  "s": "G",
  "n": "Adjectives and adverbs",
  "std": "g_adjadv"
 },
 "g_interj": {
  "s": "G",
  "n": "Interjections",
  "std": "g_interj"
 },
 "g_compound": {
  "s": "G",
  "n": "Compound sentences",
  "std": "g_compound"
 },
 "g_series": {
  "s": "G",
  "n": "Commas in a series",
  "std": "g_series"
 },
 "g_consist": {
  "s": "G",
  "n": "Keep verb tense the same",
  "std": "g_consist"
 },
 "g_sva": {
  "s": "G",
  "n": "Subject and verb agreement",
  "std": "g_sva"
 },
 "g_frag": {
  "s": "G",
  "n": "Fragments and run ons",
  "std": "g_frag"
 },
 "g_address": {
  "s": "G",
  "n": "Commas in direct address",
  "std": "g_address"
 },
 "g_lettercomma": {
  "s": "G",
  "n": "Commas in letters",
  "std": "g_lettercomma"
 },
 "g_perfect": {
  "s": "G",
  "n": "Perfect verb tenses",
  "std": "g_perfect"
 },
 "g_progressive": {
  "s": "G",
  "n": "Progressive verb tenses",
  "std": "g_progressive"
 },
 "g_formal": {
  "s": "G",
  "n": "Formal and informal English",
  "std": "g_formal"
 },
 "g_prep": {
  "s": "G",
  "n": "Prepositions and prepositional phrases",
  "std": "g_prep"
 },
 "w_sources": {
  "s": "W",
  "n": "Gather information from sources",
  "std": "w_sources"
 },
 "w_facts": {
  "s": "W",
  "n": "Facts and details",
  "std": "w_facts"
 },
 "w_organize": {
  "s": "W",
  "n": "Plan and organize",
  "std": "w_organize"
 },
 "w_topic": {
  "s": "W",
  "n": "Introduce the topic",
  "std": "w_topic"
 },
 "w_end": {
  "s": "W",
  "n": "Write a conclusion",
  "std": "w_end"
 },
 "w_edit": {
  "s": "W",
  "n": "Edit and revise",
  "std": "w_edit"
 },
 "w_evidence": {
  "s": "W",
  "n": "Use text evidence",
  "std": "w_evidence"
 },
 "w_opinion": {
  "s": "W",
  "n": "State an opinion",
  "std": "w_opinion"
 },
 "w_reasons": {
  "s": "W",
  "n": "Reasons that support an opinion",
  "std": "w_reasons"
 },
 "w_link": {
  "s": "W",
  "n": "Linking and transition words",
  "std": "w_link"
 },
 "w_describe": {
  "s": "W",
  "n": "Descriptive and sensory words",
  "std": "w_describe"
 },
 "w_fluency": {
  "s": "W",
  "n": "Sentence fluency",
  "std": "w_fluency"
 },
 "w_vocab": {
  "s": "W",
  "n": "Precise topic words",
  "std": "w_vocab"
 },
 "w_seq": {
  "s": "W",
  "n": "Sequence of events",
  "std": "w_seq"
 },
 "w_narr": {
  "s": "W",
  "n": "Characters in a narrative",
  "std": "w_narr"
 },
 "w_narrend": {
  "s": "W",
  "n": "A strong ending",
  "std": "w_narrend"
 },
 "w_temporal": {
  "s": "W",
  "n": "Time order words",
  "std": "w_temporal"
 },
 "w_letter": {
  "s": "W",
  "n": "Narrative letters",
  "std": "w_letter"
 },
 "w_present": {
  "s": "W",
  "n": "Plan a presentation",
  "std": "w_present"
 },
 "w_acrostic": {
  "s": "W",
  "n": "Acrostic poems",
  "std": "w_acrostic"
 },
 "w_kinds": {
  "s": "W",
  "n": "Kinds of writing",
  "std": "w_kinds"
 },
 "c_askq": {
  "s": "C",
  "n": "Ask and answer questions",
  "std": "c_askq"
 },
 "c_main": {
  "s": "C",
  "n": "Main topic and key details",
  "std": "c_main"
 },
 "c_features": {
  "s": "C",
  "n": "Text features and images",
  "std": "c_features"
 },
 "c_infer": {
  "s": "C",
  "n": "Draw inferences",
  "std": "c_infer"
 },
 "c_important": {
  "s": "C",
  "n": "Important and unimportant details",
  "std": "c_important"
 },
 "c_summ": {
  "s": "C",
  "n": "Summarize",
  "std": "c_summ"
 },
 "c_connect": {
  "s": "C",
  "n": "Connect events and steps in order",
  "std": "c_connect"
 },
 "c_purpose": {
  "s": "C",
  "n": "Author's purpose",
  "std": "c_purpose"
 },
 "c_opinion": {
  "s": "C",
  "n": "Author's opinion and reasons",
  "std": "c_opinion"
 },
 "c_two": {
  "s": "C",
  "n": "Compare two texts on one topic",
  "std": "c_two"
 },
 "c_recount": {
  "s": "C",
  "n": "Recount and retell stories",
  "std": "c_recount"
 },
 "c_structure": {
  "s": "C",
  "n": "Story structure and story elements",
  "std": "c_structure"
 },
 "c_theme": {
  "s": "C",
  "n": "Central message and theme",
  "std": "c_theme"
 },
 "c_charresp": {
  "s": "C",
  "n": "How characters respond",
  "std": "c_charresp"
 },
 "c_illus": {
  "s": "C",
  "n": "Illustrations and words in a story",
  "std": "c_illus"
 },
 "c_pov": {
  "s": "C",
  "n": "Characters' points of view",
  "std": "c_pov"
 },
 "c_compstory": {
  "s": "C",
  "n": "Compare stories and characters",
  "std": "c_compstory"
 },
 "c_poetry": {
  "s": "C",
  "n": "Rhyme, rhythm and structure in poems",
  "std": "c_poetry"
 },
 "v_context": {
  "s": "V",
  "n": "Use context clues",
  "std": "v_context"
 },
 "v_shades": {
  "s": "V",
  "n": "Shades of meaning",
  "std": "v_shades"
 },
 "v_compound": {
  "s": "V",
  "n": "Meaning of compound words",
  "std": "v_compound"
 },
 "v_affix": {
  "s": "V",
  "n": "Prefixes, suffixes and base words",
  "std": "v_affix"
 },
 "v_root": {
  "s": "V",
  "n": "Root words",
  "std": "v_root"
 },
 "v_reallife": {
  "s": "V",
  "n": "Words in real life",
  "std": "v_reallife"
 },
 "v_multi": {
  "s": "V",
  "n": "Multiple meaning words",
  "std": "v_multi"
 },
 "v_dict": {
  "s": "V",
  "n": "Dictionaries and glossaries",
  "std": "v_dict"
 },
 "v_rhythm": {
  "s": "V",
  "n": "Words that add rhythm and meaning",
  "std": "v_rhythm"
 },
 "v_imagery": {
  "s": "V",
  "n": "Imagery",
  "std": "v_imagery"
 },
 "v_simile": {
  "s": "V",
  "n": "Similes",
  "std": "v_simile"
 },
 "v_idiom": {
  "s": "V",
  "n": "Idioms",
  "std": "v_idiom"
 },
 "v_alliter": {
  "s": "V",
  "n": "Alliteration",
  "std": "v_alliter"
 },
 "v_onomat": {
  "s": "V",
  "n": "Sound words and repetition",
  "std": "v_onomat"
 }
};
const BANK = [];
BANK.push(...[{"k": "p_short", "p": "Which word has the f sound spelled ph?", "c": ["graph", "grab", "gram", "grass"], "a": 0, "w": "In graph, the letters p and h work together to make the f sound."}, {"k": "p_short", "p": "Which word is spelled correctly?", "c": ["fetch", "fech", "fetsh", "fettch"], "a": 0, "w": "After a short vowel, the ch sound at the end is often spelled tch, as in fetch."}, {"k": "p_short", "p": "Which spelling finishes the sentence?", "x": "The big rock would not ______.", "c": ["budge", "buj", "budj", "bugde"], "a": 0, "w": "After a short vowel, the j sound at the end is spelled dge, as in budge."}, {"k": "p_short", "p": "Which word begins with a blend?", "c": ["stand", "shop", "chest", "this"], "a": 0, "w": "In stand, you can hear both s and t. In sh, ch, and th, two letters make one new sound."}, {"k": "p_short", "p": "Which word has the short e sound, as in bed?", "c": ["chest", "cheek", "chase", "chime"], "a": 0, "w": "Chest has one e closed in by consonants, so it says short e."}, {"k": "p_short", "p": "Tap the word that ends with ck.", "t": "tap", "c": ["My", "clock", "is", "very", "loud."], "a": 1, "w": "Clock ends with ck. After a short vowel, the k sound is often spelled ck."}, {"k": "p_short", "p": "How many sounds do you hear in shop?", "c": ["3", "4", "2", "5"], "a": 0, "w": "Sh makes one sound, so shop has three sounds: sh, o, p."}, {"k": "p_short", "p": "Which word does NOT have the short i sound, as in sit?", "c": ["find", "flip", "this", "chip"], "a": 0, "w": "Find has long i. Flip, this, and chip all have short i."}, {"k": "p_short", "p": "Which word has the same vowel sound as just?", "c": ["budge", "June", "cube", "joke"], "a": 0, "w": "Just and budge both have short u, as in cup."}, {"k": "p_short", "p": "Which word ends with a digraph?", "c": ["math", "mast", "milk", "mint"], "a": 0, "w": "In math, t and h join to make one sound, th."}, {"k": "p_syll", "p": "Which word is one open syllable?", "c": ["she", "shed", "shop", "ship"], "a": 0, "w": "She ends with a vowel, so the e says its long sound. That makes it open."}, {"k": "p_syll", "p": "Where should you divide napkin into syllables?", "c": ["nap | kin", "na | pkin", "napk | in", "n | apkin"], "a": 0, "w": "Two consonants sit between the vowels, so divide between them: nap and kin."}, {"k": "p_syll", "p": "How do you split dentist into syllables?", "c": ["den | tist", "de | ntist", "dent | ist", "d | entist"], "a": 0, "w": "Split between the two consonants n and t. Both syllables are closed, with short vowels."}, {"k": "p_syll", "p": "Where should you divide silent into syllables?", "c": ["si | lent", "sil | ent", "sile | nt", "s | ilent"], "a": 0, "w": "Silent starts with long i, so the first syllable ends with the vowel: si, then lent."}, {"k": "p_syll", "p": "In the word open, what kind of syllable is the first syllable, o?", "c": ["open, with a long o", "closed, with a short o", "open, with a short o", "closed, with a long o"], "a": 0, "w": "The first syllable is just o. It ends with a vowel, so it is open and says long o."}, {"k": "p_syll", "p": "Which word is a closed syllable?", "c": ["den", "we", "no", "go"], "a": 0, "w": "Den ends with the consonant n, so the e is short. That makes it closed."}, {"k": "p_syll", "p": "How many syllables are in the word problem?", "c": ["2", "1", "3", "4"], "a": 0, "w": "Problem has two syllables: prob and lem. Both are closed syllables."}, {"k": "p_syll", "p": "Which word has two closed syllables?", "c": ["napkin", "open", "silent", "music"], "a": 0, "w": "Nap and kin both end with a consonant and have short vowels."}, {"k": "p_syll", "p": "What sound does the e make in the word we?", "c": ["long e, as in bee", "short e, as in bed", "short i, as in sit", "long a, as in cake"], "a": 0, "w": "We is an open syllable. The e is at the end, so it says long e."}, {"k": "p_syll", "p": "Which word begins with an open syllable?", "c": ["baby", "rabbit", "basket", "mitten"], "a": 0, "w": "Baby splits into ba and by. Ba ends with a vowel, so the a is long."}, {"k": "p_longa", "p": "Which word has long a spelled ea?", "c": ["break", "bread", "beak", "bead"], "a": 0, "w": "In break, ea says long a. In bread it says short e, and in beak and bead it says long e."}, {"k": "p_longa", "p": "Which word is spelled correctly?", "c": ["paint", "paynt", "pante", "painte"], "a": 0, "w": "Long a in the middle of a word is often spelled ai, as in paint."}, {"k": "p_longa", "p": "Which word correctly fills the blank?", "x": "Let's ______ tag at recess.", "c": ["play", "plai", "plae", "plaey"], "a": 0, "w": "At the end of a word, long a is usually spelled ay."}, {"k": "p_longa", "p": "Which word does NOT have the long a sound?", "c": ["said", "mail", "chain", "stay"], "a": 0, "w": "Said has the short e sound, even though it is spelled with ai."}, {"k": "p_longa", "p": "Which long a spelling is in the word cake?", "c": ["a with silent e", "ai", "ay", "ea"], "a": 0, "w": "Cake has a, then k, then a silent e that makes the a say its name."}, {"k": "p_longa", "p": "Which word has long a spelled with just the letter a?", "c": ["April", "apple", "ant", "after"], "a": 0, "w": "April splits into A and pril. The A is an open syllable, so it says long a."}, {"k": "p_longa", "p": "Which spelling finishes the sentence?", "x": "Don't ______ your sister for the mess.", "c": ["blame", "blaim", "blaym", "blam"], "a": 0, "w": "Blame spells long a with a and a silent e: a, m, and a silent e."}, {"k": "p_longa", "p": "Tap the word with long a spelled ai.", "t": "tap", "c": ["The", "rain", "fell", "on", "the", "red", "truck."], "a": 1, "w": "In rain, the vowel team ai says long a."}, {"k": "p_longa", "p": "Which pair of words both have the long a sound?", "c": ["great and stay", "great and greet", "stay and stand", "break and bread"], "a": 0, "w": "Great and stay both say long a. Great uses ea and stay uses ay."}, {"k": "p_longa", "p": "Which word rhymes with mail AND spells long a the same way?", "c": ["tail", "tale", "tall", "tell"], "a": 0, "w": "Tail and mail both spell long a with ai. Tale rhymes, but it uses a with silent e."}, {"k": "p_longo", "p": "Which word has long o spelled oa?", "c": ["float", "flat", "foot", "flute"], "a": 0, "w": "In float, the vowel team oa says long o."}, {"k": "p_longo", "p": "Which word correctly fills the blank?", "x": "I hurt my big ______.", "c": ["toe", "toh", "towe", "tooe"], "a": 0, "w": "Toe spells long o with oe, just like hoe and doe."}, {"k": "p_longo", "p": "Which long o spelling is in the word globe?", "c": ["o with silent e", "oa", "ow", "oe"], "a": 0, "w": "Globe has o, then b, then a silent e that makes the o long."}, {"k": "p_longo", "p": "Which word does NOT have the long o sound?", "c": ["cow", "grow", "bowl", "throw"], "a": 0, "w": "In cow, ow says the sound in out. In grow, bowl, and throw, ow says long o."}, {"k": "p_longo", "p": "Which word has long o spelled with just the letter o?", "c": ["both", "boat", "bowl", "bone"], "a": 0, "w": "Both spells long o with only an o. Boat uses oa, bowl uses ow, and bone uses o with silent e."}, {"k": "p_longo", "p": "Which spelling finishes the sentence?", "x": "We ______ marshmallows over the fire.", "c": ["roast", "rost", "roste", "rowst"], "a": 0, "w": "Roast spells long o with the vowel team oa."}, {"k": "p_longo", "p": "Which word has the same vowel sound as broke?", "c": ["throw", "brook", "truck", "shock"], "a": 0, "w": "Broke and throw both have long o, as in go."}, {"k": "p_longo", "p": "Tap the word with long o spelled ow.", "t": "tap", "c": ["Please", "throw", "the", "red", "ball."], "a": 1, "w": "In throw, ow says long o."}, {"k": "p_longo", "p": "How many syllables are in the word going?", "c": ["2", "1", "3", "4"], "a": 0, "w": "Going has two syllables: go and ing. Go is open, so the o is long."}, {"k": "p_longe", "p": "Which word has long e spelled ey?", "c": ["key", "they", "prey", "eye"], "a": 0, "w": "In key, ey says long e. In they and prey, ey says long a."}, {"k": "p_longe", "p": "Which word is spelled correctly?", "c": ["thief", "theif", "theef", "thiefe"], "a": 0, "w": "Thief spells long e with ie. The i comes before the e."}, {"k": "p_longe", "p": "Which word correctly fills the blank?", "x": "The puppy looks ______ to see us.", "c": ["happy", "happey", "hapy", "happie"], "a": 0, "w": "Happy ends with y. At the end of a two syllable word, y often says long e."}, {"k": "p_longe", "p": "Which word does NOT have the long e sound?", "c": ["head", "leaf", "clean", "need"], "a": 0, "w": "In head, ea says short e. Leaf, clean, and need all have long e."}, {"k": "p_longe", "p": "Which long e spelling is in the word these?", "c": ["e with silent e", "ee", "ea", "ey"], "a": 0, "w": "These has e, then s, then a silent e that makes the first e long."}, {"k": "p_longe", "p": "Which word has long e spelled ee?", "c": ["queen", "quiet", "quilt", "quit"], "a": 0, "w": "In queen, the vowel team ee says long e."}, {"k": "p_longe", "p": "What sound does y make at the end of funny?", "c": ["long e, as in bee", "long i, as in kite", "short i, as in sit", "the sound in yes"], "a": 0, "w": "In funny, the y at the end says long e, just like in happy."}, {"k": "p_longe", "p": "Tap the word with long e spelled ie.", "t": "tap", "c": ["I", "ate", "a", "piece", "of", "cake."], "a": 3, "w": "In piece, ie says long e."}, {"k": "p_longi", "p": "Which word has long i spelled igh?", "c": ["light", "list", "lift", "lip"], "a": 0, "w": "In light, the letters igh work together to say long i."}, {"k": "p_longi", "p": "What sound does ie make in the word tie?", "c": ["long i, as in kite", "long e, as in bee", "short i, as in sit", "short e, as in bed"], "a": 0, "w": "In tie and pie, ie says long i."}, {"k": "p_longi", "p": "Which word is spelled correctly?", "c": ["bright", "brite", "brigt", "briht"], "a": 0, "w": "Bright spells long i with igh. The g and h are silent."}, {"k": "p_longi", "p": "Which word does NOT have the long i sound?", "c": ["limp", "lime", "kind", "child"], "a": 0, "w": "Limp has short i. Lime, kind, and child all have long i."}, {"k": "p_longi", "p": "Which word correctly fills the blank?", "x": "The ______ is blue today.", "c": ["sky", "skie", "skigh", "scy"], "a": 0, "w": "At the end of a short word, long i is often spelled y, as in sky and dry."}, {"k": "p_longi", "p": "Which long i spelling is in the word kind?", "c": ["i", "ie", "igh", "i with silent e"], "a": 0, "w": "In kind, the i says long i all by itself, as in child and find."}, {"k": "p_longi", "p": "Which word spells long i the same way as high?", "c": ["night", "nice", "my", "tie"], "a": 0, "w": "High and night both spell long i with igh."}, {"k": "p_longu", "p": "Which word has long u spelled ew?", "c": ["few", "fun", "fur", "fan"], "a": 0, "w": "In few, ew says long u, as in cute."}, {"k": "p_longu", "p": "Which word is spelled correctly?", "c": ["huge", "hudge", "huje", "hewge"], "a": 0, "w": "Huge has u, g, and a silent e. The e makes the u long and the g soft."}, {"k": "p_longu", "p": "Which long u spelling is in the word cube?", "c": ["u with silent e", "ue", "ew", "u"], "a": 0, "w": "Cube has u, then b, then a silent e that makes the u say its name."}, {"k": "p_longu", "p": "Which word correctly fills the blank?", "x": "We sing and play ______ in class.", "c": ["music", "mewsic", "musik", "muesic"], "a": 0, "w": "Music splits into mu and sic. Mu ends with u, so the u says long u."}, {"k": "p_longu", "p": "Which word does NOT have the long u sound?", "c": ["cub", "cube", "cute", "use"], "a": 0, "w": "Cub has short u, as in cup. Cube, cute, and use all have long u."}, {"k": "p_longu", "p": "Which word has long u spelled ue?", "c": ["rescue", "return", "rubber", "ribbon"], "a": 0, "w": "At the end of rescue, the vowel team ue says long u."}, {"k": "p_longu", "p": "Tap the word with long u spelled u.", "t": "tap", "c": ["Look", "at", "the", "menu", "for", "lunch."], "a": 3, "w": "In menu, the u at the end says long u. Lunch has short u."}, {"k": "p_ar", "p": "Which word has the ar sound, as in car?", "c": ["farm", "warm", "form", "firm"], "a": 0, "w": "Farm has ar as in car. In warm, the ar sounds like or."}, {"k": "p_ar", "p": "Which word is spelled correctly?", "c": ["garden", "gardin", "gerden", "gardan"], "a": 0, "w": "Garden splits into gar and den. Gar spells the ar sound with ar."}, {"k": "p_ar", "p": "Which word correctly fills the blank?", "x": "A ______ swam near the boat.", "c": ["shark", "sharck", "shork", "sherk"], "a": 0, "w": "Shark spells the ar sound with ar and ends with k."}, {"k": "p_ar", "p": "Which word does NOT have the ar sound, as in car?", "c": ["war", "star", "yard", "large"], "a": 0, "w": "In war, ar sounds like or. Star, yard, and large all have ar as in car."}, {"k": "p_ar", "p": "Which word rhymes with hard?", "c": ["yard", "herd", "hand", "hold"], "a": 0, "w": "Hard and yard both end with the ar sound and d."}, {"k": "p_ar", "p": "Tap the word with the ar sound.", "t": "tap", "c": ["The", "smart", "dog", "ran", "home."], "a": 1, "w": "In smart, the letters ar say the sound in car."}, {"k": "p_er", "p": "Which word has the same vowel sound as bird?", "c": ["burn", "barn", "born", "bean"], "a": 0, "w": "Bird and burn have the same sound. Bird spells it ir and burn spells it ur."}, {"k": "p_er", "p": "Which word is spelled correctly?", "c": ["nurse", "nirse", "nerse", "nurs"], "a": 0, "w": "Nurse spells the er sound with ur, and it ends with se."}, {"k": "p_er", "p": "Which word correctly fills the blank?", "x": "Snow falls in the ______.", "c": ["winter", "wintur", "wintir", "wintor"], "a": 0, "w": "Winter ends with er, the most common spelling of this sound at the end of a word."}, {"k": "p_er", "p": "Which word does NOT have the er sound, as in her?", "c": ["hair", "hurt", "third", "girl"], "a": 0, "w": "Hair has the sound in air. Hurt, third, and girl all have the er sound."}, {"k": "p_er", "p": "Which group shows the er sound spelled three different ways?", "c": ["her, girl, burn", "her, hair, burn", "car, girl, burn", "her, girl, horn"], "a": 0, "w": "Her uses er, girl uses ir, and burn uses ur. All three make the same sound."}, {"k": "p_er", "p": "Tap the word with the er sound spelled ir.", "t": "tap", "c": ["My", "shirt", "has", "a", "big", "blue", "dot."], "a": 1, "w": "In shirt, ir says the same sound as er in her."}, {"k": "p_or", "p": "Which word has the or sound spelled oar?", "c": ["roar", "rear", "rare", "roam"], "a": 0, "w": "In roar, oar says or, as in corn."}, {"k": "p_or", "p": "Which word is spelled correctly?", "c": ["before", "befor", "befoor", "beefore"], "a": 0, "w": "Before is be plus fore. The or sound at the end is spelled ore."}, {"k": "p_or", "p": "Which word correctly fills the blank?", "x": "Use a ______ to eat your salad.", "c": ["fork", "forc", "foark", "forke"], "a": 0, "w": "Fork spells the or sound with or and ends with k."}, {"k": "p_or", "p": "Which word does NOT have the or sound, as in corn?", "c": ["word", "horn", "sports", "more"], "a": 0, "w": "In word, or sounds like er. Horn, sports, and more all have or as in corn."}, {"k": "p_or", "p": "Which spelling of the or sound is in the word store?", "c": ["ore", "or", "oar", "our"], "a": 0, "w": "Store spells the or sound with ore, like more and wore."}, {"k": "p_ear", "p": "Which word spells the ear sound with eer?", "c": ["deer", "dear", "here", "hare"], "a": 0, "w": "Deer uses eer. Dear uses ear and here uses ere. Hare has the sound in air."}, {"k": "p_ear", "p": "Which spelling finishes the sentence?", "x": "The water in the pond is ______.", "c": ["clear", "cleer", "clere", "clier"], "a": 0, "w": "Clear spells the ear sound with ear, like near and year."}, {"k": "p_ear", "p": "Which word does NOT have the sound in ear?", "c": ["bear", "near", "cheer", "here"], "a": 0, "w": "In bear, ear says the sound in air. Near, cheer, and here all sound like ear."}, {"k": "p_ear", "p": "Which spelling of the ear sound is in the word here?", "c": ["ere", "ear", "eer", "ier"], "a": 0, "w": "Here spells the ear sound with ere: e, r, and a silent e."}, {"k": "p_ear", "p": "Which word correctly fills the blank?", "x": "We ______ for our team.", "c": ["cheer", "chear", "chere", "cheir"], "a": 0, "w": "Cheer spells the ear sound with eer, like deer and steer."}, {"k": "p_air", "p": "Which word has the air sound spelled are?", "c": ["care", "car", "core", "cure"], "a": 0, "w": "In care, are says the sound in air, like share and square."}, {"k": "p_air", "p": "Which word correctly fills the blank?", "x": "Please sit in this ______.", "c": ["chair", "chare", "chear", "chaire"], "a": 0, "w": "Chair spells the air sound with air, like hair and stairs."}, {"k": "p_air", "p": "Which word has the same vowel sound as pear?", "c": ["hair", "hear", "her", "here"], "a": 0, "w": "In pear, ear says the sound in air. So pear and hair have the same sound."}, {"k": "p_air", "p": "Which word correctly fills the blank?", "x": "______ are my shoes?", "c": ["Where", "Wear", "Ware", "Whare"], "a": 0, "w": "Where asks about a place. It spells the air sound with ere."}, {"k": "p_air", "p": "Tap the word with the air sound spelled ear.", "t": "tap", "c": ["I", "will", "wear", "my", "red", "hat."], "a": 2, "w": "In wear, ear says the sound in air, just like bear and pear."}, {"k": "p_vce", "p": "Which word has a silent e that makes the vowel long?", "c": ["shape", "shop", "ship", "shut"], "a": 0, "w": "Shape has a, then p, then a silent e. The e makes the a say its name."}, {"k": "p_vce", "p": "Where should you divide mistake into syllables?", "c": ["mis | take", "mist | ake", "mista | ke", "m | istake"], "a": 0, "w": "Mis is a closed syllable with short i. Take is a VCe syllable with long a."}, {"k": "p_vce", "p": "Which word ends with a VCe syllable?", "c": ["inside", "insect", "invent", "into"], "a": 0, "w": "Inside is in plus side. Side has i, d, and a silent e, so the i is long."}, {"k": "p_vce", "p": "What happens when you add e to the end of hop?", "c": ["It makes hope, with a long o", "It makes hope, with a short o", "It stays hop, with a short o", "It makes hoop, with an oo sound"], "a": 0, "w": "The silent e jumps back over the p and makes the o say its name: hope."}, {"k": "p_cle", "p": "Where should you divide table into syllables?", "c": ["ta | ble", "tab | le", "t | able", "tabl | e"], "a": 0, "w": "The consonant before le joins it to make ble. Ta is open, so the a is long."}, {"k": "p_cle", "p": "How do you split apple into syllables?", "c": ["ap | ple", "a | pple", "app | le", "appl | e"], "a": 0, "w": "The p before le joins it to make ple. Ap is closed, so the a is short."}, {"k": "p_cle", "p": "Which word correctly fills the blank?", "x": "Mom lit a ______ on the table.", "c": ["candle", "candel", "candal", "candl"], "a": 0, "w": "Candle ends with a consonant le syllable: dle."}, {"k": "p_cle", "p": "Which word ends with a consonant le syllable?", "c": ["purple", "puppet", "pumpkin", "public"], "a": 0, "w": "Purple ends with ple: the consonant p plus le."}, {"k": "p_oi", "p": "Which word correctly fills the blank?", "x": "My ______ is under the bed.", "c": ["toy", "toi", "toye", "tooy"], "a": 0, "w": "At the end of a word, the oi sound is usually spelled oy."}, {"k": "p_oi", "p": "Which word is spelled correctly?", "c": ["coin", "coyn", "coine", "cion"], "a": 0, "w": "Coin has the oi sound in the middle, so it is spelled oi."}, {"k": "p_oi", "p": "Which word has the same vowel sound as boil?", "c": ["enjoy", "bowl", "bell", "bull"], "a": 0, "w": "Boil and enjoy share the oi sound. Boil spells it oi and enjoy spells it oy."}, {"k": "p_oi", "p": "Tap the word with the oi sound.", "t": "tap", "c": ["Please", "point", "to", "the", "map."], "a": 1, "w": "In point, the vowel team oi makes the sound in boy."}, {"k": "p_ou", "p": "Which word has the same vowel sound as cow?", "c": ["mouth", "mow", "moth", "move"], "a": 0, "w": "Cow and mouth share the sound in out. Cow spells it ow and mouth spells it ou."}, {"k": "p_ou", "p": "Which word is spelled correctly?", "c": ["house", "hows", "howse", "hous"], "a": 0, "w": "House spells the sound with ou in the middle and ends with se."}, {"k": "p_ou", "p": "Which word does NOT have the sound in out?", "c": ["snow", "brown", "town", "owl"], "a": 0, "w": "In snow, ow says long o. In brown, town, and owl, ow says the sound in out."}, {"k": "p_ou", "p": "Which word correctly fills the blank?", "x": "Can you ______ to ten?", "c": ["count", "cownt", "cont", "caunt"], "a": 0, "w": "Count spells the sound in out with ou, in the middle of the word."}, {"k": "p_longoo", "p": "Which word has the oo sound, as in too, spelled ui?", "c": ["fruit", "fright", "frost", "front"], "a": 0, "w": "In fruit, the vowel team ui says the oo sound in too."}, {"k": "p_longoo", "p": "Which word correctly fills the blank?", "x": "The sky is ______ today.", "c": ["blue", "blew", "bloo", "blu"], "a": 0, "w": "Blue is the color. It spells the oo sound with ue. Blew means the wind moved."}, {"k": "p_longoo", "p": "Which word has the same vowel sound as too?", "c": ["soon", "good", "toe", "ton"], "a": 0, "w": "Soon has the oo sound in too. In good, oo makes the sound in book."}, {"k": "p_longoo", "p": "Which letter spells the oo sound in July?", "c": ["u", "y", "J", "l"], "a": 0, "w": "In July, the u says oo, as in too. The y at the end says long i."}, {"k": "p_shortoo", "p": "Which word has the oo sound in book?", "c": ["foot", "food", "boot", "moon"], "a": 0, "w": "Foot has the sound in book. Food, boot, and moon have the oo sound in too."}, {"k": "p_shortoo", "p": "Which word has the sound in book spelled with u?", "c": ["push", "plus", "pump", "puff"], "a": 0, "w": "In push, the u says the sound in book. In plus, pump, and puff, u is short."}, {"k": "p_shortoo", "p": "Which word correctly fills the blank?", "x": "We ______ in line for lunch.", "c": ["stood", "stoud", "stuod", "stoode"], "a": 0, "w": "Stood spells the sound in book with oo."}, {"k": "p_shortoo", "p": "Tap the word with the oo sound in book.", "t": "tap", "c": ["The", "cook", "made", "hot", "soup."], "a": 1, "w": "Cook has the sound in book. Soup has the oo sound in too."}, {"k": "p_aw", "p": "Which word has the aw sound spelled al?", "c": ["salt", "sail", "sale", "sat"], "a": 0, "w": "In salt, al makes the aw sound, like in tall and small."}, {"k": "p_aw", "p": "Which word correctly fills the blank?", "x": "I sip my juice with a ______.", "c": ["straw", "strau", "stral", "stroa"], "a": 0, "w": "Straw spells the aw sound with aw at the end of the word."}, {"k": "p_aw", "p": "Which word has the same vowel sound as walk?", "c": ["draw", "wake", "week", "woke"], "a": 0, "w": "Walk and draw share the aw sound. Walk spells it al and draw spells it aw."}, {"k": "p_aw", "p": "Which spelling of the aw sound is in the word launch?", "c": ["au", "aw", "al", "a"], "a": 0, "w": "Launch spells the aw sound with au, like fault."}, {"k": "p_compound", "p": "Which word is a compound word?", "c": ["starfish", "starting", "startle", "starry"], "a": 0, "w": "Starfish is made of two smaller words: star and fish."}, {"k": "p_compound", "p": "Which two words make up toothbrush?", "c": ["tooth + brush", "teeth + brush", "tooth + bush", "to + brush"], "a": 0, "w": "A toothbrush is a brush for your teeth, so it is tooth plus brush."}, {"k": "p_compound", "p": "Which word correctly fills the blank?", "x": "We had a ______ fight at recess.", "c": ["snowball", "snoball", "snowbal", "snowbawl"], "a": 0, "w": "Snowball is snow plus ball. Spell both small words all the way."}, {"k": "p_compound", "p": "Which word is NOT a compound word?", "c": ["garden", "railroad", "seashell", "moonlight"], "a": 0, "w": "Garden cannot be split into two real words. The others can: rail road, sea shell, moon light."}, {"k": "p_inflect", "p": "What is run with ing added?", "c": ["running", "runing", "runeing", "runnning"], "a": 0, "w": "Run has a short vowel and ends with one consonant, so double the n before adding ing."}, {"k": "p_inflect", "p": "What is like with ed added?", "c": ["liked", "likeed", "likked", "likd"], "a": 0, "w": "Like already ends with e, so just add d."}, {"k": "p_inflect", "p": "Which word correctly fills the blank?", "x": "The frog ______ onto the log.", "c": ["hopped", "hoped", "hoppd", "hopt"], "a": 0, "w": "Hop has a short o, so double the p. Hoped, with one p, means wished."}, {"k": "p_inflect", "p": "Which word dropped the final e before adding ing?", "c": ["taking", "sitting", "jumping", "playing"], "a": 0, "w": "Take ends with e. Drop the e, then add ing to make taking."}, {"k": "p_related", "p": "Which word is in the same family as add?", "c": ["addition", "address", "adore", "ladder"], "a": 0, "w": "Addition comes from add and keeps its spelling. It means adding numbers."}, {"k": "p_related", "p": "Which word comes from the root word move?", "c": ["moving", "mouth", "moon", "mop"], "a": 0, "w": "Moving is move with ing. The e is dropped, but the root is still move."}, {"k": "p_related", "p": "Which word correctly fills the blank?", "x": "Oh no, I have ______ my coat again!", "c": ["forgotten", "forgoten", "forgottin", "forgoton"], "a": 0, "w": "Forgotten comes from forgot. Double the t, then add en."}, {"k": "p_related", "p": "Which word does NOT belong in the work family?", "c": ["word", "worked", "worker", "working"], "a": 0, "w": "Worked, worker, and working all keep the root work. Word is a different word."}, {"k": "p_irrplural", "p": "What is the plural of child?", "c": ["children", "childs", "childrens", "childes"], "a": 0, "w": "Child does not add s. More than one child is children."}, {"k": "p_irrplural", "p": "Which word correctly fills the blank?", "x": "Brush your ______ every day.", "c": ["teeth", "tooths", "teeths", "toothes"], "a": 0, "w": "Tooth changes its vowel sound to make the plural: teeth."}, {"k": "p_irrplural", "p": "What do you call more than one sheep?", "c": ["sheep", "sheeps", "sheepes", "shoop"], "a": 0, "w": "Sheep stays the same: one sheep, two sheep."}, {"k": "p_irrplural", "p": "What is the plural of shelf?", "c": ["shelves", "shelfs", "shelfes", "shelvs"], "a": 0, "w": "For shelf, change the f to v and add es."}, {"k": "p_eror", "p": "Which word means a person who sails?", "c": ["sailor", "sailur", "sailar", "sailing"], "a": 0, "w": "Sailor is sail plus or. The suffix or means a person who does something."}, {"k": "p_eror", "p": "Which word correctly fills the blank?", "x": "The ______ checked my ears.", "c": ["doctor", "docter", "doctur", "doctar"], "a": 0, "w": "Doctor ends with the suffix or."}, {"k": "p_eror", "p": "Which word means a person who teaches?", "c": ["teacher", "teachor", "teaching", "teaches"], "a": 0, "w": "Teacher is teach plus er. The suffix er means a person who does something."}, {"k": "p_eror", "p": "Which word means a person who bakes?", "c": ["baker", "bakor", "baking", "bakery"], "a": 0, "w": "A baker is a person who bakes. A bakery is the place where the baker works."}, {"k": "p_erest", "p": "Which word correctly fills the blank?", "x": "My dog is ______ than your cat.", "c": ["faster", "fastest", "fast", "more fast"], "a": 0, "w": "Use er when you compare two things, like my dog and your cat."}, {"k": "p_erest", "p": "Which word fits best in the sentence?", "x": "Of all the kids in class, Sam is the ______.", "c": ["tallest", "taller", "tall", "talled"], "a": 0, "w": "Use est when you compare three or more. Sam is compared to all the kids."}, {"k": "p_erest", "p": "Which word compares three or more things?", "c": ["coldest", "colder", "cold", "colds"], "a": 0, "w": "The suffix est compares three or more things, like the coldest day of the week."}, {"k": "p_erest", "p": "Which word finishes the sentence?", "x": "This bike is ______ than my old one.", "c": ["newer", "newest", "new", "newly"], "a": 0, "w": "Two bikes are being compared, so add er: newer."}, {"k": "p_yly", "p": "What is sun with y added?", "c": ["sunny", "suny", "sunney", "sunnie"], "a": 0, "w": "Sun has a short vowel and ends with one consonant, so double the n before adding y."}, {"k": "p_yly", "p": "What is shine with y added?", "c": ["shiny", "shiney", "shinny", "shinee"], "a": 0, "w": "Shine ends with e. Drop the e, then add y to make shiny."}, {"k": "p_yly", "p": "Which word correctly fills the blank?", "x": "The turtle moved ______ across the road.", "c": ["slowly", "slowy", "slowley", "sloly"], "a": 0, "w": "Slowly is slow plus ly. It tells how the turtle moved."}, {"k": "p_yly", "p": "Which word means in a quick way?", "c": ["quickly", "quicky", "quickful", "quickest"], "a": 0, "w": "The suffix ly means in a certain way, so quickly means in a quick way."}, {"k": "p_schwa", "p": "What sound does the first a make in the word ago?", "c": ["a quick uh sound", "long a, as in cake", "short a, as in cat", "the aw sound, as in saw"], "a": 0, "w": "In ago, the first a is not stressed, so it says a quick uh. This is called schwa."}, {"k": "p_schwa", "p": "Which word is spelled correctly?", "c": ["away", "uway", "awey", "awaye"], "a": 0, "w": "Away starts with a schwa a and ends with ay."}, {"k": "p_schwa", "p": "Which word correctly fills the blank?", "x": "The cat sat ______ on the porch.", "c": ["alone", "uhlone", "alown", "allone"], "a": 0, "w": "Alone starts with a schwa sound spelled a, then lone."}, {"k": "p_schwa", "p": "Which word starts with the schwa sound?", "c": ["about", "apple", "acorn", "ant"], "a": 0, "w": "In about, the a is not stressed, so it says uh. Apple and ant have short a, and acorn has long a."}, {"k": "p_silent", "p": "Which letter at the start of knife is silent?", "c": ["k", "n", "i", "f"], "a": 0, "w": "In kn, the k is silent. You only hear the n."}, {"k": "p_silent", "p": "Which word correctly fills the blank?", "x": "I can ______ my name.", "c": ["write", "rite", "wright", "writ"], "a": 0, "w": "Write starts with wr. The w is silent."}, {"k": "p_silent", "p": "Which word has a silent b?", "c": ["climb", "crab", "cab", "bib"], "a": 0, "w": "In climb, the b after m is silent."}, {"k": "p_silent", "p": "Tap the word with a silent g.", "t": "tap", "c": ["We", "saw", "a", "sign", "at", "the", "park."], "a": 3, "w": "In sign, the g is silent. You hear only s, long i, and n."}, {"k": "p_possess", "p": "Which shows that a ball belongs to one cat?", "c": ["the cat's ball", "the cats ball", "the cats' ball", "the cat ball"], "a": 0, "w": "For one owner, add an apostrophe and s: cat's."}, {"k": "p_possess", "p": "Which shows that toys belong to more than one dog?", "c": ["the dogs' toys", "the dog's toys", "the dogs toys", "the dogs's toys"], "a": 0, "w": "Dogs already ends with s, so add only an apostrophe after the s."}, {"k": "p_possess", "p": "Which word correctly fills the blank?", "x": "The ______ coats hang on the hooks.", "c": ["children's", "childrens'", "childrens", "children'"], "a": 0, "w": "Children does not end with s, so add an apostrophe and s."}, {"k": "p_possess", "p": "Which word correctly completes the sentence?", "x": "______ car is very clean.", "c": ["Mom's", "Moms", "Moms'", "Mom"], "a": 0, "w": "The car belongs to one person, Mom, so add an apostrophe and s."}, {"k": "p_prefix", "p": "What does unlock mean?", "c": ["the opposite of lock", "lock again", "lock very tight", "a kind of lock"], "a": 0, "w": "The prefix un means not or the opposite of. Unlock means to open the lock."}, {"k": "p_prefix", "p": "Which word means heat again?", "c": ["reheat", "unheat", "disheat", "heater"], "a": 0, "w": "The prefix re means again, so reheat means heat again."}, {"k": "p_prefix", "p": "Which word correctly fills the blank?", "x": "I ______ peas, so I left them on my plate.", "c": ["dislike", "unlike", "relike", "likes"], "a": 0, "w": "The prefix dis means not, so dislike means not like."}, {"k": "p_prefix", "p": "Which word is spelled correctly?", "c": ["unhappy", "unhapy", "unnhappy", "onhappy"], "a": 0, "w": "Unhappy is un plus happy. Keep the whole base word happy."}, {"k": "p_fulless", "p": "What is care with ful added?", "c": ["careful", "carefull", "carful", "carefuul"], "a": 0, "w": "Careful is care plus ful. The suffix ful has only one l."}, {"k": "p_fulless", "p": "Which word means without fear?", "c": ["fearless", "fearful", "feared", "fearing"], "a": 0, "w": "The suffix less means without, so fearless means without fear."}, {"k": "p_fulless", "p": "Which word correctly fills the blank?", "x": "Thanks for being so ______!", "c": ["helpful", "helpfull", "helpless", "helpfil"], "a": 0, "w": "Helpful means full of help. The suffix ful is spelled with one l."}, {"k": "p_fulless", "p": "What does spotless mean?", "c": ["without any spots", "full of spots", "a small spot", "spotted again"], "a": 0, "w": "The suffix less means without, so spotless means without any spots."}, {"k": "g_simple", "p": "Which is a complete sentence?", "c": ["The frog jumped into the pond.", "Jumped into the pond.", "The frog in the pond.", "Into the pond with a splash."], "a": 0, "w": "It has a naming part (The frog) and a telling part (jumped into the pond)."}, {"k": "g_simple", "p": "Which group of words is NOT a complete sentence?", "c": ["The big red barn.", "The cows eat hay.", "Birds sing in the morning.", "Mom bakes bread."], "a": 0, "w": "The big red barn has a naming part, but it has no telling part."}, {"k": "g_simple", "p": "What is the naming part of this sentence?", "x": "My little brother kicked the ball.", "c": ["My little brother", "kicked the ball", "the ball", "kicked"], "a": 0, "w": "The naming part tells who the sentence is about: my little brother."}, {"k": "g_simple", "p": "What is the telling part of this sentence?", "x": "The busy bees buzzed around the flowers.", "c": ["buzzed around the flowers", "The busy bees", "the flowers", "The busy bees buzzed"], "a": 0, "w": "The telling part tells what the bees did: buzzed around the flowers."}, {"k": "g_simple", "p": "Which naming part completes the sentence?", "x": "______ swim in the ocean.", "c": ["Dolphins", "Splash and play", "Very fast", "In the waves"], "a": 0, "w": "Dolphins tells who swims, so it is the naming part the sentence needs."}, {"k": "g_simple", "p": "Which telling part completes the sentence?", "x": "The school bus ______.", "c": ["stopped at the corner", "the yellow one", "on Monday morning", "big and loud"], "a": 0, "w": "Stopped at the corner tells what the bus did, so it completes the sentence."}, {"k": "g_simple", "p": "Which sentence expands \"The cat slept.\" by telling WHERE?", "c": ["The cat slept on the warm rug.", "The cat slept.", "The gray cat slept.", "The cat slept all day."], "a": 0, "w": "On the warm rug tells where the cat slept. Gray tells what kind, and all day tells when."}, {"k": "g_simple", "p": "Tap the naming part of the sentence.", "t": "tap", "c": ["Squirrels", "gather", "nuts", "in", "the", "fall."], "a": 0, "w": "Squirrels is the naming part. It tells who gathers nuts."}, {"k": "g_simple", "p": "Which group of words is a fragment?", "c": ["Under the kitchen table.", "The cat hid under the table.", "I found my shoe.", "We ate lunch."], "a": 0, "w": "Under the kitchen table does not tell who or what did something, so it is not a complete sentence."}, {"k": "g_simple", "p": "Which choice fixes the fragment?", "x": "Played tag at recess.", "c": ["We played tag at recess.", "Played tag and at recess.", "Played tag at the recess.", "At recess played tag."], "a": 0, "w": "The fragment was missing a naming part. Adding We tells who played tag."}, {"k": "g_kinds", "p": "What kind of sentence is this?", "x": "Where did you put my backpack?", "c": ["a question", "a statement", "an exclamation", "not a sentence"], "a": 0, "w": "It asks something and ends with a question mark, so it is a question."}, {"k": "g_kinds", "p": "Which end mark does this sentence need?", "x": "The library opens at nine", "c": [". (period)", "? (question mark)", "! (exclamation point)", ", (comma)"], "a": 0, "w": "This sentence tells a fact, so it is a statement. Statements end with a period."}, {"k": "g_kinds", "p": "Which sentence is a question?", "c": ["Can owls see in the dark?", "Owls can see in the dark.", "Owls hunt at night!", "I saw an owl."], "a": 0, "w": "A question asks something and ends with a question mark."}, {"k": "g_kinds", "p": "Which sentence is an exclamation?", "c": ["We won the big game!", "We played a game.", "Did we win the game?", "The game is today."], "a": 0, "w": "An exclamation shows strong feeling and ends with an exclamation point."}, {"k": "g_kinds", "p": "Which sentence has the correct end mark?", "c": ["Do spiders have eight legs?", "Do spiders have eight legs.", "Do spiders have eight legs!", "Do spiders have eight legs,"], "a": 0, "w": "This sentence asks something, so it needs a question mark."}, {"k": "g_kinds", "p": "What kind of sentence is this?", "x": "Snow covers the mountain in winter.", "c": ["a statement", "a question", "an exclamation", "not a sentence"], "a": 0, "w": "It tells a fact and ends with a period, so it is a statement."}, {"k": "g_kinds", "p": "Which end mark shows the strong feeling in this sentence?", "x": "Hooray, we get a snow day", "c": ["! (exclamation point)", "? (question mark)", ". (period)", ", (comma)"], "a": 0, "w": "Hooray shows a big, happy feeling, so the sentence ends with an exclamation point."}, {"k": "g_kinds", "p": "Which sentence is a statement?", "c": ["Frogs lay eggs in water.", "Do frogs lay eggs?", "What a big frog!", "Where do frogs live?"], "a": 0, "w": "A statement tells something and ends with a period."}, {"k": "g_kinds", "p": "Which sentence turns this statement into a question?", "x": "The bakery is open today.", "c": ["Is the bakery open today?", "The bakery is open today!", "Is the bakery open today.", "The bakery open today?"], "a": 0, "w": "Moving is to the front makes it ask something, and a question ends with a question mark."}, {"k": "g_kinds", "p": "Why does this sentence end with a question mark?", "x": "When will the rain stop?", "c": ["It asks something.", "It tells a fact.", "It shows strong feeling.", "It names a person."], "a": 0, "w": "Sentences that ask something are questions, and questions end with a question mark."}, {"k": "g_contract", "p": "What is the contraction for do not?", "c": ["don't", "dont", "do'nt", "d'not"], "a": 0, "w": "Don't joins do and not. The apostrophe takes the place of the o in not."}, {"k": "g_contract", "p": "Which two words make the contraction we're?", "c": ["we are", "we were", "we will", "we would"], "a": 0, "w": "We're is short for we are. The apostrophe takes the place of the a."}, {"k": "g_contract", "p": "Which contraction completes the sentence?", "x": "I ______ wait for the field trip!", "c": ["can't", "cant", "ca'nt", "cann't"], "a": 0, "w": "Can't is short for cannot. It needs an apostrophe where letters were left out."}, {"k": "g_contract", "p": "Which contraction is spelled correctly?", "c": ["isn't", "is'nt", "isnt", "isn'ot"], "a": 0, "w": "Isn't joins is and not. The apostrophe goes where the o in not was taken out."}, {"k": "g_contract", "p": "What two words make they'll?", "c": ["they will", "they all", "they tell", "they are"], "a": 0, "w": "They'll is short for they will. The apostrophe takes the place of wi."}, {"k": "g_contract", "p": "Which sentence uses an apostrophe correctly?", "c": ["It's time for lunch.", "Its' time for lunch.", "It,s time for lunch.", "Its time for lunch."], "a": 0, "w": "It's means it is here, so it needs an apostrophe where the i in is was left out."}, {"k": "g_contract", "p": "Which contraction means I am?", "c": ["I'm", "Im", "I'am", "Ima"], "a": 0, "w": "I'm joins I and am. The apostrophe takes the place of the a."}, {"k": "g_contract", "p": "In didn't, which letter does the apostrophe replace?", "c": ["o", "d", "n", "t"], "a": 0, "w": "Didn't is short for did not. The apostrophe takes the place of the o in not."}, {"k": "g_contract", "p": "Tap the contraction.", "t": "tap", "c": ["Mom", "said", "we're", "going", "to", "the", "park."], "a": 2, "w": "We're is a contraction. It joins we and are with an apostrophe."}, {"k": "g_contract", "p": "Which contraction can replace were not?", "x": "The puppies were not sleepy.", "c": ["weren't", "wasn't", "won't", "we're"], "a": 0, "w": "Weren't is short for were not. The apostrophe takes the place of the o."}, {"k": "g_possess", "p": "Which shows that the bone belongs to the dog?", "c": ["the dog's bone", "the dogs bone", "the dogs' bone", "the dog bone's"], "a": 0, "w": "For one owner, add an apostrophe and s: the dog's bone."}, {"k": "g_possess", "p": "Which word completes the sentence?", "x": "Three girls hung up their coats. The ______ coats are on the hooks.", "c": ["girls'", "girl's", "girls", "girls's"], "a": 0, "w": "There are three girls. When a plural noun ends in s, just add an apostrophe: girls'."}, {"k": "g_possess", "p": "What does the bird's nest mean?", "c": ["the nest that belongs to one bird", "the nest that belongs to many birds", "many nests in a tree", "a bird that sits in a nest"], "a": 0, "w": "The apostrophe and s after bird show that one bird owns the nest."}, {"k": "g_possess", "p": "Which sentence uses a possessive noun correctly?", "c": ["Ben's bike has a flat tire.", "Bens bike has a flat tire.", "Ben's' bike has a flat tire.", "Bens' bike has a flat tire."], "a": 0, "w": "The bike belongs to Ben, so we add an apostrophe and s: Ben's."}, {"k": "g_possess", "p": "Which shows the toys that belong to the babies?", "c": ["the babies' toys", "the baby's toys", "the babies's toys", "the babys' toys"], "a": 0, "w": "Babies is plural and ends in s, so we just add an apostrophe: babies'."}, {"k": "g_possess", "p": "Tap the possessive noun.", "t": "tap", "c": ["We", "fed", "my", "aunt's", "horse", "an", "apple."], "a": 3, "w": "Aunt's has an apostrophe and s. It shows the horse belongs to my aunt."}, {"k": "g_possess", "p": "Which word completes the sentence?", "x": "The ______ tail is long and fluffy.", "c": ["fox's", "foxs", "foxes", "foxs'"], "a": 0, "w": "The tail belongs to one fox, so we add an apostrophe and s: fox's."}, {"k": "g_possess", "p": "Why does the apostrophe come after the s in teachers'?", "x": "The teachers' desks are in the hall.", "c": ["There is more than one teacher.", "There is only one teacher.", "The word is a contraction.", "The word is an action word."], "a": 0, "w": "Teachers is plural. For a plural that ends in s, the apostrophe goes after the s."}, {"k": "g_possess", "p": "Which group of words shows ownership?", "c": ["the cat's whiskers", "the cats are sleeping", "the cat is gray", "two cats play"], "a": 0, "w": "Cat's has an apostrophe and s, so it shows the whiskers belong to the cat."}, {"k": "g_possess", "p": "Which word should replace farmers?", "x": "Mr. Hill is a farmer. The farmers barn is red.", "c": ["farmer's", "farmers'", "farmer", "farmers's"], "a": 0, "w": "The barn belongs to one farmer, Mr. Hill, so we write farmer's."}, {"k": "g_caps", "p": "Which sentence uses capital letters correctly?", "c": ["We visited Texas in July.", "We visited texas in July.", "We visited Texas in july.", "we visited texas in july."], "a": 0, "w": "Texas is the name of a state and July is a month, so both need capital letters."}, {"k": "g_caps", "p": "Which word should begin with a capital letter?", "x": "My family eats turkey on thanksgiving.", "c": ["thanksgiving", "family", "turkey", "eats"], "a": 0, "w": "Thanksgiving is the name of a holiday. Holidays are proper nouns, so they need a capital letter."}, {"k": "g_caps", "p": "Tap the word that needs a capital letter.", "t": "tap", "c": ["My", "cousin", "lives", "in", "ohio."], "a": 4, "w": "Ohio is the name of a state. Names of states are proper nouns."}, {"k": "g_caps", "p": "Which needs capital letters?", "c": ["rocky mountains", "tall mountains", "a big river", "the city park"], "a": 0, "w": "Rocky Mountains is the name of a special place, so it is a proper noun: Rocky Mountains."}, {"k": "g_caps", "p": "Which holiday is written correctly?", "c": ["New Year's Day", "new year's day", "New year's day", "new Year's Day"], "a": 0, "w": "Each important word in a holiday name begins with a capital letter."}, {"k": "g_caps", "p": "Which sentence has a capital letter mistake?", "c": ["Our class went to the grand canyon.", "We live in Florida.", "Mia was born in May.", "I saw Lake Michigan."], "a": 0, "w": "Grand Canyon is the name of a special place, so both words need capital letters."}, {"k": "g_caps", "p": "Why does Mexico begin with a capital letter?", "x": "Rosa's grandma lives in Mexico.", "c": ["It is the name of a country.", "It is the first word.", "It is an action word.", "It is a describing word."], "a": 0, "w": "Mexico names a special place, a country, so it is a proper noun."}, {"k": "g_caps", "p": "Which words need capital letters?", "x": "on monday we will go to the zoo.", "c": ["on and monday", "on and zoo", "monday and zoo", "we and go"], "a": 0, "w": "On is the first word of the sentence, and Monday is the name of a day."}, {"k": "g_caps", "p": "Which street name is written correctly?", "c": ["Maple Street", "maple street", "Maple street", "maple Street"], "a": 0, "w": "The name of a street is a proper noun, so both words begin with capital letters."}, {"k": "g_caps", "p": "Which holiday name completes the sentence correctly?", "x": "We watch fireworks on ______.", "c": ["Independence Day", "independence day", "Independence day", "independence Day"], "a": 0, "w": "Independence Day is the name of a holiday, so both words begin with capital letters."}, {"k": "g_quote", "p": "Which sentence uses quotation marks correctly?", "c": ["\"I like your hat,\" said Lily.", "I like your hat, \"said Lily.\"", "\"I like your hat, said Lily.\"", "I like \"your hat,\" said Lily."], "a": 0, "w": "Quotation marks go around only the exact words Lily said."}, {"k": "g_quote", "p": "Which words are the exact words Dad said?", "x": "Dad said, \"Please feed the fish.\"", "c": ["Please feed the fish.", "Dad said", "Dad said, Please", "the fish"], "a": 0, "w": "The words inside the quotation marks are the exact words Dad said."}, {"k": "g_quote", "p": "Where should the quotation marks go?", "x": "Sam asked, Can I help you?", "c": ["around Can I help you?", "around Sam asked", "around the whole sentence", "around only help"], "a": 0, "w": "Can I help you? are the exact words Sam said, so they go inside quotation marks."}, {"k": "g_quote", "p": "Which sentence needs quotation marks?", "c": ["Let's go swimming, said Ana.", "Ana went swimming.", "Ana likes to swim.", "Ana swam in the pool."], "a": 0, "w": "Let's go swimming are Ana's exact words, so they need quotation marks around them."}, {"k": "g_quote", "p": "Which sentence shows what Mom said with correct quotation marks?", "c": ["Mom said, \"Time for bed.\"", "Mom said, Time for bed.\"", "Mom said \"Time for bed.", "\"Mom said, Time for bed.\""], "a": 0, "w": "Mom's exact words are Time for bed, so the quotation marks go before Time and after the period."}, {"k": "g_quote", "p": "Why does this sentence use quotation marks?", "x": "\"The bus is here,\" said Mr. Green.", "c": ["to show the exact words someone said", "to show that it asks a question", "to show strong feeling", "to show who owns something"], "a": 0, "w": "Quotation marks show the exact words Mr. Green said."}, {"k": "g_quote", "p": "Which sentence is missing quotation marks?", "c": ["I found a shell, said Kim.", "\"I found a shell,\" said Kim.", "Kim found a shell.", "Kim said she found a shell."], "a": 0, "w": "I found a shell are Kim's exact words, so they need quotation marks."}, {"k": "g_quote", "p": "Which choice puts the quotation marks in the right place?", "x": "We can plant beans today said Grandpa.", "c": ["\"We can plant beans today,\" said Grandpa.", "We can plant beans \"today,\" said Grandpa.", "\"We can plant beans today, said Grandpa.\"", "We can \"plant beans today,\" said Grandpa."], "a": 0, "w": "All of Grandpa's words go inside the quotation marks, but said Grandpa does not."}, {"k": "g_irrpast", "p": "Which verb best completes the sentence?", "x": "Yesterday, the cat ______ on my lap.", "c": ["sat", "sitted", "sits", "setted"], "a": 0, "w": "Sit is irregular. Its past tense is sat, not sitted."}, {"k": "g_irrpast", "p": "What is the past tense of hide?", "c": ["hid", "hided", "hiding", "hides"], "a": 0, "w": "Hide is irregular, so we do not add ed. The past tense is hid."}, {"k": "g_irrpast", "p": "Which sentence uses the correct past tense verb?", "c": ["Grandma told us a funny story.", "Grandma telled us a funny story.", "Grandma tolded us a funny story.", "Grandma tell us a funny story."], "a": 0, "w": "Tell is irregular. Its past tense is told."}, {"k": "g_irrpast", "p": "Which word should replace runned?", "x": "Last week, Leo runned in a race.", "c": ["ran", "runs", "running", "rans"], "a": 0, "w": "Run is irregular. Its past tense is ran."}, {"k": "g_irrpast", "p": "Which verb best completes the sentence?", "x": "We ______ to the beach last Saturday.", "c": ["went", "goed", "go", "wented"], "a": 0, "w": "Go is irregular. Its past tense is went."}, {"k": "g_irrpast", "p": "Tap the irregular past tense verb.", "t": "tap", "c": ["Kim", "drew", "a", "map", "and", "colored", "it."], "a": 1, "w": "Drew is the past tense of draw. It does not end in ed, so it is irregular."}, {"k": "g_irrpast", "p": "What is the past tense of eat?", "c": ["ate", "eated", "eating", "eats"], "a": 0, "w": "Eat is irregular, so we do not add ed. The past tense is ate."}, {"k": "g_irrpast", "p": "What is the past tense of make?", "c": ["made", "maked", "makes", "making"], "a": 0, "w": "Make is irregular. Its past tense is made."}, {"k": "g_irrpast", "p": "Which verb best completes the sentence?", "x": "Last night, the baby ______ milk from her cup.", "c": ["drank", "drinked", "drinking", "drunked"], "a": 0, "w": "Drink is irregular. Its past tense is drank."}, {"k": "g_irrpast", "p": "Which shows a verb and its correct past tense?", "c": ["find, found", "find, finded", "find, founded", "find, finds"], "a": 0, "w": "Find is irregular. Its past tense is found, not finded."}, {"k": "g_tenses", "p": "Which verb best completes the sentence?", "x": "Right now, Mia ______ her teeth.", "c": ["brushes", "brushed", "brushing", "will brushed"], "a": 0, "w": "Right now tells about the present, so we use the present tense verb brushes."}, {"k": "g_tenses", "p": "Which verb best completes the sentence?", "x": "Last night, we ______ a movie.", "c": ["watched", "watch", "watches", "watching"], "a": 0, "w": "Last night already happened, so the verb should be past tense: watched."}, {"k": "g_tenses", "p": "Which sentence tells about the past?", "c": ["Jay jumped over the puddle.", "Jay jumps over the puddle.", "Jay will jump over the puddle.", "Jay is jumping over the puddle."], "a": 0, "w": "Jumped ends in ed, which shows the action already happened."}, {"k": "g_tenses", "p": "Which verb best completes the sentence?", "x": "Every day, the sun ______ in the east.", "c": ["rises", "rose", "rised", "rising"], "a": 0, "w": "Every day tells about something that happens now and again, so we use the present tense: rises."}, {"k": "g_tenses", "p": "Which sentence changes this one to past tense?", "x": "The dogs bark at the mail carrier.", "c": ["The dogs barked at the mail carrier.", "The dogs barks at the mail carrier.", "The dogs barking at the mail carrier.", "The dogs will bark at the mail carrier."], "a": 0, "w": "Adding ed to bark makes the past tense verb barked."}, {"k": "g_tenses", "p": "Which verb best completes the second sentence?", "x": "Today I ride my bike. Yesterday I ______ my bike.", "c": ["rode", "rided", "rides", "ride"], "a": 0, "w": "Ride is irregular. Yesterday tells about the past, so the verb is rode."}, {"k": "g_linking", "p": "Tap the linking verb.", "t": "tap", "c": ["The", "soup", "is", "hot."], "a": 2, "w": "Is links the soup to hot, the word that describes it."}, {"k": "g_linking", "p": "Which linking verb completes the sentence?", "x": "I ______ ready for the test.", "c": ["am", "is", "are", "be"], "a": 0, "w": "We use am with I: I am ready."}, {"k": "g_linking", "p": "Which linking verb completes the sentence?", "x": "The puppies ______ sleepy after their walk yesterday.", "c": ["were", "was", "is", "am"], "a": 0, "w": "Puppies means more than one, and yesterday is in the past, so we use were."}, {"k": "g_linking", "p": "Which sentence has a linking verb?", "c": ["My sister is a nurse.", "My sister runs fast.", "My sister jumps rope.", "My sister eats lunch."], "a": 0, "w": "Is links my sister to nurse, the word that names what she is."}, {"k": "g_linking", "p": "The linking verb was connects the sky to which word?", "x": "The sky was gray this morning.", "c": ["gray", "morning", "this", "The"], "a": 0, "w": "Was links the sky to gray, the word that describes the sky."}, {"k": "g_linking", "p": "Which linking verb completes the sentence?", "x": "You ______ my best friend.", "c": ["are", "is", "am", "was"], "a": 0, "w": "We use are with you: You are my best friend."}, {"k": "g_linking", "p": "Which linking verb completes the sentence?", "x": "Last year, Mr. Lee ______ our coach.", "c": ["was", "were", "are", "am"], "a": 0, "w": "Mr. Lee is one person and last year is in the past, so we use was."}, {"k": "g_linking", "p": "Which sentence uses a linking verb correctly?", "c": ["We are excited for the play.", "We is excited for the play.", "We am excited for the play.", "We was excited for the play."], "a": 0, "w": "We use are with we. Are links we to excited."}, {"k": "g_linking", "p": "Which word is an action verb, not a linking verb?", "c": ["jump", "am", "were", "is"], "a": 0, "w": "Jump shows an action. Am, were and is are linking verbs."}, {"k": "g_plural", "p": "What is the plural of box?", "c": ["boxes", "boxs", "boxies", "boxen"], "a": 0, "w": "Words that end in x need es to make them plural: boxes."}, {"k": "g_plural", "p": "What is the plural of puppy?", "c": ["puppies", "puppys", "puppyes", "puppis"], "a": 0, "w": "Puppy ends in a consonant and y, so change the y to i and add es."}, {"k": "g_plural", "p": "Which word completes the sentence?", "x": "I picked three ______ from the tree.", "c": ["apples", "applees", "appleies", "apple"], "a": 0, "w": "Three means more than one, so add s to make apples."}, {"k": "g_plural", "p": "Which word is plural?", "c": ["benches", "bench", "branch", "brush"], "a": 0, "w": "Benches means more than one bench. We added es because bench ends in ch."}, {"k": "g_plural", "p": "Which sentence spells the plural noun correctly?", "c": ["The babies napped after lunch.", "The babys napped after lunch.", "The babyes napped after lunch.", "The babis napped after lunch."], "a": 0, "w": "Baby ends in a consonant and y, so change the y to i and add es: babies."}, {"k": "g_plural", "p": "Why do we add es to make dish plural?", "c": ["It ends in sh.", "It ends in a vowel.", "It is a long word.", "It ends in y."], "a": 0, "w": "Words that end in sh, ch, s or x get es to make them plural: dishes."}, {"k": "g_plural", "p": "Which plural is spelled correctly?", "c": ["toys", "toies", "toyes", "toyies"], "a": 0, "w": "Toy has a vowel before the y, so we just add s."}, {"k": "g_plural", "p": "Tap the plural noun.", "t": "tap", "c": ["The", "fox", "ran", "past", "two", "buses."], "a": 5, "w": "Buses means more than one bus. Bus ends in s, so we add es."}, {"k": "g_plural", "p": "Which word completes the sentence?", "x": "The class read three ______ about space.", "c": ["stories", "storys", "storyes", "storeis"], "a": 0, "w": "Story ends in a consonant and y, so change the y to i and add es."}, {"k": "g_irrplural", "p": "Which word completes the sentence?", "x": "I brush my ______ every morning.", "c": ["teeth", "tooths", "teeths", "toothes"], "a": 0, "w": "Tooth has an irregular plural. One tooth, many teeth."}, {"k": "g_irrplural", "p": "What is the plural of mouse?", "c": ["mice", "mouses", "mices", "mouse's"], "a": 0, "w": "Mouse has an irregular plural. One mouse, two mice."}, {"k": "g_irrplural", "p": "Which sentence uses the plural noun correctly?", "c": ["The children played on the swings.", "The childs played on the swings.", "The childrens played on the swings.", "The childes played on the swings."], "a": 0, "w": "Child has an irregular plural. One child, many children."}, {"k": "g_irrplural", "p": "Which word completes the sentence?", "x": "Four ______ swam in the pond.", "c": ["geese", "gooses", "geeses", "goose"], "a": 0, "w": "Goose has an irregular plural. One goose, four geese."}, {"k": "g_irrplural", "p": "Tap the irregular plural noun.", "t": "tap", "c": ["Two", "men", "carried", "the", "long", "table."], "a": 1, "w": "Men is the plural of man. It does not end in s, so it is irregular."}, {"k": "g_irrplural", "p": "Which word stays the same when it means one or more than one?", "c": ["sheep", "cow", "horse", "pig"], "a": 0, "w": "We say one sheep and ten sheep. The word does not change."}, {"k": "g_irrplural", "p": "Which word completes the sentence?", "x": "I saw three ______ in the tank.", "c": ["fish", "fishs", "fishys", "fishis"], "a": 0, "w": "Fish stays the same for one or more: one fish, three fish."}, {"k": "g_irrplural", "p": "Which word completes the sentence?", "x": "My ______ were cold after I walked in the snow.", "c": ["feet", "foots", "feets", "footes"], "a": 0, "w": "Foot has an irregular plural. One foot, two feet."}, {"k": "g_irrplural", "p": "What is the plural of woman?", "c": ["women", "womans", "womens", "womanes"], "a": 0, "w": "Woman has an irregular plural. One woman, two women."}, {"k": "g_irrplural", "p": "Which word should replace deers?", "x": "We saw two deers in the woods.", "c": ["deer", "deeres", "deeries", "dear"], "a": 0, "w": "Deer stays the same for one or more: one deer, two deer."}, {"k": "g_collective", "p": "Which collective noun completes the sentence?", "x": "A ______ of birds flew over the lake.", "c": ["flock", "pack", "herd", "school"], "a": 0, "w": "A group of birds is called a flock."}, {"k": "g_collective", "p": "Which word names a group of players?", "c": ["team", "coach", "ball", "game"], "a": 0, "w": "Team is a collective noun. It names a group of players."}, {"k": "g_collective", "p": "Tap the collective noun.", "t": "tap", "c": ["A", "herd", "of", "cows", "ate", "grass."], "a": 1, "w": "Herd is a collective noun. It names a group of cows."}, {"k": "g_collective", "p": "Which collective noun completes the sentence?", "x": "A ______ of fish swam past the boat.", "c": ["school", "herd", "flock", "team"], "a": 0, "w": "A group of fish is called a school."}, {"k": "g_collective", "p": "Which word is a collective noun?", "c": ["class", "student", "desk", "pencil"], "a": 0, "w": "Class names a whole group of students, so it is a collective noun."}, {"k": "g_collective", "p": "Which sentence uses a collective noun?", "c": ["The crowd cheered at the race.", "The girl cheered at the race.", "The boy ran in the race.", "I cheered at the race."], "a": 0, "w": "Crowd is a collective noun. It names a group of people."}, {"k": "g_collective", "p": "Which collective noun completes the sentence?", "x": "A ______ of wolves howled at the moon.", "c": ["pack", "flock", "school", "bunch"], "a": 0, "w": "A group of wolves is called a pack."}, {"k": "g_collective", "p": "The collective noun family names a group of what?", "x": "My family went camping by the river.", "c": ["people", "animals", "trees", "tools"], "a": 0, "w": "A family is a group of people."}, {"k": "g_collective", "p": "Which collective noun completes the sentence?", "x": "Our ______ took a field trip to the farm.", "c": ["class", "herd", "flock", "pack"], "a": 0, "w": "A class is a group of students, so it fits a field trip."}, {"k": "g_collective", "p": "Which collective noun completes the sentence?", "x": "A ______ of bees buzzed near the hive.", "c": ["swarm", "herd", "pack", "team"], "a": 0, "w": "A large group of bees flying together is called a swarm."}, {"k": "g_reflexive", "p": "Which word completes the sentence?", "x": "I made ______ a sandwich.", "c": ["myself", "himself", "ourselves", "themselves"], "a": 0, "w": "The sentence starts with I, so we use myself."}, {"k": "g_reflexive", "p": "Which word completes the sentence?", "x": "The boys built the fort by ______.", "c": ["themselves", "himself", "theirselves", "ourself"], "a": 0, "w": "The boys means more than one, so we use themselves. Theirselves is not a real word."}, {"k": "g_reflexive", "p": "Tap the reflexive pronoun.", "t": "tap", "c": ["She", "saw", "herself", "in", "the", "mirror."], "a": 2, "w": "Herself ends in self and points back to she."}, {"k": "g_reflexive", "p": "Which word completes the sentence?", "x": "We cleaned the room by ______.", "c": ["ourselves", "ourself", "themselves", "myself"], "a": 0, "w": "The sentence starts with We, so we use ourselves."}, {"k": "g_reflexive", "p": "Which sentence uses a reflexive pronoun correctly?", "c": ["He tied his shoes by himself.", "He tied his shoes by hisself.", "He tied his shoes by herself.", "He tied his shoes by myself."], "a": 0, "w": "Himself points back to he. Hisself is not a real word."}, {"k": "g_reflexive", "p": "Which word completes the sentence?", "x": "You can do it ______!", "c": ["yourself", "myself", "himself", "itself"], "a": 0, "w": "The sentence talks to you, so we use yourself."}, {"k": "g_reflexive", "p": "Which word is a reflexive pronoun?", "c": ["themselves", "them", "they", "their"], "a": 0, "w": "Reflexive pronouns end in self or selves, like themselves."}, {"k": "g_reflexive", "p": "Which word completes the sentence?", "x": "The cat licked ______ clean.", "c": ["itself", "itselves", "themselves", "myself"], "a": 0, "w": "The cat is one animal, so we use itself."}, {"k": "g_reflexive", "p": "Which word should replace hisself?", "x": "Grandpa taught hisself to whistle.", "c": ["himself", "hisselves", "themself", "herself"], "a": 0, "w": "Hisself is not a real word. The correct reflexive pronoun for Grandpa is himself."}, {"k": "g_reflexive", "p": "In this sentence, which word does ourselves point back to?", "x": "We painted the fence ourselves.", "c": ["We", "painted", "fence", "the"], "a": 0, "w": "Ourselves is a reflexive pronoun. It points back to We, the people who did the painting."}, {"k": "g_pronoun", "p": "Which pronoun completes the sentence?", "x": "______ and I went to the park after school.", "c": ["She", "Her", "Him", "Them"], "a": 0, "w": "She is a subject pronoun. It belongs in the naming part: She and I went."}, {"k": "g_pronoun", "p": "Which pronoun completes the sentence?", "x": "Dad gave ______ a big hug.", "c": ["me", "I", "we", "she"], "a": 0, "w": "Me is an object pronoun. It comes after an action word like gave."}, {"k": "g_pronoun", "p": "Which sentence uses pronouns correctly?", "c": ["They helped us carry the boxes.", "Them helped us carry the boxes.", "They helped we carry the boxes.", "Them helped we carry the boxes."], "a": 0, "w": "They is a subject pronoun for the naming part. Us is an object pronoun after helped."}, {"k": "g_pronoun", "p": "Which pronoun can replace Grandma?", "x": "Grandma baked a pie.", "c": ["She", "Her", "Him", "They"], "a": 0, "w": "Grandma is the naming part, so we use the subject pronoun she."}, {"k": "g_pronoun", "p": "Which pronoun can replace the boys?", "x": "I played catch with the boys.", "c": ["them", "they", "he", "we"], "a": 0, "w": "The boys comes after with, so we use the object pronoun them."}, {"k": "g_pronoun", "p": "Which pronoun completes the sentence?", "x": "Ms. Diaz asked ______ to pass out the papers.", "c": ["him", "he", "they", "we"], "a": 0, "w": "Him is an object pronoun. It comes after the action word asked."}, {"k": "g_adjadv", "p": "Tap the adjective.", "t": "tap", "c": ["A", "tiny", "ant", "carried", "a", "crumb."], "a": 1, "w": "Tiny is an adjective. It describes the ant by telling what size."}, {"k": "g_adjadv", "p": "Which word best completes the sentence?", "x": "The turtle walked ______.", "c": ["slowly", "slow", "slowness", "slows"], "a": 0, "w": "Slowly is an adverb. It tells how the turtle walked."}, {"k": "g_adjadv", "p": "Which word in the sentence is an adverb?", "x": "The kids laughed loudly at the joke.", "c": ["loudly", "kids", "joke", "laughed"], "a": 0, "w": "Loudly is an adverb. It tells how the kids laughed."}, {"k": "g_adjadv", "p": "Which word in the sentence is an adjective?", "x": "We ate juicy peaches.", "c": ["juicy", "ate", "peaches", "We"], "a": 0, "w": "Juicy is an adjective. It describes the peaches."}, {"k": "g_adjadv", "p": "Which word best completes the sentence?", "x": "Grandma has a ______ garden.", "c": ["colorful", "colorfully", "colors", "coloring"], "a": 0, "w": "Colorful is an adjective. It describes the garden."}, {"k": "g_adjadv", "p": "Which sentence uses describing words correctly?", "c": ["The quick rabbit hopped quietly.", "The quickly rabbit hopped quiet.", "The quick rabbit hopped quiet.", "The quickly rabbit hopped quietly."], "a": 0, "w": "Quick is an adjective that describes the rabbit. Quietly is an adverb that tells how it hopped."}, {"k": "g_adjadv", "p": "What does the adverb gently tell?", "x": "Sam gently patted the kitten.", "c": ["how Sam patted the kitten", "what color the kitten is", "where Sam is", "who patted the kitten"], "a": 0, "w": "Gently is an adverb. It describes the verb patted by telling how."}, {"k": "g_adjadv", "p": "Which word best completes the sentence?", "x": "The ______ wind blew the leaves off the tree.", "c": ["strong", "strongly", "strength", "strongs"], "a": 0, "w": "Strong is an adjective. It describes the wind."}, {"k": "g_adjadv", "p": "Which word tells how the girl sang?", "x": "The girl sang sweetly in the choir.", "c": ["sweetly", "girl", "choir", "sang"], "a": 0, "w": "Sweetly is an adverb. It tells how she sang."}, {"k": "g_adjadv", "p": "Which word should replace quick?", "x": "The horse ran quick across the field.", "c": ["quickly", "quickest", "quickness", "quicken"], "a": 0, "w": "The word describes how the horse ran, so it must be the adverb quickly."}, {"k": "g_interj", "p": "Which word is an interjection?", "x": "Wow! Look at that rainbow.", "c": ["Wow", "Look", "rainbow", "that"], "a": 0, "w": "Wow is an interjection. It shows a strong feeling of surprise."}, {"k": "g_interj", "p": "Which interjection best fits the sentence?", "x": "______ I dropped my ice cream cone.", "c": ["Oh no!", "Hooray!", "Yum!", "Yippee!"], "a": 0, "w": "Oh no shows a sad or upset feeling, which fits dropping an ice cream cone."}, {"k": "g_interj", "p": "Which punctuation mark often comes after an interjection that shows strong feeling?", "c": ["exclamation point", "question mark", "apostrophe", "quotation mark"], "a": 0, "w": "An exclamation point shows strong feeling, so it often comes after an interjection."}, {"k": "g_interj", "p": "Which sentence uses an interjection correctly?", "c": ["Hooray! We won the game.", "Hooray? We won the game.", "Hooray' We won the game.", "Hooray We won the game."], "a": 0, "w": "Hooray shows strong feeling, so an exclamation point comes after it."}, {"k": "g_interj", "p": "Tap the interjection.", "t": "tap", "c": ["Yikes!", "The", "pan", "is", "hot."], "a": 0, "w": "Yikes is an interjection. It shows a strong feeling and has an exclamation point after it."}, {"k": "g_interj", "p": "Which interjection shows a happy feeling?", "c": ["Yay!", "Ouch!", "Oops!", "Uh oh!"], "a": 0, "w": "Yay shows happiness. Ouch shows pain, and oops and uh oh show a mistake."}, {"k": "g_compound", "p": "Which is a compound sentence?", "c": ["It rained, so we stayed inside.", "It rained all day.", "We stayed inside.", "Rain on the window."], "a": 0, "w": "It joins two sentences, It rained and we stayed inside, with a comma and so."}, {"k": "g_compound", "p": "Which word best joins the two parts?", "x": "I wanted to swim, ______ the pool was closed.", "c": ["but", "so", "or", "then"], "a": 0, "w": "But shows something different from what was wanted: I wanted to swim, but the pool was closed."}, {"k": "g_compound", "p": "Which word best joins the two parts?", "x": "The sky was dark, ______ we brought umbrellas.", "c": ["so", "but", "or", "until"], "a": 0, "w": "So tells what happened because of the dark sky."}, {"k": "g_compound", "p": "Which sentence correctly joins the two sentences?", "x": "Tom fed the dog. Kate fed the cat.", "c": ["Tom fed the dog, and Kate fed the cat.", "Tom fed the dog and, Kate fed the cat.", "Tom fed the dog, Kate fed the cat.", "Tom fed the dog and Kate, fed the cat."], "a": 0, "w": "To join two sentences, put a comma after the first sentence and then add and."}, {"k": "g_compound", "p": "Where does the comma go in this compound sentence?", "x": "We went to the farm and we picked berries.", "c": ["after farm", "after went", "after and", "after picked"], "a": 0, "w": "The comma goes at the end of the first sentence, right before and."}, {"k": "g_compound", "p": "Which two sentences make up this compound sentence?", "x": "The bell rang, and the students lined up.", "c": ["The bell rang. The students lined up.", "The bell. The students.", "Rang and lined up.", "The bell rang and. The students lined up."], "a": 0, "w": "Take away the comma and and, and you have two complete sentences."}, {"k": "g_compound", "p": "Which sentence means the same thing with the words moved around?", "x": "After lunch, we played outside.", "c": ["We played outside after lunch.", "We played lunch after outside.", "Outside played we after lunch.", "After outside, we played lunch."], "a": 0, "w": "Moving after lunch to the end keeps the same meaning."}, {"k": "g_series", "p": "Which sentence uses commas correctly?", "c": ["We need eggs, milk, and bread.", "We need eggs milk, and bread.", "We need, eggs milk and bread.", "We need eggs, milk and, bread."], "a": 0, "w": "Commas separate the items in a list: eggs, milk, and bread."}, {"k": "g_series", "p": "Where do the commas go?", "x": "I saw lions tigers and bears at the zoo.", "c": ["after lions and after tigers", "after saw and after lions", "after tigers and after and", "after bears and after zoo"], "a": 0, "w": "Commas separate the items in the list: lions, tigers, and bears."}, {"k": "g_series", "p": "Which list is written correctly?", "c": ["red, yellow, and blue", "red yellow, and blue", "red, yellow and, blue", "red, yellow, and, blue"], "a": 0, "w": "Put a comma after each item before the word and."}, {"k": "g_series", "p": "Why are commas used in this sentence?", "x": "Sam packed a ball, a towel, and a hat.", "c": ["to separate items in a list", "to end the sentence", "to show who owns something", "to join two words into one"], "a": 0, "w": "Commas separate the three things Sam packed."}, {"k": "g_series", "p": "Which list completes the sentence correctly?", "x": "For the picnic we brought ______.", "c": ["sandwiches, grapes, and juice", "sandwiches grapes, and juice", "sandwiches, grapes, and, juice", "sandwiches, grapes juice and"], "a": 0, "w": "Commas go between the items in a list, and and comes before the last item."}, {"k": "g_series", "p": "Which sentence needs commas?", "c": ["Mom planted roses tulips and daisies.", "Mom planted roses.", "Mom planted roses and tulips.", "Mom planted a garden."], "a": 0, "w": "It lists three flowers, so it needs commas: roses, tulips, and daisies."}, {"k": "g_consist", "p": "Which verb keeps the sentence in the same tense?", "x": "Yesterday we went to the park and ______ on the swings.", "c": ["played", "play", "plays", "will play"], "a": 0, "w": "Went is past tense, so the second verb should be past tense too: played."}, {"k": "g_consist", "p": "Which sentence keeps the verbs in the same tense?", "c": ["Ana opens the door and walks in.", "Ana opens the door and walked in.", "Ana opened the door and walks in.", "Ana will open the door and walked in."], "a": 0, "w": "Opens and walks are both present tense, so they match."}, {"k": "g_consist", "p": "Which word should be changed?", "x": "Last night, I ate dinner and wash the dishes.", "c": ["wash", "ate", "Last", "dinner"], "a": 0, "w": "Last night tells about the past, so wash should be washed to match ate."}, {"k": "g_consist", "p": "Which verb best completes the sentence?", "x": "Every morning, Ben wakes up and ______ his bed.", "c": ["makes", "made", "making", "will made"], "a": 0, "w": "Wakes is present tense, so the second verb should be present tense too: makes."}, {"k": "g_consist", "p": "Which sentence fixes the tense mistake?", "x": "The dog barked and runs to the gate.", "c": ["The dog barked and ran to the gate.", "The dog barked and running to the gate.", "The dog bark and ran to the gate.", "The dog barks and ran to the gate."], "a": 0, "w": "Barked and ran are both past tense, so the verbs match."}, {"k": "g_sva", "p": "Which verb completes the sentence?", "x": "The box of crayons ______ new.", "c": ["is", "are", "were", "be"], "a": 0, "w": "The subject is box, which is one thing. Of crayons does not change that, so we use is."}, {"k": "g_sva", "p": "Which verb completes the sentence?", "x": "The birds in the tree ______ loudly.", "c": ["sing", "sings", "singing", "is sing"], "a": 0, "w": "The subject is birds, which means more than one, so we use sing."}, {"k": "g_sva", "p": "Which sentence is correct?", "c": ["My friends play soccer.", "My friends plays soccer.", "My friend play soccer.", "My friends is playing soccer."], "a": 0, "w": "Friends means more than one, so the verb is play without an s."}, {"k": "g_sva", "p": "Which verb completes the sentence?", "x": "The girl with the red shoes ______ fast.", "c": ["runs", "run", "are running", "were running"], "a": 0, "w": "The subject is girl, which is one person. With the red shoes does not change that, so we use runs."}, {"k": "g_frag", "p": "Which is a run on sentence?", "c": ["I like cats they are soft.", "I like cats.", "Cats are soft.", "I like cats because they are soft."], "a": 0, "w": "I like cats they are soft joins two sentences with no end mark or joining word."}, {"k": "g_frag", "p": "Which choice fixes the run on sentence?", "x": "The sun came out we went outside.", "c": ["The sun came out. We went outside.", "The sun came out we. Went outside.", "The sun came. Out we went outside.", "The sun, came out we went outside."], "a": 0, "w": "Splitting it into two sentences, each with its own end mark, fixes the run on."}, {"k": "g_frag", "p": "Which group of words is a fragment?", "c": ["Ran to the store.", "Dad ran to the store.", "We ran home.", "The store is open."], "a": 0, "w": "Ran to the store does not tell who ran, so it is a fragment."}, {"k": "g_frag", "p": "Which choice fixes the fragment?", "x": "The tall giraffe.", "c": ["The tall giraffe ate leaves.", "The tall giraffe and.", "The tall, tall giraffe.", "Tall giraffe the."], "a": 0, "w": "Adding ate leaves gives the sentence a telling part, so now it is complete."}, {"k": "g_address", "p": "Which sentence uses a comma correctly?", "c": ["Max, please close the door.", "Max please, close the door.", "Max please close, the door.", "Max please close the door,"], "a": 0, "w": "Max is the person being spoken to, so a comma comes right after his name."}, {"k": "g_address", "p": "Where does the comma go?", "x": "Can you help me Mom?", "c": ["after me", "after Can", "after you", "after help"], "a": 0, "w": "Mom is the person being spoken to, so a comma goes before her name, after me."}, {"k": "g_address", "p": "Which sentence uses a comma correctly?", "c": ["Thank you, Mrs. Lopez.", "Thank you Mrs., Lopez.", "Thank, you Mrs. Lopez.", "Thank you Mrs. Lopez,"], "a": 0, "w": "Mrs. Lopez is the person being spoken to, so a comma sets off her name."}, {"k": "g_address", "p": "Why is there a comma in this sentence?", "x": "Lily, it is your turn.", "c": ["It sets off the name of the person being spoken to.", "It separates items in a list.", "It joins two sentences.", "It shows who owns something."], "a": 0, "w": "Lily is the person being spoken to, so a comma comes after her name."}, {"k": "g_lettercomma", "p": "Which greeting is written correctly?", "c": ["Dear Grandma,", "Dear, Grandma", "Dear Grandma", "Dear Grandma."], "a": 0, "w": "A comma goes after the name in the greeting of a letter."}, {"k": "g_lettercomma", "p": "Which closing is written correctly?", "c": ["Love,", "Love.", "Love", "Love?"], "a": 0, "w": "A comma goes after the closing of a letter."}, {"k": "g_lettercomma", "p": "Which part of the letter is missing a comma?", "x": "Dear Uncle Ray\nThank you for the book about trains. I look at it every night.\nYour nephew,\nOmar", "c": ["the greeting", "the closing", "the signature", "the body"], "a": 0, "w": "The greeting Dear Uncle Ray needs a comma after it."}, {"k": "g_lettercomma", "p": "What should be added after Sincerely?", "x": "Dear Ms. Park,\nOur class loved the visit to the fire station.\nSincerely\nRoom 12", "c": ["a comma", "a period", "a question mark", "an apostrophe"], "a": 0, "w": "Sincerely is the closing of the letter, and a comma comes after the closing."}, {"k": "g_lettercomma", "p": "Which greeting and closing are both written correctly?", "c": ["Dear Sam, ... Your pal,", "Dear Sam ... Your pal,", "Dear Sam, ... Your pal", "Dear, Sam ... Your, pal"], "a": 0, "w": "A comma goes after the greeting and after the closing."}, {"k": "g_perfect", "p": "Which verb completes the sentence?", "x": "We have ______ our lunch.", "c": ["eaten", "ate", "eat", "eating"], "a": 0, "w": "After have, we use eaten: have eaten. Ate does not go with have."}, {"k": "g_perfect", "p": "Which verb completes the sentence?", "x": "Maya has ______ to the store.", "c": ["gone", "went", "go", "goes"], "a": 0, "w": "After has, we use gone: has gone. Went does not go with has."}, {"k": "g_perfect", "p": "Which sentence is correct?", "c": ["The plants have grown tall.", "The plants have grew tall.", "The plants has grown tall.", "The plants have grow tall."], "a": 0, "w": "Plants means more than one, so we use have, and grown goes with have."}, {"k": "g_perfect", "p": "Which verb completes the sentence?", "x": "By noon, the snow had ______.", "c": ["melted", "melt", "melting", "melts"], "a": 0, "w": "After had, a regular verb ends in ed: had melted."}, {"k": "g_progressive", "p": "Which helping verb completes the sentence?", "x": "Right now, the baby ______ sleeping.", "c": ["is", "are", "were", "be"], "a": 0, "w": "Right now shows ongoing action, and the baby is one person, so we use is sleeping."}, {"k": "g_progressive", "p": "Which helping verb completes the sentence?", "x": "Tomorrow, we ______ hiking in the woods.", "c": ["will be", "was", "were", "are being"], "a": 0, "w": "Tomorrow is in the future, so we use will be with hiking."}, {"k": "g_progressive", "p": "Which sentence shows an action that was going on in the past?", "c": ["We were playing chess.", "We played chess.", "We play chess.", "We will play chess."], "a": 0, "w": "Were plus an ing verb shows an action that was going on in the past."}, {"k": "g_progressive", "p": "Which verb completes the sentence?", "x": "The birds are ______ a nest.", "c": ["building", "build", "builds", "built"], "a": 0, "w": "After are, we use an ing verb to show ongoing action: are building."}, {"k": "g_formal", "p": "Which sentence is best for a thank you letter to the principal?", "c": ["Thank you for visiting our class.", "Thanks a bunch for coming!", "Hey, that was super cool!", "You rock for coming!"], "a": 0, "w": "Formal language is polite and clear, which fits a letter to an adult at school."}, {"k": "g_formal", "p": "Which sentence uses informal language?", "c": ["Hey, what's up?", "Good morning, Mr. Brown.", "May I please have a pencil?", "Thank you for your help."], "a": 0, "w": "Hey, what's up? is a relaxed way to talk to a friend, so it is informal."}, {"k": "g_formal", "p": "Which sentence belongs in a school report about frogs?", "c": ["Frogs are amphibians.", "Frogs are, like, so cool.", "Frogs are awesome, dude.", "Frogs are super duper neat."], "a": 0, "w": "A report uses formal language. Frogs are amphibians states a fact clearly."}, {"k": "g_formal", "p": "Who would you most likely use informal language with?", "c": ["your best friend at recess", "the principal in a letter", "a visitor at a school assembly", "a teacher reading your report"], "a": 0, "w": "Informal language is for friends and family, like your best friend at recess."}, {"k": "g_prep", "p": "Tap the preposition.", "t": "tap", "c": ["The", "cat", "hid", "under", "the", "bed."], "a": 3, "w": "Under is a preposition. It tells where the cat hid."}, {"k": "g_prep", "p": "Which word shows where the ball rolled?", "x": "The ball rolled ______ the couch.", "c": ["under", "quickly", "happy", "ran"], "a": 0, "w": "Under is a preposition. It tells where the ball rolled."}, {"k": "g_prep", "p": "What is the prepositional phrase in this sentence?", "x": "We ate snacks after the game.", "c": ["after the game", "We ate", "ate snacks", "snacks after"], "a": 0, "w": "After the game starts with the preposition after and tells when."}, {"k": "g_prep", "p": "Which word shows when?", "x": "We go home ______ school.", "c": ["after", "under", "between", "beside"], "a": 0, "w": "After is a preposition that tells when we go home."}, {"k": "w_sources", "p": "Which source would best help you learn what koalas eat?", "c": ["A book about koalas", "A book about trains", "A map of our town", "A song about the ocean"], "a": 0, "w": "A book about koalas will have facts about them, like what they eat."}, {"k": "w_sources", "p": "Which note is the best short way to save this fact?", "x": "Fact from a book: Sea turtles lay their eggs in the sand on the beach.", "c": ["sea turtles: lay eggs in beach sand", "turtles are so cool", "sand is hot", "fun beach trip"], "a": 0, "w": "Good notes are short and keep the important words from the fact."}, {"k": "w_sources", "p": "What fact can Lena write down from the video?", "x": "Lena watched a video about frogs. In the video, a tadpole slowly grew legs and lost its tail.", "c": ["Tadpoles grow legs as they change into frogs.", "Frogs can fly over ponds.", "Tadpoles grow feathers.", "Frogs are born with fur."], "a": 0, "w": "The video showed a tadpole growing legs, so that is a fact Lena learned from it."}, {"k": "w_sources", "p": "What fact can you gather from this picture?", "x": "The picture shows a squirrel holding an acorn in its paws and burying it in the dirt.", "c": ["The squirrel is burying an acorn.", "The squirrel is swimming in a lake.", "The squirrel is eating a carrot.", "The squirrel is asleep in a nest."], "a": 0, "w": "The picture shows the squirrel putting an acorn in the dirt."}, {"k": "w_sources", "p": "Jay is writing about how to plant a seed. He planted beans with his grandpa last spring. Where can Jay get information?", "c": ["From his own memory of planting beans", "From a story about a dragon", "From a menu at a restaurant", "From a poster about soccer"], "a": 0, "w": "Writers can use what they remember from real life. Jay already planted beans, so he knows the steps."}, {"k": "w_sources", "p": "Which question could this book help you answer?", "x": "Book title: All About Rain", "c": ["Where does rain come from?", "How do cats purr?", "Who won the soccer game?", "What is a good name for a dog?"], "a": 0, "w": "A book about rain would tell facts about rain, like where it comes from."}, {"k": "w_sources", "p": "Why do writers take notes when they research?", "c": ["To remember the important facts they find", "To copy a whole book word for word", "To make their writing longer", "To draw pictures of the cover"], "a": 0, "w": "Notes help writers remember key facts so they can use them later in their own words."}, {"k": "w_sources", "p": "Which fact from this text answers the question \"When do bats hunt?\"", "x": "Bats sleep during the day. They hunt for food at night. Many bats eat insects.", "c": ["Bats hunt for food at night.", "Bats sleep during the day.", "Many bats eat insects.", "Bats hang upside down."], "a": 0, "w": "The question asks WHEN bats hunt. The text says they hunt at night."}, {"k": "w_sources", "p": "Mia wants to learn how firefighters do their job. Which source would help her most?", "c": ["A video of a firefighter talking about her work", "A video about baking bread", "A book of jokes about cats", "A map of the ocean"], "a": 0, "w": "A firefighter can tell Mia real facts about the job."}, {"k": "w_sources", "p": "Which note also belongs on this list?", "x": "Notes about owls:\n1. hunt at night\n2. ______\n3. can turn their heads far around", "c": ["have big eyes to see in the dark", "my sister likes pink", "it rained on Monday", "pizza is my favorite"], "a": 0, "w": "All the notes should be facts about owls. Only this one is about owls."}, {"k": "w_facts", "p": "Which detail fits this topic?", "x": "Topic: How sharks find food", "c": ["Sharks can smell blood in the water from far away.", "My brother has a toy shark.", "The beach has soft white sand.", "Whales sing songs to each other."], "a": 0, "w": "The topic is how sharks find food. A strong sense of smell helps them find it."}, {"k": "w_facts", "p": "Which sentence does NOT belong?", "x": "Cactus plants grow in the desert. They store water in their thick stems. My favorite color is green. Their sharp spines protect them.", "c": ["My favorite color is green.", "Cactus plants grow in the desert.", "They store water in their thick stems.", "Their sharp spines protect them."], "a": 0, "w": "All the other sentences tell about cactus plants. A favorite color is off topic."}, {"k": "w_facts", "p": "Which detail best tells more about the topic sentence?", "x": "Topic sentence: Firefighters have many jobs.", "c": ["They put out fires and help people who are hurt.", "Fire trucks are often red.", "I want a red bike.", "My dad cooks on the grill."], "a": 0, "w": "The topic is the jobs firefighters do. This detail names two of those jobs."}, {"k": "w_facts", "p": "Which detail would add the most to this paragraph?", "x": "Elephants are huge animals. They are the biggest animals on land. ______", "c": ["Their big ears help them stay cool.", "I saw a movie last night.", "Mice are tiny animals.", "My uncle drives a truck."], "a": 0, "w": "This detail tells another fact about elephants, so it develops the topic."}, {"k": "w_facts", "p": "Which fact would help a report about the sun?", "c": ["The sun gives Earth light and heat.", "I like to eat sunflower seeds.", "My friend wears sunglasses.", "Sunday is a day of the weekend."], "a": 0, "w": "The other choices have the word \"sun\" in them, but only this one is a fact about the sun."}, {"k": "w_facts", "p": "Which detail would best explain this topic?", "x": "Topic: Why we need sleep", "c": ["Sleep helps your body grow and rest.", "Beds can be big or small.", "My pillow is blue.", "Some people snore loudly."], "a": 0, "w": "The topic asks WHY we need sleep. This detail gives a reason."}, {"k": "w_facts", "p": "Which sentence should Max take out of his writing?", "x": "Volcanoes are openings in the Earth. Hot melted rock can flow out. I went to the zoo on Friday. Some volcanoes are under the sea.", "c": ["I went to the zoo on Friday.", "Volcanoes are openings in the Earth.", "Hot melted rock can flow out.", "Some volcanoes are under the sea."], "a": 0, "w": "Max is writing about volcanoes. A trip to the zoo does not belong."}, {"k": "w_facts", "p": "Why should writers leave out details that do not fit the topic?", "c": ["They can confuse the reader.", "They make the title too short.", "They use too many capital letters.", "They make the pictures smaller."], "a": 0, "w": "Off topic details pull the reader away from the main idea."}, {"k": "w_facts", "p": "Which detail is the most specific?", "x": "Topic: Hummingbirds are tiny birds.", "c": ["Some hummingbirds are about as long as your finger.", "Hummingbirds are birds.", "Birds are nice.", "I saw a bird one time."], "a": 0, "w": "A specific detail gives exact information. Comparing the size to a finger helps the reader picture it."}, {"k": "w_facts", "p": "Which detail fits under this heading?", "x": "Heading: What Dogs Need", "c": ["Dogs need fresh water every day.", "Dogs come in many colors.", "Some dogs have short tails.", "A baby dog is a puppy."], "a": 0, "w": "All the choices are about dogs, but only this one tells something dogs need."}, {"k": "w_organize", "p": "In a piece about making a sandwich, which step goes first?", "c": ["Get out two slices of bread.", "Eat the sandwich.", "Cut the sandwich in half.", "Put the top slice on."], "a": 0, "w": "You need the bread before you can do any of the other steps."}, {"k": "w_organize", "p": "Which word belongs in Box 3 to keep the plan in order?", "x": "Plan for a report on seasons:\nBox 1: Spring\nBox 2: Summer\nBox 3: ______\nBox 4: Winter", "c": ["Fall", "Monday", "Rain", "Snowman"], "a": 0, "w": "The seasons go spring, summer, fall, then winter."}, {"k": "w_organize", "p": "Which detail goes with this main point?", "x": "Main point: Frogs are good jumpers.", "c": ["Their strong back legs push them far.", "Frogs lay eggs in water.", "Some frogs are bright green.", "Frogs eat flies."], "a": 0, "w": "The point is about jumping. Strong back legs explain how frogs jump."}, {"k": "w_organize", "p": "Which detail should go under Point 2?", "x": "Point 1: What cats eat\nPoint 2: Where cats sleep", "c": ["Many cats nap in sunny spots.", "Cats eat fish and meat.", "Some cat food is crunchy.", "Cats lick their bowls clean."], "a": 0, "w": "Point 2 is about where cats sleep. Napping in sunny spots tells where."}, {"k": "w_organize", "p": "What should a writer do before writing a first draft?", "c": ["Plan the ideas and put them in order", "Draw the final cover", "Make the final neat copy", "Share it with the whole school"], "a": 0, "w": "Planning first helps a writer know what to say and in what order."}, {"k": "w_organize", "p": "Where should this sentence go in a report?", "x": "Sentence: In this report, you will learn about honeybees.", "c": ["At the beginning", "In the middle", "At the end", "After the last fact"], "a": 0, "w": "This sentence tells what the report is about, so it belongs at the beginning."}, {"k": "w_organize", "p": "Where should this sentence go in a report?", "x": "Sentence: Now you know why bees are so important.", "c": ["At the end", "At the beginning", "Before the title", "Right after the first sentence"], "a": 0, "w": "\"Now you know\" wraps up the report, so it belongs at the end."}, {"k": "w_organize", "p": "Which plan for a report about a pumpkin is in the right order?", "c": ["seed, sprout, vine, flower, pumpkin", "pumpkin, seed, flower, vine, sprout", "flower, seed, pumpkin, sprout, vine", "vine, pumpkin, sprout, seed, flower"], "a": 0, "w": "A pumpkin starts as a seed, sprouts, grows a vine, makes flowers, and then grows a pumpkin."}, {"k": "w_organize", "p": "Which heading fits all of these notes?", "x": "Notes:\nlay eggs\nbuild nests\nhave feathers", "c": ["Birds", "Fish", "Weather", "Trucks"], "a": 0, "w": "Laying eggs, building nests and having feathers are all facts about birds."}, {"k": "w_organize", "p": "Which sentence fits the middle of this plan?", "x": "Beginning: My family went camping.\nMiddle: ______\nEnd: We drove home tired and happy.", "c": ["We hiked and cooked food over the fire.", "Last week, my family planned a trip.", "Now I can't wait to go again!", "My story is called Camping."], "a": 0, "w": "The middle tells what happened during the trip, between going and coming home."}, {"k": "w_topic", "p": "Which is the best opening sentence for a report about ants?", "c": ["Ants are tiny insects that work together in big groups.", "The end of the report is near.", "One ant carried a crumb yesterday.", "Do you like pizza with cheese?"], "a": 0, "w": "A good opening tells the reader what the whole piece will be about."}, {"k": "w_topic", "p": "Which topic sentence fits these details best?", "x": "______ Rabbits have long ears that help them hear. They have strong back legs for hopping. Their front teeth never stop growing.", "c": ["A rabbit's body helps it in many ways.", "Rabbits are my favorite pets.", "Carrots are orange.", "Hopping is fun."], "a": 0, "w": "Every detail tells how a body part helps a rabbit, so the topic sentence should say that."}, {"k": "w_topic", "p": "What is the job of a topic sentence?", "c": ["To tell the reader what the writing is about", "To tell how the story ends", "To list the writer's friends", "To tell the reader to stop"], "a": 0, "w": "The topic sentence comes first and tells the reader the main idea."}, {"k": "w_topic", "p": "Which opening would make a reader want to learn about octopuses?", "c": ["Did you know an octopus has three hearts?", "This is about something.", "Octopus.", "I am done writing now."], "a": 0, "w": "A surprising fact or question hooks the reader and names the topic."}, {"k": "w_topic", "p": "Which topic sentence matches these details?", "x": "Details: Trucks carry food to stores. Trains carry heavy loads. Planes carry mail across the country.", "c": ["Many vehicles help move things from place to place.", "Trains are very loud.", "Planes fly high in the sky.", "My family drives a van."], "a": 0, "w": "All three details tell how vehicles carry things, so this sentence covers them all."}, {"k": "w_topic", "p": "Which is a stronger opening than this one?", "x": "Weak opening: This is about weather.", "c": ["Weather changes every day, and it can be sunny, rainy, or snowy.", "This is about weather and stuff.", "Weather.", "I am going to tell you about it."], "a": 0, "w": "A strong opening names the topic and gives the reader an idea of what is coming."}, {"k": "w_topic", "p": "What topic does this opening introduce?", "x": "Have you ever looked up at night and seen tiny points of light? Those are stars, and they are giant balls of hot gas.", "c": ["Stars", "Clouds", "Rainbows", "Birds"], "a": 0, "w": "The opening asks about points of light at night and then names them: stars."}, {"k": "w_topic", "p": "Which is the best opening for a piece that teaches how to wash a dog?", "c": ["Washing a dog is easy if you follow these steps.", "Dry the dog with a towel.", "Dogs bark at the mail carrier.", "That is how you wash a dog!"], "a": 0, "w": "It names the topic and tells the reader that steps are coming."}, {"k": "w_topic", "p": "Which sentence would NOT work as a topic sentence for a report about recycling?", "c": ["My dog likes to chase his ball.", "Recycling helps keep our planet clean.", "There are many ways to recycle at home.", "Recycling turns old things into new things."], "a": 0, "w": "The other sentences are about recycling. A dog chasing a ball is a different topic."}, {"k": "w_end", "p": "Which concluding sentence best wraps up a report about bees?", "c": ["Bees are small, but they do big jobs for our world.", "Bees have six legs.", "Next, I will tell you about wasps.", "What is your name?"], "a": 0, "w": "A conclusion sums up the main idea. It does not add a new fact or topic."}, {"k": "w_end", "p": "Which sentence best ends this opinion piece?", "x": "I think our class should have a reading corner. It would give us a quiet place to read. We could share books with friends. ______", "c": ["That is why a reading corner would be great for our class.", "Books have pages.", "My sister has a red backpack.", "First, we need some pillows."], "a": 0, "w": "A good ending goes back to the opinion and wraps it up."}, {"k": "w_end", "p": "What does a good conclusion do?", "c": ["It wraps up the main idea of the writing.", "It starts a brand new topic.", "It repeats the title over and over.", "It asks the reader to draw a picture."], "a": 0, "w": "The conclusion is the last part. It reminds the reader of the main idea."}, {"k": "w_end", "p": "Which ending restates the opinion in NEW words?", "x": "Opinion: Dogs make great pets.", "c": ["For all these reasons, a dog is a wonderful pet to have.", "Dogs make great pets.", "Some dogs like to swim.", "Cats sleep a lot."], "a": 0, "w": "It tells the same opinion again but in different words, and it points back to the reasons."}, {"k": "w_end", "p": "Which conclusion fits a piece that teaches how to plant a seed?", "c": ["Now you can watch your little plant grow!", "First, get a pot and some soil.", "Seeds come in paper packets.", "Plants need sun."], "a": 0, "w": "This sentence wraps up the steps and tells what happens when you are done."}, {"k": "w_end", "p": "Which is the WEAKEST ending for a report about the ocean?", "c": ["The end.", "The ocean is a huge home for many amazing animals.", "As you can see, the ocean is full of life.", "The ocean is an amazing place to learn about."], "a": 0, "w": "\"The end\" does not wrap up the topic. The other endings remind the reader what the report was about."}, {"k": "w_end", "p": "Which sentence best concludes this paragraph?", "x": "Recess gives kids time to run and play. It helps them rest their brains. Recess also helps kids make friends. ______", "c": ["Recess is an important part of every school day.", "Lunch comes after recess.", "I like the slide.", "Then the bell rang."], "a": 0, "w": "It sums up why recess matters, which ties all the details together."}, {"k": "w_end", "p": "Which phrase is a good way to start a conclusion?", "c": ["In conclusion,", "First,", "Once upon a time,", "Next,"], "a": 0, "w": "\"In conclusion\" tells the reader the writing is wrapping up."}, {"k": "w_end", "p": "Which conclusion matches this topic sentence?", "x": "Topic sentence: Trees help people in many ways.", "c": ["Trees give us shade, clean air, and wood, so they are very helpful.", "Trees can be very tall.", "My favorite tree has a swing.", "Leaves are green in summer."], "a": 0, "w": "The conclusion should go back to the main idea that trees help people."}, {"k": "w_edit", "p": "Which sentence is written correctly?", "c": ["My dog likes to dig in the yard.", "my dog likes to dig in the yard.", "My dog likes to dig in the yard", "My dog likes to dig in the yard?"], "a": 0, "w": "A sentence starts with a capital letter. This one tells something, so it ends with a period."}, {"k": "w_edit", "p": "Tap the word that needs a capital letter.", "t": "tap", "c": ["We", "went", "to", "the", "beach", "in", "july."], "a": 6, "w": "July is the name of a month, so it needs a capital J."}, {"k": "w_edit", "p": "Which word is spelled wrong?", "x": "The litle bird sang a happy song.", "c": ["litle", "bird", "sang", "happy"], "a": 0, "w": "The correct spelling is little, with two t's."}, {"k": "w_edit", "p": "Which is a complete sentence?", "c": ["The cat sat on the mat.", "On the mat.", "The cat on the.", "Sat on the mat."], "a": 0, "w": "A complete sentence tells who (the cat) and what they did (sat on the mat)."}, {"k": "w_edit", "p": "Which end mark does this sentence need?", "x": "Where is my red hat", "c": ["?", ".", "!", ","], "a": 0, "w": "This sentence asks something, so it needs a question mark."}, {"k": "w_edit", "p": "Which change fixes the mistake in this draft?", "x": "Draft: sam and I played ball at the park.", "c": ["Change sam to Sam.", "Change ball to Ball.", "Change park to Park.", "Change played to Played."], "a": 0, "w": "Sam is a person's name and the first word, so it needs a capital S."}, {"k": "w_edit", "p": "Which is the best way to fix this run on sentence?", "x": "I ate lunch I played outside.", "c": ["I ate lunch. Then I played outside.", "I ate lunch I played outside.", "i ate lunch. then I played outside.", "I ate lunch, I played outside"], "a": 0, "w": "Two complete thoughts need to be split into two sentences, each with a capital and an end mark."}, {"k": "w_edit", "p": "Tap the word that is spelled wrong.", "t": "tap", "c": ["The", "frog", "jumpd", "into", "the", "pond."], "a": 2, "w": "The correct spelling is jumped. The ending ed is spelled with an e and a d."}, {"k": "w_edit", "p": "Which sentence uses commas correctly?", "c": ["We saw ducks, geese, and swans.", "We saw, ducks geese and swans.", "We saw ducks geese, and, swans.", "We, saw ducks geese and swans."], "a": 0, "w": "Commas go between the items in a list: ducks, geese, and swans."}, {"k": "w_evidence", "p": "Which detail from the story shows that Kim is caring?", "x": "Kim was outside when she saw a kitten stuck in a tree. She ran to get a ladder. She gently carried the kitten down.", "c": ["She gently carried the kitten down.", "Kim saw a kitten.", "The kitten was in a tree.", "Kim was outside."], "a": 0, "w": "Carrying the kitten gently shows that Kim cares about it."}, {"k": "w_evidence", "p": "Which detail best supports the idea that owls are good hunters?", "x": "Owls have soft feathers that let them fly very quietly. Owls can be brown, gray, or white. Some owls are as small as a sparrow.", "c": ["Owls have soft feathers that let them fly very quietly.", "Owls can be brown, gray, or white.", "Some owls are as small as a sparrow.", "An owl is a kind of bird."], "a": 0, "w": "Flying quietly helps an owl sneak up on its food. The other details do not tell about hunting."}, {"k": "w_evidence", "p": "Which sentence from the story shows that Ben feels sad?", "x": "It was a hot day. Ben had a chocolate ice cream cone. He dropped it on the sidewalk. His lip shook, and tears filled his eyes.", "c": ["His lip shook, and tears filled his eyes.", "It was a hot day.", "Ben had a chocolate ice cream cone.", "He dropped it on the sidewalk."], "a": 0, "w": "A shaking lip and tears are clues that Ben is sad."}, {"k": "w_evidence", "p": "Which answer uses evidence from the text best?", "x": "Question: Is Rosa a hard worker?\nText: Rosa practiced piano every day after school. She played the hard song again and again until she got it right.", "c": ["Yes, because she practiced every day until she got the song right.", "Yes, because she has a piano.", "No, because the song was hard.", "Yes, because pianos are big."], "a": 0, "w": "This answer uses details from the text to prove Rosa works hard."}, {"k": "w_evidence", "p": "What does it mean to use text evidence?", "c": ["Use details from the text to show your answer is right", "Make up a new ending for the story", "Guess what the author might like", "Copy the title of the book"], "a": 0, "w": "Text evidence means pointing to what the text says to back up your idea."}, {"k": "w_evidence", "p": "Which fact best supports this claim?", "x": "Claim: Camels are built for life in the desert.", "c": ["Camels can go many days without drinking water.", "Camels can be brown or tan.", "Camels are tall animals.", "A baby camel is called a calf."], "a": 0, "w": "Deserts have very little water, so going days without drinking helps camels survive there."}, {"k": "w_evidence", "p": "What idea do these details support?", "x": "Grandpa planted a garden. He watered it each morning and pulled out the weeds. By summer, it was full of tomatoes and beans.", "c": ["Grandpa took good care of his garden.", "Grandpa does not like plants.", "The garden was full of weeds.", "Grandpa forgot to water the garden."], "a": 0, "w": "Watering every morning and pulling weeds show that Grandpa cared for the garden."}, {"k": "w_evidence", "p": "Which phrase helps a writer bring in text evidence?", "c": ["The text says", "Once upon a time", "The end", "I wish that"], "a": 0, "w": "\"The text says\" tells the reader that a detail from the text is coming next."}, {"k": "w_evidence", "p": "Which answer best uses the text to tell why leaves change color?", "x": "In fall, days get shorter and cooler. Trees stop making the green coloring in their leaves. Then yellow and orange colors can show.", "c": ["Trees stop making green coloring, so yellow and orange can show.", "Leaves change because kids like to jump in them.", "Leaves change because of the rain.", "Leaves change color in the spring."], "a": 0, "w": "The text says trees stop making green, and then yellow and orange show."}, {"k": "w_opinion", "p": "Which sentence is an opinion?", "c": ["Pancakes are the best breakfast.", "Pancakes are made with flour.", "Pancakes are cooked in a pan.", "Some people eat pancakes with syrup."], "a": 0, "w": "\"The best\" tells what the writer thinks. Not everyone would agree, so it is an opinion."}, {"k": "w_opinion", "p": "Which sentence is a fact?", "c": ["A week has seven days.", "Fridays are the most fun.", "Mondays are boring.", "Weekends should be longer."], "a": 0, "w": "A fact can be proven true. You can count the days on a calendar."}, {"k": "w_opinion", "p": "Which opening names the topic AND states an opinion?", "c": ["Field trips are a great way to learn, and every class should take more.", "A field trip is when a class goes somewhere.", "Our class went to the farm.", "Buses take kids on field trips."], "a": 0, "w": "It names the topic, field trips, and tells what the writer thinks about them."}, {"k": "w_opinion", "p": "Tap the word that shows this sentence is an opinion.", "t": "tap", "c": ["Snow", "days", "are", "the", "best", "days", "of", "winter."], "a": 4, "w": "\"Best\" tells what the writer thinks. Other people might not agree."}, {"k": "w_opinion", "p": "Which sentence best begins this opinion piece?", "x": "______ I like it because it is quiet and has lots of books.", "c": ["I think the library is the best place in our school.", "Our school has a library.", "The library opens at eight.", "Books have spines and covers."], "a": 0, "w": "The next sentence gives reasons, so the opening needs to state an opinion first."}, {"k": "w_opinion", "p": "Lucy says, \"Cats are mammals.\" Is this a fact or an opinion?", "c": ["Fact, because it can be proven true", "Opinion, because Lucy likes cats", "Opinion, because it uses the word are", "Fact, because Lucy said it out loud"], "a": 0, "w": "Scientists agree that cats are mammals. It can be checked in a book, so it is a fact."}, {"k": "w_opinion", "p": "Which is the clearest opinion about rainy days?", "c": ["Rainy days are perfect for playing games inside.", "Rain falls from clouds.", "It rained two times this week.", "Some people carry umbrellas."], "a": 0, "w": "It tells what the writer thinks about rainy days. The others are facts."}, {"k": "w_opinion", "p": "Which word often shows that a sentence is an opinion?", "c": ["favorite", "seven", "Tuesday", "blue"], "a": 0, "w": "\"Favorite\" tells what someone likes best, and that is an opinion."}, {"k": "w_reasons", "p": "Which is the best reason to support this opinion?", "x": "Opinion: Our school should have a garden.", "c": ["Students could learn how food grows.", "Gardens have dirt.", "My mom likes roses.", "The school has a big gym."], "a": 0, "w": "A reason tells WHY. Learning how food grows is a reason a school garden would help."}, {"k": "w_reasons", "p": "Which sentence does NOT support this opinion?", "x": "Opinion: Reading before bed is a good habit.", "c": ["Some books have blue covers.", "Reading helps you calm down.", "Reading helps you learn new words.", "It is a cozy way to end the day."], "a": 0, "w": "The color of a book cover does not tell why reading before bed is good."}, {"k": "w_reasons", "p": "Which is the strongest reason for this opinion?", "x": "Opinion: Kids should wear helmets when they ride bikes.", "c": ["Helmets protect your head if you fall.", "Helmets come in many colors.", "My helmet has stickers.", "Bikes have two wheels."], "a": 0, "w": "Keeping your head safe is a strong reason to wear a helmet."}, {"k": "w_reasons", "p": "Which sentence gives a reason, not just an opinion?", "c": ["Bananas are easy to carry because they come in their own peel.", "Bananas are the best fruit.", "I love bananas so much.", "Bananas are yummy."], "a": 0, "w": "The word \"because\" leads to a reason that explains why bananas are great."}, {"k": "w_reasons", "p": "Which sentence is the best Reason 2?", "x": "Opinion: Winter is the best season.\nReason 1: You can build snowmen.\nReason 2: ______", "c": ["You can drink warm cocoa after sledding.", "Summer is very hot.", "Snow is white.", "Winter comes after fall."], "a": 0, "w": "It gives another reason why winter is fun, just like Reason 1."}, {"k": "w_reasons", "p": "Which reason would best convince a parent?", "x": "Opinion: Our family should get a cat.", "c": ["I will feed the cat and clean its litter box every day.", "Cats have whiskers.", "My friend's cat is gray.", "Cats were kept as pets long ago."], "a": 0, "w": "It shows the cat will be cared for, which is something a parent would want to know."}, {"k": "w_reasons", "p": "Which detail should the writer take out?", "x": "Opinion: Our class should go to the science museum.", "c": ["The museum's front doors are made of glass.", "We could see real dinosaur bones.", "We could try fun experiments.", "We could learn about space."], "a": 0, "w": "Glass doors are not a reason to visit. The others tell why the trip would be worth it."}, {"k": "w_reasons", "p": "Why does a writer give reasons in an opinion piece?", "c": ["To help the reader agree with the opinion", "To make the paper look neat", "To tell a story about a dragon", "To show how to spell hard words"], "a": 0, "w": "Reasons explain why the writer thinks that way, which can help the reader agree."}, {"k": "w_reasons", "p": "Which opinion does this reason support?", "x": "Reason: They give us fresh eggs.", "c": ["Chickens are great animals to have on a farm.", "Cows make good pets.", "Pigs like to roll in mud.", "Horses can run fast."], "a": 0, "w": "Fresh eggs come from chickens, so this reason supports having chickens."}, {"k": "w_link", "p": "Which linking word best fits the blank?", "x": "I like spring ______ the flowers bloom.", "c": ["because", "but", "or", "so"], "a": 0, "w": "\"Because\" tells the reason the writer likes spring."}, {"k": "w_link", "p": "Which word adds another idea?", "x": "Frogs can jump. They can ______ swim.", "c": ["also", "because", "but", "before"], "a": 0, "w": "\"Also\" adds one more thing frogs can do."}, {"k": "w_link", "p": "Which words best fill the blank?", "x": "Some animals sleep a lot in winter. ______, bears rest in dens for months.", "c": ["For example", "But", "Because", "Or"], "a": 0, "w": "Bears are one example of an animal that sleeps a lot in winter."}, {"k": "w_link", "p": "Which word best starts the second sentence?", "x": "One reason I like recess is playing tag. ______ reason is swinging on the swings.", "c": ["Another", "Because", "But", "Or"], "a": 0, "w": "\"Another\" tells the reader a second reason is coming."}, {"k": "w_link", "p": "Tap the linking word.", "t": "tap", "c": ["I", "wore", "a", "coat", "because", "it", "was", "cold."], "a": 4, "w": "\"Because\" links the two ideas and tells why I wore a coat."}, {"k": "w_link", "p": "Which linking word joins these ideas best?", "x": "Sam likes apples, ______ he does not like pears.", "c": ["but", "because", "for example", "also"], "a": 0, "w": "\"But\" shows the two ideas are different: Sam likes one fruit and not the other."}, {"k": "w_link", "p": "What does the linking word \"because\" tell the reader?", "c": ["A reason is coming next.", "The story is ending.", "A list is starting.", "Someone is talking."], "a": 0, "w": "\"Because\" tells WHY, so a reason comes right after it."}, {"k": "w_link", "p": "Which word best starts the last sentence?", "x": "Dogs make good pets. They are loyal. ______, they love to play.", "c": ["Also", "Before", "Because", "But"], "a": 0, "w": "\"Also\" adds one more good thing about dogs."}, {"k": "w_describe", "p": "Which sentence helps you HEAR the storm?", "c": ["The thunder boomed and crashed above us.", "The storm happened.", "We saw the storm.", "It was a stormy day."], "a": 0, "w": "\"Boomed\" and \"crashed\" are sound words."}, {"k": "w_describe", "p": "Which word tells how the pie smelled?", "x": "The kitchen smelled ______ when Mom baked the pie.", "c": ["sweet", "loud", "bumpy", "tall"], "a": 0, "w": "\"Sweet\" can describe a smell. Loud is a sound, bumpy is a feel, and tall is a size."}, {"k": "w_describe", "p": "Which revision paints the clearest picture?", "x": "The dog was big.", "c": ["The fluffy brown dog was as tall as my bike.", "The dog was very big.", "The dog was big and big.", "It was a dog."], "a": 0, "w": "Words like fluffy and brown, and the size compared to a bike, help the reader picture the dog."}, {"k": "w_describe", "p": "Tap the word that tells how something feels to touch.", "t": "tap", "c": ["The", "kitten's", "fur", "was", "soft."], "a": 4, "w": "\"Soft\" tells how the fur feels when you touch it."}, {"k": "w_describe", "p": "Which sense does this sentence use?", "x": "The lemon tasted sour and made my lips pucker.", "c": ["taste", "hearing", "sight", "smell"], "a": 0, "w": "\"Sour\" tells how the lemon tasted."}, {"k": "w_describe", "p": "Which sentence helps the reader SEE the beach?", "c": ["Blue waves rolled onto the shiny white sand.", "We went to the beach.", "The beach was fun.", "I liked it a lot."], "a": 0, "w": "Color words like blue and white help you picture the beach."}, {"k": "w_describe", "p": "Which word helps you hear the leaves?", "x": "The dry leaves ______ under my boots.", "c": ["crunched", "were", "sat", "stayed"], "a": 0, "w": "\"Crunched\" is a sound word. You can almost hear the dry leaves."}, {"k": "w_describe", "p": "Which word is the most descriptive choice?", "x": "The ______ sun warmed my face.", "c": ["golden", "nice", "good", "okay"], "a": 0, "w": "\"Golden\" tells the color of the sun. Nice, good and okay do not help you picture it."}, {"k": "w_describe", "p": "Which sentence uses a SMELL word?", "c": ["The air near the campfire smelled smoky.", "The campfire glowed orange.", "The campfire crackled.", "The campfire felt warm."], "a": 0, "w": "\"Smoky\" tells how the air smelled. The others use sight, sound and touch."}, {"k": "w_fluency", "p": "Which is the best way to combine these sentences?", "x": "The bird is small. The bird is blue.", "c": ["The bird is small and blue.", "The bird is small. The bird is blue.", "The bird small blue.", "Small the bird is and blue is."], "a": 0, "w": "Joining the describing words with \"and\" makes one smooth sentence."}, {"k": "w_fluency", "p": "Which sentence adds the most detail?", "x": "The girl ran.", "c": ["The girl ran quickly to catch the yellow bus.", "The girl ran.", "The girl ran fast.", "Ran the girl."], "a": 0, "w": "It tells how she ran and why, so the reader learns much more."}, {"k": "w_fluency", "p": "Which version begins the sentences in different ways?", "x": "I went to the park. I played on the slide. I ate a snack.", "c": ["I went to the park. Then I played on the slide. After that, I ate a snack.", "I went to the park. I played on the slide. I ate a snack.", "I went. I played. I ate.", "I went to the park I played on the slide I ate a snack."], "a": 0, "w": "Starting with \"Then\" and \"After that\" keeps every sentence from starting with \"I.\""}, {"k": "w_fluency", "p": "Which is the best way to join these sentences?", "x": "We stayed inside. It was raining.", "c": ["We stayed inside because it was raining.", "We stayed inside but it was raining.", "Because we stayed inside it rained.", "It was raining we stayed inside."], "a": 0, "w": "\"Because\" joins the ideas and shows the rain is the reason they stayed in."}, {"k": "w_fluency", "p": "Which revision tells when, where, and what?", "x": "We ate.", "c": ["At noon, we ate lunch at the picnic table.", "We ate lunch.", "We ate at noon.", "At the table, we ate."], "a": 0, "w": "It tells when (at noon), what (lunch) and where (at the picnic table)."}, {"k": "w_fluency", "p": "Which revision starts the sentence in a new way?", "x": "We saw a deer in the woods.", "c": ["In the woods, we saw a deer.", "We saw a deer in the woods.", "We saw in the woods a deer.", "A deer we woods saw."], "a": 0, "w": "Moving \"In the woods\" to the front gives a fresh beginning and still makes sense."}, {"k": "w_fluency", "p": "Why should writers begin their sentences in different ways?", "c": ["So the writing sounds smooth and interesting", "So the writing has more pages", "So every sentence starts with I", "So the reader skips sentences"], "a": 0, "w": "When sentences start the same way, writing sounds choppy. Mixing them up makes it flow."}, {"k": "w_vocab", "p": "Which exact word should replace \"things\" in this report?", "x": "The roots soak up water, and the green things make food from sunlight.", "c": ["leaves", "stuff", "bits", "items"], "a": 0, "w": "\"Leaves\" is the exact word for the green parts of a plant that make food."}, {"k": "w_vocab", "p": "Which word is the most exact choice?", "x": "The baby bird ______ from its egg.", "c": ["hatched", "went", "got", "moved"], "a": 0, "w": "\"Hatched\" is the exact word for a baby animal coming out of an egg."}, {"k": "w_vocab", "p": "Which topic word fits the blank?", "x": "A frog spends time in water and on land. It is an ______.", "c": ["amphibian", "insect", "reptile", "mammal"], "a": 0, "w": "An amphibian is an animal that spends part of its life in water and part on land, like a frog."}, {"k": "w_vocab", "p": "Which sentence uses the most precise words?", "c": ["The scientist measured the plant with a ruler.", "The person did stuff to the plant.", "The lady looked at the thing.", "Someone checked it out."], "a": 0, "w": "\"Scientist,\" \"measured\" and \"ruler\" tell exactly who did what and how."}, {"k": "w_vocab", "p": "Which revision uses more exact weather words?", "x": "The weather was bad.", "c": ["A thunderstorm brought heavy rain and hail.", "The weather was really bad.", "It was not good outside.", "The day was yucky."], "a": 0, "w": "\"Thunderstorm,\" \"heavy rain\" and \"hail\" tell exactly what the weather was like."}, {"k": "w_vocab", "p": "Which community helper word fits best?", "x": "The ______ fixed the leaky pipe under our sink.", "c": ["plumber", "baker", "pilot", "farmer"], "a": 0, "w": "A plumber is the worker who fixes pipes."}, {"k": "w_vocab", "p": "Which exact word names the leader of a city?", "c": ["mayor", "neighbor", "student", "friend"], "a": 0, "w": "A mayor is the leader of a city or town government."}, {"k": "w_seq", "p": "Which sentence should come first in a story about baking cookies?", "c": ["Dad and I mixed flour, sugar, and eggs.", "We ate the warm cookies.", "We put the cookies in the oven.", "We let the cookies cool."], "a": 0, "w": "You have to mix the dough before you can bake, cool or eat the cookies."}, {"k": "w_seq", "p": "Which event belongs in the middle?", "x": "Beginning: Leo's kite got stuck in a tree.\nMiddle: ______\nEnd: Leo flew his kite again the next day.", "c": ["His mom used a long pole to pull it down.", "Leo bought a kite at the store.", "The end.", "Leo had never seen a kite before."], "a": 0, "w": "The middle tells how the problem gets solved before the end."}, {"k": "w_seq", "p": "Which order makes sense?", "c": ["Plant the seed, water it, watch it sprout.", "Watch it sprout, plant the seed, water it.", "Water it, watch it sprout, plant the seed.", "Watch it sprout, water it, plant the seed."], "a": 0, "w": "A seed must be planted first. Then it gets water, and then it sprouts."}, {"k": "w_seq", "p": "What should happen next in this story?", "x": "Kayla practiced her spelling words every night. On Friday, she took the test.", "c": ["She spelled every word right and smiled.", "Kayla got her spelling list on Monday.", "Her teacher handed out the words.", "She started to practice."], "a": 0, "w": "Kayla already practiced and took the test, so the next event is how the test went."}, {"k": "w_seq", "p": "Which event belongs in step 2?", "x": "1. The caterpillar made a chrysalis.\n2. ______\n3. The butterfly flew away.", "c": ["A butterfly came out of the chrysalis.", "A tiny egg sat on a leaf.", "The caterpillar hatched from an egg.", "The caterpillar ate leaves."], "a": 0, "w": "After the chrysalis and before flying away, the butterfly comes out."}, {"k": "w_seq", "p": "In a story, what usually happens in the middle?", "c": ["The character tries to solve a problem.", "The characters are introduced for the first time.", "The story says \"The end.\"", "The title is written."], "a": 0, "w": "The middle is where the action happens as the character works on the problem."}, {"k": "w_seq", "p": "Which sentence fits the blank?", "x": "Snow fell all night. In the morning, Ana put on her boots. ______ Then she built a big snowman.", "c": ["She ran outside into the deep snow.", "She took off her wet boots by the door.", "She went to bed that night.", "She woke up in her bed."], "a": 0, "w": "Ana put on boots, so next she goes outside before she builds the snowman."}, {"k": "w_narr", "p": "Which sentence shows how the character feels?", "c": ["Jada's heart pounded as she walked on stage.", "Jada walked on stage.", "The stage was wooden.", "Jada was in the play."], "a": 0, "w": "A pounding heart shows Jada is nervous without the writer saying it."}, {"k": "w_narr", "p": "Which sentence shows the character's thoughts?", "c": ["\"I hope I find my lost mitten,\" Owen thought.", "Owen wore a blue coat.", "It was a cold day.", "Owen walked to school."], "a": 0, "w": "The word \"thought\" tells us what is going on inside Owen's head."}, {"k": "w_narr", "p": "What does this action show about Pablo?", "x": "Pablo shared his last cracker with a new kid at lunch.", "c": ["He is kind.", "He is grumpy.", "He is sleepy.", "He is scared."], "a": 0, "w": "Sharing his last cracker with someone new is a kind thing to do."}, {"k": "w_narr", "p": "Which action shows that Lily is brave?", "c": ["Lily climbed the tall ladder even though her knees shook.", "Lily ate a sandwich.", "Lily hid under her bed.", "Lily ran away from the slide."], "a": 0, "w": "Lily felt scared but climbed anyway. Doing something even when you are scared is brave."}, {"k": "w_narr", "p": "Who is telling this story?", "x": "I ran to the door when I heard the doorbell. My best friend was standing there!", "c": ["A character in the story who says \"I\"", "Someone outside the story", "The doorbell", "The reader"], "a": 0, "w": "The words \"I\" and \"my\" show that a character in the story is telling it."}, {"k": "w_narr", "p": "Which revision SHOWS that Max is happy?", "x": "Max was happy.", "c": ["Max jumped up and down and cheered.", "Max was happy.", "Max sat in a chair.", "Max had a dog."], "a": 0, "w": "Jumping and cheering are actions that show the reader Max is happy."}, {"k": "w_narr", "p": "Which line of dialogue shows that Ty is excited?", "c": ["\"I can't wait for the field trip!\" Ty shouted.", "\"Please pass the salt,\" Ty said.", "\"It is Tuesday,\" Ty said.", "\"I'm so tired,\" Ty yawned."], "a": 0, "w": "Not being able to wait, plus the exclamation point and \"shouted,\" show excitement."}, {"k": "w_narrend", "p": "Which is the best ending for this story?", "x": "Eli's puppy ran away. Eli and his sister looked all over the neighborhood. At last, they heard barking behind the shed.", "c": ["Eli hugged his puppy and promised to keep the gate shut.", "Eli got a puppy for his birthday.", "Eli and his sister started to look.", "The neighborhood had many houses."], "a": 0, "w": "It shows the problem is solved and how Eli feels, so the story feels finished."}, {"k": "w_narrend", "p": "What does a strong story ending do?", "c": ["It shows how the problem was solved or how the character feels.", "It starts a brand new problem.", "It brings in new characters.", "It lists all the story's words."], "a": 0, "w": "A strong ending ties things up so the reader feels the story is complete."}, {"k": "w_narrend", "p": "Which sentence best ends the body of this letter?", "x": "Dear Nana,\nThank you for taking me fishing. We caught three fish, and you showed me how to cast my line. ______", "c": ["I will never forget our special day by the lake.", "Fish have fins and scales.", "Next, we got in the boat.", "Dear Nana,"], "a": 0, "w": "It wraps up the memory and tells how the writer feels about the trip."}, {"k": "w_narrend", "p": "Which ending gives this story a sense of closure?", "x": "Zoe wanted to win the class spelling bee. She practiced every day.", "c": ["She spelled the last word right and won. All her practice had paid off!", "Zoe went to school.", "Then the bee started.", "Zoe had a pencil."], "a": 0, "w": "It tells how Zoe's goal turned out and ties back to her practice."}, {"k": "w_narrend", "p": "Which is the WEAKEST story ending?", "c": ["And then.", "Mom smiled and said it was the best day ever.", "We all cheered as the sun set over the lake.", "I felt proud that I had helped my team win."], "a": 0, "w": "\"And then\" leaves the reader hanging. The others show how things turned out or how someone felt."}, {"k": "w_narrend", "p": "Which ending is stronger for a story about a lost tooth?", "x": "Weak ending: The end.", "c": ["I put my tooth under my pillow and fell asleep with a big grin.", "The end, the end.", "That is all.", "Teeth are white."], "a": 0, "w": "It finishes the events and shows how the character feels."}, {"k": "w_temporal", "p": "Which time order word best fits the blank?", "x": "______, put the bread in the toaster. Next, spread the butter.", "c": ["First", "Finally", "Last", "After that"], "a": 0, "w": "The next sentence starts with \"Next,\" so this must be the first step."}, {"k": "w_temporal", "p": "Tap the time order word.", "t": "tap", "c": ["Finally,", "we", "reached", "the", "top", "of", "the", "hill."], "a": 0, "w": "\"Finally\" is a time order word. It tells this happened last."}, {"k": "w_temporal", "p": "Which word best fits the blank?", "x": "First, we packed our bags. Then we drove to the lake. ______, we jumped in the water.", "c": ["Finally", "First", "Before", "Once upon a time"], "a": 0, "w": "The trip already had a first and a then. \"Finally\" tells the last thing that happened."}, {"k": "w_temporal", "p": "Which word tells about the LAST step?", "c": ["Finally", "First", "Next", "Then"], "a": 0, "w": "\"Finally\" tells the reader this is the last step."}, {"k": "w_letter", "p": "Which part of a letter is \"Dear Grandma,\"?", "c": ["the greeting", "the closing", "the signature", "the date"], "a": 0, "w": "The greeting says hello to the person you are writing to."}, {"k": "w_letter", "p": "Which is a closing for a letter?", "c": ["Love,", "Dear Sam,", "October 7, 2026", "I had fun at camp."], "a": 0, "w": "A closing comes before your name at the end, like \"Love,\" or \"Your friend,\"."}, {"k": "w_letter", "p": "Ava is writing a letter to her aunt about one real event. Which topic is narrow and focused?", "c": ["The day I learned to ride my bike", "Everything I did this whole year", "All about every animal", "My whole life story"], "a": 0, "w": "A focused letter tells about one event, not a lot of things."}, {"k": "w_letter", "p": "Which shows the parts of a letter in the right order?", "c": ["date, greeting, body, closing, signature", "greeting, date, closing, body, signature", "signature, body, greeting, date, closing", "body, closing, greeting, signature, date"], "a": 0, "w": "A letter starts with the date and greeting and ends with the closing and your name."}, {"k": "w_present", "p": "What is a storyboard?", "c": ["A plan with boxes that shows what each part will show and say", "A board you stand on to speak", "The last slide of a show", "A list of your friends' names"], "a": 0, "w": "A storyboard helps you plan the order of your pictures and words before you present."}, {"k": "w_present", "p": "Jon is presenting about how seeds grow. Which visual would help the class most?", "c": ["A drawing that shows a seed, a sprout, and a grown plant", "A photo of his cat", "A drawing of a rocket", "A picture of his shoes"], "a": 0, "w": "This drawing shows each stage, so it makes his idea clearer."}, {"k": "w_present", "p": "Why should you practice before you share your presentation?", "c": ["So you can speak clearly and know what comes next", "So you can skip parts", "So the slides change colors", "So the audience can talk"], "a": 0, "w": "Practicing helps you feel ready and speak smoothly."}, {"k": "w_present", "p": "Which is a good speaking habit when presenting?", "c": ["Speak loudly and clearly and look at the audience.", "Whisper and look at the floor.", "Talk very fast to finish.", "Turn your back to the class."], "a": 0, "w": "Speaking clearly and looking at listeners helps everyone hear and understand."}, {"k": "w_acrostic", "p": "What word does this acrostic poem spell?", "x": "Shining in the sky\nUp high all day\nNice and warm on my face", "c": ["SUN", "SKY", "FUN", "SON"], "a": 0, "w": "The first letters of the lines are S, U and N, which spell SUN."}, {"k": "w_acrostic", "p": "Which line fits in the blank of this acrostic poem about a CAT?", "x": "Curls up in my lap\n______\nTakes a nap in the sun", "c": ["Always purring softly", "Barks at the mailbox", "Purring very softly", "Swims in the pond"], "a": 0, "w": "The middle line must start with A to spell CAT, and it should be about a cat."}, {"k": "w_acrostic", "p": "In an acrostic poem, what do the first letters of the lines do?", "c": ["They spell the topic word.", "They rhyme with each other.", "They are always the same letter.", "They count to ten."], "a": 0, "w": "Reading the first letters from top to bottom spells the word the poem is about."}, {"k": "w_acrostic", "p": "Which line could start an acrostic poem for the word RAIN?", "c": ["Raindrops tap on my window", "Sunshine on the grass", "Apples on a tree", "Rocks in the garden"], "a": 0, "w": "It starts with R and is about rain. \"Rocks\" starts with R but is not about rain."}, {"k": "w_kinds", "p": "Which kind of writing tells a story with characters and events?", "c": ["narrative", "opinion", "informative", "a list"], "a": 0, "w": "Narrative writing tells a story, real or made up, with characters and events."}, {"k": "w_kinds", "p": "What kind of writing is this?", "x": "Sharks have many rows of teeth. When a tooth falls out, a new one moves forward to take its place.", "c": ["informative", "narrative", "opinion", "poem"], "a": 0, "w": "It teaches facts about sharks, so it is informative writing."}, {"k": "w_kinds", "p": "What kind of writing is this?", "x": "I think fall is the best season because of the cool air and colorful leaves.", "c": ["opinion", "informative", "narrative", "letter"], "a": 0, "w": "\"I think\" and \"best\" show the writer is sharing an opinion and a reason."}, {"k": "w_kinds", "p": "What is the purpose of informative writing?", "c": ["To teach the reader facts about a topic", "To tell a made up story", "To tell what the writer thinks is best", "To spell a word with the first letters"], "a": 0, "w": "Informative writing gives true facts so the reader learns about a topic."}, {"k": "c_askq", "p": "Where did Lena and her dad go?", "x": "Lena and her dad went to the lake on Saturday. They brought a red kite. The wind was strong, so the kite flew high above the trees. Lena laughed and held the string tight.", "c": ["to the lake", "to the park", "to the beach", "to the zoo"], "a": 0, "w": "The first sentence says they went to the lake."}, {"k": "c_askq", "p": "When does story hour start?", "x": "The town library has a story hour every Tuesday. It starts at four o'clock. Kids sit on soft mats while Mr. Ortiz reads aloud. After the stories, each child may pick one book to take home.", "c": ["at four o'clock", "at noon", "at six o'clock", "at nine o'clock"], "a": 0, "w": "The text says story hour starts at four o'clock."}, {"k": "c_askq", "p": "Why don't mice hear owls coming?", "x": "Most owls hunt at night. Their big eyes help them see in the dark. Their soft feathers let them fly without making noise. This way, mice do not hear them coming.", "c": ["Owls have soft feathers that make no noise.", "Owls have big eyes that see well.", "Owls hunt only during the day.", "Mice sleep all night long."], "a": 0, "w": "Soft feathers let owls fly quietly, so mice cannot hear them."}, {"k": "c_askq", "p": "How did Sam care for his seeds each day?", "x": "Sam wanted to grow beans. He filled a cup with soil. He pushed three seeds into the dirt. He set the cup in a sunny window and gave it water every morning.", "c": ["He gave them water every morning.", "He dug them up to look at them.", "He moved them to a dark closet.", "He planted new seeds each day."], "a": 0, "w": "The text says Sam gave the cup water every morning."}, {"k": "c_askq", "p": "Which question does this text answer?", "x": "Honeybees live together in a hive. The queen bee lays the eggs. Worker bees gather nectar from flowers and make honey. They also keep the hive clean.", "c": ["What do worker bees do?", "How long do bees live?", "What color are bee eggs?", "Where do bees go in winter?"], "a": 0, "w": "The text tells that worker bees gather nectar, make honey, and keep the hive clean."}, {"k": "c_askq", "p": "Who carried the watering can?", "x": "The class garden needed help. Maya pulled weeds. Theo carried the watering can. Ms. Park showed everyone how to pick ripe tomatoes. By lunch, the garden looked neat.", "c": ["Theo", "Maya", "Ms. Park", "the principal"], "a": 0, "w": "The text says Theo carried the watering can. Maya pulled weeds."}, {"k": "c_askq", "p": "What is the canopy?", "x": "Rain forests get rain almost every day. Tall trees grow close together. Their leaves make a roof called the canopy. Monkeys, birds, and frogs live up in the canopy.", "c": ["a roof made of leaves", "the floor of the forest", "a kind of frog", "a river in the forest"], "a": 0, "w": "The text says the leaves make a roof called the canopy."}, {"k": "c_askq", "p": "Which question can you answer using this story?", "x": "Nora's puppy, Biscuit, chewed her shoe. Nora was upset at first. Then she gave Biscuit a rope toy. Biscuit chewed the toy instead, and Nora's shoes stayed safe.", "c": ["What did Nora give Biscuit to chew?", "How old is Biscuit?", "Where did Nora buy her shoes?", "What color is the rope toy?"], "a": 0, "w": "The story tells us Nora gave Biscuit a rope toy. It never tells the other answers."}, {"k": "c_askq", "p": "Why does Grandma make soup on cold days?", "x": "Grandma made soup when it was cold outside. Eli helped chop carrots. \"Why do we always make soup on cold days?\" he asked. Grandma smiled. \"Because warm soup heats you up from the inside.\"", "c": ["Warm soup heats you up inside.", "Eli likes to chop carrots.", "Soup is quick to make.", "There is no other food."], "a": 0, "w": "Grandma answers Eli's question. She says warm soup heats you up from the inside."}, {"k": "c_askq", "p": "When do snowshoe hares grow white fur?", "x": "Snowshoe hares change color. In summer, their fur is brown like the ground. When winter comes, they grow white fur. The white fur helps them hide in the snow.", "c": ["in winter", "in summer", "in spring", "at night"], "a": 0, "w": "The text says they grow white fur when winter comes."}, {"k": "c_main", "p": "What is the main topic?", "x": "Beavers are busy builders. They cut down small trees with their strong teeth. They use the sticks and mud to build dams across streams. Behind a dam, beavers build a home called a lodge.", "c": ["how beavers build", "what beavers eat", "how streams flow", "how trees grow"], "a": 0, "w": "Every sentence tells about something beavers build, like dams and lodges."}, {"k": "c_main", "p": "Which detail from the text supports the main topic?", "x": "Frogs can live on land and in water. In the water, they swim with their strong back legs. On land, they hop to get around.", "c": ["They swim with their strong back legs.", "They are green or brown.", "They eat flies and bugs.", "They lay many eggs."], "a": 0, "w": "The topic is how frogs live on land and in water. Swimming with strong legs tells how they get around in water."}, {"k": "c_main", "p": "What is this paragraph mostly about?", "x": "Some animals sleep all winter. This is called hibernation. A groundhog digs a burrow and curls up inside. Its heart beats very slowly. It lives off its body fat until spring.", "c": ["animals that sleep all winter", "animals that hunt for food", "how spring begins", "animals that fly south"], "a": 0, "w": "The paragraph is about hibernation, or sleeping all winter. The groundhog is an example."}, {"k": "c_main", "p": "Which sentence tells the main idea?", "x": "Firefighters do many jobs. They put out fires in homes and forests. They help people who are hurt in car crashes. They also visit schools to teach kids about fire safety.", "c": ["Firefighters do many jobs.", "They put out fires in homes and forests.", "They help people who are hurt.", "They visit schools to teach kids."], "a": 0, "w": "The first sentence tells the main idea. The other sentences are key details that name the jobs."}, {"k": "c_main", "p": "What is the central idea?", "x": "Penguins are birds, but they cannot fly. Their wings work like flippers. Penguins use them to swim fast in the ocean. They dive deep to catch fish.", "c": ["Penguins are birds that swim instead of fly.", "Penguins live where it is cold.", "Fish swim fast in the ocean.", "All birds can fly high."], "a": 0, "w": "Each detail tells how penguins use their wings to swim, not to fly."}, {"k": "c_main", "p": "What is the main topic?", "x": "Long ago, people did not have cars. They walked or rode horses. Some people rode in wagons pulled by horses. A trip that takes one hour today could take a whole day back then.", "c": ["how people traveled long ago", "how horses are trained", "how cars are built", "how to plan a trip today"], "a": 0, "w": "All the details tell how people got from place to place long ago."}, {"k": "c_main", "p": "Which title best fits the main topic?", "x": "Our town has a farmers market every Saturday. Farmers sell fresh fruit and vegetables. Bakers sell warm bread. A music teacher plays the fiddle while people shop.", "c": ["Saturday at the Farmers Market", "How to Bake Bread", "Learning the Fiddle", "Growing Vegetables"], "a": 0, "w": "The whole text tells about the farmers market. The other titles name only one small detail."}, {"k": "c_main", "p": "What is this text mostly about?", "x": "Your heart is a strong muscle. It pumps blood all through your body. The blood carries food and air to every part of you. When you run, your heart beats faster.", "c": ["the heart", "running fast", "healthy food", "the lungs"], "a": 0, "w": "Every sentence tells something about the heart and what it does."}, {"k": "c_main", "p": "Which key detail tells how a cactus gets water?", "x": "Cactus plants can live in hot, dry deserts. Their thick stems store water. Sharp spines keep thirsty animals away. Long roots spread out to soak up rain quickly.", "c": ["Long roots spread out to soak up rain.", "Sharp spines keep animals away.", "Deserts are hot and dry.", "Cactus plants can be very tall."], "a": 0, "w": "The roots soak up rain. That is how the cactus gets water to store."}, {"k": "c_main", "p": "What is the main idea of this paragraph?", "x": "Recycling helps the Earth. Old paper can be made into new paper. Plastic bottles can be turned into park benches. When we recycle, less trash goes into the ground.", "c": ["Recycling helps the Earth.", "Paper comes from trees.", "Park benches are made of wood.", "Trash smells bad."], "a": 0, "w": "The first sentence is the main idea. The other sentences show how recycling helps."}, {"k": "c_features", "p": "What does the heading tell you?", "x": "Heading: How Seeds Travel\nSome seeds float on water. Some seeds stick to animal fur. Other seeds are carried by the wind.", "c": ["what the section is about", "who wrote the book", "what page you are on", "what a word means"], "a": 0, "w": "A heading tells what a section is about. This section is about how seeds travel."}, {"k": "c_features", "p": "Why is the word chrysalis in bold print?", "x": "In a book about butterflies, one word is in bold print: \"A caterpillar makes a chrysalis.\" At the back of the book there is a glossary.", "c": ["It is an important word you can look up in the glossary.", "It is the name of the author.", "It is the title of the book.", "It is a word that rhymes."], "a": 0, "w": "Bold words are important words. You can find what they mean in the glossary."}, {"k": "c_features", "p": "What does the caption add?", "x": "The picture shows a sea turtle swimming. The caption under it says: \"A green sea turtle can hold its breath for hours while it rests.\"", "c": ["a fact about the turtle in the picture", "the name of the book", "the page number", "a list of other books"], "a": 0, "w": "A caption tells about the picture. This one gives a fact about the turtle."}, {"k": "c_features", "p": "On which page should you start reading about fish?", "x": "Table of Contents\nDogs .......... 2\nCats .......... 8\nFish .......... 14\nBirds .......... 20", "c": ["page 14", "page 2", "page 8", "page 20"], "a": 0, "w": "The table of contents shows that the part about fish starts on page 14."}, {"k": "c_features", "p": "How does the diagram help the reader?", "x": "A diagram shows a plant. Labels point to its parts: flower, leaf, stem, and roots. The roots are drawn under the ground.", "c": ["It shows and names the parts of a plant.", "It tells a story about a plant.", "It shows how to cook a plant.", "It lists books about plants."], "a": 0, "w": "A diagram uses a picture and labels to show the parts of something."}, {"k": "c_features", "p": "Which pages tell about butterflies?", "x": "Index\nants, 4, 9\nbees, 12\nbutterflies, 15, 18\nladybugs, 22", "c": ["pages 15 and 18", "pages 4 and 9", "page 12", "page 22"], "a": 0, "w": "An index lists topics in ABC order with page numbers. Butterflies are on pages 15 and 18."}, {"k": "c_features", "p": "What does the picture help you understand?", "x": "The text says: \"A blue whale is the biggest animal on Earth.\" The picture shows a blue whale next to a school bus. The whale is much longer than the bus.", "c": ["how big a blue whale is", "what a blue whale eats", "where school buses go", "how fast a whale swims"], "a": 0, "w": "Putting the whale next to a bus helps you see just how big it is."}, {"k": "c_features", "p": "Under which heading would you learn why the moon looks different on different nights?", "x": "A book about the moon has four headings:\nWhat the Moon Is Made Of\nWhy the Moon Seems to Change Shape\nPeople on the Moon\nHow Far Away the Moon Is", "c": ["Why the Moon Seems to Change Shape", "What the Moon Is Made Of", "People on the Moon", "How Far Away the Moon Is"], "a": 0, "w": "The moon looks different because it seems to change shape. That heading matches."}, {"k": "c_features", "p": "What does a blue circle on the map show?", "x": "A map of a zoo has a key. In the key, a green square means picnic area. A blue circle means water fountain. A red star means you are here.", "c": ["a water fountain", "a picnic area", "where you are", "a gift shop"], "a": 0, "w": "The map key tells what each symbol means. A blue circle means water fountain."}, {"k": "c_features", "p": "What does the timeline help you learn?", "x": "A timeline shows how a frog grows: egg, then tadpole, then tadpole with legs, then frog.", "c": ["the order in which a frog grows", "what frogs like to eat", "where frogs live", "how far frogs can jump"], "a": 0, "w": "A timeline shows things in order. This one shows the order of a frog's growth."}, {"k": "c_infer", "p": "What is the weather most likely like?", "x": "Jada put on her boots and grabbed her umbrella. She looked out the window at the gray sky and sighed. \"No playing outside today,\" she said.", "c": ["rainy", "sunny", "hot", "warm and dry"], "a": 0, "w": "Boots, an umbrella, and a gray sky are clues that it is raining."}, {"k": "c_infer", "p": "What is Mr. Hall's job?", "x": "Mr. Hall wore a white coat. He looked in Mia's ears and listened to her heart. \"You are very healthy,\" he said, and gave her a sticker.", "c": ["doctor", "baker", "bus driver", "teacher"], "a": 0, "w": "Checking ears and listening to a heart are things a doctor does."}, {"k": "c_infer", "p": "How does Leo most likely feel?", "x": "Leo stood at the edge of the pool. He looked down at the deep water and stepped back. His friends waved for him to jump in, but he held onto the rail.", "c": ["scared", "excited", "bored", "proud"], "a": 0, "w": "Leo steps back and holds the rail instead of jumping. Those clues show he is scared."}, {"k": "c_infer", "p": "Why does the fox's fur most likely cover its feet?", "x": "Arctic foxes live where it is cold and snowy. In winter, their fur is thick and white. Their fur even covers the bottoms of their feet.", "c": ["to keep its feet warm on the snow", "to help it swim fast", "to make it look pretty", "to help it climb trees"], "a": 0, "w": "The fox lives on cold snow. Fur on its feet would keep them warm."}, {"k": "c_infer", "p": "What can you tell about the puppet show?", "x": "The children stood up and clapped loudly. Some cheered, \"More! More!\" The puppet show was over, but no one wanted to leave.", "c": ["The children liked it a lot.", "The show was too long.", "The puppets were broken.", "The children were sleepy."], "a": 0, "w": "Clapping, cheering for more, and not wanting to leave show the children loved it."}, {"k": "c_infer", "p": "What most likely happened to the cookies?", "x": "Ava found crumbs on the counter and an empty cookie plate. Her little brother had chocolate on his chin. He smiled and said, \"I did not eat anything!\"", "c": ["Her brother ate them.", "Ava ate them.", "The cat took them.", "Mom put them away."], "a": 0, "w": "The chocolate on his chin is a clue that her brother ate the cookies."}, {"k": "c_infer", "p": "What will the buds most likely become?", "x": "In the fall, many trees drop their leaves. By winter, the branches are bare. Then, in spring, tiny green buds appear on the branches.", "c": ["new leaves", "falling acorns", "snowflakes", "bare branches"], "a": 0, "w": "The trees lost their leaves. You know that in spring, buds open into new leaves."}, {"k": "c_infer", "p": "What is most likely happening?", "x": "Grandpa took a deep breath and blew. All the candles went out at once. Everyone sang, and Grandpa cut the first slice.", "c": ["Grandpa is having a birthday party.", "Grandpa is fixing a lamp.", "The lights went out at home.", "Grandpa is baking bread."], "a": 0, "w": "Blowing out candles, singing, and cutting a slice are clues that it is a birthday."}, {"k": "c_infer", "p": "What can you figure out about plants?", "x": "Zoe's plant sat in a dark closet for two weeks. When she took it out, its leaves were yellow and droopy. Her other plant by the window was green and tall.", "c": ["Plants need light to stay healthy.", "Plants grow best in the dark.", "Plants do not need water.", "All plants have yellow leaves."], "a": 0, "w": "The plant in the dark got weak, but the one in the light stayed healthy."}, {"k": "c_infer", "p": "What are Mateo and Dad most likely going to do?", "x": "Mateo packed a sandwich, a water bottle, and a map. He laced up his hiking boots and put on his hat. \"The trail is five miles long,\" Dad said.", "c": ["go on a hike", "go to the movies", "go swimming", "go to bed"], "a": 0, "w": "Hiking boots, a map, and a long trail are clues that they will hike."}, {"k": "c_important", "p": "Which detail is NOT important to the main topic?", "x": "Sea otters live in the ocean. Thick fur keeps them warm in cold water. They float on their backs to eat. They use rocks to crack open shells. One otter at the aquarium is named Pebble.", "c": ["One otter at the aquarium is named Pebble.", "They use rocks to crack open shells.", "They float on their backs to eat.", "Thick fur keeps them warm."], "a": 0, "w": "The topic is how sea otters live. One otter's name is fun but does not teach about all sea otters."}, {"k": "c_important", "p": "Which detail is interesting but not important?", "x": "Bicycles help people get around. You push the pedals to make the wheels turn. The handlebars help you steer. My cousin has a bike bell that sounds like a duck. Brakes help you stop safely.", "c": ["My cousin's bell sounds like a duck.", "Brakes help you stop safely.", "The handlebars help you steer.", "Pedals make the wheels turn."], "a": 0, "w": "The duck bell is fun to know, but it does not explain how bikes work."}, {"k": "c_important", "p": "Which detail is MOST important to the topic?", "x": "Butterflies drink from flowers. They use a long tube called a proboscis, like a straw, to sip nectar. Some butterflies are orange. Many people like to take pictures of butterflies.", "c": ["They sip nectar with a long tube like a straw.", "Some butterflies are orange.", "People take pictures of butterflies.", "Flowers can be many colors."], "a": 0, "w": "The topic is how butterflies drink. The long tube tells how they do it."}, {"k": "c_important", "p": "Which detail could you leave out without losing the main idea?", "x": "Volcanoes are openings in the Earth. Hot melted rock called lava can pour out of them. Ash can shoot high into the sky. My teacher drew a volcano on the board. Some volcanoes are under the ocean.", "c": ["My teacher drew a volcano on the board.", "Lava can pour out of volcanoes.", "Ash can shoot high into the sky.", "Volcanoes are openings in the Earth."], "a": 0, "w": "A drawing on the board does not teach anything about real volcanoes."}, {"k": "c_important", "p": "Which detail is NOT important to the idea that ants work as a team?", "x": "Ants work as a team. Some ants find food. Others carry it back to the nest. Some take care of the young ants. Ants come in many colors, like black, red, and brown.", "c": ["Ants come in many colors.", "Some ants find food.", "Others carry food to the nest.", "Some care for young ants."], "a": 0, "w": "An ant's color does not show teamwork. The other details show ants sharing jobs."}, {"k": "c_important", "p": "Which detail is interesting but not important to the topic?", "x": "Seat belts keep people safe in cars. If a car stops fast, a seat belt holds you in your seat. Every person should buckle up on every ride. Our car has cup holders that light up.", "c": ["The car has cup holders that light up.", "A seat belt holds you in your seat.", "Seat belts keep people safe.", "Every person should buckle up."], "a": 0, "w": "The topic is seat belt safety. Glowing cup holders have nothing to do with staying safe."}, {"k": "c_important", "p": "Which detail would be MOST important in a report about how rainbows form?", "x": "Rainbows form when sunlight shines through raindrops. The drops bend the light and split it into colors. My sister's favorite color is purple. Rainbows are often seen after a storm.", "c": ["Raindrops bend light and split it into colors.", "My sister's favorite color is purple.", "Rainbows are seen after storms.", "Storms can be loud."], "a": 0, "w": "Bending light into colors is how a rainbow forms. That is the key idea."}, {"k": "c_important", "p": "Which detail is unimportant?", "x": "Libraries help people learn. You can borrow books for free. Many libraries have computers to use. Some have classes for kids and adults. The library near my house has a green door.", "c": ["The library has a green door.", "You can borrow books for free.", "Many libraries have computers.", "Some have classes for kids."], "a": 0, "w": "The color of a door does not show how libraries help people learn."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "A mother robin built a nest in a tree. She laid three blue eggs. She sat on them to keep them warm. After about two weeks, the chicks hatched. The mother fed them worms until they could fly.", "c": ["A robin made a nest, kept her eggs warm, and fed her chicks until they could fly.", "A robin laid three blue eggs.", "Robins like to eat worms.", "A robin built a nest and then flew away."], "a": 0, "w": "A good summary tells the most important parts from beginning to end in just a few words."}, {"k": "c_summ", "p": "Which sentence best summarizes the story?", "x": "Ty wanted to win the spelling bee. Every night, he practiced words with his mom. On the big day, he felt nervous, but he spelled every word right. He won a gold ribbon.", "c": ["Ty practiced hard and won the spelling bee.", "Ty's mom helped him at night.", "Ty felt nervous on the big day.", "Ty likes gold ribbons."], "a": 0, "w": "This summary tells the big idea: Ty practiced and won. The others are small details."}, {"k": "c_summ", "p": "What is the best summary?", "x": "Water goes around and around. The sun warms water in lakes and oceans, and it rises into the air. High up, it cools and makes clouds. Then it falls back down as rain or snow.", "c": ["Water rises, makes clouds, and falls as rain or snow, again and again.", "The sun is very hot.", "Clouds are white and fluffy.", "Lakes and oceans have fish."], "a": 0, "w": "The best summary tells all the main steps of how water goes around."}, {"k": "c_summ", "p": "Which summary tells only the most important ideas?", "x": "Rosa lost her library book. She looked under her bed and in her backpack. Then she remembered reading in the treehouse. She climbed up and found the book on the bench.", "c": ["Rosa lost her book, searched, and found it in the treehouse.", "Rosa looked under her bed.", "Rosa has a treehouse with a bench.", "Rosa likes library books."], "a": 0, "w": "It tells the problem, what Rosa did, and how it ended."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Dentists help keep teeth healthy. They clean teeth and check for holes called cavities. They show kids how to brush and floss. Most people visit the dentist two times a year.", "c": ["Dentists clean and check teeth and teach people to care for them.", "Cavities are holes in teeth.", "People visit the dentist two times a year.", "Kids should brush every day."], "a": 0, "w": "This summary covers the main jobs of a dentist. The others are single details."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Fox and Crane were friends. Fox wanted to cross the river, but he could not swim. Crane was too small to carry him. So Crane found a floating log, and Fox rode across while Crane flew beside him.", "c": ["Crane helped Fox cross the river by finding him a log to ride.", "Fox could not swim.", "Crane flew over the river.", "Fox and Crane were friends."], "a": 0, "w": "It tells the problem and how it was solved, in one sentence."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Seeds need water, warmth, and air to sprout. Water soaks into the seed and makes it swell. Then a tiny root pushes out, and a shoot reaches up.", "c": ["With water, warmth, and air, a seed swells and sends out a root and a shoot.", "Water makes a seed swell.", "A tiny root pushes out.", "Seeds come in many shapes."], "a": 0, "w": "This summary includes what a seed needs and what happens next."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Dev's kite got stuck in a tree. He tried to shake the branch, but it was too high. His neighbor, Mrs. Kim, brought a long pole. Together they wiggled the kite free, and Dev flew it all afternoon.", "c": ["Dev's kite got stuck, and Mrs. Kim helped him get it down.", "Dev shook a branch.", "Mrs. Kim has a long pole.", "Dev flew a kite in the afternoon."], "a": 0, "w": "A summary tells the problem and the solution. The kite got stuck, and Mrs. Kim helped."}, {"k": "c_connect", "p": "What happens right after the caterpillar grows big?", "x": "First, a caterpillar hatches from a tiny egg. It eats leaves and grows big. Next, it makes a chrysalis. Inside, its body changes. Last, a butterfly comes out.", "c": ["It makes a chrysalis.", "It hatches from an egg.", "A butterfly comes out.", "It lays tiny eggs."], "a": 0, "w": "The word next tells us that after it grows big, it makes a chrysalis."}, {"k": "c_connect", "p": "What do you do before you cut shapes?", "x": "To make a paper snowflake, fold a square of paper in half. Then fold it in half again. Next, cut small shapes along the edges. Last, open the paper to see your snowflake.", "c": ["Fold the paper two times.", "Open the paper.", "Hang up the snowflake.", "Draw a snowman."], "a": 0, "w": "You fold the paper in half two times before you cut."}, {"k": "c_connect", "p": "What caused the snowman to melt?", "x": "The sun shone on the snowman all morning. The snow got warm and began to melt. Water dripped down and made a puddle. By evening, only a carrot nose and a scarf were left.", "c": ["The sun warmed it.", "Someone kicked it.", "It rained all day.", "The wind blew it over."], "a": 0, "w": "The sun warmed the snow. That caused it to melt into a puddle."}, {"k": "c_connect", "p": "Which shows the right order?", "x": "Long ago, people wrote letters by hand. Later, the telephone let people talk across long distances. Then computers came, and people could send email. Today, many people send messages on phones in seconds.", "c": ["letters by hand, telephone, email, phone messages", "email, letters by hand, telephone, phone messages", "telephone, email, letters by hand, phone messages", "phone messages, email, telephone, letters by hand"], "a": 0, "w": "Time words like long ago, later, then, and today show the order."}, {"k": "c_connect", "p": "What happens to the wheat at the mill?", "x": "Bread starts on a farm. A farmer grows wheat. The wheat goes to a mill, where it is ground into flour. A baker mixes the flour with water and yeast and bakes the dough.", "c": ["It is ground into flour.", "It is baked into bread.", "It is planted in a field.", "It is mixed with water."], "a": 0, "w": "The text says the wheat is ground into flour at the mill."}, {"k": "c_connect", "p": "What grows first?", "x": "A seed falls to the ground. Rain soaks it, and a root grows down. Then a stem pushes up toward the sun. Leaves open, and the plant grows taller.", "c": ["the root", "the stem", "the leaves", "the flower"], "a": 0, "w": "The root grows first. Then comes the stem, and then the leaves."}, {"k": "c_connect", "p": "Why do the drops fall as rain?", "x": "Clouds are full of tiny water drops. The drops bump together and join. They get bigger and heavier. When they are too heavy to float, they fall as rain.", "c": ["They become too heavy to float.", "The sun pushes them down.", "The wind blows them away.", "They get smaller and lighter."], "a": 0, "w": "The drops join and get heavy. Being too heavy to float causes them to fall."}, {"k": "c_connect", "p": "What happens after workers sort the items?", "x": "The recycling truck picks up bottles and cans. It takes them to a center. Workers sort them by kind. Then machines crush and melt them so they can be made into new things.", "c": ["Machines crush and melt them.", "The truck picks them up.", "People put them in bins.", "The truck takes them to the center."], "a": 0, "w": "The word then shows that crushing and melting come after sorting."}, {"k": "c_connect", "p": "What does the lava do right after it meets the cold water?", "x": "A volcano under the sea erupts. Hot lava meets the cold water. The lava cools and turns into hard rock. Over many years, more lava piles up. At last, a new island rises above the water.", "c": ["It cools and turns into rock.", "It makes a new island right away.", "It turns into sand.", "It flows back up the volcano."], "a": 0, "w": "First the lava cools into rock. The island forms much later, after many years."}, {"k": "c_purpose", "p": "Why did the author write this?", "x": "How do you wash your hands? First, wet them with water. Next, rub them with soap for twenty seconds. Then rinse and dry them with a clean towel.", "c": ["to explain how to wash your hands", "to tell a funny story", "to describe a bathroom", "to get you to buy soap"], "a": 0, "w": "The text gives steps in order. The author wants to explain how to do something."}, {"k": "c_purpose", "p": "What question does the author want to answer?", "x": "What do pandas eat? Pandas eat mostly bamboo. They spend about half the day eating it. Their strong jaws help them chew the tough stalks.", "c": ["What do pandas eat?", "Where do pandas sleep?", "How big are baby pandas?", "Why are pandas black and white?"], "a": 0, "w": "The author asks the question in the first sentence and answers it in the rest."}, {"k": "c_purpose", "p": "What is the author's main purpose?", "x": "The desert at night is cool and quiet. Stars fill the dark sky. A soft wind moves the sand. Small animals come out of their burrows to look for food.", "c": ["to describe the desert at night", "to explain how stars form", "to teach how to dig a burrow", "to tell how to get to the desert"], "a": 0, "w": "The author uses details about what you would see and feel to describe the desert at night."}, {"k": "c_purpose", "p": "Why did the author most likely write this?", "x": "Lightning is very hot and dangerous. If you hear thunder, go inside a building right away. Stay away from tall trees and water. Wait until the storm is over before going out.", "c": ["to tell how to stay safe in a storm", "to explain why thunder is loud", "to describe a sunny day", "to tell a story about a tree"], "a": 0, "w": "The author gives safety tips, so the purpose is to tell how to stay safe."}, {"k": "c_purpose", "p": "What does the author want to explain?", "x": "Why do leaves change color in the fall? Leaves have green color in them all summer. In fall, the green fades away. Then yellow and orange colors that were hiding can be seen.", "c": ["why leaves change color in fall", "how to rake leaves", "which trees are tallest", "what animals eat leaves"], "a": 0, "w": "The first sentence asks the question the author explains in the text."}, {"k": "c_purpose", "p": "Why did the author write this text?", "x": "Our school has a new reading garden. It has three benches under a big shady tree. Bright flowers grow along the path. A small fountain bubbles in the middle.", "c": ["to describe the reading garden", "to explain how to plant flowers", "to tell a story about a fountain", "to teach how to build a bench"], "a": 0, "w": "Each sentence tells what the garden looks like. The author wants to describe it."}, {"k": "c_purpose", "p": "What does the author mainly want you to know?", "x": "Did you know a giraffe's tongue is very long? It can be as long as your arm. Giraffes use their tongues to grab leaves from tall trees.", "c": ["facts about a giraffe's tongue", "how tall trees grow", "how to feed a giraffe", "where giraffes sleep"], "a": 0, "w": "Every sentence gives a fact about the giraffe's tongue."}, {"k": "c_opinion", "p": "What is the author's opinion?", "x": "I think every school should have a garden. Kids can learn how plants grow. They can eat fresh vegetables they planted. Working outside is also good exercise.", "c": ["Every school should have a garden.", "Kids can learn how plants grow.", "Vegetables are fresh.", "Working outside is exercise."], "a": 0, "w": "The words I think show the opinion. The other sentences are reasons."}, {"k": "c_opinion", "p": "Which reason supports the author's opinion?", "x": "Fish make great class pets. They are quiet, so they do not bother lessons. They are easy to feed. Watching them swim can help kids feel calm.", "c": ["Fish are quiet and do not bother lessons.", "Fish live in water.", "Some fish are orange.", "Fish have fins."], "a": 0, "w": "The author says fish are great class pets. Being quiet during lessons is one reason why."}, {"k": "c_opinion", "p": "Which sentence tells the author's point?", "x": "Walking to school is a great idea. It gives your body exercise. It is better for the air than riding in a car. You also get to chat with friends on the way.", "c": ["Walking to school is a great idea.", "It gives your body exercise.", "You get to chat with friends.", "It is better for the air."], "a": 0, "w": "The author's point is the first sentence. The rest are reasons that support it."}, {"k": "c_opinion", "p": "Which detail is a reason the author gives?", "x": "Everyone should learn to swim. Swimming helps keep you safe near water. It makes your heart and muscles strong. Plus, it is a fun way to play with friends in summer.", "c": ["Swimming helps keep you safe near water.", "Pools are painted blue.", "Summer is very hot.", "Some people swim in lakes."], "a": 0, "w": "Staying safe near water is a reason the author says everyone should learn to swim."}, {"k": "c_two", "p": "How are the two texts alike?", "x": [{"h": "Text 1", "t": "Sharks have rows of sharp teeth. When a tooth falls out, a new one moves in to take its place."}, {"h": "Text 2", "t": "Sharks have a great sense of smell. They can smell a tiny bit of blood in the water. This helps them find food."}], "c": ["Both tell about sharks.", "Both tell about shark teeth.", "Both tell how sharks smell.", "Both tell about whales."], "a": 0, "w": "Both texts are about sharks. One tells about teeth, and one tells about smell."}, {"k": "c_two", "p": "What does Text 2 tell that Text 1 does not?", "x": [{"h": "Text 1", "t": "Bats sleep during the day and fly at night. Many bats hang upside down in caves to sleep."}, {"h": "Text 2", "t": "Many bats use sound to find bugs. They make squeaks, and the echoes tell them where the bugs are."}], "c": ["how bats find bugs", "when bats sleep", "where bats sleep", "that bats fly at night"], "a": 0, "w": "Only Text 2 explains that bats use squeaks and echoes to find bugs."}, {"k": "c_two", "p": "How are the trees different?", "x": [{"h": "Text 1", "t": "Maple trees lose their leaves in fall. Their leaves turn red and orange first."}, {"h": "Text 2", "t": "Pine trees keep their needles all winter. They stay green all year."}], "c": ["Maples lose leaves in fall, but pines stay green.", "Maples stay green, but pines lose needles.", "Both lose their leaves in fall.", "Both have red needles."], "a": 0, "w": "Text 1 says maples lose leaves. Text 2 says pines stay green all year."}, {"k": "c_two", "p": "What is the most important way the texts are alike?", "x": [{"h": "Text 1", "t": "Honey comes from bees. Bees make it from flower nectar and store it in the hive."}, {"h": "Text 2", "t": "Maple syrup comes from trees. People collect sap from maple trees and boil it until it gets thick and sweet."}], "c": ["Both tell where a sweet food comes from.", "Both tell about bees.", "Both tell how to boil sap.", "Both tell about flowers."], "a": 0, "w": "Honey and maple syrup are both sweet foods. Each text tells where one comes from."}, {"k": "c_two", "p": "What topic do both texts share?", "x": [{"h": "Text 1", "t": "Long ago, kids played with hoops and sticks. They rolled the hoops down dirt roads."}, {"h": "Text 2", "t": "Today, kids ride scooters and play board games. Many still like to play tag outside."}], "c": ["how kids play", "how roads are made", "how to roll a hoop", "what kids eat"], "a": 0, "w": "Both texts are about kids playing. One is about long ago, and one is about today."}, {"k": "c_two", "p": "Which important point is only in Text 1?", "x": [{"h": "Text 1", "t": "The moon does not make its own light. It reflects light from the sun."}, {"h": "Text 2", "t": "The moon has no air. Astronauts who visited it wore space suits to breathe."}], "c": ["The moon reflects light from the sun.", "Astronauts visited the moon.", "The moon has no air.", "Astronauts wore space suits."], "a": 0, "w": "Only Text 1 tells that moonlight is really light from the sun."}, {"k": "c_two", "p": "How are the two texts alike?", "x": [{"h": "Text 1", "t": "Elephants use their trunks to drink. They suck up water and spray it into their mouths."}, {"h": "Text 2", "t": "Elephants use their trunks to say hello. They touch each other's faces with their trunks."}], "c": ["Both tell how elephants use their trunks.", "Both tell how elephants drink.", "Both tell how elephants greet.", "Both tell where elephants live."], "a": 0, "w": "Both texts tell a way elephants use their trunks, but each gives a different way."}, {"k": "c_two", "p": "How is Text 1 different from Text 2?", "x": [{"h": "Text 1", "t": "Snow forms when it is very cold high in the clouds. Tiny ice crystals stick together to make snowflakes."}, {"h": "Text 2", "t": "Kids love snow days. They build snowmen, slide down hills on sleds, and drink warm cocoa."}], "c": ["Text 1 explains how snow forms, and Text 2 tells what kids do in snow.", "Text 1 tells about sleds, and Text 2 tells about clouds.", "Both texts explain how snow forms.", "Text 1 is about rain, and Text 2 is about snow."], "a": 0, "w": "Text 1 gives facts about how snow forms. Text 2 tells about fun in the snow."}, {"k": "c_two", "p": "What main idea do both texts share?", "x": [{"h": "Text 1", "t": "Ladybugs help gardens. They eat tiny bugs called aphids that hurt plants."}, {"h": "Text 2", "t": "Earthworms help gardens. They dig tunnels that let air and water reach plant roots."}], "c": ["Some small animals help gardens.", "Ladybugs eat aphids.", "Worms dig tunnels.", "Plants have roots."], "a": 0, "w": "Both texts show a small animal that helps gardens. The other choices fit only one text."}, {"k": "c_two", "p": "What do the two texts compare?", "x": [{"h": "Text 1", "t": "Long ago, people used candles and oil lamps to light their homes at night."}, {"h": "Text 2", "t": "Today, people flip a switch, and electric lights turn on."}], "c": ["how people lit homes long ago and today", "how to make candles", "how switches are made", "what people eat at night"], "a": 0, "w": "Text 1 tells about light long ago. Text 2 tells about light today."}, {"k": "c_recount", "p": "Which retells the story in order?", "x": "Mia planted a sunflower seed in May. She watered it every day. By July, the plant was taller than her. In August, a big yellow flower opened, and birds came to eat the seeds.", "c": ["Mia planted a seed, watered it, it grew tall, and it bloomed.", "The flower bloomed, Mia planted a seed, and it grew tall.", "Birds ate seeds, Mia watered it, and she planted a seed.", "Mia watered a flower, then planted a seed in May."], "a": 0, "w": "The story goes from planting, to watering, to growing tall, to blooming."}, {"k": "c_recount", "p": "What happened in the middle?", "x": "Owen's class went on a trip to the aquarium. First, they saw sharks in a big tank. Then they touched a starfish. At the end, they ate lunch by the dolphin pool.", "c": ["They touched a starfish.", "They saw sharks.", "They ate lunch.", "They rode the bus home."], "a": 0, "w": "First they saw sharks, then they touched a starfish, and last they ate lunch."}, {"k": "c_recount", "p": "How does the story end?", "x": "Benny the bear woke up hungry. He walked to the river to catch fish, but the water was too fast. Then he smelled berries on a hill. He ate berries until his tummy was full.", "c": ["Benny eats berries until he is full.", "Benny catches a big fish.", "Benny wakes up hungry.", "Benny falls asleep by the river."], "a": 0, "w": "The last sentence tells the ending. Benny eats berries until he is full."}, {"k": "c_recount", "p": "Who are the characters, and what is the setting?", "x": "On a snowy morning at the farm, Lily and her grandpa fed the cows. Then they cleared snow from the path. Afterward, they drank hot cocoa by the fire.", "c": ["Lily and Grandpa at a farm on a snowy morning", "Lily and her mom at school on a sunny day", "Grandpa and the cows at a beach", "Lily and a friend in a city at night"], "a": 0, "w": "The first sentence names the characters and tells where and when the story happens."}, {"k": "c_recount", "p": "What happens at the beginning?", "x": "Pablo could not find his soccer cleats before the big game. He searched his room and the car. Finally, his sister found them on the porch. Pablo got to the field just in time.", "c": ["Pablo cannot find his cleats.", "Pablo's sister finds the cleats.", "Pablo gets to the field.", "Pablo scores a goal."], "a": 0, "w": "The story begins with Pablo's problem. He cannot find his cleats."}, {"k": "c_recount", "p": "What did Dot do before she paddled across the pond?", "x": "A little duck named Dot wanted to swim with the big ducks. At first, she was afraid of the deep pond. She practiced in a puddle every day. One morning, she paddled across the whole pond.", "c": ["She practiced in a puddle every day.", "She flew over the pond.", "She swam with the big ducks all summer.", "She hid in the tall grass."], "a": 0, "w": "Dot practiced in a puddle first. Then she was ready to paddle across the pond."}, {"k": "c_recount", "p": "Which is the best retelling?", "x": "Hana's class put on a play about the planets. Hana was the sun. She forgot her line, but her friend whispered it to her. Hana said it loudly, and everyone clapped.", "c": ["Hana forgot her line in the play, a friend helped, and she said it.", "Hana was the sun, and everyone liked planets.", "Everyone clapped, and then Hana forgot her line.", "Hana's friend was in a play about the moon."], "a": 0, "w": "A good retelling tells the beginning, middle, and end in the right order."}, {"k": "c_recount", "p": "What happens right after Gus cannot reach the apples?", "x": "Gus the goat wanted the apples on a high branch. He jumped, but he could not reach them. A crow saw him and pecked an apple loose. It fell, and Gus shared it with the crow.", "c": ["A crow pecks an apple loose.", "Gus shares the apple.", "Gus wants the apples.", "The apple falls into a river."], "a": 0, "w": "After Gus cannot reach, the crow comes and pecks an apple loose."}, {"k": "c_recount", "p": "Which step comes first in the story?", "x": "Ella baked muffins with her dad. They mixed flour, eggs, and blueberries. Ella poured the batter into cups. Dad put the pan in the oven. When the timer rang, the kitchen smelled sweet.", "c": ["They mixed flour, eggs, and blueberries.", "Ella poured the batter.", "Dad put the pan in the oven.", "The timer rang."], "a": 0, "w": "Mixing comes first. You need batter before you can pour it or bake it."}, {"k": "c_recount", "p": "Which retells the story in order?", "x": "Jack lost his first tooth at lunch. He wrapped it in a napkin to keep it safe. On the bus, he showed his friends. At home, he put it in a little box.", "c": ["Jack lost a tooth, wrapped it, showed friends, and put it in a box.", "Jack put a tooth in a box, then lost it at lunch.", "Jack showed friends, then lost a tooth at home.", "Jack wrapped a sandwich and rode the bus."], "a": 0, "w": "The story moves from lunch, to the bus, to home. This retelling keeps that order."}, {"k": "c_structure", "p": "What does this beginning tell the reader?", "x": "Once there was a mouse named Pip who lived in a big red barn. Pip loved cheese more than anything.", "c": ["who the main character is and where he lives", "how the story ends", "how the problem gets solved", "why the barn is red"], "a": 0, "w": "A beginning often introduces the main character and the setting."}, {"k": "c_structure", "p": "How does the ending wrap up the story?", "x": "Kim's kitten was missing all day. She searched the yard and called its name. At bedtime, she heard a tiny meow. The kitten was asleep in her laundry basket. Kim hugged it and smiled.", "c": ["Kim finds her kitten and is happy.", "Kim starts looking for her kitten.", "Kim gets a new kitten.", "Kim calls her friend."], "a": 0, "w": "The ending solves the problem. Kim finds the kitten and smiles."}, {"k": "c_structure", "p": "What is the problem in the story?", "x": "Max wanted to build a sandcastle, but the sand was too dry. It kept falling apart. His sister showed him how to add water. Then the castle stood tall.", "c": ["The dry sand keeps falling apart.", "Max's sister is too busy.", "The castle is too tall.", "Max has no bucket."], "a": 0, "w": "Max's castle keeps falling apart because the sand is dry. That is the problem."}, {"k": "c_structure", "p": "How is the problem solved?", "x": "The class fish tank was dirty, and the water looked green. The students made a plan. Each day, one student would help Ms. Ray clean the glass. Soon, the water was clear again.", "c": ["Students take turns helping clean the tank.", "The fish are moved to a pond.", "Ms. Ray buys a new tank.", "The students add green water."], "a": 0, "w": "The students take turns cleaning, and the water becomes clear."}, {"k": "c_structure", "p": "What is the setting?", "x": "The waves crashed on the shore. Seagulls called overhead. Nina dug her toes into the warm sand and watched a crab scurry by.", "c": ["a beach", "a forest", "a city park", "a farm"], "a": 0, "w": "Waves, seagulls, sand, and a crab are clues that the story is at a beach."}, {"k": "c_structure", "p": "Which sentence would make the best beginning for this story?", "x": "This story is about a boy named Sam who finds a lost dog and returns it to its owner.", "c": ["One sunny morning, Sam saw a little dog with no owner.", "Sam and the owner waved goodbye.", "Then the owner thanked Sam.", "At last, the dog was home."], "a": 0, "w": "A good beginning introduces the character and starts the action. The others belong at the end."}, {"k": "c_structure", "p": "What is the most important event in the story?", "x": "Ruby practiced the piano every day for a month. On the night of the recital, her hands shook. She took a deep breath and played her song without a mistake. Her family cheered.", "c": ["Ruby plays her song at the recital without a mistake.", "Ruby takes a deep breath.", "Ruby's family sits down.", "Ruby picks out a dress."], "a": 0, "w": "The whole story builds up to Ruby playing at the recital."}, {"k": "c_structure", "p": "Which story element is \"a busy city\"?", "x": "In a busy city, a pigeon named Coco could not find a quiet spot to nap. She tried a bench, a window, and a bus stop. At last, she found a cozy rooftop garden and fell asleep.", "c": ["the setting", "the character", "the problem", "the ending"], "a": 0, "w": "The setting is where a story happens. This story happens in a busy city."}, {"k": "c_structure", "p": "What does the ending show?", "x": "Theo wanted to win the race at field day. He ran hard but came in third. His friend gave him a high five. \"You ran your fastest ever!\" she said. Theo grinned.", "c": ["Theo is happy with how he did.", "Theo is sad he did not win.", "Theo wants to quit running.", "Theo wins first place."], "a": 0, "w": "Theo grins at the end. He is proud of running his fastest."}, {"k": "c_structure", "p": "What does the beginning of this story set up?", "x": "Ava's grandma was coming to visit, but the house was a mess. Toys covered the floor, and dishes filled the sink. Ava had only one hour to clean.", "c": ["a problem Ava has to solve", "how the visit ends", "Grandma's trip home", "a lesson Ava learned"], "a": 0, "w": "The beginning shows a problem: a messy house and only one hour to clean."}, {"k": "c_theme", "p": "What is the lesson of the story?", "x": "Turtle and Rabbit planned a picnic. Rabbit hopped ahead and ate all the berries. When Turtle arrived, there was nothing left. Rabbit felt bad and said sorry. Next time, Rabbit waited so they could share.", "c": ["It is better to share with friends.", "Fast animals always win.", "Berries are good to eat.", "Picnics are boring."], "a": 0, "w": "Rabbit learns to wait and share. The lesson is that sharing with friends is better."}, {"k": "c_theme", "p": "What is the central message?", "x": "Lin wanted to ride her bike without training wheels. She fell many times. Each time, she got back up and tried again. By the end of the week, she rode all the way down the street.", "c": ["Keep trying, and you can learn new things.", "Bikes are not safe.", "Training wheels are best.", "Always ride slowly."], "a": 0, "w": "Lin kept trying even when she fell, and she learned to ride."}, {"k": "c_theme", "p": "Which detail shows the lesson?", "x": "A crow found a shiny button and bragged to every bird in the forest. Soon no bird wanted to fly with him. The crow felt lonely. He learned that bragging pushes friends away.", "c": ["No bird wanted to fly with the crow.", "The crow found a shiny button.", "The button was shiny.", "The crow lived in a forest."], "a": 0, "w": "The birds stop flying with him because he brags. That shows bragging pushes friends away."}, {"k": "c_theme", "p": "What lesson does the story teach?", "x": "Two squirrels found one big nut. They pulled and tugged, each wanting it all. The nut rolled into a stream and floated away. Now neither squirrel had a nut.", "c": ["Fighting can make everyone lose.", "Squirrels like to swim.", "Big nuts can float.", "It is good to be strong."], "a": 0, "w": "Because they fought, both squirrels lost the nut."}, {"k": "c_theme", "p": "What is the theme?", "x": "Ben told his mom he had cleaned his room, but he had not. When Mom found the mess, she was sad that Ben did not tell the truth. Ben said sorry and promised to be honest from now on.", "c": ["Telling the truth is important.", "Cleaning is fun.", "Moms do not like messes.", "Promises are easy to keep."], "a": 0, "w": "Mom was sad because Ben did not tell the truth. Ben learns to be honest."}, {"k": "c_theme", "p": "What is the lesson?", "x": "Gia was new at school and sat alone at lunch. Omar noticed and asked her to sit with his friends. Gia smiled all afternoon. Later, Omar felt happy, too.", "c": ["Small acts of kindness make a big difference.", "New students should sit alone.", "Lunch is the best part of the day.", "Friends should never change."], "a": 0, "w": "One kind invitation made both Gia and Omar happy."}, {"k": "c_theme", "p": "What is the moral?", "x": "Pedro rushed through his drawing so he could play. The paper was messy, and he did not like it. The next day, he took his time. His new drawing was the best he had ever made.", "c": ["Taking your time helps you do your best work.", "Drawing is too hard.", "Play time matters more than work.", "Messy papers are better."], "a": 0, "w": "When Pedro slowed down, his drawing was his best ever."}, {"k": "c_theme", "p": "What is the central message?", "x": "Jun's team lost the soccer game. Jun wanted to blame the goalie. Instead, Coach said, \"We win together, and we lose together.\" The team practiced side by side all week and played better in the next game.", "c": ["A team should work together, win or lose.", "Goalies make teams lose.", "Coaches should be strict.", "Soccer is only fun if you win."], "a": 0, "w": "Coach's words and the team practicing together show the message about teamwork."}, {"k": "c_theme", "p": "Which detail best supports the message that giving brings friends?", "x": "Grandpa's garden was full of tomatoes. He gave baskets to every neighbor on the street. The next spring, neighbors came to help him plant. \"Giving brings friends,\" Grandpa said.", "c": ["The neighbors came to help Grandpa plant.", "The garden was full of tomatoes.", "Grandpa had many baskets.", "It was spring."], "a": 0, "w": "Grandpa gave to his neighbors, and later they came to help him. That shows the message."}, {"k": "c_charresp", "p": "How does Sofia respond when the lights go out?", "x": "When the lights went out during the storm, Sofia's little brother started to cry. Sofia found a flashlight. She made shadow puppets on the wall until he laughed.", "c": ["She makes shadow puppets to cheer up her brother.", "She starts to cry too.", "She goes to sleep.", "She runs outside."], "a": 0, "w": "Sofia stays calm and uses a flashlight to make her brother laugh."}, {"k": "c_charresp", "p": "How does Carlos respond to dropping his cone?", "x": "Carlos dropped his ice cream cone on the sidewalk. He stared at it for a moment. Then he shrugged and said, \"Oh well, the ants will have a party!\"", "c": ["He stays calm and makes a joke.", "He gets very angry.", "He cries for a long time.", "He picks it up to eat it."], "a": 0, "w": "Carlos shrugs and jokes about the ants, so he stays calm."}, {"k": "c_charresp", "p": "Why does Emma make a scrapbook?", "x": "Emma's best friend was moving away. Emma made a scrapbook full of photos from their adventures. \"So you will always remember me,\" she said as she handed it over.", "c": ["She wants her friend to remember her.", "She wants to learn to take photos.", "Her teacher gave her homework.", "She is moving away too."], "a": 0, "w": "Emma says the scrapbook is so her friend will always remember her."}, {"k": "c_charresp", "p": "How does Pete respond to the challenge?", "x": "Pete's baby sister knocked down his block tower. Pete frowned. Then he said, \"I will build it again, even taller and stronger!\" He put the biggest blocks on the bottom this time.", "c": ["He rebuilds the tower to make it stronger.", "He yells at his sister.", "He gives up on building.", "He hides all the blocks."], "a": 0, "w": "Pete does not give up. He builds again with big blocks on the bottom."}, {"k": "c_charresp", "p": "What does Aria's response show about her?", "x": "Aria saw a younger kid fall off the swing. The kid's knee was scraped. Aria helped him up and walked him to the teacher.", "c": ["She is helpful.", "She is shy.", "She is silly.", "She is sleepy."], "a": 0, "w": "Aria helps the kid up and takes him to the teacher. That shows she is helpful."}, {"k": "c_charresp", "p": "How does Leo respond to losing?", "x": "Leo's team lost the spelling game by one point. Leo shook hands with the other team and said, \"Great job!\" Then he asked his teacher for extra words to practice.", "c": ["He is a good sport and practices more.", "He says the game was unfair.", "He will not shake hands.", "He quits the spelling game."], "a": 0, "w": "Leo congratulates the other team and asks to practice. He is a good sport."}, {"k": "c_charresp", "p": "Why does Nia go next door?", "x": "Nia wanted to bake a cake for Mom, but there were no eggs. She did not give up. She walked next door and asked Mrs. Diaz for two eggs. Then she finished the cake.", "c": ["She needs eggs for the cake.", "She wants to play with Mrs. Diaz.", "She is looking for Mom.", "She wants to share the cake."], "a": 0, "w": "Nia has no eggs, so she asks her neighbor for some."}, {"k": "c_charresp", "p": "How does Raj feel at the end, and why?", "x": "Raj was afraid of the dark. When his family went camping, he felt nervous. His dad gave him a small lantern. Raj held it tight, and soon he was looking at the stars with a smile.", "c": ["calm, because the lantern helps him feel safe", "scared, because the stars are too bright", "angry, because he wanted to stay home", "sleepy, because he hiked all day"], "a": 0, "w": "The lantern helps Raj feel safe, so he smiles at the stars."}, {"k": "c_illus", "p": "What do the picture and words show together?", "x": "Words: \"Jack walked into the kitchen.\"\nPicture: Jack is wearing pajamas and rubbing his eyes. The clock shows 7:00, and the sun is rising outside the window.", "c": ["Jack just woke up in the morning.", "Jack is going to bed at night.", "Jack is cooking dinner.", "Jack is late for a party."], "a": 0, "w": "Pajamas, sleepy eyes, and a rising sun show that Jack just woke up."}, {"k": "c_illus", "p": "How does the picture help you know how Mia feels?", "x": "Words: \"Mia opened the box from Grandma.\"\nPicture: Mia's mouth is wide open, and she is holding up a stuffed puppy. Her eyes are shining.", "c": ["Her open mouth and shining eyes show she is excited.", "Her frown shows she is upset.", "Her closed eyes show she is tired.", "Her crossed arms show she is mad."], "a": 0, "w": "The words do not tell how Mia feels. Her face in the picture shows she is excited."}, {"k": "c_illus", "p": "What does the picture tell you about the setting that the words do not?", "x": "Words: \"Sam and Pa set up the tent.\"\nPicture: Tall pine trees surround them. Snow covers the ground, and their breath makes little clouds.", "c": ["They are camping in a cold, snowy forest.", "They are camping on a hot beach.", "They are in their backyard in summer.", "They are inside a house."], "a": 0, "w": "The picture shows pine trees, snow, and cold air. The words only say they set up a tent."}, {"k": "c_illus", "p": "What does the picture show that the words do not?", "x": "Words: \"Ollie said he was not scared of the thunder.\"\nPicture: Ollie is hiding under his blanket with only his eyes peeking out.", "c": ["Ollie really is scared.", "Ollie is not scared at all.", "Ollie is fast asleep.", "Ollie is playing outside."], "a": 0, "w": "Ollie says he is not scared, but hiding under the blanket shows he really is."}, {"k": "c_illus", "p": "What happened, based on the words and picture?", "x": "Words: \"Then Dad said, 'Oops!'\"\nPicture: Dad is holding an empty pan. A pancake is stuck to the ceiling above him.", "c": ["Dad flipped a pancake too high.", "Dad dropped the pan on the floor.", "Dad burned the pancake.", "Dad ate the last pancake."], "a": 0, "w": "The empty pan and the pancake on the ceiling show it was flipped too high."}, {"k": "c_illus", "p": "What do you learn about Lena from the picture?", "x": "Words: \"It was the first day of school.\"\nPicture: Lena stands at the classroom door, holding her mom's hand tightly. Other kids are playing inside.", "c": ["She feels unsure about going in.", "She is the teacher.", "She is playing with the other kids.", "She is late for school."], "a": 0, "w": "Lena holds on tight at the door while others play. She feels unsure."}, {"k": "c_illus", "p": "What does the picture add to the words?", "x": "Words: \"Rex was the biggest dog on the street.\"\nPicture: Rex, a huge dog, is hiding behind a tree. A tiny kitten is staring at him.", "c": ["Rex is big but afraid of a tiny kitten.", "Rex is the smallest dog.", "Rex is chasing the kitten.", "Rex is asleep in his bed."], "a": 0, "w": "The words say Rex is big. The picture shows he is hiding from a little kitten."}, {"k": "c_illus", "p": "What do the words and picture show?", "x": "Words: \"The garden was ready.\"\nPicture: Rows of tall corn, red tomatoes, and orange pumpkins fill the garden. Rosa is holding a full basket.", "c": ["The vegetables are ready to pick.", "The seeds were just planted.", "Snow covers the garden.", "The garden needs water."], "a": 0, "w": "Ripe vegetables and a full basket show the garden is ready to pick."}, {"k": "c_pov", "p": "How do Lucy and Dad feel about the snow?", "x": "It started to snow. Lucy cheered, \"Now we can build a snowman!\" Her dad groaned, \"Now I have to shovel the driveway.\"", "c": ["Lucy is happy, but Dad is not.", "Both are happy.", "Both are upset.", "Dad is happy, but Lucy is not."], "a": 0, "w": "Lucy cheers about a snowman. Dad groans about shoveling. They feel differently."}, {"k": "c_pov", "p": "How does Marco feel about the hamster?", "x": "Mom brought home a hamster. Jada hugged Mom. \"He is so cute and fluffy!\" Her brother Marco frowned. \"His wheel squeaks all night and keeps me awake.\"", "c": ["He is bothered by the noise.", "He thinks it is cute.", "He wants another one.", "He is afraid of it."], "a": 0, "w": "Marco frowns and says the squeaky wheel keeps him awake."}, {"k": "c_pov", "p": "Which sentence best tells their points of view?", "x": "Two friends looked up at the tall slide at the water park. \"Let's go down it three times!\" said Ana. Ben took a step back. \"Maybe I will just watch from here.\"", "c": ["Ana is excited, but Ben is nervous.", "Ben is excited, but Ana is nervous.", "Both want to go three times.", "Both want to go home."], "a": 0, "w": "Ana wants to go three times. Ben steps back and wants to watch."}, {"k": "c_pov", "p": "Who is telling the story?", "x": "I love rainy days. I put on my boots and jump in every puddle I see. Splash! My mom says I come home wetter than a fish.", "c": ["a kid who loves rainy days", "the mom", "a fish", "a kid who dislikes rain"], "a": 0, "w": "The words I and my show that a kid is telling the story. The kid loves rain."}, {"k": "c_pov", "p": "Which character wants to stay home?", "x": "The family planned a trip. Dad wanted to go to the mountains to hike. Mom wanted to go to the beach to read. Kai just wanted to stay home and play with his new puppy.", "c": ["Kai", "Dad", "Mom", "the puppy"], "a": 0, "w": "Each character wants something different. Kai wants to stay home with his puppy."}, {"k": "c_pov", "p": "Why do Farmer Joe and Tina feel differently about the rain?", "x": "Rain fell all day. Farmer Joe smiled. \"My corn needs this water!\" Down the road, Tina frowned. Her birthday party in the park would have to move inside.", "c": ["The rain helps Joe's corn but changes Tina's party.", "They both want sunny skies.", "Joe does not like corn.", "Tina wants rain for her garden."], "a": 0, "w": "Rain is good for Joe's corn but bad for Tina's party in the park."}, {"k": "c_pov", "p": "How does June feel about the bus?", "x": "\"Hooray, the bus is here!\" shouted Eli. He loved riding with his friends. His sister June sighed. The bus ride made her feel carsick.", "c": ["She does not like it because it makes her sick.", "She loves it because of her friends.", "She thinks it is too slow.", "She wants to drive it."], "a": 0, "w": "June sighs because the bus makes her feel carsick. Eli is the one who loves it."}, {"k": "c_pov", "p": "How do the dog and the duck feel about the bath?", "x": "A dog saw the bathtub filling up. \"Oh no, not a bath!\" he thought, and hid under the bed. The rubber duck floating in the water thought, \"Yay, a swim!\"", "c": ["The dog dislikes it, but the duck likes it.", "Both like it.", "Both dislike it.", "The duck dislikes it, but the dog likes it."], "a": 0, "w": "The dog hides, but the duck says yay. They see the same bath differently."}, {"k": "c_pov", "p": "How is Lola's point of view different from Pia's?", "x": "Grandma knitted Pia a bright green sweater. Pia thought it was itchy and too big. But her friend Lola said, \"I wish my grandma made me sweaters. It looks so cozy!\"", "c": ["Lola likes the sweater, but Pia does not.", "Lola thinks it is itchy too.", "Lola thinks it is too big.", "Lola wants Pia to give it back."], "a": 0, "w": "Pia thinks it is itchy. Lola thinks it looks cozy and wishes she had one."}, {"k": "c_pov", "p": "Why does Will feel differently from Sara?", "x": "The class voted to have a bake sale. Sara clapped because she loved baking. Will groaned. \"I wanted a car wash so we could play with water!\"", "c": ["He wanted a car wash instead.", "He does not like to clap.", "He loves baking more than Sara.", "He thinks bake sales are too wet."], "a": 0, "w": "Will wanted a car wash, so he is not happy about the bake sale."}, {"k": "c_compstory", "p": "How are the two versions alike?", "x": [{"h": "Version 1", "t": "A boy plants a tiny seed. He waters it, and it grows into a giant pumpkin. He shares it with the town."}, {"h": "Version 2", "t": "A girl plants a tiny seed. She sings to it, and it grows into a giant pumpkin. She makes pies for the town."}], "c": ["In both, a tiny seed grows into a giant pumpkin.", "In both, a girl sings to the seed.", "In both, a boy makes pies.", "In both, the seed does not grow."], "a": 0, "w": "Both versions have a tiny seed that grows into a giant pumpkin."}, {"k": "c_compstory", "p": "How do Ava and Leo respond differently?", "x": "When the class hamster got loose, Ava screamed and jumped on a chair. Leo got down on the floor and gently held out a carrot until the hamster came to him.", "c": ["Ava gets scared, but Leo stays calm.", "Leo gets scared, but Ava stays calm.", "Both get scared.", "Both chase the hamster."], "a": 0, "w": "Ava screams and jumps up. Leo calmly holds out a carrot."}, {"k": "c_compstory", "p": "How are the two stories different?", "x": [{"h": "Story 1", "t": "A turtle wanted to see the ocean. He walked for days and asked a seagull for directions. At last, he reached the waves."}, {"h": "Story 2", "t": "A snail wanted to see the ocean. She rode on a friendly dog's back. She reached the waves by lunch."}], "c": ["The turtle walks for days, but the snail rides on a dog.", "Both walk for days.", "The snail asks a seagull, but the turtle rides a dog.", "Neither one reaches the ocean."], "a": 0, "w": "Both want to see the ocean, but they get there in different ways."}, {"k": "c_compstory", "p": "How are Max and Mo different?", "x": "Twins Max and Mo each got a dollar. Max spent his on candy right away. Mo put his in a jar. By summer, Mo had saved enough to buy a kite.", "c": ["Max spends his money, but Mo saves his.", "Mo spends his money, but Max saves his.", "Both buy candy.", "Both buy a kite."], "a": 0, "w": "Max spends his dollar right away. Mo saves his and buys a kite later."}, {"k": "c_compstory", "p": "How are the endings different?", "x": [{"h": "Version 1", "t": "A boy loses his blue hat at the park. A squirrel finds it and uses it to line her nest."}, {"h": "Version 2", "t": "A boy loses his blue hat at the park. A puppy finds it and carries it back to his door."}], "c": ["In Version 1 a squirrel keeps it, but in Version 2 a puppy brings it back.", "In both, a squirrel keeps the hat.", "In both, a puppy brings it back.", "In Version 1 the boy finds it himself."], "a": 0, "w": "The beginnings match, but different animals find the hat and do different things with it."}, {"k": "c_compstory", "p": "How are Rosa and Kim alike?", "x": "The big hill was steep. Rosa pedaled her bike slowly and kept going until she reached the top. Kim got off her bike and walked it all the way up, singing.", "c": ["Both make it to the top of the hill.", "Both walk their bikes.", "Both give up and go home.", "Both ride fast down the hill."], "a": 0, "w": "They climb the hill in different ways, but both get to the top."}, {"k": "c_compstory", "p": "How are the two stories alike?", "x": [{"h": "Story 1", "t": "In a hot desert, a lizard looks for shade. It finds a cool spot under a rock."}, {"h": "Story 2", "t": "In a snowy forest, a fox looks for a warm place. It finds a cozy hole under a log."}], "c": ["Both animals look for a comfortable spot and find one.", "Both stories take place in a desert.", "Both animals find shade under a rock.", "Both animals are looking for food."], "a": 0, "w": "The settings differ, but each animal looks for a better spot and finds one."}, {"k": "c_compstory", "p": "Which sentence compares how Jin and Tia respond?", "x": "The teacher said, \"Today we will have a math quiz.\" Jin smiled. \"I love number puzzles!\" Tia bit her lip and whispered, \"I wish I had practiced more.\"", "c": ["Jin is excited, but Tia is worried.", "Tia is excited, but Jin is worried.", "Both are worried.", "Both are bored."], "a": 0, "w": "Jin smiles about puzzles. Tia bites her lip, which shows she is worried."}, {"k": "c_poetry", "p": "Which word rhymes with log?", "x": "The frog sat on a log,\nHe looked out at the fog.\nHe gave a little croak,\nThen jumped into the bog.", "c": ["fog", "croak", "jumped", "little"], "a": 0, "w": "Log and fog end with the same sound, og."}, {"k": "c_poetry", "p": "Which two words rhyme?", "x": "The sun is bright,\nThe sky is blue,\nThe moon at night\nSays hi to you.", "c": ["bright and night", "sun and sky", "blue and moon", "sky and night"], "a": 0, "w": "Bright and night both end with the ight sound. Blue and you rhyme too."}, {"k": "c_poetry", "p": "How many stanzas are in this poem?", "x": "Leaves fall down,\nRed and brown.\n\nWind blows near,\nFall is here.", "c": ["2", "4", "1", "3"], "a": 0, "w": "A stanza is a group of lines. A space splits this poem into two groups of lines."}, {"k": "c_poetry", "p": "How many lines are in this poem?", "x": "Rain taps the roof,\nRain taps the door,\nRain taps the window,\nThen taps some more.", "c": ["4", "2", "3", "5"], "a": 0, "w": "Each new row of words is a line. This poem has four lines."}, {"k": "c_poetry", "p": "Which words are repeated to make a beat?", "x": "Clap, clap, clap your hands,\nStomp, stomp, stomp your feet,\nSnap, snap, snap your fingers,\nNow you have the beat!", "c": ["clap, stomp, and snap", "hands and feet", "now and beat", "have and the"], "a": 0, "w": "Saying clap, stomp, and snap three times each makes a strong beat."}, {"k": "c_poetry", "p": "Which word best finishes the rhyme?", "x": "My cat likes to nap\nIn a warm, sunny ______.", "c": ["lap", "bed", "chair", "room"], "a": 0, "w": "Lap rhymes with nap. Both end with the ap sound."}, {"k": "c_poetry", "p": "Line 3 ends with rose. Which word in the poem rhymes with rose?", "x": "A bee buzzed by,\nUp in the sky.\nIt found a rose\nAnd tickled its nose.", "c": ["nose", "sky", "bee", "found"], "a": 0, "w": "Rose and nose both end with the ose sound, so lines 3 and 4 rhyme."}, {"k": "c_poetry", "p": "What does the poet repeat to give the poem rhythm?", "x": "Hop, little bunny,\nHop down the hill.\nHop, little bunny,\nThen sit very still.", "c": ["Hop, little bunny", "down the hill", "very still", "Then sit"], "a": 0, "w": "The line \"Hop, little bunny\" comes back again, which gives the poem a bouncy rhythm."}, {"k": "c_poetry", "p": "Tap the word that rhymes with lake.", "x": "The fish swam in the lake,\nIt saw a sleepy snake.", "c": ["It", "saw", "a", "sleepy", "snake."], "a": 4, "t": "tap", "w": "Lake and snake both end with the ake sound."}, {"k": "c_poetry", "p": "How does the poet make this poem fun to say?", "x": "Snowflakes swirl,\nSnowflakes twirl,\nDancing down\nOn our town.", "c": ["by using rhyming words like swirl and twirl", "by giving facts about weather", "by writing long sentences", "by asking the reader questions"], "a": 0, "w": "Rhyming pairs like swirl and twirl, and down and town, make the poem fun to say."}, {"k": "v_context", "p": "What does drowsy mean?", "x": "The puppy was so drowsy after playing that it curled up and fell asleep.", "c": ["sleepy", "hungry", "noisy", "angry"], "a": 0, "w": "The puppy curled up and fell asleep, so drowsy must mean sleepy."}, {"k": "v_context", "p": "What does famished mean?", "x": "Sam was famished. He had not eaten since breakfast, and his stomach growled.", "c": ["very hungry", "very tired", "very cold", "very happy"], "a": 0, "w": "Sam had not eaten since breakfast and his stomach growled. Those clues show famished means very hungry."}, {"k": "v_context", "p": "Use the second sentence as a clue. What does narrow mean?", "x": "The path was narrow. Only one person could walk on it at a time.", "c": ["not wide", "very long", "very muddy", "not safe"], "a": 0, "w": "Only one person could fit on the path at a time, so it was not wide."}, {"k": "v_context", "p": "What does survive mean in this sentence?", "x": "A cactus can survive in the desert because it stores water in its thick stem.", "c": ["stay alive", "grow flowers", "get lost", "dry up"], "a": 0, "w": "The cactus stores water so it can keep living in the dry desert. Survive means stay alive."}, {"k": "v_context", "p": "What does fetch mean?", "x": "Mom asked me to fetch the broom, so I ran to the closet and brought it back.", "c": ["go get and bring back", "sweep the floor", "hide away", "break"], "a": 0, "w": "I ran to get the broom and brought it back. That is what fetch means."}, {"k": "v_context", "p": "Which clue helps you know what timid means?", "x": "Ben was timid on the first day of school. He hid behind his dad and would not say hello.", "c": ["He hid behind his dad", "on the first day", "Ben was", "of school"], "a": 0, "w": "Hiding behind his dad shows Ben was shy. Timid means shy or a little afraid."}, {"k": "v_context", "p": "Which word makes sense in the blank?", "x": "The giraffe stretched its long neck to reach the leaves at the ______ of the tall tree.", "c": ["top", "roots", "bottom", "dirt"], "a": 0, "w": "A giraffe stretches its long neck up high, so it reaches leaves at the top of the tree."}, {"k": "v_context", "p": "What does descend mean?", "x": "In the fall, the leaves on the maple tree turn red and orange. Then they descend to the ground.", "c": ["go down", "grow bigger", "turn green", "fly up"], "a": 0, "w": "You know leaves fall from trees in the fall. They go down to the ground, so descend means go down."}, {"k": "v_context", "p": "What does delicious mean?", "x": "Grandma's cookies were delicious. We ate every last one and asked for more!", "c": ["tasted very good", "tasted burned", "were very small", "were very old"], "a": 0, "w": "We ate every cookie and wanted more. That clue shows the cookies tasted very good."}, {"k": "v_context", "p": "What does chaotic mean?", "x": "The classroom was chaotic. Kids were running, papers were flying, and no one was in a seat.", "c": ["wild and messy", "quiet and calm", "empty", "clean and neat"], "a": 0, "w": "Kids running and papers flying show the room was wild and messy."}, {"k": "v_shades", "p": "Which word shows moving the fastest?", "c": ["dash", "stroll", "wander", "shuffle"], "a": 0, "w": "To dash is to run very fast. Stroll, wander and shuffle are slow ways to move."}, {"k": "v_shades", "p": "Which list goes from weakest to strongest?", "c": ["warm, hot, scorching", "scorching, warm, hot", "hot, warm, scorching", "warm, scorching, hot"], "a": 0, "w": "Warm is a little hot, hot is more, and scorching is extremely hot."}, {"k": "v_shades", "p": "Which word best shows small, gentle bites?", "x": "The tiny mouse ______ a crumb of cheese.", "c": ["nibbled", "gobbled", "chomped", "gulped"], "a": 0, "w": "A tiny mouse takes small bites. Nibbled means ate in small bites."}, {"k": "v_shades", "p": "Which word is the strongest way to say big?", "c": ["enormous", "big", "large", "wide"], "a": 0, "w": "Enormous means very, very big. It is stronger than big or large."}, {"k": "v_shades", "p": "Which word fits best?", "x": "The pitcher wanted the ball to go as far and fast as she could, so she ______ it.", "c": ["hurled", "tossed", "dropped", "handed"], "a": 0, "w": "She wanted the ball to go far and fast. Hurled means threw with lots of force. Tossed is soft and gentle."}, {"k": "v_shades", "p": "Which word shows Kim moved quietly?", "x": "Kim ______ across the room on her tiptoes so she would not wake the baby.", "c": ["crept", "stomped", "raced", "marched"], "a": 0, "w": "Crept means moved slowly and quietly. Stomping or marching would wake the baby."}, {"k": "v_shades", "p": "Which word means only a little bit wet?", "c": ["damp", "soaked", "dripping", "drenched"], "a": 0, "w": "Damp means a little wet. Soaked, dripping and drenched mean very wet."}, {"k": "v_shades", "p": "Which order goes from quietest to loudest?", "c": ["whisper, talk, shout", "talk, whisper, shout", "shout, talk, whisper", "whisper, shout, talk"], "a": 0, "w": "A whisper is very soft, talking is in the middle, and a shout is loud."}, {"k": "v_shades", "p": "Which sentence shows Dad was the MOST angry?", "c": ["Dad was furious.", "Dad was upset.", "Dad was annoyed.", "Dad was calm."], "a": 0, "w": "Furious means extremely angry. Annoyed and upset are smaller feelings, and calm is not angry."}, {"k": "v_shades", "p": "Which word comes next to show the strongest happy feeling?", "x": "glad, happy, ______", "c": ["overjoyed", "pleased", "sad", "sleepy"], "a": 0, "w": "Glad and happy are good feelings. Overjoyed is the strongest, meaning very, very happy."}, {"k": "v_compound", "p": "What is a birdbath?", "c": ["a bowl of water where birds wash", "a bird that is very clean", "a bath shaped like a bird", "a song that birds sing"], "a": 0, "w": "Bird plus bath: a birdbath is a place for birds to take a bath."}, {"k": "v_compound", "p": "Which two words make the compound word sunflower?", "c": ["sun + flower", "sunf + lower", "sun + flow", "sunflow + er"], "a": 0, "w": "Sunflower is made of two whole words: sun and flower."}, {"k": "v_compound", "p": "What is a bookshelf?", "c": ["a shelf for holding books", "a book about shelves", "a store that sells books", "a page in a book"], "a": 0, "w": "Book plus shelf: a bookshelf is a shelf where you keep books."}, {"k": "v_compound", "p": "What is a raincoat?", "x": "We wore raincoats on the walk to school.", "c": ["a coat that keeps you dry in the rain", "a coat made of rain", "a cloud that brings rain", "a hat for sunny days"], "a": 0, "w": "Rain plus coat: a raincoat is a coat you wear in the rain."}, {"k": "v_compound", "p": "Which compound word means a person made of snow?", "c": ["snowman", "snowball", "snowflake", "snowfall"], "a": 0, "w": "Snow plus man makes snowman, a figure built from snow."}, {"k": "v_compound", "p": "Tap the compound word.", "x": "My sister keeps her toothbrush by the sink.", "c": ["My", "sister", "keeps", "her", "toothbrush", "by", "the", "sink."], "a": 4, "t": "tap", "w": "Tooth plus brush makes toothbrush, a brush for cleaning your teeth."}, {"k": "v_compound", "p": "What is a doghouse?", "c": ["a small house for a dog", "a dog that lives in a house", "a house painted like a dog", "a toy for a dog"], "a": 0, "w": "Dog plus house: a doghouse is a little house where a dog can rest."}, {"k": "v_compound", "p": "Where would you most likely find a seashell?", "c": ["on a beach by the sea", "high in a tree", "inside a desk", "in a garden"], "a": 0, "w": "Sea plus shell: a seashell is a shell from the sea, so you find it on the beach."}, {"k": "v_compound", "p": "Which word fits the blank?", "x": "A ______ is a bag you carry on your back.", "c": ["backpack", "backyard", "backbone", "backward"], "a": 0, "w": "Back plus pack: a backpack is a pack, or bag, you wear on your back."}, {"k": "v_compound", "p": "How do the two small words in bookmark help you know what it means?", "x": "Put a bookmark in your book so you know where you stopped.", "c": ["It marks your place in a book.", "It is a book about marks.", "It is a pen for writing in books.", "It is the name on a book."], "a": 0, "w": "Book plus mark: a bookmark marks the spot where you stopped reading."}, {"k": "v_affix", "p": "What does unhappy mean?", "c": ["not happy", "happy again", "very happy", "full of happiness"], "a": 0, "w": "The prefix un means not. Unhappy means not happy."}, {"k": "v_affix", "p": "What does retie mean?", "x": "Lee had to retie his shoe after it came loose.", "c": ["tie again", "not tie", "tie badly", "tie slowly"], "a": 0, "w": "The prefix re means again. Lee had to tie his shoe again."}, {"k": "v_affix", "p": "What does thankful mean?", "x": "Jen was thankful for the warm hat Grandpa gave her.", "c": ["full of thanks", "without thanks", "thank again", "not thankful"], "a": 0, "w": "The suffix ful means full of. Thankful means full of thanks."}, {"k": "v_affix", "p": "What does quietly mean?", "x": "The kids sat quietly during the story.", "c": ["in a quiet way", "very loud", "not quiet", "quiet again"], "a": 0, "w": "The suffix ly tells how something is done. Quietly means in a quiet way."}, {"k": "v_affix", "p": "What does dislikes mean?", "x": "My cat dislikes the vacuum and runs away from it.", "c": ["does not like", "likes very much", "likes again", "has never seen"], "a": 0, "w": "The prefix dis means not. The cat does not like the vacuum, so it runs away."}, {"k": "v_root", "p": "Addition comes from the root word add. What do you do in addition?", "c": ["put numbers together", "take numbers away", "count backward", "draw shapes"], "a": 0, "w": "To add is to put numbers together. Addition is the math of adding."}, {"k": "v_root", "p": "Which word has the same root word as teach?", "c": ["teacher", "team", "tea", "beach"], "a": 0, "w": "Teacher has teach inside it. A teacher is a person who teaches."}, {"k": "v_root", "p": "Painter comes from the root word paint. What is a painter?", "x": "The painter used bright colors on the wall.", "c": ["a person who paints", "a can of paint", "a kind of brush", "a wet picture"], "a": 0, "w": "The root word paint plus er makes painter, a person who paints."}, {"k": "v_root", "p": "Use the root word kind. What does kindness mean?", "x": "The girl helped her friend. Her kindness made him smile.", "c": ["being kind", "being mean", "being tired", "being fast"], "a": 0, "w": "Kindness has the root word kind. It means being kind to others."}, {"k": "v_reallife", "p": "Which food is crunchy?", "c": ["a carrot", "pudding", "soup", "yogurt"], "a": 0, "w": "A carrot makes a crunch sound when you bite it. The others are soft."}, {"k": "v_reallife", "p": "Which place is usually the noisiest?", "c": ["a busy playground", "a library", "a sleeping baby's room", "a reading corner"], "a": 0, "w": "Kids yell and play on a busy playground. The other places are quiet."}, {"k": "v_reallife", "p": "Which thing is sticky?", "c": ["honey", "a rock", "a feather", "a spoon"], "a": 0, "w": "Honey sticks to your fingers. That is what sticky means."}, {"k": "v_reallife", "p": "Which animal is fluffy?", "c": ["a baby chick", "a snake", "a fish", "a turtle"], "a": 0, "w": "A baby chick has soft, puffy feathers. Snakes, fish and turtles are not fluffy."}, {"k": "v_reallife", "p": "When might someone feel nervous?", "c": ["before singing alone in a show", "while cozy in bed", "when eating a snack", "when petting a dog"], "a": 0, "w": "Nervous means worried. Singing alone in front of people can make someone feel nervous."}, {"k": "v_reallife", "p": "Where should you whisper?", "c": ["in a library", "at a soccer game", "at a parade", "on the playground"], "a": 0, "w": "People keep their voices soft in a library so others can focus. A whisper is a soft voice."}, {"k": "v_reallife", "p": "Which thing feels smooth?", "c": ["a glass window", "sandpaper", "a pinecone", "a tree trunk"], "a": 0, "w": "Glass has no bumps, so it feels smooth. The others feel rough or bumpy."}, {"k": "v_reallife", "p": "What do people often do when they are grateful?", "c": ["say thank you", "stomp their feet", "frown", "hide"], "a": 0, "w": "Grateful means thankful. People who are grateful say thank you."}, {"k": "v_multi", "p": "What does bat mean in this sentence?", "x": "The bat flew out of the cave at night.", "c": ["an animal with wings", "a stick used to hit a ball", "to hit something", "a dark cave"], "a": 0, "w": "The bat flew out of a cave at night. That is the flying animal, not a baseball bat."}, {"k": "v_multi", "p": "What does bark mean in this sentence?", "x": "Our dog will bark when someone knocks on the door.", "c": ["the sound a dog makes", "the outside of a tree trunk", "a kind of food", "to run fast"], "a": 0, "w": "The sentence is about a dog and someone knocking, so bark means the sound a dog makes."}, {"k": "v_multi", "p": "What does fly mean in this sentence?", "x": "A fly landed on my sandwich.", "c": ["a small insect", "to move through the air", "to ride in a plane", "to run away fast"], "a": 0, "w": "A fly landed on the sandwich, so here fly names a thing: a small insect with wings."}, {"k": "v_multi", "p": "Which sentence uses ring to mean a sound?", "c": ["I heard the phone ring.", "She wore a gold ring.", "We sat in a ring on the rug.", "The ring was too big for her finger."], "a": 0, "w": "A phone makes a ringing sound. In the other sentences, ring is a circle or jewelry."}, {"k": "v_dict", "p": "Which word would come first in a dictionary?", "c": ["fan", "fish", "fox", "frog"], "a": 0, "w": "All start with f, so look at the second letter. A comes before i, o and r."}, {"k": "v_dict", "p": "Which word would be on this dictionary page?", "x": "Guide words: lamp and lion", "c": ["lemon", "lake", "lizard", "map"], "a": 0, "w": "Lemon comes after lamp and before lion in ABC order. Lake comes before lamp, and lizard comes after lion."}, {"k": "v_dict", "p": "Use the glossary. What does hatch mean?", "x": "Glossary\nhabitat: the place where a plant or animal lives\nhatch: to come out of an egg\nherd: a large group of animals that live together", "c": ["to come out of an egg", "a large group of animals", "a place where animals live", "to build a nest"], "a": 0, "w": "The glossary says hatch means to come out of an egg."}, {"k": "v_dict", "p": "Where in a book do you usually find a glossary?", "c": ["at the back of the book", "on the front cover", "in the title", "in the first sentence"], "a": 0, "w": "A glossary is a small dictionary for the book. It is usually at the back."}, {"k": "v_dict", "p": "Which sentence uses gentle the way this dictionary entry explains it?", "x": "gentle: kind and soft; not rough\nThe nurse was gentle with the baby.", "c": ["She was gentle when she held the kitten.", "The gentle wind knocked down the fence.", "He was gentle and stomped on the flowers.", "The gentle boy slammed the door."], "a": 0, "w": "Gentle means kind and soft. Holding a kitten softly is gentle."}, {"k": "v_dict", "p": "Which list is in ABC order?", "c": ["ant, bee, moth, wasp", "bee, ant, moth, wasp", "ant, moth, bee, wasp", "wasp, moth, bee, ant"], "a": 0, "w": "A, b, m, w is the right ABC order."}, {"k": "v_dict", "p": "Which word would you find on a dictionary page with the guide words sand and sock?", "c": ["seal", "sun", "spoon", "rabbit"], "a": 0, "w": "Seal comes between sand and sock. Sun and spoon come after sock, and rabbit comes before sand."}, {"k": "v_rhythm", "p": "Which word repeats to give the poem a beat?", "x": "Rain on the roof, rain on the street,\nRain on the puddles, rain on my feet.", "c": ["rain", "roof", "street", "feet"], "a": 0, "w": "The word rain starts every part of the poem. Repeating it gives the lines a steady beat."}, {"k": "v_rhythm", "p": "Why does the writer repeat \"No one came\"?", "x": "Max knocked on the green door. No one came. Max knocked on the blue door. No one came. Max knocked on the red door. Out popped Grandma!", "c": ["to build up to the surprise at the end", "to show Max was lost", "to show it was night", "to show Max was sleepy"], "a": 0, "w": "Each time no one comes, we wonder who will answer. That makes Grandma popping out a fun surprise."}, {"k": "v_rhythm", "p": "Which word finishes the rhyme?", "x": "The frog jumped up onto a log,\nThen hopped away into the ______.", "c": ["fog", "pond", "grass", "water"], "a": 0, "w": "Fog rhymes with log. The rhyme makes the poem fun to say."}, {"k": "v_rhythm", "p": "Why does the writer say stomp three times?", "x": "Stomp, stomp, stomp went the elephant down the road.", "c": ["to show heavy steps one after another", "to show the elephant was quiet", "to show the elephant was tiny", "to tell the elephant's name"], "a": 0, "w": "Saying stomp over and over sounds like big, heavy steps, one after another."}, {"k": "v_rhythm", "p": "Which pair of words from the poem rhymes?", "x": "The sun came up, the sky turned gold,\nThe morning air was crisp and cold.", "c": ["gold and cold", "sun and sky", "up and air", "morning and crisp"], "a": 0, "w": "Gold and cold end with the same sound. Rhymes at the ends of lines give a poem rhythm."}, {"k": "v_rhythm", "p": "How do the rhyming words hat and that help the poem?", "x": "Zip goes my jacket, snap goes my hat,\nI'm ready for snow, and that is that!", "c": ["They give the lines a bouncy beat.", "They tell the reader it is summer.", "They show the jacket is broken.", "They make the poem very long."], "a": 0, "w": "Rhyming words at the ends of lines make a poem bouncy and fun to say."}, {"k": "v_rhythm", "p": "The words \"I can\" repeat. What do they show about the speaker?", "x": "I can climb the ladder.\nI can slide down fast.\nI can swing up high.\nI can do it at last!", "c": ["The speaker is proud.", "The speaker is scared.", "The speaker is bored.", "The speaker is sleepy."], "a": 0, "w": "Saying I can again and again shows the speaker feels proud of all the things they can do."}, {"k": "v_rhythm", "p": "Why might a writer repeat the same line many times in a story?", "c": ["to make it fun to say and easy to remember", "to make the story shorter", "to hide the main idea", "to make the story sad"], "a": 0, "w": "Repeated lines give a story rhythm, so readers can join in and remember them."}, {"k": "v_rhythm", "p": "Which words repeat at the start of each line?", "x": "Hop and skip and jump so high,\nHop and skip and touch the sky.", "c": ["Hop and skip", "so high", "the sky", "and jump"], "a": 0, "w": "Both lines begin with Hop and skip. Repeating them makes the poem feel like hopping."}, {"k": "v_rhythm", "p": "What does the repeated word walked help you understand?", "x": "The little turtle walked and walked. He walked past the pond. He walked past the rocks. He walked until the sun went down.", "c": ["The turtle traveled a long way.", "The turtle was very fast.", "The turtle swam in the pond.", "The turtle stayed home."], "a": 0, "w": "Walked repeats again and again, so it feels like a long trip that lasts until sundown."}, {"k": "v_imagery", "p": "Which sense does this sentence mostly help you use?", "x": "The warm bread smelled sweet and buttery as it came out of the oven.", "c": ["smell", "hearing", "sight", "touch"], "a": 0, "w": "The bread smelled sweet and buttery. Those words help you imagine the smell."}, {"k": "v_imagery", "p": "Tap the word that helps you hear something.", "x": "The icy snow crunched under my boots.", "c": ["The", "icy", "snow", "crunched", "under", "my", "boots."], "a": 3, "t": "tap", "w": "Crunched is a sound. It helps you hear the snow under the boots."}, {"k": "v_imagery", "p": "Which sense does this poem mostly describe?", "x": "Crickets chirp in the tall, dark grass,\nFrogs croak low as the night slips past.", "c": ["hearing", "taste", "smell", "touch"], "a": 0, "w": "Crickets chirp and frogs croak. Those are sounds you hear."}, {"k": "v_imagery", "p": "Which words help you imagine how something feels?", "x": "The kitten's fur was soft and fluffy against my cheek.", "c": ["soft and fluffy", "the kitten's", "against my", "fur was"], "a": 0, "w": "Soft and fluffy tell how the fur feels on your cheek."}, {"k": "v_imagery", "p": "Which words help you see the apples?", "x": "Bright red apples hung from the tree, shining in the sun.", "c": ["bright red", "hung from", "the tree", "in the"], "a": 0, "w": "Bright red tells the color, so you can picture the apples."}, {"k": "v_imagery", "p": "Which sense does this poem help you use?", "x": "The lemon was sour,\nSo sour, so sour!\nIt made my lips pucker\nFor almost an hour.", "c": ["taste", "hearing", "sight", "smell"], "a": 0, "w": "Sour is a taste. The lemon made the speaker's lips pucker."}, {"k": "v_imagery", "p": "Which sentence helps you imagine a sound?", "c": ["The leaves rustled in the breeze.", "The leaves were orange.", "The leaves were on the tree.", "There were ten leaves."], "a": 0, "w": "Rustled is the soft sound leaves make when they move."}, {"k": "v_imagery", "p": "What does the writer want you to feel?", "x": "The sand was so hot it burned my bare feet.", "c": ["how hot the sand was", "how wet the sand was", "how cold the water was", "how soft the towel was"], "a": 0, "w": "Burned my bare feet helps you feel how hot the sand was."}, {"k": "v_imagery", "p": "Which words would help a reader smell a garden?", "c": ["sweet roses and fresh mint", "tall green stems", "buzzing bees", "smooth gray stones"], "a": 0, "w": "Sweet roses and fresh mint are smells. The others are things you see, hear or touch."}, {"k": "v_imagery", "p": "Which line helps you SEE something?", "x": "Thunder booms,\nRain smells fresh,\nLightning flashes bright,\nCold drops sting my nose.", "c": ["Lightning flashes bright,", "Thunder booms,", "Rain smells fresh,", "Cold drops sting my nose."], "a": 0, "w": "A bright flash of lightning is something you see. The other lines are about hearing, smell and touch."}, {"k": "v_simile", "p": "Which sentence has a simile?", "c": ["The snow was as white as sugar.", "The snow was white and cold.", "We played in the snow.", "Snow fell all day."], "a": 0, "w": "A simile compares using like or as. The snow is compared to sugar."}, {"k": "v_simile", "p": "What does the simile tell you?", "x": "Sam ran as fast as a cheetah.", "c": ["Sam ran very fast.", "Sam looked like a cheetah.", "Sam ran slowly.", "Sam had spots."], "a": 0, "w": "Cheetahs are very fast runners. The simile means Sam was fast too."}, {"k": "v_simile", "p": "What two things does this simile compare?", "x": "The stars twinkled like tiny diamonds.", "c": ["stars and diamonds", "stars and the sky", "diamonds and rings", "night and day"], "a": 0, "w": "The word like compares the twinkling stars to shiny diamonds."}, {"k": "v_simile", "p": "Which choice best completes the simile?", "x": "The ice cube was as cold as ______.", "c": ["snow", "toast", "a campfire", "soup"], "a": 0, "w": "Snow is cold, so it makes sense to compare a cold ice cube to snow."}, {"k": "v_simile", "p": "Which word tells you this is a simile?", "x": "The baby's hands were like little starfish.", "c": ["like", "baby's", "little", "were"], "a": 0, "w": "Similes use like or as to compare. Here the hands are compared to starfish."}, {"k": "v_simile", "p": "What does this simile mean?", "x": "My bedroom was as quiet as a mouse.", "c": ["The bedroom was very quiet.", "A mouse lived in the bedroom.", "The bedroom was very small.", "The bedroom was gray."], "a": 0, "w": "Mice are very quiet. The simile means the room made almost no sound."}, {"k": "v_simile", "p": "What does the simile tell you about the pillow?", "x": "The pillow was as soft as a marshmallow.", "c": ["It was very soft.", "It was very sweet.", "It was white and round.", "It was good to eat."], "a": 0, "w": "Marshmallows are soft and squishy, so the pillow was very soft. You cannot eat a pillow!"}, {"k": "v_simile", "p": "Which sentence is NOT a simile?", "c": ["The dog is big and brown.", "The dog is as big as a pony.", "The dog runs like the wind.", "The dog's bark is like a drum."], "a": 0, "w": "This sentence does not compare the dog to anything using like or as."}, {"k": "v_simile", "p": "What does this simile mean?", "x": "The busy kids buzzed around the room like bees.", "c": ["The kids moved around in a busy way.", "The kids turned into bees.", "The kids were stung.", "The kids sat very still."], "a": 0, "w": "Bees fly around busily. The kids were moving all around the room the same way."}, {"k": "v_simile", "p": "Which simile best describes something very slow?", "c": ["as slow as a snail", "as quick as a rabbit", "as loud as a lion", "as tall as a tree"], "a": 0, "w": "Snails move very slowly, so this simile fits something slow."}, {"k": "v_idiom", "p": "What does \"raining cats and dogs\" mean?", "x": "Take an umbrella. It is raining cats and dogs!", "c": ["raining very hard", "pets falling from the sky", "raining a little", "a sunny day"], "a": 0, "w": "This idiom means it is raining very hard. No animals are really falling!"}, {"k": "v_idiom", "p": "What does Mom mean?", "x": "\"Hold your horses!\" Mom said. \"We cannot leave until you put on your shoes.\"", "c": ["Wait and slow down.", "Go feed the horses.", "Ride a horse.", "Run faster."], "a": 0, "w": "Hold your horses means wait a minute or slow down."}, {"k": "v_idiom", "p": "What does \"break a leg\" mean here?", "x": "Before the school play, Dad said, \"Break a leg!\"", "c": ["Good luck!", "Be careful!", "Go to the doctor.", "Sit down."], "a": 0, "w": "Break a leg is a friendly way to say good luck before a show."}, {"k": "v_idiom", "p": "What did Jen do?", "x": "Jen let the cat out of the bag about the surprise party.", "c": ["She told the secret.", "She found a lost cat.", "She opened a gift bag.", "She kept the secret."], "a": 0, "w": "Let the cat out of the bag means to tell a secret."}, {"k": "v_idiom", "p": "What does \"lend a hand\" mean?", "x": "Can you lend a hand and carry these books?", "c": ["help", "give away your hand", "clap", "wave hello"], "a": 0, "w": "To lend a hand means to help someone."}, {"k": "v_idiom", "p": "What does \"in hot water\" mean?", "x": "Tom was in hot water for leaving his bike in the rain.", "c": ["in trouble", "taking a bath", "feeling warm", "cooking soup"], "a": 0, "w": "Being in hot water means being in trouble."}, {"k": "v_idiom", "p": "What does \"cold feet\" mean in this sentence?", "x": "Ava got cold feet and did not jump off the diving board.", "c": ["felt too nervous to do it", "needed warm socks", "stepped in snow", "ran very fast"], "a": 0, "w": "Getting cold feet means feeling too nervous to do something you planned."}, {"k": "v_idiom", "p": "What does Dad want Nia to do?", "x": "Dad said, \"Nia, please keep an eye on your little brother at the park.\"", "c": ["watch her brother carefully", "put her eye near him", "close one eye", "play hide and seek"], "a": 0, "w": "Keep an eye on means watch carefully."}, {"k": "v_idiom", "p": "How does Carlos feel?", "x": "Carlos was on cloud nine when his team won the game.", "c": ["very happy", "very sleepy", "a little sad", "afraid of clouds"], "a": 0, "w": "Being on cloud nine means feeling very, very happy."}, {"k": "v_idiom", "p": "Which idiom means \"I am listening carefully\"?", "c": ["I am all ears.", "I have cold feet.", "It is raining hard.", "My ears are cold."], "a": 0, "w": "I am all ears means you are ready to listen closely."}, {"k": "v_alliter", "p": "Which sentence has alliteration?", "c": ["Silly snakes slide slowly.", "The snake is long and green.", "A snake lives in the grass.", "I saw a big snake."], "a": 0, "w": "Silly, snakes, slide and slowly all start with the same s sound."}, {"k": "v_alliter", "p": "Which sound repeats in this sentence?", "x": "Big brown bears bounce blue balls.", "c": ["the b sound", "the s sound", "the r sound", "the l sound"], "a": 0, "w": "Big, brown, bears, bounce, blue and balls all start with the b sound."}, {"k": "v_alliter", "p": "Which word keeps the alliteration going?", "x": "Five funny frogs ______ in the pond.", "c": ["flipped", "swam", "jumped", "hopped"], "a": 0, "w": "Five, funny and frogs start with the f sound. Flipped starts with f too."}, {"k": "v_alliter", "p": "Which words start with the same sound?", "x": "Wiggly worms wander under wet leaves.", "c": ["wiggly, worms, wander, wet", "worms, under, leaves", "wiggly, under, leaves", "wander, under, leaves"], "a": 0, "w": "Wiggly, worms, wander and wet all start with the w sound."}, {"k": "v_alliter", "p": "Why do poets use alliteration?", "c": ["to make words fun to say and hear", "to ask a question", "to tell a secret", "to make the poem sad"], "a": 0, "w": "Words that start with the same sound are fun to say out loud and catch your ear."}, {"k": "v_alliter", "p": "Which character name has alliteration?", "c": ["Penny Pig", "Sammy Dog", "Ruby Cow", "Jake Duck"], "a": 0, "w": "Penny and Pig both start with the p sound."}, {"k": "v_alliter", "p": "These words start with different letters. Why is this still alliteration?", "x": "Katie's cat could catch a kite.", "c": ["They all begin with the same sound.", "They all rhyme.", "They all have three letters.", "They all end the same way."], "a": 0, "w": "Katie, cat, could and catch all begin with the same k sound, even though the letters are different."}, {"k": "v_alliter", "p": "Which word keeps the alliteration going?", "x": "Tiny turtles ______ to the sea.", "c": ["travel", "crawl", "swim", "go"], "a": 0, "w": "Tiny and turtles start with the t sound. Travel starts with t too."}, {"k": "v_alliter", "p": "Which words make the alliteration?", "x": "Mia saw seven seals sunning on the rocks.", "c": ["saw, seven, seals, sunning", "Mia, on, rocks", "on, the, rocks", "seven, the, rocks"], "a": 0, "w": "Saw, seven, seals and sunning all start with the s sound."}, {"k": "v_alliter", "p": "Which sentence about weather uses alliteration?", "c": ["Windy weather whips the willows.", "It is windy today.", "The rain fell on the town.", "Snow is cold and white."], "a": 0, "w": "Windy, weather, whips and willows all start with the w sound."}, {"k": "v_onomat", "p": "Which word is a sound word?", "c": ["buzz", "bee", "flower", "yellow"], "a": 0, "w": "Buzz sounds like the noise a bee makes. Words that sound like their noise are sound words."}, {"k": "v_onomat", "p": "Why does the poet repeat drip, drop?", "x": "Drip, drop, drip, drop,\nThe rain will never stop.\nDrip, drop, on my roof,\nDrip, drop, plop, plop!", "c": ["to help you hear the rain falling again and again", "to show the sun is out", "to name the rain", "to show the rain stopped"], "a": 0, "w": "Drip and drop sound like raindrops. Repeating them sounds like rain that keeps falling."}, {"k": "v_onomat", "p": "Tap the sound word.", "x": "The bacon sizzled in the hot pan.", "c": ["The", "bacon", "sizzled", "in", "the", "hot", "pan."], "a": 2, "t": "tap", "w": "Sizzled sounds like the noise food makes when it cooks in a hot pan."}, {"k": "v_onomat", "p": "How does the word Splash help the reader?", "x": "Splash! Ben jumped into the pool.", "c": ["It lets you hear Ben hit the water.", "It tells Ben's age.", "It shows the pool is empty.", "It tells what Ben ate."], "a": 0, "w": "Splash sounds like the noise water makes when someone jumps in."}]);
const TOPICS = ["", "", "", "", "", "", "", "", "", ""];
/* each program lists the skills it teaches each week; the spiral engine does the rest */
const PROGRAMS = {"bnat": {"n": "Benchmark Advance 2022 or 2026", "short": "Benchmark 2022/2026", "units": [{"topic": "", "weeks": [{"P": ["p_short"], "G": ["g_simple", "g_kinds", "g_contract", "g_possess"], "W": ["w_sources", "w_facts", "w_organize"], "C": ["c_askq", "c_main", "c_features", "c_recount", "c_structure"], "V": ["v_context"]}, {"P": ["p_syll"], "G": ["g_simple", "g_caps"], "W": ["w_sources", "w_facts", "w_organize"], "C": ["c_askq", "c_main", "c_features", "c_two"], "V": ["v_context"]}, {"P": ["p_longa"], "G": ["g_irrpast"], "W": ["w_topic", "w_facts", "w_end", "w_edit"], "C": ["c_recount", "c_structure", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_longo"], "G": ["g_irrplural", "g_plural", "g_adjadv"], "W": ["w_evidence", "w_opinion", "w_end"], "C": ["c_infer", "c_recount", "c_theme", "c_charresp", "c_illus"], "V": ["v_shades"]}, {"P": ["p_longe"], "G": ["g_collective", "g_irrplural"], "W": ["w_evidence", "w_opinion", "w_reasons", "w_organize"], "C": ["c_infer", "c_recount", "c_charresp", "c_illus", "c_theme"], "V": ["v_shades"]}, {"P": ["p_longi"], "G": ["g_reflexive"], "W": ["w_opinion", "w_reasons", "w_describe", "w_edit"], "C": ["c_theme", "c_compstory", "c_poetry"], "V": ["v_shades"]}]}, {"topic": "", "weeks": [{"P": ["p_longu"], "G": ["g_irrpast", "g_collective"], "W": ["w_sources", "w_organize"], "C": ["c_important", "c_main", "c_connect", "c_summ", "c_illus", "c_pov"], "V": ["v_context"]}, {"P": ["p_ar"], "G": ["g_irrpast", "g_collective", "g_linking"], "W": ["w_topic", "w_facts", "w_link", "w_end"], "C": ["c_important", "c_main", "c_connect", "c_two"], "V": ["v_context"]}, {"P": ["p_er"], "G": ["g_reflexive"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_summ", "c_illus", "c_pov", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_or"], "G": ["g_reflexive", "g_adjadv"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_askq", "c_structure", "c_pov", "c_charresp", "c_theme"], "V": ["v_rhythm"]}, {"P": ["p_ear"], "G": ["g_adjadv"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_askq", "c_structure", "c_pov", "c_charresp", "c_theme"], "V": ["v_rhythm"]}, {"P": ["p_air"], "G": ["g_reflexive", "g_irrpast"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_pov", "c_compstory", "c_poetry"], "V": ["v_rhythm", "v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_vce", "p_cle"], "G": ["g_possess", "g_irrpast"], "W": ["w_opinion", "w_reasons", "w_organize"], "C": ["c_infer", "c_main", "c_purpose", "c_important", "c_features", "c_connect"], "V": ["v_compound"]}, {"P": ["p_oi"], "G": ["g_simple", "g_caps"], "W": ["w_topic", "w_opinion", "w_reasons", "w_end"], "C": ["c_infer", "c_main", "c_purpose", "c_features", "c_connect"], "V": ["v_compound"]}, {"P": ["p_ou"], "G": ["g_possess", "g_caps", "g_simple"], "W": ["w_fluency", "w_link", "w_edit"], "C": ["c_important", "c_purpose", "c_two", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_longoo"], "G": ["g_compound"], "W": ["w_seq"], "C": ["c_summ", "c_askq", "c_illus", "c_theme", "c_pov"], "V": ["v_context"]}, {"P": ["p_shortoo"], "G": ["g_adjadv"], "W": ["w_narr", "w_narrend"], "C": ["c_askq", "c_illus", "c_pov", "c_theme"], "V": ["v_reallife"]}, {"P": ["p_aw"], "G": ["g_compound", "g_adjadv"], "W": ["w_temporal", "w_describe", "w_edit"], "C": ["c_summ", "c_illus", "c_theme", "c_poetry"], "V": ["v_reallife", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_compound"], "G": ["g_lettercomma"], "W": ["w_letter"], "C": ["c_main", "c_features", "c_connect"], "V": ["v_shades"]}, {"P": ["p_inflect"], "G": ["g_contract", "g_simple"], "W": ["w_letter", "w_seq", "w_narrend"], "C": ["c_main", "c_features"], "V": ["v_shades"]}, {"P": ["p_related"], "G": ["g_contract", "g_formal"], "W": ["w_describe", "w_fluency", "w_edit"], "C": ["c_features", "c_connect", "c_poetry"], "V": ["v_shades", "v_simile", "v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_irrplural"], "G": ["g_collective"], "W": ["w_sources", "w_organize"], "C": ["c_features", "c_connect", "c_purpose", "c_opinion"], "V": ["v_multi"]}, {"P": ["p_eror"], "G": ["g_formal", "g_caps"], "W": ["w_topic", "w_facts", "w_link", "w_end"], "C": ["c_features", "c_connect", "c_purpose", "c_two"], "V": ["v_dict"]}, {"P": ["p_erest"], "G": ["g_lettercomma"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_purpose", "c_opinion", "c_poetry"], "V": ["v_multi", "v_onomat"]}]}, {"topic": "", "weeks": [{"P": ["p_yly"], "G": ["g_adjadv"], "W": ["w_present", "w_sources"], "C": ["c_connect", "c_features", "c_illus", "c_charresp"], "V": ["v_compound"]}, {"P": ["p_schwa"], "G": ["g_irrpast"], "W": ["w_present", "w_seq"], "C": ["c_connect", "c_features", "c_two"], "V": ["v_affix"]}, {"P": ["p_silent"], "G": ["g_formal"], "W": ["w_temporal", "w_present"], "C": ["c_illus", "c_charresp", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_possess"], "G": ["g_simple"], "W": ["w_acrostic"], "C": ["c_connect", "c_features", "c_askq"], "V": ["v_root"]}, {"P": ["p_prefix"], "G": ["g_compound"], "W": ["w_acrostic"], "C": ["c_features", "c_askq", "c_connect"], "V": ["v_root"]}, {"P": ["p_fulless"], "G": ["g_irrplural"], "W": ["w_kinds"], "C": ["c_features", "c_askq", "c_poetry"], "V": ["v_reallife", "v_alliter"]}]}]}, "bfl": {"n": "Benchmark Advance Florida 2026", "short": "Benchmark Florida 2026", "units": [{"topic": "", "weeks": [{"P": ["p_short"], "G": ["g_simple", "g_kinds", "g_contract", "g_possess"], "W": ["w_sources", "w_facts", "w_organize"], "C": ["c_askq", "c_main", "c_features", "c_recount", "c_structure"], "V": ["v_context"]}, {"P": ["p_syll"], "G": ["g_quote", "g_caps"], "W": ["w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_features", "c_two"], "V": ["v_context"]}, {"P": ["p_longa"], "G": ["g_irrpast"], "W": ["w_topic", "w_end", "w_edit"], "C": ["c_recount", "c_structure", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_longo"], "G": ["g_irrplural", "g_plural", "g_adjadv"], "W": ["w_evidence", "w_opinion", "w_end"], "C": ["c_infer", "c_recount", "c_theme", "c_structure"], "V": ["v_context"]}, {"P": ["p_longe"], "G": ["g_contract", "g_irrplural"], "W": ["w_evidence", "w_opinion", "w_reasons", "w_organize"], "C": ["c_infer", "c_recount", "c_pov", "c_structure", "c_theme"], "V": ["v_context"]}, {"P": ["p_longi"], "G": ["g_irrplural", "g_pronoun", "g_reflexive"], "W": ["w_opinion", "w_reasons", "w_describe", "w_edit"], "C": ["c_theme", "c_pov", "c_poetry"], "V": ["v_context", "v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_longu"], "G": ["g_tenses", "g_collective"], "W": ["w_sources", "w_organize"], "C": ["c_important", "c_main", "c_connect", "c_summ", "c_structure", "c_pov"], "V": ["v_context"]}, {"P": ["p_ar"], "G": ["g_series", "g_collective", "g_linking"], "W": ["w_topic", "w_facts", "w_link", "w_end"], "C": ["c_important", "c_main", "c_connect", "c_two"], "V": ["v_context"]}, {"P": ["p_er"], "G": ["g_series", "g_pronoun", "g_reflexive", "g_consist"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_summ", "c_structure", "c_pov", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_or"], "G": ["g_pronoun", "g_adjadv"], "W": ["w_seq", "w_narr"], "C": ["c_askq", "c_recount", "c_pov", "c_theme"], "V": ["v_simile"]}, {"P": ["p_ear"], "G": ["g_interj", "g_adjadv"], "W": ["w_seq", "w_narr"], "C": ["c_askq", "c_structure", "c_pov", "c_theme"], "V": ["v_context"]}, {"P": ["p_air"], "G": ["g_pronoun", "g_irrpast"], "W": ["w_narr", "w_narrend", "w_fluency", "w_edit"], "C": ["c_pov", "c_compstory", "c_poetry"], "V": ["v_idiom", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_vce", "p_cle"], "G": ["g_possess", "g_irrpast"], "W": ["w_opinion", "w_reasons", "w_organize"], "C": ["c_infer", "c_main", "c_purpose", "c_important", "c_features", "c_connect"], "V": ["v_context"]}, {"P": ["p_oi"], "G": ["g_sva", "g_simple"], "W": ["w_topic", "w_opinion", "w_reasons", "w_end"], "C": ["c_infer", "c_main", "c_purpose", "c_features", "c_connect"], "V": ["v_context"]}, {"P": ["p_ou"], "G": ["g_possess", "g_sva", "g_tenses", "g_frag", "g_simple"], "W": ["w_fluency", "w_edit"], "C": ["c_important", "c_purpose", "c_two", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_longoo"], "G": ["g_compound", "g_plural"], "W": ["w_seq"], "C": ["c_summ", "c_recount", "c_structure", "c_theme", "c_pov"], "V": ["v_context"]}, {"P": ["p_shortoo"], "G": ["g_adjadv", "g_interj"], "W": ["w_narr", "w_narrend"], "C": ["c_recount", "c_structure", "c_pov", "c_theme"], "V": ["v_context"]}, {"P": ["p_aw"], "G": ["g_compound", "g_quote", "g_plural", "g_address"], "W": ["w_temporal", "w_describe", "w_edit"], "C": ["c_summ", "c_structure", "c_theme", "c_poetry"], "V": ["v_context", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_compound"], "G": ["g_lettercomma", "g_consist"], "W": ["w_letter"], "C": ["c_main", "c_features", "c_connect"], "V": ["v_context"]}, {"P": ["p_inflect"], "G": ["g_contract", "g_frag"], "W": ["w_letter", "w_seq", "w_narrend"], "C": ["c_main", "c_features"], "V": ["v_context"]}, {"P": ["p_related"], "G": ["g_perfect", "g_formal"], "W": ["w_describe", "w_edit"], "C": ["c_features", "c_connect", "c_poetry"], "V": ["v_context", "v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_irrplural"], "G": ["g_collective", "g_progressive"], "W": ["w_sources", "w_organize"], "C": ["c_features", "c_connect", "c_purpose", "c_opinion"], "V": ["v_context"]}, {"P": ["p_eror"], "G": ["g_prep", "g_caps"], "W": ["w_topic", "w_facts", "w_link", "w_end"], "C": ["c_features", "c_connect", "c_purpose", "c_two"], "V": ["v_dict"]}, {"P": ["p_erest"], "G": ["g_lettercomma", "g_prep"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_purpose", "c_opinion", "c_poetry"], "V": ["v_context", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_yly"], "G": ["g_adjadv"], "W": ["w_present", "w_sources"], "C": ["c_connect", "c_features", "c_structure", "c_pov"], "V": ["v_context"]}, {"P": ["p_schwa"], "G": ["g_tenses", "g_irrpast"], "W": ["w_present", "w_seq"], "C": ["c_connect", "c_features", "c_two"], "V": ["v_affix"]}, {"P": ["p_silent"], "G": ["g_formal"], "W": ["w_temporal", "w_present"], "C": ["c_structure", "c_pov", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_possess"], "G": ["g_simple"], "W": ["w_acrostic"], "C": ["c_connect", "c_features"], "V": ["v_affix"]}, {"P": ["p_prefix"], "G": ["g_compound"], "W": ["w_acrostic"], "C": ["c_features", "c_connect"], "V": ["v_affix"]}, {"P": ["p_fulless"], "G": ["g_irrplural"], "W": ["w_kinds"], "C": ["c_features", "c_connect", "c_poetry"], "V": ["v_context", "v_alliter"]}]}]}, "any": {"n": "Any curriculum (a typical grade 2 order)", "short": "Grade 2 order", "units": [{"topic": "", "weeks": [{"P": ["p_short"], "G": ["g_simple", "g_kinds", "g_contract", "g_possess"], "W": ["w_sources", "w_facts", "w_organize"], "C": ["c_askq", "c_main", "c_features", "c_recount", "c_structure"], "V": ["v_context"]}, {"P": ["p_syll"], "G": ["g_simple", "g_caps"], "W": ["w_sources", "w_facts", "w_organize"], "C": ["c_askq", "c_main", "c_features", "c_two"], "V": ["v_context"]}, {"P": ["p_longa"], "G": ["g_irrpast"], "W": ["w_topic", "w_facts", "w_end", "w_edit"], "C": ["c_recount", "c_structure", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_longo"], "G": ["g_irrplural", "g_plural", "g_adjadv"], "W": ["w_evidence", "w_opinion", "w_end"], "C": ["c_infer", "c_recount", "c_theme", "c_charresp", "c_illus"], "V": ["v_shades"]}, {"P": ["p_longe"], "G": ["g_collective", "g_irrplural"], "W": ["w_evidence", "w_opinion", "w_reasons", "w_organize"], "C": ["c_infer", "c_recount", "c_charresp", "c_illus", "c_theme"], "V": ["v_shades"]}, {"P": ["p_longi"], "G": ["g_reflexive"], "W": ["w_opinion", "w_reasons", "w_describe", "w_edit"], "C": ["c_theme", "c_compstory", "c_poetry"], "V": ["v_shades"]}]}, {"topic": "", "weeks": [{"P": ["p_longu"], "G": ["g_irrpast", "g_collective"], "W": ["w_sources", "w_organize"], "C": ["c_important", "c_main", "c_connect", "c_summ", "c_illus", "c_pov"], "V": ["v_context"]}, {"P": ["p_ar"], "G": ["g_irrpast", "g_collective", "g_linking"], "W": ["w_topic", "w_facts", "w_link", "w_end"], "C": ["c_important", "c_main", "c_connect", "c_two"], "V": ["v_context"]}, {"P": ["p_er"], "G": ["g_reflexive"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_summ", "c_illus", "c_pov", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_or"], "G": ["g_reflexive", "g_adjadv"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_askq", "c_structure", "c_pov", "c_charresp", "c_theme"], "V": ["v_rhythm"]}, {"P": ["p_ear"], "G": ["g_adjadv"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_askq", "c_structure", "c_pov", "c_charresp", "c_theme"], "V": ["v_rhythm"]}, {"P": ["p_air"], "G": ["g_reflexive", "g_irrpast"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_pov", "c_compstory", "c_poetry"], "V": ["v_rhythm", "v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_vce", "p_cle"], "G": ["g_possess", "g_irrpast"], "W": ["w_opinion", "w_reasons", "w_organize"], "C": ["c_infer", "c_main", "c_purpose", "c_important", "c_features", "c_connect"], "V": ["v_compound"]}, {"P": ["p_oi"], "G": ["g_simple", "g_caps"], "W": ["w_topic", "w_opinion", "w_reasons", "w_end"], "C": ["c_infer", "c_main", "c_purpose", "c_features", "c_connect"], "V": ["v_compound"]}, {"P": ["p_ou"], "G": ["g_possess", "g_caps", "g_simple"], "W": ["w_fluency", "w_link", "w_edit"], "C": ["c_important", "c_purpose", "c_two", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_longoo"], "G": ["g_compound"], "W": ["w_seq"], "C": ["c_summ", "c_askq", "c_illus", "c_theme", "c_pov"], "V": ["v_context"]}, {"P": ["p_shortoo"], "G": ["g_adjadv"], "W": ["w_narr", "w_narrend"], "C": ["c_askq", "c_illus", "c_pov", "c_theme"], "V": ["v_reallife"]}, {"P": ["p_aw"], "G": ["g_compound", "g_adjadv"], "W": ["w_temporal", "w_describe", "w_edit"], "C": ["c_summ", "c_illus", "c_theme", "c_poetry"], "V": ["v_reallife", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_compound"], "G": ["g_lettercomma"], "W": ["w_letter"], "C": ["c_main", "c_features", "c_connect"], "V": ["v_shades"]}, {"P": ["p_inflect"], "G": ["g_contract", "g_simple"], "W": ["w_letter", "w_seq", "w_narrend"], "C": ["c_main", "c_features"], "V": ["v_shades"]}, {"P": ["p_related"], "G": ["g_contract", "g_formal"], "W": ["w_describe", "w_fluency", "w_edit"], "C": ["c_features", "c_connect", "c_poetry"], "V": ["v_shades", "v_simile", "v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_irrplural"], "G": ["g_collective"], "W": ["w_sources", "w_organize"], "C": ["c_features", "c_connect", "c_purpose", "c_opinion"], "V": ["v_multi"]}, {"P": ["p_eror"], "G": ["g_formal", "g_caps"], "W": ["w_topic", "w_facts", "w_link", "w_end"], "C": ["c_features", "c_connect", "c_purpose", "c_two"], "V": ["v_dict"]}, {"P": ["p_erest"], "G": ["g_lettercomma"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_purpose", "c_opinion", "c_poetry"], "V": ["v_multi", "v_onomat"]}]}, {"topic": "", "weeks": [{"P": ["p_yly"], "G": ["g_adjadv"], "W": ["w_present", "w_sources"], "C": ["c_connect", "c_features", "c_illus", "c_charresp"], "V": ["v_compound"]}, {"P": ["p_schwa"], "G": ["g_irrpast"], "W": ["w_present", "w_seq"], "C": ["c_connect", "c_features", "c_two"], "V": ["v_affix"]}, {"P": ["p_silent"], "G": ["g_formal"], "W": ["w_temporal", "w_present"], "C": ["c_illus", "c_charresp", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_possess"], "G": ["g_simple"], "W": ["w_acrostic"], "C": ["c_connect", "c_features", "c_askq"], "V": ["v_root"]}, {"P": ["p_prefix"], "G": ["g_compound"], "W": ["w_acrostic"], "C": ["c_features", "c_askq", "c_connect"], "V": ["v_root"]}, {"P": ["p_fulless"], "G": ["g_irrplural"], "W": ["w_kinds"], "C": ["c_features", "c_askq", "c_poetry"], "V": ["v_reallife", "v_alliter"]}]}]}};
const COMING = [];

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
