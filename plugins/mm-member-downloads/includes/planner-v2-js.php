<?php
/**
 * Markers and Minions Member Downloads: Weekly Planner (new version), app script.
 * Moved here from WPCode snippets on Nov 17 2026. Loaded by planner-v2.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* MM Planner v2 - app JS. Only printed by MM Planner v2 - core. */
if ( ! function_exists( 'mm_pv2_js' ) ) {
function mm_pv2_js() {
return <<<'MMJS'
(function(){
'use strict';
var C = window.MMPV2; var root = document.getElementById('mmpv2');
if (!C || !root) return;

/* ---------- small helpers ---------- */
function esc(s){ return String(s == null ? '' : s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
function clone(o){ return JSON.parse(JSON.stringify(o)); }
function jget(k, d){ try { var v = store.get(k); return v ? JSON.parse(v) : d; } catch(e){ return d; } }
function jset(k, v){ store.set(k, JSON.stringify(v)); }
var DN = ['Mon','Tue','Wed','Thu','Fri'];
var FULL = {Mon:'Monday',Tue:'Tuesday',Wed:'Wednesday',Thu:'Thursday',Fri:'Friday'};
var MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
function ss(k, v){ try { if (v === undefined) return sessionStorage.getItem(k); if (v === null) sessionStorage.removeItem(k); else sessionStorage.setItem(k, v); } catch(e){ return null; } }

/* ---------- storage: the real keys, or a practice copy for the admin ---------- */
var SANDBOX = !!(C.admin && ss('mmpv2_sandbox') !== '0');
var store = {
  get: function(k){ try { return SANDBOX ? sessionStorage.getItem('pv2sb:' + k) : localStorage.getItem(k); } catch(e){ return null; } },
  set: function(k, v){ try { if (SANDBOX) sessionStorage.setItem('pv2sb:' + k, v); else localStorage.setItem(k, v); } catch(e){} },
  del: function(k){ try { if (SANDBOX) sessionStorage.removeItem('pv2sb:' + k); else localStorage.removeItem(k); } catch(e){} },
  keys: function(){ var out = []; try { var s = SANDBOX ? sessionStorage : localStorage; for (var i = 0; i < s.length; i++){ var k = s.key(i); if (SANDBOX){ if (k.indexOf('pv2sb:') === 0) out.push(k.slice(6)); } else out.push(k); } } catch(e){} return out; }
};

/* ---------- who is planning ---------- */
var AS = C.admin ? (ss('mmpv2_as') || 'complete') : (C.tier === 'essentials' ? 'essentials' : 'complete');
var ESS = AS === 'essentials' || AS === 'trial_ess';
var TRIAL = C.admin ? (AS === 'trial' || AS === 'trial_ess') : !!C.trial;
/* trial allowance: the plugin's real numbers for a trial teacher; a sample day 1 for the admin preview */
var TL = TRIAL ? (C.admin ? {left:1, pids:[], next:'tomorrow'} : (C.trialLeft || null)) : null;
var GRADE = String(C.admin ? (ss('mmpv2_grade') || C.grade || '3') : (C.grade || (C.grades && C.grades[0]) || '1'));
if (C.grades && C.grades.length && C.grades.indexOf(GRADE) < 0 && !C.admin) GRADE = C.grades[0];
/* ---------- two grades: a teacher with two paid grade subscriptions can plan either grade or both together (combo class).
   Teachers get it only when the option mm_planner_combo_live is 1 (C.multi); the admin previews it as "Two grades". ---------- */
var MULTI = C.admin ? AS === 'combo' : !!C.multi;
if (C.admin && AS === 'combo') { ESS = false; TRIAL = false; TL = null; }
var SUBS = (function(){
  if (!MULTI) return [];
  if (C.admin) {
    var a = String(ss('mmpv2_grade') || C.grade || '2'), b = String(ss('mmpv2_grade2') || '');
    if (!/^[1-5]$/.test(b) || b === a) b = a === '5' ? '4' : String(+a + 1);
    return [{grade:a, tier:'complete'}, {grade:b, tier:ss('mmpv2_tier2') === 'essentials' ? 'essentials' : 'complete'}].sort(function(x, y){ return +x.grade - +y.grade; });
  }
  return (C.subs || []).filter(function(x){ return !x.trial; }).map(function(x){ return {grade:String(x.grade), tier:x.tier === 'essentials' ? 'essentials' : 'complete'}; });
})();
var GRADES = SUBS.map(function(x){ return x.grade; });
if (GRADES.length < 2) MULTI = false;
var ESS0 = ESS, LOST = '';
function subOf(g){ for (var i = 0; i < SUBS.length; i++) if (SUBS[i].grade === String(g)) return SUBS[i]; return null; }
function gradeIsEss(g){ var x = MULTI ? subOf(g) : null; return x ? x.tier === 'essentials' : ESS0; }
var AI_LIMIT = C.aiLimit || 10;
var aiLeft = (C.aiLeft === null || C.aiLeft === undefined) ? AI_LIMIT : C.aiLeft;

/* ---------- blocks ---------- */
var BASE = [
  {id:'mm', s:'morning', label:'Morning Meeting', bg:'#FFF4D6', ac:'#D9A21F'},
  {id:'phon', s:'word', label:'Phonics', bg:'#FDE9F0', ac:'#D96A8F'},
  {id:'spell', s:'word', label:'Spelling', bg:'#F0EBFB', ac:'#8A74C9'},
  {id:'read', s:'reading', label:'Reading', bg:'#E4F3F3', ac:'#397E83'},
  {id:'sg', s:'small', label:'Small Groups / Centers', bg:'#FDECE0', ac:'#D9824F'},
  {id:'write', s:'writing', label:'Writing / Grammar', bg:'#E6F0FB', ac:'#4F86CC'},
  {id:'vocab', s:'word', label:'Vocabulary', bg:'#E6F5EA', ac:'#4FA56E'},
  {id:'ra', s:'readaloud', label:'Read Aloud', bg:'#F5EEE4', ac:'#AD8350'},
  {id:'math', s:'math', label:'Math', bg:'#EEF3E2', ac:'#7F9A45'},
  {id:'sci', s:'science', label:'Science / Social Studies', bg:'#E3F4F8', ac:'#3F9CB3'},
  {id:'spec', s:'specials', label:'Specials (PE, Music, Art...)', short:'Specials', rot:true, bg:'#ECEEF8', ac:'#5E6AA8'}
];
var PAL = [['#FDE9F0','#C2557B'],['#EAF3E0','#6E9240'],['#FFF0DC','#C98A2B'],['#ECEAFB','#6F63C4'],['#E2F2F4','#2F8FA3']];
function baseBlock(id){ for (var i = 0; i < BASE.length; i++) if (BASE[i].id === id) return BASE[i]; return null; }
function blockLabel(b){ return b.short || b.label; }
/* ELA block: phonics, spelling and the rest stay separate rows behind the scenes (so suggestions still work) but show as one block. b.ela = inside it. */
var ELA_PARTS = ['phon','spell','read','sg','write','vocab','ra'];
function isElaPart(b){ return !!b && !b.custom && ELA_PARTS.indexOf(b.id) >= 0; }
function elaRows(){ var out = [], g = null; cfg.blocks.forEach(function(b){ if (b.ela) { if (!g) { g = {ela:true, parts:[]}; out.push(g); } g.parts.push(b); } else out.push({b:b}); }); return out; }
function flatRows(r){ var out = []; r.forEach(function(x){ if (x.ela) out = out.concat(x.parts); else out.push(x.b); }); cfg.blocks = out; }
function rowLabel(x){ return x.ela ? 'ELA block' : blockLabel(x.b); }
function bTime(b){ return b.ela ? (cfg.elaTime || '') : (b.time || ''); }
function defaultBlocks(){ var g = parseInt(GRADE, 10) || 0, ids = g <= 2 ? ['phon','spell','read','sg','write'] : ['spell','read','sg','write']; return ids.map(function(id){ var x = clone(baseBlock(id)); x.ela = true; return x; }); }
var BREAK_RE = /\b(lunch|recess|snack|dismissal|pack ?up|bathroom)\b/i;
function sToId(s, name){
  var n = String(name || '').toLowerCase();
  if (s === 'reading') return 'read';
  if (s === 'small') return 'sg';
  if (s === 'writing') return 'write';
  if (s === 'math') return 'math';
  if (s === 'science' || s === 'social') return 'sci';
  if (s === 'readaloud') return 'ra';
  if (s === 'morning') return 'mm';
  if (s === 'specials') return 'spec';
  if (s === 'word') { if (/spell/.test(n)) return 'spell'; if (/vocab|morph/.test(n)) return 'vocab'; return 'phon'; }
  return null;
}
function newCustom(label, n){ var col = PAL[n % PAL.length]; return {id:'c_' + label.replace(/\W+/g,'').toLowerCase().slice(0,20) + '_' + Date.now().toString(36) + n, s:'custom', label:label, bg:col[0], ac:col[1], custom:true}; }

/* ---------- saved setup (synced to the account because the key starts with mmmd_plan) ---------- */
var CFG_KEY = 'mmmd_plan2_v2';
var cfg = jget(CFG_KEY, null);
function weekKeys(){ return store.keys().filter(function(k){ return /^mmmd_plan2:\d+-\d+-\d+$/.test(k); }); }
/* The old planner used to save a filled Unit 1, Week 1 the moment it opened. A lone untouched week like that is not the teacher's own work. */
function autoSample(k){
  if (!/-1-1$/.test(k)) return false;
  var w = jget(k, null); if (!w || w.extras || !w.days) return false;
  var blank = function(o, keep){ return Object.keys(o).every(function(f){ var x = o[f]; return keep.indexOf(f) >= 0 || !x || (Array.isArray(x) && !x.length) || (typeof x === 'object' && !Object.keys(x).length); }); };
  if (!blank(w, ['grade','unit','week','days','weekOf','saved'])) return false;
  return w.days.every(function(d){ return blank(d, ['name','blocks']) && (d.blocks || []).every(function(b){ return blank(b, ['s','name','chips']) && (b.chips || []).every(function(c){ return c && c.id && Object.keys(c).length === 1; }); }); });
}
var returning = !cfg && weekKeys().filter(function(k){ return !autoSample(k); }).length > 0;

function cfgFromSaved(){
  // A teacher who used the current planner: build her rows from her saved schedule, so her weeks show up as they are.
  var tpl = jget('mmmd_plan2_tpl', null), last = jget('mmmd_plan2_last', null), src = null;
  if (last) src = jget('mmmd_plan2:' + last.g + '-' + last.u + '-' + last.w, null);
  var days = (tpl && tpl.length) ? tpl : (src && src.days) || [];
  var blocks = [], seen = {}, n = 0;
  days.forEach(function(d, di){ (d.blocks || []).forEach(function(b){
    var key = (b.s || 'custom') + '|' + String(b.name || '').toLowerCase();
    if (seen[key]) { seen[key].dayset[di] = 1; return; }
    var bid = sToId(b.s, b.name), base = bid ? baseBlock(bid) : null, nb;
    var taken = blocks.some(function(x){ return x.id === bid; });
    if (base && !taken) nb = {id:bid, s:b.s || base.s, label:b.name || base.label, bg:base.bg, ac:base.ac, rot:!!base.rot, short:base.short};
    else { nb = newCustom(b.name || 'Block', n++); nb.s = b.s || 'custom'; }
    nb.time = b.time || ''; nb.min = b.min || ''; nb.key = key; nb.dayset = {}; nb.dayset[di] = 1;
    seen[key] = nb; blocks.push(nb);
  }); });
  blocks.forEach(function(b){ var ds = Object.keys(b.dayset).map(Number); if (days.length >= 5 && ds.length < 5 && !b.rot) b.days = ds.filter(function(i){ return i < 5; }).map(function(i){ return DN[i]; }); delete b.dayset; });
  var c = {v:1, setup:true, fromOld:true, grade:GRADE, unit:last ? +last.u : 1, week:last ? +last.w : 1, ed:store.get('mmmd_ed') || '', blocks:blocks, rot:{}, short:[], shortSkip:{}, fill:'library'};
  if (last && last.g) c.grade = String(last.g);
  return c;
}
if (returning) { cfg = cfgFromSaved(); }
if (!cfg) cfg = {v:1, setup:false, grade:GRADE, unit:(ESS ? 1 : 0), week:1, ed:store.get('mmmd_ed') || '', blocks:[], rot:{}, short:[], shortSkip:{}, fill:'library'};
if (MULTI) { if (GRADES.indexOf(String(cfg.grade)) < 0) cfg.grade = GRADES[0]; }
else if (C.admin) cfg.grade = GRADE; else if (C.grade) cfg.grade = String(C.grade);
GRADE = String(cfg.grade);
if (MULTI) {
  cfg.units = cfg.units || {};
  if (!cfg.mode) { cfg.mode = cfg.setup ? 'single' : 'combo'; if (!cfg.setup) cfg.combo = GRADES.slice(0, 2); }
  if (cfg.mode === 'combo') {
    var okC = (cfg.combo || []).map(String).filter(function(g){ return GRADES.indexOf(g) >= 0; });
    if (okC.length < 2) {
      var gone = (cfg.combo || []).map(String).filter(function(g){ return GRADES.indexOf(g) < 0; });
      cfg.mode = 'single'; cfg.grade = okC[0] || GRADES[0];
      if (gone.length) LOST = 'Your Grade ' + gone.join(' and ') + ' subscription isn\'t active, so you\'re planning Grade ' + cfg.grade + ' for now. Your combined weeks are saved.';
    } else { cfg.combo = okC.slice(0, 2).sort(function(x, y){ return +x - +y; }); cfg.grade = cfg.combo[0]; }
  }
  GRADE = String(cfg.grade); ESS = gradeIsEss(GRADE);
  if (cfg.mode === 'combo') { cfg.combo.forEach(function(g){ if (!(+cfg.units[g] > 0)) cfg.units[g] = gradeIsEss(g) ? 1 : (+cfg.unit || 0); }); cfg.unit = +cfg.units[GRADE] || 0; }
  else if (+cfg.units[GRADE] > 0) cfg.unit = +cfg.units[GRADE];
  else if (ESS && !(+cfg.unit > 0)) cfg.unit = 1;
  if (LOST && cfg.setup) jset(CFG_KEY, cfg);
}
if (!cfg.setup && !(cfg.blocks || []).length && !cfg.noDefault) cfg.blocks = defaultBlocks();
if (!ESS && cfg.ed && C.eds && !C.eds[cfg.ed]) cfg.ed = '';
function keepUnits(){ if (MULTI && !CB()) { cfg.units = cfg.units || {}; cfg.units[GRADE] = cfg.unit; } }
function saveCfg(){ keepUnits(); jset(CFG_KEY, cfg); if (cfg.ed) store.set('mmmd_ed', cfg.ed); saveTpl(); }
function saveTpl(){
  var days = DN.map(function(d, i){ return {name:FULL[d], blocks:cfg.blocks.filter(function(b){ return !b.days || b.days.indexOf(d) >= 0; }).map(function(b){ return {s:b.s, name:b.label, time:bTime(b), min:b.min || ''}; })}; });
  jset('mmmd_plan2_tpl', days);
}

/* ---------- catalog ---------- */
function rawCatalog(){ return (C.res && C.res[GRADE]) || {units:{}, any:[]}; }
function allowed(r){ if (ESS && C.bmIds && C.bmIds.indexOf(r.id) >= 0) return false; if (cfg.ed && r.e && r.e.length && r.e.indexOf(cfg.ed) < 0) return false; return true; }
function catalog(){
  var raw = rawCatalog(), list = [], seen = {}, seenT = {};
  var add = function(r){ if (!seen[r.id] && allowed(r) && !(ESS && seenT[r.t])) { seen[r.id] = 1; if (ESS) seenT[r.t] = 1; list.push(r); } };
  if (ESS) { var dup = essDup(); Object.keys(raw.units || {}).forEach(function(u){ (raw.units[u] || []).forEach(function(r){ add(dup[r.t] > 1 ? Object.assign({}, r, {t:r.t + ' · Set ' + u, base:r.t}) : r); }); }); }
  else { ((raw.units || {})[cfg.unit] || []).forEach(add); }
  (raw.any || []).forEach(add);
  return list;
}
var TITLES = {};
/* ---------- combo helpers: run planner code "as" one grade, then put everything back ---------- */
function CB(){ return MULTI && cfg.mode === 'combo' && !!cfg.combo && cfg.combo.length === 2; }
function unitFor(g){ var u = +((cfg.units || {})[g]); return u > 0 ? u : (gradeIsEss(g) ? 1 : (+cfg.unit || 0)); }
var GCACHE = {};
function asGrade(g, fn){
  g = String(g || GRADE);
  if (!MULTI || g === GRADE) return fn();
  var keep = {G:GRADE, E:ESS, U:cfg.unit, W:cfg.ww, T:TITLES, D:essDup.m};
  var c = GCACHE[g] || {T:{}, D:null};
  GRADE = g; ESS = gradeIsEss(g); cfg.unit = unitFor(g); cfg.ww = (cfg.wwg || {})[g] || 'pam'; TITLES = c.T; essDup.m = c.D;
  try { return fn(); } finally { GCACHE[g] = {T:TITLES, D:essDup.m}; GRADE = keep.G; ESS = keep.E; cfg.unit = keep.U; cfg.ww = keep.W; TITLES = keep.T; essDup.m = keep.D; }
}
function setGrade(g){ g = String(g); if (g !== GRADE) { GCACHE[GRADE] = {T:TITLES, D:essDup.m}; var c = GCACHE[g] || {T:{}, D:null}; GRADE = g; TITLES = c.T; essDup.m = c.D; } ESS = gradeIsEss(g); }
function chipG(x){ return String(x && x.g && x.g !== 'both' ? x.g : (CB() ? cfg.combo[0] : GRADE)); }
function gTag(x){ if (!CB() || !x || !x.id) return ''; return x.g === 'both' ? 'Both' : 'G' + chipG(x); }
function gTagHtml(x){ var t = gTag(x); if (!t) return ''; return '<span class="pv2-gtag ' + (t === 'Both' ? 'gb' : (chipG(x) === cfg.combo[1] ? 'g2' : 'g1')) + '">' + t + '</span>'; }
function exWrap(x, inner){ var t = gTagHtml(x); return t ? '<span>' + t + inner + '</span>' : inner; }
function chipTitle(x){ return x.id ? asGrade(chipG(x), function(){ return titleOf(x.id); }) : x.x; }
function chipUrl(x){ return x.id ? asGrade(chipG(x), function(){ return urlOf(x.id); }) : (x.url || ''); }
function gLine(g){ return 'Grade ' + g + ' · ' + (gradeIsEss(g) ? 'ELA Essentials' : 'Unit ' + unitFor(g)); }
function essDup(){ if (essDup.m) return essDup.m; var raw = rawCatalog(), cnt = {}; Object.keys(raw.units || {}).forEach(function(u){ var s = {}; (raw.units[u] || []).forEach(function(r){ if (!s[r.t]) { s[r.t] = 1; cnt[r.t] = (cnt[r.t] || 0) + 1; } }); }); essDup.m = cnt; return cnt; }
function titleOf(id){
  if (ESS) { var raw0 = rawCatalog(), dup0 = essDup(), us0 = (raw0.units || {})[cfg.unit] || []; for (var q = 0; q < us0.length; q++) if (+us0[q].id === +id && dup0[us0[q].t] > 1) return us0[q].t + ' · Set ' + cfg.unit; }
  if (TITLES[id]) return TITLES[id]; var raw = rawCatalog(), dup = ESS ? essDup() : {}; (raw.any || []).forEach(function(r){ TITLES[r.id] = r.t; }); Object.keys(raw.units || {}).forEach(function(u){ (raw.units[u] || []).forEach(function(r){ if (!TITLES[r.id]) TITLES[r.id] = dup[r.t] > 1 ? r.t + ' · Set ' + u : r.t; }); }); return TITLES[id] || 'Resource'; }
function urlOf(id){
  var raw = rawCatalog(), units = raw.units || {}, us = Object.keys(units), hit = null, unit = '';
  if (units[cfg.unit]) us.unshift(String(cfg.unit));
  for (var i = 0; i < us.length && !hit; i++) (units[us[i]] || []).forEach(function(r){ if (!hit && +r.id === +id) { hit = r; unit = us[i]; } });
  if (!hit) (raw.any || []).forEach(function(r){ if (!hit && +r.id === +id) hit = r; });
  if (!hit || !hit.u) return '';
  if (!unit) return hit.u;
  return hit.u + (hit.u.indexOf('?') < 0 ? '?' : '&') + 'mm_unit=' + encodeURIComponent(unit) + (cfg.ed ? '&mm_ed=' + encodeURIComponent(cfg.ed) : '');
}
var SUBJ_LABEL = {reading:'Reading + comprehension', small:'Small groups', word:'Word work + spelling', writing:'Writing', math:'Math', project:'Science + projects', season:'Seasonal', prep:'Planning + families', other:'More resources'};
function resOf(id){ var raw = rawCatalog(), all = (raw.any || []).slice(); Object.keys(raw.units || {}).forEach(function(u){ all = all.concat(raw.units[u]); }); for (var i = 0; i < all.length; i++) if (+all[i].id === id) return all[i]; return null; }
/* ---------- the resource flow: planner-launch/resource-flow.md. r role (block, prep, idea, hand, pre1), s block, d days, o order ---------- */
var D5 = [1,2,3,4,5];
var FLOW = [
  [/Text Dependent Questions.*Spanish/i, {r:'hand'}],
  [/Editable Focus Wall/i, {r:'hand'}],
  [/Foundations and Routines/i, {r:'pre1'}],
  [/^Teaching Slides/i, {r:'block', s:'reading', d:D5, o:1}],
  [/^Close Reading Companions/i, {r:'block', s:'reading', d:D5, o:2, tag:'guided practice'}],
  [/Comprehension Quizzes|Apply It/i, {r:'block', s:'reading', d:D5, o:3, tag:'exit ticket'}],
  [/Focus Wall/i, {r:'prep', o:1}],
  [/Weekly Focus Flyer/i, {r:'prep', o:2}],
  [/Planned for Me/i, {r:'prep', o:3, wk1:true}],
  [/Text Dependent Questions/i, {r:'center', o:1}],
  [/^Writing Companions/i, {r:'block', s:'writing', d:D5, o:1}],
  [/Rubric|Publishing Page/i, {r:'hand'}],
  [/Mentor Text Writing/i, {r:'idea', s:'writing', seas:true}],
  [/Comprehension Passages/i, {r:'block', s:'small', d:D5, o:1}],
  [/Reading Assessment/i, {r:'idea', s:'small', why:'Small group skill pack: pretest, practice passages together, then the posttest.'}],
  [/Phonics Booklet/i, {r:'idea', s:'small', why:'A small group or intervention phonics lesson.'}],
  [/Word of the Day/i, {r:'idea', s:'word', why:'A 10 minute daily word study routine.'}],
  [/Morpheme Workshop/i, {r:'idea', s:'word', why:'A short daily morphology routine.'}],
  [/Hands-On Word Work/i, {r:'block', s:'word', d:D5, o:1, alt:'hand'}],
  [/Digital Word Work/i, {r:'block', s:'word', d:[3], o:3}],
  [/Spelling Test|Spelling Assessment/i, {r:'block', s:'word', d:[5], o:4}],
  [/Pamphlet|Spelling, Vocabulary/i, {r:'block', s:'word', d:D5, o:1, alt:'pam'}]
];
function flowOf(r){
  if (!r) return {r:'hand'};
  if (r._f) return r._f;
  var t = String(r.base || r.t || ''), f = null;
  for (var i = 0; i < FLOW.length && !f; i++) if (FLOW[i][0].test(t)) f = FLOW[i][1];
  if (!f) {
    if (r.s === 'prep') f = {r:'prep', o:5};
    else if (r.s === 'other' || !r.s) f = {r:'hand'};
    else if (r.s === 'season') f = {r:'idea', s:'season', seas:true};
    else if (r.s === 'math' || r.s === 'project') f = {r:'idea', s:r.s};
    else if (r.d && r.d.length) f = {r:'block', s:r.s, d:r.d.map(Number), o:9};
    else f = {r:'idea', s:r.s};
  }
  try { Object.defineProperty(r, '_f', {value:f, enumerable:false}); } catch(e){}
  return f;
}
function fitsBlock(b, r){
  var f = flowOf(r), s = f.s || r.s, t = r.t || '';
  if (f.r === 'prep' || f.r === 'hand' || f.r === 'pre1' || f.r === 'center') return false;
  if (b.s === 'reading') return s === 'reading';
  if (b.s === 'small') return s === 'small';
  if (b.s === 'writing') return s === 'writing';
  if (b.s === 'math') return s === 'math';
  if (b.s === 'science' || b.s === 'social') return s === 'project';
  if (b.s === 'readaloud') return /read.?aloud|text prep/i.test(t);
  if (b.s === 'morning') return false;
  if (b.s === 'word') {
    var words = cfg.blocks.filter(function(x){ return x.s === 'word'; });
    if (s !== 'word') return false;
    if (words.length < 2) return true;
    var has = function(id){ return words.some(function(x){ return x.id === id; }); };
    var home = has('spell') ? 'spell' : (has('phon') ? 'phon' : (has('vocab') ? 'vocab' : words[0].id));
    if (/spell|pamphlet|word work|word of the day/i.test(t)) return b.id === home;
    if (/morph|vocab/i.test(t)) return b.id === (has('vocab') ? 'vocab' : home);
    return b.id === (has('phon') ? 'phon' : home);
  }
  return false;
}
/* what the week fills from: Complete uses this unit's resources; Essentials the first set of each */
function autoCat(){
  var raw = rawCatalog(), list = [], seenT = {}, units = raw.units || {};
  (ESS ? Object.keys(units) : [String(cfg.unit)]).forEach(function(u){ (units[u] || []).forEach(function(r){ var k = r.base || r.t; if (!allowed(r) || seenT[k]) return; seenT[k] = 1; list.push(r); }); });
  return list;
}
/* Pamphlets and Hands-On Word Work are either/or: the teacher picks one (cfg.ww), Pamphlets by default */
function wwHas(k){ return autoCat().some(function(r){ return flowOf(r).alt === k; }); }
function wwPick(){ var k = cfg.ww === 'hand' ? 'hand' : 'pam'; return wwHas(k) ? k : (k === 'hand' ? 'pam' : 'hand'); }
function wwTitle(k){ var r = autoCat().filter(function(x){ return flowOf(x).alt === k; })[0]; return r ? esc(String(r.base || r.t).replace(/ · Set \d+$/, '')) : ''; }
function swapWw(){
  var pick = wwPick(), to = autoCat().filter(function(r){ return flowOf(r).alt === pick; })[0];
  if (!to || !plan) return;
  plan.days.forEach(function(d){ (d.blocks || []).forEach(function(c){
    var ch = false, seen = {};
    (c.chips || []).forEach(function(x){ if (!x.id || (CB() && chipG(x) !== GRADE)) return; var f = flowOf(resOf(+x.id)); if (f && f.alt && f.alt !== pick) { x.id = to.id; ch = true; } });
    c.chips = (c.chips || []).filter(function(x){ if (!x.id) return true; if (seen[x.id]) return false; seen[x.id] = 1; return true; });
    if (ch && c.aiNote) c.note = flowNote(c);
  }); });
}
function placeFor(b, di){
  var ww = wwPick();
  return autoCat().filter(function(r){ var f = flowOf(r); return f.r === 'block' && (!f.alt || f.alt === ww) && (f.d || []).indexOf(di + 1) >= 0 && fitsBlock(b, r); }).sort(function(a, c){ return (flowOf(a).o || 9) - (flowOf(c).o || 9); });
}
var TT_SEEN = {};
function trialTag(id){
  if (!TL || !id || TL.pids.indexOf(+id) >= 0 || TT_SEEN[id]) return '';
  TT_SEEN[id] = 1;
  return TL.left > 0 ? 'Uses 1 trial file' : 'Opens ' + (TL.next || 'tomorrow');
}

/* ---------- weeks ---------- */
function mondayOf(d){ var x = new Date(d.getFullYear(), d.getMonth(), d.getDate()); var wd = x.getDay(); x.setDate(x.getDate() + (wd === 0 ? 1 : (wd === 6 ? 2 : 1 - wd))); return x; }
function iso(d){ return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); }
function parseIso(s){ var p = String(s || '').split('-'); return p.length === 3 ? new Date(+p[0], +p[1] - 1, +p[2]) : null; }
function weekKey(){ return CB() ? 'mmmd_plan2c:' + cfg.combo.map(function(g){ return g + '-' + unitFor(g); }).join('_') + '-' + cfg.week : 'mmmd_plan2:' + GRADE + '-' + cfg.unit + '-' + cfg.week; }
var plan = null;
function blankPlan(weekOf){ return {grade:GRADE, unit:cfg.unit, week:cfg.week, weekOf:weekOf, half:{}, off:{}, days:DN.map(function(d){ return {name:FULL[d], blocks:[]}; }), extras:{}}; }
function loadWeek(weekOfHint){
  var p = jget(weekKey(), null);
  if (!p || !p.days) p = blankPlan(weekOfHint || iso(mondayOf(new Date())));
  if (!p.weekOf) p.weekOf = weekOfHint || iso(mondayOf(new Date()));
  p.half = p.half || {}; p.off = p.off || {}; p.extras = p.extras || {};
  while (p.days.length < 5) p.days.push({name:FULL[DN[p.days.length]], blocks:[]});
  plan = p;
}
function cellOf(di, b){
  var day = plan.days[di]; if (!day) return null;
  var list = day.blocks || (day.blocks = []);
  for (var i = 0; i < list.length; i++) { var x = list[i]; if (x.k === b.id) return x; }
  var nm = String(b.label).toLowerCase();
  for (var j = 0; j < list.length; j++) { var y = list[j]; if (!y.k && String(y.name || '').toLowerCase() === nm && (y.s || 'custom') === (b.s || 'custom')) { y.k = b.id; return y; } }
  for (var m = 0; m < list.length; m++) { var z = list[m]; if (!z.k && b.key && ((z.s || 'custom') + '|' + String(z.name || '').toLowerCase()) === b.key) { z.k = b.id; return z; } }
  var c = {k:b.id, s:b.s, name:b.label, time:b.time || '', min:b.min || '', chips:[], note:''};
  list.push(c); return c;
}
function syncRows(){
  // Keep each day's blocks in the teacher's order, and keep anything she had that is not a row any more.
  plan.days.forEach(function(day, di){
    var mine = cfg.blocks.filter(function(b){ return !b.days || b.days.indexOf(DN[di]) >= 0 || (day.blocks || []).some(function(x){ return x.k === b.id; }); }).map(function(b){ var c = cellOf(di, b); c.s = b.s; c.name = b.label; c.time = b.time || ''; c.min = b.min || ''; return c; });
    var rest = (day.blocks || []).filter(function(x){ return mine.indexOf(x) < 0 && ((x.chips && x.chips.length) || x.note); });
    day.blocks = mine.concat(rest);
  });
}
function saveWeek(){
  if (!plan) return;
  syncRows(); plan.grade = GRADE; plan.unit = cfg.unit; plan.week = cfg.week; plan.saved = new Date().toISOString();
  if (CB()) { plan.combo = cfg.combo.slice(); plan.units = {}; cfg.combo.forEach(function(g){ plan.units[g] = unitFor(g); }); }
  jset(weekKey(), plan);
  jset('mmmd_plan2_last', {g:GRADE, u:cfg.unit, w:cfg.week});
}
function cellState(di, b){
  var d = DN[di];
  if (plan.off[di]) return 'off';
  if (b.days && b.days.indexOf(d) < 0) return 'nottoday';
  if (cfg.short.indexOf(d) >= 0 && (cfg.shortSkip[d] || []).indexOf(b.id) >= 0) return 'short';
  return 'on';
}
function weekIsEmpty(){ return plan.days.every(function(d){ return (d.blocks || []).every(function(c){ return !(c.chips && c.chips.length) && !c.note; }); }) && !Object.keys(plan.extras).some(function(k){ return (plan.extras[k] || []).length; }); }

/* ---------- filling a week ---------- */
function clearAuto(){ plan.days.forEach(function(d){ (d.blocks || []).forEach(function(c){ c.chips = (c.chips || []).filter(function(x){ return !x.a && !x.ai; }); if (c.aiNote) { c.note = ''; c.aiNote = false; } }); }); }
function fillLibrary(){
  clearAuto(); syncRows();
  DN.forEach(function(d, di){
    var used = {};
    cfg.blocks.forEach(function(b){
      if (b.rot || cellState(di, b) !== 'on') return;
      var c = cellOf(di, b);
      (c.chips || []).forEach(function(x){ if (x.id) used[x.id] = x; });
      if (CB()) {
        cfg.combo.forEach(function(g){ asGrade(g, function(){
          placeFor(b, di).filter(function(r){ var u = used[r.id]; if (u && u.a && u.g && u.g !== g && u.g !== 'both') u.g = 'both'; return !u; }).slice(0, 3).forEach(function(r){ var nx = {id:r.id, a:1, g:g}; used[r.id] = nx; c.chips.push(nx); });
        }); });
        return;
      }
      placeFor(b, di).filter(function(r){ return !used[r.id]; }).slice(0, 3).forEach(function(r){ used[r.id] = 1; c.chips.push({id:r.id, a:1}); });
    });
  });
  cfg.fill = 'library';
}
function aiSchedule(){
  return DN.map(function(d, di){ return {name:FULL[d], blocks:cfg.blocks.map(function(b){
    var st = cellState(di, b), nm = b.rot ? ((cfg.rot[b.id] || {})[d] || 'Specials') : b.label;
    if (st !== 'on') nm += ' (not today)';
    else if (!b.rot && b.s !== 'break') {
      var c = cellOf(di, b), ts = (c.chips || []).map(function(x){ if (!x.id) return x.x; return asGrade(chipG(x), function(){ var f = flowOf(resOf(+x.id)); return (CB() ? (x.g === 'both' ? 'Both grades ' : 'Grade ' + chipG(x) + ' ') : '') + titleOf(x.id) + (f.tag ? ' (' + f.tag + ')' : ''); }); });
      nm += ts.length ? ' [placed, in order: ' + ts.join(', then ') + ']' : ' [no resource: the teacher\'s own lesson]';
    }
    return {name:nm, s:(b.rot || st !== 'on' || b.s === 'break') ? 'specials' : (b.s || 'custom'), min:+b.min || 0, time:bTime(b)};
  })}; });
}
var GUIDE_C = "Each block name lists in brackets the resources already placed there, in teaching order. Write one or two sentences per block per day on using exactly those, in that order. Name no other resource. If a block says no resource, write a short general note for the teacher's own lesson. Skip specials and lunch. Never use the word launch. You do not know this week's texts, skills or Benchmark lessons, so never name or invent them; say this week's text and this week's skill. Reading flow every day: Teaching Slides teach the lesson, the Close Reading Companion page is done during guided practice, and the Comprehension Quiz question is the exit ticket right after it. Comprehension Passages: small group practice on the mini lesson skill. Pamphlets or Hands-On Word Work (the teacher uses one): practice the week's spelling pattern. Spelling Test: checks the pattern. Writing Companions: one booklet page per writing day.";
var GUIDE_E = "Each block name lists in brackets the resources already placed there. Write one or two sentences per block per day on using exactly those. Name no other resource. If a block says no resource, write a short general note for the teacher's own lesson. Skip specials and lunch. This teacher uses ELA Essentials: never mention Benchmark Advance, units, editions, Teaching Slides, Close Reading Companions, Writing Companions, quizzes, Focus Wall Posters or Planned for Me. You do not know this week's texts or skills, so never name or invent them; say this week's skill. Comprehension Passages: small group practice on the mini lesson skill. Pamphlets or Hands-On Word Work (the teacher uses one): practice the week's spelling pattern. Spelling Test: checks the pattern.";
/* a note has to match what is in its cell; otherwise a plain note from the flow replaces it */
var NOTES = [
  [/^Teaching Slides/i, 'Teach the lesson with the Teaching Slides.'],
  [/^Close Reading Companions/i, 'Students complete the Close Reading Companion page during guided practice.'],
  [/Comprehension Quizzes|Apply It/i, 'Close with the Comprehension Quiz question as an exit ticket.'],
  [/Text Dependent Questions/i, 'Students answer the Text Dependent Questions bookmark for this week\'s text at centers.'],
  [/Comprehension Passages/i, 'Comprehension Passages + Questions with a small group on this week\'s skill.'],
  [/Hands-On Word Work/i, 'A Hands-On Word Work sort or riddle on this week\'s spelling pattern.'],
  [/Digital Word Work/i, 'Digital Word Work practice on this week\'s spelling pattern.'],
  [/Spelling Test/i, 'Spelling Test on this week\'s pattern.'],
  [/Pamphlet|Spelling, Vocabulary/i, 'Spelling, vocabulary and grammar practice on this week\'s pattern.'],
  [/^Writing Companions/i, 'Students work on today\'s Writing Companion page.'],
  [/High Frequency/i, 'High Frequency Words practice pages and fluency mat.']
];
var MENTION = [/Teaching Slide|\bslides?\b/i, /Close Reading/i, /Comprehension Quiz/i, /Text Dependent|bookmark/i, /Comprehension Passage/i, /Hands-On/i, /Digital Word Work/i, /Spelling Test/i, /Pamphlet|Grammar Booklet/i, /Writing Companion/i, /Focus Wall/i, /Phonics Booklet/i, /Word of the Day/i, /Morpheme/i, /High Frequency/i, /Planned for Me/i, /Focus Flyer/i];
function flowNote(c){ return (c.chips || []).map(function(x){ if (!x.id) return ''; var t = chipTitle(x); for (var i = 0; i < NOTES.length; i++) if (NOTES[i][0].test(t)) return NOTES[i][1]; return 'Use ' + t + '.'; }).filter(Boolean).join(' '); }
function noteFits(c, note){
  var ts = (c.chips || []).filter(function(x){ return x.id; }).map(function(x){ return chipTitle(x); }), named = 0;
  for (var i = 0; i < MENTION.length; i++) { if (!MENTION[i].test(note)) continue; if (!ts.some(function(t){ return MENTION[i].test(t); })) return false; named++; }
  return ts.length ? named > 0 : true;
}
function fillAi(done){
  var snap = clone(plan), fillWas = cfg.fill;
  fillLibrary(); /* the flow places the resources; the AI only writes the notes around them */
  var f = new FormData();
  f.append('action', 'mmmd_plan_ai'); f.append('nonce', C.nonce); f.append('grade', GRADE); f.append('unit', String(cfg.unit)); f.append('week', String(Math.min(3, cfg.week)));
  f.append('edition', cfg.ed || ''); f.append('schedule', JSON.stringify(aiSchedule()));
  var anyC = CB() ? cfg.combo.some(function(g){ return !gradeIsEss(g); }) : !ESS;
  f.append('extra', (CB() ? 'This is a combo class: Grade ' + cfg.combo[0] + ' and Grade ' + cfg.combo[1] + ' are taught together in the same blocks. Each placed resource starts with its grade. Write one note per block that tells the teacher how to run both grades at once. ' : '') + (anyC ? GUIDE_C : GUIDE_E));
  var undo = function(msg){ plan = snap; cfg.fill = fillWas; done(msg); };
  fetch(C.ajax, {method:'POST', body:f, credentials:'same-origin'}).then(function(r){ return r.json(); }).then(function(j){
    if (!j || !j.success) { undo((j && j.data) || 'The planner could not finish this. Please try again in a minute.'); return; }
    var notes = j.data.notes || {};
    cfg.blocks.forEach(function(b, bi){ DN.forEach(function(d, di){
      if (cellState(di, b) !== 'on' || b.rot) return;
      var c = cellOf(di, b), k = di + '|' + bi;
      if (c.note) return;
      var nt = notes[k] ? String(notes[k]) : '';
      if (!nt || !noteFits(c, nt)) nt = flowNote(c);
      if (nt) { c.note = nt; c.aiNote = true; }
    }); });
    if (j.data.left !== null && j.data.left !== undefined) aiLeft = j.data.left; else if (!C.admin) aiLeft = Math.max(0, aiLeft - 1);
    plan.aiSummary = j.data.summary || '';
    cfg.fill = 'ai'; done(null);
  }).catch(function(){ undo('The planner could not reach the AI helper. Please try again in a minute.'); });
}

/* ---------- typed day: the plugin's reader first, a simple reader if that is busy ---------- */
function localParse(text){
  var KEYS = [['mm',/morning meeting|morning work|calendar|arrival/],['ra',/read ?aloud/],['phon',/phonics|ufli|word work/],['spell',/spelling/],['sg',/small group|centers?|stations|guided/],['read',/reading|close read|\bela\b/],['write',/writing|grammar/],['vocab',/vocab/],['math',/math/],['sci',/science|social studies/]];
  var DAYS = [['Mon',/\bmon(day)?s?\b/],['Tue',/\btue(s|sday)?s?\b/],['Wed',/\bwed(nesday)?s?\b/],['Thu',/\bthu(rs|rsday|rday)?s?\b/],['Fri',/\bfri(day)?s?\b/]];
  var segs = text.toLowerCase().split(/[,.;\n]+|\bthen\b/).map(function(x){ return x.trim(); }).filter(Boolean);
  var days = DN.map(function(d){ return {name:FULL[d], blocks:[]}; }), shortD = [];
  segs.forEach(function(sg){
    var ds = DAYS.filter(function(d){ return d[1].test(sg); }).map(function(d){ return d[0]; });
    if (/early release|half day|short day|minimum day/.test(sg)) { ds.forEach(function(d){ if (shortD.indexOf(d) < 0) shortD.push(d); }); return; }
    var tm = sg.replace(/\d+\s*(minutes?|mins?|hours?|hrs?)\b/g, ' ').match(/(\d{1,2})(?::(\d{2}))?/);
    var time = tm ? tm[1] + ':' + (tm[2] || '00') : '';
    var id = null; KEYS.some(function(k){ if (k[1].test(sg)) { id = k[0]; return true; } return false; });
    var name, s;
    if (id) { var bb = baseBlock(id); name = bb.label; s = bb.s; }
    else {
      name = sg.replace(/\d{1,2}(:\d{2})?\s*(am|pm)?/g, ' ');
      DAYS.forEach(function(d){ name = name.replace(new RegExp(d[1].source, 'g'), ' '); });
      name = name.replace(/\b(at|on|from|to|for|and|every|minutes?|mins?|after|before|the|put|is|are|have|we|i|my|of|in|until)\b/g, ' ').replace(/\s+/g, ' ').trim();
      if (!name || name.length < 2) return;
      name = name.length <= 2 ? name.toUpperCase() : name.replace(/\b\w/g, function(c){ return c.toUpperCase(); });
      s = /\b(pe|music|art|library|stem|computer|specials?)\b/i.test(name) ? 'specials' : (BREAK_RE.test(name) ? 'break' : 'custom');
    }
    var on = ds.length ? ds : DN;
    on.forEach(function(d){ days[DN.indexOf(d)].blocks.push({s:s, name:name, time:time, min:''}); });
  });
  shortD.forEach(function(d){ var day = days[DN.indexOf(d)]; if (day.blocks.length > 1) day.blocks.pop(); });
  return {days:days, short:shortD};
}
function toMin(t){ var m = String(t || '').match(/(\d{1,2})(?::(\d{2}))?/); if (!m) return 9999; var h = +m[1]; if (h >= 1 && h <= 6) h += 12; return h * 60 + (+m[2] || 0); }
function applyParsed(days, typed){
  // Turn days of blocks into rows, specials rotation, shorter days and blocks on some days only.
  var blocks = [], byKey = {}, rot = {}, n = 0, specByTime = {};
  var shortHint = /early release|half day|short day|minimum day/i.test(typed || '');
  days = days.slice(0, 5);
  var early = [], low = String(typed || '').toLowerCase();
  var escRe = function(s){ return String(s).replace(/[.*+?^(){}|[\]\\$]/g, '\\$&'); };
  days.forEach(function(d, di){ (d.blocks || []).forEach(function(b){
    var dname = DN[di];
    var tmz = String(b.time == null ? '' : b.time).match(/(\d{1,2})(?::(\d{2}))?/); b.time = (tmz && +tmz[1] > 0) ? tmz[1] + ':' + (tmz[2] || '00') : '';
    if (/early release|half day|short day|minimum day/i.test(b.name || '')) { if (early.indexOf(dname) < 0) early.push(dname); return; }
    if (b.s !== 'specials' && BREAK_RE.test(b.name || '')) b.s = 'break';
    if (!b.time && b.name) { var tm2 = low.match(new RegExp(escRe(String(b.name).toLowerCase()) + '[^,.;\\n]*?(\\d{1,2}(?::\\d{2})?)')); if (tm2) b.time = /:/.test(tm2[1]) ? tm2[1] : tm2[1] + ':00'; }
    if (b.s === 'specials') {
      var tk = b.time || 'any', sb = specByTime[tk];
      if (!sb) {
        var count = Object.keys(specByTime).length, base = baseBlock('spec');
        sb = {id: count ? 'spec' + (count + 1) : 'spec', s:'specials', label: count ? 'Specials ' + (count + 1) : base.label, short: count ? 'Specials ' + (count + 1) : 'Specials', rot:true, bg:base.bg, ac:base.ac, time:b.time || '', min:b.min || ''};
        specByTime[tk] = sb; blocks.push(sb); rot[sb.id] = {};
      }
      var nm = b.name && !/^specials?$/i.test(b.name) ? b.name : 'Specials';
      rot[sb.id][dname] = rot[sb.id][dname] ? rot[sb.id][dname] + ' / ' + nm : nm;
      return;
    }
    var key = (b.s || 'custom') + '|' + String(b.name || '').toLowerCase();
    var nb = byKey[key];
    if (!nb) {
      var bid = sToId(b.s, b.name), base2 = bid ? baseBlock(bid) : null;
      if (base2 && !blocks.some(function(x){ return x.id === bid; })) nb = {id:bid, s:base2.s, label:base2.label, bg:base2.bg, ac:base2.ac};
      else { nb = newCustom(b.name || 'Block', n++); nb.s = b.s || 'custom'; if (b.name) nb.label = b.name.replace(/^\w/, function(c){ return c.toUpperCase(); }); }
      if (bid && base2 && b.name && b.name.toLowerCase() !== base2.label.toLowerCase() && !/^(reading|writing|math|phonics|spelling)$/i.test(b.name)) nb.label = b.name;
      nb.time = b.time || ''; nb.min = b.min || ''; nb.on = {};
      byKey[key] = nb; blocks.push(nb);
    }
    nb.on[dname] = 1;
  }); });
  var maxCount = Math.max.apply(null, days.map(function(d){ return (d.blocks || []).length; }).concat([0]));
  var shortDays = [], skip = {};
  blocks.forEach(function(b){
    if (!b.on) return;
    var on = Object.keys(b.on);
    if (on.length >= 5 || on.length === 0) { delete b.on; return; }
    var missing = DN.filter(function(d){ return !b.on[d]; });
    var allShort = missing.every(function(d){ var c = (days[DN.indexOf(d)] || {blocks:[]}).blocks.length; return c < maxCount; });
    if (shortHint && allShort && on.length >= 3) { missing.forEach(function(d){ if (shortDays.indexOf(d) < 0) shortDays.push(d); (skip[d] = skip[d] || []).push(b.id); }); }
    else b.days = DN.filter(function(d){ return b.on[d]; });
    delete b.on;
  });
  early.forEach(function(d){ if (shortDays.indexOf(d) < 0) shortDays.push(d); });
  var last = -1; blocks.forEach(function(b, i){ var m = b.time ? toMin(b.time) : 9999; if (m === 9999) m = last + 0.01 * (i + 1); else last = m; b._o = m; });
  blocks.sort(function(a, b){ return a._o - b._o; }); blocks.forEach(function(b){ delete b._o; });
  cfg.blocks = blocks; cfg.rot = rot; cfg.short = shortDays; cfg.shortSkip = skip; cfg.noDefault = true;
  var parts = blocks.map(function(b){
    var s = blockLabel(b) + (b.time ? ' at ' + b.time : '');
    if (b.rot) { var rd = DN.filter(function(d){ return rot[b.id][d]; }).map(function(d){ return FULL[d] + ' ' + rot[b.id][d]; }).join(', '); if (rd) s += ' (' + rd + ')'; }
    else if (b.days) s += ' (' + b.days.map(function(d){ return FULL[d]; }).join(', ') + ' only)';
    return s;
  });
  ui.parsed = 'I found ' + blocks.length + ' blocks: ' + parts.join('; ') + '.' + (shortDays.length ? ' Shorter day: ' + shortDays.map(function(d){ return FULL[d]; }).join(', ') + '.' : '');
}

/* ---------- UI state ---------- */
var ui = {step: cfg.setup ? 5 : ((ESS && !MULTI) ? 2 : 1), view: window.innerWidth < 700 ? 'day' : 'week', dayIdx: (function(){ var w = new Date().getDay(); return (w === 0 || w === 6) ? 0 : w - 1; })(), tray:false, save:false, fb:false, files:false, pick:null, pickQ:'', newOpen:false, typeOpen:false, edHelp:false, busy:'', msg:'', parsed:'', fbType:'Request a feature', fbSent:false, toast:''};
if (ui.step === 5) loadWeek();
var firstStep = (ESS && !MULTI) ? 2 : 1;

/* ---------- views ---------- */
var I = {
  check:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>',
  plus:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>',
  grip:'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M8 6h.01M8 12h.01M8 18h.01M16 6h.01M16 12h.01M16 18h.01"/></svg>',
  lock:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>',
  x:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
  left:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>',
  right:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>',
  down:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg>',
  chat:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
  share:'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12v7a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7M16 6l-4-4-4 4M12 2v13"/></svg>',
  book:'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg>',
  spark:'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/></svg>',
  pen:'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>',
  search:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>'
};
function planLine(){ return 'Grade ' + GRADE + ' · ' + (ESS ? 'ELA Essentials' : 'Benchmark Complete'); }
function edLabel(){ return (C.eds && C.eds[cfg.ed]) || ''; }
function summary(){
  if (CB()) {
    var a = cfg.combo[0], b = cfg.combo[1], ea = gradeIsEss(a), eb = gradeIsEss(b);
    var s = (!ea && !eb && unitFor(a) === unitFor(b)) ? 'Grades ' + a + ' and ' + b + ' · Unit ' + unitFor(a) : gLine(a).replace(' · ', ', ') + ' · ' + gLine(b).replace(' · ', ', ');
    return s + (!(ea && eb) && edLabel() ? ' · ' + edLabel() : '');
  }
  return ESS ? 'Grade ' + GRADE + ' · ELA Essentials' : 'Grade ' + GRADE + ' · Unit ' + cfg.unit + (edLabel() ? ' · ' + edLabel() : ''); }

function adminBar(){
  if (!C.admin) return '';
  var opt = function(v, l){ return '<button type="button" class="pv2-pill' + (AS === v ? ' on' : '') + '" data-act="as" data-v="' + v + '">' + l + '</button>'; };
  var gopts = ['1','2','3','4','5'].map(function(g){ return '<option value="' + g + '"' + (g === GRADE ? ' selected' : '') + '>Grade ' + g + '</option>'; }).join('');
  return '<div class="pv2-admin" role="region" aria-label="Admin preview">'
    + '<div class="pv2-admin-row"><strong>Admin preview.</strong> The new planner is on for teachers. <a href="?pv2=0">Show the old planner</a></div>'
    + '<div class="pv2-admin-row">Preview as ' + opt('complete', 'Benchmark Complete') + opt('essentials', 'ELA Essentials') + opt('trial', 'Free trial · Complete') + opt('trial_ess', 'Free trial · Essentials') + opt('combo', 'Two grades')
    + ' <label>Grade <select data-set="adminGrade">' + gopts + '</select></label>'
    + (AS === 'combo' ? ' <label>and Grade <select data-set="adminGrade2">' + ['1','2','3','4','5'].filter(function(g){ return g !== String(ss('mmpv2_grade') || C.grade || '2'); }).map(function(g){ return '<option value="' + g + '"' + (GRADES.indexOf(g) >= 0 ? ' selected' : '') + '>Grade ' + g + '</option>'; }).join('') + '</select></label> <label>on <select data-set="adminTier2"><option value="complete">Benchmark Complete</option><option value="essentials"' + (ss('mmpv2_tier2') === 'essentials' ? ' selected' : '') + '>ELA Essentials</option></select></label>' : '')
    + '</div>'
    + '<div class="pv2-admin-row"><label><input type="checkbox" data-set="sandbox"' + (SANDBOX ? ' checked' : '') + '> Practice copy (changes stay in this browser tab and never reach any account)</label>'
    + (SANDBOX ? ' <button type="button" class="pv2-link" data-act="sbclear">Empty the practice copy</button> · <label>Copy a teacher\'s saved weeks in (read only) <input type="text" data-set="peek" placeholder="email or user ID" style="width:200px"></label> <button type="button" class="pv2-pill" data-act="peek">Copy in</button>' : '')
    + '</div>' + (ui.adminMsg ? '<div class="pv2-admin-row"><em>' + esc(ui.adminMsg) + '</em></div>' : '') + '</div>';
}

function stepsBar(){
  var all = [[1,'What you teach'],[2,'Your day'],[3,'Order'],[4,'Fill your week']].filter(function(x){ return !(ESS && !MULTI && x[0] === 1); });
  return '<ol class="pv2-steps">' + all.map(function(x, i){
    var cls = ui.step === x[0] ? 'cur' : (ui.step > x[0] ? 'done' : 'todo');
    return '<li class="' + cls + '"' + (cls === 'cur' ? ' aria-current="step"' : '') + '>' + (cls === 'done' ? I.check : '<span class="n">' + (i + 1) + '</span>') + esc(x[1]) + '</li>';
  }).join('') + '</ol>';
}
function step1(){
  if (MULTI) return step1Multi();
  var units = ''; for (var u = 1; u <= 10; u++) units += '<button type="button" class="pv2-unit' + (cfg.unit === u ? ' on' : '') + '" data-act="unit" data-v="' + u + '" aria-pressed="' + (cfg.unit === u) + '">' + u + '</button>';
  var eds = Object.keys(C.eds || {}).map(function(k){ return '<button type="button" class="pv2-ed' + (cfg.ed === k ? ' on' : '') + '" data-act="ed" data-v="' + esc(k) + '" aria-pressed="' + (cfg.ed === k) + '">' + esc(C.eds[k]) + '</button>'; }).join('');
  return '<div class="pv2-stack"><div><h1 class="pv2-h1">What are you teaching?</h1><p class="pv2-sub">We\'ll match your files and ideas to this. You can change it any time.</p></div>'
   + '<div class="pv2-lockline"><span class="pv2-lockname">' + I.lock + esc(planLine()) + '</span><span>Set by your subscription. You can switch grades once a year in My Account.</span></div>'
   + '<div class="pv2-field"><div class="pv2-label">Unit you\'re on now <span>· you\'ll move to the next unit from your week page</span></div><div class="pv2-wrap">' + units + '</div></div>'
   + '<div class="pv2-field"><div class="pv2-labelrow"><div class="pv2-label">Your edition <span>· saved to your account, so you only pick it once</span></div><button type="button" class="pv2-link" data-act="edhelp" aria-expanded="' + ui.edHelp + '">Not sure which edition you have?</button></div>'
   + (ui.edHelp ? '<div class="pv2-note">Look at the cover or the first pages of your Benchmark Advance teacher\'s guide for the year and the state name (Florida editions say Florida). If it\'s still unclear, your literacy coach or school office will know. Picking the wrong one just means different files, and you can change it any time in Edit setup.</div>' : '')
   + '<div class="pv2-eds">' + eds + '</div></div></div>';
}
function step1Multi(){
  var cur = CB() ? cfg.combo.join(',') : GRADE;
  var pill = function(v, lab){ var on = v === cur; return '<button type="button" class="pv2-ed' + (on ? ' on' : '') + '" data-act="gpick" data-v="' + esc(v) + '" aria-pressed="' + on + '">' + esc(lab) + '</button>'; };
  var pills = GRADES.map(function(g){ return pill(g, 'Grade ' + g + ' only'); }).join('');
  for (var i = 0; i < GRADES.length; i++) for (var j = i + 1; j < GRADES.length; j++) pills += pill(GRADES[i] + ',' + GRADES[j], 'Grades ' + GRADES[i] + ' and ' + GRADES[j] + ' together');
  var unitRow = function(g, lab){ var u = CB() ? (+cfg.units[g] || 0) : cfg.unit, h = ''; for (var k = 1; k <= 10; k++) h += '<button type="button" class="pv2-unit' + (u === k ? ' on' : '') + '" data-act="unitg" data-g="' + g + '" data-v="' + k + '" aria-pressed="' + (u === k) + '">' + k + '</button>'; return '<div class="pv2-field"><div class="pv2-label">' + esc(lab) + ' <span>· you\'ll move to the next unit from your week page</span></div><div class="pv2-wrap">' + h + '</div></div>'; };
  var gs = CB() ? cfg.combo : [GRADE], units = gs.filter(function(g){ return !gradeIsEss(g); }).map(function(g){ return unitRow(g, CB() ? 'Grade ' + g + ' is on Unit' : 'Unit you\'re on now'); }).join('');
  var needEd = gs.some(function(g){ return !gradeIsEss(g); });
  var eds = Object.keys(C.eds || {}).map(function(k){ return '<button type="button" class="pv2-ed' + (cfg.ed === k ? ' on' : '') + '" data-act="ed" data-v="' + esc(k) + '" aria-pressed="' + (cfg.ed === k) + '">' + esc(C.eds[k]) + '</button>'; }).join('');
  var mine = SUBS.map(function(x){ return 'Grade ' + x.grade + ' (' + (x.tier === 'essentials' ? 'ELA Essentials' : 'Benchmark Complete') + ')'; }).join(' and ');
  return '<div class="pv2-stack"><div><h1 class="pv2-h1">What are you teaching?</h1><p class="pv2-sub">You have more than one grade, so you can plan one of them or put both in one week for a combo class.</p></div>'
   + '<div class="pv2-lockline"><span class="pv2-lockname">' + I.lock + esc(mine) + '</span><span>Set by your subscriptions. You can switch a grade once a year in My Account.</span></div>'
   + '<div class="pv2-field"><div class="pv2-label">Which grades are you planning for?</div><div class="pv2-eds">' + pills + '</div></div>'
   + (CB() ? '<p class="pv2-sub">Both grades share your daily schedule. Each resource in your week shows which grade it\'s for.</p>' : '')
   + units
   + (needEd ? '<div class="pv2-field"><div class="pv2-labelrow"><div class="pv2-label">Your edition <span>· saved to your account, so you only pick it once</span></div><button type="button" class="pv2-link" data-act="edhelp" aria-expanded="' + ui.edHelp + '">Not sure which edition you have?</button></div>'
     + (ui.edHelp ? '<div class="pv2-note">Look at the cover or the first pages of your Benchmark Advance teacher\'s guide for the year and the state name (Florida editions say Florida). If it\'s still unclear, your literacy coach or school office will know. Picking the wrong one just means different files, and you can change it any time in Edit setup.</div>' : '')
     + '<div class="pv2-eds">' + eds + '</div></div>' : '')
   + '</div>';
}
function pickGrades(v){
  var gs = String(v).split(',').filter(function(g){ return GRADES.indexOf(g) >= 0; });
  if (!gs.length) return;
  keepUnits(); cfg.units = cfg.units || {};
  if (gs.length === 2) {
    cfg.mode = 'combo'; cfg.combo = gs.sort(function(x, y){ return +x - +y; });
    cfg.combo.forEach(function(g){ if (!(+cfg.units[g] > 0)) cfg.units[g] = gradeIsEss(g) ? 1 : 0; });
    setGrade(cfg.combo[0]); cfg.grade = GRADE; cfg.unit = +cfg.units[GRADE] || 0;
  } else {
    cfg.mode = 'single'; setGrade(gs[0]); cfg.grade = GRADE; cfg.unit = +cfg.units[GRADE] || (ESS ? 1 : 0);
  }
  cfg.week = cfg.week || 1; files = {skip:{}}; ui.files = false;
}
function gSwitch(){
  if (!MULTI) return '';
  var pair = (cfg.combo && cfg.combo.length === 2 && cfg.combo.every(function(g){ return GRADES.indexOf(String(g)) >= 0; }) ? cfg.combo : GRADES.slice(0, 2)).join(','), cur = CB() ? cfg.combo.join(',') : GRADE;
  var opts = [[pair, 'Both grades']].concat(GRADES.map(function(g){ return [g, 'Grade ' + g]; }));
  return '<div class="pv2-gswitch" role="group" aria-label="Which grades to show">' + opts.map(function(o){ var on = o[0] === cur; return '<button type="button" class="pv2-pill' + (on ? ' on' : '') + '" data-act="gview" data-v="' + esc(o[0]) + '" aria-pressed="' + on + '">' + esc(o[1]) + '</button>'; }).join('') + '</div>';
}
function step2(){
  var chipOf = function(b){
    var on = cfg.blocks.some(function(x){ return x.id === b.id; });
    var lab = on ? blockLabel(cfg.blocks.filter(function(x){ return x.id === b.id; })[0]) : blockLabel(b);
    if (b.id === 'spec') lab = 'Specials (PE, Music, Art...)';
    return '<button type="button" class="pv2-chip' + (on ? ' on' : '') + '" data-act="chip" data-v="' + esc(b.id) + '" aria-pressed="' + on + '"><span class="pv2-chipname"><span class="pv2-dot" style="background:' + b.ac + '"></span>' + esc(lab) + '</span>' + (on ? I.check : I.plus) + '</button>';
  };
  var elaChips = ELA_PARTS.map(function(id){ return chipOf(baseBlock(id)); }).join('');
  var chips = BASE.filter(function(b){ return ELA_PARTS.indexOf(b.id) < 0; }).concat(cfg.blocks.filter(function(b){ return !baseBlock(b.id); })).map(chipOf).join('');
  return '<div class="pv2-stack"><div><h1 class="pv2-h1">What\'s in your day?</h1><p class="pv2-sub">Tap the blocks you teach. These become the rows of your week, and they stay saved for every week after.</p></div>'
   + '<div class="pv2-elabox"><div class="pv2-label">Your ELA block <span>· tap the parts you teach. On the next step you can give any part its own time.</span></div><div class="pv2-chips">' + elaChips + '</div></div>'
   + '<div class="pv2-label">Anything else in your day?</div><div class="pv2-chips">' + chips + '</div>'
   + '<div class="pv2-wrap"><button type="button" class="pv2-dash" data-act="newopen">+ Add your own block</button>'
   + (ui.newOpen ? newBlockForm() : '')
   + '<button type="button" class="pv2-link big" data-act="typeopen" aria-expanded="' + ui.typeOpen + '">Rather type your day like you\'d tell a friend?</button></div>'
   + (ui.typeOpen ? '<div class="pv2-soft"><label for="pv2-daytext" class="pv2-label">Your day, in your words</label><textarea id="pv2-daytext" rows="4" data-set="dayText" placeholder="Morning meeting 8 to 8:15, reading 8:15 to 9:45, small groups 30 minutes, writing after lunch, PE Tuesdays and Thursdays at 1. Early release Wednesday.">' + esc(ui.dayText || '') + '</textarea>'
      + '<div class="pv2-between"><span class="pv2-small">We\'ll turn this into your blocks, times and days. This doesn\'t use any of your AI plans.</span><button type="button" class="pv2-btn" data-act="build"' + (ui.busy === 'build' ? ' disabled' : '') + '>' + (ui.busy === 'build' ? 'Reading your day...' : 'Build my day from this') + '</button></div>'
      + (ui.msg ? '<div class="pv2-msg" role="status">' + esc(ui.msg) + '</div>' : '') + '</div>' : '')
   + '</div>';
}
function newBlockForm(){ return '<div class="pv2-newrow"><label for="pv2-newb" class="pv2-label">New block</label><input id="pv2-newb" type="text" data-set="newName" placeholder="PE, Recess, Library..." value="' + esc(ui.newName || '') + '"><button type="button" class="pv2-btn sm" data-act="addcustom">Add block</button><button type="button" class="pv2-link" data-act="newopen">Cancel</button></div>'; }
function step3(){
  var R = elaRows(), hasGroup = R.some(function(x){ return x.ela; });
  var loose = cfg.blocks.filter(function(b){ return isElaPart(b) && !b.ela; });
  var handle = function(i, lab){ return '<li class="pv2-item' + (R[i].ela ? ' ela' : '') + '" data-idx="' + i + '"><button type="button" class="pv2-handle" data-idx="' + i + '" aria-label="Move ' + esc(lab) + '. Drag, or press the up and down arrow keys.">' + I.grip + '</button>'; };
  var daysOf = function(b){ return b.days ? '<span class="pv2-small">' + b.days.map(function(d){ return FULL[d]; }).join(', ') + ' only · <button type="button" class="pv2-link" data-act="everyday" data-id="' + esc(b.id) + '">Make it every day</button></span>' : ''; };
  var rows = R.map(function(x, i){
    if (x.ela) {
      var parts = x.parts.map(function(b){ return '<li><span class="pv2-dot" style="background:' + b.ac + '"></span><span class="pv2-partname">' + esc(blockLabel(b)) + daysOf(b) + '</span><button type="button" class="pv2-link xs" data-act="elaout" data-id="' + esc(b.id) + '">Teach at another time</button><button type="button" class="pv2-iconbtn sm" data-act="rmblock" data-id="' + esc(b.id) + '" aria-label="Remove ' + esc(blockLabel(b)) + '">' + I.x + '</button></li>'; }).join('');
      var missing = ELA_PARTS.filter(function(id){ return !cfg.blocks.some(function(b){ return b.id === id; }); }).map(function(id){ return '<button type="button" class="pv2-pill" data-act="elaadd" data-v="' + id + '">+ ' + esc(baseBlock(id).label) + '</button>'; }).join('');
      return handle(i, 'ELA block') + '<span class="pv2-dot lg" style="background:#397E83"></span><div class="pv2-itemname">ELA block<span class="pv2-small">' + x.parts.length + (x.parts.length === 1 ? ' part' : ' parts') + ' taught together</span></div>'
        + '<label class="pv2-time">Time<input type="text" inputmode="numeric" data-set="elatime" value="' + esc(cfg.elaTime || '') + '"></label>'
        + '<ul class="pv2-parts">' + parts + '</ul>' + (missing ? '<div class="pv2-wrap pv2-partadd"><span class="pv2-small">Add a part:</span>' + missing + '</div>' : '') + '</li>';
    }
    var b = x.b, rotHtml = '';
    if (b.rot) {
      rotHtml = '<div class="pv2-rot"><span class="pv2-small">Same time slot, different thing each day, like Music or PE. Leave a day blank if it\'s free.</span><div class="pv2-rotgrid">' + DN.map(function(d){ return '<label>' + FULL[d] + '<input type="text" data-set="rot" data-id="' + esc(b.id) + '" data-day="' + d + '" value="' + esc((cfg.rot[b.id] || {})[d] || '') + '"></label>'; }).join('') + '</div></div>';
    }
    var inBtn = isElaPart(b) ? ' <button type="button" class="pv2-link xs" data-act="elain" data-id="' + esc(b.id) + '">' + (hasGroup ? 'Move into ELA block' : 'Start an ELA block with this') + '</button>' : '';
    return handle(i, blockLabel(b))
      + '<span class="pv2-dot lg" style="background:' + b.ac + '"></span><div class="pv2-itemname">' + esc(blockLabel(b)) + daysOf(b) + (inBtn ? '<span class="pv2-small">' + inBtn + '</span>' : '') + '</div>'
      + '<label class="pv2-time">Time<input type="text" inputmode="numeric" data-set="time" data-id="' + esc(b.id) + '" value="' + esc(b.time || '') + '"></label>'
      + '<button type="button" class="pv2-iconbtn sm" data-act="rmblock" data-id="' + esc(b.id) + '" aria-label="Remove ' + esc(blockLabel(b)) + '">' + I.x + '</button>' + rotHtml + '</li>';
  }).join('');
  var groupHint = (!hasGroup && loose.length >= 2) ? '<div class="pv2-note">Teach ' + loose.map(function(b){ return blockLabel(b); }).join(', ') + ' together? <button type="button" class="pv2-link" data-act="elagroup">Group them into one ELA block</button></div>' : '';
  var dayDiff = DN.map(function(d){ var on = cfg.short.indexOf(d) >= 0; return '<button type="button" class="pv2-daybtn' + (on ? ' on' : '') + '" data-act="short" data-v="' + d + '" aria-pressed="' + on + '">' + d + (on ? ' · shorter day' : '') + '</button>'; }).join('');
  var shortHtml = cfg.short.map(function(d){
    return '<div class="pv2-shortday"><span class="pv2-label">On ' + FULL[d] + ', which blocks don\'t happen?</span><div class="pv2-wrap">' + cfg.blocks.map(function(b){ var sk = (cfg.shortSkip[d] || []).indexOf(b.id) >= 0; return '<button type="button" class="pv2-skip' + (sk ? ' on' : '') + '" data-act="skip" data-day="' + d + '" data-id="' + esc(b.id) + '" aria-pressed="' + sk + '">' + esc(blockLabel(b)) + '</button>'; }).join('') + '</div></div>';
  }).join('');
  return '<div class="pv2-stack"><div><h1 class="pv2-h1">Put them in order</h1><p class="pv2-sub">Drag each block to where it falls in your day. Times are optional.</p></div>'
   + (ui.parsed ? '<div class="pv2-understood"><strong>Here\'s what I understood</strong><span>' + esc(ui.parsed) + '</span><span class="pv2-small">Anything off? Fix it below, or go back and edit what you typed.</span></div>' : '')
   + groupHint + '<ol class="pv2-order" id="pv2-order">' + rows + '</ol><div class="pv2-sr" aria-live="polite" id="pv2-live"></div>'
   + '<div class="pv2-wrap"><button type="button" class="pv2-dash" data-act="newopen">+ Add your own block</button>' + (ui.newOpen ? newBlockForm() : '') + '</div>'
   + '<div class="pv2-soft"><div class="pv2-label">Is any day different?</div><div class="pv2-wrap">' + dayDiff + '</div>' + shortHtml + '</div></div>';
}
function step4(){
  var aiOff = !C.ai || TRIAL;
  return '<div class="pv2-stack"><div><h1 class="pv2-h1">How do you want to fill this week?</h1><p class="pv2-sub">Pick one. You can always add or swap things on the week itself.</p></div>'
   + '<div class="pv2-fills">'
   + '<button type="button" class="pv2-fill rec" data-act="fill" data-v="library"><span class="pv2-ficon teal">' + I.book + '</span><span class="pv2-ftitle">Add my resources</span><span class="pv2-ftext">We drop this week\'s matching resources from your library into each block.</span><span class="pv2-tag teal">Free · recommended</span></button>'
   + '<button type="button" class="pv2-fill" data-act="fill" data-v="ai"' + (aiOff || (aiLeft <= 0) || ui.busy === 'ai' ? ' disabled' : '') + '><span class="pv2-ficon pink">' + I.spark + '</span><span class="pv2-ftitle">' + (ui.busy === 'ai' ? 'Planning your week...' : 'Plan it for me with AI') + '</span><span class="pv2-ftext">Adds your resources and writes short lesson notes for each block, ready to tweak.</span><span class="pv2-tag pink">' + (TRIAL ? 'Comes with your subscription after the trial' : (aiOff ? 'Taking a break right now' : (aiLeft <= 0 ? 'No AI plans left this month' : 'Uses 1 AI plan · ' + aiLeft + ' of ' + AI_LIMIT + ' left this month'))) + '</span></button>'
   + '<button type="button" class="pv2-fill" data-act="fill" data-v="none"><span class="pv2-ficon grey">' + I.pen + '</span><span class="pv2-ftitle">I\'ll add things myself</span><span class="pv2-ftext">Start with an empty week built from your blocks.</span></button>'
   + '</div>' + (ui.msg ? '<div class="pv2-msg" role="status">' + esc(ui.msg) + '</div>' : '') + '</div>';
}
function hasEd(){ return (CB() ? cfg.combo.every(gradeIsEss) : ESS) || !Object.keys(C.eds || {}).length || !!(C.eds || {})[cfg.ed]; }
function needPick(){ if (ui.step !== 1) return false; if (CB()) return cfg.combo.some(function(g){ return !(unitFor(g) > 0); }) || !hasEd(); return !(+cfg.unit > 0) || !hasEd(); }
function edNeedHtml(){
  if (hasEd()) return '';
  return '<div class="pv2-note"><strong>Which edition do you teach?</strong> Pick it once so the right files show up in your week.<div class="pv2-eds" style="margin-top:10px">' + Object.keys(C.eds).map(function(k){ return '<button type="button" class="pv2-ed" data-act="edfix" data-v="' + esc(k) + '">' + esc(C.eds[k]) + '</button>'; }).join('') + '</div></div>';
}
function setupView(){
  var body = ui.step === 1 ? step1() : ui.step === 2 ? step2() : ui.step === 3 ? step3() : step4();
  var canBack = ui.step > firstStep;
  var nextDisabled = ((ui.step === 2 || ui.step === 3) && !cfg.blocks.length) || needPick();
  return '<div class="pv2-card">' + stepsBar() + body + (needPick() ? '<p class="pv2-sub" role="status">' + (CB() ? 'Pick a unit for each grade and your edition, then press Next.' : 'Pick your unit and your edition, then press Next.') + '</p>' : '') + '<div class="pv2-nav">'
    + (canBack ? '<button type="button" class="pv2-link big" data-act="back">‹ Back</button>' : (cfg.setup ? '<button type="button" class="pv2-link big" data-act="toweek">‹ Back to my week</button>' : '<span></span>'))
    + (ui.step < 4 ? '<button type="button" class="pv2-btn lg" data-act="next"' + (nextDisabled ? ' disabled' : '') + '>' + (ui.step === 3 ? 'Save my day' : 'Next') + '</button>' : '')
    + '</div></div>';
}

function weekOfLabel(){ var d = parseIso(plan.weekOf) || mondayOf(new Date()); return 'Week of ' + MONTHS[d.getMonth()] + ' ' + d.getDate(); }
function chipHtml(di, bid, x, idx){
  return asGrade(chipG(x), function(){
  var title = x.id ? titleOf(x.id) : x.x, link = x.id ? urlOf(x.id) : (x.url || ''), tt = trialTag(x.id);
  return '<span class="pv2-res' + (tt ? ' trial' : '') + '">' + '<span>' + gTagHtml(x) + (link ? '<a href="' + esc(link) + '" target="_blank" rel="noopener">' + esc(title) + '</a>' : esc(title)) + (tt ? '<span class="pv2-trialtag">' + esc(tt) + '</span>' : '') + '</span><button type="button" class="pv2-rm" data-act="rmchip" data-di="' + di + '" data-id="' + esc(bid) + '" data-i="' + idx + '" aria-label="Remove ' + esc(title) + '">' + I.x + '</button></span>';
  });
}
function cellInner(di, b, inEla){
  var st = cellState(di, b), d = DN[di];
  if (b.s === 'break' && st === 'on') return '<div class="pv2-muted">' + esc(blockLabel(b)) + '</div>';
  if (st === 'off') return '<div class="pv2-muted b">No school</div>';
  if (st === 'nottoday') return '<div class="pv2-muted">Not today</div>';
  if (st === 'short') return '<div class="pv2-muted">Shorter day</div>';
  var c = cellOf(di, b), h = '';
  if (b.rot) { var v = (cfg.rot[b.id] || {})[d]; h += v ? '<div class="pv2-rotlabel">' + esc(v) + '</div>' : '<div class="pv2-muted">Free slot</div>'; }
  (c.chips || []).forEach(function(x, i){ h += chipHtml(di, b.id, x, i); });
  if (c.note) h += '<div class="pv2-lesson"><span>Teaching note</span><div>' + esc(c.note) + '</div><button type="button" class="pv2-link xs" data-act="editnote" data-di="' + di + '" data-id="' + esc(b.id) + '">Edit</button></div>';
  if (!b.rot && !inEla && !(c.chips || []).length && !c.note) h += '<div class="pv2-own">Your own lesson</div>';
  h += '<button type="button" class="pv2-add" data-act="openpick" data-di="' + di + '" data-id="' + esc(b.id) + '" aria-label="Add to ' + esc(blockLabel(b)) + ', ' + FULL[d] + '">+ Add</button>';
  return h;
}
function cellText(di, b){
  var st = cellState(di, b), d = DN[di];
  if (st === 'off') return 'No school'; if (st === 'nottoday') return 'Not today'; if (st === 'short') return 'Shorter day';
  if (b.s === 'break') return blockLabel(b);
  var c = cellOf(di, b), parts = [];
  if (b.rot) parts.push((cfg.rot[b.id] || {})[d] || 'Free slot');
  (c.chips || []).forEach(function(x){ parts.push(x.id ? (gTag(x) ? gTag(x) + ': ' : '') + chipTitle(x) : x.x); });
  if (c.note) parts.push('Note: ' + c.note);
  return parts.join('; ') || (b.rot ? '' : 'Your own lesson');
}
function extrasFor(di){ return plan.extras[di] || []; }
function elaCell(di, parts){
  if (plan.off[di]) return '<div class="pv2-muted b">No school</div>';
  var on = parts.filter(function(b){ return cellState(di, b) === 'on'; });
  if (!on.length) return '<div class="pv2-muted">' + (cfg.short.indexOf(DN[di]) >= 0 ? 'Shorter day' : 'Not today') + '</div>';
  return on.map(function(b){ return '<div class="pv2-part" style="background:' + b.bg + ';border-left-color:' + b.ac + '"><div class="pv2-partname">' + esc(blockLabel(b)) + '</div>' + cellInner(di, b, true) + '</div>'; }).join('');
}
function weekGrid(){
  var head = '<div class="pv2-grow head"><span></span>' + DN.map(function(d, di){
    var off = !!plan.off[di], note = off ? 'Day off' : (cfg.short.indexOf(d) >= 0 ? 'Shorter day' : '');
    return '<div class="pv2-dayhead' + (off ? ' off' : '') + '">' + FULL[d] + '<span>' + note + '</span><button type="button" class="pv2-link xs" data-act="dayoff" data-di="' + di + '">' + (off ? 'Undo day off' : 'Mark day off') + '</button></div>';
  }).join('') + '</div>';
  var rows = elaRows().map(function(x){
    if (x.ela) return '<div class="pv2-grow"><div class="pv2-rowname"><span class="pv2-bar" style="background:#397E83"></span><div>ELA block<span>' + esc(cfg.elaTime || '') + '</span></div></div>'
      + DN.map(function(d, di){ return '<div class="pv2-cell ela' + (plan.off[di] ? ' dim' : '') + '">' + elaCell(di, x.parts) + '</div>'; }).join('') + '</div>';
    var b = x.b;
    return '<div class="pv2-grow"><div class="pv2-rowname"><span class="pv2-bar" style="background:' + b.ac + '"></span><div>' + esc(blockLabel(b)) + '<span>' + esc((b.time || '') + (b.days ? (b.time ? ' · ' : '') + b.days.join(', ') : '')) + '</span></div></div>'
      + DN.map(function(d, di){ var st = cellState(di, b); return '<div class="pv2-cell' + (st !== 'on' ? ' dim' : '') + '" style="background:' + (st === 'on' ? b.bg : '#F4F7F7') + '">' + cellInner(di, b) + '</div>'; }).join('') + '</div>';
  }).join('');
  var hasExtra = DN.some(function(d, di){ return extrasFor(di).length; });
  var extra = hasExtra ? '<div class="pv2-grow"><div class="pv2-rowname"><span class="pv2-bar" style="background:#E07A9A"></span><div>Extras<span>From Ideas</span></div></div>' + DN.map(function(d, di){ return '<div class="pv2-cell extra">' + extrasFor(di).map(function(x, i){ return '<span class="pv2-res pink">' + exWrap(x, x.id ? '<a href="' + esc(chipUrl(x)) + '" target="_blank" rel="noopener">' + esc(chipTitle(x)) + '</a>' : (x.url ? '<a href="' + esc(x.url) + '" target="_blank" rel="noopener">' + esc(x.x) + '</a>' : esc(x.x))) + '<button type="button" class="pv2-rm" data-act="rmextra" data-di="' + di + '" data-i="' + i + '" aria-label="Remove">' + I.x + '</button></span>'; }).join('') + '</div>'; }).join('') + '</div>' : '';
  return '<div class="pv2-gridwrap"><div class="pv2-grid">' + head + rows + extra + '</div></div>';
}
function dayView(){
  var di = ui.dayIdx;
  var tabs = '<div class="pv2-tabs" role="tablist">' + DN.map(function(d, i){ return '<button type="button" role="tab" aria-selected="' + (i === di) + '" class="' + (i === di ? 'on' : '') + '" data-act="daytab" data-v="' + i + '">' + d + '</button>'; }).join('') + '</div>';
  var off = !!plan.off[di];
  var cards = elaRows().map(function(x){ if (x.ela) return '<div class="pv2-dcard ela"><div class="pv2-between"><strong>ELA block</strong><span class="pv2-small">' + esc(cfg.elaTime || '') + '</span></div>' + elaCell(di, x.parts) + '</div>'; var b = x.b, st = cellState(di, b); return '<div class="pv2-dcard" style="background:' + (st === 'on' ? b.bg : '#F4F7F7') + '"><div class="pv2-between"><strong>' + esc(blockLabel(b)) + '</strong><span class="pv2-small">' + esc(b.time || '') + '</span></div>' + cellInner(di, b) + '</div>'; }).join('');
  var ex = extrasFor(di).length ? '<div class="pv2-dcard extra"><strong>Extras</strong>' + extrasFor(di).map(function(x, i){ return '<span class="pv2-res pink">' + exWrap(x, esc(x.id ? chipTitle(x) : x.x)) + '<button type="button" class="pv2-rm" data-act="rmextra" data-di="' + di + '" data-i="' + i + '" aria-label="Remove">' + I.x + '</button></span>'; }).join('') + '</div>' : '';
  return '<div class="pv2-phone">' + tabs + '<div class="pv2-between"><div class="pv2-h3">' + FULL[DN[di]] + (off ? ' · No school' : (cfg.short.indexOf(DN[di]) >= 0 ? ' · Shorter day' : '')) + '</div><button type="button" class="pv2-link xs" data-act="dayoff" data-di="' + di + '">' + (off ? 'Undo day off' : 'Mark day off') + '</button></div>' + cards + ex + '</div>';
}
function ideas(){
  var inWeek = {};
  plan.days.forEach(function(d){ (d.blocks || []).forEach(function(c){ (c.chips || []).forEach(function(x){ if (x.id) inWeek[x.id] = 1; }); }); });
  Object.keys(plan.extras).forEach(function(k){ (plan.extras[k] || []).forEach(function(x){ if (x.id) inWeek[x.id] = 1; }); });
  var rank = {prep:0, season:1, project:2, writing:3, small:4, word:5, reading:6, math:7, other:8};
  var SEAS = [['new year','winter','january','snow','penguin','mlk'],['valentine','winter','february','groundhog','presidents','black history'],['march','spring','st. patrick','leprechaun','dr. seuss','read across'],['april','spring','earth day','easter','poetry'],['may','spring','mother','memorial','end of year','end of the year','summer'],['june','summer','end of year','end of the year','father'],['july','summer'],['august','back to school','first day','summer'],['september','back to school','first day','fall','autumn','apple','hispanic'],['october','fall','autumn','halloween','pumpkin','spider','bat','fire safety'],['november','thanksgiving','thanks','fall','autumn','turkey','harvest','veteran'],['december','winter','holiday','christmas','gingerbread','hanukkah','snow','reindeer']][new Date().getMonth()];
  function inSeason(r){ var t = String(r.t || '').toLowerCase(); return SEAS.some(function(w){ return t.indexOf(w) >= 0; }); }
  var list = catalog().filter(function(r){ var f = flowOf(r); return !inWeek[r.id] && !r.base && f.r === 'idea' && (!f.seas || inSeason(r)); });
  var sOf = function(r){ return flowOf(r).s || r.s; };
  var rank2 = {season:0, small:1, word:2, writing:3, project:4, reading:5, math:6};
  list.sort(function(a, b){ return (rank2[sOf(a)] === undefined ? 9 : rank2[sOf(a)]) - (rank2[sOf(b)] === undefined ? 9 : rank2[sOf(b)]) || String(a.t).localeCompare(String(b.t)); });
  var seenT2 = {}; list = list.filter(function(r){ if (seenT2[r.t]) return false; seenT2[r.t] = 1; return true; });
  var seed = (parseInt(GRADE, 10) || 0) * 7 + (+cfg.unit || 1) * 3 + (+cfg.week || 1);
  var inUnit = {}; (((rawCatalog().units || {})[cfg.unit]) || []).forEach(function(r){ inUnit[r.id] = 1; });
  var bySub = {}, subs = [];
  list.forEach(function(r){ var k = sOf(r); if (!bySub[k]) { bySub[k] = []; subs.push(k); } bySub[k].push(r); });
  var picked = [];
  subs.forEach(function(k){ if (picked.length >= 4) return; var arr = bySub[k], pref = arr.filter(function(r){ return inUnit[r.id]; }), from = pref.length ? pref : arr; picked.push(from[seed % from.length]); });
  for (var rr = 0; picked.length < 4 && rr < list.length; rr++) { var cand = list[(rr + seed) % list.length]; if (picked.indexOf(cand) < 0) picked.push(cand); }
  var WHY = {season:'Something timely to slot in when you have a few spare minutes.', project:'Hands-on work for science or social studies time.', writing:'A writing prompt that fits this time of year.', small:'Ready for your small groups.', word:'Quick word work practice.', reading:'More reading practice.', math:'Ready-to-go math you can pull any day.', other:'Another resource in your plan.'};
  var TAG = {season:'Seasonal', project:'Projects', writing:'Writing', small:'Small groups', word:'Word work', reading:'Reading', math:'Math', other:'More'};
  var out = picked.map(function(r, i){ var f = flowOf(r), k = sOf(r); return {id:r.id, tag:TAG[k] || 'More', title:r.t, why:f.why || WHY[k] || WHY.other, di:i % 5}; });
  if (C.centersUrl) out.push({cb:true, tag:'Small groups', title:'Differentiated Center Builder', why:'Print one center at three levels of support.', di:2});
  return out;
}
function ideasHtml(){
  var list, label;
  if (CB()) {
    list = [];
    cfg.combo.forEach(function(g){ asGrade(g, function(){ ideas().filter(function(it){ return !it.cb; }).slice(0, 2).forEach(function(it){ it.g = g; list.push(it); }); }); });
    list.forEach(function(it, i){ it.di = i % 5; });
    if (C.centersUrl) list.push({cb:true, tag:'Small groups', title:'Differentiated Center Builder', why:'Print one center at three levels of support.', di:list.length % 5});
    label = cfg.combo.map(function(g){ return gLine(g).replace(' · ', ', '); }).join(' and ');
  } else { list = ideas(); label = ESS ? 'Grade ' + GRADE : 'Grade ' + GRADE + ', Unit ' + cfg.unit; }
  if (!list.length) return '';
  return '<section class="pv2-ideas" aria-labelledby="pv2-ideas-h"><div class="pv2-between"><h2 id="pv2-ideas-h" class="pv2-h2">Ideas for this week</h2><span class="pv2-small">Picked for ' + esc(label) + '</span></div><div class="pv2-ideagrid">'
   + list.map(function(it){ return '<div class="pv2-idea"><span class="pv2-ideatag">' + esc(it.tag) + (it.g ? ' · Grade ' + esc(it.g) : '') + '</span><div class="pv2-ideatitle">' + esc(it.title) + '</div><div class="pv2-small">' + esc(it.why) + '</div>'
     + '<button type="button" class="pv2-btn ghost sm" data-act="addidea" data-v="' + (it.cb ? 'cb' : it.id) + '"' + (it.g ? ' data-g="' + esc(it.g) + '"' : '') + ' data-di="' + it.di + '">Add to ' + FULL[DN[it.di]] + '</button></div>'; }).join('') + '</div></section>';
}
function weekFill(){ var ai = false, lib = false; plan.days.forEach(function(d){ (d.blocks || []).forEach(function(c){ if (c.aiNote) ai = true; (c.chips || []).forEach(function(x){ if (x.a) lib = true; }); }); }); return ai ? 'ai' : (lib ? 'library' : 'none'); }
function fillBanner(){
  var fk = weekFill();
  var t = fk === 'ai' ? 'Planned with AI' : (fk === 'library' ? 'Filled from your library' : 'Your own week');
  var s = fk === 'ai' ? ('Your resources plus a short teaching note in every block. Used 1 AI plan.' + (ESS ? ' The notes are written by AI from the resources placed here.' : ' The notes are written by AI from the resources placed here, not from Benchmark\'s lesson plans.')) : (fk === 'library' ? 'This week\'s matching resources are in each block. Teaching notes are blank for you to fill in.' : 'Every block is empty and ready for you.');
  return '<div class="pv2-banner ' + fk + '"><div><strong>' + t + '</strong><span>' + esc(s) + ' Anything you added yourself stays put if you switch.</span></div><button type="button" class="pv2-btn ghost sm" data-act="refill">‹ Choose a different way to fill</button></div>';
}
function stripItems(role){
  var raw = rawCatalog(), items = [], seen = {}, src = ESS ? autoCat() : ((raw.units || {})[cfg.unit] || []);
  src.forEach(function(r){ var f = flowOf(r); if (!allowed(r) || seen[r.base || r.t] || f.r !== role || (f.wk1 && cfg.week !== 1)) return; seen[r.base || r.t] = 1; items.push(r); });
  if (ESS && role === 'prep') items = [];
  return items.sort(function(a, b){ return (flowOf(a).o || 9) - (flowOf(b).o || 9); });
}
function prepAll(){ return CB() ? cfg.combo.map(function(g){ return asGrade(g, function(){ return prepHtml('Grade ' + g); }); }).join('') : prepHtml(); }
function prepHtml(gl){
  var items = stripItems('prep'), ctr = stripItems('center');
  var pre = (!ESS && +cfg.unit === 1 && +cfg.week === 1) ? catalog().filter(function(r){ return flowOf(r).r === 'pre1'; })[0] : null;
  var both = wwHas('pam') && wwHas('hand'), pick = wwPick();
  if (!items.length && !ctr.length && !pre && !both) return '';
  var chip = function(r){ var l = urlOf(r.id), tt = titleOf(r.id), tg = trialTag(r.id); return '<span class="pv2-res' + (tg ? ' trial' : '') + '"><span>' + (l ? '<a href="' + esc(l) + '" target="_blank" rel="noopener">' + esc(tt) + '</a>' : esc(tt)) + (tg ? '<span class="pv2-trialtag">' + esc(tg) + '</span>' : '') + '</span></span>'; };
  var wwBtn = function(k, lab){ return '<button type="button" class="pv2-pill' + (pick === k ? ' strong' : '') + '" data-act="ww" data-g="' + GRADE + '" data-v="' + k + '" aria-pressed="' + (pick === k) + '">' + lab + '</button>'; };
  return '<section class="pv2-prep" aria-label="Set up this week' + (gl ? ', ' + esc(gl) : '') + '"><div class="pv2-cap">Set up this week' + (gl ? ' · ' + esc(gl) : '') + '</div>'
    + (items.length ? '<span class="pv2-small"><strong>Prep</strong> · teacher tools, not lessons</span><div class="pv2-wrap">' + items.map(chip).join('') + '</div>' : '')
    + (ctr.length ? '<span class="pv2-small"><strong>Independent reading center</strong> · students answer the bookmark questions whenever they visit the center this week</span><div class="pv2-wrap">' + ctr.map(chip).join('') + '</div>' : '')
    + (both ? '<span class="pv2-small"><strong>Word work</strong> · most teachers use one or the other, pick yours</span><div class="pv2-wrap">' + wwBtn('pam', wwTitle('pam')) + wwBtn('hand', wwTitle('hand')) + '</div>' : '')
    + (pre ? '<div class="pv2-small">Still in your first 15 days of school? <a href="' + esc(urlOf(pre.id)) + '" target="_blank" rel="noopener">Foundations and Routines Slides</a> come before Unit 1.</div>' : '') + '</section>';
}
function trialHtml(){
  if (!TL) return '';
  var t = TL.left > 0 ? 'Free trial: you can open ' + TL.left + ' more file' + (TL.left === 1 ? '' : 's') + ' today' + (TL.next ? ', and more open ' + TL.next : '') + '.' : 'Free trial: that\'s all your files for today. More open ' + (TL.next || 'tomorrow') + '.';
  return '<div class="pv2-note trial"><strong>' + esc(t) + '</strong> The whole plan is shown so you can see how the week fits together. Files you have not opened yet are marked.</div>';
}
function nuGrades(){ if (!CB()) return [GRADE]; var cg = cfg.combo.filter(function(g){ return !gradeIsEss(g); }); return ui.nuAsk === 'all' ? cg : cg.filter(function(g){ return g === ui.nuAsk; }); }
function weekPage(){
  var atEnd = cfg.week >= 3, nextUnit = '';
  if (CB()) {
    var cg = cfg.combo.filter(function(g){ return !gradeIsEss(g) && unitFor(g) < 10; });
    var nuBtn = function(g, lab){ return '<button type="button" class="pv2-pill' + (atEnd ? ' strong' : '') + '" data-act="nextunit" data-g="' + g + '">' + esc(lab) + ' ›</button>'; };
    if (cg.length === 2 && unitFor(cg[0]) === unitFor(cg[1])) nextUnit = nuBtn('all', 'Ready for Unit ' + (unitFor(cg[0]) + 1) + '?');
    else nextUnit = cg.map(function(g){ return nuBtn(g, 'Grade ' + g + ': ready for Unit ' + (unitFor(g) + 1) + '?'); }).join('');
  } else nextUnit = !ESS && cfg.unit < 10 ? '<button type="button" class="pv2-pill' + (atEnd ? ' strong' : '') + '" data-act="nextunit">Ready for Unit ' + (cfg.unit + 1) + '? ›</button>' : '';
  var offer = MULTI && !CB() && !cfg.comboAsked && !LOST ? '<div class="pv2-note"><strong>You have ' + GRADES.slice(0, 2).map(function(g){ return 'Grade ' + g; }).join(' and ') + '.</strong> Want to plan them together in one week? <button type="button" class="pv2-link" data-act="comboyes">Plan them together</button> · <button type="button" class="pv2-link" data-act="combono">Not now</button></div>' : '';
  var lost = LOST ? '<div class="pv2-note">' + esc(LOST) + '</div>' : '';
  var tryNew = cfg.fromOld && !cfg.triedNew ? '<div class="pv2-note"><strong>Your planner got a refresh.</strong> All your saved weeks are right here. Want to set up your day the new way? <button type="button" class="pv2-link" data-act="trynew">Try the new setup</button> · <button type="button" class="pv2-link" data-act="hidetry">No thanks</button></div>' : '';
  return '<div class="pv2-stack">' + lost + offer + tryNew
   + '<div class="pv2-weekhead"><div><div class="pv2-wrap"><button type="button" class="pv2-iconbtn" data-act="prevweek" aria-label="Last week">' + I.left + '</button><h1 class="pv2-h1 wk">' + weekOfLabel() + '</h1><button type="button" class="pv2-iconbtn" data-act="nextweek" aria-label="Next week">' + I.right + '</button></div>'
   + '<div class="pv2-planline">' + esc(summary()) + ((CB() ? cfg.combo.every(gradeIsEss) : ESS) ? '' : ' · Week ' + cfg.week) + (TRIAL ? ' · Free trial' : '') + ' · <button type="button" class="pv2-link" data-act="editsetup">Edit setup</button> ' + nextUnit + '</div></div>'
   + gSwitch()
   + (ui.nuAsk && CB() ? (function(){ var cur = parseIso(plan.weekOf) || mondayOf(new Date()), nd = new Date(cur); if (!weekIsEmpty()) nd.setDate(nd.getDate() + 7); var gs = nuGrades(); if (!gs.length) return ''; var nu = unitFor(gs[0]) + 1, who = gs.length === 2 ? 'both grades' : 'Grade ' + gs[0]; return '<div class="pv2-note pv2-nuask"><strong>Move ' + who + ' on to Unit ' + nu + '?</strong> Week 1 would start the week of ' + MONTHS[nd.getMonth()] + ' ' + nd.getDate() + '. Your earlier weeks stay saved, and the arrows take you back any time.<div class="pv2-wrap"><button type="button" class="pv2-btn sm" data-act="nuyes">Yes, start Unit ' + nu + '</button><button type="button" class="pv2-link" data-act="nextunit">Not yet</button></div></div>'; })() : '')
   + (ui.nuAsk && !CB() ? (function(){ var cur = parseIso(plan.weekOf) || mondayOf(new Date()), nd = new Date(cur); if (!weekIsEmpty()) nd.setDate(nd.getDate() + 7); var nu = cfg.unit + 1; return '<div class="pv2-note pv2-nuask"><strong>Move on to Unit ' + nu + '?</strong> Unit ' + nu + ', Week 1 would start the week of ' + MONTHS[nd.getMonth()] + ' ' + nd.getDate() + '. Your Unit ' + cfg.unit + ' weeks stay saved, and the arrows take you back any time.<div class="pv2-wrap"><button type="button" class="pv2-btn sm" data-act="nuyes">Yes, start Unit ' + nu + '</button><button type="button" class="pv2-link" data-act="nextunit">Not yet</button></div></div>'; })() : '')
   + '<div class="pv2-tools"><button type="button" class="pv2-btn" data-act="files" aria-expanded="' + ui.files + '">' + I.down + 'Open this week\'s files</button><button type="button" class="pv2-btn ghost" data-act="fb" aria-expanded="' + ui.fb + '">' + I.chat + 'Feedback</button><button type="button" class="pv2-iconbtn lg" data-act="save" aria-label="Save or share" aria-expanded="' + ui.save + '">' + I.share + '</button>'
   + (ui.save ? saveMenu() : '') + '</div></div>'
   + trayHtml() + (ui.fb ? fbHtml() : '') + (ui.files ? filesHtml() : '') + edNeedHtml() + (weekIsEmpty() ? '' : fillBanner()) + trialHtml() + prepAll()
   + (weekIsEmpty() ? '<div class="pv2-empty"><div>This week is empty. Want a head start?</div><div class="pv2-wrap"><button type="button" class="pv2-btn sm" data-act="fill" data-v="library">Add my resources</button>' + (C.ai && aiLeft > 0 && !TRIAL ? '<button type="button" class="pv2-btn ghost sm" data-act="fill" data-v="ai">Plan it for me with AI</button>' : '') + '</div></div>' : '')
   + (ui.msg ? '<div class="pv2-msg" role="status">' + esc(ui.msg) + '</div>' : '')
   + '<div class="pv2-viewsw"><span class="pv2-small">View</span><button type="button" class="pv2-pill' + (ui.view === 'week' ? ' on' : '') + '" data-act="view" data-v="week" aria-pressed="' + (ui.view === 'week') + '">Week</button><button type="button" class="pv2-pill' + (ui.view === 'day' ? ' on' : '') + '" data-act="view" data-v="day" aria-pressed="' + (ui.view === 'day') + '">One day (phone view)</button></div>'
   + (ui.view === 'day' ? dayView() : weekGrid()) + ideasHtml() + '</div>' + (ui.pick ? pickHtml() : '') + (ui.toast ? '<div class="pv2-toast" role="status">' + esc(ui.toast) + '</div>' : '');
}
function saveMenu(){
  var it = function(a, l, cls){ return '<button type="button" role="menuitem" class="' + (cls || '') + '" data-act="' + a + '">' + l + '</button>'; };
  return '<div class="pv2-menu" role="menu"><div class="pv2-menuhead">Save or share</div>' + it('print', 'Print or save as PDF') + it('csv', 'Google Sheets or Excel') + it('copydocs', 'Copy for Google Docs') + it('backup', 'Save a backup file') + it('restore', 'Open a backup file') + it('startover', 'Start this week over', 'danger') + '</div>';
}
function trayHtml(){
  return '<div class="pv2-tray"><button type="button" class="pv2-trayhead" data-act="tray" aria-expanded="' + ui.tray + '"><span>My blocks <span class="pv2-small">· the rows of your week</span></span><span class="pv2-teal">' + (ui.tray ? 'Hide' : 'Show') + '</span></button>'
   + (ui.tray ? '<div class="pv2-wrap">' + cfg.blocks.map(function(b){ return '<span class="pv2-traychip" style="background:' + b.bg + '"><span class="pv2-dot" style="background:' + b.ac + '"></span>' + esc(blockLabel(b)) + '</span>'; }).join('') + '<button type="button" class="pv2-dash sm" data-act="newopen">+ New block</button><button type="button" class="pv2-link" data-act="reorder">Change the order</button>' + (ui.newOpen ? newBlockForm() : '') + '</div>' : '') + '</div>';
}
function fbHtml(){
  var types = ['Request a feature','Something isn\'t working','Request a resource','Other'];
  return '<div class="pv2-panel pink"><div class="pv2-between top"><div><h2 class="pv2-h2">Help me make this better</h2><span class="pv2-small">Ask for a feature, tell me what\'s not working, or request a resource. It comes straight to me. · Toluca</span></div><button type="button" class="pv2-iconbtn" data-act="fb" aria-label="Close feedback">' + I.x + '</button></div>'
   + (ui.fbSent ? '<div class="pv2-done">Thank you! Your note is on its way to me, and I read every one.</div>'
   : '<div class="pv2-wrap" role="radiogroup" aria-label="What kind of note">' + types.map(function(t){ return '<button type="button" role="radio" aria-checked="' + (ui.fbType === t) + '" class="pv2-daybtn' + (ui.fbType === t ? ' on' : '') + '" data-act="fbtype" data-v="' + esc(t) + '">' + esc(t) + '</button>'; }).join('') + '</div>'
     + '<label for="pv2-fbtext" class="pv2-label">What would help?</label><textarea id="pv2-fbtext" rows="4" data-set="fbText" placeholder="I wish the planner could...">' + esc(ui.fbText || '') + '</textarea>'
     + '<input type="text" class="pv2-hp" tabindex="-1" autocomplete="off" aria-hidden="true" data-set="fbHp" name="website">'
     + '<div class="pv2-between"><span class="pv2-small">I\'ll reply to the email on your account. Your grade and this page are included so I can help faster.</span><button type="button" class="pv2-btn" data-act="sendfb"' + (ui.busy === 'fb' ? ' disabled' : '') + '>' + (ui.busy === 'fb' ? 'Sending...' : 'Send to Toluca') + '</button></div>'
     + (ui.fbErr ? '<div class="pv2-msg err" role="alert">' + esc(ui.fbErr) + '</div>' : '')) + '</div>';
}
function pickHtml(){
  var p = ui.pick;
  return asGrade(CB() ? (p.g || cfg.combo[0]) : GRADE, function(){ return pickHtmlG(p); });
}
function pickHtmlG(p){
  var b = cfg.blocks.filter(function(x){ return x.id === p.id; })[0];
  if (!b) return '';
  var q = (ui.pickQ || '').toLowerCase().trim();
  var match = function(r){ return !q || String(r.t).toLowerCase().indexOf(q) >= 0 || String(SUBJ_LABEL[r.s] || '').toLowerCase().indexOf(q) >= 0; };
  var cat = catalog().filter(match);
  var sug = cat.filter(function(r){ return fitsBlock(b, r); });
  var groups = {}; cat.filter(function(r){ return sug.indexOf(r) < 0; }).forEach(function(r){ var g = SUBJ_LABEL[r.s] || SUBJ_LABEL.other; (groups[g] = groups[g] || []).push(r); });
  var item = function(r){ return '<button type="button" class="pv2-pickitem" data-act="pickres" data-v="' + r.id + '"><span><strong>' + esc(r.t) + '</strong><span class="pv2-small">' + esc(SUBJ_LABEL[r.s] || '') + '</span></span><span class="pv2-teal">+ Add</span></button>'; };
  var html = '';
  if (sug.length) html += '<div class="pv2-pickgroup"><div class="pv2-cap">Suggested for ' + esc(blockLabel(b)) + '</div>' + sug.map(item).join('') + '</div>';
  Object.keys(groups).forEach(function(g){ html += '<div class="pv2-pickgroup"><div class="pv2-cap">' + esc(g) + '</div>' + groups[g].map(item).join('') + '</div>'; });
  if (!html) html = '<div class="pv2-soft">Nothing in your library matches that. Try the shop below.</div>';
  return '<div class="pv2-overlay" data-act="closepick"><div class="pv2-dialog" role="dialog" aria-modal="true" aria-labelledby="pv2-pick-h" data-stop="1">'
   + '<div class="pv2-between top"><div><h2 class="pv2-h2" id="pv2-pick-h">Add to ' + esc(blockLabel(b)) + ' · ' + FULL[DN[p.di]] + '</h2><span class="pv2-small">' + esc(CB() ? gLine(GRADE) : summary()) + '</span></div><button type="button" class="pv2-iconbtn" data-act="closepick" aria-label="Close">' + I.x + '</button></div>'
   + (CB() ? '<div class="pv2-wrap" role="group" aria-label="Add for which grade">' + cfg.combo.map(function(g){ var on = g === GRADE; return '<button type="button" class="pv2-pill' + (on ? ' on' : '') + '" data-act="pickg" data-v="' + g + '" aria-pressed="' + on + '">Grade ' + g + '</button>'; }).join('') + '</div>' : '')
   + '<label class="pv2-search">' + I.search + '<span class="pv2-sr">Search your resources</span><input type="text" id="pv2-pickq" data-set="pickQ" placeholder="Search your resources" value="' + esc(ui.pickQ || '') + '"></label>'
   + '<div class="pv2-picklist">' + html + '</div>'
   + '<div class="pv2-shopbox"><span>Looking for something else? Browse everything in your plan in the shop.</span><a class="pv2-shopbtn" href="' + esc(C.shopUrl || '/shop/') + '" target="_blank" rel="noopener">Find it in the shop</a></div>'
   + '<div class="pv2-ownnote"><label for="pv2-own" class="pv2-label">Or type your own note instead</label><div class="pv2-newrow"><input type="text" id="pv2-own" data-set="ownNote" placeholder="Partner reading, chapter 3" value="' + esc(ui.ownNote || '') + '"><button type="button" class="pv2-btn sm" data-act="addown">Add note</button></div></div>'
   + '</div></div>';
}

/* ---------- files panel (uses the existing read only helper, so counting stays exactly as it is) ---------- */
var files = {loading:false, data:null, err:'', skip:{}, links:null, started:false};
function weekIds(g){ var ids = [], mine = function(x){ return !g || chipG(x) === g; }; plan.days.forEach(function(d, di){ (d.blocks || []).forEach(function(c){ var b = cfg.blocks.filter(function(x){ return x.id === c.k; })[0]; if (b && cellState(di, b) !== 'on') return; (c.chips || []).forEach(function(x){ if (x.id && mine(x) && ids.indexOf(x.id) < 0) ids.push(x.id); }); }); }); Object.keys(plan.extras).forEach(function(k){ (plan.extras[k] || []).forEach(function(x){ if (x.id && mine(x) && ids.indexOf(x.id) < 0) ids.push(x.id); }); }); asGrade(g || GRADE, function(){ return stripItems('prep').concat(stripItems('center')); }).forEach(function(r){ if (ids.indexOf(r.id) < 0) ids.push(r.id); }); return ids; }
/* status is read only; it is fetched quietly after the week opens so the panel opens fast. Cleared after a download. */
var FCACHE = {};
function filesEd(){ return ESS ? (cfg.fed || '') : (cfg.ed || ''); }
function fetchFiles(ids, cb){
  var key = filesEd() + '|' + cfg.unit + '|' + ids.join(','), hit = FCACHE[key];
  if (hit && hit.data && Date.now() - hit.t < 600000) { cb(null, hit.data); return; }
  if (hit && hit.wait) { hit.wait.push(cb); return; }
  hit = FCACHE[key] = {t:Date.now(), wait:[cb]};
  var fin = function(err, data){ var w = hit.wait || []; hit.wait = null; if (err) { if (FCACHE[key] === hit) delete FCACHE[key]; } else { hit.data = data; hit.t = Date.now(); } w.forEach(function(fn){ fn(err, data); }); };
  var f = new FormData(); f.append('action', 'mmmd_wk_files'); f.append('nonce', C.nonce); f.append('mode', 'status'); f.append('ed', filesEd()); f.append('unit', String(cfg.unit));
  ids.forEach(function(id){ f.append('ids[]', String(id)); });
  fetch(C.ajax, {method:'POST', body:f, credentials:'same-origin'}).then(function(r){ return r.json(); }).then(function(j){ if (j && j.success) fin(null, j.data); else fin((j && j.data) || 'Your files could not load. Please try again.'); }).catch(function(){ fin('Your files could not load. Please try again.'); });
}
function prefetchFiles(){
  if (ui.step !== 5 || !plan || ui.files || CB()) return;
  var k = weekKey() + '|' + filesEd(); if (prefetchFiles.k === k) return;
  clearTimeout(prefetchFiles.t);
  prefetchFiles.t = setTimeout(function(){ if (ui.step !== 5 || !plan) return; prefetchFiles.k = k; var ids = weekIds(); if (ids.length) fetchFiles(ids, function(){}); }, 2500);
}
function loadFiles(){
  if (CB()) { loadFilesCombo(); return; }
  var ids = weekIds(); files = {loading:true, data:null, err:'', skip:{}, links:null, started:false};
  if (!ids.length) { files.loading = false; files.data = {items:[]}; render(); return; }
  var tm = setTimeout(function(){ if (files.loading) { files.loading = false; files.err = 'Your files are taking too long. Please close this and open it again.'; render(); } }, 25000);
  fetchFiles(ids, function(err, data){ clearTimeout(tm); if (!files.loading) return; files.loading = false; if (err) files.err = err; else files.data = data; render(); });
}
function loadFilesCombo(){
  files = {loading:true, data:null, err:'', skip:{}, links:null, started:false};
  var gs = cfg.combo.slice(), out = {items:[], failed:[]}, err = '';
  var tm = setTimeout(function(){ if (files.loading) { files.loading = false; files.err = 'Your files are taking too long. Please close this and open it again.'; render(); } }, 50000);
  /* one grade at a time, so the two requests don't slow each other down */
  var next = function(i){
    if (i >= gs.length) { clearTimeout(tm); if (!files.loading) return; files.loading = false; if (err && !out.items.length) files.err = err; else files.data = out; render(); return; }
    var g = gs[i], ids = weekIds(g);
    if (!ids.length) { next(i + 1); return; }
    asGrade(g, function(){ fetchFiles(ids, function(e2, data){
      if (e2) { err = e2; out.failed.push(g); }
      else { (data.items || []).forEach(function(it){ var c2 = clone(it); c2.g = g; out.items.push(c2); }); if ('dailyLeft' in data) out.dailyLeft = data.dailyLeft; if ('monthLeft' in data) out.monthLeft = data.monthLeft; }
      next(i + 1);
    }); });
  };
  next(0);
}
function cleanTitle(t){
  var s = String(t || '').replace(/&#0?38;|&amp;/g, '&').replace(/&#8217;/g, '’').replace(/\s*\(\s*[,\s]*\)/g, '').replace(/^Benchmark (Advance|Adelante)\s+/i, '').replace(/^(Kindergarten|First|Second|Third|Fourth|Fifth|Sixth) Grade\s+/i, '');
  s = s.split(/\s+\|\s+/).filter(function(p, i){ return i === 0 || !/aligned|^\d(st|nd|rd|th) grade|kindergarten|^grades?\b|^k-\d/i.test(p); }).join(' · ');
  return ESS ? s.replace(/\bUnits?\s+(\d+)/g, 'Set $1') : s;
}
function niceLabel(l){
  var s = String(l || '').replace(/\s*\(\s*[,\s]*\)/g, '').replace(/\bCRC\b/g, 'Close Reading Companion').replace(/\bBA Slides\b/g, 'Teaching Slides');
  return ESS ? s.replace(/\bUnit\s+(\d+)/g, 'Set $1') : s;
}
function fileRows(){ var out = []; ((files.data && files.data.items) || []).forEach(function(it){ (it.files || []).forEach(function(f){ out.push({item:it, f:f}); }); }); return out; }
function filesHtml(){
  var h = '<div class="pv2-panel teal"><div class="pv2-between top"><div><h2 class="pv2-h2">This week\'s files</h2><span class="pv2-small">Everything in your week, listed once. Untick what you already have. Nothing counts until you press Download.</span></div><button type="button" class="pv2-iconbtn" data-act="files" aria-label="Close files">' + I.x + '</button></div>';
  if (files.loading) return h + '<div class="pv2-soft">Getting your files...</div></div>';
  if (files.err) return h + '<div class="pv2-msg err">' + esc(files.err) + '</div></div>';
  var items = (files.data && files.data.items) || [];
  if (!items.length) return h + '<div class="pv2-soft">No resources in your week yet. Add some first, or pick "Add my resources."</div></div>';
  var rows = '';
  var essOf = function(it){ return CB() ? gradeIsEss(it.g) : ESS; };
  var needEd = items.some(function(it){ return essOf(it) && it.state === 'edition'; });
  if ((CB() ? cfg.combo.some(gradeIsEss) : ESS) && (needEd || cfg.fed)) rows += '<div class="pv2-soft pv2-fed"><span class="pv2-label">Which version of the word work and spelling files do you use?</span><div class="pv2-wrap">' + Object.keys(C.eds || {}).map(function(k){ return '<button type="button" class="pv2-pill' + (cfg.fed === k ? ' on' : '') + '" data-act="fed" data-v="' + esc(k) + '" aria-pressed="' + (cfg.fed === k) + '">' + esc(C.eds[k]) + '</button>'; }).join('') + '</div></div>';
  var lastG = '';
  if (CB() && files.data.failed && files.data.failed.length) rows += '<div class="pv2-msg err">Grade ' + esc(files.data.failed.join(' and ')) + ' files could not load. Please close this and open it again.</div>';
  items.forEach(function(it){ asGrade(it.g || GRADE, function(){
    if (CB() && it.g !== lastG) { lastG = it.g; rows += '<div class="pv2-cap pv2-fileg">Grade ' + esc(it.g) + '</div>'; }
    var title = it.title ? cleanTitle(it.title) : titleOf(it.id);
    if (it.state === 'edition') { rows += '<div class="pv2-file dis"><strong>' + esc(title) + '</strong><span class="pv2-small">' + (ESS ? 'Pick your version above to see these files.' : 'Pick your edition in Edit setup to see these files.') + '</span></div>'; return; }
    if (it.state === 'none' || !(it.files || []).length) { rows += '<div class="pv2-file dis"><strong>' + esc(title) + '</strong><span class="pv2-small">' + (ESS ? 'Nothing to download for this one right now.' : 'Nothing to download for your edition and unit.') + '</span></div>'; return; }
    it.files.forEach(function(f){
      var multi = it.files.length > 1, lab = multi ? niceLabel(f.label) : (/answer key/i.test(f.label) && !/answer key/i.test(title) ? 'Answer key included' : '');
      if (f.st !== 'ok') { rows += '<div class="pv2-file dis"><strong>' + esc(title) + '</strong>' + (lab ? '<span class="pv2-small">' + esc(lab) + '</span>' : '') + '<span class="pv2-small">' + (f.st === 'annual' ? 'Full year files come with the annual plan.' : 'Opens ' + esc(f.next || 'later') + ' with your next unit.') + '</span></div>'; return; }
      var on = !files.skip[f.k], before = f.month || f.today;
      rows += '<label class="pv2-file"><input type="checkbox" data-set="fileck" data-k="' + esc(f.k) + '"' + (on ? ' checked' : '') + '><span>' + (multi ? '<strong>' + esc(lab) + '</strong><span class="pv2-small">' + esc(title) + '</span>' : '<strong>' + esc(title) + '</strong>' + (lab ? '<span class="pv2-small">' + esc(lab) + '</span>' : '')) + (before ? '<span class="pv2-before">Downloaded before · free to get again</span>' : '') + '</span></label>';
    });
  }); });
  var ok = fileRows().filter(function(r){ return r.f.st === 'ok'; });
  var picked = ok.filter(function(r){ return !files.skip[r.f.k]; });
  var newMonth = picked.filter(function(r){ return !r.f.month && !r.f.today; }).length;
  var newToday = picked.filter(function(r){ return !r.f.today; }).length;
  var dl = files.data.dailyLeft, ml = files.data.monthLeft;
  var limit = (dl === null || dl === undefined) ? 'No download limits on this account.' : 'Counts toward your limits: ' + newMonth + ' new · you have ' + dl + ' left today' + (ml === null || ml === undefined ? '' : ' and ' + ml + ' left this month');
  var over = (dl !== null && dl !== undefined && newToday > dl) ? newToday - dl : 0;
  var overM = (ml !== null && ml !== undefined && newMonth > ml) ? newMonth - ml : 0;
  var foot = '<div class="pv2-filefoot"><span><span class="pv2-small">' + picked.length + ' of ' + ok.length + ' picked · each file counts once, downloading it again is free</span><strong>' + esc(limit) + '</strong>'
    + (over ? '<span class="pv2-warn">That\'s ' + over + ' more than you have left today. Untick ' + over + ', or get the rest tomorrow.</span>' : '')
    + (!over && overM ? '<span class="pv2-warn">That\'s ' + overM + ' more than you have left this month. Untick ' + overM + ' to download the rest.</span>' : '') + '</span>';
  if (files.links) {
    foot += '<span class="pv2-teal b">Downloading now. If a file doesn\'t start, tap it below.</span></div><div class="pv2-links">' + files.links.map(function(l){ return '<a href="' + esc(l.url) + '" target="_blank" rel="noopener" class="pv2-res' + (l.needsTap ? ' warn' : '') + '">' + esc(l.label) + (l.needsTap ? ' · tap to finish' : '') + '</a>'; }).join('') + '</div>';
  } else {
    foot += '<button type="button" class="pv2-btn" data-act="download"' + (over || overM || !picked.length || ui.busy === 'dl' ? ' disabled' : '') + '>' + (ui.busy === 'dl' ? 'Getting links...' : 'Download ' + picked.length + (picked.length === 1 ? ' file' : ' files')) + '</button></div>';
  }
  return h + '<div class="pv2-files">' + rows + '</div>' + foot + '</div>';
}
function startDownloads(){
  var keys = fileRows().filter(function(r){ return r.f.st === 'ok' && !files.skip[r.f.k]; }).map(function(r){ return r.f.k; });
  if (!keys.length) return;
  ui.busy = 'dl'; render();
  var f = new FormData(); f.append('action', 'mmmd_wk_files'); f.append('nonce', C.nonce); f.append('mode', 'links'); keys.forEach(function(k){ f.append('keys[]', k); });
  fetch(C.ajax, {method:'POST', body:f, credentials:'same-origin'}).then(function(r){ return r.json(); }).then(function(j){
    ui.busy = '';
    if (!j || !j.success) { files.err = (j && j.data) || 'Those files could not open. Please try again.'; render(); return; }
    FCACHE = {}; prefetchFiles.k = '';
    files.links = (j.data.links || []).map(function(l){ return {url:l.url, label:l.label, needsTap:false}; });
    render();
    files.links.forEach(function(l, i){
      setTimeout(function(){
        var fr = document.createElement('iframe'); fr.style.display = 'none'; fr.setAttribute('aria-hidden', 'true');
        // A file download never fires load in the frame. A page (a limit message or "open a new unit?") does, so that one gets a tap link.
        fr.addEventListener('load', function(){ l.needsTap = true; render(); });
        fr.src = l.url; document.body.appendChild(fr);
      }, i * 1200);
    });
  }).catch(function(){ ui.busy = ''; files.err = 'Those files could not open. Please try again.'; render(); });
}

/* ---------- exports ---------- */
function tableData(){
  var head = ['Block', 'Time'].concat(DN.map(function(d, di){ return FULL[d] + (plan.off[di] ? ' (no school)' : ''); }));
  var rows = elaRows().map(function(x){
    if (x.ela) return ['ELA block', cfg.elaTime || ''].concat(DN.map(function(d, di){ if (plan.off[di]) return 'No school'; return x.parts.filter(function(b){ return cellState(di, b) === 'on'; }).map(function(b){ var t = cellText(di, b); return blockLabel(b) + (t && t !== 'Your own lesson' ? ': ' + t : ''); }).join(' | '); }));
    var b = x.b; return [blockLabel(b), b.time || ''].concat(DN.map(function(d, di){ return cellText(di, b); })); });
  if (DN.some(function(d, di){ return extrasFor(di).length; })) rows.push(['Extras', ''].concat(DN.map(function(d, di){ return extrasFor(di).map(function(x){ return x.id ? (gTag(x) ? gTag(x) + ': ' : '') + chipTitle(x) : x.x; }).join('; '); })));
  return {head:head, rows:rows};
}
function tableHtml(bw){
  var t = tableData(), b = 'border:1px solid #333;padding:6px;vertical-align:top;font:12px Arial,sans-serif;text-align:left';
  return '<table style="border-collapse:collapse;width:100%"><thead><tr>' + t.head.map(function(h){ return '<th style="' + b + ';font-weight:bold' + (bw ? '' : ';background:#E8F4F4') + '">' + esc(h) + '</th>'; }).join('') + '</tr></thead><tbody>'
    + t.rows.map(function(r){ return '<tr>' + r.map(function(c, i){ return '<td style="' + b + (i === 0 ? ';font-weight:bold' : '') + '">' + esc(c) + '</td>'; }).join('') + '</tr>'; }).join('') + '</tbody></table>';
}
function fileName(ext){ return 'weekly-plan-' + (plan.weekOf || 'week') + '.' + ext; }
function saveBlob(text, type, name){ var blob = new Blob([text], {type:type}); var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = name; document.body.appendChild(a); a.click(); setTimeout(function(){ URL.revokeObjectURL(a.href); a.remove(); }, 500); }
function doPrint(){
  var box = document.getElementById('pv2-print') || document.body.appendChild(Object.assign(document.createElement('div'), {id:'pv2-print'}));
  box.innerHTML = '<h1 style="font:bold 20px Arial,sans-serif;margin:0 0 4px">' + esc(weekOfLabel()) + '</h1><p style="font:13px Arial,sans-serif;margin:0 0 10px">' + esc(summary()) + '</p>' + tableHtml(true);
  document.documentElement.classList.add('pv2-printing');
  var done = function(){ document.documentElement.classList.remove('pv2-printing'); window.removeEventListener('afterprint', done); };
  window.addEventListener('afterprint', done); window.print(); setTimeout(done, 1500);
}
function doCsv(){ var t = tableData(); var q = function(c){ return '"' + String(c).replace(/"/g, '""') + '"'; }; saveBlob('﻿' + [t.head].concat(t.rows).map(function(r){ return r.map(q).join(','); }).join('\r\n'), 'text/csv;charset=utf-8', fileName('csv')); toast('Saved. Open the file in Google Sheets or Excel.'); }
function doCopy(){
  var html = '<h2>' + esc(weekOfLabel()) + '</h2><p>' + esc(summary()) + '</p>' + tableHtml(true);
  var t = tableData(), plain = [t.head].concat(t.rows).map(function(r){ return r.join('\t'); }).join('\n');
  var fallback = function(){ var d = document.createElement('div'); d.contentEditable = 'true'; d.style.position = 'fixed'; d.style.left = '-9999px'; d.innerHTML = html; document.body.appendChild(d); var r = document.createRange(); r.selectNodeContents(d); var s = window.getSelection(); s.removeAllRanges(); s.addRange(r); try { document.execCommand('copy'); toast('Copied. Paste it into a Google Doc.'); } catch(e){ toast('Copy did not work in this browser. Try Print or save as PDF.'); } s.removeAllRanges(); d.remove(); };
  if (window.ClipboardItem && navigator.clipboard && navigator.clipboard.write) navigator.clipboard.write([new ClipboardItem({'text/html':new Blob([html], {type:'text/html'}), 'text/plain':new Blob([plain], {type:'text/plain'})})]).then(function(){ toast('Copied. Paste it into a Google Doc.'); }, fallback);
  else fallback();
}
function doBackup(){ var out = {}; store.keys().forEach(function(k){ if (/^mmmd_plan|^mmmd_ed$/.test(k)) out[k] = store.get(k); }); saveBlob(JSON.stringify({type:'mm-weekly-planner', saved:new Date().toISOString(), data:out}), 'application/json', 'weekly-planner-backup.json'); toast('Backup saved to your downloads.'); }
function doRestore(){
  var inp = document.createElement('input'); inp.type = 'file'; inp.accept = '.json,application/json';
  inp.addEventListener('change', function(){ var file = inp.files && inp.files[0]; if (!file) return; var r = new FileReader(); r.onload = function(){ try { var j = JSON.parse(r.result); var d = j && j.data; if (!d || typeof d !== 'object') throw 0; var keys = Object.keys(d).filter(function(k){ return /^mmmd_plan|^mmmd_ed$/.test(k) && typeof d[k] === 'string'; }); if (!keys.length) throw 0; if (!window.confirm('Add ' + keys.length + ' saved items from this backup? Weeks with the same name are replaced by the copy in the file.')) return; keys.forEach(function(k){ store.set(k, d[k]); }); cfg = jget(CFG_KEY, null) || cfgFromSaved(); GRADE = String(cfg.grade || GRADE); loadWeek(); toast('Backup opened.'); render(); } catch(e){ toast('That file is not a planner backup.'); } }; r.readAsText(file); });
  inp.click();
}
function toast(t){ ui.toast = t; render(); clearTimeout(toast.t); toast.t = setTimeout(function(){ ui.toast = ''; render(); }, 3500); }

/* ---------- render + focus keeping ---------- */
function view(){ return adminBar() + (ui.step <= 4 ? setupView() : weekPage()); }
function render(){
  var a = document.activeElement, keep = null;
  if (a && root.contains(a)) keep = {set:a.getAttribute('data-set'), id:a.getAttribute('data-id'), day:a.getAttribute('data-day'), act:a.getAttribute('data-act'), v:a.getAttribute('data-v'), di:a.getAttribute('data-di'), idx:a.getAttribute('data-idx'), elid:a.id, s:a.selectionStart, e:a.selectionEnd};
  TT_SEEN = {};
  root.innerHTML = '<div class="pv2">' + view() + '</div>';
  try { document.documentElement.classList.toggle('pv2-modal', !!ui.pick); } catch(e){}
  prefetchFiles();
  if (keep) {
    var sel = keep.elid ? '#' + keep.elid : (keep.set ? '[data-set="' + keep.set + '"]' + (keep.id ? '[data-id="' + keep.id + '"]' : '') + (keep.day ? '[data-day="' + keep.day + '"]' : '') : (keep.act ? '[data-act="' + keep.act + '"]' + (keep.v ? '[data-v="' + keep.v + '"]' : '') + (keep.di ? '[data-di="' + keep.di + '"]' : '') + (keep.idx ? '[data-idx="' + keep.idx + '"]' : '') : null));
    var el = null; try { el = sel ? root.querySelector(sel) : null; } catch(e){}
    if (el) { el.focus({preventScroll:true}); if (keep.s != null && el.setSelectionRange) try { el.setSelectionRange(keep.s, keep.e); } catch(e){} }
  }
  if (ui.pick) { var q = document.getElementById('pv2-pickq'); if (q && !root.contains(document.activeElement)) q.focus(); }
}

/* ---------- actions ---------- */
function go(n){ ui.step = n; ui.msg = ''; ui.newOpen = false; render(); try { root.scrollIntoView({behavior:'smooth', block:'start'}); } catch(e){} }
function finishSetup(){ cfg.setup = true; saveCfg(); }
function toWeek(){ loadWeek(); syncRows(); ui.step = 5; render(); }
function applyFill(kind){
  ui.msg = '';
  if (!plan) loadWeek();
  if (kind === 'ai') {
    ui.busy = 'ai'; render();
    fillAi(function(err){ ui.busy = ''; if (err) { ui.msg = err; render(); return; } finishSetup(); saveWeek(); ui.step = 5; render(); });
    return;
  }
  if (kind === 'library') fillLibrary(); else { clearAuto(); cfg.fill = 'none'; }
  finishSetup(); saveWeek(); ui.step = 5; render();
}
function moveWeek(dir){
  saveWeek();
  var cur = parseIso(plan.weekOf) || mondayOf(new Date());
  var w = cfg.week + dir;
  if (CB()) {
    if (w > 3 || w < 1) {
      var us = cfg.combo.map(function(g){ return unitFor(g); });
      if (w > 3 ? us.every(function(u0){ return u0 >= 10; }) : us.every(function(u0){ return u0 <= 1; })) return;
      cfg.combo.forEach(function(g, i){ cfg.units[g] = Math.max(1, Math.min(10, us[i] + dir)); });
      w = w > 3 ? 1 : 3;
    }
    cfg.week = w; cfg.unit = unitFor(GRADE);
  } else {
    var u = cfg.unit;
    if (w > 3) { if (u >= 10) return; u++; w = 1; }
    if (w < 1) { if (u <= 1) return; u--; w = 3; }
    cfg.unit = u; cfg.week = w; keepUnits();
  }
  jset(CFG_KEY, cfg);
  var d = new Date(cur); d.setDate(d.getDate() + 7 * dir);
  loadWeek(iso(d)); plan.weekOf = iso(d); syncRows(); files = {skip:{}}; ui.files = false; render();
}
function addCustomBlock(){
  var name = String(ui.newName || '').trim(); if (!name) return;
  var nb = newCustom(name.slice(0, 30), cfg.blocks.length);
  if (/\b(pe|music|art|library|stem|specials?)\b/i.test(name)) nb.s = 'specials';
  cfg.blocks.push(nb); ui.newName = ''; ui.newOpen = false;
  if (ui.step === 5) { saveCfg(); saveWeek(); }
  render();
}
function buildFromText(){
  var text = String(ui.dayText || '').trim();
  if (text.length < 5) { ui.msg = 'Tell me a little about your day first.'; render(); return; }
  ui.busy = 'build'; ui.msg = ''; render();
  var useLocal = function(){ var r = localParse(text); var any = r.days.some(function(d){ return d.blocks.length; }); ui.busy = ''; if (!any) { ui.msg = 'I couldn’t find any blocks in that. Try something like: reading 8:15, PE Tuesdays and Thursdays at 2.'; render(); return; } applyParsed(r.days, text); go(3); };
  if (!C.ai) { useLocal(); return; }
  var f = new FormData(); f.append('action', 'mmmd_plan_setup'); f.append('nonce', C.nonce); f.append('text', text);
  fetch(C.ajax, {method:'POST', body:f, credentials:'same-origin'}).then(function(r){ return r.json(); }).then(function(j){
    if (j && j.success && j.data && j.data.days && j.data.days.length) { ui.busy = ''; applyParsed(j.data.days, text); go(3); }
    else useLocal();
  }).catch(useLocal);
}
function moveBlock(from, to){ var r = elaRows(); if (to < 0 || to >= r.length || from === to) return; var it = r.splice(from, 1)[0]; r.splice(to, 0, it); flatRows(r); }
function peek(){
  var who = String(ui.peekWho || '').trim(); if (!who) return;
  var f = new FormData(); f.append('action', 'mm_pv2_peek'); f.append('n', C.pv2nonce); f.append('who', who);
  ui.adminMsg = 'Copying...'; render();
  fetch(C.ajax, {method:'POST', body:f, credentials:'same-origin'}).then(function(r){ return r.json(); }).then(function(j){
    if (!j || !j.success) { ui.adminMsg = (j && j.data) || 'Could not copy.'; render(); return; }
    var d = j.data.data || {}, n = 0; Object.keys(d).forEach(function(k){ if (/^mmmd_plan|^mmmd_ed$/.test(k)) { store.set(k, d[k]); n++; } });
    ui.adminMsg = 'Copied ' + n + ' saved items from ' + j.data.who + ' into the practice copy (read only, nothing changed on their account). Grade ' + (j.data.grade || '?') + ', ' + (j.data.tier || 'complete') + '.';
    if (j.data.grade) ss('mmpv2_grade', String(j.data.grade));
    if (j.data.tier) ss('mmpv2_as', j.data.tier === 'essentials' ? 'essentials' : 'complete');
    ss('mmpv2_msg', ui.adminMsg); location.reload();
  }).catch(function(){ ui.adminMsg = 'Could not copy.'; render(); });
}

root.addEventListener('click', function(e){
  var t = e.target.closest('[data-act]');
  if (!t || !root.contains(t)) return;
  if (t.getAttribute('data-act') === 'closepick' && e.target.closest('[data-stop]') && !e.target.closest('button[data-act="closepick"]')) return;
  var act = t.getAttribute('data-act'), v = t.getAttribute('data-v'), id = t.getAttribute('data-id'), di = +t.getAttribute('data-di');
  switch (act) {
    case 'as': ss('mmpv2_as', v); location.reload(); return;
    case 'sbclear': store.keys().forEach(function(k){ store.del(k); }); location.reload(); return;
    case 'peek': peek(); return;
    case 'unit': cfg.unit = +v; cfg.week = 1; break;
    case 'ed': cfg.ed = v; break;
    case 'edfix': cfg.ed = v; saveCfg(); if (ui.files) loadFiles(); break;
    case 'edhelp': ui.edHelp = !ui.edHelp; break;
    case 'chip':
      var has = cfg.blocks.some(function(x){ return x.id === v; });
      cfg.noDefault = true;
      if (has) cfg.blocks = cfg.blocks.filter(function(x){ return x.id !== v; });
      else { var bb = baseBlock(v); if (bb) { var nbx = clone(bb); if (ELA_PARTS.indexOf(v) >= 0 && (cfg.blocks.some(function(x){ return x.ela; }) || !cfg.blocks.some(isElaPart))) { nbx.ela = true; var li = -1; cfg.blocks.forEach(function(x, ix){ if (x.ela) li = ix; }); if (li >= 0) cfg.blocks.splice(li + 1, 0, nbx); else cfg.blocks.push(nbx); } else cfg.blocks.push(nbx); } }
      break;
    case 'elaout': var r1 = elaRows(), gi = -1; r1.forEach(function(x, ix){ if (x.ela) gi = ix; }); if (gi < 0) break; var ob1 = r1[gi].parts.filter(function(b){ return b.id === id; })[0]; if (!ob1) break; r1[gi].parts = r1[gi].parts.filter(function(b){ return b !== ob1; }); ob1.ela = false; if (!ob1.time) ob1.time = ''; r1.splice(gi + 1, 0, {b:ob1}); if (!r1[gi].parts.length) r1.splice(gi, 1); flatRows(r1); if (cfg.setup) { saveCfg(); if (plan) { syncRows(); saveWeek(); } } break;
    case 'elain': cfg.blocks.forEach(function(b){ if (b.id === id) b.ela = true; }); flatRows(elaRows()); if (cfg.setup) saveCfg(); break;
    case 'elagroup': var tms = []; cfg.blocks.forEach(function(b){ if (isElaPart(b)) { b.ela = true; if (b.time) tms.push(b.time); } }); if (!cfg.elaTime && tms.length) cfg.elaTime = tms.sort(function(a, c){ return toMin(a) - toMin(c); })[0]; flatRows(elaRows()); if (cfg.setup) saveCfg(); break;
    case 'elaadd': var ab = baseBlock(v); if (ab && !cfg.blocks.some(function(x){ return x.id === v; })) { var na = clone(ab); na.ela = true; var la = -1; cfg.blocks.forEach(function(x, ix){ if (x.ela) la = ix; }); cfg.blocks.splice(la + 1, 0, na); if (cfg.setup) saveCfg(); } break;
    case 'fed': cfg.fed = v; jset(CFG_KEY, cfg); loadFiles(); break;
    case 'nuyes': saveWeek(); var cur0 = parseIso(plan.weekOf) || mondayOf(new Date()), same0 = weekIsEmpty();
      if (CB()) { nuGrades().forEach(function(g){ cfg.units[g] = Math.min(10, unitFor(g) + 1); }); cfg.unit = unitFor(GRADE); } else { cfg.unit = Math.min(10, cfg.unit + 1); keepUnits(); }
      cfg.week = 1; jset(CFG_KEY, cfg); var nd0 = new Date(cur0); if (!same0) nd0.setDate(nd0.getDate() + 7); loadWeek(iso(nd0)); plan.weekOf = iso(nd0); syncRows(); if (cfg.fill === 'library' && weekIsEmpty()) fillLibrary(); saveWeek(); ui.nuAsk = false; files = {skip:{}}; ui.files = false; break;
    case 'newopen': ui.newOpen = !ui.newOpen; ui.newName = ''; render(); var ni = document.getElementById('pv2-newb'); if (ni) ni.focus(); return;
    case 'addcustom': addCustomBlock(); return;
    case 'typeopen': ui.typeOpen = !ui.typeOpen; break;
    case 'build': buildFromText(); return;
    case 'everyday': cfg.blocks.forEach(function(b){ if (b.id === id) delete b.days; }); break;
    case 'rmblock': cfg.blocks = cfg.blocks.filter(function(b){ return b.id !== id; }); break;
    case 'short': var i = cfg.short.indexOf(v); if (i >= 0) cfg.short.splice(i, 1); else { cfg.short.push(v); if (!cfg.shortSkip[v] && cfg.blocks.length > 1) cfg.shortSkip[v] = [cfg.blocks[cfg.blocks.length - 1].id]; } break;
    case 'skip': var arr = cfg.shortSkip[t.getAttribute('data-day')] || (cfg.shortSkip[t.getAttribute('data-day')] = []); var k = arr.indexOf(id); if (k >= 0) arr.splice(k, 1); else arr.push(id); break;
    case 'next':
      if (needPick()) { render(); return; }
      if (ui.step === 3) { saveCfg(); if (cfg.setup) { loadWeek(); syncRows(); saveWeek(); } }
      if (ui.step === 1) saveCfg();
      go(ui.step + 1); return;
    case 'back': go(ui.step - 1); return;
    case 'toweek': saveCfg(); toWeek(); return;
    case 'fill': applyFill(v); return;
    case 'refill': ui.save = false; go(4); return;
    case 'editsetup': ui.save = false; go(firstStep); return;
    case 'reorder': go(3); return;
    case 'trynew': cfg.triedNew = true; jset(CFG_KEY, cfg); go(firstStep); return;
    case 'hidetry': cfg.triedNew = true; jset(CFG_KEY, cfg); break;
    case 'nextunit': ui.nuAsk = ui.nuAsk ? false : (t.getAttribute('data-g') || true); break;
    case 'gpick': pickGrades(v); break;
    case 'unitg': var ug = t.getAttribute('data-g'); if (CB()) { cfg.units[ug] = +v; if (ug === GRADE) cfg.unit = +v; } else cfg.unit = +v; cfg.week = 1; break;
    case 'gview': saveWeek(); var wo = plan ? plan.weekOf : ''; pickGrades(v); if (needPick() || (CB() ? cfg.combo.some(function(g){ return !(unitFor(g) > 0); }) : !(+cfg.unit > 0))) { saveCfg(); go(1); return; } saveCfg(); loadWeek(wo); syncRows(); if (cfg.fill === 'library' && weekIsEmpty()) { fillLibrary(); saveWeek(); } ui.nuAsk = false; break;
    case 'comboyes': cfg.comboAsked = true; pickGrades(GRADES.slice(0, 2).join(',')); saveCfg(); go(1); return;
    case 'combono': cfg.comboAsked = true; jset(CFG_KEY, cfg); break;
    case 'pickg': if (ui.pick) ui.pick.g = v; break;
    case 'prevweek': ui.nuAsk = false; moveWeek(-1); return;
    case 'nextweek': moveWeek(1); if (cfg.fill === 'library' && weekIsEmpty()) { fillLibrary(); saveWeek(); render(); } return;
    case 'files': ui.files = !ui.files; ui.save = false; if (ui.files) loadFiles(); break;
    case 'download': startDownloads(); return;
    case 'fb': ui.fb = !ui.fb; ui.fbSent = false; ui.fbErr = ''; ui.save = false; ui.fbOpenedAt = Date.now(); break;
    case 'fbtype': ui.fbType = v; break;
    case 'sendfb': sendFb(); return;
    case 'save': ui.save = !ui.save; break;
    case 'print': ui.save = false; render(); doPrint(); return;
    case 'csv': ui.save = false; doCsv(); return;
    case 'copydocs': ui.save = false; doCopy(); return;
    case 'backup': ui.save = false; doBackup(); return;
    case 'restore': ui.save = false; render(); doRestore(); return;
    case 'startover': ui.save = false; if (window.confirm('Start this week over? This clears what is in this week only. Your blocks and other weeks stay.')) { plan = blankPlan(plan.weekOf); syncRows(); saveWeek(); } break;
    case 'tray': ui.tray = !ui.tray; break;
    case 'view': ui.view = v; ui.userView = true; break;
    case 'daytab': ui.dayIdx = +v; break;
    case 'ww': var wg = t.getAttribute('data-g') || GRADE, wv = v === 'hand' ? 'hand' : 'pam'; if (CB() && wg !== GRADE) { cfg.wwg = cfg.wwg || {}; cfg.wwg[wg] = wv; } else cfg.ww = wv; jset(CFG_KEY, cfg); asGrade(wg, swapWw); saveWeek(); break;
    case 'dayoff': if (plan.off[di]) delete plan.off[di]; else plan.off[di] = 1; saveWeek(); break;
    case 'openpick': ui.pick = {di:di, id:id}; if (CB()) { var pb = cfg.blocks.filter(function(x){ return x.id === id; })[0], pc = pb ? cellOf(di, pb).chips || [] : [], cnt = function(g){ return pc.filter(function(x){ return x.id && chipG(x) === g; }).length; }; ui.pick.g = cnt(cfg.combo[1]) < cnt(cfg.combo[0]) ? cfg.combo[1] : cfg.combo[0]; } ui.pickQ = ''; ui.ownNote = ''; ui.pickReturn = t; render(); setTimeout(function(){ var q = document.getElementById('pv2-pickq'); if (q) q.focus(); }, 0); return;
    case 'closepick': ui.pick = null; render(); return;
    case 'pickres': var cb = cfg.blocks.filter(function(x){ return x.id === ui.pick.id; })[0]; if (cb) { cellOf(ui.pick.di, cb).chips.push(CB() ? {id:+v, g:ui.pick.g || cfg.combo[0]} : {id:+v}); saveWeek(); } ui.pick = null; break;
    case 'addown': var ob = cfg.blocks.filter(function(x){ return x.id === ui.pick.id; })[0]; var txt = String(ui.ownNote || '').trim(); if (ob && txt) { cellOf(ui.pick.di, ob).chips.push({x:txt.slice(0, 200)}); saveWeek(); } ui.pick = null; break;
    case 'rmchip': var rb = cfg.blocks.filter(function(x){ return x.id === id; })[0]; if (rb) { cellOf(di, rb).chips.splice(+t.getAttribute('data-i'), 1); saveWeek(); } break;
    case 'rmextra': (plan.extras[di] || []).splice(+t.getAttribute('data-i'), 1); saveWeek(); break;
    case 'editnote': var nb2 = cfg.blocks.filter(function(x){ return x.id === id; })[0]; if (nb2) { var c2 = cellOf(di, nb2); var nv = window.prompt('Teaching note for ' + blockLabel(nb2) + ', ' + FULL[DN[di]], c2.note || ''); if (nv !== null) { c2.note = nv.trim(); c2.aiNote = false; saveWeek(); } } break;
    case 'addidea': (plan.extras[di] = plan.extras[di] || []).push(v === 'cb' ? {x:'Differentiated Center Builder', url:C.centersUrl} : (CB() && t.getAttribute('data-g') ? {id:+v, g:t.getAttribute('data-g')} : {id:+v})); saveWeek(); toast('Added to ' + FULL[DN[di]] + '. See the Extras row.'); return;
    default: return;
  }
  render();
});
root.addEventListener('input', function(e){
  var t = e.target, k = t.getAttribute('data-set'); if (!k) return;
  if (k === 'dayText') ui.dayText = t.value;
  else if (k === 'newName') ui.newName = t.value;
  else if (k === 'fbText') ui.fbText = t.value;
  else if (k === 'fbHp') ui.fbHp = t.value;
  else if (k === 'ownNote') ui.ownNote = t.value;
  else if (k === 'peek') ui.peekWho = t.value;
  else if (k === 'pickQ') { ui.pickQ = t.value; var pos = t.selectionStart; var list = root.querySelector('.pv2-picklist'); var tmp = document.createElement('div'); tmp.innerHTML = pickHtml(); var nl = tmp.querySelector('.pv2-picklist'); if (list && nl) list.innerHTML = nl.innerHTML; try { t.setSelectionRange(pos, pos); } catch(x){} }
  else if (k === 'time') { cfg.blocks.forEach(function(b){ if (b.id === t.getAttribute('data-id')) b.time = t.value.slice(0, 12); }); }
  else if (k === 'elatime') { cfg.elaTime = t.value.slice(0, 12); }
  else if (k === 'rot') { var bid = t.getAttribute('data-id'); cfg.rot[bid] = cfg.rot[bid] || {}; cfg.rot[bid][t.getAttribute('data-day')] = t.value.slice(0, 40); }
});
root.addEventListener('change', function(e){
  var t = e.target, k = t.getAttribute('data-set'); if (!k) return;
  if (k === 'adminGrade') { ss('mmpv2_grade', t.value); location.reload(); }
  else if (k === 'adminGrade2') { ss('mmpv2_grade2', t.value); location.reload(); }
  else if (k === 'adminTier2') { ss('mmpv2_tier2', t.value); location.reload(); }
  else if (k === 'sandbox') { ss('mmpv2_sandbox', t.checked ? '1' : '0'); location.reload(); }
  else if (k === 'fileck') { files.skip[t.getAttribute('data-k')] = !t.checked; render(); }
  else if (k === 'time' || k === 'rot' || k === 'elatime') { if (cfg.setup) saveCfg(); }
});
root.addEventListener('keydown', function(e){
  var t = e.target;
  if (t.matches && t.matches('#pv2-newb') && e.key === 'Enter') { e.preventDefault(); addCustomBlock(); return; }
  if (t.matches && t.matches('#pv2-own') && e.key === 'Enter') { e.preventDefault(); t.closest('.pv2-dialog').querySelector('[data-act="addown"]').click(); return; }
  if (e.key === 'Escape' && ui.pick) { ui.pick = null; render(); if (ui.pickReturn && document.body.contains(ui.pickReturn)) ui.pickReturn.focus(); return; }
  if (e.key === 'Escape' && ui.save) { ui.save = false; render(); return; }
  if (t.classList && t.classList.contains('pv2-handle') && (e.key === 'ArrowUp' || e.key === 'ArrowDown')) {
    e.preventDefault(); var i = +t.getAttribute('data-idx'), j = i + (e.key === 'ArrowUp' ? -1 : 1);
    if (j < 0 || j >= elaRows().length) return;
    moveBlock(i, j); render(); var h = root.querySelector('.pv2-handle[data-idx="' + j + '"]'); if (h) h.focus();
    var live = document.getElementById('pv2-live'); if (live) live.textContent = rowLabel(elaRows()[j]) + ' moved to position ' + (j + 1) + ' of ' + elaRows().length + '.';
  }
});

/* ---------- drag to reorder with mouse or touch (pointer events on the handle) ---------- */
var drag = null;
root.addEventListener('pointerdown', function(e){
  var h = e.target.closest('.pv2-handle'); if (!h) return;
  var list = document.getElementById('pv2-order'); if (!list) return;
  e.preventDefault();
  var li = h.closest('.pv2-item'), items = Array.prototype.slice.call(list.children);
  drag = {from:+h.getAttribute('data-idx'), to:+h.getAttribute('data-idx'), li:li, items:items, startY:e.clientY, rects:items.map(function(x){ return x.getBoundingClientRect(); }), id:e.pointerId, h:h};
  try { h.setPointerCapture(e.pointerId); } catch(x){}
  li.classList.add('dragging');
});
root.addEventListener('pointermove', function(e){
  if (!drag || e.pointerId !== drag.id) return;
  var dy = e.clientY - drag.startY; drag.li.style.transform = 'translateY(' + dy + 'px)';
  var mid = drag.rects[drag.from].top + drag.rects[drag.from].height / 2 + dy, to = drag.from;
  drag.rects.forEach(function(r, i){ var m = r.top + r.height / 2; if (i < drag.from && mid < m && to > i) to = i; if (i > drag.from && mid > m) to = i; });
  drag.to = to;
  drag.items.forEach(function(x, i){ if (x === drag.li) return; var sh = 0, hgt = drag.rects[drag.from].height + 10; if (drag.from < to && i > drag.from && i <= to) sh = -hgt; if (drag.from > to && i >= to && i < drag.from) sh = hgt; x.style.transform = sh ? 'translateY(' + sh + 'px)' : ''; });
});
function endDrag(e){
  if (!drag || (e && e.pointerId !== drag.id)) return;
  var d = drag; drag = null; moveBlock(d.from, d.to); render();
  var h = root.querySelector('.pv2-handle[data-idx="' + d.to + '"]'); if (h) h.focus({preventScroll:true});
  var live = document.getElementById('pv2-live'); if (live && d.from !== d.to) live.textContent = rowLabel(elaRows()[d.to]) + ' moved to position ' + (d.to + 1) + '.';
}
root.addEventListener('pointerup', endDrag); root.addEventListener('pointercancel', endDrag);

/* ---------- feedback ---------- */
function sendFb(){
  var msg = String(ui.fbText || '').trim();
  if (msg.length < 5) { ui.fbErr = 'Tell me a little more first.'; render(); return; }
  ui.busy = 'fb'; ui.fbErr = ''; render();
  var f = new FormData(); f.append('action', 'mm_pv2_feedback'); f.append('n', C.pv2nonce); f.append('type', ui.fbType); f.append('msg', msg); f.append('website', ui.fbHp || '');
  f.append('t', String(Math.round((Date.now() - (ui.fbOpenedAt || Date.now())) / 1000))); f.append('page', location.href.split('?')[0]); f.append('grade', CB() ? cfg.combo.join(' and ') : GRADE); f.append('plan', CB() ? summary() : (ESS ? 'ELA Essentials' : 'Benchmark Complete'));
  fetch(C.ajax, {method:'POST', body:f, credentials:'same-origin'}).then(function(r){ return r.json(); }).then(function(j){ ui.busy = ''; if (j && j.success) { ui.fbSent = true; ui.fbText = ''; } else ui.fbErr = (j && j.data) || 'That did not send. Please try again in a minute.'; render(); }).catch(function(){ ui.busy = ''; ui.fbErr = 'That did not send. Please try again in a minute.'; render(); });
}

/* ---------- start ---------- */
var savedMsg = ss('mmpv2_msg'); if (savedMsg) { ui.adminMsg = savedMsg; ss('mmpv2_msg', null); }
if (ui.step === 5) { syncRows(); if (cfg.fromOld && !jget(CFG_KEY, null)) jset(CFG_KEY, cfg); }
window.addEventListener('resize', function(){ if (window.innerWidth < 700 && ui.view !== 'day' && ui.step === 5 && !ui.userView) { ui.view = 'day'; render(); } });
render();
})();

MMJS;
}
}
