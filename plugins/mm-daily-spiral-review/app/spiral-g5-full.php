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
const GRADE = 5;
/* Daily Spiral Review content, Grade 5. All passages and questions are original. */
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
  "n": "Short vowel syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_long": {
  "n": "Long vowel syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_erirur": {
  "n": "r controlled er, ir, ur",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_arorair": {
  "n": "r controlled air, are, ar, or, our, ore",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_closed": {
  "n": "Closed syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_open": {
  "n": "Open syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_vowelr": {
  "n": "Vowel r syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_vteam": {
  "n": "Vowel team syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_cle": {
  "n": "Consonant le syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_vce": {
  "n": "VCe syllables",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_homograph": {
  "n": "Homographs",
  "ccss": [
   "L.5.5c",
   "Use the relationship between particular words (e.g., synonyms, antonyms, homographs) to better understand each of the words."
  ],
  "best": [
   "ELA.5.V.1.3",
   "Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."
  ],
  "teks": [
   "5.3(B)",
   "Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."
  ]
 },
 "p_oo": {
  "n": "Variant vowels oo",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_nounsuf1": {
  "n": "Noun suffixes -ology, -ant, -er, -or, -ery",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_roots1": {
  "n": "Latin roots spec, liter, vent, struct",
  "ccss": [
   "L.5.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., photograph, photosynthesis)."
  ],
  "best": [
   "ELA.5.V.1.2",
   "Apply knowledge of Greek and Latin roots and affixes, recognizing the connection between affixes and parts of speech, to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "5.3(C)",
   "Identify the meaning of and use words with affixes such as trans-, super-, -ive, and -logy and roots such as geo and photo."
  ]
 },
 "p_homophone": {
  "n": "Homophones",
  "ccss": [
   "L.5.2e",
   "Spell grade-appropriate words correctly, consulting references as needed."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(xi)",
   "Edit drafts using standard English conventions, including correct spelling of words with grade-appropriate orthographic patterns and rules and high-frequency words."
  ]
 },
 "p_aw": {
  "n": "Variant vowel aw: al, alk, all, au, aw",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_nounsuf2": {
  "n": "Noun suffixes -tion, -ty, -sion, -ness, -ment",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_compound": {
  "n": "Hyphenated and open compound words",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(iv)",
   "Demonstrate and apply spelling knowledge by spelling words using advanced knowledge of syllable division patterns."
  ]
 },
 "p_schwa": {
  "n": "Final schwa el and er",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_prefix1": {
  "n": "Prefixes re-, pre-, dis-, mis-",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(v)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of prefixes."
  ]
 },
 "p_silent": {
  "n": "Silent letters kn, wr, gh, gn, wh",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(iii)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with multiple sound-spelling patterns."
  ]
 },
 "p_ouoi": {
  "n": "The ou and oi sounds",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(i)",
   "Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."
  ]
 },
 "p_roots2": {
  "n": "Latin roots aud, vis, form, cede",
  "ccss": [
   "L.5.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., photograph, photosynthesis)."
  ],
  "best": [
   "ELA.5.V.1.2",
   "Apply knowledge of Greek and Latin roots and affixes, recognizing the connection between affixes and parts of speech, to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "5.3(C)",
   "Identify the meaning of and use words with affixes such as trans-, super-, -ive, and -logy and roots such as geo and photo."
  ]
 },
 "p_adjsuf": {
  "n": "Adjective suffixes -y, -ent, -ive, -ic, -ful",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_irrpast": {
  "n": "Irregular past tense verbs",
  "ccss": [
   "L.5.2e",
   "Spell grade-appropriate words correctly, consulting references as needed."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(ii)",
   "Edit drafts using standard English conventions, including past tense of irregular verbs."
  ]
 },
 "p_endings": {
  "n": "Inflectional endings with spelling changes",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_prefix2": {
  "n": "Prefixes that describe where: pro-, em-, en-, per-, im-",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(v)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of prefixes."
  ]
 },
 "p_plurals": {
  "n": "Plurals with spelling changes and irregular plurals",
  "ccss": [
   "L.5.2e",
   "Spell grade-appropriate words correctly, consulting references as needed."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(vi)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of suffixes, including how they can change base words such as dropping e, changing y to i, and doubling final consonants."
  ]
 },
 "p_sciroots": {
  "n": "Science roots se, mech, cycle, phys, chem",
  "ccss": [
   "L.5.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., photograph, photosynthesis)."
  ],
  "best": [
   "ELA.5.V.1.2",
   "Apply knowledge of Greek and Latin roots and affixes, recognizing the connection between affixes and parts of speech, to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "5.3(C)",
   "Identify the meaning of and use words with affixes such as trans-, super-, -ive, and -logy and roots such as geo and photo."
  ]
 },
 "p_prefix3": {
  "n": "Prefixes re-, bio-, im-, ex-, micro-",
  "ccss": [
   "RF.5.3a",
   "Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."
  ],
  "best": [
   "ELA.5.F.1.3a",
   "Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."
  ],
  "teks": [
   "5.2(B)(v)",
   "Demonstrate and apply spelling knowledge by spelling words using knowledge of prefixes."
  ]
 },
 "g_tense": {
  "n": "Verb tense for times, sequences and conditions",
  "ccss": [
   "L.5.1c",
   "Use verb tense to convey various times, sequences, states, and conditions."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_perfect": {
  "n": "Perfect verb tenses",
  "ccss": [
   "L.5.1b",
   "Form and use the perfect (e.g., I had walked; I have walked; I will have walked) verb tenses."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_shift": {
  "n": "Shifts in verb tense and number",
  "ccss": [
   "L.5.1d",
   "Recognize and correct inappropriate shifts in verb tense."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_conj": {
  "n": "Conjunctions and their function",
  "ccss": [
   "L.5.1a",
   "Explain the function of conjunctions, prepositions, and interjections in general and their function in particular sentences."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(i)",
   "Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."
  ]
 },
 "g_subconj": {
  "n": "Subordinating conjunctions",
  "ccss": [
   "L.5.1a",
   "Explain the function of conjunctions, prepositions, and interjections in general and their function in particular sentences."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(viii)",
   "Edit drafts using standard English conventions, including subordinating conjunctions to form complex sentences."
  ]
 },
 "g_correl": {
  "n": "Correlative conjunctions",
  "ccss": [
   "L.5.1e",
   "Use correlative conjunctions (e.g., either/or, neither/nor)."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_combine": {
  "n": "Expand, combine and reduce sentences",
  "ccss": [
   "L.5.3a",
   "Expand, combine, and reduce sentences for meaning, reader/listener interest, and style."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "g_confused": {
  "n": "Frequently confused words",
  "ccss": [
   "L.5.2e",
   "Spell grade-appropriate words correctly, consulting references as needed."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(xi)",
   "Edit drafts using standard English conventions, including correct spelling of words with grade-appropriate orthographic patterns and rules and high-frequency words."
  ]
 },
 "g_words": {
  "n": "Precise word choice",
  "ccss": [
   "L.5.3",
   "Use knowledge of language and its conventions when writing, speaking, reading, or listening."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "g_link": {
  "n": "Linking words, phrases and clauses",
  "ccss": [
   "L.5.6",
   "Acquire and use accurately grade-appropriate general academic and domain-specific words and phrases, including those that signal contrast, addition, and other logical relationships (e.g., however, although, nevertheless, similarly, moreover, in addition)."
  ],
  "best": [
   "ELA.5.C.1.4",
   "Write expository texts about a topic using multiple sources and including an organizational structure, relevant elaboration, and varied transitions."
  ],
  "teks": [
   "5.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "g_prep": {
  "n": "Prepositions and prepositional phrases",
  "ccss": [
   "L.5.1a",
   "Explain the function of conjunctions, prepositions, and interjections in general and their function in particular sentences."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(vi)",
   "Edit drafts using standard English conventions, including prepositions and prepositional phrases and their influence on subject-verb agreement."
  ]
 },
 "g_commas": {
  "n": "Comma rules",
  "ccss": [
   "L.5.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(x)",
   "Edit drafts using standard English conventions, including italics and underlining for titles and emphasis and punctuation marks, including quotation marks in dialogue and commas in compound and complex sentences."
  ]
 },
 "g_address": {
  "n": "Commas with yes and no, tag questions and direct address",
  "ccss": [
   "L.5.2c",
   "Use a comma to set off the words yes and no (e.g., Yes, thank you), to set off a tag question from the rest of the sentence (e.g., It's true, isn't it?), and to indicate direct address (e.g., Is that you, Steve?)."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(x)",
   "Edit drafts using standard English conventions, including italics and underlining for titles and emphasis and punctuation marks, including quotation marks in dialogue and commas in compound and complex sentences."
  ]
 },
 "g_fragrun": {
  "n": "Fragments and run on sentences",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(i)",
   "Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."
  ]
 },
 "g_dialect": {
  "n": "Varieties of English: dialect and register",
  "ccss": [
   "L.5.3b",
   "Compare and contrast the varieties of English (e.g., dialects, registers) used in stories, dramas, or poems."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.10(F)",
   "Examine how the author's use of language contributes to voice."
  ]
 },
 "g_modphrase": {
  "n": "Modifying phrases",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_sva": {
  "n": "Subject and verb agreement",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(i)",
   "Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."
  ]
 },
 "g_pronante": {
  "n": "Pronouns and antecedents",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including indefinite."
  ]
 },
 "g_pronouns": {
  "n": "Using pronouns correctly",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(vii)",
   "Edit drafts using standard English conventions, including pronouns, including indefinite."
  ]
 },
 "g_punceffect": {
  "n": "Punctuation for effect",
  "ccss": [
   "L.5.3",
   "Use knowledge of language and its conventions when writing, speaking, reading, or listening."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(x)",
   "Edit drafts using standard English conventions, including italics and underlining for titles and emphasis and punctuation marks, including quotation marks in dialogue and commas in compound and complex sentences."
  ]
 },
 "g_modal": {
  "n": "Principal modals",
  "ccss": [
   "L.5.1c",
   "Use verb tense to convey various times, sequences, states, and conditions."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_appos": {
  "n": "Appositives",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "g_clauses": {
  "n": "Main and subordinate clauses",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(viii)",
   "Edit drafts using standard English conventions, including subordinating conjunctions to form complex sentences."
  ]
 },
 "g_quote": {
  "n": "Quotation marks with dialogue and quotations",
  "ccss": [
   "L.5.2",
   "Demonstrate command of the conventions of standard English capitalization, punctuation, and spelling when writing."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(x)",
   "Edit drafts using standard English conventions, including italics and underlining for titles and emphasis and punctuation marks, including quotation marks in dialogue and commas in compound and complex sentences."
  ]
 },
 "g_compsup": {
  "n": "Comparative and superlative adjectives",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)(iv)",
   "Edit drafts using standard English conventions, including adjectives, including their comparative and superlative forms."
  ]
 },
 "g_verbals": {
  "n": "Gerunds, infinitives and participial phrases",
  "ccss": [
   "L.5.1",
   "Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."
  ],
  "best": [
   "ELA.5.C.3.1",
   "Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "w_sources": {
  "n": "Gather information from sources",
  "ccss": [
   "W.5.8",
   "Recall relevant information from experiences or gather relevant information from print and digital sources; summarize or paraphrase information in notes and finished work, and provide a list of sources."
  ],
  "best": [
   "ELA.5.C.4.1",
   "Conduct research to answer a question, organizing information about the topic and using multiple reliable and valid sources."
  ],
  "teks": [
   "5.13(C)",
   "Identify and gather relevant information from a variety of sources."
  ]
 },
 "w_credible": {
  "n": "Choose credible sources",
  "ccss": [
   "W.5.8",
   "Recall relevant information from experiences or gather relevant information from print and digital sources; summarize or paraphrase information in notes and finished work, and provide a list of sources."
  ],
  "best": [
   "ELA.5.C.4.1",
   "Conduct research to answer a question, organizing information about the topic and using multiple reliable and valid sources."
  ],
  "teks": [
   "5.13(D)",
   "Understand credibility of primary and secondary sources."
  ]
 },
 "w_research": {
  "n": "Focus a research topic",
  "ccss": [
   "W.5.7",
   "Conduct short research projects that use several sources to build knowledge through investigation of different aspects of a topic."
  ],
  "best": [
   "ELA.5.C.4.1",
   "Conduct research to answer a question, organizing information about the topic and using multiple reliable and valid sources."
  ],
  "teks": [
   "5.13(A)",
   "Generate and clarify questions on a topic for formal and informal inquiry."
  ]
 },
 "w_prompt": {
  "n": "Analyze a prompt",
  "ccss": [
   "W.5.4",
   "Produce clear and coherent writing in which the development and organization are appropriate to task, purpose, and audience."
  ],
  "best": [
   "ELA.5.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "5.11(A)",
   "Plan a first draft by selecting a genre for a particular topic, purpose, and audience using a range of strategies such as brainstorming, freewriting, and mapping."
  ]
 },
 "w_organize": {
  "n": "Plan and organize",
  "ccss": [
   "W.5.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, editing, rewriting, or trying a new approach."
  ],
  "best": [
   "ELA.5.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "5.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_topic": {
  "n": "Introduce the topic",
  "ccss": [
   "W.5.2a",
   "Introduce a topic clearly, provide a general observation and focus, and group related information logically; include formatting (e.g., headings), illustrations, and multimedia when useful to aiding comprehension."
  ],
  "best": [
   "ELA.5.C.1.4",
   "Write expository texts about a topic using multiple sources and including an organizational structure, relevant elaboration, and varied transitions."
  ],
  "teks": [
   "5.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_details": {
  "n": "Develop the topic with details",
  "ccss": [
   "W.5.2b",
   "Develop the topic with facts, definitions, concrete details, quotations, or other information and examples related to the topic."
  ],
  "best": [
   "ELA.5.C.1.4",
   "Write expository texts about a topic using multiple sources and including an organizational structure, relevant elaboration, and varied transitions."
  ],
  "teks": [
   "5.11(B)(ii)",
   "Develop drafts into a focused, structured, and coherent piece of writing by developing an engaging idea reflecting depth of thought with specific facts and details."
  ]
 },
 "w_link": {
  "n": "Linking words and transitions",
  "ccss": [
   "W.5.2c",
   "Link ideas within and across categories of information using words, phrases, and clauses (e.g., in contrast, especially)."
  ],
  "best": [
   "ELA.5.C.1.4",
   "Write expository texts about a topic using multiple sources and including an organizational structure, relevant elaboration, and varied transitions."
  ],
  "teks": [
   "5.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_end": {
  "n": "Write a conclusion",
  "ccss": [
   "W.5.2e",
   "Provide a concluding statement or section related to the information or explanation presented."
  ],
  "best": [
   "ELA.5.C.1.4",
   "Write expository texts about a topic using multiple sources and including an organizational structure, relevant elaboration, and varied transitions."
  ],
  "teks": [
   "5.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_opinion": {
  "n": "State an opinion or claim",
  "ccss": [
   "W.5.1a",
   "Introduce a topic or text clearly, state an opinion, and create an organizational structure in which ideas are logically grouped to support the writer's purpose."
  ],
  "best": [
   "ELA.5.C.1.3",
   "Write to make a claim supporting a perspective with logical reasons, relevant evidence from sources, elaboration, and an organizational structure with varied transitions."
  ],
  "teks": [
   "5.12(C)",
   "Compose argumentative texts, including opinion essays, using genre characteristics and craft."
  ]
 },
 "w_reasons": {
  "n": "Reasons and evidence",
  "ccss": [
   "W.5.1b",
   "Provide logically ordered reasons that are supported by facts and details."
  ],
  "best": [
   "ELA.5.C.1.3",
   "Write to make a claim supporting a perspective with logical reasons, relevant evidence from sources, elaboration, and an organizational structure with varied transitions."
  ],
  "teks": [
   "5.12(C)",
   "Compose argumentative texts, including opinion essays, using genre characteristics and craft."
  ]
 },
 "w_evidence": {
  "n": "Use text evidence",
  "ccss": [
   "W.5.9",
   "Draw evidence from literary or informational texts to support analysis, reflection, and research."
  ],
  "best": [
   "ELA.5.C.1.3",
   "Write to make a claim supporting a perspective with logical reasons, relevant evidence from sources, elaboration, and an organizational structure with varied transitions."
  ],
  "teks": [
   "5.7(C)",
   "Use text evidence to support an appropriate response."
  ]
 },
 "w_vocab": {
  "n": "Precise and topic words",
  "ccss": [
   "W.5.2d",
   "Use precise language and domain-specific vocabulary to inform about or explain the topic."
  ],
  "best": [
   "ELA.5.V.1.1",
   "Use grade-level academic vocabulary appropriately in speaking and writing."
  ],
  "teks": [
   "5.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_fluency": {
  "n": "Sentence fluency",
  "ccss": [
   "W.5.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, editing, rewriting, or trying a new approach."
  ],
  "best": [
   "ELA.5.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "5.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_revise": {
  "n": "Revise to strengthen writing",
  "ccss": [
   "W.5.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, editing, rewriting, or trying a new approach."
  ],
  "best": [
   "ELA.5.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "5.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_edit": {
  "n": "Edit for conventions",
  "ccss": [
   "W.5.5",
   "With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, editing, rewriting, or trying a new approach."
  ],
  "best": [
   "ELA.5.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "5.11(D)",
   "Edit drafts using standard English conventions."
  ]
 },
 "w_visual": {
  "n": "Visuals and multimedia",
  "ccss": [
   "SL.5.5",
   "Include multimedia components (e.g., graphics, sound) and visual displays in presentations when appropriate to enhance the development of main ideas or themes."
  ],
  "best": [
   "ELA.5.C.5.1",
   "Arrange multimedia elements to create emphasis and/or clarity in oral or written tasks."
  ],
  "teks": [
   "5.13(H)",
   "Use an appropriate mode of delivery, whether written, oral, or multimodal, to present results."
  ]
 },
 "w_present": {
  "n": "Multimedia presentations",
  "ccss": [
   "SL.5.4",
   "Report on a topic or text or present an opinion, sequencing ideas logically and using appropriate facts and relevant, descriptive details to support main ideas or themes; speak clearly at an understandable pace."
  ],
  "best": [
   "ELA.5.C.2.1",
   "Present information orally, in a logical sequence, using nonverbal cues, appropriate volume, clear pronunciation, and appropriate pacing."
  ],
  "teks": [
   "5.1(C)",
   "Give an organized presentation employing eye contact, speaking rate, volume, enunciation, natural gestures, and conventions of language to communicate ideas effectively."
  ]
 },
 "w_narrchar": {
  "n": "Develop characters and situation",
  "ccss": [
   "W.5.3a",
   "Orient the reader by establishing a situation and introducing a narrator and/or characters; organize an event sequence that unfolds naturally."
  ],
  "best": [
   "ELA.5.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as dialogue, description, and transitional words and phrases."
  ],
  "teks": [
   "5.12(A)",
   "Compose literary texts such as personal narratives, fiction, and poetry using genre characteristics and craft."
  ]
 },
 "w_dialogue": {
  "n": "Dialogue and description",
  "ccss": [
   "W.5.3b",
   "Use narrative techniques, such as dialogue, description, and pacing, to develop experiences and events or show the responses of characters to situations."
  ],
  "best": [
   "ELA.5.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as dialogue, description, and transitional words and phrases."
  ],
  "teks": [
   "5.12(A)",
   "Compose literary texts such as personal narratives, fiction, and poetry using genre characteristics and craft."
  ]
 },
 "w_seq": {
  "n": "Event order and transitions",
  "ccss": [
   "W.5.3c",
   "Use a variety of transitional words, phrases, and clauses to manage the sequence of events."
  ],
  "best": [
   "ELA.5.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as dialogue, description, and transitional words and phrases."
  ],
  "teks": [
   "5.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_sensory": {
  "n": "Concrete and sensory details",
  "ccss": [
   "W.5.3d",
   "Use concrete words and phrases and sensory details to convey experiences and events precisely."
  ],
  "best": [
   "ELA.5.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as dialogue, description, and transitional words and phrases."
  ],
  "teks": [
   "5.11(C)",
   "Revise drafts to improve sentence structure and word choice by adding, deleting, combining, and rearranging ideas for coherence and clarity."
  ]
 },
 "w_narrend": {
  "n": "Narrative endings",
  "ccss": [
   "W.5.3e",
   "Provide a conclusion that follows from the narrated experiences or events."
  ],
  "best": [
   "ELA.5.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as dialogue, description, and transitional words and phrases."
  ],
  "teks": [
   "5.11(B)(i)",
   "Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."
  ]
 },
 "w_histfic": {
  "n": "Historical fiction",
  "ccss": [
   "W.5.3",
   "Write narratives to develop real or imagined experiences or events using effective technique, descriptive details, and clear event sequences."
  ],
  "best": [
   "ELA.5.C.1.2",
   "Write personal or fictional narratives using a logical sequence of events and demonstrating an effective use of techniques such as dialogue, description, and transitional words and phrases."
  ],
  "teks": [
   "5.12(A)",
   "Compose literary texts such as personal narratives, fiction, and poetry using genre characteristics and craft."
  ]
 },
 "w_diamante": {
  "n": "Diamante poems",
  "ccss": [
   "RL.5.5",
   "Explain how a series of chapters, scenes, or stanzas fits together to provide the overall structure of a particular story, drama, or poem."
  ],
  "best": [
   "ELA.5.R.1.4",
   "Explain how figurative language and other poetic elements work together in a poem."
  ],
  "teks": [
   "5.12(A)",
   "Compose literary texts such as personal narratives, fiction, and poetry using genre characteristics and craft."
  ]
 },
 "w_kinds": {
  "n": "Kinds of writing",
  "ccss": [
   "W.5.4",
   "Produce clear and coherent writing in which the development and organization are appropriate to task, purpose, and audience."
  ],
  "best": [
   "ELA.5.C.1.5",
   "Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."
  ],
  "teks": [
   "5.11(A)",
   "Plan a first draft by selecting a genre for a particular topic, purpose, and audience using a range of strategies such as brainstorming, freewriting, and mapping."
  ]
 },
 "c_askq": {
  "n": "Ask and answer questions",
  "ccss": [
   "RL.5.1",
   "Quote accurately from a text when explaining what the text says explicitly and when drawing inferences from the text."
  ],
  "best": [
   "ELA.5.R.2.2",
   "Explain how relevant details support the central idea(s), implied or explicit."
  ],
  "teks": [
   "5.6(B)",
   "Generate questions about text before, during, and after reading to deepen understanding and gain information."
  ]
 },
 "c_main": {
  "n": "Central ideas and relevant details",
  "ccss": [
   "RI.5.2",
   "Determine two or more main ideas of a text and explain how they are supported by key details; summarize the text."
  ],
  "best": [
   "ELA.5.R.2.2",
   "Explain how relevant details support the central idea(s), implied or explicit."
  ],
  "teks": [
   "5.9(D)(i)",
   "Recognize characteristics and structures of informational text, including the central idea with supporting evidence."
  ]
 },
 "c_summ": {
  "n": "Summarize",
  "ccss": [
   "RI.5.2",
   "Determine two or more main ideas of a text and explain how they are supported by key details; summarize the text."
  ],
  "best": [
   "ELA.5.R.3.2",
   "Summarize a text to enhance comprehension: a. Include plot and theme for a literary text; b. Include the central idea and relevant details for an informational text."
  ],
  "teks": [
   "5.7(D)",
   "Retell, paraphrase, or summarize texts in ways that maintain meaning and logical order."
  ]
 },
 "c_infer": {
  "n": "Draw inferences",
  "ccss": [
   "RL.5.1",
   "Quote accurately from a text when explaining what the text says explicitly and when drawing inferences from the text."
  ],
  "best": [
   "ELA.5.R.2.2",
   "Explain how relevant details support the central idea(s), implied or explicit."
  ],
  "teks": [
   "5.6(F)",
   "Make inferences and use evidence to support understanding."
  ]
 },
 "c_important": {
  "n": "Important and unimportant information",
  "ccss": [
   "RI.5.2",
   "Determine two or more main ideas of a text and explain how they are supported by key details; summarize the text."
  ],
  "best": [
   "ELA.5.R.2.2",
   "Explain how relevant details support the central idea(s), implied or explicit."
  ],
  "teks": [
   "5.6(G)",
   "Evaluate details read to determine key ideas."
  ]
 },
 "c_relate": {
  "n": "Relationships between events, ideas and people",
  "ccss": [
   "RI.5.3",
   "Explain the relationships or interactions between two or more individuals, events, ideas, or concepts in a historical, scientific, or technical text based on specific information in the text."
  ],
  "best": [
   "ELA.5.R.2.1",
   "Explain how text structures and/or features contribute to the overall meaning of texts."
  ],
  "teks": [
   "5.9(D)(iii)",
   "Recognize characteristics and structures of informational text, including organizational patterns such as logical order and order of importance."
  ]
 },
 "c_structure": {
  "n": "Text structure",
  "ccss": [
   "RI.5.5",
   "Compare and contrast the overall structure (e.g., chronology, comparison, cause/effect, problem/solution) of events, ideas, concepts, or information in two or more texts."
  ],
  "best": [
   "ELA.5.R.2.1",
   "Explain how text structures and/or features contribute to the overall meaning of texts."
  ],
  "teks": [
   "5.10(B)",
   "Analyze how the use of text structure contributes to the author's purpose."
  ]
 },
 "c_features": {
  "n": "Text features",
  "ccss": [
   "RI.5.7",
   "Draw on information from multiple print or digital sources, demonstrating the ability to locate an answer to a question quickly or to solve a problem efficiently."
  ],
  "best": [
   "ELA.5.R.2.1",
   "Explain how text structures and/or features contribute to the overall meaning of texts."
  ],
  "teks": [
   "5.10(C)",
   "Analyze the author's use of print and graphic features to achieve specific purposes."
  ]
 },
 "c_multi": {
  "n": "Information from multiple sources",
  "ccss": [
   "RI.5.7",
   "Draw on information from multiple print or digital sources, demonstrating the ability to locate an answer to a question quickly or to solve a problem efficiently."
  ],
  "best": [
   "ELA.5.C.4.1",
   "Conduct research to answer a question, organizing information about the topic and using multiple reliable and valid sources."
  ],
  "teks": [
   "5.13(C)",
   "Identify and gather relevant information from a variety of sources."
  ]
 },
 "c_integrate": {
  "n": "Integrate information from several texts",
  "ccss": [
   "RI.5.9",
   "Integrate information from several texts on the same topic in order to write or speak about the subject knowledgeably."
  ],
  "best": [
   "ELA.5.R.3.3",
   "Compare and contrast primary and secondary sources related to the same topic."
  ],
  "teks": [
   "5.6(H)",
   "Synthesize information to create new understanding."
  ]
 },
 "c_reasons": {
  "n": "Claims, reasons and evidence",
  "ccss": [
   "RI.5.8",
   "Explain how an author uses reasons and evidence to support particular points in a text, identifying which reasons and evidence support which point(s)."
  ],
  "best": [
   "ELA.5.R.2.4",
   "Track the development of an argument, identifying the specific claim(s), evidence, and reasoning."
  ],
  "teks": [
   "5.9(E)(ii)",
   "Recognize characteristics and structures of argumentative text by explaining how the author has used facts for or against an argument."
  ]
 },
 "c_authpov": {
  "n": "Author's point of view and purpose",
  "ccss": [
   "RI.5.6",
   "Analyze multiple accounts of the same event or topic, noting important similarities and differences in the point of view they represent."
  ],
  "best": [
   "ELA.5.R.2.3",
   "Analyze an author's purpose and/or perspective in an informational text."
  ],
  "teks": [
   "5.10(A)",
   "Explain the author's purpose and message within a text."
  ]
 },
 "c_accounts": {
  "n": "Primary and secondary sources",
  "ccss": [
   "RI.5.6",
   "Analyze multiple accounts of the same event or topic, noting important similarities and differences in the point of view they represent."
  ],
  "best": [
   "ELA.5.R.3.3",
   "Compare and contrast primary and secondary sources related to the same topic."
  ],
  "teks": [
   "5.13(D)",
   "Understand credibility of primary and secondary sources."
  ]
 },
 "c_story": {
  "n": "Characters, setting, conflict and plot",
  "ccss": [
   "RL.5.3",
   "Compare and contrast two or more characters, settings, or events in a story or drama, drawing on specific details in the text (e.g., how characters interact)."
  ],
  "best": [
   "ELA.5.R.1.1",
   "Analyze how setting, events, conflict, and characterization contribute to the plot in a literary text."
  ],
  "teks": [
   "5.8(B)",
   "Analyze the relationships of and conflicts among the characters."
  ]
 },
 "c_theme": {
  "n": "Theme",
  "ccss": [
   "RL.5.2",
   "Determine a theme of a story, drama, or poem from details in the text, including how characters in a story or drama respond to challenges or how the speaker in a poem reflects upon a topic; summarize the text."
  ],
  "best": [
   "ELA.5.R.1.2",
   "Explain the development of stated or implied theme(s) throughout a literary text."
  ],
  "teks": [
   "5.8(A)",
   "Infer multiple themes within a text using text evidence."
  ]
 },
 "c_comptheme": {
  "n": "Compare themes in two texts",
  "ccss": [
   "RL.5.9",
   "Compare and contrast stories in the same genre (e.g., mysteries and adventure stories) on their approaches to similar themes and topics."
  ],
  "best": [
   "ELA.5.R.1.2",
   "Explain the development of stated or implied theme(s) throughout a literary text."
  ],
  "teks": [
   "5.7(B)",
   "Write responses that demonstrate understanding of texts, including comparing and contrasting ideas across a variety of sources."
  ]
 },
 "c_pov": {
  "n": "Narrator and character perspective",
  "ccss": [
   "RL.5.6",
   "Describe how a narrator's or speaker's point of view influences how events are described."
  ],
  "best": [
   "ELA.5.R.1.3",
   "Describe how an author develops a character's perspective in a literary text."
  ],
  "teks": [
   "5.10(E)",
   "Identify and understand the use of literary devices, including first- or third-person point of view."
  ]
 },
 "c_storystruct": {
  "n": "How chapters and scenes fit together",
  "ccss": [
   "RL.5.5",
   "Explain how a series of chapters, scenes, or stanzas fits together to provide the overall structure of a particular story, drama, or poem."
  ],
  "best": [
   "ELA.5.R.1.1",
   "Analyze how setting, events, conflict, and characterization contribute to the plot in a literary text."
  ],
  "teks": [
   "5.8(C)",
   "Analyze plot elements, including rising action, climax, falling action, and resolution."
  ]
 },
 "c_poetry": {
  "n": "Poetry and poetic elements",
  "ccss": [
   "RL.5.5",
   "Explain how a series of chapters, scenes, or stanzas fits together to provide the overall structure of a particular story, drama, or poem."
  ],
  "best": [
   "ELA.5.R.1.4",
   "Explain how figurative language and other poetic elements work together in a poem."
  ],
  "teks": [
   "5.9(B)",
   "Explain the use of sound devices and figurative language and distinguish between the poet and the speaker in poems across a variety of poetic forms."
  ]
 },
 "c_visual": {
  "n": "Visual and multimedia elements",
  "ccss": [
   "RL.5.7",
   "Analyze how visual and multimedia elements contribute to the meaning, tone, or beauty of a text (e.g., graphic novel, multimedia presentation of fiction, folktale, myth, poem)."
  ],
  "best": [
   "ELA.5.R.1.1",
   "Analyze how setting, events, conflict, and characterization contribute to the plot in a literary text."
  ],
  "teks": [
   "5.9(F)",
   "Recognize characteristics of multimodal and digital texts."
  ]
 },
 "v_context": {
  "n": "Context clues",
  "ccss": [
   "L.5.4a",
   "Use context (e.g., cause/effect relationships and comparisons in text) as a clue to the meaning of a word or phrase."
  ],
  "best": [
   "ELA.5.V.1.3",
   "Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."
  ],
  "teks": [
   "5.3(B)",
   "Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."
  ]
 },
 "v_domain": {
  "n": "Academic and domain specific words",
  "ccss": [
   "RI.5.4",
   "Determine the meaning of general academic and domain-specific words and phrases in a text relevant to a grade 5 topic or subject area."
  ],
  "best": [
   "ELA.5.V.1.1",
   "Use grade-level academic vocabulary appropriately in speaking and writing."
  ],
  "teks": [
   "5.3(B)",
   "Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."
  ]
 },
 "v_multi": {
  "n": "Multiple meaning words",
  "ccss": [
   "L.5.4",
   "Determine or clarify the meaning of unknown and multiple-meaning words and phrases based on grade 5 reading and content, choosing flexibly from a range of strategies."
  ],
  "best": [
   "ELA.5.V.1.3",
   "Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."
  ],
  "teks": [
   "5.3(B)",
   "Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."
  ]
 },
 "v_roots": {
  "n": "Greek and Latin roots",
  "ccss": [
   "L.5.4b",
   "Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., photograph, photosynthesis)."
  ],
  "best": [
   "ELA.5.V.1.2",
   "Apply knowledge of Greek and Latin roots and affixes, recognizing the connection between affixes and parts of speech, to determine the meaning of unfamiliar words in grade-level content."
  ],
  "teks": [
   "5.3(C)",
   "Identify the meaning of and use words with affixes such as trans-, super-, -ive, and -logy and roots such as geo and photo."
  ]
 },
 "v_figurative": {
  "n": "Figurative language",
  "ccss": [
   "RL.5.4",
   "Determine the meaning of words and phrases as they are used in a text, including figurative language such as metaphors and similes."
  ],
  "best": [
   "ELA.5.R.3.1",
   "Analyze how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "5.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices achieves specific purposes."
  ]
 },
 "v_simile": {
  "n": "Similes and metaphors",
  "ccss": [
   "L.5.5a",
   "Interpret figurative language, including similes and metaphors, in context."
  ],
  "best": [
   "ELA.5.R.3.1",
   "Analyze how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "5.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices achieves specific purposes."
  ]
 },
 "v_hyperbole": {
  "n": "Hyperbole",
  "ccss": [
   "L.5.5",
   "Demonstrate understanding of figurative language, word relationships, and nuances in word meanings."
  ],
  "best": [
   "ELA.5.R.3.1",
   "Analyze how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "5.10(G)",
   "Explain the purpose of hyperbole, stereotyping, and anecdote."
  ]
 },
 "v_personif": {
  "n": "Personification",
  "ccss": [
   "L.5.5",
   "Demonstrate understanding of figurative language, word relationships, and nuances in word meanings."
  ],
  "best": [
   "ELA.5.R.3.1",
   "Analyze how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "5.9(B)",
   "Explain the use of sound devices and figurative language and distinguish between the poet and the speaker in poems across a variety of poetic forms."
  ]
 },
 "v_imagery": {
  "n": "Imagery",
  "ccss": [
   "RL.5.4",
   "Determine the meaning of words and phrases as they are used in a text, including figurative language such as metaphors and similes."
  ],
  "best": [
   "ELA.5.R.3.1",
   "Analyze how figurative language contributes to meaning in text(s)."
  ],
  "teks": [
   "5.10(D)",
   "Describe how the author's use of imagery, literal and figurative language such as simile and metaphor, and sound devices achieves specific purposes."
  ]
 }
};
/* skills are what programs put in order; std is the standard key shown on the slide */
const SKILLS = {
 "p_short": {
  "s": "P",
  "n": "Short vowel syllables",
  "std": "p_short"
 },
 "p_long": {
  "s": "P",
  "n": "Long vowel syllables",
  "std": "p_long"
 },
 "p_erirur": {
  "s": "P",
  "n": "r controlled er, ir, ur",
  "std": "p_erirur"
 },
 "p_arorair": {
  "s": "P",
  "n": "r controlled air, are, ar, or, our, ore",
  "std": "p_arorair"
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
 "p_vowelr": {
  "s": "P",
  "n": "Vowel r syllables",
  "std": "p_vowelr"
 },
 "p_vteam": {
  "s": "P",
  "n": "Vowel team syllables",
  "std": "p_vteam"
 },
 "p_cle": {
  "s": "P",
  "n": "Consonant le syllables",
  "std": "p_cle"
 },
 "p_vce": {
  "s": "P",
  "n": "VCe syllables",
  "std": "p_vce"
 },
 "p_homograph": {
  "s": "P",
  "n": "Homographs",
  "std": "p_homograph"
 },
 "p_oo": {
  "s": "P",
  "n": "Variant vowels oo",
  "std": "p_oo"
 },
 "p_nounsuf1": {
  "s": "P",
  "n": "Noun suffixes -ology, -ant, -er, -or, -ery",
  "std": "p_nounsuf1"
 },
 "p_roots1": {
  "s": "P",
  "n": "Latin roots spec, liter, vent, struct",
  "std": "p_roots1"
 },
 "p_homophone": {
  "s": "P",
  "n": "Homophones",
  "std": "p_homophone"
 },
 "p_aw": {
  "s": "P",
  "n": "Variant vowel aw: al, alk, all, au, aw",
  "std": "p_aw"
 },
 "p_nounsuf2": {
  "s": "P",
  "n": "Noun suffixes -tion, -ty, -sion, -ness, -ment",
  "std": "p_nounsuf2"
 },
 "p_compound": {
  "s": "P",
  "n": "Hyphenated and open compound words",
  "std": "p_compound"
 },
 "p_schwa": {
  "s": "P",
  "n": "Final schwa el and er",
  "std": "p_schwa"
 },
 "p_prefix1": {
  "s": "P",
  "n": "Prefixes re-, pre-, dis-, mis-",
  "std": "p_prefix1"
 },
 "p_silent": {
  "s": "P",
  "n": "Silent letters kn, wr, gh, gn, wh",
  "std": "p_silent"
 },
 "p_ouoi": {
  "s": "P",
  "n": "The ou and oi sounds",
  "std": "p_ouoi"
 },
 "p_roots2": {
  "s": "P",
  "n": "Latin roots aud, vis, form, cede",
  "std": "p_roots2"
 },
 "p_adjsuf": {
  "s": "P",
  "n": "Adjective suffixes -y, -ent, -ive, -ic, -ful",
  "std": "p_adjsuf"
 },
 "p_irrpast": {
  "s": "P",
  "n": "Irregular past tense verbs",
  "std": "p_irrpast"
 },
 "p_endings": {
  "s": "P",
  "n": "Inflectional endings with spelling changes",
  "std": "p_endings"
 },
 "p_prefix2": {
  "s": "P",
  "n": "Prefixes that describe where: pro-, em-, en-, per-, im-",
  "std": "p_prefix2"
 },
 "p_plurals": {
  "s": "P",
  "n": "Plurals with spelling changes and irregular plurals",
  "std": "p_plurals"
 },
 "p_sciroots": {
  "s": "P",
  "n": "Science roots se, mech, cycle, phys, chem",
  "std": "p_sciroots"
 },
 "p_prefix3": {
  "s": "P",
  "n": "Prefixes re-, bio-, im-, ex-, micro-",
  "std": "p_prefix3"
 },
 "g_tense": {
  "s": "G",
  "n": "Verb tense for times, sequences and conditions",
  "std": "g_tense"
 },
 "g_perfect": {
  "s": "G",
  "n": "Perfect verb tenses",
  "std": "g_perfect"
 },
 "g_shift": {
  "s": "G",
  "n": "Shifts in verb tense and number",
  "std": "g_shift"
 },
 "g_conj": {
  "s": "G",
  "n": "Conjunctions and their function",
  "std": "g_conj"
 },
 "g_subconj": {
  "s": "G",
  "n": "Subordinating conjunctions",
  "std": "g_subconj"
 },
 "g_correl": {
  "s": "G",
  "n": "Correlative conjunctions",
  "std": "g_correl"
 },
 "g_combine": {
  "s": "G",
  "n": "Expand, combine and reduce sentences",
  "std": "g_combine"
 },
 "g_confused": {
  "s": "G",
  "n": "Frequently confused words",
  "std": "g_confused"
 },
 "g_words": {
  "s": "G",
  "n": "Precise word choice",
  "std": "g_words"
 },
 "g_link": {
  "s": "G",
  "n": "Linking words, phrases and clauses",
  "std": "g_link"
 },
 "g_prep": {
  "s": "G",
  "n": "Prepositions and prepositional phrases",
  "std": "g_prep"
 },
 "g_commas": {
  "s": "G",
  "n": "Comma rules",
  "std": "g_commas"
 },
 "g_address": {
  "s": "G",
  "n": "Commas with yes and no, tag questions and direct address",
  "std": "g_address"
 },
 "g_fragrun": {
  "s": "G",
  "n": "Fragments and run on sentences",
  "std": "g_fragrun"
 },
 "g_dialect": {
  "s": "G",
  "n": "Varieties of English: dialect and register",
  "std": "g_dialect"
 },
 "g_modphrase": {
  "s": "G",
  "n": "Modifying phrases",
  "std": "g_modphrase"
 },
 "g_sva": {
  "s": "G",
  "n": "Subject and verb agreement",
  "std": "g_sva"
 },
 "g_pronante": {
  "s": "G",
  "n": "Pronouns and antecedents",
  "std": "g_pronante"
 },
 "g_pronouns": {
  "s": "G",
  "n": "Using pronouns correctly",
  "std": "g_pronouns"
 },
 "g_punceffect": {
  "s": "G",
  "n": "Punctuation for effect",
  "std": "g_punceffect"
 },
 "g_modal": {
  "s": "G",
  "n": "Principal modals",
  "std": "g_modal"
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
 "g_quote": {
  "s": "G",
  "n": "Quotation marks with dialogue and quotations",
  "std": "g_quote"
 },
 "g_compsup": {
  "s": "G",
  "n": "Comparative and superlative adjectives",
  "std": "g_compsup"
 },
 "g_verbals": {
  "s": "G",
  "n": "Gerunds, infinitives and participial phrases",
  "std": "g_verbals"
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
  "n": "Revise to strengthen writing",
  "std": "w_revise"
 },
 "w_edit": {
  "s": "W",
  "n": "Edit for conventions",
  "std": "w_edit"
 },
 "w_visual": {
  "s": "W",
  "n": "Visuals and multimedia",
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
 "w_diamante": {
  "s": "W",
  "n": "Diamante poems",
  "std": "w_diamante"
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
  "n": "Central ideas and relevant details",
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
 "c_relate": {
  "s": "C",
  "n": "Relationships between events, ideas and people",
  "std": "c_relate"
 },
 "c_structure": {
  "s": "C",
  "n": "Text structure",
  "std": "c_structure"
 },
 "c_features": {
  "s": "C",
  "n": "Text features",
  "std": "c_features"
 },
 "c_multi": {
  "s": "C",
  "n": "Information from multiple sources",
  "std": "c_multi"
 },
 "c_integrate": {
  "s": "C",
  "n": "Integrate information from several texts",
  "std": "c_integrate"
 },
 "c_reasons": {
  "s": "C",
  "n": "Claims, reasons and evidence",
  "std": "c_reasons"
 },
 "c_authpov": {
  "s": "C",
  "n": "Author's point of view and purpose",
  "std": "c_authpov"
 },
 "c_accounts": {
  "s": "C",
  "n": "Primary and secondary sources",
  "std": "c_accounts"
 },
 "c_story": {
  "s": "C",
  "n": "Characters, setting, conflict and plot",
  "std": "c_story"
 },
 "c_theme": {
  "s": "C",
  "n": "Theme",
  "std": "c_theme"
 },
 "c_comptheme": {
  "s": "C",
  "n": "Compare themes in two texts",
  "std": "c_comptheme"
 },
 "c_pov": {
  "s": "C",
  "n": "Narrator and character perspective",
  "std": "c_pov"
 },
 "c_storystruct": {
  "s": "C",
  "n": "How chapters and scenes fit together",
  "std": "c_storystruct"
 },
 "c_poetry": {
  "s": "C",
  "n": "Poetry and poetic elements",
  "std": "c_poetry"
 },
 "c_visual": {
  "s": "C",
  "n": "Visual and multimedia elements",
  "std": "c_visual"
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
 "v_roots": {
  "s": "V",
  "n": "Greek and Latin roots",
  "std": "v_roots"
 },
 "v_figurative": {
  "s": "V",
  "n": "Figurative language",
  "std": "v_figurative"
 },
 "v_simile": {
  "s": "V",
  "n": "Similes and metaphors",
  "std": "v_simile"
 },
 "v_hyperbole": {
  "s": "V",
  "n": "Hyperbole",
  "std": "v_hyperbole"
 },
 "v_personif": {
  "s": "V",
  "n": "Personification",
  "std": "v_personif"
 },
 "v_imagery": {
  "s": "V",
  "n": "Imagery",
  "std": "v_imagery"
 }
};
const BANK = [];
BANK.push(...[{"k": "p_short", "p": "Which word has short o in the first syllable?", "c": ["problem", "program", "notice", "total"], "a": 0, "w": "Prob is a closed syllable, so the o is short, as in hot. In program, notice and total, the o ends the syllable and says long o."}, {"k": "p_short", "p": "Which word has short a in the first syllable?", "c": ["planet", "playful", "paper", "basin"], "a": 0, "w": "Plan ends in a consonant, so the a is short, as in cat. Playful, paper and basin all have long a."}, {"k": "p_short", "p": "Which word correctly fills the blank?", "x": "The ______ of our club ran the meeting.", "c": ["president", "presedent", "presidant", "prezident"], "a": 0, "w": "President is spelled pres, i, dent. The first syllable is closed, so the e is short, as in bed."}, {"k": "p_short", "p": "Which word has short u in the first syllable?", "c": ["public", "pupil", "music", "humid"], "a": 0, "w": "Pub is a closed syllable, so the u is short, as in cup. Pupil, music and humid start with long u."}, {"k": "p_short", "p": "How many syllables are in the word difficult?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Difficult has three syllables: dif, fi, cult. Clap it out to check."}, {"k": "p_short", "p": "Which word is spelled correctly?", "c": ["contest", "contist", "kontest", "contesst"], "a": 0, "w": "Contest is two closed syllables, con and test. Spell each one by its short vowel: short o, then short e."}, {"k": "p_short", "p": "Which word has short e in the second syllable?", "c": ["expect", "complete", "repeat", "delete"], "a": 0, "w": "Pect is a closed syllable, so the e is short, as in bed. Complete, repeat and delete end with long e."}, {"k": "p_short", "p": "Tap the word with short a.", "t": "tap", "c": ["We", "solved", "the", "fraction", "puzzle", "today."], "a": 3, "w": "Frac is a closed syllable, so the a is short, as in cat."}, {"k": "p_short", "p": "Which word has short i in the first syllable?", "c": ["industry", "icy", "island", "idea"], "a": 0, "w": "In is a closed syllable, so the i is short, as in sit. Icy, island and idea start with long i."}, {"k": "p_short", "p": "Which shows problem divided into syllables correctly?", "c": ["prob lem", "pro blem", "probl em", "pr oblem"], "a": 0, "w": "Divide after the b: prob lem. Prob ends in a consonant, so the o stays short."}, {"k": "p_long", "p": "Which word has long i spelled igh?", "c": ["bright", "eight", "weigh", "brick"], "a": 0, "w": "In bright, igh says long i, as in kite. In eight and weigh, eigh says long a."}, {"k": "p_long", "p": "What sound does eigh make in the word weigh?", "c": ["long a, as in cake", "long i, as in kite", "long e, as in bee", "short e, as in bed"], "a": 0, "w": "In weigh, eigh says long a, just like in eight and neighbor."}, {"k": "p_long", "p": "In which word does the u say long u, as in cube?", "c": ["human", "hundred", "humble", "hunter"], "a": 0, "w": "Hu is an open syllable in human, so the u is long. The other words start with closed syllables and short u."}, {"k": "p_long", "p": "Which word correctly fills the blank?", "x": "The scientist warned that the balloon might ______.", "c": ["explode", "explod", "expload", "explowd"], "a": 0, "w": "Plode has o, a consonant, then a silent e, so the o says long o."}, {"k": "p_long", "p": "Which word has long e spelled ea?", "c": ["reason", "weather", "heavy", "bread"], "a": 0, "w": "In reason, ea says long e, as in bee. In weather, heavy and bread, ea says short e."}, {"k": "p_long", "p": "Which word correctly fills the blank?", "x": "My pen pal ______ to my letter right away.", "c": ["replied", "replyed", "replide", "replyd"], "a": 0, "w": "Change the y in reply to i and add ed. The ie in replied says long i."}, {"k": "p_long", "p": "In which word does ai say long a?", "c": ["explain", "mountain", "captain", "certain"], "a": 0, "w": "In explain, ai is in the stressed syllable and says long a. In mountain, captain and certain, ai is unstressed and does not say long a."}, {"k": "p_long", "p": "How many syllables are in the word reasonable?", "c": ["4", "3", "5", "2"], "a": 0, "w": "Reasonable has four syllables: rea, son, a, ble."}, {"k": "p_long", "p": "Tap the word with long a spelled eigh.", "t": "tap", "c": ["We", "had", "to", "weigh", "the", "pumpkin."], "a": 3, "w": "In weigh, the letters eigh spell long a, as in cake."}, {"k": "p_long", "p": "What sound does ie make in the word yielded?", "c": ["long e, as in bee", "long i, as in kite", "short e, as in bed", "short i, as in sit"], "a": 0, "w": "In yield, ie says long e, just like in field and shield."}, {"k": "p_erirur", "p": "Which word has the /ur/ sound spelled ear?", "c": ["earned", "beard", "heart", "near"], "a": 0, "w": "In earned, ear says /ur/, as in learn. In beard and near, ear sounds like the word ear, and in heart it says /ar/."}, {"k": "p_erirur", "p": "Which word correctly fills the blank?", "x": "After the long hike, we were very ______.", "c": ["thirsty", "thursty", "thersty", "thirstey"], "a": 0, "w": "Thirsty spells /ur/ with ir, like first and bird, and ends with y."}, {"k": "p_erirur", "p": "Which word ends with /ur/ spelled ure, like future?", "c": ["nature", "cure", "pure", "lure"], "a": 0, "w": "Nature ends with ure that sounds like the end of future. In cure, pure and lure, ure makes a different sound."}, {"k": "p_erirur", "p": "Which word is spelled correctly?", "c": ["surprise", "serprise", "surprize", "suprise"], "a": 0, "w": "Surprise starts with sur, spelling /ur/ with ur, and ends with prise."}, {"k": "p_erirur", "p": "Which spelling of /ur/ is in the word determine?", "c": ["er", "ir", "ur", "ear"], "a": 0, "w": "Determine is spelled de, ter, mine. The /ur/ sound is spelled er."}, {"k": "p_erirur", "p": "Which word has /ur/ spelled ir?", "c": ["first", "fire", "tired", "pirate"], "a": 0, "w": "In first, ir says /ur/, as in bird. In fire, tired and pirate, the i says long i."}, {"k": "p_erirur", "p": "Which word does NOT have the /ur/ sound?", "c": ["heart", "pearl", "nurse", "thirty"], "a": 0, "w": "Heart has /ar/, as in car. Pearl, nurse and thirty all have /ur/."}, {"k": "p_erirur", "p": "Tap the word with /ur/ spelled er.", "t": "tap", "c": ["Each", "person", "brought", "a", "snack."], "a": 1, "w": "In person, er spells the /ur/ sound, as in her."}, {"k": "p_erirur", "p": "Which word has the same /ur/ spelling as surprise?", "c": ["turtle", "truly", "tour", "tulip"], "a": 0, "w": "Turtle and surprise both spell /ur/ with ur. Truly, tour and tulip do not have the /ur/ sound."}, {"k": "p_erirur", "p": "Which word correctly fills the blank?", "x": "Each ______ of the team got a medal.", "c": ["member", "membur", "membir", "membear"], "a": 0, "w": "Member ends with er, the most common spelling of /ur/ at the end of a word."}, {"k": "p_arorair", "p": "Which word has the /air/ sound spelled are?", "c": ["square", "stairs", "bear", "there"], "a": 0, "w": "In square, are spells /air/. Stairs, bear and there have the same sound with other spellings."}, {"k": "p_arorair", "p": "Which word correctly fills the blank?", "x": "We carried the boxes ______ to my bedroom.", "c": ["upstairs", "upstares", "upstears", "upsters"], "a": 0, "w": "Upstairs is up plus stairs. The /air/ sound in stairs is spelled air."}, {"k": "p_arorair", "p": "Which word has /or/ spelled our?", "c": ["fourteen", "hour", "flour", "sour"], "a": 0, "w": "In fourteen, our says /or/, as in four. In hour, flour and sour, our sounds like the word our."}, {"k": "p_arorair", "p": "Which word has the /ar/ sound, as in car?", "c": ["harvest", "warm", "award", "quarter"], "a": 0, "w": "In harvest, ar says /ar/, as in car. After w or qu, ar usually says /or/, as in warm."}, {"k": "p_arorair", "p": "Which word spells the /or/ sound with ore?", "c": ["chores", "court", "forward", "support"], "a": 0, "w": "Chores spells /or/ with ore. Court uses our, and forward and support use or."}, {"k": "p_arorair", "p": "Which word is spelled correctly?", "c": ["carefully", "carefuly", "cairfully", "carefullie"], "a": 0, "w": "Care spells /air/ with are. Then add ful and ly: carefully has two l's."}, {"k": "p_arorair", "p": "How many syllables are in the word important?", "c": ["3", "2", "4", "1"], "a": 0, "w": "Important has three syllables: im, por, tant."}, {"k": "p_arorair", "p": "Which letters spell the /or/ sound in the first syllable of forward?", "c": ["or", "ar", "our", "ore"], "a": 0, "w": "The first syllable of forward is for, so /or/ is spelled or."}, {"k": "p_arorair", "p": "Which word does NOT have the /air/ sound?", "c": ["harvest", "prepare", "repair", "airport"], "a": 0, "w": "Harvest has /ar/, as in car. Prepare, repair and airport all have /air/."}, {"k": "p_closed", "p": "How should you divide suggest into syllables?", "c": ["sug gest", "su ggest", "sugg est", "sugge st"], "a": 0, "w": "When two consonants sit between vowels, divide between them: sug gest. Gest ends in a consonant, so the e is short."}, {"k": "p_closed", "p": "Which word has two closed syllables?", "c": ["victim", "robot", "music", "pilot"], "a": 0, "w": "Vic and tim both end in a consonant, so both vowels are short. The other words begin with open syllables."}, {"k": "p_closed", "p": "Which word divides between two middle consonants, like nap kin?", "c": ["dentist", "tiger", "silent", "open"], "a": 0, "w": "Dentist divides as den tist, between n and t. Tiger, silent and open divide after the first vowel."}, {"k": "p_closed", "p": "Which word correctly fills the blank?", "x": "We ______ that you bring a jacket on the field trip.", "c": ["suggest", "sugest", "suggist", "sujest"], "a": 0, "w": "Suggest has a double g: sug gest. The second syllable is closed, so it has short e."}, {"k": "p_closed", "p": "Why is the u short in the first syllable of function?", "c": ["The syllable ends in a consonant.", "The syllable ends in a vowel.", "The word ends in a silent e.", "The u is part of a vowel team."], "a": 0, "w": "Func ends with a consonant, so it is a closed syllable. Closed syllables have short vowels."}, {"k": "p_closed", "p": "How many closed syllables are in the word happiest?", "c": ["2", "1", "3", "0"], "a": 0, "w": "Happiest is hap, pi, est. Hap and est end in consonants, so they are closed. Pi ends in a vowel, so it is open."}, {"k": "p_closed", "p": "Tap the word made of two closed syllables.", "t": "tap", "c": ["Our", "puppet", "show", "starts", "soon."], "a": 1, "w": "Puppet is pup pet. Each syllable ends in a consonant, so both are closed."}, {"k": "p_closed", "p": "Which shows express divided into syllables correctly?", "c": ["ex press", "e xpress", "expr ess", "exp ress"], "a": 0, "w": "Divide after ex. Both ex and press end in consonants, so they are closed syllables."}, {"k": "p_open", "p": "Where do you divide minor into syllables?", "c": ["mi nor", "min or", "m inor", "mino r"], "a": 0, "w": "Divide after the vowel: mi nor. Mi ends in a vowel, so it is open and the i is long."}, {"k": "p_open", "p": "Which word has an open first syllable?", "c": ["photo", "picnic", "napkin", "mitten"], "a": 0, "w": "Pho ends in a vowel, so it is open and the o says long o. The others start with closed syllables."}, {"k": "p_open", "p": "Which word has an open syllable that says long i?", "c": ["quietly", "quilt", "quickly", "quiver"], "a": 0, "w": "Quietly is qui, et, ly. Qui ends in a vowel, so the i is long. The others have short i."}, {"k": "p_open", "p": "How many syllables are in the word equation?", "c": ["3", "4", "2", "5"], "a": 0, "w": "Equation has three syllables: e, qua, tion."}, {"k": "p_open", "p": "Which word correctly fills the blank?", "x": "After an hour of climbing, we ______ reached the top.", "c": ["finally", "finaly", "finnally", "fineally"], "a": 0, "w": "Fi is an open syllable, so the i is long. Add ly to final to make finally, with two l's."}, {"k": "p_open", "p": "Why is the e long in the first syllable of equation?", "c": ["The syllable ends with a vowel.", "The syllable ends with a consonant.", "The e is followed by r.", "The word has a silent e."], "a": 0, "w": "E is a syllable by itself and ends with a vowel. Open syllables usually have long vowels."}, {"k": "p_open", "p": "Which shows because divided into syllables correctly?", "c": ["be cause", "bec ause", "beca use", "b ecause"], "a": 0, "w": "Divide after the e: be cause. Be ends in a vowel, so it is an open syllable."}, {"k": "p_vowelr", "p": "Where do you divide garden into syllables?", "c": ["gar den", "ga rden", "gard en", "g arden"], "a": 0, "w": "Keep the a and r together: gar den. A vowel followed by r stays in one syllable."}, {"k": "p_vowelr", "p": "Which word starts with a vowel r syllable?", "c": ["forty", "frozen", "final", "funny"], "a": 0, "w": "For has a vowel followed by r, so it is a vowel r syllable. The fr in frozen is a blend, not a vowel r."}, {"k": "p_vowelr", "p": "How many syllables are in the word circulate?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Circulate has three syllables: cir, cu, late. Cir is a vowel r syllable."}, {"k": "p_vowelr", "p": "Which word correctly fills the blank?", "x": "The river's strong ______ carried the leaf downstream.", "c": ["current", "currint", "curent", "kurrent"], "a": 0, "w": "Current is cur rent. The u and r stay together in cur, and the word has a double r."}, {"k": "p_vowelr", "p": "Which word ends with a vowel r syllable?", "c": ["depart", "deposit", "defend", "decide"], "a": 0, "w": "Depart ends with part, where the a and r stay together. The other words do not end with a vowel r."}, {"k": "p_vowelr", "p": "Tap the word with a vowel r syllable.", "t": "tap", "c": ["My", "mom", "baked", "a", "dessert."], "a": 4, "w": "Dessert is des sert. In sert, the e and r stay together in one syllable."}, {"k": "p_vowelr", "p": "Which syllable in merchandise is a vowel r syllable?", "c": ["mer", "chan", "dise", "me"], "a": 0, "w": "Merchandise is mer, chan, dise. In mer, the e and r stay together."}, {"k": "p_vteam", "p": "Where do you divide teaspoon into syllables?", "c": ["tea spoon", "teas poon", "te aspoon", "teasp oon"], "a": 0, "w": "Keep ea together in tea and oo together in spoon. Vowel teams stay in the same syllable."}, {"k": "p_vteam", "p": "What sound does aigh make in the word straight?", "c": ["long a, as in cake", "long i, as in kite", "short a, as in cat", "the sound in saw"], "a": 0, "w": "In straight, aigh spells long a, the same sound as eigh in eight."}, {"k": "p_vteam", "p": "Which word correctly fills the blank?", "x": "Losing one game will not ______ our team.", "c": ["disappoint", "dissapoint", "disapoint", "disappiont"], "a": 0, "w": "Disappoint is dis, ap, point. Keep the vowel team oi together in point."}, {"k": "p_vteam", "p": "Which word has a vowel team that says long o?", "c": ["unknown", "unlock", "undo", "unlike"], "a": 0, "w": "In unknown, ow is a vowel team that says long o. The kn spells /n/ because the k is silent."}, {"k": "p_vteam", "p": "How many syllables are in the word beautiful?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Beautiful has three syllables: beau, ti, ful. The vowel team eau stays together."}, {"k": "p_vteam", "p": "Tap the word with a vowel team syllable.", "t": "tap", "c": ["Prices", "will", "increase", "next", "month."], "a": 2, "w": "Increase is in crease. The ea team spells long e and stays in one syllable."}, {"k": "p_cle", "p": "How do you divide jungle into syllables?", "c": ["jun gle", "jung le", "ju ngle", "jungl e"], "a": 0, "w": "In a consonant le word, the consonant before le joins it: jun gle."}, {"k": "p_cle", "p": "Which word ends with a consonant le syllable?", "c": ["circle", "circus", "circuit", "certain"], "a": 0, "w": "Circle ends with cle, a consonant plus le. The other words end differently."}, {"k": "p_cle", "p": "Which word correctly fills the blank?", "x": "Is it ______ to finish the project by noon?", "c": ["possible", "possable", "possibul", "posible"], "a": 0, "w": "Possible is pos, si, ble. It ends with ible, and ble is a consonant le syllable."}, {"k": "p_cle", "p": "How many syllables are in the word invisible?", "c": ["4", "3", "5", "2"], "a": 0, "w": "Invisible has four syllables: in, vis, i, ble."}, {"k": "p_cle", "p": "Which word is spelled correctly?", "c": ["puzzle", "puzzel", "puzle", "puzzul"], "a": 0, "w": "Puzzle is puz zle. It has a double z and ends with the consonant le syllable zle."}, {"k": "p_cle", "p": "What is the last syllable of terrible?", "c": ["ble", "ible", "rible", "le"], "a": 0, "w": "Terrible is ter, ri, ble. The consonant before le joins it to make ble."}, {"k": "p_vce", "p": "Which syllable in complete has a vowel, consonant, silent e?", "c": ["plete", "com", "comp", "let"], "a": 0, "w": "In plete, the silent e makes the first e long. Com is a closed syllable."}, {"k": "p_vce", "p": "Which word has a VCe syllable?", "c": ["arrive", "arrow", "army", "arrest"], "a": 0, "w": "Rive has i, a consonant, then silent e, so the i is long. The other words have no silent e."}, {"k": "p_vce", "p": "Which word correctly fills the blank?", "x": "Please ______ me for being late.", "c": ["excuse", "excoose", "excus", "ecxuse"], "a": 0, "w": "Cuse has u, a consonant, then silent e, so the u says long u."}, {"k": "p_vce", "p": "How many syllables are in the word telephone?", "c": ["3", "2", "4", "5"], "a": 0, "w": "Telephone has three syllables: tel, e, phone. The final e is silent."}, {"k": "p_vce", "p": "Tap the word with a VCe syllable.", "t": "tap", "c": ["The", "dog", "felt", "hopeless", "without", "his", "ball."], "a": 3, "w": "Hopeless is hope plus less. In hope, the silent e makes the o long."}, {"k": "p_homograph", "p": "What does record mean in this sentence?", "x": "Our class will record the song this afternoon.", "c": ["to save sound to play later", "a list of facts", "the best ever done", "a flat music disc"], "a": 0, "w": "Here record is a verb, so you say re CORD. It means to save sound."}, {"k": "p_homograph", "p": "In which sentence do you say object with the stress on the FIRST syllable?", "c": ["A shiny object sat on the shelf.", "Many people object to the rule.", "Did anyone object to the plan?", "They object to loud music."], "a": 0, "w": "In the first sentence, object is a noun meaning a thing, so you say OB ject."}, {"k": "p_homograph", "p": "What does present mean in this sentence?", "x": "The class will present the play on Friday.", "c": ["to show to an audience", "a gift", "right now", "here, not absent"], "a": 0, "w": "Here present is a verb, said pre SENT. It means to show something to others."}, {"k": "p_homograph", "p": "Which sentence uses produce to mean fruits and vegetables?", "c": ["The market sells fresh produce.", "Bees produce honey.", "These trees produce apples.", "Cows produce milk."], "a": 0, "w": "In the first sentence, produce is a noun, said PRO duce. In the others, it is a verb meaning to make."}, {"k": "p_homograph", "p": "What does project mean in this sentence?", "x": "The machine will project the movie onto the wall.", "c": ["to shine a picture onto something", "a piece of schoolwork", "a plan you work on", "a kind of movie"], "a": 0, "w": "Here project is a verb, said pro JECT. The machine shines the movie onto the wall."}, {"k": "p_oo", "p": "Which word has the short oo sound, as in book?", "c": ["goodness", "afternoon", "loose", "smoothly"], "a": 0, "w": "In goodness, oo says the sound in book. In the others, oo says the sound in moon."}, {"k": "p_oo", "p": "In which word does ew make the sound in moon?", "c": ["newspaper", "sewing", "knowing", "blowing"], "a": 0, "w": "In newspaper, ew says the sound in moon. In sewing, ew says long o."}, {"k": "p_oo", "p": "Which word correctly fills the blank?", "x": "You ______ wear a helmet when you ride a bike.", "c": ["should", "shood", "shuld", "shoud"], "a": 0, "w": "Should has the vowel sound in book, spelled oul. The l is silent."}, {"k": "p_oo", "p": "Which word has the same vowel sound as pulled?", "c": ["mistook", "swooped", "smoothly", "afternoon"], "a": 0, "w": "Pulled and mistook both have the vowel sound in book. The others have the sound in moon."}, {"k": "p_oo", "p": "Tap the word with the vowel sound in moon.", "t": "tap", "c": ["We", "had", "snacks", "by", "the", "poolside."], "a": 5, "w": "In poolside, oo says the sound in moon."}, {"k": "p_nounsuf1", "p": "The suffix ology means the study of. What does geology mean?", "c": ["the study of the earth", "a person who digs", "full of rocks", "a map of land"], "a": 0, "w": "Geo means earth and ology means the study of, so geology is the study of the earth."}, {"k": "p_nounsuf1", "p": "Which word correctly fills the blank?", "x": "Each ______ in the spelling bee got a ribbon.", "c": ["contestant", "contestent", "contestint", "contestunt"], "a": 0, "w": "Add the suffix ant, meaning a person who, to contest. A contestant takes part in a contest."}, {"k": "p_nounsuf1", "p": "Which word means a person who survives?", "c": ["survivor", "surviver", "survivant", "survivery"], "a": 0, "w": "Drop the final e in survive and add or, meaning a person who."}, {"k": "p_nounsuf1", "p": "Add the suffix ery to brave. Which word is correct?", "c": ["bravery", "braveery", "bravry", "bravary"], "a": 0, "w": "Drop the final e in brave, then add ery. Bravery means the quality of being brave."}, {"k": "p_roots1", "p": "The root spec means look. Which word means looked at closely?", "c": ["inspected", "invented", "constructed", "instructed"], "a": 0, "w": "Inspected has the root spec, meaning look. To inspect is to look closely."}, {"k": "p_roots1", "p": "Which part of construction means build?", "c": ["struct", "con", "tion", "ruct"], "a": 0, "w": "The Latin root struct means build. A construction is something that is built."}, {"k": "p_roots1", "p": "What does the root vent mean in invention and adventure?", "c": ["come", "build", "look", "letters"], "a": 0, "w": "The Latin root vent means come. An invention is an idea that comes to someone."}, {"k": "p_roots1", "p": "Which word correctly fills the blank?", "x": "We read poems and novels in our ______ class.", "c": ["literature", "litterature", "literture", "litrature"], "a": 0, "w": "Literature has the root liter, meaning letters. It names written works like stories and poems."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "My voice was ______ after cheering at the game.", "c": ["hoarse", "horse", "horns", "hours"], "a": 0, "w": "Hoarse means rough sounding. Horse sounds the same but names an animal."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "May I have a ______ of pie?", "c": ["piece", "peace", "peas", "pace"], "a": 0, "w": "A piece is a part of something. Peace sounds the same but means calm."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "Tallahassee is the ______ of Florida.", "c": ["capital", "capitol", "captain", "capable"], "a": 0, "w": "A capital is a city where a government meets. A capitol is the building itself."}, {"k": "p_homophone", "p": "Which word correctly fills the blank?", "x": "I can't decide ______ to bring my jacket.", "c": ["whether", "weather", "wither", "feather"], "a": 0, "w": "Whether is used when there is a choice. Weather sounds the same but means rain, snow or sunshine."}, {"k": "p_aw", "p": "Which word has the sound in saw spelled au?", "c": ["fault", "laugh", "gauge", "beautiful"], "a": 0, "w": "In fault, au says the sound in saw. In laugh, gauge and beautiful, au makes other sounds."}, {"k": "p_aw", "p": "Which word correctly fills the blank?", "x": "The rocket ______ into space at dawn.", "c": ["launched", "lawnched", "lonched", "launcht"], "a": 0, "w": "Launch spells the vowel sound with au. Add ed to make launched."}, {"k": "p_aw", "p": "Which word has the sound in saw spelled alk?", "c": ["stalk", "stack", "stake", "stark"], "a": 0, "w": "In stalk, alk says the sound in walk and talk. The l is silent."}, {"k": "p_aw", "p": "Which word is spelled correctly?", "c": ["awkward", "akward", "awkwerd", "aukward"], "a": 0, "w": "Awkward begins with awk and ends with ward. The aw spells the sound in saw."}, {"k": "p_nounsuf2", "p": "Add the suffix ness to ill. Which word is correct?", "c": ["illness", "ilness", "illnes", "illniss"], "a": 0, "w": "Keep both l's in ill and add ness. Illness means being sick."}, {"k": "p_nounsuf2", "p": "Which suffix turns exhaust into a noun?", "c": ["tion", "sion", "ty", "ment"], "a": 0, "w": "Exhaustion ends with tion and means being very tired. Exhaust already ends in t, so you just add ion."}, {"k": "p_nounsuf2", "p": "Which word correctly fills the blank?", "x": "Our town ______ voted to build a new park.", "c": ["government", "governmint", "goverment", "governmant"], "a": 0, "w": "Add ment to govern. Remember the n at the end of govern before ment."}, {"k": "p_nounsuf2", "p": "Which word is the noun form of safe?", "c": ["safety", "safetion", "safement", "safesion"], "a": 0, "w": "Keep the e in safe and add ty to make safety."}, {"k": "p_compound", "p": "Which compound word is written with a hyphen?", "c": ["well-being", "each other", "police officer", "sunflower"], "a": 0, "w": "Well-being joins two words with a hyphen. Each other and police officer are open, and sunflower is closed."}, {"k": "p_compound", "p": "Which is an open compound word, written as two separate words?", "c": ["polar region", "ready-made", "self-discipline", "nail-biter"], "a": 0, "w": "Polar region is two words with a space between them. The other compounds use hyphens."}, {"k": "p_compound", "p": "Which correctly fills the blank?", "x": "My friends and I help ______ with homework.", "c": ["each other", "eachother", "each-other", "eachothr"], "a": 0, "w": "Each other is an open compound, so it is written as two separate words."}, {"k": "p_compound", "p": "Which spelling is correct in this sentence?", "x": "Practicing piano every day takes ______.", "c": ["self-discipline", "selfdiscipline", "self discipline", "self-disipline"], "a": 0, "w": "Self-discipline joins self and discipline with a hyphen. Discipline has an sc in the middle."}, {"k": "p_schwa", "p": "Which word correctly fills the blank?", "x": "The nurse works at the ______ downtown.", "c": ["hospital", "hospitle", "hospitel", "hospitol"], "a": 0, "w": "Hospital ends with the /el/ sound spelled al, like medical and signal."}, {"k": "p_schwa", "p": "Which word is spelled correctly?", "c": ["fossil", "fossel", "fossle", "fossal"], "a": 0, "w": "Fossil ends with the /el/ sound spelled il, like pencil."}, {"k": "p_schwa", "p": "Which word ends with the /er/ sound spelled or?", "c": ["honor", "another", "glacier", "collar"], "a": 0, "w": "Honor ends with or. Another and glacier end with er, and collar ends with ar."}, {"k": "p_schwa", "p": "Which spelling is correct for the glass you look into to see yourself?", "c": ["mirror", "mirrer", "mirrar", "mirrir"], "a": 0, "w": "Mirror ends with the /er/ sound spelled or. It has a double r in the middle."}, {"k": "p_prefix1", "p": "What does misspell mean?", "c": ["to spell wrongly", "to spell again", "to spell before", "to spell slowly"], "a": 0, "w": "The prefix mis means wrongly, so misspell means to spell wrongly."}, {"k": "p_prefix1", "p": "Which word is spelled correctly?", "c": ["misspell", "mispell", "misspel", "mispel"], "a": 0, "w": "Add mis to spell without changing either part. That gives you two s's and two l's."}, {"k": "p_prefix1", "p": "Which word correctly fills the blank?", "x": "The cousins were ______ after a long summer apart.", "c": ["reunited", "reeunited", "reunitted", "reunighted"], "a": 0, "w": "Add re, meaning again, to united. Reunited means brought together again."}, {"k": "p_prefix1", "p": "Which word means from the time before written history?", "c": ["prehistoric", "rehistoric", "dishistoric", "mishistoric"], "a": 0, "w": "The prefix pre means before. Prehistoric means before history was written down."}, {"k": "p_silent", "p": "Which letter is silent in design?", "c": ["g", "s", "d", "n"], "a": 0, "w": "In design, the g is silent. You hear it in designate, but not in design."}, {"k": "p_silent", "p": "Which word has a silent w?", "c": ["written", "window", "sweater", "west"], "a": 0, "w": "In written, wr spells /r/ and the w is silent. You hear the w in the other words."}, {"k": "p_silent", "p": "Which word has a silent k?", "c": ["knowledge", "kindness", "sketch", "backpack"], "a": 0, "w": "In knowledge, kn spells /n/ and the k is silent. You hear the k in the other words."}, {"k": "p_silent", "p": "Tap the word with a silent h.", "t": "tap", "c": ["A", "ghost", "story", "can", "be", "fun."], "a": 1, "w": "In ghost, gh spells /g/ and the h is silent."}, {"k": "p_ouoi", "p": "Which word has the /oi/ sound spelled oy?", "c": ["loyal", "noisy", "moisture", "poison"], "a": 0, "w": "In loyal, oy spells /oi/. Noisy, moisture and poison spell /oi/ with oi."}, {"k": "p_ouoi", "p": "Which word correctly fills the blank?", "x": "The top of the ______ was covered in snow.", "c": ["mountain", "mowntain", "mountin", "mountian"], "a": 0, "w": "Mountain spells /ou/ with ou and ends with tain."}, {"k": "p_ouoi", "p": "In which word does ow make the sound in cow?", "c": ["powerful", "snowy", "growing", "knowing"], "a": 0, "w": "In powerful, ow says /ou/, as in cow. In snowy, growing and knowing, ow says long o."}, {"k": "p_ouoi", "p": "What sound does ou make in the word amount?", "c": ["/ou/, as in cow", "the sound in moon", "long o, as in boat", "short u, as in cup"], "a": 0, "w": "In amount, ou says /ou/, just like in loud and count."}, {"k": "p_roots2", "p": "The root aud means hear. Which word means loud enough to be heard?", "c": ["audible", "visible", "uniform", "proceed"], "a": 0, "w": "Audible has the root aud, meaning hear. Visible means able to be seen."}, {"k": "p_roots2", "p": "What does the root vis mean in vision and visualize?", "c": ["see", "hear", "shape", "go"], "a": 0, "w": "The Latin root vis means see. Vision is the ability to see."}, {"k": "p_roots2", "p": "Which part of uniform means shape?", "c": ["form", "uni", "for", "orm"], "a": 0, "w": "The root form means shape. Uni means one, so a uniform has one shape or style for everyone."}, {"k": "p_roots2", "p": "What does recede mean in this sentence?", "x": "After the storm, the flood waters began to recede.", "c": ["go back", "rise up", "freeze", "get louder"], "a": 0, "w": "The root cede means go and re means back. To recede is to go back."}, {"k": "p_adjsuf", "p": "Add the suffix ful to peace. Which word is correct?", "c": ["peaceful", "peacful", "peacefull", "peaseful"], "a": 0, "w": "Keep the e in peace and add ful. The suffix ful has only one l."}, {"k": "p_adjsuf", "p": "Which word correctly fills the blank?", "x": "The dancers gave an ______ show.", "c": ["impressive", "impressful", "impressent", "impressic"], "a": 0, "w": "Add the suffix ive to impress to make the adjective impressive."}, {"k": "p_adjsuf", "p": "Add the suffix y to shine. Which word is correct?", "c": ["shiny", "shiney", "shinny", "shiniy"], "a": 0, "w": "Drop the final e in shine before adding y. Shiny means bright."}, {"k": "p_adjsuf", "p": "Which word correctly fills the blank?", "x": "Our town has a ______ lighthouse that is very old.", "c": ["historic", "historyc", "historick", "historik"], "a": 0, "w": "Drop the y in history and add ic to make historic."}, {"k": "p_irrpast", "p": "What is the past tense of throw?", "c": ["threw", "throwed", "through", "throwd"], "a": 0, "w": "Throw is irregular. Its past tense is threw, not throwed. Through sounds the same but means something else."}, {"k": "p_irrpast", "p": "Which word correctly fills the blank?", "x": "Yesterday, we ______ snacks to the picnic.", "c": ["brought", "bringed", "brang", "brung"], "a": 0, "w": "Bring is irregular. Its past tense is brought."}, {"k": "p_irrpast", "p": "Which sentence uses the correct past tense?", "c": ["The bell rang at noon.", "The bell ringed at noon.", "The bell rung at noon.", "The bell ranged at noon."], "a": 0, "w": "Ring is irregular. Its past tense is rang."}, {"k": "p_irrpast", "p": "Tap the irregular past tense verb.", "t": "tap", "c": ["The", "sunflower", "grew", "very", "tall."], "a": 2, "w": "Grew is the past tense of grow. It changes spelling instead of adding ed."}, {"k": "p_endings", "p": "Add ing to create. Which word is correct?", "c": ["creating", "createing", "creatting", "creatin"], "a": 0, "w": "Drop the final e in create before adding ing."}, {"k": "p_endings", "p": "Which word correctly fills the blank?", "x": "We are ______ at the park on the way home.", "c": ["stopping", "stoping", "stopeing", "stopinng"], "a": 0, "w": "Stop has one short vowel and ends in one consonant, so double the p before adding ing."}, {"k": "p_endings", "p": "Why is the r doubled in referred?", "c": ["The last syllable is stressed and ends in one vowel and one consonant.", "Refer ends with a silent e.", "Every word doubles its last letter before ed.", "The e in refer is long."], "a": 0, "w": "Refer is said re FER. The stressed last syllable ends in one vowel and one consonant, so double the r."}, {"k": "p_endings", "p": "Add ed to assemble. Which word is correct?", "c": ["assembled", "assembleed", "assembbled", "assembeled"], "a": 0, "w": "Assemble ends in e, so just add d to make assembled."}, {"k": "p_prefix2", "p": "What does the prefix pro mean in promote?", "c": ["forward", "again", "not", "under"], "a": 0, "w": "The prefix pro means forward. To promote someone is to move them forward."}, {"k": "p_prefix2", "p": "Which word is spelled correctly?", "c": ["embarrass", "embarass", "embarras", "imbarrass"], "a": 0, "w": "Embarrass starts with em and has a double r and a double s."}, {"k": "p_prefix2", "p": "Which word correctly fills the blank?", "x": "Our coach will ______ us to try our best.", "c": ["encourage", "incourage", "encurage", "encorage"], "a": 0, "w": "Add en, meaning in, to courage. To encourage is to put courage in someone."}, {"k": "p_prefix2", "p": "What does import mean?", "c": ["to bring goods into a country", "to send goods out of a country", "to keep goods in storage", "to sell goods at a store"], "a": 0, "w": "The prefix im means into and port means carry. To import is to carry goods into a country."}, {"k": "p_plurals", "p": "What is the plural of hero?", "c": ["heroes", "heros", "heroies", "heroz"], "a": 0, "w": "Hero is one of the words ending in o that adds es, like potatoes and tomatoes."}, {"k": "p_plurals", "p": "Which word correctly fills the blank?", "x": "Grandma tells funny ______ about growing up on a farm.", "c": ["stories", "storys", "storyes", "storris"], "a": 0, "w": "Story ends in a consonant plus y, so change the y to i and add es."}, {"k": "p_plurals", "p": "What is the plural of wolf?", "c": ["wolves", "wolfs", "wolfes", "wolvs"], "a": 0, "w": "Change the f in wolf to v and add es to make wolves."}, {"k": "p_plurals", "p": "Which word correctly fills the blank?", "x": "Brush your ______ twice a day.", "c": ["teeth", "tooths", "teeths", "toothes"], "a": 0, "w": "Tooth is an irregular noun. Its plural changes the vowel to make teeth."}, {"k": "p_sciroots", "p": "The root mech means machine. Who is a person who fixes machines?", "c": ["mechanic", "physician", "chemist", "cyclist"], "a": 0, "w": "Mechanic has the root mech, meaning machine. A mechanic fixes machines."}, {"k": "p_sciroots", "p": "What does the root cycle mean in bicycle and recycle?", "c": ["circle or wheel", "body", "machine", "apart"], "a": 0, "w": "Cycle means circle or wheel. A bicycle has two wheels."}, {"k": "p_sciroots", "p": "Which part of physician means body or nature?", "c": ["phys", "cian", "ian", "sic"], "a": 0, "w": "The root phys means body or nature. A physician is a doctor who cares for the body."}, {"k": "p_sciroots", "p": "Which word correctly fills the blank?", "x": "Scientists mix ______ carefully in the lab.", "c": ["chemicals", "kemicals", "chemicles", "chemacals"], "a": 0, "w": "Chemicals starts with the root chem, where ch spells /k/."}, {"k": "p_prefix3", "p": "What does micro mean in microscope?", "c": ["small", "life", "out", "again"], "a": 0, "w": "Micro means small. A microscope helps you see very small things."}, {"k": "p_prefix3", "p": "The prefix bio means life. What does a biologist study?", "c": ["living things", "rocks", "stars", "weather"], "a": 0, "w": "Bio means life, so a biologist studies living things like plants and animals."}, {"k": "p_prefix3", "p": "What does exterior mean in this sentence?", "x": "The exterior of the house is painted blue.", "c": ["the outside", "the inside", "the roof", "the floor"], "a": 0, "w": "Ex means out, so the exterior is the outside part of something."}, {"k": "p_prefix3", "p": "Which word means a person who moves into a new country to live?", "c": ["immigrant", "biography", "microwave", "reaction"], "a": 0, "w": "The prefix im means into. An immigrant moves into a new country."}, {"k": "g_tense", "p": "Which verb best completes the sentence?", "x": "If it rains tomorrow, we ______ the picnic indoors.", "c": ["will hold", "held", "had held", "holding"], "a": 0, "w": "The if part is about tomorrow, so the result needs the future tense: will hold."}, {"k": "g_tense", "p": "Which verb phrase best completes the sentence?", "x": "If I had known about the test, I ______ harder.", "c": ["would have studied", "will study", "study", "am studying"], "a": 0, "w": "If I had known talks about the past and something that did not happen, so the result is would have studied."}, {"k": "g_tense", "p": "Which sentence uses verb tense correctly to show the order of events?", "c": ["After we finished lunch, we went outside.", "After we finish lunch, we went outside.", "After we will finish lunch, we went outside.", "After we finishing lunch, we went outside."], "a": 0, "w": "Both actions happened in the past, so both verbs are past tense: finished and went."}, {"k": "g_tense", "p": "What tense is the verb in this sentence?", "x": "Next summer, my cousins will visit the coast.", "c": ["future", "past", "present", "past perfect"], "a": 0, "w": "Next summer has not happened yet. Will visit is the future tense."}, {"k": "g_tense", "p": "Which verb shows the action is happening at this moment?", "x": "Right now, the puppy ______ in the sun.", "c": ["is sleeping", "slept", "will sleep", "had slept"], "a": 0, "w": "Right now tells us the action is going on at this moment, so is sleeping fits."}, {"k": "g_tense", "p": "Which verb best completes the sentence?", "x": "Yesterday, Grandpa ______ a birdhouse for the yard.", "c": ["built", "builds", "will build", "is building"], "a": 0, "w": "Yesterday is in the past, so the verb needs the past tense: built."}, {"k": "g_tense", "p": "Which sentence shows a condition and its result correctly?", "c": ["If you water the seeds, they will sprout.", "If you water the seeds, they sprouted.", "If you will water the seeds, they sprouted.", "If you watering the seeds, they will sprout."], "a": 0, "w": "The if part uses the present tense, and the result uses the future tense to show what will happen next."}, {"k": "g_tense", "p": "Which verb fits the time in this sentence?", "x": "Tomorrow, when the bell rings, the students ______ to the gym.", "c": ["will walk", "walked", "had walked", "were walking"], "a": 0, "w": "Tomorrow tells us the action has not happened yet, so the future tense will walk is correct."}, {"k": "g_tense", "p": "Which words are the time clue that tells you which tense to use?", "x": "Last night, Nora ______ the stars through a telescope.", "c": ["Last night", "Nora", "the stars", "a telescope"], "a": 0, "w": "Last night shows the action is in the past, so the verb should be past tense, like watched."}, {"k": "g_tense", "p": "Which verb best completes the sentence?", "x": "If our team wins this game, we ______ to the finals.", "c": ["will go", "went", "had gone", "would have gone"], "a": 0, "w": "Wins this game describes a possible future event, so the result needs the future tense: will go."}, {"k": "g_perfect", "p": "Which verb best completes the sentence?", "x": "By the time we arrived, the movie ______.", "c": ["had started", "has started", "will have started", "starts"], "a": 0, "w": "The movie started before we arrived, and both are in the past. The past perfect, had started, shows the earlier action."}, {"k": "g_perfect", "p": "Which verb is in the present perfect tense?", "c": ["have planted", "had planted", "will have planted", "planted"], "a": 0, "w": "The present perfect uses has or have plus a past participle, like have planted."}, {"k": "g_perfect", "p": "What tense is the verb in this sentence?", "x": "By June, Maya will have finished twenty books.", "c": ["future perfect", "past perfect", "present perfect", "simple future"], "a": 0, "w": "Will have finished is the future perfect. It shows an action that will be done before a future time."}, {"k": "g_perfect", "p": "Which verb best completes the sentence?", "x": "Liam ______ the piano since he was five.", "c": ["has played", "had play", "will have played", "plays"], "a": 0, "w": "Since he was five shows an action that started in the past and is still going on. That calls for the present perfect: has played."}, {"k": "g_perfect", "p": "Which sentence uses the past perfect correctly?", "c": ["Ella had eaten breakfast before the bus came.", "Ella had ate breakfast before the bus came.", "Ella has eaten breakfast before the bus came.", "Ella will have eaten breakfast before the bus came."], "a": 0, "w": "Had eaten shows breakfast was finished before another past event: the bus coming."}, {"k": "g_perfect", "p": "Which verb completes the future perfect tense?", "x": "By next week, the workers ______ the new bridge.", "c": ["will have built", "have built", "had built", "will building"], "a": 0, "w": "By next week points to a future time. Will have built shows the job will be done before then."}, {"k": "g_perfect", "p": "Tap the helping verb that makes this verb present perfect.", "t": "tap", "c": ["Our", "class", "has", "collected", "two", "hundred", "cans", "for", "the", "food", "drive."], "a": 2, "w": "Has plus collected makes the present perfect. It shows an action that happened at some point up to now."}, {"k": "g_perfect", "p": "What is the correct present perfect form of the verb grow?", "c": ["has grown", "has grew", "had grown", "is growing"], "a": 0, "w": "The present perfect uses has or have plus the past participle. The past participle of grow is grown."}, {"k": "g_perfect", "p": "Which event happened FIRST?", "x": "When Dad got home, we had already cleaned the kitchen.", "c": ["We cleaned the kitchen.", "Dad got home.", "Dad cleaned the kitchen.", "We cooked dinner."], "a": 0, "w": "Had cleaned is the past perfect. It shows the cleaning was finished before Dad got home."}, {"k": "g_perfect", "p": "Which sentence uses the future perfect tense?", "c": ["By noon, the snow will have melted.", "By noon, the snow had melted.", "By noon, the snow has melted.", "By noon, the snow melted."], "a": 0, "w": "Will have melted is the future perfect. It tells what will be finished by a time that has not come yet."}, {"k": "g_shift", "p": "Which sentence has an incorrect shift in verb tense?", "c": ["Jake opened the door and runs outside.", "Jake opened the door and ran outside.", "Jake opens the door and runs outside.", "Jake will open the door and run outside."], "a": 0, "w": "Opened is past tense, but runs is present tense. The verbs should match, like opened and ran."}, {"k": "g_shift", "p": "Which verb should replace jumps to keep the tense the same?", "x": "The frog sat on a lily pad and then jumps into the pond.", "c": ["jumped", "jumping", "will jump", "is jumping"], "a": 0, "w": "Sat is past tense, so the second verb should be past tense too: jumped."}, {"k": "g_shift", "p": "Which verb shifts tense incorrectly?", "x": "Last weekend, my family went camping. We set up a tent by the lake. At night, we roast marshmallows over the fire.", "c": ["roast", "went", "set", "camping"], "a": 0, "w": "The paragraph tells about last weekend in the past tense. Roast should be roasted."}, {"k": "g_shift", "p": "Which sentence keeps the number the same?", "c": ["The dogs wagged their tails.", "The dogs wagged its tail.", "The dog wagged their tails.", "The dogs wags their tails."], "a": 0, "w": "Dogs is plural, so the plural pronoun their and the plural noun tails match it."}, {"k": "g_shift", "p": "Which sentence correctly fixes the shift in tense?", "x": "The breeze blows hard, and the trees bent.", "c": ["The breeze blew hard, and the trees bent.", "The breeze blew hard, and the trees bends.", "The breeze blowing hard, and the trees bent.", "The breeze blows hard, and the trees bended."], "a": 0, "w": "Blew and bent are both past tense, so the verbs now match."}, {"k": "g_shift", "p": "Which verb best completes the sentence without a shift?", "x": "Every morning, Rosa feeds the chickens and ______ the eggs.", "c": ["gathers", "gathered", "will gathered", "had gathered"], "a": 0, "w": "Feeds is present tense, so the second verb should be present tense too: gathers."}, {"k": "g_shift", "p": "How should the last sentence be written to match the rest of the paragraph?", "x": "Ben wakes up early on Saturdays. He eats a big breakfast. Then he rode his bike to the park.", "c": ["Then he rides his bike to the park.", "Then he riding his bike to the park.", "Then he had rode his bike to the park.", "Then he will rode his bike to the park."], "a": 0, "w": "The paragraph uses the present tense (wakes, eats), so the last verb should be present tense too: rides."}, {"k": "g_shift", "p": "Which sentence has a pronoun that does not match in number?", "c": ["The students raised his hands.", "The students raised their hands.", "The student raised his hand.", "The student raised her hand."], "a": 0, "w": "Students is plural, but his is singular. It should say their hands."}, {"k": "g_shift", "p": "Which sentence does NOT have a shift in verb tense?", "c": ["We planted seeds and watered them.", "We planted seeds and water them.", "We plant seeds and watered them.", "We will plant seeds and watered them."], "a": 0, "w": "Planted and watered are both past tense, so the tense stays the same."}, {"k": "g_shift", "p": "Why is this sentence incorrect?", "x": "Tomorrow, Mom will bake bread and sliced it for us.", "c": ["It shifts from future tense to past tense.", "It shifts from past tense to present tense.", "It has no verbs at all.", "It is missing a subject."], "a": 0, "w": "Will bake is future tense, but sliced is past tense. It should say will bake bread and slice it."}, {"k": "g_conj", "p": "Which coordinating conjunction best completes the sentence?", "x": "I wanted to go swimming, ______ the pool was closed.", "c": ["but", "so", "or", "for"], "a": 0, "w": "But shows contrast: wanting to swim versus the pool being closed."}, {"k": "g_conj", "p": "Which conjunction shows a result?", "x": "It started to rain, ______ we went inside.", "c": ["so", "nor", "yet", "or"], "a": 0, "w": "So shows a result. Because it started to rain, we went inside."}, {"k": "g_conj", "p": "Tap the coordinating conjunction.", "t": "tap", "c": ["Would", "you", "like", "apples", "or", "grapes", "with", "lunch?"], "a": 4, "w": "Or is a coordinating conjunction. It joins apples and grapes to show a choice."}, {"k": "g_conj", "p": "What does the conjunction and join in this sentence?", "x": "Dad and Uncle Ray fixed the fence.", "c": ["two nouns", "two verbs", "two sentences", "two adjectives"], "a": 0, "w": "And joins Dad and Uncle Ray. Both are nouns that name who fixed the fence."}, {"k": "g_conj", "p": "Which sentence uses a conjunction to join two independent clauses?", "c": ["Kim likes soccer, but her brother likes chess.", "Kim and her brother like games.", "Kim likes soccer and chess.", "Kim runs and kicks the ball."], "a": 0, "w": "Kim likes soccer and her brother likes chess can each stand alone. But joins these two independent clauses."}, {"k": "g_conj", "p": "In this sentence, what does the conjunction for mean?", "x": "We wore our coats, for the air was cold.", "c": ["because", "but", "or else", "and then"], "a": 0, "w": "Here, for is a conjunction that gives a reason. It means because."}, {"k": "g_conj", "p": "Which conjunction best completes the sentence?", "x": "Sam did not eat the peas, ______ did he eat the carrots.", "c": ["nor", "so", "for", "yet"], "a": 0, "w": "Nor joins two negative ideas. It often follows a sentence with not."}, {"k": "g_conj", "p": "Which conjunction best shows the surprising contrast?", "x": "The puppy was tiny, ______ it was very brave.", "c": ["yet", "or", "so", "nor"], "a": 0, "w": "Yet shows something surprising. Being tiny and being brave do not usually go together."}, {"k": "g_conj", "p": "What does the word But do at the start of the second sentence?", "x": "The trail was long and steep. But the view from the top was worth it.", "c": ["It shows a contrast with the sentence before.", "It shows a cause for the sentence before.", "It gives a choice between two things.", "It shows the order of events in time."], "a": 0, "w": "But at the start of a sentence still shows contrast. The trail was hard, but the view made it worth it."}, {"k": "g_conj", "p": "Which sentence uses or to show a choice?", "c": ["You can walk home, or you can ride the bus.", "You can walk home, or the bus was late.", "You can walk home, or I love walking.", "You can walk home or because it is near."], "a": 0, "w": "Or joins two options: walking home or riding the bus."}, {"k": "g_subconj", "p": "Which subordinating conjunction best completes the sentence?", "x": "______ it was snowing, school was canceled.", "c": ["Because", "Unless", "Although", "Until"], "a": 0, "w": "Because shows cause. The snow is the reason school was canceled."}, {"k": "g_subconj", "p": "What relationship does although show in this sentence?", "x": "Although the test was hard, Mia stayed calm.", "c": ["contrast", "cause", "time", "place"], "a": 0, "w": "Although shows contrast. The test was hard, but Mia stayed calm anyway."}, {"k": "g_subconj", "p": "Which word is the subordinating conjunction?", "x": "We can play outside unless it starts to storm.", "c": ["unless", "play", "outside", "starts"], "a": 0, "w": "Unless begins the dependent clause unless it starts to storm. It shows a condition."}, {"k": "g_subconj", "p": "Which subordinating conjunction shows that two actions happen at the same time?", "x": "Grandma hummed ______ she knitted the scarf.", "c": ["while", "unless", "although", "because"], "a": 0, "w": "While shows time. Grandma hummed and knitted at the same time."}, {"k": "g_correl", "p": "Which word completes the correlative conjunction pair?", "x": "You can choose ______ the red kite or the green kite.", "c": ["either", "neither", "both", "not only"], "a": 0, "w": "Either goes with or. Together they show a choice between two kites."}, {"k": "g_correl", "p": "Which word best completes the sentence?", "x": "______ my brother nor my sister likes spinach.", "c": ["Neither", "Either", "Both", "Whether"], "a": 0, "w": "Neither goes with nor. Together they show that not one of the two likes spinach."}, {"k": "g_correl", "p": "Which sentence uses a correlative conjunction pair correctly?", "c": ["Both the cat and the dog napped.", "Both the cat or the dog napped.", "Both the cat nor the dog napped.", "Both the cat but also the dog napped."], "a": 0, "w": "Both always pairs with and, so both the cat and the dog is correct."}, {"k": "g_correl", "p": "Which words complete the pair?", "x": "Our coach is not only fair ______ funny.", "c": ["but also", "and also", "or", "nor"], "a": 0, "w": "Not only pairs with but also to add a second, matching idea."}, {"k": "g_correl", "p": "Which correlative conjunctions belong in the blanks?", "x": "We could not decide ______ to hike ______ to swim.", "c": ["whether ... or", "neither ... or", "both ... nor", "either ... nor"], "a": 0, "w": "Whether and or work as a pair to show two choices."}, {"k": "g_combine", "p": "Which sentence best combines the two sentences?", "x": "The kitten is small. The kitten is fluffy.", "c": ["The kitten is small and fluffy.", "The kitten is small, the kitten is fluffy.", "The kitten small is fluffy.", "The kitten is small because it is fluffy."], "a": 0, "w": "Joining the two adjectives with and avoids repeating The kitten is."}, {"k": "g_combine", "p": "Which complex sentence best combines the ideas?", "x": "We stayed inside. It was raining.", "c": ["We stayed inside because it was raining.", "We stayed inside, it was raining.", "We stayed inside although it was raining.", "Because we stayed inside it was raining."], "a": 0, "w": "Because shows that the rain caused us to stay inside."}, {"k": "g_combine", "p": "Which sentence best expands the sentence by telling where and when?", "x": "The bird sang.", "c": ["The bird sang in the oak tree at sunrise.", "The bird sang very loudly.", "The happy bird sang.", "The bird sang a song."], "a": 0, "w": "In the oak tree tells where, and at sunrise tells when."}, {"k": "g_combine", "p": "Which sentence says the same thing in fewer words?", "x": "The dog that was brown and that was big barked at the mail carrier.", "c": ["The big brown dog barked at the mail carrier.", "The dog barked.", "The brown dog barked at the mail carrier, and it was big and brown.", "Big and brown, the dog that was big barked."], "a": 0, "w": "Big brown dog keeps every detail but cuts the extra words that was and that was."}, {"k": "g_combine", "p": "What kind of sentence is this?", "x": "Leo finished his homework, so he played outside.", "c": ["compound", "simple", "complex", "fragment"], "a": 0, "w": "It joins two complete sentences with a comma and the conjunction so. That makes it compound."}, {"k": "g_combine", "p": "Which is a complex sentence?", "c": ["When the sun set, the sky turned orange.", "The sun set, and the sky turned orange.", "The sun set over the hills.", "The orange sun set."], "a": 0, "w": "A complex sentence has a main clause and a subordinate clause. When the sun set cannot stand alone."}, {"k": "g_combine", "p": "Which sentence best combines the three sentences?", "x": "Ava packed a sandwich. Ava packed an apple. Ava packed a water bottle.", "c": ["Ava packed a sandwich, an apple, and a water bottle.", "Ava packed a sandwich, Ava packed an apple, Ava packed a water bottle.", "Ava packed a sandwich and an apple, and Ava packed a water bottle and.", "Ava a sandwich, an apple, and a water bottle packed."], "a": 0, "w": "Putting the items in a series with commas says it all in one smooth sentence."}, {"k": "g_combine", "p": "Why did the writer make this change?", "x": "Before: The storm was loud. The storm lasted all night.\nAfter: The loud storm lasted all night.", "c": ["to avoid repeating words and make the writing smoother", "to make the writing longer and more repetitive", "to change what the sentences mean", "to turn the sentences into questions"], "a": 0, "w": "The new sentence keeps the same meaning but drops the repeated words The storm."}, {"k": "g_combine", "p": "Which sentence combines the ideas with a word that shows contrast?", "x": "The hill was steep. Jada kept pedaling.", "c": ["The hill was steep, but Jada kept pedaling.", "The hill was steep, so Jada kept pedaling.", "The hill was steep, and Jada kept pedaling.", "The hill was steep, or Jada kept pedaling."], "a": 0, "w": "But shows contrast. You might expect Jada to stop, but she kept going."}, {"k": "g_combine", "p": "Which revision turns the simple sentence into a compound sentence?", "x": "The baby giggled.", "c": ["The baby giggled, and her brother laughed too.", "The baby giggled at the silly puppet.", "When the puppet danced, the baby giggled.", "The happy baby giggled."], "a": 0, "w": "A compound sentence joins two complete sentences with a comma and a conjunction like and."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "The students left ______ backpacks by the door.", "c": ["their", "there", "they're", "there's"], "a": 0, "w": "Their shows ownership. The backpacks belong to the students."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "Loud music can ______ how well you sleep.", "c": ["affect", "effect", "effects", "affection"], "a": 0, "w": "Affect is usually a verb that means to change something. Effect is usually a noun."}, {"k": "g_confused", "p": "Which word means leaving someone out?", "x": "Everyone went on the field trip ______ Sam, who was sick.", "c": ["except", "accept", "expect", "excess"], "a": 0, "w": "Except means not including. Everyone went except Sam."}, {"k": "g_confused", "p": "Which word best completes the comparison?", "x": "My sister is taller ______ I am.", "c": ["than", "then", "that", "thin"], "a": 0, "w": "Than is used to compare. Then tells about time."}, {"k": "g_confused", "p": "Which sentence uses its or it's correctly?", "c": ["The bird flapped its wings.", "Its going to rain today.", "The bird flapped it's wings.", "It's wings were blue."], "a": 0, "w": "Its with no apostrophe shows ownership. It's always means it is."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "______ going to the library after school.", "c": ["We're", "Were", "Where", "Wear"], "a": 0, "w": "We're is a contraction for we are. We are going to the library."}, {"k": "g_confused", "p": "Which word means more than enough?", "x": "The soup was ______ hot to eat, so we waited.", "c": ["too", "to", "two", "tow"], "a": 0, "w": "Too can mean more than enough. The soup was hotter than we wanted."}, {"k": "g_confused", "p": "Which sentence uses effect correctly?", "c": ["The new rule had a good effect on the class.", "The cold will effect the plants.", "Did the rain effect the game?", "Sugar can effect your teeth."], "a": 0, "w": "Effect is a noun that means a result. A good effect is a good result."}, {"k": "g_confused", "p": "Which word best completes the sentence?", "x": "Please ______ my thanks for the lovely gift.", "c": ["accept", "except", "expect", "access"], "a": 0, "w": "Accept means to receive or agree to. You accept thanks or a gift."}, {"k": "g_confused", "p": "Kai is not sure whether to write then or than. What should he do?", "c": ["Check a dictionary to compare the meanings.", "Pick the word that looks longer.", "Leave a blank space in the sentence.", "Write both words in the sentence."], "a": 0, "w": "A dictionary or glossary shows what each word means, so Kai can pick the right one."}, {"k": "g_words", "p": "Which word best replaces went to show the runner moved very fast?", "x": "The runner went across the finish line.", "c": ["sprinted", "walked", "strolled", "crawled"], "a": 0, "w": "Sprinted means ran as fast as possible. It tells exactly how the runner moved."}, {"k": "g_words", "p": "Which word best shows that Max was very tired?", "x": "Max ______ up the hill after the long hike.", "c": ["trudged", "skipped", "raced", "danced"], "a": 0, "w": "Trudged means walked slowly and heavily, the way a tired person walks."}, {"k": "g_words", "p": "Which sentence uses the most precise words?", "c": ["The golden retriever gobbled its dinner.", "The dog ate its food.", "The animal had some stuff.", "The pet did something with dinner."], "a": 0, "w": "Golden retriever and gobbled are exact words. They help the reader picture what happened."}, {"k": "g_words", "p": "Which word most exactly describes a very large crowd?", "x": "A ______ crowd filled the stadium.", "c": ["massive", "nice", "okay", "small"], "a": 0, "w": "Massive means huge. It tells the reader exactly how big the crowd was."}, {"k": "g_words", "p": "Which word best replaces said to show Lily spoke very quietly?", "x": "\"I think the baby is asleep,\" Lily said.", "c": ["whispered", "shouted", "announced", "bellowed"], "a": 0, "w": "Whispered means spoke very softly, which fits not wanting to wake a baby."}, {"k": "g_words", "p": "Which phrase paints the clearest picture?", "c": ["a crimson leaf twirling in the breeze", "a red thing moving", "a leaf that was there", "some colors outside"], "a": 0, "w": "Crimson and twirling are exact words, so the reader can see the color and the movement."}, {"k": "g_words", "p": "Which word is the most vivid replacement for good?", "x": "The kitchen smelled good when the bread came out of the oven.", "c": ["delicious", "fine", "okay", "normal"], "a": 0, "w": "Delicious tells exactly how the bread smelled. Fine, okay and normal are vague."}, {"k": "g_words", "p": "Why is gulped a better choice than drank in this sentence?", "x": "After the race, Tess gulped her water.", "c": ["It shows she drank quickly because she was thirsty.", "It shows she drank very slowly.", "It shows she did not like the water.", "It shows she spilled the water."], "a": 0, "w": "Gulped means swallowed quickly in big amounts, which shows how thirsty Tess was."}, {"k": "g_words", "p": "Which verb best shows that the thunder was very loud?", "x": "The thunder ______ over the valley.", "c": ["boomed", "sounded", "happened", "whispered"], "a": 0, "w": "Boomed means made a deep, loud sound. It is more exact than sounded."}, {"k": "g_link", "p": "Which transition best completes the passage?", "x": "Most owls hunt at night. ______, most hawks hunt during the day.", "c": ["In contrast", "As a result", "For example", "In addition"], "a": 0, "w": "In contrast shows a difference. Most owls hunt at night, but most hawks hunt during the day."}, {"k": "g_link", "p": "Which transition best completes the passage?", "x": "The bridge was icy. ______, the town closed it for the day.", "c": ["Consequently", "However", "For instance", "Meanwhile"], "a": 0, "w": "Consequently means as a result. The icy bridge caused the town to close it."}, {"k": "g_link", "p": "What relationship does the word however show?", "x": "Penguins are birds. However, they cannot fly.", "c": ["contrast", "addition", "cause and effect", "time order"], "a": 0, "w": "However shows contrast. Most birds can fly, but penguins cannot."}, {"k": "g_link", "p": "Which linking phrase best adds another fact?", "x": "Bees make honey. ______, they help flowers make seeds by spreading pollen.", "c": ["In addition", "However", "Instead", "Otherwise"], "a": 0, "w": "In addition adds more information. It joins a second fact about bees."}, {"k": "g_link", "p": "Which transition introduces an example?", "x": "Some animals rest through most of the winter. ______, bears stay in their dens for months.", "c": ["For example", "However", "Instead", "Finally"], "a": 0, "w": "For example introduces a specific case. Bears are an example of animals that rest through winter."}, {"k": "g_link", "p": "Tap the linking word that shows cause and effect.", "t": "tap", "c": ["It", "snowed", "all", "night;", "therefore,", "school", "was", "closed."], "a": 4, "w": "Therefore shows a result. The snow caused school to close."}, {"k": "g_link", "p": "Which sentence uses a linking word that shows time order?", "c": ["First, mix the flour and sugar.", "However, the cake was dry.", "For example, add some nuts.", "In contrast, pie is flaky."], "a": 0, "w": "First tells the order of steps. However, for example and in contrast show other relationships."}, {"k": "g_link", "p": "Which linking phrase best connects the ideas?", "x": "Marco practiced the piano every day. ______ he played perfectly at the recital.", "c": ["Because of this,", "On the other hand,", "Even so,", "Instead,"], "a": 0, "w": "Because of this shows cause and effect. Practicing every day led to a perfect recital."}, {"k": "g_link", "p": "Which linking clause best shows WHY the class planted a garden?", "x": "______, the class planted a garden behind the school.", "c": ["Because they wanted fresh vegetables", "Although they wanted fresh vegetables", "Unless they wanted fresh vegetables", "Even if they wanted fresh vegetables"], "a": 0, "w": "A clause that starts with because gives a reason. Wanting vegetables is why they planted."}, {"k": "g_prep", "p": "Which words form a prepositional phrase?", "x": "A squirrel raced up the tall pine.", "c": ["up the tall pine", "A squirrel raced", "raced up", "the tall"], "a": 0, "w": "Up is the preposition, and pine is its object. Together with the and tall, they make the phrase."}, {"k": "g_prep", "p": "Which prepositional phrase tells WHEN?", "x": "During the game, Kiara cheered from the bleachers.", "c": ["During the game", "from the bleachers", "Kiara cheered", "the game, Kiara"], "a": 0, "w": "During the game tells when Kiara cheered. From the bleachers tells where."}, {"k": "g_prep", "p": "What does the prepositional phrase do in this sentence?", "x": "The girl with the red scarf is my cousin.", "c": ["It tells which girl.", "It tells where the girl is.", "It tells when the girl came.", "It tells how the girl feels."], "a": 0, "w": "With the red scarf describes the girl and tells which one. It works like an adjective."}, {"k": "g_prep", "p": "What is the object of the preposition above?", "x": "The kite drifted above the rooftops.", "c": ["rooftops", "kite", "drifted", "the"], "a": 0, "w": "The object of a preposition is the noun at the end of the phrase. Above the rooftops ends with rooftops."}, {"k": "g_prep", "p": "Which word is a preposition?", "c": ["beneath", "quickly", "jumped", "beautiful"], "a": 0, "w": "Beneath is a preposition. It shows where something is, like beneath the bed."}, {"k": "g_prep", "p": "Which prepositional phrase tells HOW?", "c": ["with great care", "under the porch", "before sunrise", "near the lake"], "a": 0, "w": "With great care tells how something was done. The others tell where or when."}, {"k": "g_prep", "p": "Which preposition best completes the sentence?", "x": "The train rumbled ______ the long, dark tunnel.", "c": ["through", "slowly", "engine", "bright"], "a": 0, "w": "Through is a preposition. Through the long, dark tunnel tells where the train went."}, {"k": "g_prep", "p": "How many prepositional phrases are in this sentence?", "x": "In the morning, Dad jogs along the river with our dog.", "c": ["three", "two", "one", "four"], "a": 0, "w": "In the morning, along the river and with our dog are three prepositional phrases."}, {"k": "g_prep", "p": "Which sentence has a prepositional phrase that tells WHERE?", "c": ["The cat napped on the windowsill.", "The cat napped after lunch.", "The cat napped for an hour.", "The cat napped peacefully."], "a": 0, "w": "On the windowsill tells where. After lunch tells when, for an hour tells how long, and peacefully is an adverb."}, {"k": "g_prep", "p": "Which group of words is NOT a prepositional phrase?", "c": ["a shiny penny", "beside the fountain", "until bedtime", "toward the gate"], "a": 0, "w": "A shiny penny has no preposition. Beside, until and toward are prepositions."}, {"k": "g_commas", "p": "Which sentence uses commas correctly in a series?", "c": ["We bought apples, pears, and plums.", "We bought, apples pears and plums.", "We bought apples pears, and, plums.", "We, bought apples, pears and plums."], "a": 0, "w": "Commas separate the items in a list: apples, pears, and plums."}, {"k": "g_commas", "p": "Where does the comma belong?", "x": "After the long hike we rested by the stream.", "c": ["after the word hike", "after the word After", "after the word rested", "after the word we"], "a": 0, "w": "After the long hike is an introductory phrase. A comma goes after it, before we."}, {"k": "g_commas", "p": "Which compound sentence is punctuated correctly?", "c": ["The bell rang, and the students lined up.", "The bell rang and, the students lined up.", "The bell, rang and the students lined up.", "The bell rang and the, students lined up."], "a": 0, "w": "In a compound sentence, the comma goes before the conjunction that joins the two sentences."}, {"k": "g_commas", "p": "Which date is written correctly?", "c": ["July 4, 1776", "July, 4 1776", "July 4 1776,", "July, 4, 1776"], "a": 0, "w": "A comma goes between the day and the year: July 4, 1776."}, {"k": "g_commas", "p": "Which sentence uses a comma correctly in a place name?", "c": ["My aunt lives in Austin, Texas.", "My aunt lives in Austin Texas.", "My aunt lives, in Austin Texas.", "My aunt, lives in Austin Texas."], "a": 0, "w": "A comma goes between the city and the state: Austin, Texas."}, {"k": "g_commas", "p": "Which sentence correctly uses a comma after an introductory word?", "c": ["Finally, we reached the top.", "Finally we, reached the top.", "Finally we reached, the top.", "Finally we reached the, top."], "a": 0, "w": "Finally is an introductory word, so a comma goes right after it."}, {"k": "g_commas", "p": "Why is there a comma in this sentence?", "x": "When the rain stopped, we went outside.", "c": ["It follows an introductory clause.", "It separates items in a series.", "It sets off a date.", "It separates a city and state."], "a": 0, "w": "When the rain stopped is an introductory clause. A comma comes after it."}, {"k": "g_commas", "p": "Which sentence is missing commas?", "c": ["Mom packed sandwiches chips and juice.", "Mom packed sandwiches and juice.", "Mom packed a big lunch.", "Mom packed lunch for us."], "a": 0, "w": "Sandwiches, chips, and juice is a series of three items, so it needs commas."}, {"k": "g_address", "p": "Which sentence uses a comma correctly with direct address?", "c": ["Is that your coat, Nina?", "Is that your, coat Nina?", "Is that, your coat Nina?", "Is that your coat Nina?"], "a": 0, "w": "Nina is the person being spoken to, so a comma sets her name apart."}, {"k": "g_address", "p": "Where does the comma belong?", "x": "Yes I finished my science project.", "c": ["after Yes", "after I", "after finished", "after science"], "a": 0, "w": "A comma sets off yes or no at the start of a sentence."}, {"k": "g_address", "p": "Which sentence with a tag question is punctuated correctly?", "c": ["The game starts at noon, doesn't it?", "The game starts at noon doesn't it?", "The game starts, at noon doesn't it?", "The game, starts at noon doesn't it?"], "a": 0, "w": "Doesn't it is a tag question. A comma separates it from the rest of the sentence."}, {"k": "g_address", "p": "Why is there a comma in this sentence?", "x": "Mr. Ortiz, may I sharpen my pencil?", "c": ["It sets off the name of the person being spoken to.", "It sets off a tag question at the end.", "It separates items in a list.", "It comes after the word yes."], "a": 0, "w": "The speaker is talking to Mr. Ortiz, so a comma sets off his name."}, {"k": "g_fragrun", "p": "Which group of words is a sentence fragment?", "c": ["Running down the hallway.", "The dog ran down the hallway.", "We ran.", "She was running down the hallway."], "a": 0, "w": "Running down the hallway does not say who was running. It is missing a subject."}, {"k": "g_fragrun", "p": "Which is a run on sentence?", "c": ["The sun came out the snow began to melt.", "The sun came out, and the snow began to melt.", "The sun came out. The snow began to melt.", "When the sun came out, the snow began to melt."], "a": 0, "w": "Two complete sentences are pushed together with no punctuation or conjunction."}, {"k": "g_fragrun", "p": "Which is the best way to fix this comma splice?", "x": "I love pizza, my brother loves tacos.", "c": ["I love pizza, but my brother loves tacos.", "I love pizza, my brother, loves tacos.", "I love pizza my brother loves tacos.", "I love pizza, and, my brother loves tacos."], "a": 0, "w": "A comma alone cannot join two sentences. Adding but after the comma fixes it."}, {"k": "g_fragrun", "p": "What does this fragment need to become a complete sentence?", "x": "Because the bus was late.", "c": ["a main clause that tells what happened", "a capital letter at the start", "an end mark", "a second subordinating conjunction"], "a": 0, "w": "Because the bus was late is a subordinate clause. It needs a main clause, like we missed the assembly."}, {"k": "g_fragrun", "p": "Why did the author use a fragment on purpose?", "x": "The door creaked open. Silence. Then a tiny kitten stepped out.", "c": ["to create a short pause and build suspense", "because the author forgot a verb by mistake", "to list items in a series", "to show a change in the setting"], "a": 0, "w": "The one word fragment Silence makes the reader stop and wonder what comes next."}, {"k": "g_fragrun", "p": "Which sentence correctly fixes the fragment?", "x": "After the soccer game ended.", "c": ["After the soccer game ended, we got snacks.", "After the soccer game ended we.", "After the soccer game ended, and snacks.", "After the soccer game. Ended."], "a": 0, "w": "Adding the main clause we got snacks finishes the thought."}, {"k": "g_fragrun", "p": "Which group of words is a complete sentence?", "c": ["The tired hikers rested under a tree.", "The tired hikers under a tree.", "Resting under a tree.", "Under a tree after the hike."], "a": 0, "w": "It has a subject, hikers, and a verb, rested, and it finishes the thought."}, {"k": "g_dialect", "p": "Which sentence uses formal English?", "c": ["I would like to request more time to finish my report.", "Can I get, like, more time?", "Gimme more time, okay?", "I wanna have more time for this."], "a": 0, "w": "Formal English uses complete words and polite phrases, with no slang like gimme or wanna."}, {"k": "g_dialect", "p": "Where would formal language fit BEST?", "c": ["a letter asking the principal for a new club", "a text to your best friend", "a chat with your sister at dinner", "a note to your cousin about a game"], "a": 0, "w": "A letter to a principal is a serious request to an adult in charge, so formal language fits."}, {"k": "g_dialect", "p": "What does Grandma Bea's way of speaking show?", "x": "\"Y'all come on in and sit a spell,\" Grandma Bea called from the porch.", "c": ["She speaks a regional dialect that hints at where she is from.", "She is giving a formal speech to a crowd.", "She does not want any visitors.", "She is reading words aloud from a book."], "a": 0, "w": "Y'all and sit a spell are regional ways of speaking. They show where a character is from."}, {"k": "g_dialect", "p": "Which is the formal way to say this?", "x": "That show was super cool!", "c": ["The program was very enjoyable.", "That show was totally awesome!", "That show was way cool, dude!", "That show rocked!"], "a": 0, "w": "Very enjoyable is formal. Super cool, awesome and rocked are informal slang."}, {"k": "g_dialect", "p": "How is Mr. Grant's way of speaking different from Maya's?", "x": "MAYA: Hey, what's up?\nMR. GRANT: Good afternoon, Maya. How may I help you?", "c": ["He speaks more formally.", "He uses more slang.", "He speaks in a regional dialect.", "He speaks only in questions."], "a": 0, "w": "Maya says what's up, which is informal. Mr. Grant uses polite, formal words like Good afternoon."}, {"k": "g_dialect", "p": "Why might an author have a character use informal speech and slang?", "c": ["to make the character sound real and show personality", "to make the story sound like a textbook", "to give facts about a science topic", "to show the character is writing a formal report"], "a": 0, "w": "How a character talks helps readers hear a real voice and learn who the character is."}, {"k": "g_dialect", "p": "What kind of language does the speaker in this poem use?", "x": "Ain't no fish in this here creek,\nI been sittin' here all week.", "c": ["informal dialect", "formal English", "scientific words", "a list of facts"], "a": 0, "w": "Ain't, this here and sittin' are informal, regional ways of speaking."}, {"k": "g_dialect", "p": "Which sentence would fit best in a school report?", "c": ["Sea turtles lay their eggs on sandy beaches.", "Sea turtles are, like, super chill on the beach.", "Ya know, turtles dig holes and stuff.", "Turtles lay eggs, which is kinda wild!"], "a": 0, "w": "A report needs formal English. The first sentence is clear and has no slang."}, {"k": "g_dialect", "p": "Which word in the sentence is an example of informal speech?", "x": "We were fixin' to leave when the phone rang.", "c": ["fixin'", "leave", "phone", "rang"], "a": 0, "w": "Fixin' to is a regional way of saying about to. It is informal, not formal English."}, {"k": "g_dialect", "p": "Which is the formal English version of what Pa says?", "x": "\"I reckon we oughta head home,\" said Pa.", "c": ["I think we ought to go home.", "I reckon we oughta go home.", "I figure we gotta scoot home.", "We oughta be headin' home."], "a": 0, "w": "Formal English uses think and ought to instead of the dialect words reckon and oughta."}, {"k": "g_modphrase", "p": "Which sentence places the modifying phrase correctly?", "c": ["Covered in mud, the puppy ran to the tub.", "Covered in mud, the tub was where the puppy ran.", "The tub, covered in mud, the puppy ran to.", "Ran to the tub, covered in mud, the puppy."], "a": 0, "w": "Covered in mud describes the puppy, so it sits right next to the puppy."}, {"k": "g_modphrase", "p": "What word does the modifying phrase describe?", "x": "Buzzing loudly, the bee circled the flowers.", "c": ["bee", "flowers", "circled", "loudly"], "a": 0, "w": "Buzzing loudly tells about the bee, and it sits right next to the word bee."}, {"k": "g_modphrase", "p": "What is wrong with this sentence?", "x": "Flying over the house, I saw a hot air balloon.", "c": ["It sounds like I am flying over the house.", "It is missing a verb.", "It needs a question mark.", "It has two subjects joined by and."], "a": 0, "w": "Flying over the house sits next to I, so it describes me. It should describe the balloon."}, {"k": "g_modphrase", "p": "Which modifying phrase best completes the sentence?", "x": "______, the baker pulled the bread from the oven.", "c": ["Wearing thick mitts", "Golden and crusty", "Baked for an hour", "Sliced into thin pieces"], "a": 0, "w": "The phrase sits next to the baker, so it must describe the baker. Only a person wears mitts."}, {"k": "g_modphrase", "p": "Which sentence fixes the misplaced phrase?", "x": "We saw a deer driving to school.", "c": ["Driving to school, we saw a deer.", "A deer driving to school was seen by us.", "We saw a deer that was driving to school.", "Driving to school, a deer was seen."], "a": 0, "w": "Driving to school should describe we, so it belongs next to the word we."}, {"k": "g_modphrase", "p": "How does the modifying phrase work in this sentence?", "x": "After the long storm, the river rose.", "c": ["like an adverb, telling when the river rose", "like an adjective, describing the river", "like an adjective, describing the storm", "like an adverb, telling where the river rose"], "a": 0, "w": "After the long storm tells when the river rose, so it works like an adverb."}, {"k": "g_sva", "p": "Which verb best completes the sentence?", "x": "The box of crayons ______ on the shelf.", "c": ["is", "are", "were", "be"], "a": 0, "w": "The subject is box, not crayons. Box is singular, so it takes is."}, {"k": "g_sva", "p": "Which verb agrees with the compound subject?", "x": "Mia and Jon ______ to school every day.", "c": ["walk", "walks", "is walking", "has walked"], "a": 0, "w": "Mia and Jon is a compound subject. Two people take a plural verb: walk."}, {"k": "g_sva", "p": "Which sentence has correct subject and verb agreement?", "c": ["The birds in the tree sing every morning.", "The birds in the tree sings every morning.", "The bird in the trees sing every morning.", "The birds in the tree is singing every morning."], "a": 0, "w": "The subject is birds, which is plural, so it takes the plural verb sing."}, {"k": "g_sva", "p": "Which verb best completes the sentence?", "x": "Each of the students ______ a library card.", "c": ["has", "have", "are having", "were"], "a": 0, "w": "Each is singular, even with of the students after it. Each has."}, {"k": "g_sva", "p": "Tap the verb that does not agree with its subject.", "t": "tap", "c": ["The", "flowers", "in", "my", "garden", "grows", "tall", "each", "summer."], "a": 5, "w": "The subject is flowers, which is plural. It should be grow, not grows."}, {"k": "g_sva", "p": "Which verb agrees with the subject?", "x": "The pencils on my desk ______ sharp.", "c": ["are", "is", "was", "has been"], "a": 0, "w": "The subject is pencils, which is plural, so the verb is are."}, {"k": "g_pronante", "p": "What is the antecedent of the pronoun it?", "x": "The kite rose high because it caught the breeze.", "c": ["kite", "breeze", "high", "rose"], "a": 0, "w": "It stands for the kite. The kite is what caught the breeze."}, {"k": "g_pronante", "p": "Which pronoun agrees with the antecedent?", "x": "The girls finished ______ project early.", "c": ["their", "her", "its", "his"], "a": 0, "w": "Girls is plural, so the pronoun must be plural too: their."}, {"k": "g_pronante", "p": "Which sentence has a vague pronoun?", "c": ["Jake told Sam that he won the prize.", "Jake told Sam that Sam won the prize.", "Jake won the prize, and he was happy.", "Sam told Jake about the prize."], "a": 0, "w": "He could mean Jake or Sam, so the reader cannot tell who won."}, {"k": "g_pronante", "p": "Which pronoun agrees with the antecedent?", "x": "My grandfather showed me ______ old stamp collection.", "c": ["his", "their", "its", "her"], "a": 0, "w": "Grandfather is one male person, so the pronoun is his."}, {"k": "g_pronante", "p": "How can this sentence be fixed so the pronoun is clear?", "x": "When Mom set the vase on the table, it broke.", "c": ["When Mom set the vase on the table, the vase broke.", "When Mom set the vase on the table, they broke.", "When Mom set it on the table, it broke.", "When Mom set the vase on it, it broke."], "a": 0, "w": "It could mean the vase or the table. Naming the vase makes it clear."}, {"k": "g_pronante", "p": "Which sentence uses a pronoun that matches its antecedent?", "c": ["Both trees lost their leaves.", "Both trees lost its leaves.", "Both trees lost her leaves.", "Both trees lost his leaves."], "a": 0, "w": "Trees is plural, so it needs the plural pronoun their."}, {"k": "g_pronouns", "p": "Which sentence uses pronouns correctly?", "c": ["She and I walked to the park.", "Her and me walked to the park.", "Me and her walked to the park.", "Her and I walked to the park."], "a": 0, "w": "She and I are subject pronouns, and they are doing the walking."}, {"k": "g_pronouns", "p": "Which pronoun best completes the sentence?", "x": "This secret is just between you and ______.", "c": ["me", "I", "myself", "mine"], "a": 0, "w": "Between is a preposition, so it takes an object pronoun: between you and me."}, {"k": "g_pronouns", "p": "Which words best complete the sentence?", "x": "Everyone in the class brought ______ own lunch.", "c": ["his or her", "its", "them", "our"], "a": 0, "w": "Everyone is singular, so it can take his or her."}, {"k": "g_pronouns", "p": "Which pronoun correctly completes the sentence?", "x": "Coach gave the trophy to Ana and ______.", "c": ["him", "he", "his", "himself"], "a": 0, "w": "The trophy was given to Ana and him. After to, use the object pronoun him."}, {"k": "g_punceffect", "p": "Which end mark best shows excitement?", "x": "We won the championship______", "c": ["!", ".", "?", ","], "a": 0, "w": "An exclamation mark shows strong feeling, like the thrill of winning."}, {"k": "g_punceffect", "p": "Why did the author use an ellipsis (...) in this sentence?", "x": "\"I think the answer is... seven,\" said Theo.", "c": ["to show Theo paused to think", "to show Theo was shouting", "to show Theo asked a question", "to show the sentence is a list"], "a": 0, "w": "The ellipsis shows a pause. Theo stops for a moment before he says seven."}, {"k": "g_punceffect", "p": "Which version builds the most suspense?", "c": ["Who, or what, was making that tapping sound?", "Something was making a tapping sound.", "There was a tapping sound.", "A sound was made by tapping."], "a": 0, "w": "A question makes the reader wonder and want to find out the answer."}, {"k": "g_punceffect", "p": "What effect do the exclamation marks create?", "x": "Look out! The paint is still wet!", "c": ["They show the speaker is giving an urgent warning.", "They show the speaker is asking a question.", "They show the speaker is calm and bored.", "They show the speaker is reading a list."], "a": 0, "w": "Exclamation marks show strong feeling. Here they make the warning sound urgent."}, {"k": "g_modal", "p": "Which modal asks for permission?", "x": "______ I borrow your eraser, please?", "c": ["May", "Must", "Should", "Will"], "a": 0, "w": "May is used to ask for permission politely."}, {"k": "g_modal", "p": "What does must show in this sentence?", "x": "Visitors must sign in at the front desk.", "c": ["something that is required", "something that might happen", "something a person is able to do", "something that happened in the past"], "a": 0, "w": "Must shows obligation. Visitors are required to sign in."}, {"k": "g_modal", "p": "Which modal shows ability?", "x": "Penguins ______ swim, but they cannot fly.", "c": ["can", "may", "should", "would"], "a": 0, "w": "Can shows ability. Penguins are able to swim."}, {"k": "g_modal", "p": "Which sentence uses a modal to show possibility?", "c": ["It might snow later today.", "You must finish your chores.", "I can lift this box.", "You should drink more water."], "a": 0, "w": "Might shows that something is possible but not certain."}, {"k": "g_modal", "p": "Which modal best completes the condition?", "x": "If I had more time, I ______ help you.", "c": ["would", "will", "must", "shall"], "a": 0, "w": "If I had more time is an imagined condition, so the result uses would."}, {"k": "g_modal", "p": "What does should show in this sentence?", "x": "You should wear a helmet when you ride a bike.", "c": ["advice about the right thing to do", "permission to do something", "a fact about the past", "a promise about the future"], "a": 0, "w": "Should gives advice. Wearing a helmet is the smart, safe choice."}, {"k": "g_modal", "p": "Tap the modal helping verb.", "t": "tap", "c": ["We", "could", "build", "a", "snow", "fort", "after", "lunch."], "a": 1, "w": "Could is a modal. It shows that building a snow fort is possible."}, {"k": "g_appos", "p": "Which words are the appositive?", "x": "Rex, my neighbor's beagle, barks at the mail truck.", "c": ["my neighbor's beagle", "Rex", "barks at the mail truck", "the mail truck"], "a": 0, "w": "My neighbor's beagle renames Rex and is set off by commas."}, {"k": "g_appos", "p": "Which sentence uses commas correctly with an appositive?", "c": ["Our coach, Mr. Diaz, blew the whistle.", "Our coach Mr. Diaz, blew the whistle.", "Our coach, Mr. Diaz blew, the whistle.", "Our, coach Mr. Diaz blew the whistle."], "a": 0, "w": "Mr. Diaz renames our coach, so commas go on both sides of it."}, {"k": "g_appos", "p": "Which appositive best completes the sentence?", "x": "Jupiter, ______, has dozens of moons.", "c": ["the largest planet in our solar system", "which is very far", "orbits the sun", "bright and shiny"], "a": 0, "w": "An appositive is a noun phrase that renames a noun. The largest planet renames Jupiter."}, {"k": "g_appos", "p": "What noun does the appositive rename?", "x": "We visited the Alamo, a famous mission in Texas.", "c": ["the Alamo", "We", "Texas", "mission"], "a": 0, "w": "A famous mission in Texas renames the Alamo and tells more about it."}, {"k": "g_appos", "p": "What job does an appositive do in a sentence?", "c": ["It renames a noun and adds information.", "It joins two complete sentences.", "It shows when an action happened.", "It tells how an action was done."], "a": 0, "w": "An appositive is a noun phrase that renames a noun next to it, like Ms. Ruiz, my teacher."}, {"k": "g_appos", "p": "Which sentence contains an appositive?", "c": ["My cousin, a skilled swimmer, won a medal.", "My cousin swims fast and won a medal.", "My cousin won a medal at the pool.", "When my cousin swam, she won a medal."], "a": 0, "w": "A skilled swimmer renames my cousin and is set off by commas."}, {"k": "g_clauses", "p": "Which group of words is a main clause?", "c": ["the puppy fell asleep", "because the puppy was tired", "when the puppy yawned", "although the puppy played"], "a": 0, "w": "The puppy fell asleep can stand alone. The others begin with words that make them subordinate."}, {"k": "g_clauses", "p": "Which part of the sentence is the subordinate clause?", "x": "When the bell rang, the students lined up.", "c": ["When the bell rang", "the students lined up", "the students", "rang, the students"], "a": 0, "w": "When the bell rang has a subject and verb but cannot stand alone."}, {"k": "g_clauses", "p": "Why can't this clause stand alone as a sentence?", "x": "Although we practiced every day", "c": ["It begins with although and does not finish the thought.", "It has no subject.", "It has no verb.", "It is a question."], "a": 0, "w": "It has a subject and verb, but although makes it a subordinate clause. It needs a main clause."}, {"k": "g_clauses", "p": "Tap the word that begins the subordinate clause.", "t": "tap", "c": ["We", "stayed", "inside", "because", "the", "breeze", "was", "icy."], "a": 3, "w": "Because begins the subordinate clause because the breeze was icy."}, {"k": "g_clauses", "p": "Which sentence has a main clause and a subordinate clause?", "c": ["Since it was hot, we went swimming.", "It was hot, and we went swimming.", "We went swimming.", "It was hot. We went swimming."], "a": 0, "w": "Since it was hot is a subordinate clause, and we went swimming is the main clause."}, {"k": "g_quote", "p": "Which sentence is punctuated correctly?", "c": ["\"Let's go to the park,\" said Ella.", "\"Let's go to the park\" said Ella.", "\"Let's go to the park,\" said Ella\".", "Let's go to the park, \"said Ella.\""], "a": 0, "w": "Quotation marks go around Ella's exact words, and the comma goes inside them."}, {"k": "g_quote", "p": "Which sentence correctly punctuates the question?", "c": ["Ben asked, \"Can I help?\"", "Ben asked \"Can I help\"?", "Ben asked, \"Can I help\"?", "Ben asked, Can I help?"], "a": 0, "w": "A comma follows asked, and the question mark goes inside the quotation marks."}, {"k": "g_quote", "p": "Which sentence correctly quotes the text?", "x": "Text: Frogs can breathe through their skin.", "c": ["The article says, \"Frogs can breathe through their skin.\"", "The article says, Frogs can breathe through their skin.", "The article says \"Frogs can breathe through their skin\".", "The article says, \"frogs can breathe through their skin\"."], "a": 0, "w": "Exact words from a text go in quotation marks, with a comma before and the period inside."}, {"k": "g_quote", "p": "Where should the comma go?", "x": "\"The cookies are ready\" said Grandpa.", "c": ["after ready, inside the quotation marks", "after ready, outside the quotation marks", "after said", "after Grandpa"], "a": 0, "w": "A comma separates the quote from the speaker tag, and it goes inside the quotation marks."}, {"k": "g_quote", "p": "Which words should be inside the quotation marks?", "x": "Coach shouted get back on defense to the team.", "c": ["get back on defense", "Coach shouted", "to the team", "shouted get back"], "a": 0, "w": "Get back on defense are the exact words Coach shouted, so they go inside quotation marks."}, {"k": "g_compsup", "p": "Which word best completes the sentence?", "x": "Of all the planets, Mercury is the ______ to the sun.", "c": ["closest", "closer", "most close", "more closer"], "a": 0, "w": "All the planets are being compared, so we use the superlative: closest."}, {"k": "g_compsup", "p": "Which word compares the two puzzles correctly?", "x": "This puzzle is ______ than the one we did yesterday.", "c": ["harder", "hardest", "more harder", "most hard"], "a": 0, "w": "Two puzzles are compared, so we use the comparative: harder."}, {"k": "g_compsup", "p": "Which word best completes the sentence?", "x": "Kara's drawing is good, but Lin's is even ______.", "c": ["better", "gooder", "best", "more good"], "a": 0, "w": "Good is irregular. To compare two drawings, use better."}, {"k": "g_compsup", "p": "Which sentence uses the superlative correctly?", "c": ["That was the most exciting game of the season.", "That was the excitingest game of the season.", "That was the more exciting game of the season.", "That was the most excitingest game of the season."], "a": 0, "w": "Long adjectives use most for the superlative: most exciting."}, {"k": "g_compsup", "p": "Which adjective is used to compare exactly two things?", "c": ["more careful", "most careful", "carefulest", "careful"], "a": 0, "w": "Careful is a long adjective, so its comparative uses more: more careful."}, {"k": "g_verbals", "p": "Which word is a gerund in this sentence?", "x": "Skating is my favorite winter sport.", "c": ["Skating", "favorite", "winter", "sport"], "a": 0, "w": "Skating ends in ing and acts as a noun. It is the subject of the sentence."}, {"k": "g_verbals", "p": "Which words are the infinitive?", "x": "Jamal wants to learn the guitar.", "c": ["to learn", "wants to", "the guitar", "Jamal wants"], "a": 0, "w": "An infinitive is to plus a verb. To learn is the infinitive."}, {"k": "g_verbals", "p": "Which words form a participial phrase that describes the cat?", "x": "The cat sleeping on the rug is named Pepper.", "c": ["sleeping on the rug", "is named Pepper", "The cat", "on the rug is"], "a": 0, "w": "Sleeping on the rug starts with a participle and tells which cat."}, {"k": "g_verbals", "p": "How is the word baking used in this sentence?", "x": "Baking is a fun way to spend a rainy day.", "c": ["as a noun (a gerund)", "as a verb showing past action", "as an adjective describing a day", "as an adverb telling how"], "a": 0, "w": "Baking ends in ing but names an activity. It is the subject, so it is a gerund."}, {"k": "w_sources", "p": "Which note best paraphrases this source sentence?", "x": "Source: Honeybees perform a waggle dance to tell other bees where to find flowers.", "c": ["Bees do a dance that shows other bees where flowers are.", "Honeybees perform a waggle dance to tell other bees where to find flowers.", "Bees make honey inside a hive all summer long.", "Flowers come in many colors that bees enjoy."], "a": 0, "w": "A paraphrase keeps the same idea in new words. The second choice copies the source, and the others change the fact."}, {"k": "w_sources", "p": "Which sentence is the best summary of this paragraph?", "x": "Beavers cut down trees with their strong teeth. They stack branches, mud and rocks across a stream to build a dam. Water backs up behind the dam and forms a pond. The deep water helps protect beavers from predators.", "c": ["Beavers build dams that create ponds where they can stay safe.", "Beavers have orange front teeth.", "Beavers cut down trees with their teeth.", "Some other animals live in beaver ponds."], "a": 0, "w": "A summary tells the main idea in a few words. The other choices name only one small detail."}, {"k": "w_sources", "p": "Mia is researching how tornadoes form. Which source should she check first?", "c": ["a weather science book with a chapter on storms", "a novel about a girl who loves the rain", "a cookbook with warm soup recipes", "a travel guide to sunny beaches"], "a": 0, "w": "A weather science book is written to explain how storms form, so it fits her topic."}, {"k": "w_sources", "p": "Which detail from this video would belong in notes about how dolphins communicate?", "x": "A nature video explains: Dolphins make clicks and whistles to signal each other. They breathe air. They live in groups called pods and swim in oceans around the world.", "c": ["Dolphins make clicks and whistles to signal each other.", "Dolphins can swim in warm and cool oceans.", "Dolphins are mammals, so they breathe air.", "Dolphins often swim in groups called pods."], "a": 0, "w": "Only the clicks and whistles tell how dolphins send messages to each other. The other facts are true but off topic."}, {"k": "w_sources", "p": "What is the main difference between summarizing and paraphrasing?", "c": ["A summary is shorter and gives only the main ideas.", "A summary copies the author's exact words.", "A paraphrase leaves out the most important idea.", "A paraphrase is always longer than the source."], "a": 0, "w": "A summary shrinks a whole passage down to its main ideas. A paraphrase retells one part in your own words."}, {"k": "w_sources", "p": "Leo copied these exact words into his notes. What should he add so he can use them as a quotation?", "x": "Note: \"A camel can drink a very large amount of water in just a few minutes.\"", "c": ["quotation marks and the name of the source", "a drawing of a desert", "a new fact he made up", "his own opinion about camels"], "a": 0, "w": "Quotation marks show the words belong to someone else, and the source name gives credit."}, {"k": "w_sources", "p": "Which research question does this encyclopedia entry answer?", "x": "Sloths spend most of their time in trees, but they are good swimmers. Some sloths can hold their breath underwater for up to 40 minutes.", "c": ["How long can a sloth stay underwater?", "What do sloths eat for dinner?", "Where do sloths sleep at night?", "How many babies does a sloth have?"], "a": 0, "w": "The entry gives a fact about how long sloths can hold their breath underwater."}, {"k": "w_sources", "p": "Which note keeps the fact from the source correct?", "x": "Source: Earth travels around the Sun once about every 365 days.", "c": ["Earth takes about 365 days to go around the Sun.", "The Sun goes around Earth about once each year.", "Earth takes about 24 days to go around the Sun.", "Earth spins around one time every 365 days."], "a": 0, "w": "The note keeps the fact the same. The other choices mix up what moves, the number of days, or spinning and orbiting."}, {"k": "w_sources", "p": "Rosa finds a great fact online. What should she write in her notes besides the fact?", "c": ["the name of the website and the page title", "the time she ate lunch", "how many ads were on the page", "the color of the website"], "a": 0, "w": "Writing the website and page title lets her find the fact again and give credit to the source."}, {"k": "w_sources", "p": "Kai has notes from a book, a website and a video. Which way of organizing them is most helpful?", "c": ["Group the notes by subtopic, like food, homes and babies.", "Put all the notes in the order he found them.", "Keep only the notes from the longest source.", "Sort the notes by how many words each one has."], "a": 0, "w": "Grouping notes by subtopic shows which facts go together, which makes planning paragraphs easier."}, {"k": "w_credible", "p": "Which source is most reliable for facts about earthquakes?", "c": ["a website from a government science agency that studies the earth", "a social media post from a stranger", "an ad for a store that sells emergency kits", "a movie about a giant earthquake"], "a": 0, "w": "Scientists at a science agency study earthquakes and check their facts, so they are the most reliable."}, {"k": "w_credible", "p": "Which clue shows this website may NOT be a credible source?", "x": "Owl Facts!!! Owls are the smartest birds EVER and they can see through walls. Buy my owl poster today!", "c": ["It makes wild claims and tries to sell you something.", "The page has headings for each section.", "The page explains facts about owls.", "The page has a photo of an owl."], "a": 0, "w": "Owls cannot see through walls, and the page is selling a poster. A credible source sticks to checked facts."}, {"k": "w_credible", "p": "Why is a page from a children's encyclopedia a better source than a toy ad?", "c": ["Experts write and check it to share facts, not to sell.", "It has brighter colors than a toy ad.", "It always tells fun stories about animals.", "It is shorter, so it must be more correct."], "a": 0, "w": "Encyclopedias are written to inform and are checked for accuracy. Ads are written to sell products."}, {"k": "w_credible", "p": "Nora is writing about how to care for a pet rabbit. Which source would be most knowledgeable?", "c": ["an article written by an animal doctor", "a cartoon about a rabbit who drives a car", "a poem about a rabbit in a garden", "a comment from someone who once saw a rabbit"], "a": 0, "w": "An animal doctor, or veterinarian, has studied how to keep animals healthy."}, {"k": "w_credible", "p": "Which source would be LEAST credible for a report on recycling?", "c": ["a blog with no author that has many spelling mistakes", "a city website about its recycling program", "a science magazine article about plastic", "a library book about protecting the environment"], "a": 0, "w": "A blog with no author and many mistakes gives no sign that its facts were checked."}, {"k": "w_credible", "p": "Two websites give different years for when a bridge was built. Which is the best way to decide which is valid?", "c": ["Check a trusted source, like the city's history museum website.", "Choose the website with the most pictures.", "Choose the year that is easier to remember.", "Choose the website you opened first."], "a": 0, "w": "Checking a trusted expert source helps you find which fact is correct."}, {"k": "w_research", "p": "Which topic is narrow enough for a short research report?", "c": ["How sea turtles find their way back to the beach", "The ocean", "Animals of the world", "Everything about reptiles"], "a": 0, "w": "This topic has a clear focus. The others are so big that whole books are written about them."}, {"k": "w_research", "p": "Jake's topic is \"How hurricanes form.\" Which research question fits his focus?", "c": ["What does warm ocean water have to do with hurricanes?", "What is the coldest place on Earth?", "How do farmers grow corn?", "Why do leaves change color in the fall?"], "a": 0, "w": "Only this question is about how hurricanes form. The others are about different topics."}, {"k": "w_research", "p": "Which is the best way to narrow the broad topic \"space\"?", "c": ["Why the Moon seems to change shape", "Stars, planets, moons and comets", "The whole universe", "Things in the sky"], "a": 0, "w": "Focusing on one question about the Moon makes the topic small enough to research well."}, {"k": "w_research", "p": "Ava's focus is \"How people can help bees.\" Which research question does NOT fit her focus?", "c": ["What is the biggest kind of bear?", "Which flowers can people plant for bees?", "Why should people avoid spraying bug spray on flowers?", "How do bee houses help bees?"], "a": 0, "w": "Bears have nothing to do with helping bees, so that question does not fit."}, {"k": "w_research", "p": "Which research question is best for the topic \"How bridges hold up heavy loads\"?", "c": ["How do arches help a bridge carry weight?", "How many bridges have you crossed?", "What is your favorite bridge?", "What color are most bridges?"], "a": 0, "w": "This question can be answered with facts and connects directly to how bridges hold weight."}, {"k": "w_research", "p": "Why is a narrow topic better than a broad one for a short report?", "c": ["You can explain it well with details instead of only a few facts on many things.", "It means you do not need any sources at all.", "It lets you write about anything that comes to mind.", "It makes the report less interesting to read."], "a": 0, "w": "A focused topic lets you go deep and explain it clearly with strong details."}, {"k": "w_research", "p": "Which set of research questions all fit the focus \"How penguins stay warm\"?", "c": ["How do feathers help? How does fat help? Why do penguins huddle?", "How do feathers help? What do penguins eat? Where is Antarctica?", "Why do penguins huddle? How tall are giraffes? How do fish swim?", "How fast can penguins swim? Do penguins fly? What sound do they make?"], "a": 0, "w": "Each question in this set connects to how penguins stay warm. The other sets mix in different topics."}, {"k": "w_prompt", "p": "What kind of writing does this prompt ask for?", "x": "Write an essay for your classmates explaining how the water cycle works. Use facts from the two articles you read.", "c": ["informative", "narrative", "opinion", "poetry"], "a": 0, "w": "The word \"explaining\" tells you to inform the reader with facts."}, {"k": "w_prompt", "p": "Who is the audience for this prompt?", "x": "Write an essay for your classmates explaining how the water cycle works. Use facts from the two articles you read.", "c": ["your classmates", "the authors of the articles", "your family", "scientists"], "a": 0, "w": "The prompt says \"for your classmates,\" so they are the readers."}, {"k": "w_prompt", "p": "Which sources does this prompt tell you to use?", "x": "Write an essay for your classmates explaining how the water cycle works. Use facts from the two articles you read.", "c": ["the two articles you read", "any website you choose", "your own imagination", "a video from home"], "a": 0, "w": "The prompt says to use facts from the two articles."}, {"k": "w_prompt", "p": "What is the purpose of this writing?", "x": "Should our school have a longer recess? Write a letter to the principal stating your opinion. Support it with reasons from the passages.", "c": ["to persuade the principal to agree with your opinion", "to tell a made up story about recess", "to explain the history of playgrounds", "to describe a fun game step by step"], "a": 0, "w": "The prompt asks you to state an opinion with reasons, so the purpose is to persuade."}, {"k": "w_prompt", "p": "What form should this writing take?", "x": "Should our school have a longer recess? Write a letter to the principal stating your opinion. Support it with reasons from the passages.", "c": ["a letter", "a poem", "a comic strip", "a diary entry"], "a": 0, "w": "The prompt says \"write a letter to the principal.\""}, {"k": "w_prompt", "p": "Which key words show this prompt asks for a narrative?", "x": "Imagine you are one of the explorers in the story. Write a new scene that tells what happens when you reach the top of the mountain.", "c": ["\"Imagine\" and \"write a new scene\"", "\"explorers\" and \"mountain\"", "\"one of\" and \"the story\"", "\"top\" and \"reach\""], "a": 0, "w": "\"Imagine\" and \"write a new scene\" tell you to create a story."}, {"k": "w_prompt", "p": "What is the topic of this prompt?", "x": "Imagine you are one of the explorers in the story. Write a new scene that tells what happens when you reach the top of the mountain.", "c": ["what happens when the explorers reach the mountaintop", "how mountains are formed", "why people should go hiking", "a list of things explorers pack"], "a": 0, "w": "The prompt asks you to tell what happens at the top of the mountain."}, {"k": "w_prompt", "p": "Which prompt asks for opinion writing?", "c": ["Which season is the best? Give reasons for your choice.", "Explain how a caterpillar becomes a butterfly.", "Tell a story about a lost puppy finding its way home.", "Describe the steps for planting a seed."], "a": 0, "w": "Asking which is best and giving reasons is opinion writing. The others ask you to explain or tell a story."}, {"k": "w_prompt", "p": "Rob wrote a funny story about a robot. What part of the prompt did he miss?", "x": "Prompt: Write an article that explains how robots help people at work. Use details from the sources.", "c": ["The prompt asked for an informative article, not a story.", "The prompt asked for a poem with rhyming lines.", "The prompt asked him to write about dogs.", "The prompt asked for an opinion letter about lunch."], "a": 0, "w": "\"Explain\" and \"article\" signal informative writing with facts, so a made up story does not answer the prompt."}, {"k": "w_organize", "p": "Which text structure fits best for an essay about why a river flooded and what happened next?", "c": ["cause and effect", "compare and contrast", "description", "problem and solution"], "a": 0, "w": "The essay tells why something happened and its results, which is cause and effect."}, {"k": "w_organize", "p": "How is this mentor paragraph organized?", "x": "Frogs and toads are both amphibians that lay eggs. However, frogs usually have smooth, damp skin, while toads usually have dry, bumpy skin. Frogs have long legs for jumping, but toads have shorter legs for hopping.", "c": ["compare and contrast", "sequence", "cause and effect", "problem and solution"], "a": 0, "w": "The paragraph tells how frogs and toads are alike and different."}, {"k": "w_organize", "p": "Which note belongs in a group called \"Homes\" for a report on bats?", "c": ["Many bats rest in caves during the day.", "Most bats eat insects.", "Baby bats are called pups.", "Bats use echolocation to find food."], "a": 0, "w": "Caves are where bats rest, so that note belongs in the Homes group."}, {"k": "w_organize", "p": "Which note does NOT belong in the group \"What Polar Bears Eat\"?", "c": ["Polar bears have black skin under their fur.", "Polar bears hunt seals.", "Polar bears wait by holes in the ice for seals.", "Polar bears sometimes eat bird eggs."], "a": 0, "w": "Skin color is about the bear's body, not its food."}, {"k": "w_organize", "p": "What is the best order for these paragraphs in an essay about a plant's life cycle?", "c": ["seed, sprout, adult plant, flowers and new seeds", "flowers and new seeds, seed, sprout, adult plant", "adult plant, seed, flowers and new seeds, sprout", "sprout, flowers and new seeds, seed, adult plant"], "a": 0, "w": "A life cycle essay works best in time order, from seed to a plant that makes new seeds."}, {"k": "w_organize", "p": "Which structure would work best for an essay about a town with too much litter and how people fixed it?", "c": ["problem and solution", "compare and contrast", "description", "chronological biography"], "a": 0, "w": "Too much litter is the problem, and how people fixed it is the solution."}, {"k": "w_organize", "p": "What should a writer do BEFORE drafting an informative essay?", "c": ["Sort notes into groups and plan the order of paragraphs.", "Write the title in fancy letters first.", "Check spelling in the final copy.", "Read the essay aloud to the class."], "a": 0, "w": "Planning helps a writer put ideas in a clear, logical order before drafting."}, {"k": "w_organize", "p": "A writer plans a story with these scenes. Which scene should come LAST?", "c": ["Maya proudly hangs her prize ribbon on her wall.", "Maya hears about the science fair.", "Maya builds a model of a volcano.", "Maya presents her project to the judges."], "a": 0, "w": "The ribbon on the wall happens after the fair is over, so it comes at the end."}, {"k": "w_organize", "p": "Which signal words in a mentor text show it uses cause and effect structure?", "c": ["because, as a result, so", "first, next, finally", "similarly, however, both", "for example, such as, also"], "a": 0, "w": "Words like \"because\" and \"as a result\" show why things happen and what happens next."}, {"k": "w_organize", "p": "Lin is planning an essay on two kinds of whales. Which organizer fits best?", "c": ["a Venn diagram", "a timeline", "a story map", "a flow chart of steps"], "a": 0, "w": "A Venn diagram shows how two things are alike and different."}, {"k": "w_topic", "p": "Which sentence best introduces an essay about honeybees?", "c": ["Without honeybees, many of the fruits and vegetables we eat would be harder to grow.", "Bees.", "This essay is going to be about some stuff.", "I saw a bee yesterday."], "a": 0, "w": "It clearly names the topic and gives an interesting reason to keep reading."}, {"k": "w_topic", "p": "Which hook would best catch a reader's interest in an essay about octopuses?", "c": ["Imagine having three hearts and blue blood. An octopus has both!", "Octopuses are animals.", "Here is my essay about octopuses.", "I am going to tell you about octopuses now."], "a": 0, "w": "This fact is surprising and true, so it makes readers curious."}, {"k": "w_topic", "p": "What is missing from this introduction?", "x": "Have you ever wondered about it? It is really amazing. People everywhere talk about it.", "c": ["a clear statement of the topic", "a hook", "any words at all", "an interesting question"], "a": 0, "w": "The paragraph hooks the reader but never says what the essay will be about."}, {"k": "w_topic", "p": "Which sentence gives a general observation AND a focus?", "c": ["Volcanoes can be dangerous, but they also help create new land.", "Volcanoes are mountains.", "Some people live in places.", "I like volcanoes a lot."], "a": 0, "w": "It makes a general point about volcanoes and focuses the essay on how they help build land."}, {"k": "w_topic", "p": "Which sentence should come first in this introduction?", "x": "Sentences: \"This trip can be thousands of miles long.\" \"In this essay, you will learn how they make the journey.\"", "c": ["Every year, millions of monarch butterflies fly south for the winter.", "This trip can be thousands of miles long.", "In this essay, you will learn how they make the journey.", "They return north in the spring."], "a": 0, "w": "The first sentence names the topic and hooks the reader. The other sentences build on it."}, {"k": "w_topic", "p": "Which is the strongest opening for an essay about recycling?", "c": ["Every plastic bottle we recycle can be turned into something new.", "Recycling is a thing people do.", "Hello, my name is Sam.", "This is my essay."], "a": 0, "w": "It states the topic in an interesting way. The others are vague or skip the topic."}, {"k": "w_topic", "p": "Which introduction best fits an essay about how frogs grow?", "c": ["A tiny tadpole swims with a tail and no legs, yet it will grow into a hopping frog.", "Frogs are green. I like the color green.", "My essay is done. Thank you for reading.", "Many animals live in the rain forest."], "a": 0, "w": "It hooks readers with a picture of a tadpole and points to the topic of frog growth."}, {"k": "w_details", "p": "Which detail best supports this topic sentence?", "x": "Topic sentence: Camels have special features that help them survive in the desert.", "c": ["A camel's hump stores fat it can use for energy when food is scarce.", "Camels are often brown.", "My cousin rode a horse last summer.", "Deserts can be cold at night."], "a": 0, "w": "This fact explains one way camels survive in the desert."}, {"k": "w_details", "p": "Which sentence does NOT belong in this paragraph?", "x": "Hummingbirds can hover in one spot. They can even fly backward. My sister likes to paint. Their wings move very quickly.", "c": ["My sister likes to paint.", "Hummingbirds can hover in one spot.", "They can even fly backward.", "Their wings move very quickly."], "a": 0, "w": "The paragraph is about how hummingbirds fly. A sister who paints is off topic."}, {"k": "w_details", "p": "Which sentence uses a definition to help readers?", "c": ["Herbivores, or animals that eat only plants, include deer and rabbits.", "Deer and rabbits live in many places.", "Deer can run fast.", "Rabbits are fun to watch."], "a": 0, "w": "The phrase \"animals that eat only plants\" tells readers what herbivores means."}, {"k": "w_details", "p": "Which example best supports the idea that plants need sunlight?", "c": ["A plant kept in a dark closet turned yellow and drooped.", "A plant was sold in a red pot.", "A plant was a gift from a friend.", "A plant had six leaves."], "a": 0, "w": "The plant got worse without light, which shows that sunlight matters."}, {"k": "w_details", "p": "A writer wants to add a quotation to support this paragraph. Which one fits best?", "x": "Paragraph topic: Hikers should stay on marked trails in parks.", "c": ["A park ranger said, \"Staying on the trail protects the plants that grow here.\"", "A student said, \"I like the color green.\"", "A chef said, \"Soup is great on cold days.\"", "A coach said, \"Practice starts at four.\""], "a": 0, "w": "The ranger's words connect directly to protecting plants on trails."}, {"k": "w_details", "p": "Which concrete detail best develops the idea that the Moon has no air?", "c": ["Astronauts on the Moon had to wear space suits to breathe.", "The Moon looks bright at night.", "Some people think the Moon is pretty.", "The Moon appears in many stories."], "a": 0, "w": "Needing space suits to breathe is a concrete detail that shows there is no air."}, {"k": "w_details", "p": "Which detail should the writer remove?", "x": "Dogs can smell far better than people. Some dogs help find lost hikers. Pizza is my favorite food. Others sniff out things at airports.", "c": ["Pizza is my favorite food.", "Dogs can smell far better than people.", "Some dogs help find lost hikers.", "Others sniff out things at airports."], "a": 0, "w": "The paragraph is about dogs' sense of smell. A favorite food does not belong."}, {"k": "w_link", "p": "Which linking phrase best fits the blank?", "x": "Deserts get very little rain. ______, rain forests get rain almost every day.", "c": ["In contrast", "For example", "Also", "Especially"], "a": 0, "w": "\"In contrast\" shows the second idea is different from the first."}, {"k": "w_link", "p": "Which linking word best fits the blank?", "x": "Our town had no rain for two months. ______, the lake dropped to its lowest level in years.", "c": ["Consequently", "Similarly", "Meanwhile", "Instead"], "a": 0, "w": "\"Consequently\" shows that the low lake was a result of having no rain."}, {"k": "w_link", "p": "Tap the linking word that shows a contrast.", "t": "tap", "c": ["Cheetahs", "are", "fast", "runners;", "however,", "they", "get", "tired", "quickly."], "a": 4, "w": "\"However\" shows that the second idea is different from what you might expect after the first."}, {"k": "w_link", "p": "Which linking phrase best connects the opinion to the reason?", "x": "Our class should start a garden ______ it would teach us how food grows.", "c": ["because", "although", "until", "unless"], "a": 0, "w": "\"Because\" introduces the reason for the opinion."}, {"k": "w_link", "p": "Which linking word best fits the blank?", "x": "Many fruits are good sources of vitamin C, ______ oranges and strawberries.", "c": ["especially", "however", "finally", "instead"], "a": 0, "w": "\"Especially\" points out one part that matters most."}, {"k": "w_link", "p": "Which sentence uses a linking clause correctly?", "c": ["Although it was raining, the team kept practicing.", "Although it was raining.", "The team kept although practicing.", "It was raining although, the team."], "a": 0, "w": "\"Although it was raining\" is a clause that links to the main idea, the team kept practicing."}, {"k": "w_link", "p": "Which linking phrase best introduces this reason?", "x": "Walking to school is healthy. ______, it saves gas and keeps the air cleaner.", "c": ["In addition", "On the other hand", "In contrast", "Even so"], "a": 0, "w": "\"In addition\" adds another reason that supports the same opinion."}, {"k": "w_link", "p": "Which phrase would best start a sentence that gives an example?", "c": ["For example", "As a result", "In contrast", "In conclusion"], "a": 0, "w": "\"For example\" tells readers that an example is coming next."}, {"k": "w_end", "p": "Which sentence is the best conclusion for an essay about why sleep matters?", "c": ["Getting enough sleep helps our bodies grow and our minds stay sharp.", "Sleep is what you do at night.", "Now I will tell you about breakfast.", "Some animals sleep upside down."], "a": 0, "w": "It sums up the main ideas of the essay. The others start new topics or say too little."}, {"k": "w_end", "p": "Which concluding sentence restates this opinion in new words?", "x": "Opinion: Every school should keep recess.", "c": ["Recess gives kids a much needed break, so it should never be cut.", "Recess should be canceled.", "Some schools have big playgrounds.", "Lunch is served at noon."], "a": 0, "w": "It restates the same opinion in fresh words."}, {"k": "w_end", "p": "What is the main job of a conclusion in informative writing?", "c": ["to sum up the important information", "to add a brand new topic", "to list every fact again word for word", "to ask the reader to start over"], "a": 0, "w": "A conclusion wraps up the main points so readers remember them."}, {"k": "w_end", "p": "What is wrong with this conclusion for an essay about wolves?", "x": "In conclusion, wolves live and hunt in packs. Also, cats are very good climbers.", "c": ["It introduces a new topic instead of wrapping up.", "It sums up the main ideas.", "It mentions wolves.", "It is one sentence long."], "a": 0, "w": "A conclusion should sum up the essay, not start talking about a different animal."}, {"k": "w_end", "p": "Which conclusion best fits an essay explaining how volcanoes erupt?", "c": ["When pressure builds from melted rock below, a volcano releases it in a powerful eruption.", "I hope you liked my essay.", "Volcanoes are cool.", "Next time I will write about oceans."], "a": 0, "w": "It sums up how an eruption happens. The others do not restate the main idea."}, {"k": "w_end", "p": "Which phrase is a good way to begin a concluding sentence?", "c": ["As you can see,", "For example,", "First of all,", "Once upon a time,"], "a": 0, "w": "\"As you can see\" signals that the writer is wrapping up the ideas."}, {"k": "w_end", "p": "Which sentence would make the strongest ending for this paragraph?", "x": "Our town should build a bike lane on Main Street. Riders would be safer away from cars. More people might ride instead of drive, too.", "c": ["Clearly, a bike lane would make our streets safer for everyone.", "Bikes have two wheels.", "My bike is blue.", "Some people drive cars."], "a": 0, "w": "It restates the opinion and leaves the reader with the main point."}, {"k": "w_opinion", "p": "Which sentence states a clear opinion?", "c": ["Our school should plant more trees on the playground.", "Trees make oxygen.", "There are four trees on our playground.", "Some trees lose their leaves in fall."], "a": 0, "w": "It tells what the writer believes should happen. The others are facts."}, {"k": "w_opinion", "p": "Tap the word that shows this sentence is an opinion.", "t": "tap", "c": ["Soccer", "is", "the", "most", "exciting", "sport", "to", "watch."], "a": 4, "w": "\"Exciting\" is a judgment. People can disagree about which sport is most exciting."}, {"k": "w_opinion", "p": "Which claim is the strongest?", "c": ["Students should have a reading time every day because it builds strong readers.", "Maybe reading is kind of good sometimes.", "I guess books are okay.", "Reading exists."], "a": 0, "w": "It clearly states the claim and hints at a reason. The others are weak or vague."}, {"k": "w_opinion", "p": "Which sentence is a FACT, not an opinion?", "c": ["A spider has eight legs.", "Spiders are the creepiest animals.", "Everyone should like spiders.", "Spiders are more interesting than ants."], "a": 0, "w": "You can check that spiders have eight legs. The others are beliefs."}, {"k": "w_opinion", "p": "Which opening introduces the topic AND states an opinion?", "c": ["Many families have pets, and I believe every family should adopt a shelter pet.", "Pets live in many homes.", "I have a cat.", "Shelters are buildings."], "a": 0, "w": "It introduces pets and then clearly states the writer's opinion."}, {"k": "w_opinion", "p": "After reading an article about school uniforms, which claim is based on text evidence?", "x": "Article: Some parents say school uniforms save time in the morning because children do not need to choose an outfit.", "c": ["Uniforms can save families time, so our school should try them.", "Uniforms are ugly, and nobody likes them.", "Uniforms were invented by aliens.", "My favorite shirt is green."], "a": 0, "w": "This claim connects to a point from the article. The others are not based on the text."}, {"k": "w_opinion", "p": "How could this opinion be made stronger?", "x": "I think maybe the library should be open on weekends.", "c": ["Remove \"I think maybe\" and state it clearly.", "Add more question marks.", "Change it into a fact about soup.", "Make it a question."], "a": 0, "w": "A strong opinion is stated clearly and confidently without unsure words."}, {"k": "w_opinion", "p": "Which word in a claim usually signals an opinion?", "c": ["should", "measured", "contains", "born"], "a": 0, "w": "\"Should\" tells what someone believes ought to happen, which is an opinion."}, {"k": "w_reasons", "p": "Which reason best supports this opinion?", "x": "Opinion: Kids should help cook dinner at home.", "c": ["Cooking teaches kids measuring and following steps.", "Dinner is usually eaten in the evening.", "Some kitchens are painted yellow.", "Many restaurants serve pizza."], "a": 0, "w": "This reason explains how cooking helps kids, which supports the opinion."}, {"k": "w_reasons", "p": "Which fact best backs up this reason?", "x": "Reason: Recess gives kids exercise that keeps them healthy.", "c": ["Research shows that regular exercise helps the heart get stronger.", "Some playgrounds have swings.", "Recess happens every school day.", "My friend likes to play tag."], "a": 0, "w": "The fact gives evidence that exercise helps the body."}, {"k": "w_reasons", "p": "Which reason does NOT support this opinion?", "x": "Opinion: Dogs make great family pets.", "c": ["Many people like the color blue.", "Dogs can help people feel calm.", "Walking a dog gives a family exercise.", "Dogs can protect a home."], "a": 0, "w": "Liking blue has nothing to do with dogs being good pets."}, {"k": "w_reasons", "p": "A writer has three reasons. Which order is most logical?", "c": ["Start with a strong reason and save the strongest reason for last.", "Put the weakest reason last so the reader forgets it.", "Mix them in any order without thinking about it.", "Repeat the same reason three times."], "a": 0, "w": "Ending with the strongest reason leaves the reader with the most convincing point."}, {"k": "w_reasons", "p": "Which sentence gives evidence for the reason?", "x": "Opinion: Our classroom needs a reading nook. Reason: Most students would use it.", "c": ["A survey of our class found that 20 of 25 students would use a reading nook.", "Reading nooks are nice.", "I like soft pillows.", "The library is down the hall."], "a": 0, "w": "Survey results are facts that show students want the nook."}, {"k": "w_reasons", "p": "Which reason is the most convincing for the opinion \"Our town should build a new library\"?", "c": ["The old library is too small to hold everyone who comes to story time.", "Libraries usually have doors.", "My aunt likes mystery books.", "Some buildings are made of brick."], "a": 0, "w": "It gives a real problem that a new library would solve."}, {"k": "w_reasons", "p": "Which detail best supports this reason?", "x": "Reason: Plastic bags can hurt ocean animals.", "c": ["Every bag left on a beach can harm sea turtles that mistake it for food.", "Turtles have shells.", "Beaches have sand.", "Some bags are paper."], "a": 0, "w": "This detail shows how plastic bags hurt ocean animals, which backs up the reason."}, {"k": "w_evidence", "p": "Which detail best supports the idea that Ellie is determined?", "x": "Ellie stayed after school every day to practice the piano. Her fingers ached, but she kept playing the hard song over and over. On the night of the recital, she played it without a single mistake.", "c": ["\"Her fingers ached, but she kept playing the hard song over and over.\"", "\"On the night of the recital\"", "\"to practice the piano\"", "\"without a single mistake\""], "a": 0, "w": "Ellie keeps going even when it hurts, which shows determination."}, {"k": "w_evidence", "p": "Which sentence best supports the claim that wetlands protect towns?", "x": "Wetlands work like sponges. During heavy rain, they soak up extra water, which helps prevent floods. Wetlands also give homes to birds, frogs and fish.", "c": ["\"During heavy rain, they soak up extra water, which helps prevent floods.\"", "\"Wetlands work like sponges.\"", "\"Wetlands also give homes to birds, frogs and fish.\"", "\"birds, frogs and fish\""], "a": 0, "w": "Preventing floods is how wetlands protect nearby towns."}, {"k": "w_evidence", "p": "Which detail from the passage best answers \"Why are wetlands important to animals?\"", "x": "Wetlands work like sponges. During heavy rain, they soak up extra water, which helps prevent floods. Wetlands also give homes to birds, frogs and fish.", "c": ["\"Wetlands also give homes to birds, frogs and fish.\"", "\"Wetlands work like sponges.\"", "\"During heavy rain\"", "\"which helps prevent floods\""], "a": 0, "w": "This sentence tells how wetlands help animals by giving them homes."}, {"k": "w_evidence", "p": "Which detail best shows that Marco cares about his neighborhood?", "x": "Marco looked at the empty lot covered in trash. He called his friends, and together they filled twelve bags. Then they planted sunflowers along the fence.", "c": ["He gathered friends to clean the lot and plant flowers.", "The lot was empty.", "There was a fence.", "They filled bags."], "a": 0, "w": "Cleaning up trash and planting flowers shows Marco wants his neighborhood to look better."}, {"k": "w_evidence", "p": "A student claims, \"Solar panels can save families money.\" Which evidence best supports it?", "c": ["\"Homes with solar panels often pay less for electricity each month.\"", "\"Solar panels are usually dark blue or black.\"", "\"The Sun is a star.\"", "\"Some roofs are flat.\""], "a": 0, "w": "Paying less for electricity is direct evidence of saving money."}, {"k": "w_evidence", "p": "Which detail best supports the idea that the Arctic fox's coat helps it hide?", "x": "The Arctic fox's thick white fur keeps it warm and helps it blend in with snow. In summer, its coat turns brown or gray to match the rocks and plants.", "c": ["\"In summer, its coat turns brown or gray to match the rocks and plants.\"", "\"keeps it warm\"", "\"The Arctic fox's thick\"", "\"rocks and plants\""], "a": 0, "w": "Changing color to match its surroundings is how the fox stays hidden."}, {"k": "w_evidence", "p": "Why is a quotation from the text strong evidence?", "c": ["It shows the reader exactly what the source says.", "It makes the essay longer without adding ideas.", "It lets the writer skip explaining.", "It is always the first sentence of the text."], "a": 0, "w": "Quoting shows the exact words, so readers can see the proof. The writer should still explain it."}, {"k": "w_vocab", "p": "Which word is more precise than \"went\" in this sentence?", "x": "The eagle went down toward the river to catch a fish.", "c": ["swooped", "moved", "traveled", "got"], "a": 0, "w": "\"Swooped\" shows exactly how the eagle flew down: fast, in one smooth dive."}, {"k": "w_vocab", "p": "Tap the word that is too general and should be replaced.", "t": "tap", "c": ["The", "volcano", "let", "out", "lots", "of", "hot", "things."], "a": 7, "w": "\"Things\" is vague. A precise word like \"lava\" or \"ash\" tells exactly what came out."}, {"k": "w_vocab", "p": "Which sentence uses the best science vocabulary?", "c": ["The caterpillar forms a chrysalis before it becomes a butterfly.", "The caterpillar makes a thing before it changes.", "The bug does some stuff and then flies.", "The caterpillar gets into a little bag for a while."], "a": 0, "w": "\"Chrysalis\" is the exact science word for this stage."}, {"k": "w_vocab", "p": "Which word best replaces \"big\" in a report about the blue whale?", "x": "The blue whale is a big animal.", "c": ["enormous", "nice", "okay", "fine"], "a": 0, "w": "\"Enormous\" is a precise word for something extremely large, like the blue whale."}, {"k": "w_vocab", "p": "Which revision uses a domain specific word?", "c": ["Plants use photosynthesis to make food from sunlight.", "Plants use stuff to make food from the sun.", "Plants do a thing with sunlight.", "Plants get food from somewhere."], "a": 0, "w": "\"Photosynthesis\" is the science word for how plants make food."}, {"k": "w_vocab", "p": "Which word best fits this sentence about weather?", "x": "Rain, snow and hail are all kinds of ______.", "c": ["precipitation", "wetness", "stuff", "water things"], "a": 0, "w": "\"Precipitation\" is the weather word for rain, snow, sleet and hail."}, {"k": "w_vocab", "p": "Which sentence is the most precise?", "c": ["A sleek gray dolphin leaped above the choppy waves.", "The sea animal did something.", "The animal moved over there.", "A creature was in the water somewhere."], "a": 0, "w": "\"Sleek gray dolphin,\" \"leaped\" and \"choppy waves\" give the reader a clear picture."}, {"k": "w_fluency", "p": "Which sentence best combines these two sentences?", "x": "The owl hunts at night. It sleeps during the day.", "c": ["The owl hunts at night, and it sleeps during the day.", "The owl hunts at night it sleeps during the day.", "The owl hunts. At night. It sleeps.", "The owl hunts at night and, it sleeps, during the day."], "a": 0, "w": "Using a comma and \"and\" joins the two ideas smoothly and correctly."}, {"k": "w_fluency", "p": "How could this paragraph be revised to flow better?", "x": "I went to the zoo. I saw a lion. I fed a goat. I bought a hat.", "c": ["Begin the sentences in different ways.", "Add more sentences that start with \"I.\"", "Make every sentence two words long.", "Remove all the punctuation."], "a": 0, "w": "Every sentence starts with \"I,\" so varying the beginnings would make it smoother."}, {"k": "w_fluency", "p": "Which sentence begins in a different way to add variety?", "c": ["After the storm passed, we went outside to look for rainbows.", "We went outside after the storm.", "We looked for rainbows.", "We saw a rainbow."], "a": 0, "w": "Starting with \"After the storm passed\" changes the rhythm of the paragraph."}, {"k": "w_fluency", "p": "Which revision reduces this wordy sentence best?", "x": "Bats, which are animals, eat insects that are bugs.", "c": ["Bats eat insects.", "Bats eat insects that are bugs.", "Bats, which are animals, eat insects.", "Bats eat insects and bugs that are insects."], "a": 0, "w": "\"Insects that are bugs\" says the same thing twice, so the shorter sentence is clearer."}, {"k": "w_fluency", "p": "Which sentence expands this sentence with useful details?", "x": "The bird drank.", "c": ["The tiny hummingbird drank nectar from a bright red flower.", "The bird drank.", "The bird drank and drank and drank.", "The bird drank, the bird."], "a": 0, "w": "It adds details about which bird, what it drank and where, without repeating words."}, {"k": "w_fluency", "p": "Which choice best combines these sentences?", "x": "The tree was tall. The tree was leafy. The tree shaded the yard.", "c": ["The tall, leafy tree shaded the yard.", "The tree was tall leafy it shaded.", "The tree was tall. The tree was leafy, and shaded.", "The tree shaded the tall, leafy yard."], "a": 0, "w": "Moving the describing words before \"tree\" joins three short sentences into one smooth one."}, {"k": "w_fluency", "p": "What is the problem with this sentence?", "x": "We packed the car and we drove to the lake and we swam and we ate lunch and we went home.", "c": ["It strings too many ideas together with \"and.\"", "It is too short to make sense.", "It has no verb.", "It starts with a linking word."], "a": 0, "w": "Breaking it into two or three sentences would make it easier to read."}, {"k": "w_revise", "p": "Which revision adds the best elaboration?", "x": "Draft: Sea otters are clever.", "c": ["Sea otters use rocks as tools to crack open clams and crabs.", "Sea otters are cute.", "Sea otters live in the sea.", "Sea otters are otters."], "a": 0, "w": "It adds a specific, interesting detail that explains more about sea otters."}, {"k": "w_revise", "p": "Which revision uses punctuation to build suspense?", "x": "Draft: I opened the box and found a puppy.", "c": ["I opened the box and found... a puppy!", "I opened the box, and found a puppy.", "I opened the box and found a puppy?", "I opened, the box and found a puppy."], "a": 0, "w": "The ellipsis makes the reader pause and wonder what is inside before the happy surprise."}, {"k": "w_revise", "p": "The prompt asked how wind turbines make electricity. Which sentence should the writer remove?", "c": ["My uncle once flew a kite at the beach.", "Wind spins the blades of the turbine.", "The spinning blades turn a generator.", "The generator makes electricity."], "a": 0, "w": "The kite story does not explain how turbines make electricity."}, {"k": "w_revise", "p": "Which word would make this sentence stronger?", "x": "The waterfall ______ as it crashed onto the rocks below.", "c": ["roared", "said", "made", "was"], "a": 0, "w": "\"Roared\" shows how loud and fierce the waterfall sounded."}, {"k": "w_revise", "p": "Which revision best explains WHY this is true?", "x": "Draft: Recycling saves energy.", "c": ["Recycling saves energy because making a can from used metal takes less energy than making a new one.", "Recycling saves energy. It really does.", "Recycling saves energy, I think.", "Recycling saves energy and is good."], "a": 0, "w": "It adds a reason that explains the fact. The others just repeat it."}, {"k": "w_revise", "p": "Which detail would best help this sentence answer the prompt?", "x": "Prompt: Explain how lighthouses keep sailors safe.", "c": ["Lighthouses use bright lights to warn ships about rocks near the shore.", "Lighthouses are often painted white.", "Some lighthouses are very old.", "I visited a lighthouse once."], "a": 0, "w": "It explains how lighthouses keep sailors safe, which is what the prompt asked."}, {"k": "w_revise", "p": "What is the best way to strengthen this paragraph?", "x": "My dog Pepper is smart. She is a very smart dog. Everyone says she is smart.", "c": ["Add a specific example of a trick Pepper can do.", "Repeat \"Pepper is smart\" again.", "Change the dog's name.", "Remove the first sentence."], "a": 0, "w": "A specific example shows the reader how smart Pepper is."}, {"k": "w_edit", "p": "Which revision fixes the verb tense shift?", "x": "Yesterday, we walked to the park and play soccer.", "c": ["Yesterday, we walked to the park and played soccer.", "Yesterday, we walk to the park and played soccer.", "Yesterday, we walked to the park and play soccer.", "Yesterday, we walks to the park and playing soccer."], "a": 0, "w": "Both actions happened yesterday, so both verbs should be in the past tense."}, {"k": "w_edit", "p": "Which sentence uses commas correctly?", "c": ["After the game, we ate pizza, played cards, and watched a movie.", "After the game we ate, pizza played cards and watched a movie.", "After, the game we ate pizza played cards, and watched a movie.", "After the game, we ate pizza played, cards and watched a movie."], "a": 0, "w": "A comma follows the introductory phrase, and commas separate the three actions in the series."}, {"k": "w_edit", "p": "Which revision fixes the punctuation in this dialogue?", "x": "Draft: \"Where is my backpack\" asked Omar.", "c": ["\"Where is my backpack?\" asked Omar.", "\"Where is my backpack\" asked Omar?", "\"Where is my backpack,\" asked Omar?", "Where is my backpack? \"asked Omar.\""], "a": 0, "w": "Omar's words are a question, so the question mark goes inside the quotation marks."}, {"k": "w_edit", "p": "Tap the word that is spelled incorrectly.", "t": "tap", "c": ["We", "recieved", "a", "letter", "from", "our", "pen", "pal", "in", "Canada."], "a": 1, "w": "The correct spelling is \"received.\" Remember: i before e, except after c."}, {"k": "w_edit", "p": "Which revision fixes the subject and verb agreement?", "x": "Draft: The players on our team practices every afternoon.", "c": ["The players on our team practice every afternoon.", "The players on our team practices every afternoon.", "The player on our team practice every afternoon.", "The players on our team is practicing every afternoon."], "a": 0, "w": "\"Players\" is plural, so it needs the plural verb \"practice,\" not \"practices.\""}, {"k": "w_edit", "p": "Which pronoun best fixes this sentence?", "x": "Her and I finished the project early.", "c": ["She", "Her", "Hers", "Herself"], "a": 0, "w": "\"She\" is the correct pronoun to use as the subject of a sentence."}, {"k": "w_edit", "p": "Which conjunction best fits the blank?", "x": "Dad looked everywhere for his keys, ______ he could not find them.", "c": ["but", "so", "or", "because"], "a": 0, "w": "\"But\" shows a contrast between looking everywhere and still not finding the keys."}, {"k": "w_visual", "p": "Which visual would best support a slide about how the parts of a flower work?", "c": ["a labeled diagram of a flower", "a photo of a crowded beach", "a chart of school lunch choices", "a cartoon of a dancing cat"], "a": 0, "w": "A labeled diagram shows each part of the flower so viewers can follow along."}, {"k": "w_visual", "p": "A student is presenting about thunderstorms. Which sound would best support the main idea?", "c": ["a recording of rolling thunder and rain", "a song about summer vacation", "a dog barking", "a school bell ringing"], "a": 0, "w": "Thunder and rain sounds connect directly to the topic of thunderstorms."}, {"k": "w_visual", "p": "Which graphic best shows how a town's population grew over 50 years?", "c": ["a line graph", "a map of the ocean", "a recipe card", "a word search"], "a": 0, "w": "A line graph shows how numbers change over time."}, {"k": "w_visual", "p": "Why might a writer use bold print for a key word?", "c": ["to help readers notice an important term", "to make the page more colorful", "to fill extra space on the page", "to show the word is spelled wrong"], "a": 0, "w": "Bold print makes important words stand out so readers pay attention to them."}, {"k": "w_present", "p": "Which is the best way to rehearse a presentation?", "c": ["Practice aloud several times, maybe for a family member.", "Read it silently once the morning of.", "Skip practice so it sounds surprising.", "Memorize only the title."], "a": 0, "w": "Practicing aloud helps you speak smoothly and feel confident."}, {"k": "w_present", "p": "Which is a speaking skill a strong presenter uses?", "c": ["making eye contact with the audience", "reading with your face hidden behind the paper", "talking as fast as possible", "speaking very quietly"], "a": 0, "w": "Eye contact keeps the audience interested and connected to the speaker."}, {"k": "w_present", "p": "Ana is presenting to kindergarten students. How should she plan?", "c": ["Use simple words and clear pictures they can understand.", "Use the hardest words she knows.", "Talk for a full hour without stopping.", "Show only long paragraphs of text."], "a": 0, "w": "Knowing your audience helps you choose words and visuals that fit them."}, {"k": "w_present", "p": "What does a strong mentor presentation usually do?", "c": ["It has a clear purpose, a good pace and visuals that match the words.", "It puts every word on the slides and reads them aloud.", "It uses lots of moving clipart on every slide.", "It changes topics many times."], "a": 0, "w": "Strong presentations stay focused, are easy to follow and use visuals that support the ideas."}, {"k": "w_narrchar", "p": "Which opening best establishes the situation AND introduces a character?", "c": ["Lena clutched her map as the fog rolled over the island where her boat had just landed.", "It was a day.", "Once there was a thing.", "The end came quickly."], "a": 0, "w": "It tells who the character is, where she is and that something is about to happen."}, {"k": "w_narrchar", "p": "In a new scene, which action best fits Max's character?", "x": "In the story, Max is shy. He speaks softly and always hides behind his sister.", "c": ["Max peeks out from behind his sister before whispering hello.", "Max jumps on stage and shouts a joke.", "Max yells at the whole class to listen.", "Max runs up and hugs every stranger."], "a": 0, "w": "Peeking and whispering match the shy traits shown in the source story."}, {"k": "w_narrchar", "p": "Which sentence shows a character trait instead of telling it?", "c": ["Jada handed her last granola bar to the hungry boy beside her.", "Jada was kind.", "Jada was a nice person.", "Jada was very good."], "a": 0, "w": "Her action shows she is kind without the writer saying it."}, {"k": "w_narrchar", "p": "Which line best matches the voice of this character?", "x": "Captain Rowe is an old sailor who talks about the sea as if it were alive.", "c": ["\"Aye, the sea is calm today, but she won't stay that way.\"", "\"Like, whatever, I want a snack.\"", "\"Good morning, students. Please open your math books.\"", "\"Beep boop. I am a robot.\""], "a": 0, "w": "It sounds like the old sea captain described in the source."}, {"k": "w_narrchar", "p": "Which detail best develops the main character's problem?", "c": ["Sam realizes the bus left without him, and the game starts in ten minutes.", "Sam has brown hair.", "Sam likes the color green.", "Sam's house has a red door."], "a": 0, "w": "This detail creates a problem that the character must solve."}, {"k": "w_narrchar", "p": "Which sentence best introduces a narrator who is nervous?", "c": ["My hands shook as I stepped up to the spelling bee microphone.", "I stepped up to the microphone.", "The microphone was silver.", "There was a spelling bee."], "a": 0, "w": "Shaking hands show the narrator's nerves and set up the situation."}, {"k": "w_dialogue", "p": "Which line of dialogue best shows that Mia is excited?", "c": ["\"We're going to the aquarium? I can't wait!\" Mia squealed.", "\"We're going to the aquarium,\" Mia said.", "\"Okay,\" Mia said.", "Mia said that they were going."], "a": 0, "w": "Her words and the word \"squealed\" show strong excitement."}, {"k": "w_dialogue", "p": "How does this dialogue show how Ben responds to the situation?", "x": "\"The game is canceled because of the rain,\" Coach said.\n\"Not again,\" Ben groaned, kicking at the dirt.", "c": ["His words and his kicking the dirt show he is disappointed.", "It shows he is happy about the rain.", "It tells what time it is.", "It describes the weather in detail."], "a": 0, "w": "Ben's words and his action show he is upset that the game was canceled."}, {"k": "w_dialogue", "p": "Which description best helps dramatize this moment?", "c": ["Rain pounded the roof, and the lights flickered as thunder cracked.", "It was raining.", "There was weather.", "The day was not sunny."], "a": 0, "w": "Strong descriptive details make the storm feel real and exciting."}, {"k": "w_dialogue", "p": "Which sentence best uses dialogue to move the story forward?", "c": ["\"I found a key in the garden,\" whispered Leo. \"Let's see what it opens.\"", "\"Hi,\" said Leo.", "\"I like toast,\" said Leo.", "\"Okay,\" said Leo."], "a": 0, "w": "Leo's words introduce something new that will lead to the next event."}, {"k": "w_dialogue", "p": "Which revision turns this telling sentence into dialogue?", "x": "Nora asked her brother to help carry the books.", "c": ["\"Please help me carry these books,\" Nora asked her brother.", "Nora asked her brother for help.", "Nora needed help with the books.", "Her brother was asked by Nora."], "a": 0, "w": "Using Nora's exact words in quotation marks makes the scene more lively."}, {"k": "w_seq", "p": "Which transition best fits the blank?", "x": "______ the door opened, the puppy raced into the yard.", "c": ["As soon as", "Long ago", "Last year", "In conclusion"], "a": 0, "w": "\"As soon as\" shows the dog raced out at the very moment the door opened."}, {"k": "w_seq", "p": "Which transition shows two events happening at the same time?", "c": ["Meanwhile", "Finally", "Years later", "At first"], "a": 0, "w": "\"Meanwhile\" tells the reader that something else was happening at the same time."}, {"k": "w_seq", "p": "What is the best order for these events?", "c": ["Pia hears a meow, finds a kitten in a box, carries it home, names it Pepper.", "Pia names the kitten, hears a meow, carries it home, finds a box.", "Pia carries the kitten home, hears a meow, finds a box, names it.", "Pia finds a box, names the kitten, hears a meow, carries it home."], "a": 0, "w": "Events should unfold naturally: she hears it, finds it, brings it home, then names it."}, {"k": "w_seq", "p": "Which transition best shows time passing?", "x": "We finished building the fort after lunch. ______, we camped inside it with flashlights.", "c": ["Later that evening", "Because", "However", "For example"], "a": 0, "w": "\"Later that evening\" tells the reader that time has moved forward."}, {"k": "w_seq", "p": "Which sentence best begins the final event in the story?", "c": ["At last, the team crossed the finish line together.", "First, the team tied their shoes.", "Before the race began, they stretched.", "At the start, they lined up."], "a": 0, "w": "\"At last\" signals the end of a sequence of events."}, {"k": "w_sensory", "p": "Which revision adds the strongest sensory details?", "x": "Draft: We made popcorn.", "c": ["Warm, buttery popcorn crackled in the pan and filled the kitchen with a salty smell.", "The popcorn was good.", "We made some popcorn.", "There was popcorn in the kitchen."], "a": 0, "w": "It uses sound, smell and taste words so the reader can experience the moment."}, {"k": "w_sensory", "p": "Which sense does this sentence appeal to most?", "x": "Leaves crunched under our boots, the campfire hissed, and crickets chirped.", "c": ["hearing", "taste", "smell", "sight"], "a": 0, "w": "\"Crunched,\" \"hissed\" and \"chirped\" are all sounds."}, {"k": "w_sensory", "p": "Which word is most concrete and descriptive?", "c": ["scarlet", "nice", "good", "pretty"], "a": 0, "w": "\"Scarlet\" names a specific color, so the reader can picture it exactly."}, {"k": "w_sensory", "p": "Which sentence best shows how cold the morning was?", "c": ["Frost sparkled on the grass, and my breath made little clouds in the air.", "It was cold.", "The morning was very cold.", "I knew it was cold outside."], "a": 0, "w": "Frost and visible breath are concrete details that show the cold."}, {"k": "w_narrend", "p": "Which ending best follows from the events?", "x": "Zoe was afraid of the deep end of the pool. All summer she practiced with her coach. On the last day of camp, she swam the length of the pool by herself.", "c": ["Zoe climbed out, grinning, and asked when she could swim the deep end again.", "Zoe woke up and it was all a dream.", "Then a dragon flew over the pool.", "Zoe decided she never liked swimming anyway."], "a": 0, "w": "It connects to Zoe beating her fear and gives the story a satisfying close."}, {"k": "w_narrend", "p": "Why is \"It was all a dream\" usually a weak ending?", "c": ["It erases the events instead of resolving them.", "It is too exciting.", "It uses dialogue.", "It is spelled wrong."], "a": 0, "w": "Readers want the events to matter. A dream ending takes away what happened."}, {"k": "w_narrend", "p": "Which sentence gives this story the best sense of closure?", "x": "Jay's grandmother taught him to garden before she moved away. He missed her and wanted to honor what she taught him.", "c": ["As the sun set, Jay planted his new tree beside his grandmother's old one.", "Jay went to the store.", "Suddenly, Jay heard a strange noise.", "The next morning, a new problem began."], "a": 0, "w": "It wraps up the story calmly and connects to the story's events."}, {"k": "w_narrend", "p": "What should a strong narrative ending do?", "c": ["Show how the problem is solved or how the character changed.", "Introduce a brand new character.", "Stop in the middle of the action.", "Repeat the first sentence word for word."], "a": 0, "w": "A good ending resolves the problem and leaves the reader feeling the story is complete."}, {"k": "w_histfic", "p": "Which detail best fits historical fiction set on a wagon train in the 1840s?", "c": ["Ella walked beside the oxen as the covered wagon creaked west.", "Ella texted her friend from the wagon.", "Ella flew over the prairie in a jet.", "Ella turned on the electric lights in the wagon."], "a": 0, "w": "Covered wagons and oxen were real in the 1840s. Phones, jets and electric lights were not."}, {"k": "w_histfic", "p": "What makes a story historical fiction?", "c": ["Invented characters live in a real time and place in the past.", "Talking animals solve a mystery in space.", "Real facts are listed with no story at all.", "The story takes place far in the future."], "a": 0, "w": "Historical fiction mixes made up characters and events with real history."}, {"k": "w_histfic", "p": "Which detail does NOT belong in a story set in 1903, when the Wright brothers first flew a powered airplane?", "c": ["Children watched the flight on a big screen television.", "People traveled by horse and buggy.", "A newspaper reported the flight.", "Kitty Hawk, North Carolina, was windy that day."], "a": 0, "w": "Televisions did not exist in homes in 1903, so that detail is not historically accurate."}, {"k": "w_histfic", "p": "A writer is creating historical fiction about the first railroad across the United States, finished in 1869. What should the writer do first?", "c": ["Research what life and travel were like at that time.", "Make up how trains worked without checking.", "Add robots to make it exciting.", "Set the story in the year 2100."], "a": 0, "w": "Researching the time period helps the writer include accurate details."}, {"k": "w_diamante", "p": "How many lines does a diamante poem have?", "c": ["seven", "five", "three", "fourteen"], "a": 0, "w": "A diamante has seven lines that form a diamond shape."}, {"k": "w_diamante", "p": "Which two opposites does this diamante move between?", "x": "Day\nBright, warm\nShining, playing, working\nSun, sky, stars, moon\nResting, dreaming, sleeping\nQuiet, dark\nNight", "c": ["day and night", "sun and stars", "warm and dark", "playing and sleeping"], "a": 0, "w": "The poem begins with \"Day\" and ends with its opposite, \"Night.\""}, {"k": "w_diamante", "p": "What kind of words belong in line 3 of a diamante?", "x": "Day\nBright, warm\nShining, playing, working\nSun, sky, stars, moon\nResting, dreaming, sleeping\nQuiet, dark\nNight", "c": ["three ing verbs about the first noun", "one noun", "two adjectives about the last noun", "four rhyming words"], "a": 0, "w": "Line 3 has three ing verbs, like \"Shining, playing, working.\""}, {"k": "w_diamante", "p": "Which sound device repeats here: \"Resting, dreaming, sleeping\"?", "x": "Day\nBright, warm\nShining, playing, working\nSun, sky, stars, moon\nResting, dreaming, sleeping\nQuiet, dark\nNight", "c": ["the ing ending in each word", "a simile", "a question", "alliteration with the letter z"], "a": 0, "w": "Each word ends with \"ing,\" which creates repetition and a steady rhythm."}, {"k": "w_kinds", "p": "What is the main purpose of informative writing?", "c": ["to teach the reader facts about a topic", "to tell a made up story", "to persuade the reader to agree", "to describe a dream"], "a": 0, "w": "Informative writing explains a topic with facts and details."}, {"k": "w_kinds", "p": "Which kind of writing is this?", "x": "Our school should have a garden because it would teach students where food comes from.", "c": ["opinion", "narrative", "informative", "poetry"], "a": 0, "w": "The writer states a belief and gives a reason to convince the reader."}, {"k": "w_kinds", "p": "Which feature would you find in a narrative?", "c": ["characters, a setting and a plot", "a list of facts with headings", "a claim supported by reasons", "a glossary of key terms"], "a": 0, "w": "Narratives tell stories with characters, a setting and events."}, {"k": "w_kinds", "p": "Which kind of writing is this?", "x": "Glaciers form when snow piles up year after year. The weight presses the snow into thick ice that slowly moves.", "c": ["informative", "narrative", "opinion", "diamante poem"], "a": 0, "w": "It explains facts about how glaciers form without telling a story or giving an opinion."}, {"k": "c_askq", "p": "A reader asks, \"Why is an octopus's blood blue?\" Which detail from the text answers the question?", "x": "An octopus has three hearts. Two of them pump blood through the gills, where it picks up oxygen. The third heart pumps blood to the rest of the body. Octopus blood is blue because it uses copper to carry oxygen. Human blood uses iron instead, which makes it red.", "c": ["\"Octopus blood is blue because it uses copper to carry oxygen.\"", "\"An octopus has three hearts.\"", "\"The third heart pumps blood to the rest of the body.\"", "\"Human blood uses iron instead, which makes it red.\""], "a": 0, "w": "The text says the blood is blue because it uses copper to carry oxygen. That sentence answers why."}, {"k": "c_askq", "p": "Which question can be answered using details from the story?", "x": "Priya planted sunflower seeds along the fence in May. Every morning before school, she watered them with a dented green can. By August, the flowers stood taller than her dad. Priya saved the seeds from the biggest flower in a paper envelope marked \"Next Year.\"", "c": ["What did Priya do with the seeds from the biggest flower?", "Why did Priya choose sunflowers instead of roses?", "How many sunflowers grew along the fence?", "Where did Priya buy the first seeds?"], "a": 0, "w": "The last sentence tells that Priya saved the seeds in an envelope. The other questions are never answered."}, {"k": "c_askq", "p": "Which question would be most helpful to ask BEFORE reading this article?", "x": "Title: Life on the Oregon Trail\nHeadings:\nPacking the Wagon\nDangers Along the Way\nArriving in the West", "c": ["What challenges did families face on the trip west?", "What is the capital of Oregon today?", "How do you build a wagon wheel?", "Who won the last wagon race?"], "a": 0, "w": "The headings show the article is about the journey and its dangers, so this question fits what the article will answer."}, {"k": "c_askq", "p": "Which question would a careful reader most likely ask WHILE reading this part?", "x": "Marco's team was losing by one point with ten seconds left. Coach called a time out and whispered something to Marco. Marco nodded, but his hands were shaking. He looked up at the stands where his grandmother sat holding a sign with his name on it.", "c": ["What did the coach tell Marco to do?", "What color is the gym floor?", "How long has the school had a team?", "What did Marco eat before the game?"], "a": 0, "w": "The coach's whisper is a mystery at an exciting moment. Good questions focus on important details that affect what happens next."}, {"k": "c_askq", "p": "A student asks, \"Why did the Pony Express stop running?\" Which answer is supported by the text?", "x": "The Pony Express began in April 1860. Riders carried mail on horseback between Missouri and California, changing to fresh horses at stations along the route. The trip took about ten days. In October 1861, a telegraph line across the country was finished. Messages could now travel in minutes, and the Pony Express soon ended.", "c": ["A telegraph line could send messages in minutes.", "The riders ran out of fresh horses.", "The trip from Missouri took too many months.", "California stopped sending mail east."], "a": 0, "w": "The text explains that once the telegraph line was finished, messages traveled in minutes, and the Pony Express ended."}, {"k": "c_askq", "p": "A reader wonders, \"How does Nora feel about the new school?\" Which sentence from the story best answers this question?", "x": "Nora stood outside the brick building and counted the windows for the third time. A bell rang inside. Her new backpack felt heavy, even though it held only one notebook. \"I could just walk home,\" she whispered. Then a girl with braids waved and called, \"Are you new? Come on, I'll show you!\"", "c": ["\"I could just walk home,\" she whispered.", "A bell rang inside.", "Then a girl with braids waved.", "Her new backpack held only one notebook."], "a": 0, "w": "Wanting to walk home shows Nora is nervous about the new school. The other sentences do not show her feelings."}, {"k": "c_askq", "p": "Which question can NOT be answered from this passage?", "x": "Sea turtles lay their eggs on sandy beaches. A mother turtle digs a hole with her back flippers, lays her eggs, and covers them with sand. After about two months, the baby turtles hatch. They dig out and crawl toward the ocean, usually at night.", "c": ["How many eggs does a sea turtle lay at one time?", "What does a mother turtle use to dig the hole?", "About how long do the eggs take to hatch?", "When do the baby turtles usually crawl to the ocean?"], "a": 0, "w": "The passage never gives a number of eggs. The other three questions are answered with details from the text."}, {"k": "c_askq", "p": "A reader asks, \"Where do monarch butterflies from the eastern United States go in winter?\" Which detail answers the question?", "x": "Each fall, millions of monarch butterflies in eastern North America begin a long trip. Some fly up to about 3,000 miles. They gather in mountain forests in central Mexico, where thousands cluster together on the branches of fir trees. In spring, they start heading north again.", "c": ["They gather in mountain forests in central Mexico.", "Some fly up to about 3,000 miles.", "In spring, they start heading north again.", "Millions of them begin a long trip."], "a": 0, "w": "The question asks where they go. The text says they gather in mountain forests in central Mexico."}, {"k": "c_askq", "p": "After reading, a student asks, \"Why did Grandpa smile at the end?\" What is the best answer?", "x": "Grandpa's old radio had been silent for years. Eli spent two weekends at the workbench, cleaning dusty parts and replacing a broken wire. On Sunday, he carried the radio into the kitchen and turned the knob. A crackly song filled the room. Grandpa set down his coffee. \"That's the song we danced to at our wedding,\" he said with a smile.", "c": ["The radio played a song that reminded him of his wedding.", "Eli had cleaned the kitchen for him.", "Grandpa had just bought a new radio.", "The coffee Eli made tasted good."], "a": 0, "w": "Grandpa says the song is the one he danced to at his wedding. The fixed radio brought back a happy memory."}, {"k": "c_askq", "p": "A reader asks, \"How did the Hawaiian Islands form?\" Which sentence from the text answers this question?", "x": "The Hawaiian Islands sit in the middle of the Pacific Ocean. Each island was built by volcanoes. Over a very long time, lava erupted from the ocean floor, cooled, and piled up until it rose above the water. The island of Hawaii, often called the Big Island, still has active volcanoes today. Today, the islands are home to many plants and animals found nowhere else.", "c": ["\"Each island was built by volcanoes.\"", "\"The Hawaiian Islands sit in the middle of the Pacific Ocean.\"", "\"The island of Hawaii, often called the Big Island, still has active volcanoes today.\"", "\"Today, the islands are home to many plants and animals found nowhere else.\""], "a": 0, "w": "The question asks how the islands formed. The text says each island was built by volcanoes."}, {"k": "c_main", "p": "Which TWO central ideas does this passage explain?", "x": "Beavers are expert builders. They cut down trees with their strong front teeth and pile up sticks, mud and stones to build dams across streams.\n\nThese dams change the land around them. The water behind a dam spreads out into a pond. Ducks, frogs, fish and moose come to use the new wetland.", "c": ["Beavers build dams, and the dams create homes for other animals.", "Beavers have teeth, and moose like to swim.", "Streams are cold, and ponds are warm.", "Ducks build nests, and frogs eat insects."], "a": 0, "w": "The first paragraph is about how beavers build. The second is about how dams make wetlands for other animals."}, {"k": "c_main", "p": "The central idea is not stated directly. Which sentence states it best?", "x": "Coral reefs cover less than one percent of the ocean floor. Yet scientists estimate that about a quarter of all ocean species depend on reefs at some point in their lives. Fish hide in coral cracks, sea turtles feed there, and tiny shrimp clean larger fish.", "c": ["Coral reefs are home to a large share of ocean life.", "Sea turtles travel to coral reefs to find food.", "Coral reefs take up a very small part of the ocean.", "Tiny shrimp clean the larger fish that live nearby."], "a": 0, "w": "All the details show how many creatures use reefs. The other choices are single details, not the central idea."}, {"k": "c_main", "p": "Which detail best supports the central idea that Benjamin Franklin helped build the new nation?", "x": "Benjamin Franklin was a curious inventor. He invented the lightning rod, which protects buildings during storms, and a stove that heated rooms better.\n\nFranklin was also an important leader. He helped write the Declaration of Independence and signed it in 1776. Later, he traveled to France to ask for help in the war against Britain.", "c": ["He signed the Declaration of Independence in 1776.", "He invented the lightning rod.", "He made a stove that heated rooms better.", "He was very curious about storms."], "a": 0, "w": "Signing the Declaration is part of building the nation. The inventions support the other central idea, that he was an inventor."}, {"k": "c_main", "p": "What are the two central ideas of this passage?", "x": "Bats are helpful to people. Many bats eat huge numbers of insects, including ones that harm crops. Some bats pollinate plants, such as agave, by carrying pollen from flower to flower.\n\nSadly, many bats are in trouble. Some lose their homes when old trees and caves are disturbed. A disease called white nose syndrome has killed millions of bats in North America.", "c": ["Bats help people, and many bats face dangers.", "Bats sleep in caves, and bats can fly.", "Bats eat insects, and agave is a plant.", "Bats are scary, and people should avoid them."], "a": 0, "w": "Paragraph one explains how bats help. Paragraph two explains the dangers they face. Each paragraph has its own central idea."}, {"k": "c_main", "p": "Which central idea do these details support?", "x": "Recycling one aluminum can saves energy, because making a can from old metal uses far less energy than making one from raw materials. Recycled paper means fewer trees are cut down. Recycling glass and plastic also keeps them out of landfills.", "c": ["Recycling helps protect the environment.", "Aluminum cans are made of metal.", "Landfills are very large.", "Paper is made from trees."], "a": 0, "w": "Each detail shows a way recycling saves energy, trees or landfill space. Together they support the idea that recycling helps the environment."}, {"k": "c_main", "p": "Which detail does NOT support the central idea that penguins are well suited to cold places?", "x": "Emperor penguins live in Antarctica, one of the coldest places on Earth. A thick layer of fat keeps them warm. Their feathers are packed tightly together to keep out icy air. In storms, they huddle in large groups and take turns standing on the warm inside. Penguins cannot fly.", "c": ["Penguins cannot fly.", "A thick layer of fat keeps them warm.", "Their feathers keep out icy air.", "They huddle in large groups in storms."], "a": 0, "w": "Not being able to fly is true, but it does not explain how penguins handle the cold."}, {"k": "c_main", "p": "How does the second paragraph add a new central idea?", "x": "The Wright brothers ran a bicycle shop in Ohio. They used money from the shop to pay for their experiments with flying machines.\n\nIn December 1903, near Kitty Hawk, North Carolina, Orville Wright flew their airplane for 12 seconds. It was the first powered, controlled airplane flight in history.", "c": ["It moves from how the brothers paid for their work to their famous first flight.", "It repeats that the brothers owned a bicycle shop.", "It explains how to fix a bicycle.", "It describes the weather in Ohio."], "a": 0, "w": "Paragraph one tells how they funded experiments. Paragraph two gives a second central idea: their historic flight in 1903."}, {"k": "c_main", "p": "Which detail best supports the central idea that the desert comes alive at night?", "x": "During the day, the desert can look empty. The sun is hot, and most animals rest in burrows or shade. But when the sun sets and the air cools, things change. Kangaroo rats hop out to gather seeds. Owls hunt from cactus tops, and coyotes trot across the sand.", "c": ["Kangaroo rats hop out to gather seeds.", "The sun is hot during the day.", "Most animals rest in burrows.", "The desert can look empty."], "a": 0, "w": "Kangaroo rats coming out after sunset shows nighttime activity. The other details describe the daytime."}, {"k": "c_main", "p": "Which sentence best states the central idea of the passage?", "x": "Honeybees work together to keep their hive at the right temperature. On hot days, some bees fan their wings at the entrance to move air through the hive. Others bring in water, which cools the hive as it dries. On cold days, bees cluster tightly and shiver their muscles to make heat.", "c": ["Honeybees work as a team to control the temperature of their hive.", "Some honeybees carry water back into the hive.", "Bees shiver their muscles on cold winter days.", "Honeybees fan their wings at the hive entrance."], "a": 0, "w": "The first sentence states the central idea. The details about fanning, water and shivering all support it."}, {"k": "c_main", "p": "Which TWO details best support the central idea that Harriet Tubman was brave?", "x": "Harriet Tubman was born into slavery in Maryland. She escaped to freedom in Pennsylvania in 1849. Instead of staying safe, she went back to the South many times to guide others to freedom on the Underground Railroad. During the Civil War, she worked as a nurse and a scout for the Union Army.", "c": ["She went back to the South many times, and she worked as a scout during the war.", "She was born in Maryland, and she later lived in Pennsylvania.", "She lived in Pennsylvania, and she was a nurse.", "She was born into slavery, and she lived in the South."], "a": 0, "w": "Returning to dangerous places and scouting during a war both show courage. Where she was born does not show bravery."}, {"k": "c_summ", "p": "Which is the best summary of the story?", "x": "Amir wanted to win the science fair. He built a volcano, but the night before, it cracked. His little sister offered to help, and Amir almost said no. Instead, they worked together and turned the crack into a model of a lava tube. Amir did not win first place, but the judges loved the idea, and he was proud of what they made as a team.", "c": ["Amir's volcano broke, but by working with his sister he made something new and learned to value teamwork.", "Amir built a volcano for the science fair, and it was brown.", "Amir's sister is younger than he is, and she likes science.", "Amir did not win first place, which was unfair because his project was the best."], "a": 0, "w": "A good summary tells the key events and the lesson. It leaves out minor details and opinions like \"unfair.\""}, {"k": "c_summ", "p": "Which detail should be LEFT OUT of a summary of this article?", "x": "Hummingbirds include the smallest bird in the world. Their wings can beat dozens of times each second, which lets them hover in the air. They drink flower nectar and must eat often to get enough energy. My aunt has a red feeder that hummingbirds visit every summer.", "c": ["My aunt has a red feeder that hummingbirds visit.", "Hummingbirds include the smallest bird.", "Their wings beat dozens of times each second.", "They drink nectar and must eat often."], "a": 0, "w": "The aunt's feeder is a personal detail, not a central idea about hummingbirds, so it does not belong in a summary."}, {"k": "c_summ", "p": "Which summary leaves out opinions and sticks to the central ideas?", "x": "The Golden Gate Bridge in San Francisco opened in 1937. Workers spent about four years building it. It is painted a reddish orange color, which helps ships see it in fog. When it opened, it was the longest suspension bridge in the world.", "c": ["The Golden Gate Bridge opened in 1937 after about four years of work, and at the time it was the longest suspension bridge in the world.", "The Golden Gate Bridge is the most beautiful bridge ever built.", "The Golden Gate Bridge has the best color of any bridge, so everyone should visit it.", "The bridge is orange, and orange is a much nicer color than gray."], "a": 0, "w": "The first choice uses only facts from the text. The others include opinions like \"most beautiful\" and \"nicer.\""}, {"k": "c_summ", "p": "Which sentence best summarizes the theme and plot of the story?", "x": "Every day, Lila raced to be first in the lunch line. One day, she saw a new boy standing alone at the back, holding his tray. Lila left her spot and walked back to stand with him. They talked about soccer the whole time. Lila was last in line that day, but she had found a new friend.", "c": ["Lila gives up her spot to stand with a lonely new boy and learns that kindness matters more than being first.", "Lila likes soccer, and she eats lunch at school every day with her class.", "Lila is always first in the lunch line because she is the fastest runner.", "A new boy stands at the back of the lunch line holding his tray."], "a": 0, "w": "This summary tells what happens and what Lila learns. The other choices are small details."}, {"k": "c_summ", "p": "Which is the best summary of the article?", "x": "Earthworms are important to gardens. As they tunnel through soil, they make spaces that let air and water reach plant roots. Earthworms also eat dead leaves and other plant matter. Their waste, called castings, adds nutrients that help plants grow. Some earthworms can grow quite long.", "c": ["Earthworms help gardens by letting air and water into soil and by adding nutrients that help plants grow.", "Some earthworms grow quite long, and all earthworms live underground in dirt.", "Earthworms eat dead leaves and other plant matter that falls on the ground.", "Earthworms are slimy and gross, but they are still interesting to learn about."], "a": 0, "w": "The best summary includes the central idea and key details. It leaves out the minor detail about length and any opinions."}, {"k": "c_summ", "p": "A student wrote this summary. What is wrong with it?", "x": "Summary: In the story, Max finds a lost puppy. I think Max is really nice. He puts up signs around town. I love puppies, especially brown ones. A family calls and takes the puppy home.", "c": ["It includes the student's opinions, which do not belong in a summary.", "It leaves out the main character's name and the name of the town.", "It tells the events of the story in the wrong order.", "It is much longer than the story it is supposed to summarize."], "a": 0, "w": "\"I think Max is really nice\" and \"I love puppies\" are opinions. A summary should tell only the important ideas from the text."}, {"k": "c_summ", "p": "Which summary best tells the central ideas of this passage?", "x": "In 1869, workers finished the first railroad that crossed the United States. One company built east from California, and another built west from Nebraska. The two lines met at Promontory Summit in Utah. Before the railroad, the trip across the country could take months. Afterward, it took about a week.", "c": ["The first railroad across the country was finished in 1869, cutting a trip of months to about a week.", "Workers from two companies met in Utah and celebrated with music and speeches.", "One railroad company started building east from California and another started west.", "Trains are a fun and exciting way to travel across the whole country."], "a": 0, "w": "This summary gives the key event and why it mattered. The others are single details, an invented detail, or an opinion."}, {"k": "c_summ", "p": "Which summary of the story includes the most important events in order?", "x": "Rosa found a hurt bird under the oak tree. She carried it home in a shoebox. Her mom called a wildlife rescue center, and a worker came to pick up the bird. Three weeks later, the center called. The bird had healed, and Rosa watched as it was set free near the oak tree.", "c": ["Rosa found a hurt bird, a rescue center cared for it, and later it was set free.", "The bird was set free, and then Rosa found it under a tree.", "Rosa put a bird in a shoebox.", "Rosa's mom used the phone, and the oak tree was tall."], "a": 0, "w": "This choice tells the beginning, middle and end in the right order. The others are out of order or too small."}, {"k": "c_summ", "p": "Which detail is most important to include in a summary of this article?", "x": "The Great Wall of China was built over many centuries to help protect China from invaders. It was not one single wall but many walls joined and rebuilt over time. Soldiers used watchtowers along the wall to send signals. Today, millions of tourists visit, and some buy souvenirs.", "c": ["The wall was built over many centuries to protect China from invaders.", "Some tourists who visit the wall buy souvenirs to take home.", "Millions of people from around the world visit the wall today.", "Soldiers used watchtowers along the wall to send signals."], "a": 0, "w": "Why and how the wall was built is the central idea. Souvenirs and tourist numbers are minor details."}, {"k": "c_summ", "p": "Which is the best summary of this story?", "x": "Jamal was scared of the deep end of the pool. All summer, he practiced floating and kicking in the shallow water. On the last day of swim lessons, his teacher asked who wanted to try the deep end. Jamal's heart pounded, but he raised his hand. He jumped in, came up smiling, and swam to the ladder.", "c": ["Jamal practiced all summer and finally faced his fear by swimming in the deep end.", "Jamal took swim lessons at the pool every day during the summer.", "Jamal's teacher asked the class a question on the last day of lessons.", "Jamal came up smiling after he jumped and then swam to the ladder."], "a": 0, "w": "The best summary tells the problem, what Jamal did, and how it ended. The others tell only one part."}, {"k": "c_infer", "p": "What can you infer about Mr. Patel?", "x": "Mr. Patel's porch was covered with clay pots of every size. Each morning, he walked from pot to pot with a watering can, pinching off brown leaves. When a storm was coming, he carried the smallest pots inside, one by one.", "c": ["He cares a lot about his plants.", "He is trying to sell his pots.", "He does not like rain.", "He just moved into his house."], "a": 0, "w": "The text never says he loves plants, but watering daily and protecting the pots from storms show he cares about them."}, {"k": "c_infer", "p": "Which detail from the story best supports the inference that Tess is nervous?", "x": "Tess's name was next on the list for the spelling bee. She tugged at her sleeve and checked the clock again. Her mouth felt dry. When the teacher called her name, she stood up so fast her chair scraped the floor.", "c": ["\"Her mouth felt dry.\"", "\"Tess's name was next on the list.\"", "\"The teacher called her name.\"", "\"She stood up.\""], "a": 0, "w": "A dry mouth is something that often happens when people are nervous. The other details do not show a feeling."}, {"k": "c_infer", "p": "What can the reader infer from the passage?", "x": "Long ago, sailors noticed that some birds always flew toward land at sunset. When sailors were lost at sea, they sometimes let a bird go from the ship and watched which way it flew. Then they steered the ship in that direction.", "c": ["The sailors used the bird to help them find land.", "The sailors wanted to keep birds as pets.", "Birds were afraid of the ship.", "The sailors wanted to get rid of the birds."], "a": 0, "w": "The text does not say it directly, but steering where the bird flew shows the sailors used it to find land."}, {"k": "c_infer", "p": "What can you infer about the weather?", "x": "Dad scraped the car windows while Sofia pulled on her mittens and wrapped a scarf twice around her neck. Her breath made little clouds in the air. On the way to the bus stop, she stepped carefully over the shiny patches on the sidewalk.", "c": ["It is very cold outside.", "It is a hot summer day.", "It is raining hard.", "It is windy and warm."], "a": 0, "w": "Mittens, a scarf, breath clouds and shiny icy patches all point to cold weather, even though the text never says cold."}, {"k": "c_infer", "p": "Based on the passage, what can you infer about why the town grew?", "x": "In 1848, gold was found at Sutter's Mill in California. Before then, San Francisco was a small town of about a thousand people. Within a few years, tens of thousands of people lived there, and ships crowded the harbor.", "c": ["Many people came to San Francisco because of the gold discovery.", "People left San Francisco to find gold in other states.", "San Francisco built a new harbor before gold was found.", "The town grew because farmers moved there for land."], "a": 0, "w": "The town grew quickly right after gold was found. Readers can infer that people came because of the gold."}, {"k": "c_infer", "p": "What can you infer about Ben from this passage?", "x": "Ben's little brother dropped his ice cream cone on the sidewalk and began to cry. Ben looked down at his own cone, which he had not even tasted yet. Then he knelt down and held it out. \"Here,\" he said. \"Mine is chocolate. That's your favorite.\"", "c": ["Ben is generous and caring toward his brother.", "Ben does not like chocolate ice cream.", "Ben is angry at his brother.", "Ben wants to buy more ice cream."], "a": 0, "w": "Ben gives away his untouched cone and knows his brother's favorite flavor. That shows he is generous and caring."}, {"k": "c_infer", "p": "Which inference is best supported by the text?", "x": "Cactus plants have thick, waxy stems that store water. Instead of wide leaves, most cactuses have spines. Their roots spread out wide just under the ground, so they can soak up rain quickly when it falls.", "c": ["Cactuses grow in places where rain does not fall often.", "Cactuses need water every single day.", "Cactuses grow best in shady forests.", "Cactuses are only found in cold places."], "a": 0, "w": "Storing water and soaking up rain quickly suggest that rain is rare where cactuses grow, though the text does not say so."}, {"k": "c_infer", "p": "What can the reader infer when Grandma says this?", "x": "Kiara proudly set the cake on the table. It leaned to one side, and the frosting had slid down into a puddle on the plate. Grandma looked at it for a long moment. Then she smiled and said, \"Well, it certainly is one of a kind.\"", "c": ["Grandma is trying to be kind about a cake that did not turn out well.", "Grandma thinks the cake is the best she has ever seen.", "Grandma is angry that Kiara made a mess.", "Grandma wants to buy a cake from a store."], "a": 0, "w": "The cake is leaning and melting. Grandma's careful words and smile show she is being kind without saying the cake looks bad."}, {"k": "c_important", "p": "Which detail is interesting but NOT important to the central idea?", "x": "Central idea: Owls are skilled night hunters.\n\nOwls have large eyes that help them see in dim light. Their soft feathers let them fly almost silently. Some owls can find prey by sound alone. A group of owls is sometimes called a parliament.", "c": ["A group of owls is sometimes called a parliament.", "Owls have large eyes for dim light.", "Their soft feathers let them fly almost silently.", "Some owls can find prey by sound alone."], "a": 0, "w": "The group name is a fun fact, but it does not explain how owls hunt at night."}, {"k": "c_important", "p": "Which detail is MOST important to the central idea of this paragraph?", "x": "Plants need sunlight to make their own food. Inside their leaves, they use energy from sunlight to turn water and carbon dioxide into sugar. Some plants have leaves shaped like hearts. The sugar gives the plant energy to grow.", "c": ["Plants use energy from sunlight to turn water and carbon dioxide into sugar.", "Some plants have leaves that are shaped like hearts.", "The leaves of plants come in many different colors.", "Some plants grow best on sunny window ledges."], "a": 0, "w": "The central idea is how plants make food. Heart shaped leaves are interesting but not important to that idea."}, {"k": "c_important", "p": "A student is writing a report about how volcanoes form. Which detail from the article is NOT important for the report?", "x": "Deep under Earth's surface, rock gets so hot that it melts into magma. Magma is lighter than the solid rock around it, so it slowly rises. When it pushes through a weak spot in the crust, it erupts as lava. The word volcano comes from Vulcan, the name of a Roman god of fire.", "c": ["The word volcano comes from the name of a Roman god.", "Rock deep underground melts into magma.", "Magma rises because it is lighter than solid rock.", "Magma erupts through a weak spot in the crust."], "a": 0, "w": "Where the word comes from is interesting, but it does not explain how a volcano forms."}, {"k": "c_important", "p": "Why is the last sentence NOT important to the central idea?", "x": "Central idea: Lewis and Clark explored the western lands of the United States.\n\nIn 1804, Meriwether Lewis and William Clark set out from near St. Louis. Their group traveled up the Missouri River, crossed the Rocky Mountains, and reached the Pacific Ocean in 1805. Lewis brought along his dog, a Newfoundland named Seaman.", "c": ["It is a fun fact, but it does not tell about exploring the West.", "It is the only sentence that gives a date for the trip.", "It explains the reason why the trip began in 1804.", "It tells the place where the trip finally ended."], "a": 0, "w": "The dog fact is interesting, but the central idea is about exploring the West, and the dog does not help explain that."}, {"k": "c_important", "p": "Which detail should a reader focus on to understand the central idea?", "x": "Central idea: Wetlands help protect towns from floods.\n\nWetlands act like giant sponges. During heavy rain, they soak up extra water and release it slowly. Many wetlands have tall grasses called cattails. Without wetlands, more water would rush into rivers and nearby streets.", "c": ["Wetlands soak up extra water and release it slowly.", "Many wetlands have tall grasses called cattails.", "Cattails are tall.", "Wetlands are wet."], "a": 0, "w": "Soaking up water explains how wetlands prevent floods. The cattail detail is true but does not support the central idea."}, {"k": "c_important", "p": "Which detail is important to the central idea, NOT just interesting?", "x": "Central idea: Sled dogs are built to work in the cold.\n\nSled dogs have two layers of fur that trap warm air. Their thick paw pads protect them from ice. Some sled dogs have one blue eye and one brown eye. They can run for many miles in freezing weather.", "c": ["They have two layers of fur that trap warm air.", "Some have one blue eye and one brown eye.", "Their eyes can be different colors.", "Some people think their eyes are beautiful."], "a": 0, "w": "Two layers of fur help the dogs work in the cold. Eye color is interesting but does not support the central idea."}, {"k": "c_important", "p": "A reader wants to know how the Statue of Liberty got to New York. Which detail is MOST important?", "x": "The Statue of Liberty was a gift from the people of France. It was built in France, then taken apart and packed into more than 200 crates. A ship carried the crates across the Atlantic Ocean in 1885. Today, visitors can climb to the crown. The statue's skin is made of copper.", "c": ["It was packed into crates and carried across the ocean by ship.", "Today, visitors can climb all the way up to the crown.", "The statue's outer skin is made of thin copper.", "It was a gift to the United States from France."], "a": 0, "w": "The question is about how the statue got to New York. Being packed and shipped across the ocean answers it."}, {"k": "c_important", "p": "Which sentence could be removed without changing the central idea?", "x": "(1) Glaciers are huge, slow moving rivers of ice. (2) As they move, they scrape and carve the land beneath them. (3) Over thousands of years, glaciers can carve deep valleys and leave behind piles of rock. (4) Glacier ice can look blue.", "c": ["Sentence 4", "Sentence 1", "Sentence 2", "Sentence 3"], "a": 0, "w": "The central idea is how glaciers shape land. The color of the ice is interesting but does not change that idea."}, {"k": "c_relate", "p": "What caused the colonists to dump tea into Boston Harbor?", "x": "In the 1760s and 1770s, Britain placed taxes on goods sold in the American colonies, including tea. Many colonists were angry, because they had no representatives in the British government who could vote on the taxes. In December 1773, a group of colonists boarded ships in Boston Harbor and dumped crates of tea into the water.", "c": ["They were angry about being taxed without having a vote.", "They wanted to make the harbor water taste better.", "The tea had gone bad on the ships.", "Britain told them to throw the tea away."], "a": 0, "w": "The text says colonists were angry about taxes they had no vote on. That anger led to the Boston Tea Party."}, {"k": "c_relate", "p": "How are the two events connected?", "x": "When the moon passes directly between Earth and the sun, it blocks the sun's light. People in the moon's shadow see the sky grow dark during the day. This is called a solar eclipse.", "c": ["The moon blocking the sun causes the sky to grow dark.", "The sky growing dark causes the moon to move.", "The two events happen on different days.", "The sun blocks the moon's light."], "a": 0, "w": "This is cause and effect. The moon blocking the sun is the cause, and the dark sky is the effect."}, {"k": "c_relate", "p": "What problem did the invention of the cotton gin solve?", "x": "Before 1793, cleaning seeds out of cotton by hand was slow work. One worker might clean only a pound or so in a day. Eli Whitney's cotton gin used a turning drum with wire teeth to pull cotton fibers away from the seeds. It cleaned cotton many times faster.", "c": ["Removing seeds from cotton by hand took too long.", "Cotton plants did not grow well.", "There was no way to sew cotton cloth.", "Cotton seeds could not be planted."], "a": 0, "w": "The problem was slow hand cleaning. The cotton gin solved it by pulling fibers away from seeds much faster."}, {"k": "c_relate", "p": "How did the ideas of Thomas Edison's team and Lewis Latimer connect?", "x": "In 1879, Thomas Edison's team made a light bulb that glowed for many hours. Its thin filament, the part that glows, still burned out too soon. A few years later, inventor Lewis Latimer found a better way to make carbon filaments, so bulbs lasted longer and cost less.", "c": ["Latimer improved on the earlier bulb so it lasted longer.", "Latimer invented the first light bulb before Edison.", "Edison's team stopped Latimer's work.", "Their ideas had nothing to do with each other."], "a": 0, "w": "Edison's team made a working bulb, and Latimer built on that work by improving the filament."}, {"k": "c_relate", "p": "What happened AFTER the Louisiana Purchase?", "x": "In 1803, the United States bought a huge area of land from France. This was called the Louisiana Purchase, and it about doubled the size of the country. The next year, President Thomas Jefferson sent Lewis and Clark to explore the new land.", "c": ["Lewis and Clark set out to explore the new land.", "The United States became half its size.", "France bought the land back.", "Jefferson was elected for the first time."], "a": 0, "w": "The order of events is the purchase in 1803, then the trip the next year. The exploration came after the purchase."}, {"k": "c_relate", "p": "What is the relationship between rising temperatures and sea ice in the Arctic?", "x": "Polar bears hunt seals from floating sea ice. In recent decades, warmer temperatures have caused Arctic sea ice to melt earlier in spring and form later in fall. With less ice, polar bears have less time to hunt and must go longer without food.", "c": ["Warmer temperatures cause less sea ice, which makes hunting harder for polar bears.", "More sea ice in the Arctic causes the temperatures there to rise.", "Polar bears cause the sea ice to melt when they hunt for seals.", "Seals swimming under the ice cause the temperatures to rise."], "a": 0, "w": "Warmer temperatures are the cause. Less ice and a shorter hunting time for polar bears are the effects."}, {"k": "c_relate", "p": "How did Susan B. Anthony and Elizabeth Cady Stanton work together?", "x": "Elizabeth Cady Stanton was a gifted writer. Susan B. Anthony was a skilled organizer who traveled to give speeches. Starting in the 1850s, the two worked as partners in the fight for women's right to vote. Stanton often wrote the speeches, and Anthony delivered them across the country.", "c": ["Stanton often wrote speeches, and Anthony gave them to crowds.", "Anthony wrote the speeches, and Stanton stayed home.", "They argued and refused to work together.", "They both worked only as teachers."], "a": 0, "w": "The text explains their partnership: Stanton often wrote, and Anthony traveled and spoke. Each used her strength."}, {"k": "c_relate", "p": "Which event happened FIRST in the water cycle described here?", "x": "The sun warms water in lakes and oceans. The water evaporates and rises into the air as water vapor. High in the sky, the vapor cools and forms clouds. When the drops in the clouds grow heavy, they fall as rain or snow.", "c": ["The sun warms water in lakes and oceans.", "Clouds form high in the sky.", "Rain or snow falls.", "Water vapor cools."], "a": 0, "w": "The passage begins with the sun warming the water. That starts every other step in the cycle."}, {"k": "c_relate", "p": "How did the Transcontinental Railroad affect the way people traveled?", "x": "Before 1869, traveling from the East Coast to California could take months by wagon or by ship. After the Transcontinental Railroad was finished, the same trip took about a week. More people moved west, and goods could be shipped across the country much faster.", "c": ["It made the trip much faster, so more people moved west.", "It made the trip slower, so fewer people moved west.", "It made ships faster than trains.", "It made wagons the most popular way to travel."], "a": 0, "w": "The railroad cut the trip from months to about a week. That effect led more people to move west."}, {"k": "c_relate", "p": "What problem led to the building of the Panama Canal, and how did the canal solve it?", "x": "Ships sailing between the Atlantic and Pacific Oceans once had to travel all the way around the tip of South America. That trip was long and often dangerous. The Panama Canal, which opened in 1914, cut through Panama in Central America and made the trip thousands of miles shorter.", "c": ["The trip around South America was long, so the canal made a shortcut.", "Ships were too big, so the canal made them smaller.", "Panama had no water, so the canal brought rain.", "The oceans were too cold, so the canal warmed them."], "a": 0, "w": "The problem was a long, dangerous trip. The solution was a canal that let ships cut through Central America."}, {"k": "c_structure", "p": "Which text structure does the author use?", "x": "Alligators and crocodiles look alike, but they have differences. An alligator has a wide, U shaped snout. A crocodile has a narrower, V shaped snout. Alligators mostly live in fresh water. Many crocodiles can live in salt water. Both are reptiles that lay eggs.", "c": ["compare and contrast", "chronology (time order)", "problem and solution", "cause and effect"], "a": 0, "w": "The author tells how alligators and crocodiles are alike and different. That is compare and contrast."}, {"k": "c_structure", "p": "How is this passage organized?", "x": "In 1915, Bessie Coleman moved to Chicago. Because no flight school in the United States would accept her, she learned French and went to France. In 1921, she earned her pilot's license. Over the next few years, she performed daring air shows across the country.", "c": ["in time order, following events in Bessie Coleman's life", "by comparing Bessie Coleman with another pilot", "by describing the parts of an airplane", "by listing problems that happened at air shows"], "a": 0, "w": "Dates like 1915 and 1921 and words like over the next few years show the events are told in time order."}, {"k": "c_structure", "p": "Which signal words show that the passage uses cause and effect?", "x": "Heavy rain fell for three days. As a result, the river rose over its banks. Because the water covered the roads, the school buses could not run. Therefore, schools were closed on Friday.", "c": ["as a result, because, therefore", "heavy, three, Friday", "fell, rose, run", "river, roads, school"], "a": 0, "w": "As a result, because and therefore are signal words that connect causes to their effects."}, {"k": "c_structure", "p": "What is the overall structure of this passage?", "x": "Many schools throw away a lot of food at lunch. Students take food they don't want, and it ends up in the trash. Some schools have started share tables. Students can place unopened food, like a sealed milk or a whole apple, on the table for others to take.", "c": ["problem and solution", "compare and contrast", "chronology", "description"], "a": 0, "w": "The passage names a problem, wasted food, and then explains a solution, share tables."}, {"k": "c_structure", "p": "How does the description structure help the reader?", "x": "The giant sequoia is one of the largest trees on Earth. Its reddish bark can be more than a foot thick. Its trunk can be wider than a car is long. Some giant sequoias are thousands of years old and taller than a 20 story building.", "c": ["It gives many details that help the reader picture the tree.", "It explains the steps for planting a tree.", "It tells how one tree is different from another.", "It explains a problem and how to solve it."], "a": 0, "w": "A description structure piles up details about one topic. These details help readers picture how huge the sequoia is."}, {"k": "c_structure", "p": "How are the structures of the two texts different?", "x": [{"h": "Text 1", "t": "Sea otters were hunted for their fur until very few were left. In 1911, countries signed a treaty to stop the hunting. Slowly, otter numbers began to grow again."}, {"h": "Text 2", "t": "Sea otters have the thickest fur of any animal. They float on their backs, use rocks as tools, and wrap themselves in kelp to rest."}], "c": ["Text 1 tells events in time order, and Text 2 describes sea otters.", "Text 1 describes sea otters, and Text 2 compares them.", "Both texts use problem and solution.", "Both texts tell events in time order."], "a": 0, "w": "Text 1 moves through time from hunting to the treaty to recovery. Text 2 lists details that describe otters."}, {"k": "c_structure", "p": "Why might the author have chosen a problem and solution structure?", "x": "Mosquitoes lay eggs in still water. Puddles, old tires and buckets left outside can become breeding spots. To keep mosquitoes away, people can empty standing water each week, cover rain barrels, and keep gutters clean.", "c": ["to show readers how they can help fix a problem", "to tell the history of mosquitoes", "to compare mosquitoes to flies", "to describe what a mosquito looks like"], "a": 0, "w": "The author explains the problem of standing water and then gives steps to fix it, so readers know what to do."}, {"k": "c_structure", "p": "Which sentence would fit BEST in a passage with a compare and contrast structure?", "x": "Topic: frogs and toads", "c": ["Frogs usually have smooth, wet skin, while toads usually have dry, bumpy skin.", "First, a frog egg hatches into a tiny tadpole that lives in water.", "Ponds can dry up in summer, so frogs must find new homes.", "Frogs are green and can jump very far with their legs."], "a": 0, "w": "Words like while show a difference between two things. That fits a compare and contrast structure."}, {"k": "c_structure", "p": "What is the structure of this passage, and how does it add to the meaning?", "x": "Earth tilts as it travels around the sun. Because of this tilt, different parts of Earth get more direct sunlight at different times of year. When the Northern Hemisphere tilts toward the sun, it gets more direct light, so it has summer. When it tilts away, it has winter.", "c": ["Cause and effect; it shows that the tilt is the reason for seasons.", "Chronology; it tells the history of the seasons.", "Compare and contrast; it compares Earth and the sun.", "Problem and solution; it solves the problem of winter."], "a": 0, "w": "Words like because of and so connect Earth's tilt (cause) to the seasons (effect)."}, {"k": "c_structure", "p": "How is this passage organized?", "x": "How a Bill Becomes a Law\nFirst, a member of Congress writes a bill. Next, the bill is studied by a committee. Then both the House of Representatives and the Senate vote on it. Finally, if both pass it, the bill goes to the President to be signed into law.", "c": ["in sequence, using steps in order", "by comparing the House and the Senate", "by describing what Congress looks like", "by explaining a problem and a solution"], "a": 0, "w": "First, next, then and finally show steps in order. That is a sequence or chronology structure."}, {"k": "c_features", "p": "How does the caption add to the meaning of the article?", "x": "The article explains that hermit crabs do not grow their own shells. A photo shows a small crab partly inside a spiral snail shell.\n\nCaption: As a hermit crab grows, it must find a bigger empty shell and move in.", "c": ["It explains that the crab must move to new shells as it grows.", "It tells the reader the crab's name.", "It shows what the crab eats.", "It gives the author's opinion of crabs."], "a": 0, "w": "The caption adds a new fact: hermit crabs move to bigger shells as they grow. This helps explain the photo."}, {"k": "c_features", "p": "Which heading would fit BEST above this section?", "x": "Monarch caterpillars eat only milkweed leaves. Milkweed has a bitter juice that is poisonous to many animals. The caterpillars store this poison in their bodies, so birds that try to eat them often get sick and learn to stay away.", "c": ["How Milkweed Protects Monarchs", "How to Plant a Garden", "The Life of a Bird", "Why Leaves Change Color"], "a": 0, "w": "The section explains how the milkweed poison keeps birds away from monarchs. This heading tells the reader exactly that."}, {"k": "c_features", "p": "According to the time line, how many years passed between the first telephone call and the first radio message across the Atlantic?", "x": "Time line: Sending Messages\n1844: First long distance telegraph message, from Washington, D.C., to Baltimore\n1876: First telephone call\n1901: First radio signal sent across the Atlantic Ocean", "c": ["25 years", "32 years", "57 years", "15 years"], "a": 0, "w": "The first telephone call was in 1876 and the radio signal was in 1901. 1901 minus 1876 equals 25 years."}, {"k": "c_features", "p": "What does the sidebar add to the article?", "x": "Article: The article explains how tornadoes form when warm, moist air meets cool, dry air.\n\nSidebar: Stay Safe! If a tornado warning is issued, go to a basement or an inside room without windows on the lowest floor.", "c": ["safety tips that are not in the main article", "the date of the biggest tornado", "the same facts as the main article", "the author's favorite type of weather"], "a": 0, "w": "A sidebar gives extra information. This one adds safety tips, while the main article explains how tornadoes form."}, {"k": "c_features", "p": "Which information can a reader learn ONLY from the bar graph?", "x": "Text: Students at Oak Hill School voted for a new class pet.\n\nBar graph: Class Pet Votes\nFish: 12 votes\nHamster: 25 votes\nTurtle: 18 votes\nRabbit: 9 votes", "c": ["The hamster got the most votes.", "Students voted for a class pet.", "The school is called Oak Hill.", "The vote took place at a school."], "a": 0, "w": "The text only says students voted. The graph shows the results, including that hamster won with 25 votes."}, {"k": "c_features", "p": "How does the map help the reader understand the article?", "x": "The article says the Mississippi River was an important route for moving goods. A map shows the river starting in Minnesota and flowing south through the middle of the United States to the Gulf of Mexico. Dots mark cities along the river, such as St. Louis, Memphis and New Orleans.", "c": ["It shows how the river connects many cities from north to south.", "It shows how deep the river is.", "It shows what goods were carried on boats.", "It shows the weather along the river."], "a": 0, "w": "Seeing the river run past many cities to the Gulf helps readers understand why it was a useful route for goods."}, {"k": "c_features", "p": "How do the headings help the reader?", "x": "Article: All About Honeybees\nHeading 1: The Queen\nHeading 2: Worker Bees\nHeading 3: Drones", "c": ["They show that each section tells about a different kind of bee in the hive.", "They tell the reader the steps for making honey from flower nectar.", "They show the steps for building a hive in a backyard.", "They give the author's opinion about why bees are the best insects."], "a": 0, "w": "Each heading names one kind of bee. Readers can find information about the queen, workers or drones quickly."}, {"k": "c_features", "p": "What does the diagram add that the text does not?", "x": "Text: The human heart pumps blood all through the body.\n\nDiagram: A labeled drawing shows the heart divided into four chambers: the right atrium, right ventricle, left atrium and left ventricle. Arrows show blood flowing between them.", "c": ["the names of the four chambers and how blood moves through them", "how much the heart weighs compared to the brain", "why exercise is good for keeping the heart strong", "a list of foods that help keep the heart healthy"], "a": 0, "w": "The text says only that the heart pumps blood. The diagram adds the four labeled chambers and arrows showing the path of blood."}, {"k": "c_features", "p": "Why might the author include a table in this article?", "x": "The article says that some planets take much longer than Earth to travel around the sun.\n\nTable: Time to Orbit the Sun\nMercury: about 88 days\nEarth: about 365 days\nJupiter: about 12 years\nNeptune: about 165 years", "c": ["to let readers compare the planets' orbit times quickly", "to show what each planet looks like", "to explain how planets were named", "to tell a story about space travel"], "a": 0, "w": "The table puts orbit times side by side, so readers can quickly see how much longer outer planets take."}, {"k": "c_features", "p": "How does the bold word and its definition box help the reader?", "x": "Many animals in cold places hibernate in winter.\n\nDefinition box: hibernate: to spend the winter in a deep, sleeplike state in which the heart rate and breathing slow down", "c": ["It explains the meaning of an important word in the article.", "It tells which animals live in cold places.", "It shows a picture of a bear.", "It gives the page number of the next chapter."], "a": 0, "w": "The box defines hibernate, a key word. Knowing what it means helps the reader understand the article."}, {"k": "c_multi", "p": "A student wants to know quickly which month had the most rain. Which source should she use?", "x": "Source A: An article about how clouds form\nSource B: A bar graph showing inches of rain each month this year\nSource C: A poem about a rainy day\nSource D: A story about a girl who loves puddles", "c": ["Source B", "Source A", "Source C", "Source D"], "a": 0, "w": "A bar graph of monthly rain lets you compare months at a glance to find the one with the most rain."}, {"k": "c_multi", "p": "Use both sources. Which state has the larger population AND the larger area?", "x": "Source 1: Population Chart (2020 Census)\nTexas: about 29 million people\nFlorida: about 22 million people\n\nSource 2: Encyclopedia entry\nTexas covers about 268,000 square miles. Florida covers about 66,000 square miles.", "c": ["Texas", "Florida", "They have the same area.", "The sources do not say."], "a": 0, "w": "Source 1 shows Texas has more people. Source 2 shows Texas also has more area. Both sources point to Texas."}, {"k": "c_multi", "p": "Which source would MOST quickly tell a student when the first person walked on the moon?", "x": "Source A: A time line titled Space Exploration Milestones\nSource B: A diagram of a rocket's parts\nSource C: A map of the night sky\nSource D: A recipe for astronaut ice cream", "c": ["Source A", "Source B", "Source C", "Source D"], "a": 0, "w": "A time line lists important events with dates, so it would quickly show when the first moon walk happened."}, {"k": "c_multi", "p": "Use the website and the chart. On which day can the class visit the museum's animal show?", "x": "Website: The City Science Museum is open Tuesday through Sunday. It is closed Mondays.\n\nChart: Animal Show Schedule\nMonday: 10:00\nWednesday: 1:00\nSaturday: 11:00", "c": ["Wednesday or Saturday", "Monday only", "Tuesday or Sunday", "Monday or Wednesday"], "a": 0, "w": "The chart lists shows on Monday, Wednesday and Saturday, but the website says the museum is closed Mondays."}, {"k": "c_multi", "p": "A student is researching how long different animals can live. Which TWO sources would be most useful?", "x": "Source A: A chart titled Life Spans of Zoo Animals\nSource B: A science website article called How Long Do Animals Live?\nSource C: A comic about a talking giraffe\nSource D: A map of zoos in the United States", "c": ["Source A and Source B", "Source A and Source C", "Source C and Source D", "Source B and Source D"], "a": 0, "w": "Both the chart and the article are about how long animals live. The comic and the map do not give that information."}, {"k": "c_multi", "p": "Use the graph and the article. About how many more pounds of trash did the school recycle in May than in February?", "x": "Article: After the school added recycling bins to every classroom in March, students recycled more each month.\n\nLine graph: Pounds Recycled\nFebruary: 40\nMarch: 55\nApril: 70\nMay: 90", "c": ["50 pounds", "90 pounds", "40 pounds", "35 pounds"], "a": 0, "w": "The graph shows 90 pounds in May and 40 in February. 90 minus 40 is 50. The article explains why the amount grew."}, {"k": "c_multi", "p": "A student wants to find out which planet is closest to the sun. Which kind of source would help her find this fastest?", "x": "Choices of sources: a novel set on a spaceship, a diagram of the solar system with planets in order from the sun, a poem about stars, a magazine article about astronauts' food", "c": ["a diagram of the solar system with planets in order from the sun", "a novel set on a spaceship", "a poem about stars", "a magazine article about astronauts' food"], "a": 0, "w": "A diagram showing the planets in order lets her see at a glance which planet is closest to the sun."}, {"k": "c_multi", "p": "Use the chart and the text. Which animal from the chart would a zookeeper feed only plants?", "x": "Text: Herbivores eat only plants. Carnivores eat only meat. Omnivores eat both plants and meat.\n\nChart: Zoo Animal Diets\nLion: carnivore\nBrown bear: omnivore\nGiraffe: herbivore\nRaccoon: omnivore", "c": ["Giraffe", "Lion", "Brown bear", "Raccoon"], "a": 0, "w": "The text says herbivores eat only plants, and the chart lists the giraffe as a herbivore."}, {"k": "c_multi", "p": "Use both sources. Which day would be best for the class picnic?", "x": "Source 1: Weather Forecast\nThursday: rain\nFriday: sunny\nSaturday: sunny\n\nSource 2: School Calendar\nThe picnic must be on a school day. School meets Monday through Friday.", "c": ["Friday", "Thursday", "Saturday", "Sunday"], "a": 0, "w": "Friday is the only day that is both sunny and a school day. Saturday is sunny, but school does not meet then."}, {"k": "c_integrate", "p": "Using BOTH texts, what can you say about how hummingbirds get enough energy?", "x": [{"h": "Text 1", "t": "Hummingbirds use a huge amount of energy. Their hearts beat very fast, and their wings move so quickly they hum."}, {"h": "Text 2", "t": "Flower nectar is full of sugar. Hummingbirds visit many flowers each day to drink nectar, and they also eat small insects."}], "c": ["They use lots of energy, so they drink sugary nectar from many flowers each day.", "They save their energy by sleeping all day and flying only at night.", "They get all of their energy from sunlight, just like plants do.", "They use very little energy, so they only need to eat once a week."], "a": 0, "w": "Text 1 explains they use lots of energy. Text 2 explains how they get it: nectar and insects. Together they answer the question."}, {"k": "c_integrate", "p": "What information does Text 2 add to Text 1?", "x": [{"h": "Text 1", "t": "In 1620, the Pilgrims sailed from England to North America on the Mayflower. They landed in what is now Massachusetts."}, {"h": "Text 2", "t": "The Pilgrims' first winter was very hard, and many people died. In spring, Native people, including a man named Squanto, showed them how to plant corn."}], "c": ["what happened to the Pilgrims after they arrived", "the name of the Pilgrims' ship", "the year the Pilgrims sailed", "where the Pilgrims came from"], "a": 0, "w": "Text 1 tells about the trip. Text 2 adds what happened next: a hard winter and help from Native people."}, {"k": "c_integrate", "p": "Which statement is supported by BOTH texts?", "x": [{"h": "Text 1", "t": "Rain forests cover only a small part of Earth's land. Yet they are home to more than half of the world's kinds of plants and animals."}, {"h": "Text 2", "t": "Scientists keep discovering new species in rain forests. Many of these plants and animals are found nowhere else."}], "c": ["Rain forests are home to a great variety of living things.", "Rain forests cover most of Earth's land.", "Few animals live in rain forests.", "Scientists have found every rain forest species."], "a": 0, "w": "Text 1 says rain forests hold more than half of all kinds of living things. Text 2 says scientists keep finding new species there."}, {"k": "c_integrate", "p": "A student is giving a talk on why the Erie Canal mattered. Which detail from Text 2 would add the most to Text 1?", "x": [{"h": "Text 1", "t": "The Erie Canal opened in 1825. It connected the Hudson River to Lake Erie, crossing New York State."}, {"h": "Text 2", "t": "Before the canal, shipping goods across New York was slow and costly. The canal made shipping much cheaper and faster, and New York City grew into a major port."}], "c": ["The canal made shipping cheaper and faster, helping New York City grow.", "The canal first opened for boats in the year 1825.", "The canal connected the Hudson River to Lake Erie.", "The canal crossed the state of New York from east to west."], "a": 0, "w": "Text 1 tells what and where. Text 2 explains why it mattered: cheaper, faster shipping and the growth of New York City."}, {"k": "c_integrate", "p": "Using information from both texts, why do leaves change color in fall?", "x": [{"h": "Text 1", "t": "Leaves are green because of chlorophyll, which helps plants make food. Leaves also contain yellow and orange colors, but the green usually covers them."}, {"h": "Text 2", "t": "In fall, days get shorter and cooler. Many trees stop making chlorophyll and begin getting ready for winter."}], "c": ["When trees stop making chlorophyll, the green fades and yellow and orange colors show.", "Leaves turn green in fall because the days get shorter and cooler.", "Trees paint their leaves bright colors to help them stay warm in winter.", "Leaves change color in fall because they get more sunlight than in summer."], "a": 0, "w": "Text 1 says green hides other colors. Text 2 says trees stop making chlorophyll in fall. Together they explain the color change."}, {"k": "c_integrate", "p": "How are the two texts connected?", "x": [{"h": "Text 1", "t": "Sea levels have been rising slowly over many years. Higher water can flood low beaches during storms."}, {"h": "Text 2", "t": "On some coasts, people plant sea grass and build sand dunes. These help hold sand in place and soften the force of storm waves."}], "c": ["Text 1 describes a problem, and Text 2 describes ways people respond to it.", "Both texts tell the history of beaches.", "Text 2 says sea levels are falling.", "Text 1 gives solutions, and Text 2 gives the problem."], "a": 0, "w": "Text 1 explains flooding from rising water. Text 2 explains what people do to protect coasts. Together they show a problem and responses."}, {"k": "c_integrate", "p": "Using both texts, what can a reader conclude about Sacagawea?", "x": [{"h": "Text 1", "t": "Sacagawea was a Shoshone woman who traveled with Lewis and Clark. She carried her baby son on the journey."}, {"h": "Text 2", "t": "When the explorers met a Shoshone group, Sacagawea helped them talk. The Shoshone traded horses that the group needed to cross the mountains."}], "c": ["She helped the expedition get what it needed while caring for her baby.", "She led the expedition by herself.", "She stayed home while the explorers traveled.", "She did not speak any language the Shoshone knew."], "a": 0, "w": "Text 1 says she traveled with her baby. Text 2 says she helped the group talk to the Shoshone and get horses."}, {"k": "c_integrate", "p": "Which question can be answered only by using BOTH texts?", "x": [{"h": "Text 1", "t": "Earth's moon has no air and no liquid water on its surface. Its surface is covered with dust and craters."}, {"h": "Text 2", "t": "Astronauts who visited the moon wore spacesuits that supplied oxygen. They brought water and food with them."}], "c": ["Why did astronauts need to bring oxygen and water to the moon?", "What is the moon's surface covered with?", "What did astronauts wear?", "Does the moon have craters?"], "a": 0, "w": "Text 1 tells that the moon has no air or liquid water. Text 2 tells that astronauts brought oxygen and water. You need both to explain why."}, {"k": "c_integrate", "p": "What is the best way to combine the information from both texts?", "x": [{"h": "Text 1", "t": "Dolphins are mammals. They breathe air through a blowhole on top of their heads."}, {"h": "Text 2", "t": "Dolphins often swim in groups called pods. Members of a pod communicate with clicks and whistles."}], "c": ["Dolphins are air breathing mammals that live and communicate in groups.", "Dolphins are fish that breathe underwater using gills like other fish.", "Dolphins live alone in the ocean and never make any sounds at all.", "Dolphins breathe through gills and whistle only when they are alone."], "a": 0, "w": "Text 1 tells that dolphins are mammals that breathe air. Text 2 tells about pods and sounds. The first choice combines both."}, {"k": "c_integrate", "p": "After studying both texts, what can the student say knowledgeably about the first Thanksgiving?", "x": [{"h": "Text 1", "t": "In the fall of 1621, the Pilgrims held a harvest feast in Plymouth to celebrate their crops."}, {"h": "Text 2", "t": "About 90 Wampanoag men joined the feast. It lasted about three days."}], "c": ["It was a harvest feast in 1621 that the Pilgrims and about 90 Wampanoag men shared for about three days.", "It was held in 1492 and lasted only one afternoon in Plymouth.", "Only the Pilgrims attended the feast, and it lasted about one week.", "It celebrated the end of the Pilgrims' long trip across the ocean."], "a": 0, "w": "Text 1 gives when, where and why. Text 2 gives who joined and how long it lasted. The first choice uses both."}, {"k": "c_reasons", "p": "What is the author's main claim?", "x": "Our school should have a garden. A garden would let students learn science outside, watching how plants grow. It would also give the cafeteria fresh vegetables. Studies have found that students who grow vegetables are often more willing to try eating them.", "c": ["The school should have a garden.", "Plants need sunlight.", "The cafeteria serves lunch.", "Science is the best subject."], "a": 0, "w": "The first sentence states the claim. The other sentences give reasons that support it."}, {"k": "c_reasons", "p": "Which reason supports the claim that recess should be longer?", "x": "Claim: Recess should be longer at our school.", "c": ["Time to run and play can help students focus better in class.", "Our school has a big parking lot next to the playground.", "Some students ride the bus to school each morning.", "The lunchroom has round tables that seat eight students."], "a": 0, "w": "This reason explains how longer recess would help students. The other choices do not connect to the claim."}, {"k": "c_reasons", "p": "Which piece of evidence supports the author's point about bicycles?", "x": "Point: Riding a bike to school is good for the environment.", "c": ["Bikes do not burn gas, so they do not release exhaust into the air.", "Bikes come in many colors, and some have baskets on the front.", "Some families like to ride bikes together while on vacation.", "Bike helmets can feel hot and uncomfortable in the summer."], "a": 0, "w": "The point is about the environment. No exhaust from bikes is evidence that supports that point."}, {"k": "c_reasons", "p": "Which sentence from the passage gives a reason, NOT evidence?", "x": "(1) Every town should have a public library. (2) Libraries give everyone a chance to learn, even people who cannot afford books. (3) In one town, the library lent out more than 50,000 books last year. (4) The library also offered 200 free classes.", "c": ["Sentence 2", "Sentence 1", "Sentence 3", "Sentence 4"], "a": 0, "w": "Sentence 2 gives a reason why libraries matter. Sentences 3 and 4 give facts and numbers as evidence. Sentence 1 is the claim."}, {"k": "c_reasons", "p": "Which point does this evidence support?", "x": "Evidence: A study found that students who ate breakfast scored higher on morning tests than students who skipped it.", "c": ["Eating breakfast can help students do well in school.", "Students should eat dinner earlier.", "Morning tests are too hard.", "Breakfast foods should cost less."], "a": 0, "w": "The study connects eating breakfast with better test scores, which supports the point that breakfast helps students."}, {"k": "c_reasons", "p": "Which detail does NOT support the author's claim?", "x": "Claim: Our town should build a skate park.\n\nA skate park would give kids a safe place to skate instead of the street. It could bring families to the area on weekends. Skateboards were first made in California. Other towns with skate parks say they are used every day.", "c": ["Skateboards were first made in California.", "Kids would have a safe place to skate.", "Families would come on weekends.", "Other towns' parks are used every day."], "a": 0, "w": "Where skateboards were invented does not give a reason for our town to build a park."}, {"k": "c_reasons", "p": "How does the author's argument develop from the first paragraph to the second?", "x": "Many people think bats are scary pests. But bats are actually important to nature.\n\nFor example, a single little brown bat can eat hundreds of insects in an hour. Other bats spread seeds and help new plants grow.", "c": ["The author states a claim, then gives evidence to support it.", "The author tells a story, then gives an opinion about owls.", "The author gives evidence, then changes the claim.", "The author asks questions but never answers them."], "a": 0, "w": "The first paragraph claims bats are important. The second gives examples as evidence for that claim."}, {"k": "c_reasons", "p": "Which reason best supports the claim?", "x": "Claim: Students should learn to swim.", "c": ["Knowing how to swim can help keep people safe in and around water.", "Swimming pools are often painted blue so the water looks nice.", "Some swimsuits are very expensive to buy at the store.", "Many beaches have sand that gets very hot in the sun."], "a": 0, "w": "Staying safe around water is a strong reason to learn to swim. The other choices do not explain why students should learn."}, {"k": "c_reasons", "p": "The author makes two points. Which evidence goes with Point 2?", "x": "Point 1: Planting trees in cities helps keep streets cooler.\nPoint 2: Trees in cities help clean the air.", "c": ["Tree leaves can trap dust and soot from the air.", "Shade from trees can lower sidewalk temperatures.", "Trees can live for a long time.", "Some trees have pink flowers."], "a": 0, "w": "Trapping dust and soot is about cleaner air, which matches Point 2. Shade and cooler sidewalks match Point 1."}, {"k": "c_reasons", "p": "How well does the author support the claim?", "x": "Claim: Our class should get a class pet.\n\nA class pet is cool. Everybody wants one. Pets are cute. It would be fun.", "c": ["Not well; the author gives opinions but no facts or evidence.", "Very well; the author gives many facts and numbers.", "Very well; the author quotes a scientist.", "Not well; the author argues against the claim."], "a": 0, "w": "Cool, cute and fun are opinions. Strong support uses reasons with evidence, like facts or examples."}, {"k": "c_authpov", "p": "What is the author's main purpose?", "x": "Have you ever wondered how a seed knows which way is up? Seeds can sense gravity. Even if a seed is planted upside down, its root will turn and grow downward, and its shoot will curve and grow up toward the light.", "c": ["to inform readers about how seeds grow", "to persuade readers to plant a garden", "to entertain readers with a funny story", "to teach readers how to cook seeds"], "a": 0, "w": "The author gives facts about how seeds sense gravity and grow. The purpose is to inform."}, {"k": "c_authpov", "p": "What is the author's point of view about zoos?", "x": "Good zoos do much more than show animals. They help protect animals in danger of disappearing. Some zoos raise endangered animals and release them into the wild. Zoos also teach millions of visitors each year why wildlife matters.", "c": ["The author thinks good zoos do important work.", "The author thinks all zoos should shut down.", "The author thinks zoos are boring.", "The author does not have an opinion."], "a": 0, "w": "Words like do much more and help protect show the author believes good zoos are valuable."}, {"k": "c_authpov", "p": "How do the two authors' points of view differ?", "x": [{"h": "Author 1", "t": "Homework helps students practice what they learned. It builds good habits and shows families what their children are studying."}, {"h": "Author 2", "t": "Too much homework leaves students tired. After a long school day, kids need time to play, rest and be with their families."}], "c": ["Author 1 sees homework as helpful, while Author 2 worries about too much homework.", "Both authors think that homework should be banned from all schools.", "Both authors think that students should get more homework each night.", "Author 2 likes homework more than Author 1 does, but for other reasons."], "a": 0, "w": "Author 1 lists benefits of homework. Author 2 points out problems with too much of it. Their views differ."}, {"k": "c_authpov", "p": "Which word or phrase from the text best shows the author's point of view?", "x": "The old train station has stood downtown for over 100 years. Now the city plans to knock it down for a parking lot. Losing this treasure would be a terrible mistake. The building could become a museum or a library instead.", "c": ["\"a terrible mistake\"", "\"over 100 years\"", "\"downtown\"", "\"a parking lot\""], "a": 0, "w": "Calling it a terrible mistake shows the author strongly wants to save the station. The other phrases are facts."}, {"k": "c_authpov", "p": "Why did the author most likely write this passage?", "x": "Washing your hands is one of the best ways to stop germs from spreading. Wet your hands, scrub with soap for at least 20 seconds, and rinse well. So the next time you sneeze or come in from recess, head to the sink!", "c": ["to persuade readers to wash their hands", "to tell a story about a sneezing boy", "to describe what germs look like", "to explain the history of soap"], "a": 0, "w": "The author gives reasons and directions and ends with a call to action. That shows a purpose to persuade."}, {"k": "c_authpov", "p": "How are the two authors' perspectives on the new playground alike?", "x": [{"h": "A Parent", "t": "The new playground is safer. The soft rubber ground means fewer scraped knees when children fall."}, {"h": "A Student", "t": "The new playground is awesome! The climbing wall is huge, and there's finally room for everyone to play."}], "c": ["Both like the new playground, but for different reasons.", "Both think the playground is dangerous.", "Both dislike the climbing wall.", "Neither one has an opinion."], "a": 0, "w": "The parent likes that it is safer. The student likes that it is fun and roomy. Both views are positive."}, {"k": "c_authpov", "p": "Which sentence shows the author's perspective rather than a fact?", "x": "(1) The Grand Canyon is in Arizona. (2) The Colorado River carved it over millions of years. (3) In some places, it is more than a mile deep. (4) Everyone should see this amazing place at least once.", "c": ["Sentence 4", "Sentence 1", "Sentence 2", "Sentence 3"], "a": 0, "w": "Sentence 4 tells what the author believes. The other sentences are facts that can be checked."}, {"k": "c_authpov", "p": "What is the author's purpose for including the second paragraph?", "x": "Plastic bags can harm sea animals. Sea turtles may mistake floating bags for jellyfish, one of their foods, and swallow them.\n\nYou can help. Bring cloth bags to the store and say no to plastic straws.", "c": ["to persuade readers to take action", "to describe what jellyfish eat", "to entertain readers with a joke", "to give the history of plastic"], "a": 0, "w": "The first paragraph informs about the problem. The second tells readers what to do, which is a persuasive purpose."}, {"k": "c_authpov", "p": "How does the author feel about the inventor?", "x": "Garrett Morgan grew up in Kentucky, and he never went past elementary school. Even so, his clever mind never stopped working. In 1923, he received a patent for a traffic signal that could stop cars in every direction before the signal changed, giving people time to clear the crossing. His ideas helped make roads safer for everyone.", "c": ["The author admires him.", "The author thinks he was careless.", "The author thinks his ideas were useless.", "The author is angry at him."], "a": 0, "w": "Phrases like clever mind and helped make roads safer show the author admires Garrett Morgan."}, {"k": "c_accounts", "p": "Which text is a primary source?", "x": [{"h": "Text A", "t": "June 3, 1849. We crossed the river today. The water came up to the oxen's bellies, and I held my little sister tight so she would not fall."}, {"h": "Text B", "t": "Pioneers on the Oregon Trail often had to cross wide rivers. Some crossings were very dangerous for families and their animals."}], "c": ["Text A, because it was written by someone who was there", "Text B, because it uses the word pioneers", "Text A, because it is shorter", "Text B, because it gives general facts"], "a": 0, "w": "Text A is a diary entry by a person who crossed the river. A primary source comes from someone who was there."}, {"k": "c_accounts", "p": "How is the language in the primary source different from the secondary source?", "x": [{"h": "Primary (a letter, 1906)", "t": "I woke to the floor rolling like a wave. Dishes crashed from the shelves, and I ran into the street in my nightgown!"}, {"h": "Secondary (a textbook)", "t": "On April 18, 1906, a strong earthquake struck San Francisco. Fires that followed burned much of the city."}], "c": ["The primary source uses personal words like I and tells feelings, while the textbook gives facts.", "The textbook uses I and tells feelings, while the letter gives facts.", "Both use the same kind of language.", "The letter gives the exact date and the textbook does not."], "a": 0, "w": "The letter writer says I and describes what she felt. The textbook uses calm facts and dates."}, {"k": "c_accounts", "p": "What information does the secondary source give that the primary source does NOT?", "x": [{"h": "Primary (a soldier's letter)", "t": "We marched all day in the cold. My boots have holes, and my feet ache. I miss home."}, {"h": "Secondary (a history book)", "t": "In the winter of 1777, George Washington's army camped at Valley Forge, Pennsylvania. Many soldiers lacked shoes and warm clothes."}], "c": ["the year and the name of the place where the army camped", "how the soldier's feet felt after marching all day", "that the soldier missed his home and family", "that the soldier's boots had holes in them"], "a": 0, "w": "The history book names Valley Forge and the year 1777. The letter only tells the soldier's own experience."}, {"k": "c_accounts", "p": "Which is an example of a primary source?", "c": ["a photograph taken during the first day of a new bridge opening", "an encyclopedia article about bridges", "a textbook chapter written 100 years after the bridge opened", "a website summary of famous bridges"], "a": 0, "w": "A photograph taken during the event records it firsthand, so it is a primary source."}, {"k": "c_accounts", "p": "How does the point of view in the two accounts differ?", "x": [{"h": "Account 1", "t": "Our ship reached New York today. When I saw the giant statue holding up her torch, I cried with joy. Tomorrow we go to Ellis Island."}, {"h": "Account 2", "t": "Ellis Island opened in 1892. Over the next 62 years, about 12 million immigrants passed through it on their way into the United States."}], "c": ["Account 1 is a firsthand view, and Account 2 is a secondhand view that gives facts.", "Both accounts are firsthand views written by people who were there.", "Both accounts are secondhand views that give facts about the past.", "Account 2 is a firsthand view written by an immigrant on the ship."], "a": 0, "w": "Account 1 uses I and tells the writer's feelings. Account 2 tells about Ellis Island from the outside, giving facts."}, {"k": "c_accounts", "p": "Why might a historian use BOTH sources to learn about the event?", "x": [{"h": "Primary (a newspaper, 1869)", "t": "Cheers rang out today as the golden spike was driven, joining the rails from East to West!"}, {"h": "Secondary (an article)", "t": "The Transcontinental Railroad was completed in Utah in 1869. It cut travel time across the country from months to about a week."}], "c": ["The primary source shows how people felt, and the secondary source explains why the event mattered.", "Both sources say exactly the same thing, so either one would be enough.", "The secondary source was written by someone who saw the golden spike.", "The primary source gives more facts about how long the trip took."], "a": 0, "w": "The newspaper captures the excitement of the moment. The article explains the railroad's effect on travel. Together they give a fuller picture."}, {"k": "c_accounts", "p": "What is a likely reason the two accounts describe the storm differently?", "x": [{"h": "Primary (a fisherman's journal)", "t": "The waves were taller than our mast! I was sure our little boat would sink."}, {"h": "Secondary (a weather report written later)", "t": "The storm brought gusts of about 60 miles per hour and waves up to 15 feet high near the coast."}], "c": ["The fisherman was in the storm and wrote about his fear, while the report gives measured facts.", "The weather report writer was on the boat with the fisherman during the storm.", "The fisherman measured the gusts with tools, but the report writer only guessed.", "Both writers saw the storm from the same place at the very same time."], "a": 0, "w": "Being in danger made the fisherman describe the waves with strong feelings. The report uses measured numbers from a distance."}, {"k": "c_accounts", "p": "Which detail could ONLY come from a primary source?", "x": "Topic: The first moon landing in 1969", "c": ["An astronaut's own words about how the moon dust felt under his boots", "A list of the astronauts' names in an encyclopedia", "A summary of the mission in a modern textbook", "A chart of all moon missions on a museum website"], "a": 0, "w": "Only someone who was there could describe how the moon dust felt underfoot. The others are secondhand summaries."}, {"k": "c_story", "p": "How are the two characters different?", "x": "Ava and her cousin June were building a sandcastle. Ava drew a plan in the sand first and measured each tower with a stick. June grabbed handfuls of wet sand and piled them up wherever she felt like it, laughing when the walls slumped.", "c": ["Ava is careful and plans ahead, while June is carefree and playful.", "Both girls make careful plans before building.", "June measures the towers, while Ava piles sand anywhere.", "Neither girl wants to build a sandcastle."], "a": 0, "w": "Ava draws a plan and measures. June piles sand wherever she likes and laughs. Their actions show different personalities."}, {"k": "c_story", "p": "How does the setting create the conflict in this story?", "x": "The hiking trail was supposed to be an easy two miles. But halfway up, thick fog rolled in from the valley. Soon Diego could not see the trail markers. He stopped and listened. Somewhere ahead, water was rushing over rocks.", "c": ["The fog makes it hard for Diego to find his way.", "The trail is too short for Diego.", "The weather is sunny and clear.", "Diego is too tired to keep hiking."], "a": 0, "w": "The fog is part of the setting. It hides the trail markers, which creates Diego's problem."}, {"k": "c_story", "p": "How does Kenji change from the beginning to the end of the story?", "x": "Kenji refused to try out for the school play. \"I'm not an actor,\" he said. His friend talked him into helping paint the scenery instead. During rehearsals, Kenji whispered every line along with the actors. On the night of the show, when the star of the play got sick, Kenji stepped onstage and knew every word.", "c": ["He goes from refusing to act to stepping onstage in the show.", "He goes from loving the stage to hating it.", "He stays the same the whole time.", "He goes from painting scenery to quitting the play."], "a": 0, "w": "At first Kenji refuses to act. By the end, he steps onstage. His experience during rehearsals changed him."}, {"k": "c_story", "p": "Compare the two settings. How are they different?", "x": "Mira's morning began in the busy city. Horns honked, buses rumbled, and people hurried past shop windows. By evening, she had arrived at her grandmother's farm, where the only sounds were crickets and the creak of the porch swing.", "c": ["The city is loud and busy, while the farm is quiet and calm.", "Both places are loud and crowded.", "The farm is busier than the city.", "The city is quiet, and the farm is noisy."], "a": 0, "w": "Honking horns and rumbling buses describe a loud city. Crickets and a creaking swing describe a quiet farm."}, {"k": "c_story", "p": "Which event from the story causes the main conflict?", "x": "Scene: A school hallway.\nLUCAS: (holding a torn poster) Who ripped our science fair poster?\nNIA: It was fine when I left it on the table!\nLUCAS: The fair starts in one hour!\nNIA: (taking a deep breath) Then we'd better get some tape and markers. Fast.", "c": ["Their science fair poster is torn right before the fair.", "Nia leaves the hallway to look for her teacher.", "Lucas forgets his markers and tape at home.", "The science fair is canceled because of the weather."], "a": 0, "w": "The torn poster, with only an hour left, is the problem the characters must solve."}, {"k": "c_story", "p": "How are the reactions of the two characters to the same event different?", "x": "When the power went out during the storm, Leo hid under his blanket and squeezed his eyes shut. His older sister, Gia, grabbed a flashlight and said, \"Let's make shadow puppets on the wall!\"", "c": ["Leo is frightened, while Gia stays calm and makes it fun.", "Both of them are frightened.", "Leo makes shadow puppets, while Gia hides.", "Both of them fall asleep."], "a": 0, "w": "Leo hides under his blanket, which shows fear. Gia grabs a flashlight and plans a game, which shows calm."}, {"k": "c_story", "p": "What does the dialogue reveal about Grandpa's character?", "x": "Rafi dropped the fly ball, and the other team scored. He kicked the dirt. After the game, Grandpa put an arm around him. \"You know what I saw?\" Grandpa said. \"I saw you run faster for that ball than anyone on the field. Next time, you'll catch it.\"", "c": ["He is encouraging and supportive.", "He is angry about the lost game.", "He does not care about baseball.", "He wants Rafi to quit the team."], "a": 0, "w": "Grandpa praises Rafi's effort and says he'll catch it next time. That shows Grandpa is encouraging."}, {"k": "c_story", "p": "How does the problem in Part 1 cause the event in Part 2?", "x": "Part 1: The town's only bridge washed away in a flood. Farmers could not get their crops to the market across the river.\n\nPart 2: The townspeople worked together for weeks, cutting logs and hauling stones, until a new bridge stretched across the water.", "c": ["The lost bridge leads the townspeople to work together and build a new one.", "The new bridge causes the river to flood the town again.", "The farmers decide to stop growing crops for the market.", "The market moves to the same side of the river as the town."], "a": 0, "w": "The problem, a washed away bridge, causes the action in Part 2, when people build a new one."}, {"k": "c_theme", "p": "What is the theme of the story?", "x": "Every day, Sam practiced the same hard piano piece, and every day, he missed the same note. His fingers were sore, and he wanted to quit. He kept going. Weeks later, he played the whole song without a single mistake, and his little sister clapped and cheered.", "c": ["Hard work and practice can help you reach a goal.", "Little sisters are always noisy.", "Piano lessons are too expensive.", "It is best to quit when something is hard."], "a": 0, "w": "Sam keeps practicing even when it is hard, and he finally succeeds. That shows the theme of hard work."}, {"k": "c_theme", "p": "Which detail best helps develop the theme that honesty matters?", "x": "Hana found a twenty dollar bill on the floor of the store. She could have kept it. Instead, she gave it to the cashier. An hour later, an older man came back, worried and searching. When the cashier handed him the money, he said, \"That was all I had for groceries this week.\"", "c": ["The man said the money was all he had for groceries.", "Hana found the bill on the floor.", "The store had a cashier.", "The man was older."], "a": 0, "w": "The man's words show how much Hana's honest choice helped someone. That detail develops the theme."}, {"k": "c_theme", "p": "What theme do the speaker's words develop?", "x": "I used to want the biggest house,\nthe shiniest car, the newest toy.\nNow I want a kitchen table\ncrowded with people I love,\nall talking at once.", "c": ["Spending time with loved ones matters more than owning things.", "Big houses are better than small ones for big families.", "Kitchens should be quiet places where people eat alone.", "New toys and shiny cars bring people the most joy."], "a": 0, "w": "The speaker moves from wanting things to wanting time with loved ones. That change shows the theme."}, {"k": "c_theme", "p": "How does Carmen's response to her challenge show the theme?", "x": "Carmen's team lost every soccer game that season. Some players stopped coming to practice. Carmen kept showing up early to help set out the cones and cheered for every good pass, even in losing games. At the end of the season, the coach gave her a special award for team spirit.", "c": ["She stays positive and loyal even when things go badly.", "She quits the team when they keep losing.", "She blames her teammates for the losses.", "She cares only about winning."], "a": 0, "w": "Carmen keeps helping and cheering through a losing season. Her response shows the theme of loyalty and a positive attitude."}, {"k": "c_theme", "p": "Which sentence best states a theme of the poem?", "x": "The little seed was buried deep,\nin dark and cold it lay asleep.\nIt pushed through soil, it reached for light,\nand bloomed one morning, bold and bright.", "c": ["Growth can take effort, but it leads to something beautiful.", "Seeds should stay buried in the dark soil forever.", "Gardens are always dark and cold, even in the spring.", "Flowers bloom only at night, when no one is watching."], "a": 0, "w": "The seed struggles through dark soil and then blooms. That shows effort leading to beauty."}, {"k": "c_theme", "p": "How does the theme develop from the beginning to the end of the story?", "x": "At first, Theo laughed at the new girl's accent. Then he was paired with her for a project and learned she spoke three languages. She taught him to count to ten in Portuguese. By the end of the week, Theo was the one asking questions, and he told his friends, \"She's the smartest person in our class.\"", "c": ["Theo learns that getting to know someone can change how you see them.", "Theo learns that projects should be done alone.", "Theo learns that counting is easy.", "Theo learns that new students are always shy."], "a": 0, "w": "Theo starts by laughing at her and ends by admiring her. His change develops a theme about getting to know others."}, {"k": "c_theme", "p": "What lesson does the story teach?", "x": "Nico had two weeks to build a model bridge for class. Each afternoon, he told himself, \"I'll start tomorrow.\" The night before it was due, he found that he had no glue and only a handful of craft sticks. His bridge wobbled and fell apart the moment the teacher set a book on it.", "c": ["It is wise to plan ahead instead of waiting until it is almost too late.", "Craft sticks are too weak to use for building a model bridge.", "Teachers should give students more time to finish their projects.", "Building a model bridge is easy if you have enough glue."], "a": 0, "w": "Nico keeps putting off the project, so he runs out of time and supplies. The lesson is to plan ahead."}, {"k": "c_theme", "p": "Which detail does the author use to develop the theme of courage?", "x": "Ella was afraid of the dark. When her baby brother cried in the night and their parents didn't wake, Ella's heart pounded. She took a deep breath, walked down the dark hallway, and sang softly to him until he fell asleep.", "c": ["Ella walks down the dark hallway even though she is afraid.", "Ella's brother is a baby who cries in the night.", "Their parents do not wake up when the baby cries.", "Ella sings softly to her brother until he sleeps."], "a": 0, "w": "Courage means acting even when you are scared. Ella walks into the dark to help her brother despite her fear."}, {"k": "c_theme", "p": "What theme is shown by how the characters solve the problem?", "x": "The class wanted to raise money for the animal shelter, but no one could agree on a plan. Abby wanted a bake sale. Luis wanted a car wash. Finally, they decided to combine their ideas, selling cookies while they washed cars. They raised twice as much as they had hoped.", "c": ["Working together and combining ideas can bring success.", "Bake sales never work.", "It is best to always do things your own way.", "Car washes are only for adults."], "a": 0, "w": "By joining their ideas instead of arguing, the class raised twice their goal. That shows the power of teamwork."}, {"k": "c_comptheme", "p": "How are the themes of the two stories alike?", "x": [{"h": "Story 1", "t": "Dev wanted to finish a giant puzzle. He fit just a few pieces each night. His friends gave up on their puzzles, but by spring, Dev pressed in the last piece."}, {"h": "Story 2", "t": "Maya struggled to learn cartwheels. She fell again and again but practiced every day. By summer's end, she could do ten without stopping."}], "c": ["Both show that steady effort leads to success.", "Both show that being fast is most important.", "Both show that animals are smarter than people.", "Both show that it is fine to give up."], "a": 0, "w": "Dev keeps adding pieces, and Maya keeps practicing. Both stories show that steady effort pays off."}, {"k": "c_comptheme", "p": "How do the two poems approach the topic of the ocean differently?", "x": [{"h": "Poem 1", "t": "The ocean sings a gentle song,\nit rocks the boats the whole day long."}, {"h": "Poem 2", "t": "The ocean roars and crashes high,\nits angry waves leap toward the sky."}], "c": ["Poem 1 shows the ocean as calm, while Poem 2 shows it as powerful and wild.", "Both poems show the ocean as calm.", "Both poems show the ocean as angry.", "Poem 1 is about a lake, and Poem 2 is about a river."], "a": 0, "w": "Words like gentle and rocks make Poem 1 calm. Words like roars and angry make Poem 2 wild."}, {"k": "c_comptheme", "p": "What theme do both stories share?", "x": [{"h": "Story 1", "t": "Pip was the smallest ant in the colony, so she was always told to stay behind. When a storm blocked the tunnel, only Pip could squeeze through the gap to clear it."}, {"h": "Story 2", "t": "The youngest player on the team was overlooked. But in the last inning, she made the catch that won the game."}], "c": ["Even someone small can make a big difference.", "Storms are good for ant colonies.", "Baseball is the best sport.", "Older people are always right."], "a": 0, "w": "In both stories, the smallest character does something important. Both share the theme that small ones can matter a lot."}, {"k": "c_comptheme", "p": "How are the theme messages in the two stories different?", "x": [{"h": "Story 1", "t": "Lily saved her allowance for months and finally bought the bike she wanted. She felt proud of her patience."}, {"h": "Story 2", "t": "Owen spent his allowance on a toy he wanted that day. By the next week, it was broken, and he wished he had waited."}], "c": ["Story 1 shows the reward of patience, while Story 2 shows the regret of not waiting.", "Both stories show that spending money right away is best.", "Story 1 is about a toy, and Story 2 is about a bike.", "Both characters regret their choices."], "a": 0, "w": "Lily waits and is proud. Owen does not wait and is sorry. Both stories deal with patience, from opposite sides."}, {"k": "c_comptheme", "p": "Both poems are about winter. How is the speaker's feeling different in each?", "x": [{"h": "Poem 1", "t": "Snowflakes dance and twirl and play,\nI'll build a snowman all the day!"}, {"h": "Poem 2", "t": "The gray sky hangs so cold and low,\nI miss the sun's warm summer glow."}], "c": ["The speaker in Poem 1 is joyful, while the speaker in Poem 2 is gloomy.", "Both speakers are joyful.", "Both speakers miss summer.", "The speaker in Poem 1 is gloomy, while the speaker in Poem 2 is joyful."], "a": 0, "w": "Poem 1 has dancing snowflakes and building a snowman. Poem 2 has a gray sky and missing the sun."}, {"k": "c_comptheme", "p": "Which statement correctly compares the two stories?", "x": [{"h": "Story 1", "t": "Two brothers argued all afternoon over who would fly the new kite first. By the time they stopped, the breeze had stopped, and neither one got to fly it."}, {"h": "Story 2", "t": "Two friends both wanted to be team captain. They chose to share the job, and their team had its best season."}], "c": ["Both are about conflict, but only Story 2 shows that sharing leads to a good result.", "Both stories show that arguing leads to good results.", "Neither story has a conflict.", "Story 1 shows that sharing works best."], "a": 0, "w": "In Story 1, fighting makes both brothers lose. In Story 2, sharing helps everyone. Same topic, different outcomes."}, {"k": "c_comptheme", "p": "What topic do both texts explore, and how do their messages compare?", "x": [{"h": "Story", "t": "Zoe was nervous to sing in front of the school. Her voice shook at first, but she finished the song and felt proud."}, {"h": "Poem", "t": "My knees may shake,\nmy voice may wobble,\nbut I will stand\nand I will try."}], "c": ["Both explore facing fear, and both show that trying is worth it.", "Both explore friendship, but they disagree.", "The story is about fear, and the poem is about food.", "Both explore winning prizes."], "a": 0, "w": "Zoe sings despite her shaking voice. The poem's speaker tries even with shaking knees. Both show courage in facing fear."}, {"k": "c_pov", "p": "How does the narrator's point of view shape the way the event is described?", "x": "I'm the shortest kid in fifth grade, so when Coach picked me to play center on the basketball team, everyone laughed. Even me. But nobody laughed when I stole the ball and passed it for the winning basket.", "c": ["Because the narrator is the character, we learn his own feelings about being doubted and proving himself.", "The narrator knows what every player on both teams is thinking.", "The narrator is an outsider who is watching the game from the stands.", "The narrator describes only the coach's feelings about choosing players."], "a": 0, "w": "The first person narrator shares his own view of being laughed at and then succeeding. Readers see events through his eyes."}, {"k": "c_pov", "p": "Tap the word that shows this story is told from the first person point of view.", "x": "Snow covered the field, so we built a fort.", "c": ["Snow", "covered", "the", "field,", "so", "we", "built", "a", "fort."], "a": 5, "w": "We is a first person pronoun. It shows the narrator is part of the action.", "t": "tap"}, {"k": "c_pov", "p": "Which sentence shows the narrator is third person omniscient, knowing the thoughts of more than one character?", "c": ["Jada hoped no one would notice her torn shoe, while Marcus secretly wished he had shoes like hers.", "Jada walked to school in her torn shoe and sat down at her desk.", "I hoped no one would notice my torn shoe when I walked into class.", "Marcus waved at Jada from across the room before the bell rang."], "a": 0, "w": "The narrator tells what both Jada and Marcus are thinking. Knowing the thoughts of several characters is third person omniscient."}, {"k": "c_pov", "p": "How would this event be described differently from the dog's point of view?", "x": "Ms. Lee came home to find her pillows torn open and feathers all over the living room. Her puppy, Pepper, sat in the middle of the mess, wagging his tail.", "c": ["It might describe the feathers as a fun game instead of a mess.", "It would describe Ms. Lee's job in detail.", "It would sound exactly the same.", "It would explain how pillows are made."], "a": 0, "w": "Ms. Lee sees a mess. Pepper, wagging his tail, would likely see the feathers as fun. Point of view changes how an event is described."}, {"k": "c_pov", "p": "How does the author develop Rosa's perspective on moving?", "x": "Rosa taped the last box shut. She ran her hand along the wall where her height was marked in pencil, year after year. \"The new house has a bigger yard,\" Mom said. Rosa nodded but didn't answer. She took a photo of the pencil marks before she left.", "c": ["Through her actions, like photographing the height marks, which show she is sad to leave.", "Through Rosa telling her mom that she is excited to move to a new house.", "Through a long description of the bigger yard at the new house.", "Through Mom's thoughts about how much the family will like the move."], "a": 0, "w": "Rosa never says she is sad, but touching the marks, staying quiet and taking a photo show her feelings about leaving."}, {"k": "c_pov", "p": "Compare both versions. What does the first person version add?", "x": [{"h": "Version 1", "t": "Tyler stood at the top of the high dive. He looked down at the water and then climbed back down the ladder."}, {"h": "Version 2", "t": "I stood at the top of the high dive. The water looked a mile away, and my legs turned to jelly. I climbed back down."}], "c": ["It shows Tyler's fear from the inside, using his own thoughts and feelings.", "It gives the names of the other swimmers waiting in line at the pool.", "It tells what happened the next day when Tyler came back to the pool.", "It explains how deep the pool is under the high dive."], "a": 0, "w": "Version 1 only tells actions. Version 2 lets readers feel the fear through words like legs turned to jelly."}, {"k": "c_pov", "p": "How does the speaker's point of view affect how the poem describes the city?", "x": "From my window, ten floors high,\nthe cars are beetles crawling by,\nthe people dots of red and blue,\nthe park a patch of green to view.", "c": ["Because the speaker is high above, everything below looks tiny.", "Because the speaker is on the street, everything looks huge.", "The speaker is inside a car.", "The speaker cannot see the city."], "a": 0, "w": "The speaker looks down from ten floors up, so cars look like beetles and people look like dots."}, {"k": "c_pov", "p": "How do the two characters' perspectives on the rainy day differ?", "x": "Rain drummed on the roof all Saturday. \"Now we can't go to the park,\" Ben grumbled, staring out the window. His sister Tia spread out paper and markers on the floor. \"Perfect day for drawing a comic book,\" she said.", "c": ["Ben sees the rain as ruining his plans, while Tia sees it as a chance to do something fun.", "Both characters are upset that the rain ruined their Saturday plans.", "Both characters want to go to the park as soon as the rain stops.", "Tia is upset about the rain, while Ben is happy to stay inside and draw."], "a": 0, "w": "Ben grumbles about the park. Tia gets excited about drawing. They see the same rainy day in different ways."}, {"k": "c_storystruct", "p": "How does Chapter 2 build on Chapter 1?", "x": "Chapter 1: Iris finds a note in a library book that says, \"Look under the third step.\"\nChapter 2: Iris searches the old stairs behind the library and finds a small locked box.\nChapter 3: Iris and her friend figure out the code and open the box.", "c": ["It shows Iris following the clue from Chapter 1.", "It starts a brand new story.", "It explains how the box was opened.", "It tells what happened before Chapter 1."], "a": 0, "w": "In Chapter 1, Iris gets a clue. In Chapter 2, she acts on that clue. Each chapter builds on the one before."}, {"k": "c_storystruct", "p": "What is the purpose of the first scene in this play?", "x": "Scene 1: In a classroom, students learn that the school talent show is in one week. Omar says he wants to perform but has no talent.\nScene 2: Omar tries juggling, singing and magic tricks, but nothing works.\nScene 3: At the show, Omar tells funny stories about his failed tries, and the audience laughs and cheers.", "c": ["It introduces the characters, the setting and Omar's problem.", "It shows how Omar finally solves his problem.", "It tells how the play ends at the talent show.", "It describes the audience cheering at the show."], "a": 0, "w": "The first scene sets up the story. It introduces Omar and his problem: wanting to perform but feeling he has no talent."}, {"k": "c_storystruct", "p": "Which section of the story is the climax?", "x": "Section 1: Jun's family adopts a shy rescue dog named Milo.\nSection 2: For weeks, Milo hides under the bed and won't come out.\nSection 3: During a thunderstorm, Jun's little sister is frightened, and Milo crawls out and curls up beside her.\nSection 4: From then on, Milo follows the family everywhere.", "c": ["Section 3", "Section 1", "Section 2", "Section 4"], "a": 0, "w": "The climax is the turning point. In Section 3, Milo finally comes out from hiding, and everything changes."}, {"k": "c_storystruct", "p": "How does the last chapter fit into the overall structure of the story?", "x": "Chapter 1: A drought dries up the village well.\nChapter 2: Ana travels to the mountains to find a new source of water.\nChapter 3: Ana finds a spring and leads villagers to dig a channel.\nChapter 4: Water flows into the village, and the people hold a celebration.", "c": ["It shows the resolution, where the problem is solved.", "It introduces the main problem.", "It describes the drought in detail.", "It shows the rising action of Ana's trip."], "a": 0, "w": "Chapter 1 sets up the problem. Chapters 2 and 3 build toward solving it. Chapter 4 resolves it with water and a celebration."}, {"k": "c_storystruct", "p": "Why does the author include a flashback in Chapter 3?", "x": "Chapter 1: Grandma refuses to sell her old piano, even though no one plays it.\nChapter 2: Her granddaughter, Kim, asks why.\nChapter 3: Grandma remembers being a girl, practicing on that piano every night with her own mother.\nChapter 4: Kim asks Grandma to teach her to play.", "c": ["to explain why the piano is so important to Grandma", "to show what happens years in the future", "to introduce a new character who changes the ending", "to describe how pianos are built"], "a": 0, "w": "The flashback shows Grandma's memories with her mother. It explains why she won't sell the piano."}, {"k": "c_storystruct", "p": "Which event would fit BEST in the rising action of this story?", "x": "Beginning: Kai enters a kite flying contest.\nEnd: Kai's handmade kite flies highest, and he wins first place.", "c": ["Kai's kite rips on a branch, and he must fix it before his turn.", "Kai wins first place.", "Kai goes home and eats dinner after the contest.", "Kai's kite is hung on the wall a year later."], "a": 0, "w": "Rising action adds problems that build tension before the climax. A ripped kite right before his turn builds suspense."}, {"k": "c_storystruct", "p": "How do the stanzas in this story poem work together?", "x": "Stanza 1: A boy finds a stray kitten in the rain.\nStanza 2: He feeds it, dries it and builds it a bed.\nStanza 3: Years later, the old cat waits by the door each day for the boy to come home from school.", "c": ["They tell events in order, from finding the kitten to years of friendship.", "Each stanza tells a different story about a different animal.", "They describe only the rain and the weather that day.", "They tell the events backward, from the end to the start."], "a": 0, "w": "Each stanza moves the story forward in time. Together they show how a friendship grew from one rainy day."}, {"k": "c_storystruct", "p": "How does Scene 2 change the direction of the play?", "x": "Scene 1: The class plans a surprise party for their teacher, Mr. Ruiz.\nScene 2: Mr. Ruiz overhears the plan and announces he will be away on that day.\nScene 3: The students move the party to the next morning and still surprise him.", "c": ["It creates a new problem the students must solve.", "It ends the play with the surprise party.", "It introduces the idea of having a party.", "It shows the party happening in the classroom."], "a": 0, "w": "Scene 2 throws a problem into the plan. That twist leads to Scene 3, where the students change the party date."}, {"k": "c_storystruct", "p": "Which sentence best describes how the chapters fit together?", "x": "Chapter 1: Max finds an injured hawk.\nChapter 2: A wildlife doctor treats the hawk's wing.\nChapter 3: Max visits the hawk every week as it heals.\nChapter 4: The hawk is released, and it circles over Max before flying away.", "c": ["They follow the hawk from injury to healing to freedom.", "They each describe a different animal.", "They compare two hawks.", "They jump back and forth in time."], "a": 0, "w": "The chapters move in order: the hawk is hurt, treated, healing, then set free. Together they form the whole story."}, {"k": "c_poetry", "p": "How does the second stanza connect to the first?", "x": "The garden sleeps beneath the snow,\nno buds, no blooms, no green to show.\n\nBut spring will come with sun and rain,\nand wake the garden up again.", "c": ["The second stanza shows change, as the sleeping garden will wake in spring.", "The second stanza repeats the words of the first stanza exactly.", "The second stanza is about a different garden in another town.", "The second stanza describes even more snow falling on the garden."], "a": 0, "w": "Stanza 1 describes winter. The word but signals a turn, and stanza 2 shows the garden waking in spring."}, {"k": "c_poetry", "p": "Who is the speaker of this poem?", "x": "I stretch my branches toward the sky,\nI wave at birds as they fly by.\nMy leaves turn gold when fall is near,\nI stand in this same spot all year.", "c": ["a tree", "a bird", "a gardener", "the sky"], "a": 0, "w": "The speaker has branches and leaves that turn gold, and stands in one spot. The speaker is a tree."}, {"k": "c_poetry", "p": "What is the rhyme scheme of this stanza?", "x": "The moon peeks out from behind a cloud,\nThe owls are calling, soft then loud,\nThe night is still, the world asleep,\nThe stars keep watch, their secrets deep.", "c": ["AABB", "ABAB", "ABCB", "ABBA"], "a": 0, "w": "Cloud and loud rhyme (A, A). Asleep and deep rhyme (B, B). The pattern is AABB."}, {"k": "c_poetry", "p": "Why does the poet repeat the line \"Keep climbing\"?", "x": "Keep climbing, though the path is steep,\nkeep climbing, though the rocks are deep,\nkeep climbing, though your legs feel weak,\nkeep climbing till you reach the peak.", "c": ["to stress the message of never giving up", "to show the climber is lost", "to make the poem about a playground", "to show the climber is going down"], "a": 0, "w": "Repeating keep climbing again and again stresses the idea of pushing on through hard times."}, {"k": "c_poetry", "p": "What does the metaphor in these lines mean?", "x": "The highway is a river of lights,\nflowing through the dark city night.", "c": ["The lines of car lights look like a moving river.", "The highway is flooded with water.", "The city has no cars at night.", "The lights are turned off."], "a": 0, "w": "A metaphor compares two things. The steady stream of car lights is compared to a flowing river."}, {"k": "c_poetry", "p": "How do the rhyme and the simile work together in this stanza?", "x": "The kitten crept like a tiger, sly and small,\nthen pounced upon the rolling ball.", "c": ["The simile shows the kitten is a sneaky hunter, and the rhyme makes the lines lively.", "The simile shows the kitten is sleepy, and the rhyme makes the lines sad.", "There is no simile in the stanza.", "The rhyme compares the kitten to a tiger."], "a": 0, "w": "Like a tiger shows the kitten sneaking up like a hunter. The rhyme of small and ball adds a playful bounce."}, {"k": "c_poetry", "p": "How many stanzas are in this poem, and how many lines are in each?", "x": "Leaves fall down,\nred and brown.\n\nWind blows cold,\nyellow, gold.\n\nTrees stand bare,\ncrisp, cool air.", "c": ["3 stanzas with 2 lines each", "2 stanzas with 3 lines each", "6 stanzas with 1 line each", "1 stanza with 6 lines"], "a": 0, "w": "Blank spaces split the poem into 3 groups. Each group, or stanza, has 2 lines."}, {"k": "c_poetry", "p": "What is the effect of the personification in these lines?", "x": "The old house groans when the cold air blows,\nits windows wink, its doorway knows\nevery footstep coming home.", "c": ["It makes the house seem alive and familiar, like a friend.", "It makes the house seem brand new.", "It shows that the house is moving away.", "It describes how to build a house."], "a": 0, "w": "Groans, wink and knows are human actions. Giving them to the house makes it feel alive and welcoming."}, {"k": "c_poetry", "p": "Which sentence describes the rhythm pattern of this stanza?", "x": "The rain falls down on the sleepy town,\nIt taps upon the door,\nIt drips along the windowsill,\nIt puddles on the shore.", "c": ["Lines 1 and 3 have four beats, and lines 2 and 4 have three beats.", "Every line has four beats.", "Every line has three beats.", "Lines 1 and 2 have four beats, and lines 3 and 4 have two beats."], "a": 0, "w": "Tap it out: the longer lines 1 and 3 have four strong beats, and the shorter lines 2 and 4 have three."}, {"k": "c_poetry", "p": "How do the stanzas work together to build the meaning of the poem?", "x": "Stanza 1: The speaker describes a quiet, empty beach in the early morning.\nStanza 2: By noon, the beach is crowded with families, umbrellas and shouts of laughter.\nStanza 3: At sunset, the beach is quiet again, with only footprints left in the sand.", "c": ["They show how the beach changes over one day, from quiet to busy and back to quiet.", "Each stanza describes a different beach in a different part of the world.", "They describe a storm that gets worse and worse as the day goes on.", "They give the steps for building a sandcastle on the beach."], "a": 0, "w": "The stanzas move from morning to noon to sunset. Together they show the beach's whole day, ending where it began."}, {"k": "c_visual", "p": "How does the illustration add to the meaning of the story?", "x": "Story text: Lena said she wasn't scared of the dark at all.\n\nIllustration: Lena is in bed, clutching a flashlight, with her blanket pulled up to her nose and three night lights glowing around the room.", "c": ["It shows that Lena is actually scared, even though she says she isn't.", "It shows that Lena is sleeping peacefully in her bed all night.", "It shows that Lena's room has no lights at all, so it is dark.", "It shows what Lena ate for dinner before she went to bed."], "a": 0, "w": "The words say Lena isn't scared, but the picture shows a flashlight and night lights. The illustration reveals her true feelings."}, {"k": "c_visual", "p": "How does the color of the illustrations change the mood of the story?", "x": "In the first half of the story, the illustrations use gray and dark blue as Theo feels lonely at his new school. After he makes a friend, the illustrations switch to bright yellows and oranges.", "c": ["The change from dark to bright colors shows Theo going from lonely to happy.", "The colors only show the time of day, from morning to night.", "The colors stay the same from the beginning to the end of the story.", "The change in colors shows that Theo is getting sick at school."], "a": 0, "w": "Gray and blue create a lonely mood. Bright yellow and orange create a happy mood after Theo finds a friend."}, {"k": "c_visual", "p": "How does the sound in this video version of the poem add to its meaning?", "x": "Poem: The storm rolls in, the thunder booms,\nthe rain beats down on rooftops.\n\nVideo: As the poem is spoken, the sound of thunder rumbles and heavy rain drums in the background.", "c": ["The sounds help listeners feel like they are in the storm.", "The sounds make the poem funny.", "The sounds hide the words of the poem.", "The sounds show that the storm is over."], "a": 0, "w": "Hearing thunder and rain while the poem is spoken helps the listener experience the storm the poem describes."}, {"k": "c_visual", "p": "What does the illustration show that the words do NOT?", "x": "Story text: Marcus finished his science project just in time.\n\nIllustration: Marcus sits at a messy table covered in glue, scraps of paper and empty juice boxes. The clock on the wall shows 11:45 at night.", "c": ["Marcus worked very late and made a big mess.", "Marcus finished his project early.", "Marcus had help from his parents.", "Marcus did not finish his project."], "a": 0, "w": "The text only says he finished in time. The clock and the messy table show he stayed up very late."}, {"k": "c_visual", "p": "How does the illustration help create the tone of the poem?", "x": "Poem: Tiptoe, tiptoe, the snow drifts down,\nsoft as feathers on the town.\n\nIllustration: A small village at night, with gentle snowflakes falling, warm lights glowing in windows, and a cat curled up on a doorstep.", "c": ["The calm, glowing scene adds to the peaceful, cozy tone.", "The scene makes the poem feel scary.", "The scene makes the poem feel loud and busy.", "The scene shows a sunny summer day."], "a": 0, "w": "Gentle snow, warm lights and a sleeping cat match the soft words of the poem. Both create a peaceful tone."}, {"k": "c_visual", "p": "Why might the illustrator show the giant from a low angle, looking up?", "x": "Story text: The giant stepped out of the forest.\n\nIllustration: The picture is drawn from the ground, looking up at the giant, whose head nearly touches the clouds.", "c": ["to make the giant seem huge and powerful", "to make the giant seem tiny", "to show the giant is lying down", "to show what the giant ate"], "a": 0, "w": "Looking up from the ground makes the giant tower over the reader. That angle makes him seem enormous."}, {"k": "c_visual", "p": "How does the music in the audio version change the mood of this scene?", "x": "Story text: Nia walked slowly down the long, dark hallway toward the creaking door.\n\nAudio: Soft, slow music plays, getting a little louder with each step.", "c": ["It builds suspense as Nia gets closer to the door.", "It makes the scene feel silly.", "It makes the scene feel like a party.", "It tells the reader what is behind the door."], "a": 0, "w": "Music that slowly grows louder makes the reader feel tension building as Nia walks toward the door."}, {"k": "c_visual", "p": "What do the two illustrations together show about the main character?", "x": "Illustration 1 (beginning of story): Gabe stands alone at the edge of the playground, hands in his pockets, looking at the ground.\n\nIllustration 2 (end of story): Gabe is in the middle of a group of kids, laughing as they play tag.", "c": ["Gabe changes from feeling left out to feeling included.", "Gabe stays alone on the playground for the whole story.", "Gabe stops liking the playground and goes back inside.", "Gabe goes from feeling happy to feeling sad and left out."], "a": 0, "w": "The first picture shows Gabe alone. The last shows him laughing with friends. Together they show how he changes."}, {"k": "v_context", "p": "What does parched mean in this sentence?", "x": "After running three miles in the hot sun, Leo was parched, so he gulped down two bottles of water.", "c": ["very thirsty", "very sleepy", "very proud", "very cold"], "a": 0, "w": "Leo ran in the hot sun and then gulped two bottles of water. That clue shows parched means very thirsty."}, {"k": "v_context", "p": "Which meaning of gregarious fits the clues?", "x": "Unlike her gregarious brother, who chats with everyone he meets, Mia is quiet around new people.", "c": ["friendly and talkative", "quiet and shy", "tall and strong", "tired and grumpy"], "a": 0, "w": "The word unlike shows a contrast. Mia is quiet, and her brother chats with everyone, so gregarious means friendly and talkative."}, {"k": "v_context", "p": "What are legumes?", "x": "Legumes, such as beans, peas, and lentils, are full of protein and fiber.", "c": ["plants such as beans, peas, and lentils", "sweet desserts made with fruit", "different kinds of meat", "breakfast cereals made from oats"], "a": 0, "w": "The words such as give examples. Beans, peas, and lentils are all legumes."}, {"k": "v_context", "p": "Tap the word that tells what plumage means.", "c": ["The", "parrot's", "plumage,", "or", "feathers,", "was", "bright", "blue."], "a": 4, "t": "tap", "w": "The word or gives a definition clue. Plumage means a bird's feathers."}, {"k": "v_context", "p": "What does flimsy mean in this sentence?", "x": "The old wooden bridge was flimsy, but the new one is strong enough to hold heavy trucks.", "c": ["weak and easy to break", "heavy and hard to lift", "long and narrow", "new and shiny"], "a": 0, "w": "The word but shows the opposite. The new bridge is strong, so the old flimsy bridge was weak."}, {"k": "v_context", "p": "Use the clues in the passage. What does famished mean?", "x": "Rosa was famished. She hadn't eaten since breakfast, and her stomach growled all through soccer practice.", "c": ["very hungry", "very angry", "very bored", "very excited"], "a": 0, "w": "Rosa had not eaten since breakfast and her stomach was growling. Those clues show famished means very hungry."}, {"k": "v_context", "p": "Which clue best helps you figure out what elated means?", "x": "When Coach Diaz heard that our team made the finals, she was elated. She jumped up, cheered, and hugged every player.", "c": ["She jumped up, cheered, and hugged every player.", "Coach Diaz made an announcement.", "The team played in the finals.", "There were many players on the team."], "a": 0, "w": "Jumping, cheering, and hugging are things people do when they are very happy. So elated means very happy."}, {"k": "v_context", "p": "What does abandon mean in this passage?", "x": "The scientists had to abandon their camp when the storm arrived. They left their tents behind and hurried to the trucks.", "c": ["to leave behind", "to clean up", "to build again", "to look for"], "a": 0, "w": "The next sentence says the scientists left everything behind and hurried away. That explains abandon."}, {"k": "v_context", "p": "What does the phrase make a beeline mean?", "x": "When the rain started, Dad told us to make a beeline for the car, so we ran straight to it.", "c": ["go straight toward something", "walk in a zigzag", "buzz loudly like a bee", "wait in a long line"], "a": 0, "w": "The sentence says the kids ran straight to the car. That clue shows make a beeline means go straight toward something."}, {"k": "v_context", "p": "Which word means the same as treacherous in this passage?", "x": "The mountain trail was treacherous. Loose rocks and slippery mud made every step dangerous for the hikers.", "c": ["dangerous", "peaceful", "crowded", "beautiful"], "a": 0, "w": "Loose rocks and slippery mud made every step dangerous. That clue tells you treacherous means dangerous."}, {"k": "v_domain", "p": "What is photosynthesis?", "x": "Plants make their own food through photosynthesis. They use sunlight, water, and carbon dioxide to make sugar.", "c": ["the way plants make food using sunlight", "the way animals hunt for food", "the way rain falls from clouds", "the way seeds travel in the wind"], "a": 0, "w": "The second sentence explains it. Plants use sunlight, water, and carbon dioxide to make their own food."}, {"k": "v_domain", "p": "In this passage, what does supply mean?", "x": "In summer, farms grow many strawberries. When the supply of strawberries is high, prices at the store often drop.", "c": ["the amount of a product that is available", "the price a store charges", "a list of things to buy", "the money a farmer saves"], "a": 0, "w": "When there are many strawberries, the supply is high. Supply is how much of something is available."}, {"k": "v_domain", "p": "What does migrated mean in this sentence?", "x": "In 1849, thousands of people migrated to California, moving there in search of gold.", "c": ["moved from one place to another", "dug for buried treasure", "built new houses", "stayed in one place"], "a": 0, "w": "The sentence says the people moved to California. To migrate means to move from one place to another."}, {"k": "v_domain", "p": "Use the glossary entry. What happened to the land?", "x": "Over many thousands of years, erosion carved a deep canyon into the land.\n\nGlossary: erosion (noun) the wearing away of rock or soil by wind, water, or ice", "c": ["Rock and soil were slowly worn away.", "New rocks grew out of the ground.", "Snow piled up on the mountains.", "Farmers planted crops in the valley."], "a": 0, "w": "The glossary says erosion is the wearing away of rock or soil. Over time, that made a canyon."}, {"k": "v_domain", "p": "Use the caption. What is a rain gauge?", "x": "Caption under a photo: A volunteer measures the week's rainfall with a rain gauge.", "c": ["a tool that measures how much rain falls", "a coat that keeps people dry", "a map that shows where storms are", "a pipe that carries rain off a roof"], "a": 0, "w": "The caption says the volunteer measures rainfall with a rain gauge. So it is a tool for measuring rain."}, {"k": "v_domain", "p": "Who are the consumers in this passage?", "x": "Toy companies study what consumers want. If buyers stop choosing a toy, the company stops making it.", "c": ["people who buy things", "people who make toys", "people who sell stores", "people who fix machines"], "a": 0, "w": "The passage says buyers choose the toys. Consumers are the people who buy goods."}, {"k": "v_domain", "p": "What is condensation?", "x": "On a hot day, drops of water form on the outside of a cold glass. This condensation happens when water vapor in the air cools and turns into liquid.", "c": ["water vapor cooling and turning into liquid", "ice melting into water", "water boiling in a pot", "rain soaking into the ground"], "a": 0, "w": "The passage explains that water vapor in the air cools and turns into liquid drops. That is condensation."}, {"k": "v_domain", "p": "What does analyze mean in this sentence?", "x": "Scientists analyze their data by looking closely at each number to find patterns.", "c": ["to study something closely", "to forget something quickly", "to throw something away", "to write something neatly"], "a": 0, "w": "The scientists look closely at each number to find patterns. That is what it means to analyze."}, {"k": "v_domain", "p": "Which meaning of artifacts fits this passage?", "x": "Archaeologists dug up artifacts such as clay pots, stone tools, and beads left by people who lived long ago.", "c": ["objects made and used by people long ago", "fossils of plants and animals", "maps of ancient cities", "rocks formed by volcanoes"], "a": 0, "w": "Clay pots, tools, and beads are things people made. Artifacts are objects made by people long ago."}, {"k": "v_domain", "p": "Read the heading and the paragraph. What do decomposers do?", "x": "Heading: Nature's Recyclers\n\nDecomposers, such as mushrooms and bacteria, break down dead plants and animals. This returns nutrients to the soil.", "c": ["break down dead plants and animals", "make food from sunlight", "hunt other animals for food", "carry pollen from flower to flower"], "a": 0, "w": "The paragraph explains that decomposers break down dead plants and animals and return nutrients to the soil."}, {"k": "v_multi", "p": "What does pitcher mean in this sentence?", "x": "Grandma poured cold lemonade from a glass pitcher.", "c": ["a container for pouring drinks", "a baseball player who throws the ball", "a painting of a farm", "a small plant in a pot"], "a": 0, "w": "Grandma poured lemonade from it, so here a pitcher is a container for drinks."}, {"k": "v_multi", "p": "Which meaning of bark is used in this sentence?", "x": "The scientist peeled a small piece of bark from the oak tree to study it.", "c": ["the outer covering of a tree", "the sound a dog makes", "a small sailing ship", "a loud, sharp shout"], "a": 0, "w": "The scientist studied the oak tree, so bark means the tough outer covering of the tree."}, {"k": "v_multi", "p": "In which sentence does current mean the flow of water?", "c": ["The river's current pulled the leaf downstream.", "We discussed current events in class.", "Her current teacher is Mr. Park.", "The current price of apples went up."], "a": 0, "w": "In the first sentence, the current pulls the leaf down the river. That is moving water."}, {"k": "v_multi", "p": "What does ruler mean in this sentence?", "x": "The ancient ruler ordered workers to build a great stone wall around the city.", "c": ["a leader of a country", "a tool for measuring length", "a person who makes rules for a game", "a line drawn on paper"], "a": 0, "w": "The ruler built a wall around a city long ago, so here ruler means a leader of a country."}, {"k": "v_multi", "p": "Which meaning of trunk is used in this sentence?", "x": "Before the camping trip, we packed our sleeping bags in the trunk of the car.", "c": ["a storage space in the back of a car", "the long nose of an elephant", "the main stem of a tree", "the middle part of a person's body"], "a": 0, "w": "The sleeping bags were packed in the car, so trunk means the storage space in the back."}, {"k": "v_roots", "p": "The Latin root agri means \"field.\" What does agriculture mean?", "x": "In the valley, agriculture is the main way people earn money. Most families grow corn and beans.", "c": ["farming the land", "studying old rocks", "building new roads", "making clothing"], "a": 0, "w": "Agri means field. Agriculture is the work of using fields to grow crops and raise animals."}, {"k": "v_roots", "p": "The Latin root dom comes from domus, which means \"house.\" What does domesticate mean?", "x": "Long ago, people began to domesticate wild goats so the goats would live near their homes.", "c": ["to tame animals so they live with people", "to build a house out of stone", "to hunt wild animals in the forest", "to move animals far away from people"], "a": 0, "w": "Domus means house. To domesticate an animal is to tame it so it can live near people's homes."}, {"k": "v_roots", "p": "Cultivate comes from a Latin word meaning \"to till the soil.\" What does Grandpa do?", "x": "Every spring, Grandpa cultivates tomatoes and peppers in his backyard garden.", "c": ["He grows and cares for plants.", "He sells vegetables at a store.", "He cooks tomatoes for dinner.", "He paints pictures of gardens."], "a": 0, "w": "Cultivate comes from a word about working the soil. Grandpa grows and takes care of his tomatoes."}, {"k": "v_roots", "p": "The words inspect, spectator, and spectacles share the Latin root spect. What does spect mean?", "c": ["look", "carry", "break", "write"], "a": 0, "w": "To inspect is to look closely, a spectator looks on, and spectacles help you look. Spect means look."}, {"k": "v_roots", "p": "The Greek root therm means \"heat.\" What are thermal jackets made to do?", "x": "On the snowy hike, our thermal jackets kept us comfortable all day.", "c": ["hold in warmth", "keep out water", "glow in the dark", "stay very light"], "a": 0, "w": "Therm means heat. Thermal jackets are made to hold in body heat and keep you warm."}, {"k": "v_roots", "p": "The Greek root chron means \"time.\" What does chronological order mean?", "x": "Our teacher asked us to put the events of the inventor's life in chronological order.", "c": ["the order in which events happened", "the order from shortest to longest", "the order of the alphabet", "the order from most to least important"], "a": 0, "w": "Chron means time. Chronological order puts events in the order they happened."}, {"k": "v_roots", "p": "The Latin root aqua means \"water.\" What are aquatic plants?", "x": "Aquatic plants, such as water lilies, grow in ponds and slow streams.", "c": ["plants that grow in water", "plants that grow in deserts", "plants that grow on rocks", "plants that grow on mountains"], "a": 0, "w": "Aqua means water. Water lilies are aquatic plants because they grow in ponds."}, {"k": "v_roots", "p": "Which part of the word portable comes from a Latin root that means \"carry\"?", "x": "The family brought a portable radio to the picnic.", "c": ["port", "able", "ble", "orta"], "a": 0, "w": "The root port means carry, and the suffix able means can be. Portable means able to be carried."}, {"k": "v_roots", "p": "The Latin root rupt means \"break,\" and inter means \"between.\" What does interrupt mean?", "x": "Please do not interrupt while our guest speaker is talking.", "c": ["to break in while someone is talking", "to fix something that is broken", "to speak very slowly", "to listen without talking"], "a": 0, "w": "Inter means between and rupt means break. To interrupt is to break in between someone's words."}, {"k": "v_roots", "p": "Which word comes from a Greek root that means \"earth\"?", "c": ["geology", "telephone", "biography", "photograph"], "a": 0, "w": "Geo means earth, and geology is the study of the earth. The other words use tele, bio, and photo."}, {"k": "v_figurative", "p": "Which sentence uses figurative language?", "c": ["Ava's heart sank when the game was canceled.", "Ava's team practiced every day after school.", "Ava sat on the bench and tied her shoes.", "Ava's game was moved to Tuesday."], "a": 0, "w": "Ava's heart did not really sink. The phrase is figurative and means she felt disappointed."}, {"k": "v_figurative", "p": "Which sentence should be read literally?", "c": ["The puppy chewed a hole in Dad's slipper.", "My little brother is a walking alarm clock.", "The spelling test was a breeze.", "Time flew during recess."], "a": 0, "w": "A puppy can really chew a hole in a slipper. The other sentences do not mean exactly what the words say."}, {"k": "v_figurative", "p": "What does the poet mean by \"The city never sleeps\"?", "x": "The city never sleeps;\nits windows glow all night,\nand buses hum along the streets\nuntil the morning light.", "c": ["The city stays busy at all hours.", "The city has no beds.", "The city closes early each night.", "The city feels tired and slow."], "a": 0, "w": "A city cannot sleep. The glowing windows and humming buses show that it stays busy all night."}, {"k": "v_figurative", "p": "What does Mr. Lee mean?", "x": "Mr. Lee smiled and told the class, \"Don't worry. This math test will be a piece of cake.\"", "c": ["The test will be easy.", "The class will eat cake.", "The test will be very long.", "The test is about baking."], "a": 0, "w": "A piece of cake is figurative language for something that is easy to do."}, {"k": "v_figurative", "p": "How does the phrase \"a blanket of fog\" add to the mood of the poem?", "x": "A blanket of fog lay over the bay,\nthe boats rocked slowly, soft and gray,\nno gulls called out, no waves would roar,\njust gentle ripples near the shore.", "c": ["It makes the scene feel soft and quiet.", "It makes the scene feel loud and exciting.", "It shows that the sailors are cold.", "It tells the reader that it is bedtime."], "a": 0, "w": "A blanket is soft and covers things. Calling the fog a blanket makes the bay feel calm, quiet, and hidden."}, {"k": "v_figurative", "p": "What does Dad mean when he says, \"I'm all ears\"?", "x": "When Tia said she had big news, Dad put down his book and said, \"I'm all ears. Tell me everything!\"", "c": ["He is ready to listen closely.", "His ears are very large.", "He cannot hear very well.", "He wants everyone to be quiet."], "a": 0, "w": "Dad does not really turn into ears. I'm all ears means he is ready to listen carefully."}, {"k": "v_figurative", "p": "What message does the poet share?", "x": "Small seeds sleep in the cold, dark ground\nand wait all winter without a sound.\nThen spring arrives with gentle rain,\nand green shoots reach for the sun again.", "c": ["Good things can grow after a long wait.", "Seeds should be planted in winter.", "Rain is bad for gardens.", "Winter is the best season of all."], "a": 0, "w": "The seeds sleep and wait all winter before they grow. The poet shows that waiting can lead to growth."}, {"k": "v_figurative", "p": "What does \"time crawled\" mean in this sentence?", "x": "Time crawled during the long, rainy bus ride to Grandma's house.", "c": ["Time seemed to pass very slowly.", "Time seemed to pass very quickly.", "The bus moved along on the ground.", "The clock on the bus was broken."], "a": 0, "w": "Time cannot really crawl. The phrase means the long bus ride felt very slow."}, {"k": "v_figurative", "p": "Which line from the poem should be read literally?", "x": "The sun spilled gold across the lake,\na fish jumped near the dock,\nthe hills wore coats of purple shade,\nthe breeze sang lullabies.", "c": ["a fish jumped near the dock", "the sun spilled gold across the lake", "the hills wore coats of purple shade", "the breeze sang lullabies"], "a": 0, "w": "A fish can really jump near a dock. The sun cannot spill, hills cannot wear coats, and a breeze cannot sing."}, {"k": "v_figurative", "p": "What does \"a golden river of sunlight\" help the reader picture?", "x": "Through the open window\na golden river of sunlight\nflowed across my bed\nand woke me with its warmth.", "c": ["bright sunlight stretching across the bed", "real water flowing into the room", "a gold blanket lying on the bed", "a river outside the window"], "a": 0, "w": "There is no real river. The poet compares a stream of bright sunlight to a golden river flowing across the bed."}, {"k": "v_simile", "p": "Which sentence contains a simile?", "c": ["The kitten's fur was as soft as a cloud.", "The kitten's fur was a soft cloud.", "The kitten had soft gray fur.", "The kitten slept on a soft pillow."], "a": 0, "w": "A simile compares two things using like or as. The fur is compared to a cloud using as."}, {"k": "v_simile", "p": "Which sentence contains a metaphor?", "c": ["Our classroom was a beehive before the play.", "Our classroom buzzed like a beehive.", "Our classroom has a poster about bees.", "Our class learned how bees make honey."], "a": 0, "w": "A metaphor says one thing is another without like or as. The classroom is called a beehive to show it was busy."}, {"k": "v_simile", "p": "What two things does the metaphor in the poem compare?", "x": "The moon is a silver coin\ntossed high above the town,\nshining on the sleeping roofs\nuntil the dawn comes down.", "c": ["the moon and a silver coin", "the town and the roofs", "the coin and the dawn", "the roofs and the moon"], "a": 0, "w": "The poem says the moon is a silver coin. Both are round, shiny, and silver."}, {"k": "v_simile", "p": "What does the simile show about the students?", "x": "When the last bell rang, the students poured out of the school like water from a broken dam.", "c": ["They left quickly, all at once.", "They left slowly, one at a time.", "They got wet on the way out.", "They were sad that school ended."], "a": 0, "w": "Water from a broken dam rushes out fast. The simile shows the students rushed out together."}, {"k": "v_simile", "p": "Which choice best completes the simile to show the library was very quiet?", "x": "The library was as quiet as ______.", "c": ["a sleeping mouse", "a marching band", "a busy highway", "a thunderstorm"], "a": 0, "w": "A sleeping mouse makes almost no sound. The other choices are all loud."}, {"k": "v_simile", "p": "Tap the word that signals a simile.", "c": ["The", "lake", "shone", "like", "a", "mirror", "in", "the", "sun."], "a": 3, "t": "tap", "w": "Like is a signal word for a simile. The lake is compared to a mirror."}, {"k": "v_simile", "p": "What does Coach mean by this metaphor?", "x": "Coach said, \"Jayden, you are a rock on this team. We can always count on you.\"", "c": ["Jayden is steady and dependable.", "Jayden is hard and cold.", "Jayden is very heavy.", "Jayden never moves on the field."], "a": 0, "w": "A rock is solid and steady. Coach says the team can always count on Jayden."}, {"k": "v_simile", "p": "What does the metaphor tell you about Nina's words?", "x": "Nina's words were sharp knives that cut through the happy mood at dinner.", "c": ["They were hurtful.", "They were shiny.", "They were funny.", "They were quiet."], "a": 0, "w": "Knives are sharp and can cut. Calling her words sharp knives shows that they hurt people's feelings."}, {"k": "v_simile", "p": "Is this sentence a simile or a metaphor?", "x": "The snowy field was a white blanket over the farm.", "c": ["a metaphor, because it says the field was a blanket", "a simile, because it uses the word like", "a simile, because it uses the word as", "a metaphor, because it uses the word like"], "a": 0, "w": "The sentence says the field was a blanket without using like or as. That makes it a metaphor."}, {"k": "v_simile", "p": "Why does the author compare the tree to a skeleton?", "x": "Without its leaves, the tall oak stood like a skeleton against the gray winter sky.", "c": ["Its bare branches look thin and bony.", "The tree is made of bones.", "The tree is about to fall down.", "The tree is growing new leaves."], "a": 0, "w": "In winter the oak has no leaves. Its bare branches look thin and bony, like a skeleton."}, {"k": "v_hyperbole", "p": "Which sentence is an example of hyperbole?", "c": ["This backpack weighs a million pounds!", "This backpack weighs about ten pounds.", "This backpack is heavier than mine.", "This backpack is as blue as the sky."], "a": 0, "w": "No backpack weighs a million pounds. That extreme exaggeration is hyperbole."}, {"k": "v_hyperbole", "p": "What does Ella really mean?", "x": "Ella sighed and said, \"I've been waiting in this lunch line for a hundred years!\"", "c": ["She has waited a long time.", "She is one hundred years old.", "There are one hundred people in line.", "She waited for exactly one hundred years."], "a": 0, "w": "Ella is exaggerating. She means the wait felt very long."}, {"k": "v_hyperbole", "p": "Why does the author say the pizza covered the whole town?", "x": "The pizza was so big it covered the whole town. Every kid on our team got three slices, and there was still some left.", "c": ["to show that the pizza was really huge", "to tell the exact size of the pizza", "to explain where the town is", "to show that the pizza was cold"], "a": 0, "w": "A pizza cannot cover a town. The author exaggerates to show how big the pizza was."}, {"k": "v_hyperbole", "p": "Which sentence is NOT hyperbole?", "c": ["Our cat naps on the couch most afternoons.", "Our cat sleeps all day, every day, forever.", "Our cat has a billion toys.", "Our cat is the laziest animal in the universe."], "a": 0, "w": "A cat napping on the couch is something that really happens. The other sentences are extreme exaggerations."}, {"k": "v_hyperbole", "p": "What does the hyperbole tell you about Marco's sneakers?", "x": "Marco's sneakers smelled so bad that the flowers in the yard wilted when he walked by.", "c": ["They smelled very bad.", "They were covered in flowers.", "They made plants grow.", "They were brand new."], "a": 0, "w": "Flowers would not really wilt from a smell. The exaggeration shows the sneakers smelled terrible."}, {"k": "v_hyperbole", "p": "Which sentence uses hyperbole to show that someone is tired?", "c": ["I'm so tired I could sleep for a year.", "I'm tired, so I will go to bed early.", "I yawned twice during the movie.", "My eyelids felt like heavy doors."], "a": 0, "w": "Nobody can sleep for a year. That exaggeration shows how tired the speaker feels."}, {"k": "v_hyperbole", "p": "What does \"a mile long\" tell you about the homework list?", "x": "The homework list was a mile long, and Tia groaned when she saw it.", "c": ["There was a lot of homework.", "The paper was very long and thin.", "Tia had to walk a mile to school.", "The homework was about measuring."], "a": 0, "w": "The list was not really a mile long. The hyperbole shows that Tia had a lot of homework."}, {"k": "v_hyperbole", "p": "How does the hyperbole help the reader?", "x": "Grandpa's snoring was so loud that people heard it in the next state.", "c": ["It shows in a funny way how loud the snoring was.", "It tells exactly how far the sound traveled.", "It explains why Grandpa snores at night.", "It shows that the neighbors were angry."], "a": 0, "w": "Snoring could never be heard in another state. The silly exaggeration helps readers imagine very loud snoring."}, {"k": "v_hyperbole", "p": "Which choice best completes the hyperbole?", "x": "It was so cold this morning that ______.", "c": ["my words froze in the air", "I wore my warm jacket", "the thermometer read 30 degrees", "we waited inside for the bus"], "a": 0, "w": "Words cannot really freeze. That impossible exaggeration shows how very cold it was."}, {"k": "v_hyperbole", "p": "What does Coach really mean?", "x": "Coach shouted, \"If I've said it once, I've said it a thousand times: drink water at practice!\"", "c": ["He has reminded them many times.", "He counted every time he said it.", "He has only said it one time.", "He thinks water is not important."], "a": 0, "w": "Coach did not really say it a thousand times. The hyperbole shows he has reminded the team over and over."}, {"k": "v_personif", "p": "In the first line, what human action does the wind do?", "x": "The wind whispered through the pines\nand tugged my bright red scarf,\nthen raced across the frozen pond\nwith a playful laugh.", "c": ["whispers", "freezes", "shines", "falls"], "a": 0, "w": "People whisper, but wind cannot really talk. Giving the wind a human action is personification."}, {"k": "v_personif", "p": "Tap the word that gives the sun a human action.", "c": ["The", "orange", "sun", "yawned", "behind", "the", "hills."], "a": 3, "t": "tap", "w": "People yawn when they are sleepy. The sun yawning shows it is setting, like going to bed."}, {"k": "v_personif", "p": "What does the personification show about the alarm clock?", "x": "My alarm clock screams at dawn;\nit will not let me be.\nI bury it beneath my quilt,\nbut still it shouts at me.", "c": ["It is very loud and hard to ignore.", "It is broken and silent.", "It is soft and gentle.", "It is the speaker's favorite thing."], "a": 0, "w": "The clock screams and shouts like a person. That shows it is loud and the speaker cannot ignore it."}, {"k": "v_personif", "p": "Which line from a poem uses personification?", "c": ["The flowers nodded their heads in the breeze.", "The flowers grew in the garden by the fence.", "The flowers were red, yellow, and white.", "We picked flowers for Grandma's table."], "a": 0, "w": "Nodding your head is a human action. The flowers are given a human action, so it is personification."}, {"k": "v_personif", "p": "What does the personification show about the car?", "x": "The old car coughed and sputtered,\nits engine tired and gray;\nit groaned up every hill\nand begged to rest all day.", "c": ["It is old and barely works.", "It is brand new and fast.", "It is sick with a cold.", "It is a toy car."], "a": 0, "w": "The car coughs, groans, and begs to rest like a tired person. That shows it is old and hard to run."}, {"k": "v_personif", "p": "What is given a human action in this poem?", "x": "Thunder grumbled in the hills,\nthe rain began to pour,\nand children ran inside to watch\nthe puddles from the door.", "c": ["the thunder", "the hills", "the rain", "the children"], "a": 0, "w": "Thunder cannot really grumble like a grumpy person. The poet gives thunder a human action."}, {"k": "v_personif", "p": "Tap the word that gives the waves a human action.", "c": ["The", "waves", "clapped", "against", "the", "rocky", "shore."], "a": 2, "t": "tap", "w": "People clap their hands. The waves clapping against the shore is personification."}, {"k": "v_personif", "p": "Why does the poet say the leaves danced?", "x": "The leaves danced down from the maple tree,\nspinning and twirling, wild and free,\nthen settled softly on the ground\nwithout a single sound.", "c": ["to show they spun and twirled as they fell", "to show that the leaves made music", "to tell that people were dancing", "to explain why leaves change color"], "a": 0, "w": "Dancing is a human action. It helps readers picture the leaves spinning and twirling in a lively way."}, {"k": "v_personif", "p": "What human feeling does the poet give the moon?", "x": "The moon peeked out from behind a cloud,\nshy to show her face,\nthen slowly stepped into the sky\nand took her shining place.", "c": ["shyness", "anger", "pride", "boredom"], "a": 0, "w": "The moon peeks out and is shy to show her face. Being shy is a human feeling."}, {"k": "v_personif", "p": "Which sentence uses personification to describe a machine?", "c": ["The tired vacuum cleaner sighed as it rolled into the closet.", "The vacuum cleaner is stored in the hall closet.", "The vacuum cleaner was as loud as a jet.", "Dad used the vacuum cleaner on the rug."], "a": 0, "w": "A vacuum cleaner cannot feel tired or sigh. Those human feelings and actions make it personification."}, {"k": "v_imagery", "p": "Which sense does the word \"crunch\" appeal to?", "x": "Crisp leaves crunch beneath my boots,\nthe air smells sweet with smoke,\nwarm cider steams inside my cup,\nand orange pumpkins line the walk.", "c": ["hearing", "taste", "sight", "smell"], "a": 0, "w": "Crunch is a sound. It helps readers hear the dry leaves breaking under boots."}, {"k": "v_imagery", "p": "Which line appeals to the sense of smell?", "x": "The sidewalk shines with morning rain,\na bus rumbles down the street,\nthe bakery fills the air with cinnamon,\nmy cold hands hold a paper cup.", "c": ["the bakery fills the air with cinnamon", "the sidewalk shines with morning rain", "a bus rumbles down the street", "my cold hands hold a paper cup"], "a": 0, "w": "Cinnamon is something you can smell. The other lines appeal to sight, hearing, and touch."}, {"k": "v_imagery", "p": "Which phrase from the poem appeals to taste?", "x": "Hot sand on my feet,\nsalty spray on my lips,\nbright gulls in the sky,\nwaves that roar and crash.", "c": ["salty spray on my lips", "hot sand on my feet", "bright gulls in the sky", "waves that roar and crash"], "a": 0, "w": "Salty is a taste. The salty spray on the speaker's lips helps you taste the ocean."}, {"k": "v_imagery", "p": "What feeling does the imagery in the poem create?", "x": "Rain taps softly on the glass,\na fire crackles low,\nwarm socks wrap my sleepy toes,\nand cocoa steams below.", "c": ["cozy and calm", "angry and loud", "nervous and afraid", "bored and lonely"], "a": 0, "w": "Soft rain, a crackling fire, warm socks, and steaming cocoa all create a cozy, calm feeling."}, {"k": "v_imagery", "p": "Which sentence creates the clearest picture of a busy city?", "c": ["Yellow taxis honk and swerve past crowded corners.", "The city is a nice place to visit.", "Many people live in the city.", "I went to the city last week."], "a": 0, "w": "Details like yellow taxis, honking, and crowded corners help you see and hear a busy city."}, {"k": "v_imagery", "p": "Tap the word that appeals to the sense of touch.", "c": ["The", "silky", "kitten", "slept", "in", "its", "basket."], "a": 1, "t": "tap", "w": "Silky describes how something feels. It helps you imagine touching the kitten's smooth fur."}, {"k": "v_imagery", "p": "Which sense does this poem mostly appeal to?", "x": "Lemon drops upon my tongue,\nso sour, then so sweet,\na cherry pop, a peppermint,\nmy favorite candy treat.", "c": ["taste", "hearing", "smell", "touch"], "a": 0, "w": "Lemon drops, sour, sweet, cherry, and peppermint are all about flavor. The poem mostly appeals to taste."}, {"k": "v_imagery", "p": "Which sense does the imagery in this poem mostly appeal to?", "x": "Dew sparkles on the spider's web\nlike tiny strings of pearls;\nthe roses glow in pink and red\nas golden sunlight swirls.", "c": ["sight", "hearing", "taste", "smell"], "a": 0, "w": "Sparkling dew, pink and red roses, and golden sunlight are all things you see."}, {"k": "v_imagery", "p": "Why does the poet write \"the bakery breathes out cinnamon and warm bread\"?", "x": "On Maple Street at sunrise,\nthe bakery breathes out cinnamon and warm bread,\nand everyone who passes by\nslows down to take a breath.", "c": ["to help readers imagine the bakery's smells", "to tell what time the bakery opens", "to list the prices of the bread", "to explain how bread is baked"], "a": 0, "w": "This imagery appeals to smell. It helps readers imagine walking past the bakery and smelling the treats."}, {"k": "v_imagery", "p": "Which revision of the sentence adds the most imagery?", "x": "The beach was nice.", "c": ["Waves crashed and foamed over the warm golden sand.", "The beach was very, very nice.", "We went to the beach on Saturday.", "The beach is close to my house."], "a": 0, "w": "Crashing waves and warm golden sand help you see, hear, and feel the beach."}]);
const TOPICS = ["", "", "", "", "", "", "", "", "", ""];
/* each program lists the skills it teaches each week; the spiral engine does the rest */
const PROGRAMS = {"bnat": {"n": "Benchmark Advance 2022 or 2026", "short": "Benchmark 2022/2026", "units": [{"topic": "", "weeks": [{"P": ["p_short"], "G": ["g_tense", "g_conj"], "W": ["w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_relate", "c_multi", "c_authpov"], "V": ["v_domain"]}, {"P": ["p_long"], "G": ["g_conj", "g_combine"], "W": ["w_prompt", "w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_authpov", "c_multi", "c_relate", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_erirur"], "G": ["g_confused"], "W": ["w_topic", "w_details", "w_link", "w_fluency"], "C": ["c_multi", "c_authpov", "c_integrate", "c_poetry"], "V": ["v_domain"]}]}, {"topic": "", "weeks": [{"P": ["p_arorair"], "G": ["g_perfect", "g_dialect"], "W": ["w_reasons", "w_evidence", "w_end"], "C": ["c_infer", "c_summ", "c_story", "c_visual"], "V": ["v_domain"]}, {"P": ["p_closed"], "G": ["g_words", "g_link"], "W": ["w_prompt", "w_reasons", "w_opinion", "w_organize"], "C": ["c_infer", "c_summ", "c_story", "c_visual", "c_storystruct"], "V": ["v_context"]}, {"P": ["p_open"], "G": ["g_tense", "g_dialect"], "W": ["w_opinion", "w_reasons", "w_link", "w_edit"], "C": ["c_summ", "c_storystruct", "c_poetry"], "V": ["v_hyperbole"]}]}, {"topic": "", "weeks": [{"P": ["p_vowelr"], "G": ["g_prep", "g_tense"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_important", "c_relate", "c_summ", "c_reasons", "c_structure"], "V": ["v_context"]}, {"P": ["p_vteam"], "G": ["g_prep", "g_commas"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_important", "c_main", "c_relate", "c_reasons", "c_structure"], "V": ["v_domain"]}, {"P": ["p_cle"], "G": ["g_link"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_summ", "c_relate", "c_reasons", "c_integrate", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_vce"], "G": ["g_words", "g_perfect"], "W": ["w_prompt", "w_narrchar"], "C": ["c_askq", "c_pov", "c_story"], "V": ["v_context", "v_figurative"]}, {"P": ["p_homograph"], "G": ["g_fragrun", "g_dialect"], "W": ["w_prompt", "w_seq", "w_narrchar"], "C": ["c_askq", "c_summ", "c_storystruct", "c_pov", "c_comptheme"], "V": ["v_figurative"]}, {"P": ["p_oo"], "G": ["g_conj"], "W": ["w_dialogue", "w_edit"], "C": ["c_pov", "c_comptheme", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_nounsuf1"], "G": ["g_confused", "g_modphrase"], "W": ["w_opinion", "w_credible", "w_sources", "w_organize"], "C": ["c_infer", "c_poetry", "c_important", "c_relate", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_roots1"], "G": ["g_sva", "g_pronante"], "W": ["w_opinion", "w_reasons", "w_link", "w_end"], "C": ["c_infer", "c_theme", "c_poetry", "c_comptheme"], "V": ["v_domain"]}, {"P": ["p_homophone"], "G": ["g_sva", "g_pronante"], "W": ["w_fluency", "w_reasons", "w_edit", "w_opinion"], "C": ["c_important", "c_relate", "c_structure", "c_integrate", "c_poetry"], "V": ["v_personif"]}]}, {"topic": "", "weeks": [{"P": ["p_aw"], "G": ["g_dialect"], "W": ["w_prompt", "w_evidence", "w_revise"], "C": ["c_story", "c_summ", "c_theme", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_nounsuf2"], "G": ["g_perfect"], "W": ["w_prompt", "w_evidence", "w_revise"], "C": ["c_visual", "c_story", "c_theme", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_compound"], "G": ["g_prep"], "W": ["w_prompt", "w_opinion", "w_evidence", "w_revise"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme", "c_visual", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_schwa"], "G": ["g_dialect", "g_combine"], "W": ["w_histfic", "w_narrchar"], "C": ["c_main", "c_structure"], "V": ["v_domain"]}, {"P": ["p_prefix1"], "G": ["g_correl"], "W": ["w_narrchar", "w_dialogue", "w_narrend"], "C": ["c_main", "c_structure", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_silent"], "G": ["g_punceffect", "g_dialect"], "W": ["w_sensory", "w_seq", "w_revise", "w_fluency"], "C": ["c_theme", "c_integrate", "c_poetry"], "V": ["v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_ouoi"], "G": ["g_punceffect", "g_combine"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_story", "c_reasons", "c_integrate"], "V": ["v_figurative"]}, {"P": ["p_roots2"], "G": ["g_perfect", "g_tense"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_summ", "c_storystruct", "c_story", "c_comptheme"], "V": ["v_figurative"]}, {"P": ["p_adjsuf"], "G": ["g_tense"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_reasons", "c_relate", "c_integrate", "c_poetry", "c_theme"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_irrpast"], "G": ["g_perfect"], "W": ["w_present", "w_organize", "w_visual"], "C": ["c_multi", "c_reasons", "c_integrate"], "V": ["v_multi"]}, {"P": ["p_endings"], "G": ["g_subconj"], "W": ["w_topic", "w_reasons", "w_end", "w_visual"], "C": ["c_main", "c_multi", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_prefix2"], "G": ["g_perfect"], "W": ["w_visual", "w_present"], "C": ["c_reasons", "c_multi", "c_integrate", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_plurals"], "G": ["g_tense"], "W": ["w_diamante"], "C": ["c_relate", "c_multi", "c_integrate"], "V": ["v_figurative"]}, {"P": ["p_sciroots"], "G": ["g_correl"], "W": ["w_diamante", "w_edit"], "C": ["c_main", "c_multi", "c_relate", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_prefix3"], "G": ["g_prep"], "W": ["w_kinds"], "C": ["c_relate", "c_infer", "c_integrate", "c_visual", "c_poetry"], "V": ["v_domain"]}]}]}, "bfl": {"n": "Benchmark Advance Florida 2026", "short": "Benchmark Florida 2026", "units": [{"topic": "", "weeks": [{"P": ["p_short"], "G": ["g_shift", "g_conj"], "W": ["w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_structure", "c_features", "c_reasons"], "V": ["v_roots"]}, {"P": ["p_long"], "G": ["g_conj", "g_combine"], "W": ["w_prompt", "w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_summ", "c_authpov", "c_structure", "c_features"], "V": ["v_roots"]}, {"P": ["p_erirur"], "G": ["g_conj", "g_confused", "g_combine"], "W": ["w_topic", "w_details", "w_link"], "C": ["c_features", "c_authpov", "c_main", "c_poetry"], "V": ["v_roots"]}]}, {"topic": "", "weeks": [{"P": ["p_arorair"], "G": ["g_perfect"], "W": ["w_reasons", "w_evidence", "w_end"], "C": ["c_infer", "c_summ", "c_story", "c_pov"], "V": ["v_roots"]}, {"P": ["p_closed"], "G": ["g_words", "g_link", "g_combine"], "W": ["w_prompt", "w_reasons", "w_evidence", "w_organize"], "C": ["c_infer", "c_story", "c_pov", "c_storystruct"], "V": ["v_context"]}, {"P": ["p_open"], "G": ["g_tense", "g_shift", "g_link", "g_modal", "g_dialect"], "W": ["w_opinion", "w_reasons", "w_link", "w_edit"], "C": ["c_summ", "c_theme", "c_poetry"], "V": ["v_hyperbole"]}]}, {"topic": "", "weeks": [{"P": ["p_vowelr"], "G": ["g_prep", "g_shift"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_important", "c_structure", "c_summ", "c_reasons", "c_authpov"], "V": ["v_domain"]}, {"P": ["p_vteam"], "G": ["g_prep", "g_appos", "g_clauses"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_important", "c_main", "c_structure", "c_reasons", "c_accounts"], "V": ["v_domain"]}, {"P": ["p_cle"], "G": ["g_prep", "g_conj", "g_appos", "g_clauses"], "W": ["w_revise", "w_vocab", "w_edit"], "C": ["c_summ", "c_structure", "c_reasons", "c_authpov", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_vce"], "G": ["g_modal"], "W": ["w_narrchar"], "C": ["c_askq", "c_poetry", "c_story"], "V": ["v_context", "v_figurative", "v_imagery"]}, {"P": ["p_homograph"], "G": ["g_fragrun", "g_modal"], "W": ["w_prompt", "w_seq", "w_narrchar"], "C": ["c_askq", "c_summ", "c_story", "c_pov", "c_theme"], "V": ["v_figurative"]}, {"P": ["p_oo"], "G": ["g_shift", "g_quote", "g_address", "g_conj"], "W": ["w_dialogue", "w_edit"], "C": ["c_pov", "c_comptheme", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_nounsuf1"], "G": ["g_compsup", "g_confused"], "W": ["w_opinion", "w_credible", "w_sources", "w_organize"], "C": ["c_infer", "c_poetry", "c_important", "c_structure", "c_main"], "V": ["v_context"]}, {"P": ["p_roots1"], "G": ["g_pronouns", "g_pronante", "g_sva"], "W": ["w_opinion", "w_reasons", "w_link", "w_end"], "C": ["c_infer", "c_theme", "c_poetry"], "V": ["v_context"]}, {"P": ["p_homophone"], "G": ["g_compsup", "g_pronouns", "g_pronante", "g_combine", "g_sva"], "W": ["w_link", "w_reasons", "w_edit", "w_revise"], "C": ["c_important", "c_structure", "c_main", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_aw"], "G": ["g_fragrun"], "W": ["w_prompt", "w_organize", "w_revise"], "C": ["c_pov", "c_summ", "c_story", "c_theme", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_nounsuf2"], "G": ["g_perfect"], "W": ["w_prompt", "w_evidence", "w_revise"], "C": ["c_story", "c_pov", "c_theme", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_compound"], "G": ["g_fragrun", "g_prep"], "W": ["w_prompt", "w_opinion", "w_evidence", "w_revise"], "C": ["c_summ", "c_theme", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_schwa"], "G": ["g_fragrun", "g_combine"], "W": ["w_histfic", "w_narrchar"], "C": ["c_main", "c_accounts", "c_structure"], "V": ["v_context"]}, {"P": ["p_prefix1"], "G": ["g_quote", "g_conj", "g_pronouns", "g_correl"], "W": ["w_narrchar", "w_dialogue", "w_narrend"], "C": ["c_main", "c_structure", "c_reasons"], "V": ["v_context"]}, {"P": ["p_silent"], "G": ["g_combine", "g_punceffect"], "W": ["w_sensory", "w_seq", "w_revise", "w_fluency"], "C": ["c_pov", "c_theme", "c_main", "c_summ", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_ouoi"], "G": ["g_combine"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_story", "c_reasons", "c_summ"], "V": ["v_figurative"]}, {"P": ["p_roots2"], "G": ["g_verbals", "g_perfect"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_summ", "c_storystruct", "c_story", "c_theme"], "V": ["v_figurative"]}, {"P": ["p_adjsuf"], "G": ["g_verbals", "g_shift", "g_tense"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_structure", "c_summ", "c_poetry", "c_theme"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_irrpast"], "G": ["g_perfect"], "W": ["w_present", "w_organize", "w_visual"], "C": ["c_features", "c_reasons", "c_integrate"], "V": ["v_multi"]}, {"P": ["p_endings"], "G": ["g_subconj"], "W": ["w_topic", "w_reasons", "w_end", "w_visual"], "C": ["c_main", "c_features", "c_reasons"], "V": ["v_context"]}, {"P": ["p_prefix2"], "G": ["g_perfect"], "W": ["w_visual", "w_present"], "C": ["c_reasons", "c_features", "c_main", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_plurals"], "G": ["g_shift", "g_tense"], "W": ["w_diamante"], "C": ["c_structure", "c_summ", "c_features", "c_main"], "V": ["v_figurative"]}, {"P": ["p_sciroots"], "G": ["g_conj", "g_correl"], "W": ["w_diamante", "w_edit"], "C": ["c_main", "c_multi", "c_structure"], "V": ["v_context"]}, {"P": ["p_prefix3"], "G": ["g_prep"], "W": ["w_kinds"], "C": ["c_features", "c_structure", "c_multi", "c_poetry"], "V": ["v_figurative"]}]}]}, "any": {"n": "Any curriculum (a typical grade 5 order)", "short": "Grade 5 order", "units": [{"topic": "", "weeks": [{"P": ["p_short"], "G": ["g_tense", "g_conj"], "W": ["w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_relate", "c_multi", "c_authpov"], "V": ["v_domain"]}, {"P": ["p_long"], "G": ["g_conj", "g_combine"], "W": ["w_prompt", "w_sources", "w_organize"], "C": ["c_askq", "c_main", "c_authpov", "c_multi", "c_relate", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_erirur"], "G": ["g_confused"], "W": ["w_topic", "w_details", "w_link", "w_fluency"], "C": ["c_multi", "c_authpov", "c_integrate", "c_poetry"], "V": ["v_domain"]}]}, {"topic": "", "weeks": [{"P": ["p_arorair"], "G": ["g_perfect", "g_dialect"], "W": ["w_reasons", "w_evidence", "w_end"], "C": ["c_infer", "c_summ", "c_story", "c_visual"], "V": ["v_domain"]}, {"P": ["p_closed"], "G": ["g_words", "g_link"], "W": ["w_prompt", "w_reasons", "w_opinion", "w_organize"], "C": ["c_infer", "c_summ", "c_story", "c_visual", "c_storystruct"], "V": ["v_context"]}, {"P": ["p_open"], "G": ["g_tense", "g_dialect"], "W": ["w_opinion", "w_reasons", "w_link", "w_edit"], "C": ["c_summ", "c_storystruct", "c_poetry"], "V": ["v_hyperbole"]}]}, {"topic": "", "weeks": [{"P": ["p_vowelr"], "G": ["g_prep", "g_tense"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_important", "c_relate", "c_summ", "c_reasons", "c_structure"], "V": ["v_context"]}, {"P": ["p_vteam"], "G": ["g_prep", "g_commas"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_important", "c_main", "c_relate", "c_reasons", "c_structure"], "V": ["v_domain"]}, {"P": ["p_cle"], "G": ["g_link"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_summ", "c_relate", "c_reasons", "c_integrate", "c_poetry"], "V": ["v_simile"]}]}, {"topic": "", "weeks": [{"P": ["p_vce"], "G": ["g_words", "g_perfect"], "W": ["w_prompt", "w_narrchar"], "C": ["c_askq", "c_pov", "c_story"], "V": ["v_context", "v_figurative"]}, {"P": ["p_homograph"], "G": ["g_fragrun", "g_dialect"], "W": ["w_prompt", "w_seq", "w_narrchar"], "C": ["c_askq", "c_summ", "c_storystruct", "c_pov", "c_comptheme"], "V": ["v_figurative"]}, {"P": ["p_oo"], "G": ["g_conj"], "W": ["w_dialogue", "w_edit"], "C": ["c_pov", "c_comptheme", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_nounsuf1"], "G": ["g_confused", "g_modphrase"], "W": ["w_opinion", "w_credible", "w_sources", "w_organize"], "C": ["c_infer", "c_poetry", "c_important", "c_relate", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_roots1"], "G": ["g_sva", "g_pronante"], "W": ["w_opinion", "w_reasons", "w_link", "w_end"], "C": ["c_infer", "c_theme", "c_poetry", "c_comptheme"], "V": ["v_domain"]}, {"P": ["p_homophone"], "G": ["g_sva", "g_pronante"], "W": ["w_fluency", "w_reasons", "w_edit", "w_opinion"], "C": ["c_important", "c_relate", "c_structure", "c_integrate", "c_poetry"], "V": ["v_personif"]}]}, {"topic": "", "weeks": [{"P": ["p_aw"], "G": ["g_dialect"], "W": ["w_prompt", "w_evidence", "w_revise"], "C": ["c_story", "c_summ", "c_theme", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_nounsuf2"], "G": ["g_perfect"], "W": ["w_prompt", "w_evidence", "w_revise"], "C": ["c_visual", "c_story", "c_theme", "c_comptheme"], "V": ["v_context"]}, {"P": ["p_compound"], "G": ["g_prep"], "W": ["w_prompt", "w_opinion", "w_evidence", "w_revise"], "C": ["c_summ", "c_story", "c_theme", "c_comptheme", "c_visual", "c_poetry"], "V": ["v_context"]}]}, {"topic": "", "weeks": [{"P": ["p_schwa"], "G": ["g_dialect", "g_combine"], "W": ["w_histfic", "w_narrchar"], "C": ["c_main", "c_structure"], "V": ["v_domain"]}, {"P": ["p_prefix1"], "G": ["g_correl"], "W": ["w_narrchar", "w_dialogue", "w_narrend"], "C": ["c_main", "c_structure", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_silent"], "G": ["g_punceffect", "g_dialect"], "W": ["w_sensory", "w_seq", "w_revise", "w_fluency"], "C": ["c_theme", "c_integrate", "c_poetry"], "V": ["v_imagery"]}]}, {"topic": "", "weeks": [{"P": ["p_ouoi"], "G": ["g_punceffect", "g_combine"], "W": ["w_research", "w_credible", "w_sources", "w_organize"], "C": ["c_story", "c_reasons", "c_integrate"], "V": ["v_figurative"]}, {"P": ["p_roots2"], "G": ["g_perfect", "g_tense"], "W": ["w_topic", "w_details", "w_link", "w_end"], "C": ["c_summ", "c_storystruct", "c_story", "c_comptheme"], "V": ["v_figurative"]}, {"P": ["p_adjsuf"], "G": ["g_tense"], "W": ["w_fluency", "w_vocab", "w_edit"], "C": ["c_reasons", "c_relate", "c_integrate", "c_poetry", "c_theme"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_irrpast"], "G": ["g_perfect"], "W": ["w_present", "w_organize", "w_visual"], "C": ["c_multi", "c_reasons", "c_integrate"], "V": ["v_multi"]}, {"P": ["p_endings"], "G": ["g_subconj"], "W": ["w_topic", "w_reasons", "w_end", "w_visual"], "C": ["c_main", "c_multi", "c_reasons", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_prefix2"], "G": ["g_perfect"], "W": ["w_visual", "w_present"], "C": ["c_reasons", "c_multi", "c_integrate", "c_poetry"], "V": ["v_figurative"]}]}, {"topic": "", "weeks": [{"P": ["p_plurals"], "G": ["g_tense"], "W": ["w_diamante"], "C": ["c_relate", "c_multi", "c_integrate"], "V": ["v_figurative"]}, {"P": ["p_sciroots"], "G": ["g_correl"], "W": ["w_diamante", "w_edit"], "C": ["c_main", "c_multi", "c_relate", "c_integrate"], "V": ["v_domain"]}, {"P": ["p_prefix3"], "G": ["g_prep"], "W": ["w_kinds"], "C": ["c_relate", "c_infer", "c_integrate", "c_visual", "c_poetry"], "V": ["v_domain"]}]}]}};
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
