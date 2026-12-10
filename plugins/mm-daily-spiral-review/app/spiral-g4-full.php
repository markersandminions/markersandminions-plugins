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
const GRADE = 4;
/* Daily Spiral Review content, Grade 4. All passages and questions are original. */
const STRANDS = {
  P:{n:"Spelling & Phonics", icon:"🔤", c:"#77CDD0"},
  G:{n:"Grammar", icon:"✏️", c:"#FBEA81"},
  W:{n:"Writing", icon:"📝", c:"#F297AE"},
  C:{n:"Comprehension", icon:"📖", c:"#C9B8F0"},
  V:{n:"Vocabulary", icon:"🔍", c:"#A8DDA0"}
};
const SETS = {ccss:"Common Core", best:"Florida B.E.S.T.", teks:"Texas TEKS", own:"My own standards"};
const STD = {
 "p_longa": {
  "n": "Long a and short a",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_longe": {
  "n": "Long e and short e",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_longo": {
  "n": "Long o and short o",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_longi": {
  "n": "Long i and short i",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_longu": {
  "n": "Long u and short u",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_closed": {
  "n": "Closed syllables",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_open": {
  "n": "Open syllables",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_vteam": {
  "n": "Vowel team syllables",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_vowelr": {
  "n": "Vowel r syllables",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_compound": {
  "n": "Compound words",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iv)",
   "Demonstrate and apply spelling knowledge by spelling words using advanced knowledge of syllable division patterns."
  ]
 },
 "p_vce": {
  "n": "VCe syllables",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_cle": {
  "n": "Consonant le syllables",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_softcg": {
  "n": "Hard and soft c and g",
  "ccss": [
   "L.4.2d",
   "Spell grade-appropriate words correctly, consulting references as needed."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_aror": {
  "n": "r controlled ar, or, oar, ore",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_erirur": {
  "n": "r controlled er, ir, ur",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_advsuf": {
  "n": "Adverb suffixes -ly, -ily, -ways, -wise",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_oo": {
  "n": "Long and short oo",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_adjsuf": {
  "n": "Adjective suffixes -ful, -ous, -ible, -able, -some",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_ouoi": {
  "n": "The ou and oi sounds",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_prefix1": {
  "n": "Prefixes trans-, pro-, sub-, super-, inter-",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(v)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of prefixes."
  ]
 },
 "p_homophone": {
  "n": "Homophones",
  "ccss": [
   "L.4.1g",
   "Correctly use frequently confused words (e.g., to, too, two; there, their)."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.2(B)(ii)",
   "Demonstrate and apply spelling knowledge by spelling homophones."
  ]
 },
 "p_negpre": {
  "n": "Negative prefixes de-, un-, in-, im-, dis-",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(v)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of prefixes."
  ]
 },
 "p_roots1": {
  "n": "Roots geo, archae, rupt",
  "ccss": [
   "L.4.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., telegraph, photograph, autograph)."
  ],
  "best": [
   "ELA.4.V.1.2",
   "Apply knowledge of common Greek and Latin roots, base words, and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "4.3(C)",
   "Determine the meaning of and use words with affixes such as mis-, sub-, -ment, and -ity/ty and roots such as auto, graph, and meter."
  ]
 },
 "p_aw": {
  "n": "The aw sound: au, al, aw",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_nounsuf": {
  "n": "Noun suffixes -dom, -ity, -tion, -ment, -ness",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_roots2": {
  "n": "Roots miss, agri, duc, man",
  "ccss": [
   "L.4.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., telegraph, photograph, autograph)."
  ],
  "best": [
   "ELA.4.V.1.2",
   "Apply knowledge of common Greek and Latin roots, base words, and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "4.3(C)",
   "Determine the meaning of and use words with affixes such as mis-, sub-, -ment, and -ity/ty and roots such as auto, graph, and meter."
  ]
 },
 "p_air": {
  "n": "The air sound: air, are, ear",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_endings": {
  "n": "Adding endings with spelling changes",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_schwa": {
  "n": "Final schwa el and en",
  "ccss": [
   "RF.4.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.4.F.1.3a",
   "Use knowledge of grade-level phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "4.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_roots3": {
  "n": "Roots ven, migr, graph, mit, aud",
  "ccss": [
   "L.4.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., telegraph, photograph, autograph)."
  ],
  "best": [
   "ELA.4.V.1.2",
   "Apply knowledge of common Greek and Latin roots, base words, and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "4.3(C)",
   "Determine the meaning of and use words with affixes such as mis-, sub-, -ment, and -ity/ty and roots such as auto, graph, and meter."
  ]
 },
 "g_prep": {
  "n": "Prepositional phrases",
  "ccss": [
   "L.4.1e",
   "Form and use prepositional phrases."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(vi)",
   "Edit drafts using standard English conventions, including prepositions and prepositional phrases."
  ]
 },
 "g_adjorder": {
  "n": "Order of adjectives",
  "ccss": [
   "L.4.1d",
   "Order adjectives within sentences according to conventional patterns (e.g., a small red bag rather than a red small bag)."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(iv)",
   "Edit drafts using standard English conventions, including adjectives, including their comparative and superlative forms."
  ]
 },
 "g_frag": {
  "n": "Complete sentences and fragments",
  "ccss": [
   "L.4.1f",
   "Produce complete sentences, recognizing and correcting inappropriate fragments and run-ons."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(i)",
   "Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."
  ]
 },
 "g_runon": {
  "n": "Run on sentences",
  "ccss": [
   "L.4.1f",
   "Produce complete sentences, recognizing and correcting inappropriate fragments and run-ons."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(i)",
   "Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."
  ]
 },
 "g_words": {
  "n": "Precise word choice",
  "ccss": [
   "L.4.3a",
   "Choose words and phrases to convey ideas precisely."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "g_commas": {
  "n": "Comma rules",
  "ccss": [
   "L.4.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(x)",
   "Edit drafts using standard English conventions, including punctuation marks, including apostrophes in possessives, commas in compound sentences, and quotation marks in dialogue."
  ]
 },
 "g_compcomma": {
  "n": "Commas in compound sentences",
  "ccss": [
   "L.4.2c",
   "Use a comma before a coordinating conjunction in a compound sentence."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(x)",
   "Edit drafts using standard English conventions, including punctuation marks, including apostrophes in possessives, commas in compound sentences, and quotation marks in dialogue."
  ]
 },
 "g_quote": {
  "n": "Quotation marks and commas in dialogue",
  "ccss": [
   "L.4.2b",
   "Use commas and quotation marks to mark direct speech and quotations from a text."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(x)",
   "Edit drafts using standard English conventions, including punctuation marks, including apostrophes in possessives, commas in compound sentences, and quotation marks in dialogue."
  ]
 },
 "g_modal": {
  "n": "Modal auxiliaries",
  "ccss": [
   "L.4.1c",
   "Use modal auxiliaries (e.g., can, may, must) to convey various conditions."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_sva": {
  "n": "Subject and verb agreement",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(i)",
   "Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."
  ]
 },
 "g_svaint": {
  "n": "Agreement with words in between",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(i)",
   "Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."
  ]
 },
 "g_pronante": {
  "n": "Pronouns and antecedents",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including reflexive."
  ]
 },
 "g_pronouns": {
  "n": "Pronoun case",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including reflexive."
  ]
 },
 "g_progressive": {
  "n": "Progressive verb tenses",
  "ccss": [
   "L.4.1b",
   "Form and use the progressive (e.g., I was walking; I am walking; I will be walking) verb tenses."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_confused": {
  "n": "Frequently confused words",
  "ccss": [
   "L.4.1g",
   "Correctly use frequently confused words (e.g., to, too, two; there, their)."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.3(D)",
   "Identify, use, and explain the meaning of homophones such as reign/rain."
  ]
 },
 "g_reladv": {
  "n": "Relative adverbs",
  "ccss": [
   "L.4.1a",
   "Use relative pronouns (who, whose, whom, which, that) and relative adverbs (where, when, why)."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_relpron": {
  "n": "Relative pronouns",
  "ccss": [
   "L.4.1a",
   "Use relative pronouns (who, whose, whom, which, that) and relative adverbs (where, when, why)."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including reflexive."
  ]
 },
 "g_punceffect": {
  "n": "Punctuation for effect",
  "ccss": [
   "L.4.3b",
   "Choose punctuation for effect."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(x)",
   "Edit drafts using standard English conventions, including punctuation marks, including apostrophes in possessives, commas in compound sentences, and quotation marks in dialogue."
  ]
 },
 "g_suffix": {
  "n": "Suffixes and parts of speech",
  "ccss": [
   "L.4.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., telegraph, photograph, autograph)."
  ],
  "best": [
   "ELA.4.V.1.2",
   "Apply knowledge of common Greek and Latin roots, base words, and affixes to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "4.3(C)",
   "Determine the meaning of and use words with affixes such as mis-, sub-, -ment, and -ity/ty and roots such as auto, graph, and meter."
  ]
 },
 "g_caps": {
  "n": "Capitalization",
  "ccss": [
   "L.4.2a",
   "Use correct capitalization."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(ix)",
   "Edit drafts using standard English conventions, including capitalization of historical periods, events, and documents; titles of books; stories and essays; and languages, races, and nationalities."
  ]
 },
 "g_modifiers": {
  "n": "Adjectives and adverbs",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(iv)",
   "Edit drafts using standard English conventions, including adjectives, including their comparative and superlative forms."
  ]
 },
 "g_conj": {
  "n": "Conjunctions",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(viii)",
   "Edit drafts using standard English conventions, including coordinating conjunctions to form compound subjects, predicates, and sentences."
  ]
 },
 "g_shifts": {
  "n": "Shifts in verb tense and number",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_verbals": {
  "n": "Gerunds, infinitives and participles",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_appos": {
  "n": "Appositives",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_clauses": {
  "n": "Main and subordinate clauses",
  "ccss": [
   "L.4.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_possess": {
  "n": "Possessives",
  "ccss": [
   "L.4.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)(x)",
   "Edit drafts using standard English conventions, including punctuation marks, including apostrophes in possessives, commas in compound sentences, and quotation marks in dialogue."
  ]
 },
 "w_sources": {
  "n": "Gather information from sources",
  "ccss": [
   "W.4.8",
   "Recall relevant information from experiences or gather relevant information from print and digital sources; take notes and categorize information, and provide a list of sources."
  ],
  "best": [
   "ELA.4.C.4.1",
   "Conduct research to answer a question, organizing information about the topic and using multiple valid sources."
  ],
  "teks": [
   "4.13(C)",
   "Identify and gather relevant information from a variety of sources."
  ]
 },
 "w_credible": {
  "n": "Choose credible sources",
  "ccss": [
   "W.4.8",
   "Recall relevant information from experiences or gather relevant information from print and digital sources; take notes and categorize information, and provide a list of sources."
  ],
  "best": [
   "ELA.4.C.4.1",
   "Conduct research to answer a question, organizing information about the topic and using multiple valid sources."
  ],
  "teks": [
   "4.13(C)",
   "Identify and gather relevant information from a variety of sources."
  ]
 },
 "w_research": {
  "n": "Focus a research topic",
  "ccss": [
   "W.4.7",
   "Conduct short research projects that build knowledge through investigation of different aspects of a topic."
  ],
  "best": [
   "ELA.4.C.4.1",
   "Conduct research to answer a question, organizing information about the topic and using multiple valid sources."
  ],
  "teks": [
   "4.13(A)",
   "Generate and clarify questions on a topic for formal and informal inquiry."
  ]
 },
 "w_prompt": {
  "n": "Analyze a prompt",
  "ccss": [
   "W.4.4",
   "Produce clear and coherent writing in which the development and organization are appropriate to task, purpose, and audience."
  ],
  "best": [
   "ELA.4.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "4.11(A)",
   "Plan a first draft by selecting a genre for a particular topic, purpose, and audience using a range of strategies such as brainstorming, freewriting, and mapping."
  ]
 },
 "w_organize": {
  "n": "Plan and organize",
  "ccss": [
   "W.4.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, and editing."
  ],
  "best": [
   "ELA.4.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "4.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_topic": {
  "n": "Introduce the topic",
  "ccss": [
   "W.4.2a",
   "Introduce a topic clearly and group related information in paragraphs and sections; include formatting (e.g., headings), illustrations, and multimedia when useful to aiding comprehension."
  ],
  "best": [
   "ELA.4.C.1.4",
   "Write expository texts about a topic, using multiple sources, elaboration, and an organizational structure with transitions."
  ],
  "teks": [
   "4.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_details": {
  "n": "Develop the topic with details",
  "ccss": [
   "W.4.2b",
   "Develop the topic with facts, definitions, concrete details, quotations, or other information and examples related to the topic."
  ],
  "best": [
   "ELA.4.C.1.4",
   "Write expository texts about a topic, using multiple sources, elaboration, and an organizational structure with transitions."
  ],
  "teks": [
   "4.11(B)(ii)",
   "Develop drafts into a focused, structured, and coherent piece of writing by developing an engaging idea with relevant details."
  ]
 },
 "w_link": {
  "n": "Linking words and transitions",
  "ccss": [
   "W.4.2c",
   "Link ideas within categories of information using words and phrases (e.g., another, for example, also, because)."
  ],
  "best": [
   "ELA.4.C.1.4",
   "Write expository texts about a topic, using multiple sources, elaboration, and an organizational structure with transitions."
  ],
  "teks": [
   "4.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_end": {
  "n": "Write a conclusion",
  "ccss": [
   "W.4.2e",
   "Provide a concluding statement or section related to the information or explanation presented."
  ],
  "best": [
   "ELA.4.C.1.4",
   "Write expository texts about a topic, using multiple sources, elaboration, and an organizational structure with transitions."
  ],
  "teks": [
   "4.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_opinion": {
  "n": "State an opinion or claim",
  "ccss": [
   "W.4.1a",
   "Introduce a topic or text clearly, state an opinion, and create an organizational structure in which related ideas are grouped to support the writer's purpose."
  ],
  "best": [
   "ELA.4.C.1.3",
   "Write to make a claim supporting a perspective with logical reasons, using evidence from multiple sources, elaboration, and an organizational structure with transitions."
  ],
  "teks": [
   "4.12(C)",
   "Compose argumentative texts, including opinion essays, using genre characteristics and craft."
  ]
 },
 "w_reasons": {
  "n": "Reasons and evidence",
  "ccss": [
   "W.4.1b",
   "Provide reasons that are supported by facts and details."
  ],
  "best": [
   "ELA.4.C.1.3",
   "Write to make a claim supporting a perspective with logical reasons, using evidence from multiple sources, elaboration, and an organizational structure with transitions."
  ],
  "teks": [
   "4.12(C)",
   "Compose argumentative texts, including opinion essays, using genre characteristics and craft."
  ]
 },
 "w_evidence": {
  "n": "Use text evidence",
  "ccss": [
   "W.4.9",
   "Draw evidence from literary or informational texts to support analysis, reflection, and research."
  ],
  "best": [
   "ELA.4.C.1.3",
   "Write to make a claim supporting a perspective with logical reasons, using evidence from multiple sources, elaboration, and an organizational structure with transitions."
  ],
  "teks": [
   "4.7(C)",
   "Use text evidence to support an appropriate response."
  ]
 },
 "w_vocab": {
  "n": "Precise and topic words",
  "ccss": [
   "W.4.2d",
   "Use precise language and domain-specific vocabulary to inform about or explain the topic."
  ],
  "best": [
   "ELA.4.V.1.1",
   "Use grade-level academic vocabulary appropriately in speaking and writing."
  ],
  "teks": [
   "4.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_fluency": {
  "n": "Sentence fluency",
  "ccss": [
   "W.4.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, and editing."
  ],
  "best": [
   "ELA.4.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "4.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_revise": {
  "n": "Revise to add detail",
  "ccss": [
   "W.4.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, and editing."
  ],
  "best": [
   "ELA.4.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "4.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_edit": {
  "n": "Edit for conventions",
  "ccss": [
   "W.4.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, and editing."
  ],
  "best": [
   "ELA.4.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "w_formal": {
  "n": "Formal English",
  "ccss": [
   "L.4.3c",
   "Differentiate between contexts that call for formal English (e.g., presenting ideas) and situations where informal discourse is appropriate (e.g., small-group discussion)."
  ],
  "best": [
   "ELA.4.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "4.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "w_visual": {
  "n": "Visuals and formatting",
  "ccss": [
   "W.4.2a",
   "Introduce a topic clearly and group related information in paragraphs and sections; include formatting (e.g., headings), illustrations, and multimedia when useful to aiding comprehension."
  ],
  "best": [
   "ELA.4.C.5.1",
   "Arrange multimedia elements to create emphasis in oral or written tasks."
  ],
  "teks": [
   "4.13(H)",
   "Use an appropriate mode of delivery, whether written, oral, or multimodal, to present results."
  ]
 },
 "w_present": {
  "n": "Multimedia presentations",
  "ccss": [
   "SL.4.4",
   "Report on a topic or text, tell a story, or recount an experience in an organized manner, using appropriate facts and relevant, descriptive details to support main ideas or themes; speak clearly at an understandable pace."
  ],
  "best": [
   "ELA.4.C.2.1",
   "Present information orally, in a logical sequence, using nonverbal cues, appropriate volume, and clear pronunciation."
  ],
  "teks": [
   "4.1(C)",
   "Express an opinion supported by accurate information, employing eye contact, speaking rate, volume, enunciation, and the conventions of language to communicate ideas effectively."
  ]
 },
 "w_narrchar": {
  "n": "Develop characters and situation",
  "ccss": [
   "W.4.3a",
   "Orient the reader by establishing a situation and introducing a narrator and/or characters; organize an event sequence that unfolds naturally."
  ],
  "best": [
   "ELA.4.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as descriptions and transitional words and phrases."
  ],
  "teks": [
   "4.12(A)",
   "Compose literary texts such as personal narratives and poetry using genre characteristics and craft."
  ]
 },
 "w_dialogue": {
  "n": "Dialogue and description",
  "ccss": [
   "W.4.3b",
   "Use dialogue and description to develop experiences and events or show the responses of characters to situations."
  ],
  "best": [
   "ELA.4.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as descriptions and transitional words and phrases."
  ],
  "teks": [
   "4.12(A)",
   "Compose literary texts such as personal narratives and poetry using genre characteristics and craft."
  ]
 },
 "w_seq": {
  "n": "Event order and transitions",
  "ccss": [
   "W.4.3c",
   "Use a variety of transitional words and phrases to manage the sequence of events."
  ],
  "best": [
   "ELA.4.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as descriptions and transitional words and phrases."
  ],
  "teks": [
   "4.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_sensory": {
  "n": "Concrete and sensory details",
  "ccss": [
   "W.4.3d",
   "Use concrete words and phrases and sensory details to convey experiences and events precisely."
  ],
  "best": [
   "ELA.4.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as descriptions and transitional words and phrases."
  ],
  "teks": [
   "4.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_narrend": {
  "n": "Narrative endings",
  "ccss": [
   "W.4.3e",
   "Provide a conclusion that follows from the narrated experiences or events."
  ],
  "best": [
   "ELA.4.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as descriptions and transitional words and phrases."
  ],
  "teks": [
   "4.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_histfic": {
  "n": "Historical fiction",
  "ccss": [
   "W.4.3",
   "Write narratives to develop real or imagined experiences or events using effective technique, descriptive details, and clear event sequences."
  ],
  "best": [
   "ELA.4.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as descriptions and transitional words and phrases."
  ],
  "teks": [
   "4.12(A)",
   "Compose literary texts such as personal narratives and poetry using genre characteristics and craft."
  ]
 },
 "w_cinquain": {
  "n": "Cinquain poems",
  "ccss": [
   "RL.4.5",
   "Explain major differences between poems, drama, and prose, and refer to the structural elements of poems (e.g., verse, rhythm, meter) and drama (e.g., casts of characters, settings, descriptions, dialogue, stage directions) when writing or speaking about a text."
  ],
  "best": [
   "ELA.4.R.1.4",
   "Explain how rhyme and structure create meaning in a poem."
  ],
  "teks": [
   "4.12(A)",
   "Compose literary texts such as personal narratives and poetry using genre characteristics and craft."
  ]
 },
 "w_kinds": {
  "n": "Kinds of writing",
  "ccss": [
   "W.4.4",
   "Produce clear and coherent writing in which the development and organization are appropriate to task, purpose, and audience."
  ],
  "best": [
   "ELA.4.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "4.11(A)",
   "Plan a first draft by selecting a genre for a particular topic, purpose, and audience using a range of strategies such as brainstorming, freewriting, and mapping."
  ]
 },
 "c_askq": {
  "n": "Ask and answer questions",
  "ccss": [
   "RL.4.1",
   "Refer to details and examples in a text when explaining what the text says explicitly and when drawing inferences from the text."
  ],
  "best": [
   "ELA.4.R.2.2",
   "Explain how relevant details support the central idea, implied or explicit."
  ],
  "teks": [
   "4.6(B)",
   "Generate questions about text before, during, and after reading to deepen understanding and gain information."
  ]
 },
 "c_main": {
  "n": "Main idea and supporting details",
  "ccss": [
   "RI.4.2",
   "Determine the main idea of a text and explain how it is supported by key details; summarize the text."
  ],
  "best": [
   "ELA.4.R.2.2",
   "Explain how relevant details support the central idea, implied or explicit."
  ],
  "teks": [
   "4.9(D)(i)",
   "Recognize characteristics and structures of informational text, including the central idea with supporting evidence."
  ]
 },
 "c_summ": {
  "n": "Summarize",
  "ccss": [
   "RI.4.2",
   "Determine the main idea of a text and explain how it is supported by key details; summarize the text."
  ],
  "best": [
   "ELA.4.R.3.2",
   "Summarize a text to enhance comprehension: a. Include plot and theme for a literary text; b. Include the central idea and relevant details for an informational text."
  ],
  "teks": [
   "4.7(D)",
   "Retell, paraphrase, or summarize texts in ways that maintain meaning and logical order."
  ]
 },
 "c_infer": {
  "n": "Draw inferences",
  "ccss": [
   "RL.4.1",
   "Refer to details and examples in a text when explaining what the text says explicitly and when drawing inferences from the text."
  ],
  "best": [
   "ELA.4.R.2.2",
   "Explain how relevant details support the central idea, implied or explicit."
  ],
  "teks": [
   "4.6(F)",
   "Make inferences and use evidence to support understanding."
  ]
 },
 "c_important": {
  "n": "Important and unimportant information",
  "ccss": [
   "RI.4.2",
   "Determine the main idea of a text and explain how it is supported by key details; summarize the text."
  ],
  "best": [
   "ELA.4.R.2.2",
   "Explain how relevant details support the central idea, implied or explicit."
  ],
  "teks": [
   "4.6(G)",
   "Evaluate details read to determine key ideas."
  ]
 },
 "c_pov": {
  "n": "Narrator's point of view",
  "ccss": [
   "RL.4.6",
   "Compare and contrast the point of view from which different stories are narrated, including the difference between first- and third-person narrations."
  ],
  "best": [
   "ELA.4.R.1.3",
   "Identify the narrator's point of view and explain the difference between a narrator's point of view and character perspective in a literary text."
  ],
  "teks": [
   "4.10(E)",
   "Identify and understand the use of literary devices, including first- or third-person point of view."
  ]
 },
 "c_authpov": {
  "n": "Author's perspective",
  "ccss": [
   "RI.4.8",
   "Explain how an author uses reasons and evidence to support particular points in a text."
  ],
  "best": [
   "ELA.4.R.2.3",
   "Explain an author's perspective toward a topic in an informational text."
  ],
  "teks": [
   "4.10(A)",
   "Explain the author's purpose and message within a text."
  ]
 },
 "c_story": {
  "n": "Characters, setting and plot",
  "ccss": [
   "RL.4.3",
   "Describe in depth a character, setting, or event in a story or drama, drawing on specific details in the text (e.g., a character's thoughts, words, or actions)."
  ],
  "best": [
   "ELA.4.R.1.1",
   "Explain how setting, events, conflict, and character development contribute to the plot in a literary text."
  ],
  "teks": [
   "4.8(B)",
   "Explain the interactions of the characters and the changes they undergo."
  ]
 },
 "c_theme": {
  "n": "Theme",
  "ccss": [
   "RL.4.2",
   "Determine a theme of a story, drama, or poem from details in the text; summarize the text."
  ],
  "best": [
   "ELA.4.R.1.2",
   "Explain a stated or implied theme and how it develops, using details, in a literary text."
  ],
  "teks": [
   "4.8(A)",
   "Infer basic themes supported by text evidence."
  ]
 },
 "c_comptheme": {
  "n": "Compare themes and events in stories",
  "ccss": [
   "RL.4.9",
   "Compare and contrast the treatment of similar themes and topics (e.g., opposition of good and evil) and patterns of events (e.g., the quest) in stories, myths, and traditional literature from different cultures."
  ],
  "best": [
   "ELA.4.R.1.2",
   "Explain a stated or implied theme and how it develops, using details, in a literary text."
  ],
  "teks": [
   "4.7(B)",
   "Write responses that demonstrate understanding of texts, including comparing and contrasting ideas across a variety of sources."
  ]
 },
 "c_poetry": {
  "n": "Poetry and its structure",
  "ccss": [
   "RL.4.5",
   "Explain major differences between poems, drama, and prose, and refer to the structural elements of poems (e.g., verse, rhythm, meter) and drama (e.g., casts of characters, settings, descriptions, dialogue, stage directions) when writing or speaking about a text."
  ],
  "best": [
   "ELA.4.R.1.4",
   "Explain how rhyme and structure create meaning in a poem."
  ],
  "teks": [
   "4.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices such as alliteration and assonance achieves specific purposes."
  ]
 },
 "c_structure": {
  "n": "Text structure",
  "ccss": [
   "RI.4.5",
   "Describe the overall structure (e.g., chronology, comparison, cause/effect, problem/solution) of events, ideas, concepts, or information in a text or part of a text."
  ],
  "best": [
   "ELA.4.R.2.1",
   "Explain how text features contribute to the meaning and identify the text structures of problem/solution, sequence, and description in texts."
  ],
  "teks": [
   "4.9(D)(iii)",
   "Recognize characteristics and structures of informational text, including organizational patterns such as compare and contrast."
  ]
 },
 "c_connect": {
  "n": "Explain events and ideas",
  "ccss": [
   "RI.4.3",
   "Explain events, procedures, ideas, or concepts in a historical, scientific, or technical text, including what happened and why, based on specific information in the text."
  ],
  "best": [
   "ELA.4.R.2.1",
   "Explain how text features contribute to the meaning and identify the text structures of problem/solution, sequence, and description in texts."
  ],
  "teks": [
   "4.9(D)(iii)",
   "Recognize characteristics and structures of informational text, including organizational patterns such as compare and contrast."
  ]
 },
 "c_features": {
  "n": "Text features",
  "ccss": [
   "RI.4.7",
   "Interpret information presented visually, orally, or quantitatively (e.g., in charts, graphs, diagrams, time lines, animations, or interactive elements on Web pages) and explain how the information contributes to an understanding of the text in which it appears."
  ],
  "best": [
   "ELA.4.R.2.1",
   "Explain how text features contribute to the meaning and identify the text structures of problem/solution, sequence, and description in texts."
  ],
  "teks": [
   "4.10(C)",
   "Analyze the author's use of print and graphic features to achieve specific purposes."
  ]
 },
 "c_visual": {
  "n": "Information presented visually",
  "ccss": [
   "RI.4.7",
   "Interpret information presented visually, orally, or quantitatively (e.g., in charts, graphs, diagrams, time lines, animations, or interactive elements on Web pages) and explain how the information contributes to an understanding of the text in which it appears."
  ],
  "best": [
   "ELA.4.R.2.1",
   "Explain how text features contribute to the meaning and identify the text structures of problem/solution, sequence, and description in texts."
  ],
  "teks": [
   "4.9(D)(ii)",
   "Recognize characteristics and structures of informational text, including features such as pronunciation guides and diagrams to support understanding."
  ]
 },
 "c_reasons": {
  "n": "Author's reasons and evidence",
  "ccss": [
   "RI.4.8",
   "Explain how an author uses reasons and evidence to support particular points in a text."
  ],
  "best": [
   "ELA.4.R.2.4",
   "Explain an author's claim and the reasons and evidence used to support the claim."
  ],
  "teks": [
   "4.9(E)(ii)",
   "Recognize characteristics and structures of argumentative text by explaining how the author has used facts for an argument."
  ]
 },
 "c_integrate": {
  "n": "Integrate information from two texts",
  "ccss": [
   "RI.4.9",
   "Integrate information from two texts on the same topic in order to write or speak about the subject knowledgeably."
  ],
  "best": [
   "ELA.4.R.3.3",
   "Compare and contrast accounts of the same event using primary and/or secondary sources."
  ],
  "teks": [
   "4.6(H)",
   "Synthesize information to create new understanding."
  ]
 },
 "c_accounts": {
  "n": "Firsthand and secondhand accounts",
  "ccss": [
   "RI.4.6",
   "Compare and contrast a firsthand and secondhand account of the same event or topic; describe the differences in focus and the information provided."
  ],
  "best": [
   "ELA.4.R.3.3",
   "Compare and contrast accounts of the same event using primary and/or secondary sources."
  ],
  "teks": [
   "4.13(D)",
   "Identify primary and secondary sources."
  ]
 },
 "c_two": {
  "n": "Compare two texts on one topic",
  "ccss": [
   "RI.4.9",
   "Integrate information from two texts on the same topic in order to write or speak about the subject knowledgeably."
  ],
  "best": [
   "ELA.4.R.3.3",
   "Compare and contrast accounts of the same event using primary and/or secondary sources."
  ],
  "teks": [
   "4.7(B)",
   "Write responses that demonstrate understanding of texts, including comparing and contrasting ideas across a variety of sources."
  ]
 },
 "c_oral": {
  "n": "A story and its oral or visual version",
  "ccss": [
   "RL.4.7",
   "Make connections between the text of a story or drama and a visual or oral presentation of the text, identifying where each version reflects specific descriptions and directions in the text."
  ],
  "best": [
   "ELA.4.R.3.2",
   "Summarize a text to enhance comprehension: a. Include plot and theme for a literary text; b. Include the central idea and relevant details for an informational text."
  ],
  "teks": [
   "4.9(F)",
   "Recognize characteristics of multimodal and digital texts."
  ]
 },
 "v_idiom": {
  "n": "Idioms",
  "ccss": [
   "L.4.5b",
   "Recognize and explain the meaning of common idioms, adages, and proverbs."
  ],
  "best": [
   "ELA.4.V.1.3",
   "Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."
  ],
  "teks": [
   "4.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices such as alliteration and assonance achieves specific purposes."
  ]
 },
 "v_simile": {
  "n": "Similes and metaphors",
  "ccss": [
   "L.4.5a",
   "Explain the meaning of simple similes and metaphors (e.g., as pretty as a picture) in context."
  ],
  "best": [
   "ELA.4.R.3.1",
   "Explain how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "4.9(B)",
   "Explain figurative language such as simile, metaphor, and personification that the poet uses to create images."
  ]
 },
 "v_figurative": {
  "n": "Figurative language",
  "ccss": [
   "RL.4.4",
   "Determine the meaning of words and phrases as they are used in a text, including those that allude to significant characters found in mythology (e.g., Herculean)."
  ],
  "best": [
   "ELA.4.R.3.1",
   "Explain how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "4.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices such as alliteration and assonance achieves specific purposes."
  ]
 },
 "v_personif": {
  "n": "Personification",
  "ccss": [
   "L.4.5",
   "Demonstrate understanding of figurative language, word relationships, and nuances in word meanings."
  ],
  "best": [
   "ELA.4.R.3.1",
   "Explain how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "4.9(B)",
   "Explain figurative language such as simile, metaphor, and personification that the poet uses to create images."
  ]
 },
 "v_alliter": {
  "n": "Alliteration and assonance",
  "ccss": [
   "RL.4.4",
   "Determine the meaning of words and phrases as they are used in a text, including those that allude to significant characters found in mythology (e.g., Herculean)."
  ],
  "best": [
   "ELA.4.R.3.1",
   "Explain how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "4.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices such as alliteration and assonance achieves specific purposes."
  ]
 },
 "v_imagery": {
  "n": "Imagery and descriptive language",
  "ccss": [
   "RL.4.4",
   "Determine the meaning of words and phrases as they are used in a text, including those that allude to significant characters found in mythology (e.g., Herculean)."
  ],
  "best": [
   "ELA.4.R.3.1",
   "Explain how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "4.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices such as alliteration and assonance achieves specific purposes."
  ]
 },
 "v_context": {
  "n": "Context clues",
  "ccss": [
   "L.4.4a",
   "Use context (e.g., definitions, examples, or restatements in text) as a clue to the meaning of a word or phrase."
  ],
  "best": [
   "ELA.4.V.1.3",
   "Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."
  ],
  "teks": [
   "4.3(B)",
   "Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."
  ]
 },
 "v_domain": {
  "n": "Academic and domain specific words",
  "ccss": [
   "RI.4.4",
   "Determine the meaning of general academic and domain-specific words or phrases in a text relevant to a grade 4 topic or subject area."
  ],
  "best": [
   "ELA.4.V.1.1",
   "Use grade-level academic vocabulary appropriately in speaking and writing."
  ],
  "teks": [
   "4.3(B)",
   "Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."
  ]
 },
 "v_multi": {
  "n": "Multiple meaning words",
  "ccss": [
   "L.4.4",
   "Determine or clarify the meaning of unknown and multiple-meaning words and phrases based on grade 4 reading and content, choosing flexibly from a range of strategies."
  ],
  "best": [
   "ELA.4.V.1.3",
   "Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."
  ],
  "teks": [
   "4.3(B)",
   "Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."
  ]
 },
 "v_precise": {
  "n": "Precise action and feeling words",
  "ccss": [
   "L.4.6",
   "Acquire and use accurately grade-appropriate general academic and domain-specific words and phrases, including those that signal precise actions, emotions, or states of being (e.g., quizzed, whined, stammered) and that are basic to a particular topic (e.g., wildlife, conservation, and endangered when discussing animal preservation)."
  ],
  "best": [
   "ELA.4.V.1.1",
   "Use grade-level academic vocabulary appropriately in speaking and writing."
  ],
  "teks": [
   "4.7(F)",
   "Respond using newly acquired vocabulary as appropriate."
  ]
 },
 "v_allusion": {
  "n": "Words from mythology",
  "ccss": [
   "RL.4.4",
   "Determine the meaning of words and phrases as they are used in a text, including those that allude to significant characters found in mythology (e.g., Herculean)."
  ],
  "best": [
   "ELA.4.V.1.3",
   "Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."
  ],
  "teks": [
   "4.9(A)",
   "Demonstrate knowledge of distinguishing characteristics of well-known children's literature such as folktales, fables, legends, myths, and tall tales."
  ]
 }
};
/* skills are what programs put in order; std is the standard key shown on the slide */
const SKILLS = {
 "p_longa": {
  "s": "P",
  "n": "Long a and short a",
  "std": "p_longa"
 },
 "p_longe": {
  "s": "P",
  "n": "Long e and short e",
  "std": "p_longe"
 },
 "p_longo": {
  "s": "P",
  "n": "Long o and short o",
  "std": "p_longo"
 },
 "p_longi": {
  "s": "P",
  "n": "Long i and short i",
  "std": "p_longi"
 },
 "p_longu": {
  "s": "P",
  "n": "Long u and short u",
  "std": "p_longu"
 },
 "p_closed": {
  "s": "P",
  "n": "Closed syllables",
  "std": "p_closed"
 },
 "p_open": {
  "s": "P",
  "n": "Open syllables",
  "std": "p_open"
 },
 "p_vteam": {
  "s": "P",
  "n": "Vowel team syllables",
  "std": "p_vteam"
 },
 "p_vowelr": {
  "s": "P",
  "n": "Vowel r syllables",
  "std": "p_vowelr"
 },
 "p_compound": {
  "s": "P",
  "n": "Compound words",
  "std": "p_compound"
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
 "p_softcg": {
  "s": "P",
  "n": "Hard and soft c and g",
  "std": "p_softcg"
 },
 "p_aror": {
  "s": "P",
  "n": "r controlled ar, or, oar, ore",
  "std": "p_aror"
 },
 "p_erirur": {
  "s": "P",
  "n": "r controlled er, ir, ur",
  "std": "p_erirur"
 },
 "p_advsuf": {
  "s": "P",
  "n": "Adverb suffixes -ly, -ily, -ways, -wise",
  "std": "p_advsuf"
 },
 "p_oo": {
  "s": "P",
  "n": "Long and short oo",
  "std": "p_oo"
 },
 "p_adjsuf": {
  "s": "P",
  "n": "Adjective suffixes -ful, -ous, -ible, -able, -some",
  "std": "p_adjsuf"
 },
 "p_ouoi": {
  "s": "P",
  "n": "The ou and oi sounds",
  "std": "p_ouoi"
 },
 "p_prefix1": {
  "s": "P",
  "n": "Prefixes trans-, pro-, sub-, super-, inter-",
  "std": "p_prefix1"
 },
 "p_homophone": {
  "s": "P",
  "n": "Homophones",
  "std": "p_homophone"
 },
 "p_negpre": {
  "s": "P",
  "n": "Negative prefixes de-, un-, in-, im-, dis-",
  "std": "p_negpre"
 },
 "p_roots1": {
  "s": "P",
  "n": "Roots geo, archae, rupt",
  "std": "p_roots1"
 },
 "p_aw": {
  "s": "P",
  "n": "The aw sound: au, al, aw",
  "std": "p_aw"
 },
 "p_nounsuf": {
  "s": "P",
  "n": "Noun suffixes -dom, -ity, -tion, -ment, -ness",
  "std": "p_nounsuf"
 },
 "p_roots2": {
  "s": "P",
  "n": "Roots miss, agri, duc, man",
  "std": "p_roots2"
 },
 "p_air": {
  "s": "P",
  "n": "The air sound: air, are, ear",
  "std": "p_air"
 },
 "p_endings": {
  "s": "P",
  "n": "Adding endings with spelling changes",
  "std": "p_endings"
 },
 "p_schwa": {
  "s": "P",
  "n": "Final schwa el and en",
  "std": "p_schwa"
 },
 "p_roots3": {
  "s": "P",
  "n": "Roots ven, migr, graph, mit, aud",
  "std": "p_roots3"
 },
 "g_prep": {
  "s": "G",
  "n": "Prepositional phrases",
  "std": "g_prep"
 },
 "g_adjorder": {
  "s": "G",
  "n": "Order of adjectives",
  "std": "g_adjorder"
 },
 "g_frag": {
  "s": "G",
  "n": "Complete sentences and fragments",
  "std": "g_frag"
 },
 "g_runon": {
  "s": "G",
  "n": "Run on sentences",
  "std": "g_runon"
 },
 "g_words": {
  "s": "G",
  "n": "Precise word choice",
  "std": "g_words"
 },
 "g_commas": {
  "s": "G",
  "n": "Comma rules",
  "std": "g_commas"
 },
 "g_compcomma": {
  "s": "G",
  "n": "Commas in compound sentences",
  "std": "g_compcomma"
 },
 "g_quote": {
  "s": "G",
  "n": "Quotation marks and commas in dialogue",
  "std": "g_quote"
 },
 "g_modal": {
  "s": "G",
  "n": "Modal auxiliaries",
  "std": "g_modal"
 },
 "g_sva": {
  "s": "G",
  "n": "Subject and verb agreement",
  "std": "g_sva"
 },
 "g_svaint": {
  "s": "G",
  "n": "Agreement with words in between",
  "std": "g_svaint"
 },
 "g_pronante": {
  "s": "G",
  "n": "Pronouns and antecedents",
  "std": "g_pronante"
 },
 "g_pronouns": {
  "s": "G",
  "n": "Pronoun case",
  "std": "g_pronouns"
 },
 "g_progressive": {
  "s": "G",
  "n": "Progressive verb tenses",
  "std": "g_progressive"
 },
 "g_confused": {
  "s": "G",
  "n": "Frequently confused words",
  "std": "g_confused"
 },
 "g_reladv": {
  "s": "G",
  "n": "Relative adverbs",
  "std": "g_reladv"
 },
 "g_relpron": {
  "s": "G",
  "n": "Relative pronouns",
  "std": "g_relpron"
 },
 "g_punceffect": {
  "s": "G",
  "n": "Punctuation for effect",
  "std": "g_punceffect"
 },
 "g_suffix": {
  "s": "G",
  "n": "Suffixes and parts of speech",
  "std": "g_suffix"
 },
 "g_caps": {
  "s": "G",
  "n": "Capitalization",
  "std": "g_caps"
 },
 "g_modifiers": {
  "s": "G",
  "n": "Adjectives and adverbs",
  "std": "g_modifiers"
 },
 "g_conj": {
  "s": "G",
  "n": "Conjunctions",
  "std": "g_conj"
 },
 "g_shifts": {
  "s": "G",
  "n": "Shifts in verb tense and number",
  "std": "g_shifts"
 },
 "g_verbals": {
  "s": "G",
  "n": "Gerunds, infinitives and participles",
  "std": "g_verbals"
 },
 "g_appos": {
  "s": "G",
  "n": "Appositives",
  "std": "g_appos"
 },
 "g_clauses": {
  "s": "G",
  "n": "Main and subordinate clauses",
  "std": "g_clauses"
 },
 "g_possess": {
  "s": "G",
  "n": "Possessives",
  "std": "g_possess"
 },
 "w_sources": {
  "s": "W",
  "n": "Gather information from sources",
  "std": "w_sources"
 },
 "w_credible": {
  "s": "W",
  "n": "Choose credible sources",
  "std": "w_credible"
 },
 "w_research": {
  "s": "W",
  "n": "Focus a research topic",
  "std": "w_research"
 },
 "w_prompt": {
  "s": "W",
  "n": "Analyze a prompt",
  "std": "w_prompt"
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
 "w_details": {
  "s": "W",
  "n": "Develop the topic with details",
  "std": "w_details"
 },
 "w_link": {
  "s": "W",
  "n": "Linking words and transitions",
  "std": "w_link"
 },
 "w_end": {
  "s": "W",
  "n": "Write a conclusion",
  "std": "w_end"
 },
 "w_opinion": {
  "s": "W",
  "n": "State an opinion or claim",
  "std": "w_opinion"
 },
 "w_reasons": {
  "s": "W",
  "n": "Reasons and evidence",
  "std": "w_reasons"
 },
 "w_evidence": {
  "s": "W",
  "n": "Use text evidence",
  "std": "w_evidence"
 },
 "w_vocab": {
  "s": "W",
  "n": "Precise and topic words",
  "std": "w_vocab"
 },
 "w_fluency": {
  "s": "W",
  "n": "Sentence fluency",
  "std": "w_fluency"
 },
 "w_revise": {
  "s": "W",
  "n": "Revise to add detail",
  "std": "w_revise"
 },
 "w_edit": {
  "s": "W",
  "n": "Edit for conventions",
  "std": "w_edit"
 },
 "w_formal": {
  "s": "W",
  "n": "Formal English",
  "std": "w_formal"
 },
 "w_visual": {
  "s": "W",
  "n": "Visuals and formatting",
  "std": "w_visual"
 },
 "w_present": {
  "s": "W",
  "n": "Multimedia presentations",
  "std": "w_present"
 },
 "w_narrchar": {
  "s": "W",
  "n": "Develop characters and situation",
  "std": "w_narrchar"
 },
 "w_dialogue": {
  "s": "W",
  "n": "Dialogue and description",
  "std": "w_dialogue"
 },
 "w_seq": {
  "s": "W",
  "n": "Event order and transitions",
  "std": "w_seq"
 },
 "w_sensory": {
  "s": "W",
  "n": "Concrete and sensory details",
  "std": "w_sensory"
 },
 "w_narrend": {
  "s": "W",
  "n": "Narrative endings",
  "std": "w_narrend"
 },
 "w_histfic": {
  "s": "W",
  "n": "Historical fiction",
  "std": "w_histfic"
 },
 "w_cinquain": {
  "s": "W",
  "n": "Cinquain poems",
  "std": "w_cinquain"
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
  "n": "Main idea and supporting details",
  "std": "c_main"
 },
 "c_summ": {
  "s": "C",
  "n": "Summarize",
  "std": "c_summ"
 },
 "c_infer": {
  "s": "C",
  "n": "Draw inferences",
  "std": "c_infer"
 },
 "c_important": {
  "s": "C",
  "n": "Important and unimportant information",
  "std": "c_important"
 },
 "c_pov": {
  "s": "C",
  "n": "Narrator's point of view",
  "std": "c_pov"
 },
 "c_authpov": {
  "s": "C",
  "n": "Author's perspective",
  "std": "c_authpov"
 },
 "c_story": {
  "s": "C",
  "n": "Characters, setting and plot",
  "std": "c_story"
 },
 "c_theme": {
  "s": "C",
  "n": "Theme",
  "std": "c_theme"
 },
 "c_comptheme": {
  "s": "C",
  "n": "Compare themes and events in stories",
  "std": "c_comptheme"
 },
 "c_poetry": {
  "s": "C",
  "n": "Poetry and its structure",
  "std": "c_poetry"
 },
 "c_structure": {
  "s": "C",
  "n": "Text structure",
  "std": "c_structure"
 },
 "c_connect": {
  "s": "C",
  "n": "Explain events and ideas",
  "std": "c_connect"
 },
 "c_features": {
  "s": "C",
  "n": "Text features",
  "std": "c_features"
 },
 "c_visual": {
  "s": "C",
  "n": "Information presented visually",
  "std": "c_visual"
 },
 "c_reasons": {
  "s": "C",
  "n": "Author's reasons and evidence",
  "std": "c_reasons"
 },
 "c_integrate": {
  "s": "C",
  "n": "Integrate information from two texts",
  "std": "c_integrate"
 },
 "c_accounts": {
  "s": "C",
  "n": "Firsthand and secondhand accounts",
  "std": "c_accounts"
 },
 "c_two": {
  "s": "C",
  "n": "Compare two texts on one topic",
  "std": "c_two"
 },
 "c_oral": {
  "s": "C",
  "n": "A story and its oral or visual version",
  "std": "c_oral"
 },
 "v_idiom": {
  "s": "V",
  "n": "Idioms",
  "std": "v_idiom"
 },
 "v_simile": {
  "s": "V",
  "n": "Similes and metaphors",
  "std": "v_simile"
 },
 "v_figurative": {
  "s": "V",
  "n": "Figurative language",
  "std": "v_figurative"
 },
 "v_personif": {
  "s": "V",
  "n": "Personification",
  "std": "v_personif"
 },
 "v_alliter": {
  "s": "V",
  "n": "Alliteration and assonance",
  "std": "v_alliter"
 },
 "v_imagery": {
  "s": "V",
  "n": "Imagery and descriptive language",
  "std": "v_imagery"
 },
 "v_context": {
  "s": "V",
  "n": "Context clues",
  "std": "v_context"
 },
 "v_domain": {
  "s": "V",
  "n": "Academic and domain specific words",
  "std": "v_domain"
 },
 "v_multi": {
  "s": "V",
  "n": "Multiple meaning words",
  "std": "v_multi"
 },
 "v_precise": {
  "s": "V",
  "n": "Precise action and feeling words",
  "std": "v_precise"
 },
 "v_allusion": {
  "s": "V",
  "n": "Words from mythology",
  "std": "v_allusion"
 }
};
const BANK = [];
BANK.push(...[{"k": "p_longa", "p": "Which word has long a spelled ai?", "c": ["maintain", "magnet", "gallon", "matter"], "a": 0, "w": "In maintain, ai says long a in both main and tain. The other words have short a."}, {"k": "p_longa", "p": "Which word has long a spelled eigh?", "c": ["neighbor", "height", "length", "enter"], "a": 0, "w": "In neighbor, eigh says long a. In height, eigh says long i."}, {"k": "p_longa", "p": "Which word does NOT have the long a sound?", "c": ["hammer", "great", "tailor", "unveil"], "a": 0, "w": "Hammer has short a, as in cat. Great, tailor and unveil all have long a."}, {"k": "p_longa", "p": "Which word is spelled correctly?", "c": ["breakable", "brakeable", "breakible", "breakabel"], "a": 0, "w": "Break spells long a with ea. Add the suffix able to make breakable."}, {"k": "p_longa", "p": "Which word correctly fills the blank?", "x": "The artist will ______ her new painting at the show.", "c": ["unveil", "unvale", "unveal", "unvail"], "a": 0, "w": "Unveil has long a spelled ei, like in vein. It means to show something for the first time."}, {"k": "p_longa", "p": "What sound does ea make in the word great?", "c": ["long a, as in cake", "long e, as in bee", "short e, as in bed", "short a, as in cat"], "a": 0, "w": "Great is one of a few words where ea says long a, like break and steak."}, {"k": "p_longa", "p": "Tap the word with long a.", "t": "tap", "c": ["The", "brave", "firefighter", "rescued", "my", "cat."], "a": 1, "w": "Brave has a vowel, a consonant and a silent e, so the a is long. Cat has short a."}, {"k": "p_longa", "p": "Which word has BOTH short a and long a?", "c": ["pancake", "cupcake", "handstand", "payday"], "a": 0, "w": "Pan has short a and cake has long a. Handstand has only short a, and payday has only long a."}, {"k": "p_longa", "p": "In which word does the first a say long a?", "c": ["table", "tablet", "travel", "habit"], "a": 0, "w": "In table, the a ends the first syllable, ta, so it is long. The others have short a."}, {"k": "p_longa", "p": "Which word correctly fills the blank?", "x": "We rode the ______ under the busy city.", "c": ["subway", "subwai", "subwey", "subwae"], "a": 0, "w": "At the end of a word, long a is often spelled ay, as in subway and play."}, {"k": "p_longe", "p": "Which word has long e spelled ie?", "c": ["chief", "tried", "friend", "chef"], "a": 0, "w": "In chief, ie says long e. In tried, ie says long i, and in friend, ie says short e."}, {"k": "p_longe", "p": "What sound does ea make in the word thread?", "c": ["short e, as in bed", "long e, as in bee", "long a, as in cake", "short a, as in cat"], "a": 0, "w": "In thread, ea says short e, just like in bread and head."}, {"k": "p_longe", "p": "Which word has long e spelled e, consonant, silent e?", "c": ["trapeze", "travel", "center", "tremble"], "a": 0, "w": "In trapeze, the pattern eze makes the second e long. None of the other words has e, consonant, silent e."}, {"k": "p_longe", "p": "Which word does NOT have the long e sound?", "c": ["whenever", "between", "easy", "defeat"], "a": 0, "w": "Whenever has short e, as in bed. Between, easy and defeat all have long e."}, {"k": "p_longe", "p": "Which word correctly fills the blank?", "x": "The ______ swung from branch to branch at the zoo.", "c": ["monkey", "monky", "monkie", "monkee"], "a": 0, "w": "Monkey ends with long e spelled ey, like key and donkey."}, {"k": "p_longe", "p": "Which word is spelled correctly?", "c": ["referee", "referree", "refferee", "refuree"], "a": 0, "w": "Referee has one r in each spot and ends with ee, which spells long e."}, {"k": "p_longe", "p": "How many syllables are in the word disagreeable?", "c": ["5", "4", "6", "3"], "a": 0, "w": "Disagreeable has five syllables: dis, a, gree, a, ble."}, {"k": "p_longe", "p": "Which word has long e at the end spelled y?", "c": ["jelly", "fly", "deny", "reply"], "a": 0, "w": "In jelly, the final y says long e. In fly, deny and reply, the y says long i."}, {"k": "p_longe", "p": "Which word has BOTH short e and long e?", "c": ["seventeen", "freezing", "leaking", "beetle"], "a": 0, "w": "Sev has short e and teen has long e. The other words have long e but no short e."}, {"k": "p_longe", "p": "Tap the word with long e.", "t": "tap", "c": ["That", "cool", "breeze", "felt", "so", "good."], "a": 2, "w": "In breeze, ee spells long e. Felt has short e."}, {"k": "p_longo", "p": "Which word has long o spelled oa?", "c": ["oath", "broad", "cotton", "office"], "a": 0, "w": "In oath, oa says long o, as in boat. In broad, oa makes a different sound."}, {"k": "p_longo", "p": "Which word has long o spelled oe?", "c": ["goes", "does", "shoes", "canoe"], "a": 0, "w": "In goes, oe says long o. In does, shoes and canoe, oe makes other sounds."}, {"k": "p_longo", "p": "What sound does ow make at the end of narrow?", "c": ["long o, as in boat", "ow, as in cow", "short o, as in hot", "oo, as in moon"], "a": 0, "w": "At the end of narrow, ow says long o, like in follow and yellow."}, {"k": "p_longo", "p": "In which word does the first o say long o?", "c": ["stolen", "socket", "monitor", "modify"], "a": 0, "w": "In stolen, the o ends the first syllable, sto, so it is long. The others have short o."}, {"k": "p_longo", "p": "Which word does NOT have the long o sound?", "c": ["socket", "telescope", "approachable", "scroll"], "a": 0, "w": "Socket has short o, as in hot. Telescope, approachable and scroll all have long o."}, {"k": "p_longo", "p": "Which word is spelled correctly?", "c": ["telescope", "telescoap", "teliscope", "telescop"], "a": 0, "w": "Telescope ends with scope. The silent e makes the o long."}, {"k": "p_longo", "p": "Which word correctly fills the blank?", "x": "Please ______ the leader to the gym.", "c": ["follow", "folow", "follo", "foller"], "a": 0, "w": "Follow has a double l, and it ends with long o spelled ow."}, {"k": "p_longo", "p": "Which word has long o, as in cold?", "c": ["revolt", "solve", "problem", "blossom"], "a": 0, "w": "In revolt, the o is long before lt, as in bolt and colt. The others have short o."}, {"k": "p_longo", "p": "How many syllables are in the word stethoscope?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Stethoscope has three syllables: steth, o, scope. The final e is silent."}, {"k": "p_longo", "p": "Tap the word with long o.", "t": "tap", "c": ["Frogs", "croak", "by", "the", "pond", "at", "night."], "a": 1, "w": "In croak, oa spells long o. Pond has short o, as in hot."}, {"k": "p_longi", "p": "Which word has long i spelled igh?", "c": ["brightness", "freight", "billion", "bitten"], "a": 0, "w": "In brightness, igh says long i. In freight, eigh says long a."}, {"k": "p_longi", "p": "What sound does y make at the end of identify?", "c": ["long i, as in kite", "long e, as in bee", "short i, as in sit", "the sound in yes"], "a": 0, "w": "At the end of identify, y says long i, just like in sky and fly."}, {"k": "p_longi", "p": "In which word does the first i say long i?", "c": ["diet", "dinner", "digit", "distant"], "a": 0, "w": "In diet, the i ends the first syllable, di, so it is long. The others have short i."}, {"k": "p_longi", "p": "Which word does NOT have the long i sound?", "c": ["exhibit", "empire", "cries", "imply"], "a": 0, "w": "Exhibit has only short i. Empire, cries and imply all have long i."}, {"k": "p_longi", "p": "Which word correctly fills the blank?", "x": "Ana writes in her ______ every night.", "c": ["diary", "diery", "dyary", "diarey"], "a": 0, "w": "Diary begins with di, an open syllable, so the i is long."}, {"k": "p_longi", "p": "Which word has BOTH short i and long i?", "c": ["criticize", "sixty", "frighten", "shine"], "a": 0, "w": "Crit has short i and cize has long i. Sixty has short i and long e, and frighten has only long i."}, {"k": "p_longi", "p": "Which word correctly fills the blank?", "x": "The baby ______ when she is hungry.", "c": ["cries", "crys", "cryes", "criez"], "a": 0, "w": "Cry ends in y, so change the y to i and add es. The ie says long i."}, {"k": "p_longi", "p": "Which word has long i spelled y?", "c": ["hyphen", "gym", "mystery", "symbol"], "a": 0, "w": "In hyphen, y says long i. In gym, mystery and symbol, y says short i."}, {"k": "p_longi", "p": "Tap the word with long i.", "t": "tap", "c": ["The", "stars", "shine", "over", "the", "hill."], "a": 2, "w": "Shine has a vowel, a consonant and a silent e, so the i is long. Hill has short i."}, {"k": "p_longu", "p": "Which word has long u, as in cube?", "c": ["refused", "upset", "number", "adult"], "a": 0, "w": "In refused, u, consonant, silent e makes the u long. The others have short u."}, {"k": "p_longu", "p": "What sound does iew make in the word viewpoint?", "c": ["long u, as in few", "long e, as in bee", "long i, as in kite", "short u, as in cup"], "a": 0, "w": "In view, the letters iew work together to say long u, the same sound as in few."}, {"k": "p_longu", "p": "Which word does NOT have the long u sound?", "c": ["gruff", "usually", "continued", "music"], "a": 0, "w": "Gruff has short u, as in cup. Usually, continued and music all have long u."}, {"k": "p_longu", "p": "Which word is spelled correctly?", "c": ["continued", "continud", "contenued", "continyoud"], "a": 0, "w": "Continue ends with long u spelled ue. Drop the e and add ed to make continued."}, {"k": "p_longu", "p": "Which word correctly fills the blank?", "x": "We ______ eat lunch at noon.", "c": ["usually", "usualy", "yousually", "usally"], "a": 0, "w": "Usually is usual plus ly, so it has two l letters in a row."}, {"k": "p_longu", "p": "Which word has long u spelled ue?", "c": ["rescue", "unicorn", "umbrella", "under"], "a": 0, "w": "In rescue, ue says long u. Unicorn has long u too, but it is spelled with just u."}, {"k": "p_longu", "p": "In which word does the first u say long u?", "c": ["unicorn", "uncover", "upset", "until"], "a": 0, "w": "In unicorn, the u ends the first syllable, so it says its name. The others start with short u."}, {"k": "p_longu", "p": "Which word begins with short u, as in up?", "c": ["upset", "useful", "unicorn", "uniform"], "a": 0, "w": "Upset begins with up, which has short u. Useful, unicorn and uniform begin with long u."}, {"k": "p_closed", "p": "Where should you divide pencil into syllables?", "c": ["pen | cil", "pe | ncil", "penc | il", "p | encil"], "a": 0, "w": "Pencil has two consonants in the middle, n and c. Divide between them: pen and cil."}, {"k": "p_closed", "p": "Which word has two closed syllables?", "c": ["insect", "music", "tiger", "robot"], "a": 0, "w": "In and sect both end with a consonant. Music, tiger and robot begin with open syllables."}, {"k": "p_closed", "p": "Why is the e short in the first syllable of segment?", "c": ["The syllable ends with a consonant.", "The syllable ends with a vowel.", "The e is followed by a silent e.", "The e is followed by an r."], "a": 0, "w": "Seg ends with the consonant g, so it is a closed syllable. Closed syllables have short vowels."}, {"k": "p_closed", "p": "Where should you divide tunnel into syllables?", "c": ["tun | nel", "tu | nnel", "tunn | el", "tunne | l"], "a": 0, "w": "When a word has a double consonant, divide between the two letters: tun and nel."}, {"k": "p_closed", "p": "How many closed syllables are in the word pumpkin?", "c": ["2", "1", "3", "0"], "a": 0, "w": "Pump and kin both end with a consonant, so both are closed syllables with short vowels."}, {"k": "p_closed", "p": "Which shows culprit divided into syllables correctly?", "c": ["cul | prit", "culp | rit", "cu | lprit", "culpr | it"], "a": 0, "w": "Keep the blend pr together and divide before it: cul and prit. Both syllables are closed."}, {"k": "p_closed", "p": "Which word is spelled correctly?", "c": ["hectic", "hektic", "hecktic", "hectick"], "a": 0, "w": "Hectic has two closed syllables, hec and tic, and each ends with the letter c."}, {"k": "p_open", "p": "Where should you divide vapor into syllables?", "c": ["va | por", "vap | or", "v | apor", "vapo | r"], "a": 0, "w": "Divide after the vowel: va and por. Va is open, so the a is long."}, {"k": "p_open", "p": "Which word begins with an open syllable?", "c": ["total", "tunnel", "tennis", "tablet"], "a": 0, "w": "Total begins with to, which ends in a vowel. The others begin with closed syllables."}, {"k": "p_open", "p": "What sound does the first e make in recent?", "c": ["long e, as in me", "short e, as in red", "long a, as in cake", "It is silent."], "a": 0, "w": "The first syllable, re, ends with a vowel. Open syllables have long vowels."}, {"k": "p_open", "p": "How many syllables are in the word patriot?", "c": ["3", "2", "4", "1"], "a": 0, "w": "Patriot has three syllables: pa, tri, ot. Pa and tri are open syllables."}, {"k": "p_open", "p": "Which word begins with an open syllable that has long i?", "c": ["minor", "mitten", "middle", "mister"], "a": 0, "w": "Minor begins with mi, an open syllable, so the i is long. The others have short i."}, {"k": "p_open", "p": "Which word correctly fills the blank?", "x": "Our class made up a ______ for the bake sale: Treats for Teams!", "c": ["slogan", "slowgan", "sloggan", "slogen"], "a": 0, "w": "Slogan begins with the open syllable slo, so the o is long without any extra letters."}, {"k": "p_open", "p": "Which shows famous divided into syllables correctly?", "c": ["fa | mous", "fam | ous", "f | amous", "famo | us"], "a": 0, "w": "Divide after the a: fa and mous. Fa is open, so the a says its name."}, {"k": "p_vteam", "p": "Where should you divide treaty into syllables?", "c": ["trea | ty", "tre | aty", "tr | eaty", "tre | at | y"], "a": 0, "w": "The vowel team ea stays together in one syllable, and ty is the second syllable: trea and ty."}, {"k": "p_vteam", "p": "Which word has a vowel team in each syllable?", "c": ["seaweed", "roasted", "classroom", "pointed"], "a": 0, "w": "Sea has ea and weed has ee. The other words have a vowel team in only one syllable."}, {"k": "p_vteam", "p": "What sound does au make in the word caution?", "c": ["aw, as in saw", "long a, as in cake", "ow, as in cow", "long o, as in boat"], "a": 0, "w": "In caution, au says the sound in saw. The vowel team stays together in cau."}, {"k": "p_vteam", "p": "Which word does NOT have a vowel team?", "c": ["robin", "gloated", "fainting", "looming"], "a": 0, "w": "Robin has no vowel team. Gloated has oa, fainting has ai and looming has oo."}, {"k": "p_vteam", "p": "Which word is spelled correctly?", "c": ["creature", "creeture", "creture", "creatcher"], "a": 0, "w": "Creature begins with the vowel team ea, which says long e in crea."}, {"k": "p_vteam", "p": "Which word correctly fills the blank?", "x": "The cook ______ a chicken for dinner.", "c": ["roasted", "rosted", "roastted", "roested"], "a": 0, "w": "Roast has the vowel team oa. Just add ed, with no doubled t."}, {"k": "p_vowelr", "p": "Where should you divide corner into syllables?", "c": ["cor | ner", "co | rner", "corn | er", "c | orner"], "a": 0, "w": "Keep each vowel with its r: cor and ner. Both are vowel r syllables."}, {"k": "p_vowelr", "p": "Which word has two vowel r syllables?", "c": ["former", "frozen", "finish", "famous"], "a": 0, "w": "For and mer both have a vowel followed by r."}, {"k": "p_vowelr", "p": "Which word has a vowel r syllable?", "c": ["sturdy", "study", "stolen", "student"], "a": 0, "w": "In sturdy, the u is followed by r in stur, so it makes the er sound."}, {"k": "p_vowelr", "p": "How many syllables are in the word important?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Important has three syllables: im, por, tant. Por is a vowel r syllable."}, {"k": "p_vowelr", "p": "Which word is spelled correctly?", "c": ["bargain", "bargin", "bargian", "bargane"], "a": 0, "w": "Bargain starts with bar, a vowel r syllable, and ends with gain."}, {"k": "p_vowelr", "p": "Which word correctly fills the blank?", "x": "There are ______ students in the gym.", "c": ["forty", "fourty", "forrty", "fortey"], "a": 0, "w": "Forty is spelled with or, even though four is spelled with our."}, {"k": "p_compound", "p": "Which compound word is written as two separate words?", "c": ["post office", "haircut", "underground", "farmhouse"], "a": 0, "w": "Post office is an open compound, so it is written as two words. The others are closed compounds."}, {"k": "p_compound", "p": "Which compound word is written with a hyphen?", "c": ["first-rate", "living room", "schoolyard", "wristwatch"], "a": 0, "w": "First-rate uses a hyphen to join first and rate. It means very good."}, {"k": "p_compound", "p": "Which two smaller words make up wristwatch?", "c": ["wrist + watch", "rist + watch", "wrist + wach", "wrists + watch"], "a": 0, "w": "A wristwatch is a watch you wear on your wrist. Wrist begins with a silent w."}, {"k": "p_compound", "p": "Which word correctly fills the blank?", "x": "The river was ______ after the big storm.", "c": ["overflowing", "overflowwing", "overfloing", "ovreflowing"], "a": 0, "w": "Overflowing is over plus flowing. Just add ing to flow."}, {"k": "p_compound", "p": "Which word is NOT a compound word?", "c": ["monitor", "sandstone", "meatloaf", "schoolyard"], "a": 0, "w": "Monitor cannot be split into two smaller words that make its meaning. The others can."}, {"k": "p_vce", "p": "Which word has a vowel, consonant, silent e syllable?", "c": ["enclose", "enter", "entry", "enlist"], "a": 0, "w": "Enclose ends with close. The silent e makes the o long."}, {"k": "p_vce", "p": "Where should you divide define into syllables?", "c": ["de | fine", "def | ine", "d | efine", "defi | ne"], "a": 0, "w": "De is an open syllable, and fine is a vowel, consonant, silent e syllable."}, {"k": "p_vce", "p": "Why does the second i in divide say its name?", "c": ["The silent e makes it long.", "The i ends a syllable.", "The d makes it long.", "The i is followed by r."], "a": 0, "w": "Vide has a vowel, a consonant and a silent e. The e makes the i long."}, {"k": "p_vce", "p": "Which word is spelled correctly?", "c": ["safely", "safly", "saifly", "safelly"], "a": 0, "w": "Keep the silent e in safe when you add ly, because ly starts with a consonant."}, {"k": "p_vce", "p": "Which word correctly fills the blank?", "x": "The plant stayed ______ because we watered it.", "c": ["alive", "alif", "alyve", "allive"], "a": 0, "w": "The second syllable has i, then v, then a silent e. The silent e makes the i long."}, {"k": "p_cle", "p": "Where should you divide purple into syllables?", "c": ["pur | ple", "purp | le", "pu | rple", "purpl | e"], "a": 0, "w": "Count back three letters from the end: ple is the consonant le syllable."}, {"k": "p_cle", "p": "Which word ends with a consonant le syllable?", "c": ["gobble", "goblet", "gallop", "gather"], "a": 0, "w": "Gobble ends with ble. The consonant b and le make the last syllable."}, {"k": "p_cle", "p": "How many syllables are in the word remarkable?", "c": ["4", "3", "5", "2"], "a": 0, "w": "Remarkable has four syllables: re, mark, a, ble."}, {"k": "p_cle", "p": "Which shows startle divided into syllables correctly?", "c": ["star | tle", "start | le", "sta | rtle", "st | artle"], "a": 0, "w": "The consonant t joins le to make tle. Star is a vowel r syllable."}, {"k": "p_cle", "p": "Which word correctly fills the blank?", "x": "The stars ______ in the night sky.", "c": ["twinkle", "twinkel", "twinkal", "twinckle"], "a": 0, "w": "Twinkle ends with kle, a consonant le syllable."}, {"k": "p_softcg", "p": "Which word has a soft g, as in gem?", "c": ["region", "regular", "wagon", "signal"], "a": 0, "w": "In region, g comes before i, so it says /j/. In the others, g says /g/."}, {"k": "p_softcg", "p": "What sounds does c make in the word cancel?", "c": ["/k/ and then /s/", "/s/ and then /k/", "/k/ both times", "/s/ both times"], "a": 0, "w": "The first c comes before a, so it says /k/. The second comes before e, so it says /s/."}, {"k": "p_softcg", "p": "Which word has a hard g AND a soft g?", "c": ["garbage", "ginger", "gasoline", "general"], "a": 0, "w": "In garbage, the first g comes before a and says /g/. The last g comes before e and says /j/."}, {"k": "p_softcg", "p": "Which word has a soft c, as in city?", "c": ["cylinder", "cactus", "color", "cupcake"], "a": 0, "w": "In cylinder, c comes before y, so it says /s/."}, {"k": "p_aror", "p": "Which word has the ar sound, as in car?", "c": ["market", "warning", "forecast", "hoard"], "a": 0, "w": "In market, ar says the sound in car. In warning, ar sounds like or."}, {"k": "p_aror", "p": "Which word has the or sound spelled oar?", "c": ["roaring", "before", "order", "charming"], "a": 0, "w": "Roaring spells the or sound with oar, as in roar. Before uses ore and order uses or."}, {"k": "p_aror", "p": "Which word correctly fills the blank?", "x": "The weather ______ says it will rain tomorrow.", "c": ["forecast", "forcast", "fourcast", "forecasst"], "a": 0, "w": "Forecast is fore plus cast. Fore spells the or sound with ore."}, {"k": "p_aror", "p": "Which word does NOT have the or sound?", "c": ["party", "fortunate", "assorted", "hoard"], "a": 0, "w": "Party has the ar sound, as in car. The other words have the or sound."}, {"k": "p_erirur", "p": "Which word correctly fills the blank?", "x": "Please do not ______ the baby while she sleeps.", "c": ["disturb", "disterb", "distirb", "disturbe"], "a": 0, "w": "Disturb spells the er sound with ur."}, {"k": "p_erirur", "p": "Which word has the er sound spelled ir?", "c": ["firmly", "nervous", "modern", "survive"], "a": 0, "w": "Firmly spells the er sound with ir. Nervous and modern use er, and survive uses ur."}, {"k": "p_erirur", "p": "Which word is spelled correctly?", "c": ["nervous", "nirvous", "nervus", "nurvous"], "a": 0, "w": "Nervous spells the er sound with er and ends with the suffix ous."}, {"k": "p_erirur", "p": "Which word does NOT have the er sound, as in her?", "c": ["storm", "dirty", "hurling", "concerned"], "a": 0, "w": "Storm has the or sound. Dirty, hurling and concerned all have the er sound."}, {"k": "p_advsuf", "p": "What is happy with ly added?", "c": ["happily", "happyly", "happly", "happilly"], "a": 0, "w": "Happy ends with a consonant and y, so change the y to i before adding ly."}, {"k": "p_advsuf", "p": "Which word means turning in the same direction as a clock's hands?", "c": ["clockwise", "clockways", "clockly", "clockful"], "a": 0, "w": "The suffix wise can mean in the direction of. Clockwise means the way a clock turns."}, {"k": "p_advsuf", "p": "Which word correctly fills the blank?", "x": "The crab walked ______ across the sand.", "c": ["sideways", "sidely", "sideful", "sidewayly"], "a": 0, "w": "The suffix ways tells direction. The crab moved toward the side."}, {"k": "p_advsuf", "p": "Which word is spelled correctly?", "c": ["readily", "readyly", "redily", "readilly"], "a": 0, "w": "Ready ends with a consonant and y, so change the y to i before ly: readily."}, {"k": "p_oo", "p": "Which word has the oo sound in book?", "c": ["pulley", "troops", "smooth", "soothe"], "a": 0, "w": "In pulley, the u says the sound in book, just like in pull. The others have the oo in moon."}, {"k": "p_oo", "p": "Which word does NOT have the oo sound in moon?", "c": ["overlooked", "unscrew", "platoon", "troops"], "a": 0, "w": "Overlooked has the oo sound in book. Unscrew, platoon and troops have the oo in moon."}, {"k": "p_oo", "p": "Which word correctly fills the blank?", "x": "I ______ like a glass of water, please.", "c": ["would", "wood", "wuld", "woud"], "a": 0, "w": "Would spells the oo sound in book with oul, and the l is silent. Wood is a different word."}, {"k": "p_oo", "p": "Which word is spelled correctly?", "c": ["couldn't", "could'nt", "cudn't", "coudn't"], "a": 0, "w": "Couldn't is could plus not. The apostrophe takes the place of the o in not."}, {"k": "p_adjsuf", "p": "What is beauty with ful added?", "c": ["beautiful", "beautyful", "beautifull", "beutiful"], "a": 0, "w": "Change the y in beauty to i before adding ful. The suffix ful has only one l."}, {"k": "p_adjsuf", "p": "Which word means having lots of space?", "c": ["spacious", "spaceous", "spacous", "spashious"], "a": 0, "w": "Drop the e in space and add ious to make spacious."}, {"k": "p_adjsuf", "p": "Which word means able to be relied on?", "c": ["reliable", "relyable", "reliful", "relyous"], "a": 0, "w": "Rely ends with a consonant and y, so change the y to i before adding able."}, {"k": "p_adjsuf", "p": "Which word correctly fills the blank?", "x": "Crossing a busy street alone is ______.", "c": ["dangerous", "dangeros", "dangerus", "dangerouse"], "a": 0, "w": "Dangerous is danger plus ous. It means full of danger."}, {"k": "p_ouoi", "p": "Which word has the oi sound spelled oy?", "c": ["destroy", "avoid", "choices", "joined"], "a": 0, "w": "Destroy spells the oi sound with oy at the end of the word. The others use oi."}, {"k": "p_ouoi", "p": "Which word has the ou sound, as in out?", "c": ["grouchy", "group", "touch", "could"], "a": 0, "w": "In grouchy, ou says the sound in out. In group, touch and could, ou makes other sounds."}, {"k": "p_ouoi", "p": "Which word correctly fills the blank?", "x": "Mia felt ______ when the trip was canceled.", "c": ["disappointed", "disapointed", "dissappointed", "disappoynted"], "a": 0, "w": "Disappointed is dis plus appoint plus ed. Appoint has two p letters and spells oi with oi."}, {"k": "p_ouoi", "p": "Which word is spelled correctly?", "c": ["frowned", "frouned", "frownd", "frawned"], "a": 0, "w": "Frown spells the ou sound with ow, then add ed."}, {"k": "p_prefix1", "p": "What does the prefix sub mean in subway?", "c": ["under", "across", "forward", "between"], "a": 0, "w": "Sub means under. A subway is a train that runs under the ground."}, {"k": "p_prefix1", "p": "Which word means to carry across from one place to another?", "c": ["transport", "support", "import", "export"], "a": 0, "w": "Trans means across, and port means carry. Transport means carry across."}, {"k": "p_prefix1", "p": "Which word correctly fills the blank?", "x": "The ______ visited every school in our town.", "c": ["superintendent", "superintendant", "superintendint", "supperintendent"], "a": 0, "w": "Superintendent begins with super, which means above. It ends with dent."}, {"k": "p_prefix1", "p": "What does the prefix inter mean in interval?", "c": ["between", "above", "under", "forward"], "a": 0, "w": "Inter means between. An interval is the time or space between two things."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "A brown ______ walked out of the woods.", "c": ["bear", "bare", "bair", "baer"], "a": 0, "w": "A bear is an animal. Bare means not covered."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "Our ______ landed safely at the airport.", "c": ["plane", "plain", "plaen", "playne"], "a": 0, "w": "A plane is something that flies. Plain means simple."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "The ball flew ______ the open window.", "c": ["through", "threw", "throgh", "throo"], "a": 0, "w": "Through means in one side and out the other. Threw means tossed."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "Eagles ______ high above the trees.", "c": ["soar", "sore", "soor", "sorr"], "a": 0, "w": "Soar means to fly high. Sore means hurting."}, {"k": "p_negpre", "p": "What does unruly mean?", "c": ["hard to control", "very neat", "full of rules", "ruled again"], "a": 0, "w": "Un means not. An unruly crowd does not follow the rules and is hard to control."}, {"k": "p_negpre", "p": "Which prefix makes possible mean not possible?", "c": ["im", "un", "dis", "de"], "a": 0, "w": "Use im before many words that start with p, b or m: impossible."}, {"k": "p_negpre", "p": "Which word correctly fills the blank?", "x": "Please ______ the old papers in the recycling bin.", "c": ["discard", "uncard", "imcard", "decard"], "a": 0, "w": "Dis can mean away. Discard means to throw something away."}, {"k": "p_negpre", "p": "Which word means the opposite of honor?", "c": ["dishonor", "unhonor", "imhonor", "dehonor"], "a": 0, "w": "Dis means the opposite of. Dishonor means a loss of honor or respect."}, {"k": "p_roots1", "p": "What does geology mean?", "c": ["the study of the earth", "the study of animals", "the study of the stars", "the study of music"], "a": 0, "w": "Geo means earth, and ology means the study of. Geologists study rocks and the earth."}, {"k": "p_roots1", "p": "Which word means to break out with force?", "c": ["erupt", "export", "elect", "extend"], "a": 0, "w": "The root rupt means break. A volcano can erupt."}, {"k": "p_roots1", "p": "Which root means ancient?", "c": ["archae", "geo", "rupt", "graph"], "a": 0, "w": "Archae means ancient. Archaeologists study things from long ago."}, {"k": "p_roots1", "p": "Which word correctly fills the blank?", "x": "Please do not ______ while I am talking.", "c": ["interrupt", "interupt", "interrup", "enterrupt"], "a": 0, "w": "Interrupt is inter plus rupt, so it has two r letters. It means to break in."}, {"k": "p_aw", "p": "Which word has the aw sound spelled au?", "c": ["faucet", "flower", "float", "frame"], "a": 0, "w": "In faucet, au says the sound in dawn."}, {"k": "p_aw", "p": "Which word has the aw sound spelled al?", "c": ["walked", "waited", "wrapped", "whistled"], "a": 0, "w": "In walked, al spells the sound in dawn. The l is silent."}, {"k": "p_aw", "p": "Which word is spelled correctly?", "c": ["August", "Awgust", "Augist", "Agust"], "a": 0, "w": "August spells the sound in dawn with au. Months always start with a capital letter."}, {"k": "p_aw", "p": "Which word correctly fills the blank?", "x": "The ice on the pond is ______ in the warm sun.", "c": ["thawing", "thauing", "thoing", "thalling"], "a": 0, "w": "Thaw spells the sound in dawn with aw. Add ing to make thawing."}, {"k": "p_nounsuf", "p": "Which noun is made from the word wise?", "c": ["wisdom", "wisement", "wisity", "wisetion"], "a": 0, "w": "Wise drops its e and adds dom to make wisdom, which means being wise."}, {"k": "p_nounsuf", "p": "Which word correctly fills the blank?", "x": "Our class did a science ______ with bean plants.", "c": ["experiment", "experament", "expiriment", "experimint"], "a": 0, "w": "Experiment has an i after the r, and it ends with ment."}, {"k": "p_nounsuf", "p": "Which word is spelled correctly?", "c": ["kindness", "kindniss", "kindnes", "kindeness"], "a": 0, "w": "Kindness is kind plus ness. Ness ends with two s letters."}, {"k": "p_nounsuf", "p": "Which word means the tools you need for a job?", "c": ["equipment", "equipity", "equipdom", "equipness"], "a": 0, "w": "Equip plus the suffix ment makes the noun equipment."}, {"k": "p_roots2", "p": "What does the root man mean in manual?", "c": ["hand", "send", "lead", "field"], "a": 0, "w": "Man means hand. Something manual is done by hand."}, {"k": "p_roots2", "p": "Which word part means field?", "c": ["agri", "miss", "duc", "man"], "a": 0, "w": "Agri means field. Agriculture is the work of growing crops and raising animals."}, {"k": "p_roots2", "p": "Which word correctly fills the blank?", "x": "The space ______ was a big success.", "c": ["mission", "mision", "mishun", "missian"], "a": 0, "w": "The root miss means send. A mission is a job someone is sent to do."}, {"k": "p_roots2", "p": "Which word means to lead someone to meet another person?", "c": ["introduce", "interrupt", "invent", "inspect"], "a": 0, "w": "The root duc means lead. When you introduce a friend, you lead them to meet someone."}, {"k": "p_air", "p": "Which word has the air sound spelled are?", "c": ["aware", "repaired", "stairway", "wearing"], "a": 0, "w": "Aware spells the air sound with are. Repaired and stairway use air, and wearing uses ear."}, {"k": "p_air", "p": "Which word correctly fills the blank?", "x": "Be ______ when you carry the glass vase.", "c": ["careful", "cairful", "carefull", "cearful"], "a": 0, "w": "Careful is care plus ful. Care spells the air sound with are."}, {"k": "p_air", "p": "Which word is spelled correctly?", "c": ["stairway", "stareway", "stairwey", "stairwai"], "a": 0, "w": "A stairway has stairs, so it uses air. Way spells long a with ay."}, {"k": "p_air", "p": "Which word has the air sound spelled ear?", "c": ["wearing", "hearing", "earning", "nearly"], "a": 0, "w": "In wearing, ear says air. In hearing and nearly it says eer, and in earning it says er."}, {"k": "p_endings", "p": "What is the plural of family?", "c": ["families", "familys", "familyes", "famlies"], "a": 0, "w": "Family ends with a consonant and y, so change the y to i and add es."}, {"k": "p_endings", "p": "What is close with ing added?", "c": ["closing", "closeing", "clossing", "clozing"], "a": 0, "w": "Close ends with a silent e. Drop the e before adding ing."}, {"k": "p_endings", "p": "What is blur with ed added?", "c": ["blurred", "blured", "blurrd", "blurried"], "a": 0, "w": "Blur ends with one vowel and one consonant, so double the r before adding ed."}, {"k": "p_endings", "p": "Which word correctly fills the blank?", "x": "We ______ for the art contest last week.", "c": ["applied", "applyed", "appleid", "aplied"], "a": 0, "w": "Apply ends with a consonant and y, so change the y to i before adding ed."}, {"k": "p_schwa", "p": "Which word ends with the el sound spelled al?", "c": ["journal", "travel", "dazzle", "chapel"], "a": 0, "w": "Journal spells its last sound with al. Travel and chapel use el, and dazzle uses le."}, {"k": "p_schwa", "p": "Which word correctly fills the blank?", "x": "Dad cooked eggs in the ______.", "c": ["kitchen", "kitchin", "kichen", "kitchun"], "a": 0, "w": "Kitchen has tch in the middle and ends with en."}, {"k": "p_schwa", "p": "Which word is spelled correctly?", "c": ["travel", "travle", "travil", "travell"], "a": 0, "w": "Travel spells the ending sound with el."}, {"k": "p_schwa", "p": "These words all end with the same weak sound. Which one spells it en?", "c": ["broken", "button", "cousin", "lemon"], "a": 0, "w": "Broken ends with en. Button and lemon end with on, and cousin ends with in."}, {"k": "p_roots3", "p": "What does the root aud mean in audience?", "c": ["hear", "write", "come", "move"], "a": 0, "w": "Aud means hear. An audience is a group of people who listen or watch."}, {"k": "p_roots3", "p": "Which word means to move from one place to live in another?", "c": ["migrate", "graphic", "audio", "invent"], "a": 0, "w": "The root migr means move. Many birds migrate south in the fall."}, {"k": "p_roots3", "p": "Which word correctly fills the blank?", "x": "Our teacher read the first ______ of the story aloud.", "c": ["paragraph", "paragraf", "parragraph", "paragrah"], "a": 0, "w": "Paragraph ends with the root graph, which means write. The f sound is spelled ph."}, {"k": "p_roots3", "p": "Which word has a root that means come?", "c": ["venue", "permit", "migrate", "audio"], "a": 0, "w": "Ven means come. A venue is a place where people come for an event."}, {"k": "g_prep", "p": "Which words in the sentence are a prepositional phrase?", "x": "The cat slept under the old bridge.", "c": ["under the old bridge", "The cat slept", "slept under", "the cat"], "a": 0, "w": "Under is a preposition, and bridge is its object. Together with old, they make the phrase under the old bridge."}, {"k": "g_prep", "p": "Tap the preposition.", "t": "tap", "c": ["Mia", "hid", "her", "note", "inside", "the", "drawer."], "a": 4, "w": "Inside is a preposition. It shows where the note is compared to the drawer."}, {"k": "g_prep", "p": "Which prepositional phrase tells WHEN?", "c": ["after lunch", "behind the shed", "with a smile", "across the field"], "a": 0, "w": "After lunch tells the time something happens. The other phrases tell where or how."}, {"k": "g_prep", "p": "Which prepositional phrase tells WHERE Leo walked his dog?", "x": "Before dinner, Leo walked his dog around the pond.", "c": ["around the pond", "Before dinner", "his dog", "walked his dog"], "a": 0, "w": "Around the pond tells the place. Before dinner is also a prepositional phrase, but it tells when."}, {"k": "g_prep", "p": "Which preposition best completes the sentence?", "x": "The ducks swam ______ the lake.", "c": ["across", "swam", "green", "they"], "a": 0, "w": "Across is a preposition. Across the lake tells where the ducks swam."}, {"k": "g_prep", "p": "What is the object of the preposition on?", "x": "Grandma put the jar of honey on the top shelf.", "c": ["shelf", "Grandma", "jar", "honey"], "a": 0, "w": "The object of a preposition is the noun that follows it. On the top shelf ends with the noun shelf."}, {"k": "g_prep", "p": "Which sentence has a prepositional phrase that tells HOW?", "c": ["Sam fixed the bike with a wrench.", "Sam fixed the bike yesterday.", "Sam fixed the bike quickly.", "Sam fixed the old bike."], "a": 0, "w": "With a wrench is a prepositional phrase. It tells how Sam fixed the bike."}, {"k": "g_prep", "p": "Which group of words is NOT a prepositional phrase?", "c": ["the tall tree", "near the tall tree", "beside the gate", "during the storm"], "a": 0, "w": "The tall tree has no preposition. The others start with a preposition: near, beside, during."}, {"k": "g_prep", "p": "Which prepositional phrase tells WHERE the robin built its nest?", "x": "The robin built its nest ______.", "c": ["in the maple tree", "in the morning", "with tiny twigs", "for two weeks"], "a": 0, "w": "In the maple tree names a place. In the morning and for two weeks tell when, and with tiny twigs tells how."}, {"k": "g_prep", "p": "How many prepositional phrases are in this sentence?", "x": "After school, we rode our bikes to the park.", "c": ["two", "one", "three", "four"], "a": 0, "w": "After school tells when, and to the park tells where. That makes two prepositional phrases."}, {"k": "g_adjorder", "p": "Which phrase puts the adjectives in the correct order?", "c": ["a small red bag", "a red small bag", "small a red bag", "a small bag red"], "a": 0, "w": "Size words come before color words, so we say a small red bag."}, {"k": "g_adjorder", "p": "Which words best complete the sentence?", "x": "We saw ______ puppies at the shelter.", "c": ["three cute little", "cute three little", "little cute three", "three little cute"], "a": 0, "w": "The usual order is number, then opinion, then size: three cute little puppies."}, {"k": "g_adjorder", "p": "Which sentence has the adjectives in the correct order?", "c": ["Dad wore his old brown leather boots.", "Dad wore his brown old leather boots.", "Dad wore his leather old brown boots.", "Dad wore his old leather brown boots."], "a": 0, "w": "Age comes before color, and material comes last: old brown leather boots."}, {"k": "g_adjorder", "p": "Which phrase is in the correct order?", "c": ["a beautiful round wooden table", "a wooden round beautiful table", "a round beautiful wooden table", "a beautiful wooden round table"], "a": 0, "w": "Opinion comes first, then shape, then material: beautiful round wooden."}, {"k": "g_adjorder", "p": "What is the correct way to write the phrase in this sentence?", "x": "Ava found a blue tiny shell on the beach.", "c": ["a tiny blue shell", "a shell tiny blue", "a blue shell tiny", "tiny a blue shell"], "a": 0, "w": "Size words come before color words, so it should be a tiny blue shell."}, {"k": "g_adjorder", "p": "Which words best complete the sentence?", "x": "We visited ______ village.", "c": ["a lovely old Italian", "an Italian old lovely", "an old Italian lovely", "a lovely Italian old"], "a": 0, "w": "Opinion comes first, then age, then origin: a lovely old Italian village."}, {"k": "g_adjorder", "p": "Which kind of adjective usually comes FIRST?", "c": ["a number word", "a color word", "a material word", "a size word"], "a": 0, "w": "Number words like two or five come before all the other kinds of adjectives."}, {"k": "g_adjorder", "p": "Which sentence has the adjectives in the usual order?", "c": ["Two huge gray elephants splashed in the river.", "Huge two gray elephants splashed in the river.", "Gray two huge elephants splashed in the river.", "Two gray huge elephants splashed in the river."], "a": 0, "w": "Number comes first, then size, then color: two huge gray elephants."}, {"k": "g_adjorder", "p": "Which adjective should go right before the noun scarves?", "x": "Use these adjectives to describe scarves: two, soft, green, woolen", "c": ["woolen", "soft", "green", "two"], "a": 0, "w": "Material words come last, right before the noun: two soft green woolen scarves."}, {"k": "g_adjorder", "p": "Which phrase uses the correct order?", "c": ["a big new straw hat", "a straw big new hat", "a new straw big hat", "a new big straw hat"], "a": 0, "w": "Size comes before age, and material comes last: a big new straw hat."}, {"k": "g_frag", "p": "Which is a complete sentence?", "c": ["The puppy chased the ball.", "Chased the ball across the yard.", "The fluffy puppy in the yard.", "Because the ball rolled away."], "a": 0, "w": "It has a subject, the puppy, and a predicate, chased the ball. It tells a whole thought."}, {"k": "g_frag", "p": "Which group of words is a fragment?", "c": ["Running down the hall.", "The bell rang.", "We ran down the hall.", "Kids cheered loudly."], "a": 0, "w": "Running down the hall does not tell who was running, so it is missing a subject."}, {"k": "g_frag", "p": "What is missing from this fragment?", "x": "Jumped over the puddle.", "c": ["a subject", "a predicate", "an adjective", "a preposition"], "a": 0, "w": "We do not know who jumped. A subject would tell who or what did the action."}, {"k": "g_frag", "p": "What is missing from this fragment?", "x": "The tall girl with the red backpack.", "c": ["a predicate", "a subject", "a noun", "a capital letter"], "a": 0, "w": "It tells who, but not what the girl did or is. It needs a predicate."}, {"k": "g_frag", "p": "Which is the best way to fix the fragment?", "x": "After the storm ended.", "c": ["After the storm ended, we went outside.", "After the storm ended and.", "After the storm ended outside.", "After the storm."], "a": 0, "w": "Adding a main clause, we went outside, finishes the thought."}, {"k": "g_frag", "p": "Why is this group of words a fragment?", "x": "Because I forgot my lunch.", "c": ["It does not tell a complete thought.", "It has no verb.", "It is too short.", "It has no capital letter."], "a": 0, "w": "Because makes us wait for more. We need to know what happened because you forgot your lunch."}, {"k": "g_frag", "p": "Which group of words is a complete sentence?", "c": ["Owls hunt at night.", "Hunting at night in the woods.", "The owls in the tall pine tree.", "When the owls hunt."], "a": 0, "w": "Owls is the subject and hunt at night is the predicate, so it is a whole thought."}, {"k": "g_frag", "p": "Which sentence fixes the fragment correctly?", "x": "My cousin from Texas.", "c": ["My cousin from Texas visited us.", "My cousin from Texas and.", "My cousin from Texas, too.", "From Texas, my cousin."], "a": 0, "w": "The fragment had a subject but no predicate. Adding visited us completes it."}, {"k": "g_frag", "p": "Which part of the paragraph is a fragment?", "x": "We planted a garden. Tomatoes and beans. The plants grew fast. We picked them in July.", "c": ["Tomatoes and beans.", "We planted a garden.", "The plants grew fast.", "We picked them in July."], "a": 0, "w": "Tomatoes and beans has no verb, so it does not tell a complete thought."}, {"k": "g_frag", "p": "Which words are the complete subject of this sentence?", "x": "The busy bees buzzed around the flowers.", "c": ["The busy bees", "buzzed around", "around the flowers", "the flowers"], "a": 0, "w": "The complete subject tells who or what the sentence is about: the busy bees."}, {"k": "g_runon", "p": "Which is a run on sentence?", "c": ["It snowed all night we built a snowman.", "It snowed all night, so we built a snowman.", "It snowed all night. We built a snowman.", "After it snowed, we built a snowman."], "a": 0, "w": "Two complete sentences are joined with no punctuation or conjunction, so it runs on."}, {"k": "g_runon", "p": "Which is the best way to fix the run on?", "x": "The bus was late we missed the start of the movie.", "c": ["The bus was late. We missed the start of the movie.", "The bus was late, we missed the start of the movie.", "The bus was late we, missed the start of the movie.", "The bus was, late we missed the start of the movie."], "a": 0, "w": "Putting a period after late splits the run on into two complete sentences."}, {"k": "g_runon", "p": "Which conjunction best fixes the sentence?", "x": "I wanted to swim, ______ the pool was closed.", "c": ["but", "so", "then", "with"], "a": 0, "w": "But shows a contrast: you wanted to swim, but you could not. A comma plus but fixes the comma splice."}, {"k": "g_runon", "p": "What is a comma splice?", "c": ["two sentences joined with only a comma", "a sentence with a list of items", "a sentence that is missing a verb", "a sentence with too many adjectives"], "a": 0, "w": "A comma alone is not strong enough to join two sentences. It needs a conjunction too, or a period instead."}, {"k": "g_runon", "p": "Which sentence is written correctly?", "c": ["Max fed the fish, and Ana fed the cat.", "Max fed the fish Ana fed the cat.", "Max fed the fish, Ana fed the cat.", "Max fed the fish and, Ana fed the cat."], "a": 0, "w": "Two complete sentences can be joined with a comma and a conjunction like and."}, {"k": "g_runon", "p": "Which sentence is a comma splice?", "c": ["The sun came out, the snow began to melt.", "The sun came out, and the snow began to melt.", "When the sun came out, the snow began to melt.", "The sun came out. The snow began to melt."], "a": 0, "w": "Two complete sentences are joined with just a comma and no conjunction."}, {"k": "g_runon", "p": "How many complete sentences are run together here?", "x": "Our class went to the zoo we saw lions the zebras were eating.", "c": ["three", "two", "one", "four"], "a": 0, "w": "Our class went to the zoo, we saw lions, and the zebras were eating are each complete sentences."}, {"k": "g_runon", "p": "Which is the best way to fix the run on?", "x": "Leo likes soccer his sister likes tennis.", "c": ["Leo likes soccer, but his sister likes tennis.", "Leo likes soccer, his sister likes tennis.", "Leo likes, soccer but his sister likes tennis.", "Leo likes soccer but, his sister likes tennis."], "a": 0, "w": "A comma before the conjunction but joins the two sentences correctly."}, {"k": "g_runon", "p": "Where should a period go to fix the run on?", "x": "The kite rose high it danced in the wind.", "c": ["after high", "after kite", "after rose", "after danced"], "a": 0, "w": "The kite rose high is one complete sentence. It danced in the wind is another."}, {"k": "g_words", "p": "Which word best shows the runner moved very fast?", "x": "The runner ______ toward the finish line.", "c": ["raced", "went", "walked", "moved"], "a": 0, "w": "Raced paints a clear picture of speed. Went and moved do not tell how fast."}, {"k": "g_words", "p": "Which word would show that Maya spoke very softly?", "x": "\"The baby is sleeping,\" Maya said.", "c": ["whispered", "shouted", "yelled", "cheered"], "a": 0, "w": "Whispered means spoke very softly, which makes sense when a baby is sleeping."}, {"k": "g_words", "p": "Which word is a more exact choice than good?", "x": "The soup was good.", "c": ["delicious", "nice", "okay", "fine"], "a": 0, "w": "Delicious tells exactly how the soup tasted. Nice, okay and fine are vague."}, {"k": "g_words", "p": "Which sentence uses the most vivid language?", "c": ["The puppy gobbled its dinner in three gulps.", "The puppy ate its food.", "The puppy had dinner.", "The puppy ate some food."], "a": 0, "w": "Gobbled and in three gulps help the reader picture exactly how the puppy ate."}, {"k": "g_words", "p": "Which word best shows Grandpa walked slowly and calmly?", "x": "Grandpa ______ through the garden.", "c": ["strolled", "dashed", "raced", "zoomed"], "a": 0, "w": "Strolled means walked in a slow, relaxed way. The other words mean moving fast."}, {"k": "g_words", "p": "Which word gives the clearest picture of a heavy rain?", "x": "Rain ______ on the roof all night.", "c": ["pounded", "was", "went", "stayed"], "a": 0, "w": "Pounded helps you hear and feel how hard the rain hit the roof."}, {"k": "g_words", "p": "Which word shows the whale was VERY big?", "x": "The whale was big.", "c": ["enormous", "nice", "little", "fine"], "a": 0, "w": "Enormous means extremely large. It is a more exact word than big."}, {"k": "g_words", "p": "Which word best shows how the tired hiker sat down?", "x": "The tired hiker ______ onto the log.", "c": ["flopped", "hopped", "skipped", "danced"], "a": 0, "w": "Flopped means dropped down heavily, like someone who is very tired."}, {"k": "g_words", "p": "Which words name the animal most exactly?", "x": "The ______ hopped across the grass.", "c": ["cottontail rabbit", "animal", "creature", "thing"], "a": 0, "w": "Cottontail rabbit tells exactly what kind of animal it is. The others are too general."}, {"k": "g_words", "p": "Which word best shows Lena was very happy?", "x": "Lena ______ when she saw her new kitten.", "c": ["beamed", "frowned", "looked", "sighed"], "a": 0, "w": "Beamed means smiled widely with joy, which shows how happy Lena felt."}, {"k": "g_commas", "p": "Which sentence uses commas correctly?", "c": ["We packed apples, cheese, and crackers.", "We packed apples cheese, and crackers.", "We packed, apples, cheese and crackers.", "We packed apples, cheese and, crackers."], "a": 0, "w": "Commas separate the items in a series: apples, cheese, and crackers."}, {"k": "g_commas", "p": "Where does the comma belong?", "x": "Yes I would like more milk.", "c": ["after Yes", "after would", "after like", "after more"], "a": 0, "w": "Put a comma after an introductory word like yes, no or well."}, {"k": "g_commas", "p": "Which date is written correctly?", "c": ["July 4, 1776", "July, 4 1776", "July 4 1776,", "July, 4, 1776"], "a": 0, "w": "In a date, the comma goes between the day and the year."}, {"k": "g_commas", "p": "Which sentence is punctuated correctly?", "c": ["We moved to Austin, Texas, last year.", "We moved to Austin Texas, last year.", "We moved to, Austin Texas last year.", "We moved, to Austin Texas last year."], "a": 0, "w": "A comma goes between the city and the state, and another comma follows the state in a sentence."}, {"k": "g_commas", "p": "Which sentence uses a comma to set off a name correctly?", "c": ["Sam, please close the door.", "Sam please, close the door.", "Sam please close, the door.", "Sam please close the, door."], "a": 0, "w": "When you speak to someone by name, a comma sets the name apart from the rest of the sentence."}, {"k": "g_commas", "p": "Which sentence is punctuated correctly?", "c": ["After the game, we ate pizza.", "After, the game we ate pizza.", "After the game we, ate pizza.", "After the, game we ate pizza."], "a": 0, "w": "After the game is an introductory phrase, so a comma comes right after it."}, {"k": "g_commas", "p": "Where is a comma needed?", "x": "Thank you for the gift Grandma.", "c": ["before Grandma", "after Thank", "after you", "after for"], "a": 0, "w": "Grandma is the person being spoken to, so a comma sets off her name."}, {"k": "g_commas", "p": "Why does this sentence have a comma?", "x": "On Monday, our class will visit the museum.", "c": ["It comes after an introductory phrase.", "It separates items in a series.", "It sets off a person's name.", "It separates a city and a state."], "a": 0, "w": "On Monday is an introductory phrase at the start of the sentence, so a comma follows it."}, {"k": "g_commas", "p": "Which sentence is correct?", "c": ["The fair opens on May 2, 2027.", "The fair opens on May, 2 2027.", "The fair opens, on May 2 2027.", "The fair opens on May 2 2027,"], "a": 0, "w": "The comma in a date goes between the day and the year."}, {"k": "g_compcomma", "p": "Which compound sentence is punctuated correctly?", "c": ["The sky was dark, so we went inside.", "The sky was dark so, we went inside.", "The sky, was dark so we went inside.", "The sky was dark so we, went inside."], "a": 0, "w": "The comma goes before so, the word that joins the two complete sentences."}, {"k": "g_compcomma", "p": "Where should the comma go?", "x": "Mom made pancakes and Dad made eggs.", "c": ["after pancakes", "after Mom", "after Dad", "after and"], "a": 0, "w": "Mom made pancakes and Dad made eggs are both complete sentences. The comma goes before and."}, {"k": "g_compcomma", "p": "Which sentence needs a comma before the conjunction?", "c": ["We can walk to the park or we can ride our bikes.", "We can walk or ride to the park.", "Jen and Ana walked to the park.", "I like apples but not pears."], "a": 0, "w": "Or joins two complete sentences here, so it needs a comma before it. The others join words or phrases."}, {"k": "g_compcomma", "p": "Why does this sentence need a comma?", "x": "I studied hard, and I passed the spelling test.", "c": ["The word and joins two complete sentences.", "It lists three or more things.", "It starts with an introductory word.", "It names a person being spoken to."], "a": 0, "w": "I studied hard and I passed the spelling test can each stand alone, so a comma goes before and."}, {"k": "g_quote", "p": "Which sentence is punctuated correctly?", "c": ["\"Let's go to the park,\" said Ben.", "\"Let's go to the park\" said Ben.", "\"Let's go to the park, said Ben.\"", "Let's go to the park, \"said Ben.\""], "a": 0, "w": "Quotation marks go around Ben's exact words, and a comma inside them separates the quote from said Ben."}, {"k": "g_quote", "p": "Which sentence is punctuated correctly?", "c": ["Maria asked, \"Where is my hat?\"", "Maria asked \"Where is my hat?\"", "Maria asked, \"Where is my hat\"?", "Maria asked, Where is my hat?"], "a": 0, "w": "A comma follows asked, and the question mark goes inside the quotation marks."}, {"k": "g_quote", "p": "Which words are the speaker's exact words?", "x": "Dad said, Get your shoes on.", "c": ["Get your shoes on", "Dad said", "said, Get", "Dad said, Get your shoes on"], "a": 0, "w": "Only the words Dad actually spoke go inside quotation marks. Dad said is the speaker tag."}, {"k": "g_quote", "p": "Where should the comma go?", "x": "\"I found a frog\" shouted Mia.", "c": ["after frog, inside the quotation marks", "after shouted", "after I", "after Mia"], "a": 0, "w": "When the quote comes first, a comma goes at the end of the quote, inside the quotation marks."}, {"k": "g_quote", "p": "Which sentence uses quotation marks correctly?", "c": ["Grandpa said, \"The cookies are ready.\"", "Grandpa said, \"The cookies are ready\".", "Grandpa said, The cookies are \"ready.\"", "\"Grandpa said, The cookies are ready.\""], "a": 0, "w": "The end mark goes inside the quotation marks, and the marks go around all of Grandpa's words."}, {"k": "g_quote", "p": "Which sentence is punctuated correctly?", "c": ["\"Watch out!\" yelled Kim.", "\"Watch out!,\" yelled Kim.", "\"Watch out\" yelled Kim!", "Watch out! \"yelled Kim.\""], "a": 0, "w": "The exclamation mark goes inside the quotation marks. No comma is needed after it."}, {"k": "g_quote", "p": "Which mark belongs in the blank?", "x": "Ms. Lee asked, \"Who wants to feed the fish______\"", "c": ["?", ".", "!", ","], "a": 0, "w": "Ms. Lee is asking a question, so a question mark goes inside the quotation marks."}, {"k": "g_quote", "p": "What is wrong with this sentence?", "x": "Sara said \"I love art class.\"", "c": ["It needs a comma after said.", "It needs a question mark.", "The period should be outside the quotation marks.", "The word said should be capitalized."], "a": 0, "w": "A comma goes between the speaker tag and the quote: Sara said, \"I love art class.\""}, {"k": "g_modal", "p": "Which modal shows that something is necessary?", "x": "You ______ wear a helmet when you ride your bike.", "c": ["must", "might", "could", "may"], "a": 0, "w": "Must shows a rule or a need. Wearing a helmet is something you have to do."}, {"k": "g_modal", "p": "Which modal shows ability?", "x": "My little brother ______ swim across the pool now.", "c": ["can", "must", "should", "may"], "a": 0, "w": "Can tells what someone is able to do. Your brother is able to swim across the pool."}, {"k": "g_modal", "p": "Tap the modal auxiliary.", "t": "tap", "c": ["We", "might", "see", "a", "rainbow", "after", "the", "rain."], "a": 1, "w": "Might is a modal auxiliary. It helps the verb see and shows that seeing a rainbow is possible."}, {"k": "g_modal", "p": "What does may show in this sentence?", "x": "\"You may go outside when you finish,\" said Mom.", "c": ["permission", "ability", "need", "a past action"], "a": 0, "w": "Mom is allowing you to go outside, so may shows permission."}, {"k": "g_modal", "p": "Which sentence shows possibility?", "c": ["It might snow tonight.", "You must finish your chores.", "Birds can fly.", "You may sit here."], "a": 0, "w": "Might shows something that could happen but is not certain."}, {"k": "g_modal", "p": "Which modal best gives advice?", "x": "You ______ drink water after you run.", "c": ["should", "can", "might", "would"], "a": 0, "w": "Should tells what is a good idea to do. Drinking water after running is good advice."}, {"k": "g_modal", "p": "Which verb form is correct after the modal?", "x": "She can ______ the piano.", "c": ["play", "plays", "played", "playing"], "a": 0, "w": "After a modal like can, use the base form of the verb with no ending."}, {"k": "g_modal", "p": "Which sentence uses a modal auxiliary correctly?", "c": ["We should leave early.", "We should leaving early.", "We should left early.", "We shoulds leave early."], "a": 0, "w": "A modal never adds s, and the verb after it stays in its base form: should leave."}, {"k": "g_modal", "p": "Which word is the modal auxiliary?", "x": "When I was five, I could tie my shoes.", "c": ["could", "tie", "was", "shoes"], "a": 0, "w": "Could is the past form of can. It shows that you were able to tie your shoes."}, {"k": "g_modal", "p": "What does will show in this sentence?", "x": "The library will close at six tonight.", "c": ["something that is going to happen", "permission to do something", "an action in the past", "something that is not allowed"], "a": 0, "w": "Will shows an action in the future. The library is going to close at six."}, {"k": "g_sva", "p": "Which verb agrees with the subject?", "x": "The dogs ______ at the mail carrier.", "c": ["bark", "barks", "is barking", "was barking"], "a": 0, "w": "Dogs is plural, so it needs the plural verb bark."}, {"k": "g_sva", "p": "Which verb agrees with the subject?", "x": "My sister ______ the bus to school.", "c": ["rides", "ride", "are riding", "were riding"], "a": 0, "w": "Sister is singular, so it needs the singular verb rides."}, {"k": "g_sva", "p": "Which sentence is correct?", "c": ["The birds sing every morning.", "The birds sings every morning.", "The bird sing every morning.", "The birds is singing every morning."], "a": 0, "w": "Birds is plural, and sing is the plural verb, so they agree."}, {"k": "g_sva", "p": "Tap the verb that does NOT agree with its subject.", "t": "tap", "c": ["The", "kittens", "plays", "with", "yarn."], "a": 2, "w": "Kittens is plural, so the verb should be play, not plays."}, {"k": "g_sva", "p": "Which verb best completes the sentence?", "x": "Ben and Tara ______ in the school play.", "c": ["are", "is", "was", "has been"], "a": 0, "w": "Ben and Tara are two people, so the subject is plural and needs are."}, {"k": "g_sva", "p": "Which verb should replace have?", "x": "Each student have a library card.", "c": ["has", "haves", "having", "are"], "a": 0, "w": "Each student means one student at a time, so it takes the singular verb has."}, {"k": "g_sva", "p": "Which subject agrees with the verb?", "x": "______ grows tall in the sun.", "c": ["The sunflower", "The sunflowers", "Sunflowers", "The plants"], "a": 0, "w": "Grows is a singular verb, so it needs a singular subject: the sunflower."}, {"k": "g_sva", "p": "Which verb agrees with the subject?", "x": "Yesterday the children ______ happy.", "c": ["were", "was", "is", "has"], "a": 0, "w": "Children is plural, so it needs the plural verb were."}, {"k": "g_sva", "p": "Which sentence has a subject and verb that agree?", "c": ["He watches the stars.", "He watch the stars.", "They watches the stars.", "She watch the stars."], "a": 0, "w": "He is singular, so it needs the singular verb watches."}, {"k": "g_svaint", "p": "Which verb agrees with the real subject?", "x": "The box of crayons ______ on the desk.", "c": ["is", "are", "were", "have been"], "a": 0, "w": "The subject is box, not crayons. Box is singular, so it takes is."}, {"k": "g_svaint", "p": "Which verb agrees with the real subject?", "x": "The flowers in the vase ______ pretty.", "c": ["look", "looks", "is looking", "has looked"], "a": 0, "w": "The subject is flowers, which is plural. In the vase is just a phrase in between."}, {"k": "g_svaint", "p": "What is the real subject of this sentence?", "x": "The leaves on the tree are turning red.", "c": ["leaves", "tree", "red", "turning"], "a": 0, "w": "The leaves are what is turning red. On the tree is a phrase that tells which leaves."}, {"k": "g_svaint", "p": "Which sentence is correct?", "c": ["The bag of apples is heavy.", "The bag of apples are heavy.", "The bags of apples is heavy.", "The bag of apples were heavy."], "a": 0, "w": "The subject is bag, which is singular, so the verb is is. Of apples does not change it."}, {"k": "g_svaint", "p": "Which verb agrees with the real subject?", "x": "The girls on my team ______ fast.", "c": ["run", "runs", "is running", "has run"], "a": 0, "w": "The subject is girls, which is plural. On my team is a phrase in between."}, {"k": "g_svaint", "p": "Which verb should replace run?", "x": "The boy with the blue shoes run every day.", "c": ["runs", "running", "are running", "were running"], "a": 0, "w": "The subject is boy, which is singular, so the verb should be runs."}, {"k": "g_pronante", "p": "Which pronoun best completes the sentence?", "x": "The girls packed ______ bags.", "c": ["their", "her", "his", "its"], "a": 0, "w": "Girls is plural, so the pronoun must be plural too: their."}, {"k": "g_pronante", "p": "What is the antecedent of the pronoun it?", "x": "Kai found a shell and put it in his pocket.", "c": ["shell", "Kai", "pocket", "his"], "a": 0, "w": "It refers to the shell. Kai put the shell in his pocket."}, {"k": "g_pronante", "p": "Which pronoun matches the antecedent?", "x": "The dog wagged ______ tail.", "c": ["its", "their", "they", "them"], "a": 0, "w": "Dog is singular, and the tail belongs to it, so we use the singular possessive its."}, {"k": "g_pronante", "p": "Which sentence uses a pronoun that correctly refers back to Mr. Diaz?", "c": ["Mr. Diaz said he would help us.", "Mr. Diaz said she would help us.", "Mr. Diaz said it would help us.", "Mr. Diaz said him would help us."], "a": 0, "w": "He matches Mr. Diaz, one man, and works as the subject of would help."}, {"k": "g_pronante", "p": "Which pronoun refers to my aunt?", "x": "My aunt baked bread, and she gave us a loaf.", "c": ["she", "us", "my", "loaf"], "a": 0, "w": "She stands for my aunt. My aunt baked bread, and my aunt gave us a loaf."}, {"k": "g_pronante", "p": "Why is this sentence unclear?", "x": "Jake told Sam that he won the race.", "c": ["We cannot tell if he means Jake or Sam.", "The verb is in the wrong tense.", "It needs a comma after Sam.", "The word race should be capitalized."], "a": 0, "w": "He could refer to Jake or to Sam. A pronoun should clearly refer to one noun."}, {"k": "g_pronante", "p": "Which pronoun best completes the sentence?", "x": "My grandparents called to say ______ will visit soon.", "c": ["they", "he", "it", "she"], "a": 0, "w": "Grandparents is plural, so the plural pronoun they matches it."}, {"k": "g_pronante", "p": "Which sentence has a pronoun that does NOT match its antecedent?", "c": ["The cows ate its hay.", "The cows ate their hay.", "The cow ate its hay.", "The farmer fed his cows."], "a": 0, "w": "Cows is plural, so the pronoun should be their, not its."}, {"k": "g_pronouns", "p": "Which pronoun best completes the sentence?", "x": "______ and I went to the store.", "c": ["She", "Her", "Hers", "Herself"], "a": 0, "w": "She is a subject pronoun. It does the action along with I."}, {"k": "g_pronouns", "p": "Which pronoun best completes the sentence?", "x": "Mom gave the snack to Zoe and ______.", "c": ["me", "I", "my", "mine"], "a": 0, "w": "Me is an object pronoun. It comes after the word to."}, {"k": "g_pronouns", "p": "Which sentence uses pronouns correctly?", "c": ["He and I built a fort.", "Him and I built a fort.", "He and me built a fort.", "Him and me built a fort."], "a": 0, "w": "He and I are subject pronouns. They tell who built the fort."}, {"k": "g_pronouns", "p": "Which pronoun best completes the sentence?", "x": "The twins brought ______ lunches.", "c": ["their", "they", "them", "theirs"], "a": 0, "w": "Their is a possessive pronoun that comes before a noun. It shows the lunches belong to the twins."}, {"k": "g_pronouns", "p": "Which pronoun best completes the sentence?", "x": "Coach asked ______ to help carry the balls.", "c": ["us", "we", "our", "ours"], "a": 0, "w": "Us is an object pronoun. It receives the action of asked."}, {"k": "g_pronouns", "p": "Which word is an object pronoun?", "c": ["them", "they", "we", "she"], "a": 0, "w": "Them is an object pronoun. They, we and she are subject pronouns."}, {"k": "g_progressive", "p": "Which verb is in the past progressive tense?", "c": ["was walking", "walked", "am walking", "will be walking"], "a": 0, "w": "Was plus an ing verb shows an action that was going on in the past."}, {"k": "g_progressive", "p": "Which verb best completes the sentence?", "x": "Right now, I ______ my homework.", "c": ["am doing", "was doing", "will be doing", "did"], "a": 0, "w": "Right now tells us the action is happening at this moment, so use the present progressive: am doing."}, {"k": "g_progressive", "p": "Which verb best completes the sentence?", "x": "At this time tomorrow, we ______ to the beach.", "c": ["will be driving", "were driving", "drove", "drive"], "a": 0, "w": "At this time tomorrow is the future, so use the future progressive: will be driving."}, {"k": "g_progressive", "p": "Which sentence is in the present progressive tense?", "c": ["The baby is sleeping.", "The baby slept.", "The baby was sleeping.", "The baby will be sleeping."], "a": 0, "w": "Is plus an ing verb shows an action happening now."}, {"k": "g_progressive", "p": "What tense is were building?", "x": "The kids were building a sandcastle when the wave came.", "c": ["past progressive", "present progressive", "future progressive", "simple past"], "a": 0, "w": "Were plus an ing verb shows an action that was going on in the past."}, {"k": "g_progressive", "p": "Which verb should replace is eating?", "x": "Yesterday at noon, Ana is eating lunch.", "c": ["was eating", "will be eating", "are eating", "eats"], "a": 0, "w": "Yesterday tells us it happened in the past, so we need the past progressive: was eating."}, {"k": "g_progressive", "p": "Tap the helping verb in the progressive verb.", "t": "tap", "c": ["They", "are", "painting", "the", "fence."], "a": 1, "w": "Are is the helping verb. With painting, it makes the present progressive verb are painting."}, {"k": "g_progressive", "p": "Which sentence uses the future progressive tense?", "c": ["Next week, Jo will be visiting her aunt.", "Last week, Jo was visiting her aunt.", "Jo is visiting her aunt.", "Jo visited her aunt."], "a": 0, "w": "Will be plus an ing verb shows an action that will be going on in the future."}, {"k": "g_progressive", "p": "Which verb best completes the sentence?", "x": "The dogs ______ in the yard right now.", "c": ["are running", "is running", "are runing", "was running"], "a": 0, "w": "Dogs is plural and the action is happening now, so use are running. Run doubles the n before ing."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "______ going to the zoo on Saturday.", "c": ["They're", "Their", "There", "Thier"], "a": 0, "w": "They're is short for they are. They are going to the zoo."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "The cat licked ______ paw.", "c": ["its", "it's", "its'", "it is"], "a": 0, "w": "Its shows something belongs to it. It's means it is."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "I have ______ pencils in my desk.", "c": ["two", "to", "too", "tow"], "a": 0, "w": "Two is the number 2. To shows direction, and too means also or very."}, {"k": "g_confused", "p": "Which sentence uses your correctly?", "c": ["Is this your coat?", "Your going to love this book.", "Your late for class.", "I think your right."], "a": 0, "w": "Your shows something belongs to you. The other sentences need you're, which means you are."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "Last night we ______ the game by two points.", "c": ["won", "one", "own", "win"], "a": 0, "w": "Won is the past tense of win. One is the number 1, and last night needs a past tense verb."}, {"k": "g_confused", "p": "Which sentence is correct?", "c": ["Please put the box over there.", "Please put the box over their.", "Please put the box over they're.", "Please put the box over thier."], "a": 0, "w": "There tells about a place. Their shows ownership, and they're means they are."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "A cheetah is faster ______ a horse.", "c": ["than", "then", "that", "them"], "a": 0, "w": "Than is used to compare two things. Then tells about time."}, {"k": "g_reladv", "p": "Which relative adverb best completes the sentence?", "x": "This is the park ______ we play soccer.", "c": ["where", "when", "why", "who"], "a": 0, "w": "Where begins a clause that tells about a place, the park."}, {"k": "g_reladv", "p": "Which relative adverb best completes the sentence?", "x": "I remember the day ______ we got our puppy.", "c": ["when", "where", "why", "which"], "a": 0, "w": "When begins a clause that tells about a time, the day."}, {"k": "g_reladv", "p": "Which relative adverb best completes the sentence?", "x": "Do you know the reason ______ the store closed early?", "c": ["why", "where", "when", "who"], "a": 0, "w": "Why begins a clause that tells about a reason."}, {"k": "g_reladv", "p": "Tap the relative adverb.", "t": "tap", "c": ["That", "is", "the", "house", "where", "my", "grandma", "grew", "up."], "a": 4, "w": "Where begins the clause where my grandma grew up. It tells more about the house, a place."}, {"k": "g_reladv", "p": "Which sentence uses a relative adverb correctly?", "c": ["Summer is the time when we go camping.", "Summer is the time where we go camping.", "Summer is the time why we go camping.", "Summer is the time who we go camping."], "a": 0, "w": "Time is about when, so the relative adverb when is correct."}, {"k": "g_reladv", "p": "What does the clause where the fish swim tell about?", "x": "We sat by the pond where the fish swim.", "c": ["a place", "a time", "a reason", "a person"], "a": 0, "w": "Where begins a clause about a place. It tells more about the pond."}, {"k": "g_relpron", "p": "Which relative pronoun best completes the sentence?", "x": "My friend ______ lives next door has a parrot.", "c": ["who", "which", "whose", "whom"], "a": 0, "w": "Who is used for people and acts as the subject of lives next door."}, {"k": "g_relpron", "p": "Which relative pronoun best completes the sentence?", "x": "The girl ______ bike is red rode in the parade.", "c": ["whose", "who", "which", "whom"], "a": 0, "w": "Whose shows ownership. The bike belongs to the girl."}, {"k": "g_relpron", "p": "Which word is the relative pronoun?", "x": "The book that I borrowed was funny.", "c": ["that", "book", "borrowed", "funny"], "a": 0, "w": "That begins the clause that I borrowed. It tells more about the book."}, {"k": "g_relpron", "p": "Which relative pronoun best completes the sentence?", "x": "The cake, ______ Dad baked, was chocolate.", "c": ["which", "who", "whose", "where"], "a": 0, "w": "Which is used for things. It begins a clause that tells more about the cake."}, {"k": "g_relpron", "p": "Which sentence uses a relative pronoun correctly?", "c": ["The man who fixed our sink was kind.", "The man which fixed our sink was kind.", "The man whose fixed our sink was kind.", "The man where fixed our sink was kind."], "a": 0, "w": "Who is the relative pronoun used for people, like the man."}, {"k": "g_punceffect", "p": "Which end mark shows the most excitement?", "x": "We won the championship______", "c": ["!", ".", "?", ","], "a": 0, "w": "An exclamation mark shows strong feeling, like the thrill of winning."}, {"k": "g_punceffect", "p": "Why did the writer use an ellipsis?", "x": "I opened the box slowly... and found a tiny kitten.", "c": ["to create a pause and build suspense", "to show that someone is asking a question", "to end the sentence", "to separate items in a list"], "a": 0, "w": "The three dots make the reader pause and wonder what was in the box."}, {"k": "g_punceffect", "p": "Which sentence shows the speaker is wondering?", "c": ["What could be making that funny noise?", "That noise is funny.", "Stop making that noise!", "The noise came from the kitchen."], "a": 0, "w": "A question mark shows the speaker is wondering about something."}, {"k": "g_punceffect", "p": "Which sentence shows the strongest feeling?", "c": ["Look out for that puddle!", "Look out for that puddle.", "Look out for that puddle?", "Look out for that puddle,"], "a": 0, "w": "The exclamation mark shows urgency, like a warning shouted in a hurry."}, {"k": "g_punceffect", "p": "How does the ellipsis change the way you read this?", "x": "Wait for it... wait for it... Now!", "c": ["It makes you pause before the big moment.", "It makes you read faster.", "It shows the words are a list.", "It shows someone is asking a question."], "a": 0, "w": "Each ellipsis tells the reader to pause, building excitement for the word Now!"}, {"k": "g_punceffect", "p": "Which version makes the reader pause before the surprise?", "c": ["Inside the bag was... a puppy!", "Inside the bag was a puppy.", "Inside the bag, was a puppy.", "Inside the bag was a puppy?"], "a": 0, "w": "The ellipsis creates a pause, and the exclamation mark shows excitement about the surprise."}, {"k": "g_suffix", "p": "Which word means in a careful way?", "c": ["carefully", "careful", "careless", "caring"], "a": 0, "w": "The suffix ly turns the adjective careful into the adverb carefully, which tells how."}, {"k": "g_suffix", "p": "Which word best completes the sentence?", "x": "Her ______ made everyone smile.", "c": ["kindness", "kind", "kindly", "kinder"], "a": 0, "w": "The suffix ness turns the adjective kind into a noun. Kindness is the thing that made everyone smile."}, {"k": "g_suffix", "p": "When you add ful to hope, what part of speech is the new word hopeful?", "c": ["an adjective", "a verb", "an adverb", "a noun"], "a": 0, "w": "The suffix ful means full of. It turns hope into an adjective that describes, like a hopeful student."}, {"k": "g_suffix", "p": "Which word best completes the sentence?", "x": "The painter worked ______ on the tiny details.", "c": ["slowly", "slow", "slowness", "slowest"], "a": 0, "w": "The suffix ly makes the adverb slowly. It tells how the painter worked."}, {"k": "g_caps", "p": "Which sentence is capitalized correctly?", "c": ["We read the book The Secret of Willow Pond.", "We read the book the secret of willow pond.", "We read the book The secret Of Willow pond.", "We read the book the Secret of Willow Pond."], "a": 0, "w": "In a title, capitalize the first word and important words. Small words like of stay lowercase."}, {"k": "g_caps", "p": "Which word should be capitalized?", "x": "My friend speaks spanish at home.", "c": ["spanish", "friend", "speaks", "home"], "a": 0, "w": "Names of languages are proper nouns, so Spanish needs a capital letter."}, {"k": "g_caps", "p": "Which sentence is capitalized correctly?", "c": ["The Declaration of Independence was signed in 1776.", "The declaration of independence was signed in 1776.", "The Declaration Of Independence was signed in 1776.", "The declaration of Independence was signed in 1776."], "a": 0, "w": "Names of historical documents are capitalized, but small words like of stay lowercase."}, {"k": "g_caps", "p": "Which shows the historical event capitalized correctly?", "c": ["the Boston Tea Party", "the boston tea party", "the Boston tea party", "the boston Tea Party"], "a": 0, "w": "The name of a historical event is a proper noun, so each important word is capitalized."}, {"k": "g_caps", "p": "Which sentence is capitalized correctly?", "c": ["My neighbor makes delicious Mexican food.", "My neighbor makes delicious mexican food.", "My Neighbor makes delicious mexican food.", "my neighbor makes delicious Mexican Food."], "a": 0, "w": "Nationalities like Mexican are capitalized. Common nouns like neighbor and food are not."}, {"k": "g_modifiers", "p": "Which word best completes the sentence?", "x": "The ballerina spun ______ across the stage.", "c": ["gracefully", "graceful", "grace", "graces"], "a": 0, "w": "Gracefully is an adverb. It tells how the ballerina spun."}, {"k": "g_modifiers", "p": "Tap the adverb.", "t": "tap", "c": ["The", "children", "laughed", "loudly", "at", "the", "puppet."], "a": 3, "w": "Loudly is an adverb. It tells how the children laughed."}, {"k": "g_modifiers", "p": "What does the adverb very describe?", "x": "The soup was very hot.", "c": ["hot, an adjective", "soup, a noun", "was, a verb", "the, an article"], "a": 0, "w": "Very tells how hot the soup was. Adverbs can describe adjectives."}, {"k": "g_modifiers", "p": "Which word is an adjective?", "x": "The brave firefighter climbed the ladder quickly.", "c": ["brave", "quickly", "climbed", "ladder"], "a": 0, "w": "Brave describes the firefighter, a noun, so it is an adjective."}, {"k": "g_modifiers", "p": "Which sentence is correct?", "c": ["Jamal did well on his test.", "Jamal did good on his test.", "Jamal did goodly on his test.", "Jamal did weller on his test."], "a": 0, "w": "Well is an adverb that tells how Jamal did. Good is an adjective, so it cannot describe the verb did."}, {"k": "g_modifiers", "p": "Which adjective best completes the sentence?", "x": "The ______ puppy wagged its tail.", "c": ["happy", "happily", "happiness", "happen"], "a": 0, "w": "Happy is an adjective. It describes the puppy, a noun."}, {"k": "g_modifiers", "p": "Which word does the adverb gently describe?", "x": "Nora gently patted the horse.", "c": ["patted", "Nora", "horse", "the"], "a": 0, "w": "Gently tells how Nora patted the horse, so it describes the verb patted."}, {"k": "g_modifiers", "p": "Which word is an adverb that tells how?", "x": "The bird sang sweetly in the tree.", "c": ["sweetly", "bird", "tree", "sang"], "a": 0, "w": "Sweetly tells how the bird sang. Many adverbs end in ly."}, {"k": "g_modifiers", "p": "Which sentence has an adverb that describes another adverb?", "c": ["The cheetah ran really quickly.", "The cheetah ran.", "The fast cheetah ran.", "The cheetah was fast."], "a": 0, "w": "Really tells how quickly, and quickly is an adverb. So really describes another adverb."}, {"k": "g_modifiers", "p": "Which word best completes the sentence?", "x": "The library is a ______ place to study.", "c": ["quiet", "quietly", "quietness", "quiets"], "a": 0, "w": "Quiet is an adjective that describes the noun place."}, {"k": "g_conj", "p": "Which conjunction best completes the sentence?", "x": "The water was cold, ______ we swam anyway.", "c": ["but", "so", "or", "because"], "a": 0, "w": "But shows a contrast. The water was cold, but we still went swimming."}, {"k": "g_conj", "p": "Which conjunction best completes the sentence?", "x": "We stayed inside ______ it was too cold.", "c": ["because", "although", "or", "unless"], "a": 0, "w": "Because gives a reason. The cold is the reason you stayed inside."}, {"k": "g_conj", "p": "Tap the conjunction.", "t": "tap", "c": ["Do", "you", "want", "milk", "or", "juice?"], "a": 4, "w": "Or is a conjunction. It joins two choices, milk and juice."}, {"k": "g_conj", "p": "Which word is a subordinating conjunction?", "c": ["although", "and", "but", "or"], "a": 0, "w": "Although begins a clause that cannot stand alone. And, but and or are coordinating conjunctions."}, {"k": "g_conj", "p": "Which conjunction best completes the sentence?", "x": "You can have soup ______ salad.", "c": ["or", "because", "although", "so"], "a": 0, "w": "Or shows a choice between two things, soup and salad."}, {"k": "g_conj", "p": "Which conjunction shows a result?", "x": "The baby was tired, ______ she took a nap.", "c": ["so", "or", "but", "although"], "a": 0, "w": "So shows what happened because of something. She was tired, so she napped."}, {"k": "g_conj", "p": "Which sentence uses a conjunction correctly?", "c": ["Although it was late, we finished the puzzle.", "Although it was late, but we finished the puzzle.", "Or it was late, we finished the puzzle.", "So it was late, we finished the puzzle."], "a": 0, "w": "Although begins a subordinate clause. It joins the clause to the main sentence, so no second conjunction is needed."}, {"k": "g_shifts", "p": "Which sentence has an unneeded shift in tense?", "c": ["Yesterday we went to the lake and swim.", "Yesterday we went to the lake and swam.", "Today we go to the lake and swim.", "Tomorrow we will go to the lake and swim."], "a": 0, "w": "Went is past tense, but swim is present. Both verbs should be past: went and swam."}, {"k": "g_shifts", "p": "Which verb should replace looks?", "x": "Ty opened the door and looks outside.", "c": ["looked", "looking", "will look", "look"], "a": 0, "w": "Opened is past tense, so the next verb should be past tense too: looked."}, {"k": "g_shifts", "p": "Which choice keeps the same verb tense?", "c": ["Kim woke up early. She ate breakfast and walked to school.", "Kim woke up early. She eats breakfast and walked to school.", "Kim wakes up early. She ate breakfast and walks to school.", "Kim woke up early. She eats breakfast and walks to school."], "a": 0, "w": "Woke, ate and walked are all past tense, so the tense never shifts."}, {"k": "g_shifts", "p": "Which sentence keeps the number consistent?", "c": ["The dogs barked, and they ran to the gate.", "The dogs barked, and it ran to the gate.", "The dogs barks, and they ran to the gate.", "The dog bark, and it ran to the gate."], "a": 0, "w": "Dogs is plural, so the verb barked and the pronoun they both match it."}, {"k": "g_shifts", "p": "Which word is an unneeded shift in tense?", "x": "Every morning, Grandpa feeds the hens and collected the eggs.", "c": ["collected", "feeds", "hens", "morning"], "a": 0, "w": "Feeds is present tense, so collected should be collects to match."}, {"k": "g_shifts", "p": "Which verb best completes the paragraph?", "x": "Next week, our class will visit a farm. We ______ cows and goats.", "c": ["will see", "saw", "were seeing", "seen"], "a": 0, "w": "The paragraph is about next week, so the verb should stay in the future tense: will see."}, {"k": "g_verbals", "p": "Which word is a gerund?", "x": "Swimming is my favorite summer activity.", "c": ["Swimming", "favorite", "is", "activity"], "a": 0, "w": "Swimming is an ing word used as a noun. It is the subject of the sentence."}, {"k": "g_verbals", "p": "Which words are an infinitive?", "x": "Liam wants to learn the guitar.", "c": ["to learn", "wants to", "the guitar", "Liam wants"], "a": 0, "w": "An infinitive is to plus a verb. To learn tells what Liam wants."}, {"k": "g_verbals", "p": "Which word is a participle that describes a noun?", "x": "The barking dog woke the baby.", "c": ["barking", "dog", "woke", "baby"], "a": 0, "w": "Barking is a verb form that works like an adjective. It describes the dog."}, {"k": "g_verbals", "p": "How is the word baking used in this sentence?", "x": "Baking takes patience and practice.", "c": ["as a noun, so it is a gerund", "as a verb that shows action now", "as an adjective", "as an adverb"], "a": 0, "w": "Baking is the subject of the sentence. An ing word used as a noun is a gerund."}, {"k": "g_verbals", "p": "Which sentence uses an infinitive?", "c": ["We hope to win the race.", "We are winning the race.", "Winning feels great.", "We won the race."], "a": 0, "w": "To win is to plus a verb, so it is an infinitive."}, {"k": "g_appos", "p": "Which words are the appositive?", "x": "Ms. Park, our art teacher, loves painting birds.", "c": ["our art teacher", "Ms. Park", "loves painting", "painting birds"], "a": 0, "w": "Our art teacher renames Ms. Park and is set off by commas."}, {"k": "g_appos", "p": "Which sentence uses commas correctly with an appositive?", "c": ["Buddy, our golden retriever, loves to swim.", "Buddy our golden retriever, loves to swim.", "Buddy, our golden, retriever loves to swim.", "Buddy our, golden retriever loves to swim."], "a": 0, "w": "An appositive needs a comma before it and after it: Buddy, our golden retriever, loves to swim."}, {"k": "g_appos", "p": "What noun does the appositive rename?", "x": "The Nile, the longest river in Africa, flows north.", "c": ["The Nile", "Africa", "river", "north"], "a": 0, "w": "The longest river in Africa is the appositive. It gives more information about the Nile."}, {"k": "g_appos", "p": "Which appositive best completes the sentence?", "x": "My grandma, ______, grows tomatoes every summer.", "c": ["a great gardener", "grows a garden", "in the garden", "quickly"], "a": 0, "w": "An appositive is a noun phrase that renames a noun. A great gardener renames my grandma."}, {"k": "g_clauses", "p": "Which group of words is a subordinate clause?", "c": ["because the bus was late", "the bus was late", "we waited outside", "I took a book"], "a": 0, "w": "Because makes the clause unable to stand alone. It needs a main clause to finish the thought."}, {"k": "g_clauses", "p": "Which part of the sentence is the main clause?", "x": "When the bell rang, the students lined up.", "c": ["the students lined up", "When the bell rang", "When the bell", "rang, the students"], "a": 0, "w": "The students lined up can stand alone as a sentence, so it is the main clause."}, {"k": "g_clauses", "p": "Which word begins the subordinate clause?", "x": "We played inside although the sun was shining.", "c": ["although", "played", "sun", "shining"], "a": 0, "w": "Although begins the clause although the sun was shining, which cannot stand alone."}, {"k": "g_clauses", "p": "Which group of words can stand alone as a sentence?", "c": ["The owl hooted.", "Although the owl hooted.", "When the owl hooted.", "Because the owl hooted."], "a": 0, "w": "The owl hooted is a main clause. The others begin with words that leave the thought unfinished."}, {"k": "g_possess", "p": "Which shows a bone that belongs to one dog?", "c": ["the dog's bone", "the dogs bone", "the dogs' bone", "the dog bone's"], "a": 0, "w": "For one owner, add an apostrophe and s: dog's."}, {"k": "g_possess", "p": "Which word best completes the sentence?", "x": "All the ______ coats hung on hooks.", "c": ["students'", "student's", "students", "studentes"], "a": 0, "w": "Many students own the coats. For a plural noun ending in s, add just an apostrophe: students'."}, {"k": "g_possess", "p": "Which sentence is correct?", "c": ["The cats slept on the couch.", "The cat's slept on the couch.", "The cats' slept on the couch.", "The cats's slept on the couch."], "a": 0, "w": "Cats is just a plural here. Nothing belongs to the cats, so no apostrophe is needed."}, {"k": "g_possess", "p": "Which word best completes the sentence?", "x": "The ______ toys were in a big box.", "c": ["children's", "childrens'", "childrens", "childs'"], "a": 0, "w": "Children is already plural and does not end in s, so add an apostrophe and s: children's."}, {"k": "w_sources", "p": "Which note best puts this fact in your own words?", "x": "Source: Sea otters often wrap themselves in kelp so they do not drift away while they sleep.", "c": ["Otters wrap up in kelp so they stay put while sleeping.", "Sea otters often wrap themselves in kelp so they do not drift away while they sleep.", "Otters eat kelp right before they fall asleep.", "Kelp is a kind of seaweed that grows in the ocean."], "a": 0, "w": "A good note keeps the same fact but uses your own shorter words. Copying every word is not taking notes in your own words."}, {"k": "w_sources", "p": "Jada wants to watch how lava flows out of a volcano. Which source would help her most?", "c": ["a science video that shows a volcano erupting", "a map that shows where countries are", "a poem about a sunny day at the beach", "a dictionary page for the letter V"], "a": 0, "w": "A video lets Jada see the lava move, which is exactly what she wants to learn about."}, {"k": "w_sources", "p": "Which sentence from this article answers the research question \"What do koalas eat?\"", "x": "Koalas are found in Australia. They can sleep up to 20 hours a day. They eat mostly eucalyptus leaves. A baby koala rides in its mother's pouch.", "c": ["They eat mostly eucalyptus leaves.", "Koalas are found in Australia.", "They can sleep up to 20 hours a day.", "A baby koala rides in its mother's pouch."], "a": 0, "w": "Only this sentence tells about a koala's food, so it answers the research question."}, {"k": "w_sources", "p": "Why should you take notes in your own words?", "c": ["It shows you understand the ideas and keeps you from copying.", "It makes your notes take much longer to write.", "It lets you change the facts to whatever you like.", "It means you never need to name your sources."], "a": 0, "w": "Writing notes in your own words helps you understand the facts and keeps the author's exact writing from ending up in your work."}, {"k": "w_sources", "p": "Which search words would work best to find facts about how bats find food in the dark?", "c": ["how bats hunt at night", "animals", "the night sky", "dark caves"], "a": 0, "w": "These words name the exact thing you want to learn. The other searches are too broad or off topic."}, {"k": "w_sources", "p": "Besides the facts, what should you write down when you take notes from a book?", "c": ["the title and author of the book", "your favorite color", "the page numbers you skipped", "every word on the page"], "a": 0, "w": "Writing down the title and author lets you find the source again and give it credit."}, {"k": "w_sources", "p": "Owen needs the page about frogs in a long animal book. Which part of the book helps him find it fastest?", "c": ["the index", "the glossary", "the title page", "the dedication"], "a": 0, "w": "An index lists topics in ABC order with page numbers. A glossary only tells what words mean."}, {"k": "w_sources", "p": "Which note matches what the video said?", "x": "A nature video says: \"Some hummingbirds can flap their wings about 50 times each second.\"", "c": ["Some hummingbirds flap wings about 50 times a second.", "Hummingbirds flap their wings about 5 times a second.", "Hummingbirds are the prettiest birds of all.", "Hummingbirds like red flowers the most."], "a": 0, "w": "This note keeps the right number from the video. The others change the fact, add an opinion, or add something the video never said."}, {"k": "w_sources", "p": "Which question can you answer using this chart?", "x": "Rainfall in Our Town\nJanuary: 3 inches\nApril: 4 inches\nJuly: 6 inches", "c": ["Which month gets the most rain in our town?", "Why does it rain more in some places?", "What causes thunder during a storm?", "How do clouds form in the sky?"], "a": 0, "w": "The chart only shows how much rain fell each month, so it can tell which month was wettest."}, {"k": "w_sources", "p": "Ben found two sources that give different facts. What should he do?", "c": ["Check another trusted source to see which fact is right.", "Pick the fact that sounds more exciting.", "Put both facts in his report and say nothing.", "Make up a new fact that fits in between."], "a": 0, "w": "When sources disagree, a careful researcher checks more trusted sources before using a fact."}, {"k": "w_credible", "p": "Which source is most credible for facts about sharks?", "c": ["a website written by an aquarium's ocean scientists", "an ad for a store that sells shark toys", "a blog by someone who does not give a name", "a comic book about a talking shark"], "a": 0, "w": "Ocean scientists study sharks, so their facts are the most trustworthy."}, {"k": "w_credible", "p": "Which source would be LEAST trustworthy for a report on healthy eating?", "c": ["an ad from a candy company saying candy is healthy", "a children's encyclopedia article about food groups", "a website from a group of doctors", "a book written by a food scientist"], "a": 0, "w": "The ad is trying to sell candy, so it may not tell the whole truth."}, {"k": "w_credible", "p": "Why is an encyclopedia usually a better source than an ad?", "c": ["Its job is to give facts, not to sell something.", "It always has more pictures than an ad.", "It is always shorter and quicker to finish.", "It tells jokes that make facts fun."], "a": 0, "w": "Ads try to get you to buy things. Encyclopedias are written to share checked facts."}, {"k": "w_credible", "p": "Which website would most likely have accurate facts about the planets?", "c": ["a science website from a space agency", "a game site with a space adventure", "a store page selling telescopes", "a post by a stranger with no sources"], "a": 0, "w": "A space agency has scientists who study the planets, so its facts are checked by experts."}, {"k": "w_credible", "p": "What is one good way to tell if a website is credible?", "c": ["Find out who wrote it and whether they are an expert.", "Choose it because it has bright colors.", "Choose it because it has lots of ads.", "Choose it because it showed up first."], "a": 0, "w": "Credible sources are written by people or groups who know the topic well. Colors, ads, and search order do not prove facts are true."}, {"k": "w_research", "p": "Which topic is narrow enough for a short report?", "c": ["how beavers build dams", "animals", "nature", "the ocean"], "a": 0, "w": "\"How beavers build dams\" has one clear focus. The others are so big they could fill many books."}, {"k": "w_research", "p": "Lina's topic is \"How honeybees make honey.\" Which research question fits her focus?", "c": ["Where do bees get the nectar they turn into honey?", "What is the biggest bee in the world?", "How do people make candles at home?", "Which bugs are found near ponds?"], "a": 0, "w": "This question is about how honey gets made, which is exactly Lina's focus."}, {"k": "w_research", "p": "Which research question does NOT fit the topic \"Why leaves change color in fall\"?", "c": ["How many legs does a spider have?", "What happens to the green color in leaves?", "Why do some leaves turn red?", "Does weather change how bright leaves get?"], "a": 0, "w": "Spiders have nothing to do with leaf colors, so that question does not fit the topic."}, {"k": "w_research", "p": "Marco wants to write about sports. Which choice narrows his topic best?", "c": ["how the game of basketball was invented", "all the sports played around the world", "sports and games", "things people do for fun"], "a": 0, "w": "Basketball's invention is one clear focus. The other choices are still very big."}, {"k": "w_research", "p": "Why should a writer narrow a big topic before researching?", "c": ["So the writing has one clear focus that is not too big.", "So the writer can skip doing any research.", "So the report can include every fact there is.", "So the writer can change topics in each paragraph."], "a": 0, "w": "A narrow topic is easier to research and explain well in a short piece."}, {"k": "w_research", "p": "Which research question best fits the topic \"How the Pony Express delivered mail\"?", "c": ["What route did the riders take across the country?", "What do ponies like to eat on a farm?", "How do people send email today?", "What is the fastest train in the world?"], "a": 0, "w": "The route riders took is about how the mail was delivered. The others are off topic."}, {"k": "w_prompt", "p": "What kind of writing does this prompt ask for?", "x": "Write an essay explaining how the water cycle works. Use facts from the two articles from class.", "c": ["informative", "opinion", "narrative", "poem"], "a": 0, "w": "\"Explaining how\" something works and using facts means this is informative writing."}, {"k": "w_prompt", "p": "Who is the audience for this writing?", "x": "Your school is choosing a new class pet. Write a letter to your principal telling which pet you think is best and why.", "c": ["the principal", "your best friend", "a pet store owner", "a class pet"], "a": 0, "w": "The prompt says to write a letter to your principal, so the principal will be the one reading it."}, {"k": "w_prompt", "p": "What kind of writing does this prompt ask for?", "x": "Imagine you woke up and could talk to animals. Write a story about your day.", "c": ["a narrative", "an opinion essay", "an informative report", "a set of directions"], "a": 0, "w": "\"Write a story about your day\" asks for a narrative, which tells events with characters."}, {"k": "w_prompt", "p": "What is the purpose of this writing?", "x": "Should students wear uniforms? Write an essay that states your opinion and gives reasons.", "c": ["to convince readers to agree with an opinion", "to tell a made up story about a school", "to explain the steps for making something", "to describe what a uniform looks like"], "a": 0, "w": "The prompt asks for your opinion and reasons, so the purpose is to persuade readers."}, {"k": "w_prompt", "p": "What topic does this prompt ask you to write about?", "x": "Write an article for the school newspaper explaining how students can save water at home.", "c": ["ways students can save water at home", "how to start a school newspaper", "why rain falls from clouds", "how water gets to your school"], "a": 0, "w": "The prompt names the topic: how students can save water at home."}, {"k": "w_prompt", "p": "Which words in this prompt tell what kind of writing to do?", "x": "Think about how a seed grows into a plant. Explain each stage in order.", "c": ["Explain each stage", "a seed", "a plant", "in order"], "a": 0, "w": "\"Explain\" tells you to write an informative piece that teaches the reader about each stage."}, {"k": "w_prompt", "p": "What does this prompt ask you to write?", "x": "Think about Max from the story \"The Lost Kite.\" Write a new scene that shows what Max does the next day at the park.", "c": ["a new story scene about Max", "an essay about how kites fly", "a list of facts about parks", "a letter to the author"], "a": 0, "w": "The prompt asks for a new scene that shows what Max does, which is a short story."}, {"k": "w_prompt", "p": "What should a writer do FIRST when given a prompt?", "c": ["Figure out what the prompt is asking for.", "Start writing the ending right away.", "Draw a picture of the title.", "Count how many words are in the prompt."], "a": 0, "w": "Knowing the kind of writing, topic, purpose, and audience helps you plan the right piece."}, {"k": "w_organize", "p": "Which note belongs in a paragraph about what frogs eat?", "c": ["Frogs catch insects with their sticky tongues.", "Frogs lay their eggs in water.", "Tadpoles have tails for swimming.", "Some frogs make their homes in trees."], "a": 0, "w": "Only this note tells about a frog's food. The others fit paragraphs about life cycles or habitats."}, {"k": "w_organize", "p": "Which order makes the most sense for this story?", "x": "A. Mia finds a puppy wandering in the park.\nB. Mia brings the puppy back to its owner.\nC. Mia checks the puppy's tag for a phone number.", "c": ["A, C, B", "B, A, C", "C, B, A", "B, C, A"], "a": 0, "w": "Mia must find the puppy, then check the tag, and only then can she return it to its owner."}, {"k": "w_organize", "p": "When you plan with a web organizer, what goes in the center circle?", "c": ["the main topic", "the conclusion", "the title of your source", "the last detail"], "a": 0, "w": "The main topic goes in the center, and details that support it go in the circles around it."}, {"k": "w_organize", "p": "Which detail best matches this main point?", "x": "Main point: Recycling helps save natural resources.", "c": ["Recycling paper means fewer trees need to be cut down.", "Recycling bins at our school are blue.", "My class went on a field trip last week.", "Glass can break if you drop it."], "a": 0, "w": "This detail shows how recycling saves a resource, trees, so it supports the main point."}, {"k": "w_organize", "p": "Which note does NOT belong in a group called \"Where Penguins Are Found\"?", "c": ["Penguins eat fish and krill.", "Many penguins nest in Antarctica.", "Some penguins nest on islands near South America.", "Galapagos penguins are found near the equator."], "a": 0, "w": "This note is about food, not where penguins are found, so it belongs in a different group."}, {"k": "w_organize", "p": "Which organizer works best for comparing two animals?", "c": ["a Venn diagram", "a timeline", "a story map", "a list of steps"], "a": 0, "w": "A Venn diagram shows how two things are alike in the middle and different on each side."}, {"k": "w_organize", "p": "Which plan is the best order for an opinion essay?", "c": ["opinion, reasons with details, conclusion", "conclusion, opinion, reasons with details", "reasons with details, conclusion, opinion", "opinion, conclusion, reasons with details"], "a": 0, "w": "An opinion essay states the opinion first, supports it with reasons, and ends with a conclusion."}, {"k": "w_organize", "p": "Which organizer would best help a writer plan the events of a story?", "c": ["a story map with beginning, middle, and end", "a chart that sorts facts and opinions", "a diagram of the parts of a plant", "a list of spelling words"], "a": 0, "w": "A story map helps a writer put the events in order from beginning to end."}, {"k": "w_organize", "p": "Which paragraph should this sentence go in?", "x": "Paragraph 1: How owls hunt\nParagraph 2: Where owls build nests\nParagraph 3: How owls raise their young\nSentence: Owl parents feed their owlets many times a day.", "c": ["Paragraph 3", "Paragraph 1", "Paragraph 2", "none of the paragraphs"], "a": 0, "w": "Feeding the owlets is part of raising young owls, so it belongs in Paragraph 3."}, {"k": "w_organize", "p": "How should Kai organize his writing?", "x": "Kai's notes: dig a small hole, drop in a seed, cover it with soil, water it every day.", "c": ["in time order, step by step", "by comparing two kinds of seeds", "by giving his opinion first", "by starting with the last step"], "a": 0, "w": "Kai is explaining how to do something, so the steps should go in the order they happen."}, {"k": "w_topic", "p": "Which introduction best catches the reader's interest and states the topic?", "c": ["Imagine having eight arms and blue blood! Octopuses are some of the most amazing animals in the sea.", "This report is about something in the ocean, and I will tell you stuff about it.", "I like the beach a lot, and I go there in the summer with my family.", "Octopus. That is what I picked. Now here is my report."], "a": 0, "w": "It starts with a surprising fact to hook the reader, then clearly names the topic: octopuses."}, {"k": "w_topic", "p": "Which sentence is a question hook for a report about volcanoes?", "c": ["Have you ever wondered why hot, melted rock bursts out of the ground?", "Volcanoes are found in many places on Earth.", "Some volcanoes are under the ocean.", "My report has three paragraphs about volcanoes."], "a": 0, "w": "A question hook makes the reader curious. This is the only choice that asks a question."}, {"k": "w_topic", "p": "Which sentence best finishes this introduction by stating the topic?", "x": "Every fall, millions of monarch butterflies fly south for the winter. ______", "c": ["This report explains how monarchs make their long journey.", "Some butterflies are orange and some are yellow.", "My sister has a butterfly sticker on her notebook.", "Birds also fly south when the weather gets cold."], "a": 0, "w": "After the hook, a good introduction tells exactly what the report will be about."}, {"k": "w_topic", "p": "What is the problem with this introduction?", "x": "There are many things in the world. Some are big, and some are small. Let me tell you about them.", "c": ["It never tells what the topic is.", "It has too many facts about the topic.", "It starts with a question to hook the reader.", "It is too exciting for the reader."], "a": 0, "w": "An introduction should name the topic. This one talks about \"things\" but never says what the report is about."}, {"k": "w_topic", "p": "Which is the best first sentence for a report about the first airplane flight?", "c": ["In 1903, two brothers did something people had dreamed of for a long time: they flew.", "Airplanes are things that people ride in sometimes.", "My uncle is a pilot, and he works at the airport.", "Do you like riding on trains or buses?"], "a": 0, "w": "It hooks the reader with a story and points straight to the topic, the first airplane flight."}, {"k": "w_topic", "p": "Which revision makes this opening more interesting?", "x": "Plain opening: This report is about cheetahs.", "c": ["Zoom! A cheetah can run faster than a car on a city street. This report is about these speedy cats.", "This report is about cheetahs and stuff.", "Cheetahs. This report is about cheetahs.", "This report is about cheetahs, which are animals."], "a": 0, "w": "The revision adds a fun sound word and a surprising fact before naming the topic."}, {"k": "w_details", "p": "Which detail best supports this topic sentence?", "x": "Topic sentence: Camels are built for life in the desert.", "c": ["Their wide feet help them walk on soft sand without sinking.", "Some people ride camels in parades.", "Camels are tall animals.", "My brother saw a camel at the zoo."], "a": 0, "w": "Wide feet for sand show how camels are built for desert life. The other details do not explain that."}, {"k": "w_details", "p": "Which sentence does NOT belong in this paragraph?", "x": "(1) Bats help farmers in many ways. (2) They eat insects that harm crops. (3) My favorite color is purple. (4) Some bats also spread seeds.", "c": ["Sentence 3", "Sentence 1", "Sentence 2", "Sentence 4"], "a": 0, "w": "Sentence 3 is about a favorite color, not how bats help. A detail that does not fit the topic should be left out."}, {"k": "w_details", "p": "Which sentence adds a definition that helps the reader?", "x": "Many birds migrate each year.", "c": ["To migrate means to move to a new place when the seasons change.", "Birds have feathers and two wings.", "Many people like to watch birds.", "Some birds sing early in the morning."], "a": 0, "w": "A definition explains what a topic word means so readers understand it."}, {"k": "w_details", "p": "Which example best finishes this sentence?", "x": "Some animals use camouflage to hide. For example, ______", "c": ["an arctic fox's white winter fur blends in with the snow.", "a dog barks when someone knocks on the door.", "a lion roars loudly across the grassland.", "a horse can run fast in a field."], "a": 0, "w": "An arctic fox hiding in snow is an example of camouflage. The others do not show an animal hiding."}, {"k": "w_details", "p": "Which quotation best supports a report on why sleep matters for kids?", "c": ["A doctor explained, \"Sleep helps your brain remember what you learned during the day.\"", "My friend said, \"I like my blue pillow the best.\"", "My cousin said, \"I stayed up late last night.\"", "A coach said, \"Our team practices on Mondays.\""], "a": 0, "w": "The doctor's words explain why sleep matters, and a doctor is an expert on health."}, {"k": "w_details", "p": "Which sentence gives the most concrete detail about the Great Wall of China?", "c": ["It stretches for thousands of miles across northern China.", "It is really, really big.", "It is very cool to see.", "It is a nice old wall."], "a": 0, "w": "\"Thousands of miles\" is a specific fact. The other sentences are vague and do not teach the reader much."}, {"k": "w_link", "p": "Which linking phrase best fills the blank?", "x": "The library has thousands of books. ______, it has computers students can use.", "c": ["In addition", "Instead", "However", "Because"], "a": 0, "w": "\"In addition\" adds another idea that goes with the first one."}, {"k": "w_link", "p": "Which linking phrase tells the reader that an example is coming?", "c": ["for instance", "in conclusion", "on the other hand", "as a result"], "a": 0, "w": "\"For instance\" means the same as \"for example.\" It introduces an example."}, {"k": "w_link", "p": "Which phrase best connects the opinion to its reason?", "x": "Kids should drink more water. ______ water helps the body stay cool.", "c": ["One reason is that", "In conclusion,", "However,", "On the other hand,"], "a": 0, "w": "\"One reason is that\" tells the reader a reason for the opinion is coming next."}, {"k": "w_link", "p": "Tap the linking word that connects the opinion to its reason.", "t": "tap", "c": ["Our", "town", "needs", "a", "skate", "park", "because", "kids", "need", "a", "safe", "place", "to", "ride."], "a": 6, "w": "\"Because\" joins the opinion, our town needs a skate park, to the reason why."}, {"k": "w_link", "p": "Which sentence uses a linking word correctly to show a contrast?", "c": ["Penguins are birds, but they cannot fly.", "Penguins are birds, because they cannot fly.", "Penguins are birds, so they cannot fly.", "Penguins are birds, for instance they cannot fly."], "a": 0, "w": "\"But\" shows a contrast: you might expect birds to fly, yet penguins cannot."}, {"k": "w_link", "p": "What does the phrase \"as a result\" show in a piece of writing?", "c": ["what happened because of something else", "a new example of the topic", "an idea that is the opposite", "the very beginning of a story"], "a": 0, "w": "\"As a result\" shows an effect, something that happened because of an earlier event."}, {"k": "w_end", "p": "Which is the best concluding sentence for an opinion essay about recycling?", "c": ["That is why every family should recycle at home.", "Glass is made from sand.", "Next, I will tell you about trash trucks.", "Some bins have wheels on the bottom."], "a": 0, "w": "A strong conclusion restates the opinion so the reader remembers it."}, {"k": "w_end", "p": "Which concluding sentence best sums up this paragraph?", "x": "Bees carry pollen from flower to flower, which helps plants make seeds. Many of the fruits we eat need bees. Bees also make honey that people enjoy.", "c": ["Bees may be small, but they do a big job for plants and people.", "Wasps can sting more than one time.", "What is your favorite kind of bug?", "Bees are a kind of insect."], "a": 0, "w": "It sums up the main idea that bees are helpful without adding a new topic."}, {"k": "w_end", "p": "Which of these should a conclusion NOT do?", "c": ["bring up a brand new topic", "restate the main idea", "sum up the key points", "leave the reader with a final thought"], "a": 0, "w": "A conclusion wraps up the writing. Adding a new topic at the end confuses the reader."}, {"k": "w_end", "p": "Which phrase is a good way to begin a conclusion?", "c": ["In conclusion,", "First of all,", "For example,", "Once upon a time,"], "a": 0, "w": "\"In conclusion\" signals that the writing is wrapping up."}, {"k": "w_end", "p": "Which conclusion restates this opinion in new words?", "x": "Opinion: Schools should have longer lunch breaks.", "c": ["Giving students more time to eat would make school days better for everyone.", "Schools should have longer lunch breaks.", "Some kids eat sandwiches for lunch.", "Lunch starts at 11:30 each day."], "a": 0, "w": "It says the same opinion in fresh words. The second choice just copies the opinion word for word."}, {"k": "w_end", "p": "Which sentence best ends a report about protecting sea turtles?", "c": ["By keeping beaches clean, we can help sea turtles survive for years to come.", "Sharks also swim in the ocean.", "Sea turtles have shells.", "My next report will be about whales."], "a": 0, "w": "It sums up the report's idea, protecting sea turtles, and leaves the reader with something to think about."}, {"k": "w_end", "p": "Which sentence leaves the reader with a final thought for a report about trees?", "c": ["Next time you see a tree, remember all the ways it helps our planet.", "Trees are covered in bark.", "Next, I will tell you about tree roots.", "Some trees grow in parks."], "a": 0, "w": "This sentence asks readers to remember the main idea, which makes a strong ending."}, {"k": "w_opinion", "p": "Which sentence is an opinion?", "c": ["Soccer is the most exciting sport to watch.", "A soccer ball is round.", "Soccer is played on a field.", "Soccer players kick the ball."], "a": 0, "w": "\"Most exciting\" tells what the writer feels. Other people might not agree."}, {"k": "w_opinion", "p": "Which sentence is a fact?", "c": ["A soccer team has eleven players on the field.", "Soccer is more fun than baseball.", "Soccer jerseys look best in green.", "Everyone should love soccer."], "a": 0, "w": "A fact can be checked and proven true. Each team has eleven players on the field at a time."}, {"k": "w_opinion", "p": "Which is the best claim for an essay about field trips?", "c": ["Our class should take a field trip to the science museum.", "The science museum opens at nine.", "Field trips use school buses.", "Our class took a field trip last spring."], "a": 0, "w": "A claim tells what the writer thinks should happen. The other choices are facts."}, {"k": "w_opinion", "p": "Which sentence best finishes this introduction by stating a claim?", "x": "Many kids get bored inside on rainy days. ______", "c": ["I believe every school should have an indoor game room for rainy days.", "Rain falls from clouds in the sky.", "Some kids wear boots when it rains.", "Last Tuesday, it rained all day long."], "a": 0, "w": "The claim names the topic, rainy days at school, and tells what the writer believes."}, {"k": "w_opinion", "p": "Tap the word that shows this sentence is an opinion.", "t": "tap", "c": ["Pancakes", "are", "the", "tastiest", "breakfast", "food."], "a": 3, "w": "\"Tastiest\" is a feeling word. People can disagree about which food tastes best."}, {"k": "w_opinion", "p": "Which opening introduces the topic AND states a claim?", "c": ["Libraries are important places, and every town should keep its library open.", "Libraries have many shelves.", "My library opens at nine on Saturdays.", "Books have pages and covers."], "a": 0, "w": "It names the topic, libraries, and clearly says what the writer believes should happen."}, {"k": "w_opinion", "p": "What makes a claim strong?", "c": ["It clearly tells what the writer believes about the topic.", "It lists facts without telling what the writer thinks.", "It uses as many exclamation points as possible.", "It hides the opinion until the very last line."], "a": 0, "w": "A strong claim tells readers exactly what the writer thinks so they know what the essay will prove."}, {"k": "w_reasons", "p": "Which is the best reason to support this opinion?", "x": "Opinion: Our school should have a class garden.", "c": ["Growing plants would teach students about science.", "Gardens can be big or small.", "Some plants have purple flowers.", "My grandpa has a garden."], "a": 0, "w": "A reason tells WHY. Learning science explains why a class garden is a good idea."}, {"k": "w_reasons", "p": "Which fact best backs up this reason?", "x": "Reason: Walking to school is good for your health.", "c": ["Doctors say kids need about an hour of activity each day.", "Some schools have yellow buses.", "Sneakers come in many colors.", "My street has a stop sign."], "a": 0, "w": "This fact from experts shows why walking, an activity, is good for kids' health."}, {"k": "w_reasons", "p": "Which sentence is NOT a reason for this opinion?", "x": "Opinion: Our town should build a new library.", "c": ["The old library was built with red bricks.", "The old library is too small for all its books.", "A new library would have room for more computers.", "More families could use a bigger library."], "a": 0, "w": "The color of the bricks does not explain why the town needs a new library."}, {"k": "w_reasons", "p": "Which detail best supports Reason 2?", "x": "Opinion: Dogs make great pets.\nReason 1: Dogs are loyal.\nReason 2: Dogs help keep people active.", "c": ["Dog owners often take their dogs on daily walks.", "Dogs like to stay close to their families.", "Some dogs have spots on their fur.", "Dogs bark at squirrels in the yard."], "a": 0, "w": "Daily walks show how dogs keep people active. Staying close to families supports Reason 1 instead."}, {"k": "w_reasons", "p": "Which reason best supports this opinion?", "x": "Opinion: All kids should learn to swim.", "c": ["Knowing how to swim helps keep kids safe near water.", "Swimsuits come in fun patterns.", "Many pools are painted blue.", "My friend has a pool in her yard."], "a": 0, "w": "Staying safe is a strong reason that explains why kids should learn to swim."}, {"k": "w_reasons", "p": "Why should a writer back up each reason with facts from research?", "c": ["Facts make the reasons more convincing to readers.", "Facts make the essay longer than it needs to be.", "Facts let the writer skip the conclusion.", "Facts take the place of the opinion."], "a": 0, "w": "Readers are more likely to agree when reasons are backed by true facts."}, {"k": "w_reasons", "p": "Which sentence is the best evidence for this reason?", "x": "Reason: Recess helps students focus in class.\nEvidence: ______", "c": ["Studies show students pay better attention after a break to move and play.", "Recess starts at noon at our school.", "The playground has a tall slide.", "Some kids like to swing at recess."], "a": 0, "w": "This evidence shows that a break helps students focus, which supports the reason."}, {"k": "w_evidence", "p": "Which sentence from the text best supports the claim that the Arctic tern is a strong flier?", "x": "The Arctic tern is a small seabird. Each year it flies from the Arctic to Antarctica and back. That trip can be more than 40,000 miles. Terns often survive for about 30 years.", "c": ["That trip can be more than 40,000 miles.", "The Arctic tern is a small seabird.", "Terns often survive for about 30 years.", "It is a seabird."], "a": 0, "w": "Flying more than 40,000 miles is strong proof that the tern is a powerful flier."}, {"k": "w_evidence", "p": "Which detail shows that Nia felt nervous at first?", "x": "Nia stared at the tall diving board. Her knees shook. She took a deep breath, climbed the ladder, and jumped. When she came up, she was grinning.", "c": ["Her knees shook.", "When she came up, she was grinning.", "She took a deep breath, climbed the ladder, and jumped.", "She was grinning."], "a": 0, "w": "Shaking knees are a sign of feeling nervous or scared."}, {"k": "w_evidence", "p": "Which detail best shows that Nia was brave?", "x": "Nia stared at the tall diving board. Her knees shook. She took a deep breath, climbed the ladder, and jumped. When she came up, she was grinning.", "c": ["She took a deep breath, climbed the ladder, and jumped.", "Her knees shook.", "Nia stared at the tall diving board.", "When she came up, she was grinning."], "a": 0, "w": "Nia was scared, but she jumped anyway. Doing something even when you are afraid shows bravery."}, {"k": "w_evidence", "p": "Which sentence best supports the idea that the telephone made talking to others faster?", "x": "In 1876, Alexander Graham Bell made one of the first telephone calls. Before the telephone, people often sent letters that took days to arrive. With a telephone, people could talk across town in seconds.", "c": ["With a telephone, people could talk across town in seconds.", "In 1876, Alexander Graham Bell made one of the first telephone calls.", "Before the telephone, people often sent letters.", "Alexander Graham Bell made a call."], "a": 0, "w": "Talking \"in seconds\" instead of waiting days shows how much faster the telephone was."}, {"k": "w_evidence", "p": "Which detail best explains WHY the town planted trees?", "x": "The town of Elm Grove had very few trees. In summer, the streets got very hot. The mayor asked families to help plant trees along Main Street. Main Street runs past the library.", "c": ["In summer, the streets got very hot.", "The mayor asked families to help plant trees along Main Street.", "Main Street runs past the library.", "The town is called Elm Grove."], "a": 0, "w": "The hot streets were the problem. Trees give shade, so this detail explains why they were planted."}, {"k": "w_evidence", "p": "Which sentence from the text best supports the answer \"Octopuses are clever\"?", "x": "Octopuses can open jars to get the food inside. They have eight arms. Octopuses have soft bodies with no bones. They are found in oceans around the world.", "c": ["Octopuses can open jars to get the food inside.", "They have eight arms.", "Octopuses have soft bodies with no bones.", "They are found in oceans around the world."], "a": 0, "w": "Figuring out how to open a jar shows problem solving, which is a clever skill."}, {"k": "w_evidence", "p": "Which sentence correctly uses evidence from an article about bats?", "c": ["The article says, \"One small bat can eat hundreds of insects in a night.\"", "I think bats are really cool animals.", "Bats are my favorite animal to learn about.", "My brother says bats are scary."], "a": 0, "w": "Text evidence names the source and quotes its exact words inside quotation marks."}, {"k": "w_vocab", "p": "Which word is more precise than \"went\" in this sentence?", "x": "The rabbit went across the yard.", "c": ["darted", "moved", "was", "did"], "a": 0, "w": "\"Darted\" shows the rabbit moved quickly. \"Moved\" is still a general word."}, {"k": "w_vocab", "p": "Which sentence uses the most precise words?", "c": ["The tiny hummingbird sipped nectar from the red flower.", "The bird got some stuff from a flower.", "The thing ate from a plant.", "A bird did something nice."], "a": 0, "w": "Words like \"tiny,\" \"sipped,\" and \"nectar\" help the reader picture exactly what happened."}, {"k": "w_vocab", "p": "Which sentence uses science words best in a report about plants?", "c": ["Plants use sunlight to make food through photosynthesis.", "Plants use sun stuff to get their food.", "Plants do a thing with light to eat.", "Plants kind of make food somehow."], "a": 0, "w": "\"Photosynthesis\" is the science word for how plants make food from sunlight."}, {"k": "w_vocab", "p": "Which word best fills the blank?", "x": "The ______ blue whale is the largest animal on Earth.", "c": ["enormous", "tiny", "pretty", "okay"], "a": 0, "w": "The blue whale is the largest animal, so \"enormous\" is the precise word that fits."}, {"k": "w_vocab", "p": "Which science word means water falling from clouds as rain, snow, or hail?", "c": ["precipitation", "evaporation", "pollution", "erosion"], "a": 0, "w": "Precipitation is any water that falls from clouds. Evaporation is water turning into a gas."}, {"k": "w_vocab", "p": "Tap the word that is too general and should be replaced.", "t": "tap", "c": ["The", "scientist", "examined", "the", "stuff", "under", "the", "microscope."], "a": 4, "w": "\"Stuff\" does not tell what the scientist examined. A precise word like \"cells\" or \"sample\" is better."}, {"k": "w_fluency", "p": "Which sentence best combines these two sentences?", "x": "The puppy was small. The puppy was brown.", "c": ["The puppy was small and brown.", "The puppy was small, the puppy was brown.", "The small puppy. Was brown.", "The puppy small brown was."], "a": 0, "w": "Joining the two describing words with \"and\" makes one smooth sentence."}, {"k": "w_fluency", "p": "Which sentence best combines these ideas?", "x": "It started to rain. We went inside.", "c": ["When it started to rain, we went inside.", "It started to rain we went inside.", "It started, to rain inside we went.", "Started to rain. When we went inside."], "a": 0, "w": "Starting with \"When\" joins the ideas into one complete sentence that flows."}, {"k": "w_fluency", "p": "Which revision varies how the sentences begin?", "x": "We went to the park. We played on the swings. We ate lunch.", "c": ["We went to the park. First, we played on the swings. Then we ate lunch under a tree.", "We went to the park. We played on the swings. We ate lunch under a tree.", "We went to the park and we played and we ate and we sat.", "We went. We played. We ate. We sat."], "a": 0, "w": "Starting sentences with words like \"First\" and \"Then\" keeps them from all sounding the same."}, {"k": "w_fluency", "p": "Which revision expands the sentence with phrases that tell when and where?", "x": "The owl hooted.", "c": ["Late at night, the owl hooted from the old oak tree.", "The owl hooted loudly.", "The owl hooted and hooted.", "Owl hooted."], "a": 0, "w": "\"Late at night\" tells when, and \"from the old oak tree\" tells where."}, {"k": "w_fluency", "p": "Which sentence begins with a describing phrase?", "c": ["Covered in mud, the dog ran into the kitchen.", "The dog ran into the kitchen covered in mud.", "The muddy dog ran into the kitchen.", "The dog was covered in mud."], "a": 0, "w": "\"Covered in mud\" comes first and describes the dog. It is a fresh way to start a sentence."}, {"k": "w_fluency", "p": "Which word best joins these two sentences?", "x": "I wanted to play outside. It was raining.", "c": ["but", "and", "so", "because"], "a": 0, "w": "\"But\" shows a contrast: the writer wanted to play outside, yet the rain got in the way."}, {"k": "w_revise", "p": "Which revision adds a detail that tells where?", "x": "The cat slept.", "c": ["The cat slept on the warm windowsill.", "The cat slept a lot.", "The cat slept and slept.", "The fat cat slept."], "a": 0, "w": "\"On the warm windowsill\" tells where the cat slept."}, {"k": "w_revise", "p": "Which revision uses describing words to make the sentence clearer?", "x": "The storm hit the town.", "c": ["The loud, windy storm hit the small town.", "The storm hit the town again.", "The storm hit the town today.", "A storm hit a town."], "a": 0, "w": "\"Loud,\" \"windy,\" and \"small\" help the reader picture the storm and the town."}, {"k": "w_revise", "p": "Which revision adds a clause that tells more?", "x": "The boy smiled.", "c": ["The boy smiled when he saw his grandma at the door.", "The boy smiled a big smile.", "The boy smiled at me.", "The happy boy smiled."], "a": 0, "w": "The clause \"when he saw his grandma at the door\" tells when and why the boy smiled."}, {"k": "w_revise", "p": "Which sentence adds the best detail after the second sentence?", "x": "Our trip to the farm was fun. We saw animals.", "c": ["We fed carrots to two hungry goats and brushed a pony.", "It was really fun.", "We went there in a car.", "Animals are on farms."], "a": 0, "w": "This sentence tells exactly which animals and what the writer did, which makes the draft stronger."}, {"k": "w_revise", "p": "Which detail would best help a reader picture the setting?", "x": "Sam walked into the old barn.", "c": ["Dusty sunlight came through cracks in the wooden walls.", "Sam was nine years old.", "Sam likes to do math.", "Sam has a younger sister."], "a": 0, "w": "This detail describes what the barn looks like, so the reader can picture the place."}, {"k": "w_revise", "p": "Which word best fills the blank to tell HOW the turtle crawled?", "x": "The turtle crawled ______ across the road.", "c": ["slowly", "yesterday", "there", "turtle"], "a": 0, "w": "\"Slowly\" tells how. \"Yesterday\" tells when, and \"there\" tells where."}, {"k": "w_revise", "p": "Which revision tells the most about the main idea?", "x": "Bats are helpful.", "c": ["Bats are helpful because they eat insects that harm crops.", "Bats are helpful, I think.", "Bats are very, very helpful.", "Bats are helpful animals."], "a": 0, "w": "Adding \"because\" and a reason explains HOW bats are helpful."}, {"k": "w_edit", "p": "Which is a complete sentence?", "c": ["The children laughed at the funny clown.", "Laughing at the funny clown.", "The funny clown at the party.", "Because the clown was funny."], "a": 0, "w": "A complete sentence has a subject and a verb and shares a complete thought."}, {"k": "w_edit", "p": "Which revision correctly fixes this sentence?", "x": "The rain stopped we went outside to play.", "c": ["The rain stopped, so we went outside to play.", "The rain stopped we, went outside to play.", "The rain stopped, we went outside to play.", "The rain. Stopped we went outside to play."], "a": 0, "w": "Two complete thoughts need a comma and a joining word like \"so\" between them."}, {"k": "w_edit", "p": "Which word correctly fills the blank?", "x": "The dogs ______ in the yard every morning.", "c": ["play", "plays", "playing", "has played"], "a": 0, "w": "\"Dogs\" means more than one, so the verb is \"play,\" not \"plays.\""}, {"k": "w_edit", "p": "Tap the verb that is in the wrong tense.", "t": "tap", "c": ["Yesterday,", "Mom", "bakes", "bread", "for", "our", "neighbors."], "a": 2, "w": "\"Yesterday\" means the past, so the verb should be \"baked.\""}, {"k": "w_edit", "p": "Which sentence uses commas correctly?", "c": ["Our class saw seals, otters, and dolphins at the aquarium.", "Our class saw seals otters, and dolphins at the aquarium.", "Our class saw, seals, otters and, dolphins at the aquarium.", "Our class saw seals otters and dolphins, at the aquarium."], "a": 0, "w": "Commas separate the items in a list: seals, otters, and dolphins."}, {"k": "w_edit", "p": "Which revision fixes the error in this sentence?", "x": "Their going to the museum tomorrow.", "c": ["They're going to the museum tomorrow.", "There going to the museum tomorrow.", "Their going to the museum tomorrow.", "Theyre going to the museum tomorrow."], "a": 0, "w": "\"They're\" is short for \"they are,\" which is what the sentence means."}, {"k": "w_edit", "p": "Which sentence has every word spelled correctly?", "c": ["We were surprised when the bus arrived early.", "We were suprised when the bus arrived early.", "We were surprised when the bus arived early.", "We were surprised wen the bus arrived early."], "a": 0, "w": "\"Surprised,\" \"arrived,\" and \"when\" are all spelled correctly only in this sentence."}, {"k": "w_formal", "p": "Which sentence uses formal English for a report?", "c": ["Cheetahs are the fastest land animals on Earth.", "Cheetahs are sooo fast, it's crazy!", "Cheetahs? Totally speedy, dude.", "Yo, cheetahs can zoom like nobody else."], "a": 0, "w": "Formal English uses complete sentences and no slang, which fits a report."}, {"k": "w_formal", "p": "Which revision changes this sentence into formal English?", "x": "The science fair was awesome and stuff.", "c": ["The science fair was exciting and full of creative projects.", "The science fair was super awesome and stuff.", "The science fair was, like, really cool.", "The science fair was epic, no joke."], "a": 0, "w": "The revision replaces slang like \"awesome and stuff\" with clear, specific words."}, {"k": "w_formal", "p": "When is informal language okay to use?", "c": ["texting a friend about weekend plans", "giving a presentation to the class", "writing a report about rocks", "writing a letter to the mayor"], "a": 0, "w": "Chatting with a friend is casual. Reports, presentations, and letters to leaders need formal English."}, {"k": "w_formal", "p": "Which is the most formal way to begin this presentation?", "x": "Hey guys, so, um, today I'm gonna talk about rocks.", "c": ["Good morning. Today I will share facts about rocks.", "Hey guys, so, um, today I'm gonna talk about rocks.", "Okay so rocks are cool, right?", "Sup everybody, rocks time!"], "a": 0, "w": "A formal greeting and complete sentence sound respectful and clear for an audience."}, {"k": "w_visual", "p": "Which visual would best help readers understand a report about the parts of a flower?", "c": ["a labeled diagram of a flower", "a photo of the school building", "a cartoon of a dog", "a chart of lunch choices"], "a": 0, "w": "A labeled diagram shows each part of the flower and its name."}, {"k": "w_visual", "p": "Which is the best heading for this section?", "x": "Owls hunt mice, voles, and insects. Some owls even catch fish. They swallow small prey whole.", "c": ["What Owls Eat", "Where Owls Build Nests", "The End", "Fun Facts About Cats"], "a": 0, "w": "The section is all about owl food, so the heading should tell that."}, {"k": "w_visual", "p": "Which multimedia would best help in a presentation about how the moon seems to change shape each month?", "c": ["a short animation showing the moon's phases", "a song about the sun", "a recording of thunder", "a photo of a sandy beach"], "a": 0, "w": "An animation lets the audience watch the moon's shape change, which matches the topic."}, {"k": "w_visual", "p": "Why do writers use headings in an informative text?", "c": ["to help readers find the information in each section", "to make the text longer", "to tell the reader a joke", "to hide the main idea"], "a": 0, "w": "Headings tell what each section is about so readers can find what they need."}, {"k": "w_visual", "p": "Which feature would best show when key events in Thomas Edison's life happened?", "c": ["a timeline", "a glossary", "a photo of a lamp", "a bold word"], "a": 0, "w": "A timeline shows events in order with their dates."}, {"k": "w_present", "p": "Which is a good speaking habit during a presentation?", "c": ["Speak clearly at a steady pace and look at the audience.", "Speak as fast as you can while looking at your notes.", "Whisper so the audience leans in close.", "Turn your back to the audience and face the screen."], "a": 0, "w": "Clear speech, a good pace, and eye contact help the audience understand and stay interested."}, {"k": "w_present", "p": "What should you think about first when planning a presentation?", "c": ["your purpose and who your audience will be", "what color shirt you will wear", "how long the classroom is", "what you will eat for lunch"], "a": 0, "w": "Knowing your purpose and audience helps you choose what to say and how to say it."}, {"k": "w_present", "p": "Which is something a strong mentor presentation does?", "c": ["It starts with a hook and shares facts in a clear order.", "It jumps from topic to topic with no plan.", "It has the speaker look only at the slides.", "It stops suddenly without an ending."], "a": 0, "w": "Strong presentations grab attention, stay organized, and have a clear ending."}, {"k": "w_present", "p": "What is the best advice for Leo?", "x": "Leo's slides have long paragraphs in tiny letters.", "c": ["Use short phrases in big letters, and say the details aloud.", "Add even more long paragraphs to each slide.", "Make the letters smaller so more words fit.", "Say every slide word for word with his back to the class."], "a": 0, "w": "Slides should be easy to see at a glance. The speaker explains the details out loud."}, {"k": "w_narrchar", "p": "Which opening best introduces a character and the situation?", "c": ["On the first day of fourth grade, shy Rosa stood by the door, holding her new backpack tight.", "It was a day, and some things happened.", "This is a story that I wrote.", "Once there was a person somewhere."], "a": 0, "w": "It tells who the character is, what she is like, and where the story starts."}, {"k": "w_narrchar", "p": "Which sentence for a new scene fits Grandpa Joe's character?", "x": "In the story, Grandpa Joe always hums while he fixes things, and he never gives up on a broken toy.", "c": ["Grandpa Joe hummed a tune as he tried a third way to fix the squeaky wagon.", "Grandpa Joe threw the wagon away without looking at it.", "Grandpa Joe sat quietly and refused to help.", "Grandpa Joe said fixing things was boring."], "a": 0, "w": "It shows his two traits from the story: he hums, and he never gives up on a fix."}, {"k": "w_narrchar", "p": "Which sentence SHOWS that Leo is kind?", "c": ["Leo shared half his sandwich with a classmate who forgot lunch.", "Leo is kind.", "Leo ran fast at recess.", "Leo has a red bike."], "a": 0, "w": "Showing a character's action lets readers figure out the trait. \"Leo is kind\" only tells."}, {"k": "w_narrchar", "p": "Which line of dialogue fits Captain Pip's voice?", "x": "Captain Pip is a bossy parrot who always talks in short commands.", "c": ["\"Stop! Hand over that cracker now!\"", "\"Excuse me, would you mind sharing a snack, please?\"", "\"I am not sure what I want. What do you think?\"", "\"Thank you so much. You are very kind.\""], "a": 0, "w": "Captain Pip is bossy and talks in short commands, and this line does both."}, {"k": "w_narrchar", "p": "What should the beginning of a narrative do?", "c": ["introduce the characters and the situation", "tell how the problem is solved", "list facts about the topic", "give the writer's opinion"], "a": 0, "w": "A narrative's beginning sets up who the story is about and what is going on."}, {"k": "w_dialogue", "p": "Which line of dialogue best shows that Grandma is proud of Eli?", "x": "Eli showed Grandma the ribbon he won at the science fair.", "c": ["\"I knew all that hard work would pay off!\" Grandma said, hugging him.", "\"Is it time for dinner yet?\" Grandma asked.", "\"Please close the door,\" Grandma said.", "\"I need to go to the store,\" Grandma said."], "a": 0, "w": "Grandma's words about his hard work and her hug show that she is proud of Eli."}, {"k": "w_dialogue", "p": "Which revision uses dialogue to SHOW how Ella feels?", "x": "Ella was scared of the big dog next door.", "c": ["\"Will you walk with me past that big dog?\" Ella whispered, grabbing her friend's arm.", "Ella was very scared of the big dog.", "Ella and her friend saw a dog next door.", "The dog next door was big and brown."], "a": 0, "w": "Ella's whisper and the way she grabs her friend's arm show she is scared without the writer just saying it."}, {"k": "w_dialogue", "p": "Which dialogue best shows that Maya is excited?", "c": ["\"We won the game!\" Maya shouted, jumping up and down.", "\"We won the game,\" Maya said, yawning.", "\"We won,\" Maya mumbled.", "\"Okay,\" Maya said, looking away."], "a": 0, "w": "Shouting and jumping show Maya's excitement. The other choices show a bored or quiet feeling."}, {"k": "w_dialogue", "p": "Which sentence best shows how Theo responded?", "x": "Thunder boomed outside.", "c": ["Theo pulled the blanket over his head and squeezed his eyes shut.", "Theo was in his room.", "Theo had a blue blanket.", "It was nighttime."], "a": 0, "w": "This description shows Theo's reaction, so the reader can tell he was scared."}, {"k": "w_dialogue", "p": "When writing dialogue, when should you start a new paragraph?", "c": ["each time a different character speaks", "after every three sentences", "only at the end of the story", "each time someone says \"and\""], "a": 0, "w": "A new paragraph for each speaker helps readers keep track of who is talking."}, {"k": "w_seq", "p": "Which transition best fills the blank?", "x": "Mia searched the whole house for her kitten. ______, she found it asleep in the laundry basket.", "c": ["Finally", "First", "Before that", "Once upon a time"], "a": 0, "w": "\"Finally\" shows that finding the kitten came at the end of a long search."}, {"k": "w_seq", "p": "Which transition shows that two things happened at the same time?", "x": "Dad cooked dinner in the kitchen. ______, the twins set the table.", "c": ["Meanwhile", "Last year", "The next week", "Long ago"], "a": 0, "w": "\"Meanwhile\" means at the same time. Dad cooked while the twins set the table."}, {"k": "w_seq", "p": "Which order makes the most sense?", "x": "A. Finally, Jay crossed the finish line.\nB. At the start, Jay tied his shoes tight.\nC. Halfway through the race, Jay got a cramp.", "c": ["B, C, A", "A, B, C", "C, A, B", "A, C, B"], "a": 0, "w": "The words \"At the start,\" \"Halfway,\" and \"Finally\" show the order: B, then C, then A."}, {"k": "w_seq", "p": "Which phrase shows time passing in a story?", "c": ["Later that afternoon", "Under the bridge", "Very quietly", "Next to the barn"], "a": 0, "w": "\"Later that afternoon\" tells when. The others tell where or how."}, {"k": "w_seq", "p": "Which transition best fills the blank?", "x": "Early that morning, Kim packed her bag. ______ she rode the bus to camp. That night, she slept in a cabin.", "c": ["After breakfast,", "That night,", "Last summer,", "Before she woke up,"], "a": 0, "w": "The events go from early morning to night, so \"After breakfast\" fits in the middle."}, {"k": "w_sensory", "p": "Which sentence uses a detail about sound?", "c": ["The dry leaves crunched under my boots.", "The leaves were bright orange and red.", "The leaves felt smooth in my hand.", "The air smelled like smoke."], "a": 0, "w": "\"Crunched\" is a sound word, so this detail tells what the writer heard."}, {"k": "w_sensory", "p": "Which revision uses sensory details to show the experience?", "x": "The pie was good.", "c": ["The warm apple pie smelled of cinnamon and melted on my tongue.", "The pie was good.", "The pie was really, really good.", "I liked the pie a lot."], "a": 0, "w": "It tells how the pie felt, smelled, and tasted, so readers can almost taste it too."}, {"k": "w_sensory", "p": "Which sense does this detail appeal to?", "x": "The hot sand burned the bottoms of my bare feet.", "c": ["touch", "sight", "sound", "taste"], "a": 0, "w": "Feeling the hot sand on your feet is a touch detail."}, {"k": "w_sensory", "p": "Which sentence best shows what it was like at the fair?", "c": ["The smell of sweet popcorn drifted past as music jingled from the rides.", "The fair was fun.", "We went to the fair on Saturday.", "I liked the fair a lot."], "a": 0, "w": "Smell and sound details help readers feel like they are at the fair."}, {"k": "w_narrend", "p": "Which ending best gives this story closure?", "x": "Owen practiced his piano piece every day for the recital. On the big night, his hands shook, but he played every note.", "c": ["As the crowd clapped, Owen grinned and knew all his practice had paid off.", "Then a spaceship landed on the stage.", "Owen has a sister named Kate.", "Owen did not know what would happen next."], "a": 0, "w": "It wraps up the recital and shows how Owen feels, so the story feels finished."}, {"k": "w_narrend", "p": "What does a good narrative ending do?", "c": ["wraps up the problem and shows how the character feels", "starts a brand new problem", "lists facts about the topic", "stops in the middle of an event"], "a": 0, "w": "A good ending ties up the story so the reader feels it is complete."}, {"k": "w_narrend", "p": "Which ending follows from the events of this story?", "x": "Lena's kite got stuck high in a tall tree. She tried and tried, but she could not reach it.", "c": ["With her neighbor's ladder, Lena got her kite back and flew it until sunset.", "Lena found a coin on the sidewalk.", "Lena's favorite food is tomato soup.", "Suddenly, Lena could fly like a bird."], "a": 0, "w": "This ending solves the story's problem, the stuck kite, in a way that makes sense."}, {"k": "w_narrend", "p": "Which ending shows what Zoe learned?", "x": "Zoe tried to carry all the boxes by herself and dropped them. Her brother helped her pick them up.", "c": ["Zoe smiled. Next time, she would ask for help sooner.", "Zoe went to the store to buy more boxes.", "Zoe's brother is older than she is.", "The boxes were brown and square."], "a": 0, "w": "This ending shows Zoe learned a lesson from what happened, which closes the story."}, {"k": "w_histfic", "p": "Which is a feature of historical fiction?", "c": ["made up characters in a real time and place from the past", "robots and spaceships in the future", "only true facts about one real person's life", "talking animals in a magical land"], "a": 0, "w": "Historical fiction mixes invented characters and events with a real time and place in history."}, {"k": "w_histfic", "p": "Which story idea is historical fiction?", "c": ["A made up girl travels west in a covered wagon in the 1840s.", "A boy builds a robot in the year 3000.", "A dragon guards a castle made of candy.", "A news article reports today's weather."], "a": 0, "w": "Families did travel west in covered wagons in the 1840s. A made up girl in that real time makes it historical fiction."}, {"k": "w_histfic", "p": "Which detail would be accurate in a story set in 1850?", "c": ["The family lit candles after dark.", "She checked messages on her phone.", "They watched a movie on TV.", "He rode an electric scooter to town."], "a": 0, "w": "People in 1850 used candles for light. Phones, TVs, and electric scooters did not exist yet."}, {"k": "w_histfic", "p": "Why do writers of historical fiction do research?", "c": ["to make details about the time and place accurate", "to find real people to copy", "to make the story take place in the future", "so they do not need any characters"], "a": 0, "w": "Research helps writers get the clothes, tools, and events of the past right."}, {"k": "w_cinquain", "p": "How many lines does a cinquain poem have?", "c": ["5", "3", "4", "14"], "a": 0, "w": "A cinquain has five lines. The word cinquain comes from a French word for five."}, {"k": "w_cinquain", "p": "Which line best fills the blank in this cinquain?", "x": "Pattern: 1 word, 2 describing words, 3 action words, a 4 word phrase, 1 word\n\nRain\nCool, gentle\n______\nTapping on my window\nShowers", "c": ["Falling, splashing, dripping", "Wet", "Gray clouds", "It falls down from the sky"], "a": 0, "w": "Line 3 needs three action words, and \"falling, splashing, dripping\" has exactly three."}, {"k": "w_cinquain", "p": "This cinquain follows a 2, 4, 6, 8, 2 syllable pattern. Which line best finishes it?", "x": "Snowflakes\nSoft and drifting\nDancing down from the sky\nCovering the ground like a quilt\n______", "c": ["Winter", "Cold", "Snowy morning", "Frozen and sparkly"], "a": 0, "w": "The last line needs 2 syllables. \"Win ter\" has two."}, {"k": "w_cinquain", "p": "Which line fits Line 2 of this cinquain?", "x": "Pattern: Line 1 is a one word title. Line 2 is two describing words.\n\nPuppy\n______", "c": ["Fluffy, playful", "Runs", "Barking, jumping, wagging", "My puppy loves to play outside"], "a": 0, "w": "Line 2 needs two describing words. \"Fluffy\" and \"playful\" both describe the puppy."}, {"k": "w_kinds", "p": "Which kind of writing tells a story with characters and events?", "c": ["narrative", "informative", "opinion", "list"], "a": 0, "w": "A narrative tells a story, real or made up, with characters and events."}, {"k": "w_kinds", "p": "What kind of writing is this?", "x": "Sharks have rows of teeth. When one tooth falls out, a new tooth moves forward to take its place.", "c": ["informative", "narrative", "opinion", "poem"], "a": 0, "w": "It teaches true facts about sharks, so it is informative writing."}, {"k": "w_kinds", "p": "What is the main purpose of opinion writing?", "c": ["to convince readers to agree with the writer", "to tell a made up adventure", "to explain how to do something step by step", "to describe a character's feelings"], "a": 0, "w": "Opinion writing states what the writer believes and gives reasons to persuade the reader."}, {"k": "w_kinds", "p": "What kind of writing is this?", "x": "Everyone should visit a national park. The views are amazing, and hiking is great exercise.", "c": ["opinion", "informative", "narrative", "poem"], "a": 0, "w": "\"Everyone should\" states a belief, and the writer gives reasons. That makes it opinion writing."}, {"k": "c_askq", "p": "Which question can be answered with details from the passage?", "x": "Jada's kite string snapped during the windy picnic. The red kite floated over the pond and caught in a tall oak tree. Jada's brother grabbed a long rake from the shed. Standing on his toes, he gently tugged the kite free.", "c": ["How did Jada's kite get out of the tree?", "What did Jada eat at the picnic?", "How old is Jada's brother?", "Where did Jada buy the kite?"], "a": 0, "w": "The passage tells that her brother used a long rake to tug the kite free. The other questions are never answered."}, {"k": "c_askq", "p": "A reader asks, \"How does an otter open a clam?\" Which detail answers the question?", "x": "Sea otters often float on their backs. When an otter finds a clam, it may place a rock on its chest. Then it bangs the clam against the rock until the shell cracks open. Otters sometimes tuck a favorite rock under a loose flap of skin near the arm to keep it for later.", "c": ["It bangs the clam against a rock on its chest.", "It floats on its back in the water.", "It tucks a rock under a flap of skin.", "It finds clams near the shore."], "a": 0, "w": "The text says the otter bangs the clam against the rock until the shell cracks. That detail answers how."}, {"k": "c_askq", "p": "Which question would a good reader most likely ask while reading this part?", "x": "Leo opened the old wooden box in Grandma's attic. Inside, he found a brass key and a folded map with an X drawn near a willow tree. Leo looked out the window. A willow tree stood at the edge of the yard.", "c": ["Will the key open something near the willow tree?", "What color is Grandma's front door?", "How many windows does the attic have?", "What did Leo eat for breakfast?"], "a": 0, "w": "The map's X and the willow in the yard make a reader wonder what is there. Good questions connect to important details."}, {"k": "c_askq", "p": "Which question is answered in the passage?", "x": "Honeybees cannot see the color red. To a bee, red looks dark, almost like black. Bees can see ultraviolet light, which people cannot see. Many flowers have ultraviolet patterns that point bees toward the nectar in the center.", "c": ["What helps bees find nectar in a flower?", "How long does a honeybee live?", "Why do bees make honey?", "How many bees live in one hive?"], "a": 0, "w": "The passage says ultraviolet patterns on flowers point bees to the nectar. The other questions are not answered."}, {"k": "c_askq", "p": "After reading, a student asks, \"Why did the teacher praise Mina?\" What is the best answer?", "x": "Mina practiced her violin piece every evening for a month. At the recital, her bow slipped and she missed a note. Mina paused, took a breath, and kept playing until the very end. Afterward, her teacher said, \"The way you kept going was the best part.\"", "c": ["Mina kept playing after she made a mistake.", "Mina played every note perfectly.", "Mina practiced for only one week.", "Mina stopped playing and left the stage."], "a": 0, "w": "The teacher says the best part was the way Mina kept going after her bow slipped."}, {"k": "c_askq", "p": "Which question could a reader answer using this passage?", "x": "The Erie Canal opened in New York in 1825. It connected the Hudson River to Lake Erie. Before the canal, moving goods across the state by wagon was slow and costly. Canal boats, pulled by mules walking on a path beside the water, carried goods faster and more cheaply.", "c": ["How were canal boats pulled along?", "Who dug the very first shovel of dirt?", "How deep was the canal water?", "What did the boat workers eat?"], "a": 0, "w": "The passage says mules walking on a path beside the water pulled the boats. The other questions are not answered."}, {"k": "c_askq", "p": "A reader wonders, \"Why was Biscuit barking?\" Which detail answers the question?", "x": "Owen's dog, Biscuit, would not stop barking at the back door. Owen sighed and opened it to look. A tiny kitten was shivering on the step in the rain. Owen wrapped it in a towel, and Biscuit wagged his tail.", "c": ["A kitten was shivering on the back step.", "Owen sighed and went to the door.", "Owen wrapped something in a towel.", "Biscuit wagged his tail at the end."], "a": 0, "w": "When Owen opened the door, he found a kitten on the step. That is what Biscuit was barking about."}, {"k": "c_askq", "p": "A reader asks, \"Why does a hurricane grow weaker over land?\" Which answer uses the text?", "x": "Hurricanes form over warm ocean water. Warm, wet air rises and cools, forming clouds. More air rushes in to take its place, and the storm begins to spin. When a hurricane moves over land or cold water, it loses its supply of warm, wet air and grows weaker.", "c": ["It loses its supply of warm, wet air.", "The clouds rise too high and freeze.", "The land pushes the wind back out.", "It spins faster and breaks apart."], "a": 0, "w": "The last sentence explains it: over land, the storm loses its supply of warm, wet air."}, {"k": "c_askq", "p": "Which question would be best to ask before reading this article?", "x": "Title: How Pumpkins Grow\nHeadings:\nFrom Seed to Sprout\nVines and Flowers\nHarvest Time", "c": ["What happens between planting a seed and picking a pumpkin?", "Why do people carve faces in pumpkins?", "How do you bake a pumpkin pie?", "Which pumpkin won the county fair?"], "a": 0, "w": "The headings show the article follows a pumpkin from seed to harvest, so this question fits what the article will answer."}, {"k": "c_askq", "p": "Which question is answered by details in the text?", "x": "Carmen and her dad built a birdhouse. They cut a hole the size of a quarter so only small birds could fit. They hung it on a post far from the bird feeder. Two weeks later, a pair of wrens carried twigs inside.", "c": ["Why did they make the hole so small?", "What color did they paint the birdhouse?", "Where did they buy the wood?", "How many eggs did the wrens lay?"], "a": 0, "w": "The text says they made the hole small so only small birds could fit inside."}, {"k": "c_main", "p": "What is the main idea?", "x": "Camels are built for life in the desert. Their humps store fat, which their bodies can use for energy when food is hard to find. Long eyelashes protect their eyes from blowing sand. Wide, padded feet keep them from sinking into soft dunes.", "c": ["Camels have body parts that help them live in the desert.", "Camel humps are full of fat.", "Deserts have a lot of blowing sand.", "Camels have very long eyelashes."], "a": 0, "w": "Every detail tells how a camel's body helps it in the desert. The other choices are single details."}, {"k": "c_main", "p": "The main idea is not stated. Which sentence tells it best?", "x": "In an ant colony, some ants carry food back to the nest. Others care for the eggs and young ants. Soldier ants guard the entrance from enemies. Still others dig new tunnels so the colony has room to grow.", "c": ["Ants in a colony have different jobs.", "Ants dig tunnels in the dirt.", "Some ants guard the nest.", "Ant eggs need care."], "a": 0, "w": "Each sentence describes a different job. Put together, they show that ants in a colony have different jobs."}, {"k": "c_main", "p": "Which detail best supports the main idea that libraries offer much more than books?", "x": "Libraries offer much more than books. Many lend out movies and music. Some have computers that anyone can use for free. Others hold story times, chess clubs and homework help after school.", "c": ["Many libraries hold chess clubs after school.", "Libraries keep books on tall shelves.", "Some people like to read at night.", "A library card has your name on it."], "a": 0, "w": "Chess clubs are something besides books, and the passage names them. That supports the main idea."}, {"k": "c_main", "p": "What is the central idea of the passage?", "x": "Beavers change the land around them. When they build a dam across a stream, water backs up and forms a pond. The pond becomes a home for fish, frogs and ducks. Trees near the water may die from flooding, opening space for new plants.", "c": ["Beavers change the land around them.", "Ducks like to live in ponds.", "Beavers build dams with sticks.", "Trees can die when they flood."], "a": 0, "w": "The pond, the new homes and the flooded trees are all ways beavers change the land."}, {"k": "c_main", "p": "How does the detail about recycled paper support the main idea?", "x": "Recycling helps save resources. Making a can from old cans uses much less energy than making one from new metal. Recycled paper means fewer trees need to be cut. Recycling also keeps trash out of landfills.", "c": ["It shows that recycling saves trees.", "It shows that paper is hard to make.", "It shows that landfills are full.", "It shows that cans are made of metal."], "a": 0, "w": "Trees are a resource. Fewer trees cut down is one way recycling saves resources."}, {"k": "c_main", "p": "Which sentence states the main idea?", "x": "Before refrigerators, people found clever ways to keep food cold. In winter, workers cut blocks of ice from frozen lakes. They packed the ice in sawdust and stored it in icehouses. In summer, families bought ice to put in wooden iceboxes in their kitchens.", "c": ["Before refrigerators, people found clever ways to keep food cold.", "In winter, workers cut blocks of ice from frozen lakes.", "They packed the ice in sawdust.", "Families bought ice in summer."], "a": 0, "w": "The first sentence tells the big idea. The others are details about the clever ways."}, {"k": "c_main", "p": "What is the main idea of this paragraph?", "x": "A snowshoe hare's fur is brown in summer, matching the dirt and dead leaves. In fall, it grows a white coat that blends with the snow. Its big back feet spread out like snowshoes, so it can run across deep snow without sinking.", "c": ["The snowshoe hare's body helps it survive all year.", "Snowshoe hares have big back feet.", "Snow is white and dirt is brown.", "Hares change color every day."], "a": 0, "w": "The fur colors and the big feet all help the hare survive in different seasons."}, {"k": "c_main", "p": "Which detail would best fit in this paragraph?", "x": "Volunteers help keep our town park beautiful. Every spring, they pick up trash along the trails. In summer, they water the flower beds. In fall, they rake leaves and plant tulip bulbs for the next year.", "c": ["In winter, they shovel snow from the paths.", "The park opened many years ago.", "Tulips come in many colors.", "Some people walk their dogs there."], "a": 0, "w": "Shoveling snow is another way volunteers care for the park, so it supports the main idea."}, {"k": "c_main", "p": "What is the main idea?", "x": "The Pony Express carried mail from Missouri to California in 1860 and 1861. Riders traded tired horses for fresh ones at stations about every 10 to 15 miles. A letter could cross the route in about ten days, much faster than by stagecoach. It ended when the telegraph line was finished.", "c": ["The Pony Express was a fast way to send mail for a short time.", "Riders changed horses at stations.", "Horses get tired after many miles.", "Stagecoaches carried mail slowly."], "a": 0, "w": "The passage tells how fast the Pony Express was and that it lasted only about two years."}, {"k": "c_main", "p": "Which two details best support the idea that octopuses are expert hiders?", "x": "Octopuses are expert hiders. Special cells in their skin let them change color in less than a second. Some can also change the bumpy texture of their skin to look like rocks or coral. Because they have no bones, they can squeeze through tiny cracks to escape.", "c": ["They change color and change skin texture.", "They have eight arms and live in the sea.", "They eat crabs and swim fast.", "They are smart and have big eyes."], "a": 0, "w": "Changing color and skin texture help an octopus blend in. The other choices are not in the passage."}, {"k": "c_summ", "p": "Which is the best summary of the story?", "x": "Gabe wanted to join the soccer team, but he was the slowest runner in class. Every morning before school, he jogged around the block. At first he got tired fast. By tryouts a month later, he could run the whole field. Gabe made the team, and his coach praised his hard work.", "c": ["Gabe practiced running every day and made the soccer team.", "Gabe jogged around the block before school.", "Gabe is a great soccer player who loves sports.", "Gabe's coach liked him the most."], "a": 0, "w": "A summary tells the problem, the key events and the ending. The other choices are small details or opinions."}, {"k": "c_summ", "p": "Which summary best tells the central idea and key details?", "x": "Pandas spend most of their day eating. Bamboo is low in nutrients, so a panda may eat for 10 to 16 hours a day. Pandas have a special wrist bone that works like a thumb to grip bamboo stalks. Wild pandas live in mountain forests in China.", "c": ["Pandas eat bamboo for many hours a day and have a wrist bone that helps them grip it.", "Pandas are the cutest animals in China.", "Wild pandas live in mountain forests.", "Bamboo is low in nutrients."], "a": 0, "w": "This summary gives the central idea and the key details. One choice is an opinion, and the others are single details."}, {"k": "c_summ", "p": "Which summary leaves out opinions and small details?", "x": "On December 17, 1903, Orville and Wilbur Wright flew the first powered airplane near Kitty Hawk, North Carolina. The first flight lasted only 12 seconds and went about 120 feet. The brothers made three more flights that day. The longest lasted 59 seconds.", "c": ["In 1903, the Wright brothers made the first powered airplane flights in North Carolina.", "The Wright brothers were the smartest inventors who ever lived.", "The first flight went about 120 feet.", "The Wright brothers' airplane was amazing and exciting."], "a": 0, "w": "This choice tells the most important facts. Smartest and amazing are opinions, and 120 feet is a small detail."}, {"k": "c_summ", "p": "Which summary includes the plot and the theme?", "x": "Lily borrowed her sister's favorite sweater without asking and spilled paint on it. She hid the sweater under her bed. That night, she could not sleep. In the morning, Lily told her sister the truth and offered to use her allowance to clean it. Her sister was upset but hugged her for being honest.", "c": ["Lily ruins her sister's sweater, hides it, then tells the truth and learns honesty is best.", "Lily spills paint on a sweater.", "Lily's sister has a favorite sweater.", "Lily cannot sleep because she is worried."], "a": 0, "w": "This summary tells the beginning, middle and end, plus the lesson about honesty."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Earthworms are helpful in gardens. As they tunnel, they loosen the soil so air and water can reach plant roots. Worms also eat dead leaves. Their waste, called castings, adds nutrients that help plants grow.", "c": ["Earthworms help gardens by loosening soil and adding nutrients.", "Worms eat dead leaves.", "Earthworms are slimy and gross.", "Gardens need air and water."], "a": 0, "w": "It tells the central idea and the key ways worms help. Slimy and gross is an opinion."}, {"k": "c_summ", "p": "Which detail should be left out of a summary of this story?", "x": "On the class trip to the aquarium, Mateo got separated from his group near the shark tank. He remembered his teacher's rule: stay put and ask a worker for help. A worker in a blue shirt used her radio, and Mateo's class came back for him. He stayed close to his buddy for the rest of the day.", "c": ["The worker wore a blue shirt.", "Mateo got separated from his group.", "A worker helped him find his class.", "Mateo stayed close to his buddy after that."], "a": 0, "w": "The color of the worker's shirt does not change what happens. It is a small detail."}, {"k": "c_summ", "p": "Which sentence best summarizes the passage?", "x": "Long ago, sailors used the stars to find their way at sea. The North Star stays almost still in the night sky, so it showed which way was north. Later, sailors used compasses, whose needles point north. Today, many ships use GPS, which gets signals from satellites.", "c": ["Over time, sailors have used stars, compasses and satellites to find their way.", "The North Star stays almost still.", "Compass needles point north.", "Sailing at night is dangerous."], "a": 0, "w": "This sentence covers the whole passage from long ago to today. The others tell one detail or something not in the text."}, {"k": "c_summ", "p": "Which summary tells the plot and the lesson?", "x": "Pia the goat bragged that she could climb any hill. She ignored her mother's warning about loose rocks and scrambled up the steepest slope. Halfway up, the rocks slid, and Pia slid with them. Her mother helped her down. The next day, Pia listened and chose a safer path.", "c": ["Pia ignores a warning, slides down a hill, and learns to listen to good advice.", "Pia is a goat who lives near a hill.", "Pia's mother helps her down the hill.", "Pia climbs hills because she is brave and strong."], "a": 0, "w": "This summary tells what happens and what Pia learns. The others leave out the lesson."}, {"k": "c_summ", "p": "Which is the best summary?", "x": "Monarch butterflies travel thousands of miles each fall. Monarchs from eastern North America fly south to the mountains of central Mexico. There, millions of them cluster on fir trees to wait out the winter. In spring, they head north again, laying eggs on milkweed plants along the way.", "c": ["Eastern monarchs fly to Mexico for the winter and return north in spring.", "Monarchs cluster on fir trees.", "Monarch butterflies are the prettiest insects.", "Milkweed grows in many places."], "a": 0, "w": "It tells the central idea of the long trip there and back. The other choices are details or opinions."}, {"k": "c_summ", "p": "Which summary best fits the story?", "x": "Dev's grandmother was moving in, and Dev had to share his room. He grumbled all week. Then Grandma began teaching him to cook her famous dumplings each evening. By the end of the month, Dev had learned five recipes. He told his friends that sharing his room was the best thing that happened all year.", "c": ["Dev is upset about sharing his room until cooking with Grandma changes his mind.", "Dev learns to make dumplings.", "Dev's grandmother moves into his house.", "Dev tells his friends about his room."], "a": 0, "w": "This summary shows how Dev feels at first and how he changes. The others tell only one part."}, {"k": "c_infer", "p": "What can you infer about Marisol?", "x": "Marisol peeked out the window for the tenth time. She smoothed her dress, checked the clock, and ran to the door at every car sound. On the table sat a card that said, \"Welcome Home, Papa!\"", "c": ["She is excited for her father to come home.", "She is bored and wants to go outside.", "She is angry at her father.", "She is getting ready for school."], "a": 0, "w": "She keeps watching for cars, and the card says Welcome Home, Papa. Those clues show she is excited."}, {"k": "c_infer", "p": "What can you infer is happening?", "x": "When Mr. Hale walked into the classroom, he found every desk pushed against the wall. Streamers hung from the ceiling, and a big cake sat on his desk. Twenty students jumped up and shouted. Mr. Hale laughed and wiped his eyes.", "c": ["The class is giving Mr. Hale a surprise party.", "The class is cleaning the room.", "Mr. Hale is upset with the students.", "It is the first day of school."], "a": 0, "w": "Streamers, a cake and students jumping up to shout are clues that this is a surprise party."}, {"k": "c_infer", "p": "What can you infer about why polar bears have these features?", "x": "Polar bears have black skin under their thick, light colored fur. Black skin soaks up heat from the sun. A layer of fat under the skin can be about four inches thick.", "c": ["They help polar bears stay warm in cold places.", "They help polar bears swim faster.", "They help polar bears hide from people.", "They help polar bears find food."], "a": 0, "w": "Thick fur, black skin that soaks up heat and a layer of fat all help. Polar bears live where it is very cold."}, {"k": "c_infer", "p": "Which word best describes Tomás, based on his actions?", "x": "Tomás stared at his science project. The volcano had collapsed into a soggy lump overnight. The fair started in two hours. Tomás grabbed a fresh bag of clay, rolled up his sleeves, and said, \"Let's do this.\"", "c": ["determined", "careless", "lazy", "shy"], "a": 0, "w": "Instead of giving up, Tomás starts over right away. That shows he is determined."}, {"k": "c_infer", "p": "What can you infer about where Ava has been?", "x": "Ava's cheeks were red, and her boots left wet prints on the floor. She pulled off her mittens and held her hands near the fireplace. \"I built the biggest snowman on the street,\" she said.", "c": ["She has been playing outside in the snow.", "She has been swimming at the pool.", "She has been sleeping in her room.", "She has been baking in the kitchen."], "a": 0, "w": "Red cheeks, wet boots, mittens and a snowman are clues that she was outside in the snow."}, {"k": "c_infer", "p": "What can you infer about the store owners?", "x": "In 1849, thousands of people rushed to California after gold was found there. Some miners got rich. Many more did not. Store owners in mining towns sold shovels, pans and boots, often for very high prices.", "c": ["Many of them made money without finding gold.", "They all lost money in the gold rush.", "They did not want miners in their towns.", "They found more gold than the miners."], "a": 0, "w": "Miners needed tools, and store owners sold them for high prices. So the owners could earn money without digging."}, {"k": "c_infer", "p": "What does Jin's action show about him?", "x": "Jin's little brother cried when his ice cream fell on the sidewalk. Jin looked at his own cone, then at his brother. He knelt down and held his cone out. \"Here,\" he said. \"You can have mine.\"", "c": ["He is generous and cares about his brother.", "He does not like ice cream.", "He wants to get his brother in trouble.", "He is bossy with his brother."], "a": 0, "w": "Jin gives away his own ice cream to cheer up his brother. That is a generous, caring act."}, {"k": "c_infer", "p": "What can you infer Grandpa is looking for?", "x": "Grandpa squinted at the newspaper and held it at arm's length. He patted his shirt pockets, then checked under the couch cushions. \"I can't read a word of this,\" he grumbled.", "c": ["his glasses", "his wallet", "the remote", "his shoes"], "a": 0, "w": "He squints, cannot read and is searching his pockets. Those clues point to his missing glasses."}, {"k": "c_infer", "p": "A saguaro has five arms. What can you infer about it?", "x": "The giant saguaro cactus grows very slowly. A saguaro may be only about one to two inches tall after ten years. Many do not grow their first arm until they are 50 years old or older.", "c": ["It is very old.", "It was planted last year.", "It needs more water than others.", "It is a very young cactus."], "a": 0, "w": "If the first arm can take 50 years or more, a saguaro with five arms must be very old."}, {"k": "c_infer", "p": "Why did Nora most likely say this to Kim?", "x": "Nora's friend Kim finished the race in last place. Kim walked off the track with her head down. Nora ran over, put an arm around her, and said, \"You beat your own best time by a whole minute!\" Kim looked up and smiled.", "c": ["She wanted Kim to feel proud instead of sad.", "She wanted Kim to quit running.", "She was teasing Kim for coming in last.", "She was bragging about her own time."], "a": 0, "w": "Kim looked sad, so Nora pointed out something good. Kim's smile shows it worked."}, {"k": "c_important", "p": "Which detail is interesting but NOT important to the main idea?", "x": "Bats are the only mammals that can truly fly. Their wings are made of thin skin stretched between long finger bones. Many bats hunt insects at night using echolocation. My cousin once saw a bat fly into his garage.", "c": ["My cousin once saw a bat fly into his garage.", "Bats are the only mammals that can truly fly.", "Their wings are thin skin over finger bones.", "Many bats hunt insects using echolocation."], "a": 0, "w": "The cousin's story is fun, but it does not teach anything important about bats."}, {"k": "c_important", "p": "Which detail is least important to the main idea?", "x": "Tornadoes are dangerous storms. Their winds can blow faster than 200 miles per hour. They can destroy houses in seconds. The word tornado may come from a Spanish word. Objects flying through the air in a tornado can hurt people.", "c": ["The word tornado may come from a Spanish word.", "Tornado winds can blow faster than 200 miles per hour.", "Tornadoes can destroy houses in seconds.", "Flying objects in a tornado can hurt people."], "a": 0, "w": "Where the word comes from is interesting, but it does not show why tornadoes are dangerous."}, {"k": "c_important", "p": "Which detail is most important for understanding how plants make food?", "x": "Plants need sunlight to make food. Their leaves take in sunlight, water and a gas called carbon dioxide. With these, plants make sugar for energy and give off oxygen. Some plants have pretty purple flowers.", "c": ["Leaves take in sunlight, water and carbon dioxide.", "Some plants have pretty purple flowers.", "Plants come in many sizes.", "People like to grow plants."], "a": 0, "w": "Sunlight, water and carbon dioxide are what plants use to make food. Flower color does not matter for this."}, {"k": "c_important", "p": "A student is writing about Lincoln's work as president. Which detail should she leave out?", "x": "Abraham Lincoln was the 16th president of the United States. He led the country during the Civil War. In 1863, he signed the Emancipation Proclamation, which declared enslaved people in the Confederate states to be free. Lincoln was six feet four inches tall.", "c": ["Lincoln was six feet four inches tall.", "He led the country during the Civil War.", "He signed the Emancipation Proclamation.", "He was the 16th president."], "a": 0, "w": "His height is interesting, but it is not part of his work as president."}, {"k": "c_important", "p": "Which note is NOT important to the main idea?", "x": "Main idea: Recess helps students learn.\nNotes:\n• Moving around helps kids focus in class.\n• Playing games teaches teamwork.\n• Our school has a red slide.\n• Fresh air helps students feel calm.", "c": ["Our school has a red slide.", "Moving around helps kids focus in class.", "Playing games teaches teamwork.", "Fresh air helps students feel calm."], "a": 0, "w": "The color of a slide does not explain how recess helps students learn."}, {"k": "c_important", "p": "Which detail does NOT help explain why hummingbirds are amazing fliers?", "x": "Hummingbirds are amazing fliers. They can hover in one place and even fly backward. Their wings beat dozens of times every second. A hummingbird's nest is about the size of a walnut shell.", "c": ["Their nest is about the size of a walnut shell.", "They can hover in one place.", "They can fly backward.", "Their wings beat dozens of times a second."], "a": 0, "w": "Nest size is a neat fact, but it has nothing to do with flying."}, {"k": "c_important", "p": "A student is summarizing how the statue came to America. Which detail is least important?", "x": "The Statue of Liberty was a gift from France to the United States. It was shipped across the ocean in 350 pieces, packed in more than 200 crates. Workers put it together on an island in New York Harbor, and it was finished in 1886. Visitors can buy small models of it in the gift shop.", "c": ["Visitors can buy small models in the gift shop.", "It was a gift from France.", "It was shipped in 350 pieces.", "Workers put it together in New York Harbor."], "a": 0, "w": "Gift shop models do not tell how the statue got to America. The other details do."}, {"k": "c_important", "p": "Which detail could be removed without changing the main idea?", "x": "Main idea: Sleep helps your body and brain.\n\nDuring sleep, your body repairs muscles. Your brain sorts and stores what you learned that day. Kids who sleep enough often have an easier time paying attention. My dog sleeps at the foot of my bed.", "c": ["My dog sleeps at the foot of my bed.", "Your body repairs muscles during sleep.", "Your brain stores what you learned.", "Kids who sleep enough pay attention better."], "a": 0, "w": "Where the dog sleeps does not show how sleep helps your body or brain."}, {"k": "c_pov", "p": "What point of view is this story told in?", "x": "I pressed my nose against the glass of the bakery window. Rows of cinnamon rolls sat cooling on the shelf. My stomach growled so loudly that the baker looked up and laughed.", "c": ["first person, because the narrator uses I and my", "third person, because the narrator uses he and she", "first person, because the baker is talking", "third person, because the narrator is outside the story"], "a": 0, "w": "The narrator says I and my, so the narrator is a character in the story. That is first person."}, {"k": "c_pov", "p": "Which clue shows the story is told in third person?", "x": "Kenji tiptoed into the kitchen. He hoped no one would hear him open the cookie jar. Upstairs, his mother smiled, because she had heard every step.", "c": ["The narrator uses he and his to tell about Kenji.", "Kenji talks about himself using I.", "The story takes place in a kitchen.", "The mother is smiling upstairs."], "a": 0, "w": "A third person narrator is outside the story and uses words like he, his and she."}, {"k": "c_pov", "p": "Tap the word that shows the story is told in first person.", "x": "The rain soaked my new sneakers.", "c": ["The", "rain", "soaked", "my", "new", "sneakers."], "a": 3, "w": "My is a first person word. It shows the narrator is telling about himself or herself.", "t": "tap"}, {"k": "c_pov", "p": "How are the two versions different?", "x": [{"h": "Version 1", "t": "I wanted to quit the swim team. My arms ached, and I was always last. But I kept going because I didn't want to let my coach down."}, {"h": "Version 2", "t": "Ruby wanted to quit the swim team. Her arms ached, and she was always last. But she kept going because she didn't want to let her coach down."}], "c": ["Version 1 is first person, and Version 2 is third person.", "Version 1 is third person, and Version 2 is first person.", "Version 1 is about swimming, and Version 2 is about running.", "Both versions are told in first person."], "a": 0, "w": "Version 1 uses I and my. Version 2 uses Ruby, her and she, so it is third person."}, {"k": "c_pov", "p": "How is Ella's perspective different from Finn's?", "x": "Ella thought broccoli was the worst food in the world. She pushed it around her plate every night. Her little brother, Finn, thought broccoli looked like tiny trees, and he gobbled every bite.", "c": ["Ella dislikes broccoli, but Finn enjoys it.", "Ella enjoys broccoli, but Finn dislikes it.", "Both of them think broccoli tastes bad.", "Both of them think it looks like trees."], "a": 0, "w": "Ella pushes her broccoli around, but Finn gobbles every bite. The two characters see broccoli differently."}, {"k": "c_pov", "p": "How is the narrator's point of view about camping different from Theo's?", "x": "My best friend, Theo, says that camping is boring. I think he is wrong. Last summer, I caught my first fish and saw a shooting star. Theo just has not tried it yet.", "c": ["The narrator loves camping, but Theo thinks it is boring.", "The narrator thinks camping is boring, but Theo loves it.", "Both of them think camping is boring.", "Neither of them has ever gone camping."], "a": 0, "w": "Theo says camping is boring. The narrator disagrees and shares fun camping memories."}, {"k": "c_pov", "p": "What does the third person narrator let readers know that Lucia does not know?", "x": "Lucia did not know that her friends were planning a surprise for her. While she walked home slowly, they hurried to hang balloons in her backyard. Her friend Omar worried the balloons would pop before she arrived.", "c": ["Her friends are planning a surprise for her.", "She is walking home.", "Her house has a backyard.", "Omar is one of her friends."], "a": 0, "w": "The narrator tells us about the surprise, but the first sentence says Lucia did not know about it."}, {"k": "c_pov", "p": "Why can't readers know what the judge thinks?", "x": "I held my breath as the judge looked at my painting. Did she like the bright colors? Did she notice the tiny bird I hid in the corner? I couldn't tell what she was thinking.", "c": ["The story is told in first person, so we only know the narrator's thoughts.", "The judge does not like paintings.", "The narrator tells us everything the judge thinks.", "The story is told in third person by the judge."], "a": 0, "w": "A first person narrator can only share his or her own thoughts. The narrator cannot tell what the judge thinks."}, {"k": "c_pov", "p": "Which sentence shows the narrator also knows the coach's thoughts?", "x": "Max was sure his team would lose the game. His hands felt cold, and he kept staring at the ground. Coach Rivera clapped her hands and grinned. She had watched the team practice all week and knew they were ready.", "c": ["She had watched the team practice all week and knew they were ready.", "Max was sure his team would lose the game.", "His hands felt cold.", "Coach Rivera clapped her hands and grinned."], "a": 0, "w": "Knew they were ready tells what the coach is thinking. This narrator knows the thoughts of more than one character."}, {"k": "c_pov", "p": "If Wren told this story in first person, how would the first sentence begin?", "x": "Wren the sparrow did not trust the scarecrow in the cornfield. She watched it from a fence post, waiting for it to move.", "c": ["I did not trust the scarecrow in the cornfield.", "She did not trust the scarecrow in the cornfield.", "Wren did not trust the scarecrow in the cornfield.", "You did not trust the scarecrow in the cornfield."], "a": 0, "w": "In first person, the character tells the story using I. So Wren would say I."}, {"k": "c_authpov", "p": "How does the author feel about bike lanes?", "x": "Bike lanes make our town a better place. Riders can travel safely without worrying about fast cars. People who bike instead of drive help keep the air clean. Every town should add more bike lanes.", "c": ["The author thinks they are good and wants more of them.", "The author thinks they are dangerous.", "The author does not care about them.", "The author thinks cars should use them."], "a": 0, "w": "The author says bike lanes make the town better and every town should add more."}, {"k": "c_authpov", "p": "Which words show the author's positive feelings about spiders?", "x": "Spiders may look creepy, but they are some of the most helpful creatures in your garden. These tiny hunters quietly catch flies, mosquitoes and other pests. Without spiders, gardens would be overrun with insects that eat our plants.", "c": ["most helpful creatures", "may look creepy", "flies, mosquitoes", "eat our plants"], "a": 0, "w": "Calling spiders the most helpful creatures shows the author thinks they are great for gardens."}, {"k": "c_authpov", "p": "What is the author's perspective on cutting down the tree?", "x": "The old oak tree in Fuller Park has stood for nearly 200 years. Its wide branches shade picnics, and its acorns feed squirrels. Now the city wants to cut it down for a parking lot. Losing this grand old tree would be a terrible mistake.", "c": ["The author is against it.", "The author is in favor of it.", "The author has no opinion.", "The author wants a bigger parking lot."], "a": 0, "w": "The author calls cutting it down a terrible mistake and describes the tree as grand."}, {"k": "c_authpov", "p": "How does the author present information about sharks?", "x": "Sharks have lived in the oceans for more than 400 million years. There are over 500 kinds of sharks. Some, like the whale shark, eat mostly tiny plankton. Others hunt fish and seals.", "c": ["The author shares facts without giving an opinion.", "The author tries to make readers afraid of sharks.", "The author says sharks are the best animals.", "The author argues that people should keep sharks as pets."], "a": 0, "w": "Every sentence is a fact. The author does not use feeling words like scary or amazing."}, {"k": "c_authpov", "p": "What is the author's perspective on kids doing chores?", "x": "Some people think chores are a waste of time for kids, but I disagree. Washing dishes and folding laundry teach responsibility. Kids who help at home learn skills they will use their whole lives.", "c": ["Chores are valuable for kids.", "Chores are a waste of time.", "Only adults should do chores.", "Kids should be paid for chores."], "a": 0, "w": "The author disagrees that chores are a waste and says they teach responsibility and life skills."}, {"k": "c_authpov", "p": "Which word shows how the author feels about people throwing old phones in the trash?", "x": "Sadly, many people toss old phones and batteries into the trash. These items can leak harmful materials into the soil. Thankfully, many towns now have collection sites where they can be safely recycled.", "c": ["Sadly", "Thankfully", "special", "old"], "a": 0, "w": "Sadly comes right before the part about tossing phones in the trash. It shows the author is unhappy about it."}, {"k": "c_authpov", "p": "How does the author feel about the first day of the fair?", "x": "The first day of the town fair was a soggy disaster. Rain poured down, the rides shut early, and the funnel cakes turned to mush. Only a few brave families stayed.", "c": ["disappointed", "excited", "proud", "calm"], "a": 0, "w": "Words like soggy disaster and turned to mush show the author was disappointed."}, {"k": "c_authpov", "p": "Which detail does the author include to show zoos in a positive way?", "x": "Zoos today do important work. Many help protect animals that are in danger of disappearing. Scientists at zoos study animal health, and visitors learn to care about wildlife they might never see in the wild.", "c": ["Many zoos help protect animals in danger of disappearing.", "Some zoo animals live in small spaces.", "Zoos charge money for tickets.", "Zoos can be crowded on weekends."], "a": 0, "w": "The author chose details about the good work zoos do. The other choices are not in the passage."}, {"k": "c_authpov", "p": "Which phrase best shows the author's negative feelings about school lunches?", "x": "Our school lunches need to change. Most days, the vegetables are soggy and gray. The pizza is greasy, and the fruit cups are swimming in syrup. Students deserve fresh, healthy meals.", "c": ["soggy and gray", "fresh, healthy meals", "Most days", "Students deserve"], "a": 0, "w": "Soggy and gray paints an unpleasant picture of the vegetables. It shows the author dislikes the lunches."}, {"k": "c_authpov", "p": "What is the author's perspective on moss?", "x": "Many people walk right past the tiny moss growing on sidewalks and tree trunks. But look closer! Moss is a marvel. It can dry out completely and then turn green again after a rain.", "c": ["Moss is amazing and worth noticing.", "Moss is ugly and should be removed.", "Moss is boring and unimportant.", "Moss is harmful to sidewalks."], "a": 0, "w": "The author says look closer and calls moss a marvel. That shows the author thinks it is amazing."}, {"k": "c_story", "p": "What problem drives the plot?", "x": "Every summer, the Nguyen family visited Grandpa's farm. This year, a storm knocked down the old fence, and the cows wandered into the cornfield. Ana and her cousins spent three days helping Grandpa rebuild the fence.", "c": ["A storm knocked down the fence, and the cows got out.", "The family visits the farm every summer.", "Ana's cousins come to the farm.", "Grandpa grows corn on his farm."], "a": 0, "w": "The broken fence and loose cows are the problem. The rest of the story is about fixing it."}, {"k": "c_story", "p": "How does the setting affect what the characters do?", "x": "The snow had fallen all night, and by morning it reached the windowsills. The roads were closed, and the power was out. Kai and his sister found a deck of cards, piled on blankets, and made hot cocoa on the wood stove.", "c": ["The snowstorm keeps them home, so they find ways to stay busy indoors.", "The warm weather lets them play outside.", "The setting does not change what they do.", "The city noise keeps them awake all night."], "a": 0, "w": "Deep snow, closed roads and no power keep them inside, so they play cards and make cocoa."}, {"k": "c_story", "p": "What do the stage directions show about Luis?", "x": "SCENE: A school hallway. A bell rings.\nZOE: (holding a flyer) The talent show is Friday! Are you signing up?\nLUIS: (looking at his shoes) I don't know. What if people laugh?\nZOE: You play guitar better than anyone I know.\nLUIS: (smiling a little) Maybe I'll try.", "c": ["He feels shy at first but becomes more hopeful.", "He is angry at Zoe.", "He has never played the guitar.", "He is excited from the very start."], "a": 0, "w": "Looking at his shoes shows he is shy. Smiling a little shows Zoe's words give him hope."}, {"k": "c_story", "p": "Which detail best shows that Hana is thoughtful?", "x": "Hana's grandmother could no longer climb the stairs to her garden on the roof. So every morning, Hana carried up a watering can, pulled weeds, and took a photo of each flower. At dinner, she showed Grandma the pictures one by one.", "c": ["She took photos of the flowers to show Grandma.", "She ate dinner with her family.", "The garden was on the roof.", "Grandma could not climb the stairs."], "a": 0, "w": "Taking photos so Grandma can still enjoy her garden shows Hana thinks about Grandma's feelings."}, {"k": "c_story", "p": "How does Ray's mistake shape the rest of the story?", "x": "Ray forgot to study for his spelling test because he played video games all evening. He missed six words. That night, he made a plan: thirty minutes of practice before any games. On the next test, Ray missed only one word.", "c": ["It leads him to make a study plan that helps him improve.", "It makes him quit playing games forever.", "It causes him to miss more words next time.", "It has no effect on what happens next."], "a": 0, "w": "Missing six words made Ray create a plan. The plan led to a better score on the next test."}, {"k": "c_story", "p": "Which best describes the setting?", "x": "The market buzzed with voices. Stalls overflowed with ripe mangoes, bright red peppers and warm loaves of bread. A man played an accordion near the fountain while pigeons pecked at crumbs.", "c": ["a busy, colorful outdoor market", "a quiet library on a rainy day", "an empty school after dark", "a farm early in the morning"], "a": 0, "w": "Buzzing voices, stalls of food, music and pigeons show a busy, colorful market."}, {"k": "c_story", "p": "How does Priya change during the story?", "x": "At the start of the year, Priya never raised her hand. She worried her answers would be wrong. In October, her teacher asked her to share her science model. Priya explained how it worked, and the class clapped. By spring, she was the first to volunteer for every question.", "c": ["She grows from nervous to confident.", "She grows from confident to nervous.", "She stops liking science.", "She does not change at all."], "a": 0, "w": "Priya starts out afraid to raise her hand. By spring she volunteers first, so she has become confident."}, {"k": "c_story", "p": "Why is Jake hiding something behind his back?", "x": "CAST: Mom, Jake\nSETTING: A kitchen, early morning\nMOM: Jake, have you seen my car keys?\nJAKE: (hiding something behind his back) Nope!\nMOM: (raising an eyebrow) What's behind your back?\nJAKE: (sighing) I was going to wash the car as a surprise.", "c": ["He planned to surprise Mom by washing the car.", "He wanted to eat a snack before breakfast.", "He broke something in the kitchen.", "He wanted Mom to be late for work."], "a": 0, "w": "Jake admits he was going to wash the car as a surprise. The dialogue and stage directions work together."}, {"k": "c_story", "p": "How does Mai solve the problem?", "x": "The robotics team had one minute left in the contest. Suddenly, their robot's wheel fell off. Mai grabbed a rubber band from her pocket and quickly strapped the wheel back on. The robot rolled forward and dropped the last block into the bin just as the buzzer sounded.", "c": ["She straps the wheel back on with a rubber band.", "She asks the judges for more time.", "She builds a brand new robot.", "She tells the team to give up."], "a": 0, "w": "The wheel falling off is the problem. Mai's quick fix with a rubber band lets the robot finish."}, {"k": "c_story", "p": "Which word best describes Eli?", "x": "Every Saturday, Eli walked to Mrs. Ortiz's house to read the newspaper to her. Her eyes had grown weak, and she missed hearing the news. Eli did not get paid. \"Your visits are the best part of my week,\" Mrs. Ortiz told him.", "c": ["kind", "greedy", "impatient", "careless"], "a": 0, "w": "Eli helps Mrs. Ortiz every week without being paid. That shows he is kind."}, {"k": "c_theme", "p": "What is the theme of the story?", "x": "Leo wanted to win the class art contest so badly that he copied a painting from a book. He won first place, but every time he looked at the ribbon, his stomach felt heavy. Finally, he told his teacher the truth. Though he lost the ribbon, Leo felt lighter than he had in days.", "c": ["Being honest feels better than winning by cheating.", "Art contests are hard to win.", "Painting is fun for everyone.", "Ribbons are the best prize."], "a": 0, "w": "Leo feels bad after cheating and better after telling the truth. The story teaches that honesty is worth more."}, {"k": "c_theme", "p": "What theme does the poem suggest?", "x": "The little seed sat in the dark,\nNo sun, no song, no light.\nIt pushed and pushed through heavy soil\nWith all its tiny might.\nOne morning, green burst into gold,\nA flower, tall and bright.", "c": ["Hard work and patience can lead to growth.", "Flowers need lots of water.", "The dark is a lonely place.", "Gold is the best color."], "a": 0, "w": "The seed keeps pushing until it becomes a bright flower. The poem shows that effort pays off."}, {"k": "c_theme", "p": "Which theme do the bear's actions develop?", "x": "A young bear found a beehive full of honey. Instead of sharing, he hid it in a hollow log. All winter, he guarded it alone while his friends played in the snow together. By spring, the honey was gone, and the bear had no one to talk to. He decided that next time, he would share.", "c": ["Friendship matters more than keeping things to yourself.", "Honey is a good food for winter.", "Bears like to live in hollow logs.", "It is fun to play in the snow."], "a": 0, "w": "The bear keeps the honey and ends up alone. He learns that sharing with friends matters more."}, {"k": "c_theme", "p": "Which sentence states the theme?", "x": "Grandma always said, \"Many hands make light work.\" Mia remembered this when she saw the huge pile of leaves in the yard. She called her brothers and the neighbor kids. Together, they raked the whole yard before lunch and jumped in the pile.", "c": ["\"Many hands make light work.\"", "She called her brothers and the neighbor kids.", "They raked the whole yard before lunch.", "They jumped in the pile."], "a": 0, "w": "Grandma's saying tells the theme right in the text. The story shows that working together makes a job easier."}, {"k": "c_theme", "p": "Which detail best supports the theme that you should not let others decide what you can do?", "x": "Sofia was the smallest player on the basketball team. The other kids told her she was too short to play. Sofia practiced dribbling and passing every day. In the final game, she darted between taller players and passed the ball for the winning basket.", "c": ["Sofia practiced every day even after kids said she was too short.", "Sofia was on the basketball team.", "The final game was close.", "The other players were taller."], "a": 0, "w": "Sofia did not listen to the kids who doubted her. She kept practicing, which supports the theme."}, {"k": "c_theme", "p": "What is the theme of this legend?", "x": "Long ago, a village had no water during a dry summer. A girl named Rosa walked for three days to find a spring in the mountains. She dug a channel with her hands so the water could flow down. The village was saved, and people say the stream still carries her name.", "c": ["One brave person can make a big difference.", "Mountains are hard to climb.", "Summer is the hottest season.", "Every stream is named after a girl."], "a": 0, "w": "Rosa alone saves the whole village. The legend shows how much one brave person can do."}, {"k": "c_theme", "p": "What lesson does Ben learn?", "x": "Ben laughed when the new student, Arjun, brought a lunch that smelled of spices. The next week, Ben forgot his lunch. Arjun offered to share his rice and lentils. Ben took a bite and loved it. He said sorry and asked if he could try more next time.", "c": ["Do not judge something new before you try it.", "Always remember to pack a lunch.", "Rice is better than sandwiches.", "New students should bring plain food."], "a": 0, "w": "Ben laughed at food he had never tried, then loved it. He learns not to judge too quickly."}, {"k": "c_theme", "p": "What theme does the poem express?", "x": "My grandpa's hands are rough and wide,\nWith cracks from years of work outside.\nBut when I fall and scrape my knee,\nThose hands are gentle, just for me.", "c": ["Love can be gentle, even from someone tough.", "Working outside is hard.", "Kids fall down a lot.", "Hands get cracked in winter."], "a": 0, "w": "Grandpa's hands are rough, but they turn gentle for the speaker. The poem is about tender love."}, {"k": "c_theme", "p": "Which theme do the events develop?", "x": "Cara and Jess both wanted to lead their science group. They argued so long that they ran out of time and had nothing to show. The next week, Cara drew the plans and Jess built the model. Their project won a blue ribbon.", "c": ["Working together brings better results than arguing.", "Science projects take a long time.", "Blue ribbons are the best prize.", "Only one person should lead a group."], "a": 0, "w": "Arguing left them with nothing. Sharing the work won a ribbon, so teamwork is the theme."}, {"k": "c_comptheme", "p": "How are the themes of the two stories alike?", "x": [{"h": "Story 1", "t": "Mila the mouse had only one berry left in winter. When her neighbor knocked, hungry and cold, she split the berry in two. In spring, the neighbor brought her a basket of seeds."}, {"h": "Story 2", "t": "Omar had two pencils on test day. When the girl beside him broke hers, he handed her his spare. The next week, she shared her markers with him for his poster."}], "c": ["Both show that kindness is often returned.", "Both show that winter is hard.", "Both show that tests are stressful.", "Both show that you should keep what you have."], "a": 0, "w": "Mila and Omar each share, and later someone is kind to them in return."}, {"k": "c_comptheme", "p": "What pattern of events do both stories share?", "x": [{"h": "Story 1", "t": "Prince Tao set out to find a golden feather to heal his mother. He crossed a desert, climbed a cliff and finally found the feather in an eagle's nest."}, {"h": "Story 2", "t": "Lina searched the neighborhood for her lost cat. She checked the park, the school and the bakery before finding him asleep in a flower box."}], "c": ["A character searches several places before finding something.", "A character tricks another character.", "A character learns to fly.", "A character stays home and waits."], "a": 0, "w": "Both are quest stories: Tao and Lina each go to several places before they find what they want."}, {"k": "c_comptheme", "p": "How do the characters respond differently to the same event?", "x": [{"h": "Story 1", "t": "Ava's team lost the big game. She threw her glove and stormed off the field. She did not speak to anyone for the rest of the day."}, {"h": "Story 2", "t": "Ben's team lost the big game. He shook hands with the winners and said, \"Great game.\" Then he asked his coach what he could practice next."}], "c": ["Ava gets angry, but Ben shows good sportsmanship.", "Ava shows good sportsmanship, but Ben gets angry.", "Both characters get angry.", "Both of their teams win the game."], "a": 0, "w": "Both teams lose. Ava storms off, but Ben congratulates the winners and plans to improve."}, {"k": "c_comptheme", "p": "What theme do both myths share?", "x": [{"h": "Myth 1", "t": "Long ago, the moon was jealous of the bright sun. The sun offered to share the sky. So now the sun shines by day, and the moon shines by night."}, {"h": "Myth 2", "t": "Long ago, the river and the mountain fought over the valley. At last they agreed that the mountain would stand guard and the river would flow at its feet."}], "c": ["Sharing can end a conflict.", "The sun is brighter than the moon.", "Mountains are stronger than rivers.", "Being jealous makes you powerful."], "a": 0, "w": "In both myths, two sides stop fighting by agreeing to share."}, {"k": "c_comptheme", "p": "Both stories are about getting a bike. How are their themes different?", "x": [{"h": "Story 1", "t": "Nico saved his allowance for months to buy a new bike. When he finally rode it, he felt proud because he had earned it himself."}, {"h": "Story 2", "t": "Maya got a new bike for her birthday. She left it out in the rain, and it rusted. She wished she had taken better care of it."}], "c": ["Story 1 is about the reward of hard work, and Story 2 is about caring for your things.", "Story 1 is about sharing, and Story 2 is about honesty.", "Both stories are about saving money.", "Story 1 is about birthdays, and Story 2 is about rain."], "a": 0, "w": "Nico is proud of earning his bike. Maya learns she should have cared for hers."}, {"k": "c_comptheme", "p": "What do both texts have in common?", "x": [{"h": "Play", "t": "GIRL: (pointing) Look! A bird with a hurt wing.\nBOY: Let's take it to the animal doctor.\nGIRL: (gently lifting the bird) We'll get you help, little one."}, {"h": "Story", "t": "Rafael found a turtle stuck on its back near the road. He carefully flipped it over and carried it to the soft grass by the pond."}], "c": ["Characters help an animal in trouble.", "Both are written as plays.", "Both take place at a pond.", "Characters keep a wild animal as a pet."], "a": 0, "w": "The play and the story are written differently, but in both, characters help an animal."}, {"k": "c_comptheme", "p": "What theme do the two stories share?", "x": [{"h": "Story 1", "t": "Kiri wanted to finish her puzzle fast. She forced pieces where they did not fit and had to start all over again."}, {"h": "Story 2", "t": "Jonah built a model ship slowly, gluing one tiny piece at a time. When he finished, the ship looked perfect."}], "c": ["Taking your time leads to better work.", "Puzzles are better than models.", "Rushing helps you finish first.", "Building things is boring."], "a": 0, "w": "Kiri rushes and must start over. Jonah goes slowly and does great work. Both show that patience pays off."}, {"k": "c_comptheme", "p": "How are the endings of the two stories different?", "x": [{"h": "Story 1", "t": "Two brothers searched a forest for a magic apple. The older one rushed ahead and got lost. The younger one followed the stream and found the apple tree."}, {"h": "Story 2", "t": "Two sisters hunted for a hidden key in the attic. The younger one gave up quickly. The older one kept checking boxes and found it inside an old boot."}], "c": ["In Story 1 the younger sibling succeeds, but in Story 2 the older sibling succeeds.", "In Story 1 the older sibling succeeds, but in Story 2 the younger sibling succeeds.", "In both stories, no one finds anything.", "In both stories, the youngest sibling succeeds."], "a": 0, "w": "The younger brother finds the apple. The older sister finds the key."}, {"k": "c_comptheme", "p": "What theme do both tales share?", "x": [{"h": "Tale 1", "t": "A huge ox and a tiny ant both wanted to cross a stream. The ox waded in but sank into the mud and turned back. The ant floated across on a leaf."}, {"h": "Tale 2", "t": "A strong boy tried to lift a heavy rock off the path, but it would not budge. His little sister rolled it away using a long stick as a lever."}], "c": ["Being clever can matter more than being strong.", "Big animals always win.", "Streams are hard to cross.", "Rocks should be left alone."], "a": 0, "w": "In both tales, the smaller character uses a smart idea to succeed where the stronger one fails."}, {"k": "c_comptheme", "p": "How are the two stories alike?", "x": [{"h": "Story 1", "t": "When Grandma moved far away, Lucy missed her. So Lucy wrote her a letter every week, telling her about school and her new puppy."}, {"h": "Story 2", "t": "When his best friend moved to another state, Sam felt lonely. He started calling his friend every Sunday to talk about their favorite team."}], "c": ["Both characters find ways to stay close to someone who moved away.", "Both characters move to a new state.", "Both characters write letters every week.", "Both characters forget about the person who left."], "a": 0, "w": "Lucy writes letters and Sam makes phone calls. Both keep in touch with someone they miss."}, {"k": "c_poetry", "p": "What is the rhyme scheme of this stanza?", "x": "The waves roll in, the waves roll out,\nThe seagulls swoop and call about.\nThe sand is warm beneath my feet,\nThe salty breeze is cool and sweet.", "c": ["AABB", "ABAB", "ABCD", "ABBA"], "a": 0, "w": "Out and about rhyme (A, A). Feet and sweet rhyme (B, B). So the pattern is AABB."}, {"k": "c_poetry", "p": "Why is this poem an example of free verse?", "x": "Puddles shine\nafter the storm,\nsmall round mirrors\nholding pieces\nof the sky.", "c": ["It does not have a regular rhyme or rhythm.", "Every line rhymes with the next line.", "It has exactly three stanzas.", "It tells a story with characters and dialogue."], "a": 0, "w": "Free verse poems do not follow a set rhyme or beat. None of these lines rhyme."}, {"k": "c_poetry", "p": "How many stanzas does this poem have?", "x": "My kite climbs up on a string so thin,\nIt dances and dips with a twirl and a spin.\n\nIt tugs at my hand like it wants to fly\nAway to the clouds in the bright blue sky.", "c": ["2", "4", "1", "3"], "a": 0, "w": "A stanza is a group of lines. A blank space separates these two groups of two lines."}, {"k": "c_poetry", "p": "How is Text 2 different from Text 1?", "x": [{"h": "Text 1", "t": "The rain came down all afternoon, so Maya stayed inside and read a book by the window."}, {"h": "Text 2", "t": "The rain came down,\ndrip, drop, drum.\nMaya read by the window,\ncozy and calm."}], "c": ["Text 2 is written in lines of verse, but Text 1 is written as prose.", "Text 1 rhymes, but Text 2 does not.", "Text 1 is a poem, but Text 2 is a story.", "Text 2 is about a sunny day."], "a": 0, "w": "Prose is written in sentences and paragraphs. Verse is written in short lines, like Text 2."}, {"k": "c_poetry", "p": "What gives this poem a strong rhythm?", "x": "Tap, tap, tap the drum,\nHop, hop, hop along,\nSwing your arms and sway and spin,\nAnd sing a happy song.", "c": ["Repeated words that make a steady beat", "Long sentences with no pattern", "Lines that teach science facts", "A title that explains the poem"], "a": 0, "w": "Repeating tap, tap, tap and hop, hop, hop creates a beat you can feel when you read it aloud."}, {"k": "c_poetry", "p": "How does the mood change in the second half of the poem?", "x": "The thunder booms, the lightning flashes,\nThe rain comes down in heavy splashes.\nBut snug inside, I hear it pour,\nWith blankets piled upon the floor.", "c": ["It changes from stormy and loud to cozy and safe.", "It changes from happy to angry.", "It changes from cozy to stormy.", "It stays the same the whole time."], "a": 0, "w": "The first two lines describe a loud storm. The word but begins the cozy scene inside."}, {"k": "c_poetry", "p": "Which pair of lines rhyme with each other?", "x": "A spider spins in morning light,\nHer silky web is thin and bright.\nEach dewdrop is a shining bead,\nIt sparkles on a tall green weed.", "c": ["lines 1 and 2", "lines 1 and 3", "lines 2 and 3", "lines 2 and 4"], "a": 0, "w": "Light and bright rhyme, and they end lines 1 and 2."}, {"k": "c_poetry", "p": "Both lines have the same number of syllables. How many syllables are in each line?", "x": "The cat sat on the windowsill,\nShe watched the birds and stayed so still.", "c": ["8", "6", "7", "10"], "a": 0, "w": "Clap it out: The cat sat on the win dow sill. That is 8 beats, and the second line has 8 too."}, {"k": "c_poetry", "p": "What kind of poem is this, based on its structure?", "x": "Autumn\n\nLeaves of red and gold\ntumble from the tall maples,\ndancing to the ground.", "c": ["a haiku with lines of 5, 7 and 5 syllables", "a limerick with five rhyming lines", "a free verse poem with many stanzas", "a ballad that tells a long story"], "a": 0, "w": "The three lines have 5, 7 and 5 syllables. That is the pattern of a haiku."}, {"k": "c_poetry", "p": "Why does the poet put each \"up\" on its own line?", "x": "Up,\nup,\nup\nthe balloon floats,\nhigher than the trees.", "c": ["To show the balloon rising higher and higher", "To make every line rhyme", "To show the balloon falling down", "To make the poem longer than prose"], "a": 0, "w": "Stacking up, up, up makes your eyes climb the page, just like the balloon rising."}, {"k": "c_structure", "p": "What is the structure of this text?", "x": "First, a frog lays many tiny eggs in a pond. After a week or two, tadpoles hatch. Over the next weeks, the tadpoles grow back legs and then front legs. Finally, the tail shrinks, and the young frog hops onto land.", "c": ["sequence", "compare and contrast", "problem and solution", "cause and effect"], "a": 0, "w": "The text tells steps in order using first, after, then and finally. That is sequence."}, {"k": "c_structure", "p": "Which structure does the author use?", "x": "Alligators and crocodiles look alike, but there are differences. Alligators have wide, rounded snouts, while crocodiles have narrower, pointed snouts. When a crocodile closes its mouth, many of its bottom teeth still show. Most alligators live in fresh water, but many crocodiles can live in salt water.", "c": ["compare and contrast", "chronological order", "problem and solution", "description"], "a": 0, "w": "The author tells how two animals are alike and different, using words like but and while."}, {"k": "c_structure", "p": "Which structure organizes this text?", "x": "Our school's lunchroom was very loud, and students could not hear each other. The principal had an idea. Workers hung soft panels on the walls and put felt pads under the chairs. Now the lunchroom is much quieter.", "c": ["problem and solution", "compare and contrast", "sequence", "description"], "a": 0, "w": "The loud lunchroom is the problem. The panels and felt pads are the solution."}, {"k": "c_structure", "p": "Which signal words show that the structure is cause and effect?", "x": "When too much rain falls in a short time, rivers can overflow their banks. As a result, floods may cover roads and fields. Because floodwater can carry mud and trash, it can damage homes and pollute drinking water.", "c": ["\"as a result\" and \"because\"", "\"first\" and \"finally\"", "\"alike\" and \"different\"", "\"problem\" and \"solved\""], "a": 0, "w": "As a result and because are signal words that link causes to their effects."}, {"k": "c_structure", "p": "What is the text structure?", "x": "The Sahara is the largest hot desert in the world. It stretches across much of northern Africa. Huge sand dunes cover parts of it, but much of it is rocky plains. Daytime temperatures can soar, while nights can be surprisingly cold.", "c": ["description", "problem and solution", "sequence", "compare and contrast"], "a": 0, "w": "Each sentence tells what the Sahara is like: its size, land and temperatures. That is description."}, {"k": "c_structure", "p": "How is this text organized?", "x": "In 1876, Alexander Graham Bell received a patent for the telephone. By 1915, people could make a phone call across the United States. In 1973, the first handheld cell phone call was made. Today, most people carry phones in their pockets.", "c": ["chronological order", "compare and contrast", "problem and solution", "description"], "a": 0, "w": "The events are told in time order, from 1876 to today. That is chronological order."}, {"k": "c_structure", "p": "What is the main text structure?", "x": "The moon's gravity pulls on Earth's oceans. This pull makes the water bulge out on the side of Earth facing the moon and on the opposite side. As Earth spins, coastlines move into and out of these bulges. As a result, many beaches have two high tides and two low tides each day.", "c": ["cause and effect", "compare and contrast", "problem and solution", "chronological order"], "a": 0, "w": "The text explains how the moon's pull causes tides. As a result signals an effect."}, {"k": "c_structure", "p": "Which sentence would best continue this text's structure?", "x": "Frogs and toads are both amphibians. Frogs usually have smooth, wet skin. Toads usually have dry, bumpy skin. Frogs have long legs for jumping, while toads have shorter legs for hopping.", "c": ["Frogs often lay eggs in clusters, but toads lay eggs in long chains.", "First, the frog catches a fly.", "The problem is that ponds are drying up.", "Frogs once were tadpoles."], "a": 0, "w": "The text compares and contrasts frogs and toads. This sentence tells another difference between them."}, {"k": "c_connect", "p": "According to the text, why does a volcano erupt?", "x": "Volcanoes form where hot, melted rock called magma rises from deep inside Earth. Pressure builds as gas and magma push upward. When the pressure becomes too great, the volcano erupts. Once magma reaches the surface, it is called lava.", "c": ["Pressure from gas and magma becomes too great.", "Lava cools and hardens on the surface.", "Rain soaks deep into the mountain.", "Earth spins too quickly."], "a": 0, "w": "The text says that when the pressure from gas and magma becomes too great, the volcano erupts."}, {"k": "c_connect", "p": "What caused the soil to blow away?", "x": "In the 1930s, a long drought hit the Great Plains. Farmers had plowed up the grasses whose deep roots once held the soil in place. Without rain or roots, the dry soil blew away in huge dust storms. This time became known as the Dust Bowl.", "c": ["Drought and the loss of grasses that held the soil", "Too much rain that washed the soil away", "Farmers planting too many trees", "Strong earthquakes that cracked the land"], "a": 0, "w": "No rain dried the soil, and no grass roots held it down. Both causes let the wind carry it off."}, {"k": "c_connect", "p": "What happens right after water vapor cools high in the sky?", "x": "Water on Earth moves in a cycle. The sun heats water in oceans and lakes, and it evaporates into water vapor. High in the sky, the vapor cools and condenses into tiny droplets that form clouds. When the droplets join and grow heavy, they fall as rain or snow.", "c": ["It condenses into droplets that form clouds.", "It falls as rain or snow.", "It is heated by the sun.", "It flows back into the ocean."], "a": 0, "w": "The text says the vapor cools and condenses into droplets that form clouds. Falling as rain comes later."}, {"k": "c_connect", "p": "How did the railroad help towns in the West grow?", "x": "Before the transcontinental railroad, a trip from the East Coast to California took months by wagon or ship. In 1869, workers joined the eastern and western tracks in Utah. Now people could cross the country by train in about a week. Goods could also be shipped faster, helping towns in the West grow.", "c": ["Goods could be shipped to them faster.", "It made wagon trips take longer.", "It stopped people from moving west.", "It replaced all ships at sea."], "a": 0, "w": "The last sentence explains that faster shipping of goods helped western towns grow."}, {"k": "c_features", "p": "Why is the word nectar printed in bold?", "x": "An article about honey has this sentence, with the word nectar in bold print:\nWorker bees collect nectar, a sweet liquid made by flowers, and carry it back to the hive.", "c": ["It is an important word, and its meaning is given.", "It is the title of the whole article.", "It is the name of the author.", "It is a word readers can skip."], "a": 0, "w": "Bold print points out key words. Here the meaning of nectar is given right in the sentence."}, {"k": "c_features", "p": "What does the caption add to the photo?", "x": "An article is about the Great Wall of China. Below a photo of a stone wall winding over green mountains, the caption says: \"Parts of the Great Wall are more than 2,000 years old.\"", "c": ["It tells how old parts of the wall are.", "It explains how to travel to China.", "It lists the names of the builders.", "It shows a map of the mountains."], "a": 0, "w": "A photo cannot show age. The caption adds the fact that parts of the wall are over 2,000 years old."}, {"k": "c_features", "p": "Under which heading would you find out how whales get air?", "x": "An article about whales has these headings:\nKinds of Whales\nWhat Whales Eat\nHow Whales Breathe\nWhale Migration", "c": ["How Whales Breathe", "What Whales Eat", "Whale Migration", "Kinds of Whales"], "a": 0, "w": "Getting air is breathing, so that information belongs under the heading How Whales Breathe."}, {"k": "c_features", "p": "What is the purpose of this sidebar?", "x": "An article about the ocean has a box on the side of the page titled \"Did You Know?\" Inside the box it says: \"The Pacific is the largest and deepest ocean on Earth.\"", "c": ["To give an extra, interesting fact about the topic", "To tell the main idea of the whole article", "To list the books the author used", "To show the page numbers"], "a": 0, "w": "A sidebar gives bonus information connected to the topic, like this fact about the Pacific."}, {"k": "c_features", "p": "How does the diagram help the reader?", "x": "An article about plants includes a diagram of a flowering plant. Labels point to its parts: petal, stem, leaf and roots. The text says that roots take in water from the soil.", "c": ["It shows where each part of the plant is.", "It tells a story about a flower.", "It gives the author's opinion of flowers.", "It explains how to buy seeds."], "a": 0, "w": "Labels on a diagram show where each part is, so readers can picture the roots the text describes."}, {"k": "c_features", "p": "Where can the reader find the meaning of a bold word in this book?", "x": "In a book about weather, the word humidity is printed in bold. On a page at the back of the book, an alphabetical list of words says:\nhumidity: the amount of water vapor in the air", "c": ["the glossary at the back of the book", "the title on the cover", "the photo captions", "the table of contents"], "a": 0, "w": "A glossary is an alphabetical list of important words and their meanings, usually at the back of a book."}, {"k": "c_features", "p": "What does the map add to the article?", "x": "An article explains that the Mississippi River flows south through the middle of the United States. Next to the text is a map with a blue line showing the river running from Minnesota down to the Gulf of Mexico.", "c": ["It shows where the river starts and ends.", "It tells how deep the river is.", "It shows which fish live in the river.", "It explains why rivers flow."], "a": 0, "w": "The map lets readers see the river's path from Minnesota to the Gulf of Mexico."}, {"k": "c_features", "p": "Which detail does the caption add that the photo alone does not show?", "x": "An article about desert animals shows a photo of a small, pale fox with huge ears sitting on a sand dune. The caption says: \"A fennec fox's big ears help release body heat.\"", "c": ["The big ears help the fox release heat.", "The fox is sitting on sand.", "The fox has very large ears.", "The fox is small."], "a": 0, "w": "You can see the sand, the size and the ears in the photo. Only the caption explains what the ears do."}, {"k": "c_visual", "p": "In which month did Class 4B read the fewest books?", "x": "Bar graph: Books Read by Class 4B\nSeptember: 40 books\nOctober: 55 books\nNovember: 35 books\nDecember: 60 books", "c": ["November", "September", "October", "December"], "a": 0, "w": "November's bar shows 35 books, which is less than every other month."}, {"k": "c_visual", "p": "According to the time line, about how long is the monarch a caterpillar?", "x": "Time line: Life of a Monarch Butterfly\nDay 1: An egg is laid on a milkweed leaf.\nAbout Day 4: A caterpillar hatches.\nAbout Day 18: The caterpillar forms a chrysalis.\nAbout Day 28: A butterfly comes out.", "c": ["about 14 days", "about 4 days", "about 10 days", "about 28 days"], "a": 0, "w": "The caterpillar hatches about Day 4 and forms a chrysalis about Day 18. That is about 14 days."}, {"k": "c_visual", "p": "What can you learn from the map?", "x": "A map of Pine Valley Park has a key: a triangle means campsite, a wavy line means trail, and a blue circle means lake. The lake is in the north part of the park. Two triangles sit beside the lake.", "c": ["There are two campsites next to the lake.", "The trail goes around the whole park.", "The lake is in the south part of the park.", "There are no campsites in the park."], "a": 0, "w": "The key says triangles are campsites, and two triangles are beside the lake."}, {"k": "c_visual", "p": "What does the chart show?", "x": "Chart: Hours of Sleep Needed Each Day\nNewborn baby: 14 to 17 hours\nChild, age 6 to 12: 9 to 12 hours\nAdult: 7 to 9 hours", "c": ["Younger people need more sleep than adults.", "Adults need the most sleep.", "Everyone needs the same amount of sleep.", "Children need less sleep than adults."], "a": 0, "w": "The numbers go down from babies to children to adults, so younger people need more sleep."}, {"k": "c_visual", "p": "What does the diagram add that the sentence does not?", "x": "Text: Plants make food in their leaves.\nDiagram: Arrows show sunlight going into a leaf, water moving up from the roots, carbon dioxide entering the leaf from the air, and oxygen leaving the leaf.", "c": ["It shows what goes into and out of a leaf as it makes food.", "It tells the name of the plant.", "It shows how tall the plant grows.", "It gives the author's favorite plant."], "a": 0, "w": "The sentence only says leaves make food. The arrows show what goes in and what comes out."}, {"k": "c_visual", "p": "Which information in the table supports the article's statement?", "x": "Table: Rainfall in Sunnyville\nJanuary: 4 inches\nApril: 3 inches\nJuly: 1 inch\nOctober: 2 inches\n\nThe article says that summers in Sunnyville are dry.", "c": ["July had only 1 inch of rain.", "January had 4 inches of rain.", "April had 3 inches of rain.", "October had 2 inches of rain."], "a": 0, "w": "July is a summer month, and it had the least rain in the table. That supports the dry summer statement."}, {"k": "c_visual", "p": "How do the photos help the reader understand the article?", "x": "An article explains that many mountain glaciers have been shrinking. It shows two photos of the same glacier. The first, from 1950, shows thick ice filling the valley. The second, from 2020, shows mostly bare rock and a small patch of ice.", "c": ["They show how much the glacier shrank over time.", "They show that the glacier grew bigger.", "They show how to climb a glacier.", "They show that the glacier stayed the same."], "a": 0, "w": "Seeing the same place in 1950 and 2020 lets readers compare and see how much ice is gone."}, {"k": "c_reasons", "p": "What is the author's claim?", "x": "Every student should learn to swim. Swimming is a skill that can save your life near water. It is also great exercise for your heart and muscles. Plus, kids who can swim can join friends at pools, lakes and beaches.", "c": ["Every student should learn to swim.", "Swimming is great exercise.", "Pools are fun places to visit.", "Lakes are better than beaches."], "a": 0, "w": "The claim is the main point the author wants you to agree with. The other sentences are reasons for it."}, {"k": "c_reasons", "p": "Which reason supports the author's point?", "x": "Our town should plant more trees along Main Street. Trees provide shade, which can make sidewalks cooler on hot days. Their leaves help clean the air. Trees also give birds places to build nests.", "c": ["Trees provide shade that cools sidewalks.", "Main Street is very long.", "Some trees lose their leaves.", "Trees take years to grow."], "a": 0, "w": "Cooler sidewalks are a good result of planting trees, so this reason supports the author's point."}, {"k": "c_reasons", "p": "Why is the author's argument weak?", "x": "Dogs make the best class pets. I think dogs are cute. My friend has a dog, and she loves it. Everyone knows dogs are better than cats.", "c": ["The reasons are opinions, not facts or evidence.", "The author uses too many facts.", "The author agrees with everyone.", "The author gives research numbers."], "a": 0, "w": "Cute and better are opinions. A strong argument needs facts or evidence that show why the claim is true."}, {"k": "c_reasons", "p": "Which piece of evidence uses a number to support the claim?", "x": "Kids should drink water instead of soda. Water has no sugar, while one can of soda can have about 10 teaspoons of sugar. Too much sugar can cause cavities. Water also helps the body stay cool.", "c": ["One can of soda can have about 10 teaspoons of sugar.", "Too much sugar can cause cavities.", "Water helps the body stay cool.", "Kids should drink water instead of soda."], "a": 0, "w": "About 10 teaspoons is a number that shows how much sugar soda can have. The last choice is the claim itself."}, {"k": "c_reasons", "p": "Which sentence would add the strongest support to the author's claim?", "x": "Schools should start a garden. Gardens teach students where food comes from. They give kids a reason to be active outside. Students also learn to take care of living things.", "c": ["Students can use garden vegetables in cooking lessons.", "Some people do not like getting dirty.", "Gardens need water every day.", "Flowers come in many colors."], "a": 0, "w": "Using garden food in lessons is another way a garden helps students learn. The other choices do not support the claim."}, {"k": "c_reasons", "p": "How does the author support the point that recess should be longer?", "x": "Recess should be longer. When students get a break to move, they come back ready to focus. Moving also helps kids stay healthy. Longer recess gives kids more time to practice getting along with others.", "c": ["by giving reasons about focus, health and getting along", "by telling a funny story about recess", "by describing the playground equipment", "by comparing recess in other countries"], "a": 0, "w": "The author gives three reasons: better focus, better health and more practice getting along."}, {"k": "c_reasons", "p": "What evidence does the author give from another town?", "x": "Libraries should stay open later on weekdays. Many parents work until 6:00, so families cannot visit after school. Students need quiet places to do homework in the evening. In nearby Elm City, evening visits doubled when the library stayed open until 8:00.", "c": ["Evening visits doubled when a library stayed open until 8:00.", "Many parents work until 6:00.", "Students need quiet places to study.", "Libraries have computers for students."], "a": 0, "w": "The Elm City example is evidence. It shows what happened when another library stayed open later."}, {"k": "c_integrate", "p": "Using both texts, which statement is true?", "x": [{"h": "Text 1", "t": "Honeybees live in hives with thousands of other bees. A single queen bee lays all the eggs for the hive."}, {"h": "Text 2", "t": "Honeybees make honey from nectar and store it in wax cells. The stored honey feeds the hive through the winter."}], "c": ["Honeybees live in big groups and store honey to eat in winter.", "Honeybees live alone and sleep all winter.", "Every honeybee in a hive lays eggs.", "Honeybees store their honey in the ground."], "a": 0, "w": "Text 1 says bees live in hives with thousands of bees. Text 2 says honey feeds the hive in winter."}, {"k": "c_integrate", "p": "What can you learn about Harriet Tubman using both texts?", "x": [{"h": "Text 1", "t": "Harriet Tubman escaped slavery in 1849. She later returned to the South many times to lead others to freedom on the Underground Railroad."}, {"h": "Text 2", "t": "During the Civil War, Harriet Tubman worked for the Union Army as a nurse, a scout and a spy. In 1863, she helped lead a raid that freed more than 700 enslaved people."}], "c": ["She helped many people gain freedom before and during the Civil War.", "She worked only as a nurse.", "She never returned to the South.", "She led the Union Army as a general."], "a": 0, "w": "Text 1 tells about her work before the war, and Text 2 tells about her work during it."}, {"k": "c_integrate", "p": "Using both texts, why are earthquakes common in the Ring of Fire?", "x": [{"h": "Text 1", "t": "Earth's outer layer is broken into huge pieces called plates. Earthquakes happen when plates suddenly slip past each other."}, {"h": "Text 2", "t": "The Ring of Fire follows the edges of the plates around the Pacific Ocean. Most of the world's earthquakes happen there."}], "c": ["Plates meet there, and plates can suddenly slip.", "Ocean waves shake the ground there.", "There are no plates near the Pacific.", "The weather is hotter there."], "a": 0, "w": "Text 1 says slipping plates cause earthquakes. Text 2 says the Ring of Fire is where plate edges meet."}, {"k": "c_integrate", "p": "A student is giving a talk on how penguins survive. Which details should she use from the texts?", "x": [{"h": "Text 1", "t": "Penguins cannot fly, but their wings work like flippers. They help penguins swim fast underwater to catch fish."}, {"h": "Text 2", "t": "Emperor penguins live in Antarctica. They huddle together in big groups to stay warm in freezing winds."}], "c": ["Flipper wings help them catch food, and huddling keeps them warm.", "Penguins cannot fly, and Antarctica is far away.", "Penguins are birds, and they like snow.", "Penguins swim slowly, and they live alone."], "a": 0, "w": "Each text gives one way penguins survive: catching food with flipper wings and huddling for warmth."}, {"k": "c_integrate", "p": "Using both texts, what can you tell about the expedition?", "x": [{"h": "Text 1", "t": "In 1804, Meriwether Lewis and William Clark set out to explore land west of the Mississippi River. Their group traveled all the way to the Pacific Ocean."}, {"h": "Text 2", "t": "Sacagawea, a Shoshone woman, joined the Lewis and Clark expedition. She helped the explorers talk with Shoshone people and trade for horses."}], "c": ["Sacagawea helped a group that traveled all the way to the Pacific.", "Lewis and Clark traveled alone the whole way.", "The expedition began at the Pacific Ocean.", "Sacagawea was the leader of the trip."], "a": 0, "w": "Text 1 tells where the group went. Text 2 tells how Sacagawea helped them."}, {"k": "c_integrate", "p": "What big idea do the two texts support together?", "x": [{"h": "Text 1", "t": "Tropical rain forests cover only about 6 percent of Earth's land. They grow near the equator, where it is warm and rainy all year."}, {"h": "Text 2", "t": "Scientists believe that more than half of all the kinds of plants and animals on Earth live in tropical rain forests."}], "c": ["A small part of Earth's land holds a huge variety of life.", "Rain forests cover most of Earth's land.", "Few kinds of animals live in rain forests.", "Rain forests grow only in cold places."], "a": 0, "w": "Text 1 says rain forests are a small part of the land. Text 2 says over half of all kinds of living things live there."}, {"k": "c_integrate", "p": "Using both texts, what did Benjamin Franklin learn and invent?", "x": [{"h": "Text 1", "t": "Benjamin Franklin's famous kite experiment in 1752 helped show that lightning is a form of electricity."}, {"h": "Text 2", "t": "Franklin invented the lightning rod. It is a metal rod on top of a building that carries lightning safely into the ground."}], "c": ["Lightning is electricity, and a lightning rod can guide it safely into the ground.", "Kites can stop lightning from hitting houses.", "Lightning rods are made of wood.", "Franklin invented the kite."], "a": 0, "w": "Text 1 tells what Franklin learned about lightning. Text 2 tells about the rod he invented."}, {"k": "c_integrate", "p": "Using both texts, what are two ways seeds travel?", "x": [{"h": "Text 1", "t": "Seeds can travel far from the plant that made them. Some, like dandelion seeds, have fluffy parts that float on the wind."}, {"h": "Text 2", "t": "Animals help spread seeds too. Burrs stick to fur, and birds drop seeds after eating berries."}], "c": ["by wind and by animals", "by trucks and by trains", "by wind and by digging", "by rolling and by melting"], "a": 0, "w": "Text 1 tells about seeds floating on the wind. Text 2 tells about animals carrying them."}, {"k": "c_integrate", "p": "Using both texts, which statement is correct?", "x": [{"h": "Text 1", "t": "The Great Lakes are five large lakes in North America: Superior, Michigan, Huron, Erie and Ontario."}, {"h": "Text 2", "t": "The Great Lakes hold about 20 percent of the world's fresh surface water. Lake Superior is the largest of them."}], "c": ["Lake Superior is the largest of the five Great Lakes.", "There are six Great Lakes.", "Lake Erie is the largest Great Lake.", "The Great Lakes are full of salt water."], "a": 0, "w": "Text 1 says there are five lakes, including Superior. Text 2 says Superior is the largest."}, {"k": "c_integrate", "p": "Using both texts, why are owls good night hunters?", "x": [{"h": "Text 1", "t": "Owls hunt mostly at night. Their large eyes help them see well in dim light."}, {"h": "Text 2", "t": "Owls have soft feathers with fringed edges. These feathers let them fly almost silently, so their prey cannot hear them coming."}], "c": ["They see well in dim light and fly almost silently.", "They hunt in large, noisy groups.", "They have bright, colorful feathers.", "They sleep at night and hunt by day."], "a": 0, "w": "Text 1 explains their night vision. Text 2 explains their silent flight. Together they explain why owls hunt well at night."}, {"k": "c_accounts", "p": "Which account is firsthand, and how do you know?", "x": [{"h": "Account 1", "t": "Journal, July 4, 1910: I stood on Main Street as the first automobile rolled through our town. It sputtered and roared, and Mother covered her ears. I could smell the smoke!"}, {"h": "Account 2", "t": "In 1910, the first automobile drove through the town of Millbrook. Most people there still traveled by horse and wagon. Within twenty years, cars had become common in the town."}], "c": ["Account 1, because the writer saw it and uses I", "Account 2, because it gives dates and facts", "Account 1, because it was written years later", "Account 2, because the writer rode in the car"], "a": 0, "w": "A firsthand account is written by someone who was there. The journal writer saw, heard and smelled the car."}, {"k": "c_accounts", "p": "What does the secondhand account give that the firsthand account does not?", "x": [{"h": "Firsthand", "t": "Letter from a girl, 1849: We have walked beside our wagon for two months. My shoes have holes, and dust gets in everything. Last night we crossed a river, and I was soaked but proud."}, {"h": "Secondhand", "t": "In the 1840s, thousands of families traveled west on the Oregon Trail. The trip of about 2,000 miles often took four to six months. Many walked beside their wagons."}], "c": ["Facts about the whole trail, like its length", "Feelings about crossing a river", "Details about the writer's shoes", "The writer's own day on the trail"], "a": 0, "w": "Secondhand accounts often give the big picture. Only this one tells the trail's length and how long trips took."}, {"k": "c_accounts", "p": "How is the focus of the two accounts different?", "x": [{"h": "Account 1", "t": "Mrs. Patel, a teacher, wrote: The day our new library opened, the children cheered as we cut the ribbon. One boy hugged a book about sharks and would not let go."}, {"h": "Account 2", "t": "A town history book written fifty years later says: The Oak Hill School library opened in 1975. It held 5,000 books. The town raised money for three years to build it."}], "c": ["Account 1 focuses on feelings and moments, and Account 2 focuses on facts and numbers.", "Account 1 focuses on numbers, and Account 2 focuses on feelings.", "Both focus only on how the books looked.", "Account 2 tells what one boy did."], "a": 0, "w": "Mrs. Patel was there and shares cheering and a hug. The history book gives dates and numbers."}, {"k": "c_accounts", "p": "What information does Account 2 give that Account 1 does not?", "x": [{"h": "Account 1", "t": "From a miner's letter, 1849: I worked in the cold creek all day, swirling sand in my pan. At sunset, I spotted a tiny flake of gold no bigger than a grain of rice!"}, {"h": "Account 2", "t": "From a history book: During the California Gold Rush, miners used pans to wash gravel from streams. Heavy gold sank to the bottom of the pan while lighter sand washed away."}], "c": ["Why gold stays in the pan while sand washes out", "How cold the creek water felt", "How the miner felt when he found gold", "How big the miner's gold flake was"], "a": 0, "w": "Only the history book explains that gold is heavy and sinks. The miner shares his own experience."}, {"k": "c_two", "p": "How are the two texts different?", "x": [{"h": "Text 1", "t": "Dolphins are mammals that live in the ocean. They breathe air through a blowhole on top of their heads."}, {"h": "Text 2", "t": "Dolphins use clicking sounds to find food. The echoes that bounce back tell them where fish are."}], "c": ["Text 1 tells how dolphins breathe, and Text 2 tells how they find food.", "Text 1 is about sharks, and Text 2 is about dolphins.", "Both texts tell only how dolphins breathe.", "Text 1 tells how dolphins find food, and Text 2 tells how they breathe."], "a": 0, "w": "Both are about dolphins, but Text 1 explains breathing and Text 2 explains finding food."}, {"k": "c_two", "p": "What do both texts have in common?", "x": [{"h": "Text 1", "t": "Earth's moon has no air and no liquid water. Its surface is covered with gray dust and craters."}, {"h": "Text 2", "t": "Astronauts first walked on the moon in 1969. They brought moon rocks back to Earth for scientists to study."}], "c": ["Both give information about the moon.", "Both explain how craters form.", "Both describe how astronauts train.", "Both say the moon has water."], "a": 0, "w": "Text 1 describes the moon's surface, and Text 2 tells about visiting it. Both are about the moon."}, {"k": "c_two", "p": "Which sentence best summarizes both texts?", "x": [{"h": "Text 1", "t": "Recycling plastic bottles saves energy. It also keeps trash out of landfills."}, {"h": "Text 2", "t": "Not all plastic can be recycled. Using a refillable water bottle cuts down on plastic waste even more."}], "c": ["Recycling plastic helps, and using less plastic helps even more.", "All plastic bottles should go in the trash.", "Refillable bottles are hard to clean.", "Every kind of plastic can be recycled."], "a": 0, "w": "Text 1 says recycling helps. Text 2 says using less plastic helps even more. This sentence combines both."}, {"k": "c_two", "p": "What is one difference the texts show?", "x": [{"h": "Text 1", "t": "Tornadoes form over land during strong thunderstorms. Most are less than a mile wide."}, {"h": "Text 2", "t": "Hurricanes form over warm ocean water. They can be hundreds of miles wide."}], "c": ["Tornadoes form over land, but hurricanes form over warm ocean water.", "Tornadoes are wider than hurricanes.", "Both storms form only over oceans.", "Hurricanes are smaller than tornadoes."], "a": 0, "w": "Text 1 says tornadoes form over land. Text 2 says hurricanes form over warm ocean water."}, {"k": "c_two", "p": "What information is in Text 2 but not in Text 1?", "x": [{"h": "Text 1", "t": "Yellowstone became the first national park in 1872. It is famous for its geysers, like Old Faithful."}, {"h": "Text 2", "t": "Old Faithful erupts often, about every 60 to 110 minutes. Its spray of hot water can shoot more than 100 feet into the air."}], "c": ["how often Old Faithful erupts", "the year Yellowstone became a park", "that Yellowstone has geysers", "the name of a famous geyser"], "a": 0, "w": "Only Text 2 tells how often Old Faithful erupts. The other facts are in Text 1."}, {"k": "c_two", "p": "Which idea is in both texts?", "x": [{"h": "Text 1", "t": "Wolves live and hunt in packs. Working together helps them catch large animals like elk."}, {"h": "Text 2", "t": "Wolves howl to talk to their pack. A howl can tell other wolves where the pack is."}], "c": ["Wolves live in packs.", "Wolves hunt elk alone.", "Wolves are silent animals.", "Wolves live in the desert."], "a": 0, "w": "Both texts mention the wolf pack. Text 1 is about hunting and Text 2 is about howling."}, {"k": "c_two", "p": "How are the ideas in the two texts alike?", "x": [{"h": "Text 1", "t": "Long ago, people wrote with feather pens dipped in ink. The pens had to be dipped again every few words."}, {"h": "Text 2", "t": "Pencils became common in the 1800s. Mistakes could be erased, and no ink was needed."}], "c": ["Both tell about writing tools people used in the past.", "Both explain how ink is made.", "Both say pencils came before feather pens.", "Both describe computer keyboards."], "a": 0, "w": "Feather pens and pencils are both writing tools from the past."}, {"k": "c_two", "p": "How are the main ideas of the texts different?", "x": [{"h": "Text 1", "t": "Coral reefs are built by tiny animals called coral polyps. Reefs give shelter to many kinds of fish."}, {"h": "Text 2", "t": "Coral reefs are in danger. When ocean water gets too warm, corals can turn white and may die."}], "c": ["Text 1 tells what reefs are, and Text 2 tells about a danger to them.", "Text 1 tells about a danger, and Text 2 tells what reefs are.", "Both texts are only about fish.", "Both texts explain what polyps eat."], "a": 0, "w": "Text 1 explains what builds reefs and who lives there. Text 2 explains how warm water harms them."}, {"k": "c_two", "p": "Which is the best summary of what both texts say squirrels do with nuts?", "x": [{"h": "Text 1", "t": "In fall, squirrels bury nuts in many hiding spots. They dig them up to eat in winter."}, {"h": "Text 2", "t": "Squirrels forget where they buried some of their nuts. Those nuts can sprout into new trees."}], "c": ["They bury nuts to eat later, and forgotten nuts can grow into trees.", "They eat all their nuts right away.", "They plant trees on purpose.", "They bury nuts only in spring."], "a": 0, "w": "Text 1 tells why squirrels bury nuts. Text 2 tells what happens to the forgotten ones."}, {"k": "c_oral", "p": "How does the audiobook differ from the text?", "x": "Story text: \"Grandpa's voice was soft and slow as he told the tale.\"\nIn the audiobook, the reader speaks quickly and loudly when reading Grandpa's lines.", "c": ["The text says Grandpa speaks softly, but the reader speaks loudly.", "The audiobook matches the text exactly.", "The text says Grandpa speaks quickly.", "The audiobook leaves out Grandpa."], "a": 0, "w": "The text describes a soft, slow voice. A loud, fast reading does not match."}, {"k": "c_oral", "p": "Does the performance match the text?", "x": "Story text: \"Maya tiptoed across the creaky floor, holding her breath.\"\nIn the play, the actor playing Maya stomps across the stage, humming a tune.", "c": ["No, because the text says Maya moves quietly.", "Yes, because Maya hums in the text.", "Yes, because Maya stomps in the text.", "No, because the play leaves out Maya."], "a": 0, "w": "Tiptoeing and holding her breath are quiet actions. Stomping and humming are not."}, {"k": "c_oral", "p": "How does the illustration connect to the text?", "x": "Story text: \"The tiny town sat at the foot of a snowy mountain. Smoke curled from every chimney.\"\nIllustration: A small village sits below a tall peak covered in snow. Gray smoke rises from the rooftops.", "c": ["It shows the same details: the town, the snowy mountain and the smoke.", "It shows a beach instead of a mountain.", "It shows a big city with tall buildings.", "It shows the town in summer with no snow."], "a": 0, "w": "The picture matches all three details from the text: a small town, a snowy mountain and chimney smoke."}, {"k": "c_oral", "p": "Which part of the illustration does NOT match the text?", "x": "Story text: \"Jamal grinned from ear to ear when he saw his birthday cake.\"\nIllustration: Jamal stands next to a birthday cake, frowning with his arms crossed.", "c": ["Jamal's frowning face", "the birthday cake", "Jamal being in the picture", "Jamal standing by the cake"], "a": 0, "w": "Grinning from ear to ear means a huge smile. A frown does not match."}, {"k": "c_oral", "p": "How does the performance bring the stage directions to life?", "x": "Script: (The wind howls. LUCY pulls her coat tighter.)\nLUCY: I knew we should have stayed home!\nOn stage, sound effects of howling wind fill the theater, and the actor playing Lucy shivers and hugs her coat.", "c": ["It uses sound and movement to show the windy cold.", "It changes Lucy's words.", "It leaves out the wind.", "It moves the scene to a sunny beach."], "a": 0, "w": "The script says the wind howls and Lucy pulls her coat tight. The sounds and shivering show that."}, {"k": "c_oral", "p": "Why is the teacher's reading a good match for the text?", "x": "Story text: \"Rosa hugged her little brother. 'I'm proud of you,' she whispered.\"\nIn the read aloud, the teacher says Rosa's line in a soft, warm whisper.", "c": ["The text says Rosa whispered, so a soft voice fits.", "The text says Rosa shouted the line.", "The teacher changed Rosa's words.", "The text does not tell how Rosa spoke."], "a": 0, "w": "The word whispered tells how Rosa spoke. A soft, warm voice matches that."}, {"k": "c_oral", "p": "Which part of the illustration does not match the text?", "x": "Story text: \"Under the full moon, the owl perched on a bare branch.\"\nIllustration: A bright sun shines over a tree full of green leaves. An owl sits on one branch.", "c": ["the bright sun and green leaves", "the owl", "the branch", "the tree"], "a": 0, "w": "The text says it is night under a full moon and the branch is bare. The sun and leaves do not match."}, {"k": "c_oral", "p": "How does the actor show Ben's hidden feelings?", "x": "Story text: \"Ben was nervous, but he hid it with a big smile.\"\nIn the play, the actor playing Ben smiles widely, but his hands shake as he holds the microphone.", "c": ["His shaking hands show the nerves behind his smile.", "He tells the audience he is nervous.", "He frowns the whole time.", "He runs off the stage."], "a": 0, "w": "In a story, a narrator can tell feelings. On stage, the actor shows them with actions like shaking hands."}, {"k": "c_oral", "p": "Which detail in the movie is different from the story?", "x": "Story text: \"Mr. Lopez's bakery smelled of cinnamon. Rows of golden bread lined the shelves, and a cat napped by the oven.\"\nIn the movie, golden bread lines the shelves and a cat naps by the oven. The baker is a woman named Mrs. Kim.", "c": ["The baker is Mrs. Kim instead of Mr. Lopez.", "Golden bread is on the shelves.", "A cat naps by the oven.", "The scene takes place in a bakery."], "a": 0, "w": "The story says the bakery belongs to Mr. Lopez. The movie changes the baker to Mrs. Kim."}, {"k": "v_idiom", "p": "What does \"hit the books\" mean in this sentence?", "x": "Lucas has a big test tomorrow, so tonight he needs to hit the books.", "c": ["study hard", "punch his books", "stack his books", "sell his old books"], "a": 0, "w": "To hit the books means to study. Lucas needs to get ready for his big test."}, {"k": "v_idiom", "p": "Why did Ms. Ruiz play a name game?", "x": "On the first day of art club, Ms. Ruiz played a name game to break the ice.", "c": ["to help people feel comfortable talking", "to crack the frozen pond", "to end the club meeting early", "to stop an argument"], "a": 0, "w": "To break the ice means to help people relax and start talking when they first meet."}, {"k": "v_idiom", "p": "What lesson does this adage teach?", "x": "The early bird catches the worm.", "c": ["People who start early often do well.", "Birds only eat in the morning.", "Everyone should eat breakfast.", "Worms hide from birds at night."], "a": 0, "w": "The adage is not really about birds. It means getting an early start often leads to success."}, {"k": "v_idiom", "p": "What does Mom mean?", "x": "Sam was already planning how to spend the prize money, but the contest wasn't until Friday. Mom said, \"Don't count your chickens before they hatch.\"", "c": ["Don't plan on something before it happens.", "Chickens take a long time to hatch.", "Always count things carefully.", "We should buy more chickens."], "a": 0, "w": "Sam was planning to spend prize money he had not won yet. Mom is telling him to wait and see."}, {"k": "v_idiom", "p": "What did Jada do?", "x": "Jada let the cat out of the bag, so now Dad knows about his surprise party.", "c": ["She told a secret.", "She set a pet free.", "She ripped a gift bag.", "She forgot about the party."], "a": 0, "w": "To let the cat out of the bag means to tell a secret. Now the surprise is ruined."}, {"k": "v_idiom", "p": "Which situation best fits the adage \"Actions speak louder than words\"?", "c": ["Rosa rarely talks about helping, but she carries groceries for her neighbors every week.", "Leo talked loudly in the library.", "Mia whispered a secret to her friend.", "Sam gave a long speech about how much he likes recycling."], "a": 0, "w": "The adage means what you do matters more than what you say. Rosa shows she cares by helping."}, {"k": "v_idiom", "p": "Which idiom best completes the sentence?", "x": "Nora won first place at the science fair, and she was ______.", "c": ["over the moon", "down in the dumps", "under the weather", "in hot water"], "a": 0, "w": "Over the moon means very happy. That is how someone feels after winning first place."}, {"k": "v_idiom", "p": "What does the idiom tell you about the bike?", "x": "That shiny new bike costs an arm and a leg.", "c": ["It is very expensive.", "It hurts to ride.", "It needs new parts.", "It is made of metal."], "a": 0, "w": "Something that costs an arm and a leg costs a lot of money. No one really pays with body parts!"}, {"k": "v_idiom", "p": "What does the proverb \"Two heads are better than one\" mean?", "c": ["Working together can help solve a problem.", "People with big heads are smart.", "You should always think twice.", "Two people must agree on everything."], "a": 0, "w": "This proverb means two people sharing ideas can often solve a problem better than one person alone."}, {"k": "v_idiom", "p": "What happened to Theo?", "x": "Theo was in hot water after he forgot to feed the dog.", "c": ["He got in trouble.", "He took a bath.", "He felt very warm.", "He cooked dinner."], "a": 0, "w": "Being in hot water means being in trouble. Theo forgot an important job."}, {"k": "v_simile", "p": "Which sentence contains a metaphor?", "c": ["The stars were diamonds in the night sky.", "The stars were like diamonds in the sky.", "The stars were bright in the night sky.", "We looked at the stars after dinner."], "a": 0, "w": "A metaphor says one thing is another without like or as. The stars are called diamonds."}, {"k": "v_simile", "p": "Which phrase is a simile?", "x": "Carlos zipped down the hill on his sled like a rocket. The wind felt icy on his face.", "c": ["like a rocket", "down the hill", "on his sled", "icy on his face"], "a": 0, "w": "A simile compares using like or as. Carlos is compared to a rocket to show how fast he went."}, {"k": "v_simile", "p": "What does this simile tell you about Grandma's voice?", "x": "Grandma's voice was as sweet as honey when she sang us to sleep.", "c": ["It was kind and pleasant.", "It was sticky.", "It was very loud.", "It sounded like a bee."], "a": 0, "w": "Honey is sweet, so a voice as sweet as honey sounds kind and pleasant to hear."}, {"k": "v_simile", "p": "What does the metaphor tell you about the playground?", "x": "In July, the playground was an oven.", "c": ["It was very hot.", "It was used for baking.", "It was very crowded.", "It was closed for summer."], "a": 0, "w": "An oven is very hot inside. Calling the playground an oven shows how hot it felt in July."}, {"k": "v_simile", "p": "What two things does this metaphor compare?", "x": "Grandpa's hug was a warm blanket on a cold day.", "c": ["a hug and a blanket", "a blanket and a cold day", "Grandpa and a cold day", "a hug and Grandpa"], "a": 0, "w": "Grandpa's hug is called a warm blanket because it makes the speaker feel warm and cozy."}, {"k": "v_simile", "p": "Which choice best completes the simile?", "x": "The old dog moved as slowly as ______.", "c": ["a snail", "a cheetah", "a rabbit", "a jet"], "a": 0, "w": "Snails are known for moving slowly, so the old dog is being compared to a snail."}, {"k": "v_simile", "p": "What does the simile help you understand?", "x": "When the last bell rang, the students poured out of the room like water from a broken dam.", "c": ["The students left quickly, all at once.", "The students got very wet.", "The classroom was flooded.", "The students left one at a time."], "a": 0, "w": "Water rushing from a broken dam pours out fast. The students hurried out the same way."}, {"k": "v_simile", "p": "What does the writer mean?", "x": "My dad is a walking dictionary.", "c": ["Dad knows the meanings of many words.", "Dad carries a book everywhere.", "Dad likes to go on long walks.", "Dad talks very slowly."], "a": 0, "w": "A dictionary holds the meanings of words. Calling Dad a walking dictionary means he knows lots of words."}, {"k": "v_simile", "p": "Tap the word that tells you this is a simile.", "x": "The fog crept into town like a quiet cat.", "c": ["The", "fog", "crept", "into", "town", "like", "a", "quiet", "cat."], "a": 5, "t": "tap", "w": "Similes use like or as to compare. Here the fog is compared to a quiet cat."}, {"k": "v_simile", "p": "What kind of comparison is this?", "x": "The full moon was a silver coin in the sky.", "c": ["a metaphor", "a simile", "a rhyme", "a question"], "a": 0, "w": "It compares the moon to a coin without using like or as, so it is a metaphor."}, {"k": "v_figurative", "p": "Which sentence uses the word \"sank\" figuratively?", "c": ["My heart sank when I saw the broken vase.", "The rock sank to the bottom of the pond.", "The heavy boat sank in the storm.", "The cookie sank into my glass of milk."], "a": 0, "w": "A heart cannot really sink. My heart sank is figurative and means I felt sad and disappointed."}, {"k": "v_figurative", "p": "In which sentence is \"bright\" used literally?", "c": ["The lamp gave off a bright light.", "Ana is a bright student.", "Jon had a bright idea.", "Our team's future looks bright."], "a": 0, "w": "Literal words mean exactly what they say. The lamp really does give off strong light."}, {"k": "v_figurative", "p": "What does \"boiling mad\" mean?", "x": "Jamal was boiling mad when his block tower got knocked over.", "c": ["very angry", "very hot", "cooking soup", "feeling sick"], "a": 0, "w": "Jamal was not really boiling like water. Boiling mad is a figurative way to say very angry."}, {"k": "v_figurative", "p": "Why does the writer call the test a mountain?", "x": "The math test was a mountain I had to climb.", "c": ["to show the test felt very hard", "to show the test was outside", "to show the writer likes hiking", "to show the test was about rocks"], "a": 0, "w": "Climbing a mountain takes a lot of effort. The comparison shows the test felt hard."}, {"k": "v_figurative", "p": "What does Mr. Lee mean?", "x": "Mr. Lee said, \"Keep your eyes peeled for the bus.\"", "c": ["Watch carefully for the bus.", "Peel an orange for the bus.", "Close your eyes on the bus.", "Run to catch the bus."], "a": 0, "w": "Keep your eyes peeled is figurative. It means stay alert and watch carefully."}, {"k": "v_figurative", "p": "Which part of the passage is figurative?", "x": "Zoe was a busy bee all morning. She swept the floor, washed the dishes, and fed the fish.", "c": ["was a busy bee", "swept the floor", "washed the dishes", "fed the fish"], "a": 0, "w": "Zoe is not really a bee. Calling her a busy bee means she worked hard. The other parts tell real actions."}, {"k": "v_figurative", "p": "What does the saying \"Time flies when you're having fun\" mean?", "c": ["Time seems to pass quickly when you enjoy yourself.", "Clocks can grow wings.", "Fun things only last one minute.", "You should always watch the clock."], "a": 0, "w": "Time does not really fly. The phrase means fun times seem to go by fast."}, {"k": "v_figurative", "p": "What does this sentence mean?", "x": "The sad news hit Owen like a ton of bricks.", "c": ["The news surprised and upset Owen a lot.", "Bricks fell on Owen.", "Owen built a brick wall.", "Owen did not hear the news."], "a": 0, "w": "No bricks really fell. The figurative phrase shows how strongly the news hit Owen's feelings."}, {"k": "v_figurative", "p": "Which sentence uses \"cold\" figuratively?", "c": ["Ella gave me a cold stare when I took her seat.", "The lemonade was cold and sweet.", "Put on your coat because it is cold outside.", "The cold water made me shiver."], "a": 0, "w": "A stare has no temperature. A cold stare is figurative and means an unfriendly look."}, {"k": "v_figurative", "p": "What does the figurative language help you understand?", "x": "My little sister was a tornado in the kitchen. Flour and eggs were everywhere!", "c": ["The sister made a big mess quickly.", "There was a real storm in the kitchen.", "The sister was afraid of the weather.", "The sister cleaned up carefully."], "a": 0, "w": "A tornado tosses things everywhere. Calling her a tornado shows she made a fast, wild mess."}, {"k": "v_personif", "p": "Which line gives a human action to something that is not human?", "x": "The sun peeked over the hill.\nThe pond was flat and still.\nA robin hopped across the grass\nAnd sang upon the sill.", "c": ["The sun peeked over the hill.", "The pond was flat and still.", "A robin hopped across the grass", "And sang upon the sill."], "a": 0, "w": "People peek, but the sun cannot. Robins really do hop and sing, so those lines are not personification."}, {"k": "v_personif", "p": "What human actions does the poet give the alarm clock?", "x": "My alarm clock screams at seven.\nIt will not let me be.\nI hide it under my pillow,\nBut it keeps on shouting at me.", "c": ["screaming and shouting", "sleeping under a pillow", "ticking very softly", "ringing a little bell"], "a": 0, "w": "Clocks cannot scream or shout like people. The poet uses these words to show how loud and annoying the alarm is."}, {"k": "v_personif", "p": "Why does the poet say the car coughed and wheezed?", "x": "The tired old car coughed and wheezed\nAs it climbed up Maple Street.", "c": ["to show the old car was struggling", "to show the car had a cold", "to show the car was new and fast", "to tell the name of a street"], "a": 0, "w": "People cough and wheeze when they are tired or sick. Giving the car these actions shows it was old and working hard."}, {"k": "v_personif", "p": "Which line does NOT use personification?", "x": "The flowers danced in the breeze,\nThe moon smiled down at me,\nThe river hummed a song,\nThe rain fell all night long.", "c": ["The rain fell all night long.", "The flowers danced in the breeze.", "The moon smiled down at me.", "The river hummed a song."], "a": 0, "w": "Rain really does fall. Flowers cannot dance, the moon cannot smile, and rivers cannot hum like people."}, {"k": "v_personif", "p": "What does the poet suggest by saying the snowflakes whispered?", "x": "Snowflakes whispered secrets\nAs they drifted to the ground.", "c": ["The snow fell softly and quietly.", "The snow fell loudly and fast.", "The snow told secrets to children.", "The snow melted right away."], "a": 0, "w": "A whisper is very quiet. Saying snowflakes whispered shows how gently and silently they fell."}, {"k": "v_alliter", "p": "Which line uses alliteration?", "c": ["Big brown bears bounce on beds.", "The cat sat on the mat.", "A dog ran to the park.", "We ate lunch under a tree."], "a": 0, "w": "Alliteration repeats the same beginning consonant sound. Big, brown, bears, bounce, and beds all start with b."}, {"k": "v_alliter", "p": "Which line uses assonance by repeating the long e sound?", "c": ["Feed the sheep a green treat.", "Dan dug a ditch in the dirt.", "The fox jumped over a log.", "Pat packed a bag for camp."], "a": 0, "w": "Feed, sheep, green, and treat all have the long e sound. Repeating a vowel sound is called assonance."}, {"k": "v_alliter", "p": "Which beginning sound repeats in these lines?", "x": "Whirling, whistling, wild wind\nWhips the willow trees.", "c": ["the w sound", "the t sound", "the l sound", "the s sound"], "a": 0, "w": "Whirling, whistling, wild, wind, whips, and willow all begin with the w sound. That is alliteration."}, {"k": "v_alliter", "p": "Why might the poet use alliteration in these lines?", "x": "Patter, patter, pitter, plop,\nPuddles pop and raindrops drop.", "c": ["to make a fun, bouncy sound like rain", "to give facts about how rain forms", "to show that the rain has stopped", "to make the poem feel very sad"], "a": 0, "w": "The repeated p sounds are quick and bouncy, like raindrops hitting the ground. They make the poem fun to say aloud."}, {"k": "v_imagery", "p": "Which sentence uses the most descriptive language?", "c": ["Golden sunlight spilled across the wet grass.", "The sun came up in the morning.", "It was morning outside.", "We saw the sun from the yard."], "a": 0, "w": "Words like golden, spilled, and wet grass help you picture the scene clearly in your mind."}, {"k": "v_imagery", "p": "Which two senses does this sentence appeal to?", "x": "The popcorn crackled and popped, and a buttery smell filled the kitchen.", "c": ["hearing and smell", "sight and touch", "taste and touch", "sight and taste"], "a": 0, "w": "Crackled and popped are sounds you hear. The buttery smell is something you smell."}, {"k": "v_imagery", "p": "Which sense does this sentence mostly appeal to?", "x": "The hot sand burned my bare feet, so I raced to the cool, wet edge of the water.", "c": ["touch", "taste", "smell", "hearing"], "a": 0, "w": "Burning sand and cool, wet water are things you feel on your skin. That is the sense of touch."}, {"k": "v_imagery", "p": "Tap the word that helps you hear the leaves.", "x": "Dry leaves crunched under our boots.", "c": ["Dry", "leaves", "crunched", "under", "our", "boots."], "a": 2, "t": "tap", "w": "Crunched is a sound word. It helps you hear the dry leaves breaking under the boots."}, {"k": "v_imagery", "p": "What does the description help you imagine?", "x": "The lemonade was so sour that my lips puckered and my eyes squeezed shut.", "c": ["how sour the lemonade tasted", "how cold the lemonade was", "how sweet the lemonade tasted", "how the lemonade was made"], "a": 0, "w": "Puckered lips and squeezed eyes show what happens when you taste something very sour."}, {"k": "v_imagery", "p": "Which word best completes the sentence?", "x": "The ______ campfire popped and sent orange sparks into the night.", "c": ["crackling", "quiet", "frozen", "soggy"], "a": 0, "w": "A campfire that pops and sends out sparks is making a crackling sound. The word helps you hear the fire."}, {"k": "v_imagery", "p": "Which detail appeals to the sense of hearing?", "x": "Maya opened the barn door. Thin stripes of light fell across piles of yellow hay. Somewhere, a goat bleated.", "c": ["a goat bleated", "piles of yellow hay", "thin stripes of light", "Maya opened the door"], "a": 0, "w": "Bleated is the sound a goat makes, so you can hear it. The other details help you see the barn."}, {"k": "v_imagery", "p": "Which sentence gives the clearest picture of the storm?", "c": ["Black clouds rolled in, and fat raindrops slapped the windows.", "There was a big storm.", "It rained a lot that day.", "The weather was very bad."], "a": 0, "w": "Black clouds and fat raindrops slapping the windows help you see and hear the storm."}, {"k": "v_imagery", "p": "Which words appeal to the sense of smell?", "x": "Grandma's kitchen smelled of warm cinnamon bread, and the oven hummed softly.", "c": ["warm cinnamon bread", "the oven hummed", "Grandma's kitchen", "softly"], "a": 0, "w": "You can smell warm cinnamon bread. The oven humming is a sound, not a smell."}, {"k": "v_imagery", "p": "Why does the author include these details?", "x": "The ice cream melted down the cone and dripped onto my fingers in sticky pink drops.", "c": ["to help you picture and feel the melting ice cream", "to explain how ice cream is made", "to tell where to buy ice cream", "to show that the day was cold"], "a": 0, "w": "Details like dripped and sticky pink drops help you see and feel the ice cream melting."}, {"k": "v_context", "p": "What does \"fatigued\" mean?", "x": "The hikers felt fatigued, or very tired, after the long climb.", "c": ["very tired", "very excited", "very lost", "very cold"], "a": 0, "w": "The words or very tired come right after fatigued. That is a definition clue."}, {"k": "v_context", "p": "What are citrus fruits?", "x": "Mia loves citrus fruits, such as oranges, lemons, and limes.", "c": ["a group of juicy fruits like oranges", "fruits that grow underground", "fruits that are always dried", "fruits that are only red"], "a": 0, "w": "The example clue such as oranges, lemons, and limes shows what citrus fruits are."}, {"k": "v_context", "p": "What does \"timid\" mean?", "x": "The puppy was timid. It was shy and hid behind the couch whenever guests came over.", "c": ["shy and easily scared", "loud and playful", "hungry and tired", "brave and strong"], "a": 0, "w": "The next sentence restates the word. The puppy was shy and hid, so timid means shy and easily scared."}, {"k": "v_context", "p": "What does \"reserved\" mean in this sentence?", "x": "Unlike his brother, who is very talkative, Max is reserved.", "c": ["quiet", "noisy", "angry", "lazy"], "a": 0, "w": "Unlike tells you Max is the opposite of his talkative brother, so reserved means quiet."}, {"k": "v_context", "p": "Which word is a synonym for \"enormous\"?", "x": "The enormous whale was as long as a school bus.", "c": ["huge", "tiny", "gentle", "noisy"], "a": 0, "w": "A synonym means the same thing. A whale as big as a bus is huge, so enormous means huge."}, {"k": "v_context", "p": "What does \"famished\" mean?", "x": "Leah was famished. She hadn't eaten since breakfast, and her stomach growled all afternoon.", "c": ["very hungry", "very sleepy", "very full", "very happy"], "a": 0, "w": "Leah had not eaten since breakfast and her stomach growled. Those clues show famished means very hungry."}, {"k": "v_context", "p": "Which words help you know what \"knowledgeable\" means?", "x": "The museum guide was knowledgeable. She knew the answer to every question we asked.", "c": ["knew the answer to every question", "The museum guide", "we asked", "was"], "a": 0, "w": "Knowing the answer to every question shows the guide knows a lot. That is what knowledgeable means."}, {"k": "v_context", "p": "What does \"complex\" mean?", "x": "The first puzzle was simple, but the second puzzle was complex.", "c": ["having many hard parts", "very easy to do", "very short", "lots of fun"], "a": 0, "w": "The word but shows a contrast. The first puzzle was simple, so complex means the opposite: hard, with many parts."}, {"k": "v_context", "p": "What are rodents?", "x": "Many rodents, such as mice, squirrels, and beavers, have strong front teeth that never stop growing.", "c": ["a group of animals with strong front teeth", "animals that live only in the ocean", "very large animals", "a group of birds"], "a": 0, "w": "The examples mice, squirrels, and beavers, plus the clue about strong front teeth, tell you what rodents are."}, {"k": "v_context", "p": "Which word is an antonym for \"fragile\"?", "x": "Wrap the fragile glass bowl in paper so it does not break.", "c": ["sturdy", "delicate", "breakable", "shiny"], "a": 0, "w": "The bowl could break, so fragile means easy to break. An antonym is the opposite, so sturdy is correct."}, {"k": "v_domain", "p": "What is photosynthesis?", "x": "Plants make their own food through photosynthesis. They use sunlight, water, and carbon dioxide to make sugar.", "c": ["the way plants use sunlight to make food", "the way animals find water", "the way rain falls from clouds", "the way seeds travel in the wind"], "a": 0, "w": "The second sentence explains that plants use sunlight, water, and carbon dioxide to make sugar, which is their food."}, {"k": "v_domain", "p": "Using the glossary, what formed the Grand Canyon?", "x": "Glossary: erosion, the wearing away of rock and soil by wind, water, or ice\n\nThe Grand Canyon formed over millions of years through erosion by the Colorado River.", "c": ["water slowly wearing away rock", "a giant earthquake", "people digging for gold", "a volcano erupting"], "a": 0, "w": "The glossary says erosion is the wearing away of rock. The river's water wore away rock to form the canyon."}, {"k": "v_domain", "p": "What does \"colony\" mean in this passage?", "x": "Jamestown, built in 1607, was the first lasting English colony in North America. The settlers there still had to follow the laws of the king of England.", "c": ["a settlement ruled by a faraway country", "a big city with its own king", "a ship that crossed the ocean", "a farm that grows tobacco"], "a": 0, "w": "The settlers lived in North America but followed the king of England. A colony is ruled by a faraway country."}, {"k": "v_domain", "p": "What is a prototype?", "x": "Before building the final robot, the team made a prototype out of cardboard to test their ideas.", "c": ["an early model used to test ideas", "the final, finished robot", "a set of written directions", "a prize for the best robot"], "a": 0, "w": "The team built the cardboard version before the final robot to test ideas. That early test model is a prototype."}, {"k": "v_domain", "p": "What does \"analyze\" mean?", "x": "Our teacher asked us to analyze the poem by looking closely at each line and thinking about what it means.", "c": ["to study something closely, part by part", "to read something very quickly", "to copy something word for word", "to draw a picture of something"], "a": 0, "w": "Looking closely at each line and thinking about it is what it means to analyze."}, {"k": "v_domain", "p": "Based on the heading and text, what is a habitat?", "x": "Where Polar Bears Live\n\nThe Arctic is the polar bear's habitat. There, it finds sea ice to walk on, seals to eat, and cold water to swim in.", "c": ["the place where an animal lives and finds what it needs", "the food an animal likes to eat", "the way an animal swims", "the season when an animal sleeps"], "a": 0, "w": "The heading says Where Polar Bears Live. The text lists what the bear finds there, so a habitat is an animal's natural home."}, {"k": "v_domain", "p": "What happens when water evaporates?", "x": "When the sun heats a puddle, the water slowly evaporates. It turns into water vapor and rises into the air.", "c": ["It changes from a liquid into a gas.", "It freezes into solid ice.", "It soaks into the ground.", "It falls from the sky as rain."], "a": 0, "w": "The text says the water turns into water vapor and rises into the air. Water vapor is a gas."}, {"k": "v_domain", "p": "What is a predator?", "x": "The hawk is a predator. It hunts and eats mice, snakes, and rabbits.", "c": ["an animal that hunts other animals for food", "an animal that eats only plants", "an animal that sleeps all winter", "an animal that lives in a tree"], "a": 0, "w": "The hawk hunts and eats mice, snakes, and rabbits. An animal that hunts other animals for food is a predator."}, {"k": "v_domain", "p": "What does \"summarize\" mean?", "x": "After we read the article, Ms. Park asked us to summarize it in three sentences, telling only the most important ideas.", "c": ["to retell only the most important ideas", "to guess what will happen next", "to copy every sentence", "to draw a picture of the story"], "a": 0, "w": "The sentence says to tell only the most important ideas in three sentences. That is what it means to summarize."}, {"k": "v_domain", "p": "What does \"renewable\" mean?", "x": "Wind and sunlight are renewable energy sources. Nature keeps making more of them, so they will not run out.", "c": ["able to be replaced by nature so it won't run out", "very expensive to buy", "found deep underground", "used only at night"], "a": 0, "w": "The text says wind and sunlight will not run out. Renewable energy comes from sources nature keeps replacing."}, {"k": "v_multi", "p": "What does \"file\" mean in this sentence?", "x": "Please file your papers in the green folder.", "c": ["to put in order for keeping", "a tool for smoothing nails", "a line of people", "to walk in a line"], "a": 0, "w": "Papers go into a folder to be kept in order. Here, file means to put papers away neatly."}, {"k": "v_multi", "p": "What does \"batter\" mean in this sentence?", "x": "The batter hit the ball over the fence.", "c": ["the player whose turn it is to hit", "a mix used to make pancakes", "to hit something again and again", "a box that holds baseballs"], "a": 0, "w": "The batter hit the ball over the fence, so here batter means the baseball player who hits."}, {"k": "v_multi", "p": "In which sentence does \"bark\" mean the outside covering of a tree?", "c": ["The bark on the old oak was rough and gray.", "Our dog likes to bark at the mail truck.", "I heard a loud bark from next door.", "Seals bark when they want food."], "a": 0, "w": "Rough, gray, and old oak are clues that bark means the outer covering of a tree."}, {"k": "v_multi", "p": "What does \"ring\" mean in this sentence?", "x": "The ring of the phone woke the baby from her nap.", "c": ["the sound a bell or phone makes", "a piece of jewelry for a finger", "a circle shape", "a place where boxers fight"], "a": 0, "w": "A phone makes a sound that can wake a baby. Here, ring means that sound."}, {"k": "v_multi", "p": "What does \"scale\" mean in this sentence?", "x": "The scale showed that my backpack weighed eight pounds.", "c": ["a tool for weighing things", "a hard plate on a fish's skin", "a set of musical notes", "to climb up something"], "a": 0, "w": "The scale showed how much the backpack weighed, so here it means a tool for weighing."}, {"k": "v_precise", "p": "Which word best completes the sentence?", "x": "\"I... I didn't break it,\" Leo ______, his voice shaking.", "c": ["stammered", "shouted", "giggled", "announced"], "a": 0, "w": "Stammered means spoke with pauses or repeated sounds because of nerves. Leo's shaking voice is a clue."}, {"k": "v_precise", "p": "Which word could best replace \"walked\" to show how Ava felt?", "x": "Ava walked home after losing the game, dragging her feet.", "c": ["trudged", "skipped", "raced", "danced"], "a": 0, "w": "Trudged means walked slowly and heavily. Dragging her feet after losing shows Ava was sad and tired."}, {"k": "v_precise", "p": "What does \"whined\" tell you about how Ben spoke?", "x": "\"But I don't want to clean my room,\" Ben whined.", "c": ["He complained in an unhappy voice.", "He spoke in a proud voice.", "He whispered a secret.", "He sang a cheerful song."], "a": 0, "w": "Whined means complained in a high, unhappy voice. Ben did not want to clean his room."}, {"k": "v_precise", "p": "Which word shows the strongest feeling of happiness?", "c": ["thrilled", "okay", "fine", "calm"], "a": 0, "w": "Thrilled means extremely happy and excited. Okay, fine, and calm show much weaker feelings."}, {"k": "v_precise", "p": "What does \"quizzed\" mean in this sentence?", "x": "Before the test, Dad quizzed me on my spelling words.", "c": ["asked questions to check what I knew", "gave me a prize for trying", "spelled the words for me", "told me to stop studying"], "a": 0, "w": "Quizzed means asked questions to test someone. Dad was checking how well I knew my words."}, {"k": "v_precise", "p": "How is \"gobbled\" different from \"ate\"?", "x": "Max gobbled his sandwich.", "c": ["Gobbled means ate quickly and greedily.", "Gobbled means ate very slowly.", "Gobbled means ate only a little.", "Gobbled means did not eat at all."], "a": 0, "w": "Ate is a plain word. Gobbled is more precise because it shows Max ate fast and in big bites."}, {"k": "v_precise", "p": "Which word best completes the sentence?", "x": "The kitten ______ under the bed when the thunder boomed.", "c": ["cowered", "pranced", "strutted", "lounged"], "a": 0, "w": "Cowered means crouched down in fear. Hiding under the bed during loud thunder shows the kitten was scared."}, {"k": "v_precise", "p": "Which word best describes how Nina felt?", "x": "Nina had practiced for weeks. But when she saw the huge crowd, her hands shook and her stomach flipped.", "c": ["nervous", "bored", "furious", "sleepy"], "a": 0, "w": "Shaking hands and a flipping stomach before facing a big crowd show Nina felt nervous."}, {"k": "v_precise", "p": "Which sentence uses the most precise verb?", "c": ["The squirrel scampered up the tree.", "The squirrel went up the tree.", "The squirrel moved up the tree.", "The squirrel got up the tree."], "a": 0, "w": "Scampered shows the squirrel ran up quickly and lightly. Went, moved, and got are plain verbs."}, {"k": "v_precise", "p": "Tap the word that shows how Grandpa felt.", "x": "Grandpa was delighted when we came to visit.", "c": ["Grandpa", "was", "delighted", "when", "we", "came", "to", "visit."], "a": 2, "t": "tap", "w": "Delighted is a precise feeling word. It means very pleased and happy."}, {"k": "v_allusion", "p": "What does \"Herculean task\" mean?", "x": "Cleaning up the whole park after the storm was a Herculean task.", "c": ["a job that takes great strength and effort", "a job that is quick and easy", "a job only one person may do", "a job done in the dark"], "a": 0, "w": "Hercules was a hero in myths known for his great strength. A Herculean task needs huge effort."}, {"k": "v_allusion", "p": "What does Ms. Kim worry might happen?", "x": "Ms. Kim said that letting the class vote on every rule might open a Pandora's box.", "c": ["It could cause lots of new problems.", "It could give everyone a gift.", "It could solve every problem.", "It could help keep a secret."], "a": 0, "w": "In the myth, Pandora opened a box and let troubles out into the world. Opening a Pandora's box means causing many problems."}, {"k": "v_allusion", "p": "What does \"Achilles' heel\" mean in this sentence?", "x": "Math is easy for Dev, but spelling is his Achilles' heel.", "c": ["a weak spot", "a sore foot", "a fast runner", "a favorite subject"], "a": 0, "w": "In myths, the hero Achilles could only be hurt on his heel. An Achilles' heel is someone's weak spot."}, {"k": "v_allusion", "p": "What does it mean to have \"the Midas touch\"?", "x": "Everything Aunt Rosa plants grows big and healthy. She has the Midas touch in the garden.", "c": ["to be successful at what you do", "to turn things into real gold", "to have very cold hands", "to break things by touching them"], "a": 0, "w": "In the myth, King Midas turned everything he touched into gold. Having the Midas touch means things you try turn out well."}, {"k": "v_allusion", "p": "What does \"odyssey\" mean in this sentence?", "x": "Our trip to Grandma's house turned into an odyssey, with a flat tire, a snowstorm, and a missed train.", "c": ["a long trip full of adventures", "a short, easy ride", "a trip that was canceled", "a quiet day at home"], "a": 0, "w": "In Greek myths, Odysseus had many adventures on his long trip home. An odyssey is a long, eventful journey."}, {"k": "v_allusion", "p": "What is a mentor?", "x": "When Kai joined the chess club, an older student became his mentor and taught him new moves.", "c": ["a wise, trusted guide", "a new club member", "a chess piece", "a strict judge"], "a": 0, "w": "In a Greek myth, Mentor was a trusted friend who gave advice. A mentor is someone who guides and teaches you."}, {"k": "v_allusion", "p": "What is an atlas?", "x": "Atlas was a giant in Greek myths who held up the sky on his shoulders. Today, his name is used for a book that holds the whole world in its pages.", "c": ["a book of maps", "a book of word meanings", "a book of myths", "a book of poems"], "a": 0, "w": "Atlas held up the sky in the myths. Today his name is used for a book of maps, which shows the whole world."}, {"k": "v_allusion", "p": "Which word comes from Ceres's name?", "x": "Ceres was the Roman goddess of grain and farming.", "c": ["cereal", "center", "circle", "serious"], "a": 0, "w": "Cereal comes from Ceres, the goddess of grain. Many cereals are made from grains like wheat, oats, and corn."}]);
const TOPICS = ["", "", "", "", "", "", "", "", "", ""];
/* each program lists the skills it teaches each week; the spiral engine does the rest */
const PROGRAMS = {"bnat": {"n": "Benchmark Advance 2022 or 2026", "short": "Benchmark 2022/2026", "units": [{"topic": "", "weeks": [{"P": ["p_longa"], "G": ["g_prep", "g_adjorder"], "W": ["w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_pov"], "V": ["v_idiom", "v_simile"]}, {"P": ["p_longe"], "G": ["g_frag"], "W": ["w_prompt", "w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_summ", "c_pov", "c_integrate"], "V": ["v_simile"]}, {"P": ["p_longo"], "G": ["g_prep", "g_frag", "g_adjorder"], "W": ["w_topic", "w_details", "w_end", "w_revise", "w_edit"], "C": ["c_pov", "c_comptheme", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_longi"], "G": ["g_words", "g_prep", "g_commas"], "W": ["w_sources", "w_evidence", "w_opinion", "w_end"], "C": ["c_infer", "c_summ", "c_story", "c_oral"], "V": ["v_precise"]}, {"P": ["p_longu"], "G": ["g_modal"], "W": ["w_prompt", "w_reasons", "w_evidence", "w_opinion", "w_organize"], "C": ["c_infer", "c_summ", "c_story", "c_oral", "c_comptheme"], "V": ["v_precise"]}, {"P": ["p_closed"], "G": ["g_words", "g_sva", "g_pronante"], "W": ["w_opinion", "w_evidence", "w_end", "w_vocab", "w_edit"], "C": ["c_oral", "c_summ", "c_comptheme", "c_poetry"], "V": ["v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_open"], "G": ["g_modal"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_important", "c_structure", "c_visual", "c_summ", "c_infer"], "V": ["v_context"]}, {"P": ["p_vteam"], "G": ["g_progressive"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_important", "c_main", "c_structure", "c_visual", "c_integrate"], "V": ["v_context"]}, {"P": ["p_vowelr"], "G": ["g_quote"], "W": ["w_fluency", "w_vocab", "w_edit", "w_visual"], "C": ["c_summ", "c_infer", "c_integrate", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_compound"], "G": ["g_progressive"], "W": ["w_prompt", "w_narrchar"], "C": ["c_askq", "c_pov", "c_infer"], "V": ["v_context"]}, {"P": ["p_vce"], "G": ["g_confused"], "W": ["w_prompt", "w_narrchar", "w_seq", "w_organize"], "C": ["c_askq", "c_summ", "c_infer", "c_pov"], "V": ["v_simile"]}, {"P": ["p_cle"], "G": ["g_confused", "g_prep"], "W": ["w_dialogue", "w_seq", "w_revise", "w_edit"], "C": ["c_pov", "c_infer", "c_story", "c_comptheme", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_softcg"], "G": ["g_progressive"], "W": ["w_opinion", "w_credible", "w_sources", "w_organize"], "C": ["c_infer", "c_structure", "c_important", "c_reasons"], "V": ["v_domain"]}, {"P": ["p_aror"], "G": ["g_reladv"], "W": ["w_opinion", "w_reasons", "w_link", "w_end"], "C": ["c_infer", "c_authpov", "c_summ", "c_structure", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_erirur"], "G": ["g_relpron"], "W": ["w_vocab", "w_reasons", "w_revise", "w_edit"], "C": ["c_important", "c_structure", "c_reasons", "c_integrate", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_advsuf"], "G": ["g_modal", "g_punceffect", "g_suffix"], "W": ["w_prompt", "w_evidence", "w_revise", "w_edit"], "C": ["c_story", "c_theme", "c_summ", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_oo"], "G": ["g_punceffect"], "W": ["w_prompt", "w_evidence", "w_revise", "w_edit"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme"], "V": ["v_allusion"]}, {"P": ["p_adjsuf"], "G": ["g_reladv", "g_suffix"], "W": ["w_prompt", "w_opinion", "w_evidence", "w_revise", "w_edit"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme", "c_poetry"], "V": ["v_allusion"]}]}, {"topic": "", "weeks": [{"P": ["p_ouoi"], "G": ["g_caps"], "W": ["w_histfic", "w_organize"], "C": ["c_structure", "c_visual", "c_reasons"], "V": ["v_context"]}, {"P": ["p_prefix1"], "G": ["g_prep"], "W": ["w_narrchar", "w_dialogue", "w_narrend"], "C": ["c_structure", "c_infer", "c_visual", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_homophone"], "G": ["g_compcomma", "g_words"], "W": ["w_seq", "w_sensory", "w_edit", "w_vocab"], "C": ["c_structure", "c_reasons", "c_integrate", "c_poetry", "c_theme"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_negpre"], "G": ["g_prep"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_structure", "c_visual", "c_accounts"], "V": ["v_figurative"]}, {"P": ["p_roots1"], "G": ["g_frag", "g_runon"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_summ", "c_structure", "c_infer", "c_integrate"], "V": ["v_multi"]}, {"P": ["p_aw"], "G": ["g_compcomma"], "W": ["w_fluency", "w_vocab", "w_edit", "w_formal", "w_visual"], "C": ["c_visual", "c_infer", "c_accounts", "c_poetry", "c_theme"], "V": ["v_personif"]}]}, {"topic": "", "weeks": [{"P": ["p_nounsuf"], "G": ["g_caps"], "W": ["w_present", "w_sources", "w_visual"], "C": ["c_structure", "c_reasons", "c_poetry", "c_integrate"], "V": ["v_personif"]}, {"P": ["p_roots2"], "G": ["g_words"], "W": ["w_topic", "w_details", "w_end", "w_visual"], "C": ["c_main", "c_structure", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_air"], "G": ["g_sva", "g_pronante"], "W": ["w_visual", "w_present"], "C": ["c_theme", "c_poetry", "c_integrate"], "V": ["v_figurative", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_endings"], "G": ["g_progressive"], "W": ["w_cinquain"], "C": ["c_reasons", "c_visual", "c_connect"], "V": ["v_domain"]}, {"P": ["p_schwa"], "G": ["g_adjorder"], "W": ["w_cinquain", "w_vocab", "w_revise", "w_edit"], "C": ["c_main", "c_visual", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_roots3"], "G": ["g_words"], "W": ["w_kinds"], "C": ["c_connect", "c_reasons", "c_integrate", "c_poetry"], "V": ["v_domain"]}]}]}, "bfl": {"n": "Benchmark Advance Florida 2026", "short": "Benchmark Florida 2026", "units": [{"topic": "", "weeks": [{"P": ["p_longa"], "G": ["g_prep", "g_modifiers", "g_adjorder"], "W": ["w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_pov"], "V": ["v_idiom", "v_simile"]}, {"P": ["p_longe"], "G": ["g_frag", "g_runon"], "W": ["w_prompt", "w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_summ", "c_authpov"], "V": ["v_simile"]}, {"P": ["p_longo"], "G": ["g_prep", "g_frag", "g_runon", "g_modifiers"], "W": ["w_topic", "w_details", "w_end", "w_revise", "w_edit"], "C": ["c_story", "c_theme", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_longi"], "G": ["g_conj"], "W": ["w_sources", "w_opinion", "w_evidence", "w_end"], "C": ["c_infer", "c_summ", "c_story"], "V": ["v_imagery"]}, {"P": ["p_longu"], "G": ["g_modal", "g_shifts"], "W": ["w_prompt", "w_reasons", "w_evidence", "w_opinion", "w_organize"], "C": ["c_infer", "c_summ", "c_story", "c_theme"], "V": ["v_context"]}, {"P": ["p_closed"], "G": ["g_pronouns", "g_svaint", "g_sva", "g_pronante"], "W": ["w_opinion", "w_evidence", "w_end", "w_vocab", "w_edit"], "C": ["c_story", "c_summ", "c_comptheme", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_open"], "G": ["g_modal"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_important", "c_structure", "c_features", "c_summ", "c_story"], "V": ["v_context"]}, {"P": ["p_vteam"], "G": ["g_progressive", "g_verbals"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_important", "c_main", "c_structure", "c_features", "c_two"], "V": ["v_context"]}, {"P": ["p_vowelr"], "G": ["g_quote", "g_shifts"], "W": ["w_fluency", "w_vocab", "w_edit", "w_visual"], "C": ["c_summ", "c_infer", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_compound"], "G": ["g_progressive", "g_svaint"], "W": ["w_prompt", "w_narrchar"], "C": ["c_askq", "c_pov", "c_infer"], "V": ["v_context"]}, {"P": ["p_vce"], "G": ["g_pronouns", "g_confused"], "W": ["w_prompt", "w_narrchar", "w_seq", "w_organize"], "C": ["c_askq", "c_summ", "c_infer", "c_pov", "c_theme"], "V": ["v_figurative"]}, {"P": ["p_cle"], "G": ["g_svaint", "g_prep"], "W": ["w_dialogue", "w_seq", "w_fluency", "w_edit"], "C": ["c_pov", "c_story", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_softcg"], "G": ["g_verbals", "g_progressive"], "W": ["w_opinion", "w_credible", "w_sources", "w_organize"], "C": ["c_infer", "c_structure", "c_important", "c_authpov", "c_reasons"], "V": ["v_domain"]}, {"P": ["p_aror"], "G": ["g_appos", "g_clauses", "g_conj", "g_reladv"], "W": ["w_opinion", "w_reasons", "w_link", "w_end"], "C": ["c_infer", "c_authpov", "c_summ", "c_structure", "c_features"], "V": ["v_domain"]}, {"P": ["p_erirur"], "G": ["g_frag", "g_runon", "g_shifts", "g_progressive", "g_relpron"], "W": ["w_vocab", "w_reasons", "w_edit"], "C": ["c_important", "c_structure", "c_reasons", "c_main", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_advsuf"], "G": ["g_modal"], "W": ["w_prompt", "w_evidence", "w_revise", "w_edit"], "C": ["c_story", "c_theme", "c_summ", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_oo"], "G": ["g_punceffect"], "W": ["w_prompt", "w_evidence", "w_revise", "w_edit"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_adjsuf"], "G": ["g_clauses", "g_reladv"], "W": ["w_prompt", "w_opinion", "w_evidence", "w_revise", "w_edit"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_ouoi"], "G": ["g_caps", "g_appos", "g_clauses"], "W": ["w_histfic", "w_organize"], "C": ["c_authpov", "c_main", "c_reasons"], "V": ["v_context"]}, {"P": ["p_prefix1"], "G": ["g_quote", "g_prep"], "W": ["w_narrchar", "w_dialogue", "w_narrend"], "C": ["c_authpov", "c_main", "c_features", "c_accounts"], "V": ["v_context"]}, {"P": ["p_homophone"], "G": ["g_appos", "g_clauses", "g_commas", "g_conj", "g_compcomma"], "W": ["w_seq", "w_sensory", "w_edit", "w_vocab"], "C": ["c_features", "c_reasons", "c_accounts", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_negpre"], "G": ["g_prep"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_structure", "c_features", "c_accounts"], "V": ["v_figurative"]}, {"P": ["p_roots1"], "G": ["g_frag", "g_runon"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_summ", "c_structure", "c_main"], "V": ["v_multi"]}, {"P": ["p_aw"], "G": ["g_compcomma", "g_conj", "g_possess"], "W": ["w_fluency", "w_vocab", "w_edit", "w_formal", "w_visual"], "C": ["c_accounts", "c_main", "c_summ", "c_poetry", "c_theme"], "V": ["v_personif"]}]}, {"topic": "", "weeks": [{"P": ["p_nounsuf"], "G": ["g_caps"], "W": ["w_present", "w_sources", "w_visual"], "C": ["c_authpov", "c_reasons", "c_poetry", "c_two"], "V": ["v_personif"]}, {"P": ["p_roots2"], "G": ["g_words"], "W": ["w_topic", "w_details", "w_end", "w_visual"], "C": ["c_main", "c_summ", "c_features", "c_reasons"], "V": ["v_domain"]}, {"P": ["p_air"], "G": ["g_pronouns", "g_sva"], "W": ["w_visual", "w_present"], "C": ["c_theme", "c_poetry", "c_summ"], "V": ["v_figurative", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_endings"], "G": ["g_progressive"], "W": ["w_cinquain"], "C": ["c_reasons", "c_features", "c_summ"], "V": ["v_domain"]}, {"P": ["p_schwa"], "G": ["g_modifiers"], "W": ["w_cinquain", "w_vocab", "w_revise", "w_edit"], "C": ["c_main", "c_features", "c_reasons", "c_two"], "V": ["v_domain"]}, {"P": ["p_roots3"], "G": ["g_words"], "W": ["w_kinds"], "C": ["c_main", "c_reasons", "c_summ", "c_poetry"], "V": ["v_figurative"]}]}]}, "any": {"n": "Any curriculum (a typical grade 4 order)", "short": "Grade 4 order", "units": [{"topic": "", "weeks": [{"P": ["p_longa"], "G": ["g_prep", "g_adjorder"], "W": ["w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_pov"], "V": ["v_idiom", "v_simile"]}, {"P": ["p_longe"], "G": ["g_frag"], "W": ["w_prompt", "w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_summ", "c_pov", "c_integrate"], "V": ["v_simile"]}, {"P": ["p_longo"], "G": ["g_prep", "g_frag", "g_adjorder"], "W": ["w_topic", "w_details", "w_end", "w_revise", "w_edit"], "C": ["c_pov", "c_comptheme", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_longi"], "G": ["g_words", "g_prep", "g_commas"], "W": ["w_sources", "w_evidence", "w_opinion", "w_end"], "C": ["c_infer", "c_summ", "c_story", "c_oral"], "V": ["v_precise"]}, {"P": ["p_longu"], "G": ["g_modal"], "W": ["w_prompt", "w_reasons", "w_evidence", "w_opinion", "w_organize"], "C": ["c_infer", "c_summ", "c_story", "c_oral", "c_comptheme"], "V": ["v_precise"]}, {"P": ["p_closed"], "G": ["g_words", "g_sva", "g_pronante"], "W": ["w_opinion", "w_evidence", "w_end", "w_vocab", "w_edit"], "C": ["c_oral", "c_summ", "c_comptheme", "c_poetry"], "V": ["v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_open"], "G": ["g_modal"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_important", "c_structure", "c_visual", "c_summ", "c_infer"], "V": ["v_context"]}, {"P": ["p_vteam"], "G": ["g_progressive"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_important", "c_main", "c_structure", "c_visual", "c_integrate"], "V": ["v_context"]}, {"P": ["p_vowelr"], "G": ["g_quote"], "W": ["w_fluency", "w_vocab", "w_edit", "w_visual"], "C": ["c_summ", "c_infer", "c_integrate", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_compound"], "G": ["g_progressive"], "W": ["w_prompt", "w_narrchar"], "C": ["c_askq", "c_pov", "c_infer"], "V": ["v_context"]}, {"P": ["p_vce"], "G": ["g_confused"], "W": ["w_prompt", "w_narrchar", "w_seq", "w_organize"], "C": ["c_askq", "c_summ", "c_infer", "c_pov"], "V": ["v_simile"]}, {"P": ["p_cle"], "G": ["g_confused", "g_prep"], "W": ["w_dialogue", "w_seq", "w_revise", "w_edit"], "C": ["c_pov", "c_infer", "c_story", "c_comptheme", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_softcg"], "G": ["g_progressive"], "W": ["w_opinion", "w_credible", "w_sources", "w_organize"], "C": ["c_infer", "c_structure", "c_important", "c_reasons"], "V": ["v_domain"]}, {"P": ["p_aror"], "G": ["g_reladv"], "W": ["w_opinion", "w_reasons", "w_link", "w_end"], "C": ["c_infer", "c_authpov", "c_summ", "c_structure", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_erirur"], "G": ["g_relpron"], "W": ["w_vocab", "w_reasons", "w_revise", "w_edit"], "C": ["c_important", "c_structure", "c_reasons", "c_integrate", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_advsuf"], "G": ["g_modal", "g_punceffect", "g_suffix"], "W": ["w_prompt", "w_evidence", "w_revise", "w_edit"], "C": ["c_story", "c_theme", "c_summ", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_oo"], "G": ["g_punceffect"], "W": ["w_prompt", "w_evidence", "w_revise", "w_edit"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme"], "V": ["v_allusion"]}, {"P": ["p_adjsuf"], "G": ["g_reladv", "g_suffix"], "W": ["w_prompt", "w_opinion", "w_evidence", "w_revise", "w_edit"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme", "c_poetry"], "V": ["v_allusion"]}]}, {"topic": "", "weeks": [{"P": ["p_ouoi"], "G": ["g_caps"], "W": ["w_histfic", "w_organize"], "C": ["c_structure", "c_visual", "c_reasons"], "V": ["v_context"]}, {"P": ["p_prefix1"], "G": ["g_prep"], "W": ["w_narrchar", "w_dialogue", "w_narrend"], "C": ["c_structure", "c_infer", "c_visual", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_homophone"], "G": ["g_compcomma", "g_words"], "W": ["w_seq", "w_sensory", "w_edit", "w_vocab"], "C": ["c_structure", "c_reasons", "c_integrate", "c_poetry", "c_theme"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_negpre"], "G": ["g_prep"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_structure", "c_visual", "c_accounts"], "V": ["v_figurative"]}, {"P": ["p_roots1"], "G": ["g_frag", "g_runon"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_summ", "c_structure", "c_infer", "c_integrate"], "V": ["v_multi"]}, {"P": ["p_aw"], "G": ["g_compcomma"], "W": ["w_fluency", "w_vocab", "w_edit", "w_formal", "w_visual"], "C": ["c_visual", "c_infer", "c_accounts", "c_poetry", "c_theme"], "V": ["v_personif"]}]}, {"topic": "", "weeks": [{"P": ["p_nounsuf"], "G": ["g_caps"], "W": ["w_present", "w_sources", "w_visual"], "C": ["c_structure", "c_reasons", "c_poetry", "c_integrate"], "V": ["v_personif"]}, {"P": ["p_roots2"], "G": ["g_words"], "W": ["w_topic", "w_details", "w_end", "w_visual"], "C": ["c_main", "c_structure", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_air"], "G": ["g_sva", "g_pronante"], "W": ["w_visual", "w_present"], "C": ["c_theme", "c_poetry", "c_integrate"], "V": ["v_figurative", "v_alliter"]}]}, {"topic": "", "weeks": [{"P": ["p_endings"], "G": ["g_progressive"], "W": ["w_cinquain"], "C": ["c_reasons", "c_visual", "c_connect"], "V": ["v_domain"]}, {"P": ["p_schwa"], "G": ["g_adjorder"], "W": ["w_cinquain", "w_vocab", "w_revise", "w_edit"], "C": ["c_main", "c_visual", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_roots3"], "G": ["g_words"], "W": ["w_kinds"], "C": ["c_connect", "c_reasons", "c_integrate", "c_poetry"], "V": ["v_domain"]}]}]}};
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
