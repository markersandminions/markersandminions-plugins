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
const GRADE=3;const STRANDS={"P":{"n":"Spelling & Phonics","icon":"🔤","c":"#77CDD0"},"G":{"n":"Grammar","icon":"✏️","c":"#FBEA81"},"W":{"n":"Writing","icon":"📝","c":"#F297AE"},"C":{"n":"Comprehension","icon":"📖","c":"#C9B8F0"},"V":{"n":"Vocabulary","icon":"🔍","c":"#A8DDA0"}};const SETS={"ccss":"Common Core","best":"Florida B.E.S.T.","teks":"Texas TEKS","own":"My own standards"};const STD={"vowels":{"n":"Vowel sounds and spellings","ccss":["L.3.2f","Use spelling patterns and generalizations (e.g., word families, position-based spellings, syllable patterns, ending rules, meaningful word parts) in writing words."],"best":["ELA.3.F.1.3","Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."],"teks":["3.2(A)(ii)","Decoding multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."]},"plural":{"n":"Regular plural nouns","ccss":["L.3.1b","Form and use regular and irregular plural nouns."],"best":["ELA.3.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["3.11(D)(iii)","Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."]},"wtopic":{"n":"Introduce a topic","ccss":["W.3.2a","Introduce a topic and group related information together; include illustrations when useful to aiding comprehension."],"best":["ELA.3.C.1.4","Write expository texts about a topic, using one or more sources, providing an introduction, facts and details, some elaboration, transitions, and a conclusion."],"teks":["3.12(B)","Compose informational texts, including brief compositions that convey information about a topic, using a clear central idea and genre characteristics and craft."]},"mainidea":{"n":"Main idea and key details","ccss":["RI.3.2","Determine the main idea of a text; recount the key details and explain how they support the main idea."],"best":["ELA.3.R.2.2","Identify the central idea and explain how relevant details support that idea in a text."],"teks":["3.9(D)(i)","Recognize characteristics and structures of informational text, including the central idea with supporting evidence."]},"context":{"n":"Use context clues","ccss":["L.3.4a","Use sentence-level context as a clue to the meaning of a word or phrase."],"best":["ELA.3.V.1.3","Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases, appropriate to grade level."],"teks":["3.3(B)","Use context within and beyond a sentence to determine the meaning of unfamiliar words and multiple-meaning words."]},"decode":{"n":"Read longer words by syllables","ccss":["RF.3.3c","Decode multisyllable words."],"best":["ELA.3.F.1.3","Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."],"teks":["3.2(A)(iv)","Decoding words using knowledge of syllable division patterns such as VCCV, VCV, and VCCCV with accent shifts."]},"abstract":{"n":"Abstract nouns","ccss":["L.3.1c","Use abstract nouns (e.g., childhood)."],"best":["ELA.3.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["3.11(D)(iii)","Edit drafts using standard English conventions, including singular, plural, common, and proper nouns."]},"wfacts":{"n":"Facts and details","ccss":["W.3.2b","Develop the topic with facts, definitions, and details."],"best":["ELA.3.C.1.4","Write expository texts about a topic, using one or more sources, providing an introduction, facts and details, some elaboration, transitions, and a conclusion."],"teks":["3.12(B)","Compose informational texts, including brief compositions that convey information about a topic, using a clear central idea and genre characteristics and craft."]},"compare":{"n":"Compare and contrast in a text","ccss":["RI.3.8","Describe the logical connection between particular sentences and paragraphs in a text (e.g., comparison, cause/effect, first/second/third in a sequence)."],"best":["ELA.3.R.2.1","Explain how text features contribute to meaning and identify the text structures of chronology, comparison, and cause/effect in texts."],"teks":["3.9(D)(iii)","Recognize characteristics and structures of informational text, including organizational patterns such as cause and effect and problem and solution."]},"irregular":{"n":"Tricky spellings","ccss":["RF.3.3d","Read grade-appropriate irregularly spelled words."],"best":["ELA.3.F.1.3","Use knowledge of grade-appropriate phonics and word-analysis skills to decode words."],"teks":["3.2(A)(i)","Decoding multisyllabic words with multiple sound-spelling patterns such as eigh, ough, and en."]},"wend":{"n":"Write a conclusion","ccss":["W.3.2d","Provide a concluding statement or section."],"best":["ELA.3.C.1.4","Write expository texts about a topic, using one or more sources, providing an introduction, facts and details, some elaboration, transitions, and a conclusion."],"teks":["3.12(B)","Compose informational texts, including brief compositions that convey information about a topic, using a clear central idea and genre characteristics and craft."]},"twoauthors":{"n":"Compare two texts on one topic","ccss":["RI.3.9","Compare and contrast the most important points and key details presented in two texts on the same topic."],"best":["ELA.3.R.3.3","Compare and contrast how two authors present information on the same topic or theme."],"teks":["3.6(E)","Make connections to personal experiences, ideas in other texts, and society."]},"images":{"n":"Create mental images","ccss":["RI.3.1","Ask and answer questions to demonstrate understanding of a text, referring explicitly to the text as the basis for the answers."],"best":["ELA.K12.EE.2.1","Read and comprehend grade-level complex texts proficiently."],"teks":["3.6(D)","Create mental images to deepen understanding."]},"spell":{"n":"Spell words correctly","ccss":["L.3.2f","Use spelling patterns and generalizations (e.g., word families, position-based spellings, syllable patterns, ending rules, meaningful word parts) in writing words."],"best":["ELA.3.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["3.2(B)(i)","Spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."]},"prep":{"n":"Prepositions","ccss":["L.3.1","Demonstrate command of the conventions of standard English grammar and usage when writing or speaking."],"best":["ELA.3.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["3.11(D)(vi)","Edit drafts using standard English conventions, including prepositions and prepositional phrases."]}};const SKILLS={"p_short":{"s":"P","n":"Short vowels and closed syllables","std":"vowels"},"p_irreg":{"s":"P","n":"Tricky spellings","std":"irregular"},"g_plural":{"s":"G","n":"Regular plural nouns","std":"plural"},"g_abstract":{"s":"G","n":"Abstract nouns","std":"abstract"},"g_prep":{"s":"G","n":"Prepositions and prepositional phrases","std":"prep"},"w_topic":{"s":"W","n":"Introduce a topic","std":"wtopic"},"w_facts":{"s":"W","n":"Facts and details","std":"wfacts"},"w_end":{"s":"W","n":"Write a conclusion","std":"wend"},"c_main":{"s":"C","n":"Main idea and key details","std":"mainidea"},"c_compare":{"s":"C","n":"Compare and contrast in a text","std":"compare"},"c_two":{"s":"C","n":"Compare two texts on one topic","std":"twoauthors"},"c_images":{"s":"C","n":"Create mental images","std":"images"},"v_context":{"s":"V","n":"Use context clues","std":"context"}};const BANK=[{"k":"p_short","p":"Which word has the short u sound you hear at the start of upset?","c":["until","cute","music","blue"],"a":0,"w":"Until starts with un, a short u sound. Cute, music and blue all have a long u sound.","std":"vowels"},{"k":"g_plural","p":"Which word means more than one fox?","c":["foxes","foxs","foxies","fox's"],"a":0,"w":"Words that end in x get es to make them plural: fox becomes foxes.","std":"plural"},{"k":"w_topic","p":"Which sentence would make the best topic sentence for a paragraph about how animals hide?","c":["Many animals have colors and shapes that help them hide.","I like zebras the most.","Do you have a pet dog?","The end."],"a":0,"w":"A topic sentence tells what the whole paragraph will be about.","std":"wtopic"},{"k":"c_main","x":"Arctic foxes live where it is cold and snowy. In winter, their fur turns white, which helps them hide in the snow. In summer, their fur turns brown to match the rocks and dirt.","p":"What is the main idea?","c":["Arctic foxes change their fur color to blend in.","Arctic foxes are always brown.","Snow is cold and white.","Foxes like to play on rocks."],"a":0,"w":"Every sentence tells how the fox's fur changes to match where it lives.","std":"mainidea"},{"k":"v_context","x":"The octopus can camouflage itself, changing its color to match the rocks around it.","p":"What does camouflage mean?","c":["to hide by blending in","to swim very fast","to make a loud noise","to grow bigger"],"a":0,"w":"The clue is changing its color to match the rocks. That is how it hides.","std":"context"},{"k":"p_short","p":"Which shows the word contact split into syllables the right way?","c":["con | tact","co | ntact","cont | act","conta | ct"],"a":0,"w":"When two consonants sit between two vowels, split between them: con | tact. Both syllables are closed, so both vowels are short.","std":"decode"},{"k":"g_abstract","p":"Which word is an abstract noun, something you cannot see or touch?","c":["courage","rock","turtle","pencil"],"a":0,"w":"Courage is a feeling or quality. You cannot touch it, so it is an abstract noun.","std":"abstract"},{"k":"w_facts","p":"Which sentence is a fact, not an opinion?","c":["Owls can turn their heads almost all the way around.","Owls are the best birds.","Owls are so cute.","Everyone loves owls."],"a":0,"w":"A fact can be proven true. Informative writing uses facts.","std":"wfacts"},{"k":"c_compare","x":"Frogs and toads are both amphibians. However, frogs have smooth, wet skin, and toads have bumpy, dry skin.","p":"Which word tells you the author is showing a difference?","c":["However","both","are","and"],"a":0,"w":"However signals a difference is coming. Both shows how they are alike.","std":"compare"},{"k":"v_context","x":"The bat flew out of the cave at night to catch bugs.","p":"What does bat mean in this sentence?","c":["an animal with wings","a stick for hitting a ball","to hit something","a short nap"],"a":0,"w":"It flew out of a cave to catch bugs, so it is the animal.","std":"context"},{"k":"p_irreg","p":"Which letter is silent in the word listen?","c":["t","l","s","n"],"a":0,"w":"We say lis-en. The t is silent.","std":"irregular"},{"k":"g_plural","p":"Which is the plural of berry?","c":["berries","berrys","berryes","berry's"],"a":0,"w":"When a word ends in a consonant and y, change the y to i and add es.","std":"plural"},{"k":"w_end","p":"Which sentence would make the best ending for a paragraph about animal disguises?","c":["Disguises help many animals stay safe.","First, look at the stick insect.","Another animal is the owl.","Some animals have spots."],"a":0,"w":"A conclusion sums up the big idea of the paragraph.","std":"wend"},{"k":"c_two","x":[{"h":"Author 1","t":"Bees help plants by carrying pollen from flower to flower."},{"h":"Author 2","t":"When a bee visits a flower, pollen sticks to its body. The bee carries the pollen to the next flower, and that helps the plant make seeds."}],"p":"How are the two texts alike?","c":["Both tell how bees carry pollen.","Both say bees are scary.","Both are about making honey.","Both tell about ants."],"a":0,"w":"Both authors explain that bees move pollen between flowers.","std":"twoauthors"},{"k":"v_context","x":"The desert is very arid. It is so dry that only a few plants can grow.","p":"What does arid mean?","c":["dry","wet","cold","crowded"],"a":0,"w":"The next sentence gives the clue: it is so dry.","std":"context"},{"k":"p_irreg","p":"In the word bread, what sound do the letters ea make?","c":["short e, like in bed","long e, like in bead","long a, like in break","short a, like in bad"],"a":0,"w":"Bread sounds like bred. Here ea makes the short e sound.","std":"irregular"},{"k":"g_plural","p":"Which sentence uses the plural noun correctly?","c":["The two boxes are heavy.","The two boxs are heavy.","The two box are heavy.","The two boxies are heavy."],"a":0,"w":"Box ends in x, so it takes es: boxes.","std":"plural"},{"k":"w_facts","p":"Which detail best supports this topic sentence? Some animals use color to stay safe.","c":["A green tree frog is hard to see on a green leaf.","Frogs lay eggs in water.","My cousin has a pet frog.","Some frogs can jump far."],"a":0,"w":"Only this detail shows an animal using its color to stay safe.","std":"wfacts"},{"k":"c_images","x":"The snowy owl sat still on the white, frozen ground. Only its yellow eyes moved as it watched for a mouse.","p":"Which picture should you make in your mind?","c":["a white owl on snow, watching with yellow eyes","a brown owl in a tree at night","an owl flying over green grass","an owl eating berries"],"a":0,"w":"The words snowy, white, frozen and yellow eyes help you picture it.","std":"images"},{"k":"v_context","x":"The kangaroo rat is nocturnal, so it sleeps in its burrow all day and comes out at night.","p":"What does nocturnal mean?","c":["active at night","active during the day","lives in water","eats only plants"],"a":0,"w":"It sleeps all day and comes out at night.","std":"context"},{"k":"p_short","p":"Which word is spelled correctly?","c":["helpful","helpfull","helpfle","hellpful"],"a":0,"w":"The ending ful has only one l: help + ful = helpful.","std":"spell"},{"k":"g_abstract","t":"tap","p":"Tap the abstract noun.","c":["The","turtle","showed","patience","as","it","waited."],"a":3,"w":"Patience is a quality. You cannot see or touch it.","std":"abstract"},{"k":"c_main","p":"The main idea is: Camels are built for life in the desert. Which detail supports it?","c":["Camels can go many days without drinking water.","Some people ride horses.","Camels are sold at some markets.","The desert has sand."],"a":0,"w":"Going days without water helps a camel live in the dry desert.","std":"mainidea"},{"k":"v_context","x":"When it is scared, the puffer fish can inflate its body with water until it looks like a spiky balloon.","p":"What does inflate mean?","c":["to puff up bigger","to shrink","to swim away","to change color"],"a":0,"w":"The clue is looks like a spiky balloon. It puffs up.","std":"context"},{"k":"p_short","p":"Which word has a short o sound?","c":["product","open","note","boat"],"a":0,"w":"Prod-uct has a short o. Open, note and boat have a long o.","std":"vowels"},{"k":"g_plural","p":"Which word needs es to become plural?","c":["bush","frog","tree","bird"],"a":0,"w":"Words that end in sh get es: bushes.","std":"plural"},{"k":"w_facts","p":"Which sentence belongs in an informative paragraph about sharks?","c":["Sharks can grow new teeth many times.","Sharks are the scariest animals ever!","I wish I could be a shark.","Once upon a time, a shark wanted a hat."],"a":0,"w":"Informative writing teaches true facts.","std":"wfacts"},{"k":"c_compare","x":"Both hawks and owls hunt small animals. Hawks hunt during the day. Most owls hunt at night.","p":"How are hawks and owls different?","c":["They hunt at different times.","They both hunt small animals.","Hawks do not hunt.","Owls only eat plants."],"a":0,"w":"The text contrasts day and night. Hunting small animals is how they are alike.","std":"compare"},{"k":"p_short","p":"How many syllables are in the word helpful?","c":["2","1","3","4"],"a":0,"w":"Help - ful. Two vowel sounds, two syllables.","std":"decode"},{"k":"g_abstract","p":"Which word is an abstract noun?","c":["friendship","friend","playground","ball"],"a":0,"w":"Friendship is an idea. A friend you can see, but friendship you cannot touch.","std":"abstract"},{"k":"w_topic","p":"Which is the best title for an informative essay about how animals stay warm?","c":["How Animals Stay Warm in Winter","My Snow Day","The Bear Who Lost His Hat","Why I Like Summer"],"a":0,"w":"A good title tells the topic the essay will teach about.","std":"wtopic"},{"k":"c_two","x":[{"h":"Author 1","t":"Walruses use their long tusks to pull themselves out of the water."},{"h":"Author 2","t":"Walruses use their tusks to fight and to break holes in the ice."}],"p":"What does Author 2 tell that Author 1 does not?","c":["Walruses use tusks to fight and break ice.","Walruses have tusks.","Walruses live in the water.","Walruses eat plants."],"a":0,"w":"Only Author 2 talks about fighting and breaking ice.","std":"twoauthors"},{"k":"w_topic","p":"Which sentence should come FIRST in an informative paragraph?","c":["Desert animals have special ways to survive.","Camels store fat in their humps.","Lizards hide under rocks.","That is how desert animals survive."],"a":0,"w":"The topic sentence comes first. The details come next.","std":"wtopic"},{"k":"g_plural","p":"Which is the plural of bench?","c":["benches","benchs","benchies","bench"],"a":0,"w":"Words that end in ch get es: benches.","std":"plural"},{"k":"w_end","p":"Which is the best closing sentence for a paragraph about how animals stay cool?","c":["These are a few of the ways animals stay cool in the heat.","Elephants flap their big ears.","First, let's talk about dogs.","Pigs roll in the mud."],"a":0,"w":"A closing sentence sums up the whole paragraph.","std":"wend"},{"k":"c_main","x":"Emperor penguins live in Antarctica, one of the coldest places on Earth. To stay warm, they huddle close together in a big group. They take turns standing in the middle, where it is warmest.","p":"What is the main idea?","c":["Penguins work together to stay warm.","Antarctica is very big.","Penguins swim fast.","Penguins eat fish."],"a":0,"w":"All the details are about how penguins huddle to stay warm.","std":"mainidea"},{"k":"w_facts","p":"Why do writers use facts in an informative essay?","c":["to teach the reader true information","to tell a made-up story","to make the reader laugh","to share a favorite color"],"a":0,"w":"Informative writing teaches. Facts are true information.","std":"wfacts"},{"k":"g_abstract","t":"tap","p":"Tap the abstract noun.","c":["Her","kindness","made","the","new","student","smile."],"a":1,"w":"Kindness is a quality. You cannot touch it.","std":"abstract"},{"k":"c_two","x":[{"h":"Author 1","t":"Beavers build dams with sticks and mud."},{"h":"Author 2","t":"Beavers build dams across streams. The dams make ponds where beavers can build safe homes."}],"p":"What do BOTH texts tell?","c":["Beavers build dams.","Beavers make ponds.","Beavers eat fish.","Beavers live in trees."],"a":0,"w":"Both say beavers build dams. Only Author 2 talks about ponds.","std":"twoauthors"},{"k":"w_facts","p":"Which sentence is a good detail for a paragraph about how camels survive in the desert?","c":["Camels have long eyelashes that keep sand out of their eyes.","I rode a camel once.","Camels are funny.","The zoo opens at nine."],"a":0,"w":"This fact shows how a camel's body helps it survive.","std":"wfacts"},{"k":"w_end","p":"What should the conclusion of an informative essay do?","c":["sum up the main idea","start a new topic","tell a joke only","ask the reader to stop reading"],"a":0,"w":"A conclusion wraps up the big idea of the essay.","std":"wend"},{"k":"c_main","x":"Some animals sleep through the winter. Bears find a den and sleep for months. Wood frogs freeze almost solid under the leaves and thaw out in the spring.","p":"What is the main idea?","c":["Some animals sleep through the winter.","Bears live in dens.","Frogs like leaves.","Spring is warm."],"a":0,"w":"The first sentence tells the main idea. The bear and frog are details.","std":"mainidea"},{"k":"p_irreg","p":"Which letter is silent in the word island?","c":["s","i","l","d"],"a":0,"w":"We say eye-land. The s is silent."},{"k":"p_irreg","p":"Which word has the same ea sound as bread?","c":["head","bead","seat","team"],"a":0,"w":"In head and bread, ea makes the short e sound."},{"k":"g_prep","t":"tap","p":"Tap the preposition.","c":["The","frog","hid","under","the","leaf."],"a":3,"w":"Under tells where the frog hid. It is a preposition."},{"k":"g_prep","p":"Which word is a preposition?","c":["across","jump","green","quickly"],"a":0,"w":"Across shows where something is or goes, so it is a preposition."},{"k":"g_prep","x":"The owl sleeps in the hollow tree.","p":"Which words are the prepositional phrase?","c":["in the hollow tree","the owl sleeps","owl sleeps in","the owl"],"a":0,"w":"A prepositional phrase starts with a preposition (in) and ends with a noun (tree)."},{"k":"g_prep","x":"The turtle swam ______ the pond.","p":"Which preposition makes sense?","c":["across","happy","quickly","jumped"],"a":0,"w":"Across tells where the turtle swam."},{"k":"g_prep","x":"The bees buzzed around the flowers.","p":"What does the prepositional phrase tell?","c":["where the bees buzzed","when the bees buzzed","who buzzed","how many bees there were"],"a":0,"w":"Around the flowers tells where."},{"k":"w_topic","p":"What should a topic sentence in an informative essay do?","c":["tell the reader what the essay is about","tell the ending of a story","list every fact","ask a question with no answer"],"a":0,"w":"The topic sentence tells the reader what they will learn about."},{"k":"w_end","p":"Which words are a good way to begin a conclusion?","c":["In conclusion","Once upon a time","First","For example"],"a":0,"w":"In conclusion tells the reader the essay is wrapping up."},{"k":"c_main","x":"Sea otters have the thickest fur of any animal. Their fur traps air, which keeps their skin dry and warm in cold ocean water. Sea otters spend a lot of time cleaning and fluffing their fur.","p":"What is the main idea?","c":["A sea otter's thick fur keeps it warm in cold water.","Sea otters live in the ocean.","Ocean water is cold.","Sea otters like to play."],"a":0,"w":"Every sentence tells about the sea otter's fur and how it keeps the otter warm."},{"k":"c_compare","x":"Alligators and crocodiles look alike. However, an alligator has a wide, rounded snout, while a crocodile has a long, pointed snout.","p":"How are their snouts different?","c":["An alligator's snout is rounded, and a crocodile's is pointed.","They both have pointed snouts.","Alligators have no snout.","They look exactly the same."],"a":0,"w":"The word however signals the difference: rounded versus pointed."},{"k":"c_compare","x":"Like bats, owls hunt at night. Both animals have excellent hearing to help them find food in the dark.","p":"Which words show the author is comparing?","c":["Like and Both","hunt and night","find and food","excellent and dark"],"a":0,"w":"Like and both are signal words that show how two things are alike."},{"k":"c_compare","p":"Which signal word shows that two things are alike?","c":["similarly","however","but","unlike"],"a":0,"w":"Similarly shows a likeness. However, but and unlike show differences."},{"k":"c_two","x":[{"h":"Author 1","t":"Penguins cannot fly, but they are excellent swimmers. They use their wings like flippers."},{"h":"Author 2","t":"Penguins use their flippers to swim fast. On land, they waddle or slide on their bellies."}],"p":"What is one detail BOTH authors include?","c":["Penguins use their wings or flippers to swim.","Penguins slide on their bellies.","Penguins cannot fly.","Penguins waddle on land."],"a":0,"w":"Both authors tell how penguins swim with their flippers. The other details are in only one text."},{"k":"c_two","x":[{"h":"Author 1","t":"A spider spins a web to catch insects. The sticky threads trap bugs that fly into them."},{"h":"Author 2","t":"Spiders make silk inside their bodies. Some spiders use silk to wrap up eggs, and others use it to build webs."}],"p":"What does Author 1 explain that Author 2 does not?","c":["how sticky threads trap bugs","where silk is made","how spiders wrap eggs","that spiders build webs"],"a":0,"w":"Only Author 1 tells how the sticky threads trap bugs. Both mention webs."},{"k":"c_images","x":"The tiny hummingbird zipped from flower to flower, its wings a green blur as it sipped sweet nectar.","p":"Which picture should you make in your mind?","c":["a small green bird moving fast between flowers","a big bird sitting still on a branch","a bird swimming in a lake","a bird sleeping in a nest"],"a":0,"w":"Tiny, zipped and green blur help you picture a small bird moving fast."},{"k":"c_images","x":"The camel plodded across the hot, sandy dunes as the sun beat down on its back.","p":"Which words help you picture where the camel is?","c":["hot, sandy dunes","the camel","plodded","its back"],"a":0,"w":"Hot, sandy dunes tells you the setting: the desert."},{"k":"c_images","x":"Thick gray fog rolled over the pond. The frog's bright green eyes peeked above the still water.","p":"Which colors should you picture?","c":["gray fog and a green frog","a blue sky and a yellow sun","red leaves and brown mud","white snow and black rocks"],"a":0,"w":"The words gray fog and bright green eyes paint the picture."}];const TOPICS=["Animal Adaptations","Ways Characters Shape Stories","Government for the People","Comparing Points of View","Advancements in Technology","Making Decisions","Communities: Then and Now","Weather and Climate","Spending Time and Money","Forces and Interactions"];const PROGRAMS={"bnat":{"n":"Benchmark Advance 2022 or 2026","short":"Benchmark 2022/2026","units":[{"topic":"Animal Adaptations","weeks":[{"P":["p_short","p_irreg"],"G":["g_plural","g_abstract"],"W":["w_topic","w_facts","w_end"],"C":["c_main","c_images","c_compare","c_two"],"V":["v_context"]}]},{"topic":"Ways Characters Shape Stories"},{"topic":"Government for the People"},{"topic":"Comparing Points of View"},{"topic":"Advancements in Technology"},{"topic":"Making Decisions"},{"topic":"Communities: Then and Now"},{"topic":"Weather and Climate"},{"topic":"Spending Time and Money"},{"topic":"Forces and Interactions"}]},"bfl":{"n":"Benchmark Advance Florida 2026","short":"Benchmark Florida 2026","units":[{"topic":"Animal Adaptations","weeks":[{"P":["p_short","p_irreg"],"G":["g_plural","g_prep"],"W":["w_topic","w_facts","w_end"],"C":["c_main","c_images","c_compare","c_two"],"V":["v_context"]}]},{"topic":"Ways Characters Shape Stories"},{"topic":"Government for the People"},{"topic":"Comparing Points of View"},{"topic":"Advancements in Technology"},{"topic":"Making Decisions"},{"topic":"Communities: Then and Now"},{"topic":"Weather and Climate"},{"topic":"Spending Time and Money"},{"topic":"Forces and Interactions"}]},"any":{"n":"Any curriculum (a typical grade 3 order)","short":"Grade 3 order","units":[{"topic":"Animal Adaptations","weeks":[{"P":["p_short","p_irreg"],"G":["g_plural","g_abstract"],"W":["w_topic","w_facts","w_end"],"C":["c_main","c_images","c_compare","c_two"],"V":["v_context"]}]},{"topic":"Ways Characters Shape Stories"},{"topic":"Government for the People"},{"topic":"Comparing Points of View"},{"topic":"Advancements in Technology"},{"topic":"Making Decisions"},{"topic":"Communities: Then and Now"},{"topic":"Weather and Climate"},{"topic":"Spending Time and Money"},{"topic":"Forces and Interactions"}]}};const COMING=[];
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
