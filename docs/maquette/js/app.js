/* Miel Poops — maquette fonctionnelle (HTML / CSS / JS, sans dépendance) */
(() => {
'use strict';
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const MOIS = ['jan', 'fév', 'mar', 'avr', 'mai', 'juin', 'juil', 'août', 'sep', 'oct', 'nov', 'déc'];
const fAr = n => Math.round(n).toLocaleString('fr-FR').replace(/[  ]/g, ' ') + ' Ar';
const fN = (n, d = 1) => (Math.round(n * 10 ** d) / 10 ** d).toLocaleString('fr-FR');
const fD = s => s ? new Date(s + 'T00:00:00').toLocaleDateString('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';
const cap = s => s.charAt(0).toUpperCase() + s.slice(1);
const ROLE = { admin: 'Administrateur', responsable: "Responsable d'exploitation", agent: 'Agent / technicien' };

/* ---------- Icônes ---------- */
const ICONS = {
  home: 'M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z', hex: 'M12 2l9 5v10l-9 5-9-5V7z',
  grid: 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z', heart: 'M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z',
  flag: 'M5 21V4M5 4h11l-2 4 2 4H5', clip: 'M8 4h8v3H8zM6 6h2M16 6h2v15H6V6M9 12h6M9 16h6', alert: 'M12 3l10 18H2zM12 10v5M12 18v.5',
  box: 'M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10', drop: 'M12 3s6 7 6 11a6 6 0 0 1-12 0c0-4 6-11 6-11z',
  users: 'M16 20v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M9.5 10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM21 20v-2a4 4 0 0 0-3-3.9M16 3.1a3.5 3.5 0 0 1 0 6.8',
  cart: 'M3 4h3l2.5 11h10L21 7H7M10 20h.01M17 20h.01', wallet: 'M3 7a2 2 0 0 1 2-2h13v4M3 7v11a2 2 0 0 0 2 2h15V9H5a2 2 0 0 1-2-2zM16 14.5h.01',
  flower: 'M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM12 9c-2-4-1-6 0-7 1 1 2 3 0 7zM12 15c2 4 1 6 0 7-1-1-2-3 0-7zM9 12c-4-2-6-1-7 0 1 1 3 2 7 0zM15 12c4 2 6 1 7 0-1-1-3-2-7 0z',
  shield: 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z', plus: 'M12 5v14M5 12h14', search: 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM21 21l-5-5',
  edit: 'M4 20h4L19 9l-4-4L4 16zM14 6l4 4', trash: 'M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13', x: 'M6 6l12 12M18 6L6 18',
  logout: 'M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 8l-4 4 4 4M6 12h11', bell: 'M6 16V11a6 6 0 1 1 12 0v5l2 2H4zM10 21h4',
  settings: 'M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0M14 4v4M8 10v4M16 16v4', check: 'M5 12l5 5L20 7',
  building: 'M4 21V5l8-2v18M12 9h8v12M7 9h2M7 13h2M7 17h2', scroll: 'M6 3h10l4 4v14H6zM9 12h8M9 16h8', menu: 'M4 6h16M4 12h16M4 18h16',
  eye: 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z', in: 'M12 4v12M7 11l5 5 5-5M5 20h14',
  out: 'M12 16V4M7 9l5-5 5 5M5 20h14', list: 'M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01', lock: 'M6 11h12v9H6zM8 11V8a4 4 0 0 1 8 0v3'
};
const ic = (n, s = 18) => `<svg class="ic" width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${ICONS[n] || ''}"/></svg>`;
const LOGO = `<svg class="logo-hex" viewBox="0 0 40 46" aria-hidden="true"><path d="M20 2l17 10v22L20 44 3 34V12z" fill="#F4A100"/><path d="M20 12l9 5v10l-9 5-9-5V17z" fill="#14291D"/></svg>`;

/* ---------- État, session, journal ---------- */
const KEY = 'miel_poops_demo_v2';
let S, session = null, cache = {};
function load() { try { const j = localStorage.getItem(KEY); S = j ? JSON.parse(j) : buildSeed(); } catch (e) { S = buildSeed(); } try { const s = sessionStorage.getItem('mp_session'); session = s ? +s : null; } catch (e) { } if (session && !S.users.find(u => u.id === session)) session = null; }
function save() { cache = {}; try { localStorage.setItem(KEY, JSON.stringify(S)); } catch (e) { } }
function setSession(id) { session = id; try { id ? sessionStorage.setItem('mp_session', id) : sessionStorage.removeItem('mp_session'); } catch (e) { } }
const me = () => S.users.find(u => u.id === session);
const EX = () => me().exp;
const nid = () => ++S.seq;
const tbl = n => S[n].filter(x => x.exp === EX());
function get(n, id) { const x = S[n].find(r => r.id === +id); if (!x || x.exp !== EX()) throw new Error('403'); return x; }
function log(m) { const u = me(); S.journal.unshift({ t: new Date().toISOString(), u: u ? u.nom : 'Système', exp: u ? u.exp : null, m }); S.journal = S.journal.slice(0, 200); }
const exploitation = () => S.exploitations.find(x => x.id === EX());

/* ---------- Permissions (rôles) ---------- */
const ADMIN_MODS = ['apercu', 'exploitations', 'utilisateurs', 'journal', 'parametres'];
function can(mod, act = 'view') {
  const u = me(); if (!u) return false;
  if (u.role === 'admin') return ADMIN_MODS.includes(mod);
  if (ADMIN_MODS.includes(mod)) return false;
  if (u.role === 'responsable') return true;
  const A = {
    dashboard: ['view'], ruchers: ['view'], ruches: ['view'], colonies: ['view'], activites: ['view', 'create'],
    sante: ['view', 'create', 'intervene'], stocks: ['view', 'use'], floraison: ['view'],
    recoltes: u.perms && u.perms.harvest ? ['view', 'create'] : []
  };
  return (A[mod] || []).includes(act);
}
const need = (m, a) => { if (!can(m, a)) throw new Error('PERM'); };

/* ---------- Primitives UI ---------- */
function toast(msg, kind = 'ok') {
  const t = document.createElement('div'); t.className = 'toast ' + kind; t.setAttribute('role', kind === 'err' ? 'alert' : 'status');
  t.innerHTML = `${ic(kind === 'err' ? 'alert' : 'check', 16)}<span>${esc(msg)}</span>`;
  $('#toasts').appendChild(t); setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 300); }, 3800);
}
function openDlg(html, cls = '') { const d = $('#dlg'); d.className = cls; d.innerHTML = html; if (!d.open) d.showModal(); return d; }
function closeDlg() { const d = $('#dlg'); if (d.open) d.close(); }
function openDrawer(html) { const d = $('#drawer'); d.innerHTML = `<button class="icon drawer-x" data-close-drawer aria-label="Fermer">${ic('x')}</button>${html}`; d.classList.add('open'); d.setAttribute('aria-hidden', 'false'); $('#scrim').classList.add('on'); d.scrollTop = 0; }
function closeDrawer() { $('#drawer').classList.remove('open'); $('#drawer').setAttribute('aria-hidden', 'true'); $('#scrim').classList.remove('on'); }
function confirmBox(msg, onOk, label = 'Confirmer', danger = true) {
  openDlg(`<div class="form"><header><h3>Confirmation</h3></header><p class="confirm-msg">${msg}</p><footer><button type="button" class="btn ghost" data-close>Annuler</button><button type="button" class="btn ${danger ? 'danger' : 'primary'}" id="okbtn">${label}</button></footer></div>`, 'small');
  $('#okbtn').onclick = () => { closeDlg(); onOk(); };
}
function fieldHtml(f, v) {
  const id = 'f_' + f.k; const val = v ?? f.def ?? ''; let ctl;
  if (f.type === 'select') ctl = `<select id="${id}" name="${f.k}">${f.blank ? `<option value="">${f.blank}</option>` : ''}${f.opts.map(o => { const ov = o.v ?? o, ol = o.l ?? o; return `<option value="${esc(ov)}"${String(val) === String(ov) ? ' selected' : ''}>${esc(ol)}</option>`; }).join('')}</select>`;
  else if (f.type === 'textarea') ctl = `<textarea id="${id}" name="${f.k}" rows="3">${esc(val)}</textarea>`;
  else if (f.type === 'check') ctl = `<label class="chk"><input type="checkbox" id="${id}" name="${f.k}" ${val ? 'checked' : ''}> ${f.text}</label>`;
  else if (f.type === 'multi') ctl = `<div class="multi">${f.opts.map(o => `<label class="chk"><input type="checkbox" name="${f.k}" value="${o.v}" ${(val || []).includes(o.v) ? 'checked' : ''}> ${esc(o.l)}</label>`).join('') || '<small>Aucun élément disponible</small>'}</div>`;
  else ctl = `<input id="${id}" name="${f.k}" type="${f.type || 'text'}" value="${esc(val)}" ${f.min != null ? `min="${f.min}"` : ''} ${f.step ? `step="${f.step}"` : ''} placeholder="${esc(f.ph || '')}" ${f.type === 'email' ? 'autocomplete="off"' : ''}>`;
  return `<div class="field${f.full ? ' full' : ''}"><label for="${id}">${f.label || ''}${f.req ? '<i title="Obligatoire"> *</i>' : ''}</label>${ctl}${f.help ? `<small>${f.help}</small>` : ''}</div>`;
}
function openForm({ title, fields, values = {}, submit = 'Enregistrer', onSave, intro = '' }) {
  openDlg(`<form class="form" novalidate><header><h3>${title}</h3><button type="button" class="icon" data-close aria-label="Fermer">${ic('x')}</button></header>${intro ? `<p class="intro">${intro}</p>` : ''}<div class="grid">${fields.map(f => fieldHtml(f, values[f.k])).join('')}</div><p class="ferr" role="alert"></p><footer><button type="button" class="btn ghost" data-close>Annuler</button><button class="btn primary">${submit}</button></footer></form>`);
  const form = $('#dlg form');
  form.onsubmit = e => {
    e.preventDefault(); const v = {}; const bad = [];
    for (const f of fields) {
      const el = form.elements[f.k];
      if (f.type === 'check') v[f.k] = el.checked;
      else if (f.type === 'multi') v[f.k] = $$(`input[name="${f.k}"]:checked`, form).map(x => +x.value);
      else { let x = el.value.trim(); if (f.type === 'number' || f.num) x = x === '' ? '' : Number(x); v[f.k] = x; }
      const empty = v[f.k] === '' || v[f.k] == null || (Array.isArray(v[f.k]) && !v[f.k].length);
      if (f.req && empty) bad.push(f);
      else if (f.type === 'number' && !empty && (Number.isNaN(v[f.k]) || (f.min != null && v[f.k] < f.min))) bad.push({ ...f, msg: `${f.label} doit être un nombre ≥ ${f.min ?? 0}` });
    }
    $$('[aria-invalid]', form).forEach(x => x.removeAttribute('aria-invalid'));
    if (bad.length) { bad.forEach(f => { const el = form.elements[f.k]; if (el && el.setAttribute) el.setAttribute('aria-invalid', 'true'); }); $('.ferr', form).textContent = bad[0].msg || `Renseignez : ${bad.map(f => f.label).join(', ')}.`; return; }
    const err = onSave(v);
    if (err) { $('.ferr', form).textContent = err; return; }
    closeDlg();
  };
  const first = form.querySelector('input,select,textarea'); if (first) first.focus();
}

/* ---------- Badges, nid d'abeille, graphiques ---------- */
const TONE = { 'Active': 'ok', 'Actif': 'ok', 'En cours': 'ok', 'Bon': 'ok', 'Payé': 'ok', 'Résolue': 'ok', 'Excellente': 'ok', 'Bonne': 'ok', 'OK': 'ok', 'Fort': 'ok', 'Terminée': 'mute', 'Inactive': 'mute', 'Inactif': 'mute', 'Hors service': 'dark', 'Morte': 'dark', 'Prévue': 'info', 'En préparation': 'info', 'Moyen': 'warn', 'Moyenne': 'warn', 'Partiel': 'warn', 'Stock bas': 'warn', 'Faible': 'low', 'Orpheline': 'low', 'Ouverte': 'low', 'Non payé': 'low', 'Rupture': 'danger', 'Critique': 'danger', 'Élevée': 'danger', 'Essaimée': 'info', 'À surveiller': 'low' };
const badge = (t, tone) => `<span class="badge ${tone || TONE[t] || 'mute'}">${esc(t)}</span>`;
const hexCls = r => r.statut === 'Hors service' ? 'off' : r.statut === 'Inactive' ? 'idle' : ({ Bon: 'good', Moyen: 'mid', Faible: 'low' }[r.etat] || 'good');
function honey(ruches, { per = 6, size = 52 } = {}) {
  const al = new Set(tbl('alertes').filter(a => a.statut === 'Ouverte').map(a => a.ruche));
  let rows = '';
  for (let i = 0; i < ruches.length; i += per) rows += `<div class="hexrow">${ruches.slice(i, i + per).map(r => `<button class="hex ${hexCls(r)}${al.has(r.id) ? ' alert' : ''}" data-act="view-ruche" data-id="${r.id}" title="${esc(r.code)} · ${esc(r.statut)} · état ${esc(r.etat.toLowerCase())}${al.has(r.id) ? ' · alerte ouverte' : ''}" aria-label="Ruche ${esc(r.code)}, ${esc(r.statut)}, état ${esc(r.etat)}${al.has(r.id) ? ', alerte ouverte' : ''}"><span>${esc(r.code.slice(-2))}</span></button>`).join('')}</div>`;
  return `<div class="honey" style="--hx:${size}px">${rows}</div>`;
}
const HEX_LEGEND = `<ul class="legend"><li><i class="sw good"></i>Bon état</li><li><i class="sw mid"></i>Moyen</li><li><i class="sw low"></i>Faible</li><li><i class="sw idle"></i>Inactive</li><li><i class="sw off"></i>Hors service</li><li><i class="sw dot"></i>Alerte ouverte</li></ul>`;
function niceMax(m) { const p = 10 ** Math.floor(Math.log10(m)); const n = m / p; return (n <= 1 ? 1 : n <= 2 ? 2 : n <= 5 ? 5 : 10) * p; }
function barChart(labels, series, { h = 210, fmt = n => fN(n, 0), unit = '' } = {}) {
  const W = 560, pl = 44, pb = 26, pt = 12, pr = 8; const max = niceMax(Math.max(1, ...series.flatMap(s => s.data)));
  const bw = (W - pl - pr) / labels.length, gw = bw * 0.72, sw = gw / series.length; let g = '';
  for (let i = 0; i <= 4; i++) { const y = pt + (h - pt - pb) * (1 - i / 4); g += `<line x1="${pl}" x2="${W - pr}" y1="${y}" y2="${y}" class="gl"/><text x="${pl - 6}" y="${y + 4}" text-anchor="end" class="ax">${fmt(max * i / 4)}</text>`; }
  labels.forEach((l, i) => {
    g += `<text x="${pl + i * bw + bw / 2}" y="${h - 8}" text-anchor="middle" class="ax">${l}</text>`;
    series.forEach((s, k) => { const v = s.data[i]; const bh = (h - pt - pb) * v / max; if (v > 0) g += `<rect x="${pl + i * bw + (bw - gw) / 2 + k * sw}" y="${h - pb - bh}" width="${Math.max(2, sw - 2)}" height="${bh}" rx="3" fill="${s.color}"><title>${l} · ${s.name} : ${fmt(v)} ${unit}</title></rect>`; });
  });
  return `<svg viewBox="0 0 ${W} ${h}" class="chart" role="img" aria-label="${esc(series.map(s => s.name).join(' et '))} par mois">${g}</svg>`;
}
function ring(pct, label) {
  const R = 40, C = 2 * Math.PI * R;
  return `<div class="ring"><svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="${R}" class="rbg"/><circle cx="50" cy="50" r="${R}" class="rfg" stroke-dasharray="${C * pct / 100} ${C}" transform="rotate(-90 50 50)"/></svg><strong>${fN(pct, 0)}%</strong><span>${label}</span></div>`;
}

/* ---------- Tableau générique : recherche, filtres, tri, pagination ---------- */
const UI = {}, TB = {};
function table(id, cfg) {
  TB[id] = cfg; const u = UI[id] = UI[id] || { q: '', sort: cfg.sort || null, page: 1, f: {} };
  return `<div class="tbl"><div class="tools"><label class="search">${ic('search', 16)}<input type="search" placeholder="${cfg.ph || 'Rechercher'}" value="${esc(u.q)}" data-tq="${id}" aria-label="Rechercher"></label>${(cfg.filters || []).map(f => `<select data-tf="${id}" data-k="${f.k}" aria-label="${esc(f.label)}"><option value="">${f.label}</option>${f.opts().map(o => { const ov = o.v ?? o; return `<option value="${esc(ov)}"${String(u.f[f.k] ?? '') === String(ov) ? ' selected' : ''}>${esc(o.l ?? o)}</option>`; }).join('')}</select>`).join('')}${cfg.tools || ''}</div><div id="tb-${id}">${tableBody(id)}</div></div>`;
}
function tableBody(id) {
  const c = TB[id], u = UI[id]; let rows = c.rows(); const q = u.q.trim().toLowerCase();
  if (q) rows = rows.filter(r => c.cols.some(col => String(col.v ? col.v(r) : r[col.k] ?? '').toLowerCase().includes(q)));
  (c.filters || []).forEach(f => { const v = u.f[f.k]; if (v) rows = rows.filter(r => f.test ? f.test(r, v) : String(f.get ? f.get(r) : r[f.k]) === v); });
  if (u.sort) { const col = c.cols.find(x => x.k === u.sort.k); if (col) { const g = r => col.v ? col.v(r) : r[col.k]; rows = [...rows].sort((a, b) => { const x = g(a), y = g(b); const cmp = typeof x === 'number' && typeof y === 'number' ? x - y : String(x ?? '').localeCompare(String(y ?? ''), 'fr', { numeric: true }); return u.sort.dir * cmp; }); } }
  const per = c.per || 8, pages = Math.max(1, Math.ceil(rows.length / per)); u.page = Math.min(u.page, pages);
  if (!rows.length) return `<div class="empty">${c.empty || 'Aucun résultat. Modifiez la recherche ou les filtres.'}</div>`;
  const sl = rows.slice((u.page - 1) * per, u.page * per);
  const pg = []; for (let p = 1; p <= pages; p++) pg.push(`<button class="pg${p === u.page ? ' on' : ''}" data-pg="${id}:${p}" aria-label="Page ${p}"${p === u.page ? ' aria-current="page"' : ''}>${p}</button>`);
  return `<div class="tscroll"><table><thead><tr>${c.cols.map(col => { const on = u.sort && u.sort.k === col.k; return `<th ${on ? `aria-sort="${u.sort.dir > 0 ? 'ascending' : 'descending'}"` : ''}><button class="th" data-sort="${id}:${col.k}">${col.label}<span class="sa">${on ? (u.sort.dir > 0 ? '▲' : '▼') : ''}</span></button></th>`; }).join('')}${c.actions ? '<th><span class="sr">Actions</span></th>' : ''}</tr></thead><tbody>${sl.map(r => `<tr>${c.cols.map(col => `<td data-l="${col.label}" class="${col.cls || ''}">${col.r ? col.r(r) : esc(r[col.k] ?? '—')}</td>`).join('')}${c.actions ? `<td class="act">${c.actions(r)}</td>` : ''}</tr>`).join('')}</tbody></table></div><div class="pager"><span>${rows.length} résultat${rows.length > 1 ? 's' : ''}${rows.length > per ? ` · page ${u.page} sur ${pages}` : ''}</span>${pages > 1 ? `<div>${pg.join('')}</div>` : ''}</div>`;
}
const refreshTable = id => { const el = $('#tb-' + id); if (el) el.innerHTML = tableBody(id); };
const iconBtn = (act, id, icon, label, cls = '') => `<button class="icon ${cls}" data-act="${act}" data-id="${id}" title="${label}" aria-label="${label}">${ic(icon, 16)}</button>`;

/* ---------- Données dérivées ---------- */
const rucherNom = id => (S.ruchers.find(x => x.id === id) || {}).nom || '—';
const rucheCode = id => (S.ruches.find(x => x.id === id) || {}).code || '—';
const clientNom = id => (S.clients.find(x => x.id === id) || {}).nom || '—';
const campNom = id => id ? (S.campagnes.find(x => x.id === id) || {}).nom || '—' : '—';
const stockOf = pid => S.mouvements.filter(m => m.produit === pid).reduce((s, m) => s + (m.type === 'Entrée' ? m.qte : -m.qte), 0);
const stockEtat = p => { const s = stockOf(p.id); return s <= 0 ? 'Rupture' : s <= p.seuil ? 'Stock bas' : 'OK'; };
const venteStatut = v => v.paye >= v.total ? 'Payé' : v.paye > 0 ? 'Partiel' : 'Non payé';
const sumF = t => tbl('finances').filter(f => f.type === t).reduce((s, f) => s + f.montant, 0);
const byMonth = (rows, k, v, year = '2026') => { const a = Array(12).fill(0); rows.filter(r => String(r[k]).startsWith(year)).forEach(r => a[+r[k].slice(5, 7) - 1] += v(r)); return a; };
function stats() {
  const e = EX(); if (cache[e]) return cache[e];
  const ruches = tbl('ruches'), act = ruches.filter(r => r.statut === 'Active');
  const miel = tbl('recoltes').filter(r => r.produit.startsWith('Miel') && r.unite === 'kg').reduce((s, r) => s + r.qte, 0);
  const rec = sumF('Recette'), dep = sumF('Dépense');
  return cache[e] = {
    t: new Date(), ruchers: tbl('ruchers').length, ruches: ruches.length, actives: act.length, colonies: tbl('colonies').filter(c => c.statut !== 'Morte').length,
    campagnes: tbl('campagnes').filter(c => c.statut === 'En cours').length, stockBas: tbl('produits').filter(p => stockEtat(p) !== 'OK').length,
    miel, recolte: tbl('recoltes').reduce((s, r) => s + r.qte, 0), rec, dep, marge: rec - dep, prodMoy: act.length ? miel / act.length : 0, taux: ruches.length ? act.length / ruches.length * 100 : 0
  };
}
function alertChecks(a) {
  const iv = tbl('interventions').filter(i => i.alerte === a.id);
  const match = iv.filter(i => (a.colonie && i.colonie === a.colonie) || i.ruche === a.ruche);
  return [
    { ok: !!(a.description && a.gravite), l: 'Un problème a bien été signalé' },
    { ok: iv.length > 0, l: 'Une intervention a été enregistrée' },
    { ok: match.length > 0, l: 'L’intervention concerne la colonie ou la ruche signalée' },
    { ok: match.some(i => i.date && i.desc), l: 'La date et la description de l’intervention sont renseignées' }
  ];
}

/* ---------- Pages communes : en-tête ---------- */
const head = (t, sub, btn = '') => `<div class="phead"><div><h1>${t}</h1>${sub ? `<p>${sub}</p>` : ''}</div><div class="pact">${btn}</div></div>`;
const addBtn = (act, label) => `<button class="btn primary" data-act="${act}">${ic('plus', 16)}${label}</button>`;
const spark = rows => rows;

/* ---------- Tableau de bord ---------- */
function pgDashboard() {
  const u = me(), s = stats(), resp = u.role === 'responsable', ex = exploitation();
  const ruches = tbl('ruches'), ruchers = tbl('ruchers');
  const alertes = tbl('alertes').filter(a => a.statut === 'Ouverte').sort((a, b) => b.date.localeCompare(a.date));
  const stocks = tbl('produits').filter(p => stockEtat(p) !== 'OK');
  const acts = [...tbl('activites')].sort((a, b) => b.date.localeCompare(a.date)).slice(0, 6);
  const kpi = (v, l, ico, href) => `<a class="kpi" href="${href}">${ic(ico, 20)}<strong>${v}</strong><span>${l}</span></a>`;
  const parMois = byMonth(tbl('recoltes'), 'date', r => r.qte);
  const parRucher = ruchers.map(r => ({ n: r.nom, v: tbl('recoltes').filter(x => x.rucher === r.id).reduce((a, x) => a + x.qte, 0) })); const mx = Math.max(1, ...parRucher.map(x => x.v));
  return `${head(`Bonjour ${esc(u.nom.split(' ')[0])}`, `${esc(ex.nom)} · ${esc(ex.loc)}`, `<span class="chip" title="Les statistiques sont mises en cache jusqu’à la prochaine modification">${ic('check', 14)} Statistiques en cache · ${s.t.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</span>`)}
  <section class="hero ${resp ? '' : 'solo'}">
    <div class="panel hive-panel"><div class="ph"><h2>Vos ruches aujourd’hui</h2><a href="#ruches" class="lnk">Voir toutes les ruches</a></div>
      <div class="hive-groups">${ruchers.map(r => `<div class="hg"><h3>${esc(r.nom)}<small>${ruches.filter(x => x.rucher === r.id).length} ruches</small></h3>${honey(ruches.filter(x => x.rucher === r.id), { per: 4, size: 50 })}</div>`).join('') || '<div class="empty">Aucun rucher pour le moment.</div>'}</div>${HEX_LEGEND}</div>
    ${resp ? `<div class="panel marge"><h2>Marge simplifiée</h2><div class="big ${s.marge < 0 ? 'neg' : ''}">${fAr(s.marge)}</div><p class="muted">Recettes − dépenses depuis le début de l’année</p><div class="mini-ch">${barChart(MOIS, [{ name: 'Recettes', color: '#14291D', data: byMonth(tbl('finances').filter(f => f.type === 'Recette'), 'date', f => f.montant) }, { name: 'Dépenses', color: '#B3321F', data: byMonth(tbl('finances').filter(f => f.type === 'Dépense'), 'date', f => f.montant) }], { h: 150, fmt: n => n >= 1e6 ? fN(n / 1e6, 1) + ' M' : fN(n / 1e3, 0) + ' k', unit: 'Ar' })}</div>
      <div class="duo"><div><span>Recettes</span><strong>${fAr(s.rec)}</strong><i style="--w:${s.rec ? 100 : 0}%" class="bar g"></i></div><div><span>Dépenses</span><strong>${fAr(s.dep)}</strong><i style="--w:${s.rec ? Math.min(100, s.dep / s.rec * 100) : 100}%" class="bar r"></i></div></div></div>` : ''}
  </section>
  <section class="kpis">${kpi(s.ruchers, 'Ruchers', 'grid', '#ruchers')}${kpi(s.ruches, 'Ruches', 'hex', '#ruches')}${kpi(s.actives, 'Ruches actives', 'check', '#ruches')}${kpi(s.colonies, 'Colonies suivies', 'heart', '#colonies')}${resp ? kpi(s.campagnes, 'Campagnes en cours', 'flag', '#campagnes') : ''}${kpi(s.stockBas, 'Stocks à surveiller', 'box', '#stocks')}</section>
  <section class="grid2">
    <div class="panel"><h2>Indicateurs de production</h2><div class="inds"><div class="ind"><strong>${fN(s.prodMoy)} kg</strong><span>Production moyenne de miel par ruche active</span><small>${fN(s.miel)} kg de miel pour ${s.actives} ruches actives</small></div>${ring(s.taux, 'Ruches actives')}</div></div>
    <div class="panel"><h2>Récoltes par mois, en kg</h2>${barChart(MOIS, [{ name: 'Récoltes', color: '#F4A100', data: parMois }], { unit: 'kg' })}</div>
  </section>
  <section class="grid3">
    <div class="panel"><div class="ph"><h2>Alertes à suivre</h2><a href="#sante" class="lnk">Santé des colonies</a></div>${alertes.length ? `<ul class="list">${alertes.slice(0, 4).map(a => `<li><span>${badge(a.gravite)}</span><div><strong>${esc(rucheCode(a.ruche))}</strong><p>${esc(a.description)}</p></div><time>${fD(a.date)}</time></li>`).join('')}</ul>` : '<div class="empty">Aucune alerte ouverte. Les colonies se portent bien.</div>'}${stocks.length ? `<h3 class="sub">Stocks bas</h3><ul class="list">${stocks.map(p => `<li><span>${badge(stockEtat(p))}</span><div><strong>${esc(p.nom)}</strong><p>${fN(stockOf(p.id), 2)} ${esc(p.unite)} restants, seuil ${p.seuil}</p></div></li>`).join('')}</ul>` : ''}</div>
    <div class="panel"><div class="ph"><h2>Activités récentes</h2><a href="#activites" class="lnk">Tout voir</a></div><ul class="list">${acts.map(a => `<li><span class="dot"></span><div><strong>${esc(a.type)} · ${esc(rucheCode(a.cible))}</strong><p>${esc(a.resp)}</p></div><time>${fD(a.date)}</time></li>`).join('')}</ul></div>
    <div class="panel"><h2>Récolte par rucher</h2><div class="hbars">${parRucher.map(x => `<div><span>${esc(x.n)}</span><i style="--w:${x.v / mx * 100}%"></i><b>${fN(x.v)} kg</b></div>`).join('')}</div></div>
  </section>`;
}

/* ---------- Ruchers ---------- */
function pgRuchers() {
  const rs = tbl('ruchers'); const ru = tbl('ruches');
  return `${head('Ruchers', 'Les emplacements où sont installées vos ruches.', can('ruchers', 'create') ? addBtn('add-ruchers', 'Ajouter un rucher') : '')}
  <div class="cards">${rs.map(r => { const hv = ru.filter(x => x.rucher === r.id); return `<article class="card rucher"><div class="ch"><div><h3>${esc(r.nom)}</h3><p class="muted">${esc(r.code)} · ${esc(r.loc)}</p></div>${badge(r.etat)}</div><p>${esc(r.desc) || '<span class="muted">Pas de description.</span>'}</p>${honey(hv, { per: 6, size: 40 })}<div class="cf"><span><b>${hv.length}</b> ruches, <b>${hv.filter(x => x.statut === 'Active').length}</b> actives</span><span class="muted">Installé le ${fD(r.date)}</span></div>${can('ruchers', 'edit') ? `<div class="ca">${iconBtn('edit-ruchers', r.id, 'edit', 'Modifier le rucher')}${iconBtn('del-ruchers', r.id, 'trash', 'Supprimer le rucher', 'danger')}</div>` : ''}</article>`; }).join('') || '<div class="empty">Aucun rucher. Ajoutez le premier pour y installer des ruches.</div>'}</div>`;
}
/* ---------- Ruches ---------- */
function pgRuches() {
  UI.ruchesView = UI.ruchesView || 'hex'; const ruchers = tbl('ruchers');
  const tabs = `<div class="seg" role="tablist"><button role="tab" aria-selected="${UI.ruchesView === 'hex'}" data-act="rv" data-id="hex">Alvéoles</button><button role="tab" aria-selected="${UI.ruchesView === 'table'}" data-act="rv" data-id="table">Tableau</button></div>`;
  let body;
  if (UI.ruchesView === 'hex') body = `<div class="panel">${ruchers.map(r => `<div class="hg wide"><h3>${esc(r.nom)}<small>${esc(r.loc)}</small></h3>${honey(tbl('ruches').filter(x => x.rucher === r.id), { per: 8, size: 58 })}</div>`).join('') || '<div class="empty">Aucune ruche.</div>'}${HEX_LEGEND}</div>`;
  else body = table('ruches', {
    rows: () => tbl('ruches').map(r => ({ ...r, rucherNom: rucherNom(r.rucher) })), sort: { k: 'code', dir: 1 }, ph: 'Rechercher une ruche',
    cols: [{ k: 'code', label: 'Code' }, { k: 'nom', label: 'Nom' }, { k: 'type', label: 'Type' }, { k: 'rucherNom', label: 'Rucher' }, { k: 'etat', label: 'État', r: r => badge(r.etat) }, { k: 'statut', label: 'Statut', r: r => badge(r.statut) }, { k: 'date', label: 'Installation', r: r => fD(r.date) }],
    filters: [{ k: 'rucher', label: 'Tous les ruchers', opts: () => tbl('ruchers').map(r => ({ v: r.id, l: r.nom })) }, { k: 'statut', label: 'Tous les statuts', opts: () => ['Active', 'Inactive', 'Hors service'] }, { k: 'etat', label: 'Tous les états', opts: () => ['Bon', 'Moyen', 'Faible'] }],
    actions: r => iconBtn('view-ruche', r.id, 'eye', 'Voir la ruche') + (can('ruches', 'edit') ? iconBtn('edit-ruches', r.id, 'edit', 'Modifier') + iconBtn('del-ruches', r.id, 'trash', 'Supprimer', 'danger') : '')
  });
  return `${head('Ruches', 'Chaque ruche est identifiée et rattachée à un rucher.', tabs + (can('ruches', 'create') ? addBtn('add-ruches', 'Ajouter une ruche') : ''))}${body}`;
}
/* ---------- Colonies ---------- */
function pgColonies() {
  return `${head('Colonies', 'L’état et l’évolution des colonies installées dans les ruches.', can('colonies', 'create') ? addBtn('add-colonies', 'Ajouter une colonie') : '')}${table('colonies', {
    rows: () => tbl('colonies').map(c => { const h = S.ruches.find(x => x.id === c.ruche) || {}; return { ...c, rucheCode: h.code, rucherNom: rucherNom(h.rucher), rucherId: h.rucher }; }), sort: { k: 'code', dir: 1 }, ph: 'Rechercher une colonie',
    cols: [{ k: 'code', label: 'Colonie' }, { k: 'rucheCode', label: 'Ruche' }, { k: 'rucherNom', label: 'Rucher' }, { k: 'etat', label: 'État', r: r => badge(r.etat) }, { k: 'dev', label: 'Développement', r: r => badge(r.dev, r.dev === 'Fort' ? 'ok' : r.dev === 'Moyen' ? 'warn' : 'low') }, { k: 'reine', label: 'Reine' }, { k: 'statut', label: 'Statut', r: r => badge(r.statut) }],
    filters: [{ k: 'statut', label: 'Tous les statuts', opts: () => ['Active', 'Orpheline', 'Essaimée', 'Morte'] }, { k: 'dev', label: 'Tout développement', opts: () => ['Faible', 'Moyen', 'Fort'] }, { k: 'rucherId', label: 'Tous les ruchers', opts: () => tbl('ruchers').map(r => ({ v: r.id, l: r.nom })) }],
    actions: r => iconBtn('view-colonie', r.id, 'eye', 'Voir l’historique') + (can('colonies', 'edit') ? iconBtn('edit-colonies', r.id, 'edit', 'Modifier') + iconBtn('del-colonies', r.id, 'trash', 'Supprimer', 'danger') : '')
  })}`;
}
/* ---------- Campagnes ---------- */
const campKg = c => tbl('recoltes').filter(r => r.campagne === c.id).reduce((s, r) => s + r.qte, 0);
function pgCampagnes() {
  const cs = tbl('campagnes'); const mx = Math.max(1, ...cs.map(campKg));
  return `${head('Campagnes', 'Les périodes de production et leurs résultats.', addBtn('add-campagnes', 'Créer une campagne'))}
  <div class="panel"><h2>Comparer les campagnes</h2><div class="hbars">${cs.map(c => `<div><span>${esc(c.nom)}</span><i style="--w:${campKg(c) / mx * 100}%"></i><b>${fN(campKg(c))} kg</b></div>`).join('')}</div></div>
  ${table('campagnes', {
    rows: () => tbl('campagnes').map(c => ({ ...c, nb: c.ruchers.length, kg: campKg(c), cout: tbl('activites').filter(a => a.campagne === c.id).reduce((s, a) => s + a.cout, 0) })), sort: { k: 'debut', dir: -1 }, ph: 'Rechercher une campagne',
    cols: [{ k: 'code', label: 'Code' }, { k: 'nom', label: 'Campagne' }, { k: 'debut', label: 'Période', r: r => `${fD(r.debut)} au ${fD(r.finReelle || r.finPrev)}` }, { k: 'type', label: 'Production' }, { k: 'statut', label: 'Statut', r: r => badge(r.statut) }, { k: 'nb', label: 'Ruchers', cls: 'num' }, { k: 'kg', label: 'Récolté', cls: 'num', r: r => fN(r.kg) + ' kg' }, { k: 'cout', label: 'Coût des activités', cls: 'num', r: r => fAr(r.cout) }],
    filters: [{ k: 'statut', label: 'Tous les statuts', opts: () => ['Prévue', 'En cours', 'Terminée'] }],
    actions: r => iconBtn('edit-campagnes', r.id, 'edit', 'Modifier') + iconBtn('del-campagnes', r.id, 'trash', 'Supprimer', 'danger')
  })}`;
}
/* ---------- Activités ---------- */
const daysAgo = n => { const d = new Date(TODAY + 'T00:00:00'); d.setDate(d.getDate() - n); return d.toISOString().slice(0, 10); };
function pgActivites() {
  return `${head('Activités et interventions', 'Inspections, entretien, nourrissement, récoltes : tout ce qui est fait sur les ruches.', can('activites', 'create') ? addBtn('add-activites', 'Enregistrer une activité') : '')}${table('activites', {
    rows: () => tbl('activites').map(a => { const h = S.ruches.find(x => x.id === a.cible) || {}; return { ...a, rucheCode: h.code, rucherId: h.rucher, rucherNom: rucherNom(h.rucher), campNom: campNom(a.campagne) }; }), sort: { k: 'date', dir: -1 }, ph: 'Rechercher',
    cols: [{ k: 'date', label: 'Date', r: r => fD(r.date) }, { k: 'type', label: 'Activité' }, { k: 'rucheCode', label: 'Ruche' }, { k: 'rucherNom', label: 'Rucher' }, { k: 'resp', label: 'Responsable' }, { k: 'cout', label: 'Coût', cls: 'num', r: r => r.cout ? fAr(r.cout) : '—' }, { k: 'campNom', label: 'Campagne' }],
    filters: [{ k: 'type', label: 'Tous les types', opts: () => ACT_TYPES }, { k: 'rucherId', label: 'Tous les ruchers', opts: () => tbl('ruchers').map(r => ({ v: r.id, l: r.nom })) }, { k: 'campagne', label: 'Toutes les campagnes', opts: () => tbl('campagnes').map(c => ({ v: c.id, l: c.nom })) }, { k: 'p', label: 'Toute période', opts: () => [{ v: '30', l: '30 derniers jours' }, { v: '90', l: '3 derniers mois' }, { v: '365', l: '12 derniers mois' }], test: (r, v) => r.date >= daysAgo(+v) }],
    actions: r => can('activites', 'edit') ? iconBtn('edit-activites', r.id, 'edit', 'Modifier') + iconBtn('del-activites', r.id, 'trash', 'Supprimer', 'danger') : ''
  })}`;
}
const ACT_TYPES = ['Inspection', "Vérification de l'état", 'Nettoyage et entretien', 'Nourrissement', 'Réparation du matériel', 'Intervention sanitaire', 'Préparation de récolte', 'Récolte'];
const GRAV = ['Faible', 'Moyenne', 'Élevée', 'Critique'];

/* ---------- Santé des colonies ---------- */
function pgSante() {
  const f = UI.santeF = UI.santeF || 'Ouverte';
  const all = tbl('alertes').sort((a, b) => b.date.localeCompare(a.date)); const list = all.filter(a => f === 'Toutes' || a.statut === f);
  const seg = `<div class="seg">${['Ouverte', 'Résolue', 'Toutes'].map(x => `<button aria-selected="${f === x}" data-act="sf" data-id="${x}">${x === 'Ouverte' ? `Ouvertes (${all.filter(a => a.statut === 'Ouverte').length})` : x === 'Résolue' ? 'Résolues' : 'Toutes'}</button>`).join('')}</div>`;
  return `${head('Santé des colonies', 'Signalez un problème, enregistrez l’intervention, puis clôturez l’alerte. Ce module ne remplace pas l’avis d’un spécialiste.', seg + (can('sante', 'create') ? addBtn('add-alerte', 'Signaler un problème') : ''))}
  <div class="alerts">${list.map(a => {
    const iv = tbl('interventions').filter(i => i.alerte === a.id).sort((x, y) => x.date.localeCompare(y.date)); const chk = alertChecks(a); const ready = chk.every(c => c.ok);
    return `<article class="alert-card g-${a.gravite}"><div class="ah"><div>${badge(a.gravite)} ${badge(a.statut)}</div><time>${fD(a.date)}</time></div><h3>Ruche ${esc(rucheCode(a.ruche))}${a.colonie ? ` · colonie ${esc((S.colonies.find(c => c.id === a.colonie) || {}).code)}` : ''}</h3><p>${esc(a.description)}</p><p class="muted">Signalé par ${esc(a.par)}</p>
      ${iv.length ? `<ol class="tl">${iv.map(i => `<li><b>${fD(i.date)}</b> ${esc(i.desc)} <span class="muted">— ${esc(i.resp)}</span></li>`).join('')}</ol>` : (a.statut === 'Ouverte' ? `<p class="block">${ic('lock', 14)} Clôture bloquée : aucune intervention enregistrée.</p>` : '')}
      ${a.statut === 'Ouverte' ? `<div class="aa">${can('sante', 'intervene') ? `<button class="btn" data-act="add-interv" data-id="${a.id}">${ic('plus', 16)}Enregistrer une intervention</button>` : ''}${can('sante', 'close') ? `<button class="btn ${ready ? 'primary' : 'ghost'}" data-act="close-alerte" data-id="${a.id}">${ic('check', 16)}Clôturer l’alerte</button>` : ''}</div>` : `<p class="muted">Clôturée le ${fD(a.clos)}</p>`}</article>`;
  }).join('') || '<div class="empty">Aucune alerte dans cette liste.</div>'}</div>`;
}
/* ---------- Stocks ---------- */
function pgStocks() {
  const resp = can('stocks', 'create');
  return `${head('Produits et stocks', 'Matériel, consommables et produits utilisés. Le stock ne peut jamais devenir négatif.', resp ? addBtn('add-produits', 'Ajouter un produit') : '')}${table('stocks', {
    rows: () => tbl('produits').map(p => ({ ...p, stock: stockOf(p.id), etat: stockEtat(p) })), sort: { k: 'nom', dir: 1 }, ph: 'Rechercher un produit',
    cols: [{ k: 'nom', label: 'Produit' }, { k: 'cat', label: 'Catégorie' }, { k: 'stock', label: 'En stock', cls: 'num', r: r => `<b>${fN(r.stock, 2)}</b> ${esc(r.unite)}` }, { k: 'seuil', label: 'Seuil d’alerte', cls: 'num' }, { k: 'etat', label: 'État', r: r => badge(r.etat) }],
    filters: [{ k: 'cat', label: 'Toutes les catégories', opts: () => [...new Set(tbl('produits').map(p => p.cat))] }, { k: 'etat', label: 'Tous les états', opts: () => ['OK', 'Stock bas', 'Rupture'] }],
    actions: r => (resp ? iconBtn('mv-in', r.id, 'in', 'Entrée de stock') : '') + (can('stocks', 'use') ? iconBtn('mv-out', r.id, 'out', 'Sortie de stock') : '') + iconBtn('mv-hist', r.id, 'list', 'Historique des mouvements') + (resp ? iconBtn('edit-produits', r.id, 'edit', 'Modifier') + iconBtn('del-produits', r.id, 'trash', 'Supprimer', 'danger') : '')
  })}`;
}
/* ---------- Récoltes ---------- */
function pgRecoltes() {
  const rs = tbl('recoltes'); const tot = {}; rs.forEach(r => tot[r.produit] = (tot[r.produit] || 0) + r.qte);
  return `${head('Récoltes', 'Les produits obtenus, par rucher et par campagne.', can('recoltes', 'create') ? addBtn('add-recoltes', 'Enregistrer une récolte') : '')}
  <div class="kpis small">${Object.entries(tot).map(([k, v]) => `<div class="kpi static">${ic('drop', 20)}<strong>${fN(v)} kg</strong><span>${esc(k)}</span></div>`).join('')}</div>
  ${table('recoltes', {
    rows: () => tbl('recoltes').map(r => ({ ...r, rucherNom: rucherNom(r.rucher), campNom: campNom(r.campagne) })), sort: { k: 'date', dir: -1 }, ph: 'Rechercher une récolte',
    cols: [{ k: 'date', label: 'Date', r: r => fD(r.date) }, { k: 'produit', label: 'Produit' }, { k: 'qte', label: 'Quantité', cls: 'num', r: r => `${fN(r.qte)} ${esc(r.unite)}` }, { k: 'rucherNom', label: 'Rucher' }, { k: 'campNom', label: 'Campagne' }, { k: 'qualite', label: 'Qualité', r: r => badge(r.qualite) }],
    filters: [{ k: 'produit', label: 'Tous les produits', opts: () => [...new Set(tbl('recoltes').map(r => r.produit))] }, { k: 'rucher', label: 'Tous les ruchers', opts: () => tbl('ruchers').map(r => ({ v: r.id, l: r.nom })) }, { k: 'campagne', label: 'Toutes les campagnes', opts: () => tbl('campagnes').map(c => ({ v: c.id, l: c.nom })) }],
    actions: r => can('recoltes', 'edit') ? iconBtn('edit-recoltes', r.id, 'edit', 'Modifier') + iconBtn('del-recoltes', r.id, 'trash', 'Supprimer', 'danger') : ''
  })}`;
}
/* ---------- Clients ---------- */
function pgClients() {
  return `${head('Clients', 'Les acheteurs de votre exploitation. Ils n’ont pas de compte sur Miel Poops.', addBtn('add-clients', 'Ajouter un client'))}${table('clients', {
    rows: () => tbl('clients').map(c => { const v = tbl('ventes').filter(x => x.client === c.id); return { ...c, nbV: v.length, tot: v.reduce((s, x) => s + x.total, 0) }; }), sort: { k: 'nom', dir: 1 }, ph: 'Rechercher un client',
    cols: [{ k: 'nom', label: 'Client' }, { k: 'type', label: 'Type', r: r => badge(r.type, r.type === 'Professionnel' ? 'info' : 'mute') }, { k: 'tel', label: 'Téléphone' }, { k: 'email', label: 'E-mail' }, { k: 'nbV', label: 'Achats', cls: 'num' }, { k: 'tot', label: 'Total acheté', cls: 'num', r: r => fAr(r.tot) }],
    filters: [{ k: 'type', label: 'Tous les types', opts: () => ['Particulier', 'Professionnel'] }],
    actions: r => iconBtn('view-client', r.id, 'eye', 'Voir l’historique') + iconBtn('edit-clients', r.id, 'edit', 'Modifier') + iconBtn('del-clients', r.id, 'trash', 'Supprimer', 'danger')
  })}`;
}
/* ---------- Ventes ---------- */
function pgVentes() {
  return `${head('Ventes', 'Historique des ventes et état des paiements.', addBtn('add-ventes', 'Nouvelle vente'))}${table('ventes', {
    rows: () => tbl('ventes').map(v => ({ ...v, clientNom: clientNom(v.client), statut: venteStatut(v), reste: v.total - v.paye, resume: v.lignes.map(l => `${l.q} × ${l.p}`).join(', ') })), sort: { k: 'date', dir: -1 }, ph: 'Rechercher une vente',
    cols: [{ k: 'date', label: 'Date', r: r => fD(r.date) }, { k: 'clientNom', label: 'Client' }, { k: 'resume', label: 'Produits vendus', r: r => `<span class="clamp">${esc(r.resume)}</span>` }, { k: 'total', label: 'Montant', cls: 'num', r: r => `<b>${fAr(r.total)}</b>` }, { k: 'reste', label: 'Reste à payer', cls: 'num', r: r => r.reste ? fAr(r.reste) : '—' }, { k: 'statut', label: 'Paiement', r: r => badge(r.statut) }],
    filters: [{ k: 'client', label: 'Tous les clients', opts: () => tbl('clients').map(c => ({ v: c.id, l: c.nom })) }, { k: 'statut', label: 'Tous les paiements', opts: () => ['Payé', 'Partiel', 'Non payé'] }],
    actions: r => iconBtn('view-vente', r.id, 'eye', 'Voir la vente')
  })}`;
}
/* ---------- Finances ---------- */
const CAT_DEP = ['Matériel', 'Consommables', 'Nourriture des colonies', 'Entretien des équipements', 'Transport', 'Main-d’œuvre', 'Autres dépenses'];
const CAT_REC = ['Vente de miel', 'Vente d’autres produits', 'Autres revenus'];
function pgFinances() {
  const s = stats(); const fin = tbl('finances');
  return `${head('Finances', 'Un suivi simplifié des entrées et sorties d’argent, sans comptabilité complète.', addBtn('add-finances', 'Ajouter une opération'))}
  <section class="kpis fin"><div class="kpi static g">${ic('in', 20)}<strong>${fAr(s.rec)}</strong><span>Recettes</span></div><div class="kpi static r">${ic('out', 20)}<strong>${fAr(s.dep)}</strong><span>Dépenses</span></div><div class="kpi static m ${s.marge < 0 ? 'neg' : ''}">${ic('wallet', 20)}<strong>${fAr(s.marge)}</strong><span>Marge simplifiée = recettes − dépenses</span></div></section>
  <div class="panel"><h2>Recettes et dépenses par mois</h2>${barChart(MOIS, [{ name: 'Recettes', color: '#2F7D4A', data: byMonth(fin.filter(f => f.type === 'Recette'), 'date', f => f.montant) }, { name: 'Dépenses', color: '#C2553A', data: byMonth(fin.filter(f => f.type === 'Dépense'), 'date', f => f.montant) }], { fmt: n => n >= 1e6 ? fN(n / 1e6, 1) + ' M' : fN(n / 1e3, 0) + ' k', unit: 'Ar' })}<ul class="legend"><li><i class="sw ok"></i>Recettes</li><li><i class="sw red"></i>Dépenses</li></ul></div>
  ${table('finances', {
    rows: () => tbl('finances'), sort: { k: 'date', dir: -1 }, ph: 'Rechercher une opération',
    cols: [{ k: 'date', label: 'Date', r: r => fD(r.date) }, { k: 'type', label: 'Type', r: r => badge(r.type, r.type === 'Recette' ? 'ok' : 'low') }, { k: 'cat', label: 'Catégorie' }, { k: 'desc', label: 'Description' }, { k: 'montant', label: 'Montant', cls: 'num', r: r => `<b class="${r.type === 'Recette' ? 'pos' : 'neg'}">${r.type === 'Recette' ? '+' : '−'} ${fAr(r.montant)}</b>` }],
    filters: [{ k: 'type', label: 'Recettes et dépenses', opts: () => ['Recette', 'Dépense'] }, { k: 'cat', label: 'Toutes les catégories', opts: () => [...CAT_REC, ...CAT_DEP] }],
    actions: r => iconBtn('edit-finances', r.id, 'edit', 'Modifier') + iconBtn('del-finances', r.id, 'trash', 'Supprimer', 'danger')
  })}`;
}
/* ---------- Floraison ---------- */
function pgFloraison() {
  const y = UI.floY || 2026; const fl = tbl('floraisons'); const camps = tbl('campagnes'); const rec = tbl('recoltes').filter(r => r.date.startsWith(y));
  const s = new Date(y, 0, 1), e = new Date(y + 1, 0, 1);
  const pos = d => Math.max(0, Math.min(100, (new Date(d + 'T00:00:00') - s) / (e - s) * 100));
  const inYear = (a, b) => b >= `${y}-01-01` && a <= `${y}-12-31`;
  const bar = (a, b, cls, label, short) => `<div class="gbar ${cls}" style="left:${pos(a)}%;width:${Math.max(1.2, pos(b) - pos(a))}%" title="${esc(label)}"><span>${esc(short)}</span></div>`;
  const today = TODAY.startsWith(y) ? `<i class="today" style="left:${pos(TODAY)}%" title="Aujourd’hui"></i>` : '';
  const grid = `<div class="gmonths">${MOIS.map(m => `<span>${m}</span>`).join('')}</div>`;
  const row = (lab, sub, inner) => `<div class="grow"><div class="glab"><b>${esc(lab)}</b><small>${esc(sub)}</small></div><div class="gtrack">${today}${inner}</div></div>`;
  return `${head('Calendrier de floraison', 'Comparez les floraisons autour des ruchers avec vos campagnes et vos récoltes.', `<div class="seg"><button data-act="floy" data-id="${y - 1}" aria-label="Année précédente">‹</button><button aria-selected="true">${y}</button><button data-act="floy" data-id="${y + 1}" aria-label="Année suivante">›</button></div>` + (can('floraison', 'create') ? addBtn('add-floraisons', 'Ajouter une floraison') : ''))}
  <div class="panel gantt"><div class="grow gh"><div class="glab"></div><div class="gtrack">${grid}</div></div>
    ${fl.filter(f => inYear(f.debut, f.fin)).sort((a, b) => a.debut.localeCompare(b.debut)).map(f => row(f.plante, rucherNom(f.rucher), bar(f.debut, f.fin, ({ 'Prévue': 'fl-prev', 'En cours': 'fl-cours', 'Terminée': 'fl-fin' }[f.etat] || 'fl-prev'), `${f.plante} : du ${fD(f.debut)} au ${fD(f.fin)}`, f.plante))).join('') || '<div class="empty">Aucune floraison enregistrée cette année.</div>'}
    <div class="gsep">Campagnes</div>${camps.filter(c => inYear(c.debut, c.finReelle || c.finPrev)).map(c => row(c.nom, c.statut, bar(c.debut, c.finReelle || c.finPrev, 'camp', `${c.nom} : du ${fD(c.debut)} au ${fD(c.finReelle || c.finPrev)}`, c.nom))).join('') || '<div class="empty small">Aucune campagne cette année.</div>'}
    <div class="gsep">Récoltes</div>${row('Récoltes', `${fN(rec.reduce((a, r) => a + r.qte, 0))} kg`, rec.map(r => `<i class="mark" style="left:${pos(r.date)}%" title="${esc(r.produit)} · ${fN(r.qte)} kg · ${fD(r.date)}"></i>`).join(''))}</div>
  ${table('floraisons', {
    rows: () => tbl('floraisons').map(f => ({ ...f, rucherNom: rucherNom(f.rucher) })), sort: { k: 'debut', dir: -1 }, per: 6, ph: 'Rechercher une plante',
    cols: [{ k: 'plante', label: 'Plante' }, { k: 'rucherNom', label: 'Rucher' }, { k: 'debut', label: 'Début', r: r => fD(r.debut) }, { k: 'fin', label: 'Fin prévue', r: r => fD(r.fin) }, { k: 'etat', label: 'État', r: r => badge(r.etat) }, { k: 'obs', label: 'Observations' }],
    filters: [{ k: 'etat', label: 'Tous les états', opts: () => ['Prévue', 'En cours', 'Terminée'] }, { k: 'rucher', label: 'Tous les ruchers', opts: () => tbl('ruchers').map(r => ({ v: r.id, l: r.nom })) }],
    actions: r => can('floraison', 'edit') ? iconBtn('edit-floraisons', r.id, 'edit', 'Modifier') + iconBtn('del-floraisons', r.id, 'trash', 'Supprimer', 'danger') : ''
  })}`;
}
/* ---------- Équipe & mon exploitation ---------- */
function pgEquipe() {
  const team = S.users.filter(u => u.exp === EX());
  return `${head('Équipe', 'Ajoutez des agents et choisissez ce qu’ils peuvent faire. Par défaut, ils n’ont accès ni aux finances, ni aux ventes, ni aux paramètres.', addBtn('add-agent', 'Ajouter un agent'))}
  <div class="cards">${team.map(u => `<article class="card person"><div class="av">${esc(u.nom.split(' ').map(x => x[0]).join(''))}</div><div><h3>${esc(u.nom)}</h3><p class="muted">${esc(u.email)}</p><p>${badge(ROLE[u.role], u.role === 'responsable' ? 'info' : 'mute')} ${badge(u.actif ? 'Actif' : 'Inactif')}</p></div>
  ${u.role === 'agent' ? `<div class="perms"><label class="switch"><input type="checkbox" ${u.perms && u.perms.harvest ? 'checked' : ''} data-act="perm-harvest" data-id="${u.id}"><span></span>Peut enregistrer des récoltes</label><div class="ca">${iconBtn('toggle-agent', u.id, 'lock', u.actif ? 'Désactiver le compte' : 'Réactiver le compte')}${iconBtn('edit-agent', u.id, 'edit', 'Modifier')}</div></div>` : ''}</article>`).join('')}</div>`;
}
function pgExploitation() {
  const ex = exploitation(); const s = stats(); const row = (l, v) => `<div><dt>${l}</dt><dd>${v || '—'}</dd></div>`;
  return `${head('Mon exploitation', 'Les informations de votre exploitation.', `<button class="btn primary" data-act="edit-exp">${ic('edit', 16)}Modifier</button>`)}
  <div class="grid2"><div class="panel"><h2>${esc(ex.nom)}</h2><dl class="dl">${row('Code', esc(ex.code))}${row('Localisation', esc(ex.loc))}${row('Responsable', esc(ex.resp))}${row('Contact', esc(ex.contact))}${row('Description', esc(ex.desc))}${row('Nombre de ruches', s.ruches)}${row('Créée le', fD(ex.created))}${row('État', badge(ex.actif ? 'Actif' : 'Inactif'))}</dl></div>
  <div class="panel iso"><h2>Isolation des données</h2><p>Miel Poops est multi-exploitations : vos ruchers, ruches, stocks, ventes et finances sont rattachés à <b>${esc(ex.code)}</b>. Chaque requête est vérifiée côté serveur, pas seulement masquée dans l’interface.</p><button class="btn" data-act="test-403">${ic('shield', 16)}Tester l’accès à une autre exploitation</button><p id="iso-res" class="iso-res" aria-live="polite"></p></div></div>`;
}

/* ---------- Administration ---------- */
function pgApercu() {
  const ex = S.exploitations; const nR = S.ruches.length;
  return `${head('Vue d’ensemble de la plateforme', 'Les exploitations inscrites et l’activité récente.')}
  <section class="kpis"><div class="kpi static">${ic('building', 20)}<strong>${ex.length}</strong><span>Exploitations</span></div><div class="kpi static">${ic('check', 20)}<strong>${ex.filter(e => e.actif).length}</strong><span>Actives</span></div><div class="kpi static">${ic('users', 20)}<strong>${S.users.length}</strong><span>Utilisateurs</span></div><div class="kpi static">${ic('hex', 20)}<strong>${nR}</strong><span>Ruches suivies</span></div></section>
  <div class="grid2"><div class="panel"><h2>Exploitations</h2><ul class="list">${ex.map(e => `<li><span>${badge(e.actif ? 'Actif' : 'Inactif')}</span><div><strong>${esc(e.nom)}</strong><p>${esc(e.loc)} · ${S.ruches.filter(r => r.exp === e.id).length} ruches</p></div><time>${esc(e.code)}</time></li>`).join('')}</ul></div>
  <div class="panel"><h2>Dernières opérations</h2><ul class="list">${S.journal.slice(0, 6).map(j => `<li><span class="dot"></span><div><strong>${esc(j.m)}</strong><p>${esc(j.u)}</p></div><time>${fD(j.t.slice(0, 10))}</time></li>`).join('')}</ul></div></div>`;
}
function pgExploitations() {
  return `${head('Exploitations', 'Activez ou désactivez une exploitation. Une exploitation désactivée ne peut plus se connecter.', addBtn('add-exp', 'Ajouter une exploitation'))}${table('exps', {
    rows: () => S.exploitations.map(e => ({ ...e, nbR: S.ruches.filter(r => r.exp === e.id).length, nbU: S.users.filter(u => u.exp === e.id).length, etat: e.actif ? 'Actif' : 'Inactif' })), sort: { k: 'nom', dir: 1 }, ph: 'Rechercher une exploitation',
    cols: [{ k: 'code', label: 'Code' }, { k: 'nom', label: 'Exploitation' }, { k: 'loc', label: 'Localisation' }, { k: 'resp', label: 'Responsable' }, { k: 'nbR', label: 'Ruches', cls: 'num' }, { k: 'nbU', label: 'Utilisateurs', cls: 'num' }, { k: 'etat', label: 'État', r: r => badge(r.etat) }],
    filters: [{ k: 'etat', label: 'Tous les états', opts: () => ['Actif', 'Inactif'] }],
    actions: r => `<label class="switch"><input type="checkbox" ${r.actif ? 'checked' : ''} data-act="toggle-exp" data-id="${r.id}" aria-label="Activer ou désactiver ${esc(r.nom)}"><span></span></label>`
  })}`;
}
function pgUtilisateurs() {
  return `${head('Utilisateurs et rôles', 'Les comptes de la plateforme.', addBtn('add-user', 'Ajouter un utilisateur'))}${table('users', {
    rows: () => S.users.map(u => ({ ...u, roleL: ROLE[u.role], exN: u.exp ? S.exploitations.find(e => e.id === u.exp).nom : 'Plateforme', etat: u.actif ? 'Actif' : 'Inactif' })), sort: { k: 'nom', dir: 1 }, ph: 'Rechercher un utilisateur',
    cols: [{ k: 'nom', label: 'Nom' }, { k: 'email', label: 'E-mail' }, { k: 'roleL', label: 'Rôle', r: r => badge(r.roleL, r.role === 'admin' ? 'dark' : r.role === 'responsable' ? 'info' : 'mute') }, { k: 'exN', label: 'Exploitation' }, { k: 'etat', label: 'État', r: r => badge(r.etat) }],
    filters: [{ k: 'role', label: 'Tous les rôles', opts: () => [{ v: 'admin', l: ROLE.admin }, { v: 'responsable', l: 'Responsable' }, { v: 'agent', l: 'Agent' }] }],
    actions: r => r.role === 'admin' ? '' : iconBtn('edit-user', r.id, 'edit', 'Modifier le rôle') + iconBtn('toggle-user', r.id, 'lock', r.actif ? 'Désactiver' : 'Réactiver')
  })}`;
}
function pgJournal() {
  return `${head('Journal', 'La trace des opérations importantes.')}${table('journal', {
    rows: () => S.journal.map((j, i) => ({ ...j, i, ex: j.exp ? S.exploitations.find(e => e.id === j.exp).code : 'Plateforme' })), sort: { k: 'i', dir: 1 }, per: 10, ph: 'Rechercher dans le journal',
    cols: [{ k: 'i', label: 'Date', r: r => new Date(r.t).toLocaleString('fr-FR', { dateStyle: 'medium', timeStyle: 'short' }) }, { k: 'u', label: 'Utilisateur' }, { k: 'ex', label: 'Exploitation' }, { k: 'm', label: 'Opération' }],
    filters: [{ k: 'ex', label: 'Toutes les exploitations', opts: () => ['Plateforme', ...S.exploitations.map(e => e.code)] }]
  })}`;
}
function pgParametres() {
  const p = S.params;
  return `${head('Paramètres généraux', 'Réglages de l’application.')}<div class="grid2"><div class="panel"><form id="params" class="form flat"><div class="grid">${[{ k: 'nom', label: 'Nom de la plateforme', req: 1, full: 1 }, { k: 'seuilDefaut', label: 'Seuil de stock bas par défaut', type: 'number', min: 0 }, { k: 'sessionMin', label: 'Durée de session (min)', type: 'number', min: 5 }, { k: 'cacheMin', label: 'Durée du cache des statistiques (min)', type: 'number', min: 1 }, { k: 'inscriptions', type: 'check', text: 'Autoriser les nouvelles inscriptions' }].map(f => fieldHtml(f, p[f.k])).join('')}</div><p class="ferr"></p><footer><button class="btn primary">Enregistrer les paramètres</button></footer></form></div>
  <div class="panel"><h2>Données de démonstration</h2><p>Remet les trois exploitations, les utilisateurs et tous les enregistrements dans leur état initial.</p><button class="btn danger" data-act="reset-demo">Réinitialiser la démo</button></div></div>`;
}

const PAGES = { dashboard: pgDashboard, ruchers: pgRuchers, ruches: pgRuches, colonies: pgColonies, campagnes: pgCampagnes, activites: pgActivites, sante: pgSante, stocks: pgStocks, recoltes: pgRecoltes, clients: pgClients, ventes: pgVentes, finances: pgFinances, floraison: pgFloraison, equipe: pgEquipe, exploitation: pgExploitation, apercu: pgApercu, exploitations: pgExploitations, utilisateurs: pgUtilisateurs, journal: pgJournal, parametres: pgParametres };
const TITLES = { dashboard: 'Tableau de bord', ruchers: 'Ruchers', ruches: 'Ruches', colonies: 'Colonies', campagnes: 'Campagnes', activites: 'Activités', sante: 'Santé des colonies', stocks: 'Stocks', recoltes: 'Récoltes', clients: 'Clients', ventes: 'Ventes', finances: 'Finances', floraison: 'Floraison', equipe: 'Équipe', exploitation: 'Mon exploitation', apercu: 'Vue d’ensemble', exploitations: 'Exploitations', utilisateurs: 'Utilisateurs', journal: 'Journal', parametres: 'Paramètres' };
const NAV_ADMIN = [[null, [['apercu', 'Vue d’ensemble', 'home'], ['exploitations', 'Exploitations', 'building'], ['utilisateurs', 'Utilisateurs et rôles', 'users'], ['journal', 'Journal', 'scroll'], ['parametres', 'Paramètres', 'settings']]]];
const NAV = [[null, [['dashboard', 'Tableau de bord', 'home']]], ['Élevage', [['ruchers', 'Ruchers', 'grid'], ['ruches', 'Ruches', 'hex'], ['colonies', 'Colonies', 'heart'], ['sante', 'Santé des colonies', 'alert']]], ['Production', [['campagnes', 'Campagnes', 'flag'], ['activites', 'Activités', 'clip'], ['recoltes', 'Récoltes', 'drop'], ['floraison', 'Floraison', 'flower']]], ['Commerce', [['stocks', 'Stocks', 'box'], ['clients', 'Clients', 'users'], ['ventes', 'Ventes', 'cart'], ['finances', 'Finances', 'wallet']]], ['Exploitation', [['equipe', 'Équipe', 'users'], ['exploitation', 'Mon exploitation', 'building']]]];

/* ---------- Actions (CRUD, règles métier) ---------- */
const ACT = {};
const refresh = () => { save(); render(); };
const rowsOpts = (n, l = 'nom') => tbl(n).map(r => ({ v: r.id, l: r[l] }));
const rucheOpts = () => tbl('ruches').map(r => ({ v: r.id, l: `${r.code} · ${rucherNom(r.rucher)}` }));
const staffOpts = () => S.users.filter(u => u.exp === EX() && u.actif).map(u => u.nom);
const campOpts = () => tbl('campagnes').map(c => ({ v: c.id, l: c.nom }));

function crud(n, mod, label, fields, o = {}) {
  ACT['add-' + n] = () => { need(mod, 'create'); openForm({ title: 'Ajouter ' + label, fields: fields(), values: o.defaults ? o.defaults() : {}, onSave: v => { const e = o.check && o.check(v); if (e) return e; const row = { id: nid(), exp: EX(), ...v }; if (o.before) o.before(row, v); S[n].push(row); log(`${cap(label)} ajouté : ${o.name ? o.name(row) : ''}`); if (o.after) o.after(row, v); toast(`${cap(label)} enregistré`); refresh(); } }); };
  ACT['edit-' + n] = id => { need(mod, 'edit'); const row = get(n, id); openForm({ title: 'Modifier ' + label, fields: (o.editFields || fields)(row), values: row, onSave: v => { const e = o.check && o.check(v, row); if (e) return e; Object.assign(row, v); log(`${cap(label)} modifié : ${o.name ? o.name(row) : ''}`); toast('Modifications enregistrées'); refresh(); } }); };
  ACT['del-' + n] = id => { need(mod, 'delete'); const row = get(n, id); const e = o.canDelete && o.canDelete(row); if (e) return toast(e, 'err'); confirmBox(`Supprimer <b>${esc(o.name ? o.name(row) : label)}</b> ? Cette action est définitive.`, () => { S[n] = S[n].filter(x => x.id !== row.id); log(`${cap(label)} supprimé : ${o.name ? o.name(row) : ''}`); toast(`${cap(label)} supprimé`); refresh(); }, 'Supprimer'); };
}
const dup = (n, k, v, row) => tbl(n).some(x => x[k] === v && (!row || x.id !== row.id)) ? `Le code « ${v} » existe déjà dans votre exploitation.` : null;

crud('ruchers', 'ruchers', 'rucher', () => [
  { k: 'code', label: 'Code', req: 1 }, { k: 'nom', label: 'Nom du rucher', req: 1 }, { k: 'loc', label: 'Localisation', req: 1, full: 1 }, { k: 'desc', label: 'Description', type: 'textarea', full: 1 },
  { k: 'date', label: 'Date d’installation', type: 'date', req: 1 }, { k: 'etat', label: 'État', type: 'select', opts: ['Actif', 'Inactif', 'En préparation'] }, { k: 'obs', label: 'Observations', type: 'textarea', full: 1 }],
  { name: r => r.nom, defaults: () => ({ code: `RCH-${String(tbl('ruchers').length + 1).padStart(2, '0')}`, date: TODAY, etat: 'Actif' }), check: (v, row) => dup('ruchers', 'code', v.code, row), canDelete: r => tbl('ruches').some(x => x.rucher === r.id) ? 'Ce rucher contient des ruches. Déplacez-les ou supprimez-les d’abord.' : null });
crud('ruches', 'ruches', 'ruche', () => [
  { k: 'code', label: 'Code', req: 1 }, { k: 'nom', label: 'Numéro ou nom', req: 1 }, { k: 'type', label: 'Type de ruche', type: 'select', opts: ['Langstroth', 'Dadant', 'Kényane', 'Warré'] }, { k: 'rucher', label: 'Rucher', type: 'select', num: 1, req: 1, opts: rowsOpts('ruchers') },
  { k: 'date', label: 'Date d’installation', type: 'date', req: 1 }, { k: 'etat', label: 'État général', type: 'select', opts: ['Bon', 'Moyen', 'Faible'] }, { k: 'statut', label: 'Statut', type: 'select', opts: ['Active', 'Inactive', 'Hors service'] }, { k: 'obs', label: 'Observations', type: 'textarea', full: 1 }],
  { name: r => r.code, defaults: () => ({ code: `RU-${String(tbl('ruches').length + 1).padStart(3, '0')}`, date: TODAY, etat: 'Bon', statut: 'Active' }), check: (v, row) => dup('ruches', 'code', v.code, row), canDelete: r => tbl('colonies').some(c => c.ruche === r.id) || tbl('activites').some(a => a.cible === r.id) ? 'Cette ruche a une colonie ou un historique. Passez-la en « Hors service » plutôt que de la supprimer.' : null });
crud('colonies', 'colonies', 'colonie', row => {
  const taken = new Set(tbl('colonies').filter(c => !row || c.id !== row.id).map(c => c.ruche));
  return [{ k: 'code', label: 'Identifiant', req: 1 }, { k: 'ruche', label: 'Ruche associée', type: 'select', num: 1, req: 1, opts: tbl('ruches').filter(r => !taken.has(r.id)).map(r => ({ v: r.id, l: `${r.code} · ${rucherNom(r.rucher)}` })) },
  { k: 'date', label: 'Installée le', type: 'date', req: 1 }, { k: 'etat', label: 'État général', type: 'select', opts: ['Bon', 'Moyen', 'Faible'] }, { k: 'dev', label: 'Développement observé', type: 'select', opts: ['Faible', 'Moyen', 'Fort'] }, { k: 'statut', label: 'Statut', type: 'select', opts: ['Active', 'Orpheline', 'Essaimée', 'Morte'] }, { k: 'reine', label: 'Informations sur la reine', full: 1, ph: 'Âge, marquage, origine…' }];
}, { name: r => r.code, defaults: () => ({ code: `COL-${String(tbl('colonies').length + 1).padStart(3, '0')}`, date: TODAY, etat: 'Bon', dev: 'Moyen', statut: 'Active' }), check: (v, row) => dup('colonies', 'code', v.code, row), canDelete: r => tbl('alertes').some(a => a.colonie === r.id) ? 'Cette colonie a un historique sanitaire et ne peut pas être supprimée.' : null });
crud('campagnes', 'campagnes', 'campagne', () => [
  { k: 'code', label: 'Code', req: 1 }, { k: 'nom', label: 'Nom de la campagne', req: 1 }, { k: 'type', label: 'Type de production', type: 'select', opts: ['Miel', 'Propolis', 'Cire', 'Mixte'] }, { k: 'statut', label: 'Statut', type: 'select', opts: ['Prévue', 'En cours', 'Terminée'] },
  { k: 'debut', label: 'Date de début', type: 'date', req: 1 }, { k: 'finPrev', label: 'Fin prévue', type: 'date', req: 1 }, { k: 'finReelle', label: 'Fin réelle', type: 'date', help: 'À remplir si la campagne est terminée.' },
  { k: 'ruchers', label: 'Ruchers concernés', type: 'multi', opts: rowsOpts('ruchers'), full: 1 }, { k: 'obs', label: 'Observations', type: 'textarea', full: 1 }],
  { name: r => r.nom, defaults: () => ({ debut: TODAY, statut: 'Prévue', type: 'Miel', ruchers: [] }), check: (v, row) => dup('campagnes', 'code', v.code, row) || (v.finPrev < v.debut ? 'La fin prévue doit être après le début.' : null) || (v.finReelle && v.finReelle < v.debut ? 'La fin réelle doit être après le début.' : null), canDelete: r => tbl('recoltes').some(x => x.campagne === r.id) ? 'Des récoltes sont rattachées à cette campagne.' : null });
crud('activites', 'activites', 'activité', row => [
  { k: 'date', label: 'Date de réalisation', type: 'date', req: 1 }, { k: 'type', label: 'Type d’activité', type: 'select', opts: ACT_TYPES }, { k: 'cible', label: 'Ruche concernée', type: 'select', num: 1, req: 1, opts: rucheOpts() }, { k: 'resp', label: 'Responsable', type: 'select', opts: staffOpts() },
  { k: 'cout', label: 'Coût éventuel (Ar)', type: 'number', min: 0, step: 500 }, { k: 'campagne', label: 'Campagne associée', type: 'select', num: 1, blank: 'Aucune', opts: campOpts() }, { k: 'desc', label: 'Description', type: 'textarea', full: 1, req: 1 },
  ...(row ? [] : [{ k: 'probleme', label: 'Problème observé ?', type: 'select', opts: ['Aucun problème', ...GRAV], help: 'Un problème crée automatiquement une alerte sanitaire.' }, { k: 'probDesc', label: 'Description du problème', type: 'textarea', full: 1 }]),
  { k: 'obs', label: 'Observations', type: 'textarea', full: 1 }],
  { name: r => `${r.type} · ${rucheCode(r.cible)}`, defaults: () => ({ date: TODAY, type: 'Inspection', resp: me().nom, cout: 0, probleme: 'Aucun problème' }),
    check: v => v.date > TODAY ? 'La date de réalisation ne peut pas être dans le futur.' : (v.probleme && v.probleme !== 'Aucun problème' && !v.probDesc ? 'Décrivez le problème observé.' : null),
    before: (row, v) => { delete row.probleme; delete row.probDesc; if (!row.campagne) row.campagne = ''; },
    after: (row, v) => { if (v.probleme && v.probleme !== 'Aucun problème') { const col = tbl('colonies').find(c => c.ruche === row.cible); S.alertes.push({ id: nid(), exp: EX(), date: v.date, ruche: row.cible, colonie: col ? col.id : null, gravite: v.probleme, description: v.probDesc, statut: 'Ouverte', par: v.resp, clos: '' }); toast('Alerte sanitaire créée : suivez-la dans « Santé des colonies »', 'ok'); } } });
crud('produits', 'stocks', 'produit', row => [
  { k: 'nom', label: 'Produit', req: 1, full: 1 }, { k: 'cat', label: 'Catégorie', type: 'select', opts: ['Matériel apicole', 'Équipement de protection', 'Nourriture des colonies', "Produit d'entretien", "Produit d'intervention", 'Matériel de récolte', 'Emballage'] }, { k: 'unite', label: 'Unité', type: 'select', opts: ['pièce', 'kg', 'litre', 'jour'] },
  { k: 'seuil', label: 'Seuil d’alerte', type: 'number', min: 0, req: 1 }, ...(row ? [] : [{ k: 'init', label: 'Quantité disponible au départ', type: 'number', min: 0, req: 1 }])],
  { name: r => r.nom, defaults: () => ({ seuil: S.params.seuilDefaut, init: 0 }), before: (row, v) => { delete row.init; }, after: (row, v) => { S.mouvements.push({ id: nid(), exp: EX(), produit: row.id, type: 'Entrée', qte: v.init, date: TODAY, motif: 'Stock de départ', par: me().nom }); }, canDelete: r => stockOf(r.id) > 0 ? 'Ce produit a encore du stock. Enregistrez une sortie avant de le supprimer.' : null });
crud('recoltes', 'recoltes', 'récolte', () => [
  { k: 'produit', label: 'Produit récolté', type: 'select', opts: ['Miel de litchi', "Miel d'eucalyptus", 'Miel de pêcher', 'Miel toutes fleurs', "Cire d'abeille", 'Propolis'] }, { k: 'date', label: 'Date de récolte', type: 'date', req: 1 }, { k: 'qte', label: 'Quantité obtenue', type: 'number', min: 0.1, step: 0.1, req: 1 }, { k: 'unite', label: 'Unité', type: 'select', opts: ['kg', 'litre'] },
  { k: 'rucher', label: 'Rucher', type: 'select', num: 1, req: 1, opts: rowsOpts('ruchers') }, { k: 'campagne', label: 'Campagne', type: 'select', num: 1, blank: 'Aucune', opts: campOpts() }, { k: 'qualite', label: 'Qualité', type: 'select', opts: ['Excellente', 'Bonne', 'Moyenne', 'À surveiller'] }, { k: 'obs', label: 'Observations', type: 'textarea', full: 1 }],
  { name: r => `${r.produit}, ${r.qte} ${r.unite}`, defaults: () => ({ date: TODAY, unite: 'kg', qualite: 'Bonne', produit: 'Miel toutes fleurs' }), check: v => v.date > TODAY ? 'La date de récolte ne peut pas être dans le futur.' : null, before: row => { if (!row.campagne) row.campagne = ''; } });
crud('clients', 'clients', 'client', () => [
  { k: 'nom', label: 'Nom ou entreprise', req: 1, full: 1 }, { k: 'type', label: 'Type de client', type: 'select', opts: ['Particulier', 'Professionnel'] }, { k: 'tel', label: 'Téléphone' }, { k: 'email', label: 'E-mail', type: 'email' }, { k: 'adresse', label: 'Adresse', full: 1 }, { k: 'obs', label: 'Observations', type: 'textarea', full: 1 }],
  { name: r => r.nom, defaults: () => ({ type: 'Particulier' }), check: v => v.email && !/^\S+@\S+\.\S+$/.test(v.email) ? 'L’adresse e-mail n’est pas valide.' : null, canDelete: r => tbl('ventes').some(v => v.client === r.id) ? 'Ce client a un historique d’achats et ne peut pas être supprimé.' : null });
crud('finances', 'finances', 'opération', () => [
  { k: 'type', label: 'Type', type: 'select', opts: ['Dépense', 'Recette'] }, { k: 'date', label: 'Date', type: 'date', req: 1 }, { k: 'cat', label: 'Catégorie', type: 'select', opts: [...CAT_DEP, ...CAT_REC], help: 'Dépenses : matériel, transport… Recettes : vente de miel…' }, { k: 'montant', label: 'Montant (Ar)', type: 'number', min: 1, step: 500, req: 1 }, { k: 'desc', label: 'Description', req: 1, full: 1 }],
  { name: r => `${r.type} · ${r.desc}`, defaults: () => ({ type: 'Dépense', date: TODAY, cat: 'Matériel' }), check: v => (v.type === 'Dépense' && !CAT_DEP.includes(v.cat)) || (v.type === 'Recette' && !CAT_REC.includes(v.cat)) ? 'La catégorie ne correspond pas au type choisi.' : null, before: row => { row.ref = null; }, canDelete: r => r.ref ? 'Cette recette provient d’une vente. Elle ne peut pas être supprimée ici.' : null });
crud('floraisons', 'floraison', 'floraison', () => [
  { k: 'plante', label: 'Plante ou fleur', req: 1, full: 1 }, { k: 'rucher', label: 'Rucher concerné', type: 'select', num: 1, req: 1, opts: rowsOpts('ruchers') }, { k: 'etat', label: 'État', type: 'select', opts: ['Prévue', 'En cours', 'Terminée'] }, { k: 'debut', label: 'Début de floraison', type: 'date', req: 1 }, { k: 'fin', label: 'Fin prévue', type: 'date', req: 1 }, { k: 'obs', label: 'Observations', type: 'textarea', full: 1 }],
  { name: r => r.plante, defaults: () => ({ etat: 'Prévue', debut: TODAY }), check: v => v.fin < v.debut ? 'La fin doit être après le début.' : null });

ACT.rv = (id) => { UI.ruchesView = id; render(); };
ACT.sf = id => { UI.santeF = id; render(); };
ACT.floy = id => { UI.floY = +id; render(); };

/* Détails */
ACT['view-ruche'] = id => {
  const r = get('ruches', id); const col = tbl('colonies').find(c => c.ruche === r.id); const acts = tbl('activites').filter(a => a.cible === r.id).sort((a, b) => b.date.localeCompare(a.date)).slice(0, 6); const al = tbl('alertes').filter(a => a.ruche === r.id).sort((a, b) => b.date.localeCompare(a.date));
  openDrawer(`<div class="dh"><div class="hex ${hexCls(r)} big"><span>${esc(r.code.slice(-2))}</span></div><div><h2>${esc(r.code)}</h2><p class="muted">${esc(r.nom)} · ${esc(rucherNom(r.rucher))}</p></div></div>
  <p>${badge(r.statut)} ${badge('État ' + r.etat.toLowerCase(), TONE[r.etat])}</p><dl class="dl"><div><dt>Type</dt><dd>${esc(r.type)}</dd></div><div><dt>Installée le</dt><dd>${fD(r.date)}</dd></div><div><dt>Colonie</dt><dd>${col ? `${esc(col.code)} · ${esc(col.dev)} · ${esc(col.statut)}` : 'Aucune colonie'}</dd></div>${col ? `<div><dt>Reine</dt><dd>${esc(col.reine)}</dd></div>` : ''}${r.obs ? `<div><dt>Observations</dt><dd>${esc(r.obs)}</dd></div>` : ''}</dl>
  <h3 class="sub">Alertes</h3>${al.length ? `<ul class="list">${al.map(a => `<li><span>${badge(a.gravite)}</span><div><strong>${esc(a.statut)}</strong><p>${esc(a.description)}</p></div></li>`).join('')}</ul>` : '<p class="muted">Aucune alerte.</p>'}
  <h3 class="sub">Dernières activités</h3>${acts.length ? `<ul class="list">${acts.map(a => `<li><span class="dot"></span><div><strong>${esc(a.type)}</strong><p>${esc(a.resp)}</p></div><time>${fD(a.date)}</time></li>`).join('')}</ul>` : '<p class="muted">Aucune activité enregistrée.</p>'}
  <div class="dact">${can('activites', 'create') ? `<button class="btn primary" data-act="insp" data-id="${r.id}">${ic('plus', 16)}Enregistrer une inspection</button>` : ''}${can('ruches', 'edit') ? `<button class="btn" data-act="edit-ruches" data-id="${r.id}">${ic('edit', 16)}Modifier</button>` : ''}</div>`);
};
ACT.insp = id => { get('ruches', id); closeDrawer(); ACT['add-activites'](); const sel = $('#f_cible'); if (sel) sel.value = id; };
ACT['view-colonie'] = id => {
  const c = get('colonies', id); const h = S.ruches.find(x => x.id === c.ruche); const ev = [];
  tbl('activites').filter(a => a.cible === c.ruche).forEach(a => ev.push({ d: a.date, t: a.type, p: a.desc + ' (' + a.resp + ')', k: 'act' }));
  tbl('alertes').filter(a => a.ruche === c.ruche).forEach(a => ev.push({ d: a.date, t: 'Problème signalé · ' + a.gravite, p: a.description, k: 'alert' }));
  tbl('interventions').filter(i => i.ruche === c.ruche).forEach(i => ev.push({ d: i.date, t: 'Intervention', p: i.desc, k: 'iv' }));
  ev.sort((a, b) => b.d.localeCompare(a.d));
  openDrawer(`<h2>${esc(c.code)}</h2><p class="muted">Ruche ${esc(h.code)} · ${esc(rucherNom(h.rucher))}</p><p>${badge(c.statut)} ${badge('Développement ' + c.dev.toLowerCase(), TONE[c.dev])}</p><dl class="dl"><div><dt>Installée le</dt><dd>${fD(c.date)}</dd></div><div><dt>Reine</dt><dd>${esc(c.reine)}</dd></div><div><dt>État général</dt><dd>${esc(c.etat)}</dd></div></dl><h3 class="sub">Historique complet</h3><ol class="tl big">${ev.map(e => `<li class="${e.k}"><b>${fD(e.d)} · ${esc(e.t)}</b><span>${esc(e.p)}</span></li>`).join('') || '<li><span>Aucun historique.</span></li>'}</ol>`);
};
ACT['view-client'] = id => {
  const c = get('clients', id); const v = tbl('ventes').filter(x => x.client === c.id).sort((a, b) => b.date.localeCompare(a.date));
  openDrawer(`<h2>${esc(c.nom)}</h2><p>${badge(c.type, c.type === 'Professionnel' ? 'info' : 'mute')}</p><dl class="dl"><div><dt>Téléphone</dt><dd>${esc(c.tel) || '—'}</dd></div><div><dt>E-mail</dt><dd>${esc(c.email) || '—'}</dd></div><div><dt>Adresse</dt><dd>${esc(c.adresse) || '—'}</dd></div></dl><h3 class="sub">Historique des achats</h3>${v.length ? `<ul class="list">${v.map(x => `<li><span>${badge(venteStatut(x))}</span><div><strong>${fAr(x.total)}</strong><p>${esc(x.lignes.map(l => `${l.q} × ${l.p}`).join(', '))}</p></div><time>${fD(x.date)}</time></li>`).join('')}</ul>` : '<p class="muted">Aucun achat pour le moment.</p>'}${addBtn('add-ventes', 'Nouvelle vente')}`);
};
ACT['view-vente'] = id => {
  const v = get('ventes', id); const st = venteStatut(v);
  openDrawer(`<h2>Vente du ${fD(v.date)}</h2><p class="muted">${esc(clientNom(v.client))}</p><p>${badge(st)}</p><table class="mini"><thead><tr><th>Produit</th><th class="num">Qté</th><th class="num">Prix</th><th class="num">Total</th></tr></thead><tbody>${v.lignes.map(l => `<tr><td>${esc(l.p)}</td><td class="num">${l.q}</td><td class="num">${fAr(l.pu)}</td><td class="num">${fAr(l.q * l.pu)}</td></tr>`).join('')}</tbody><tfoot><tr><td colspan="3">Total</td><td class="num"><b>${fAr(v.total)}</b></td></tr><tr><td colspan="3">Déjà payé</td><td class="num">${fAr(v.paye)}</td></tr><tr><td colspan="3">Reste à payer</td><td class="num"><b>${fAr(v.total - v.paye)}</b></td></tr></tfoot></table>${v.total - v.paye > 0 ? `<div class="dact"><button class="btn primary" data-act="pay-vente" data-id="${v.id}">${ic('wallet', 16)}Enregistrer un paiement</button></div>` : ''}`);
};
ACT['pay-vente'] = id => {
  need('ventes', 'edit'); const v = get('ventes', id); const reste = v.total - v.paye; closeDrawer();
  openForm({ title: 'Enregistrer un paiement', intro: `Reste à payer : <b>${fAr(reste)}</b>`, fields: [{ k: 'montant', label: 'Montant reçu (Ar)', type: 'number', min: 1, step: 500, req: 1 }], values: { montant: reste }, onSave: x => { if (x.montant > reste) return `Le paiement dépasse le reste à payer (${fAr(reste)}).`; v.paye += x.montant; S.finances.push({ id: nid(), exp: EX(), date: TODAY, type: 'Recette', cat: 'Vente de miel', desc: `Paiement vente #${v.id}`, montant: x.montant, ref: v.id }); log(`Paiement de ${fAr(x.montant)} enregistré`); toast('Paiement enregistré'); refresh(); } });
};

/* Stocks */
function movement(type, id) {
  const p = get('produits', id); const stock = stockOf(p.id);
  openForm({ title: `${type === 'Entrée' ? 'Entrée' : 'Sortie'} de stock · ${esc(p.nom)}`, intro: `En stock : <b>${fN(stock, 2)} ${esc(p.unite)}</b>`, submit: type === 'Entrée' ? 'Ajouter au stock' : 'Valider la sortie', fields: [{ k: 'qte', label: `Quantité (${p.unite})`, type: 'number', min: 0.01, step: 0.01, req: 1 }, { k: 'date', label: 'Date', type: 'date', req: 1 }, { k: 'motif', label: 'Motif', req: 1, full: 1, ph: type === 'Entrée' ? 'Achat, don…' : 'Inspection, nourrissement…' }], values: { date: TODAY }, onSave: v => {
    if (v.date > TODAY) return 'La date ne peut pas être dans le futur.';
    if (type === 'Sortie' && v.qte > stockOf(p.id)) return `Stock insuffisant : il reste ${fN(stockOf(p.id), 2)} ${p.unite}, vous demandez ${fN(v.qte, 2)}.`;
    S.mouvements.push({ id: nid(), exp: EX(), produit: p.id, type, qte: v.qte, date: v.date, motif: v.motif, par: me().nom }); log(`${type} de stock : ${p.nom}, ${v.qte} ${p.unite}`); toast(type === 'Entrée' ? 'Entrée enregistrée' : 'Sortie enregistrée'); const left = stockOf(p.id); if (type === 'Sortie' && left <= p.seuil) toast(`Stock bas : ${p.nom} (${fN(left, 2)} ${p.unite})`, 'err'); refresh();
  } });
}
ACT['mv-in'] = id => { need('stocks', 'create'); movement('Entrée', id); };
ACT['mv-out'] = id => { need('stocks', 'use'); movement('Sortie', id); };
ACT['mv-hist'] = id => { const p = get('produits', id); const m = tbl('mouvements').filter(x => x.produit === p.id).sort((a, b) => b.date.localeCompare(a.date) || b.id - a.id); openDrawer(`<h2>${esc(p.nom)}</h2><p class="muted">Stock actuel : <b>${fN(stockOf(p.id), 2)} ${esc(p.unite)}</b> · seuil ${p.seuil}</p><h3 class="sub">Historique des mouvements</h3><ul class="list">${m.map(x => `<li><span>${badge(x.type, x.type === 'Entrée' ? 'ok' : 'warn')}</span><div><strong>${x.type === 'Entrée' ? '+' : '−'} ${fN(x.qte, 2)} ${esc(p.unite)}</strong><p>${esc(x.motif)} · ${esc(x.par)}</p></div><time>${fD(x.date)}</time></li>`).join('')}</ul>`); };

/* Santé : signalement, intervention, clôture */
ACT['add-alerte'] = () => { need('sante', 'create'); openForm({ title: 'Signaler un problème', intro: 'L’alerte restera ouverte tant qu’aucune intervention n’est enregistrée.', fields: [{ k: 'ruche', label: 'Ruche concernée', type: 'select', num: 1, req: 1, opts: rucheOpts() }, { k: 'gravite', label: 'Gravité', type: 'select', opts: GRAV }, { k: 'date', label: 'Date de constat', type: 'date', req: 1 }, { k: 'description', label: 'Ce que vous avez observé', type: 'textarea', req: 1, full: 1 }], values: { date: TODAY, gravite: 'Moyenne' }, onSave: v => { if (v.date > TODAY) return 'La date ne peut pas être dans le futur.'; get('ruches', v.ruche); const col = tbl('colonies').find(c => c.ruche === v.ruche); S.alertes.push({ id: nid(), exp: EX(), date: v.date, ruche: v.ruche, colonie: col ? col.id : null, gravite: v.gravite, description: v.description, statut: 'Ouverte', par: me().nom, clos: '' }); log(`Problème signalé : ${rucheCode(v.ruche)} (${v.gravite})`); toast('Alerte créée'); UI.santeF = 'Ouverte'; refresh(); } }); };
ACT['add-interv'] = id => {
  need('sante', 'intervene'); const a = get('alertes', id);
  openForm({ title: `Intervention · ruche ${esc(rucheCode(a.ruche))}`, intro: esc(a.description), fields: [{ k: 'date', label: 'Date de l’intervention', type: 'date', req: 1 }, { k: 'resp', label: 'Réalisée par', type: 'select', opts: staffOpts() }, { k: 'desc', label: 'Intervention réalisée', type: 'textarea', req: 1, full: 1 }, { k: 'produit', label: 'Produit utilisé (facultatif)', type: 'select', num: 1, blank: 'Aucun', opts: tbl('produits').map(p => ({ v: p.id, l: `${p.nom} (${fN(stockOf(p.id), 2)} ${p.unite})` })) }, { k: 'qte', label: 'Quantité utilisée', type: 'number', min: 0, step: 0.01 }], values: { date: TODAY, resp: me().nom }, onSave: v => {
    if (v.date > TODAY) return 'La date ne peut pas être dans le futur.'; if (v.date < a.date) return 'L’intervention ne peut pas précéder le signalement du problème.';
    if (v.produit) { const p = get('produits', v.produit); if (!v.qte || v.qte <= 0) return 'Indiquez la quantité de produit utilisée.'; if (v.qte > stockOf(p.id)) return `Stock insuffisant : il reste ${fN(stockOf(p.id), 2)} ${p.unite} de ${p.nom}.`; S.mouvements.push({ id: nid(), exp: EX(), produit: p.id, type: 'Sortie', qte: v.qte, date: v.date, motif: `Intervention sur ${rucheCode(a.ruche)}`, par: v.resp }); }
    S.interventions.push({ id: nid(), exp: EX(), alerte: a.id, ruche: a.ruche, colonie: a.colonie, date: v.date, desc: v.desc, resp: v.resp }); log(`Intervention enregistrée : ${rucheCode(a.ruche)}`); toast('Intervention enregistrée. L’alerte peut maintenant être clôturée.'); refresh();
  } });
};
ACT['close-alerte'] = id => {
  need('sante', 'close'); const a = get('alertes', id); const chk = alertChecks(a);
  const list = `<ul class="checks">${chk.map(c => `<li class="${c.ok ? 'ok' : 'ko'}">${ic(c.ok ? 'check' : 'x', 16)}${c.l}</li>`).join('')}</ul>`;
  if (chk.every(c => c.ok)) return confirmBox(`<p>Toutes les conditions sont réunies.</p>${list}<p>Clôturer l’alerte de la ruche <b>${esc(rucheCode(a.ruche))}</b> ?</p>`, () => { a.statut = 'Résolue'; a.clos = TODAY; log(`Alerte clôturée : ${rucheCode(a.ruche)}`); toast('Alerte clôturée'); refresh(); }, 'Clôturer', false);
  openDlg(`<div class="form"><header><h3>Clôture impossible pour le moment</h3></header><p class="confirm-msg">Une alerte ne peut pas être marquée comme résolue sans intervention enregistrée.</p>${list}<footer><button class="btn ghost" data-close>Fermer</button>${can('sante', 'intervene') ? `<button class="btn primary" data-act="add-interv" data-id="${a.id}">Enregistrer une intervention</button>` : ''}</footer></div>`, 'small');
};

/* Ventes */
function saleForm() {
  need('ventes', 'create'); const cl = tbl('clients'); if (!cl.length) return toast('Ajoutez d’abord un client.', 'err'); closeDrawer();
  const line = () => `<div class="line"><select name="p" aria-label="Produit">${CATALOGUE.map((c, j) => `<option value="${j}">${esc(c.n)}</option>`).join('')}</select><input name="q" type="number" min="1" step="1" value="1" aria-label="Quantité"><input name="pu" type="number" min="0" step="500" value="${CATALOGUE[0].pu}" aria-label="Prix unitaire"><output>${fAr(CATALOGUE[0].pu)}</output><button type="button" class="icon" data-rm aria-label="Retirer la ligne">${ic('x', 14)}</button></div>`;
  const d = openDlg(`<form class="form wide" novalidate><header><h3>Nouvelle vente</h3><button type="button" class="icon" data-close aria-label="Fermer">${ic('x')}</button></header><div class="grid"><div class="field"><label for="s_c">Client *</label><select id="s_c" name="client">${cl.map(c => `<option value="${c.id}">${esc(c.nom)}</option>`).join('')}</select></div><div class="field"><label for="s_d">Date *</label><input id="s_d" type="date" name="date" value="${TODAY}"></div></div><div class="lines-h"><span>Produit</span><span>Quantité</span><span>Prix unitaire (Ar)</span><span>Total</span><span></span></div><div id="lines">${line()}</div><button type="button" class="btn ghost" id="addline">${ic('plus', 16)}Ajouter un produit</button><div class="total"><span>Montant total</span><strong id="tot">0 Ar</strong></div><div class="grid"><div class="field"><label for="s_p">Paiement</label><select id="s_p" name="pay"><option value="paid">Payé</option><option value="part">Partiellement payé</option><option value="none">Non payé</option></select></div><div class="field" id="partf" hidden><label for="s_m">Montant déjà reçu (Ar)</label><input id="s_m" type="number" name="partial" min="0" step="500"></div></div><p class="ferr" role="alert"></p><footer><button type="button" class="btn ghost" data-close>Annuler</button><button class="btn primary">Enregistrer la vente</button></footer></form>`);
  const form = $('form', d); const calc = () => { let t = 0; $$('.line', form).forEach(l => { const q = +l.querySelector('[name=q]').value || 0, pu = +l.querySelector('[name=pu]').value || 0; l.querySelector('output').textContent = fAr(q * pu); t += q * pu; }); $('#tot').textContent = fAr(t); return t; };
  form.addEventListener('input', e => { if (e.target.name === 'pay') $('#partf').hidden = e.target.value !== 'part'; calc(); });
  form.addEventListener('change', e => { if (e.target.name === 'p') { const l = e.target.closest('.line'); l.querySelector('[name=pu]').value = CATALOGUE[+e.target.value].pu; calc(); } });
  form.addEventListener('click', e => { const rm = e.target.closest('[data-rm]'); if (rm && $$('.line', form).length > 1) { rm.closest('.line').remove(); calc(); } });
  $('#addline').onclick = () => { $('#lines').insertAdjacentHTML('beforeend', line()); calc(); };
  calc();
  form.onsubmit = e => {
    e.preventDefault(); const err = $('.ferr', form); const date = form.date.value; const lignes = $$('.line', form).map(l => ({ p: CATALOGUE[+l.querySelector('[name=p]').value].n, q: +l.querySelector('[name=q]').value, pu: +l.querySelector('[name=pu]').value }));
    if (!date || date > TODAY) return err.textContent = 'Indiquez une date valide, pas dans le futur.';
    if (lignes.some(l => !(l.q > 0) || !Number.isInteger(l.q) || !(l.pu > 0))) return err.textContent = 'Chaque ligne doit avoir une quantité entière et un prix supérieurs à 0.';
    const total = lignes.reduce((s, l) => s + l.q * l.pu, 0); const pay = form.pay.value; let paye = pay === 'paid' ? total : 0;
    if (pay === 'part') { paye = +form.partial.value; if (!(paye > 0) || paye >= total) return err.textContent = `Le montant reçu doit être compris entre 1 Ar et ${fAr(total - 1)}.`; }
    get('clients', form.client.value); const vid = nid();
    S.ventes.push({ id: vid, exp: EX(), date, client: +form.client.value, lignes, total, paye });
    if (paye > 0) S.finances.push({ id: nid(), exp: EX(), date, type: 'Recette', cat: 'Vente de miel', desc: `Paiement vente #${vid}`, montant: paye, ref: vid });
    log(`Vente enregistrée : ${fAr(total)}`); closeDlg(); toast(`Vente enregistrée : ${fAr(total)}`); refresh();
  };
}
ACT['add-ventes'] = saleForm;

/* Équipe, exploitation, admin */
ACT['add-agent'] = () => { need('equipe', 'create'); openForm({ title: 'Ajouter un agent', intro: 'Mot de passe de démonstration : demo1234', fields: [{ k: 'nom', label: 'Nom complet', req: 1, full: 1 }, { k: 'email', label: 'E-mail', type: 'email', req: 1, full: 1 }, { k: 'harvest', type: 'check', text: 'Peut enregistrer des récoltes', full: 1 }], onSave: v => { if (!/^\S+@\S+\.\S+$/.test(v.email)) return 'L’adresse e-mail n’est pas valide.'; if (S.users.some(u => u.email.toLowerCase() === v.email.toLowerCase())) return 'Cette adresse e-mail est déjà utilisée.'; S.users.push({ id: nid(), nom: v.nom, email: v.email, role: 'agent', exp: EX(), perms: { harvest: v.harvest }, actif: true }); log(`Agent ajouté : ${v.nom}`); toast('Agent ajouté'); refresh(); } }); };
ACT['edit-agent'] = id => { const u = S.users.find(x => x.id === +id); if (!u || u.exp !== EX()) throw new Error('403'); need('equipe', 'edit'); openForm({ title: 'Modifier l’agent', fields: [{ k: 'nom', label: 'Nom complet', req: 1, full: 1 }, { k: 'email', label: 'E-mail', type: 'email', req: 1, full: 1 }], values: u, onSave: v => { Object.assign(u, v); log(`Agent modifié : ${u.nom}`); toast('Agent modifié'); refresh(); } }); };
ACT['toggle-agent'] = id => { const u = S.users.find(x => x.id === +id); if (!u || u.exp !== EX()) throw new Error('403'); need('equipe', 'edit'); u.actif = !u.actif; log(`Compte ${u.actif ? 'réactivé' : 'désactivé'} : ${u.nom}`); toast(u.actif ? 'Compte réactivé' : 'Compte désactivé'); refresh(); };
ACT['perm-harvest'] = (id, el) => { const u = S.users.find(x => x.id === +id); if (!u || u.exp !== EX()) throw new Error('403'); need('equipe', 'edit'); u.perms = { ...u.perms, harvest: el.checked }; log(`Autorisation de récolte ${el.checked ? 'donnée à' : 'retirée à'} ${u.nom}`); toast(el.checked ? `${u.nom} peut maintenant enregistrer des récoltes` : `${u.nom} ne peut plus enregistrer de récoltes`); save(); };
ACT['edit-exp'] = () => { need('exploitation', 'edit'); const ex = exploitation(); openForm({ title: 'Modifier mon exploitation', fields: [{ k: 'nom', label: 'Nom', req: 1, full: 1 }, { k: 'loc', label: 'Localisation', req: 1 }, { k: 'contact', label: 'Contact' }, { k: 'resp', label: 'Responsable', req: 1 }, { k: 'desc', label: 'Description', type: 'textarea', full: 1 }], values: ex, onSave: v => { Object.assign(ex, v); log('Exploitation modifiée'); toast('Informations mises à jour'); refresh(); } }); };
ACT['test-403'] = () => { const autre = S.ruches.find(r => r.exp !== EX()); log(`Tentative d’accès refusée à la ruche #${autre.id}`); save(); try { get('ruches', autre.id); } catch (e) { $('#iso-res').innerHTML = `<code>GET /api/ruches/${autre.id}</code> → <b>403 Forbidden</b><br>Cette ruche appartient à une autre exploitation. L’accès est refusé par le serveur.`; toast('403 : accès refusé à une autre exploitation', 'err'); } };
ACT['toggle-exp'] = (id, el) => { need('exploitations', 'edit'); const e = S.exploitations.find(x => x.id === +id); const apply = () => { e.actif = !e.actif; log(`Exploitation ${e.code} ${e.actif ? 'activée' : 'désactivée'}`); toast(`${e.nom} : ${e.actif ? 'activée' : 'désactivée'}`); refresh(); }; if (e.actif) { el.checked = true; confirmBox(`Désactiver <b>${esc(e.nom)}</b> ? Ses utilisateurs ne pourront plus se connecter.`, apply, 'Désactiver'); } else apply(); };
ACT['add-exp'] = () => { need('exploitations', 'create'); openForm({ title: 'Ajouter une exploitation', intro: 'Un compte responsable est créé en même temps. Mot de passe de démonstration : demo1234', fields: [{ k: 'nom', label: 'Nom de l’exploitation', req: 1, full: 1 }, { k: 'code', label: 'Code d’identification', req: 1 }, { k: 'loc', label: 'Localisation', req: 1 }, { k: 'resp', label: 'Nom du responsable', req: 1 }, { k: 'email', label: 'E-mail du responsable', type: 'email', req: 1 }, { k: 'contact', label: 'Contact' }], onSave: v => { if (S.exploitations.some(e => e.code === v.code)) return 'Ce code existe déjà.'; if (!/^\S+@\S+\.\S+$/.test(v.email)) return 'L’adresse e-mail n’est pas valide.'; if (S.users.some(u => u.email.toLowerCase() === v.email.toLowerCase())) return 'Cette adresse e-mail est déjà utilisée.'; const id = nid(); S.exploitations.push({ id, code: v.code, nom: v.nom, loc: v.loc, resp: v.resp, contact: v.contact, desc: '', created: TODAY, actif: true }); S.users.push({ id: nid(), nom: v.resp, email: v.email, role: 'responsable', exp: id, perms: {}, actif: true }); log(`Exploitation ajoutée : ${v.code}`); toast('Exploitation ajoutée'); refresh(); } }); };
ACT['add-user'] = () => { need('utilisateurs', 'create'); openForm({ title: 'Ajouter un utilisateur', fields: [{ k: 'nom', label: 'Nom complet', req: 1, full: 1 }, { k: 'email', label: 'E-mail', type: 'email', req: 1, full: 1 }, { k: 'role', label: 'Rôle', type: 'select', opts: [{ v: 'responsable', l: 'Responsable' }, { v: 'agent', l: 'Agent' }] }, { k: 'exp', label: 'Exploitation', type: 'select', num: 1, opts: S.exploitations.map(e => ({ v: e.id, l: e.nom })) }], onSave: v => { if (!/^\S+@\S+\.\S+$/.test(v.email)) return 'L’adresse e-mail n’est pas valide.'; if (S.users.some(u => u.email.toLowerCase() === v.email.toLowerCase())) return 'Cette adresse e-mail est déjà utilisée.'; S.users.push({ id: nid(), nom: v.nom, email: v.email, role: v.role, exp: v.exp, perms: { harvest: false }, actif: true }); log(`Utilisateur ajouté : ${v.nom}`); toast('Utilisateur ajouté'); refresh(); } }); };
ACT['edit-user'] = id => { need('utilisateurs', 'edit'); const u = S.users.find(x => x.id === +id); openForm({ title: 'Modifier le rôle', fields: [{ k: 'nom', label: 'Nom complet', req: 1, full: 1 }, { k: 'role', label: 'Rôle', type: 'select', opts: [{ v: 'responsable', l: 'Responsable' }, { v: 'agent', l: 'Agent' }] }, { k: 'exp', label: 'Exploitation', type: 'select', num: 1, opts: S.exploitations.map(e => ({ v: e.id, l: e.nom })) }], values: u, onSave: v => { Object.assign(u, v); log(`Rôle modifié : ${u.nom}`); toast('Utilisateur modifié'); refresh(); } }); };
ACT['toggle-user'] = id => { need('utilisateurs', 'edit'); const u = S.users.find(x => x.id === +id); u.actif = !u.actif; log(`Compte ${u.actif ? 'réactivé' : 'désactivé'} : ${u.nom}`); toast(u.actif ? 'Compte réactivé' : 'Compte désactivé'); refresh(); };
ACT['reset-demo'] = () => { need('parametres', 'edit'); confirmBox('Toutes les données de démonstration seront remises à zéro. Vous serez déconnecté.', () => { try { localStorage.removeItem(KEY); } catch (e) { } S = buildSeed(); setSession(null); cache = {}; location.hash = ''; render(); toast('Démo réinitialisée'); }, 'Réinitialiser'); };
ACT.logout = () => { log('Déconnexion'); save(); setSession(null); location.hash = ''; render(); };
ACT.menu = () => document.body.classList.toggle('nav-open');

/* ---------- Connexion ---------- */
function showLogin() {
  $('#app').hidden = true; const L = $('#login'); L.hidden = false;
  if (L.dataset.ready) return; L.dataset.ready = 1;
  let cells = ''; for (let r = 0; r < 9; r++) { cells += `<div class="hexrow">${Array.from({ length: 8 - (r % 2) }, (_, c) => `<i class="hx" style="--d:${((r * 7 + c * 13) % 40) * 55}ms"></i>`).join('')}</div>`; }
  const demo = [[1, 'admin'], [2, 'responsable'], [3, 'agent'], [4, 'responsable'], [5, 'agent']];
  L.innerHTML = `<div class="l-art" aria-hidden="true"><div class="comb">${cells}</div></div><div class="l-form"><div class="brand">${LOGO}<span>Miel Poops</span></div><h1>Vos ruches, vos récoltes et vos ventes dans un seul carnet.</h1><form id="lf" novalidate><div class="field"><label for="l_e">Adresse e-mail</label><input id="l_e" name="email" type="email" autocomplete="username" placeholder="hery@hautesterres.mg"></div><div class="field"><label for="l_p">Mot de passe</label><input id="l_p" name="pw" type="password" autocomplete="current-password" placeholder="demo1234"></div><p class="ferr" role="alert"></p><button class="btn primary wide">Se connecter</button></form>
  <div class="demo"><h2>Comptes de démonstration</h2><p class="muted">Un clic remplit le formulaire. Mot de passe : demo1234</p>${demo.map(([id]) => { const u = S.users.find(x => x.id === id); const ex = u.exp ? S.exploitations.find(e => e.id === u.exp) : null; return `<button type="button" class="acct" data-demo="${u.email}"><b>${esc(u.nom)}</b><span>${ROLE[u.role]}${ex ? ' · ' + esc(ex.loc.split(',')[0]) : ''}</span></button>`; }).join('')}</div></div>`;
  $('#lf').onsubmit = e => {
    e.preventDefault(); const f = e.target; const err = $('.ferr', f); const u = S.users.find(x => x.email.toLowerCase() === f.email.value.trim().toLowerCase());
    if (!f.email.value.trim() || !f.pw.value) return err.textContent = 'Renseignez votre e-mail et votre mot de passe.';
    if (!u || f.pw.value !== 'demo1234') return err.textContent = 'E-mail ou mot de passe incorrect.';
    const ex = u.exp ? S.exploitations.find(x => x.id === u.exp) : null;
    if (!u.actif) return err.textContent = 'Ce compte est désactivé. Contactez l’administrateur.';
    if (ex && !ex.actif) return err.textContent = 'Cette exploitation est désactivée. Contactez l’administrateur.';
    setSession(u.id); log('Connexion'); save(); location.hash = ''; render();
  };
  L.addEventListener('click', e => { const b = e.target.closest('[data-demo]'); if (b) { const f = $('#lf'); f.email.value = b.dataset.demo; f.pw.value = 'demo1234'; $('.ferr', f).textContent = ''; $('button.primary', f).focus(); } });
}

/* ---------- Coquille de l'application & routeur ---------- */
function shell() {
  $('#login').hidden = true; $('#app').hidden = false; const u = me(); const nav = u.role === 'admin' ? NAV_ADMIN : NAV; const ex = u.exp ? exploitation() : null;
  const open = u.exp ? tbl('alertes').filter(a => a.statut === 'Ouverte').length : 0;
  $('#side').innerHTML = `<div class="brand">${LOGO}<span>Miel Poops</span></div>${ex ? `<div class="tenant"><b>${esc(ex.nom)}</b><span>${esc(ex.loc.split(',')[0])} · ${esc(ex.code)}</span></div>` : '<div class="tenant"><b>Administration</b><span>Toutes les exploitations</span></div>'}<nav aria-label="Navigation principale">${nav.map(([g, items]) => { const vis = items.filter(i => can(i[0], 'view')); return vis.length ? `${g ? `<h4>${g}</h4>` : ''}${vis.map(([k, l, i]) => `<a href="#${k}" data-nav="${k}">${ic(i)}<span>${l}</span>${k === 'sante' && open ? `<em>${open}</em>` : ''}</a>`).join('')}` : ''; }).join('')}</nav><div class="me"><div class="av">${esc(u.nom.split(' ').map(x => x[0]).join(''))}</div><div><b>${esc(u.nom)}</b><span>${ROLE[u.role]}</span></div><button class="icon" data-act="logout" title="Se déconnecter" aria-label="Se déconnecter">${ic('logout')}</button></div>`;
  $('#top').innerHTML = `<button class="icon menu" data-act="menu" aria-label="Ouvrir le menu">${ic('menu')}</button><span class="crumb">${ex ? esc(ex.nom) : 'Administration'}</span><div class="top-r">${u.exp ? `<a class="bell" href="#sante" aria-label="${open} alerte${open > 1 ? 's' : ''} ouverte${open > 1 ? 's' : ''}">${ic('bell')}${open ? `<em>${open}</em>` : ''}</a>` : ''}<span class="chip role">${ROLE[u.role]}</span></div>`;
}
function render() {
  if (!session || !me()) { showLogin(); return; }
  const u = me(); const ex = u.exp ? exploitation() : null; if (ex && !ex.actif) { setSession(null); showLogin(); return; }
  shell(); const def = u.role === 'admin' ? 'apercu' : 'dashboard'; let k = location.hash.replace(/^#\/?/, '').split('/')[0] || def;
  if (!PAGES[k]) k = def; const view = $('#view');
  if (!can(k, 'view')) view.innerHTML = `<div class="forbid">${ic('lock', 40)}<h1>Accès refusé</h1><p>Votre rôle (${ROLE[u.role].toLowerCase()}) ne permet pas d’ouvrir cette page.</p><a class="btn primary" href="#${def}">Retour au tableau de bord</a></div>`;
  else view.innerHTML = PAGES[k]();
  $$('#side nav a').forEach(a => a.classList.toggle('on', a.dataset.nav === k)); document.title = `${TITLES[k]} · Miel Poops`; document.body.classList.remove('nav-open');
}

/* ---------- Événements globaux ---------- */
document.addEventListener('click', e => {
  const a = e.target.closest('[data-act]');
  if (a && a.type !== 'checkbox') { e.preventDefault(); run(a); return; }
  if (e.target.closest('[data-close]')) { closeDlg(); return; }
  if (e.target.closest('[data-close-drawer]') || e.target.id === 'scrim') { closeDrawer(); return; }
  const s = e.target.closest('[data-sort]'); if (s) { const [id, k] = s.dataset.sort.split(':'); const u = UI[id]; u.sort = u.sort && u.sort.k === k ? { k, dir: -u.sort.dir } : { k, dir: 1 }; refreshTable(id); return; }
  const p = e.target.closest('[data-pg]'); if (p) { const [id, n] = p.dataset.pg.split(':'); UI[id].page = +n; refreshTable(id); return; }
  if (e.target.id === 'dlg') closeDlg();
});
document.addEventListener('change', e => { const a = e.target.closest('input[type=checkbox][data-act]'); if (a) run(a); const f = e.target.closest('[data-tf]'); if (f) { const u = UI[f.dataset.tf]; u.f[f.dataset.k] = f.value; u.page = 1; refreshTable(f.dataset.tf); } });
document.addEventListener('input', e => { const q = e.target.closest('[data-tq]'); if (q) { const u = UI[q.dataset.tq]; u.q = q.value; u.page = 1; refreshTable(q.dataset.tq); } });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });
function run(el) {
  const fn = ACT[el.dataset.act]; if (!fn) return;
  if (el.dataset.act === 'add-interv' && $('#dlg').open) closeDlg();
  try { fn(el.dataset.id, el); } catch (err) {
    if (err.message === '403') { toast('403 : cette donnée n’appartient pas à votre exploitation.', 'err'); log('Accès refusé (403)'); save(); }
    else if (err.message === 'PERM') toast('Action non autorisée pour votre rôle.', 'err');
    else { console.error(err); toast('Une erreur est survenue. Réessayez.', 'err'); }
  }
}
document.addEventListener('submit', e => {
  if (e.target.id === 'params') { e.preventDefault(); const f = e.target; const v = { nom: f.nom.value.trim(), seuilDefaut: +f.seuilDefaut.value, sessionMin: +f.sessionMin.value, cacheMin: +f.cacheMin.value, inscriptions: f.inscriptions.checked }; if (!v.nom || [v.seuilDefaut, v.sessionMin, v.cacheMin].some(n => Number.isNaN(n) || n < 0)) { $('.ferr', f).textContent = 'Vérifiez les valeurs saisies.'; return; } Object.assign(S.params, v); log('Paramètres modifiés'); save(); $('.ferr', f).textContent = ''; toast('Paramètres enregistrés'); }
});
window.addEventListener('hashchange', () => { closeDrawer(); render(); window.scrollTo(0, 0); });

load(); render();
})();
