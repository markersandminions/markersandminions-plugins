<?php defined("ABSPATH")||exit; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pacing Planner · Markers and Minions</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--teal:#77CDD0;--deep:#397E83;--pink:#ED758A;--pink2:#F297AE;--yellow:#FBEA81;--lav:#C9B8F0;--mint:#A8DDA0;--ink:#1f2a2b;--soft:#5d6a6b;--bg:#F6FBFB;--card:#fff;--line:#E2E8E8;--ui:"Outfit",system-ui,sans-serif;--body:"Outfit",system-ui,sans-serif}
*{box-sizing:border-box}
html,body{margin:0;background:var(--bg);color:var(--ink);font-family:var(--body);font-size:15px}
button,input,select,textarea{font:inherit;color:inherit}
h1,h2,h3{font-family:var(--ui);margin:0}
.top{background:#fff;border-bottom:1px solid var(--line);padding:14px 22px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;position:sticky;top:0;z-index:20}
.logo{width:42px;height:42px;border-radius:12px;background:var(--teal);display:grid;place-items:center;font-size:22px}
.top h1{font-size:24px;font-weight:700}
.top .sub{color:var(--soft);font-size:13px}
.top .sp{flex:1}
.tpnav{display:flex;gap:6px;flex-wrap:wrap;padding-right:6px;margin-right:2px;border-right:1px solid var(--line)}
.tpnav a{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:inherit;text-decoration:none;padding:7px 12px;border-radius:999px;border:1.5px solid var(--line);background:#fff}
.tpnav a:hover{border-color:#397E83;color:#397E83}
@media (max-width:720px){.tpnav{border-right:0;padding-right:0;width:100%}}
.btn{text-decoration:none;border:0;border-radius:999px;padding:9px 16px;background:#E4F5F5;color:var(--deep);font-weight:600;cursor:pointer;font-family:var(--ui);font-size:15px;display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
.btn:hover{filter:brightness(.96)}
.btn.main{background:var(--pink);color:#fff}
.btn.dark{background:var(--deep);color:#fff}
.btn.ghost{background:transparent;border:1.5px solid var(--line)}
.btn.sm{padding:6px 12px;font-size:13px}
.btn[disabled]{opacity:.45;cursor:not-allowed}
.wrap{max-width:1180px;margin:0 auto;padding:18px 22px 60px}
.banner{border-radius:18px;padding:16px 20px;margin-bottom:16px;background:linear-gradient(135deg,#E4F5F5,#FDEBEF);display:flex;gap:14px;align-items:center;flex-wrap:wrap}
.banner b{font-family:var(--ui);font-size:18px}
.banner .sp{flex:1}
.setup{background:#fff;border:1px solid var(--line);border-radius:18px;padding:16px 18px;margin-bottom:16px;display:flex;flex-wrap:wrap;gap:18px 26px;align-items:flex-end}
.field label{display:block;font-size:12px;font-weight:600;color:var(--soft);margin-bottom:5px;text-transform:uppercase;letter-spacing:.04em}
.step{display:flex;align-items:center;border:1.5px solid var(--line);border-radius:999px;overflow:hidden;background:#fff}
.step button{border:0;background:#fff;width:34px;height:36px;font-size:18px;cursor:pointer;color:var(--deep)}
.step input{width:54px;border:0;text-align:center;font-weight:600;font-family:var(--ui);font-size:17px;outline:0}
.strandmins{display:flex;gap:8px;flex-wrap:wrap}
.chip{display:inline-flex;align-items:center;gap:6px;border-radius:999px;padding:5px 6px 5px 12px;font-size:13px;font-weight:600}
.chip input{width:44px;border:0;border-radius:999px;padding:3px 4px;text-align:center;font-weight:600;background:rgba(255,255,255,.75)}
.tabs{display:flex;gap:6px;margin:0 0 14px;flex-wrap:wrap}
.tab{border:0;background:transparent;padding:9px 16px;border-radius:999px;font-family:var(--ui);font-weight:600;font-size:16px;color:var(--soft);cursor:pointer}
.tab.on{background:var(--deep);color:#fff}
.summary{background:#fff;border:1px solid var(--line);border-left:6px solid var(--teal);border-radius:14px;padding:12px 16px;margin-bottom:14px;line-height:1.55}
.summary .stats{display:flex;gap:16px;flex-wrap:wrap;margin-top:4px;font-size:13px;color:var(--soft)}
.legend{display:flex;gap:10px;flex-wrap:wrap;font-size:12.5px;margin-bottom:12px;color:var(--soft);align-items:center}
.tag{display:inline-block;border-radius:999px;padding:1px 8px;font-size:11px;font-weight:600;font-family:var(--ui);letter-spacing:.02em}
.tag.keep{background:#D7F0F1;color:#2c6a6e}
.tag.combine{background:#FBF1B5;color:#7a6512}
.tag.trim{background:#FBDDE4;color:#a8384f}
.tag.skip{background:#E9E4F7;color:#5b4a8f}
.tag.iftime{background:#E3F2DF;color:#3f6e35}
.card.iftime{border-style:dashed;background:#FBFEFA}
.card.skip{background:#FAF8FE}
.spi{font-size:12px;line-height:1;cursor:help;margin-left:-2px}
.sp-list{display:grid;gap:10px}
.sp-row{background:#fff;border:1px solid var(--line);border-radius:16px;padding:12px 14px;display:grid;grid-template-columns:minmax(180px,260px) 1fr;gap:14px;align-items:center}
.sp-name{font-family:var(--ui);font-weight:700;font-size:16px}
.sp-meta{font-size:12.5px;color:var(--soft);margin-top:2px}
.sp-lessons{font-size:12.5px;color:var(--soft);margin-top:4px;line-height:1.45}
.tl{display:flex;gap:10px;flex-wrap:wrap}
.tl .wk{display:flex;flex-direction:column;gap:3px}
.tl .wk b{font-size:10.5px;color:var(--soft);font-weight:600;font-family:var(--ui);text-transform:uppercase;letter-spacing:.04em}
.tl .ds{display:flex;gap:3px}
.tl .dd{width:22px;height:22px;border-radius:7px;background:#F0F4F4;display:grid;place-items:center;font-size:10px;color:#9aa7a8;font-weight:600}
.tl .dd.on{color:#1f2a2b}
.sp-bar{height:8px;border-radius:999px;background:var(--teal);margin-top:6px}
@media (max-width:720px){.sp-row{grid-template-columns:1fr}}
.day{background:#fff;border:1px solid var(--line);border-radius:16px;margin-bottom:12px;overflow:hidden}
.day.flex{border-style:dashed}
.dhead{display:flex;align-items:center;gap:10px;padding:10px 14px;background:#FAFDFD;border-bottom:1px solid var(--line);flex-wrap:wrap}
.dnum{font-family:var(--ui);font-weight:700;font-size:18px}
.dwas{font-size:12.5px;color:var(--soft)}
.dmin{margin-left:auto;font-size:12.5px;font-weight:600;border-radius:999px;padding:3px 10px;background:#E4F5F5;color:var(--deep)}
.dmin.over{background:#FBDDE4;color:#a8384f}
.lanes{display:grid;gap:0}
.lane{display:grid;grid-template-columns:150px 1fr;border-top:1px solid #F0F4F4;min-height:44px}
.lane:first-child{border-top:0}
.lname{padding:10px 12px;font-size:12.5px;font-weight:600;display:flex;align-items:center;gap:6px;border-right:1px solid #F0F4F4}
.lname i{width:10px;height:10px;border-radius:50%;display:inline-block;flex:none}
.cards{padding:7px 10px;display:flex;flex-wrap:wrap;gap:7px;align-items:center;min-height:44px}
.cards.dragover{background:#EAF7F7}
.card{border:1.5px solid var(--line);border-radius:12px;padding:6px 10px;background:#fff;cursor:grab;display:flex;align-items:center;gap:8px;max-width:100%;font-size:14px}
.card:hover{border-color:var(--teal)}
.card.tight{border-color:#F4B860}
.card .t{overflow-wrap:anywhere}
.addl{border:1.5px dashed var(--line);background:transparent;border-radius:12px;padding:5px 10px;font-size:13px;color:var(--soft);cursor:pointer}
.addl:hover{border-color:var(--teal);color:var(--deep)}
.empty{color:#9aa7a8;font-size:13px}
.park{background:#FFF8F9;border:1.5px dashed var(--pink2);border-radius:16px;padding:12px 14px;margin-top:6px}
.park h3{font-size:17px;margin-bottom:4px}
.park p{margin:0 0 8px;font-size:13px;color:var(--soft)}
.note{font-size:12.5px;color:var(--soft);margin-top:18px;line-height:1.5}
.lock{background:#fff;border:1px solid var(--line);border-radius:18px;padding:22px;text-align:center}
.lock h2{font-size:22px;margin-bottom:6px}
.lock p{color:var(--soft);max-width:560px;margin:0 auto 14px;line-height:1.55}
.skills{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:14px}
.sbox{background:#fff;border:1px solid var(--line);border-radius:16px;padding:12px 14px}
.sbox h3{font-size:16px;display:flex;align-items:center;gap:8px;margin-bottom:8px}
.sbox textarea{width:100%;min-height:210px;border:1.5px solid var(--line);border-radius:12px;padding:10px;font-size:13.5px;line-height:1.5;resize:vertical}
.sbox .hint{font-size:12px;color:var(--soft);margin-top:6px;line-height:1.45}
.row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.combo .crow{background:#fff;border:1px solid var(--line);border-radius:16px;margin-bottom:12px;overflow:hidden}
.combo .cgrid{display:grid;grid-template-columns:1fr 1fr}
.combo .together{background:#F1FAF0;border-bottom:1px solid var(--line);padding:9px 14px}
.combo .together b{font-family:var(--ui)}
.combo .side{padding:9px 14px}
.combo .side+.side{border-left:1px solid var(--line)}
.combo .side h4{margin:0 0 6px;font-family:var(--ui);font-size:13px;color:var(--soft);text-transform:uppercase;letter-spacing:.04em}
.combo ul{margin:0;padding-left:18px;font-size:14px;line-height:1.6}
.pair{font-size:14px;line-height:1.6}
.pair .fam{font-weight:600}
dialog{border:0;border-radius:20px;padding:0;max-width:520px;width:calc(100% - 32px);box-shadow:0 20px 60px rgba(0,0,0,.25)}
dialog::backdrop{background:rgba(20,40,42,.45)}
.dlg{padding:20px 22px}
.dlg h2{font-size:21px;margin-bottom:12px}
.dlg .f{margin-bottom:12px}
.dlg .f label{display:block;font-size:12px;font-weight:600;color:var(--soft);margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em}
.dlg input[type=text],.dlg select,.dlg textarea{width:100%;border:1.5px solid var(--line);border-radius:12px;padding:9px 11px}
.dlg .acts{display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;margin-top:16px}
.dlg p{line-height:1.55;color:var(--soft);margin:0 0 10px}
.unitsel{border:1.5px solid var(--line);border-radius:999px;padding:7px 12px;background:#fff;font-weight:600;max-width:260px}
.toast{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);background:var(--ink);color:#fff;padding:10px 18px;border-radius:999px;font-size:14px;z-index:99;opacity:0;transition:opacity .2s;pointer-events:none}
.toast.on{opacity:1}
.start{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px}
.start .opt{background:#fff;border:1.5px solid var(--line);border-radius:18px;padding:18px;cursor:pointer;text-align:left}
.start .opt:hover{border-color:var(--teal)}
.start .opt h3{font-size:18px;margin-bottom:4px}
.start .opt p{margin:0;color:var(--soft);font-size:13.5px;line-height:1.5}
[hidden]{display:none!important}
@media (max-width:720px){.top{position:static}.lane{grid-template-columns:1fr}.lname{border-right:0;padding-bottom:0}.combo .cgrid{grid-template-columns:1fr}.combo .side+.side{border-left:0;border-top:1px solid var(--line)}}
@media print{
 .top,.setup,.tabs,.banner,.addl,.noprint,.legend{display:none!important}
 body{background:#fff;font-size:12px}.wrap{padding:0;max-width:none}
 .day,.crow{break-inside:avoid;border-color:#ccc}.card{cursor:default;border-color:#ccc}
 .printhead{display:block!important;font-family:var(--ui);font-size:20px;font-weight:700;margin-bottom:8px}
}
.printhead{display:none}
</style>
</head>
<body>
<header class="top">
  <div class="logo" id="homeLogo" style="cursor:pointer" title="Start page">🗓️</div>
  <div><h1>Pacing Planner</h1><div class="sub" id="subline">Fit your unit into the days you actually have</div></div>
  <div class="sp"></div>
  <a href="/thinking-space/" class="noprint" style="font:600 14px var(--ui);color:#397E83;text-decoration:none;margin-right:12px;white-space:nowrap">&larr; The Thinking Space</a>
  <nav class="tpnav" id="tpNav" hidden></nav>
  <select class="unitsel" id="unitSel" title="Your units"></select>
  <button class="btn ghost sm" id="newUnitBtn">🏠 Start page</button>
  <button class="btn ghost sm" id="helpBtn">How it works</button>
</header>

<div class="wrap">
  <div class="banner" id="freeBanner" hidden>
    <div><b>You're using the free sample unit.</b><br><span style="font-size:14px">Inside The Thinking Space you can paste the skills from any curriculum, plan every unit, save your units and plan combo classes with your own lists.</span></div>
    <div class="sp"></div>
    <a class="btn main" id="joinBtn" href="#" target="_top">Join The Thinking Space</a>
    <a class="btn ghost sm" id="signinBtn" href="#" target="_top">Member? Sign in</a>
  </div>

  <section id="startView" hidden>
    <div id="myUnits"></div>
    <h2 style="font-size:24px;margin:6px 0 14px">Let's plan a unit</h2>
    <div class="start">
      <button class="opt" id="startUnit" hidden><h3>Load my unit</h3><p>Pick your grade, edition and unit. Every lesson loads in short skill names, ready to plan.</p></button>
      <button class="opt" id="startBlank"><h3>Start with my own skills</h3><p>Paste the skills from your pacing guide or teacher's guide, one per line. Any curriculum works.</p></button>
      <button class="opt" id="startSample"><h3>Try a sample unit first</h3><p>See how it works with a ready made unit, then start your own.</p></button>
      <button class="opt" id="startLoad"><h3>Open a saved backup</h3><p>Load a planner file you saved on another computer.</p></button>
    </div>
  </section>

  <section id="mainView" hidden>
    <div class="setup">
      <div class="field"><label>Days I have</label><div class="step"><button data-st="days" data-d="-1">−</button><input id="daysIn" inputmode="numeric"><button data-st="days" data-d="1">+</button></div></div>
      <div class="field"><label>Minutes a day</label><div class="step"><button data-st="block" data-d="-5">−</button><input id="blockIn" inputmode="numeric"><button data-st="block" data-d="5">+</button></div></div>
      <div class="field"><label>Minutes for each part of my block</label><div class="strandmins" id="strandMins"></div></div>
      <div class="field"><label>Small groups</label><span class="chip" style="background:#EEE8FB"><input type="checkbox" id="sgOn" style="width:auto"> <input id="sgMin" inputmode="numeric"> min</span></div>
      <div class="field" style="margin-left:auto"><button class="btn dark" id="rebuildBtn">↻ Rebuild my plan</button></div>
    </div>

    <div class="tabs noprint">
      <button class="tab on" data-tab="plan">My plan</button>
      <button class="tab" data-tab="skills">My skills</button>
      <button class="tab" data-tab="spiral">🌀 What's spiraling</button>
      <button class="tab" data-tab="combo">Combo class</button>
      <div style="flex:1"></div>
      <button class="btn sm" id="printBtn">🖨 Print</button>
      <button class="btn sm" id="csvBtn">⬇ Spreadsheet</button>
      <button class="btn sm" id="saveBtn">💾 Save a backup</button>
      <button class="btn sm ghost" id="loadBtn">Open backup</button>
    </div>

    <div id="tab-plan">
      <div class="printhead" id="printHead"></div>
      <div class="summary" id="summary"></div>
      <div class="legend"><span class="tag keep">Keep</span> core lesson <span class="tag combine">Can combine</span> fine to pair up <span class="tag trim">Can trim</span> goes first when time is short <span class="tag iftime">If there's time</span> only when you have extra minutes <span class="tag skip">Can skip</span> you decided it's skippable <span class="spi">🌀</span> spirals: students see this skill again <span style="margin-left:6px">Click any lesson to edit it, or drag it to another day.</span></div>
      <div id="days"></div>
      <div class="park" id="park"></div>
    </div>

    <div id="tab-skills" hidden></div>
    <div id="tab-spiral" hidden></div>
    <div id="tab-combo" class="combo" hidden></div>

    <p class="note" id="footNote"></p>
  </section>
</div>

<dialog id="editDlg"><form method="dialog" class="dlg" id="editForm">
  <h2 id="editTitle">Edit lesson</h2>
  <div class="f"><label>Lesson</label><input type="text" id="eText" required></div>
  <div class="row">
    <div class="f" style="flex:1"><label>Part of the block</label><select id="eStrand"></select></div>
    <div class="f" style="flex:1"><label>Priority</label><select id="eTag"><option value="keep">Keep</option><option value="combine">Can combine</option><option value="trim">Can trim</option><option value="iftime">If there's time</option><option value="skip">Can skip</option></select></div>
  </div>
  <div class="f"><label>Day</label><select id="eDay"></select></div>
  <div class="acts">
    <button type="button" class="btn ghost" id="eDelete" style="margin-right:auto;color:#a8384f">Delete</button>
    <button type="button" class="btn ghost" id="eCancel">Cancel</button>
    <button type="submit" class="btn dark" id="eSave">Save</button>
  </div>
</form></dialog>

<dialog id="helpDlg"><div class="dlg">
  <h2>How the Pacing Planner works</h2>
  <p><b>1. Your skills.</b> Each lesson in your unit has a day and a priority: <span class="tag keep">Keep</span> <span class="tag combine">Can combine</span> <span class="tag trim">Can trim</span>, plus two you add yourself: <span class="tag iftime">If there's time</span> and <span class="tag skip">Can skip</span>. The planner guesses the priority from the wording (first read strategy lessons like Ask Questions or Create Mental Pictures can be trimmed even though they come back every week; note taking and practice days can usually be combined; wrap ups and extras can be trimmed). Change any of them.</p>
  <p><b>2. Your days.</b> Tell it how many days you really have. It pairs up the days that combine most easily, keeps the order of your unit, and never cuts a Keep lesson. Lessons it trims (Can skip first, then Can trim) go to the parking lot, where you can drag them back. If there's time lessons stay on their day as extras and don't count toward your minutes.</p>
  <p><b>🌀 Spiraling.</b> The What's spiraling tab shows which skills come back again and again across your unit, and on which days. Lessons with a 🌀 on your plan are skills students will see again, so they're often the safest place to save time. First read strategy lessons (Ask Questions, Create Mental Pictures and the like) are left off this list, since they repeat every week by design.</p>
  <p><b>3. Your minutes.</b> Each day shows how many minutes it needs against your block, so you can see the tight days before you get there.</p>
  <p><b>4. Make it yours.</b> Drag lessons, reword them, add your own. Your plan saves in this browser. Use Save a backup to keep a copy or move it to another computer.</p>
  <div class="acts"><button class="btn dark" id="helpClose">Got it</button></div>
</div></dialog>

<dialog id="loadDlg"><div class="dlg">
  <h2 id="loadTitle">Load my unit</h2>
  <p>Your lessons load in short skill names. You can reword, remove or add anything after.</p>
  <div style="display:grid;gap:10px;grid-template-columns:1fr 1fr">
    <label style="font-size:13px;font-weight:600">Grade<select class="unitsel" id="ldGrade" style="width:100%;margin-top:4px"></select></label>
    <label style="font-size:13px;font-weight:600">Unit<select class="unitsel" id="ldUnit" style="width:100%;margin-top:4px"></select></label>
    <label style="font-size:13px;font-weight:600;grid-column:1/-1">Edition<select class="unitsel" id="ldEd" style="width:100%;margin-top:4px"></select></label>
  </div>
  <p id="ldNote" style="font-size:13px;color:var(--soft);min-height:18px;margin:10px 0 0"></p>
  <div class="acts"><button class="btn ghost" id="loadClose">Cancel</button><button class="btn dark" id="loadGo">Load this unit</button></div>
</div></dialog>
<dialog id="pickDlg"><div class="dlg">
  <h2 id="pickTitle">Pick a sample unit</h2>
  <p id="pickText">These sample units use our own short names for each skill.</p>
  <div id="pickList" style="display:grid;gap:8px"></div>
  <div class="acts"><button class="btn ghost" id="pickClose">Close</button></div>
</div></dialog>

<input type="file" id="fileIn" accept=".json,application/json" hidden>
<div class="toast" id="toast"></div>

<script>
const SAMPLES = {"g1": {"g": 1, "ed": "2022 and 2026 Editions", "items": [{"s": "read", "t": "Ask Questions", "d": 1}, {"s": "read", "t": "Main Topic and Key Details", "d": 2}, {"s": "read", "t": "Describe Connections", "d": 3}, {"s": "read", "t": "Real-Life Connections", "d": 3}, {"s": "read", "t": "Mental Images", "d": 4}, {"s": "read", "t": "Key Story Details", "d": 5}, {"s": "read", "t": "Ask Questions", "d": 6}, {"s": "read", "t": "Main Topic and Key Details", "d": 7}, {"s": "read", "t": "Describe Connections", "d": 8}, {"s": "read", "t": "Real-Life Connections", "d": 8}, {"s": "read", "t": "Mental Images", "d": 11}, {"s": "read", "t": "Major Story Events", "d": 12}, {"s": "read", "t": "Define Words", "d": 13}, {"s": "read", "t": "Major Story Events", "d": 13}, {"s": "read", "t": "Demonstrate Knowledge", "d": 15}, {"s": "write", "t": "Personal Response", "d": 1}, {"s": "write", "t": "Personal Response", "d": 2}, {"s": "write", "t": "Personal Response", "d": 3}, {"s": "write", "t": "Personal Response", "d": 4}, {"s": "write", "t": "Personal Response", "d": 5}, {"s": "write", "t": "Personal Response", "d": 6}, {"s": "write", "t": "Personal Response", "d": 7}, {"s": "write", "t": "Personal Response", "d": 8}, {"s": "write", "t": "Personal Response", "d": 9}, {"s": "write", "t": "Personal Response", "d": 10}, {"s": "write", "t": "Personal Response", "d": 11}, {"s": "write", "t": "Opinion Response", "d": 12}, {"s": "write", "t": "Personal Response", "d": 13}, {"s": "write", "t": "Personal Response", "d": 14}, {"s": "write", "t": "Personal Response", "d": 15}, {"s": "gram", "t": "Common & Proper Nouns", "d": 2}, {"s": "gram", "t": "Past, Present & Future Verbs", "d": 7}, {"s": "gram", "t": "Common & Proper Nouns", "d": 12}, {"s": "gram", "t": "Past, Present & Future Verbs", "d": 14}, {"s": "word", "t": "Introduce: Short a", "d": 1}, {"s": "word", "t": "Practice: Short a", "d": 2}, {"s": "word", "t": "Practice: Short a", "d": 3}, {"s": "word", "t": "Practice: Short a", "d": 4}, {"s": "word", "t": "Check: Short a", "d": 5}, {"s": "word", "t": "Introduce: Short i", "d": 6}, {"s": "word", "t": "Practice: Short i", "d": 7}, {"s": "word", "t": "Practice: Short i", "d": 8}, {"s": "word", "t": "Practice: Short i", "d": 9}, {"s": "word", "t": "Check: Short i", "d": 10}, {"s": "word", "t": "Introduce: Short o", "d": 11}, {"s": "word", "t": "Practice: Short o", "d": 12}, {"s": "word", "t": "Practice: Short o", "d": 13}, {"s": "word", "t": "Practice: Short o", "d": 14}, {"s": "word", "t": "Check: Short o", "d": 15}]}, "g2": {"g": 2, "ed": "2022 and 2026 Editions", "items": [{"s": "read", "t": "Ask Questions", "d": 1}, {"s": "read", "t": "Context Clues", "d": 2}, {"s": "read", "t": "Key Details & Main Idea", "d": 2}, {"s": "read", "t": "Graphic Features", "d": 3}, {"s": "read", "t": "Create Mental Pictures", "d": 4}, {"s": "read", "t": "Recount Stories", "d": 5}, {"s": "read", "t": "Story Structure", "d": 5}, {"s": "read", "t": "Ask Questions", "d": 6}, {"s": "read", "t": "Context Clues", "d": 7}, {"s": "read", "t": "Key Details & Main Idea", "d": 7}, {"s": "read", "t": "Key Details", "d": 8}, {"s": "read", "t": "Graphic Features", "d": 9}, {"s": "read", "t": "Compare/Contrast", "d": 10}, {"s": "read", "t": "Create Mental Pictures", "d": 11}, {"s": "read", "t": "Context Clues", "d": 12}, {"s": "read", "t": "Recount Stories", "d": 13}, {"s": "read", "t": "Story Structure", "d": 14}, {"s": "read", "t": "Collaborative Conversation", "d": 15}, {"s": "read", "t": "Poetry", "d": 15}, {"s": "write", "t": "Mentor Text", "d": 1}, {"s": "write", "t": "Notes: Print Source", "d": 2}, {"s": "write", "t": "Notes: Video", "d": 3}, {"s": "write", "t": "Author’s Organization", "d": 4}, {"s": "write", "t": "Analyze Prompt", "d": 6}, {"s": "write", "t": "Notes: Print Source", "d": 7}, {"s": "write", "t": "Notes: Video", "d": 8}, {"s": "write", "t": "Plan & Organize", "d": 9}, {"s": "write", "t": "Introduction", "d": 11}, {"s": "write", "t": "Develop Points + Conclusion", "d": 12}, {"s": "write", "t": "Edit: Fragments", "d": 13}, {"s": "write", "t": "Edit: Caps, Punctuation, Spelling", "d": 14}, {"s": "write", "t": "Publish & Reflect", "d": 15}, {"s": "gram", "t": "Sentence Types", "d": 5}, {"s": "gram", "t": "Subjects & Predicates", "d": 10}, {"s": "gram", "t": "Irregular Past Tense Verbs", "d": 12}, {"s": "word", "t": "Introduce: Short Vowels, Blends, Digraphs", "d": 1}, {"s": "word", "t": "Practice: Short Vowels, Blends, Digraphs", "d": 2}, {"s": "word", "t": "Practice: Short Vowels, Blends, Digraphs", "d": 3}, {"s": "word", "t": "Practice: Short Vowels, Blends, Digraphs", "d": 4}, {"s": "word", "t": "Check: Short Vowels, Blends, Digraphs", "d": 5}, {"s": "word", "t": "Introduce: Closed & Open Syllables", "d": 6}, {"s": "word", "t": "Practice: Closed & Open Syllables", "d": 7}, {"s": "word", "t": "Practice: Closed & Open Syllables", "d": 8}, {"s": "word", "t": "Practice: Closed & Open Syllables", "d": 9}, {"s": "word", "t": "Check: Closed & Open Syllables", "d": 10}, {"s": "word", "t": "Introduce: Long a", "d": 11}, {"s": "word", "t": "Practice: Long a", "d": 12}, {"s": "word", "t": "Practice: Long a", "d": 13}, {"s": "word", "t": "Practice: Long a", "d": 14}, {"s": "word", "t": "Check: Long a", "d": 15}]}, "g3": {"g": 3, "ed": "2022 and 2026 Editions", "items": [{"s": "read", "t": "Ask Questions", "d": 1}, {"s": "read", "t": "Key Details & Main Idea", "d": 2}, {"s": "read", "t": "Use Context Clues", "d": 3}, {"s": "read", "t": "Create Mental Pictures", "d": 4}, {"s": "read", "t": "Compare/Contrast Text Connections", "d": 4}, {"s": "read", "t": "Compare/Contrast", "d": 5}, {"s": "read", "t": "Key Details & Main Idea", "d": 7}, {"s": "read", "t": "Draw Inferences", "d": 7}, {"s": "read", "t": "Compare/Contrast Text Connections", "d": 8}, {"s": "read", "t": "Compare/Contrast Text Connections", "d": 9}, {"s": "read", "t": "Compare/Contrast", "d": 10}, {"s": "read", "t": "Ask Questions", "d": 6}, {"s": "read", "t": "Create Mental Pictures", "d": 11}, {"s": "read", "t": "Key Details & Main Idea", "d": 12}, {"s": "read", "t": "Draw Inferences", "d": 13}, {"s": "read", "t": "Compare/Contrast Text Connections", "d": 14}, {"s": "read", "t": "Poetry", "d": 14}, {"s": "read", "t": "Collaborative Conversation", "d": 15}, {"s": "write", "t": "Mentor Text", "d": 1}, {"s": "write", "t": "Notes: Print Source", "d": 2}, {"s": "write", "t": "Notes: Video", "d": 3}, {"s": "write", "t": "Author’s Organization", "d": 4}, {"s": "write", "t": "Analyze Prompt", "d": 6}, {"s": "write", "t": "Notes: Print Source", "d": 7}, {"s": "write", "t": "Notes: Video", "d": 8}, {"s": "write", "t": "Plan & Organize", "d": 9}, {"s": "write", "t": "Introduction", "d": 11}, {"s": "write", "t": "Add Facts & Details", "d": 12}, {"s": "write", "t": "Edit: Subject/Verb Agreement", "d": 13}, {"s": "write", "t": "Edit: Caps, Punctuation, Spelling", "d": 14}, {"s": "write", "t": "Publish & Reflect", "d": 15}, {"s": "gram", "t": "Concrete & Abstract Nouns", "d": 5}, {"s": "gram", "t": "Regular Verb Tenses", "d": 10}, {"s": "gram", "t": "Subject/Verb Agreement", "d": 12}, {"s": "gram", "t": "Simple Sentences", "d": 14}, {"s": "word", "t": "Introduce: Short Vowels", "d": 1}, {"s": "word", "t": "Practice: Short Vowels", "d": 2}, {"s": "word", "t": "Practice: Short Vowels", "d": 3}, {"s": "word", "t": "Practice: Short Vowels", "d": 4}, {"s": "word", "t": "Check: Short Vowels", "d": 5}, {"s": "word", "t": "Introduce: Long a", "d": 6}, {"s": "word", "t": "Practice: Long a", "d": 7}, {"s": "word", "t": "Practice: Long a", "d": 8}, {"s": "word", "t": "Practice: Long a", "d": 9}, {"s": "word", "t": "Check: Long a", "d": 10}, {"s": "word", "t": "Introduce: Long o & Long u", "d": 11}, {"s": "word", "t": "Practice: Long o & Long u", "d": 12}, {"s": "word", "t": "Practice: Long o & Long u", "d": 13}, {"s": "word", "t": "Practice: Long o & Long u", "d": 14}, {"s": "word", "t": "Check: Long o & Long u", "d": 15}]}, "g4": {"g": 4, "ed": "2022 and 2026 Editions", "items": [{"s": "read", "t": "Ask Questions", "d": 1}, {"s": "read", "t": "Key Details & Main Idea", "d": 2}, {"s": "read", "t": "Vocabulary & Idioms", "d": 3}, {"s": "read", "t": "Create Mental Pictures", "d": 4}, {"s": "read", "t": "Figurative Language", "d": 4}, {"s": "read", "t": "Compare/Contrast", "d": 5}, {"s": "read", "t": "Ask Questions", "d": 6}, {"s": "read", "t": "Key Details & Main Idea", "d": 7}, {"s": "read", "t": "Summarize", "d": 7}, {"s": "read", "t": "Similes & Metaphors", "d": 8}, {"s": "read", "t": "First Person POV", "d": 9}, {"s": "read", "t": "Info from Two Texts", "d": 10}, {"s": "read", "t": "Create Mental Pictures", "d": 11}, {"s": "read", "t": "Compare/Contrast", "d": 13}, {"s": "read", "t": "Compare/Contrast Theme", "d": 14}, {"s": "read", "t": "Simile & Metaphor", "d": 15}, {"s": "read", "t": "Prose vs. Poetry", "d": 15}, {"s": "read", "t": "Collaborative Conversation", "d": 15}, {"s": "write", "t": "Mentor Text", "d": 1}, {"s": "write", "t": "Notes: Print Source", "d": 2}, {"s": "write", "t": "Notes: Video", "d": 3}, {"s": "write", "t": "Plan & Organize", "d": 4}, {"s": "write", "t": "Analyze Prompt", "d": 6}, {"s": "write", "t": "Notes: Print Source", "d": 7}, {"s": "write", "t": "Notes: Digital Source", "d": 8}, {"s": "write", "t": "Plan & Organize", "d": 9}, {"s": "write", "t": "Introduction", "d": 11}, {"s": "write", "t": "Add Details + Conclusion", "d": 12}, {"s": "write", "t": "Revise: Adjective Order", "d": 13}, {"s": "write", "t": "Edit: Fragments", "d": 14}, {"s": "write", "t": "Publish & Reflect", "d": 15}, {"s": "gram", "t": "Adjective Order", "d": 5}, {"s": "gram", "t": "Fragments", "d": 10}, {"s": "gram", "t": "Prepositional Phrases", "d": 12}, {"s": "gram", "t": "Fragments", "d": 14}, {"s": "word", "t": "Introduce: Long & Short a", "d": 1}, {"s": "word", "t": "Practice: Long & Short a", "d": 2}, {"s": "word", "t": "Practice: Long & Short a", "d": 3}, {"s": "word", "t": "Practice: Long & Short a", "d": 4}, {"s": "word", "t": "Check: Long & Short a", "d": 5}, {"s": "word", "t": "Introduce: Long & Short e", "d": 6}, {"s": "word", "t": "Practice: Long & Short e", "d": 7}, {"s": "word", "t": "Practice: Long & Short e", "d": 8}, {"s": "word", "t": "Practice: Long & Short e", "d": 9}, {"s": "word", "t": "Check: Long & Short e", "d": 10}, {"s": "word", "t": "Introduce: Long & Short o", "d": 11}, {"s": "word", "t": "Practice: Long & Short o", "d": 12}, {"s": "word", "t": "Practice: Long & Short o", "d": 13}, {"s": "word", "t": "Practice: Long & Short o", "d": 14}, {"s": "word", "t": "Check: Long & Short o", "d": 15}]}, "g5": {"g": 5, "ed": "2022 and 2026 Editions", "items": [{"s": "read", "t": "Ask Questions", "d": 1}, {"s": "read", "t": "Key Details & Main Idea", "d": 2}, {"s": "read", "t": "Analyze Text Structure: Cause and Effect", "d": 3}, {"s": "read", "t": "Create Mental Pictures", "d": 4}, {"s": "read", "t": "Graphic Features: Charts & Graphs", "d": 4}, {"s": "read", "t": "Author’s POV", "d": 5}, {"s": "read", "t": "Ask Questions", "d": 6}, {"s": "read", "t": "Main Idea & Key Details", "d": 7}, {"s": "read", "t": "Use Context Clues", "d": 7}, {"s": "read", "t": "Author’s POV", "d": 8}, {"s": "read", "t": "Analyze Cause & Effect Relationships", "d": 9}, {"s": "read", "t": "Integrate Information", "d": 10}, {"s": "read", "t": "Create Mental Pictures", "d": 11}, {"s": "read", "t": "Draw on Information from Multiple Sources", "d": 12}, {"s": "read", "t": "Analyze Multiple Points of View", "d": 13}, {"s": "read", "t": "Integrate Information", "d": 14}, {"s": "read", "t": "Poetry", "d": 14}, {"s": "read", "t": "Collaborative Conversation", "d": 15}, {"s": "write", "t": "Mentor Text", "d": 1}, {"s": "write", "t": "Notes: Print Source", "d": 2}, {"s": "write", "t": "Notes: Video", "d": 3}, {"s": "write", "t": "Author’s Organization", "d": 4}, {"s": "write", "t": "Analyze Prompt", "d": 6}, {"s": "write", "t": "Notes: Print Source", "d": 7}, {"s": "write", "t": "Notes: Video", "d": 8}, {"s": "write", "t": "Plan & Organize", "d": 9}, {"s": "write", "t": "Combine Sentences", "d": 10}, {"s": "write", "t": "Introduction", "d": 11}, {"s": "write", "t": "Facts, Details & Quotes", "d": 12}, {"s": "write", "t": "Linking Words", "d": 13}, {"s": "write", "t": "Edit: Combine Sentences", "d": 14}, {"s": "write", "t": "Publish & Reflect", "d": 15}, {"s": "gram", "t": "Coordinating Conjunctions", "d": 5}, {"s": "gram", "t": "Conjunctions & Clauses", "d": 7}, {"s": "gram", "t": "Combine Sentences", "d": 9}, {"s": "gram", "t": "Confused Words", "d": 12}, {"s": "word", "t": "Introduce: Short Vowel Syllables", "d": 1}, {"s": "word", "t": "Practice: Short Vowel Syllables", "d": 2}, {"s": "word", "t": "Practice: Short Vowel Syllables", "d": 3}, {"s": "word", "t": "Practice: Short Vowel Syllables", "d": 4}, {"s": "word", "t": "Check: Short Vowel Syllables", "d": 5}, {"s": "word", "t": "Introduce: Long Vowels", "d": 6}, {"s": "word", "t": "Practice: Long Vowels", "d": 7}, {"s": "word", "t": "Practice: Long Vowels", "d": 8}, {"s": "word", "t": "Practice: Long Vowels", "d": 9}, {"s": "word", "t": "Check: Long Vowels", "d": 10}, {"s": "word", "t": "Introduce: R Controlled er, ir, ur", "d": 11}, {"s": "word", "t": "Practice: R Controlled er, ir, ur", "d": 12}, {"s": "word", "t": "Practice: R Controlled er, ir, ur", "d": 13}, {"s": "word", "t": "Practice: R Controlled er, ir, ur", "d": 14}, {"s": "word", "t": "Check: R Controlled er, ir, ur", "d": 15}]}};
const MM = Object.assign({member:false, admin:false, join:"#", signin:"#", publisher:true, unitApi:"", nonce:""}, window.MM || {});
const FREE = !MM.member;
const KEY = FREE ? "mm-pacing-free-v1" : "mm-pacing-v1";
const $ = id => document.getElementById(id);
const esc = s => String(s).replace(/[&<>"]/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));
const uid = () => Math.random().toString(36).slice(2, 9);
const toast = m => { const t = $("toast"); t.textContent = m; t.classList.add("on"); clearTimeout(t._h); t._h = setTimeout(() => t.classList.remove("on"), 2200); };

const COLORS = ["#77CDD0","#C9B8F0","#F297AE","#FBEA81","#A8DDA0","#F4B860","#9EC5F2"];
const DEFAULT_STRANDS = () => [
  {id:"read", n:"Reading", c:"#C9B8F0", min:25},
  {id:"word", n:"Word study", c:"#77CDD0", min:15},
  {id:"write", n:"Writing", c:"#F297AE", min:20},
  {id:"gram", n:"Grammar", c:"#FBEA81", min:10}
];

/* ---------- priority guess ---------- */
const TRIM_RE = /wrap.?up|collaborative conversation|celebrat|extension|optional|enrich|share (real|your)|real.world|unit project|review and reflect|reflect on|book club|fun friday/i;
const KEEP_RE = /assess|test|check:|quiz|publish|evaluate|introduce:/i;
const COMB_RE = /first read|ask questions|mental (images|pictures)|visuali|metacog|take notes|gather|find (facts|details)|listen and view|research|digital source|print source|video|practice|reread|preview|edit|revise|analy[sz]e (a |the )?(mentor|prompt)|mentor text|read a poem|organize|plan and/i;
/* first read metacognitive strategy lessons: easy to scrap when short on time, even though they repeat every week */
const META_RE = /^(?:(?:introduce|practice|review)\s*:\s*)?(?:apply\s+)?(ask questions|(?:create |use imagery to create )?mental (images|pictures|imagery)|visuali[sz]e|make connections|making connections|summarize (?:and|&) synthesize|metacognitive)(?!.*\b(between|to focus|research|vocab|text vs|\.v\.))/i;
function isMeta(t){ return META_RE.test(String(t).trim()); }
function guessTag(t){ if (isMeta(t)) return "trim"; if (KEEP_RE.test(t)) return "keep"; if (TRIM_RE.test(t)) return "trim"; if (COMB_RE.test(t)) return "combine"; return "keep"; }

/* ---------- state ---------- */
let LIB = {units:{}, cur:null};
function newUnit(name, items, extra){
  const u = Object.assign({id:uid(), name:name || "My unit", strands:DEFAULT_STRANDS(), block:90, sg:{on:true, min:20}, days:12, unitDays:15,
    items:(items||[]).map(it => ({id:uid(), s:it.s, t:it.t, d:it.d, tag:it.tag || guessTag(it.t)})), plan:null, combo:null, sample:null}, extra || {});
  return u;
}
function U(){ return LIB.units[LIB.cur]; }
function save(){ try { localStorage.setItem(KEY, JSON.stringify(LIB)); } catch(e){} }
function load(){ try { const j = JSON.parse(localStorage.getItem(KEY) || "null"); if (j && j.units) LIB = j; } catch(e){} }

/* ---------- the planner engine ---------- */
const weekOf = d => Math.floor((d - 1) / 5);
function wasLabel(src, unitDays){
  if (!src.length) return "Catch up or reteach day";
  const wk = unitDays % 5 === 0 && unitDays >= 10;
  if (!wk) return "Was day " + src.join(" + ");
  const parts = []; let lastW = -1;
  src.forEach(d => { const w = weekOf(d) + 1, dd = (d - 1) % 5 + 1; parts.push(w !== lastW ? "Week " + w + " Day " + dd : "Day " + dd); lastW = w; });
  return "Was " + parts.join(" + ");
}
function buildPlan(u, N){
  N = N || u.days;
  const byId = {}; u.items.forEach(it => byId[it.id] = it);
  const D = Math.max(u.unitDays || 15, ...u.items.map(it => it.d || 1));
  let days = [];
  for (let d = 1; d <= D; d++) days.push({src:[d], flex:false, cells:{}});
  u.items.slice().sort((a,b) => (a.d||1) - (b.d||1)).forEach(it => { const day = days[Math.min(D, Math.max(1, it.d || 1)) - 1]; (day.cells[it.s] = day.cells[it.s] || []).push(it.id); });
  const parked = [];
  const cost = (a, b) => {
    let c = 0;
    u.strands.forEach(s => {
      const A = a.cells[s.id] || [], B = b.cells[s.id] || [];
      if (A.length && B.length){
        const softA = A.every(id => byId[id].tag !== "keep"), softB = B.every(id => byId[id].tag !== "keep");
        const goneA = A.every(id => /skip|iftime/.test(byId[id].tag)), goneB = B.every(id => /skip|iftime/.test(byId[id].tag));
        c += (goneA || goneB) ? .3 : (softA || softB) ? 1 : 4;
        if (softA && softB) c -= .5;
      }
    });
    c += (a.src.length + b.src.length - 2) * 2.5;
    if (a.src.length && b.src.length && weekOf(a.src[a.src.length-1]) !== weekOf(b.src[0])) c += 3;
    return c;
  };
  while (days.length > N && days.length > 1){
    let best = 0, bc = Infinity;
    for (let i = 0; i < days.length - 1; i++){ const c = cost(days[i], days[i+1]); if (c < bc - 1e-9){ bc = c; best = i; } }
    const a = days[best], b = days[best+1];
    const m = {src:a.src.concat(b.src), flex:false, cells:{}};
    u.strands.forEach(s => {
      let ids = (a.cells[s.id] || []).concat(b.cells[s.id] || []);
      const seen = {}; ids = ids.filter(id => { const it = byId[id], k = it.t.trim().toLowerCase(); if (seen[k] && it.tag !== "keep") return false; seen[k] = 1; return true; });
      for (const drop of ["skip", "trim"]){
        const core = ids.filter(id => byId[id].tag !== "iftime");
        if (core.length > 1){ const rest = core.filter(id => byId[id].tag !== drop); if (rest.length){ ids.filter(id => byId[id].tag === drop).forEach(id => parked.push(id)); ids = ids.filter(id => byId[id].tag !== drop); } }
      }
      if (ids.length) m.cells[s.id] = ids;
    });
    Object.keys(a.cells).concat(Object.keys(b.cells)).forEach(k => { if (!u.strands.some(s => s.id === k)) m.cells[k] = (a.cells[k]||[]).concat(b.cells[k]||[]); });
    days.splice(best, 2, m);
  }
  if (days.length < N){
    const extra = N - days.length, ends = [];
    days.forEach((d, i) => { const last = d.src[d.src.length-1]; if (last % 5 === 0) ends.push(i); });
    if (!ends.length) ends.push(days.length - 1);
    const ins = []; for (let k = 0; k < extra; k++) ins.push(ends[k % ends.length]);
    ins.sort((a,b) => b - a).forEach(i => days.splice(i + 1, 0, {src:[], flex:true, cells:{}}));
  }
  return {days, parked, from:D, to:N};
}
function dayMinutes(u, day){
  let m = 0; u.strands.forEach(s => { if ((day.cells[s.id] || []).some(id => { const it = item(u, id); return it && it.tag !== "iftime"; })) m += Number(s.min) || 0; });
  if (u.sg.on) m += Number(u.sg.min) || 0; return m;
}
function tightCells(u, day){ const t = {}; u.strands.forEach(s => { const ids = day.cells[s.id] || []; if (ids.filter(id => item(u,id) && item(u,id).tag === "keep").length > 1) t[s.id] = 1; }); return t; }
function item(u, id){ return u.items.find(it => it.id === id); }
function ensurePlan(u){ if (!u.plan) u.plan = buildPlan(u); return u.plan; }

/* ---------- combo alignment ---------- */
const FAM = [
  ["Main idea and details", /main idea|central idea|key details?|relevant details|main topic/i],
  ["Summarize or retell", /summar|retell|recount/i],
  ["Theme", /theme|lesson or moral|moral/i],
  ["Characters", /character/i],
  ["Point of view", /point of view|pov|perspective|narrator/i],
  ["Compare and contrast", /compare|contrast/i],
  ["Figurative language", /figurative|simile|metaphor|idiom|personification/i],
  ["Text features", /text features?|graphic features?|illustration|charts?|graphs?|photo|maps?|diagram/i],
  ["Text structure", /text structure|cause|effect|sequence|problem and solution|chronolog/i],
  ["Author's purpose", /author.?s purpose|purpose/i],
  ["Word meaning", /context clue|vocabulary|word meaning|multiple.meaning|shades of meaning/i],
  ["Ask questions", /ask (and answer )?questions/i],
  ["Mental images", /mental (images|pictures)|visuali/i],
  ["Inference", /infer/i],
  ["Two texts", /two texts|multiple (texts|sources)|integrate|draw on information/i],
  ["Poetry", /poem|poetry|prose/i],
  ["Story structure", /story (structure|elements)|plot|setting/i],
  ["Opinion writing", /opinion|argument/i],
  ["Narrative writing", /narrative|personal response/i],
  ["Research and notes", /take notes|gather|find (facts|details)|research|print source|digital source|video|listen and view/i],
  ["Plan and organize", /plan|organiz|prompt/i],
  ["Introductions", /introduc(e|tion) (the|your)? ?topic|draft a clear introduction|introduction/i],
  ["Edit and revise", /edit|revise|proofread/i],
  ["Conclusions", /conclusion/i],
  ["Publish and reflect", /evaluate|reflect|publish/i],
  ["Sentences", /sentence|fragment|run.on|subject|predicate|clause/i],
  ["Nouns", /noun/i], ["Verbs", /verb|tense/i], ["Adjectives and adverbs", /adjective|adverb|modifier/i],
  ["Conjunctions", /conjunction/i], ["Prepositions", /preposition/i], ["Pronouns", /pronoun/i],
  ["Capitals and punctuation", /capital|comma|punctuat|quotation|apostrophe|contraction|possessive/i],
  ["Short vowels", /short vowel|closed syllable|short [aeiou]\b/i], ["Long vowels", /long [aeiou]\b|long vowel|vce|silent e|open syllable/i],
  ["R controlled vowels", /r.controlled/i], ["Word parts", /prefix|suffix|root|ending/i]
];
function famOf(t){ for (const [n, re] of FAM) if (re.test(t)) return n; return null; }
function comboPlan(a, b){
  const pa = ensurePlan(a), pb = buildPlan(b, a.days);
  const used = {}, rows = pa.days.map(() => ({together:[], aOnly:[], bOnly:[]}));
  const bDayOf = {}; pb.days.forEach((d, i) => Object.values(d.cells).flat().forEach(id => bDayOf[id] = i));
  const bItems = b.items.filter(it => bDayOf[it.id] !== undefined);
  let together = 0, total = 0;
  pa.days.forEach((d, i) => {
    a.strands.forEach(s => (d.cells[s.id] || []).forEach(id => {
      const it = item(a, id); total++;
      const f = s.id === "word" ? null : famOf(it.t);
      let pick = null, dist = 99;
      if (f) bItems.forEach(bi => { if (used[bi.id] || famOf(bi.t) !== f) return; const dd = Math.abs(bDayOf[bi.id] - i); if (dd <= 3 && dd < dist){ dist = dd; pick = bi; } });
      if (pick){ used[pick.id] = 1; together++; rows[i].together.push({f, a:it, b:pick, s:s.id}); }
      else rows[i].aOnly.push(it);
    }));
  });
  bItems.forEach(bi => { if (!used[bi.id]) rows[bDayOf[bi.id]].bOnly.push(bi); });
  return {rows, together, total, pb};
}

/* ---------- spiraling ---------- */
const TAGS = {keep:"Keep", combine:"Can combine", trim:"Can trim", iftime:"If there's time", skip:"Can skip"};
function spiralKey(it){
  const f = it.s === "word" ? null : famOf(it.t); if (f) return f;
  return it.t.toLowerCase().replace(/^(introduce|practice|review|check|reteach)\s*:\s*/, "").replace(/[^a-z0-9 ]/g, " ").replace(/\s+/g, " ").trim();
}
function dayLabel(d, D){ return (D % 5 === 0 && D >= 10) ? "W" + (weekOf(d) + 1) + " D" + ((d - 1) % 5 + 1) : "Day " + d; }
let SPC = {sig:"", map:{}, list:[]};
function spirals(u){
  const sig = u.id + "|" + u.unitDays + "|" + u.items.map(i => i.id + i.t + i.d).join(";");
  if (SPC.sig === sig) return SPC;
  const D = Math.max(u.unitDays || 15, ...u.items.map(it => it.d || 1)), weeks = D % 5 === 0 && D >= 10;
  const g = {};
  u.items.forEach(it => { if (isMeta(it.t)) return; const k = spiralKey(it); if (!k) return; (g[k] = g[k] || {key:k, items:[]}).items.push(it); });
  const list = [];
  Object.values(g).forEach(x => {
    const days = [...new Set(x.items.map(i => i.d))].sort((a,b) => a - b), wks = [...new Set(days.map(weekOf))];
    const spiral = weeks ? wks.length >= 2 : days.length >= 3;
    if (!spiral) return;
    const name = (x.items[0].s !== "word" && famOf(x.items[0].t)) || x.items[0].t.replace(/^(introduce|practice|review|check|reteach)\s*:\s*/i, "");
    list.push({key:x.key, name, n:x.items.length, days, weeks:wks.length, items:x.items, strands:[...new Set(x.items.map(i => i.s))], when:days.map(d => dayLabel(d, D)).join(", ")});
  });
  list.sort((a,b) => b.weeks - a.weeks || b.n - a.n || a.days[0] - b.days[0]);
  const map = {}; list.forEach(sp => sp.items.forEach(it => map[it.id] = sp));
  SPC = {sig, map, list, D, weeks};
  return SPC;
}
function spiralOf(u, it){ return spirals(u).map[it.id] || null; }
function renderSpiral(u){
  const S = spirals(u), D = S.D, box = $("tab-spiral");
  if (!u.items.length){ box.innerHTML = `<div class="summary"><b>No lessons yet.</b> Add your skills in the <a href="#" data-goto="skills">My skills</a> tab first.</div>`; return; }
  if (!S.list.length){ box.innerHTML = `<div class="summary"><b>Nothing spirals in this unit yet.</b> A skill counts as spiraling when it comes back in more than one week of your unit.</div>`; return; }
  const top = S.list[0], max = Math.max(...S.list.map(x => x.n));
  const strandOf = id => u.strands.find(s => s.id === id) || {n:id, c:"#ccc"};
  const timeline = sp => {
    const on = {}; sp.items.forEach(it => (on[it.d] = on[it.d] || []).push(it));
    const cell = d => { const its = on[d]; const c = its ? strandOf(its[0].s).c : ""; return `<span class="dd ${its ? "on" : ""}" style="${its ? "background:" + c : ""}" title="${its ? esc(dayLabel(d, D) + ": " + its.map(i => i.t).join(", ")) : ""}">${(d - 1) % 5 + 1}</span>`; };
    if (!S.weeks) return `<div class="tl"><div class="wk"><div class="ds">${Array.from({length:D}, (_, i) => cell(i + 1)).join("")}</div></div></div>`;
    return `<div class="tl">${Array.from({length:D / 5}, (_, w) => `<div class="wk"><b>Week ${w + 1}</b><div class="ds">${[1,2,3,4,5].map(k => cell(w * 5 + k)).join("")}</div></div>`).join("")}</div>`;
  };
  box.innerHTML = `<div class="summary"><b>${S.list.length} skill${S.list.length === 1 ? "" : "s"} spiral through this unit.</b> ${esc(top.name)} comes back the most: ${top.n} lessons across ${S.weeks ? top.weeks + " week" + (top.weeks === 1 ? "" : "s") : top.days.length + " days"}.
    <div class="stats"><span>🌀 Skills that spiral are marked on your plan</span><span>💡 When days are short, a repeat of a spiraling skill is often the safest lesson to combine or trim, because students will see it again</span></div></div>
    <div class="sp-list">${S.list.map(sp => `<div class="sp-row"><div><div class="sp-name">🌀 ${esc(sp.name)}</div>
      <div class="sp-meta">${sp.n} lesson${sp.n === 1 ? "" : "s"}${S.weeks ? " · " + sp.weeks + " of " + (D / 5) + " weeks" : ""} · ${sp.strands.map(id => `<span style="white-space:nowrap"><i style="display:inline-block;width:8px;height:8px;border-radius:50%;background:${strandOf(id).c}"></i> ${esc(strandOf(id).n)}</span>`).join(" ")}</div>
      <div class="sp-bar" style="width:${Math.round(sp.n / max * 100)}%;background:${strandOf(sp.strands[0]).c}"></div>
      <div class="sp-lessons">${[...new Set(sp.items.map(i => i.t))].map(esc).join(" · ")}</div></div>${timeline(sp)}</div>`).join("")}</div>`;
}

/* ---------- import parsing ---------- */
function parseLines(txt, strand, unitDays){
  const out = [], loose = [];
  txt.split(/\r?\n/).forEach(raw => {
    let line = raw.replace(/\t+/g, "  ").trim(); if (!line) return;
    let m = line.match(/^(?:w(?:ee)?k?\s*(\d+)\s*[,.\-–:]?\s*)?d(?:ay)?\s*(\d+)\s*[:.)\-–]?\s+(.+)$/i), d = null;
    if (m){ d = m[1] ? (Number(m[1]) - 1) * 5 + Number(m[2]) : Number(m[2]); line = m[3].trim(); }
    else if ((m = line.match(/^(\d+)\s*[:.)\-–]\s+(.+)$/))){ d = Number(m[1]); line = m[2].trim(); }
    line = line.replace(/^[•\-*]\s*/, "");
    if (d) out.push({s:strand, t:line, d}); else loose.push({s:strand, t:line});
  });
  loose.forEach((it, i) => { it.d = Math.min(unitDays, Math.floor(i * unitDays / loose.length) + 1); out.push(it); });
  return out;
}
function itemsToText(u, sid){
  return u.items.filter(it => it.s === sid).sort((a,b) => a.d - b.d).map(it => "Day " + it.d + ": " + it.t).join("\n");
}

/* ---------- rendering ---------- */
let TAB = "plan";
function render(){
  const u = U();
  $("freeBanner").hidden = !FREE;
  $("joinBtn").href = MM.join; $("signinBtn").href = MM.signin;
  if (!u){ $("startView").hidden = false; $("mainView").hidden = true; renderUnitSel();
    const ids = Object.keys(LIB.units);
    $("myUnits").innerHTML = (!FREE && ids.length) ? `<h2 style="font-size:20px;margin:6px 0 10px">Pick up where you left off</h2><div class="start" style="margin-bottom:22px">${ids.map(id => `<button class="opt" data-open="${id}"><h3>${esc(LIB.units[id].name)}</h3><p>${LIB.units[id].items.length} lessons · ${LIB.units[id].days} days</p></button>`).join("")}</div>` : "";
    return; }
  $("startView").hidden = true; $("mainView").hidden = false;
  renderUnitSel();
  $("daysIn").value = u.days; $("blockIn").value = u.block;
  $("sgOn").checked = !!u.sg.on; $("sgMin").value = u.sg.min;
  $("strandMins").innerHTML = u.strands.map(s => `<span class="chip" style="background:${s.c}55">${esc(s.n)} <input data-smin="${s.id}" value="${s.min}" inputmode="numeric"></span>`).join("");
  $("saveBtn").disabled = FREE; $("loadBtn").disabled = FREE;
  $("newUnitBtn").hidden = FREE;
  document.querySelectorAll(".tab").forEach(t => t.classList.toggle("on", t.dataset.tab === TAB));
  ["plan","skills","spiral","combo"].forEach(t => $("tab-" + t).hidden = TAB !== t);
  $("footNote").innerHTML = MM.publisher ? "Sample skills are written in our own short wording, not copied from any program. Markers and Minions is not affiliated with or endorsed by Benchmark Education Company or any other publisher. Always check pacing decisions against your own guide and district expectations." : "Your plan is saved in this browser only. Use Save a backup to keep a copy.";
  if (TAB === "plan") renderPlan(u); else if (TAB === "skills") renderSkills(u); else if (TAB === "spiral") renderSpiral(u); else renderCombo(u);
}
function renderUnitSel(){
  const sel = $("unitSel"), ids = Object.keys(LIB.units);
  sel.hidden = !ids.length || (!LIB.cur && !FREE);
  sel.innerHTML = (LIB.cur ? "" : `<option value="" selected disabled>Back to a unit…</option>`) + ids.map(id => `<option value="${id}" ${id === LIB.cur ? "selected" : ""}>${esc(LIB.units[id].name)}</option>`).join("") + (FREE ? `<option value="__sample">Pick another sample…</option>` : (MM.unitApi ? `<option value="__load">Load a unit…</option>` : "") + `<option value="__sample">Add a sample unit…</option>` + (LIB.cur ? `<option value="__rename">Rename this unit…</option><option value="__dup">Make a copy…</option><option value="__del">Delete this unit…</option>` : ""));
}
function renderPlan(u){
  const p = ensurePlan(u);
  const nItems = u.items.length, nPark = p.parked.length;
  const merged = p.days.filter(d => d.src.length > 1).length, flex = p.days.filter(d => d.flex).length;
  const over = p.days.filter(d => dayMinutes(u, d) > u.block).length;
  const keepLost = p.parked.filter(id => item(u,id) && item(u,id).tag === "keep").length;
  let msg;
  if (!nItems) msg = `<b>No lessons yet.</b> Add your skills in the <a href="#" data-goto="skills">My skills</a> tab, then come back here.`;
  else if (p.to < p.from) msg = `<b>${p.from} days of lessons fit into your ${p.to} days.</b> ${merged} day${merged===1?" was":"s were"} made by pairing lessons that combine easily${nPark ? `, and ${nPark} lesson${nPark===1?" is":"s are"} parked below` : ""}. ${keepLost ? "" : "Every Keep lesson is still in your plan."}`;
  else if (p.to > p.from) msg = `<b>You have ${p.to - p.from} extra day${p.to-p.from===1?"":"s"}.</b> We added ${flex} catch up or reteach day${flex===1?"":"s"} at the end of the weeks. Use them for small groups, the unit project or a reteach.`;
  else msg = `<b>Your unit fits your days exactly.</b> Each lesson is on its original day.`;
  $("summary").innerHTML = (u.eq ? `<div style="font-size:13px;color:var(--soft);margin-bottom:6px">❓ Essential question: <b style="color:inherit">${esc(u.eq)}</b></div>` : "") + msg + (nItems ? `<div class="stats"><span>📚 ${nItems} lessons</span><span>🗓 ${p.days.length} days</span><span>⏱ ${over ? over + " day" + (over===1?"":"s") + " over " + u.block + " minutes" : "every day fits " + u.block + " minutes"}</span></div>` : "");
  $("printHead").textContent = u.name + " · " + p.days.length + " days" + (u.eq ? " · " + u.eq : "");
  const S = u.strands;
  $("days").innerHTML = p.days.map((d, i) => {
    const mins = dayMinutes(u, d), tight = tightCells(u, d);
    const lanes = S.map(s => {
      const ids = d.cells[s.id] || [];
      return `<div class="lane"><div class="lname"><i style="background:${s.c}"></i>${esc(s.n)}</div><div class="cards" data-drop="${i}|${s.id}">${ids.map(id => cardHTML(u, id, tight[s.id])).join("")}<button class="addl noprint" data-add="${i}|${s.id}">+</button></div></div>`;
    }).join("");
    return `<div class="day ${d.flex ? "flex" : ""}"><div class="dhead"><span class="dnum">Day ${i+1}</span><span class="dwas">${esc(wasLabel(d.src, p.from))}</span><span class="dmin ${mins > u.block ? "over" : ""}">${mins} of ${u.block} min</span></div><div class="lanes">${lanes}</div></div>`;
  }).join("");
  $("park").innerHTML = `<h3>🅿️ Parking lot</h3><p>Lessons trimmed to make your days fit. Drag one back onto any day, or click it to move it.</p><div class="cards" data-drop="park">${p.parked.length ? p.parked.map(id => cardHTML(u, id)).join("") : '<span class="empty">Nothing parked.</span>'}</div>`;
}
function cardHTML(u, id, tight){
  const it = item(u, id); if (!it) return "";
  const lab = TAGS[it.tag] || "Keep", sp = spiralOf(u, it);
  return `<div class="card ${it.tag} ${tight && it.tag === "keep" ? "tight" : ""}" draggable="true" data-card="${id}" title="${tight && it.tag === "keep" ? "Two Keep lessons share this time. You may need a few extra minutes." : "Click to edit"}">${sp ? `<span class="spi" title="${esc("Spirals: " + sp.name + " shows up " + sp.n + " times in this unit (" + sp.when + ")")}">🌀</span>` : ""}<span class="t">${esc(it.t)}</span><span class="tag ${it.tag}">${lab}</span></div>`;
}
function renderSkills(u){
  const box = $("tab-skills");
  if (FREE){
    box.innerHTML = `<div class="lock"><h2>Paste the skills from any curriculum</h2><p>This sample unit is ready made. Inside The Thinking Space you paste your own skills (straight from your pacing guide, one per line), set your own days and minutes, and plan every unit of your year. Combo classes work with your own lists too.</p><a class="btn main" href="${esc(MM.join)}" target="_top">Join The Thinking Space</a> <a class="btn ghost" href="${esc(MM.signin)}" target="_top">Member? Sign in</a></div>
    <h3 style="margin:22px 0 10px;font-size:18px">The skills in this sample unit</h3><div class="skills">${u.strands.map(s => `<div class="sbox"><h3><i style="width:12px;height:12px;border-radius:50%;background:${s.c};display:inline-block"></i>${esc(s.n)}</h3><div style="font-size:13.5px;line-height:1.6;white-space:pre-line">${esc(itemsToText(u, s.id)) || '<span class="empty">None</span>'}</div></div>`).join("")}</div>`;
    return;
  }
  box.innerHTML = `<div class="summary"><b>Paste your skills, one lesson per line.</b> Start a line with the day if you know it, like <code>Day 3: Main idea</code> or <code>Week 2 Day 1: Ask questions</code>. Lines without a day are spread evenly across your unit. You can paste straight from a spreadsheet or document.
    <div class="row" style="margin-top:10px"><span class="field"><label style="display:inline;margin-right:8px">Days in this unit as written</label></span><div class="step" style="display:inline-flex"><button data-st="unitDays" data-d="-1">−</button><input id="unitDaysIn" value="${u.unitDays}" inputmode="numeric"><button data-st="unitDays" data-d="1">+</button></div><span style="font-size:13px;color:var(--soft)">Most units are 15 days (3 weeks).</span></div></div>
    <div class="skills">${u.strands.map(s => `<div class="sbox"><h3><input value="${esc(s.n)}" data-sname="${s.id}" style="border:0;font:inherit;font-weight:700;width:100%;outline:0"><button class="btn sm ghost" data-sdel="${s.id}" title="Remove this part">✕</button></h3><textarea data-stext="${s.id}" placeholder="Day 1: First read and ask questions&#10;Day 2: Main idea and key details&#10;Day 3: Context clues">${esc(itemsToText(u, s.id))}</textarea><div class="hint">Priorities are guessed from the wording. Change any of them by clicking the lesson on your plan.</div></div>`).join("")}
    <div class="sbox" style="display:grid;place-items:center;min-height:150px"><button class="btn" id="addStrand">+ Add a part of my block</button></div></div>
    <div class="row" style="margin-top:14px"><button class="btn dark" id="applySkills">Use these skills and rebuild my plan</button><span style="font-size:13px;color:var(--soft)">Rebuilding replaces lessons you moved by hand.</span></div>`;
}
function renderCombo(u){
  const box = $("tab-combo");
  const other = u.combo && LIB.units[u.combo];
  const opts = Object.keys(LIB.units).filter(id => id !== u.id).map(id => `<option value="${id}" ${u.combo === id ? "selected" : ""}>${esc(LIB.units[id].name)}</option>`).join("");
  let head = `<div class="summary"><b>Teaching two grades at once?</b> Pick the unit the other grade is on. The planner lines up lessons that teach the same skill so you can teach them together whole group, then split for practice.
    <div class="row" style="margin-top:10px"><select class="unitsel" id="comboSel"><option value="">Choose the other grade's unit…</option>${opts}</select>${FREE ? `<button class="btn sm" id="comboSample">Load another sample grade</button>` : (MM.unitApi ? `<button class="btn sm" id="comboLoad">Load the other grade's unit</button> ` : "") + `<button class="btn sm" id="comboNew">+ Add the other grade's skills</button>`}</div></div>`;
  if (!other){ box.innerHTML = head; return; }
  const c = comboPlan(u, other);
  head = head.replace("</div></div>", `</div><div class="stats"><span>🤝 ${c.together} of ${c.total} lessons line up with the other grade</span><span>🗓 ${u.days} days</span></div></div>`);
  box.innerHTML = head + c.rows.map((r, i) => `<div class="crow"><div class="dhead"><span class="dnum">Day ${i+1}</span></div>
    ${r.together.length ? `<div class="together">${r.together.map(p => `<div class="pair">🤝 <span class="fam">Together: ${esc(p.f)}</span> · <span style="color:var(--soft)">${esc(u.name)}: ${esc(p.a.t)} · ${esc(other.name)}: ${esc(p.b.t)}</span></div>`).join("")}</div>` : ""}
    <div class="cgrid"><div class="side"><h4>${esc(u.name)} only</h4>${r.aOnly.length ? `<ul>${r.aOnly.map(it => `<li>${esc(it.t)}</li>`).join("")}</ul>` : '<span class="empty">Nothing separate</span>'}</div>
    <div class="side"><h4>${esc(other.name)} only</h4>${r.bOnly.length ? `<ul>${r.bOnly.map(it => `<li>${esc(it.t)}</li>`).join("")}</ul>` : '<span class="empty">Nothing separate</span>'}</div></div></div>`).join("");
}

/* ---------- events ---------- */
document.addEventListener("click", e => {
  const g = e.target.closest("[data-goto]"); if (g){ e.preventDefault(); TAB = g.dataset.goto; render(); return; }
  const t = e.target.closest(".tab"); if (t){ TAB = t.dataset.tab; render(); return; }
  const st = e.target.closest("[data-st]"); if (st){ stepVal(st.dataset.st, Number(st.dataset.d)); return; }
  const card = e.target.closest("[data-card]"); if (card){ openEdit(card.dataset.card); return; }
  const add = e.target.closest("[data-add]"); if (add){ const [i, s] = add.dataset.add.split("|"); openEdit(null, Number(i), s); return; }
  const sd = e.target.closest("[data-sdel]"); if (sd){ const u = U(); if (u.items.some(it => it.s === sd.dataset.sdel) && !confirm("Remove this part and its lessons?")) return; u.strands = u.strands.filter(s => s.id !== sd.dataset.sdel); u.items = u.items.filter(it => it.s !== sd.dataset.sdel); u.plan = null; save(); render(); return; }
  if (e.target.id === "addStrand"){ const u = U(); collectSkills(u); const id = "s" + uid(); u.strands.push({id, n:"New part", c:COLORS[u.strands.length % COLORS.length], min:15}); save(); render(); return; }
  if (e.target.id === "applySkills"){ const u = U(); collectSkills(u); u.plan = null; save(); TAB = "plan"; render(); toast("Plan rebuilt with your skills"); return; }
  if (e.target.id === "comboSample"){ openPicker(true); return; }
  if (e.target.id === "comboLoad"){ openLoad(true); return; }
  if (e.target.id === "comboNew"){ const u = U(); const nu = newUnit("Other grade", [], {days:u.days, block:u.block}); LIB.units[nu.id] = nu; u.combo = nu.id; LIB.cur = nu.id; TAB = "skills"; save(); render(); toast("Paste the other grade's skills here"); return; }
});
document.addEventListener("change", e => {
  const u = U();
  if (e.target.dataset.smin){ const s = u.strands.find(s => s.id === e.target.dataset.smin); s.min = Math.max(0, Number(e.target.value) || 0); save(); render(); }
  if (e.target.dataset.sname){ const s = u.strands.find(s => s.id === e.target.dataset.sname); s.n = e.target.value.trim() || s.n; save(); }
  if (e.target.id === "sgOn"){ u.sg.on = e.target.checked; save(); render(); }
  if (e.target.id === "sgMin"){ u.sg.min = Math.max(0, Number(e.target.value) || 0); save(); render(); }
  if (e.target.id === "daysIn"){ setDays(Number(e.target.value)); }
  if (e.target.id === "blockIn"){ u.block = Math.max(20, Number(e.target.value) || 90); save(); render(); }
  if (e.target.id === "unitDaysIn"){ u.unitDays = Math.min(40, Math.max(1, Number(e.target.value) || 15)); save(); }
  if (e.target.id === "comboSel"){ u.combo = e.target.value || null; save(); render(); }
  if (e.target.id === "unitSel"){ unitMenu(e.target.value); }
});
function stepVal(k, d){
  const u = U();
  if (k === "days") setDays(u.days + d);
  if (k === "block"){ u.block = Math.max(20, u.block + d); save(); render(); }
  if (k === "unitDays"){ u.unitDays = Math.min(40, Math.max(1, u.unitDays + d)); $("unitDaysIn").value = u.unitDays; save(); }
}
function setDays(n){ const u = U(); n = Math.min(40, Math.max(1, Math.round(n) || u.days)); if (n === u.days && u.plan) return; u.days = n; u.plan = buildPlan(u); save(); render(); }
function collectSkills(u){
  const items = [];
  document.querySelectorAll("[data-stext]").forEach(ta => {
    const sid = ta.dataset.stext, prev = u.items.filter(it => it.s === sid);
    parseLines(ta.value, sid, u.unitDays).forEach(it => {
      const old = prev.find(p => p.t === it.t && !p._taken); if (old) old._taken = 1;
      items.push({id: old ? old.id : uid(), s:sid, t:it.t, d:it.d, tag: old ? old.tag : guessTag(it.t)});
    });
  });
  document.querySelectorAll("[data-sname]").forEach(inp => { const s = u.strands.find(s => s.id === inp.dataset.sname); if (s) s.n = inp.value.trim() || s.n; });
  u.items = items;
}
$("rebuildBtn").onclick = () => { const u = U(); if (TAB === "skills" && !FREE) collectSkills(u); u.plan = buildPlan(u); save(); render(); toast("Plan rebuilt"); };
$("helpBtn").onclick = () => $("helpDlg").showModal();
$("helpClose").onclick = () => $("helpDlg").close();
$("printBtn").onclick = () => window.print();

/* edit dialog */
let EDIT = null;
function dayOptions(sel){ const p = U().plan; return p.days.map((d, i) => `<option value="${i}" ${i === sel ? "selected" : ""}>Day ${i+1}</option>`).join("") + `<option value="park" ${sel === "park" ? "selected" : ""}>Parking lot</option>`; }
function whereIs(id){ const p = U().plan; if (p.parked.includes(id)) return "park"; for (let i = 0; i < p.days.length; i++) for (const k in p.days[i].cells) if (p.days[i].cells[k].includes(id)) return i; return 0; }
function openEdit(id, dayIdx, sid){
  const u = U(); ensurePlan(u);
  const it = id ? item(u, id) : {t:"", s:sid, tag:"keep"};
  EDIT = {id, dayIdx};
  $("editTitle").textContent = id ? "Edit lesson" : "Add a lesson";
  $("eText").value = it.t; $("eTag").value = it.tag;
  $("eStrand").innerHTML = u.strands.map(s => `<option value="${s.id}" ${s.id === it.s ? "selected" : ""}>${esc(s.n)}</option>`).join("");
  $("eDay").innerHTML = dayOptions(id ? whereIs(id) : dayIdx);
  $("eDelete").hidden = !id;
  $("editDlg").showModal(); setTimeout(() => $("eText").focus(), 30);
}
$("eCancel").onclick = () => $("editDlg").close();
$("editForm").onsubmit = e => {
  const u = U(), p = u.plan, t = $("eText").value.trim(); if (!t) return;
  let it = EDIT.id ? item(u, EDIT.id) : null;
  if (!it){ it = {id:uid(), s:$("eStrand").value, t, d:1, tag:$("eTag").value}; u.items.push(it); }
  removeFromPlan(p, it.id);
  it.t = t; it.s = $("eStrand").value; it.tag = $("eTag").value;
  const dv = $("eDay").value;
  if (dv === "park") p.parked.push(it.id);
  else { const day = p.days[Number(dv)]; (day.cells[it.s] = day.cells[it.s] || []).push(it.id); if (day.src.length) it.d = day.src[0]; }
  save(); render();
};
$("eDelete").onclick = () => { const u = U(); removeFromPlan(u.plan, EDIT.id); u.items = u.items.filter(it => it.id !== EDIT.id); $("editDlg").close(); save(); render(); toast("Lesson deleted"); };
function removeFromPlan(p, id){ p.parked = p.parked.filter(x => x !== id); p.days.forEach(d => { for (const k in d.cells){ d.cells[k] = d.cells[k].filter(x => x !== id); if (!d.cells[k].length) delete d.cells[k]; } }); }

/* drag and drop */
let DRAG = null;
document.addEventListener("dragstart", e => { const c = e.target.closest("[data-card]"); if (!c) return; DRAG = c.dataset.card; e.dataTransfer.effectAllowed = "move"; try { e.dataTransfer.setData("text/plain", DRAG); } catch(_){} });
document.addEventListener("dragover", e => { const z = e.target.closest("[data-drop]"); if (z && DRAG){ e.preventDefault(); document.querySelectorAll(".dragover").forEach(x => x !== z && x.classList.remove("dragover")); z.classList.add("dragover"); } });
document.addEventListener("dragleave", e => { const z = e.target.closest("[data-drop]"); if (z && !z.contains(e.relatedTarget)) z.classList.remove("dragover"); });
document.addEventListener("drop", e => {
  const z = e.target.closest("[data-drop]"); if (!z || !DRAG) return; e.preventDefault();
  const u = U(), p = u.plan, it = item(u, DRAG); removeFromPlan(p, DRAG);
  if (z.dataset.drop === "park") p.parked.push(DRAG);
  else { const [i, s] = z.dataset.drop.split("|"); it.s = s; const day = p.days[Number(i)]; (day.cells[s] = day.cells[s] || []).push(DRAG); if (day.src.length) it.d = day.src[0]; }
  DRAG = null; save(); render();
});
document.addEventListener("dragend", () => { DRAG = null; document.querySelectorAll(".dragover").forEach(x => x.classList.remove("dragover")); });

/* units menu, samples, backup, csv */
function unitMenu(v){
  const u = U();
  if (v === "__sample"){ renderUnitSel(); openPicker(false); return; }
  if (v === "__load"){ renderUnitSel(); openLoad(false); return; }
  if (v === "__rename"){ const n = prompt("Name this unit", u.name); if (n && n.trim()){ u.name = n.trim(); save(); } render(); return; }
  if (v === "__dup"){ const c = JSON.parse(JSON.stringify(u)); c.id = uid(); c.name = u.name + " (copy)"; LIB.units[c.id] = c; LIB.cur = c.id; save(); render(); return; }
  if (v === "__del"){ if (confirm("Delete " + u.name + "? This can't be undone unless you saved a backup.")){ delete LIB.units[u.id]; LIB.cur = Object.keys(LIB.units)[0] || null; save(); } render(); return; }
  LIB.cur = v; save(); render();
}
function sampleName(k){ const s = SAMPLES[k]; return MM.publisher ? `Grade ${s.g} · Unit 1 sample (${s.ed})` : `Grade ${s.g} sample unit`; }
function openPicker(forCombo){
  $("pickTitle").textContent = forCombo ? "Pick the other grade" : "Pick a sample unit";
  $("pickText").textContent = MM.publisher ? "Sample units use our own short names for each skill, following the order of the 2022 and 2026 editions." : "These sample units use short names for each skill so you can see how the planner works.";
  $("pickList").innerHTML = Object.keys(SAMPLES).map(k => `<button class="btn ghost" style="justify-content:flex-start" data-pick="${k}">${esc(sampleName(k))}</button>`).join("");
  $("pickDlg").dataset.combo = forCombo ? "1" : "";
  $("pickDlg").showModal();
}
$("pickClose").onclick = () => $("pickDlg").close();
$("pickList").onclick = e => {
  const b = e.target.closest("[data-pick]"); if (!b) return;
  const k = b.dataset.pick, forCombo = $("pickDlg").dataset.combo === "1";
  const prev = U();
  let found = Object.values(LIB.units).find(x => x.sample === k);
  if (!found){ found = newUnit(MM.publisher ? "Grade " + SAMPLES[k].g + " Unit 1" : "Grade " + SAMPLES[k].g + " sample", SAMPLES[k].items, {sample:k, days: prev ? prev.days : 12, block: prev ? prev.block : 90}); LIB.units[found.id] = found; }
  if (forCombo && prev){ prev.combo = found.id; TAB = "combo"; }
  else { LIB.cur = found.id; TAB = "plan"; found.plan = null; }
  $("pickDlg").close(); save(); render();
};
$("startSample").onclick = () => openPicker(false);
$("myUnits").onclick = e => { const b = e.target.closest("[data-open]"); if (!b) return; LIB.cur = b.dataset.open; TAB = "plan"; save(); render(); window.scrollTo(0, 0); };
$("homeLogo").onclick = () => { if (!FREE) $("newUnitBtn").click(); };
/* ---------- load a real unit (members) ---------- */
const LD_EDS = [["n26","2026 edition"],["n22","2022 edition"],["n21","2021 edition"],["fl26","Florida 2026 edition"],["fl22","Florida 2022 edition"],["n18","2018 National edition"],["ca17","2017 California edition"]];
const LD_PART = {r:"close reading", w:"writing", g:"grammar", s:"spelling"};
let LD_COMBO = false, LD_CACHE = {};
function ldKey(){ return $("ldGrade").value + "-" + $("ldEd").value + "-" + $("ldUnit").value; }
async function ldFetch(k){
  if (LD_CACHE[k] !== undefined) return LD_CACHE[k];
  try { const r = await fetch(MM.unitApi + "?k=" + encodeURIComponent(k), {credentials:"same-origin", headers:{"X-WP-Nonce":MM.nonce}}); LD_CACHE[k] = r.ok ? await r.json() : null; }
  catch(e){ LD_CACHE[k] = null; }
  return LD_CACHE[k];
}
async function ldNote(){
  const d = await ldFetch(ldKey()), n = $("ldNote");
  if (!d){ n.textContent = "That unit isn't in the library, so you'd add its skills yourself."; $("loadGo").disabled = true; return; }
  $("loadGo").disabled = false;
  const miss = Object.keys(LD_PART).filter(c => !d.has.includes(c)).map(c => LD_PART[c]);
  n.textContent = miss.length ? "Heads up: " + miss.join(", ") + " lessons aren't in the library for this edition. You can add them in My skills." : "✓ Close reading, writing, grammar and spelling for all three weeks.";
}
function openLoad(forCombo){
  LD_COMBO = !!forCombo;
  if (!$("ldGrade").options.length){
    $("ldGrade").innerHTML = [1,2,3,4,5].map(g => `<option value="${g}">Grade ${g}</option>`).join("");
    $("ldUnit").innerHTML = [1,2,3,4,5,6,7,8,9,10].map(n => `<option value="${n}">Unit ${n}</option>`).join("");
    $("ldEd").innerHTML = LD_EDS.map(([v, l]) => `<option value="${v}">${l}</option>`).join("");
    try { const p = JSON.parse(localStorage.getItem("mm-pacing-ld") || "null"); if (p){ $("ldGrade").value = p.g; $("ldEd").value = p.e; $("ldUnit").value = p.u; } } catch(e){}
  }
  $("loadTitle").textContent = forCombo ? "Load the other grade's unit" : "Load my unit";
  $("loadDlg").showModal(); ldNote();
}
["ldGrade","ldEd","ldUnit"].forEach(id => $(id).addEventListener("change", ldNote));
$("loadClose").onclick = () => $("loadDlg").close();
$("loadGo").onclick = async () => {
  const k = ldKey(), d = await ldFetch(k); if (!d) return;
  try { localStorage.setItem("mm-pacing-ld", JSON.stringify({g:$("ldGrade").value, e:$("ldEd").value, u:$("ldUnit").value})); } catch(e){}
  const edLabel = LD_EDS.find(x => x[0] === $("ldEd").value)[1];
  const name = `Grade ${$("ldGrade").value} · Unit ${$("ldUnit").value} (${edLabel})`;
  const prev = U(), last = prev || (LASTU && LIB.units[LASTU]);
  let u = Object.values(LIB.units).find(x => x.lib === k);
  if (!u){
    u = newUnit(name, d.items, last ? {strands:last.strands.map(s => ({...s})), block:last.block, sg:{...last.sg}, days:last.days, lib:k, eq:d.eq || ""} : {lib:k, eq:d.eq || ""});
    LIB.units[u.id] = u;
  }
  if (prev && !prev.items.length && !prev.sample && !LD_COMBO) delete LIB.units[prev.id];
  if (LD_COMBO && prev){ prev.combo = u.id; TAB = "combo"; } else { LIB.cur = u.id; TAB = "plan"; u.plan = null; }
  $("loadDlg").close(); save(); render(); toast(LD_COMBO ? "Other grade loaded" : "Unit loaded. Tell it how many days you have.");
};
$("startUnit").onclick = () => openLoad(false);
let LASTU = null;
$("startBlank").onclick = () => { const p = LASTU && LIB.units[LASTU] ? LIB.units[LASTU] : null; const n = Object.keys(LIB.units).length; const u = newUnit(n ? "Unit " + (n + 1) : "My unit", [], p ? {strands:p.strands.map(s => ({...s})), block:p.block, sg:{...p.sg}, days:p.days} : {strands:DEFAULT_STRANDS()}); LIB.units[u.id] = u; LIB.cur = u.id; TAB = "skills"; save(); render(); };
/* + New unit goes back to the start screen (own skills, sample, or backup). An empty unit you leave behind is tidied away. */
$("newUnitBtn").onclick = () => { const p = U(); if (p && !p.items.length && !p.sample){ delete LIB.units[p.id]; } else if (p) LASTU = p.id; LIB.cur = null; save(); render(); window.scrollTo(0, 0); };
$("saveBtn").onclick = () => {
  const blob = new Blob([JSON.stringify({app:"mm-pacing-planner", v:1, saved:new Date().toISOString(), lib:LIB}, null, 1)], {type:"application/json"});
  const a = document.createElement("a"); a.href = URL.createObjectURL(blob); a.download = "Pacing Planner backup " + new Date().toISOString().slice(0,10) + ".json"; document.body.appendChild(a); a.click(); a.remove(); toast("Backup saved to your downloads");
};
$("loadBtn").onclick = () => $("fileIn").click();
$("startLoad").onclick = () => { if (FREE){ location.href = MM.signin; return; } $("fileIn").click(); };
$("fileIn").onchange = async e => {
  const f = e.target.files[0]; if (!f) return;
  try { const j = JSON.parse(await f.text()); if (j.app !== "mm-pacing-planner" || !j.lib || !j.lib.units) throw 0;
    Object.assign(LIB.units, j.lib.units); LIB.cur = j.lib.cur && LIB.units[j.lib.cur] ? j.lib.cur : Object.keys(LIB.units)[0]; save(); render(); toast("Backup opened"); }
  catch(_){ alert("That file isn't a Pacing Planner backup."); }
  e.target.value = "";
};
$("csvBtn").onclick = () => {
  const u = U(), p = ensurePlan(u), q = v => '"' + String(v).replace(/"/g, '""') + '"';
  const rows = [["Day","Was","Part of block","Lesson","Priority","Minutes for this part","Spiral"]];
  p.days.forEach((d, i) => u.strands.forEach(s => (d.cells[s.id] || []).forEach(id => { const it = item(u, id); rows.push([i+1, wasLabel(d.src, p.from), s.n, it.t, TAGS[it.tag], s.min, spiralOf(u, it) ? "Spirals" : ""]); })));
  p.parked.forEach(id => { const it = item(u, id), s = u.strands.find(s => s.id === it.s); rows.push(["Parked", "", s ? s.n : "", it.t, TAGS[it.tag], "", spiralOf(u, it) ? "Spirals" : ""]); });
  const blob = new Blob(["﻿" + rows.map(r => r.map(q).join(",")).join("\r\n")], {type:"text/csv"});
  const a = document.createElement("a"); a.href = URL.createObjectURL(blob); a.download = u.name + " pacing plan.csv"; document.body.appendChild(a); a.click(); a.remove();
};

/* ---------- boot ---------- */
if (!FREE && MM.unitApi) $("startUnit").hidden = false;
if (!FREE && MM.tp){ const n = $("tpNav"); n.hidden = false; n.innerHTML = `<a href="${MM.tp}?tool=unit-planner">🧭 Unit Planner</a><a href="${MM.tp}?tool=anchor-chart">🖍️ Anchor Chart Builder</a>`; }
load();
if (FREE){
  const SV = JSON.stringify(SAMPLES).length; if (LIB.sv !== SV){ LIB = {units:{}, cur:null, sv:SV}; }
  if (!LIB.cur || !LIB.units[LIB.cur]){
    const k = SAMPLES[MM.sample] ? MM.sample : Object.keys(SAMPLES)[0];
    const u = newUnit("Grade " + SAMPLES[k].g + " Unit 1", SAMPLES[k].items, {sample:k}); LIB.units[u.id] = u; LIB.cur = u.id;
  }
}
if (LIB.cur && !LIB.units[LIB.cur]) LIB.cur = Object.keys(LIB.units)[0] || null;
render();
</script>
</body>
</html>
