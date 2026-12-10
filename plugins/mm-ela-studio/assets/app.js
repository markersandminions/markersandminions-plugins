/* ELA Studio app. Built from src/ parts. */
(function () {
"use strict";
const B = window.MMES || {};
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const esc = t => String(t == null ? "" : t).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const norm = t => String(t || "").toLowerCase().replace(/[‘’]/g, "'").replace(/[“”]/g, '"').replace(/\s+/g, " ").trim();
const normLoose = t => norm(t).replace(/[.,!?;:"']/g, "").trim();
const sleep = ms => new Promise(r => setTimeout(r, ms));
const STAR = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3 6.1 20.6l1.3-6.6L2.5 9.4l6.6-.8z"/></svg>';

async function api(path, opts = {}) {
  const o = { method: opts.method || "GET", headers: { "X-WP-Nonce": B.nonce }, credentials: "same-origin" };
  let url = B.rest + path;
  if (opts.query) url += (url.includes("?") ? "&" : "?") + new URLSearchParams(opts.query).toString();
  if (opts.form) { o.body = opts.form; }
  else if (opts.body) { o.headers["Content-Type"] = "application/json"; o.body = JSON.stringify(opts.body); }
  const r = await fetch(url, o);
  let j = null;
  try { j = await r.json(); } catch (e) { }
  if (!r.ok) throw new Error((j && j.message) || "Something went wrong. Try again.");
  return j;
}

/* ---------- sounds, confetti, toast (same engine as Rivers Word Lab) ---------- */
const FX=(()=>{const cv=document.getElementById("fx"),ctx=cv.getContext("2d");const COLORS=["#ff5a5f","#3d8bff","#ffb800","#22b06b","#8f5bff","#00b5c8","#ff8a3d"];let parts=[],raf=0,ac=null,muted=false;
 let calm=false;try{calm=matchMedia("(prefers-reduced-motion: reduce)").matches;}catch(e){}
 function size(){const d=devicePixelRatio||1;cv.width=innerWidth*d;cv.height=innerHeight*d;ctx.setTransform(d,0,0,d,0,0);}addEventListener("resize",size);size();
 function tick(){ctx.clearRect(0,0,innerWidth,innerHeight);parts=parts.filter(p=>p.y<innerHeight+40&&p.life-->0);
  for(const p of parts){p.vy+=p.g;p.vx*=.99;p.x+=p.vx;p.y+=p.vy;p.r+=p.vr;ctx.save();ctx.translate(p.x,p.y);ctx.rotate(p.r);ctx.fillStyle=p.c;
   if(p.shape===0)ctx.fillRect(-p.s/2,-p.s/4,p.s,p.s/2);else if(p.shape===1){ctx.beginPath();ctx.arc(0,0,p.s/3,0,7);ctx.fill();}
   else{ctx.beginPath();for(let i=0;i<5;i++){const a=i*1.2566-1.5708;ctx.lineTo(Math.cos(a)*p.s/2,Math.sin(a)*p.s/2);const b=a+.6283;ctx.lineTo(Math.cos(b)*p.s/5,Math.sin(b)*p.s/5);}ctx.fill();}ctx.restore();}
  raf=parts.length?requestAnimationFrame(tick):0;}
 function burst(n=70,x=innerWidth/2,y=innerHeight*.4){if(calm)n=Math.min(n,15);for(let i=0;i<n;i++){const a=Math.random()*Math.PI*2,v=4+Math.random()*9;parts.push({x,y,vx:Math.cos(a)*v,vy:Math.sin(a)*v-6,g:.32,r:Math.random()*6,vr:(Math.random()-.5)*.4,s:8+Math.random()*9,c:COLORS[i%COLORS.length],shape:i%3,life:220});}if(!raf)raf=requestAnimationFrame(tick);}
 function rain(ms=2600){const end=Date.now()+ms;(function drop(){for(let i=0;i<(calm?2:6);i++)parts.push({x:Math.random()*innerWidth,y:-20,vx:(Math.random()-.5)*2,vy:2+Math.random()*3,g:.06,r:Math.random()*6,vr:(Math.random()-.5)*.3,s:9+Math.random()*9,c:COLORS[Math.floor(Math.random()*COLORS.length)],shape:Math.floor(Math.random()*3),life:500});if(!raf)raf=requestAnimationFrame(tick);if(Date.now()<end)setTimeout(drop,60);})();}
 function tone(notes,type="triangle",gap=.09,vol=.16){if(muted)return;try{ac=ac||new(window.AudioContext||window.webkitAudioContext)();if(ac.state==="suspended")ac.resume();notes.forEach((f,i)=>{const o=ac.createOscillator(),g=ac.createGain(),t=ac.currentTime+i*gap;o.type=type;o.frequency.value=f;g.gain.setValueAtTime(0,t);g.gain.linearRampToValueAtTime(vol,t+.02);g.gain.exponentialRampToValueAtTime(.001,t+.35);o.connect(g).connect(ac.destination);o.start(t);o.stop(t+.4);});}catch(e){}}
 let tt=0;function toast(text,kind=""){const el=document.getElementById("toast");el.textContent=text;el.className=kind+" show";clearTimeout(tt);tt=setTimeout(()=>{el.className=kind;},1600);}
 return{burst,rain,toast,
  ding(el){tone([784,1047]);if(el){const r=el.getBoundingClientRect();burst(26,r.left+r.width/2,r.top+r.height/2);}},
  win(){tone([523,659,784,1047]);burst(110);},
  yay(){tone([784,988,1175,1568,1319,1568],"triangle",.11);rain(3000);setTimeout(()=>burst(110,innerWidth*.3,innerHeight*.4),300);setTimeout(()=>burst(110,innerWidth*.7,innerHeight*.4),700);},
  oops(){tone([220,185],"sine",.12,.1);},
  toggle(){muted=!muted;return muted;}};})();

const CHEERS = ["Yes!", "Nailed it!", "Boom!", "You got it!", "Brilliant!", "Spot on!", "Super!", "Woo hoo!"];
const pickOne = a => a[Math.floor(Math.random() * a.length)];

/* ---------- read aloud (free, built into the browser) ---------- */
function say(text) {
  try {
    const s = window.speechSynthesis; if (!s) { FX.toast("Read aloud is not on this device", "hint"); return; }
    s.cancel();
    const u = new SpeechSynthesisUtterance(text); u.rate = 0.82; u.lang = "en-US";
    const v = s.getVoices().find(v => /en-US/.test(v.lang) && /Samantha|Google US|Aria|Jenny|Natural/i.test(v.name)) || s.getVoices().find(v => /en-US/.test(v.lang));
    if (v) u.voice = v;
    s.speak(u);
  } catch (e) { }
}

/* ---------- app state ---------- */
const S = {
  role: B.role, students: B.students || [], student: B.student || null, parentView: false,
  content: null, work: {}, std: {}, stars: 0, day: 1, strand: "read", buddy: null, tab: "setup", sel: null,
};
const key = (d, s) => d + "-" + s;
const VIDEO_TITLES = { "01": "Main Idea and Key Details", "02": "Short Vowels in Longer Words", "03": "Context Clues", "04": "Paragraph Parts", "05": "Graphic Features", "06": "Plural Nouns", "07": "Prepositional Phrases", "08": "Simple and Compound Sentences", "09": "Comparison Text Structure", "10": "Complex Sentences", "11": "Compare and Contrast Two Texts", "12": "Using a Source" };
const DAY_VIDEOS = { 1: { read: ["01"], spell: ["02"], write: [] }, 2: { read: ["03"], spell: ["02"], write: ["04"] }, 3: { read: ["05"], spell: ["06", "07"], write: ["08"] }, 4: { read: ["09"], spell: ["02"], write: ["10"] }, 5: { read: ["11"], spell: ["02"], write: ["12"] } };
const STRANDS = { read: { name: "Read", cls: "read" }, spell: { name: "Spelling", cls: "sort" }, write: { name: "Writing", cls: "write" } };

function sid() { return S.student ? S.student.id : 0; }
function q(extra) { return Object.assign(S.role === "parent" ? { student: sid() } : {}, extra || {}); }

function setStars(n, pop) {
  S.stars = n; const el = $("#stars"); if (!el) return;
  $("#starN").textContent = n;
  if (pop) { el.classList.remove("pop"); void el.offsetWidth; el.classList.add("pop"); }
}

function modal(html, onClose) {
  const m = $("#modal");
  m.innerHTML = `<div class="mback"></div><div class="mbox" role="dialog" aria-modal="true"><button class="mclose iconbtn" aria-label="Close">✕</button>${html}</div>`;
  m.hidden = false;
  const close = () => { m.hidden = true; m.innerHTML = ""; if (onClose) onClose(); };
  $(".mclose", m).onclick = close; $(".mback", m).onclick = close;
  return { el: $(".mbox", m), close };
}

function videoButtons(day, strand) {
  const list = (DAY_VIDEOS[day] || {})[strand] || [];
  if (!list.length) return "";
  return `<div class="vids">${list.map(n => `<button class="btn small vid" data-v="${n}">▶ Watch: ${esc(VIDEO_TITLES[n] || "Lesson")}</button>`).join("")}</div>`;
}
document.addEventListener("click", e => {
  const b = e.target.closest(".vid"); if (!b) return;
  const n = b.dataset.v, url = (B.videos || {})[n];
  if (!url) { FX.toast("This video is coming soon", "hint"); return; }
  modal(`<h3 class="mtitle">${esc(VIDEO_TITLES[n] || "Lesson")}</h3><div class="vframe"><iframe src="${esc(url)}" allow="autoplay; fullscreen" allowfullscreen loading="lazy"></iframe></div>`);
});

/* ---------- header ---------- */
function header() {
  const isStu = S.role === "student" || S.parentView;
  return `<header class="top">
    <div class="brand"><span class="logo" aria-label="ELA Studio"><b>E</b><b>L</b><b>A</b><b class="sp"></b><b>S</b><b>t</b><b>u</b><b>d</b><b>i</b><b>o</b></span><span class="tag">Grade 3 · Preview</span></div>
    <div class="topright">
      ${isStu ? `<button class="buddychip" id="goBuddy" title="My buddy">${S.buddy && S.buddy.buddy.char ? buddySVG(S.buddy.buddy, S.buddy.buddy.custom, 44) : "🥚"}<span>My buddy</span></button>
      <span class="stars" id="stars" aria-label="Stars">${STAR}<span id="starN">${S.stars}</span></span>
      <button class="iconbtn" id="mute" aria-label="Sound on" title="Sound">🔊</button>` : ""}
      ${S.parentView ? `<button class="btn small" id="backParent">← Parent view</button>` : ""}
      ${S.role === "parent" && !S.parentView ? `<span class="note">Parent dashboard</span>` : ""}
      ${!S.parentView ? `<a class="btn small" href="${esc(B.logout)}">Log out</a>` : ""}
    </div></header>`;
}
function bindHeader() {
  const m = $("#mute"); if (m) m.onclick = () => { const x = FX.toggle(); m.textContent = x ? "🔇" : "🔊"; };
  const g = $("#goBuddy"); if (g) g.onclick = () => buddyRoom();
  const bp = $("#backParent"); if (bp) bp.onclick = () => { S.parentView = false; parentApp(); };
}

/* ---------- boot ---------- */
async function boot() {
  try {
    S.content = await api("content", { query: { unit: 1 } });
    if (S.role === "student") { await loadStudent(); studentApp(); }
    else if (S.role === "parent") { parentApp(); }
    else $("#app").innerHTML = "<p>Please log in.</p>";
  } catch (e) { $("#app").innerHTML = `<div class="panel"><h2>Oops</h2><p>${esc(e.message)}</p></div>`; }
}
async function loadStudent() {
  const [w, b] = await Promise.all([api("work", { query: q() }), api("buddy", { query: q() })]);
  S.work = {}; (w.work || []).forEach(r => { S.work[key(r.day, r.strand)] = r; });
  S.std = w.std || {}; S.stars = w.stars || 0; S.buddy = b;
  const open = B.openDays || [1];
  S.day = open.find(d => ["read", "spell", "write"].some(s => !isDone(d, s))) || open[open.length - 1];
}
function isDone(d, s) { const w = S.work[key(d, s)]; return !!(w && w.status === "submitted"); }

/* ---------- buddy: drawn in code, no illustrator needed ---------- */
const OL = "#1d2340";
function shade(hex, amt) { // amt > 0 lighter, < 0 darker
  let c = hex.replace("#", ""); if (c.length === 3) c = c.split("").map(x => x + x).join("");
  const n = parseInt(c, 16); let r = n >> 16, g = (n >> 8) & 255, b = n & 255;
  const t = amt > 0 ? 255 : 0, p = Math.abs(amt);
  r = Math.round(r + (t - r) * p); g = Math.round(g + (t - g) * p); b = Math.round(b + (t - b) * p);
  return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
}
const SLOT_BOX = { head: [64, -6, 72], face: [64, 42, 72], neck: [66, 92, 68], hand: [130, 116, 64], back: [30, 82, 140] };
const ITEM_SVG = {
  crown: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><polygon points="18,78 14,40 34,58 50,30 66,58 86,40 82,78" fill="#ffd23f"/><rect x="18" y="72" width="64" height="12" rx="3" fill="#ffb800"/><circle cx="50" cy="52" r="5" fill="#ff5a5f"/><circle cx="31" cy="64" r="4" fill="#3d8bff"/><circle cx="69" cy="64" r="4" fill="#22b06b"/></g>`,
  party: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><polygon points="50,14 28,80 72,80" fill="#3d8bff"/><path d="M39,48 L58,52 M33,64 L66,70" stroke="#ffd23f" stroke-width="6"/><polygon points="50,14 28,80 72,80" fill="none"/><circle cx="50" cy="12" r="8" fill="#ff5a5f"/></g>`,
  wizard: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><path d="M30,78 C40,50 46,24 66,6 C60,30 64,56 72,78 Z" fill="#6a3ad1"/><ellipse cx="50" cy="80" rx="40" ry="9" fill="#8f5bff"/><polygon points="52,40 55,48 63,48 57,53 59,61 52,56 45,61 47,53 41,48 49,48" fill="#ffd23f" stroke-width="2"/></g>`,
  bow: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><path d="M50,62 L18,44 L20,80 Z" fill="#ff7eb6"/><path d="M50,62 L82,44 L80,80 Z" fill="#ff7eb6"/><circle cx="50" cy="62" r="9" fill="#ff4f9a"/></g>`,
  glasses: `<g stroke="${OL}" stroke-width="4" fill="none"><circle cx="25" cy="50" r="15" fill="#ffffff" fill-opacity="0.35"/><circle cx="75" cy="50" r="15" fill="#ffffff" fill-opacity="0.35"/><path d="M40,48 Q50,42 60,48"/></g>`,
  shades: `<g stroke="${OL}" stroke-width="3"><rect x="6" y="38" width="38" height="24" rx="10" fill="#1d2340"/><rect x="56" y="38" width="38" height="24" rx="10" fill="#1d2340"/><path d="M44,46 L56,46" stroke-width="4"/><path d="M14,44 L22,44" stroke="#ffffff" stroke-width="3"/><path d="M64,44 L72,44" stroke="#ffffff" stroke-width="3"/></g>`,
  scarf: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><path d="M10,40 Q50,62 90,40 L90,56 Q50,78 10,56 Z" fill="#ff5a5f"/><path d="M62,58 L70,96 L84,92 L76,54 Z" fill="#ff5a5f"/><path d="M28,48 L30,62 M46,54 L46,68 M64,52 L62,66" stroke="#ffffff" stroke-width="4"/></g>`,
  bowtie: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><path d="M50,50 L22,34 L22,66 Z" fill="#00b5c8"/><path d="M50,50 L78,34 L78,66 Z" fill="#00b5c8"/><rect x="42" y="42" width="16" height="16" rx="4" fill="#008796"/></g>`,
  wand: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><path d="M30,92 L58,40" stroke-width="7" stroke="#8a5a00"/><path d="M30,92 L58,40" stroke-width="3" stroke="#d38a00"/><polygon points="62,10 69,28 88,28 73,40 79,58 62,47 45,58 51,40 36,28 55,28" fill="#ffd23f"/></g>`,
  book: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><rect x="20" y="22" width="60" height="62" rx="5" fill="#22b06b"/><rect x="26" y="22" width="8" height="62" fill="#16804c"/><rect x="42" y="36" width="30" height="10" rx="3" fill="#ffffff"/></g>`,
  balloon: `<g stroke="${OL}" stroke-width="3"><path d="M50,64 Q46,80 54,96" fill="none" stroke-width="2"/><ellipse cx="50" cy="34" rx="24" ry="28" fill="#ff5a5f"/><path d="M46,62 L54,62 L50,68 Z" fill="#ff5a5f"/><ellipse cx="41" cy="24" rx="5" ry="8" fill="#ffffff" fill-opacity="0.6" stroke="none"/></g>`,
  cape: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><path d="M28,6 L72,6 L94,94 Q50,84 6,94 Z" fill="#e23d55"/><path d="M28,6 L72,6" stroke-width="5"/></g>`,
  backpack: `<g stroke="${OL}" stroke-width="3" stroke-linejoin="round"><rect x="10" y="20" width="80" height="70" rx="18" fill="#ffb800"/><rect x="24" y="52" width="52" height="26" rx="8" fill="#ffd23f"/></g>`,
};
const ITEM_NAMES = { crown: "Crown", party: "Party hat", wizard: "Wizard hat", bow: "Bow", glasses: "Glasses", shades: "Sunglasses", scarf: "Scarf", bowtie: "Bow tie", wand: "Star wand", book: "Book", balloon: "Balloon", cape: "Cape", backpack: "Backpack" };
const CHAR_NAMES = { dragon: "Dragon", unicorn: "Unicorn", fairy: "Fairy", robot: "Robot", phoenix: "Phoenix", mermaid: "Mermaid", alien: "Space Alien", yeti: "Snow Yeti" };
const BUDDY_COLORS = ["#8f5bff", "#22b06b", "#3d8bff", "#ff5a5f", "#ff8a3d", "#00b5c8", "#ff7eb6", "#ffb800"];
const CHAR_START = { dragon: "#22b06b", unicorn: "#ff7eb6", fairy: "#8f5bff", robot: "#3d8bff", phoenix: "#ff8a3d", mermaid: "#00b5c8", alien: "#22b06b", yeti: "#3d8bff" };

function itemSVG(id, custom) {
  if (ITEM_SVG[id]) return ITEM_SVG[id];
  const c = (custom || []).find(x => x.id === id); return c ? c.svg : "";
}
function itemSlot(id, custom, catalog) {
  if (catalog && catalog[id]) return catalog[id].slot;
  const c = (custom || []).find(x => x.id === id); return c ? c.slot : "hand";
}
function placed(id, slot, custom) {
  const [x, y, s] = SLOT_BOX[slot] || SLOT_BOX.hand;
  return `<g transform="translate(${x} ${y}) scale(${s / 100})">${itemSVG(id, custom)}</g>`;
}

function charSVG(ch, col) {
  const lt = shade(col, .55), dk = shade(col, -.25);
  const eyes = `<circle cx="84" cy="80" r="8" fill="${OL}"/><circle cx="116" cy="80" r="8" fill="${OL}"/><circle cx="86.5" cy="77" r="2.6" fill="#fff"/><circle cx="118.5" cy="77" r="2.6" fill="#fff"/>`;
  const smile = `<path d="M90,96 Q100,105 110,96" fill="none" stroke="${OL}" stroke-width="3.5" stroke-linecap="round"/><ellipse cx="73" cy="94" rx="7" ry="4" fill="#ff8fab" opacity=".6"/><ellipse cx="127" cy="94" rx="7" ry="4" fill="#ff8fab" opacity=".6"/>`;
  const feet = c => `<ellipse cx="78" cy="206" rx="17" ry="10" fill="${c}" stroke="${OL}" stroke-width="3.5"/><ellipse cx="122" cy="206" rx="17" ry="10" fill="${c}" stroke="${OL}" stroke-width="3.5"/>`;
  const arms = c => `<ellipse cx="54" cy="160" rx="11" ry="18" transform="rotate(25 54 160)" fill="${c}" stroke="${OL}" stroke-width="3.5"/><ellipse cx="146" cy="160" rx="11" ry="18" transform="rotate(-25 146 160)" fill="${c}" stroke="${OL}" stroke-width="3.5"/>`;
  if (ch === "dragon") return {
    back: `<path d="M60,140 C20,110 8,140 18,170 C30,160 40,166 48,176 Z" fill="${dk}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/><path d="M140,140 C180,110 192,140 182,170 C170,160 160,166 152,176 Z" fill="${dk}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/><path d="M140,190 Q180,200 186,170 L196,178 L184,160 Q176,190 140,178 Z" fill="${col}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>`,
    body: `${feet(col)}<ellipse cx="100" cy="162" rx="48" ry="46" fill="${col}" stroke="${OL}" stroke-width="3.5"/><ellipse cx="100" cy="170" rx="30" ry="32" fill="${lt}" stroke="${OL}" stroke-width="3"/><path d="M76,160 H124 M74,174 H126 M78,188 H122" stroke="${shade(col, .2)}" stroke-width="3"/>${arms(col)}
      <path d="M74,42 L64,14 L88,36 Z M126,42 L136,14 L112,36 Z" fill="#ffd23f" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>
      <circle cx="100" cy="80" r="46" fill="${col}" stroke="${OL}" stroke-width="3.5"/><path d="M92,36 L100,24 L108,36 Z" fill="${dk}" stroke="${OL}" stroke-width="3" stroke-linejoin="round"/>
      <ellipse cx="100" cy="100" rx="22" ry="14" fill="${lt}"/><circle cx="93" cy="96" r="2.4" fill="${OL}"/><circle cx="107" cy="96" r="2.4" fill="${OL}"/>${eyes}<path d="M90,106 Q100,113 110,106" fill="none" stroke="${OL}" stroke-width="3.5" stroke-linecap="round"/>` };
  if (ch === "unicorn") {
    const body = "#fbf8ff", mane = col;
    return {
      back: `<path d="M140,176 Q190,170 182,130 Q200,170 168,196 Z" fill="${mane}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>`,
      body: `${feet(shade(mane, .4))}<ellipse cx="100" cy="162" rx="48" ry="46" fill="${body}" stroke="${OL}" stroke-width="3.5"/>${arms(body)}
      <path d="M70,44 L62,22 L84,36 Z M130,44 L138,22 L116,36 Z" fill="${body}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>
      <circle cx="100" cy="80" r="46" fill="${body}" stroke="${OL}" stroke-width="3.5"/>
      <path d="M88,40 L100,0 L112,40 Z" fill="#ffd23f" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/><path d="M92,30 L108,26 M95,18 L105,15" stroke="#d38a00" stroke-width="3"/>
      <path d="M58,62 C50,40 76,30 92,38 C80,46 72,60 70,80 C64,74 60,70 58,62 Z" fill="${mane}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/><path d="M60,88 C48,84 50,66 58,62 C62,72 66,80 70,82 Z" fill="${shade(mane, .35)}" stroke="${OL}" stroke-width="3" stroke-linejoin="round"/>
      ${eyes}${smile}` };
  }
  if (ch === "fairy") {
    const skin = "#ffd9c2";
    return {
      back: `<ellipse cx="52" cy="138" rx="34" ry="22" transform="rotate(-30 52 138)" fill="#cfefff" fill-opacity=".85" stroke="${OL}" stroke-width="3"/><ellipse cx="148" cy="138" rx="34" ry="22" transform="rotate(30 148 138)" fill="#cfefff" fill-opacity=".85" stroke="${OL}" stroke-width="3"/><ellipse cx="60" cy="172" rx="22" ry="14" transform="rotate(25 60 172)" fill="#e6f7ff" stroke="${OL}" stroke-width="3"/><ellipse cx="140" cy="172" rx="22" ry="14" transform="rotate(-25 140 172)" fill="#e6f7ff" stroke="${OL}" stroke-width="3"/>`,
      body: `${feet(dk)}<path d="M100,118 L146,204 Q100,214 54,204 Z" fill="${col}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/><path d="M70,190 Q100,200 130,190" fill="none" stroke="${lt}" stroke-width="4"/>${arms(skin)}
      <circle cx="100" cy="80" r="46" fill="${skin}" stroke="${OL}" stroke-width="3.5"/>
      <path d="M54,84 C46,40 78,26 100,30 C124,26 156,42 146,86 C140,66 128,52 104,50 C86,58 70,62 54,84 Z" fill="${dk}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>
      <path d="M92,30 Q86,14 80,10 M108,30 Q114,14 120,10" fill="none" stroke="${OL}" stroke-width="3"/><circle cx="80" cy="10" r="5" fill="#ffd23f" stroke="${OL}" stroke-width="2.5"/><circle cx="120" cy="10" r="5" fill="#ffd23f" stroke="${OL}" stroke-width="2.5"/>
      ${eyes}${smile}` };
  }
  if (ch === "phoenix") return {
    back: `<path d="M58,140 C20,120 10,96 22,84 C30,110 44,116 62,124 Z M142,140 C180,120 190,96 178,84 C170,110 156,116 138,124 Z" fill="#ffb800" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/><path d="M60,150 C24,148 14,126 18,112 C30,132 44,136 62,138 Z M140,150 C176,148 186,126 182,112 C170,132 156,136 138,138 Z" fill="${col}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/><path d="M84,196 C70,214 76,222 90,214 C92,222 108,222 110,214 C124,222 130,214 116,196 Z" fill="#ff5a5f" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>`,
    body: `<path d="M84,204 L80,214 M92,204 L92,214 M116,204 L120,214 M108,204 L108,214" stroke="#d38a00" stroke-width="4" stroke-linecap="round"/><ellipse cx="100" cy="162" rx="46" ry="44" fill="${col}" stroke="${OL}" stroke-width="3.5"/><ellipse cx="100" cy="170" rx="28" ry="30" fill="#ffd23f" stroke="${OL}" stroke-width="3"/>
      <path d="M86,40 C80,20 90,8 100,2 C98,16 104,22 106,36 C110,26 116,22 122,20 C118,30 118,38 114,44 Z" fill="#ff5a5f" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>
      <circle cx="100" cy="80" r="46" fill="${col}" stroke="${OL}" stroke-width="3.5"/>${eyes}<path d="M92,92 L108,92 L100,106 Z" fill="#ffb800" stroke="${OL}" stroke-width="3" stroke-linejoin="round"/><ellipse cx="73" cy="96" rx="7" ry="4" fill="#ff8fab" opacity=".6"/><ellipse cx="127" cy="96" rx="7" ry="4" fill="#ff8fab" opacity=".6"/>` };
  if (ch === "mermaid") {
    const skin = "#f2c6a0";
    return {
      back: ``,
      body: `<path d="M74,140 C70,176 84,196 100,200 C92,206 78,208 70,216 C86,220 98,214 104,206 C112,214 124,220 138,216 C128,206 114,204 108,198 C124,190 132,170 126,140 Z" fill="${col}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>
        <path d="M80,160 Q90,166 100,160 Q110,166 120,160 M84,178 Q93,184 102,178 Q111,184 118,178" fill="none" stroke="${shade(col, .35)}" stroke-width="3"/>
        <rect x="74" y="118" width="52" height="30" rx="14" fill="${skin}" stroke="${OL}" stroke-width="3.5"/><path d="M78,124 Q90,136 100,126 Q110,136 122,124" fill="${shade(col, .2)}" stroke="${OL}" stroke-width="3"/>${arms(skin)}
        <path d="M50,96 C40,50 70,26 100,28 C132,26 162,52 150,100 C150,130 140,150 130,156 C136,120 132,90 116,66 C96,74 76,86 62,140 C52,130 50,112 50,96 Z" fill="#7a3b2e" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>
        <circle cx="100" cy="80" r="42" fill="${skin}" stroke="${OL}" stroke-width="3.5"/><path d="M62,70 C70,44 96,36 120,44 C110,52 92,58 62,70 Z" fill="#7a3b2e" stroke="${OL}" stroke-width="3" stroke-linejoin="round"/>
        <circle cx="134" cy="50" r="7" fill="#ff7eb6" stroke="${OL}" stroke-width="2.5"/>${eyes}${smile}` };
  }
  if (ch === "alien") return {
    back: ``,
    body: `${feet(dk)}<ellipse cx="100" cy="164" rx="40" ry="42" fill="${col}" stroke="${OL}" stroke-width="3.5"/><ellipse cx="100" cy="170" rx="22" ry="24" fill="${lt}" stroke="${OL}" stroke-width="3"/>${arms(col)}
      <path d="M76,40 C70,22 62,16 56,14 M124,40 C130,22 138,16 144,14" fill="none" stroke="${OL}" stroke-width="3.5"/><circle cx="56" cy="14" r="8" fill="#ffd23f" stroke="${OL}" stroke-width="3"/><circle cx="144" cy="14" r="8" fill="#ffd23f" stroke="${OL}" stroke-width="3"/>
      <ellipse cx="100" cy="80" rx="54" ry="46" fill="${col}" stroke="${OL}" stroke-width="3.5"/>
      <ellipse cx="100" cy="76" rx="16" ry="18" fill="#fff" stroke="${OL}" stroke-width="3"/><circle cx="102" cy="78" r="9" fill="${OL}"/><circle cx="105" cy="74" r="3" fill="#fff"/>
      <circle cx="74" cy="72" r="6" fill="${OL}"/><circle cx="126" cy="72" r="6" fill="${OL}"/><circle cx="75.5" cy="70" r="2" fill="#fff"/><circle cx="127.5" cy="70" r="2" fill="#fff"/>
      <path d="M86,102 Q100,112 114,102" fill="none" stroke="${OL}" stroke-width="3.5" stroke-linecap="round"/>` };
  if (ch === "yeti") {
    const fur = shade(col, .78);
    return {
      back: ``,
      body: `${feet(fur)}<path d="M52,160 C46,132 66,114 100,114 C134,114 154,132 148,160 C150,190 132,208 100,208 C68,208 50,190 52,160 Z" fill="${fur}" stroke="${OL}" stroke-width="3.5"/>${arms(fur)}
        <path d="M60,74 L54,58 L68,64 L72,46 L84,58 L92,40 L100,56 L108,40 L116,58 L128,46 L132,64 L146,58 L140,74" fill="${fur}" stroke="${OL}" stroke-width="3.5" stroke-linejoin="round"/>
        <circle cx="100" cy="82" r="44" fill="${fur}" stroke="${OL}" stroke-width="3.5"/><ellipse cx="100" cy="88" rx="30" ry="26" fill="${col}" stroke="${OL}" stroke-width="3"/>
        <path d="M74,40 C64,30 66,18 74,16 M126,40 C136,30 134,18 126,16" fill="none" stroke="${OL}" stroke-width="4" stroke-linecap="round"/>
        ${eyes}<path d="M90,100 Q100,108 110,100" fill="none" stroke="${OL}" stroke-width="3.5" stroke-linecap="round"/><path d="M95,100 L95,105 M105,100 L105,105" stroke="#fff" stroke-width="3"/>` };
  }
  // robot
  return {
    back: ``,
    body: `<rect x="66" y="196" width="22" height="16" rx="5" fill="${dk}" stroke="${OL}" stroke-width="3.5"/><rect x="112" y="196" width="22" height="16" rx="5" fill="${dk}" stroke="${OL}" stroke-width="3.5"/>
      <rect x="56" y="122" width="88" height="80" rx="18" fill="${col}" stroke="${OL}" stroke-width="3.5"/><rect x="74" y="140" width="52" height="34" rx="8" fill="${lt}" stroke="${OL}" stroke-width="3"/><circle cx="88" cy="157" r="5" fill="#ff5a5f"/><circle cx="100" cy="157" r="5" fill="#ffd23f"/><circle cx="112" cy="157" r="5" fill="#22b06b"/>
      <rect x="36" y="140" width="20" height="40" rx="9" fill="${dk}" stroke="${OL}" stroke-width="3.5"/><rect x="144" y="140" width="20" height="40" rx="9" fill="${dk}" stroke="${OL}" stroke-width="3.5"/>
      <path d="M100,36 V18" stroke="${OL}" stroke-width="3.5"/><circle cx="100" cy="14" r="7" fill="#ff5a5f" stroke="${OL}" stroke-width="3"/>
      <rect x="56" y="36" width="88" height="86" rx="22" fill="${col}" stroke="${OL}" stroke-width="3.5"/><rect x="66" y="56" width="68" height="50" rx="14" fill="#e8f4ff" stroke="${OL}" stroke-width="3"/>
      <circle cx="50" cy="80" r="7" fill="${dk}" stroke="${OL}" stroke-width="3"/><circle cx="150" cy="80" r="7" fill="${dk}" stroke="${OL}" stroke-width="3"/>
      ${eyes}<path d="M88,96 Q100,104 112,96" fill="none" stroke="${OL}" stroke-width="3.5" stroke-linecap="round"/>` };
}

function buddySVG(b, custom, size, catalog) {
  if (!b || !b.char) return "";
  const c = charSVG(b.char, b.color || "#8f5bff");
  const on = b.on || {};
  const slot = s => on[s] ? placed(on[s], s, custom) : "";
  return `<svg class="buddy" viewBox="-6 -10 212 232" width="${size}" height="${size}" role="img" aria-label="${esc(b.name || CHAR_NAMES[b.char])}">${slot("back")}${c.back}${c.body}${slot("neck")}${slot("face")}${slot("head")}${slot("hand")}</svg>`;
}

/* ---------- buddy room: pick, color, store, wishes ---------- */
async function buddyRoom() {
  if (!S.buddy) S.buddy = await api("buddy", { query: q() });
  const P = S.buddy, b = P.buddy;
  const app = $("#app");
  if (!b.char) {
    app.innerHTML = header() + `<div class="panel buddy-pick"><p class="eyebrow">Meet your buddy</p><h2>Pick your buddy!</h2><p>Your buddy cheers you on, and you can dress it up with the stars you earn.</p>
      <div class="charpick">${Object.keys(CHAR_NAMES).map(ch => `<button class="charbtn" data-ch="${ch}">${buddySVG({ char: ch, color: CHAR_START[ch] }, [], 130)}<b>${CHAR_NAMES[ch]}</b></button>`).join("")}</div></div>`;
    bindHeader();
    $$(".charbtn").forEach(x => x.onclick = async () => {
      const ch = x.dataset.ch;
      S.buddy = await api("buddy", { method: "POST", query: q(), body: { char: ch, color: CHAR_START[ch] } });
      FX.win(); buddyRoom();
    });
    return;
  }
  const cat = P.catalog || {};
  const items = Object.keys(cat).map(id => ({ id, name: ITEM_NAMES[id] || id, slot: cat[id].slot, price: cat[id].price, custom: false }))
    .concat((b.custom || []).map(c => ({ id: c.id, name: c.name, slot: c.slot, price: c.price, custom: true })));
  const owned = new Set(b.owned || []);
  const slotNames = { head: "Hats", face: "Faces", neck: "Necks", hand: "Hold it", back: "Backs" };
  app.innerHTML = header() + `<div class="grid buddy-room">
    <aside class="side"><div class="panel buddy-stage">${buddySVG(b, b.custom, 240)}
      <label class="field"><span class="lbl">Name</span><input type="text" id="bName" maxlength="20" value="${esc(b.name)}" placeholder="Give your ${esc(CHAR_NAMES[b.char]).toLowerCase()} a name"></label>
      <div class="field"><span class="lbl">Color</span><div class="swatches">${BUDDY_COLORS.map(c => `<button class="sw" style="--sw:${c}" data-c="${c}" aria-label="Color" aria-pressed="${c === b.color}"></button>`).join("")}</div></div>
      <button class="btn small" id="newChar">Pick a different buddy</button>
      <button class="btn primary" id="backLessons" style="margin-top:10px">Back to my lessons</button></div></aside>
    <div class="panel" data-strand="write">
      <p class="eyebrow">Buddy store</p><h2>Spend your stars</h2>
      ${P.wishesOn ? `<div class="wishbox"><h4>✨ Make a wish</h4><p class="note" style="margin:0 0 8px">Think of something for your buddy to wear or hold. The wish maker will draw it and put it in your store. ${P.wishesLeft} wish${P.wishesLeft === 1 ? "" : "es"} left today.</p>
        <div class="row"><input type="text" class="inline-input" id="wishIn" maxlength="60" placeholder="a purple purse" ${P.wishesLeft ? "" : "disabled"}><button class="btn primary small" id="wishGo" ${P.wishesLeft ? "" : "disabled"}>Wish!</button></div><div id="wishFb"></div></div>` : ""}
      ${Object.keys(slotNames).map(sl => {
        const list = items.filter(i => i.slot === sl); if (!list.length) return "";
        return `<h4 class="slothd">${slotNames[sl]}</h4><div class="store">${list.map(i => {
          const mine = owned.has(i.id), wearing = (b.on || {})[sl] === i.id;
          return `<div class="sitem ${wearing ? "on" : ""}"><svg viewBox="0 0 100 100" width="70" height="70">${itemSVG(i.id, b.custom)}</svg><b>${esc(i.name)}</b>${i.custom ? `<span class="wishtag">My wish</span>` : ""}
            ${mine ? `<button class="btn small wear" data-id="${i.id}" data-slot="${sl}">${wearing ? "Take off" : "Wear"}</button>` : `<button class="btn small buy" data-id="${i.id}" ${S.stars < i.price ? "disabled" : ""}>${STAR}${i.price}</button>`}</div>`;
        }).join("")}</div>`;
      }).join("")}
    </div></div>`;
  bindHeader();
  const save = async body => { S.buddy = await api("buddy", { method: "POST", query: q(), body }); };
  $("#bName").onchange = async e => { await save({ name: e.target.value }); FX.toast("Hi, " + (e.target.value || "buddy") + "!"); };
  $$(".sw").forEach(x => x.onclick = async () => { await save({ color: x.dataset.c }); buddyRoom(); });
  $("#newChar").onclick = async () => { S.buddy.buddy.char = ""; buddyRoom(); };
  $("#backLessons").onclick = () => studentApp();
  $$(".buy").forEach(x => x.onclick = async () => {
    try { S.buddy = await api("buddy/buy", { method: "POST", query: q(), body: { item: x.dataset.id } }); setStars(S.buddy.stars, true); FX.ding(x); await sleep(300); buddyRoom(); }
    catch (e) { FX.oops(); FX.toast(e.message, "hint"); }
  });
  $$(".wear").forEach(x => x.onclick = async () => {
    const on = Object.assign({}, b.on || {});
    if (on[x.dataset.slot] === x.dataset.id) delete on[x.dataset.slot]; else on[x.dataset.slot] = x.dataset.id;
    await save({ on }); buddyRoom();
  });
  const wg = $("#wishGo");
  if (wg) wg.onclick = async () => {
    const w = $("#wishIn").value.trim(); if (w.length < 3) { FX.toast("Type your wish first", "hint"); return; }
    wg.disabled = true; $("#wishFb").innerHTML = `<div class="fb hint">✨ The wish maker is drawing...</div>`;
    try {
      const r = await api("buddy/wish", { method: "POST", query: q(), body: { wish: w } });
      if (r.ok) { S.buddy = r; FX.yay(); FX.toast("Your wish is in the store!"); await sleep(600); buddyRoom(); }
      else { $("#wishFb").innerHTML = `<div class="fb hint">${esc(r.say)}</div>`; wg.disabled = false; }
    } catch (e) { $("#wishFb").innerHTML = `<div class="fb no">${esc(e.message)}</div>`; wg.disabled = false; }
  };
}

/* ---------- student home ---------- */
function dayData(d) { return S.content.days[d - 1]; }
function weekData(d) { return S.content.spelling_grammar_weeks[String(dayData(d).week)]; }
function strandLabel(d, s) {
  const x = dayData(d);
  if (s === "read") return x.read.skill;
  if (s === "spell") return spellTitle(d);
  return x.writing.title;
}
function spellTitle(d) {
  const a = dayData(d).spelling_grammar.activity, wk = weekData(d);
  if (/Sort/.test(a)) return "Word Sort: " + wk.pattern.toLowerCase();
  if (/Map/.test(a)) return "Map the Sounds";
  if (/Grammar/.test(a)) return "Grammar: " + wk.grammar.toLowerCase();
  if (/Hunt/.test(a)) return "Passage Hunt";
  return "Dictation, Fix It and Spelling Test";
}

function studentApp() {
  if (!S.buddy || !S.buddy.buddy.char) { buddyRoom(); return; }
  const stu = S.student, d = S.day, open = B.openDays || [1];
  const b = S.buddy.buddy;
  $("#app").innerHTML = header() + `<div class="grid">
    <aside class="side">
      <div class="hello"><div class="hello-row"><div><h3>Hi, ${esc(stu.nickname)}!</h3><p>Unit 1 · Week ${dayData(d).week} · Day ${d}</p></div><div class="hello-buddy">${buddySVG(b, b.custom, 84)}</div></div>
        <div class="trail" aria-hidden="true">${["read", "spell", "write"].map(s => `<i class="${isDone(d, s) ? "done" : ""}"></i>`).join("")}</div></div>
      <div class="days" role="group" aria-label="Pick a day">${[1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15].map(n => {
        const ok = open.includes(n), all = ok && ["read", "spell", "write"].every(s => isDone(n, s));
        return `<button class="daybtn ${all ? "done" : ""}" data-d="${n}" ${ok ? "" : "disabled title=\"Coming soon\""} aria-pressed="${n === d}">${all ? "✓" : n}</button>`;
      }).join("")}</div>
      ${["read", "spell", "write"].map((s, i) => `<button class="step ${isDone(d, s) ? "done" : ""}" data-go="${STRANDS[s].cls}" data-s="${s}" aria-current="${S.strand === s}"><span class="dot">${isDone(d, s) ? "✓" : i + 1}</span><span><strong>${STRANDS[s].name}</strong><small>${esc(strandLabel(d, s))}</small></span></button>`).join("")}
      <p class="note">Unit 1: Animal Adaptations. Same passages, word lists and writing lessons as the paper program.</p>
    </aside>
    <div class="panel" id="work"></div></div>`;
  bindHeader();
  $$(".daybtn").forEach(x => x.onclick = () => { S.day = +x.dataset.d; S.strand = "read"; studentApp(); });
  $$(".step").forEach(x => x.onclick = () => { S.strand = x.dataset.s; studentApp(); if (innerWidth < 820) $("#work").scrollIntoView({ behavior: "smooth" }); });
  openStrand();
}

/* ---------- one activity ---------- */
let CTX = null;
function openStrand() {
  const d = S.day, s = S.strand, el = $("#work");
  el.dataset.strand = STRANDS[s].cls;
  const saved = S.work[key(d, s)];
  const ctx = CTX = {
    day: d, strand: s, d: dayData(d), wk: weekData(d), el,
    data: (saved && saved.data) || {}, done: !!(saved && saved.status === "submitted"),
    secs: (saved && +saved.seconds) || 0, last: Date.now(), active: Date.now(), timer: 0, saveT: 0,
  };
  ctx.title = s === "read" ? `Read: "${S.content.passages[ctx.d.read.passages[0]].title}"${ctx.d.read.passages.length > 1 ? " and \"" + S.content.passages[ctx.d.read.passages[1]].title + "\"" : ""} · ${ctx.d.read.skill}`
    : s === "spell" ? (spellKind(ctx.d) === "grammar" ? spellTitle(d) : spellKind(ctx.d) === "sort" ? "Spelling: " + spellTitle(d) : `Spelling: ${spellTitle(d)} (${ctx.wk.pattern.toLowerCase()})`) : `Writing: ${ctx.d.writing.title}`;
  ctx.tick = () => { const now = Date.now(); if (!document.hidden && now - ctx.active < 120000) ctx.secs += (now - ctx.last) / 1000; ctx.last = now; };
  ctx.timer = setInterval(() => { if (CTX !== ctx) { clearInterval(ctx.timer); return; } ctx.tick(); }, 5000);
  el.oninput = el.onclick = () => { ctx.active = Date.now(); };
  ctx.save = () => {
    clearTimeout(ctx.saveT);
    ctx.saveT = setTimeout(async () => {
      if (ctx.done) return; ctx.tick();
      try { const r = await api("work", { method: "POST", query: q(), body: { unit: 1, day: d, strand: s, data: ctx.data, status: "draft", seconds: Math.round(ctx.secs), title: ctx.title } });
        S.work[key(d, s)] = Object.assign(S.work[key(d, s)] || {}, { data: ctx.data, status: r.status, seconds: Math.round(ctx.secs) }); } catch (e) { }
    }, 1200);
  };
  ctx.submit = async (score, sample) => {
    ctx.tick();
    const r = await api("work", { method: "POST", query: q(), body: { unit: 1, day: d, strand: s, data: ctx.data, status: "submitted", score: score == null ? null : Math.round(score), seconds: Math.round(ctx.secs), title: ctx.title, sample: sample || "" } });
    S.work[key(d, s)] = { day: d, strand: s, data: ctx.data, status: "submitted", score, seconds: Math.round(ctx.secs) };
    ctx.done = true;
    if (r.first) { setStars(r.stars, true); FX.win(); FX.toast("+3 stars! " + pickOne(CHEERS)); }
    const all = ["read", "spell", "write"].every(x => isDone(d, x));
    setTimeout(() => {
      if (all) { FX.yay(); }
      const nx = ["read", "spell", "write"].find(x => !isDone(d, x));
      if (nx) { S.strand = nx; }
      studentApp();
      if (all) $("#work").insertAdjacentHTML("afterbegin", `<div class="done-banner"><div class="bigstars">${STAR}${STAR}${STAR}</div><b>Day ${d} done!</b><span>${B.openDays.includes(d + 1) ? "Tap Day " + (d + 1) + " when you're ready." : "More days are coming soon."}</span></div>`);
    }, 900);
  };
  ctx.check = async (fields, part) => {
    if (!B.aiOn) return { offline: true };
    try { return await api("check", { method: "POST", query: q(), body: { unit: 1, day: d, strand: s, part: part || "", fields } }); }
    catch (e) { return { offline: true }; }
  };
  const fn = s === "read" ? READ[ctx.d.read.activity] : s === "spell" ? SPELL[spellKind(ctx.d)] : WRITE[ctx.d.writing.type];
  const head = `${ctx.done ? `<div class="donechip">✓ Finished</div>` : ""}<p class="eyebrow">${STRANDS[s].name} · Day ${d}</p>`;
  if (!fn) { el.innerHTML = head + `<h2>${esc(strandLabel(d, s))}</h2><p>This activity opens soon.</p>`; return; }
  fn(ctx, head);
  if (ctx.done) $$("input,textarea", el).forEach(x => { if (!x.closest(".keep-open")) x.readOnly = true; });
}
function spellKind(dd) {
  const a = dd.spelling_grammar.activity;
  return /Sort/.test(a) ? "sort" : /Map/.test(a) ? "map" : /Grammar/.test(a) ? "grammar" : /Hunt/.test(a) ? "hunt" : "dictation";
}

/* ---------- shared pieces ---------- */
function splitSentences(p) { return p.match(/[^.!?]+[.!?]+["”]?|[^.!?]+$/g).map(x => x.trim()).filter(Boolean); }
function passageHTML(pk, opts = {}) {
  const P = S.content.passages[pk];
  const paras = P.text.split("\n").filter(x => x.trim());
  const poem = pk === "night";
  let si = 0;
  const body = paras.map(p => {
    if (opts.words) {
      return "<p>" + p.split(/(\s+)/).map(w => /\s+/.test(w) ? w : `<span class="tw" data-w="${esc(w.replace(/[^A-Za-z'\-]/g, ""))}">${esc(w)}</span>`).join("") + "</p>";
    }
    let html = splitSentences(p).map(x => {
      let t = esc(x);
      (opts.bold || []).forEach(b => { t = t.replace(new RegExp("\\b(" + b + ")\\b", "i"), "<b class=\"vocab\">$1</b>"); });
      return opts.sentences ? `<span class="sent" data-i="${si++}" tabindex="0" role="button">${t}</span>` : t;
    }).join(" ");
    return poem ? `<p class="pline">${html}</p>` : `<p>${html}</p>`;
  }).join("");
  const imgs = (opts.images || []).map(i => `<figure class="pimg"><img src="${esc(B.img + i.replace(".png", ".jpg"))}" alt="Picture that goes with the passage" loading="lazy">${opts.caption && i === opts.images[opts.images.length - 1] ? `<figcaption>${esc(opts.caption)}</figcaption>` : ""}</figure>`).join("");
  return `<div class="passage ${poem ? "poem" : ""}" data-p="${pk}"><h4>${esc(P.title)}</h4>${imgs}${body}</div>`;
}
function bindSentences(ctx, root) {
  const hl = new Set(ctx.data.hl || []);
  $$(".sent", root).forEach(x => {
    if (hl.has(+x.dataset.i)) x.classList.add("on");
    x.onclick = () => { x.classList.toggle("on"); const set = new Set(ctx.data.hl || []); x.classList.contains("on") ? set.add(+x.dataset.i) : set.delete(+x.dataset.i); ctx.data.hl = [...set]; ctx.save(); };
  });
}
function textBox(id, label, val, rows, cls) { return `<div class="box ${cls || ""}"><label for="${id}">${esc(label)}</label><textarea id="${id}" rows="${rows || 3}" data-f="${id}">${esc(val || "")}</textarea><div class="ffb" data-fb="${id}"></div></div>`; }
function bindFields(ctx) {
  ctx.data.f = ctx.data.f || {};
  $$("[data-f]", ctx.el).forEach(x => x.oninput = () => { ctx.data.f[x.dataset.f] = x.value; ctx.active = Date.now(); ctx.save(); });
}
function fieldVal(ctx, id) { return ((ctx.data.f || {})[id] || "").trim(); }
function footer(ctx, opts = {}) {
  if (ctx.done) return `<div class="feedback" id="fbx"></div>${opts.after || ""}`;
  return `<div class="tools" style="margin-top:16px">${opts.noCheck ? "" : `<button class="btn" id="chk">Check my work</button>`}<button class="btn primary" id="sub">Submit</button><span class="note" id="tries"></span></div><div class="feedback" id="fbx" aria-live="polite"></div>`;
}
function fbBox(items) { return items.map(([c, t]) => `<div class="fb ${c}">${t}</div>`).join(""); }
function showModel(ctx, pairs) {
  return `<details class="model" ${ctx.done ? "open" : ""}><summary><b>One way to say it</b></summary>${pairs.map(([l, k]) => `<p><b>${esc(l)}:</b> ${esc(k)}</p>`).join("")}</details>`;
}

/* AI checked open answers. fields: [[id,label,key]] */
async function aiCheck(ctx, fields, part) {
  const answers = fields.map(([id, l, k]) => [l, k, fieldVal(ctx, id)]);
  const blank = fields.filter(([id]) => !fieldVal(ctx, id));
  fields.forEach(([id]) => { const f = $(`[data-fb="${id}"]`, ctx.el); if (f) f.innerHTML = ""; });
  if (blank.length) {
    blank.forEach(([id]) => { const f = $(`[data-fb="${id}"]`, ctx.el); if (f) f.innerHTML = `<div class="fb hint">Write something here first.</div>`; });
    FX.oops(); return null;
  }
  $("#fbx", ctx.el).innerHTML = fbBox([["hint", "Checking your work..."]]);
  const r = await ctx.check(answers, part);
  if (r.limited) { $("#fbx", ctx.el).innerHTML = fbBox([["hint", "You've used your checks for this one. Read it over one more time, then submit when you're ready."]]); return null; }
  if (r.offline) { $("#fbx", ctx.el).innerHTML = fbBox([["hint", "Every box has an answer. Reread each one and make sure it uses details from the text, then submit."]]); return { offline: true }; }
  let ok = 0;
  r.fields.forEach((x, i) => { const f = $(`[data-fb="${fields[i][0]}"]`, ctx.el); if (x.ok) ok++; if (f) f.innerHTML = `<div class="fb ${x.ok ? "ok" : "hint"}">${x.ok ? "✓ " : "💡 "}${esc(x.hint)}</div>`; });
  ctx.data.lastScore = ok / fields.length * 100; ctx.save();
  $("#fbx", ctx.el).innerHTML = fbBox([[ok === fields.length ? "ok" : "hint", esc(r.note || (ok === fields.length ? "Looks great!" : "Fix the boxes with a light bulb, then submit."))]]);
  const t = $("#tries", ctx.el); if (t) t.textContent = r.left > 0 ? "1 more check left" : "No checks left";
  if (ok === fields.length) FX.ding($("#chk", ctx.el)); else FX.oops();
  return r;
}
function bindOpenAnswers(ctx, fields, sampleFn, part) {
  bindFields(ctx);
  const c = $("#chk", ctx.el), sb = $("#sub", ctx.el);
  if (c) c.onclick = async () => { c.disabled = true; await aiCheck(ctx, fields, part); c.disabled = false; };
  if (sb) sb.onclick = async () => {
    if (fields.some(([id]) => !fieldVal(ctx, id))) { await aiCheck(ctx, fields, part); return; }
    sb.disabled = true;
    if (ctx.data.lastScore == null && B.aiOn) await aiCheck(ctx, fields, part);
    await ctx.submit(ctx.data.lastScore == null ? null : ctx.data.lastScore, sampleFn());
  };
}

/* ---------- READ activities ---------- */
const READ = {};

READ.organizer = (ctx, head) => {
  const r = ctx.d.read, pk = r.passages[0];
  const det = r.fields.filter(f => /Detail/.test(f.label)), mi = r.fields.find(f => /Main/.test(f.label));
  ctx.el.innerHTML = head + `<h2>${esc(r.skill)}</h2>${videoButtons(ctx.day, "read")}<div class="dir">${esc(r.directions)} Tap a sentence to highlight it.</div>
    ${passageHTML(pk, { sentences: true, images: r.images })}
    <div class="org">${det.map((f, i) => textBox("kd" + i, f.label, fieldVal(ctx, "kd" + i), 4)).join("")}</div>
    ${textBox("mi", "Main Idea", fieldVal(ctx, "mi"), 3, "main")}
    ${footer(ctx)}${ctx.done ? showModel(ctx, r.fields.map(f => [f.label, f.key])) : ""}`;
  bindSentences(ctx, ctx.el);
  const fields = det.map((f, i) => ["kd" + i, f.label, f.key]).concat([["mi", "Main Idea", mi.key]]);
  bindOpenAnswers(ctx, fields, () => fields.map(([id, l]) => l + ": " + fieldVal(ctx, id)).join("\n"));
};

READ.context_clues = (ctx, head) => {
  const r = ctx.d.read, pk = r.passages[0];
  ctx.el.innerHTML = head + `<h2>${esc(r.skill)}</h2>${videoButtons(ctx.day, "read")}<div class="dir">${esc(r.directions)}</div>
    ${passageHTML(pk, { bold: r.bold, images: r.images })}
    <div class="cc">${r.rows.map((row, i) => `<div class="ccrow"><div class="ccword">${esc(row.word)}</div>
      ${textBox("cl" + i, "Clue words from the text", fieldVal(ctx, "cl" + i), 2)}
      ${textBox("me" + i, "What I think it means", fieldVal(ctx, "me" + i), 2)}</div>`).join("")}</div>
    ${footer(ctx)}${ctx.done ? showModel(ctx, r.rows.map(x => [x.word, x.meaning])) : ""}`;
  const fields = r.rows.map((row, i) => ["me" + i, "Meaning of " + row.word, row.meaning]);
  bindOpenAnswers(ctx, fields, () => r.rows.map((row, i) => `${row.word}: ${fieldVal(ctx, "me" + i)} (clue: ${fieldVal(ctx, "cl" + i)})`).join("\n"));
  const sb = $("#sub", ctx.el), orig = sb && sb.onclick;
  if (sb) sb.onclick = async () => {
    const miss = r.rows.findIndex((x, i) => !fieldVal(ctx, "cl" + i));
    if (miss >= 0) { $(`[data-fb="cl${miss}"]`, ctx.el).innerHTML = `<div class="fb hint">Copy the words from the text that helped you.</div>`; FX.oops(); return; }
    orig();
  };
};

READ.graphic_features = (ctx, head) => {
  const r = ctx.d.read, pk = r.passages[0];
  ctx.el.innerHTML = head + `<h2>${esc(r.skill)}</h2>${videoButtons(ctx.day, "read")}<div class="dir">${esc(r.directions)}</div>
    <div class="gfeat">${r.images.map((im, i) => `<figure class="pimg big"><img src="${esc(B.img + im.replace(".png", ".jpg"))}" alt="${esc(r.rows[i] ? r.rows[i].feature : "Graphic")}">${i === r.images.length - 1 && r.caption ? `<figcaption>${esc(r.caption)}</figcaption>` : ""}</figure>`).join("")}</div>
    <details class="toggle-src"><summary>Reread the passage</summary>${passageHTML(pk)}</details>
    ${r.rows.map((row, i) => `<h4 class="gfh">${esc(row.feature)}</h4><div class="org two-col">${textBox("hp" + i, "How does it help me understand?", fieldVal(ctx, "hp" + i), 3)}${textBox("ni" + i, "What new information does it give?", fieldVal(ctx, "ni" + i), 3)}</div>`).join("")}
    ${footer(ctx)}${ctx.done ? showModel(ctx, r.rows.flatMap(x => [[x.feature + ", how it helps", x.helps], [x.feature + ", new information", x.new_info]])) : ""}`;
  const fields = r.rows.flatMap((row, i) => [["hp" + i, row.feature + ": how it helps", row.helps], ["ni" + i, row.feature + ": new information", row.new_info]]);
  bindOpenAnswers(ctx, fields, () => fields.map(([id, l]) => l + ": " + fieldVal(ctx, id)).join("\n"));
};

READ.compare_chart = (ctx, head) => {
  const r = ctx.d.read, pk = r.passages[0];
  const targets = r.compare_words.map(w => w.split(" ")[0].toLowerCase());
  ctx.el.innerHTML = head + `<h2>${esc(r.skill)}</h2>${videoButtons(ctx.day, "read")}<div class="dir">${esc(r.highlight_task)} <span id="found"></span></div>
    ${passageHTML(pk, { words: true })}
    <h4 style="margin-top:18px">Compare the animals in the chart. Write one idea on each line.</h4>
    <div class="org three">${r.columns.map((c, i) => textBox("col" + i, c, fieldVal(ctx, "col" + i), 5)).join("")}</div>
    <div class="q"><h4>${esc(r.mc.q)}</h4><div class="opts">${r.mc.options.map(o => `<button class="opt" data-v="${esc(o)}">${esc(o)}</button>`).join("")}</div><div class="ffb" id="mcfb"></div></div>
    ${textBox("short", r.short.q, fieldVal(ctx, "short"), 3, "main")}
    ${footer(ctx)}${ctx.done ? showModel(ctx, r.columns.map((c, i) => [c, r.key_cols[i].join("; ")]).concat([["Answer", r.short.key]])) : ""}`;
  ctx.data.taps = ctx.data.taps || [];
  const tw = $$(".tw", ctx.el);
  const refresh = () => {
    const got = new Set(ctx.data.taps.map(i => (tw[i].dataset.w || "").toLowerCase()).filter(w => targets.includes(w)));
    $("#found", ctx.el).textContent = `Found ${got.size} of ${targets.length}.`;
    return got.size;
  };
  ctx.data.taps.forEach(i => tw[i] && tw[i].classList.add("on"));
  tw.forEach((x, i) => x.onclick = () => {
    if (ctx.done) return;
    const w = (x.dataset.w || "").toLowerCase();
    if (targets.includes(w)) { if (!x.classList.contains("on")) { x.classList.add("on"); ctx.data.taps.push(i); FX.ding(x); ctx.save(); refresh(); } }
    else { x.classList.add("miss"); setTimeout(() => x.classList.remove("miss"), 500); }
  });
  refresh();
  const mcBtns = $$(".opt", ctx.el);
  const setMc = v => { mcBtns.forEach(b => { b.setAttribute("aria-pressed", b.dataset.v === v); b.classList.remove("right", "wrong"); }); };
  if (ctx.data.mc) setMc(ctx.data.mc);
  mcBtns.forEach(b => b.onclick = () => {
    if (ctx.done) return;
    setMc(b.dataset.v); ctx.data.mc = b.dataset.v; ctx.data.mcTries = (ctx.data.mcTries || 0) + 1; ctx.save();
    if (b.dataset.v === r.mc.answer) { b.classList.add("right"); FX.ding(b); $("#mcfb", ctx.el).innerHTML = `<div class="fb ok">${pickOne(CHEERS)} The author shows how the animals are alike and different.</div>`; }
    else { b.classList.add("wrong"); FX.oops(); $("#mcfb", ctx.el).innerHTML = `<div class="fb hint">Look at the words you found. What do they help the author do?</div>`; }
  });
  const fields = r.columns.map((c, i) => ["col" + i, c, r.key_cols[i].join("; ")]).concat([["short", r.short.q, r.short.key]]);
  bindOpenAnswers(ctx, fields, () => fields.map(([id, l]) => l + ": " + fieldVal(ctx, id)).join("\n"));
  const sb = $("#sub", ctx.el), orig = sb && sb.onclick;
  if (sb) sb.onclick = async () => {
    if (refresh() < targets.length) { FX.oops(); FX.toast("Find all the compare words first", "hint"); return; }
    if (ctx.data.mc !== r.mc.answer) { FX.oops(); FX.toast("Answer the question about text structure", "hint"); return; }
    const before = ctx.data.lastScore;
    await orig();
    void before;
  };
};

READ.compare_texts = (ctx, head) => {
  const r = ctx.d.read, [a, b] = r.passages, P = S.content.passages;
  ctx.el.innerHTML = head + `<h2>${esc(r.skill)}</h2>${videoButtons(ctx.day, "read")}<div class="dir">${esc(r.directions)}</div>
    <div class="ptabs" role="tablist"><button role="tab" aria-selected="true" data-p="${a}">Text 1: ${esc(P[a].title)}</button><button role="tab" aria-selected="false" data-p="${b}">Text 2: ${esc(P[b].title)}</button></div>
    <div id="ptext">${passageHTML(a)}</div>
    <div class="tblwrap"><table class="ctbl"><thead><tr><th></th><th>Text 1</th><th>Text 2</th></tr></thead><tbody>
    ${r.categories.map((c, i) => `<tr><th>${esc(c.cat)}</th><td><textarea rows="2" data-f="a${i}" aria-label="${esc(c.cat)}, Text 1">${esc(fieldVal(ctx, "a" + i))}</textarea><div class="ffb" data-fb="a${i}"></div></td><td><textarea rows="2" data-f="b${i}" aria-label="${esc(c.cat)}, Text 2">${esc(fieldVal(ctx, "b" + i))}</textarea><div class="ffb" data-fb="b${i}"></div></td></tr>`).join("")}
    </tbody></table></div>
    <h4 style="margin-top:18px">${esc(r.paragraph.directions)}</h4>
    <div class="chips wb">${r.paragraph.word_bank.map(w => `<button class="pick wbw">${esc(w)}</button>`).join("")}</div>
    ${textBox("para", "My paragraph", fieldVal(ctx, "para"), 7, "main")}
    ${footer(ctx)}${ctx.done ? showModel(ctx, [["Paragraph", r.paragraph.key]]) : ""}`;
  $$(".ptabs button", ctx.el).forEach(t => t.onclick = () => { $$(".ptabs button", ctx.el).forEach(x => x.setAttribute("aria-selected", x === t)); $("#ptext", ctx.el).innerHTML = passageHTML(t.dataset.p); });
  $$(".wbw", ctx.el).forEach(w => w.onclick = () => { const ta = $("#para", ctx.el); if (ta.readOnly) return; const p = ta.selectionStart || ta.value.length; ta.value = ta.value.slice(0, p) + w.textContent + " " + ta.value.slice(p); ta.focus(); ta.dispatchEvent(new Event("input")); });
  const fields = r.categories.flatMap((c, i) => [["a" + i, c.cat + " (Text 1)", c.a], ["b" + i, c.cat + " (Text 2)", c.b]]).concat([["para", "Paragraph comparing the two texts", r.paragraph.key]]);
  bindOpenAnswers(ctx, fields, () => fieldVal(ctx, "para"));
};

/* ---------- SPELLING and GRAMMAR activities ---------- */
const SPELL = {};
function wordListHTML(wk) {
  return `<div class="wlist"><b>${esc(wk.pattern)}:</b> ${wk.words.map(esc).join(", ")}<br><b>Challenge:</b> ${wk.challenge.map(esc).join(", ")}${wk.review && wk.review.length ? `<br><b>Review:</b> ${wk.review.map(esc).join(", ")}` : ""}</div>`;
}
function spellSubmit(ctx, score, sample) {
  const sb = $("#sub", ctx.el); if (sb) sb.disabled = true;
  return ctx.submit(score, sample);
}

SPELL.sort = (ctx, head) => {
  const wk = ctx.wk, cols = wk.sort.cols, ckeys = Object.keys(cols);
  const all = ckeys.flatMap(k => cols[k]);
  ctx.data.placed = ctx.data.placed || {}; ctx.data.miss = ctx.data.miss || {};
  ctx.el.innerHTML = head + `<h2>${esc(spellTitle(ctx.day))}</h2>${videoButtons(ctx.day, "spell")}${wordListHTML(wk)}
    <div class="dir">${esc(wk.sort.directions)} Tap a word, then tap its column. You can also drag it.</div>
    <div class="bank" id="bank" aria-label="Word bank"></div>
    <div class="cols" style="grid-template-columns:repeat(${Math.min(ckeys.length, 5)},minmax(0,1fr))">${ckeys.map(k => `<div class="col" data-k="${esc(k)}"><div class="hd">${esc(k)}</div><div class="bd"></div></div>`).join("")}</div>
    ${footer(ctx, { noCheck: true })}`;
  let sel = null;
  const draw = () => {
    const bank = $("#bank", ctx.el); bank.innerHTML = "";
    $$(".col .bd", ctx.el).forEach(b => b.innerHTML = "");
    all.forEach(w => {
      const k = ctx.data.placed[w];
      const chip = document.createElement("button"); chip.className = "chip" + (k ? " right" : ""); chip.textContent = w; chip.draggable = !k;
      if (k) $(`.col[data-k="${CSS.escape(k)}"] .bd`, ctx.el).appendChild(chip);
      else { bank.appendChild(chip); chip.onclick = () => { $$(".chip.sel", ctx.el).forEach(c => c.classList.remove("sel")); sel = w; chip.classList.add("sel"); }; chip.ondragstart = e => { sel = w; e.dataTransfer.setData("text/plain", w); }; }
    });
    if (!$("#bank .chip", ctx.el)) bank.innerHTML = `<span class="note">All sorted!</span>`;
  };
  const drop = (k, colEl) => {
    if (!sel || ctx.done) return;
    const w = sel; sel = null;
    if (cols[k].includes(w)) { ctx.data.placed[w] = k; FX.ding(colEl); draw(); ctx.save(); if (Object.keys(ctx.data.placed).length === all.length) FX.toast(pickOne(CHEERS)); }
    else { ctx.data.miss[w] = (ctx.data.miss[w] || 0) + 1; FX.oops(); colEl.classList.add("shake"); setTimeout(() => colEl.classList.remove("shake"), 400); FX.toast(w + ": say it again and listen for the vowel", "hint"); draw(); ctx.save(); }
  };
  $$(".col", ctx.el).forEach(c => { c.onclick = () => drop(c.dataset.k, c); c.ondragover = e => { e.preventDefault(); c.classList.add("over"); }; c.ondragleave = () => c.classList.remove("over"); c.ondrop = e => { e.preventDefault(); c.classList.remove("over"); drop(c.dataset.k, c); }; });
  draw();
  const sb = $("#sub", ctx.el);
  if (sb) sb.onclick = () => {
    if (Object.keys(ctx.data.placed).length < all.length) { FX.oops(); FX.toast("Sort every word first", "hint"); return; }
    const first = all.filter(w => !ctx.data.miss[w]).length;
    spellSubmit(ctx, first / all.length * 100, "");
  };
};

SPELL.map = (ctx, head) => {
  const wk = ctx.wk, words = wk.map.words;
  ctx.data.boxes = ctx.data.boxes || {}; ctx.data.hearts = ctx.data.hearts || {};
  ctx.el.innerHTML = head + `<h2>Map the Sounds</h2>${videoButtons(ctx.day, "spell")}${wordListHTML(wk)}
    <div class="dir">${esc(wk.map.directions)} Tap 🔊 to hear the word. Tap ♡ under a box to mark a tricky part.</div>
    <div class="maps">${Object.keys(words).map(w => `<div class="maprow" data-w="${esc(w)}"><button class="iconbtn sayw" data-say="${esc(w)}" aria-label="Hear ${esc(w)}">🔊</button><b class="mword">${esc(w)}</b>
      <div class="mboxes">${words[w].map((g, i) => `<div class="mb"><input type="text" maxlength="4" autocapitalize="none" spellcheck="false" aria-label="${esc(w)} sound ${i + 1}" data-i="${i}" value="${esc((ctx.data.boxes[w] || [])[i] || "")}"><button class="heart" data-i="${i}" aria-pressed="${!!((ctx.data.hearts[w] || [])[i])}" aria-label="Mark tricky part">${(ctx.data.hearts[w] || [])[i] ? "♥" : "♡"}</button></div>`).join("")}</div><span class="mres"></span></div>`).join("")}</div>
    ${footer(ctx)}`;
  $$(".sayw", ctx.el).forEach(b => b.onclick = () => say(b.dataset.say));
  $$(".maprow", ctx.el).forEach(row => {
    const w = row.dataset.w;
    $$("input", row).forEach(inp => inp.oninput = () => { (ctx.data.boxes[w] = ctx.data.boxes[w] || [])[+inp.dataset.i] = inp.value.trim().toLowerCase(); ctx.save(); });
    $$(".heart", row).forEach(h => h.onclick = () => { if (ctx.done) return; const a = (ctx.data.hearts[w] = ctx.data.hearts[w] || []); a[+h.dataset.i] = !a[+h.dataset.i]; h.setAttribute("aria-pressed", !!a[+h.dataset.i]); h.textContent = a[+h.dataset.i] ? "♥" : "♡"; ctx.save(); });
  });
  const grade = () => {
    let right = 0;
    Object.keys(words).forEach(w => {
      const keyB = words[w], got = ctx.data.boxes[w] || [], hearts = ctx.data.hearts[w] || [];
      const okLetters = keyB.every((g, i) => (got[i] || "") === g.replace("♥", ""));
      const okHearts = keyB.every((g, i) => g.includes("♥") === !!hearts[i]);
      const row = $(`.maprow[data-w="${CSS.escape(w)}"]`, ctx.el);
      row.classList.toggle("good", okLetters && okHearts); row.classList.toggle("bad", !(okLetters && okHearts));
      $(".mres", row).textContent = okLetters && okHearts ? "✓" : !okLetters ? "Check the sounds" : "Check your heart";
      if (okLetters && okHearts) right++;
    });
    return right;
  };
  const c = $("#chk", ctx.el), sb = $("#sub", ctx.el), n = Object.keys(words).length;
  if (c) c.onclick = () => { const r = grade(); $("#fbx", ctx.el).innerHTML = fbBox([[r === n ? "ok" : "hint", r === n ? pickOne(CHEERS) + " Every sound is in its box." : `${r} of ${n} are right. Say the word slowly and touch each box as you say each sound.`]]); r === n ? FX.ding(c) : FX.oops(); };
  if (sb) sb.onclick = () => { const r = grade(); spellSubmit(ctx, r / n * 100, ""); };
};

SPELL.grammar = (ctx, head) => {
  const wk = ctx.wk;
  ctx.data.ans = ctx.data.ans || {};
  const parts = wk.grammar_items.map((g, gi) => {
    if (g.type === "plural") return `<div class="gpart"><h4>Write the plural.</h4><div class="plist">${Object.keys(g.items).map(s => `<label class="pl"><span>${esc(s)} →</span><input type="text" autocapitalize="none" data-g="${gi}" data-k="${esc(s)}" value="${esc(ctx.data.ans[gi + ":" + s] || "")}"></label>`).join("")}</div></div>`;
    if (g.type === "prep_phrase") return `<div class="gpart"><h4>${esc(g.directions)}</h4>${g.items.map((it, ii) => `<div class="pp" data-g="${gi}" data-i="${ii}"><div class="ppw">${it.s.split(" ").map((w, wi) => `<button class="ppword" data-wi="${wi}">${esc(w)}</button>`).join(" ")}</div><span class="ppstate note"></span></div>`).join("")}</div>`;
    if (g.type === "tense_table") return `<div class="gpart"><h4>Write each verb in the past and future.</h4><table class="ctbl"><tr><th>Now</th><th>Past</th><th>Future</th></tr>${Object.keys(g.items).map(v => `<tr><th>${esc(v)}</th><td><input type="text" data-g="${gi}" data-k="${esc(v)}|0" value="${esc(ctx.data.ans[gi + ":" + v + "|0"] || "")}"></td><td><input type="text" data-g="${gi}" data-k="${esc(v)}|1" value="${esc(ctx.data.ans[gi + ":" + v + "|1"] || "")}"></td></tr>`).join("")}</table></div>`;
    if (g.type === "pick_tense") return `<div class="gpart"><h4>Is it past, present or future?</h4>${g.items.map((it, ii) => `<div class="q"><p>${esc(it.s)}</p><div class="opts">${["past", "present", "future"].map(o => `<button class="opt" data-g="${gi}" data-i="${ii}" data-v="${o}">${o}</button>`).join("")}</div></div>`).join("")}</div>`;
    if (g.type === "pick_verb") return `<div class="gpart"><h4>Pick the verb that matches.</h4>${g.items.map((it, ii) => { const m = it.s.match(/\(([^/]+)\/([^)]+)\)/); return `<div class="q"><p>${esc(it.s.replace(m[0], "____"))}</p><div class="opts">${[m[1].trim(), m[2].trim()].map(o => `<button class="opt" data-g="${gi}" data-i="${ii}" data-v="${esc(o)}">${esc(o)}</button>`).join("")}</div></div>`; }).join("")}</div>`;
    return "";
  }).join("");
  ctx.el.innerHTML = head + `<h2>${esc(spellTitle(ctx.day))}</h2>${videoButtons(ctx.day, "spell")}
    <div class="rule"><h4>📌 The rule</h4><p>${esc(wk.rule)}</p></div>${parts}${footer(ctx)}`;
  $$("input[data-g]", ctx.el).forEach(i => i.oninput = () => { ctx.data.ans[i.dataset.g + ":" + i.dataset.k] = i.value; ctx.save(); });
  // prepositional phrase tapping
  ctx.data.pp = ctx.data.pp || {};
  $$(".pp", ctx.el).forEach(pp => {
    const g = wk.grammar_items[+pp.dataset.g], it = g.items[+pp.dataset.i], id = pp.dataset.g + ":" + pp.dataset.i;
    const words = it.s.split(" "), target = it.phrase.split(" ").map(w => w.toLowerCase());
    const st = ctx.data.pp[id] = ctx.data.pp[id] || { sel: [], phrase: false, prep: false, miss: 0 };
    const btns = $$(".ppword", pp);
    const clean = w => w.toLowerCase().replace(/[.,!?]/g, "");
    const paint = () => {
      btns.forEach((b, i) => { b.classList.toggle("on", st.sel.includes(i)); b.classList.toggle("prep", st.prep && clean(words[i]) === it.prep); });
      $(".ppstate", pp).textContent = st.prep ? "✓ Phrase and preposition found" : st.phrase ? "Now tap the preposition." : "Tap each word in the prepositional phrase.";
      pp.classList.toggle("good", st.prep);
    };
    btns.forEach((b, i) => b.onclick = () => {
      if (ctx.done || st.prep) return;
      if (!st.phrase) {
        const k = st.sel.indexOf(i); k >= 0 ? st.sel.splice(k, 1) : st.sel.push(i);
        const got = st.sel.slice().sort((a, b) => a - b).map(x => clean(words[x]));
        if (got.join(" ") === target.join(" ")) { st.phrase = true; FX.ding(b); }
      } else {
        if (clean(words[i]) === it.prep) { st.prep = true; FX.ding(b); }
        else { st.miss++; FX.oops(); FX.toast("The preposition is the first word of the phrase", "hint"); }
      }
      paint(); ctx.save();
    });
    paint();
  });
  // button choices
  ctx.data.pick = ctx.data.pick || {};
  $$(".opt[data-g]", ctx.el).forEach(b => {
    const id = b.dataset.g + ":" + b.dataset.i; if (ctx.data.pick[id] === b.dataset.v) b.setAttribute("aria-pressed", "true");
    b.onclick = () => { if (ctx.done) return; ctx.data.pick[id] = b.dataset.v; $$(`.opt[data-g="${b.dataset.g}"][data-i="${b.dataset.i}"]`, ctx.el).forEach(x => x.setAttribute("aria-pressed", x === b)); ctx.save(); };
  });
  const grade = (paint) => {
    let total = 0, right = 0;
    wk.grammar_items.forEach((g, gi) => {
      if (g.type === "plural") Object.keys(g.items).forEach(s => { total++; const ok = norm(ctx.data.ans[gi + ":" + s]) === g.items[s]; if (ok) right++; if (paint) { const i = $(`input[data-g="${gi}"][data-k="${CSS.escape(s)}"]`, ctx.el); i.classList.toggle("good", ok); i.classList.toggle("bad", !ok); } });
      if (g.type === "prep_phrase") g.items.forEach((it, ii) => { total++; if ((ctx.data.pp[gi + ":" + ii] || {}).prep) right++; });
      if (g.type === "tense_table") Object.keys(g.items).forEach(v => [0, 1].forEach(t => { total++; const ok = norm(ctx.data.ans[gi + ":" + v + "|" + t]) === g.items[v][t]; if (ok) right++; if (paint) { const i = $(`input[data-g="${gi}"][data-k="${CSS.escape(v + "|" + t)}"]`, ctx.el); i.classList.toggle("good", ok); i.classList.toggle("bad", !ok); } }));
      if (g.type === "pick_tense" || g.type === "pick_verb") g.items.forEach((it, ii) => { total++; const ok = ctx.data.pick[gi + ":" + ii] === it.a; if (ok) right++; if (paint) $$(`.opt[data-g="${gi}"][data-i="${ii}"]`, ctx.el).forEach(b => { b.classList.toggle("right", ok && b.dataset.v === it.a); b.classList.toggle("wrong", !ok && ctx.data.pick[gi + ":" + ii] === b.dataset.v); }); });
    });
    return [right, total];
  };
  const c = $("#chk", ctx.el), sb = $("#sub", ctx.el);
  if (c) c.onclick = () => { const [r, t] = grade(true); $("#fbx", ctx.el).innerHTML = fbBox([[r === t ? "ok" : "hint", r === t ? pickOne(CHEERS) + " All right!" : `${r} of ${t} are right. Look at the rule again for the ones in red.`]]); r === t ? FX.ding(c) : FX.oops(); };
  if (sb) sb.onclick = () => { const [r, t] = grade(true); spellSubmit(ctx, r / t * 100, ""); };
};

SPELL.hunt = (ctx, head) => {
  const wk = ctx.wk, h = wk.hunt, targets = h.words.map(w => w.toLowerCase());
  ctx.data.found = ctx.data.found || []; ctx.data.vow = ctx.data.vow || {}; ctx.data.extra = ctx.data.extra || ["", ""];
  ctx.el.innerHTML = head + `<h2>Passage Hunt</h2>${videoButtons(ctx.day, "spell")}${wordListHTML(wk)}
    <div class="dir">Find these ${targets.length} pattern words in the passages and tap them: ${targets.map(esc).join(", ")}. Then ${esc(h.task)} in each one. <span id="hcount"></span></div>
    <div class="hunt-pass">${h.passages.map(p => passageHTML(p, { words: true })).join("")}</div>
    <div id="vows"></div>
    <div class="gpart"><h4>${esc(h.extra.q)}</h4><div class="row"><input type="text" class="inline-input" id="ex0" value="${esc(ctx.data.extra[0])}" aria-label="Answer 1"><input type="text" class="inline-input" id="ex1" value="${esc(ctx.data.extra[1])}" aria-label="Answer 2"></div><div class="ffb" id="exfb"></div></div>
    ${footer(ctx)}`;
  const tw = $$(".tw", ctx.el);
  tw.forEach(x => { const w = (x.dataset.w || "").toLowerCase(); if (ctx.data.found.includes(w) && targets.includes(w)) x.classList.add("on"); x.onclick = () => {
    if (ctx.done) return;
    if (targets.includes(w)) { if (!ctx.data.found.includes(w)) { ctx.data.found.push(w); FX.ding(x); ctx.save(); } tw.filter(y => (y.dataset.w || "").toLowerCase() === w).forEach(y => y.classList.add("on")); drawV(); }
    else { x.classList.add("miss"); setTimeout(() => x.classList.remove("miss"), 500); }
  }; });
  const vowelIdx = w => w.search(/[aeiou]/);
  function drawV() {
    $("#hcount", ctx.el).textContent = `Found ${ctx.data.found.length} of ${targets.length}.`;
    $("#vows", ctx.el).innerHTML = ctx.data.found.length ? `<h4>Tap the vowel in each word.</h4><div class="vrow">${ctx.data.found.map(w => `<div class="vword" data-w="${esc(w)}">${w.split("").map((ch, i) => `<button class="vl ${(ctx.data.vow[w] || []).includes(i) ? "on" : ""}" data-i="${i}">${esc(ch)}</button>`).join("")}</div>`).join("")}</div>` : "";
    $$(".vword", ctx.el).forEach(vw => $$(".vl", vw).forEach(b => b.onclick = () => {
      if (ctx.done) return; const w = vw.dataset.w, i = +b.dataset.i, a = ctx.data.vow[w] = ctx.data.vow[w] || [];
      const k = a.indexOf(i); k >= 0 ? a.splice(k, 1) : a.push(i); b.classList.toggle("on"); ctx.save();
    }));
  }
  drawV();
  ["ex0", "ex1"].forEach((id, i) => $("#" + id, ctx.el).oninput = e => { ctx.data.extra[i] = e.target.value; ctx.save(); });
  const allText = h.passages.map(p => S.content.passages[p].text.toLowerCase()).join(" ");
  const okPlural = w => { w = normLoose(w); return !!w && (h.extra.examples.includes(w) || (/(s|es)$/.test(w) && new RegExp("\\b" + w + "\\b").test(allText))); };
  const grade = paint => {
    let right = 0, total = targets.length * 2 + 2;
    targets.forEach(w => { if (ctx.data.found.includes(w)) right++; const v = ctx.data.vow[w] || []; const ok = v.includes(vowelIdx(w)) && v.every(i => /[aeiou]/.test(w[i])); if (ok) right++;
      if (paint) { const vw = $(`.vword[data-w="${CSS.escape(w)}"]`, ctx.el); if (vw) { vw.classList.toggle("good", ok); vw.classList.toggle("bad", !ok); } } });
    const a = ctx.data.extra.map(okPlural), dup = normLoose(ctx.data.extra[0]) === normLoose(ctx.data.extra[1]);
    right += a.filter(Boolean).length - (dup && a[0] ? 1 : 0);
    if (paint) $("#exfb", ctx.el).innerHTML = a.every(Boolean) && !dup ? `<div class="fb ok">✓ Those are plural nouns from the passages.</div>` : `<div class="fb hint">Find two different words in the passages that name more than one.</div>`;
    return [right, total];
  };
  const c = $("#chk", ctx.el), sb = $("#sub", ctx.el);
  if (c) c.onclick = () => { const [r, t] = grade(true); $("#fbx", ctx.el).innerHTML = fbBox([[r === t ? "ok" : "hint", r === t ? pickOne(CHEERS) + " Great hunting!" : `${r} of ${t} done. Keep hunting!`]]); r === t ? FX.ding(c) : FX.oops(); };
  if (sb) sb.onclick = () => { const [r, t] = grade(true); if (ctx.data.found.length < targets.length) { FX.oops(); FX.toast("Find all the words first", "hint"); return; } spellSubmit(ctx, r / t * 100, ""); };
};

SPELL.dictation = (ctx, head) => {
  const wk = ctx.wk;
  ctx.data.dict = ctx.data.dict || []; ctx.data.fix = ctx.data.fix || wk.fixit.map(f => f[0]); ctx.data.test = ctx.data.test || {};
  ctx.el.innerHTML = head + `<h2>Dictation, Fix It and Spelling Test</h2>${videoButtons(ctx.day, "spell")}
    <div class="gpart"><h4>1. Dictation</h4><p class="note">Tap 🔊 and listen. Then type the whole sentence with capitals and end marks.</p>
      ${wk.dictation.map((s, i) => `<div class="drow"><button class="iconbtn" data-say="${esc(s)}" aria-label="Hear sentence ${i + 1}">🔊</button><input type="text" class="inline-input" data-dict="${i}" value="${esc(ctx.data.dict[i] || "")}" aria-label="Sentence ${i + 1}"><span class="dres" data-r="d${i}"></span></div>`).join("")}</div>
    <div class="gpart"><h4>2. Fix It</h4><p class="note">Each sentence has a mistake. Fix it right in the box.</p>
      ${wk.fixit.map((f, i) => `<div class="drow"><input type="text" class="inline-input" data-x="${i}" value="${esc(ctx.data.fix[i])}" aria-label="Fix sentence ${i + 1}"><span class="dres" data-r="x${i}"></span></div>`).join("")}</div>
    <div class="gpart"><h4>3. Spelling Test</h4><p class="note">Tap 🔊 to hear each word. Type it in the box.</p>
      <div class="tgrid">${wk.test.map((w, i) => `<div class="trow"><button class="iconbtn" data-say="${esc(w)}. ${esc(w)}." aria-label="Hear word ${i + 1}">🔊</button><span class="tn">${i + 1}.</span><input type="text" autocapitalize="none" spellcheck="false" autocomplete="off" data-t="${i}" value="${esc(ctx.data.test[i] || "")}" aria-label="Word ${i + 1}"></div>`).join("")}</div></div>
    ${footer(ctx, { noCheck: true })}`;
  $$("[data-say]", ctx.el).forEach(b => b.onclick = () => say(b.dataset.say));
  $$("[data-dict]", ctx.el).forEach(i => i.oninput = () => { ctx.data.dict[+i.dataset.dict] = i.value; ctx.save(); });
  $$("[data-x]", ctx.el).forEach(i => i.oninput = () => { ctx.data.fix[+i.dataset.x] = i.value; ctx.save(); });
  $$("[data-t]", ctx.el).forEach(i => i.oninput = () => { ctx.data.test[+i.dataset.t] = i.value; ctx.save(); });
  const same = (a, b) => String(a || "").replace(/[‘’]/g, "'").replace(/\s+/g, " ").trim() === b.trim();
  const sb = $("#sub", ctx.el);
  const grade = () => {
    let r = 0, t = 0;
    wk.dictation.forEach((s, i) => { t++; const ok = same(ctx.data.dict[i], s); if (ok) r++; $(`[data-r="d${i}"]`, ctx.el).innerHTML = ok ? "✓" : `<span class="miss-txt">${esc(s)}</span>`; });
    wk.fixit.forEach((f, i) => { t++; const ok = same(ctx.data.fix[i], f[1]); if (ok) r++; $(`[data-r="x${i}"]`, ctx.el).innerHTML = ok ? "✓" : `<span class="miss-txt">${esc(f[1])}</span>`; });
    let tr = 0; wk.test.forEach((w, i) => { const ok = norm(ctx.data.test[i]) === w.toLowerCase(); if (ok) tr++; const inp = $(`[data-t="${i}"]`, ctx.el); inp.classList.toggle("good", ok); inp.classList.toggle("bad", !ok); if (!ok) inp.insertAdjacentHTML("afterend", `<span class="miss-txt">${esc(w)}</span>`); });
    return [r, t, tr];
  };
  if (ctx.done) grade();
  if (sb) sb.onclick = () => {
    if (wk.test.some((w, i) => !ctx.data.test[i])) { FX.oops(); FX.toast("Spell every test word first", "hint"); return; }
    const [r, t, tr] = grade();
    $("#fbx", ctx.el).innerHTML = fbBox([["ok", `Spelling test: ${tr} of ${wk.test.length}. Sentences: ${r} of ${t}.`]]);
    spellSubmit(ctx, (r + tr) / (t + wk.test.length) * 100, "Spelling test: " + wk.test.map((w, i) => (ctx.data.test[i] || "") + (norm(ctx.data.test[i]) === w.toLowerCase() ? "" : " (" + w + ")")).join(", ") + "\nDictation: " + ctx.data.dict.join(" "));
  };
};

/* ---------- WRITING activities ---------- */
const WRITE = {};
function mentorHTML() {
  const w = S.content.writing;
  return `<div class="mentor"><h4>Mentor Paragraph</h4><p>${esc(w.mentor)}</p><div class="label-note">${esc(w.mentor_note)}</div></div>`;
}

WRITE.questions = (ctx, head) => {
  const w = ctx.d.writing;
  ctx.data.mc = ctx.data.mc || {};
  ctx.el.innerHTML = head + `<h2>${esc(w.title)}</h2>${videoButtons(ctx.day, "write")}<div class="dir">Read the mentor paragraph. Then reread "${esc(S.content.passages.survival.title)}" and answer the questions.</div>
    ${mentorHTML()}<details class="toggle-src"><summary>Reread the passage</summary>${passageHTML("survival")}</details>
    ${w.items.map((it, i) => { const multi = Array.isArray(it.key); return `<div class="q" data-q="${i}"><h4>${i + 1}. ${esc(it.q)} ${multi ? `<span class="note">(pick ${it.key.length})</span>` : ""}</h4><div class="opts">${it.choices.map(c => `<button class="opt" data-v="${esc(c)}">${esc(c)}</button>`).join("")}</div><div class="ffb"></div></div>`; }).join("")}
    ${footer(ctx, { noCheck: true })}`;
  ctx.data.tries = ctx.data.tries || {};
  $$(".q", ctx.el).forEach(qel => {
    const i = +qel.dataset.q, it = w.items[i], multi = Array.isArray(it.key);
    const sel = new Set(ctx.data.mc[i] || []);
    const btns = $$(".opt", qel);
    const paint = () => btns.forEach(b => b.setAttribute("aria-pressed", sel.has(b.dataset.v)));
    paint();
    btns.forEach(b => b.onclick = () => {
      if (ctx.done) return;
      if (multi) { sel.has(b.dataset.v) ? sel.delete(b.dataset.v) : sel.add(b.dataset.v); } else { sel.clear(); sel.add(b.dataset.v); }
      ctx.data.mc[i] = [...sel]; paint(); ctx.save();
      const need = multi ? it.key.length : 1;
      if (sel.size === need) {
        ctx.data.tries[i] = (ctx.data.tries[i] || 0) + 1;
        const ok = multi ? it.key.every(k => sel.has(k)) : sel.has(it.key);
        btns.forEach(x => x.classList.remove("right", "wrong"));
        btns.filter(x => sel.has(x.dataset.v)).forEach(x => x.classList.add(ok ? "right" : "wrong"));
        $(".ffb", qel).innerHTML = ok ? `<div class="fb ok">${pickOne(CHEERS)}</div>` : `<div class="fb hint">Not quite. Look back at the mentor paragraph.</div>`;
        ok ? FX.ding(b) : FX.oops();
      }
    });
  });
  const sb = $("#sub", ctx.el);
  if (sb) sb.onclick = () => {
    const right = w.items.filter((it, i) => { const s = new Set(ctx.data.mc[i] || []); return Array.isArray(it.key) ? it.key.every(k => s.has(k)) && s.size === it.key.length : s.has(it.key); });
    if (right.length < w.items.length) { FX.oops(); FX.toast("Answer every question correctly first", "hint"); return; }
    const first = w.items.filter((it, i) => (ctx.data.tries[i] || 1) === 1).length;
    sb.disabled = true; ctx.submit(first / w.items.length * 100, "");
  };
};

WRITE.color_parts = (ctx, head) => {
  const w = ctx.d.writing, sents = splitSentences(S.content.writing.mentor);
  const PAL = ["#ff5a5f", "#3d8bff", "#22b06b", "#ffb800", "#8f5bff"];
  ctx.data.key = ctx.data.key || {}; ctx.data.mark = ctx.data.mark || {};
  let cur = null;
  ctx.el.innerHTML = head + `<h2>${esc(w.title)}</h2>${videoButtons(ctx.day, "write")}<div class="dir">${esc(w.directions)}</div>
    <div class="ckey">${w.parts.map((p, i) => `<div class="ckrow" data-p="${i}"><span class="ckbox" style="background:${ctx.data.key[i] || "#fff"}"></span><b>${esc(p)}</b><div class="swatches small">${PAL.map(c => `<button class="sw" style="--sw:${c}" data-c="${c}" aria-label="Color for ${esc(p)}"></button>`).join("")}</div><button class="btn small usep" data-p="${i}">Use this</button></div>`).join("")}</div>
    <div class="mentor"><h4>Mentor Paragraph</h4><p>${sents.map((s, i) => `<span class="sent cp" data-i="${i}">${esc(s)}</span>`).join(" ")}</p></div>
    <div class="box main"><label for="copy">${esc(w.copy_q)}</label><textarea id="copy" rows="2" data-f="copy">${esc(fieldVal(ctx, "copy"))}</textarea><div class="ffb" data-fb="copy"></div></div>
    ${footer(ctx)}`;
  bindFields(ctx);
  const paintS = () => $$(".cp", ctx.el).forEach(s => { const p = ctx.data.mark[s.dataset.i]; s.style.background = p != null && ctx.data.key[p] ? ctx.data.key[p] + "55" : ""; s.style.boxShadow = p != null && ctx.data.key[p] ? `inset 0 -4px 0 ${ctx.data.key[p]}` : ""; });
  $$(".ckrow", ctx.el).forEach(r => $$(".sw", r).forEach(b => b.onclick = () => { if (ctx.done) return; ctx.data.key[r.dataset.p] = b.dataset.c; $(".ckbox", r).style.background = b.dataset.c; cur = +r.dataset.p; $$(".usep", ctx.el).forEach(u => u.setAttribute("aria-pressed", +u.dataset.p === cur)); paintS(); ctx.save(); }));
  $$(".usep", ctx.el).forEach(u => u.onclick = () => { if (!ctx.data.key[u.dataset.p]) { FX.toast("Pick a color for it first", "hint"); return; } cur = +u.dataset.p; $$(".usep", ctx.el).forEach(x => x.setAttribute("aria-pressed", x === u)); });
  $$(".cp", ctx.el).forEach(s => s.onclick = () => { if (ctx.done) return; if (cur == null) { FX.toast("Tap “Use this” next to a part first", "hint"); return; } ctx.data.mark[s.dataset.i] = cur; paintS(); ctx.save(); });
  paintS();
  const want = i => i === 0 ? 0 : i === sents.length - 1 ? 2 : 1;
  const grade = () => {
    const okMarks = sents.every((s, i) => ctx.data.mark[i] === want(i));
    const okCopy = normLoose(fieldVal(ctx, "copy")) === normLoose(w.key);
    return [okMarks, okCopy];
  };
  const c = $("#chk", ctx.el), sb = $("#sub", ctx.el);
  const show = () => {
    const [m, cp] = grade();
    $("#fbx", ctx.el).innerHTML = fbBox([[m ? "ok" : "hint", m ? "✓ Every sentence is marked with the right part." : "Some sentences need a different color. The topic sentence comes first and tells what the whole paragraph is about. The closing sentence comes last."], [cp ? "ok" : "hint", cp ? "✓ You copied the topic sentence." : "Copy the topic sentence word for word, with a capital and an end mark."]]);
    return m && cp;
  };
  if (c) c.onclick = () => show() ? FX.ding(c) : FX.oops();
  if (sb) sb.onclick = () => { if (!show()) { FX.oops(); return; } sb.disabled = true; ctx.submit(100, "Topic sentence: " + fieldVal(ctx, "copy")); };
};

WRITE.combine = (ctx, head) => {
  const w = ctx.d.writing;
  ctx.el.innerHTML = head + `<h2>${esc(w.title)}</h2>${videoButtons(ctx.day, "write")}<div class="dir">Join each pair of sentences with the joining word. Put a comma before the joining word.</div>
    ${w.items.map((it, i) => `<div class="gpart"><p class="pair">${esc(it.a)} <span class="note">+</span> ${esc(it.b)}</p><p class="note">Join with: <b class="joinw">${esc(it.join)}</b></p>${textBox("c" + i, "My compound sentence", fieldVal(ctx, "c" + i), 2)}</div>`).join("")}
    ${footer(ctx)}`;
  bindFields(ctx);
  const grade = () => w.items.map((it, i) => {
    const v = fieldVal(ctx, "c" + i), ok = norm(v) === norm(it.key);
    let tip = "";
    if (!ok) {
      if (normLoose(v) === normLoose(it.key)) tip = "So close! Check the comma before " + it.join + " and the end mark.";
      else if (!new RegExp("\\b" + it.join + "\\b", "i").test(v)) tip = `Use the joining word "${it.join}".`;
      else tip = "Keep both sentences, put a comma before the joining word, and make the second part start with a lowercase letter.";
    }
    const f = $(`[data-fb="c${i}"]`, ctx.el); f.innerHTML = `<div class="fb ${ok ? "ok" : "hint"}">${ok ? "✓ " + pickOne(CHEERS) : "💡 " + esc(tip)}</div>`;
    return ok;
  });
  const c = $("#chk", ctx.el), sb = $("#sub", ctx.el);
  if (c) c.onclick = () => grade().every(Boolean) ? FX.ding(c) : FX.oops();
  if (sb) sb.onclick = () => { const r = grade(); sb.disabled = true; ctx.submit(r.filter(Boolean).length / r.length * 100, w.items.map((it, i) => fieldVal(ctx, "c" + i)).join("\n")); };
};

WRITE.complex = (ctx, head) => {
  const w = ctx.d.writing;
  ctx.data.frag = ctx.data.frag || {};
  ctx.el.innerHTML = head + `<h2>${esc(w.title)}</h2>${videoButtons(ctx.day, "write")}<div class="dir">A complex sentence uses a word like because, when, while or if. Finish each sentence with a fact from the passage.</div>
    ${w.finish.map((it, i) => `<div class="gpart"><p class="pair"><b>${esc(it.s)}</b> ...</p>${textBox("f" + i, "Finish the sentence", fieldVal(ctx, "f" + i), 2)}</div>`).join("")}
    <div class="gpart"><h4>Sentence or fragment?</h4><p class="note">A fragment is not a complete thought.</p>${w.fragment.map((it, i) => `<div class="q"><p>${esc(it.s)}</p><div class="opts">${["sentence", "fragment"].map(o => `<button class="opt" data-i="${i}" data-v="${o}" aria-pressed="${ctx.data.frag[i] === o}">${o}</button>`).join("")}</div></div>`).join("")}</div>
    ${footer(ctx)}${ctx.done ? showModel(ctx, w.finish.map(it => [it.s, it.key])) : ""}`;
  $$(".opt", ctx.el).forEach(b => b.onclick = () => {
    if (ctx.done) return; const i = +b.dataset.i; ctx.data.frag[i] = b.dataset.v; ctx.save();
    $$(`.opt[data-i="${i}"]`, ctx.el).forEach(x => { x.setAttribute("aria-pressed", x === b); x.classList.remove("right", "wrong"); });
    const ok = b.dataset.v === w.fragment[i].key; b.classList.add(ok ? "right" : "wrong"); ok ? FX.ding(b) : FX.oops();
  });
  const fields = w.finish.map((it, i) => ["f" + i, it.s, it.key]);
  bindOpenAnswers(ctx, fields, () => w.finish.map((it, i) => it.s + " " + fieldVal(ctx, "f" + i)).join("\n"), "finish");
  const sb = $("#sub", ctx.el), orig = sb && sb.onclick;
  if (sb) sb.onclick = async () => {
    if (w.fragment.some((it, i) => ctx.data.frag[i] !== it.key)) { FX.oops(); FX.toast("Fix the sentence or fragment answers first", "hint"); return; }
    orig();
  };
};

WRITE.paraphrase = (ctx, head) => {
  const w = ctx.d.writing;
  ctx.el.innerHTML = head + `<h2>${esc(w.title)}</h2>${videoButtons(ctx.day, "write")}<div class="dir">Put the fact in your own words. Start with the sentence starter.</div>
    <div class="ex"><p><b>The source says:</b> ${esc(w.example.source)}</p><p><b>The mentor writer wrote:</b> ${esc(w.example.mentor)}</p></div>
    <div class="gpart"><p><b>The source says:</b> ${esc(w.source)}</p><p class="starter">${esc(w.starter)} ...</p>${textBox("pp", "Finish it in your own words", fieldVal(ctx, "pp"), 2)}</div>
    <div class="rule"><h4>✏️ Grammar Spot</h4><p>${esc(w.grammar_spot)}</p></div>
    ${footer(ctx)}${ctx.done ? showModel(ctx, [["One way", w.starter + " " + w.key]]) : ""}`;
  const fields = [["pp", "The fact in the child's own words, after: " + w.starter, w.key]];
  bindOpenAnswers(ctx, fields, () => w.starter + " " + fieldVal(ctx, "pp"), "para");
  const sb = $("#sub", ctx.el), c = $("#chk", ctx.el), origS = sb && sb.onclick, origC = c && c.onclick;
  const copied = () => { const a = normLoose(fieldVal(ctx, "pp")), s = normLoose(w.source); return a.length > 20 && s.includes(a); };
  const warn = () => { $(`[data-fb="pp"]`, ctx.el).innerHTML = `<div class="fb hint">💡 That matches the source word for word. Cover the source, then say the fact your own way.</div>`; FX.oops(); };
  if (c) c.onclick = () => copied() ? warn() : origC();
  if (sb) sb.onclick = () => copied() ? warn() : origS();
};

/* ---------- PARENT side ---------- */
const INTERESTS = ["Dragons", "Horses", "Space", "Ocean animals", "Sports", "Cooking", "Cats", "Bugs", "Trains", "Art"];
const FOCUS = ["Spelling", "Grammar + Punctuation", "Comprehension", "Vocabulary", "Writing"];
const SUBJECTS = ["ELA", "Math", "Science", "Social Studies", "Art", "Music", "PE", "Other"];
const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
const fmtDate = s => { if (!s) return ""; const [y, m, d] = s.split("-"); return `${MONTHS[+m - 1]} ${+d}, ${y}`; };
const today = () => { const d = new Date(); return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-" + String(d.getDate()).padStart(2, "0"); };
const STD_LBL = { introduced: ["Introduced", "n"], practicing: ["Practicing", "p"], mastered: ["Mastered", "m"] };

function chipPicker(list, sel, max, cls) {
  return `<div class="chips ${cls || ""}">${list.map(i => `<button type="button" class="pick" data-v="${esc(i)}" aria-pressed="${sel.includes(i)}">${esc(i)}</button>`).join("")}</div>`;
}
function readChips(root) { return $$(".pick[aria-pressed=true]", root).map(b => b.dataset.v); }
function bindChips(root, max) {
  $$(".pick", root).forEach(b => b.onclick = () => {
    const on = b.getAttribute("aria-pressed") === "true";
    if (!on && max && readChips(root).length >= max) { FX.toast("Pick up to " + max, "hint"); return; }
    b.setAttribute("aria-pressed", !on);
  });
}

function parentApp() {
  if (!S.sel && S.students.length) S.sel = S.students[0].id;
  if (!S.students.length) S.tab = "setup";
  const cur = S.students.find(s => s.id === S.sel);
  $("#app").innerHTML = header() + `
    <div class="ptop">
      <div class="tabs" role="tablist">${[["setup", "Students"], ["report", "Report"], ["portfolio", "Portfolio"]].map(([k, l]) => `<button role="tab" data-tab="${k}" aria-selected="${S.tab === k}" ${!S.students.length && k !== "setup" ? "disabled" : ""}>${l}</button>`).join("")}</div>
      ${S.students.length ? `<div class="stupick"><span class="note">Student:</span>${S.students.map(s => `<button class="pick" data-sid="${s.id}" aria-pressed="${s.id === S.sel}">${esc(s.nickname)}</button>`).join("")}
        ${cur ? `<button class="btn small primary" id="asStudent">Open ${esc(cur.nickname)}'s student view</button>` : ""}</div>` : ""}
    </div>
    <div class="panel" id="ptab"></div>`;
  bindHeader();
  $$("[data-tab]").forEach(t => t.onclick = () => { S.tab = t.dataset.tab; parentApp(); });
  $$("[data-sid]").forEach(b => b.onclick = () => { S.sel = +b.dataset.sid; parentApp(); });
  const as = $("#asStudent");
  if (as) as.onclick = async () => { S.student = cur; S.parentView = true; S.strand = "read"; $("#app").innerHTML = `<p class="note">Loading...</p>`; await loadStudent(); studentApp(); };
  ({ setup: tabSetup, report: tabReport, portfolio: tabPortfolio })[S.tab]($("#ptab"), cur);
}

/* Students tab: add, edit, delete */
function tabSetup(el) {
  el.innerHTML = `<p class="eyebrow">Parent dashboard</p><h2>Your students</h2>
    <p class="note" style="margin-top:0">Each student gets their own username (never their real name) and a password you choose. Interests shape the bonus practice. Focus areas add extra practice. Every student still covers every Grade 3 skill.</p>
    <div class="stucards">${S.students.map(s => `<div class="card2 stucard" data-id="${s.id}">
      <div class="row" style="justify-content:space-between"><h4>${esc(s.nickname)}</h4><span class="uname">Username: <b>${esc(s.username)}</b></span></div>
      <div class="field"><label>Nickname</label><input type="text" class="nick" value="${esc(s.nickname)}"></div>
      <div class="field"><span class="lbl">Interests (up to 5)</span>${chipPicker(INTERESTS, s.interests, 5, "ints")}</div>
      <div class="field"><span class="lbl">Focus areas</span>${chipPicker(FOCUS, s.focus, 0, "foc")}</div>
      <div class="field"><label><input type="checkbox" class="wish" ${s.wishes ? "checked" : ""}> Buddy wishes on (the AI draws new buddy items your student asks for)</label></div>
      <div class="field"><label>New password</label><input type="text" class="pw" placeholder="Leave blank to keep it" autocomplete="off"></div>
      <div class="row"><button class="btn primary small save">Save</button><button class="btn small del">Delete student</button><span class="note msg"></span></div></div>`).join("")}</div>
    ${S.students.length < 4 ? `<div class="card2 addstu"><h4>Add a student</h4>
      <div class="field"><label for="nNick">Nickname (what the app calls them)</label><input type="text" id="nNick" maxlength="20"></div>
      <div class="field"><label for="nPw">Password (at least 6 letters or numbers)</label><input type="text" id="nPw" autocomplete="off"></div>
      <div class="field"><span class="lbl">Interests (up to 5)</span>${chipPicker(INTERESTS, [], 5, "ints")}</div>
      <div class="field"><span class="lbl">Focus areas</span>${chipPicker(FOCUS, [], 0, "foc")}</div>
      <button class="btn primary" id="addStu">Add student</button><div id="addMsg"></div></div>` : `<p class="note">You have 4 students, the most one account holds.</p>`}`;
  $$(".ints", el).forEach(c => bindChips(c, 5)); $$(".foc", el).forEach(c => bindChips(c, 0));
  $$(".stucard", el).forEach(card => {
    const id = +card.dataset.id;
    $(".save", card).onclick = async () => {
      try {
        const s = await api("students/" + id, { method: "POST", body: { nickname: $(".nick", card).value, interests: readChips($(".ints", card)), focus: readChips($(".foc", card)), wishes: $(".wish", card).checked, password: $(".pw", card).value } });
        S.students = S.students.map(x => x.id === id ? s : x); $(".msg", card).textContent = "Saved."; $(".pw", card).value = "";
      } catch (e) { $(".msg", card).textContent = e.message; }
    };
    $(".del", card).onclick = async () => {
      const m = modal(`<h3 class="mtitle">Delete ${esc($(".nick", card).value)}?</h3><p>This removes the student login and all of their work, log, photos and portfolio. It can't be undone.</p><div class="row"><button class="btn" id="no">Keep</button><button class="btn primary danger" id="yes">Delete</button></div>`);
      $("#no", m.el).onclick = m.close;
      $("#yes", m.el).onclick = async () => { await api("students/" + id, { method: "DELETE" }); S.students = S.students.filter(x => x.id !== id); if (S.sel === id) S.sel = null; m.close(); parentApp(); };
    };
  });
  const add = $("#addStu", el);
  if (add) add.onclick = async () => {
    const box = add.closest(".addstu");
    try {
      const s = await api("students", { method: "POST", body: { nickname: $("#nNick").value, password: $("#nPw").value, interests: readChips($(".ints", box)), focus: readChips($(".foc", box)) } });
      S.students.push(s); S.sel = s.id;
      modal(`<h3 class="mtitle">${esc(s.nickname)} is ready!</h3><p>Write down this login for your student:</p><div class="loginslip"><div>Username: <b>${esc(s.username)}</b></div><div>Password: <b>the one you just typed</b></div><div class="note">Students log in at this same page.</div></div>`, () => parentApp());
      FX.win();
    } catch (e) { $("#addMsg").innerHTML = `<div class="fb hint">${esc(e.message)}</div>`; }
  };
}

/* Report tab */
async function tabReport(el, cur) {
  el.innerHTML = `<p class="note">Loading...</p>`;
  const w = await api("work", { query: { student: cur.id } });
  const map = {}; (w.work || []).forEach(r => map[key(r.day, r.strand)] = r);
  const cell = (d, s) => { const r = map[key(d, s)]; if (!r) return `<span class="note">Not started</span>`; if (r.status !== "submitted") return `<span class="pill p">In progress</span>`; return r.score == null ? `<span class="pill m">Done</span>` : `<span class="pill ${r.score >= 80 ? "m" : "p"}">${Math.round(r.score)}%</span>`; };
  const mins = Math.round((w.work || []).reduce((t, r) => t + (+r.seconds || 0), 0) / 60);
  const std = cleanStd(w.std);
  el.innerHTML = `<p class="eyebrow">Report · Unit 1, Week 1</p><h2>${esc(cur.nickname)}'s week</h2>
    <div class="two"><div class="card2"><h4>At a glance</h4><p style="margin:0">${(w.work || []).filter(r => r.status === "submitted").length} of 15 lessons done this week, about ${mins} minutes of work. ${w.stars} stars earned.</p></div>
    <div class="card2"><h4>Next up</h4><ul class="next" style="margin:0;padding-left:18px">${nextUp(map, std).map(x => `<li>${x}</li>`).join("")}</ul></div></div>
    <h4 style="margin-top:20px">Day by day</h4>
    <div class="tblwrap"><table class="tbl"><thead><tr><th>Day</th><th>Read</th><th>Spelling + Grammar</th><th>Writing</th></tr></thead><tbody>
    ${[1, 2, 3, 4, 5].map(d => `<tr><td><b>Day ${d}</b></td>${["read", "spell", "write"].map(s => `<td><div class="note">${esc(strandLabel(d, s))}</div>${cell(d, s)}</td>`).join("")}</tr>`).join("")}</tbody></table></div>
    <h4 style="margin-top:20px">Skills</h4>
    ${Object.keys(std).length ? `<div class="tblwrap"><table class="tbl"><thead><tr><th>Skill</th><th>Status</th><th>Changed</th></tr></thead><tbody>${Object.keys(std).map(k => `<tr><td>${esc(k)}</td><td><span class="pill ${STD_LBL[std[k].status][1]}">${STD_LBL[std[k].status][0]}</span></td><td class="note">${fmtDate(std[k].date)}</td></tr>`).join("")}</tbody></table></div>` : `<p class="note">Skills show up here as ${esc(cur.nickname)} works.</p>`}
    <h4 style="margin-top:20px">Typed work</h4>
    <div id="typed"></div>`;
  const writing = (w.work || []).filter(r => r.status === "submitted" && r.data && r.data.f);
  $("#typed", el).innerHTML = writing.length ? writing.map(r => `<details class="card2 typedw"><summary><b>Day ${r.day} ${STRANDS[r.strand].name}:</b> ${esc(strandLabel(r.day, r.strand))}</summary>${Object.entries(r.data.f).filter(([k, v]) => v).map(([k, v]) => `<p>${esc(v)}</p>`).join("")}</details>`).join("") : `<p class="note">Typed answers show here once they are submitted.</p>`;
}
function cleanStd(o) { const out = {}; Object.keys(o || {}).forEach(k => { if (o[k] && STD_LBL[o[k].status]) out[k] = o[k]; }); return out; }
function nextUp(map, std) {
  const out = [];
  Object.keys(std).forEach(k => { if (std[k].status === "practicing") out.push(`More practice with <b>${esc(k)}</b>.`); });
  const nd = [1, 2, 3, 4, 5].find(d => ["read", "spell", "write"].some(s => !map[key(d, s)] || map[key(d, s)].status !== "submitted"));
  if (nd) out.push(`Day ${nd} is next.`);
  if (!out.length) out.push("Week 1 is done. Week 2 opens soon.");
  return out.slice(0, 4);
}

/* Portfolio tab */
async function tabPortfolio(el, cur) {
  el.innerHTML = `<p class="note">Loading...</p>`;
  const P = await api("portfolio", { query: { student: cur.id } });
  P.std = cleanStd(P.std);
  const ev = Object.assign({ state: "Florida", due: "" }, Array.isArray(P.eval) ? {} : P.eval || {});
  const daysLeft = ev.due ? Math.round((new Date(ev.due) - new Date(today())) / 86400000) : null;
  const tl = [
    ["Fall checkpoint", "Coming with the checkpoint tests"],
    ["Winter checkpoint", "January"],
    ["Spring checkpoint", ev.due ? "About " + fmtDate(shiftDate(ev.due, -42)) : "About 6 weeks before the due date"],
    ["Book your evaluator", ev.due ? "About " + fmtDate(shiftDate(ev.due, -30)) : "About 1 month before the due date"],
    ["Print the Evaluation Packet", "One click, below"],
  ];
  const months = P.months.length ? P.months : [];
  const max = Math.max(1, ...months.map(m => m.app + m.parent));
  const totalMin = months.reduce((t, m) => t + m.app + m.parent, 0);
  el.innerHTML = `<div class="row" style="justify-content:space-between"><div><p class="eyebrow">Evaluation portfolio</p><h2>${esc(cur.nickname)}'s portfolio</h2></div></div>
    <p class="note" style="margin-top:0">The app builds this as ${esc(cur.nickname)} works: a dated log, a reading list, work samples and skills. Add anything you do off the app too, in any subject. At evaluation time, print the packet.</p>
    <div class="pf-top">
      <div class="card2" style="border-color:var(--c-e);box-shadow:0 4px 0 #6a3ad1"><h4>Evaluation timeline</h4>
        <div class="row" style="margin:6px 0 4px"><label class="note" for="evState">State</label><select id="evState" style="max-width:220px"><option ${ev.state === "Florida" ? "selected" : ""}>Florida</option><option ${ev.state !== "Florida" ? "selected" : ""}>Other state (general portfolio)</option></select>
        <label class="note" for="evDue">Evaluation due</label><input type="date" id="evDue" value="${esc(ev.due)}" style="max-width:170px"></div>
        ${daysLeft != null ? `<p class="note" style="margin:4px 0">${daysLeft >= 0 ? daysLeft + " days until the evaluation is due." : "The due date has passed."}</p>` : `<p class="note" style="margin:4px 0">Add the due date (the anniversary of your letter of intent) and the app plans the rest.</p>`}
        <ol class="timeline">${tl.map((t, i) => `<li><span class="tdot">${i + 1}</span><span><b>${t[0]}</b><small>${esc(t[1])}</small></span></li>`).join("")}</ol></div>
      <div class="card2" style="border-color:var(--c-f);box-shadow:0 4px 0 #008796"><h4>Hours by month</h4>
        ${months.length ? `<div class="hours">${months.map(m => `<div class="hcol"><b>${(Math.round((m.app + m.parent) / 6) / 10)} h</b><div class="hstack" style="height:${(m.app + m.parent) / max * 110}px"><i class="app" style="height:${m.app / (m.app + m.parent || 1) * 100}%"></i><i class="off" style="height:${m.parent / (m.app + m.parent || 1) * 100}%"></i></div></div>`).join("")}</div>
        <div class="hlabels">${months.map(m => `<span>${MONTHS[+m.month.slice(5) - 1]}</span>`).join("")}</div>` : `<p class="note">Hours show up here once there is something in the log.</p>`}
        <div class="key"><span><i style="background:var(--c-e)"></i>In the app</span><span><i style="background:var(--c-f)"></i>Added by you</span></div>
        <p class="note" style="margin:8px 0 0">${Math.round(totalMin / 6) / 10} hours so far.</p></div>
    </div>

    <div class="pf-sec"><h3>Activity log</h3>
      <div class="tblwrap"><table class="tbl"><thead><tr><th>Date</th><th>Subject</th><th>What we did</th><th>Min</th><th>Skill</th><th>From</th><th></th></tr></thead><tbody>
      ${P.log.length ? P.log.map(l => `<tr><td style="white-space:nowrap">${fmtDate(l.logged_on)}</td><td>${esc(l.subject)}</td><td>${esc(l.activity)}</td><td>${l.minutes}</td><td class="note">${esc(l.standard || "")}</td><td><span class="src ${l.source === "app" ? "app" : "par"}">${l.source === "app" ? "App" : "You"}</span></td><td>${l.source !== "app" ? `<button class="iconbtn sm dellog" data-id="${l.id}" aria-label="Delete">✕</button>` : ""}</td></tr>`).join("") : `<tr><td colspan="7" class="note">Nothing yet. App lessons log themselves.</td></tr>`}
      </tbody></table></div>
      <form class="addform" id="addForm">
        <label>Date<input type="date" name="date" value="${today()}"></label>
        <label>Subject<select name="subject">${SUBJECTS.map(s => `<option>${s}</option>`).join("")}</select></label>
        <label style="grid-column:span 2">What we did<input type="text" name="activity" placeholder="Read aloud: chapter 3 of our book" required></label>
        <label>Minutes<input type="number" name="minutes" value="30" min="0" max="600"></label>
        <label>Book title (if any)<input type="text" name="book" placeholder="Adds to the reading list"></label>
        <label>Photo of the work<input type="file" name="photo" accept="image/*"></label>
        <button class="btn primary" type="submit">Add to log</button>
      </form></div>

    <div class="pf-sec"><h3>Reading list</h3><p class="note" style="margin:0">Florida asks the log to name reading materials by title. App passages are listed for you; books you add land here too.</p>
      <div class="chips" style="margin-top:10px">${P.books.length ? P.books.map(b => `<span class="pick" style="cursor:default">${esc(b.title)} <span class="src ${b.source === "app" ? "app" : "par"}">${b.source === "app" ? "App" : "You"}</span></span>`).join("") : `<span class="note">Nothing yet.</span>`}</div></div>

    <div class="pf-sec"><h3>Work samples</h3><p class="note" style="margin:0">Typed work saves itself. Photos you add to the log show up here. Star the best ones for the packet.</p>
      <div class="samples">${P.samples.length ? P.samples.map(s => `<div class="sample"><div class="thumb">${s.photo ? `<img src="${esc(s.photo)}" alt="Photo of ${esc(s.title)}">` : `<div class="typed">${esc((s.body || "").slice(0, 260))}</div>`}</div>
        <div class="meta"><b>${esc(s.title)}</b><span class="note">${esc(s.subject)} · ${fmtDate(s.taken_on)}</span>${s.standard ? `<span class="stdline">${esc(s.standard)}</span>` : ""}
        <div class="row"><button class="best" data-id="${s.id}" aria-pressed="${s.starred}">${s.starred ? "★ In packet" : "☆ Star for packet"}</button><button class="iconbtn sm delsam" data-id="${s.id}" aria-label="Delete sample">✕</button></div></div></div>`).join("") : `<p class="note">Samples show up as lessons are submitted.</p>`}</div></div>

    <div class="pf-sec"><h3>Checkpoints</h3><p class="note" style="margin:0">A short checkpoint in each strand in fall, winter and spring, same format each time. The checkpoint tests are being built next.</p>
      <div class="tblwrap"><table class="ck"><thead><tr><th>Strand</th><th>Fall</th><th>Winter</th><th>Spring</th></tr></thead><tbody>${["Reading", "Spelling", "Grammar", "Writing"].map(s => `<tr><td>${s}</td><td class="sched">Coming soon</td><td class="sched">January</td><td class="sched">Spring</td></tr>`).join("")}</tbody></table></div></div>

    <div class="pf-sec"><h3>Skills progress</h3>
      ${Object.keys(P.std).length ? `<div class="tblwrap"><table class="tbl"><thead><tr><th>Skill</th><th>Status</th><th>Changed</th></tr></thead><tbody>${Object.keys(P.std).map(k => `<tr><td>${esc(k)}</td><td><span class="pill ${STD_LBL[P.std[k].status][1]}">${STD_LBL[P.std[k].status][0]}</span></td><td class="note">${fmtDate(P.std[k].date)}</td></tr>`).join("")}</tbody></table></div>` : `<p class="note">Skills show up here as lessons are done.</p>`}</div>

    <div class="packet-bar"><div><h3>Evaluation Packet</h3><span class="note">Cover, hours, log, reading list, skills, starred samples and a parent summary you can edit.</span></div><button class="btn primary" id="makePacket">Make the packet</button></div>`;

  const saveEval = async () => { const s = await api("students/" + cur.id, { method: "POST", body: { eval: { state: $("#evState").value === "Florida" ? "Florida" : "Other", due: $("#evDue").value } } }); S.students = S.students.map(x => x.id === s.id ? s : x); tabPortfolio(el, s); };
  $("#evState").onchange = saveEval; $("#evDue").onchange = saveEval;
  $("#addForm").onsubmit = async e => {
    e.preventDefault(); const fd = new FormData(e.target); const btn = $("button[type=submit]", e.target); btn.disabled = true;
    try { await api("log", { method: "POST", query: { student: cur.id }, form: fd }); FX.toast("Added to the log"); tabPortfolio(el, cur); }
    catch (err) { FX.toast(err.message, "hint"); btn.disabled = false; }
  };
  $$(".dellog", el).forEach(b => b.onclick = async () => { await api("log/" + b.dataset.id, { method: "DELETE" }); tabPortfolio(el, cur); });
  $$(".delsam", el).forEach(b => b.onclick = async () => { await api("samples/" + b.dataset.id, { method: "DELETE" }); tabPortfolio(el, cur); });
  $$(".best", el).forEach(b => b.onclick = async () => { const on = b.getAttribute("aria-pressed") !== "true"; await api("samples/" + b.dataset.id, { method: "POST", body: { starred: on } }); b.setAttribute("aria-pressed", on); b.textContent = on ? "★ In packet" : "☆ Star for packet"; const s = P.samples.find(x => x.id == b.dataset.id); if (s) s.starred = on; });
  $("#makePacket").onclick = () => packet(cur, P, ev);
}
function shiftDate(s, days) { const d = new Date(s + "T12:00:00"); d.setDate(d.getDate() + days); return d.toISOString().slice(0, 10); }

function packet(cur, P, ev) {
  const best = P.samples.filter(s => s.starred);
  const totalMin = P.months.reduce((t, m) => t + m.app + m.parent, 0);
  const yr = new Date().getMonth() >= 6 ? new Date().getFullYear() : new Date().getFullYear() - 1;
  const m = modal(`<div class="ptools"><button class="btn primary" id="pkPrint">Print or save as PDF</button></div><div class="sheet" id="sheet">
    <div class="cover"><p style="font-size:14px;letter-spacing:.1em;text-transform:uppercase">Prepared for annual evaluation</p>
      <h1><input id="pkName" value="${esc(cur.nickname)}" aria-label="Full name for the cover"></h1>
      <p>Grade 3 · School year ${yr} to ${yr + 1}</p><p>Home education program${ev.state === "Florida" ? " · Florida" : ""}</p>
      <p class="screen-only note">Type the full name you want on the cover. It prints on the packet but is never saved in the app.</p></div>
    <h2>Hours by month</h2><table><tr><th>Month</th><th>In the app</th><th>Added by parent</th><th>Total hours</th></tr>${P.months.map(x => `<tr><td>${MONTHS[+x.month.slice(5) - 1]} ${x.month.slice(0, 4)}</td><td>${Math.round(x.app / 6) / 10}</td><td>${Math.round(x.parent / 6) / 10}</td><td>${Math.round((x.app + x.parent) / 6) / 10}</td></tr>`).join("")}<tr><th>Total</th><th></th><th></th><th>${Math.round(totalMin / 6) / 10}</th></tr></table>
    <h2>Activity log</h2><table><tr><th>Date</th><th>Subject</th><th>Activity</th><th>Minutes</th></tr>${P.log.map(l => `<tr><td>${fmtDate(l.logged_on)}</td><td>${esc(l.subject)}</td><td>${esc(l.activity)}</td><td>${l.minutes}</td></tr>`).join("")}</table>
    <h2>Reading list</h2><ul>${P.books.map(b => `<li>${esc(b.title)}</li>`).join("") || "<li>None yet</li>"}</ul>
    <h2>Skills progress</h2><table><tr><th>Skill</th><th>Status</th><th>Date changed</th></tr>${Object.keys(P.std).map(k => `<tr><td>${esc(k)}</td><td>${STD_LBL[P.std[k].status][0]}</td><td>${fmtDate(P.std[k].date)}</td></tr>`).join("")}</table>
    <h2>Work samples</h2>${best.length ? best.map(s => `<div class="pksample"><p><b>${esc(s.title)}</b> · ${esc(s.subject)} · ${fmtDate(s.taken_on)}</p>${s.photo ? `<img src="${esc(s.photo)}" alt="">` : `<p class="typedbox">${esc(s.body || "")}</p>`}</div>`).join("") : `<p class="screen-only note">Star samples in the portfolio to add them here.</p>`}
    <h2>Parent summary</h2><p class="screen-only note">Write your own, or let the app draft one from ${esc(cur.nickname)}'s data. Edit it before you print. <button class="btn small" id="draftSum" ${B.aiOn ? "" : "disabled"}>Draft it for me</button></p>
    <div class="narr" id="narr" contenteditable="true" aria-label="Parent summary"></div>
  </div>`);
  m.el.classList.add("packet");
  $("#pkPrint").onclick = () => { document.body.classList.add("printing"); window.print(); setTimeout(() => document.body.classList.remove("printing"), 500); };
  const ds = $("#draftSum"); if (ds) ds.onclick = async () => { ds.disabled = true; ds.textContent = "Drafting..."; try { const r = await api("summary", { method: "POST", query: { student: cur.id } }); $("#narr").textContent = r.text; } catch (e) { FX.toast(e.message, "hint"); } ds.textContent = "Draft it again"; ds.disabled = false; };
}

boot();
})();
