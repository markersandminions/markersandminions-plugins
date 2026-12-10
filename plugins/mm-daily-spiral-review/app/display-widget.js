/* ---------- Daily Spiral Review widget (added by the Daily Spiral Review plugin) ---------- */
const SPIRAL_URL = g => "/daily-spiral-review/" + (g && g !== 3 ? "?grade=" + g : "");
function spiralBody(w, ed){
  const g = w.data.grade || 0;
  const pick = `<div class="tmbtns">${[1,2,3,4,5].map(n => `<button class="chip ${g === n ? "on" : ""}" data-spgrade="${n}">Grade ${n}</button>`).join("")}</div>`;
  if(!g) return `<p class="hint" style="margin:0">Pick your grade. If you bought the Daily Spiral Review for that grade you get the full year. Otherwise you can play Week 1 free.</p>${pick}`;
  return `${ed ? pick : ""}<div class="spslot" data-spslot="${w.id}"></div>${present || ed || S.big === w.id ? "" : `<p class="hint" style="margin:0">Tap ⛶ Big to show it on the board. Tap ✎ to change the grade.</p>`}`;
}
const SPF = {}; let spBox = null;
function spiralPlace(){
  if(!spBox){ spBox = document.createElement("div"); spBox.id = "spframes"; spBox.style.cssText = "position:fixed;inset:0;pointer-events:none;z-index:6"; document.body.appendChild(spBox); }
  const live = new Set();
  S.widgets.filter(w => w.type === "spiral" && w.data.grade).forEach(w => {
    let f = SPF[w.id];
    if(!f){ f = document.createElement("iframe"); f.setAttribute("allow", "fullscreen; autoplay"); f.title = "Daily Spiral Review"; f.style.cssText = "position:fixed;border:0;border-radius:12px;pointer-events:auto;background:#fff;display:none"; spBox.appendChild(f); SPF[w.id] = f; }
    const src = SPIRAL_URL(w.data.grade); if(f.dataset.src !== src){ f.dataset.src = src; f.src = src; }
    live.add(w.id);
    const slot = document.querySelector(`[data-spslot="${w.id}"]`);
    if(!slot){ f.style.display = "none"; return; }
    const r = slot.getBoundingClientRect(); if(r.width < 40 || r.height < 30){ f.style.display = "none"; return; }
    const box = slot.closest("#rail, #spot, #floats, #stage"), c = box ? box.getBoundingClientRect() : r;
    const top = Math.max(r.top, c.top), bottom = Math.min(r.bottom, c.bottom);
    if(bottom - top < 10){ f.style.display = "none"; return; }
    Object.assign(f.style, {display:"block", left:r.left + "px", top:r.top + "px", width:r.width + "px", height:r.height + "px", clipPath:`inset(${Math.max(0, top - r.top)}px 0 ${Math.max(0, r.bottom - bottom)}px 0)`});
  });
  for(const id in SPF) if(!live.has(id)){ SPF[id].remove(); delete SPF[id]; }
}
/* big mode: size the game to the slide area directly (no zoom), so it stays crisp and lines up */
const spiralFit0 = fitSpot;
fitSpot = function(){
  const w = S.big && W(S.big);
  if(!w || w.type !== "spiral") return spiralFit0();
  const sp = $("spot"), c = sp.querySelector(".spotcard"); if(!c) return;
  const b = c.querySelector(".wbody"), head = c.querySelector(".whead"), slot = b.querySelector(".spslot");
  b.style.zoom = 1; b.style.width = "100%";
  const availH = sp.clientHeight - head.offsetHeight - 24 - 32 - (b.querySelector(".tmbtns") ? b.querySelector(".tmbtns").offsetHeight + 10 : 0), availW = b.clientWidth - 32;
  if(slot){ slot.style.width = Math.max(200, Math.min(availW, availH * 16 / 9)) + "px"; slot.style.margin = "0 auto"; }
  spiralPlace();
};
const spiralRender0 = render;
render = function(){ spiralRender0(); spiralPlace(); requestAnimationFrame(() => requestAnimationFrame(spiralPlace)); };
addEventListener("resize", () => requestAnimationFrame(spiralPlace));
document.addEventListener("scroll", spiralPlace, true);
document.addEventListener("pointerup", () => setTimeout(spiralPlace, 30), true);
setInterval(spiralPlace, 400);
document.addEventListener("click", e => { const b = e.target.closest("[data-spgrade]"); if(!b) return; e.stopPropagation(); const card = b.closest("[data-id]"); const w = card && W(card.dataset.id); if(!w) return; w.data.grade = +b.dataset.spgrade; editing = null; render(); }, true);
(function(){ const st = document.createElement("style"); st.textContent = ".spslot{width:100%;aspect-ratio:16/9;border-radius:12px;background:color-mix(in srgb,var(--a1) 18%,#fff)}"; document.head.appendChild(st); })();
