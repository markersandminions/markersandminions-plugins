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
const GRADE = 1;
/* Daily Spiral Review content, Grade 1. All passages and questions are original. */
const STRANDS = {
  P:{n:"Spelling & Phonics", icon:"🔤", c:"#77CDD0"},
  G:{n:"Grammar", icon:"✏️", c:"#FBEA81"},
  W:{n:"Writing", icon:"📝", c:"#F297AE"},
  C:{n:"Comprehension", icon:"📖", c:"#C9B8F0"},
  V:{n:"Vocabulary", icon:"🔍", c:"#A8DDA0"}
};
const SETS = {ccss:"Common Core", best:"Florida B.E.S.T.", teks:"Texas TEKS", own:"My own standards"};
const STD = {
 "p_shorta": {
  "n": "Short a",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: c. Decode and encode regularly spelled one-syllable words."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_shorti": {
  "n": "Short i",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: c. Decode and encode regularly spelled one-syllable words."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_shorto": {
  "n": "Short o",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: c. Decode and encode regularly spelled one-syllable words."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_shorte": {
  "n": "Short e",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: c. Decode and encode regularly spelled one-syllable words."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_shortu": {
  "n": "Short u",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: c. Decode and encode regularly spelled one-syllable words."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_lblend": {
  "n": "Blends with l",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: a. Decode words using knowledge of spelling-sound correspondences for common consonant digraphs, trigraphs, and blends."
  ],
  "teks": [
   "1.2(C)(ii)",
   "Spelling words with initial and final consonant blends, digraphs, and trigraphs."
  ]
 },
 "p_rblend": {
  "n": "Blends with r",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: a. Decode words using knowledge of spelling-sound correspondences for common consonant digraphs, trigraphs, and blends."
  ],
  "teks": [
   "1.2(C)(ii)",
   "Spelling words with initial and final consonant blends, digraphs, and trigraphs."
  ]
 },
 "p_sblend": {
  "n": "Blends with s",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: a. Decode words using knowledge of spelling-sound correspondences for common consonant digraphs, trigraphs, and blends."
  ],
  "teks": [
   "1.2(C)(ii)",
   "Spelling words with initial and final consonant blends, digraphs, and trigraphs."
  ]
 },
 "p_finalblend": {
  "n": "Final blends",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: a. Decode words using knowledge of spelling-sound correspondences for common consonant digraphs, trigraphs, and blends."
  ],
  "teks": [
   "1.2(C)(ii)",
   "Spelling words with initial and final consonant blends, digraphs, and trigraphs."
  ]
 },
 "p_digraph1": {
  "n": "Digraphs th, sh, ng",
  "ccss": [
   "RF.1.3a",
   "Know the spelling-sound correspondences for common consonant digraphs."
  ],
  "best": [
   "ELA.1.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: a. Decode words using knowledge of spelling-sound correspondences for common consonant digraphs, trigraphs, and blends."
  ],
  "teks": [
   "1.2(C)(ii)",
   "Spelling words with initial and final consonant blends, digraphs, and trigraphs."
  ]
 },
 "p_digraph2": {
  "n": "Digraphs ch, tch, wh",
  "ccss": [
   "RF.1.3a",
   "Know the spelling-sound correspondences for common consonant digraphs."
  ],
  "best": [
   "ELA.1.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: a. Decode words using knowledge of spelling-sound correspondences for common consonant digraphs, trigraphs, and blends."
  ],
  "teks": [
   "1.2(C)(ii)",
   "Spelling words with initial and final consonant blends, digraphs, and trigraphs."
  ]
 },
 "p_3blend": {
  "n": "Three letter blends",
  "ccss": [
   "RF.1.3b",
   "Decode regularly spelled one-syllable words."
  ],
  "best": [
   "ELA.1.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: a. Decode words using knowledge of spelling-sound correspondences for common consonant digraphs, trigraphs, and blends."
  ],
  "teks": [
   "1.2(C)(ii)",
   "Spelling words with initial and final consonant blends, digraphs, and trigraphs."
  ]
 },
 "p_ae": {
  "n": "Long a with final e",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_oe": {
  "n": "Long o with final e",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_softcg": {
  "n": "Soft c and soft g",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3c",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: c. Decode and encode regularly spelled one-syllable words."
  ],
  "teks": [
   "1.2(C)(iii)",
   "Spelling words using sound-spelling patterns."
  ]
 },
 "p_ie": {
  "n": "Long i with final e",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_eue": {
  "n": "Long e and long u with final e",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_aiay": {
  "n": "Long a with ai and ay",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_longo": {
  "n": "Long o with o, oa, ow",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_longe": {
  "n": "Long e with ee and ea",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_longi": {
  "n": "Long i with i, y, igh",
  "ccss": [
   "RF.1.3c",
   "Know final -e and common vowel team conventions for representing long vowel sounds."
  ],
  "best": [
   "ELA.1.F.1.3f",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: f. Decode words that use final -e and vowel teams to make long-vowel sounds."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_ar": {
  "n": "r controlled ar",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3b",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: b. Decode simple words with r-controlled vowels."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_or": {
  "n": "r controlled or, ore, oar",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3b",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: b. Decode simple words with r-controlled vowels."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_ir": {
  "n": "r controlled ir, er, ur",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3b",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: b. Decode simple words with r-controlled vowels."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_ou": {
  "n": "The ou sound: ou and ow",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_oi": {
  "n": "The oi sound: oi and oy",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_oo": {
  "n": "Long and short oo",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_silent": {
  "n": "Silent letters wr, kn, gn",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately."
  ],
  "teks": [
   "1.2(C)(iii)",
   "Spelling words using sound-spelling patterns."
  ]
 },
 "p_aw": {
  "n": "The aw sound: aw, au, augh, al",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.F.1.3",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_yey": {
  "n": "Long e spelled y and ey",
  "ccss": [
   "RF.1.3e",
   "Decode two-syllable words following basic patterns by breaking the words into syllables."
  ],
  "best": [
   "ELA.1.F.1.3e",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words accurately: e. Decode two-syllable words with regular patterns by breaking the words into syllables."
  ],
  "teks": [
   "1.2(C)(i)",
   "Spelling words with closed syllables, open syllables, VCe syllables, vowel teams, and r-controlled syllables."
  ]
 },
 "p_heart": {
  "n": "Heart words",
  "ccss": [
   "RF.1.3g",
   "Recognize and read grade-appropriate irregularly spelled words."
  ],
  "best": [
   "ELA.1.F.1.4a",
   "Read grade-level texts with accuracy, automaticity, and appropriate prosody or expression: a. Recognize and read with automaticity the grade-level sight words."
  ],
  "teks": [
   "1.2(C)(iv)",
   "Spelling high-frequency words from a research-based list."
  ]
 },
 "g_nouns": {
  "n": "Common and proper nouns",
  "ccss": [
   "L.1.1b",
   "Use common, proper, and possessive nouns."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_tense": {
  "n": "Past, present and future verbs",
  "ccss": [
   "L.1.1e",
   "Use verbs to convey a sense of past, present, and future (e.g., Yesterday I walked home; Today I walk home; Tomorrow I will walk home)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(ii)",
   "Edit drafts using standard English conventions, including past and present verb tense."
  ]
 },
 "g_plural": {
  "n": "Singular and plural nouns",
  "ccss": [
   "L.1.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_agree": {
  "n": "Nouns and verbs that match",
  "ccss": [
   "L.1.1c",
   "Use singular and plural nouns with matching verbs in basic sentences (e.g., He hops; We hop)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(i)",
   "Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."
  ]
 },
 "g_determiners": {
  "n": "Articles and demonstratives",
  "ccss": [
   "L.1.1h",
   "Use determiners (e.g., articles, demonstratives)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iv)",
   "Edit drafts using standard English conventions, including adjectives, including articles."
  ]
 },
 "g_subjpred": {
  "n": "Subjects and predicates",
  "ccss": [
   "L.1.1j",
   "Produce and expand complete simple and compound declarative, interrogative, imperative, and exclamatory sentences in response to prompts."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(i)",
   "Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."
  ]
 },
 "g_contract": {
  "n": "Contractions",
  "ccss": [
   "L.1.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.2(B)(iv)",
   "Using knowledge of base words to decode common compound words and contractions."
  ]
 },
 "g_pronouns": {
  "n": "Personal and possessive pronouns",
  "ccss": [
   "L.1.1d",
   "Use personal, possessive, and indefinite pronouns (e.g., I, me, my; they, them, their, anyone, everything)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including subjective, objective, and possessive cases."
  ]
 },
 "g_indef": {
  "n": "Indefinite pronouns",
  "ccss": [
   "L.1.1d",
   "Use personal, possessive, and indefinite pronouns (e.g., I, me, my; they, them, their, anyone, everything)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including subjective, objective, and possessive cases."
  ]
 },
 "g_simple": {
  "n": "Complete simple sentences",
  "ccss": [
   "L.1.1j",
   "Produce and expand complete simple and compound declarative, interrogative, imperative, and exclamatory sentences in response to prompts."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(i)",
   "Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."
  ]
 },
 "g_adj": {
  "n": "Adjectives",
  "ccss": [
   "L.1.1f",
   "Use frequently occurring adjectives."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iv)",
   "Edit drafts using standard English conventions, including adjectives, including articles."
  ]
 },
 "g_commas": {
  "n": "Commas in dates and lists",
  "ccss": [
   "L.1.2c",
   "Use commas in dates and to separate single words in a series."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_series": {
  "n": "Commas in a list",
  "ccss": [
   "L.1.2c",
   "Use commas in dates and to separate single words in a series."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_ies": {
  "n": "Plurals that change y to ies",
  "ccss": [
   "L.1.2d",
   "Use conventional spelling for words with common spelling patterns and for frequently occurring irregular words."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_kinds": {
  "n": "Kinds of sentences",
  "ccss": [
   "L.1.1j",
   "Produce and expand complete simple and compound declarative, interrogative, imperative, and exclamatory sentences in response to prompts."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(ix)",
   "Edit drafts using standard English conventions, including punctuation marks at the end of declarative, exclamatory, and interrogative sentences."
  ]
 },
 "g_prep": {
  "n": "Prepositions",
  "ccss": [
   "L.1.1i",
   "Use frequently occurring prepositions (e.g., during, beyond, toward)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(vi)",
   "Edit drafts using standard English conventions, including prepositions."
  ]
 },
 "g_irrpast": {
  "n": "Irregular past tense verbs",
  "ccss": [
   "L.1.1e",
   "Use verbs to convey a sense of past, present, and future (e.g., Yesterday I walked home; Today I walk home; Tomorrow I will walk home)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(ii)",
   "Edit drafts using standard English conventions, including past and present verb tense."
  ]
 },
 "g_interj": {
  "n": "Interjections",
  "ccss": [
   "L.1.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_conj": {
  "n": "Conjunctions",
  "ccss": [
   "L.1.1g",
   "Use frequently occurring conjunctions (e.g., and, but, or, so, because)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_compound": {
  "n": "Compound sentences",
  "ccss": [
   "L.1.1j",
   "Produce and expand complete simple and compound declarative, interrogative, imperative, and exclamatory sentences in response to prompts."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(i)",
   "Edit drafts using standard English conventions, including complete sentences with subject-verb agreement."
  ]
 },
 "g_caps": {
  "n": "Capitalize proper nouns",
  "ccss": [
   "L.1.2a",
   "Capitalize dates and names of people."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_possess": {
  "n": "Possessive nouns",
  "ccss": [
   "L.1.1b",
   "Use common, proper, and possessive nouns."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_plposs": {
  "n": "Plural possessive nouns",
  "ccss": [
   "L.1.1b",
   "Use common, proper, and possessive nouns."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_being": {
  "n": "Verbs of being",
  "ccss": [
   "L.1.1e",
   "Use verbs to convey a sense of past, present, and future (e.g., Yesterday I walked home; Today I walk home; Tomorrow I will walk home)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(ii)",
   "Edit drafts using standard English conventions, including past and present verb tense."
  ]
 },
 "g_irrplural": {
  "n": "Irregular plural nouns",
  "ccss": [
   "L.1.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(iii)",
   "Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."
  ]
 },
 "g_irrverb": {
  "n": "Irregular verbs",
  "ccss": [
   "L.1.1e",
   "Use verbs to convey a sense of past, present, and future (e.g., Yesterday I walked home; Today I walk home; Tomorrow I will walk home)."
  ],
  "best": [
   "ELA.1.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "1.11(D)(ii)",
   "Edit drafts using standard English conventions, including past and present verb tense."
  ]
 },
 "w_response": {
  "n": "Respond to a text",
  "ccss": [
   "W.1.8",
   "With guidance and support from adults, recall information from experiences or gather information from provided sources to answer a question."
  ],
  "best": [
   "ELA.1.C.4.1",
   "Participate in research to gather information to answer a question about a single topic."
  ],
  "teks": [
   "1.7(B)",
   "Write brief comments on literary or informational texts."
  ]
 },
 "w_narr": {
  "n": "Write a narrative",
  "ccss": [
   "W.1.3",
   "Write narratives in which they recount two or more appropriately sequenced events, include some details regarding what happened, use temporal words to signal event order, and provide some sense of closure."
  ],
  "best": [
   "ELA.1.C.1.2",
   "Write narratives that retell two or more appropriately sequenced events, including relevant details and a sense of closure."
  ],
  "teks": [
   "1.12(A)",
   "Dictate or compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_opinion": {
  "n": "Write an opinion",
  "ccss": [
   "W.1.1",
   "Write opinion pieces in which they introduce the topic or name the book they are writing about, state an opinion, supply a reason for the opinion, and provide some sense of closure."
  ],
  "best": [
   "ELA.1.C.1.3",
   "Write opinions about a topic or text with at least one supporting reason from a source and a sense of closure."
  ],
  "teks": [
   "1.7(B)",
   "Write brief comments on literary or informational texts."
  ]
 },
 "w_reasons": {
  "n": "Reasons for an opinion",
  "ccss": [
   "W.1.1",
   "Write opinion pieces in which they introduce the topic or name the book they are writing about, state an opinion, supply a reason for the opinion, and provide some sense of closure."
  ],
  "best": [
   "ELA.1.C.1.3",
   "Write opinions about a topic or text with at least one supporting reason from a source and a sense of closure."
  ],
  "teks": [
   "1.7(C)",
   "Use text evidence to support an appropriate response."
  ]
 },
 "w_inform": {
  "n": "Write to inform",
  "ccss": [
   "W.1.2",
   "Write informative/explanatory texts in which they name a topic, supply some facts about the topic, and provide some sense of closure."
  ],
  "best": [
   "ELA.1.C.1.4",
   "Write expository texts about a topic, using a source, providing facts and a sense of closure."
  ],
  "teks": [
   "1.12(B)",
   "Dictate or compose informational texts, including procedural texts."
  ]
 },
 "w_facts": {
  "n": "Key ideas and details",
  "ccss": [
   "W.1.2",
   "Write informative/explanatory texts in which they name a topic, supply some facts about the topic, and provide some sense of closure."
  ],
  "best": [
   "ELA.1.C.1.4",
   "Write expository texts about a topic, using a source, providing facts and a sense of closure."
  ],
  "teks": [
   "1.11(B)(ii)",
   "Develop drafts in oral, pictorial, or written form by developing an idea with specific and relevant details."
  ]
 },
 "w_howto": {
  "n": "How to writing",
  "ccss": [
   "W.1.7",
   "Participate in shared research and writing projects (e.g., explore a number of \"how-to\" books on a given topic and use them to write a sequence of instructions)."
  ],
  "best": [
   "ELA.1.C.1.4",
   "Write expository texts about a topic, using a source, providing facts and a sense of closure."
  ],
  "teks": [
   "1.12(B)",
   "Dictate or compose informational texts, including procedural texts."
  ]
 },
 "w_research": {
  "n": "Ask questions and gather facts",
  "ccss": [
   "W.1.8",
   "With guidance and support from adults, recall information from experiences or gather information from provided sources to answer a question."
  ],
  "best": [
   "ELA.1.C.4.1",
   "Participate in research to gather information to answer a question about a single topic."
  ],
  "teks": [
   "1.13(C)",
   "Identify and gather relevant sources and information to answer the questions with adult assistance."
  ]
 },
 "w_organize": {
  "n": "Plan and organize",
  "ccss": [
   "W.1.5",
   "With guidance and support from adults, focus on a topic, respond to questions and suggestions from peers, and add details to strengthen writing as needed."
  ],
  "best": [
   "ELA.1.C.1.5",
   "With guidance and support from adults, improve writing, as needed, by planning, revising, and editing."
  ],
  "teks": [
   "1.11(B)(i)",
   "Develop drafts in oral, pictorial, or written form by organizing with structure."
  ]
 },
 "w_revise": {
  "n": "Revise and add details",
  "ccss": [
   "W.1.5",
   "With guidance and support from adults, focus on a topic, respond to questions and suggestions from peers, and add details to strengthen writing as needed."
  ],
  "best": [
   "ELA.1.C.1.5",
   "With guidance and support from adults, improve writing, as needed, by planning, revising, and editing."
  ],
  "teks": [
   "1.11(C)",
   "Revise drafts by adding details in pictures or words."
  ]
 },
 "w_edit": {
  "n": "Edit",
  "ccss": [
   "L.1.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.1.C.1.5",
   "With guidance and support from adults, improve writing, as needed, by planning, revising, and editing."
  ],
  "teks": [
   "1.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "w_visual": {
  "n": "Add a picture or visual",
  "ccss": [
   "SL.1.5",
   "Add drawings or other visual displays to descriptions when appropriate to clarify ideas, thoughts, and feelings."
  ],
  "best": [
   "ELA.1.C.5.1",
   "Use a multimedia element to enhance oral or written tasks."
  ],
  "teks": [
   "1.13(E)",
   "Use an appropriate mode of delivery, whether written, oral, or multimodal, to present results."
  ]
 },
 "w_sensepoem": {
  "n": "Sensory poems",
  "ccss": [
   "RL.1.4",
   "Identify words and phrases in stories or poems that suggest feelings or appeal to the senses."
  ],
  "best": [
   "ELA.1.R.3.1",
   "Identify and explain descriptive words and phrases in text(s)."
  ],
  "teks": [
   "1.12(A)",
   "Dictate or compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_narrpoem": {
  "n": "Narrative poems",
  "ccss": [
   "W.1.3",
   "Write narratives in which they recount two or more appropriately sequenced events, include some details regarding what happened, use temporal words to signal event order, and provide some sense of closure."
  ],
  "best": [
   "ELA.1.C.1.2",
   "Write narratives that retell two or more appropriately sequenced events, including relevant details and a sense of closure."
  ],
  "teks": [
   "1.12(A)",
   "Dictate or compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_acrostic": {
  "n": "Acrostic poems",
  "ccss": [
   "RL.1.4",
   "Identify words and phrases in stories or poems that suggest feelings or appeal to the senses."
  ],
  "best": [
   "ELA.1.R.1.4",
   "Identify stanzas and line breaks in poems."
  ],
  "teks": [
   "1.12(A)",
   "Dictate or compose literary texts, including personal narratives and poetry."
  ]
 },
 "w_kinds": {
  "n": "Kinds of writing",
  "ccss": [
   "RL.1.5",
   "Explain major differences between books that tell stories and books that give information, drawing on a wide reading of a range of text types."
  ],
  "best": [
   "ELA.1.C.1.5",
   "With guidance and support from adults, improve writing, as needed, by planning, revising, and editing."
  ],
  "teks": [
   "1.10(A)",
   "Discuss the author's purpose for writing text."
  ]
 },
 "c_askq": {
  "n": "Ask and answer questions",
  "ccss": [
   "RI.1.1",
   "Ask and answer questions about key details in a text."
  ],
  "best": [
   "ELA.1.R.2.2",
   "Identify the topic of and relevant details in a text."
  ],
  "teks": [
   "1.6(B)",
   "Generate questions about text before, during, and after reading to deepen understanding and gain information with adult assistance."
  ]
 },
 "c_main": {
  "n": "Main topic and key details",
  "ccss": [
   "RI.1.2",
   "Identify the main topic and retell key details of a text."
  ],
  "best": [
   "ELA.1.R.2.2",
   "Identify the topic of and relevant details in a text."
  ],
  "teks": [
   "1.9(D)(i)",
   "Recognize characteristics and structures of informational text, including the central idea and supporting evidence with adult assistance."
  ]
 },
 "c_connect": {
  "n": "Connections between events and ideas",
  "ccss": [
   "RI.1.3",
   "Describe the connection between two individuals, events, ideas, or pieces of information in a text."
  ],
  "best": [
   "ELA.1.R.3.2b",
   "Retell a text in oral or written form to enhance comprehension: b. Use topic and important details for an informational text."
  ],
  "teks": [
   "1.9(D)(iii)",
   "Recognize characteristics and structures of informational text, including organizational patterns such as chronological order and description with adult assistance."
  ]
 },
 "c_two": {
  "n": "Compare two texts",
  "ccss": [
   "RI.1.9",
   "Identify basic similarities in and differences between two texts on the same topic (e.g., in illustrations, descriptions, or procedures)."
  ],
  "best": [
   "ELA.1.R.3.3",
   "Compare and contrast two texts on the same topic."
  ],
  "teks": [
   "1.6(E)",
   "Make connections to personal experiences, ideas in other texts, and society with adult assistance."
  ]
 },
 "c_retell": {
  "n": "Retell a story",
  "ccss": [
   "RL.1.2",
   "Retell stories, including key details, and demonstrate understanding of their central message or lesson."
  ],
  "best": [
   "ELA.1.R.3.2a",
   "Retell a text in oral or written form to enhance comprehension: a. Use main story elements at the beginning, middle, and end for a literary text."
  ],
  "teks": [
   "1.7(D)",
   "Retell texts in ways that maintain meaning."
  ]
 },
 "c_elements": {
  "n": "Characters, setting and events",
  "ccss": [
   "RL.1.3",
   "Describe characters, settings, and major events in a story, using key details."
  ],
  "best": [
   "ELA.1.R.1.1",
   "Identify and describe the main story elements in a story."
  ],
  "teks": [
   "1.8(C)",
   "Describe plot elements, including the main events, the problem, and the resolution, for texts read aloud and independently."
  ]
 },
 "c_compchar": {
  "n": "Compare characters",
  "ccss": [
   "RL.1.9",
   "Compare and contrast the adventures and experiences of characters in stories."
  ],
  "best": [
   "ELA.1.R.3.3",
   "Compare and contrast two texts on the same topic."
  ],
  "teks": [
   "1.6(E)",
   "Make connections to personal experiences, ideas in other texts, and society with adult assistance."
  ]
 },
 "c_illus": {
  "n": "Illustrations in a story",
  "ccss": [
   "RL.1.7",
   "Use illustrations and details in a story to describe its characters, setting, or events."
  ],
  "best": [
   "ELA.1.R.2.1",
   "Use text features including titles, headings, captions, graphs, maps, glossaries, and/or illustrations to demonstrate understanding of texts."
  ],
  "teks": [
   "1.10(C)",
   "Discuss with adult assistance the author's use of print and graphic features to achieve specific purposes."
  ]
 },
 "c_keyideas": {
  "n": "Pictures and details show key ideas",
  "ccss": [
   "RI.1.7",
   "Use the illustrations and details in a text to describe its key ideas."
  ],
  "best": [
   "ELA.1.R.2.1",
   "Use text features including titles, headings, captions, graphs, maps, glossaries, and/or illustrations to demonstrate understanding of texts."
  ],
  "teks": [
   "1.9(D)(ii)",
   "Recognize characteristics and structures of informational text, including features and simple graphics to locate or gain information."
  ]
 },
 "c_pictext": {
  "n": "Pictures and words",
  "ccss": [
   "RI.1.6",
   "Distinguish between information provided by pictures or other illustrations and information provided by the words in a text."
  ],
  "best": [
   "ELA.1.R.2.3",
   "Explain similarities and differences between information provided in visuals and words in an informational text."
  ],
  "teks": [
   "1.10(C)",
   "Discuss with adult assistance the author's use of print and graphic features to achieve specific purposes."
  ]
 },
 "c_features": {
  "n": "Text features",
  "ccss": [
   "RI.1.5",
   "Know and use various text features (e.g., headings, tables of contents, glossaries, electronic menus, icons) to locate key facts or information in a text."
  ],
  "best": [
   "ELA.1.R.2.1",
   "Use text features including titles, headings, captions, graphs, maps, glossaries, and/or illustrations to demonstrate understanding of texts."
  ],
  "teks": [
   "1.9(D)(ii)",
   "Recognize characteristics and structures of informational text, including features and simple graphics to locate or gain information."
  ]
 },
 "c_reasons": {
  "n": "Author's opinion and reasons",
  "ccss": [
   "RI.1.8",
   "Identify the reasons an author gives to support points in a text."
  ],
  "best": [
   "ELA.1.R.2.4",
   "Identify an author's opinion(s) about the topic."
  ],
  "teks": [
   "1.9(E)",
   "Recognize characteristics of persuasive text with adult assistance and state what the author is trying to persuade the reader to think or do."
  ]
 },
 "c_narrator": {
  "n": "Who is telling the story",
  "ccss": [
   "RL.1.6",
   "Identify who is telling the story at various points in a text."
  ],
  "best": [
   "ELA.1.R.1.3",
   "Explain who is telling the story using context clues."
  ],
  "teks": [
   "1.10(E)",
   "Listen to and experience first- and third-person texts."
  ]
 },
 "c_message": {
  "n": "Central message and moral",
  "ccss": [
   "RL.1.2",
   "Retell stories, including key details, and demonstrate understanding of their central message or lesson."
  ],
  "best": [
   "ELA.1.R.1.2",
   "Identify and explain the moral of a story."
  ],
  "teks": [
   "1.8(A)",
   "Discuss topics and determine theme using text evidence with adult assistance."
  ]
 },
 "c_genre": {
  "n": "Stories and informational texts",
  "ccss": [
   "RL.1.5",
   "Explain major differences between books that tell stories and books that give information, drawing on a wide reading of a range of text types."
  ],
  "best": [
   "ELA.1.R.3.3",
   "Compare and contrast two texts on the same topic."
  ],
  "teks": [
   "1.10(A)",
   "Discuss the author's purpose for writing text."
  ]
 },
 "c_infer": {
  "n": "Draw inferences",
  "ccss": [
   "RL.1.1",
   "Ask and answer questions about key details in a text."
  ],
  "best": [
   "ELA.1.R.2.2",
   "Identify the topic of and relevant details in a text."
  ],
  "teks": [
   "1.6(F)",
   "Make inferences and use evidence to support understanding with adult assistance."
  ]
 },
 "c_important": {
  "n": "Important details",
  "ccss": [
   "RI.1.2",
   "Identify the main topic and retell key details of a text."
  ],
  "best": [
   "ELA.1.R.2.2",
   "Identify the topic of and relevant details in a text."
  ],
  "teks": [
   "1.6(G)",
   "Evaluate details to determine what is most important with adult assistance."
  ]
 },
 "c_summ": {
  "n": "Summarize",
  "ccss": [
   "RI.1.2",
   "Identify the main topic and retell key details of a text."
  ],
  "best": [
   "ELA.1.R.3.2b",
   "Retell a text in oral or written form to enhance comprehension: b. Use topic and important details for an informational text."
  ],
  "teks": [
   "1.6(H)",
   "Synthesize information to create new understanding with adult assistance."
  ]
 },
 "v_reallife": {
  "n": "Words in real life",
  "ccss": [
   "L.1.5c",
   "Identify real-life connections between words and their use (e.g., note places at home that are cozy)."
  ],
  "best": [
   "ELA.1.V.1.3",
   "Identify and use picture clues, context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "1.7(F)",
   "Respond using newly acquired vocabulary as appropriate."
  ]
 },
 "v_category": {
  "n": "Word categories",
  "ccss": [
   "L.1.5b",
   "Define words by category and by one or more key attributes (e.g., a duck is a bird that swims; a tiger is a large cat with stripes)."
  ],
  "best": [
   "ELA.1.V.1.3",
   "Identify and use picture clues, context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "1.3(D)",
   "Identify and use words that name actions, directions, positions, sequences, categories, and locations."
  ]
 },
 "v_shades": {
  "n": "Shades of meaning",
  "ccss": [
   "L.1.5d",
   "Distinguish shades of meaning among verbs differing in manner (e.g., look, peek, glance, stare, glare, scowl) and adjectives differing in intensity (e.g., large, gigantic) by defining or choosing them or by acting out the meanings."
  ],
  "best": [
   "ELA.1.V.1.3",
   "Identify and use picture clues, context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "1.7(F)",
   "Respond using newly acquired vocabulary as appropriate."
  ]
 },
 "v_context": {
  "n": "Context and picture clues",
  "ccss": [
   "L.1.4a",
   "Use sentence-level context as a clue to the meaning of a word or phrase."
  ],
  "best": [
   "ELA.1.V.1.3",
   "Identify and use picture clues, context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "1.3(B)",
   "Use illustrations and texts the student is able to read or hear to learn or clarify word meanings."
  ]
 },
 "v_inflect": {
  "n": "Base words and endings",
  "ccss": [
   "L.1.4c",
   "Identify frequently occurring root words (e.g., look) and their inflectional forms (e.g., looks, looked, looking)."
  ],
  "best": [
   "ELA.1.V.1.2",
   "Identify and use frequently occurring base words and their common inflections in grade-level content."
  ],
  "teks": [
   "1.3(C)",
   "Identify the meaning of words with the affixes -s, -ed, and -ing."
  ]
 },
 "v_affix": {
  "n": "Prefixes and suffixes",
  "ccss": [
   "L.1.4b",
   "Use frequently occurring affixes as a clue to the meaning of a word."
  ],
  "best": [
   "ELA.1.V.1.2",
   "Identify and use frequently occurring base words and their common inflections in grade-level content."
  ],
  "teks": [
   "1.3(C)",
   "Identify the meaning of words with the affixes -s, -ed, and -ing."
  ]
 },
 "v_multi": {
  "n": "Multiple meaning words",
  "ccss": [
   "L.1.4",
   "Determine or clarify the meaning of unknown and multiple-meaning words and phrases based on grade 1 reading and content, choosing flexibly from an array of strategies."
  ],
  "best": [
   "ELA.1.V.1.3",
   "Identify and use picture clues, context clues, word relationships, reference materials, and/or background knowledge to determine the meaning of unknown words."
  ],
  "teks": [
   "1.3(B)",
   "Use illustrations and texts the student is able to read or hear to learn or clarify word meanings."
  ]
 },
 "v_senses": {
  "n": "Sensory and descriptive words",
  "ccss": [
   "RL.1.4",
   "Identify words and phrases in stories or poems that suggest feelings or appeal to the senses."
  ],
  "best": [
   "ELA.1.R.3.1",
   "Identify and explain descriptive words and phrases in text(s)."
  ],
  "teks": [
   "1.10(D)",
   "Discuss how the author uses words that help the reader visualize."
  ]
 }
};
/* skills are what programs put in order; std is the standard key shown on the slide */
const SKILLS = {
 "p_shorta": {
  "s": "P",
  "n": "Short a",
  "std": "p_shorta"
 },
 "p_shorti": {
  "s": "P",
  "n": "Short i",
  "std": "p_shorti"
 },
 "p_shorto": {
  "s": "P",
  "n": "Short o",
  "std": "p_shorto"
 },
 "p_shorte": {
  "s": "P",
  "n": "Short e",
  "std": "p_shorte"
 },
 "p_shortu": {
  "s": "P",
  "n": "Short u",
  "std": "p_shortu"
 },
 "p_lblend": {
  "s": "P",
  "n": "Blends with l",
  "std": "p_lblend"
 },
 "p_rblend": {
  "s": "P",
  "n": "Blends with r",
  "std": "p_rblend"
 },
 "p_sblend": {
  "s": "P",
  "n": "Blends with s",
  "std": "p_sblend"
 },
 "p_finalblend": {
  "s": "P",
  "n": "Final blends",
  "std": "p_finalblend"
 },
 "p_digraph1": {
  "s": "P",
  "n": "Digraphs th, sh, ng",
  "std": "p_digraph1"
 },
 "p_digraph2": {
  "s": "P",
  "n": "Digraphs ch, tch, wh",
  "std": "p_digraph2"
 },
 "p_3blend": {
  "s": "P",
  "n": "Three letter blends",
  "std": "p_3blend"
 },
 "p_ae": {
  "s": "P",
  "n": "Long a with final e",
  "std": "p_ae"
 },
 "p_oe": {
  "s": "P",
  "n": "Long o with final e",
  "std": "p_oe"
 },
 "p_softcg": {
  "s": "P",
  "n": "Soft c and soft g",
  "std": "p_softcg"
 },
 "p_ie": {
  "s": "P",
  "n": "Long i with final e",
  "std": "p_ie"
 },
 "p_eue": {
  "s": "P",
  "n": "Long e and long u with final e",
  "std": "p_eue"
 },
 "p_aiay": {
  "s": "P",
  "n": "Long a with ai and ay",
  "std": "p_aiay"
 },
 "p_longo": {
  "s": "P",
  "n": "Long o with o, oa, ow",
  "std": "p_longo"
 },
 "p_longe": {
  "s": "P",
  "n": "Long e with ee and ea",
  "std": "p_longe"
 },
 "p_longi": {
  "s": "P",
  "n": "Long i with i, y, igh",
  "std": "p_longi"
 },
 "p_ar": {
  "s": "P",
  "n": "r controlled ar",
  "std": "p_ar"
 },
 "p_or": {
  "s": "P",
  "n": "r controlled or, ore, oar",
  "std": "p_or"
 },
 "p_ir": {
  "s": "P",
  "n": "r controlled ir, er, ur",
  "std": "p_ir"
 },
 "p_ou": {
  "s": "P",
  "n": "The ou sound: ou and ow",
  "std": "p_ou"
 },
 "p_oi": {
  "s": "P",
  "n": "The oi sound: oi and oy",
  "std": "p_oi"
 },
 "p_oo": {
  "s": "P",
  "n": "Long and short oo",
  "std": "p_oo"
 },
 "p_silent": {
  "s": "P",
  "n": "Silent letters wr, kn, gn",
  "std": "p_silent"
 },
 "p_aw": {
  "s": "P",
  "n": "The aw sound: aw, au, augh, al",
  "std": "p_aw"
 },
 "p_yey": {
  "s": "P",
  "n": "Long e spelled y and ey",
  "std": "p_yey"
 },
 "p_heart": {
  "s": "P",
  "n": "Heart words",
  "std": "p_heart"
 },
 "g_nouns": {
  "s": "G",
  "n": "Common and proper nouns",
  "std": "g_nouns"
 },
 "g_tense": {
  "s": "G",
  "n": "Past, present and future verbs",
  "std": "g_tense"
 },
 "g_plural": {
  "s": "G",
  "n": "Singular and plural nouns",
  "std": "g_plural"
 },
 "g_agree": {
  "s": "G",
  "n": "Nouns and verbs that match",
  "std": "g_agree"
 },
 "g_determiners": {
  "s": "G",
  "n": "Articles and demonstratives",
  "std": "g_determiners"
 },
 "g_subjpred": {
  "s": "G",
  "n": "Subjects and predicates",
  "std": "g_subjpred"
 },
 "g_contract": {
  "s": "G",
  "n": "Contractions",
  "std": "g_contract"
 },
 "g_pronouns": {
  "s": "G",
  "n": "Personal and possessive pronouns",
  "std": "g_pronouns"
 },
 "g_indef": {
  "s": "G",
  "n": "Indefinite pronouns",
  "std": "g_indef"
 },
 "g_simple": {
  "s": "G",
  "n": "Complete simple sentences",
  "std": "g_simple"
 },
 "g_adj": {
  "s": "G",
  "n": "Adjectives",
  "std": "g_adj"
 },
 "g_commas": {
  "s": "G",
  "n": "Commas in dates and lists",
  "std": "g_commas"
 },
 "g_series": {
  "s": "G",
  "n": "Commas in a list",
  "std": "g_series"
 },
 "g_ies": {
  "s": "G",
  "n": "Plurals that change y to ies",
  "std": "g_ies"
 },
 "g_kinds": {
  "s": "G",
  "n": "Kinds of sentences",
  "std": "g_kinds"
 },
 "g_prep": {
  "s": "G",
  "n": "Prepositions",
  "std": "g_prep"
 },
 "g_irrpast": {
  "s": "G",
  "n": "Irregular past tense verbs",
  "std": "g_irrpast"
 },
 "g_interj": {
  "s": "G",
  "n": "Interjections",
  "std": "g_interj"
 },
 "g_conj": {
  "s": "G",
  "n": "Conjunctions",
  "std": "g_conj"
 },
 "g_compound": {
  "s": "G",
  "n": "Compound sentences",
  "std": "g_compound"
 },
 "g_caps": {
  "s": "G",
  "n": "Capitalize proper nouns",
  "std": "g_caps"
 },
 "g_possess": {
  "s": "G",
  "n": "Possessive nouns",
  "std": "g_possess"
 },
 "g_plposs": {
  "s": "G",
  "n": "Plural possessive nouns",
  "std": "g_plposs"
 },
 "g_being": {
  "s": "G",
  "n": "Verbs of being",
  "std": "g_being"
 },
 "g_irrplural": {
  "s": "G",
  "n": "Irregular plural nouns",
  "std": "g_irrplural"
 },
 "g_irrverb": {
  "s": "G",
  "n": "Irregular verbs",
  "std": "g_irrverb"
 },
 "w_response": {
  "s": "W",
  "n": "Respond to a text",
  "std": "w_response"
 },
 "w_narr": {
  "s": "W",
  "n": "Write a narrative",
  "std": "w_narr"
 },
 "w_opinion": {
  "s": "W",
  "n": "Write an opinion",
  "std": "w_opinion"
 },
 "w_reasons": {
  "s": "W",
  "n": "Reasons for an opinion",
  "std": "w_reasons"
 },
 "w_inform": {
  "s": "W",
  "n": "Write to inform",
  "std": "w_inform"
 },
 "w_facts": {
  "s": "W",
  "n": "Key ideas and details",
  "std": "w_facts"
 },
 "w_howto": {
  "s": "W",
  "n": "How to writing",
  "std": "w_howto"
 },
 "w_research": {
  "s": "W",
  "n": "Ask questions and gather facts",
  "std": "w_research"
 },
 "w_organize": {
  "s": "W",
  "n": "Plan and organize",
  "std": "w_organize"
 },
 "w_revise": {
  "s": "W",
  "n": "Revise and add details",
  "std": "w_revise"
 },
 "w_edit": {
  "s": "W",
  "n": "Edit",
  "std": "w_edit"
 },
 "w_visual": {
  "s": "W",
  "n": "Add a picture or visual",
  "std": "w_visual"
 },
 "w_sensepoem": {
  "s": "W",
  "n": "Sensory poems",
  "std": "w_sensepoem"
 },
 "w_narrpoem": {
  "s": "W",
  "n": "Narrative poems",
  "std": "w_narrpoem"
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
 "c_connect": {
  "s": "C",
  "n": "Connections between events and ideas",
  "std": "c_connect"
 },
 "c_two": {
  "s": "C",
  "n": "Compare two texts",
  "std": "c_two"
 },
 "c_retell": {
  "s": "C",
  "n": "Retell a story",
  "std": "c_retell"
 },
 "c_elements": {
  "s": "C",
  "n": "Characters, setting and events",
  "std": "c_elements"
 },
 "c_compchar": {
  "s": "C",
  "n": "Compare characters",
  "std": "c_compchar"
 },
 "c_illus": {
  "s": "C",
  "n": "Illustrations in a story",
  "std": "c_illus"
 },
 "c_keyideas": {
  "s": "C",
  "n": "Pictures and details show key ideas",
  "std": "c_keyideas"
 },
 "c_pictext": {
  "s": "C",
  "n": "Pictures and words",
  "std": "c_pictext"
 },
 "c_features": {
  "s": "C",
  "n": "Text features",
  "std": "c_features"
 },
 "c_reasons": {
  "s": "C",
  "n": "Author's opinion and reasons",
  "std": "c_reasons"
 },
 "c_narrator": {
  "s": "C",
  "n": "Who is telling the story",
  "std": "c_narrator"
 },
 "c_message": {
  "s": "C",
  "n": "Central message and moral",
  "std": "c_message"
 },
 "c_genre": {
  "s": "C",
  "n": "Stories and informational texts",
  "std": "c_genre"
 },
 "c_infer": {
  "s": "C",
  "n": "Draw inferences",
  "std": "c_infer"
 },
 "c_important": {
  "s": "C",
  "n": "Important details",
  "std": "c_important"
 },
 "c_summ": {
  "s": "C",
  "n": "Summarize",
  "std": "c_summ"
 },
 "v_reallife": {
  "s": "V",
  "n": "Words in real life",
  "std": "v_reallife"
 },
 "v_category": {
  "s": "V",
  "n": "Word categories",
  "std": "v_category"
 },
 "v_shades": {
  "s": "V",
  "n": "Shades of meaning",
  "std": "v_shades"
 },
 "v_context": {
  "s": "V",
  "n": "Context and picture clues",
  "std": "v_context"
 },
 "v_inflect": {
  "s": "V",
  "n": "Base words and endings",
  "std": "v_inflect"
 },
 "v_affix": {
  "s": "V",
  "n": "Prefixes and suffixes",
  "std": "v_affix"
 },
 "v_multi": {
  "s": "V",
  "n": "Multiple meaning words",
  "std": "v_multi"
 },
 "v_senses": {
  "s": "V",
  "n": "Sensory and descriptive words",
  "std": "v_senses"
 }
};
const BANK = [];
BANK.push(...[{"k": "p_shorta", "p": "Which word has short a, as in cat?", "c": ["ran", "rip", "run", "red"], "a": 0, "w": "Ran has short a, just like cat."}, {"k": "p_shorta", "p": "Which spelling finishes the sentence?", "x": "Sam ______ to the bus.", "c": ["ran", "rann", "rin", "rnan"], "a": 0, "w": "Ran is spelled with one letter for each sound: r, a, n."}, {"k": "p_shorta", "p": "How many sounds do you hear in hat?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Hat has three sounds: /h/ /a/ /t/."}, {"k": "p_shorta", "p": "Change the i in hit to a. What word is it?", "c": ["hat", "hot", "hut", "ham"], "a": 0, "w": "Put a where the i was, and hit becomes hat."}, {"k": "p_shorta", "p": "Tap the word with short a.", "t": "tap", "c": ["Mom", "had", "ten", "red", "pens."], "a": 1, "w": "Had has short a, as in apple."}, {"k": "p_shorta", "p": "Which word rhymes with bat?", "c": ["pat", "pet", "pit", "pot"], "a": 0, "w": "Bat and pat both end with /at/."}, {"k": "p_shorta", "p": "Which word has the sounds /m/ /a/ /d/?", "c": ["mad", "mud", "made", "mid"], "a": 0, "w": "M, a, d spells mad. Each sound gets one letter."}, {"k": "p_shorta", "p": "Which word does NOT have short a?", "c": ["pin", "can", "fan", "bat"], "a": 0, "w": "Pin has short i. Can, fan and bat have short a."}, {"k": "p_shorta", "p": "What is the middle sound in can?", "c": ["/a/ as in apple", "/e/ as in egg", "/i/ as in itch", "/u/ as in up"], "a": 0, "w": "Can has /k/ /a/ /n/. The middle sound is /a/."}, {"k": "p_shorta", "p": "Which word ends with /d/, like had?", "c": ["mad", "man", "map", "mat"], "a": 0, "w": "Had and mad both end with the letter d."}, {"k": "p_shorti", "p": "Which word has short i, as in pig?", "c": ["win", "wet", "wag", "web"], "a": 0, "w": "Win has short i, just like pig."}, {"k": "p_shorti", "p": "Which spelling finishes the sentence?", "x": "Put the trash in the ______.", "c": ["bin", "ben", "bine", "bn"], "a": 0, "w": "Bin has short i. The i is closed in by n."}, {"k": "p_shorti", "p": "How many sounds do you hear in pin?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Pin has three sounds: /p/ /i/ /n/."}, {"k": "p_shorti", "p": "Change the a in hat to i. What word is it?", "c": ["hit", "hot", "hut", "hen"], "a": 0, "w": "Put i where the a was, and hat becomes hit."}, {"k": "p_shorti", "p": "Which word rhymes with lip?", "c": ["hip", "lap", "hop", "lid"], "a": 0, "w": "Lip and hip both end with /ip/."}, {"k": "p_shorti", "p": "Tap the word with short i.", "t": "tap", "c": ["The", "pin", "fell", "on", "the", "rug."], "a": 1, "w": "Pin has short i, as in it."}, {"k": "p_shorti", "p": "Which word does NOT have short i?", "c": ["rat", "rip", "bit", "hip"], "a": 0, "w": "Rat has short a. Rip, bit and hip have short i."}, {"k": "p_shorti", "p": "Which letters spell the word bit?", "c": ["b, i, t", "b, e, t", "b, a, t", "b, u, t"], "a": 0, "w": "Bit has the sounds /b/ /i/ /t/, so we write b, i, t."}, {"k": "p_shorti", "p": "Which word has the sounds /h/ /i/ /t/?", "c": ["hit", "hat", "hut", "hot"], "a": 0, "w": "H, i, t spells hit."}, {"k": "p_shorti", "p": "What vowel sound is in win?", "c": ["short i, as in it", "short e, as in egg", "long i, as in kite", "short a, as in apple"], "a": 0, "w": "Win has one vowel closed in by n, so the i is short."}, {"k": "p_shorto", "p": "Which word has short o, as in pot?", "c": ["mop", "map", "mud", "men"], "a": 0, "w": "Mop has short o, just like pot."}, {"k": "p_shorto", "p": "Which word is spelled correctly?", "c": ["lock", "lok", "lockk", "loc"], "a": 0, "w": "After a short vowel, /k/ at the end is often spelled ck."}, {"k": "p_shorto", "p": "Which spelling finishes the sentence?", "x": "I put on my red ______.", "c": ["sock", "sok", "sak", "soc"], "a": 0, "w": "Sock has short o, then ck for /k/."}, {"k": "p_shorto", "p": "How many sounds do you hear in rock?", "c": ["3", "4", "2", "5"], "a": 0, "w": "Ck makes one sound, so rock has three: /r/ /o/ /k/."}, {"k": "p_shorto", "p": "Change the a in hat to o. What word is it?", "c": ["hot", "hit", "hut", "hop"], "a": 0, "w": "Put o where the a was, and hat becomes hot."}, {"k": "p_shorto", "p": "Which word rhymes with top?", "c": ["hop", "tip", "cap", "cup"], "a": 0, "w": "Top and hop both end with /op/."}, {"k": "p_shorto", "p": "Tap the word that ends with ck.", "t": "tap", "c": ["The", "big", "rock", "is", "gray."], "a": 2, "w": "Rock ends with ck. After a short vowel, /k/ is often spelled ck."}, {"k": "p_shorto", "p": "Which word does NOT have short o?", "c": ["net", "not", "hot", "mop"], "a": 0, "w": "Net has short e. Not, hot and mop have short o."}, {"k": "p_shorto", "p": "Which letters spell /k/ at the end of sock?", "c": ["ck", "kc", "cc", "ke"], "a": 0, "w": "Right after a short vowel, /k/ is spelled ck."}, {"k": "p_shorto", "p": "Which word has the sounds /n/ /o/ /t/?", "c": ["not", "net", "nut", "note"], "a": 0, "w": "N, o, t spells not."}, {"k": "p_shorte", "p": "Which word has short e, as in egg?", "c": ["bed", "bad", "bid", "bud"], "a": 0, "w": "Bed has short e, just like egg."}, {"k": "p_shorte", "p": "Which spelling finishes the sentence?", "x": "I write with a ______.", "c": ["pen", "penn", "pein", "pn"], "a": 0, "w": "Pen has three sounds and three letters: p, e, n."}, {"k": "p_shorte", "p": "How many sounds do you hear in wet?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Wet has three sounds: /w/ /e/ /t/."}, {"k": "p_shorte", "p": "Change the a in man to e. What word is it?", "c": ["men", "mine", "mud", "map"], "a": 0, "w": "Put e where the a was, and man becomes men."}, {"k": "p_shorte", "p": "Which word rhymes with met?", "c": ["let", "lot", "lit", "lip"], "a": 0, "w": "Met and let both end with /et/."}, {"k": "p_shorte", "p": "Which word does NOT have short e?", "c": ["fit", "fed", "ten", "wet"], "a": 0, "w": "Fit has short i. Fed, ten and wet have short e."}, {"k": "p_shorte", "p": "Which word has the sounds /t/ /e/ /n/?", "c": ["ten", "tan", "tin", "teen"], "a": 0, "w": "T, e, n spells ten."}, {"k": "p_shorte", "p": "Tap the word with short e.", "t": "tap", "c": ["My", "dog", "is", "wet."], "a": 3, "w": "Wet has short e, as in egg."}, {"k": "p_shorte", "p": "What is the middle sound in bed?", "c": ["/e/ as in egg", "/a/ as in apple", "/i/ as in itch", "/o/ as in odd"], "a": 0, "w": "Bed has /b/ /e/ /d/. The middle sound is /e/."}, {"k": "p_shortu", "p": "Which word has short u, as in up?", "c": ["bug", "bag", "big", "beg"], "a": 0, "w": "Bug has short u, just like up."}, {"k": "p_shortu", "p": "Which spelling finishes the sentence?", "x": "I drink milk from a ______.", "c": ["cup", "cupp", "kup", "cop"], "a": 0, "w": "Cup is spelled c, u, p. Each sound gets one letter."}, {"k": "p_shortu", "p": "How many sounds do you hear in sun?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Sun has three sounds: /s/ /u/ /n/."}, {"k": "p_shortu", "p": "Change the a in ran to u. What word is it?", "c": ["run", "ripe", "rot", "red"], "a": 0, "w": "Put u where the a was, and ran becomes run."}, {"k": "p_shortu", "p": "Which word rhymes with hug?", "c": ["rug", "rag", "rig", "hut"], "a": 0, "w": "Hug and rug both end with /ug/."}, {"k": "p_shortu", "p": "Which word does NOT have short u?", "c": ["fan", "fun", "sun", "up"], "a": 0, "w": "Fan has short a. Fun, sun and up have short u."}, {"k": "p_shortu", "p": "Which word has the sounds /f/ /u/ /n/?", "c": ["fun", "fan", "fin", "fine"], "a": 0, "w": "F, u, n spells fun."}, {"k": "p_shortu", "p": "Which word has the same vowel sound as up?", "c": ["rug", "rip", "rope", "rake"], "a": 0, "w": "Up and rug both have short u."}, {"k": "p_lblend", "p": "Which word begins with the blend fl?", "c": ["flag", "fat", "lag", "fig"], "a": 0, "w": "Flag begins with /f/ and /l/ said together."}, {"k": "p_lblend", "p": "How many sounds do you hear in clip?", "c": ["4", "3", "2", "5"], "a": 0, "w": "Clip has four sounds: /k/ /l/ /i/ /p/."}, {"k": "p_lblend", "p": "Which spelling finishes the sentence?", "x": "Our ______ has a pet fish.", "c": ["class", "clas", "cass", "klass"], "a": 0, "w": "Class begins with cl. Double s spells /s/ at the end."}, {"k": "p_lblend", "p": "Which blend begins the word black?", "c": ["bl", "br", "cl", "pl"], "a": 0, "w": "Black begins with /b/ and /l/: the blend bl."}, {"k": "p_lblend", "p": "Add l after the b in back. What word is it?", "c": ["black", "block", "slack", "crack"], "a": 0, "w": "Back plus l after the b makes black."}, {"k": "p_lblend", "p": "Tap the word that begins with bl.", "t": "tap", "c": ["The", "clock", "is", "on", "a", "block."], "a": 5, "w": "Block begins with bl. Clock begins with cl."}, {"k": "p_lblend", "p": "Which word does NOT begin with an l blend?", "c": ["lock", "clock", "flat", "block"], "a": 0, "w": "Lock begins with just /l/. The others begin with two sounds."}, {"k": "p_rblend", "p": "Which word begins with the blend dr?", "c": ["drip", "dip", "rip", "trip"], "a": 0, "w": "Drip begins with /d/ and /r/ said together."}, {"k": "p_rblend", "p": "How many sounds do you hear in grab?", "c": ["4", "3", "2", "5"], "a": 0, "w": "Grab has four sounds: /g/ /r/ /a/ /b/."}, {"k": "p_rblend", "p": "Which spelling finishes the sentence?", "x": "A big red ______ went by.", "c": ["truck", "truk", "tuck", "chruck"], "a": 0, "w": "Truck begins with tr and ends with ck after short u."}, {"k": "p_rblend", "p": "Which blend begins the word grass?", "c": ["gr", "gl", "dr", "cr"], "a": 0, "w": "Grass begins with /g/ and /r/: the blend gr."}, {"k": "p_rblend", "p": "Which word begins with a blend?", "c": ["trim", "tin", "rim", "tub"], "a": 0, "w": "Trim begins with two sounds, /t/ and /r/."}, {"k": "p_rblend", "p": "Which spelling finishes the sentence?", "x": "She has on a pink ______.", "c": ["dress", "dres", "jress", "ress"], "a": 0, "w": "Dress begins with dr. Double s spells /s/ at the end."}, {"k": "p_rblend", "p": "Which word does NOT begin with an r blend?", "c": ["rug", "drill", "grass", "trim"], "a": 0, "w": "Rug begins with just /r/. The others begin with two sounds."}, {"k": "p_sblend", "p": "Which word begins with the blend sw?", "c": ["swim", "skim", "slim", "wit"], "a": 0, "w": "Swim begins with /s/ and /w/ said together."}, {"k": "p_sblend", "p": "How many sounds do you hear in skip?", "c": ["4", "3", "2", "5"], "a": 0, "w": "Skip has four sounds: /s/ /k/ /i/ /p/."}, {"k": "p_sblend", "p": "Which spelling finishes the sentence?", "x": "I like to ______ in the pool.", "c": ["swim", "sim", "swin", "swimm"], "a": 0, "w": "Swim begins with sw and ends with one m."}, {"k": "p_sblend", "p": "Which blend begins the word smell?", "c": ["sm", "sn", "sw", "sk"], "a": 0, "w": "Smell begins with /s/ and /m/: the blend sm."}, {"k": "p_sblend", "p": "Tap the word that begins with sk.", "t": "tap", "c": ["Sam", "can", "skip", "fast."], "a": 2, "w": "Skip begins with /s/ and /k/ said together."}, {"k": "p_sblend", "p": "Which word does NOT begin with an s blend?", "c": ["sell", "smell", "skill", "swell"], "a": 0, "w": "Sell begins with just /s/. The others begin with two sounds."}, {"k": "p_finalblend", "p": "Which word ends with the blend mp?", "c": ["jump", "just", "junk", "jug"], "a": 0, "w": "Jump ends with /m/ and /p/ said together."}, {"k": "p_finalblend", "p": "Which word ends with the blend st?", "c": ["west", "wet", "went", "well"], "a": 0, "w": "West ends with /s/ and /t/ said together."}, {"k": "p_finalblend", "p": "How many sounds do you hear in send?", "c": ["4", "3", "2", "5"], "a": 0, "w": "Send has four sounds: /s/ /e/ /n/ /d/."}, {"k": "p_finalblend", "p": "Which spelling finishes the sentence?", "x": "Mom will ______ a note to Gran.", "c": ["send", "sen", "sed", "sennd"], "a": 0, "w": "Send ends with nd. You hear both /n/ and /d/."}, {"k": "p_finalblend", "p": "Which letters end the word mist?", "c": ["st", "ts", "sd", "ss"], "a": 0, "w": "Mist ends with /s/ then /t/, so we write st."}, {"k": "p_finalblend", "p": "Which word ends with the blend nd?", "c": ["hand", "hat", "ham", "hip"], "a": 0, "w": "Hand ends with /n/ and /d/ said together."}, {"k": "p_digraph1", "p": "Which word begins with sh, as in ship?", "c": ["shop", "stop", "chop", "top"], "a": 0, "w": "Shop begins with sh. S and h make one sound."}, {"k": "p_digraph1", "p": "How many sounds do you hear in ship?", "c": ["3", "4", "2", "5"], "a": 0, "w": "Sh is one sound, so ship has three: /sh/ /i/ /p/."}, {"k": "p_digraph1", "p": "Which word ends with ng, as in sing?", "c": ["ring", "rim", "rip", "rid"], "a": 0, "w": "Ring ends with ng. N and g make one sound."}, {"k": "p_digraph1", "p": "Which spelling finishes the sentence?", "x": "Can I sit by ______ cat?", "c": ["this", "tis", "dis", "thiss"], "a": 0, "w": "This begins with th. T and h make one sound."}, {"k": "p_digraph1", "p": "In bring, which two letters make one sound?", "c": ["ng", "br", "ri", "in"], "a": 0, "w": "N and g work together to make one sound at the end of bring."}, {"k": "p_digraph2", "p": "Which word begins with ch, as in chin?", "c": ["chop", "shop", "top", "hop"], "a": 0, "w": "Chop begins with ch. C and h make one sound."}, {"k": "p_digraph2", "p": "Which word is spelled correctly?", "c": ["match", "mach", "macth", "matsh"], "a": 0, "w": "Right after a short vowel, /ch/ at the end is often spelled tch."}, {"k": "p_digraph2", "p": "Which word begins with wh?", "c": ["which", "wish", "itch", "chin"], "a": 0, "w": "Which begins with w and h together."}, {"k": "p_digraph2", "p": "How many sounds do you hear in chill?", "c": ["3", "4", "5", "2"], "a": 0, "w": "Ch is one sound and ll is one sound: /ch/ /i/ /l/."}, {"k": "p_digraph2", "p": "Which spelling finishes the sentence?", "x": "Can you ______ the ball to me?", "c": ["pitch", "pich", "pitsh", "picth"], "a": 0, "w": "Pitch has short i, and /ch/ at the end is spelled tch."}, {"k": "p_3blend", "p": "Which word begins with spl?", "c": ["splash", "slash", "sash", "stash"], "a": 0, "w": "Splash begins with three sounds: /s/ /p/ /l/."}, {"k": "p_3blend", "p": "Which three letters begin the word spring?", "c": ["spr", "str", "spl", "scr"], "a": 0, "w": "Spring begins with /s/ /p/ /r/, so we write spr."}, {"k": "p_3blend", "p": "Which spelling finishes the sentence?", "x": "The ______ swims in the sea.", "c": ["squid", "sqid", "skwid", "quid"], "a": 0, "w": "Squid begins with squ. The letter q is almost always followed by u."}, {"k": "p_3blend", "p": "Which word begins with str?", "c": ["strap", "trap", "scrap", "snap"], "a": 0, "w": "Strap begins with three sounds: /s/ /t/ /r/."}, {"k": "p_3blend", "p": "Which spelling finishes the sentence?", "x": "Run fast! ______ to the end!", "c": ["Sprint", "Print", "Spint", "Sprent"], "a": 0, "w": "Sprint begins with spr and has short i."}, {"k": "p_ae", "p": "Add a silent e to cap. What word is it?", "c": ["cape", "cap", "cup", "cop"], "a": 0, "w": "The silent e makes the a say its name: cap becomes cape."}, {"k": "p_ae", "p": "Which word has long a, as in cake?", "c": ["game", "gas", "gum", "get"], "a": 0, "w": "Game has a, then m, then silent e, so the a says its name."}, {"k": "p_ae", "p": "Which spelling finishes the sentence?", "x": "We play a ______ at recess.", "c": ["game", "gaem", "gam", "gaim"], "a": 0, "w": "Game has long a spelled a, consonant, silent e."}, {"k": "p_ae", "p": "Which word does NOT have long a?", "c": ["snack", "shake", "take", "frame"], "a": 0, "w": "Snack has short a. The others end with a silent e."}, {"k": "p_oe", "p": "Add a silent e to hop. What word is it?", "c": ["hope", "hip", "hoop", "hot"], "a": 0, "w": "The silent e makes the o say its name: hop becomes hope."}, {"k": "p_oe", "p": "Which word has long o, as in home?", "c": ["rope", "rock", "rug", "rip"], "a": 0, "w": "Rope has o, then p, then silent e, so the o says its name."}, {"k": "p_oe", "p": "Which spelling finishes the sentence?", "x": "Dad told a funny ______.", "c": ["joke", "jok", "joak", "joc"], "a": 0, "w": "Joke has long o spelled o, consonant, silent e."}, {"k": "p_oe", "p": "Which word does NOT have long o?", "c": ["not", "note", "nose", "those"], "a": 0, "w": "Not has short o. Note, nose and those end with silent e."}, {"k": "p_softcg", "p": "What sound does c make in face?", "c": ["/s/ as in sun", "/k/ as in cat", "/ch/ as in chin", "/z/ as in zip"], "a": 0, "w": "When c comes before e, it often says /s/."}, {"k": "p_softcg", "p": "What sound does g make in page?", "c": ["/j/ as in jam", "/g/ as in go", "/z/ as in zoo", "/y/ as in yes"], "a": 0, "w": "When g comes before e, it often says /j/."}, {"k": "p_softcg", "p": "Which spelling finishes the sentence?", "x": "The bird is in its ______.", "c": ["cage", "caje", "kage", "cag"], "a": 0, "w": "Cage ends with age. The g before e says /j/."}, {"k": "p_softcg", "p": "Which word has a soft c, as in race?", "c": ["lace", "cup", "cab", "clap"], "a": 0, "w": "In lace, c comes before e, so it says /s/."}, {"k": "p_ie", "p": "Add a silent e to rid. What word is it?", "c": ["ride", "red", "rod", "rid"], "a": 0, "w": "The silent e makes the i say its name: rid becomes ride."}, {"k": "p_ie", "p": "Which word has long i, as in bike?", "c": ["line", "lid", "lit", "lap"], "a": 0, "w": "Line has i, then n, then silent e, so the i says its name."}, {"k": "p_ie", "p": "Which spelling finishes the sentence?", "x": "I ate a ______ of cake.", "c": ["slice", "slise", "slic", "slyce"], "a": 0, "w": "Slice has long i, and ce at the end says /s/."}, {"k": "p_ie", "p": "Which word does NOT have long i?", "c": ["fin", "fine", "mine", "nice"], "a": 0, "w": "Fin has short i. Fine, mine and nice end with silent e."}, {"k": "p_eue", "p": "Add a silent e to cub. What word is it?", "c": ["cube", "cub", "cab", "cob"], "a": 0, "w": "The silent e makes the u say its name: cub becomes cube."}, {"k": "p_eue", "p": "Which word has long e spelled e, consonant, e?", "c": ["these", "then", "ten", "this"], "a": 0, "w": "These has e, then s, then silent e, so the first e says its name."}, {"k": "p_eue", "p": "Which spelling finishes the sentence?", "x": "The pup is so ______!", "c": ["cute", "cut", "cuet", "kute"], "a": 0, "w": "Cute has u, then t, then silent e, so the u says its name."}, {"k": "p_eue", "p": "Which word has u, consonant, silent e?", "c": ["flute", "flip", "flag", "flop"], "a": 0, "w": "Flute has u, then t, then silent e, so the u is long."}, {"k": "p_aiay", "p": "Which spelling finishes the sentence?", "x": "The ______ fell all day.", "c": ["rain", "rayn", "rane", "ran"], "a": 0, "w": "Long a in the middle of a word is often spelled ai."}, {"k": "p_aiay", "p": "Which spelling finishes the sentence?", "x": "Can you ______ and play?", "c": ["stay", "stai", "stae", "sty"], "a": 0, "w": "At the end of a word, long a is often spelled ay."}, {"k": "p_aiay", "p": "Which word has long a spelled ai?", "c": ["mail", "map", "mat", "mad"], "a": 0, "w": "Mail has ai in the middle, and it says long a."}, {"k": "p_aiay", "p": "Which letters spell long a in spray?", "c": ["ay", "ai", "ya", "ae"], "a": 0, "w": "Spray ends with ay. Ay spells long a at the end of a word."}, {"k": "p_longo", "p": "Which spelling finishes the sentence?", "x": "The ______ ate the grass.", "c": ["goat", "gowt", "got", "gote"], "a": 0, "w": "Long o in the middle of a word is often spelled oa."}, {"k": "p_longo", "p": "Which word has long o, as in snow?", "c": ["glow", "glad", "glum", "glen"], "a": 0, "w": "Glow ends with ow, and it says long o."}, {"k": "p_longo", "p": "Which word has long o spelled with just o?", "c": ["cold", "coat", "cot", "cub"], "a": 0, "w": "In cold, the o says its name before ld. Coat uses oa."}, {"k": "p_longo", "p": "Which spelling finishes the sentence?", "x": "Can you ______ my hat?", "c": ["hold", "hoald", "howld", "hod"], "a": 0, "w": "In hold, the o says long o before ld."}, {"k": "p_longe", "p": "Which spelling finishes the sentence?", "x": "Plant the ______ in the dirt.", "c": ["seed", "sed", "sede", "sead"], "a": 0, "w": "Seed has long e spelled ee."}, {"k": "p_longe", "p": "Which word has long e, as in see?", "c": ["meat", "met", "mat", "mitt"], "a": 0, "w": "In meat, the letters ea say long e."}, {"k": "p_longe", "p": "Which letters spell long e in seat?", "c": ["ea", "ee", "ae", "ie"], "a": 0, "w": "Seat is spelled s, e, a, t. The ea says long e."}, {"k": "p_longe", "p": "Which word has long e spelled ee?", "c": ["street", "stretch", "strap", "stream"], "a": 0, "w": "Street has ee. Stream has long e too, but it is spelled ea."}, {"k": "p_longi", "p": "Which spelling finishes the sentence?", "x": "Turn on the ______.", "c": ["light", "liht", "lyte", "ligt"], "a": 0, "w": "In light, the letters igh spell long i."}, {"k": "p_longi", "p": "Which word ends with y that says long i?", "c": ["fly", "flag", "flip", "flat"], "a": 0, "w": "In fly, the y at the end says long i."}, {"k": "p_longi", "p": "Which word has long i spelled with just i?", "c": ["kind", "kid", "kin", "kick"], "a": 0, "w": "In kind, the i says its name before nd."}, {"k": "p_longi", "p": "Which letters spell long i in night?", "c": ["igh", "ie", "y", "ee"], "a": 0, "w": "Night is spelled n, i, g, h, t. The igh says long i."}, {"k": "p_ar", "p": "Which word has ar, as in car?", "c": ["star", "stop", "step", "stun"], "a": 0, "w": "In star, the r makes the a say /ar/."}, {"k": "p_ar", "p": "Which spelling finishes the sentence?", "x": "I see a ______ in the sky.", "c": ["star", "stor", "sar", "stur"], "a": 0, "w": "Star has the /ar/ sound spelled ar."}, {"k": "p_ar", "p": "Which letters spell /ar/ in yard?", "c": ["ar", "or", "ir", "ra"], "a": 0, "w": "Yard is spelled y, a, r, d. Bossy r makes ar."}, {"k": "p_ar", "p": "Which word does NOT have /ar/, as in car?", "c": ["hat", "hard", "part", "smart"], "a": 0, "w": "Hat has short a. In hard, part and smart, r makes /ar/."}, {"k": "p_or", "p": "Which word rhymes with corn?", "c": ["horn", "barn", "burn", "cone"], "a": 0, "w": "Corn and horn both end with /orn/."}, {"k": "p_or", "p": "Which letters spell /or/ in roar?", "c": ["oar", "or", "ore", "ar"], "a": 0, "w": "Roar is spelled r, o, a, r. The oar says /or/."}, {"k": "p_or", "p": "Which spelling finishes the sentence?", "x": "Can I have ______ milk?", "c": ["more", "mor", "mur", "mar"], "a": 0, "w": "More spells /or/ with ore, like core."}, {"k": "p_or", "p": "Which word has /or/, as in fork?", "c": ["chore", "chart", "chin", "chop"], "a": 0, "w": "Chore has /or/ spelled ore. Chart has /ar/."}, {"k": "p_ir", "p": "Which word has /er/ spelled ir?", "c": ["shirt", "short", "shot", "shut"], "a": 0, "w": "Shirt has ir, which says /er/ as in her."}, {"k": "p_ir", "p": "Which spelling finishes the sentence?", "x": "Please ______ off the light.", "c": ["turn", "tirn", "trun", "tun"], "a": 0, "w": "Turn has /er/ spelled ur."}, {"k": "p_ir", "p": "Which letters spell /er/ in fern?", "c": ["er", "ir", "ur", "ar"], "a": 0, "w": "Fern is spelled f, e, r, n. The er says /er/."}, {"k": "p_ir", "p": "Which word does NOT have /er/, as in her?", "c": ["cart", "burn", "skirt", "fern"], "a": 0, "w": "Cart has /ar/. Burn, skirt and fern all have /er/."}, {"k": "p_ou", "p": "Which spelling finishes the sentence?", "x": "A mouse ran in the ______.", "c": ["house", "howse", "hous", "hoose"], "a": 0, "w": "House has /ou/ spelled ou, and ends with se."}, {"k": "p_ou", "p": "Which word has /ou/, as in cow?", "c": ["clown", "clone", "clan", "clip"], "a": 0, "w": "In clown, ow says /ou/, as in cow."}, {"k": "p_ou", "p": "Which letters spell /ou/ in shout?", "c": ["ou", "ow", "oo", "uo"], "a": 0, "w": "Shout is spelled s, h, o, u, t. The ou says /ou/."}, {"k": "p_ou", "p": "Which word has the same vowel sound as down?", "c": ["gown", "grow", "grin", "gum"], "a": 0, "w": "Down and gown both have /ou/ spelled ow. In grow, ow says long o."}, {"k": "p_oi", "p": "Which spelling finishes the sentence?", "x": "I put a ______ in my bank.", "c": ["coin", "coyn", "con", "coen"], "a": 0, "w": "Coin has /oi/ spelled oi in the middle of the word."}, {"k": "p_oi", "p": "Which word has /oi/, as in boy?", "c": ["soil", "sell", "sail", "sill"], "a": 0, "w": "In soil, oi says /oi/, as in boy."}, {"k": "p_oi", "p": "Which spelling finishes the sentence?", "x": "Can I ______ your team?", "c": ["join", "joyn", "jon", "jone"], "a": 0, "w": "Inside a word, /oi/ is spelled oi. Oy goes at the end."}, {"k": "p_oi", "p": "Which letters spell /oi/ in joy?", "c": ["oy", "oi", "oe", "yo"], "a": 0, "w": "At the end of a word, /oi/ is spelled oy."}, {"k": "p_oo", "p": "Which word has oo, as in moon?", "c": ["food", "foot", "book", "good"], "a": 0, "w": "Food has long oo, like moon. Foot, book and good have short oo."}, {"k": "p_oo", "p": "Which word has oo, as in book?", "c": ["wood", "moon", "spoon", "boot"], "a": 0, "w": "Wood has short oo, like book."}, {"k": "p_oo", "p": "Which spelling finishes the sentence?", "x": "The flowers ______ in spring.", "c": ["bloom", "blom", "blume", "bloome"], "a": 0, "w": "Bloom has long oo spelled oo, like moon."}, {"k": "p_oo", "p": "Which word rhymes with good?", "c": ["stood", "food", "gold", "goat"], "a": 0, "w": "Good and stood both have short oo and end in d."}, {"k": "p_silent", "p": "Which letter is silent in knot?", "c": ["k", "n", "o", "t"], "a": 0, "w": "In kn, the k is silent. Knot sounds like /n/ /o/ /t/."}, {"k": "p_silent", "p": "Which letter at the start of wrote is silent?", "c": ["w", "r", "o", "t"], "a": 0, "w": "In wr, the w is silent. You hear /r/ first."}, {"k": "p_silent", "p": "Which spelling finishes the sentence?", "x": "Cut the bread with a ______.", "c": ["knife", "nife", "knif", "nyfe"], "a": 0, "w": "Knife starts with a silent k and ends with silent e."}, {"k": "p_silent", "p": "Which word has a silent g?", "c": ["gnat", "gum", "bag", "grab"], "a": 0, "w": "In gnat, the g is silent. You only hear /n/ /a/ /t/."}, {"k": "p_aw", "p": "Which spelling finishes the sentence?", "x": "A baby deer is a ______.", "c": ["fawn", "fan", "fon", "fawne"], "a": 0, "w": "Fawn has the vowel sound in saw, spelled aw."}, {"k": "p_aw", "p": "Which word has the same vowel sound as saw?", "c": ["small", "smile", "smell", "smoke"], "a": 0, "w": "In small, the letters al make the same sound as aw in saw."}, {"k": "p_aw", "p": "Which letters spell the vowel sound in caught?", "c": ["augh", "aw", "al", "ow"], "a": 0, "w": "Caught is spelled c, a, u, g, h, t. The augh spells the vowel sound."}, {"k": "p_aw", "p": "Which spelling finishes the sentence?", "x": "The ball hit the ______.", "c": ["wall", "wawl", "wal", "woll"], "a": 0, "w": "Wall ends with all, just like ball and fall."}, {"k": "p_yey", "p": "What sound does y make at the end of penny?", "c": ["long e, as in see", "long i, as in my", "/y/, as in yes", "short i, as in sit"], "a": 0, "w": "In a word with two syllables, y at the end often says long e."}, {"k": "p_yey", "p": "Which spelling finishes the sentence?", "x": "We ate ______ for lunch.", "c": ["turkey", "turky", "turkee", "turkie"], "a": 0, "w": "Turkey ends with ey, which says long e."}, {"k": "p_yey", "p": "Which word ends with y that says long e?", "c": ["puppy", "fly", "shy", "sky"], "a": 0, "w": "Puppy has two syllables, so the y says long e. In fly, shy and sky, y says long i."}, {"k": "p_yey", "p": "Which letters say long e at the end of hockey?", "c": ["ey", "ay", "oy", "ee"], "a": 0, "w": "Hockey is spelled h, o, c, k, e, y. The ey says long e."}, {"k": "p_heart", "p": "Which heart word finishes the sentence?", "x": "______ has a red hat.", "c": ["She", "Shee", "Se", "Sh"], "a": 0, "w": "She is spelled s, h, e."}, {"k": "p_heart", "p": "Which heart word is spelled correctly?", "c": ["you", "yoo", "yu", "yuo"], "a": 0, "w": "You is spelled y, o, u. Learn it by heart."}, {"k": "p_heart", "p": "Which spelling fits in the blank?", "x": "We ______ at the park.", "c": ["are", "ar", "arr", "aer"], "a": 0, "w": "Are is spelled a, r, e. The e is silent."}, {"k": "p_heart", "p": "Pick the heart word that fits the blank.", "x": "Can you ______ to my house?", "c": ["come", "cum", "com", "comm"], "a": 0, "w": "Come is spelled c, o, m, e. The o says /u/."}, {"k": "p_heart", "p": "Which heart word is spelled correctly?", "c": ["once", "wunce", "wons", "wunts"], "a": 0, "w": "Once starts with o, even though we hear /w/ first."}, {"k": "p_heart", "p": "Which word is spelled right for the blank?", "x": "The cat ______ on the mat.", "c": ["was", "wuz", "waz", "woz"], "a": 0, "w": "Was is spelled w, a, s. The s says /z/."}, {"k": "p_heart", "p": "Which heart word asks about a person?", "x": "______ is at the door?", "c": ["Who", "Good", "Hoo", "Wo"], "a": 0, "w": "Who asks about a person. It is spelled w, h, o."}, {"k": "p_heart", "p": "Which word shows the dog belongs to us?", "x": "This is ______ dog.", "c": ["our", "these", "are", "owr"], "a": 0, "w": "Our means it belongs to us. It is spelled o, u, r."}, {"k": "p_heart", "p": "Which heart word is spelled correctly?", "c": ["people", "peple", "peeple", "poeple"], "a": 0, "w": "People has an o you do not hear: p, e, o, p, l, e."}, {"k": "p_heart", "p": "Which word means to pay for something?", "x": "Let's ______ a snack at the store.", "c": ["buy", "walk", "by", "bye"], "a": 0, "w": "Buy means to pay for something. It is spelled b, u, y."}, {"k": "g_nouns", "p": "Which word is a proper noun (special name)?", "c": ["Maya", "girl", "city", "dog"], "a": 0, "w": "Maya is the name of one special girl, so it starts with a capital."}, {"k": "g_nouns", "p": "Which word is a common noun?", "c": ["park", "Tampa", "Max", "Florida"], "a": 0, "w": "Park can name any park. It is not a special name."}, {"k": "g_nouns", "p": "Tap the noun (naming word).", "t": "tap", "c": ["The", "frog", "jumps", "high."], "a": 1, "w": "Frog is a noun. It names an animal."}, {"k": "g_nouns", "p": "Which word is the name of a special place?", "c": ["Texas", "town", "school", "river"], "a": 0, "w": "Texas names one special place, so it is a proper noun."}, {"k": "g_nouns", "p": "Which word is the special name of a pet?", "c": ["Rex", "pet", "bone", "puppy"], "a": 0, "w": "Rex is one pet's special name, so it is a proper noun."}, {"k": "g_nouns", "p": "Which noun is a common noun?", "c": ["teacher", "Mr. Lee", "Ohio", "Sam"], "a": 0, "w": "Teacher can mean any teacher. The others are special names."}, {"k": "g_nouns", "p": "Which naming word fits?", "x": "The ______ barked at the cat.", "c": ["dog", "ran", "big", "soft"], "a": 0, "w": "Dog is a naming word. It names an animal that can bark."}, {"k": "g_nouns", "p": "Which pair has one common and one proper noun?", "c": ["city, Dallas", "Dallas, Miami", "boy, girl", "run, jump"], "a": 0, "w": "City is a common noun. Dallas is the name of one special city."}, {"k": "g_nouns", "p": "How many nouns are in this sentence?", "x": "The cat sat on the mat.", "c": ["2", "1", "3", "4"], "a": 0, "w": "Cat and mat are nouns. They name things."}, {"k": "g_nouns", "p": "Why does Ben start with a capital letter?", "c": ["It is a proper noun.", "It is an action word.", "It is a describing word.", "It ends the sentence."], "a": 0, "w": "Ben is a special name for one boy, so it is a proper noun."}, {"k": "g_tense", "p": "Which verb tells about the past?", "c": ["walked", "walk", "will walk", "walks"], "a": 0, "w": "Walked ends in ed, so it tells about something that already happened."}, {"k": "g_tense", "p": "Which verb tells about the future?", "c": ["will jump", "jumped", "jumps", "jump"], "a": 0, "w": "Will jump tells about something that has not happened yet."}, {"k": "g_tense", "p": "Which verb fits the sentence?", "x": "Yesterday, we ______ to the park.", "c": ["walked", "walk", "will walk", "walks"], "a": 0, "w": "Yesterday means the past, so we use walked."}, {"k": "g_tense", "p": "Which verb fits the sentence?", "x": "Tomorrow, I ______ my grandma.", "c": ["will visit", "visited", "visits", "visiting"], "a": 0, "w": "Tomorrow means the future, so we use will visit."}, {"k": "g_tense", "p": "Which verb fits the sentence?", "x": "Every day, Sam ______ the plants.", "c": ["waters", "watered", "will water", "watering"], "a": 0, "w": "Every day tells about now, so we use waters."}, {"k": "g_tense", "p": "Tap the action word that tells about the past.", "t": "tap", "c": ["We", "played", "tag", "after", "lunch."], "a": 1, "w": "Played ends in ed. It tells about something that already happened."}, {"k": "g_tense", "p": "When did this happen?", "x": "The dog barked at the mail carrier.", "c": ["in the past", "right now", "in the future", "not yet"], "a": 0, "w": "Barked ends in ed, so it already happened."}, {"k": "g_tense", "p": "Which sentence tells about the future?", "c": ["I will paint a picture.", "I painted a picture.", "I paint a picture.", "I paint every day."], "a": 0, "w": "Will paint tells about something that has not happened yet."}, {"k": "g_tense", "p": "What do you add to jump to show the past?", "c": ["ed", "s", "ing", "er"], "a": 0, "w": "Jump plus ed makes jumped, which tells about the past."}, {"k": "g_tense", "p": "Which verb fits the sentence?", "x": "Last night, it ______ hard.", "c": ["rained", "rains", "will rain", "rain"], "a": 0, "w": "Last night means the past, so we use rained."}, {"k": "g_plural", "p": "Which noun means more than one?", "c": ["cats", "cat", "hat", "dog"], "a": 0, "w": "Cats ends in s, so it means more than one cat."}, {"k": "g_plural", "p": "Which word means more than one box?", "c": ["boxes", "boxs", "box", "boxies"], "a": 0, "w": "Box ends in x, so we add es to make boxes."}, {"k": "g_plural", "p": "Which word means more than one bus?", "c": ["buses", "buss", "busies", "bus"], "a": 0, "w": "Bus ends in s, so we add es to make buses."}, {"k": "g_plural", "p": "Which naming word fits?", "x": "I have two ______.", "c": ["dogs", "dog", "doges", "a dog"], "a": 0, "w": "Two means more than one, so we add s to make dogs."}, {"k": "g_plural", "p": "Which word needs es to mean more than one?", "c": ["dish", "cup", "book", "pen"], "a": 0, "w": "Dish ends in sh, so we add es to make dishes."}, {"k": "g_plural", "p": "Tap the noun that means more than one.", "t": "tap", "c": ["The", "ducks", "swim", "in", "the", "pond."], "a": 1, "w": "Ducks ends in s, so it means more than one duck."}, {"k": "g_plural", "p": "Which noun names just one?", "c": ["fox", "foxes", "hats", "bugs"], "a": 0, "w": "Fox names one animal. Foxes, hats and bugs name more than one."}, {"k": "g_plural", "p": "Which word means more than one wish?", "c": ["wishes", "wishs", "wish", "wishies"], "a": 0, "w": "Wish ends in sh, so we add es to make wishes."}, {"k": "g_plural", "p": "Which is spelled correctly?", "c": ["six benches", "six benchs", "six bench", "six benchies"], "a": 0, "w": "Bench ends in ch, so we add es to make benches."}, {"k": "g_plural", "p": "Why does dresses end in es?", "c": ["Dress ends in ss.", "Dress is an action word.", "Dress is a special name.", "Dress is a color."], "a": 0, "w": "Words that end in s, ss, x, sh or ch add es."}, {"k": "g_agree", "p": "Which verb fits the sentence?", "x": "He ______ to school.", "c": ["walks", "walk", "walking", "to walk"], "a": 0, "w": "He is one person, so the verb gets an s: walks."}, {"k": "g_agree", "p": "Which verb fits the sentence?", "x": "We ______ in the pool.", "c": ["swim", "swims", "swimming", "is swim"], "a": 0, "w": "We means more than one, so the verb has no s: swim."}, {"k": "g_agree", "p": "Which sentence is correct?", "c": ["The cat naps.", "The cat nap.", "The cats naps.", "The cat napping."], "a": 0, "w": "One cat goes with naps, with an s at the end."}, {"k": "g_agree", "p": "Which sentence is correct?", "c": ["They run fast.", "They runs fast.", "He run fast.", "She run fast."], "a": 0, "w": "They means more than one, so run has no s."}, {"k": "g_agree", "p": "Which verb fits the sentence?", "x": "The birds ______ in the tree.", "c": ["sing", "sings", "singing", "is sing"], "a": 0, "w": "Birds means more than one, so the verb has no s: sing."}, {"k": "g_agree", "p": "Which verb fits the sentence?", "x": "Mom ______ a cake.", "c": ["bakes", "bake", "baking", "are bake"], "a": 0, "w": "Mom is one person, so the verb gets an s: bakes."}, {"k": "g_agree", "p": "Which verb fits the sentence?", "x": "She ______ the ball.", "c": ["kicks", "kick", "kicking", "are kick"], "a": 0, "w": "She is one person, so the verb gets an s: kicks."}, {"k": "g_agree", "p": "Which verb fits the sentence?", "x": "I ______ my teeth.", "c": ["brush", "brushes", "brushing", "is brush"], "a": 0, "w": "With I, the verb has no s or es: I brush."}, {"k": "g_agree", "p": "Which naming part fits?", "x": "______ hops on one foot.", "c": ["Tim", "We", "They", "You"], "a": 0, "w": "Hops ends in s, so it goes with one person, like Tim."}, {"k": "g_agree", "p": "Which naming part fits?", "x": "______ play with blocks.", "c": ["The kids", "The boy", "She", "He"], "a": 0, "w": "Play has no s, so it goes with more than one, like the kids."}, {"k": "g_determiners", "p": "Which word fits?", "x": "I ate ______ apple.", "c": ["an", "a", "these", "those"], "a": 0, "w": "Use an before a word that starts with a vowel sound, like apple."}, {"k": "g_determiners", "p": "Which word fits?", "x": "She has ______ red kite.", "c": ["a", "an", "these", "those"], "a": 0, "w": "Red starts with a consonant sound, so we use a."}, {"k": "g_determiners", "p": "Which is correct?", "c": ["an egg", "a egg", "an dog", "a eggs"], "a": 0, "w": "Egg starts with a vowel sound, so we say an egg."}, {"k": "g_determiners", "p": "Which word fits?", "x": "______ shoes on my feet are new.", "c": ["These", "This", "That", "An"], "a": 0, "w": "These is for more than one thing that is close, like shoes on my feet."}, {"k": "g_determiners", "p": "Which word fits?", "x": "______ star far away is bright.", "c": ["That", "These", "Those", "An"], "a": 0, "w": "That is for one thing far away, like one star."}, {"k": "g_determiners", "p": "Which word fits?", "x": "Can you hand me ______ cups?", "c": ["these", "this", "that", "an"], "a": 0, "w": "These goes with more than one thing, like cups."}, {"k": "g_determiners", "p": "Which word goes before owl?", "c": ["an", "a", "these", "those"], "a": 0, "w": "Owl starts with a vowel sound, so we say an owl."}, {"k": "g_determiners", "p": "Which word needs an in front of it?", "c": ["ant", "dog", "cup", "bus"], "a": 0, "w": "Ant starts with a vowel, so we say an ant."}, {"k": "g_determiners", "p": "Which word fits?", "x": "I will keep ______ rock in my hand.", "c": ["this", "these", "those", "an"], "a": 0, "w": "This is for one thing that is close, like a rock in my hand."}, {"k": "g_determiners", "p": "Tap the word that is a, an or the.", "t": "tap", "c": ["The", "pig", "rolls", "in", "mud."], "a": 0, "w": "The is an article. It comes before the noun pig."}, {"k": "g_subjpred", "p": "What is the naming part (subject)?", "x": "The dog dug a hole.", "c": ["The dog", "dug a hole", "a hole", "dug"], "a": 0, "w": "The naming part tells who the sentence is about: the dog."}, {"k": "g_subjpred", "p": "What is the telling part (predicate)?", "x": "My sister sings loudly.", "c": ["sings loudly", "My sister", "sister", "My"], "a": 0, "w": "The telling part tells what my sister does: sings loudly."}, {"k": "g_subjpred", "p": "Tap the naming part (subject).", "t": "tap", "c": ["Grandpa", "fixed", "the", "bike."], "a": 0, "w": "Grandpa is who the sentence is about, so it is the naming part."}, {"k": "g_subjpred", "p": "Which naming part fits?", "x": "______ fly south in winter.", "c": ["Many birds", "Very cold", "In the sky", "Up high"], "a": 0, "w": "Many birds tells who flies south, so it is the naming part."}, {"k": "g_subjpred", "p": "Which telling part fits?", "x": "The baby ______.", "c": ["laughed at the puppy", "the little one", "in the crib", "so tiny"], "a": 0, "w": "Laughed at the puppy tells what the baby did."}, {"k": "g_subjpred", "p": "What is the predicate (telling part)?", "x": "The sun shines on the beach.", "c": ["shines on the beach", "The sun", "the beach", "The sun shines"], "a": 0, "w": "Shines on the beach tells what the sun does."}, {"k": "g_subjpred", "p": "Which sentence has Our class as the naming part?", "c": ["Our class went on a trip.", "We went with our class.", "The bus took our class.", "I like our class."], "a": 0, "w": "In this sentence, our class is who did something: went on a trip."}, {"k": "g_subjpred", "p": "What is missing?", "x": "Ran to the store.", "c": ["a naming part", "a telling part", "an end mark", "a capital letter"], "a": 0, "w": "It does not tell who ran. It needs a naming part."}, {"k": "g_subjpred", "p": "What is missing?", "x": "The tall giraffe.", "c": ["a telling part", "a naming part", "an end mark", "a capital letter"], "a": 0, "w": "It tells who, but not what the giraffe did. It needs a telling part."}, {"k": "g_contract", "p": "Which is the contraction for is not?", "c": ["isn't", "is'nt", "isnt", "i'snt"], "a": 0, "w": "The apostrophe takes the place of the o in not: isn't."}, {"k": "g_contract", "p": "What does can't mean?", "c": ["can not", "can it", "could not", "came not"], "a": 0, "w": "Can't is a short way to say can not."}, {"k": "g_contract", "p": "What does I'm mean?", "c": ["I am", "I will", "I had", "I can"], "a": 0, "w": "I'm joins I and am. The apostrophe takes the place of the a."}, {"k": "g_contract", "p": "Which contraction is written correctly?", "c": ["don't", "do'nt", "dont'", "d'ont"], "a": 0, "w": "The apostrophe goes where the o in not was left out."}, {"k": "g_contract", "p": "Which word means do not?", "x": "I ______ like cold soup.", "c": ["don't", "didn't", "won't", "can't"], "a": 0, "w": "Don't is the short way to say do not."}, {"k": "g_contract", "p": "What two words make she's?", "x": "She's my best friend.", "c": ["she is", "she was", "she will", "she had"], "a": 0, "w": "In this sentence, she's means she is."}, {"k": "g_contract", "p": "What does we'll mean?", "c": ["we will", "we all", "we are", "we would"], "a": 0, "w": "We'll joins we and will. The apostrophe takes the place of wi."}, {"k": "g_contract", "p": "What does it's mean here?", "x": "It's sunny today.", "c": ["it is", "it was", "it will", "it can"], "a": 0, "w": "It's joins it and is. It's sunny means it is sunny."}, {"k": "g_contract", "p": "What two words make they're?", "c": ["they are", "they were", "there are", "they will"], "a": 0, "w": "They're joins they and are. The apostrophe takes the place of the a."}, {"k": "g_contract", "p": "Tap the contraction.", "t": "tap", "c": ["I", "can't", "find", "my", "hat."], "a": 1, "w": "Can't is a contraction. It joins can and not with an apostrophe."}, {"k": "g_pronouns", "p": "Which word can take the place of Ben?", "x": "Ben has a red bike.", "c": ["He", "She", "They", "It"], "a": 0, "w": "Ben is one boy, so we can use he."}, {"k": "g_pronouns", "p": "Which word can take the place of Lily and Rosa?", "x": "Lily and Rosa play tag.", "c": ["They", "She", "He", "It"], "a": 0, "w": "Lily and Rosa are two people, so we use they."}, {"k": "g_pronouns", "p": "Which word fits?", "x": "This is ______ hat. It belongs to me.", "c": ["my", "me", "I", "his"], "a": 0, "w": "The hat belongs to me, so it is my hat."}, {"k": "g_pronouns", "p": "Which word fits?", "x": "Mia was sad, so Dad gave ______ a hug.", "c": ["her", "she", "they", "he"], "a": 0, "w": "Mia is one girl. Dad gave her a hug."}, {"k": "g_pronouns", "p": "Which word fits?", "x": "The kids ate ______ lunch.", "c": ["their", "they", "them", "he"], "a": 0, "w": "Their shows the lunch belongs to the kids."}, {"k": "g_pronouns", "p": "Which word fits?", "x": "______ like to draw.", "c": ["I", "Me", "My", "Him"], "a": 0, "w": "I is the word to use when you talk about yourself doing something."}, {"k": "g_pronouns", "p": "Tap the pronoun.", "t": "tap", "c": ["She", "jumps", "over", "the", "log."], "a": 0, "w": "She is a pronoun. It takes the place of a girl's name."}, {"k": "g_pronouns", "p": "Which word fits?", "x": "Max lost ______ ball.", "c": ["his", "he", "him", "they"], "a": 0, "w": "His shows the ball belongs to Max."}, {"k": "g_pronouns", "p": "Which word fits?", "x": "Please help ______ carry this box.", "c": ["me", "I", "my", "we"], "a": 0, "w": "Me is the right word after help."}, {"k": "g_indef", "p": "Which word does NOT name a certain person?", "c": ["everyone", "Kim", "Mom", "Mr. Ray"], "a": 0, "w": "Everyone means all people, not one certain person."}, {"k": "g_indef", "p": "Which word fits?", "x": "______ in my class likes recess.", "c": ["Everyone", "Them", "Us", "Our"], "a": 0, "w": "Everyone means all the people in my class."}, {"k": "g_indef", "p": "Which word fits?", "x": "Is ______ at the door?", "c": ["someone", "them", "us", "our"], "a": 0, "w": "Someone means a person, but we do not know who."}, {"k": "g_indef", "p": "Which word fits?", "x": "I looked, but ______ was home.", "c": ["nobody", "they", "we", "them"], "a": 0, "w": "Nobody means no person was home."}, {"k": "g_indef", "p": "Which word fits?", "x": "I hear ______ in the box!", "c": ["something", "they", "he", "she"], "a": 0, "w": "Something means a thing, but we do not know what it is."}, {"k": "g_indef", "p": "Which word means no person?", "c": ["nobody", "everyone", "someone", "anyone"], "a": 0, "w": "Nobody means not one person."}, {"k": "g_indef", "p": "Which word means all the people?", "c": ["everyone", "nobody", "someone", "I"], "a": 0, "w": "Everyone means all of the people."}, {"k": "g_indef", "p": "Tap the word that does not name a certain person.", "t": "tap", "c": ["Anyone", "can", "play", "this", "game."], "a": 0, "w": "Anyone means any person at all, not one certain person."}, {"k": "g_simple", "p": "Which is a complete sentence?", "c": ["The fish swims.", "The fish.", "Swims fast.", "in the tank"], "a": 0, "w": "It tells who (the fish) and what it does (swims)."}, {"k": "g_simple", "p": "Which is NOT a complete sentence?", "c": ["Under the bed.", "I see a bug.", "Pat ran home.", "We sing."], "a": 0, "w": "Under the bed does not tell who or what did something."}, {"k": "g_simple", "p": "Which sentence is written correctly?", "c": ["The sun is hot.", "the sun is hot.", "The sun is hot", "the sun is hot"], "a": 0, "w": "It starts with a capital letter and ends with a period."}, {"k": "g_simple", "p": "What does every sentence start with?", "c": ["a capital letter", "a period", "a comma", "a small letter"], "a": 0, "w": "Every sentence starts with a capital letter."}, {"k": "g_simple", "p": "What is missing from this sentence?", "x": "my cat is soft.", "c": ["a capital letter", "an end mark", "a naming part", "a telling part"], "a": 0, "w": "My should start with a capital M."}, {"k": "g_simple", "p": "What is missing from this sentence?", "x": "We go to the zoo", "c": ["an end mark", "a capital letter", "a naming part", "a telling part"], "a": 0, "w": "It needs a period at the end."}, {"k": "g_simple", "p": "Which one tells a whole idea?", "c": ["The hen lays eggs.", "The hen and.", "Lays eggs in.", "A brown hen."], "a": 0, "w": "It tells who (the hen) and what it does (lays eggs)."}, {"k": "g_simple", "p": "Which choice makes it a complete sentence?", "x": "jumped in the mud.", "c": ["The pig jumped in the mud.", "jumped in the mud!", "Jumped in the mud.", "In the mud jumped."], "a": 0, "w": "Adding The pig tells who jumped. Now it is a whole idea."}, {"k": "g_simple", "p": "Tap the word that needs a capital letter.", "t": "tap", "c": ["the", "bus", "is", "late."], "a": 0, "w": "The is the first word, so it needs a capital T."}, {"k": "g_adj", "p": "Tap the describing word (adjective).", "t": "tap", "c": ["I", "have", "a", "red", "ball."], "a": 3, "w": "Red describes the ball. It tells what color."}, {"k": "g_adj", "p": "Which word is an adjective (describing word)?", "c": ["tall", "run", "tree", "sing"], "a": 0, "w": "Tall describes how big something is."}, {"k": "g_adj", "p": "Which word tells how many?", "x": "I see ______ ducks.", "c": ["three", "swim", "pond", "quack"], "a": 0, "w": "Three tells how many ducks."}, {"k": "g_adj", "p": "Which word tells what color?", "x": "The green frog hops.", "c": ["green", "frog", "hops", "The"], "a": 0, "w": "Green tells what color the frog is."}, {"k": "g_adj", "p": "Which word tells what size?", "c": ["tiny", "blue", "soft", "run"], "a": 0, "w": "Tiny tells size. It means very small."}, {"k": "g_adj", "p": "Which describing word fits?", "x": "The ______ blanket keeps me warm.", "c": ["soft", "sleep", "bed", "jump"], "a": 0, "w": "Soft tells what kind of blanket it is."}, {"k": "g_adj", "p": "Which sentence has a describing word?", "c": ["We ate hot soup.", "We ate soup.", "Dad made soup.", "I like soup."], "a": 0, "w": "Hot describes the soup. It tells what kind."}, {"k": "g_commas", "p": "Which date is written correctly?", "c": ["May 4, 2026", "May, 4 2026", "May 4 2026", "May 4 ,2026"], "a": 0, "w": "A comma goes between the day and the year."}, {"k": "g_commas", "p": "Where does the comma go?", "x": "July 4 2025", "c": ["between 4 and 2025", "between July and 4", "after 2025", "before July"], "a": 0, "w": "The comma goes between the day and the year: July 4, 2025."}, {"k": "g_commas", "p": "Which date is correct?", "c": ["October 12, 2025", "October, 12, 2025", "October 12 2025,", "October, 12 2025"], "a": 0, "w": "Only one comma, between the day and the year."}, {"k": "g_commas", "p": "Why is the comma in this date?", "x": "My birthday is June 9, 2020.", "c": ["to split the day and year", "to end the sentence", "to ask a question", "to join two names"], "a": 0, "w": "In a date, a comma goes between the day and the year."}, {"k": "g_commas", "p": "Which list uses commas correctly?", "c": ["I like cats, dogs, and fish.", "I like cats dogs and fish.", "I like, cats dogs and fish.", "I like cats dogs, and, fish."], "a": 0, "w": "Commas go after cats and after dogs to keep the list apart."}, {"k": "g_commas", "p": "What is missing?", "x": "We ate out on March 3 2024.", "c": ["a comma after 3", "a comma after We", "a comma after ate", "a question mark"], "a": 0, "w": "A date needs a comma between the day and the year: March 3, 2024."}, {"k": "g_commas", "p": "Which sentence uses commas correctly?", "c": ["Mom got milk, eggs, and bread.", "Mom got, milk eggs and bread.", "Mom got milk eggs and bread.", "Mom, got milk eggs, and bread."], "a": 0, "w": "Commas go between the things in the list."}, {"k": "g_commas", "p": "Which date needs no fix?", "c": ["January 1, 2027", "January 1 2027", "January, 1 2027", "January 1 2027,"], "a": 0, "w": "It has one comma, between the day and the year."}, {"k": "g_series", "p": "Which list uses commas the right way?", "c": ["red, blue, and green", "red blue and green", "red, blue green", "red blue, green,"], "a": 0, "w": "Commas go after red and after blue to keep the colors apart."}, {"k": "g_series", "p": "How many things are in this list?", "x": "I see a cat, a dog, and a bird.", "c": ["3", "2", "4", "1"], "a": 0, "w": "A cat, a dog and a bird make three things."}, {"k": "g_series", "p": "Where do the commas go?", "x": "We need pens pencils and glue.", "c": ["after pens and pencils", "after We and need", "after glue only", "after need and pens"], "a": 0, "w": "Commas keep the list apart: pens, pencils, and glue."}, {"k": "g_series", "p": "Which sentence is correct?", "c": ["Ana, Jen, and Lou ran.", "Ana Jen and Lou ran.", "Ana, Jen and, Lou ran.", "Ana Jen, and Lou ran."], "a": 0, "w": "Commas go after Ana and after Jen."}, {"k": "g_series", "p": "Why do we use commas in a list?", "c": ["to keep the words apart", "to end a sentence", "to ask a question", "to start a name"], "a": 0, "w": "Commas help us see where each thing in the list stops."}, {"k": "g_series", "p": "Which word finishes the list?", "x": "We grow corn, beans, ______ peas.", "c": ["and", "the", "but", "is"], "a": 0, "w": "And comes before the last thing in a list."}, {"k": "g_series", "p": "Which group of words needs commas?", "c": ["apples pears and plums", "a red hat", "my dog", "big and small"], "a": 0, "w": "It lists three things, so it needs commas: apples, pears, and plums."}, {"k": "g_ies", "p": "Which word means more than one puppy?", "c": ["puppies", "puppys", "puppyes", "puppy"], "a": 0, "w": "Change the y to i and add es: puppies."}, {"k": "g_ies", "p": "Which word means more than one baby?", "c": ["babies", "babys", "babyes", "babeys"], "a": 0, "w": "Change the y to i and add es: babies."}, {"k": "g_ies", "p": "Which is spelled correctly?", "c": ["two berries", "two berrys", "two berryes", "two berry"], "a": 0, "w": "Berry ends in a consonant and y, so it becomes berries."}, {"k": "g_ies", "p": "Which word changes y to i and adds es?", "c": ["bunny", "toy", "boy", "key"], "a": 0, "w": "Bunny has a consonant before the y. Toy, boy and key just add s."}, {"k": "g_ies", "p": "Which word fits?", "x": "Mom told us two ______.", "c": ["stories", "storys", "storyes", "story"], "a": 0, "w": "Two means more than one. Change the y to i and add es."}, {"k": "g_ies", "p": "Tap the word that means more than one.", "t": "tap", "c": ["Six", "bunnies", "hop", "in", "the", "grass."], "a": 1, "w": "Bunnies means more than one bunny. The y changed to i and es was added."}, {"k": "g_kinds", "p": "What kind of sentence is this?", "x": "Do you like grapes?", "c": ["an asking sentence", "a telling sentence", "a command", "an exclamation"], "a": 0, "w": "It asks something and ends with a question mark."}, {"k": "g_kinds", "p": "Which end mark does this need?", "x": "The sky is blue", "c": [". (period)", "? (question mark)", "! (exclamation mark)", ", (comma)"], "a": 0, "w": "It is a telling sentence, so it ends with a period."}, {"k": "g_kinds", "p": "Which sentence is a command?", "c": ["Shut the door.", "The door is shut.", "Is the door shut?", "Wow, a big door!"], "a": 0, "w": "A command tells someone to do something."}, {"k": "g_kinds", "p": "Which sentence shows strong feeling?", "c": ["I won the race!", "I ran a race.", "Did you race?", "Run the race."], "a": 0, "w": "It shows strong feeling and ends with an exclamation mark."}, {"k": "g_kinds", "p": "Which end mark does this need?", "x": "Where is my cap", "c": ["? (question mark)", ". (period)", "! (exclamation mark)", ", (comma)"], "a": 0, "w": "It asks something, so it needs a question mark."}, {"k": "g_kinds", "p": "Which sentence has the right end mark?", "c": ["Can we go out?", "Can we go out.", "Can we go out!", "Can we go out,"], "a": 0, "w": "It asks something, so it ends with a question mark."}, {"k": "g_prep", "p": "Tap the word that tells where.", "t": "tap", "c": ["The", "cat", "is", "under", "the", "bed."], "a": 3, "w": "Under tells where the cat is."}, {"k": "g_prep", "p": "Which word tells where?", "x": "The bird sat ______ the branch.", "c": ["on", "ran", "red", "and"], "a": 0, "w": "On tells where the bird sat."}, {"k": "g_prep", "p": "Which word tells when?", "x": "We eat lunch after recess.", "c": ["after", "eat", "lunch", "We"], "a": 0, "w": "After tells when we eat lunch."}, {"k": "g_prep", "p": "Which word fits?", "x": "Put the milk ______ the fridge.", "c": ["in", "cold", "milk", "sing"], "a": 0, "w": "In tells where to put the milk."}, {"k": "g_prep", "p": "Which word is a position word (preposition)?", "c": ["under", "happy", "dog", "jump"], "a": 0, "w": "Under tells where something is."}, {"k": "g_prep", "p": "Which word fits?", "x": "We stayed inside ______ the storm.", "c": ["during", "rainy", "played", "so"], "a": 0, "w": "During tells when we stayed inside."}, {"k": "g_irrpast", "p": "Which word tells that run happened in the past?", "c": ["ran", "runned", "runs", "will run"], "a": 0, "w": "Run does not add ed. It changes to ran."}, {"k": "g_irrpast", "p": "Which verb fits?", "x": "Yesterday, I ______ a big fish.", "c": ["saw", "seed", "see", "sees"], "a": 0, "w": "Yesterday means the past. See changes to saw."}, {"k": "g_irrpast", "p": "Which sentence is correct?", "c": ["We went to the beach.", "We goed to the beach.", "We wented to the beach.", "We gone to the beach."], "a": 0, "w": "Go does not add ed. It changes to went."}, {"k": "g_irrpast", "p": "Which is the past form of eat?", "c": ["ate", "eated", "eats", "eating"], "a": 0, "w": "Eat does not add ed. It changes to ate."}, {"k": "g_irrpast", "p": "Which verb fits?", "x": "Last week, Kim ______ on the rug.", "c": ["sat", "sitted", "sits", "sit"], "a": 0, "w": "Last week means the past. Sit changes to sat."}, {"k": "g_irrpast", "p": "Tap the action word that tells about the past.", "t": "tap", "c": ["Jon", "ate", "a", "green", "pear."], "a": 1, "w": "Ate is the past form of eat."}, {"k": "g_interj", "p": "Which word shows strong feeling?", "x": "Wow! Look at that rainbow.", "c": ["Wow", "Look", "that", "rainbow"], "a": 0, "w": "Wow is an interjection. It shows surprise."}, {"k": "g_interj", "p": "Which mark goes in the blank?", "x": "Yay______ We won!", "c": ["!", ".", "?", ","], "a": 0, "w": "An exclamation mark goes after a word that shows strong feeling."}, {"k": "g_interj", "p": "Which word is an interjection?", "c": ["Ouch", "table", "slow", "sit"], "a": 0, "w": "Ouch shows a strong feeling, like when you get hurt."}, {"k": "g_interj", "p": "Which word fits?", "x": "______! I dropped my ice cream.", "c": ["Oh no", "Hooray", "Yum", "Yippee"], "a": 0, "w": "Oh no shows you feel upset, like when you drop something."}, {"k": "g_interj", "p": "Which word fits?", "x": "______! This pie is so good.", "c": ["Yum", "Ouch", "Oops", "Oh no"], "a": 0, "w": "Yum shows you like how the food tastes."}, {"k": "g_interj", "p": "Which sentence has an interjection?", "c": ["Hooray! It is my birthday.", "It is my birthday.", "My birthday is in May.", "I had cake."], "a": 0, "w": "Hooray shows strong feeling and has an exclamation mark."}, {"k": "g_conj", "p": "Which joining word fits?", "x": "I like apples ______ pears.", "c": ["and", "but", "so", "because"], "a": 0, "w": "And joins two things you like."}, {"k": "g_conj", "p": "Which joining word fits?", "x": "The dog is big, ______ the cat is small.", "c": ["but", "so", "or", "because"], "a": 0, "w": "But shows two different ideas: big and small."}, {"k": "g_conj", "p": "Which joining word fits?", "x": "Do you want milk ______ juice?", "c": ["or", "but", "so", "because"], "a": 0, "w": "Or shows a choice between milk and juice."}, {"k": "g_conj", "p": "Which joining word fits?", "x": "I was cold, ______ I put on a coat.", "c": ["so", "but", "or", "because"], "a": 0, "w": "So tells what happened because I was cold: I put on a coat."}, {"k": "g_conj", "p": "Which joining word fits?", "x": "We stayed in ______ it was raining.", "c": ["because", "but", "or", "so"], "a": 0, "w": "Because tells why we stayed in."}, {"k": "g_conj", "p": "Tap the joining word (conjunction).", "t": "tap", "c": ["Pam", "sings", "and", "Joe", "dances."], "a": 2, "w": "And joins the two ideas: Pam sings, Joe dances."}, {"k": "g_compound", "p": "Which is a compound sentence?", "c": ["I ran, and Tom walked.", "I ran fast.", "Tom walked home.", "I ran to the park."], "a": 0, "w": "It joins two sentences with a comma and the word and."}, {"k": "g_compound", "p": "Which correctly joins the two sentences?", "x": "It was hot. We swam.", "c": ["It was hot, so we swam.", "It was hot so, we swam.", "It was hot or we swam.", "It was hot because we swam."], "a": 0, "w": "So tells what happened because it was hot. The comma goes before so."}, {"k": "g_compound", "p": "Which correctly joins the two sentences?", "x": "I like milk. Sam likes juice.", "c": ["I like milk, but Sam likes juice.", "I like milk, so Sam likes juice.", "I like milk or Sam likes juice.", "I like milk because Sam likes juice."], "a": 0, "w": "But joins two different ideas."}, {"k": "g_compound", "p": "What kind of sentence is this?", "x": "The sun came out, and the snow melted.", "c": ["compound", "simple", "a question", "a fragment"], "a": 0, "w": "It joins two sentences with a comma and the word and."}, {"k": "g_caps", "p": "Which name is written correctly?", "c": ["Ella Brown", "ella brown", "Ella brown", "ella Brown"], "a": 0, "w": "A person's first and last name both start with capitals."}, {"k": "g_caps", "p": "Tap the word that needs a capital letter.", "t": "tap", "c": ["We", "play", "on", "monday."], "a": 3, "w": "Monday is a day of the week, so it needs a capital M."}, {"k": "g_caps", "p": "Which sentence is correct?", "c": ["We swim in July.", "We swim in july.", "we swim in july.", "We Swim in july."], "a": 0, "w": "Months start with a capital letter, and so does a sentence."}, {"k": "g_caps", "p": "Which street name is correct?", "c": ["Oak Street", "oak street", "Oak street", "oak Street"], "a": 0, "w": "Every word in a street name starts with a capital."}, {"k": "g_caps", "p": "Which sentence is correct?", "c": ["I see Dr. Kim on Friday.", "I see dr. kim on friday.", "I see Dr. kim on Friday.", "I see Dr. Kim on friday."], "a": 0, "w": "Names, titles like Dr. and days of the week start with capitals."}, {"k": "g_caps", "p": "Why does Tuesday start with a capital?", "c": ["It names a day of the week.", "It is an action word.", "It ends the sentence.", "It is a describing word."], "a": 0, "w": "Days of the week always start with a capital letter."}, {"k": "g_possess", "p": "Which shows the bowl belongs to the cat?", "x": "The bowl belongs to the cat.", "c": ["the cat's bowl", "the cats bowl", "the cat bowl's", "the cats' bowl"], "a": 0, "w": "Add an apostrophe and s to cat to show the bowl is the cat's."}, {"k": "g_possess", "p": "Which shows the hat belongs to Mom?", "c": ["Mom's hat", "Moms hat", "Mom hat's", "Moms' hat"], "a": 0, "w": "Mom's has an apostrophe and s, so the hat belongs to Mom."}, {"k": "g_possess", "p": "Which word fits?", "x": "______ bike is red. It belongs to Jake.", "c": ["Jake's", "Jakes", "Jake", "Jakes'"], "a": 0, "w": "Jake's shows the bike belongs to Jake."}, {"k": "g_possess", "p": "What does the bird's nest mean?", "c": ["the nest of one bird", "two birds and a nest", "a nest with no bird", "a bird named Nest"], "a": 0, "w": "The apostrophe and s show the nest belongs to the bird."}, {"k": "g_possess", "p": "Tap the word that shows who owns something.", "t": "tap", "c": ["Ann's", "kite", "flew", "high."], "a": 0, "w": "Ann's has an apostrophe and s. The kite belongs to Ann."}, {"k": "g_plposs", "p": "Which shows the bowls belong to the dogs?", "x": "The bowls belong to the dogs.", "c": ["the dogs' bowls", "the dog's bowls", "the dogs bowls", "the dogs's bowls"], "a": 0, "w": "Dogs already ends in s, so just add an apostrophe after it."}, {"k": "g_plposs", "p": "Which shows the toys belong to the girls?", "x": "The toys belong to the girls.", "c": ["the girls' toys", "the girl's toys", "the girls toys", "the girls's toys"], "a": 0, "w": "Girls means more than one, so the apostrophe goes after the s."}, {"k": "g_plposs", "p": "What does the cats' beds tell us?", "c": ["More than one cat owns the beds.", "One cat owns the beds.", "The beds are made of cats.", "The cats are lost."], "a": 0, "w": "The apostrophe after the s shows more than one cat owns them."}, {"k": "g_plposs", "p": "Many birds own the nests. Where does the apostrophe go?", "x": "the birds nests", "c": ["after the s in birds", "before the s in birds", "after nests", "no apostrophe"], "a": 0, "w": "For more than one owner ending in s, add the apostrophe after the s: birds'."}, {"k": "g_being", "p": "Which word fits?", "x": "I ______ happy today.", "c": ["am", "is", "are", "were"], "a": 0, "w": "I goes with am: I am happy."}, {"k": "g_being", "p": "Which word fits?", "x": "They ______ at the park yesterday.", "c": ["were", "was", "is", "am"], "a": 0, "w": "Yesterday means the past, and they goes with were."}, {"k": "g_being", "p": "Which word fits?", "x": "Tomorrow, she ______ six.", "c": ["will be", "was", "were", "am"], "a": 0, "w": "Tomorrow means the future, so we use will be."}, {"k": "g_being", "p": "Which word fits?", "x": "The pups ______ sleepy now.", "c": ["are", "is", "am", "was"], "a": 0, "w": "Pups means more than one, and now means the present, so we use are."}, {"k": "g_irrplural", "p": "Which word means more than one tooth?", "c": ["teeth", "tooths", "toothes", "teeths"], "a": 0, "w": "Tooth does not add s. It changes to teeth."}, {"k": "g_irrplural", "p": "Which word fits?", "x": "One mouse, two ______.", "c": ["mice", "mouses", "mices", "mouse"], "a": 0, "w": "Mouse does not add s. It changes to mice."}, {"k": "g_irrplural", "p": "Which word means more than one child?", "c": ["children", "childs", "childrens", "childes"], "a": 0, "w": "Child does not add s. It changes to children."}, {"k": "g_irrplural", "p": "Which is correct?", "c": ["two feet", "two foots", "two feets", "two foot"], "a": 0, "w": "Foot does not add s. It changes to feet."}, {"k": "g_irrverb", "p": "Which verb fits?", "x": "She ______ a new puppy.", "c": ["has", "have", "haves", "hads"], "a": 0, "w": "She is one person, so we use has."}, {"k": "g_irrverb", "p": "Which verb fits?", "x": "We ______ a new puppy.", "c": ["have", "has", "haves", "having"], "a": 0, "w": "We goes with have."}, {"k": "g_irrverb", "p": "Which verb fits?", "x": "Every day, Ben ______ to school.", "c": ["goes", "go", "gos", "goed"], "a": 0, "w": "Ben is one person, so go changes to goes."}, {"k": "g_irrverb", "p": "Which verb fits?", "x": "Yesterday, Ling ______ to the store.", "c": ["went", "goes", "goed", "will go"], "a": 0, "w": "Yesterday means the past. Go changes to went."}, {"k": "w_response", "p": "Where does Sam take his kite?", "x": "Sam has a red kite. He takes it to the park. The kite flies up high.", "c": ["Sam takes his kite to the park.", "Sam takes his kite to the pond.", "Sam takes his kite to school.", "Sam takes his kite to bed."], "a": 0, "w": "The story says he takes it to the park."}, {"k": "w_response", "p": "Which is the best answer? What does the cat like?", "x": "Pip is a cat. Pip likes to nap in the sun. She sleeps on the warm step.", "c": ["The cat likes to nap in the sun.", "nap", "The cat.", "I like cats."], "a": 0, "w": "It is a full sentence, and it uses a detail from the story."}, {"k": "w_response", "p": "Which sentence answers the question with a detail?", "x": "Question: What do frogs eat?\nText: Frogs use their long tongues to catch bugs. They eat bugs.", "c": ["Frogs eat bugs.", "Frogs are green.", "Frogs can swim.", "Frogs are fun."], "a": 0, "w": "The question asks what frogs eat. The text says they eat bugs."}, {"k": "w_response", "p": "Why was Ben sad?", "x": "Ben lost his hat at the park. He was sad. His mom helped him find it.", "c": ["Ben was sad because he lost his hat.", "Ben was sad because it was sunny.", "Ben was sad because he ate lunch.", "Ben was sad because he got a dog."], "a": 0, "w": "The story says Ben lost his hat. That is why he was sad."}, {"k": "w_response", "p": "Which answer is a complete sentence?", "x": "Question: What do bees make?", "c": ["Bees make honey.", "honey", "bees and", "make honey"], "a": 0, "w": "A complete sentence tells who and what, starts with a capital, and ends with a period."}, {"k": "w_response", "p": "How did Kim help her dad?", "x": "Dad had a dirty car. Kim got a sponge and a pail. They washed the car together.", "c": ["Kim helped her dad wash the car.", "Kim helped her dad fix a bike.", "Kim helped her dad bake a cake.", "Kim helped her dad paint a fence."], "a": 0, "w": "The text says Kim got a sponge and they washed the car."}, {"k": "w_response", "p": "Which detail tells how ducks stay dry?", "x": "Ducks swim in ponds. They stay dry. Ducks have oil on their feathers. The water rolls off.", "c": ["Ducks have oil on their feathers.", "Ducks like to swim.", "Ducks quack a lot.", "Ducks eat plants."], "a": 0, "w": "The oil on the feathers keeps the water off. That keeps ducks dry."}, {"k": "w_response", "p": "Which is the best way to start your answer?", "x": "Question: Where did the fox hide?", "c": ["The fox hid in", "Yes, because", "I think dogs", "Once upon a"], "a": 0, "w": "Use words from the question to start your answer."}, {"k": "w_response", "p": "What did Max do first?", "x": "Max fed his fish. Then he did his homework. Last, he went to bed.", "c": ["First, Max fed his fish.", "First, Max went to bed.", "First, Max ate a snack.", "First, Max took a bath."], "a": 0, "w": "The story says Max fed his fish first."}, {"k": "w_response", "p": "Which answer uses a detail from the text?", "x": "Question: When do owls hunt?\nText: Owls sleep in the day. They hunt at night.", "c": ["Owls hunt at night.", "Owls are my favorite.", "I saw an owl once.", "Owls are so cute."], "a": 0, "w": "The text says owls hunt at night. That detail comes from the text."}, {"k": "w_narr", "p": "Which word tells what happened first?", "x": "______, I put on my boots. Then I jumped in a puddle.", "c": ["First", "Last", "Then", "Next"], "a": 0, "w": "First tells the event that happens at the start."}, {"k": "w_narr", "p": "Which time word fits best?", "x": "First, we got on the bus. Next, we rode to the zoo. ______, we saw the lions.", "c": ["Last", "First", "Next", "Before"], "a": 0, "w": "Last tells the final event in a story."}, {"k": "w_narr", "p": "Which event comes next?", "x": "First, I woke up. Next, I made eggs.", "c": ["Then, I ate my eggs.", "Last night, I had a dream.", "First, I woke up.", "I like to swim."], "a": 0, "w": "After making eggs, you eat them. That is the next event."}, {"k": "w_narr", "p": "Which sentence is the best ending?", "x": "We went to the beach. We dug in the sand. Then we swam in the waves.", "c": ["We went home happy and tired.", "First, we got in the car.", "Next, we found a shell.", "The sand was hot."], "a": 0, "w": "An ending tells how the story wraps up."}, {"k": "w_narr", "p": "Which sentence adds a detail to the story?", "x": "I got a new puppy. We played ball in the yard.", "c": ["The puppy had a wet, black nose.", "The sun is a star.", "My shoes are new.", "Fish swim in water."], "a": 0, "w": "This detail tells more about the puppy in the story."}, {"k": "w_narr", "p": "Which story has events in order?", "c": ["I planted a seed. It grew. I picked a flower.", "I picked a flower. It grew. I planted a seed.", "It grew. I picked a flower. I planted a seed.", "I picked a flower. I planted a seed. It grew."], "a": 0, "w": "A seed is planted, then it grows, then the flower is picked."}, {"k": "w_narr", "p": "What is a narrative?", "c": ["A story that tells what happened", "A list of foods", "A poster about a sale", "A map of a town"], "a": 0, "w": "A narrative tells a story with events in order."}, {"k": "w_narr", "p": "Which sentence tells the end of the story?", "c": ["At last, Mom found the lost cat.", "One day, the cat ran away.", "We looked under the bed.", "Then we looked in the yard."], "a": 0, "w": "At last tells the final event. The problem gets fixed."}, {"k": "w_narr", "p": "Which time word fits the blank?", "x": "First, Jen made a snowman. ______, she gave it a hat. Last, she went inside.", "c": ["Then", "Last", "First", "Once"], "a": 0, "w": "Then shows an event in the middle of the story."}, {"k": "w_narr", "p": "Which sentence tells a feeling at the end?", "x": "I got some blocks. I stacked them up high. ______", "c": ["I felt proud of my tower.", "I got some blocks.", "I stacked them up.", "The blocks were red."], "a": 0, "w": "Telling how you felt is a good way to end a story."}, {"k": "w_opinion", "p": "Which sentence tells an opinion?", "c": ["Pizza is the best food.", "Pizza has cheese on top.", "Pizza is baked in an oven.", "Pizza can be cut in slices."], "a": 0, "w": "Best tells what someone thinks. Not everyone agrees, so it is an opinion."}, {"k": "w_opinion", "p": "Which sentence is a fact?", "c": ["A dog has four legs.", "Dogs are the best pets.", "Dogs are cute.", "I think dogs are fun."], "a": 0, "w": "You can check that a dog has four legs. It is true for everyone."}, {"k": "w_opinion", "p": "Which words start an opinion?", "c": ["I think", "Long ago", "One day", "First,"], "a": 0, "w": "I think tells the reader what you believe."}, {"k": "w_opinion", "p": "Which sentence names the book and the opinion?", "c": ["I think Lost Duck is a great book.", "Lost Duck has a duck in it.", "The book has pages.", "I got a book today."], "a": 0, "w": "It names the book and tells what the writer thinks of it."}, {"k": "w_opinion", "p": "Which sentence is a good ending?", "x": "I love fall. I like to jump in the leaves. The air is cool.", "c": ["That is why I love fall!", "Fall is a season.", "First, I woke up.", "Leaves can be red."], "a": 0, "w": "A good ending tells the opinion again."}, {"k": "w_opinion", "p": "Which one is an opinion?", "c": ["Math is the most fun subject.", "Math has numbers.", "We do math at school.", "Two plus two is four."], "a": 0, "w": "Most fun tells how someone feels. Others may not agree."}, {"k": "w_opinion", "p": "Which word shows this is an opinion?", "x": "My favorite color is red.", "c": ["favorite", "My", "is", "red"], "a": 0, "w": "Favorite tells what the writer likes best. That makes it an opinion."}, {"k": "w_opinion", "p": "What should come right after the opinion?", "c": ["A reason", "The end", "A title", "A question"], "a": 0, "w": "A writer gives a reason to tell why they think that."}, {"k": "w_opinion", "p": "Which sentence is a fact about the sun?", "c": ["The sun is hot.", "The sun is pretty.", "Sunny days are the best.", "I love the sun."], "a": 0, "w": "Everyone can agree the sun is hot. That makes it a fact."}, {"k": "w_opinion", "p": "Which sentence states the opinion?", "x": "We go outside at noon. Kids play tag. We eat a snack.", "c": ["Recess is the best part of the day.", "We go outside at noon.", "Kids play tag.", "We eat a snack."], "a": 0, "w": "This sentence tells what the writer thinks. The others tell facts."}, {"k": "w_reasons", "p": "Which reason supports this opinion?", "x": "Opinion: Rabbits make great pets.", "c": ["They are soft and fun to hug.", "They have long ears.", "Some rabbits are brown.", "My bike is blue."], "a": 0, "w": "Soft and fun to hug tells why rabbits make great pets."}, {"k": "w_reasons", "p": "Which reason does NOT support this opinion?", "x": "Opinion: The beach is the most fun place.", "c": ["The sun sets at night.", "You can swim.", "You can build sandcastles.", "You can find shells."], "a": 0, "w": "The sun setting does not tell why the beach is fun."}, {"k": "w_reasons", "p": "Which reason fits best?", "x": "Opinion: I like winter best.", "c": ["You can play in the snow.", "It is a season.", "It comes after fall.", "It has short days."], "a": 0, "w": "Playing in the snow tells why someone likes winter."}, {"k": "w_reasons", "p": "Which word links the opinion and the reason?", "x": "I like apples ______ they are sweet.", "c": ["because", "then", "first", "last"], "a": 0, "w": "Because joins an opinion to its reason."}, {"k": "w_reasons", "p": "Which reason should be left out?", "x": "Opinion: The library is a great place.", "c": ["My sister is six.", "Books teach you new things.", "Books tell fun stories.", "You can take books home."], "a": 0, "w": "My sister being six does not tell why the library is great."}, {"k": "w_reasons", "p": "Which reason supports this opinion?", "x": "Opinion: The zoo is the best trip.", "c": ["You can see tall giraffes.", "The bus is yellow.", "I ate a pear.", "My shirt is green."], "a": 0, "w": "Seeing giraffes is a reason the zoo is a fun trip."}, {"k": "w_reasons", "p": "Which reason tells why soccer is fun?", "x": "Opinion: Soccer is fun to play.", "c": ["You get to run and kick a ball.", "Soccer is a sport.", "A soccer ball is round.", "Soccer has rules."], "a": 0, "w": "Running and kicking is a reason it is fun. The others are just facts."}, {"k": "w_inform", "p": "Which sentence names the topic?", "x": "______ They have hard shells. Some swim in the sea. They lay eggs.", "c": ["Turtles are interesting animals.", "They have hard shells.", "Some swim in the sea.", "They lay eggs."], "a": 0, "w": "It tells what the whole piece is about: turtles."}, {"k": "w_inform", "p": "Which sentence is a fact about cows?", "c": ["Cows give us milk.", "Cows are the best.", "I want a cow.", "Cows are funny."], "a": 0, "w": "Cows giving milk is true. It is a fact, not a feeling."}, {"k": "w_inform", "p": "What is the topic of this writing?", "x": "Rain falls from clouds. Plants need rain to grow. Rain makes puddles.", "c": ["rain", "snow", "sun", "fog"], "a": 0, "w": "Every sentence tells about rain."}, {"k": "w_inform", "p": "Which sentence is the best closing sentence?", "x": "Bees make honey. They help flowers grow. They work all day.", "c": ["Bees are busy helpers!", "Bees fly.", "My mom has a hat.", "First, I ran."], "a": 0, "w": "A closing sentence wraps up and tells about the topic one more time."}, {"k": "w_inform", "p": "Why do writers write to inform?", "c": ["To teach facts about a topic", "To tell a made up story", "To say what they like best", "To make a rhyme"], "a": 0, "w": "Informative writing teaches the reader facts."}, {"k": "w_inform", "p": "Which fact could you add?", "x": "Fire trucks help put out fires. They have ladders. ______", "c": ["Fire trucks carry long hoses.", "I like the color red.", "My dog barks.", "Cats sleep a lot."], "a": 0, "w": "This fact is about fire trucks, the topic."}, {"k": "w_inform", "p": "Which sentence does NOT give a fact?", "c": ["Apples are yummy.", "Apples grow on trees.", "Apples have seeds.", "Apples can be red."], "a": 0, "w": "Yummy is a feeling. The others are facts."}, {"k": "w_inform", "p": "Which is the best topic sentence for a piece about the moon?", "c": ["Let me tell you about the moon.", "I have a ball.", "I saw a dog.", "It is cold."], "a": 0, "w": "This sentence names the topic and gets the reader ready."}, {"k": "w_inform", "p": "Which sentence ends this piece?", "x": "Penguins are birds. They cannot fly. Penguins can swim. Penguins eat fish.", "c": ["Now you know about penguins!", "Penguins can swim.", "Penguins eat fish.", "Penguins are birds."], "a": 0, "w": "The closing sentence wraps up the whole piece."}, {"k": "w_inform", "p": "Which one is informative writing?", "c": ["Fish breathe with gills.", "Once a fish had a hat.", "Fish are the best pets.", "Swim, fish, swim, swim!"], "a": 0, "w": "It gives a true fact about fish."}, {"k": "w_facts", "p": "Which detail fits this topic?", "x": "Topic: Frogs", "c": ["Frogs can jump far.", "My bike is red.", "Cake is sweet.", "It is Monday."], "a": 0, "w": "It tells about frogs. The others do not."}, {"k": "w_facts", "p": "Which sentence does NOT belong?", "x": "Trees have roots. Trees give us shade. I like my red shoes. Birds build nests in trees.", "c": ["I like my red shoes.", "Trees give us shade.", "Birds build nests in trees.", "Trees have roots."], "a": 0, "w": "All the other sentences are about trees."}, {"k": "w_facts", "p": "Which fact tells about the topic?", "x": "Topic: Mail carriers", "c": ["Mail carriers bring letters.", "Fish swim in water.", "I have a cat.", "Snow is cold."], "a": 0, "w": "It tells about mail carriers. That is the topic."}, {"k": "w_facts", "p": "Which detail could you add?", "x": "Monkeys swing in trees. They eat fruit. ______", "c": ["Their tails help them climb.", "My mom likes tea.", "Cars go fast.", "I have a pen."], "a": 0, "w": "This is another fact about monkeys."}, {"k": "w_facts", "p": "Which fact is about snakes?", "c": ["Snakes have no legs.", "Dogs wag their tails.", "Cats have soft fur.", "Ducks can quack."], "a": 0, "w": "Only this fact tells about snakes."}, {"k": "w_facts", "p": "Which sentence should be left out?", "x": "Topic: How seeds grow", "c": ["My dad has a truck.", "Seeds need water.", "Seeds need sun.", "Seeds grow into plants."], "a": 0, "w": "A truck is not about seeds."}, {"k": "w_facts", "p": "Which detail tells more about the main idea?", "x": "Main idea: We wear warm clothes in winter.", "c": ["Gloves keep your hands warm.", "Summer is hot.", "I like to swim.", "Grass is green."], "a": 0, "w": "Gloves help you stay warm in winter."}, {"k": "w_facts", "p": "Which detail does NOT tell about the topic?", "x": "Topic: Bats", "c": ["I ate a snack.", "Bats can fly.", "Bats sleep in the day.", "Bats eat bugs."], "a": 0, "w": "Eating a snack is not a fact about bats."}, {"k": "w_facts", "p": "Which fact fits with these facts?", "x": "Whales swim in the ocean. Whales are very big.", "c": ["Whales breathe air.", "My cup is blue.", "Ants are small.", "I like hats."], "a": 0, "w": "All of these facts are about whales."}, {"k": "w_howto", "p": "Which step comes first?", "x": "How to Make a Jam Sandwich", "c": ["Get bread.", "Eat it.", "Put the jam on.", "Cut it in half."], "a": 0, "w": "You need bread before you can add jam."}, {"k": "w_howto", "p": "Which time word fits?", "x": "First, get a cup. ______, fill it with water. Last, drink it.", "c": ["Next", "First", "Last", "Finally"], "a": 0, "w": "Next tells a step in the middle."}, {"k": "w_howto", "p": "Which one is a material you need?", "x": "How to Wash Your Hands", "c": ["soap", "a kite", "a hat", "a book"], "a": 0, "w": "You need soap to wash your hands."}, {"k": "w_howto", "p": "Which step is last?", "x": "How to Plant a Seed", "c": ["Water the seed.", "Dig a hole.", "Get a seed.", "Put the seed in."], "a": 0, "w": "You water the seed after it is in the dirt."}, {"k": "w_howto", "p": "Which steps are in order?", "x": "How to Brush Your Teeth", "c": ["Get a brush. Add paste. Brush.", "Brush. Add paste. Get a brush.", "Add paste. Brush. Get a brush.", "Brush. Get a brush. Add paste."], "a": 0, "w": "You get the brush, add paste, and then brush your teeth."}, {"k": "w_howto", "p": "Which is NOT a material for this?", "x": "How to Draw a Picture", "c": ["a spoon", "paper", "crayons", "a pencil"], "a": 0, "w": "You do not need a spoon to draw a picture."}, {"k": "w_research", "p": "Which question fits a report on bears?", "c": ["What do bears eat?", "What is my dog's name?", "When is lunch?", "Who has a red cap?"], "a": 0, "w": "This question asks about bears, so it fits the report."}, {"k": "w_research", "p": "Which fact answers the question?", "x": "Question: How many legs do spiders have?\nText: Spiders spin webs. Spiders have eight legs. They eat bugs.", "c": ["Spiders have eight legs.", "Spiders spin webs.", "Spiders eat bugs.", "Spiders can be small."], "a": 0, "w": "The question asks how many legs. The text says eight."}, {"k": "w_research", "p": "What does this caption tell you?", "x": "Caption: A bee drinks from a flower.", "c": ["Bees drink from flowers.", "Bees sleep in trees.", "Bees swim in ponds.", "Bees eat bread."], "a": 0, "w": "The caption says the bee is drinking from a flower."}, {"k": "w_research", "p": "Where could you find facts about the moon?", "c": ["a book about space", "a cookbook", "a book about cats", "a book about pets"], "a": 0, "w": "A book about space would have facts about the moon."}, {"k": "w_organize", "p": "Which fact goes in the group \"What Cats Eat\"?", "c": ["Cats eat fish.", "Cats have whiskers.", "Cats nap a lot.", "Cats have tails."], "a": 0, "w": "Fish is a food, so it goes in that group."}, {"k": "w_organize", "p": "Which group does this fact go in?", "x": "Fact: Some fish make their homes in ponds.", "c": ["Fish Homes", "What Fish Eat", "How Fish Look", "How Fish Move"], "a": 0, "w": "A pond is a home for fish. This fact tells about fish homes."}, {"k": "w_organize", "p": "Which idea should come first?", "x": "Plan: How a Flower Grows", "c": ["Plant the seed.", "Pick the flower.", "See the bud open.", "Water the plant."], "a": 0, "w": "You plant the seed before anything else can happen."}, {"k": "w_organize", "p": "Which fact does NOT belong in this group?", "x": "Group: What Birds Eat", "c": ["Birds lay eggs.", "Birds eat seeds.", "Birds eat worms.", "Birds eat bugs."], "a": 0, "w": "Laying eggs is not about food."}, {"k": "w_revise", "p": "Which word makes the sentence stronger?", "x": "I have a ______ dog.", "c": ["fluffy", "the", "is", "a"], "a": 0, "w": "Fluffy tells what the dog looks like."}, {"k": "w_revise", "p": "Which sentence has more detail?", "c": ["The big brown bear ate fish.", "The bear ate.", "A bear.", "It ate."], "a": 0, "w": "Big, brown, and fish tell more about the bear and what it ate."}, {"k": "w_revise", "p": "Tap the describing word.", "c": ["The", "tall", "tree", "grew."], "a": 1, "t": "tap", "w": "Tall tells what the tree is like."}, {"k": "w_revise", "p": "Which detail could you add?", "x": "I played tag ______ at the park.", "c": ["with my sister", "is", "the", "and"], "a": 0, "w": "With my sister tells who you played with."}, {"k": "w_revise", "p": "Which is the best describing word for snow?", "x": "We played in the ______ snow.", "c": ["cold", "hot", "loud", "sour"], "a": 0, "w": "Snow feels cold. That word fits."}, {"k": "w_revise", "p": "Which sentence tells where?", "c": ["The cat sat on the mat.", "The cat sat.", "The cat is gray.", "The cat ate."], "a": 0, "w": "On the mat tells where the cat sat."}, {"k": "w_revise", "p": "Tap the word that tells how many.", "c": ["Three", "ducks", "swam", "fast."], "a": 0, "t": "tap", "w": "Three tells how many ducks there were."}, {"k": "w_revise", "p": "Which word tells how the cake tastes?", "x": "The cake was ______.", "c": ["sweet", "round", "big", "pink"], "a": 0, "w": "Sweet is a taste word. The others tell how it looks."}, {"k": "w_revise", "p": "Which change makes this sentence better?", "x": "I ate an apple.", "c": ["I ate a crunchy red apple.", "I ate.", "Ate an apple.", "Apple."], "a": 0, "w": "Crunchy and red help the reader picture the apple."}, {"k": "w_revise", "p": "Which word tells how the car moved?", "x": "The car went ______ down the road.", "c": ["fast", "blue", "car", "the"], "a": 0, "w": "Fast tells how the car went."}, {"k": "w_edit", "p": "Which sentence is written correctly?", "c": ["We went to the zoo.", "we went to the zoo.", "We went to the zoo", "we went to the zoo"], "a": 0, "w": "A sentence starts with a capital letter and ends with a period."}, {"k": "w_edit", "p": "Which word needs a capital letter?", "c": ["sam", "has", "a", "dog."], "a": 0, "t": "tap", "w": "Names start with a capital letter. Sam is a name."}, {"k": "w_edit", "p": "Which end mark goes at the end?", "x": "Where is my hat", "c": ["?", ".", "!", ","], "a": 0, "w": "The sentence asks something, so it needs a question mark."}, {"k": "w_edit", "p": "Which word is spelled right?", "c": ["cat", "kat", "catt", "cta"], "a": 0, "w": "The word cat is spelled c, a, t."}, {"k": "w_edit", "p": "Tap the word that is spelled wrong.", "c": ["The", "dog", "can", "rnu."], "a": 3, "t": "tap", "w": "Run is spelled r, u, n."}, {"k": "w_edit", "p": "How should this sentence start?", "x": "______ mom is nice.", "c": ["My", "my", "MY", "mY"], "a": 0, "w": "The first word of a sentence starts with a capital letter."}, {"k": "w_edit", "p": "What is missing?", "x": "I like to swim", "c": ["a period at the end", "a capital at the start", "a word", "a name"], "a": 0, "w": "A telling sentence needs a period at the end."}, {"k": "w_edit", "p": "Which sentence is written correctly?", "c": ["I see a big frog.", "i see a big frog.", "I see a big frog", "i see a big frog"], "a": 0, "w": "I is always a capital. The sentence ends with a period."}, {"k": "w_edit", "p": "Which word is spelled right?", "x": "I have a pet ______.", "c": ["fish", "fihs", "fsh", "fich"], "a": 0, "w": "Fish is spelled f, i, s, h."}, {"k": "w_edit", "p": "Which end mark shows strong feeling here?", "x": "Look out, a big wave", "c": ["!", ".", "?", ","], "a": 0, "w": "An exclamation point shows strong feeling, like a shout."}, {"k": "w_visual", "p": "Which picture fits this writing?", "x": "My cat sleeps on my bed all day.", "c": ["a cat asleep on a bed", "a cat in a tree", "a dog in the rain", "a fish in a bowl"], "a": 0, "w": "The writing says the cat sleeps on the bed."}, {"k": "w_visual", "p": "Which label fits this part of the bird?", "x": "The picture shows a bird. An arrow points to the part it flaps to fly.", "c": ["wing", "leg", "beak", "tail"], "a": 0, "w": "Birds flap their wings to fly."}, {"k": "w_visual", "p": "Which caption fits the photo?", "x": "The photo shows a green frog on a lily pad in a pond.", "c": ["A frog sits on a lily pad.", "A frog eats a cake.", "A bird flies up.", "A cat naps."], "a": 0, "w": "The caption should tell what the photo shows."}, {"k": "w_visual", "p": "Which drawing would help show this step?", "x": "Step 2: Put your hands under the water.", "c": ["hands under the water", "a car on a road", "a pizza in a box", "a moon in the sky"], "a": 0, "w": "The step is about washing hands, so the drawing should show that."}, {"k": "w_visual", "p": "Why do writers add labels to a drawing?", "c": ["To name the parts", "To make it longer", "To add a rhyme", "To hide the parts"], "a": 0, "w": "Labels name the parts so the reader knows what they are."}, {"k": "w_visual", "p": "Which picture would help this report?", "x": "Whales are the biggest animals in the sea.", "c": ["a photo of a big whale", "a photo of a bike", "a drawing of a cake", "a photo of a shoe"], "a": 0, "w": "The report is about whales, so a whale photo helps."}, {"k": "w_visual", "p": "Which caption fits this drawing?", "x": "The drawing shows two kids next to a snowman with a hat.", "c": ["We made a snowman!", "We went to the beach!", "I lost my tooth!", "We ate pie!"], "a": 0, "w": "The drawing shows a snowman, so the caption should tell about it."}, {"k": "w_visual", "p": "Which label goes on the part the plant drinks with?", "x": "The drawing shows a plant. An arrow points to the part under the dirt.", "c": ["roots", "flower", "leaf", "stem"], "a": 0, "w": "Roots take in water from the dirt."}, {"k": "w_sensepoem", "p": "Which sense word fits this line?", "x": "I hear the leaves go ______.", "c": ["crunch", "pink", "soft", "sweet"], "a": 0, "w": "Crunch is a sound. The line is about what you hear."}, {"k": "w_sensepoem", "p": "Which line tells what you smell?", "c": ["I smell hot bread.", "I see the red sun.", "I hear a bell ring.", "I touch a soft cat."], "a": 0, "w": "Smell is the sense that uses your nose."}, {"k": "w_sensepoem", "p": "Which word tells how it feels to touch?", "x": "The baby chick is ______.", "c": ["fuzzy", "loud", "yellow", "salty"], "a": 0, "w": "Fuzzy tells how something feels on your skin."}, {"k": "w_sensepoem", "p": "Which sense does this line use?", "x": "The lemon is sour on my tongue.", "c": ["taste", "sight", "hearing", "touch"], "a": 0, "w": "Sour is how lemons taste on your tongue."}, {"k": "w_narrpoem", "p": "Which line comes next?", "x": "A little pup ran out to play.\nIt chased a ball and dug all day.\nThe pup was tired at end of day.", "c": ["Then it went to sleep.", "One day I saw a pup.", "It ran out to play.", "The pup was born."], "a": 0, "w": "The pup played, then got tired, then went to sleep."}, {"k": "w_narrpoem", "p": "What does a narrative poem do?", "c": ["It tells a short story.", "It lists foods to buy.", "It tells how to cook.", "It names all the states."], "a": 0, "w": "A narrative poem tells a story with events in order."}, {"k": "w_narrpoem", "p": "Which line should come first?", "x": "This poem tells how a flower grew.", "c": ["A seed was in the ground.", "The flower bloomed so tall.", "The sprout grew up and up.", "It got sun and rain."], "a": 0, "w": "A story about a flower starts with the seed."}, {"k": "w_narrpoem", "p": "Which line ends the poem?", "x": "A boat set out to sea.\nIt sailed so far away.\n______", "c": ["And then the boat came home.", "A boat set out to sea.", "The waves began to splash.", "The boat sailed far away."], "a": 0, "w": "Coming home tells how the trip ended."}, {"k": "w_acrostic", "p": "Which line goes first in this SUN poem?", "x": "______\nUp in the sky\nNice and warm", "c": ["Shines so bright", "Up in the sky", "Nice and warm", "Hot all day"], "a": 0, "w": "SUN starts with S, so the first line starts with S."}, {"k": "w_acrostic", "p": "Which line fits the letter D?", "x": "Poem: DOG", "c": ["Digs in the yard", "Barks at cats", "Eats a bone", "Runs all day"], "a": 0, "w": "The line must start with D and tell about a dog."}, {"k": "w_acrostic", "p": "What word does this poem spell?", "x": "Curls up in my lap\nAlways purring\nTakes long naps", "c": ["CAT", "COT", "CUT", "ACT"], "a": 0, "w": "The first letters are C, A, T. They spell CAT."}, {"k": "w_acrostic", "p": "Which line fits the letter R for RAIN?", "x": "Poem: RAIN", "c": ["Rolls down the window", "Sunny and hot", "Leaves are red", "Big blue sky"], "a": 0, "w": "It starts with R and tells about rain."}, {"k": "w_kinds", "p": "What kind of writing tells facts about a topic?", "c": ["informative", "narrative", "opinion", "poem"], "a": 0, "w": "Informative writing teaches facts."}, {"k": "w_kinds", "p": "What kind of writing is this?", "x": "I think dogs are the best pets because they love to play.", "c": ["opinion", "narrative", "informative", "poem"], "a": 0, "w": "Best and the reason tell what the writer thinks."}, {"k": "w_kinds", "p": "What kind of writing is this?", "x": "One day, I went to the park. First, I went down the slide. Then I went home.", "c": ["narrative", "opinion", "informative", "how to"], "a": 0, "w": "It tells a story about what happened, with events in order."}, {"k": "w_kinds", "p": "Which is a poem?", "c": ["Buzz, buzz, bee,\nUp in the tree.", "Bees make honey.", "I think bees are great.", "First, the bee flew."], "a": 0, "w": "Poems are often written in short lines and may rhyme."}, {"k": "c_askq", "p": "Where did Ben and his mom go?", "x": "Ben and his mom went to the farm. They fed the goats. Then they picked red apples. Ben gave one apple to a horse.", "c": ["to the farm", "to the zoo", "to the store", "to the park"], "a": 0, "w": "The first sentence says they went to the farm."}, {"k": "c_askq", "p": "Why do ducks stay dry when they swim?", "x": "Ducks have oil on their feathers. The oil keeps water out. This helps ducks stay dry when they swim.", "c": ["Oil keeps water out.", "They swim very fast.", "They stay on land.", "They have long legs."], "a": 0, "w": "The text says the oil on their feathers keeps water out."}, {"k": "c_askq", "p": "Who found Kim's hat?", "x": "Kim lost her hat at recess. She looked by the slide. She looked by the swings. At last, her friend Pat found it under a bench.", "c": ["Pat", "Kim", "the teacher", "Kim's mom"], "a": 0, "w": "The last sentence says her friend Pat found it."}, {"k": "c_askq", "p": "How does a spider catch bugs?", "x": "A spider makes a web with silk. Bugs fly into the web and get stuck. Then the spider eats them.", "c": ["with a web of silk", "with its long tail", "by digging a hole", "by swimming fast"], "a": 0, "w": "Bugs fly into the web and get stuck."}, {"k": "c_askq", "p": "When does Mr. Lee's class have art?", "x": "Every Friday, Mr. Lee's class has art. On Monday, they have music. Today the class painted pictures of fish.", "c": ["on Friday", "on Monday", "on Sunday", "every day"], "a": 0, "w": "The text says the class has art every Friday."}, {"k": "c_askq", "p": "What do sea turtles dig?", "x": "Sea turtles lay eggs on the beach. They dig a hole in the sand. They lay the eggs in the hole. Then they cover them up.", "c": ["a hole in the sand", "a cave in the rocks", "a nest in a tree", "a tunnel in the mud"], "a": 0, "w": "The text says sea turtles dig a hole in the sand."}, {"k": "c_askq", "p": "Which question does this story answer?", "x": "Max made a card for his grandpa. He drew a big green truck on it. Grandpa loves trucks. Max gave him the card at lunch.", "c": ["What did Max draw?", "How old is Grandpa?", "Where does Grandpa work?", "What did they eat?"], "a": 0, "w": "The story tells that Max drew a big green truck."}, {"k": "c_askq", "p": "Why do bears eat a lot in the fall?", "x": "Bears eat a lot in the fall. They need to get fat. In winter, they sleep in a den for a long time.", "c": ["They need to get fat.", "They like to play.", "It is too hot.", "They want to swim."], "a": 0, "w": "The text says bears need to get fat before winter."}, {"k": "c_askq", "p": "How did Rosa help her dad?", "x": "Rosa wanted to help her dad. She set the table. She put out four plates and four cups. Then she called everyone to eat.", "c": ["She set the table.", "She washed the car.", "She made the bed.", "She fed the dog."], "a": 0, "w": "The text says Rosa set the table with plates and cups."}, {"k": "c_askq", "p": "Where does a cactus keep water?", "x": "A cactus grows in the desert. It does not rain much there. The cactus keeps water inside its thick stem.", "c": ["in its thick stem", "in its sharp spines", "in its flowers", "in the sand"], "a": 0, "w": "The last sentence says the cactus keeps water in its thick stem."}, {"k": "c_main", "p": "What is the main topic?", "x": "Cats can do many things. They can climb trees. They can jump high. They can see in dim light.", "c": ["what cats can do", "how trees grow", "what dogs eat", "where cats sleep"], "a": 0, "w": "Every sentence tells something cats can do."}, {"k": "c_main", "p": "What is this text mostly about?", "x": "Rain is good for Earth. It helps plants grow. It fills ponds and lakes. Animals drink the water.", "c": ["why rain is good", "how to make a pond", "why plants are green", "what animals eat"], "a": 0, "w": "The text tells ways that rain is good for Earth."}, {"k": "c_main", "p": "Which is a key detail from the text?", "x": "Fire trucks help in many ways. They carry long hoses. They have tall ladders. They bring firefighters fast.", "c": ["They have tall ladders.", "They sell ice cream.", "They are fun to draw.", "They park at the zoo."], "a": 0, "w": "The text tells that fire trucks have tall ladders."}, {"k": "c_main", "p": "Which sentence tells the main topic?", "x": "Bees are busy. They fly from flower to flower. They drink nectar. They make honey in the hive.", "c": ["Bees are busy.", "They drink nectar.", "They make honey in the hive.", "They fly from flower to flower."], "a": 0, "w": "The first sentence tells what the whole text is about. The rest are details."}, {"k": "c_main", "p": "Who is this text mostly about?", "x": "Penguins are birds, but they cannot fly. They use their wings to swim. They dive deep to catch fish.", "c": ["penguins", "fish", "flying birds", "whales"], "a": 0, "w": "All the sentences tell about penguins."}, {"k": "c_main", "p": "Which detail is in the text?", "x": "Trees give us many things. We get wood from trees. We get apples and nuts from trees. Trees also give us shade.", "c": ["We get wood from trees.", "Trees grow very fast.", "Birds make nests in trees.", "Trees lose leaves in fall."], "a": 0, "w": "The text says we get wood from trees. The others are not in this text."}, {"k": "c_main", "p": "What are the key details about?", "x": "A farm has many animals. Cows give milk. Hens lay eggs. Sheep grow wool.", "c": ["what farm animals give", "how to drive a tractor", "where cows sleep", "what sheep eat"], "a": 0, "w": "Each detail tells something a farm animal gives us."}, {"k": "c_main", "p": "What is the main topic?", "x": "The library is a great place. You can borrow books. You can use computers. You can hear stories.", "c": ["the library", "computers", "a bookstore", "a story"], "a": 0, "w": "All the details tell what you can do at the library."}, {"k": "c_main", "p": "Which tells the key details in order?", "x": "Frogs start as eggs in a pond. The eggs hatch into tadpoles. Tadpoles grow legs. Then they become frogs.", "c": ["Eggs turn into tadpoles, then frogs.", "Frogs eat bugs and flies.", "Ponds are wet and cold.", "Frogs turn into tadpoles."], "a": 0, "w": "The text tells how eggs become tadpoles and then frogs."}, {"k": "c_main", "p": "What is this text mostly about?", "x": "Snow is fun in winter. Kids build snowmen. They slide down hills on sleds. They make snow angels.", "c": ["fun in the snow", "how snow melts", "summer games", "how to make a sled"], "a": 0, "w": "Every detail tells a fun thing to do in the snow."}, {"k": "c_connect", "p": "What happens right after the seed gets water?", "x": "First, the seed gets water. Next, a root grows down. Then a stem grows up. Last, leaves open.", "c": ["A root grows down.", "The leaves open.", "A stem grows up.", "A flower blooms."], "a": 0, "w": "The word next tells that the root grows right after the seed gets water."}, {"k": "c_connect", "p": "Why did the snowman melt?", "x": "The sun came out after the snow. It got warm. The snowman began to melt.", "c": ["It got warm.", "It got dark.", "It snowed more.", "A dog ran by."], "a": 0, "w": "The sun made it warm, and warm air melts snow."}, {"k": "c_connect", "p": "What do you do last?", "x": "To brush your teeth, first put paste on the brush. Next, brush all your teeth. Last, rinse your mouth.", "c": ["rinse your mouth", "put on the paste", "brush your teeth", "get a new brush"], "a": 0, "w": "The word last tells the final step: rinse your mouth."}, {"k": "c_connect", "p": "What happens before the caterpillar makes a chrysalis?", "x": "A caterpillar eats lots of leaves. It grows big. Then it makes a chrysalis. Later, a butterfly comes out.", "c": ["It eats and grows big.", "A butterfly comes out.", "It lays eggs.", "It flies away."], "a": 0, "w": "The caterpillar eats and grows big. Then it makes a chrysalis."}, {"k": "c_connect", "p": "Why did the plant look weak?", "x": "Plants need light. Jen put her plant in a dark closet. After a week, the plant looked weak and pale.", "c": ["It did not get light.", "It got too much water.", "It was too big.", "It was outside."], "a": 0, "w": "Plants need light. The dark closet had no light."}, {"k": "c_connect", "p": "What happens when bees visit the next flower?", "x": "Bees visit flowers to drink nectar. Pollen sticks to their bodies. When they visit the next flower, the pollen rubs off.", "c": ["The pollen rubs off.", "They make a nest.", "The flower closes.", "They go to sleep."], "a": 0, "w": "Pollen sticks to bees at one flower and rubs off at the next."}, {"k": "c_connect", "p": "Why do many birds fly south?", "x": "In the fall, the days get cooler. Many birds fly south. They go where it is warm and there is more food.", "c": ["to find warmth and food", "to find snow", "to build dams", "to sleep all winter"], "a": 0, "w": "The text says birds go where it is warm and there is more food."}, {"k": "c_connect", "p": "How are a letter by horse and an email alike?", "x": "Long ago, people sent letters by horse. It took many days. Today, we can send an email in a few seconds.", "c": ["Both send messages.", "Both use horses.", "Both take many days.", "Both use a computer."], "a": 0, "w": "Letters and emails both send messages. One is slow and one is fast."}, {"k": "c_connect", "p": "What did Mom do after she poured the mix?", "x": "Mom mixed flour, eggs, and milk. She poured the mix into a pan. She baked it. Then we ate warm muffins.", "c": ["She baked it.", "She mixed the flour.", "She cracked the eggs.", "She washed the pan."], "a": 0, "w": "After Mom poured the mix into the pan, she baked it."}, {"k": "c_connect", "p": "What made the cars stop?", "x": "A storm knocked down a big tree. The tree fell across the road. Cars could not get by until workers cut it up.", "c": ["A tree was across the road.", "The workers were late.", "The cars ran out of gas.", "The road was too wet."], "a": 0, "w": "The storm made a tree fall across the road, so cars could not pass."}, {"k": "c_two", "p": "How are the two texts alike?", "x": [{"h": "Text 1", "t": "Owls hunt at night. They have big eyes that help them see in the dark."}, {"h": "Text 2", "t": "Owls have soft feathers. They can fly without making a sound."}], "c": ["Both are about owls.", "Both tell about eyes.", "Both tell about feathers.", "Both are about bats."], "a": 0, "w": "Both texts are about owls. One tells about eyes, and one tells about feathers."}, {"k": "c_two", "p": "How are the two texts different?", "x": [{"h": "Text 1", "t": "Dogs make good pets. They like to play fetch and go on walks."}, {"h": "Text 2", "t": "Fish make good pets. They are quiet and do not need walks."}], "c": ["They tell about different pets.", "Only one tells about pets.", "Both tell about cats.", "Both say pets need walks."], "a": 0, "w": "Text 1 is about dogs. Text 2 is about fish."}, {"k": "c_two", "p": "What does Text 2 tell that Text 1 does not?", "x": [{"h": "Text 1", "t": "Apples grow on trees. They can be red, green, or yellow."}, {"h": "Text 2", "t": "Apples grow on trees. In the fall, people pick them and bake pies."}], "c": ["what people make with apples", "that apples grow on trees", "what colors apples are", "how big apples are"], "a": 0, "w": "Only Text 2 tells that people bake pies with apples."}, {"k": "c_two", "p": "What does only Text 2 tell?", "x": [{"h": "Text 1", "t": "Lions rest for most of the day. They often hunt when it gets cool."}, {"h": "Text 2", "t": "Lions stay in groups called prides. A pride hunts together."}], "c": ["Lions stay in groups.", "Lions rest a lot.", "Lions hunt when it is cool.", "Lions have manes."], "a": 0, "w": "Only Text 2 tells that lions stay in groups called prides."}, {"k": "c_two", "p": "How are the two texts alike?", "x": [{"h": "Text 1", "t": "A firefighter puts out fires. She wears a helmet and a heavy coat."}, {"h": "Text 2", "t": "A doctor helps sick people. She listens to your heart."}], "c": ["Both tell about helpers.", "Both tell about fires.", "Both tell about doctors.", "Both tell about coats."], "a": 0, "w": "A firefighter and a doctor are both community helpers."}, {"k": "c_two", "p": "Which fact is in Text 1?", "x": [{"h": "Text 1", "t": "The moon goes around Earth. It looks like it changes shape."}, {"h": "Text 2", "t": "The moon has no air. People who went there wore space suits."}], "c": ["The moon goes around Earth.", "The moon has no air.", "People wore space suits.", "The moon is very hot."], "a": 0, "w": "Text 1 says the moon goes around Earth. The air fact is in Text 2."}, {"k": "c_two", "p": "What topic do both texts share?", "x": [{"h": "Text 1", "t": "Spring brings rain. Flowers start to grow."}, {"h": "Text 2", "t": "In spring, baby birds hatch. Trees grow new leaves."}], "c": ["spring", "winter", "rain", "birds"], "a": 0, "w": "Both texts tell about spring. Rain and birds are in only one text each."}, {"k": "c_two", "p": "How is Text 2 different from Text 1?", "x": [{"h": "Text 1", "t": "Hens lay eggs. A farmer collects them each morning."}, {"h": "Text 2", "t": "Some eggs hatch into chicks. The hen sits on them to keep them warm."}], "c": ["It tells about eggs that hatch.", "It tells who collects eggs.", "It is about cows.", "It does not tell about eggs."], "a": 0, "w": "Only Text 2 tells about eggs hatching into chicks."}, {"k": "c_two", "p": "How are the two texts alike?", "x": [{"h": "Text 1", "t": "Trains run on tracks. They can carry many people at once."}, {"h": "Text 2", "t": "Planes fly in the sky. They can carry people far away fast."}], "c": ["Both tell how people travel.", "Both tell about tracks.", "Both tell about the sky.", "Both tell about boats."], "a": 0, "w": "Trains and planes are both ways people travel."}, {"k": "c_two", "p": "Which fact is only in Text 1?", "x": [{"h": "Text 1", "t": "Whales are huge. They swim in the ocean and breathe air."}, {"h": "Text 2", "t": "Some whales sing songs. Other whales can hear them far away."}], "c": ["Whales breathe air.", "Some whales sing songs.", "Whales hear far away.", "Whales eat fish."], "a": 0, "w": "Only Text 1 tells that whales breathe air."}, {"k": "c_retell", "p": "What happened at the beginning?", "x": "Lily planted a seed. Every day she gave it water. One morning, she saw a tiny green sprout. Lily smiled and shouted, \"It grew!\"", "c": ["Lily planted a seed.", "Lily saw a sprout.", "Lily shouted.", "Lily picked a flower."], "a": 0, "w": "The story begins when Lily plants a seed."}, {"k": "c_retell", "p": "What happened in the middle?", "x": "Tom's kite got stuck in a tree. He asked his big sister for help. She climbed up and got it. Tom flew his kite all day.", "c": ["Tom asked his sister for help.", "Tom's kite got stuck.", "Tom flew his kite all day.", "Tom got a new kite."], "a": 0, "w": "First the kite got stuck. In the middle, Tom asked his sister for help."}, {"k": "c_retell", "p": "How does the story end?", "x": "Little Duck lost her red ball. She looked in the reeds. She looked under a log. At last, she saw it by a rock and swam to get it.", "c": ["The duck gets her ball.", "The duck looks in the reeds.", "The duck loses her ball.", "The duck looks under a log."], "a": 0, "w": "The words at last show the end. The duck swims to get her ball."}, {"k": "c_retell", "p": "Which tells the story in order?", "x": "Ana woke up late. She ran to get dressed. She grabbed a muffin. She got on the bus just in time.", "c": ["woke up, got dressed, got on bus", "got on bus, woke up, got dressed", "got dressed, got on bus, woke up", "ate a muffin, woke up, got dressed"], "a": 0, "w": "Ana woke up, then got dressed, and last got on the bus."}, {"k": "c_retell", "p": "What happened right after the wave?", "x": "Sam and Jo built a sand castle. A big wave washed it away. Jo was sad. Sam said, \"Let's build a new one!\" They built it far from the water.", "c": ["Jo was sad.", "They went home.", "Sam got a shovel.", "Jo went swimming."], "a": 0, "w": "After the wave washed the castle away, Jo was sad."}, {"k": "c_retell", "p": "What did the class do first?", "x": "The class went on a trip to the zoo. First, they saw the tigers. Next, they fed the goats. Last, they ate lunch by the pond.", "c": ["saw the tigers", "fed the goats", "ate lunch", "went home"], "a": 0, "w": "The word first tells that they saw the tigers first."}, {"k": "c_retell", "p": "Which detail is from the end?", "x": "Bear could not sleep. It was too noisy. Owl hooted. Frog croaked. Then the rain came, and everyone hid. At last, Bear fell asleep.", "c": ["Bear fell asleep.", "Owl hooted.", "Frog croaked.", "Bear could not sleep."], "a": 0, "w": "The words at last show the end. Bear fell asleep."}, {"k": "c_retell", "p": "What did they do before they baked the bread?", "x": "Grandma and Leo baked bread. They mixed the dough. They waited for it to rise. Then they baked it. They ate warm bread with butter.", "c": ["waited for the dough to rise", "ate bread with butter", "went to the store", "washed the dishes"], "a": 0, "w": "They waited for the dough to rise. Then they baked it."}, {"k": "c_retell", "p": "Which is the best retelling?", "x": "Mia's cat ran away. Mia made signs. Her neighbors helped her look. The next day, the cat came home, hungry and happy.", "c": ["The cat ran off, then came home.", "Mia made signs for a bake sale.", "Mia got a new puppy.", "The neighbors lost their cat."], "a": 0, "w": "The cat ran away at the beginning and came home at the end."}, {"k": "c_retell", "p": "What did Pig do after his bath?", "x": "Pig wanted to be clean. He took a bath. Then he saw a big mud puddle. He jumped in! Now Pig was happy and dirty.", "c": ["He jumped in mud.", "He went to bed.", "He ate an apple.", "He took a nap."], "a": 0, "w": "After his bath, Pig saw a mud puddle and jumped in."}, {"k": "c_elements", "p": "What is the setting?", "x": "Kai sat on the beach. Waves splashed on the sand. Gulls flew over the water. Kai dug a hole with his red shovel.", "c": ["a beach", "a farm", "a school", "a forest"], "a": 0, "w": "Sand, waves, and gulls show the story is at a beach."}, {"k": "c_elements", "p": "Which word tells about Nell?", "x": "Nell is a little fox. She is shy, but she is kind. When a bird hurt its wing, Nell brought it berries.", "c": ["kind", "mean", "loud", "lazy"], "a": 0, "w": "The story says Nell is kind. She brings berries to a hurt bird."}, {"k": "c_elements", "p": "When does the story happen?", "x": "It was a snowy night. Dad and Ella sat by the fire. They drank hot cocoa and played a game.", "c": ["on a snowy night", "on a sunny day", "in the morning", "in the summer"], "a": 0, "w": "The first sentence says it was a snowy night."}, {"k": "c_elements", "p": "Who is the main character?", "x": "Rex the dog dug a hole in the yard. He dropped his bone in it. Then he covered it with dirt and wagged his tail.", "c": ["Rex", "a cat", "a bird", "a girl"], "a": 0, "w": "The whole story is about what Rex the dog does."}, {"k": "c_elements", "p": "What is a major event in the story?", "x": "Lucy found a lost puppy at the park. She looked at its tag. She called the number. The owner came and hugged the puppy.", "c": ["Lucy finds a lost puppy.", "Lucy buys a puppy.", "Lucy goes to school.", "Lucy plays on the swings."], "a": 0, "w": "The big event is that Lucy finds a lost puppy and helps it get home."}, {"k": "c_elements", "p": "Where does the story take place?", "x": "Ms. Bell's class was quiet. The children sat at their desks. They wrote in their journals while rain tapped on the window.", "c": ["in a classroom", "at a park", "in a kitchen", "on a bus"], "a": 0, "w": "A class, desks, and journals show the story is in a classroom."}, {"k": "c_elements", "p": "How would you describe Ty?", "x": "Ty wanted to win the race. He ran fast. He tripped and fell. Ty got up and kept going. He did not win, but he finished.", "c": ["He does not give up.", "He is lazy.", "He is mean.", "He is scared."], "a": 0, "w": "Ty fell, but he got up and finished. He does not give up."}, {"k": "c_elements", "p": "Who are the characters?", "x": "Hen and Goat wanted to plant a garden. Hen dug the holes. Goat dropped in the seeds.", "c": ["Hen and Goat", "Hen and Pig", "Goat and Cow", "Duck and Hen"], "a": 0, "w": "The story tells about Hen and Goat planting a garden."}, {"k": "c_elements", "p": "What time of year is it?", "x": "The leaves were red and orange. Jay raked them into a big pile. Then he jumped right in!", "c": ["fall", "spring", "summer", "winter"], "a": 0, "w": "Red and orange leaves to rake are a clue that it is fall."}, {"k": "c_elements", "p": "What does Luna do after she eats?", "x": "Luna the cat was hungry. She meowed at the door. Mom opened a can of food. Luna ate it all and took a nap.", "c": ["She takes a nap.", "She meows.", "She opens a can.", "She goes outside."], "a": 0, "w": "The last sentence says Luna ate it all and took a nap."}, {"k": "c_compchar", "p": "How are Max and Nina alike?", "x": "Max and Nina both went to the pool. Max jumped in the deep end. Nina stayed in the shallow end with her float.", "c": ["Both went to the pool.", "Both jumped in deep.", "Both had floats.", "Both stayed home."], "a": 0, "w": "Both went to the pool, but they did different things there."}, {"k": "c_compchar", "p": "How are Ben and Amy different?", "x": "Ben loves to draw. He draws cars and trains. His sister Amy loves to sing. She sings in the school show.", "c": ["Ben draws, and Amy sings.", "Both love to sing.", "Both love to draw.", "Amy draws cars."], "a": 0, "w": "Ben loves to draw. Amy loves to sing."}, {"k": "c_compchar", "p": "How were their trips different?", "x": "Mouse ran to the garden to find seeds. Snail crawled to the garden too. Mouse got there by lunch. Snail got there at night.", "c": ["Mouse got there first.", "Snail got there first.", "They went to the pond.", "Mouse got lost."], "a": 0, "w": "Mouse got there by lunch. Snail got there at night."}, {"k": "c_compchar", "p": "How did Zoe and Eli feel at first?", "x": "On the first day of school, Zoe felt scared. Her friend Eli felt scared too. By lunch, they both felt happy.", "c": ["Both felt scared.", "Both felt happy.", "Zoe was happy.", "Eli was mad."], "a": 0, "w": "The story says Zoe felt scared and Eli felt scared too."}, {"k": "c_compchar", "p": "How are their homes different?", "x": "Bird built a nest high in a tree. Mole dug a home deep under the ground. Each one was snug and safe.", "c": ["One is high, one is underground.", "Both are in trees.", "Both are under the ground.", "Both are in water."], "a": 0, "w": "Bird's nest is high in a tree. Mole's home is under the ground."}, {"k": "c_compchar", "p": "What did only Kate do?", "x": "Jack went to the beach and built a sand castle. Kate went to the beach and found shells. They both went home tired.", "c": ["found shells", "built a castle", "went home tired", "went to the beach"], "a": 0, "w": "Only Kate found shells. Both went to the beach and went home tired."}, {"k": "c_compchar", "p": "How are Pip's and Tess's adventures alike?", "x": "Pip the puppy got lost in the park. A kind girl helped him. Tess the kitten got lost in the park. A kind boy helped her.", "c": ["Both got lost and got help.", "Both found a ball.", "Both were never lost.", "Both helped a boy."], "a": 0, "w": "Pip and Tess both got lost in the park, and someone kind helped each one."}, {"k": "c_compchar", "p": "How did Lin and Raj get to school?", "x": "Lin rode her bike to school. Raj rode the bus. Both got there on time.", "c": ["Lin biked, and Raj took a bus.", "Both rode bikes.", "Both took the bus.", "Both walked."], "a": 0, "w": "Lin rode her bike. Raj rode the bus."}, {"k": "c_compchar", "p": "How did their stories end differently?", "x": "Fox tried to catch a fish but missed. He felt sad. Bear tried to catch a fish and got one. She felt proud.", "c": ["Fox missed, but Bear got one.", "Both got a fish.", "Both missed.", "Fox got two fish."], "a": 0, "w": "Fox missed and felt sad. Bear got a fish and felt proud."}, {"k": "c_illus", "p": "What does the picture show about the weather?", "x": "Words: \"Sam went outside to play.\"\nPicture: Sam has on a coat, hat, and boots. Snow covers the ground.", "c": ["It is cold and snowy.", "It is hot and sunny.", "It is rainy.", "It is warm."], "a": 0, "w": "The snow and Sam's coat and boots show it is cold and snowy."}, {"k": "c_illus", "p": "How does Ava feel?", "x": "Words: \"Mom gave Ava the gift.\"\nPicture: Ava is smiling and jumping up and down.", "c": ["happy", "sad", "angry", "sleepy"], "a": 0, "w": "The words do not say. Her smile and jumping in the picture show she is happy."}, {"k": "c_illus", "p": "What happened to Leo's tower?", "x": "Words: \"Leo looked at his tower.\"\nPicture: Blocks are all over the floor. Leo is frowning.", "c": ["It fell down.", "It got taller.", "It was painted.", "It was put away."], "a": 0, "w": "Blocks on the floor and Leo's frown show the tower fell."}, {"k": "c_illus", "p": "Where are the children?", "x": "Words: \"The children sat down to eat.\"\nPicture: Kids sit at long tables with lunch trays. A teacher walks by.", "c": ["in a school lunchroom", "at the beach", "on a bus", "in a tent"], "a": 0, "w": "Long tables, lunch trays, and a teacher show a school lunchroom."}, {"k": "c_illus", "p": "When does this happen?", "x": "Words: \"Dad tucked Mia in.\"\nPicture: Mia is in bed. The moon shines in the window.", "c": ["at night", "in the morning", "at lunch", "at recess"], "a": 0, "w": "The moon in the window and Mia in bed show it is night."}, {"k": "c_illus", "p": "What do the words and picture show together?", "x": "Words: \"Gus the dog wanted the ball.\"\nPicture: The ball is on a high shelf. Gus stands on his back legs.", "c": ["Gus can't reach the ball.", "Gus is asleep.", "Gus has the ball.", "Gus is eating."], "a": 0, "w": "The words say Gus wants the ball. The picture shows it is too high."}, {"k": "c_illus", "p": "What do you learn only from the picture?", "x": "Words: \"Pam put on her new shoes.\"\nPicture: Pam's shoes are pink with stars.", "c": ["what her shoes look like", "that she has new shoes", "that her name is Pam", "that she put them on"], "a": 0, "w": "Only the picture shows the shoes are pink with stars."}, {"k": "c_illus", "p": "How does the picture help?", "x": "Words: \"The farmer had a busy day.\"\nPicture: The farmer feeds pigs, milks a cow, and picks corn.", "c": ["It shows what he did.", "It tells his name.", "It shows the night.", "It shows his house."], "a": 0, "w": "The words say busy. The picture shows the jobs he did."}, {"k": "c_illus", "p": "What is happening?", "x": "Words: \"Eva walked into the room.\"\nPicture: Balloons hang everywhere. A cake has six candles. Friends shout and smile.", "c": ["a birthday party", "a school test", "a bedtime story", "a rainy day"], "a": 0, "w": "Balloons, a cake with candles, and happy friends show a birthday party."}, {"k": "c_illus", "p": "What game will Owen play?", "x": "Words: \"Owen was ready for the game.\"\nPicture: Owen holds a bat and wears a batting helmet.", "c": ["baseball", "soccer", "basketball", "tennis"], "a": 0, "w": "A bat and a batting helmet are used in baseball."}, {"k": "c_keyideas", "p": "What key idea do the photo and text show?", "x": "Text: A giraffe has a very long neck. It can eat leaves up high.\nPhoto: A giraffe stretches up to eat from the top of a tall tree.", "c": ["A long neck helps it reach food.", "Giraffes like to run fast.", "Giraffes eat grass on the ground.", "Giraffes sleep in trees."], "a": 0, "w": "The text and photo both show the long neck helps it reach high leaves."}, {"k": "c_keyideas", "p": "How do webbed feet help ducks?", "x": "Text: Ducks have webbed feet.\nPhoto: A duck's foot has skin between the toes. It pushes through the water.", "c": ["They help ducks swim.", "They help ducks fly.", "They help ducks dig.", "They keep ducks warm."], "a": 0, "w": "The photo shows the webbed foot pushing water, which helps a duck swim."}, {"k": "c_keyideas", "p": "What gear keeps firefighters safe?", "x": "Text: Firefighters wear special gear to stay safe.\nPhoto: A firefighter in a helmet, a thick coat, and big boots.", "c": ["a helmet, coat, and boots", "a cap and sneakers", "a scarf and mittens", "a shirt and shorts"], "a": 0, "w": "The text says gear keeps them safe. The photo shows the helmet, coat, and boots."}, {"k": "c_keyideas", "p": "What key idea do the text and photo show?", "x": "Text: A camel can go a long time without water.\nPhoto: A camel walks across dry, sandy land. There is no water in sight.", "c": ["Camels can live in dry places.", "Camels live in snowy places.", "Camels drink lots of rain.", "Camels swim in big lakes."], "a": 0, "w": "The text says camels need little water. The photo shows dry land."}, {"k": "c_keyideas", "p": "What does the photo add to the text?", "x": "Text: Leaves change color in the fall.\nPhoto: A tree has red, orange, and yellow leaves. Some leaves are on the ground.", "c": ["the colors of fall leaves", "why trees grow", "what month it is", "how tall trees get"], "a": 0, "w": "The text says leaves change color. The photo shows the colors."}, {"k": "c_keyideas", "p": "What key idea do they show?", "x": "Text: A beaver has strong teeth.\nPhoto: A beaver chews through a thick tree trunk.", "c": ["Beavers can chew through wood.", "Beavers eat fish.", "Beavers can fly.", "Beavers have soft teeth."], "a": 0, "w": "Strong teeth and the chewed trunk show beavers can chew through wood."}, {"k": "c_keyideas", "p": "What key idea do they show?", "x": "Text: Polar bears have thick fur that keeps them warm.\nPhoto: A polar bear naps on the ice in the snow.", "c": ["Thick fur keeps them warm on ice.", "Polar bears like hot sand.", "Polar bears swim in ponds.", "Polar bears have thin fur."], "a": 0, "w": "The text tells about warm fur. The photo shows the bear on cold ice."}, {"k": "c_keyideas", "p": "How does the crossing guard help?", "x": "Text: A crossing guard helps kids cross the street.\nPhoto: A guard holds up a stop sign. Cars wait while kids walk.", "c": ["stops cars so kids can cross", "drives the school bus", "fixes the road", "teaches a class"], "a": 0, "w": "The photo shows the guard stopping cars so kids can cross safely."}, {"k": "c_keyideas", "p": "What do the photo and text show?", "x": "Text: Some seeds stick to animals.\nPhoto: Prickly seeds are stuck in a dog's fur after a walk.", "c": ["Seeds can ride on animals.", "Seeds grow only in pots.", "Dogs eat seeds.", "Seeds float on water."], "a": 0, "w": "The seeds stick to the dog's fur, so they ride along to new places."}, {"k": "c_pictext", "p": "What do you learn only from the picture?", "x": "Words: A ladybug is a small beetle.\nPicture: A red ladybug with black spots sits on a leaf.", "c": ["its color and spots", "that it is a beetle", "that it is small", "what it eats"], "a": 0, "w": "The words say it is a small beetle. The picture shows red with black spots."}, {"k": "c_pictext", "p": "How are the words and picture alike?", "x": "Words: Moose eat plants that grow in water.\nPicture: A moose stands in a pond, chewing plants.", "c": ["Both show moose eat water plants.", "Both show a moose sleeping.", "Both show a moose in snow.", "Both tell how big a moose is."], "a": 0, "w": "The words and the picture both show a moose eating plants from water."}, {"k": "c_pictext", "p": "What do the words tell that the picture does not?", "x": "Words: A school bus takes kids to school. It has a stop sign on its side.\nPicture: A yellow bus. Kids climb on.", "c": ["It has a stop sign.", "The bus is yellow.", "Kids climb on.", "It has a red door."], "a": 0, "w": "Only the words tell about the stop sign."}, {"k": "c_pictext", "p": "What does the picture show about the beak?", "x": "Words: Hummingbirds drink nectar.\nPicture: A tiny green bird with a long, thin beak sips from a red flower.", "c": ["It is long and thin.", "It is short and fat.", "It is wide and flat.", "It is curved and hooked."], "a": 0, "w": "The words do not tell about the beak. The picture shows it is long and thin."}, {"k": "c_pictext", "p": "What does only the picture show?", "x": "Words: A tadpole grows legs as it gets older.\nPicture: A tadpole with two small back legs and a long tail.", "c": ["The tadpole still has a tail.", "Tadpoles grow legs.", "Tadpoles get older.", "Tadpoles eat plants."], "a": 0, "w": "The words tell about legs. Only the picture shows the long tail."}, {"k": "c_pictext", "p": "What do you learn only from the picture?", "x": "Words: The mail carrier brings letters.\nPicture: A woman in a blue uniform puts letters in a mailbox.", "c": ["She wears a blue uniform.", "Mail carriers bring letters.", "She works on Sundays.", "She drives a truck."], "a": 0, "w": "The words say she brings letters. Only the picture shows her blue uniform."}, {"k": "c_pictext", "p": "How are the words and picture alike?", "x": "Words: Pumpkins grow on vines.\nPicture: Big orange pumpkins sit on the ground with green vines all around.", "c": ["Both show pumpkins on vines.", "Both say pumpkins are orange.", "Both show pumpkins in a store.", "Both show a pumpkin pie."], "a": 0, "w": "Both tell that pumpkins grow on vines. Only the picture shows the color."}, {"k": "c_pictext", "p": "What does the picture add?", "x": "Words: Bats sleep in the day.\nPicture: Bats hang upside down, asleep in a dark cave.", "c": ["how and where bats sleep", "when bats sleep", "what bats eat", "how bats fly"], "a": 0, "w": "The words tell when. The picture shows bats sleep upside down in a cave."}, {"k": "c_features", "p": "What page tells about toads?", "x": "Table of Contents\nFrogs .......... 2\nToads .......... 6\nSnakes ......... 10", "c": ["page 6", "page 2", "page 10", "page 14"], "a": 0, "w": "The table of contents shows Toads start on page 6."}, {"k": "c_features", "p": "What does the caption tell?", "x": "Photo: A koala in a tree.\nCaption: A mother koala carries her baby on her back.", "c": ["where the baby rides", "what koalas eat", "how koalas sleep", "how big koalas get"], "a": 0, "w": "The caption says the baby rides on its mother's back."}, {"k": "c_features", "p": "What is a burrow?", "x": "Glossary\nburrow: a hole an animal digs to make a home\nnest: a home a bird builds", "c": ["a hole an animal digs", "a home a bird builds", "a kind of bird", "a big tree"], "a": 0, "w": "The glossary says a burrow is a hole an animal digs to make a home."}, {"k": "c_features", "p": "What does Maya do at 11:00?", "x": "Time Line: Maya's Day\n8:00 Gets on the bus\n9:00 Math\n11:00 Art\n12:00 Lunch", "c": ["art", "math", "lunch", "ride the bus"], "a": 0, "w": "The time line shows Art at 11:00."}, {"k": "c_features", "p": "What will this part tell about?", "x": "Heading: What Cows Eat\nCows munch on grass and hay. They chew for a long time.", "c": ["what cows eat", "where cows sleep", "how cows run", "what color cows are"], "a": 0, "w": "A heading tells what a part is about. This one says What Cows Eat."}, {"k": "c_features", "p": "What fact is in the sidebar?", "x": "Main text: An octopus swims in the sea. It has eight arms.\nSidebar: Fun Fact! An octopus has three hearts.", "c": ["It has three hearts.", "It has one eye.", "It can fly.", "It has two legs."], "a": 0, "w": "The sidebar box gives the fun fact that an octopus has three hearts."}, {"k": "c_features", "p": "Where would you look to learn about roots?", "x": "Contents\n1. Seeds ........ 3\n2. Roots ........ 7\n3. Leaves ....... 11\n4. Flowers ...... 15", "c": ["page 7", "page 3", "page 11", "page 15"], "a": 0, "w": "The table of contents shows Roots start on page 7."}, {"k": "c_features", "p": "Where is a whale's blowhole?", "x": "Text: A whale breathes through its blowhole.\nGlossary: blowhole: a hole on top of a whale's head for breathing", "c": ["on top of its head", "on its tail", "on its belly", "in its mouth"], "a": 0, "w": "The glossary says the blowhole is on top of a whale's head."}, {"k": "c_features", "p": "When does the chick hatch?", "x": "Time Line: A Chick Grows\nDay 1: The hen sits on her egg.\nDay 21: The chick hatches.", "c": ["on day 21", "on day 1", "on day 2", "on day 12"], "a": 0, "w": "The time line shows the chick hatches on day 21."}, {"k": "c_features", "p": "What does the caption teach?", "x": "Photo: A tall red and white building on a rocky shore.\nCaption: A lighthouse shines a light to help ships stay safe.", "c": ["A lighthouse helps ships.", "A lighthouse is a store.", "Ships are red and white.", "Rocks are tall."], "a": 0, "w": "The caption tells that a lighthouse shines a light to keep ships safe."}, {"k": "c_reasons", "p": "What does the author think?", "x": "Dogs are the best pets. They love to play. They keep you company. They even help keep your home safe.", "c": ["Dogs are the best pets.", "Cats are the best pets.", "Dogs are too loud.", "Pets are a lot of work."], "a": 0, "w": "The first sentence gives the author's opinion. The rest are reasons."}, {"k": "c_reasons", "p": "Which is a reason the author gives?", "x": "Everyone should eat breakfast. It gives you energy. It helps you think in school.", "c": ["It gives you energy.", "It tastes like candy.", "It is fun to cook.", "It takes a long time."], "a": 0, "w": "The author says breakfast gives you energy. That is a reason."}, {"k": "c_reasons", "p": "What is the author's opinion?", "x": "I think spring is the best season. Flowers bloom. Birds sing. It is warm enough to play outside.", "c": ["Spring is the best season.", "Winter is the best season.", "Birds sing too loud.", "Flowers are hard to grow."], "a": 0, "w": "The words I think show the opinion: spring is the best season."}, {"k": "c_reasons", "p": "Why does the author say to wear a helmet?", "x": "Kids should wear helmets when they ride bikes. A helmet keeps your head safe if you fall.", "c": ["It keeps your head safe.", "It looks cool.", "It keeps you warm.", "It makes you fast."], "a": 0, "w": "The reason is that a helmet keeps your head safe."}, {"k": "c_reasons", "p": "Which detail supports the author's point?", "x": "Our town needs a new park. Kids need a safe place to play. Families could have picnics there.", "c": ["Kids need a safe place to play.", "Our town has a big store.", "Picnics are messy.", "Parks are hard to build."], "a": 0, "w": "A safe place to play is a reason the town needs a park."}, {"k": "c_reasons", "p": "What is the author's point?", "x": "Libraries are great places. You can get books for free. You can find quiet spots to learn.", "c": ["Libraries are great places.", "Books cost too much.", "Libraries are too quiet.", "Stores are better than libraries."], "a": 0, "w": "The author says libraries are great and gives reasons why."}, {"k": "c_reasons", "p": "How many reasons does the author give?", "x": "We should plant more trees. Trees give us shade. They clean the air. Birds make nests in them.", "c": ["three", "one", "two", "four"], "a": 0, "w": "The reasons are shade, clean air, and nests for birds. That is three."}, {"k": "c_reasons", "p": "Which reason supports the opinion?", "x": "Cats make great pets. They are quiet. They clean themselves. They do not need to go on walks.", "c": ["They clean themselves.", "They bark loudly.", "They need long walks.", "They eat a lot."], "a": 0, "w": "The author says cats clean themselves. That is one reason they are great pets."}, {"k": "c_narrator", "p": "Who is telling this story?", "x": "I ran to the bus stop. My bag bounced on my back. I made it just in time!", "c": ["the kid who ran", "the bus driver", "the kid's teacher", "someone not in the story"], "a": 0, "w": "The words I and my show the kid who ran is telling it."}, {"k": "c_narrator", "p": "Who is telling this story?", "x": "Pam went to the store. She got milk and eggs. She paid and walked home.", "c": ["someone not in the story", "Pam", "the store clerk", "Pam's dad"], "a": 0, "w": "The story uses she, not I. Someone outside the story is telling it."}, {"k": "c_narrator", "p": "Which clue words show who is telling?", "x": "My name is Zara. Today I lost my first tooth! I put it under my pillow.", "c": ["my and I", "she and her", "he and him", "they and them"], "a": 0, "w": "The words my and I show Zara is telling her own story."}, {"k": "c_narrator", "p": "Who is telling this story?", "x": "The puppy chased its tail. It spun around and around. Then it flopped down for a nap.", "c": ["someone not in the story", "the puppy", "the puppy's owner", "a cat in the story"], "a": 0, "w": "The story uses it, not I. So someone outside the story tells it."}, {"k": "c_narrator", "p": "Who is telling the story?", "x": "We went to the lake. My brother and I fished all day. We caught three fish!", "c": ["one of the kids who fished", "a fish in the lake", "someone not in the story", "the kids' mom"], "a": 0, "w": "The words we, my, and I show one of the kids is telling it."}, {"k": "c_narrator", "p": "Which clue word is in this story?", "x": "Jake got a new bike. He rode it up and down the street. He rang the bell.", "c": ["he", "I", "my", "we"], "a": 0, "w": "The story uses he. That shows someone outside the story is telling it."}, {"k": "c_narrator", "p": "Tap the clue word that shows who is telling.", "c": ["Today", "my", "cat", "had", "kittens."], "a": 1, "t": "tap", "w": "The word my shows the person telling is in the story."}, {"k": "c_narrator", "p": "Who is telling this story?", "x": "Mia and Tim made a fort. They used blankets and chairs. They ate snacks inside.", "c": ["someone not in the story", "Mia", "Tim", "their mom"], "a": 0, "w": "The story uses they, not I or we. Someone outside the story tells it."}, {"k": "c_narrator", "p": "Who is telling this story?", "x": "I am a little seed. The rain gives me a drink. Soon I will push up out of the dirt.", "c": ["the seed", "the rain", "a farmer", "someone not in the story"], "a": 0, "w": "The words I and me show the seed is telling the story."}, {"k": "c_message", "p": "What is the lesson?", "x": "Mouse had one cookie. Squirrel had none. Mouse broke the cookie in half and gave a piece to Squirrel. They both smiled.", "c": ["It is kind to share.", "Always eat fast.", "Cookies are bad.", "Keep things to yourself."], "a": 0, "w": "Mouse shared, and both friends smiled. Sharing is kind."}, {"k": "c_message", "p": "What is the message?", "x": "Ned wanted to ride his bike with no help. He fell many times. He kept trying. At last, he rode all the way down the street.", "c": ["Keep trying.", "Give up when it is hard.", "Bikes are not safe.", "Never ride a bike."], "a": 0, "w": "Ned fell many times, but he kept trying and did it."}, {"k": "c_message", "p": "What lesson does Frog learn?", "x": "Frog told Duck her quack was too loud. Duck felt sad. Later, Frog felt bad and said sorry. Duck forgave him, and they became friends.", "c": ["Kind words matter.", "Quacks are too loud.", "Ducks are mean.", "It is fine to tease."], "a": 0, "w": "Frog's words hurt Duck. Saying sorry fixed it. Kind words matter."}, {"k": "c_message", "p": "What is the lesson?", "x": "Lily told her mom she cleaned her room, but she did not. Mom found the mess. Lily felt bad. Next time, she told the truth.", "c": ["Tell the truth.", "Clean rooms are boring.", "Moms do not care.", "Hide your mess."], "a": 0, "w": "Lily felt bad after she did not tell the truth. Next time she was honest."}, {"k": "c_message", "p": "What is the moral?", "x": "Ant could not lift a big leaf alone. Her friends came to help. Together, they carried it home.", "c": ["Working together helps.", "Leaves are heavy.", "Ants are slow.", "Do it all alone."], "a": 0, "w": "Ant could not do it alone. With friends, they did it together."}, {"k": "c_message", "p": "What is the lesson?", "x": "Rabbit rushed to finish his picture first. It was messy. Bear took her time. Her picture was neat and bright.", "c": ["Take your time and do your best.", "Always try to be first.", "Bears are good at art.", "Pictures should be messy."], "a": 0, "w": "Rabbit rushed and it was messy. Bear took her time and it was neat."}, {"k": "c_message", "p": "Which detail shows the lesson, be kind to new kids?", "x": "Owl was new at school. No one sat with her. Then Pig said, \"Sit with me!\" Owl smiled. Soon they were best friends.", "c": ["Pig asked Owl to sit with him.", "Owl was new at school.", "No one sat with Owl.", "Owl smiled."], "a": 0, "w": "Pig was kind to the new kid. That kindness made them friends."}, {"k": "c_message", "p": "What is the moral?", "x": "Goat wanted all the grass in the field. He would not let Sheep eat any. Soon Goat was too full to move, and lots of grass was left.", "c": ["Do not be greedy.", "Grass is good to eat.", "Eat all you can.", "Sheep are not nice."], "a": 0, "w": "Goat wanted it all and could not even eat it. Being greedy did not help."}, {"k": "c_message", "p": "What lesson does Jada learn?", "x": "Jada broke her brother's toy by mistake. She was scared to tell him. She told him anyway and said sorry. He hugged her.", "c": ["Saying sorry helps.", "Hide what you break.", "Toys break all the time.", "Never play with toys."], "a": 0, "w": "Jada said sorry, and her brother hugged her. Saying sorry helped."}, {"k": "c_message", "p": "What is the message?", "x": "Little Crab was small. The big crabs said he could not help. When a shell got stuck in a tiny crack, Little Crab pulled it out.", "c": ["Small ones can help too.", "Big crabs are best.", "Shells are hard to find.", "Stay out of cracks."], "a": 0, "w": "The big crabs said he could not help, but Little Crab was the one who could."}, {"k": "c_genre", "p": "What kind of text is this?", "x": "Benny the bear put on his red hat. \"Today I will find the best honey!\" he said, and off he went.", "c": ["a story", "a fact book", "a recipe", "a map"], "a": 0, "w": "A bear who talks and wears a hat is a made up story."}, {"k": "c_genre", "p": "What kind of text is this?", "x": "Bears have thick fur. In the fall, they eat lots of food. In winter, many bears sleep in dens.", "c": ["a text that gives facts", "a made up story", "a letter", "a song"], "a": 0, "w": "It gives true facts about bears. It is an informational text."}, {"k": "c_genre", "p": "Which book gives information?", "c": ["Facts About Frogs", "Frog Finds a Hat", "The Silly Frog Party", "Frog Sings to the Moon"], "a": 0, "w": "A book of facts gives true information. The others sound like stories."}, {"k": "c_genre", "p": "Which clue tells this is a story?", "x": "Once upon a time, a little cloud wanted to play. She floated down and said hello to a bird.", "c": ["A cloud talks and plays.", "It has a table of contents.", "It gives true facts.", "It has a glossary."], "a": 0, "w": "Real clouds cannot talk or play. This is a made up story."}, {"k": "c_infer", "p": "What is the weather like?", "x": "Jon put on his coat, hat, and mittens. He grabbed his sled and ran outside.", "c": ["cold and snowy", "hot and sunny", "rainy and warm", "dry and warm"], "a": 0, "w": "Mittens and a sled are clues that it is cold and snowy."}, {"k": "c_infer", "p": "How does Ella feel?", "x": "Ella yawned. She rubbed her eyes. She could not keep them open.", "c": ["sleepy", "happy", "angry", "scared"], "a": 0, "w": "Yawning and rubbing her eyes are clues that Ella is sleepy."}, {"k": "c_infer", "p": "What is it like outside?", "x": "Dad came in with a wet umbrella. His shoes were wet too. He shook the water off his coat.", "c": ["It is raining.", "It is sunny and dry.", "It is very hot.", "It is dry and cool."], "a": 0, "w": "A wet umbrella, wet shoes, and a wet coat are clues that it is raining."}, {"k": "c_infer", "p": "Where are the kids going?", "x": "The class lined up at the door. Kids grabbed their jackets and balls. The bell rang, and they cheered.", "c": ["to recess", "to take a bath", "to the doctor", "to bed"], "a": 0, "w": "Jackets, balls, and cheering are clues they are going out to play."}, {"k": "c_infer", "p": "What season is it?", "x": "Bees buzzed around the flowers. Kids splashed in the pool. Mom put sunscreen on Leo's nose.", "c": ["summer", "winter", "fall", "a snowy day"], "a": 0, "w": "A pool and sunscreen are clues that it is hot summer."}, {"k": "c_infer", "p": "What does the dog want?", "x": "Kim's dog stood by the door. He wagged his tail and held his leash in his mouth.", "c": ["to go for a walk", "to take a bath", "to sleep", "to eat a bone"], "a": 0, "w": "Holding his leash by the door is a clue he wants a walk."}, {"k": "c_infer", "p": "Why might these moths rest on trees?", "x": "Some moths have wings that look like tree bark. They rest on tree trunks all day.", "c": ["They are hard to see there.", "Trees are warm.", "They eat bark.", "They like to sing."], "a": 0, "w": "Their wings look like bark, so they are hard to see on a tree."}, {"k": "c_infer", "p": "Who ate the cookies?", "x": "Nina looked at the empty cookie jar. Then she looked at her little brother. He had crumbs on his shirt.", "c": ["her little brother", "Nina", "Mom", "the dog"], "a": 0, "w": "The crumbs on his shirt are a clue that her brother ate them."}, {"k": "c_infer", "p": "What will Gramps do?", "x": "Gramps put on his hard hat. He grabbed his hammer and nails. He climbed up to the roof.", "c": ["fix the roof", "bake a cake", "take a nap", "go swimming"], "a": 0, "w": "A hammer, nails, and the roof are clues he will fix it."}, {"k": "c_infer", "p": "How might long eyelashes help camels?", "x": "Camels walk in the desert. Sand often blows into the air there. Camels have long eyelashes.", "c": ["They keep sand out of their eyes.", "They help camels see at night.", "They keep camels cool.", "They help camels eat."], "a": 0, "w": "Blowing sand plus long eyelashes is a clue. The lashes help keep sand out."}, {"k": "c_important", "p": "Which detail is interesting but not important?", "x": "Robins are birds. They build nests in trees. They lay blue eggs. One robin in my yard is named Red.", "c": ["One robin is named Red.", "They build nests in trees.", "They lay blue eggs.", "Robins are birds."], "a": 0, "w": "A robin's name is fun, but it does not teach us about robins."}, {"k": "c_important", "p": "Which detail is most important?", "x": "Dogs need care. They need food and water every day. They need walks. My dog likes to wear a blue scarf.", "c": ["Dogs need food and water.", "My dog likes a blue scarf.", "Some dogs are fluffy.", "Dogs can do tricks."], "a": 0, "w": "Food and water are part of caring for a dog. That matters most."}, {"k": "c_important", "p": "Which detail could you skip?", "x": "To plant a seed, dig a small hole. Drop in the seed. Cover it with soil. Give it water. I like to wear green boots when I plant.", "c": ["wearing green boots", "digging a hole", "giving it water", "dropping in the seed"], "a": 0, "w": "You need the other steps to plant a seed. Green boots are extra."}, {"k": "c_important", "p": "Which detail is NOT important to know about owls?", "x": "Owls hunt at night. They have sharp eyes. They hear very well. Owls are fun to draw.", "c": ["Owls are fun to draw.", "They hunt at night.", "They have sharp eyes.", "They hear very well."], "a": 0, "w": "Being fun to draw does not teach facts about owls."}, {"k": "c_important", "p": "Which detail is not important to the story?", "x": "Max lost his lunch box. He looked in his desk. He looked in the hall. His shoes were untied. He found it in the lunchroom.", "c": ["His shoes were untied.", "He lost his lunch box.", "He found it in the lunchroom.", "He looked in the hall."], "a": 0, "w": "The story is about finding the lunch box. Untied shoes do not matter."}, {"k": "c_important", "p": "Which detail is most important?", "x": "Plants need sun, water, and air to grow. Some plants have pretty flowers. A plant with no water will dry up.", "c": ["Plants need sun, water, and air.", "Some plants have pretty flowers.", "Flowers smell nice.", "Pots can be red."], "a": 0, "w": "Knowing what plants need to grow is the big idea."}, {"k": "c_important", "p": "Which detail matters most to the story?", "x": "Kate wanted to win the spelling bee. She studied every night. She had a yellow backpack. On the big day, she spelled every word right and won.", "c": ["She studied every night.", "She had a yellow backpack.", "She ate eggs for breakfast.", "Her teacher had glasses."], "a": 0, "w": "Studying every night helped Kate win. Her backpack does not matter."}, {"k": "c_important", "p": "Which detail is interesting but not important?", "x": "Fire safety is important. If there is a fire, get out fast. Stay low under smoke. Our school has red doors.", "c": ["The school has red doors.", "Get out fast.", "Stay low under smoke.", "Fire safety is important."], "a": 0, "w": "Red doors do not help you stay safe in a fire."}, {"k": "c_important", "p": "Which detail is most important?", "x": "Turtles have hard shells. A shell keeps a turtle safe. Some turtles can pull their heads inside. My friend has a turtle named Speedy.", "c": ["A shell keeps a turtle safe.", "My friend has a turtle.", "The turtle is named Speedy.", "Turtles are cute."], "a": 0, "w": "How a shell keeps a turtle safe is a key fact. A pet's name is extra."}, {"k": "c_important", "p": "Which detail is not needed to tell the story?", "x": "Ben's kite was stuck in a tree. The tree had pink flowers. Ben asked his dad for help. Dad used a ladder to get the kite down.", "c": ["The tree had pink flowers.", "The kite was stuck.", "Dad used a ladder.", "Ben asked for help."], "a": 0, "w": "The pink flowers do not change what happens to the kite."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Bees help plants. They carry pollen from flower to flower. This helps plants make seeds. Bees also make honey. People eat honey on toast.", "c": ["Bees help plants and make honey.", "People eat honey on toast.", "Flowers are pretty colors.", "Bees can sting you."], "a": 0, "w": "A summary tells only the big ideas: bees help plants and make honey."}, {"k": "c_summ", "p": "Which tells the most important ideas?", "x": "Firefighters work hard. They put out fires. They save people and pets. They teach kids about fire safety.", "c": ["Firefighters fight fires and help people.", "Firefighters wear red.", "Kids learn fast.", "Fire trucks are loud."], "a": 0, "w": "The big ideas are that firefighters put out fires and help people."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Butterflies start as eggs. The eggs hatch into caterpillars. A caterpillar makes a chrysalis. Then it comes out as a butterfly.", "c": ["A butterfly grows from an egg in steps.", "Caterpillars eat leaves.", "Butterflies have pretty wings.", "Eggs are very small."], "a": 0, "w": "The text tells the steps from egg to butterfly."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Rain falls from clouds. It fills rivers and lakes. The sun warms the water, and it rises into the air. Then it makes new clouds.", "c": ["Water goes from clouds to Earth and back.", "The sun is hot.", "Lakes are fun to swim in.", "Clouds are white."], "a": 0, "w": "The text tells how water moves from clouds to Earth and back up."}, {"k": "c_summ", "p": "Which summary is best?", "x": "Dolphins are smart animals. They can learn tricks. They talk to each other with clicks and whistles. They work together to catch fish.", "c": ["Dolphins are smart and work together.", "Dolphins have gray skin.", "Fish swim fast.", "Dolphins like to play."], "a": 0, "w": "The big ideas are that dolphins are smart and work together."}, {"k": "c_summ", "p": "Which tells the main ideas in a short way?", "x": "Long ago, people did not have cars. They rode horses. They walked. Some rode in wagons. Trips took a long time.", "c": ["Long ago, travel was slow with no cars.", "Horses are big.", "Wagons have wheels.", "Cars are fast today."], "a": 0, "w": "The text tells how people got around long ago and that it was slow."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Recycling helps Earth. We can recycle paper, cans, and plastic. They can be made into new things. Then there is less trash.", "c": ["Recycling helps Earth and cuts trash.", "Cans are shiny.", "Paper is white.", "Trash trucks are big."], "a": 0, "w": "The big idea is that recycling helps Earth by making less trash."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Squirrels get ready for winter. They gather nuts in the fall. They hide them in the ground. In winter, they dig them up to eat.", "c": ["Squirrels save nuts to eat in winter.", "Squirrels have fluffy tails.", "Squirrels climb trees.", "Nuts are hard."], "a": 0, "w": "The text tells how squirrels save nuts for winter."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Wash your hands every day. Use soap and water. Scrub for a while. Clean hands help stop germs from spreading.", "c": ["Wash your hands to stop germs.", "Soap is slippery.", "Water is wet.", "Germs are tiny."], "a": 0, "w": "The big idea is to wash with soap and water to stop germs."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Some animals sleep through the winter. Bats sleep in caves. Bears sleep in dens. They wake up in spring.", "c": ["Some animals sleep all winter.", "Bats like caves.", "Bears are big.", "Spring is warm."], "a": 0, "w": "The text is about animals that sleep through winter."}, {"k": "v_reallife", "p": "Which place is the most cozy?", "c": ["a soft, warm bed", "a cold, wet step", "a busy road", "a muddy yard"], "a": 0, "w": "Cozy means warm and comfy. A soft, warm bed is cozy."}, {"k": "v_reallife", "p": "Which food is crunchy?", "c": ["carrot sticks", "soup", "pudding", "yogurt"], "a": 0, "w": "Carrot sticks make a crunch when you bite them. The others are soft."}, {"k": "v_reallife", "p": "When would you need an umbrella?", "c": ["on a rainy day", "at bedtime", "in the bath", "at lunch"], "a": 0, "w": "An umbrella keeps you dry when it rains."}, {"k": "v_reallife", "p": "Fragile things break easily. Which thing is fragile?", "c": ["a glass cup", "a pillow", "a sock", "a rubber ball"], "a": 0, "w": "A glass cup can break if you drop it. You hold it with care."}, {"k": "v_reallife", "p": "What might you do when you feel sleepy?", "c": ["yawn", "jump", "shout", "skip"], "a": 0, "w": "When you are sleepy, you often yawn."}, {"k": "v_reallife", "p": "Where would you feel chilly?", "c": ["outside in the snow", "by a warm fire", "in a hot bath", "under a blanket"], "a": 0, "w": "Chilly means a bit cold. Snow makes you feel cold."}, {"k": "v_reallife", "p": "Who helps you when you are sick?", "c": ["a doctor", "a baker", "a pilot", "a farmer"], "a": 0, "w": "A doctor's job is to help sick people get well."}, {"k": "v_reallife", "p": "Which one is noisy?", "c": ["a fire truck siren", "a feather", "a snowflake", "a sleeping cat"], "a": 0, "w": "A siren is very loud. The others make little or no sound."}, {"k": "v_reallife", "p": "Which one is a polite thing to say?", "c": ["Thank you!", "Go away!", "Give me that!", "Move!"], "a": 0, "w": "Polite words are kind. Thank you is a kind thing to say."}, {"k": "v_reallife", "p": "What would you do if you were thirsty?", "c": ["drink water", "take a nap", "put on a coat", "brush your teeth"], "a": 0, "w": "Thirsty means you need a drink. Water helps."}, {"k": "v_category", "p": "Which word does not belong with the others?", "c": ["apple", "dog", "cat", "horse"], "a": 0, "w": "Dog, cat and horse are animals. An apple is a food."}, {"k": "v_category", "p": "Which word best finishes the sentence?", "x": "A duck is a bird that ______.", "c": ["swims", "barks", "moos", "has fur"], "a": 0, "w": "A duck is a bird that can swim. Ducks do not bark, moo or have fur."}, {"k": "v_category", "p": "What group do these words belong to?", "x": "red, blue, green, yellow", "c": ["colors", "shapes", "foods", "animals"], "a": 0, "w": "Red, blue, green and yellow are all colors."}, {"k": "v_category", "p": "Which word is a fruit?", "c": ["grape", "carrot", "bread", "milk"], "a": 0, "w": "A grape is a fruit. A carrot is a vegetable."}, {"k": "v_category", "p": "Which tells best what a cow is?", "c": ["a farm animal that gives milk", "a bird that sings", "a bug that buzzes", "a fish that swims"], "a": 0, "w": "A cow is an animal on a farm, and it gives milk."}, {"k": "v_category", "p": "Which word belongs in the group?", "x": "Clothes: shirt, sock, hat, ______", "c": ["coat", "spoon", "book", "bed"], "a": 0, "w": "A coat is something you wear, just like a shirt, sock and hat."}, {"k": "v_category", "p": "What group do these words belong to?", "x": "spoon, fork, cup, plate", "c": ["things we eat with", "toys", "things we wear", "tools to dig"], "a": 0, "w": "We use a spoon, fork, cup and plate when we eat."}, {"k": "v_category", "p": "What is a hammer?", "c": ["a tool for hitting nails", "a toy for the bath", "a food for lunch", "a bug that hops"], "a": 0, "w": "A hammer is a tool. You use it to hit nails."}, {"k": "v_category", "p": "Which one is not a weather word?", "c": ["chair", "rain", "snow", "fog"], "a": 0, "w": "Rain, snow and fog are kinds of weather. A chair is something you sit on."}, {"k": "v_category", "p": "Which one is an insect with six legs?", "c": ["ant", "spider", "worm", "snail"], "a": 0, "w": "An ant is an insect with six legs. A spider has eight legs."}, {"k": "v_shades", "p": "Which word means to look quickly?", "c": ["peek", "stare", "gaze", "glare"], "a": 0, "w": "A peek is a quick look. Stare and gaze mean looking a long time."}, {"k": "v_shades", "p": "Which word means to look at something a long time?", "c": ["stare", "peek", "glance", "wink"], "a": 0, "w": "To stare is to look for a long time. Peek and glance are quick."}, {"k": "v_shades", "p": "Which word means very, very big?", "c": ["huge", "big", "little", "tiny"], "a": 0, "w": "Huge is stronger than big. It means very, very big."}, {"k": "v_shades", "p": "Which list goes from smallest to biggest?", "c": ["tiny, small, big", "big, tiny, small", "small, tiny, big", "tiny, big, small"], "a": 0, "w": "Tiny is smaller than small, and big is the biggest."}, {"k": "v_shades", "p": "Which word shows Sam was quiet?", "x": "Sam ______ a secret to his friend.", "c": ["whispered", "yelled", "shouted", "screamed"], "a": 0, "w": "To whisper is to talk very softly. The others are loud."}, {"k": "v_shades", "p": "Which word shows the slowest way to move?", "c": ["crawl", "run", "dash", "race"], "a": 0, "w": "Crawl is slow. Run, dash and race are fast ways to move."}, {"k": "v_shades", "p": "Which word shows the biggest jump?", "c": ["leap", "hop", "step", "sit"], "a": 0, "w": "A leap is a big jump. A hop is a small jump."}, {"k": "v_shades", "p": "Which word means very cold?", "c": ["freezing", "cool", "warm", "hot"], "a": 0, "w": "Freezing is colder than cool. It means very, very cold."}, {"k": "v_shades", "p": "Which word means very, very happy?", "c": ["thrilled", "glad", "okay", "grumpy"], "a": 0, "w": "Thrilled is stronger than glad. It means very, very happy."}, {"k": "v_shades", "p": "Which word shows the dog ate fast?", "x": "The hungry dog ______ its food.", "c": ["gobbled", "nibbled", "sniffed", "tasted"], "a": 0, "w": "Gobbled means ate fast in big bites. Nibbled means small bites."}, {"k": "v_context", "p": "What does tiny mean?", "x": "The kitten was tiny. It could fit in my hand.", "c": ["very small", "very loud", "very fast", "very old"], "a": 0, "w": "The kitten fit in a hand, so tiny means very small."}, {"k": "v_context", "p": "What does glum mean?", "x": "Max was glum. He frowned and sat alone.", "c": ["sad", "silly", "brave", "tall"], "a": 0, "w": "Max frowned and sat alone. Those clues show glum means sad."}, {"k": "v_context", "p": "What does scalding mean?", "x": "The soup was scalding, so we waited for it to cool.", "c": ["very hot", "very cold", "very salty", "very thick"], "a": 0, "w": "We had to wait for the soup to cool, so it was very hot."}, {"k": "v_context", "p": "Use the picture clue. What is a nest?", "x": "The picture shows a bird sitting in a bowl made of twigs. Words: The robin sat on its nest.", "c": ["a bird's home of twigs", "a kind of bird food", "a tall tree", "a bird's egg"], "a": 0, "w": "The picture shows the bird sitting in twigs. A nest is a bird's home."}, {"k": "v_context", "p": "What does slick mean?", "x": "The path was slick with ice. Dad slipped and fell.", "c": ["very slippery", "very bumpy", "very dry", "very wide"], "a": 0, "w": "Dad slipped and fell on the ice. Slick means slippery."}, {"k": "v_context", "p": "What does weary mean?", "x": "Ana was weary after the long hike. She sat down to rest.", "c": ["tired", "excited", "lost", "funny"], "a": 0, "w": "Ana sat down to rest after a long hike. Weary means tired."}, {"k": "v_context", "p": "Which word makes sense in the blank?", "x": "It was dark, so Mom turned on the ______.", "c": ["lamp", "sink", "stove", "fan"], "a": 0, "w": "It was dark, so Mom needed light. A lamp gives light."}, {"k": "v_context", "p": "Which clue helps you know what gigantic means?", "x": "The gigantic tree was taller than our house. It had green leaves.", "c": ["taller than our house", "It had green leaves", "The", "green"], "a": 0, "w": "A tree taller than a house is very big. Gigantic means very big."}, {"k": "v_context", "p": "Use the picture clue. What is a baker?", "x": "The picture shows a man in a white hat taking hot bread out of an oven. Words: The baker made bread.", "c": ["a person who makes bread", "a person who fixes cars", "a kind of oven", "a kind of hat"], "a": 0, "w": "The picture shows a man taking bread out of an oven. A baker makes bread."}, {"k": "v_context", "p": "What does filthy mean?", "x": "The puppy was filthy after it rolled in the mud.", "c": ["very dirty", "very clean", "very sleepy", "very small"], "a": 0, "w": "The puppy rolled in mud, so it got very dirty."}, {"k": "v_inflect", "p": "What is the base word in jumping?", "c": ["jump", "jumps", "jumped", "ing"], "a": 0, "w": "Take off the ending ing and you have the base word jump."}, {"k": "v_inflect", "p": "What does the ed in looked tell you?", "c": ["it already happened", "it is happening now", "more than one", "it will happen"], "a": 0, "w": "The ending ed means the action happened in the past."}, {"k": "v_inflect", "p": "What does the s in cats tell you?", "c": ["more than one", "it already happened", "it is happening now", "very small"], "a": 0, "w": "Adding s to cat means there is more than one cat."}, {"k": "v_inflect", "p": "Which word fits in the blank?", "x": "Yesterday, we ______ to the park.", "c": ["walked", "walk", "walking", "walks"], "a": 0, "w": "Yesterday is in the past, so we use the ending ed: walked."}, {"k": "v_inflect", "p": "Which word fits in the blank?", "x": "Right now, the bird is ______ in the tree.", "c": ["singing", "sing", "sings", "sang"], "a": 0, "w": "Is and right now tell us it is happening now, so we add ing."}, {"k": "v_inflect", "p": "Which word has the base word play?", "c": ["played", "plate", "plant", "plane"], "a": 0, "w": "Played is play with the ending ed added."}, {"k": "v_inflect", "p": "Tap the word with the ending ed.", "c": ["Mom", "fixed", "my", "old", "bike."], "a": 1, "t": "tap", "w": "Fixed is the base word fix plus the ending ed."}, {"k": "v_inflect", "p": "What is the base word in helps?", "c": ["help", "helped", "helping", "hel"], "a": 0, "w": "Take off the s and you have the base word help."}, {"k": "v_inflect", "p": "Which word tells about something that already happened?", "c": ["rested", "rests", "resting", "rest"], "a": 0, "w": "The ending ed tells that it happened in the past."}, {"k": "v_inflect", "p": "What ending was added to fish to make fishing?", "c": ["ing", "ed", "s", "er"], "a": 0, "w": "Fish plus ing makes fishing."}, {"k": "v_affix", "p": "What does unhappy mean?", "c": ["not happy", "very happy", "happy again", "full of joy"], "a": 0, "w": "The prefix un means not. Unhappy means not happy."}, {"k": "v_affix", "p": "What does redo mean?", "c": ["do again", "do not", "do fast", "do with help"], "a": 0, "w": "The prefix re means again. Redo means do again."}, {"k": "v_affix", "p": "What does helpful mean?", "c": ["full of help", "without help", "help again", "not help"], "a": 0, "w": "The suffix ful means full of. Helpful means full of help."}, {"k": "v_affix", "p": "What does sleepless mean?", "c": ["without sleep", "full of sleep", "sleep again", "sleep a lot"], "a": 0, "w": "The suffix less means without. Sleepless means without sleep."}, {"k": "v_affix", "p": "Which word fits in the blank?", "x": "Jen will ______ the gift to see what is inside.", "c": ["unwrap", "rewrap", "wrapping", "wraps"], "a": 0, "w": "Un can mean undo. To unwrap is to take the paper off."}, {"k": "v_affix", "p": "Which word means to fill again?", "c": ["refill", "filled", "filling", "fills"], "a": 0, "w": "The prefix re means again, so refill means fill again."}, {"k": "v_affix", "p": "Which word means full of color?", "c": ["colorful", "colorless", "recolor", "colors"], "a": 0, "w": "The suffix ful means full of. Colorful means full of color."}, {"k": "v_affix", "p": "Which word part means again?", "c": ["re", "un", "ful", "less"], "a": 0, "w": "Re means again, like in redo and refill."}, {"k": "v_affix", "p": "What does useless mean?", "x": "The broken toy was useless.", "c": ["of no use", "very useful", "used again", "brand new"], "a": 0, "w": "The suffix less means without. A useless toy is of no use."}, {"k": "v_multi", "p": "What does bat mean here?", "x": "The bat flew out of the cave at night.", "c": ["an animal with wings", "a stick to hit a ball", "to hit at", "a dark cave"], "a": 0, "w": "It flew out of a cave at night, so this bat is an animal."}, {"k": "v_multi", "p": "What does bat mean in this sentence?", "x": "Liz hit the ball with her bat.", "c": ["a stick to hit a ball", "an animal with wings", "a kind of glove", "a dark cave"], "a": 0, "w": "Liz hit the ball with it, so this bat is a stick."}, {"k": "v_multi", "p": "What does bark mean here?", "x": "The dog let out a loud bark.", "c": ["the sound a dog makes", "the outside of a tree", "a kind of boat", "a dog's bed"], "a": 0, "w": "The dog let out a loud bark, so it is a dog sound."}, {"k": "v_multi", "p": "What does bark mean in this sentence?", "x": "The bark on the old tree felt rough.", "c": ["the outside of a tree", "the sound a dog makes", "a tree's leaves", "a tree's roots"], "a": 0, "w": "The bark is on a tree and feels rough. It is a tree's outside."}, {"k": "v_multi", "p": "What does ring mean here?", "x": "Mom wore a gold ring on her finger.", "c": ["a band worn on a finger", "the sound a bell makes", "to call on the phone", "a kind of bird"], "a": 0, "w": "Mom wore it on her finger, so this ring is a band."}, {"k": "v_multi", "p": "What does ring mean in this sentence?", "x": "I heard the bell ring at school.", "c": ["make a bell sound", "a band for a finger", "a round cake", "a kind of game"], "a": 0, "w": "You hear a bell ring, so it means make a bell sound."}, {"k": "v_multi", "p": "What does bank mean here?", "x": "We sat on the bank of the river to fish.", "c": ["the land by a river", "a place to keep money", "a pile of snow", "a kind of fish"], "a": 0, "w": "We sat by the river, so this bank is the land beside it."}, {"k": "v_multi", "p": "What does bill mean here?", "x": "The duck used its bill to eat.", "c": ["a bird's beak", "a paper that says what to pay", "a kind of hat", "a duck's foot"], "a": 0, "w": "A duck eats with its beak, so this bill is a beak."}, {"k": "v_multi", "p": "In which sentence does fall mean the season?", "c": ["The leaves turn red in fall.", "Do not fall off the bike.", "I saw the baby fall down.", "Rain will fall today."], "a": 0, "w": "Fall is the season when leaves turn red. The others mean drop down."}, {"k": "v_multi", "p": "What does wave mean here?", "x": "Please wave to Grandma.", "c": ["move your hand to say hi", "water that rolls in the sea", "a curl in your hair", "to run fast"], "a": 0, "w": "You wave to Grandma with your hand to say hi."}, {"k": "v_senses", "p": "Tap the word that tells how the soup smells.", "c": ["The", "soup", "smells", "spicy."], "a": 3, "t": "tap", "w": "Spicy tells how the soup smells."}, {"k": "v_senses", "p": "Which word tells how something feels to touch?", "c": ["fuzzy", "loud", "sweet", "bright"], "a": 0, "w": "Fuzzy tells how something feels. Loud is a sound and sweet is a taste."}, {"k": "v_senses", "p": "Which word tells how something sounds?", "c": ["buzzing", "sour", "fluffy", "shiny"], "a": 0, "w": "Buzzing is a sound, like a bee makes."}, {"k": "v_senses", "p": "Which word tells how a lemon tastes?", "c": ["sour", "fuzzy", "loud", "purple"], "a": 0, "w": "A lemon tastes sour. Sour is a taste word."}, {"k": "v_senses", "p": "Which word tells a sound?", "x": "Crunch, crunch, go the leaves,\nRed and gold upon the trees.", "c": ["crunch", "red", "gold", "trees"], "a": 0, "w": "Crunch is the sound the leaves make. Red and gold are colors."}, {"k": "v_senses", "p": "How does Mia feel?", "x": "Mia hugged her new puppy. She smiled from ear to ear.", "c": ["happy", "angry", "scared", "sleepy"], "a": 0, "w": "Mia hugged her puppy and smiled big. She feels happy."}, {"k": "v_senses", "p": "How does Leo feel?", "x": "Leo lost his kite. His lip shook, and he began to cry.", "c": ["sad", "proud", "silly", "excited"], "a": 0, "w": "Leo lost his kite and began to cry. He feels sad."}, {"k": "v_senses", "p": "Which word tells how something looks?", "c": ["sparkly", "crunchy", "salty", "noisy"], "a": 0, "w": "Sparkly tells how something looks. You see it with your eyes."}, {"k": "v_senses", "p": "Which sense tells you the fur is soft?", "x": "The kitten's fur was soft and warm.", "c": ["touch", "taste", "smell", "hearing"], "a": 0, "w": "You feel soft fur with your hands. That is touch."}, {"k": "v_senses", "p": "Which words tell how the sea felt?", "x": "The sand was hot. Tom ran to the cool, wet sea.", "c": ["cool and wet", "hot", "Tom ran", "the sun"], "a": 0, "w": "Tom ran to the cool, wet sea. Cool and wet tell how it felt."}]);
const TOPICS = ["Plants and Animals Grow and Change", "Many Kinds of Characters", "Being a Good Community Member", "Stories Have a Narrator", "Technology at Work", "Stories Teach Many Lessons", "Past, Present, and Future", "Observing the Sky", "We Use Goods and Services", "Exploring Sound, Light, and Heat"];
/* each program lists the skills it teaches each week; the spiral engine does the rest */
const PROGRAMS = {"bnat": {"n": "Benchmark Advance 2022 or 2026", "short": "Benchmark 2022/2026", "units": [{"topic": "Plants and Animals Grow and Change", "weeks": [{"P": ["p_shorta", "p_heart"], "G": ["g_nouns"], "W": ["w_response"], "C": ["c_askq", "c_main", "c_connect", "c_retell"], "V": ["v_reallife"]}, {"P": ["p_shorti", "p_heart"], "G": ["g_tense"], "W": ["w_response"], "C": ["c_askq", "c_main", "c_connect", "c_two"], "V": ["v_reallife"]}, {"P": ["p_shorto", "p_heart"], "G": ["g_nouns", "g_tense", "g_plural"], "W": ["w_response", "w_opinion"], "C": ["c_elements", "c_compchar"], "V": ["v_category"]}]}, {"topic": "Many Kinds of Characters", "weeks": [{"P": ["p_shorte", "p_heart"], "G": ["g_agree"], "W": ["w_narr"], "C": ["c_infer", "c_elements", "c_important", "c_illus"], "V": ["v_shades"]}, {"P": ["p_shortu", "p_heart"], "G": ["g_determiners"], "W": ["w_narr"], "C": ["c_infer", "c_elements", "c_illus", "c_compchar"], "V": ["v_shades"]}, {"P": ["p_lblend", "p_heart"], "G": ["g_agree", "g_determiners", "g_plural", "g_subjpred"], "W": ["w_narr"], "C": ["c_important", "c_elements", "c_compchar"], "V": ["v_shades"]}]}, {"topic": "Being a Good Community Member", "weeks": [{"P": ["p_rblend", "p_heart"], "G": ["g_agree"], "W": ["w_inform", "w_revise"], "C": ["c_askq", "c_keyideas", "c_summ"], "V": ["v_context"]}, {"P": ["p_sblend", "p_heart"], "G": ["g_pronouns"], "W": ["w_inform", "w_revise"], "C": ["c_keyideas", "c_reasons", "c_features", "c_askq"], "V": ["v_context"]}, {"P": ["p_finalblend", "p_heart"], "G": ["g_indef", "g_agree"], "W": ["w_inform", "w_edit"], "C": ["c_summ", "c_keyideas", "c_reasons", "c_askq"], "V": ["v_context"]}]}, {"topic": "Stories Have a Narrator", "weeks": [{"P": ["p_digraph1", "p_heart"], "G": ["g_adj"], "W": ["w_opinion", "w_revise"], "C": ["c_askq", "c_narrator", "c_elements"], "V": ["v_inflect", "v_senses"]}, {"P": ["p_digraph2", "p_heart"], "G": ["g_commas"], "W": ["w_opinion", "w_revise"], "C": ["c_askq", "c_elements", "c_narrator"], "V": ["v_category"]}, {"P": ["p_3blend", "p_heart"], "G": ["g_adj", "g_commas"], "W": ["w_opinion", "w_edit"], "C": ["c_elements", "c_askq"], "V": ["v_senses", "v_context"]}]}, {"topic": "Technology at Work", "weeks": [{"P": ["p_ae", "p_heart"], "G": ["g_kinds"], "W": ["w_inform", "w_facts"], "C": ["c_infer", "c_keyideas", "c_main", "c_important"], "V": ["v_category"]}, {"P": ["p_oe", "p_heart"], "G": ["g_prep"], "W": ["w_inform", "w_revise"], "C": ["c_infer", "c_main", "c_keyideas", "c_features", "c_connect"], "V": ["v_category"]}, {"P": ["p_softcg", "p_heart"], "G": ["g_kinds", "g_prep"], "W": ["w_inform", "w_edit", "w_visual"], "C": ["c_important", "c_elements"], "V": ["v_shades"]}]}, {"topic": "Stories Teach Many Lessons", "weeks": [{"P": ["p_ie", "p_heart"], "G": ["g_conj"], "W": ["w_opinion", "w_reasons"], "C": ["c_message", "c_elements", "c_summ", "c_compchar"], "V": ["v_context"]}, {"P": ["p_eue", "p_heart"], "G": ["g_simple", "g_compound", "g_conj"], "W": ["w_opinion", "w_revise"], "C": ["c_elements", "c_message", "c_compchar"], "V": ["v_affix"]}, {"P": ["p_aiay", "p_heart"], "G": ["g_simple", "g_compound", "g_conj"], "W": ["w_opinion", "w_edit"], "C": ["c_summ", "c_elements", "c_message"], "V": ["v_affix"]}]}, {"topic": "Past, Present, and Future", "weeks": [{"P": ["p_longo", "p_heart"], "G": ["g_possess"], "W": ["w_howto"], "C": ["c_main", "c_features"], "V": ["v_context"]}, {"P": ["p_longe", "p_heart"], "G": ["g_agree"], "W": ["w_howto", "w_revise"], "C": ["c_main", "c_features", "c_pictext"], "V": ["v_context"]}, {"P": ["p_longi", "p_heart"], "G": ["g_possess", "g_agree"], "W": ["w_howto", "w_edit", "w_visual"], "C": ["c_features", "c_pictext", "c_connect"], "V": ["v_context"]}]}, {"topic": "Observing the Sky", "weeks": [{"P": ["p_ar", "p_heart"], "G": ["g_pronouns"], "W": ["w_opinion", "w_reasons"], "C": ["c_elements", "c_pictext", "c_genre"], "V": ["v_multi"]}, {"P": ["p_or", "p_heart"], "G": ["g_being"], "W": ["w_opinion", "w_revise"], "C": ["c_pictext", "c_keyideas", "c_connect", "c_main"], "V": ["v_context"]}, {"P": ["p_ir", "p_heart"], "G": ["g_pronouns", "g_being"], "W": ["w_opinion", "w_edit"], "C": ["c_infer", "c_elements", "c_message", "c_genre"], "V": ["v_shades"]}]}, {"topic": "We Use Goods and Services", "weeks": [{"P": ["p_ou", "p_heart"], "G": ["g_commas"], "W": ["w_inform", "w_research", "w_organize"], "C": ["c_main", "c_connect", "c_reasons"], "V": ["v_multi"]}, {"P": ["p_oi", "p_heart"], "G": ["g_adj", "g_commas"], "W": ["w_inform", "w_revise"], "C": ["c_main", "c_connect", "c_reasons", "c_two"], "V": ["v_multi"]}, {"P": ["p_oo", "p_heart"], "G": ["g_commas", "g_adj"], "W": ["w_inform", "w_edit", "w_visual"], "C": ["c_retell", "c_message", "c_illus"], "V": ["v_inflect"]}]}, {"topic": "Exploring Sound, Light, and Heat", "weeks": [{"P": ["p_silent", "p_heart"], "G": ["g_irrplural"], "W": ["w_sensepoem"], "C": ["c_infer", "c_narrator", "c_keyideas"], "V": ["v_multi", "v_senses"]}, {"P": ["p_aw", "p_heart"], "G": ["g_irrverb"], "W": ["w_acrostic"], "C": ["c_illus", "c_infer", "c_elements", "c_compchar"], "V": ["v_reallife", "v_senses"]}, {"P": ["p_yey", "p_heart"], "G": ["g_irrplural", "g_irrverb", "g_agree"], "W": ["w_kinds"], "C": ["c_keyideas", "c_features", "c_genre"], "V": ["v_reallife"]}]}]}, "bfl": {"n": "Benchmark Advance Florida 2026", "short": "Benchmark Florida 2026", "units": [{"topic": "Plants and Animals Grow and Change", "weeks": [{"P": ["p_shorta"], "G": ["g_nouns"], "W": ["w_narr", "w_opinion"], "C": ["c_askq", "c_main", "c_retell"], "V": ["v_context"]}, {"P": ["p_shorti"], "G": ["g_tense"], "W": ["w_inform", "w_opinion", "w_narr", "w_response"], "C": ["c_askq", "c_main", "c_features", "c_two"], "V": ["v_context"]}, {"P": ["p_shorto"], "G": ["g_nouns", "g_tense", "g_plural"], "W": ["w_opinion", "w_narr"], "C": ["c_elements", "c_message"], "V": ["v_context"]}]}, {"topic": "Many Kinds of Characters", "weeks": [{"P": ["p_shorte"], "G": ["g_agree"], "W": ["w_narr"], "C": ["c_infer", "c_elements", "c_important"], "V": ["v_senses"]}, {"P": ["p_shortu"], "G": ["g_contract"], "W": ["w_narr"], "C": ["c_infer", "c_elements", "c_illus", "c_retell"], "V": ["v_senses"]}, {"P": ["p_lblend"], "G": ["g_contract", "g_subjpred"], "W": ["w_narr"], "C": ["c_important", "c_elements", "c_retell"], "V": ["v_senses"]}]}, {"topic": "Being a Good Community Member", "weeks": [{"P": ["p_rblend"], "G": ["g_agree", "g_simple"], "W": ["w_inform", "w_revise"], "C": ["c_main", "c_features", "c_summ"], "V": ["v_context"]}, {"P": ["p_sblend"], "G": ["g_pronouns"], "W": ["w_inform", "w_revise"], "C": ["c_features", "c_main"], "V": ["v_context"]}, {"P": ["p_finalblend"], "G": ["g_pronouns", "g_agree", "g_indef"], "W": ["w_inform", "w_edit"], "C": ["c_summ", "c_features", "c_main"], "V": ["v_context"]}]}, {"topic": "Stories Have a Narrator", "weeks": [{"P": ["p_digraph1"], "G": ["g_adj"], "W": ["w_opinion", "w_revise"], "C": ["c_askq", "c_narrator", "c_elements"], "V": ["v_inflect", "v_senses"]}, {"P": ["p_digraph2"], "G": ["g_series"], "W": ["w_opinion", "w_revise"], "C": ["c_askq", "c_elements", "c_narrator"], "V": ["v_context"]}, {"P": ["p_3blend"], "G": ["g_ies", "g_series"], "W": ["w_opinion", "w_edit"], "C": ["c_elements"], "V": ["v_senses", "v_context"]}]}, {"topic": "Technology at Work", "weeks": [{"P": ["p_ae"], "G": ["g_irrpast", "g_simple"], "W": ["w_inform", "w_facts"], "C": ["c_infer", "c_pictext", "c_main", "c_important", "c_elements"], "V": ["v_context"]}, {"P": ["p_oe"], "G": ["g_interj"], "W": ["w_inform", "w_revise"], "C": ["c_infer", "c_main", "c_features", "c_pictext"], "V": ["v_context"]}, {"P": ["p_softcg"], "G": ["g_irrpast", "g_simple", "g_interj"], "W": ["w_inform", "w_edit", "w_visual"], "C": ["c_important", "c_elements"], "V": ["v_context"]}]}, {"topic": "Stories Teach Many Lessons", "weeks": [{"P": ["p_ie"], "G": ["g_caps"], "W": ["w_opinion", "w_reasons"], "C": ["c_message", "c_elements", "c_summ", "c_retell"], "V": ["v_context"]}, {"P": ["p_eue"], "G": ["g_simple"], "W": ["w_opinion", "w_revise"], "C": ["c_elements", "c_message", "c_retell"], "V": ["v_inflect"]}, {"P": ["p_aiay"], "G": ["g_caps", "g_simple"], "W": ["w_opinion", "w_revise", "w_edit"], "C": ["c_summ", "c_elements", "c_message"], "V": ["v_inflect"]}]}, {"topic": "Past, Present, and Future", "weeks": [{"P": ["p_longo"], "G": ["g_possess"], "W": ["w_howto"], "C": ["c_main", "c_features"], "V": ["v_context"]}, {"P": ["p_longe"], "G": ["g_agree"], "W": ["w_howto", "w_revise"], "C": ["c_main", "c_features", "c_pictext"], "V": ["v_context"]}, {"P": ["p_longi"], "G": ["g_possess", "g_agree"], "W": ["w_howto", "w_edit", "w_visual"], "C": ["c_features", "c_pictext"], "V": ["v_context"]}]}, {"topic": "Observing the Sky", "weeks": [{"P": ["p_ar"], "G": ["g_pronouns"], "W": ["w_opinion", "w_reasons"], "C": ["c_elements", "c_pictext", "c_two"], "V": ["v_multi"]}, {"P": ["p_or"], "G": ["g_irrpast"], "W": ["w_opinion", "w_revise"], "C": ["c_pictext", "c_features", "c_main"], "V": ["v_context"]}, {"P": ["p_ir"], "G": ["g_pronouns", "g_irrpast"], "W": ["w_opinion", "w_edit"], "C": ["c_infer", "c_elements", "c_message", "c_two"], "V": ["v_senses"]}]}, {"topic": "We Use Goods and Services", "weeks": [{"P": ["p_ou"], "G": ["g_series"], "W": ["w_inform", "w_research", "w_organize"], "C": ["c_main", "c_reasons"], "V": ["v_multi"]}, {"P": ["p_oi"], "G": ["g_plposs"], "W": ["w_inform", "w_revise", "w_edit"], "C": ["c_main", "c_two", "c_reasons"], "V": ["v_multi"]}, {"P": ["p_oo"], "G": ["g_series", "g_plposs"], "W": ["w_inform", "w_edit", "w_visual"], "C": ["c_message", "c_elements"], "V": ["v_inflect"]}]}, {"topic": "Exploring Sound, Light, and Heat", "weeks": [{"P": ["p_silent"], "G": ["g_plural", "g_irrplural"], "W": ["w_narrpoem"], "C": ["c_narrator", "c_features"], "V": ["v_context", "v_senses"]}, {"P": ["p_aw"], "G": ["g_tense", "g_irrverb"], "W": ["w_acrostic"], "C": ["c_elements", "c_infer", "c_two"], "V": ["v_context", "v_senses"]}, {"P": ["p_yey"], "G": ["g_plural", "g_irrplural", "g_agree"], "W": ["w_kinds"], "C": ["c_keyideas", "c_features", "c_two"], "V": ["v_context"]}]}]}, "any": {"n": "Any curriculum (a typical grade 1 order)", "short": "Grade 1 order", "units": [{"topic": "Plants and Animals Grow and Change", "weeks": [{"P": ["p_shorta", "p_heart"], "G": ["g_nouns"], "W": ["w_response"], "C": ["c_askq", "c_main", "c_connect", "c_retell"], "V": ["v_reallife"]}, {"P": ["p_shorti", "p_heart"], "G": ["g_tense"], "W": ["w_response"], "C": ["c_askq", "c_main", "c_connect", "c_two"], "V": ["v_reallife"]}, {"P": ["p_shorto", "p_heart"], "G": ["g_nouns", "g_tense", "g_plural"], "W": ["w_response", "w_opinion"], "C": ["c_elements", "c_compchar"], "V": ["v_category"]}]}, {"topic": "Many Kinds of Characters", "weeks": [{"P": ["p_shorte", "p_heart"], "G": ["g_agree"], "W": ["w_narr"], "C": ["c_infer", "c_elements", "c_important", "c_illus"], "V": ["v_shades"]}, {"P": ["p_shortu", "p_heart"], "G": ["g_determiners"], "W": ["w_narr"], "C": ["c_infer", "c_elements", "c_illus", "c_compchar"], "V": ["v_shades"]}, {"P": ["p_lblend", "p_heart"], "G": ["g_agree", "g_determiners", "g_plural", "g_subjpred"], "W": ["w_narr"], "C": ["c_important", "c_elements", "c_compchar"], "V": ["v_shades"]}]}, {"topic": "Being a Good Community Member", "weeks": [{"P": ["p_rblend", "p_heart"], "G": ["g_agree"], "W": ["w_inform", "w_revise"], "C": ["c_askq", "c_keyideas", "c_summ"], "V": ["v_context"]}, {"P": ["p_sblend", "p_heart"], "G": ["g_pronouns"], "W": ["w_inform", "w_revise"], "C": ["c_keyideas", "c_reasons", "c_features", "c_askq"], "V": ["v_context"]}, {"P": ["p_finalblend", "p_heart"], "G": ["g_indef", "g_agree"], "W": ["w_inform", "w_edit"], "C": ["c_summ", "c_keyideas", "c_reasons", "c_askq"], "V": ["v_context"]}]}, {"topic": "Stories Have a Narrator", "weeks": [{"P": ["p_digraph1", "p_heart"], "G": ["g_adj"], "W": ["w_opinion", "w_revise"], "C": ["c_askq", "c_narrator", "c_elements"], "V": ["v_inflect", "v_senses"]}, {"P": ["p_digraph2", "p_heart"], "G": ["g_commas"], "W": ["w_opinion", "w_revise"], "C": ["c_askq", "c_elements", "c_narrator"], "V": ["v_category"]}, {"P": ["p_3blend", "p_heart"], "G": ["g_adj", "g_commas"], "W": ["w_opinion", "w_edit"], "C": ["c_elements", "c_askq"], "V": ["v_senses", "v_context"]}]}, {"topic": "Technology at Work", "weeks": [{"P": ["p_ae", "p_heart"], "G": ["g_kinds"], "W": ["w_inform", "w_facts"], "C": ["c_infer", "c_keyideas", "c_main", "c_important"], "V": ["v_category"]}, {"P": ["p_oe", "p_heart"], "G": ["g_prep"], "W": ["w_inform", "w_revise"], "C": ["c_infer", "c_main", "c_keyideas", "c_features", "c_connect"], "V": ["v_category"]}, {"P": ["p_softcg", "p_heart"], "G": ["g_kinds", "g_prep"], "W": ["w_inform", "w_edit", "w_visual"], "C": ["c_important", "c_elements"], "V": ["v_shades"]}]}, {"topic": "Stories Teach Many Lessons", "weeks": [{"P": ["p_ie", "p_heart"], "G": ["g_conj"], "W": ["w_opinion", "w_reasons"], "C": ["c_message", "c_elements", "c_summ", "c_compchar"], "V": ["v_context"]}, {"P": ["p_eue", "p_heart"], "G": ["g_simple", "g_compound", "g_conj"], "W": ["w_opinion", "w_revise"], "C": ["c_elements", "c_message", "c_compchar"], "V": ["v_affix"]}, {"P": ["p_aiay", "p_heart"], "G": ["g_simple", "g_compound", "g_conj"], "W": ["w_opinion", "w_edit"], "C": ["c_summ", "c_elements", "c_message"], "V": ["v_affix"]}]}, {"topic": "Past, Present, and Future", "weeks": [{"P": ["p_longo", "p_heart"], "G": ["g_possess"], "W": ["w_howto"], "C": ["c_main", "c_features"], "V": ["v_context"]}, {"P": ["p_longe", "p_heart"], "G": ["g_agree"], "W": ["w_howto", "w_revise"], "C": ["c_main", "c_features", "c_pictext"], "V": ["v_context"]}, {"P": ["p_longi", "p_heart"], "G": ["g_possess", "g_agree"], "W": ["w_howto", "w_edit", "w_visual"], "C": ["c_features", "c_pictext", "c_connect"], "V": ["v_context"]}]}, {"topic": "Observing the Sky", "weeks": [{"P": ["p_ar", "p_heart"], "G": ["g_pronouns"], "W": ["w_opinion", "w_reasons"], "C": ["c_elements", "c_pictext", "c_genre"], "V": ["v_multi"]}, {"P": ["p_or", "p_heart"], "G": ["g_being"], "W": ["w_opinion", "w_revise"], "C": ["c_pictext", "c_keyideas", "c_connect", "c_main"], "V": ["v_context"]}, {"P": ["p_ir", "p_heart"], "G": ["g_pronouns", "g_being"], "W": ["w_opinion", "w_edit"], "C": ["c_infer", "c_elements", "c_message", "c_genre"], "V": ["v_shades"]}]}, {"topic": "We Use Goods and Services", "weeks": [{"P": ["p_ou", "p_heart"], "G": ["g_commas"], "W": ["w_inform", "w_research", "w_organize"], "C": ["c_main", "c_connect", "c_reasons"], "V": ["v_multi"]}, {"P": ["p_oi", "p_heart"], "G": ["g_adj", "g_commas"], "W": ["w_inform", "w_revise"], "C": ["c_main", "c_connect", "c_reasons", "c_two"], "V": ["v_multi"]}, {"P": ["p_oo", "p_heart"], "G": ["g_commas", "g_adj"], "W": ["w_inform", "w_edit", "w_visual"], "C": ["c_retell", "c_message", "c_illus"], "V": ["v_inflect"]}]}, {"topic": "Exploring Sound, Light, and Heat", "weeks": [{"P": ["p_silent", "p_heart"], "G": ["g_irrplural"], "W": ["w_sensepoem"], "C": ["c_infer", "c_narrator", "c_keyideas"], "V": ["v_multi", "v_senses"]}, {"P": ["p_aw", "p_heart"], "G": ["g_irrverb"], "W": ["w_acrostic"], "C": ["c_illus", "c_infer", "c_elements", "c_compchar"], "V": ["v_reallife", "v_senses"]}, {"P": ["p_yey", "p_heart"], "G": ["g_irrplural", "g_irrverb", "g_agree"], "W": ["w_kinds"], "C": ["c_keyideas", "c_features", "c_genre"], "V": ["v_reallife"]}]}]}};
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
