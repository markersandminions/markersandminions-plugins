<?php exit; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daily Editing</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap">
<style>
/* Layout: a projected classroom screen. Left, one big paragraph card with the choices under it. Right, a narrow rail with the skill, the reason, and two buttons. */
:root{
  --ink:#1b3b3d; --muted:#587072; --line:#d9e7e7;
  --bg:#eef8f7; --card:#ffffff;
  --teal:#77cdd0; --teal-deep:#397e83; --pink:#f2748a; --pink-deep:#d4506a; --yellow:#fbea81; --lav:#d9ccf3; --mint:#bfe8c8; --mint-deep:#2f8f55;
  --a:#a9dfe2; --b:#f8b8c4; --c:#fbea81; --d:#dccff4;
  --f-display:"Outfit","Poppins",system-ui,sans-serif;
  color-scheme:light;
}
*{box-sizing:border-box}
html,body{height:100%}
body{margin:0;background:var(--bg);color:var(--ink);font-family:var(--f-display);padding-left:max(16px,env(safe-area-inset-left,0px));padding-right:max(16px,env(safe-area-inset-right,0px));padding-block:18px;overflow-x:hidden;position:relative}
body::before{content:"";position:fixed;left:-8vw;top:-10vw;width:34vw;height:34vw;border-radius:50%;background:var(--yellow);opacity:.45;z-index:0}
body::after{content:"";position:fixed;right:-10vw;bottom:-12vw;width:36vw;height:36vw;border-radius:50%;background:var(--b);opacity:.4;z-index:0}
button{font:inherit;color:inherit;cursor:pointer}
button:focus-visible{outline:3px solid var(--teal-deep);outline-offset:2px}
.app{position:relative;z-index:1;max-width:1500px;margin:0 auto;min-height:100%}
.hidden{display:none!important}
.ribbon{position:fixed;left:50%;bottom:8px;transform:translateX(-50%);z-index:5;background:var(--ink);color:#fff;font-size:13px;padding:6px 14px;border-radius:99px;opacity:.88}

/* ---------- home ---------- */
.brand{display:flex;align-items:center;gap:16px;margin:6px 0 8px}
.logo{width:62px;height:62px;border-radius:18px;background:var(--pink);display:grid;place-items:center;color:#fff;font-weight:700;font-size:34px;box-shadow:0 6px 0 var(--pink-deep)}
h1{margin:0;font-size:clamp(34px,5vw,56px);font-weight:700;letter-spacing:-.01em}
.tag{margin:6px 0 22px;font-size:clamp(17px,1.8vw,22px);color:var(--muted);max-width:44em;line-height:1.5;text-wrap:pretty}
.panel{background:rgba(255,255,255,.82);border-radius:28px;padding:clamp(16px,2.4vw,30px);box-shadow:0 10px 30px rgba(57,126,131,.12)}
.chips{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
.chip{font-size:14px;font-weight:600;background:#dff2f2;color:var(--teal-deep);padding:6px 12px;border-radius:99px;border:1px solid #c4e4e4}
.units{display:grid;grid-template-columns:repeat(auto-fit,minmax(78px,1fr));gap:10px}
.unit,.wk,.day{background:#fff;border:2px solid var(--line);border-radius:14px;padding:10px 6px;font-weight:600;text-align:center;line-height:1.15}
.unit small,.wk small,.day small{display:block;font-weight:500;font-size:12px;color:var(--muted);margin-top:3px}
.unit[aria-pressed=true],.wk[aria-pressed=true]{border-color:var(--teal-deep);background:#e6f6f6}
.wk[aria-pressed=true]{background:var(--teal-deep);color:#fff}.wk[aria-pressed=true] small{color:#d7f0f0}
.line{margin:18px 0 10px;font-size:15px;color:var(--muted);font-weight:500}
.weeks{display:flex;gap:10px;flex-wrap:wrap}
.wk{padding:10px 16px}
.days{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;margin-top:18px}
.day{padding:16px 6px;font-size:clamp(18px,2vw,26px);border-radius:20px;border-width:0;box-shadow:0 5px 0 var(--line)}
.day[aria-pressed=true]{background:var(--yellow);box-shadow:0 5px 0 #e3cd55}
.dots{display:flex;gap:5px;justify-content:center;margin-top:8px}
.dots i{width:12px;height:12px;border-radius:50%;background:var(--teal)}
.dots i:nth-child(2){background:var(--pink)}.dots i:nth-child(3){background:var(--yellow);box-shadow:inset 0 0 0 1px #d8c34a}
.dots i:nth-child(4){background:var(--lav)}.dots i:nth-child(5){background:var(--mint)}
.go{display:flex;align-items:center;gap:20px;flex-wrap:wrap;margin-top:22px}
.play{background:var(--pink);color:#fff;border:0;border-radius:99px;padding:16px 34px;font-size:clamp(20px,2.2vw,28px);font-weight:700;box-shadow:0 6px 0 var(--pink-deep)}
.play:active{transform:translateY(3px);box-shadow:0 3px 0 var(--pink-deep)}
.note{font-size:15px;color:var(--muted);max-width:30em;line-height:1.45}

/* ---------- play ---------- */
.bar{display:flex;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap}
.ibtn{width:46px;height:46px;border-radius:50%;border:2px solid var(--line);background:#fff;display:grid;place-items:center;font-size:20px;font-weight:700;color:var(--teal-deep)}
.where{font-weight:600;color:var(--teal-deep);font-size:clamp(15px,1.5vw,19px)}
.pills{display:flex;gap:8px;margin:0 auto}
.pill{width:clamp(44px,4.4vw,60px);height:clamp(44px,4.4vw,60px);border-radius:16px;border:3px solid transparent;font-size:clamp(20px,2vw,28px);font-weight:700;background:#fff;color:var(--ink);box-shadow:0 4px 0 var(--line)}
.pill.done{background:var(--mint);box-shadow:0 4px 0 #9fd1ad}
.pill[aria-current=true]{border-color:var(--teal-deep);background:var(--yellow);box-shadow:0 4px 0 #e3cd55}
.grid{display:grid;grid-template-columns:minmax(0,1fr) clamp(240px,24vw,340px);gap:18px;align-items:start}
.card{background:var(--card);border-radius:28px;padding:clamp(18px,2.4vw,34px);box-shadow:0 10px 30px rgba(57,126,131,.12)}
.skillchip{display:inline-block;background:var(--teal);color:#0e3a3d;font-weight:700;font-size:clamp(14px,1.3vw,18px);padding:7px 16px;border-radius:99px;margin-bottom:14px}
.dir{margin:0 0 12px;color:var(--muted);font-size:clamp(15px,1.5vw,20px)}
.para{font-size:clamp(22px,2.7vw,42px);line-height:1.95;font-weight:500;text-wrap:pretty;margin:0 0 6px}
.ep{cursor:pointer;border-radius:10px;padding:2px 4px;margin:0 -1px}
.ep i{font-style:normal;font-weight:700;font-size:.5em;vertical-align:top;position:relative;top:-.15em;margin-right:.25em;color:var(--pink-deep);background:#fde4e9;border-radius:99px;padding:.05em .45em}
.ep u{text-decoration-thickness:.09em;text-underline-offset:.18em;text-decoration-color:var(--teal-deep)}
.ep.sel{background:var(--yellow)}
.ep.fixed{background:#dff3e5}.ep.fixed u{text-decoration:none;font-weight:700;color:#1f6e3e}
.ep.fixed i{background:#bfe8c8;color:#1f6e3e}
.q{margin:18px 0 10px;font-size:clamp(17px,1.8vw,24px);font-weight:600;color:var(--teal-deep)}
.opts{display:grid;grid-template-columns:1fr 1fr;gap:clamp(10px,1.4vw,18px)}
.opt{display:flex;align-items:center;gap:14px;text-align:left;border:0;border-radius:20px;padding:clamp(14px,1.6vw,24px);font-size:clamp(18px,2.1vw,32px);font-weight:600;min-height:clamp(70px,9vw,120px);box-shadow:0 6px 0 rgba(27,59,61,.16);line-height:1.25}
.opt .L{flex:0 0 auto;width:1.7em;height:1.7em;border-radius:50%;background:rgba(255,255,255,.75);display:grid;place-items:center;font-weight:700;font-size:.82em}
.opt:nth-child(1){background:var(--a)}.opt:nth-child(2){background:var(--b)}.opt:nth-child(3){background:var(--c)}.opt:nth-child(4){background:var(--d)}
.opt[aria-pressed=true]{outline:4px solid var(--ink);outline-offset:3px}
.opts.shown .opt{opacity:.38;filter:saturate(.6)}
.opts.shown .opt.right{opacity:1;filter:none;background:var(--mint);box-shadow:0 6px 0 #8fcb9f;outline:4px solid var(--mint-deep);outline-offset:3px}
.opts.shown .opt.right .L{background:var(--mint-deep);color:#fff}
.empty{font-size:clamp(18px,2vw,26px);color:var(--muted);padding:18px 4px 4px}
.rail{display:flex;flex-direction:column;gap:14px}
.rcard{background:rgba(255,255,255,.92);border-radius:22px;padding:16px 18px;box-shadow:0 8px 22px rgba(57,126,131,.1)}
.lab{font-size:12px;letter-spacing:.12em;text-transform:uppercase;font-weight:700;color:var(--pink-deep);margin-bottom:6px}
.sname{font-weight:700;font-size:clamp(17px,1.7vw,22px);margin:0 0 6px}
.rule{font-size:clamp(14px,1.35vw,17px);line-height:1.45;color:var(--muted);margin:0}
.why{font-size:clamp(16px,1.6vw,21px);line-height:1.45;font-weight:500;margin:0}
.rbtn{width:100%;text-align:left;background:#fff;border:2px solid var(--line);border-radius:18px;padding:14px 16px;font-weight:700;font-size:clamp(16px,1.6vw,20px);box-shadow:0 4px 0 var(--line)}
.rbtn.main{background:var(--teal-deep);border-color:var(--teal-deep);color:#fff;box-shadow:0 4px 0 #285b5f}
.rbtn:disabled{opacity:.45;cursor:default}
.finish{text-align:center;padding:clamp(18px,3vw,48px) 10px}
.finish h2{font-size:clamp(30px,4vw,54px);margin:0 0 10px}
.finish p{font-size:clamp(17px,1.8vw,24px);color:var(--muted);margin:0 auto 22px;max-width:30em}
.frow{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.fbtn{border:0;border-radius:99px;padding:14px 26px;font-weight:700;font-size:clamp(17px,1.8vw,22px);background:#fff;box-shadow:0 5px 0 var(--line)}
.fbtn.main{background:var(--pink);color:#fff;box-shadow:0 5px 0 var(--pink-deep)}
@media (max-width:860px){.grid{grid-template-columns:1fr}.opts{grid-template-columns:1fr}.pills{margin:0}.where{display:none}}
@media (prefers-reduced-motion:no-preference){.opt,.pill,.play{transition:transform .12s ease,opacity .2s ease}}

.rate{display:flex;flex-direction:column;gap:10px}
.rate button{border:0;border-radius:18px;padding:14px 16px;text-align:left;font-weight:700;font-size:clamp(16px,1.6vw,21px);box-shadow:0 5px 0 rgba(27,59,61,.16)}
.r3{background:var(--mint)}.r2{background:var(--yellow)}.r1{background:var(--b)}
.skip{background:none;border:0;color:var(--muted);font-size:15px;text-decoration:underline;padding:6px;align-self:center}
.opt{cursor:pointer;font-family:inherit;color:inherit;touch-action:manipulation;-webkit-tap-highlight-color:transparent}.opts.shown .opt{cursor:default}.opts.shown .opt.wrongpick{opacity:1;filter:none;outline:4px solid var(--pink-deep);outline-offset:3px}
.topbtn{margin-left:auto;background:#fff;border:2px solid var(--line);border-radius:99px;padding:10px 18px;font-weight:700;color:var(--teal-deep);box-shadow:0 4px 0 var(--line)}
.rep{display:flex;flex-direction:column;gap:12px;margin-top:6px}
.rrow{display:grid;grid-template-columns:minmax(150px,1.1fr) minmax(0,2fr) auto;gap:14px;align-items:center;background:#fff;border-radius:18px;padding:12px 18px}
.rname{font-weight:700;font-size:clamp(16px,1.6vw,20px)}
.rname small{display:block;font-weight:500;color:var(--muted);font-size:13px;margin-top:2px}
.bar3{display:flex;height:22px;border-radius:99px;overflow:hidden;background:#eee}
.bar3 i{display:block;height:100%}.bar3 .m{background:var(--mint-deep)}.bar3 .s{background:#e9cf3d}.bar3 .f{background:var(--pink)}
.verdict{font-weight:700;font-size:14px;padding:6px 12px;border-radius:99px;white-space:nowrap}
.v-re{background:#fde4e9;color:var(--pink-deep)}.v-rv{background:#fff4b8;color:#7a6700}.v-so{background:#dff3e5;color:#1f6e3e}
.legend{display:flex;gap:16px;flex-wrap:wrap;font-size:14px;color:var(--muted);margin:4px 0 6px}
.legend b{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:6px;vertical-align:-1px}
.sum{white-space:pre-wrap;font-size:14px}
@media (max-width:700px){.rrow{grid-template-columns:1fr}}

.pvbar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;background:#fff;border:2px solid var(--line);border-radius:18px;padding:12px 16px;margin:0 0 16px}
.pvbar b{color:var(--teal-deep)}
.pvbar span{flex:1 1 260px;font-size:clamp(15px,1.5vw,19px);line-height:1.4}
.buy{background:var(--pink);color:#fff;border:0;border-radius:99px;padding:10px 20px;font-weight:700;text-decoration:none;box-shadow:0 4px 0 var(--pink-deep);white-space:nowrap}
.lnk{color:var(--teal-deep);font-weight:600;font-size:15px}
.unit small,.wk small{display:block;font-weight:500;font-size:12px;color:var(--muted);margin-top:3px}
.unit.locked,.wk.locked{opacity:.55}
a.unit,a.wk{text-decoration:none;color:inherit;display:block}
.adminbar{font-size:13px;margin:0 0 8px}.adminbar a{color:var(--teal-deep)}
.gchips{display:flex;gap:8px;flex-wrap:wrap}.gchips a{text-decoration:none}
.chip.on{background:var(--teal-deep);color:#fff}

.confetti{position:fixed;inset:0;pointer-events:none;z-index:50}
@keyframes shk{0%,100%{transform:translateX(0)}15%{transform:translateX(-12px)}30%{transform:translateX(10px)}45%{transform:translateX(-8px)}60%{transform:translateX(6px)}75%{transform:translateX(-3px)}}
.shake{animation:shk .5s ease}
.rail #nextpart{margin-top:4px;text-align:center}
</style>
</head>
<body>
<div class="app" id="app"></div>
<script>
const DATA = /*MMDE_DATA*/[];
const SK = {"plural": ["Regular plural nouns", "Add s or es to show more than one. Change y to i and add es when a consonant comes before the y."], "present": ["Present tense verbs", "Use a present tense verb that matches the subject, and keep the whole paragraph in the present."], "sva": ["Subject-verb agreement", "The verb must match the subject. Use a singular verb with one person or thing and a plural verb with more than one."], "simplesent": ["Complete sentences", "A complete sentence has a subject and a verb and tells a whole idea."], "modifiers": ["Adjectives and adverbs", "An adjective describes a noun. An adverb tells how, and many end in ly."], "irrpast": ["Irregular past tense verbs", "Some verbs change their spelling in the past tense: go becomes went, and bring becomes brought."], "regtense": ["Past, present and future verbs", "Past verbs usually end in ed, and future verbs use will. Time words give clues."], "conj": ["Joining words", "And adds, but shows a difference, so shows a result, and or shows a choice."], "consistent": ["Keeping the same tense", "Keep the verbs in one tense in a paragraph unless the time really changes."], "quotes": ["Quotation marks and commas", "Punctuation like commas, periods and question marks goes inside the closing quotation marks."], "simpletense": ["Past, present and future verbs", "Time words like yesterday, every day and tomorrow tell which tense to use."], "pronouns": ["Pronouns", "Use I, he, she, we and they as subjects. Use me, him, her, us and them after verbs and words like to."], "fragrunon": ["Fragments and run-ons", "A complete sentence needs a subject and a verb. A run-on needs a comma and a joining word, or a period."], "address": ["Commas in direct address", "Use a comma to set off the name of the person you are talking to."], "dialogue": ["Commas and quotation marks in dialogue", "A comma separates the words that tell who is talking from the quotation, and ending punctuation goes inside the quotation marks."], "compound": ["Compound sentences", "Put a comma before and, but or so when it joins two complete sentences."], "irrplural": ["Irregular plural nouns", "Some nouns change in a special way to show more than one, like children, feet, mice and geese."], "clauses": ["Main and subordinate clauses", "Put a comma after a beginning clause that starts with a word like when, because or although."], "appositive": ["Appositives", "Use commas before and after words that rename the noun next to them."], "spoken": ["Written and spoken English", "Written English leaves out spoken shortcuts like ain't, gonna and gotta."], "comparing": ["Comparing with adjectives and adverbs", "Add er to compare two things and est to compare more than two. Good changes to better and best, and bad to worse and worst."], "progressive": ["Progressive verb tenses", "A progressive verb uses am, is, are, was or were with an ing verb to show something in progress."], "perfect": ["Perfect verb tenses", "Use has, have or had with the past participle, like has eaten and have gone."], "possessive": ["Possessive nouns", "An apostrophe and s show that one person owns something. For more than one owner that ends in s, the apostrophe goes after the s."], "svintervening": ["Subject-verb agreement with words in between", "Find the real subject. Words like of, with and next to do not change the verb."], "modals": ["Helping verbs like can and will", "A helping verb like can, could, should, will or must is followed by the plain form of the verb."], "subordinate": ["Complex sentences", "Put a comma after a beginning clause. Do not use a comma when the clause comes at the end."], "prepos": ["Prepositions", "A preposition like on, to, from or with tells where, when or how, and a pronoun after it must be me, him, her, us or them."], "endpunct": ["End punctuation", "Telling sentences end with a period, questions end with a question mark, and strong feelings end with an exclamation point."], "contractions": ["Contractions", "An apostrophe takes the place of the missing letters in a contraction, like can't for can not."], "capgeo": ["Capitalizing place names", "Names of real places, like cities, states, rivers and parks, begin with capital letters."], "capholiday": ["Capitalizing holidays and product names", "Names of holidays and brand names begin with capital letters."], "collective": ["Collective nouns", "A collective noun names a group, like a flock of birds or a team of players."], "reflexive": ["Reflexive pronouns", "Reflexive pronouns end in self or selves, like myself, himself and themselves."], "lettercommas": ["Commas in letters", "Put a comma after the greeting and the closing of a letter, like Dear Sam, and Love, Mia."], "formal": ["Formal and informal English", "In school writing, use formal words instead of chatty, informal ones."], "prepphrase": ["Prepositional phrases", "A preposition like in, on, between or among starts a phrase that tells where, when or how."], "adjorder": ["Order of adjectives", "Adjectives go in order: number, opinion, size, age, shape, color, then what it is made of."], "pronante": ["Pronoun agreement", "A pronoun must match the noun it stands for, so one person gets he or she and more than one gets they."], "confused": ["Frequently confused words", "Some words sound alike but have different meanings, like their, there and they're."], "reladv": ["Relative adverbs", "Use where for places, when for times and why for reasons."], "relpron": ["Relative pronouns", "Use who for people, which for things and animals, and whose to show ownership."], "suffixes": ["Adding suffixes", "When you add a suffix, you sometimes drop the e, double the last letter or change y to i."], "caps": ["Capital letters", "Capitalize the first word of a sentence, the word I, and names of people, places, days and months."], "tenseshift": ["Verb tense", "Keep verbs in the same tense unless the time really changes."], "pastperfect": ["Past perfect tense", "Use had with the past participle to show that one past action happened before another."], "conditional": ["Verb tense for conditions", "After if, use the present tense to talk about the future, like If it rains, we will stay in."], "commas": ["Commas", "Use commas after introductory words, between items in a list, in dates, and before a name you are speaking to."], "conjstart": ["Conjunctions", "Join two complete sentences with a comma and a conjunction, or use a period between them."], "agreement": ["Subject-verb agreement", "Find the real subject, then make the verb match it."], "correlative": ["Correlative conjunctions", "Some joining words come in pairs: either and or, neither and nor, both and and, not only and but also."], "articles": ["A and an", "Use a before a consonant sound and an before a vowel sound."], "demonstr": ["This, that, these and those", "Use this and that for one thing, and these and those for more than one."], "indefinite": ["Words like everyone and nobody", "Words like everyone, someone and nobody mean one, so they use verbs like is and has."], "adjectives": ["Adjectives", "An adjective describes a noun, and some adjectives compare with er and est."], "being": ["Was, were, is, are and will be", "Use is and was with one, are and were with more than one, and will be for the future."], "compound1": ["Compound sentences", "Two complete sentences can be joined with a joining word like and, but, or so."], "possessive1": ["Possessive nouns", "An apostrophe and s show that something belongs to one person or animal, like the dog's bowl."], "spiral": ["Friday review", "Five parts from skills you have practiced all year."]};
const MMC = window.MM || {full:true, grade:3, grades:[{g:3,url:"#",owned:true}]};
const GR = MMC.grade || 3;
const PV = MMC.full ? null : (MMC.pv || null);
const LET=["A","B","C","D"];
const $=id=>document.getElementById(id);
const esc=s=>String(s).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");
const KEY="mm_de_g"+GR+"_results";
let R={}; try{R=JSON.parse(localStorage.getItem(KEY)||"{}")||{}}catch(e){R={}}
const save=()=>{try{localStorage.setItem(KEY,JSON.stringify(R))}catch(e){}};
const startW = PV && PV.stage==="locked" ? (PV.unit-1)*3+PV.week : (DATA[0]?DATA[0].w:1);
let S={w:startW,d:1,view:"home",sel:1,shown:{},pick:{},finished:false};
const unitOf=w=>Math.ceil(w/3), wkIn=w=>((w-1)%3)+1;
const para=(w,d)=>DATA.find(p=>p.w===w&&p.d===d);
const rkey=n=>S.w+"-"+S.d+"-"+n;
const sName=k=>(SK[k]||[k])[0];
const canPlay=w=>!!para(w,1);

function buyLinks(){
  return `<a class="buy" href="${esc(MMC.buy||"#")}">Unlock the full year</a>${MMC.loggedIn?"":` <a class="lnk" href="${esc(MMC.login||"#")}">Already have it? Log in</a>`}`;
}
function pvBar(){
  if(!PV) return "";
  let msg;
  if(PV.stage==="pick") msg=`<b>Which unit are you on?</b> Pick your unit to try a week of Grade ${GR} free.`;
  else if(PV.stage==="week") msg=`<b>Unit ${PV.unit}: which week are you on?</b> Pick your week to try five days free.`;
  else msg=`<b>Free preview: Unit ${PV.unit}, Week ${PV.week}.</b> The full year has every day of all 10 units.`;
  return `<div class="pvbar"><span>${msg}</span>${buyLinks()}</div>`;
}
function home(){
  S.view="home";
  const u=unitOf(S.w), wi=wkIn(S.w), nr=Object.keys(R).length;
  const adm=MMC.admin?`<div class="adminbar"><a href="${esc(MMC.admin.url)}">${esc(MMC.admin.label)}</a></div>`:"";
  const gl=(MMC.grades||[]).length>1?`<div class="gchips">${MMC.grades.map(x=>`<a class="chip ${x.g===GR?"on":""}" href="${esc(x.url)}">Grade ${x.g}</a>`).join("")}</div>`:`<span class="chip">Grade ${GR}</span>`;
  let units, weeks="", days="", go="";
  if(PV && PV.stage==="pick"){
    units=[...Array(10)].map((_,i)=>`<a class="unit" href="${esc(PV.u[i])}">U${i+1}<small>Try free</small></a>`).join("");
  } else if(PV && PV.stage==="week"){
    units=[...Array(10)].map((_,i)=>`<a class="unit" href="${esc(PV.u[i])}" aria-pressed="${i+1===PV.unit}">U${i+1}<small>${i+1===PV.unit?"Chosen":"Try free"}</small></a>`).join("");
    weeks=`<div class="line">Unit ${PV.unit}</div><div class="weeks">${[0,1,2].map(k=>`<a class="wk" href="${esc(PV.w[k])}">Week ${k+1}<small>Try free</small></a>`).join("")}</div>`;
  } else {
    units=[1,2,3,4,5,6,7,8,9,10].map(n=>{const ok=canPlay((n-1)*3+1)||canPlay((n-1)*3+2)||canPlay((n-1)*3+3);
      return ok?`<button class="unit" data-u="${n}" aria-pressed="${n===u}">U${n}</button>`:`<a class="unit locked" href="${esc(MMC.buy||"#")}">U${n}<small>🔒 Full year</small></a>`}).join("");
    weeks=`<div class="line">Unit ${u}</div><div class="weeks">${[1,2,3].map(k=>{const w=(u-1)*3+k;return canPlay(w)?`<button class="wk" data-k="${k}" aria-pressed="${k===wi}">Week ${k}</button>`:`<a class="wk locked" href="${esc(MMC.buy||"#")}">Week ${k}<small>🔒 Full year</small></a>`}).join("")}</div>`;
    days=`<div class="days">${[1,2,3,4,5].map(d=>{const q=para(S.w,d);return `<button class="day" data-d="${d}" aria-pressed="${d===S.d}">Day ${d}<div class="dots">${q.items.map(()=>`<i></i>`).join("")}</div></button>`}).join("")}</div>`;
    go=`<div class="go"><button class="play" id="play">▶ Play Week ${wi}, Day ${S.d}</button></div>`;
  }
  $("app").innerHTML=`${adm}<div class="brand"><div class="logo">✎</div><h1>Daily Editing</h1><button class="topbtn" id="rep">📊 Class report${nr?` (${nr})`:""}</button></div>
  <p class="tag">A short paragraph a day. Students edit the underlined parts.</p>${pvBar()}
  <div class="panel"><div class="chips">${gl}<span class="chip">30 weeks</span></div>
  <div class="units">${units}</div>${weeks}${days}${go}</div>`;
  document.querySelectorAll("button.unit").forEach(b=>b.onclick=()=>{const n=+b.dataset.u;S.w=[1,2,3].map(k=>(n-1)*3+k).find(canPlay);S.d=1;home()});
  document.querySelectorAll("button.wk").forEach(b=>b.onclick=()=>{S.w=(unitOf(S.w)-1)*3+ +b.dataset.k;S.d=1;home()});
  document.querySelectorAll(".day").forEach(b=>b.onclick=()=>{S.d=+b.dataset.d;home()});
  if($("play"))$("play").onclick=start; $("rep").onclick=report;
}
function start(){S.shown={};S.pick={};S.sel=1;S.finished=false;S.view="play";play()}
function passage(p){
  return esc(p.text).replace(/\{(\d):([^}]*)\}/g,(m,k,t)=>{
    const it=p.items.find(i=>i.n===+k), cls=["ep"];
    if(+k===S.sel)cls.push("sel");
    let txt=t;
    if(S.shown[k]){cls.push("fixed"); if(!it.asis) txt=esc(it.opts[it.ans]);}
    return `<span class="${cls.join(" ")}" data-n="${k}"><i>${k}</i><u>${txt}</u></span>`;
  });
}
function nextUnrated(p){return p.items.find(i=>!R[rkey(i.n)])}
function rate(v){
  const p=para(S.w,S.d), it=p.items.find(i=>i.n===S.sel);
  R[rkey(it.n)]={s:it.k||p.skill,v:v}; save();
  goNext();
}
function goNext(){
  const p=para(S.w,S.d);
  const nx=p.items.find(i=>i.n>S.sel&&!S.shown[i.n])||p.items.find(i=>!S.shown[i.n]);
  if(nx){S.sel=nx.n;play()} else {S.finished=true;play();celebrate(true)}
}
/* little celebrations: confetti for a right answer, a shake for a wrong one */
const calm=()=>{try{return matchMedia("(prefers-reduced-motion: reduce)").matches}catch(e){return false}};
function celebrate(big){
  if(calm())return;
  const c=document.createElement("canvas"); c.className="confetti"; c.width=innerWidth; c.height=innerHeight; document.body.appendChild(c);
  const x=c.getContext("2d"), cols=["#77cdd0","#f2748a","#fbea81","#d9ccf3","#bfe8c8","#397e83"], n=big?180:110, ps=[];
  for(let i=0;i<n;i++) ps.push({x:innerWidth*(big?Math.random():.35+Math.random()*.3), y:big?-20-Math.random()*innerHeight*.4:innerHeight*.55, vx:(Math.random()-.5)*(big?4:14), vy:big?2+Math.random()*3:-(8+Math.random()*9), r:5+Math.random()*6, a:Math.random()*6, va:(Math.random()-.5)*.3, c:cols[i%cols.length]});
  let f=0; (function tick(){ x.clearRect(0,0,c.width,c.height); f++;
    ps.forEach(p=>{p.vy+=.32; p.x+=p.vx; p.y+=p.vy; p.a+=p.va; x.save(); x.translate(p.x,p.y); x.rotate(p.a); x.fillStyle=p.c; x.fillRect(-p.r/2,-p.r/3,p.r,p.r*.66); x.restore();});
    if(f<(big?170:110)) requestAnimationFrame(tick); else c.remove(); })();
}
function shake(el){ if(!el||calm())return; el.classList.remove("shake"); void el.offsetWidth; el.classList.add("shake"); }
function nextDay(){
  let w=S.w,d=S.d+1; if(d>5){d=1;w++} if(w>30)w=1;
  return para(w,d)?{w,d}:null;
}
function play(sc){
  S.view="play";
  const p=para(S.w,S.d), n=p.items.length, it=p.items.find(i=>i.n===S.sel), shown=!!S.shown[S.sel];
  let h=`<div class="bar"><button class="ibtn" id="home" aria-label="Back to the picker">⌂</button><span class="where">Unit ${unitOf(S.w)} · Week ${wkIn(S.w)} · Day ${S.d}</span>
  <div class="pills">${p.items.map(i=>`<button class="pill ${R[rkey(i.n)]?"done":""}" data-n="${i.n}" aria-current="${!S.finished&&i.n===S.sel}">${i.n}</button>`).join("")}</div>
  <button class="ibtn" id="fs" aria-label="Full screen">⛶</button></div>`;
  if(S.finished){
    const c={1:0,2:0,3:0}; p.items.forEach(i=>{const r=R[rkey(i.n)]; if(r)c[r.v]++});
    const nd=nextDay();
    const nextBtn=nd?`<button class="fbtn main" id="next">Next day ▶</button>`:(PV?`<a class="fbtn main" style="text-decoration:none" href="${esc(MMC.buy||"#")}">Unlock the full year</a>`:"");
    h+=`<div class="card finish"><h2>Nice editing!</h2><p>Today: ${c[3]} solid, ${c[2]} some, ${c[1]} to reteach.</p><div class="frow">${nextBtn}<button class="fbtn" id="again">Play again</button><button class="fbtn" id="rep2">📊 Class report</button><button class="fbtn" id="home2">Picker</button></div></div>`;
    $("app").innerHTML=h; wire(p); return;
  }
  const sk=SK[p.skill]||["",""], ik=SK[it.k||p.skill]||sk;
  h+=`<div class="grid"><div class="card">
    <span class="skillchip">${esc(p.skill==="spiral"?"Friday review":sk[0])}</span>
    <p class="para" id="para">${passage(p)}</p>
    <div class="opts ${shown?"shown":""}" id="opts">${it.opts.map((o,i)=>`<button class="opt ${shown&&i===it.ans?"right":""} ${shown&&S.pick[S.sel]===i&&i!==it.ans?"wrongpick":""}" data-i="${i}"><span class="L">${LET[i]}</span><span>${esc(o)}</span></button>`).join("")}
    <button class="opt ${shown&&it.ans===3?"right":""} ${shown&&S.pick[S.sel]===3&&it.ans!==3?"wrongpick":""}" data-i="3"><span class="L">D</span><span>correct as is</span></button></div>
  </div>
  <div class="rail">
   ${shown?`<div class="rcard"><div class="lab">${esc(ik[0])}</div><p class="why">${esc(it.why)}</p></div>
    <div class="rate"><div class="lab" style="margin:2px 4px">How did the class do?</div>
      <button class="r3" data-v="3">😀 Most got it</button><button class="r2" data-v="2">🤔 Some got it</button><button class="r1" data-v="1">🔁 Few got it</button></div>
    <button class="rbtn main" id="nextpart">${p.items.some(i=>i.n!==S.sel&&!S.shown[i.n])?"Next question ▶":"Finish ▶"}</button>`
   :`<button class="rbtn main" id="reveal">👀 Show the answer</button>`}
  </div></div>`;
  $("app").innerHTML=h; wire(p); fit();
  if(sc&&innerWidth<=860){const r=document.querySelector(".rate");if(r)r.scrollIntoView({behavior:"smooth",block:"center"})}
}
/* shrink the paragraph and choices until the whole card fits on the projector screen */
function fit(){
  if(innerWidth<=860) return;
  const pa=$("para"), op=$("opts"); if(!pa||!op) return;
  pa.style.fontSize=""; op.style.fontSize="";
  document.querySelectorAll("#opts .opt").forEach(o=>{o.style.fontSize="";o.style.minHeight="";o.style.padding=""});
  let f=parseFloat(getComputedStyle(pa).fontSize), g=parseFloat(getComputedStyle(op.querySelector(".opt")).fontSize), guard=0;
  const over=()=>op.getBoundingClientRect().bottom>innerHeight-8;
  while(over() && guard++<40 && f>16){
    f-=1; g=Math.max(15,g-0.6);
    pa.style.fontSize=f+"px";
    document.querySelectorAll("#opts .opt").forEach(o=>{o.style.fontSize=g+"px";o.style.minHeight="0";o.style.padding="10px 14px"});
  }
}
addEventListener("resize",()=>{if(S.view==="play"&&!S.finished)fit()});
function wire(p){
  const g=id=>$(id);
  if(g("home"))g("home").onclick=home; if(g("home2"))g("home2").onclick=home;
  if(g("rep2"))g("rep2").onclick=report;
  if(g("fs"))g("fs").onclick=()=>{try{(document.fullscreenElement?document.exitFullscreen():document.documentElement.requestFullscreen()).catch(()=>{})}catch(e){}};
  const jump=n=>{S.sel=n;S.finished=false;play()};
  document.querySelectorAll(".pill").forEach(b=>b.onclick=()=>jump(+b.dataset.n));
  document.querySelectorAll(".ep").forEach(b=>b.onclick=()=>jump(+b.dataset.n));
  if(g("reveal"))g("reveal").onclick=()=>{S.shown[S.sel]=true;play(true)};
  document.querySelectorAll(".opt").forEach(b=>b.onclick=()=>{if(S.shown[S.sel])return;const i=+b.dataset.i, it=p.items.find(x=>x.n===S.sel);S.pick[S.sel]=i;S.shown[S.sel]=true;play(true);
    if(i===it.ans) celebrate(false); else shake(document.querySelector(`#opts .opt[data-i="${i}"]`));});
  if(g("nextpart"))g("nextpart").onclick=goNext;
  document.querySelectorAll(".rate button").forEach(b=>b.onclick=()=>rate(+b.dataset.v));
  if(g("next"))g("next").onclick=()=>{const nd=nextDay(); if(nd){S.w=nd.w;S.d=nd.d;start()}};
  if(g("again"))g("again").onclick=()=>{p.items.forEach(i=>delete R[rkey(i.n)]);save();start()};
}
function agg(){
  const A={};
  Object.values(R).forEach(r=>{const a=A[r.s]||(A[r.s]={m:0,s:0,f:0,n:0});a.n++; if(r.v===3)a.m++; else if(r.v===2)a.s++; else a.f++;});
  return Object.entries(A).map(([k,a])=>{a.need=(a.f*2+a.s)/(2*a.n);a.k=k;return a}).sort((x,y)=>y.need-x.need||y.n-x.n);
}
const verdict=a=>a.need>=.5?["Reteach","v-re"]:a.need>=.25?["Review","v-rv"]:["Solid","v-so"];
function report(){
  S.view="report";
  const rows=agg(), total=Object.keys(R).length;
  let body;
  if(!rows.length) body=`<div class="card"><p class="empty">No results yet. After you show an answer, tap how the class did, and the report builds here.</p></div>`;
  else body=`<div class="legend"><span><b style="background:var(--mint-deep)"></b>Most got it</span><span><b style="background:#e9cf3d"></b>Some</span><span><b style="background:var(--pink)"></b>Few</span></div><div class="rep">`+rows.map(a=>{const v=verdict(a);const pc=x=>Math.round(x/a.n*100);return `<div class="rrow"><div class="rname">${esc(sName(a.k))}<small>${a.n} part${a.n>1?"s":""} checked</small></div><div class="bar3"><i class="m" style="width:${pc(a.m)}%"></i><i class="s" style="width:${pc(a.s)}%"></i><i class="f" style="width:${pc(a.f)}%"></i></div><span class="verdict ${v[1]}">${v[0]}</span></div>`}).join("")+`</div>`;
  const need=rows.filter(a=>a.need>=.25);
  const tip=need.length?`<div class="rcard" style="margin-top:14px"><div class="lab">Teach next</div>${need.slice(0,3).map(a=>`<p class="why"><b>${esc(sName(a.k))}.</b> ${esc((SK[a.k]||["",""])[1])}</p>`).join("")}</div>`:"";
  $("app").innerHTML=`<div class="bar"><button class="ibtn" id="home" aria-label="Back">⌂</button><span class="where">Class report · ${total} part${total===1?"":"s"}</span><button class="topbtn" id="copy">Copy summary</button><button class="topbtn" style="margin-left:0" id="clear">Clear</button></div><div class="panel">${body}${tip}<p class="note" style="margin-top:14px">Saved only in this browser on this computer.</p></div>`;
  $("home").onclick=home;
  $("copy").onclick=()=>{const txt="Daily Editing class report (Grade "+GR+")\n"+rows.map(a=>`${sName(a.k)}: ${verdict(a)[0]} (most ${a.m}, some ${a.s}, few ${a.f})`).join("\n");try{navigator.clipboard.writeText(txt).then(()=>{$("copy").textContent="Copied ✓"}).catch(()=>{})}catch(e){}};
  $("clear").onclick=()=>{if($("clear").dataset.sure){R={};save();report()}else{$("clear").dataset.sure=1;$("clear").textContent="Tap again to clear"}};
}
document.addEventListener("keydown",e=>{
  if(S.view!=="play"||S.finished)return; const p=para(S.w,S.d), n=p.items.length;
  if(/^[1-5]$/.test(e.key)&&+e.key<=n){S.sel=+e.key;play()}
  else if(e.key==="ArrowRight"){ const b=$("nextpart"); if(b)b.click(); }
  else if(e.key===" "||e.key==="Enter"){ if(document.activeElement&&document.activeElement.tagName==="BUTTON")return; e.preventDefault(); const r=$("reveal"); if(r)r.click(); }
});
home();

</script>
</body>
</html>
