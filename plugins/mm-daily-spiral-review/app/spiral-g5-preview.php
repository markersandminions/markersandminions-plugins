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
const GRADE=5;const STRANDS={"P":{"n":"Spelling & Phonics","icon":"🔤","c":"#77CDD0"},"G":{"n":"Grammar","icon":"✏️","c":"#FBEA81"},"W":{"n":"Writing","icon":"📝","c":"#F297AE"},"C":{"n":"Comprehension","icon":"📖","c":"#C9B8F0"},"V":{"n":"Vocabulary","icon":"🔍","c":"#A8DDA0"}};const SETS={"ccss":"Common Core","best":"Florida B.E.S.T.","teks":"Texas TEKS","own":"My own standards"};const STD={"p_short":{"n":"Short vowel syllables","ccss":["RF.5.3a","Use combined knowledge of all letter-sound correspondences, syllabication patterns, and morphology (e.g., roots and affixes) to read accurately unfamiliar multisyllabic words in context and out of context."],"best":["ELA.5.F.1.3a","Use knowledge of grade-appropriate phonics and word-analysis skills to decode words: a. Apply knowledge of all letter-sound correspondences, syllabication patterns, and morphology to read and write unfamiliar single-syllable and multisyllabic words in and out of context."],"teks":["5.2(B)(i)","Demonstrate and apply spelling knowledge by spelling multisyllabic words with closed syllables; open syllables; VCe syllables; vowel teams, including digraphs and diphthongs; r-controlled syllables; and final stable syllables."]},"g_tense":{"n":"Verb tense for times, sequences and conditions","ccss":["L.5.1c","Use verb tense to convey various times, sequences, states, and conditions."],"best":["ELA.5.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["5.11(D)","Edit drafts using standard English conventions."]},"g_shift":{"n":"Shifts in verb tense and number","ccss":["L.5.1d","Recognize and correct inappropriate shifts in verb tense."],"best":["ELA.5.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["5.11(D)","Edit drafts using standard English conventions."]},"g_conj":{"n":"Conjunctions and their function","ccss":["L.5.1a","Explain the function of conjunctions, prepositions, and interjections in general and their function in particular sentences."],"best":["ELA.5.C.3.1","Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."],"teks":["5.11(D)(i)","Edit drafts using standard English conventions, including complete simple and compound sentences with subject-verb agreement and avoidance of splices, run-ons, and fragments."]},"w_sources":{"n":"Gather information from sources","ccss":["W.5.8","Recall relevant information from experiences or gather relevant information from print and digital sources; summarize or paraphrase information in notes and finished work, and provide a list of sources."],"best":["ELA.5.C.4.1","Conduct research to answer a question, organizing information about the topic and using multiple reliable and valid sources."],"teks":["5.13(C)","Identify and gather relevant information from a variety of sources."]},"w_organize":{"n":"Plan and organize","ccss":["W.5.5","With guidance and support from peers and adults, develop and strengthen writing as needed by planning, revising, editing, rewriting, or trying a new approach."],"best":["ELA.5.C.1.5","Improve writing by planning, revising, and editing, with guidance and support from adults and feedback from peers."],"teks":["5.11(B)(i)","Develop drafts into a focused, structured, and coherent piece of writing by organizing with purposeful structure, including an introduction, transitions, and a conclusion."]},"c_askq":{"n":"Ask and answer questions","ccss":["RL.5.1","Quote accurately from a text when explaining what the text says explicitly and when drawing inferences from the text."],"best":["ELA.5.R.2.2","Explain how relevant details support the central idea(s), implied or explicit."],"teks":["5.6(B)","Generate questions about text before, during, and after reading to deepen understanding and gain information."]},"c_main":{"n":"Central ideas and relevant details","ccss":["RI.5.2","Determine two or more main ideas of a text and explain how they are supported by key details; summarize the text."],"best":["ELA.5.R.2.2","Explain how relevant details support the central idea(s), implied or explicit."],"teks":["5.9(D)(i)","Recognize characteristics and structures of informational text, including the central idea with supporting evidence."]},"c_relate":{"n":"Relationships between events, ideas and people","ccss":["RI.5.3","Explain the relationships or interactions between two or more individuals, events, ideas, or concepts in a historical, scientific, or technical text based on specific information in the text."],"best":["ELA.5.R.2.1","Explain how text structures and/or features contribute to the overall meaning of texts."],"teks":["5.9(D)(iii)","Recognize characteristics and structures of informational text, including organizational patterns such as logical order and order of importance."]},"c_structure":{"n":"Text structure","ccss":["RI.5.5","Compare and contrast the overall structure (e.g., chronology, comparison, cause/effect, problem/solution) of events, ideas, concepts, or information in two or more texts."],"best":["ELA.5.R.2.1","Explain how text structures and/or features contribute to the overall meaning of texts."],"teks":["5.10(B)","Analyze how the use of text structure contributes to the author's purpose."]},"c_features":{"n":"Text features","ccss":["RI.5.7","Draw on information from multiple print or digital sources, demonstrating the ability to locate an answer to a question quickly or to solve a problem efficiently."],"best":["ELA.5.R.2.1","Explain how text structures and/or features contribute to the overall meaning of texts."],"teks":["5.10(C)","Analyze the author's use of print and graphic features to achieve specific purposes."]},"c_multi":{"n":"Information from multiple sources","ccss":["RI.5.7","Draw on information from multiple print or digital sources, demonstrating the ability to locate an answer to a question quickly or to solve a problem efficiently."],"best":["ELA.5.C.4.1","Conduct research to answer a question, organizing information about the topic and using multiple reliable and valid sources."],"teks":["5.13(C)","Identify and gather relevant information from a variety of sources."]},"c_reasons":{"n":"Claims, reasons and evidence","ccss":["RI.5.8","Explain how an author uses reasons and evidence to support particular points in a text, identifying which reasons and evidence support which point(s)."],"best":["ELA.5.R.2.4","Track the development of an argument, identifying the specific claim(s), evidence, and reasoning."],"teks":["5.9(E)(ii)","Recognize characteristics and structures of argumentative text by explaining how the author has used facts for or against an argument."]},"c_authpov":{"n":"Author's point of view and purpose","ccss":["RI.5.6","Analyze multiple accounts of the same event or topic, noting important similarities and differences in the point of view they represent."],"best":["ELA.5.R.2.3","Analyze an author's purpose and/or perspective in an informational text."],"teks":["5.10(A)","Explain the author's purpose and message within a text."]},"v_domain":{"n":"Academic and domain specific words","ccss":["RI.5.4","Determine the meaning of general academic and domain-specific words and phrases in a text relevant to a grade 5 topic or subject area."],"best":["ELA.5.V.1.1","Use grade-level academic vocabulary appropriately in speaking and writing."],"teks":["5.3(B)","Use context within and beyond a sentence to determine the relevant meaning of unfamiliar words or multiple-meaning words."]},"v_roots":{"n":"Greek and Latin roots","ccss":["L.5.4b","Use common, grade-appropriate Greek and Latin affixes and roots as clues to the meaning of a word (e.g., photograph, photosynthesis)."],"best":["ELA.5.V.1.2","Apply knowledge of Greek and Latin roots and affixes, recognizing the connection between affixes and parts of speech, to determine the meaning of unfamiliar words in grade-level content."],"teks":["5.3(C)","Identify the meaning of and use words with affixes such as trans-, super-, -ive, and -logy and roots such as geo and photo."]}};const SKILLS={"p_short":{"s":"P","n":"Short vowel syllables","std":"p_short"},"g_tense":{"s":"G","n":"Verb tense for times, sequences and conditions","std":"g_tense"},"g_shift":{"s":"G","n":"Shifts in verb tense and number","std":"g_shift"},"g_conj":{"s":"G","n":"Conjunctions and their function","std":"g_conj"},"w_sources":{"s":"W","n":"Gather information from sources","std":"w_sources"},"w_organize":{"s":"W","n":"Plan and organize","std":"w_organize"},"c_askq":{"s":"C","n":"Ask and answer questions","std":"c_askq"},"c_main":{"s":"C","n":"Central ideas and relevant details","std":"c_main"},"c_relate":{"s":"C","n":"Relationships between events, ideas and people","std":"c_relate"},"c_structure":{"s":"C","n":"Text structure","std":"c_structure"},"c_features":{"s":"C","n":"Text features","std":"c_features"},"c_multi":{"s":"C","n":"Information from multiple sources","std":"c_multi"},"c_reasons":{"s":"C","n":"Claims, reasons and evidence","std":"c_reasons"},"c_authpov":{"s":"C","n":"Author's point of view and purpose","std":"c_authpov"},"v_domain":{"s":"V","n":"Academic and domain specific words","std":"v_domain"},"v_roots":{"s":"V","n":"Greek and Latin roots","std":"v_roots"}};const BANK=[{"k":"p_short","p":"Which word has short o in the first syllable?","c":["problem","program","notice","total"],"a":0,"w":"Prob is a closed syllable, so the o is short, as in hot. In program, notice and total, the o ends the syllable and says long o."},{"k":"p_short","p":"Which word has short a in the first syllable?","c":["planet","playful","paper","basin"],"a":0,"w":"Plan ends in a consonant, so the a is short, as in cat. Playful, paper and basin all have long a."},{"k":"p_short","p":"Which word correctly fills the blank?","x":"The ______ of our club ran the meeting.","c":["president","presedent","presidant","prezident"],"a":0,"w":"President is spelled pres, i, dent. The first syllable is closed, so the e is short, as in bed."},{"k":"p_short","p":"Which word has short u in the first syllable?","c":["public","pupil","music","humid"],"a":0,"w":"Pub is a closed syllable, so the u is short, as in cup. Pupil, music and humid start with long u."},{"k":"p_short","p":"How many syllables are in the word difficult?","c":["3","2","4","5"],"a":0,"w":"Difficult has three syllables: dif, fi, cult. Clap it out to check."},{"k":"g_tense","p":"Which verb best completes the sentence?","x":"If it rains tomorrow, we ______ the picnic indoors.","c":["will hold","held","had held","holding"],"a":0,"w":"The if part is about tomorrow, so the result needs the future tense: will hold."},{"k":"g_tense","p":"Which verb phrase best completes the sentence?","x":"If I had known about the test, I ______ harder.","c":["would have studied","will study","study","am studying"],"a":0,"w":"If I had known talks about the past and something that did not happen, so the result is would have studied."},{"k":"g_tense","p":"Which sentence uses verb tense correctly to show the order of events?","c":["After we finished lunch, we went outside.","After we finish lunch, we went outside.","After we will finish lunch, we went outside.","After we finishing lunch, we went outside."],"a":0,"w":"Both actions happened in the past, so both verbs are past tense: finished and went."},{"k":"g_tense","p":"What tense is the verb in this sentence?","x":"Next summer, my cousins will visit the coast.","c":["future","past","present","past perfect"],"a":0,"w":"Next summer has not happened yet. Will visit is the future tense."},{"k":"g_tense","p":"Which verb shows the action is happening at this moment?","x":"Right now, the puppy ______ in the sun.","c":["is sleeping","slept","will sleep","had slept"],"a":0,"w":"Right now tells us the action is going on at this moment, so is sleeping fits."},{"k":"g_shift","p":"Which sentence has an incorrect shift in verb tense?","c":["Jake opened the door and runs outside.","Jake opened the door and ran outside.","Jake opens the door and runs outside.","Jake will open the door and run outside."],"a":0,"w":"Opened is past tense, but runs is present tense. The verbs should match, like opened and ran."},{"k":"g_shift","p":"Which verb should replace jumps to keep the tense the same?","x":"The frog sat on a lily pad and then jumps into the pond.","c":["jumped","jumping","will jump","is jumping"],"a":0,"w":"Sat is past tense, so the second verb should be past tense too: jumped."},{"k":"g_shift","p":"Which verb shifts tense incorrectly?","x":"Last weekend, my family went camping. We set up a tent by the lake. At night, we roast marshmallows over the fire.","c":["roast","went","set","camping"],"a":0,"w":"The paragraph tells about last weekend in the past tense. Roast should be roasted."},{"k":"g_shift","p":"Which sentence keeps the number the same?","c":["The dogs wagged their tails.","The dogs wagged its tail.","The dog wagged their tails.","The dogs wags their tails."],"a":0,"w":"Dogs is plural, so the plural pronoun their and the plural noun tails match it."},{"k":"g_shift","p":"Which sentence correctly fixes the shift in tense?","x":"The breeze blows hard, and the trees bent.","c":["The breeze blew hard, and the trees bent.","The breeze blew hard, and the trees bends.","The breeze blowing hard, and the trees bent.","The breeze blows hard, and the trees bended."],"a":0,"w":"Blew and bent are both past tense, so the verbs now match."},{"k":"g_conj","p":"Which coordinating conjunction best completes the sentence?","x":"I wanted to go swimming, ______ the pool was closed.","c":["but","so","or","for"],"a":0,"w":"But shows contrast: wanting to swim versus the pool being closed."},{"k":"g_conj","p":"Which conjunction shows a result?","x":"It started to rain, ______ we went inside.","c":["so","nor","yet","or"],"a":0,"w":"So shows a result. Because it started to rain, we went inside."},{"k":"g_conj","p":"Tap the coordinating conjunction.","t":"tap","c":["Would","you","like","apples","or","grapes","with","lunch?"],"a":4,"w":"Or is a coordinating conjunction. It joins apples and grapes to show a choice."},{"k":"g_conj","p":"What does the conjunction and join in this sentence?","x":"Dad and Uncle Ray fixed the fence.","c":["two nouns","two verbs","two sentences","two adjectives"],"a":0,"w":"And joins Dad and Uncle Ray. Both are nouns that name who fixed the fence."},{"k":"g_conj","p":"Which sentence uses a conjunction to join two independent clauses?","c":["Kim likes soccer, but her brother likes chess.","Kim and her brother like games.","Kim likes soccer and chess.","Kim runs and kicks the ball."],"a":0,"w":"Kim likes soccer and her brother likes chess can each stand alone. But joins these two independent clauses."},{"k":"w_sources","p":"Which note best paraphrases this source sentence?","x":"Source: Honeybees perform a waggle dance to tell other bees where to find flowers.","c":["Bees do a dance that shows other bees where flowers are.","Honeybees perform a waggle dance to tell other bees where to find flowers.","Bees make honey inside a hive all summer long.","Flowers come in many colors that bees enjoy."],"a":0,"w":"A paraphrase keeps the same idea in new words. The second choice copies the source, and the others change the fact."},{"k":"w_sources","p":"Which sentence is the best summary of this paragraph?","x":"Beavers cut down trees with their strong teeth. They stack branches, mud and rocks across a stream to build a dam. Water backs up behind the dam and forms a pond. The deep water helps protect beavers from predators.","c":["Beavers build dams that create ponds where they can stay safe.","Beavers have orange front teeth.","Beavers cut down trees with their teeth.","Some other animals live in beaver ponds."],"a":0,"w":"A summary tells the main idea in a few words. The other choices name only one small detail."},{"k":"w_sources","p":"Mia is researching how tornadoes form. Which source should she check first?","c":["a weather science book with a chapter on storms","a novel about a girl who loves the rain","a cookbook with warm soup recipes","a travel guide to sunny beaches"],"a":0,"w":"A weather science book is written to explain how storms form, so it fits her topic."},{"k":"w_sources","p":"Which detail from this video would belong in notes about how dolphins communicate?","x":"A nature video explains: Dolphins make clicks and whistles to signal each other. They breathe air. They live in groups called pods and swim in oceans around the world.","c":["Dolphins make clicks and whistles to signal each other.","Dolphins can swim in warm and cool oceans.","Dolphins are mammals, so they breathe air.","Dolphins often swim in groups called pods."],"a":0,"w":"Only the clicks and whistles tell how dolphins send messages to each other. The other facts are true but off topic."},{"k":"w_sources","p":"What is the main difference between summarizing and paraphrasing?","c":["A summary is shorter and gives only the main ideas.","A summary copies the author's exact words.","A paraphrase leaves out the most important idea.","A paraphrase is always longer than the source."],"a":0,"w":"A summary shrinks a whole passage down to its main ideas. A paraphrase retells one part in your own words."},{"k":"w_organize","p":"Which text structure fits best for an essay about why a river flooded and what happened next?","c":["cause and effect","compare and contrast","description","problem and solution"],"a":0,"w":"The essay tells why something happened and its results, which is cause and effect."},{"k":"w_organize","p":"How is this mentor paragraph organized?","x":"Frogs and toads are both amphibians that lay eggs. However, frogs usually have smooth, damp skin, while toads usually have dry, bumpy skin. Frogs have long legs for jumping, but toads have shorter legs for hopping.","c":["compare and contrast","sequence","cause and effect","problem and solution"],"a":0,"w":"The paragraph tells how frogs and toads are alike and different."},{"k":"w_organize","p":"Which note belongs in a group called \"Homes\" for a report on bats?","c":["Many bats rest in caves during the day.","Most bats eat insects.","Baby bats are called pups.","Bats use echolocation to find food."],"a":0,"w":"Caves are where bats rest, so that note belongs in the Homes group."},{"k":"w_organize","p":"Which note does NOT belong in the group \"What Polar Bears Eat\"?","c":["Polar bears have black skin under their fur.","Polar bears hunt seals.","Polar bears wait by holes in the ice for seals.","Polar bears sometimes eat bird eggs."],"a":0,"w":"Skin color is about the bear's body, not its food."},{"k":"w_organize","p":"What is the best order for these paragraphs in an essay about a plant's life cycle?","c":["seed, sprout, adult plant, flowers and new seeds","flowers and new seeds, seed, sprout, adult plant","adult plant, seed, flowers and new seeds, sprout","sprout, flowers and new seeds, seed, adult plant"],"a":0,"w":"A life cycle essay works best in time order, from seed to a plant that makes new seeds."},{"k":"c_askq","p":"A reader asks, \"Why is an octopus's blood blue?\" Which detail from the text answers the question?","x":"An octopus has three hearts. Two of them pump blood through the gills, where it picks up oxygen. The third heart pumps blood to the rest of the body. Octopus blood is blue because it uses copper to carry oxygen. Human blood uses iron instead, which makes it red.","c":["\"Octopus blood is blue because it uses copper to carry oxygen.\"","\"An octopus has three hearts.\"","\"The third heart pumps blood to the rest of the body.\"","\"Human blood uses iron instead, which makes it red.\""],"a":0,"w":"The text says the blood is blue because it uses copper to carry oxygen. That sentence answers why."},{"k":"c_askq","p":"Which question can be answered using details from the story?","x":"Priya planted sunflower seeds along the fence in May. Every morning before school, she watered them with a dented green can. By August, the flowers stood taller than her dad. Priya saved the seeds from the biggest flower in a paper envelope marked \"Next Year.\"","c":["What did Priya do with the seeds from the biggest flower?","Why did Priya choose sunflowers instead of roses?","How many sunflowers grew along the fence?","Where did Priya buy the first seeds?"],"a":0,"w":"The last sentence tells that Priya saved the seeds in an envelope. The other questions are never answered."},{"k":"c_askq","p":"Which question would be most helpful to ask BEFORE reading this article?","x":"Title: Life on the Oregon Trail\nHeadings:\nPacking the Wagon\nDangers Along the Way\nArriving in the West","c":["What challenges did families face on the trip west?","What is the capital of Oregon today?","How do you build a wagon wheel?","Who won the last wagon race?"],"a":0,"w":"The headings show the article is about the journey and its dangers, so this question fits what the article will answer."},{"k":"c_askq","p":"Which question would a careful reader most likely ask WHILE reading this part?","x":"Marco's team was losing by one point with ten seconds left. Coach called a time out and whispered something to Marco. Marco nodded, but his hands were shaking. He looked up at the stands where his grandmother sat holding a sign with his name on it.","c":["What did the coach tell Marco to do?","What color is the gym floor?","How long has the school had a team?","What did Marco eat before the game?"],"a":0,"w":"The coach's whisper is a mystery at an exciting moment. Good questions focus on important details that affect what happens next."},{"k":"c_askq","p":"A student asks, \"Why did the Pony Express stop running?\" Which answer is supported by the text?","x":"The Pony Express began in April 1860. Riders carried mail on horseback between Missouri and California, changing to fresh horses at stations along the route. The trip took about ten days. In October 1861, a telegraph line across the country was finished. Messages could now travel in minutes, and the Pony Express soon ended.","c":["A telegraph line could send messages in minutes.","The riders ran out of fresh horses.","The trip from Missouri took too many months.","California stopped sending mail east."],"a":0,"w":"The text explains that once the telegraph line was finished, messages traveled in minutes, and the Pony Express ended."},{"k":"c_main","p":"Which TWO central ideas does this passage explain?","x":"Beavers are expert builders. They cut down trees with their strong front teeth and pile up sticks, mud and stones to build dams across streams.\n\nThese dams change the land around them. The water behind a dam spreads out into a pond. Ducks, frogs, fish and moose come to use the new wetland.","c":["Beavers build dams, and the dams create homes for other animals.","Beavers have teeth, and moose like to swim.","Streams are cold, and ponds are warm.","Ducks build nests, and frogs eat insects."],"a":0,"w":"The first paragraph is about how beavers build. The second is about how dams make wetlands for other animals."},{"k":"c_main","p":"The central idea is not stated directly. Which sentence states it best?","x":"Coral reefs cover less than one percent of the ocean floor. Yet scientists estimate that about a quarter of all ocean species depend on reefs at some point in their lives. Fish hide in coral cracks, sea turtles feed there, and tiny shrimp clean larger fish.","c":["Coral reefs are home to a large share of ocean life.","Sea turtles travel to coral reefs to find food.","Coral reefs take up a very small part of the ocean.","Tiny shrimp clean the larger fish that live nearby."],"a":0,"w":"All the details show how many creatures use reefs. The other choices are single details, not the central idea."},{"k":"c_main","p":"Which detail best supports the central idea that Benjamin Franklin helped build the new nation?","x":"Benjamin Franklin was a curious inventor. He invented the lightning rod, which protects buildings during storms, and a stove that heated rooms better.\n\nFranklin was also an important leader. He helped write the Declaration of Independence and signed it in 1776. Later, he traveled to France to ask for help in the war against Britain.","c":["He signed the Declaration of Independence in 1776.","He invented the lightning rod.","He made a stove that heated rooms better.","He was very curious about storms."],"a":0,"w":"Signing the Declaration is part of building the nation. The inventions support the other central idea, that he was an inventor."},{"k":"c_main","p":"What are the two central ideas of this passage?","x":"Bats are helpful to people. Many bats eat huge numbers of insects, including ones that harm crops. Some bats pollinate plants, such as agave, by carrying pollen from flower to flower.\n\nSadly, many bats are in trouble. Some lose their homes when old trees and caves are disturbed. A disease called white nose syndrome has killed millions of bats in North America.","c":["Bats help people, and many bats face dangers.","Bats sleep in caves, and bats can fly.","Bats eat insects, and agave is a plant.","Bats are scary, and people should avoid them."],"a":0,"w":"Paragraph one explains how bats help. Paragraph two explains the dangers they face. Each paragraph has its own central idea."},{"k":"c_main","p":"Which central idea do these details support?","x":"Recycling one aluminum can saves energy, because making a can from old metal uses far less energy than making one from raw materials. Recycled paper means fewer trees are cut down. Recycling glass and plastic also keeps them out of landfills.","c":["Recycling helps protect the environment.","Aluminum cans are made of metal.","Landfills are very large.","Paper is made from trees."],"a":0,"w":"Each detail shows a way recycling saves energy, trees or landfill space. Together they support the idea that recycling helps the environment."},{"k":"c_relate","p":"What caused the colonists to dump tea into Boston Harbor?","x":"In the 1760s and 1770s, Britain placed taxes on goods sold in the American colonies, including tea. Many colonists were angry, because they had no representatives in the British government who could vote on the taxes. In December 1773, a group of colonists boarded ships in Boston Harbor and dumped crates of tea into the water.","c":["They were angry about being taxed without having a vote.","They wanted to make the harbor water taste better.","The tea had gone bad on the ships.","Britain told them to throw the tea away."],"a":0,"w":"The text says colonists were angry about taxes they had no vote on. That anger led to the Boston Tea Party."},{"k":"c_relate","p":"How are the two events connected?","x":"When the moon passes directly between Earth and the sun, it blocks the sun's light. People in the moon's shadow see the sky grow dark during the day. This is called a solar eclipse.","c":["The moon blocking the sun causes the sky to grow dark.","The sky growing dark causes the moon to move.","The two events happen on different days.","The sun blocks the moon's light."],"a":0,"w":"This is cause and effect. The moon blocking the sun is the cause, and the dark sky is the effect."},{"k":"c_relate","p":"What problem did the invention of the cotton gin solve?","x":"Before 1793, cleaning seeds out of cotton by hand was slow work. One worker might clean only a pound or so in a day. Eli Whitney's cotton gin used a turning drum with wire teeth to pull cotton fibers away from the seeds. It cleaned cotton many times faster.","c":["Removing seeds from cotton by hand took too long.","Cotton plants did not grow well.","There was no way to sew cotton cloth.","Cotton seeds could not be planted."],"a":0,"w":"The problem was slow hand cleaning. The cotton gin solved it by pulling fibers away from seeds much faster."},{"k":"c_relate","p":"How did the ideas of Thomas Edison's team and Lewis Latimer connect?","x":"In 1879, Thomas Edison's team made a light bulb that glowed for many hours. Its thin filament, the part that glows, still burned out too soon. A few years later, inventor Lewis Latimer found a better way to make carbon filaments, so bulbs lasted longer and cost less.","c":["Latimer improved on the earlier bulb so it lasted longer.","Latimer invented the first light bulb before Edison.","Edison's team stopped Latimer's work.","Their ideas had nothing to do with each other."],"a":0,"w":"Edison's team made a working bulb, and Latimer built on that work by improving the filament."},{"k":"c_relate","p":"What happened AFTER the Louisiana Purchase?","x":"In 1803, the United States bought a huge area of land from France. This was called the Louisiana Purchase, and it about doubled the size of the country. The next year, President Thomas Jefferson sent Lewis and Clark to explore the new land.","c":["Lewis and Clark set out to explore the new land.","The United States became half its size.","France bought the land back.","Jefferson was elected for the first time."],"a":0,"w":"The order of events is the purchase in 1803, then the trip the next year. The exploration came after the purchase."},{"k":"c_structure","p":"Which text structure does the author use?","x":"Alligators and crocodiles look alike, but they have differences. An alligator has a wide, U shaped snout. A crocodile has a narrower, V shaped snout. Alligators mostly live in fresh water. Many crocodiles can live in salt water. Both are reptiles that lay eggs.","c":["compare and contrast","chronology (time order)","problem and solution","cause and effect"],"a":0,"w":"The author tells how alligators and crocodiles are alike and different. That is compare and contrast."},{"k":"c_structure","p":"How is this passage organized?","x":"In 1915, Bessie Coleman moved to Chicago. Because no flight school in the United States would accept her, she learned French and went to France. In 1921, she earned her pilot's license. Over the next few years, she performed daring air shows across the country.","c":["in time order, following events in Bessie Coleman's life","by comparing Bessie Coleman with another pilot","by describing the parts of an airplane","by listing problems that happened at air shows"],"a":0,"w":"Dates like 1915 and 1921 and words like over the next few years show the events are told in time order."},{"k":"c_structure","p":"Which signal words show that the passage uses cause and effect?","x":"Heavy rain fell for three days. As a result, the river rose over its banks. Because the water covered the roads, the school buses could not run. Therefore, schools were closed on Friday.","c":["as a result, because, therefore","heavy, three, Friday","fell, rose, run","river, roads, school"],"a":0,"w":"As a result, because and therefore are signal words that connect causes to their effects."},{"k":"c_structure","p":"What is the overall structure of this passage?","x":"Many schools throw away a lot of food at lunch. Students take food they don't want, and it ends up in the trash. Some schools have started share tables. Students can place unopened food, like a sealed milk or a whole apple, on the table for others to take.","c":["problem and solution","compare and contrast","chronology","description"],"a":0,"w":"The passage names a problem, wasted food, and then explains a solution, share tables."},{"k":"c_structure","p":"How does the description structure help the reader?","x":"The giant sequoia is one of the largest trees on Earth. Its reddish bark can be more than a foot thick. Its trunk can be wider than a car is long. Some giant sequoias are thousands of years old and taller than a 20 story building.","c":["It gives many details that help the reader picture the tree.","It explains the steps for planting a tree.","It tells how one tree is different from another.","It explains a problem and how to solve it."],"a":0,"w":"A description structure piles up details about one topic. These details help readers picture how huge the sequoia is."},{"k":"c_features","p":"How does the caption add to the meaning of the article?","x":"The article explains that hermit crabs do not grow their own shells. A photo shows a small crab partly inside a spiral snail shell.\n\nCaption: As a hermit crab grows, it must find a bigger empty shell and move in.","c":["It explains that the crab must move to new shells as it grows.","It tells the reader the crab's name.","It shows what the crab eats.","It gives the author's opinion of crabs."],"a":0,"w":"The caption adds a new fact: hermit crabs move to bigger shells as they grow. This helps explain the photo."},{"k":"c_features","p":"Which heading would fit BEST above this section?","x":"Monarch caterpillars eat only milkweed leaves. Milkweed has a bitter juice that is poisonous to many animals. The caterpillars store this poison in their bodies, so birds that try to eat them often get sick and learn to stay away.","c":["How Milkweed Protects Monarchs","How to Plant a Garden","The Life of a Bird","Why Leaves Change Color"],"a":0,"w":"The section explains how the milkweed poison keeps birds away from monarchs. This heading tells the reader exactly that."},{"k":"c_features","p":"According to the time line, how many years passed between the first telephone call and the first radio message across the Atlantic?","x":"Time line: Sending Messages\n1844: First long distance telegraph message, from Washington, D.C., to Baltimore\n1876: First telephone call\n1901: First radio signal sent across the Atlantic Ocean","c":["25 years","32 years","57 years","15 years"],"a":0,"w":"The first telephone call was in 1876 and the radio signal was in 1901. 1901 minus 1876 equals 25 years."},{"k":"c_features","p":"What does the sidebar add to the article?","x":"Article: The article explains how tornadoes form when warm, moist air meets cool, dry air.\n\nSidebar: Stay Safe! If a tornado warning is issued, go to a basement or an inside room without windows on the lowest floor.","c":["safety tips that are not in the main article","the date of the biggest tornado","the same facts as the main article","the author's favorite type of weather"],"a":0,"w":"A sidebar gives extra information. This one adds safety tips, while the main article explains how tornadoes form."},{"k":"c_features","p":"Which information can a reader learn ONLY from the bar graph?","x":"Text: Students at Oak Hill School voted for a new class pet.\n\nBar graph: Class Pet Votes\nFish: 12 votes\nHamster: 25 votes\nTurtle: 18 votes\nRabbit: 9 votes","c":["The hamster got the most votes.","Students voted for a class pet.","The school is called Oak Hill.","The vote took place at a school."],"a":0,"w":"The text only says students voted. The graph shows the results, including that hamster won with 25 votes."},{"k":"c_multi","p":"A student wants to know quickly which month had the most rain. Which source should she use?","x":"Source A: An article about how clouds form\nSource B: A bar graph showing inches of rain each month this year\nSource C: A poem about a rainy day\nSource D: A story about a girl who loves puddles","c":["Source B","Source A","Source C","Source D"],"a":0,"w":"A bar graph of monthly rain lets you compare months at a glance to find the one with the most rain."},{"k":"c_multi","p":"Use both sources. Which state has the larger population AND the larger area?","x":"Source 1: Population Chart (2020 Census)\nTexas: about 29 million people\nFlorida: about 22 million people\n\nSource 2: Encyclopedia entry\nTexas covers about 268,000 square miles. Florida covers about 66,000 square miles.","c":["Texas","Florida","They have the same area.","The sources do not say."],"a":0,"w":"Source 1 shows Texas has more people. Source 2 shows Texas also has more area. Both sources point to Texas."},{"k":"c_multi","p":"Which source would MOST quickly tell a student when the first person walked on the moon?","x":"Source A: A time line titled Space Exploration Milestones\nSource B: A diagram of a rocket's parts\nSource C: A map of the night sky\nSource D: A recipe for astronaut ice cream","c":["Source A","Source B","Source C","Source D"],"a":0,"w":"A time line lists important events with dates, so it would quickly show when the first moon walk happened."},{"k":"c_multi","p":"Use the website and the chart. On which day can the class visit the museum's animal show?","x":"Website: The City Science Museum is open Tuesday through Sunday. It is closed Mondays.\n\nChart: Animal Show Schedule\nMonday: 10:00\nWednesday: 1:00\nSaturday: 11:00","c":["Wednesday or Saturday","Monday only","Tuesday or Sunday","Monday or Wednesday"],"a":0,"w":"The chart lists shows on Monday, Wednesday and Saturday, but the website says the museum is closed Mondays."},{"k":"c_multi","p":"A student is researching how long different animals can live. Which TWO sources would be most useful?","x":"Source A: A chart titled Life Spans of Zoo Animals\nSource B: A science website article called How Long Do Animals Live?\nSource C: A comic about a talking giraffe\nSource D: A map of zoos in the United States","c":["Source A and Source B","Source A and Source C","Source C and Source D","Source B and Source D"],"a":0,"w":"Both the chart and the article are about how long animals live. The comic and the map do not give that information."},{"k":"c_reasons","p":"What is the author's main claim?","x":"Our school should have a garden. A garden would let students learn science outside, watching how plants grow. It would also give the cafeteria fresh vegetables. Studies have found that students who grow vegetables are often more willing to try eating them.","c":["The school should have a garden.","Plants need sunlight.","The cafeteria serves lunch.","Science is the best subject."],"a":0,"w":"The first sentence states the claim. The other sentences give reasons that support it."},{"k":"c_reasons","p":"Which reason supports the claim that recess should be longer?","x":"Claim: Recess should be longer at our school.","c":["Time to run and play can help students focus better in class.","Our school has a big parking lot next to the playground.","Some students ride the bus to school each morning.","The lunchroom has round tables that seat eight students."],"a":0,"w":"This reason explains how longer recess would help students. The other choices do not connect to the claim."},{"k":"c_reasons","p":"Which piece of evidence supports the author's point about bicycles?","x":"Point: Riding a bike to school is good for the environment.","c":["Bikes do not burn gas, so they do not release exhaust into the air.","Bikes come in many colors, and some have baskets on the front.","Some families like to ride bikes together while on vacation.","Bike helmets can feel hot and uncomfortable in the summer."],"a":0,"w":"The point is about the environment. No exhaust from bikes is evidence that supports that point."},{"k":"c_reasons","p":"Which sentence from the passage gives a reason, NOT evidence?","x":"(1) Every town should have a public library. (2) Libraries give everyone a chance to learn, even people who cannot afford books. (3) In one town, the library lent out more than 50,000 books last year. (4) The library also offered 200 free classes.","c":["Sentence 2","Sentence 1","Sentence 3","Sentence 4"],"a":0,"w":"Sentence 2 gives a reason why libraries matter. Sentences 3 and 4 give facts and numbers as evidence. Sentence 1 is the claim."},{"k":"c_reasons","p":"Which point does this evidence support?","x":"Evidence: A study found that students who ate breakfast scored higher on morning tests than students who skipped it.","c":["Eating breakfast can help students do well in school.","Students should eat dinner earlier.","Morning tests are too hard.","Breakfast foods should cost less."],"a":0,"w":"The study connects eating breakfast with better test scores, which supports the point that breakfast helps students."},{"k":"c_authpov","p":"What is the author's main purpose?","x":"Have you ever wondered how a seed knows which way is up? Seeds can sense gravity. Even if a seed is planted upside down, its root will turn and grow downward, and its shoot will curve and grow up toward the light.","c":["to inform readers about how seeds grow","to persuade readers to plant a garden","to entertain readers with a funny story","to teach readers how to cook seeds"],"a":0,"w":"The author gives facts about how seeds sense gravity and grow. The purpose is to inform."},{"k":"c_authpov","p":"What is the author's point of view about zoos?","x":"Good zoos do much more than show animals. They help protect animals in danger of disappearing. Some zoos raise endangered animals and release them into the wild. Zoos also teach millions of visitors each year why wildlife matters.","c":["The author thinks good zoos do important work.","The author thinks all zoos should shut down.","The author thinks zoos are boring.","The author does not have an opinion."],"a":0,"w":"Words like do much more and help protect show the author believes good zoos are valuable."},{"k":"c_authpov","p":"How do the two authors' points of view differ?","x":[{"h":"Author 1","t":"Homework helps students practice what they learned. It builds good habits and shows families what their children are studying."},{"h":"Author 2","t":"Too much homework leaves students tired. After a long school day, kids need time to play, rest and be with their families."}],"c":["Author 1 sees homework as helpful, while Author 2 worries about too much homework.","Both authors think that homework should be banned from all schools.","Both authors think that students should get more homework each night.","Author 2 likes homework more than Author 1 does, but for other reasons."],"a":0,"w":"Author 1 lists benefits of homework. Author 2 points out problems with too much of it. Their views differ."},{"k":"c_authpov","p":"Which word or phrase from the text best shows the author's point of view?","x":"The old train station has stood downtown for over 100 years. Now the city plans to knock it down for a parking lot. Losing this treasure would be a terrible mistake. The building could become a museum or a library instead.","c":["\"a terrible mistake\"","\"over 100 years\"","\"downtown\"","\"a parking lot\""],"a":0,"w":"Calling it a terrible mistake shows the author strongly wants to save the station. The other phrases are facts."},{"k":"c_authpov","p":"Why did the author most likely write this passage?","x":"Washing your hands is one of the best ways to stop germs from spreading. Wet your hands, scrub with soap for at least 20 seconds, and rinse well. So the next time you sneeze or come in from recess, head to the sink!","c":["to persuade readers to wash their hands","to tell a story about a sneezing boy","to describe what germs look like","to explain the history of soap"],"a":0,"w":"The author gives reasons and directions and ends with a call to action. That shows a purpose to persuade."},{"k":"v_domain","p":"What is photosynthesis?","x":"Plants make their own food through photosynthesis. They use sunlight, water, and carbon dioxide to make sugar.","c":["the way plants make food using sunlight","the way animals hunt for food","the way rain falls from clouds","the way seeds travel in the wind"],"a":0,"w":"The second sentence explains it. Plants use sunlight, water, and carbon dioxide to make their own food."},{"k":"v_domain","p":"In this passage, what does supply mean?","x":"In summer, farms grow many strawberries. When the supply of strawberries is high, prices at the store often drop.","c":["the amount of a product that is available","the price a store charges","a list of things to buy","the money a farmer saves"],"a":0,"w":"When there are many strawberries, the supply is high. Supply is how much of something is available."},{"k":"v_domain","p":"What does migrated mean in this sentence?","x":"In 1849, thousands of people migrated to California, moving there in search of gold.","c":["moved from one place to another","dug for buried treasure","built new houses","stayed in one place"],"a":0,"w":"The sentence says the people moved to California. To migrate means to move from one place to another."},{"k":"v_domain","p":"Use the glossary entry. What happened to the land?","x":"Over many thousands of years, erosion carved a deep canyon into the land.\n\nGlossary: erosion (noun) the wearing away of rock or soil by wind, water, or ice","c":["Rock and soil were slowly worn away.","New rocks grew out of the ground.","Snow piled up on the mountains.","Farmers planted crops in the valley."],"a":0,"w":"The glossary says erosion is the wearing away of rock or soil. Over time, that made a canyon."},{"k":"v_domain","p":"Use the caption. What is a rain gauge?","x":"Caption under a photo: A volunteer measures the week's rainfall with a rain gauge.","c":["a tool that measures how much rain falls","a coat that keeps people dry","a map that shows where storms are","a pipe that carries rain off a roof"],"a":0,"w":"The caption says the volunteer measures rainfall with a rain gauge. So it is a tool for measuring rain."},{"k":"v_roots","p":"The Latin root agri means \"field.\" What does agriculture mean?","x":"In the valley, agriculture is the main way people earn money. Most families grow corn and beans.","c":["farming the land","studying old rocks","building new roads","making clothing"],"a":0,"w":"Agri means field. Agriculture is the work of using fields to grow crops and raise animals."},{"k":"v_roots","p":"The Latin root dom comes from domus, which means \"house.\" What does domesticate mean?","x":"Long ago, people began to domesticate wild goats so the goats would live near their homes.","c":["to tame animals so they live with people","to build a house out of stone","to hunt wild animals in the forest","to move animals far away from people"],"a":0,"w":"Domus means house. To domesticate an animal is to tame it so it can live near people's homes."},{"k":"v_roots","p":"Cultivate comes from a Latin word meaning \"to till the soil.\" What does Grandpa do?","x":"Every spring, Grandpa cultivates tomatoes and peppers in his backyard garden.","c":["He grows and cares for plants.","He sells vegetables at a store.","He cooks tomatoes for dinner.","He paints pictures of gardens."],"a":0,"w":"Cultivate comes from a word about working the soil. Grandpa grows and takes care of his tomatoes."},{"k":"v_roots","p":"The words inspect, spectator, and spectacles share the Latin root spect. What does spect mean?","c":["look","carry","break","write"],"a":0,"w":"To inspect is to look closely, a spectator looks on, and spectacles help you look. Spect means look."},{"k":"v_roots","p":"The Greek root therm means \"heat.\" What are thermal jackets made to do?","x":"On the snowy hike, our thermal jackets kept us comfortable all day.","c":["hold in warmth","keep out water","glow in the dark","stay very light"],"a":0,"w":"Therm means heat. Thermal jackets are made to hold in body heat and keep you warm."}];const TOPICS=["","","","","","","","","",""];const PROGRAMS={"bnat":{"n":"Benchmark Advance 2022 or 2026","short":"Benchmark 2022/2026","units":[{"topic":"","weeks":[{"P":["p_short"],"G":["g_tense","g_conj"],"W":["w_sources","w_organize"],"C":["c_askq","c_main","c_relate","c_multi","c_authpov"],"V":["v_domain"]}]},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""}]},"bfl":{"n":"Benchmark Advance Florida 2026","short":"Benchmark Florida 2026","units":[{"topic":"","weeks":[{"P":["p_short"],"G":["g_shift","g_conj"],"W":["w_sources","w_organize"],"C":["c_askq","c_main","c_structure","c_features","c_reasons"],"V":["v_roots"]}]},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""}]},"any":{"n":"Any curriculum (a typical grade 5 order)","short":"Grade 5 order","units":[{"topic":"","weeks":[{"P":["p_short"],"G":["g_tense","g_conj"],"W":["w_sources","w_organize"],"C":["c_askq","c_main","c_relate","c_multi","c_authpov"],"V":["v_domain"]}]},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""},{"topic":""}]}};const COMING=[];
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
