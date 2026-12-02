/* Miel Poops — jeu de données de démonstration (équivalent des Seeders Laravel) */
const TODAY = '2026-11-20';
const CATALOGUE = [
  { n: 'Miel de litchi – pot 500 g', pu: 14000 },
  { n: "Miel d'eucalyptus – pot 500 g", pu: 12000 },
  { n: 'Miel toutes fleurs – pot 1 kg', pu: 20000 },
  { n: "Cire d'abeille – 250 g", pu: 9000 },
  { n: 'Propolis – flacon 30 ml', pu: 15000 }
];

function rng(seed) {
  return () => {
    seed |= 0; seed = (seed + 0x6D2B79F5) | 0;
    let t = Math.imul(seed ^ (seed >>> 15), 1 | seed);
    t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

function buildSeed() {
  const r = rng(11);
  let seq = 1000;
  const id = () => ++seq;
  const pick = a => a[Math.floor(r() * a.length)];
  const P = n => String(n).padStart(2, '0');
  const date = (m, d) => `2026-${P(m)}-${P(d)}`;
  const rdate = (m1, m2, dmax = 27) => date(m1 + Math.floor(r() * (m2 - m1 + 1)), 1 + Math.floor(r() * dmax));

  const S = {
    exploitations: [
      { id: 1, code: 'EXP-ANT-01', nom: 'Rucher des Hautes Terres', loc: 'Antsirabe, Vakinankaratra', resp: 'Hery Rakoto', contact: '+261 34 12 345 67', desc: "Exploitation familiale spécialisée dans le miel de litchi et d'eucalyptus.", created: '2024-03-12', actif: true },
      { id: 2, code: 'EXP-FIA-02', nom: 'Miel du Betsileo', loc: 'Fianarantsoa, Haute Matsiatra', resp: 'Faly Andria', contact: '+261 32 98 765 43', desc: 'Coopérative de trois apiculteurs autour des collines de Fianarantsoa.', created: '2025-01-20', actif: true },
      { id: 3, code: 'EXP-SOF-03', nom: 'Apiculture Sofia', loc: 'Antsohihy, Sofia', resp: 'Mino Razafy', contact: '+261 33 55 120 08', desc: 'Nouvelle exploitation, en attente de validation.', created: '2025-08-05', actif: false }
    ],
    users: [
      { id: 1, nom: 'Nirina Admin', email: 'admin@mielpoops.mg', role: 'admin', exp: null, perms: {}, actif: true },
      { id: 2, nom: 'Hery Rakoto', email: 'hery@hautesterres.mg', role: 'responsable', exp: 1, perms: {}, actif: true },
      { id: 3, nom: 'Soa Randria', email: 'soa@hautesterres.mg', role: 'agent', exp: 1, perms: { harvest: true }, actif: true },
      { id: 7, nom: 'Lanto Rasoa', email: 'lanto@hautesterres.mg', role: 'agent', exp: 1, perms: { harvest: false }, actif: true },
      { id: 4, nom: 'Faly Andria', email: 'faly@betsileo.mg', role: 'responsable', exp: 2, perms: {}, actif: true },
      { id: 5, nom: 'Tiana Rabe', email: 'tiana@betsileo.mg', role: 'agent', exp: 2, perms: { harvest: false }, actif: true },
      { id: 6, nom: 'Mino Razafy', email: 'mino@sofia.mg', role: 'responsable', exp: 3, perms: {}, actif: true }
    ],
    ruchers: [], ruches: [], colonies: [], campagnes: [], activites: [], alertes: [], interventions: [],
    produits: [], mouvements: [], recoltes: [], clients: [], ventes: [], finances: [], floraisons: [], journal: [],
    params: { nom: 'Miel Poops', inscriptions: true, seuilDefaut: 20, sessionMin: 60, cacheMin: 5 }
  };

  const CFG = [
    {
      e: 1, L: 'ANT', resp: 2, users: [2, 3, 7],
      ruchers: [
        ['Ambohimena', 'Ambohimena, Antsirabe II', "Colline d'eucalyptus, exposition est", 7],
        ['Vinaninkarena', 'Vinaninkarena, Antsirabe', 'Vallée maraîchère près du lac', 6],
        ['Antsirabe Nord', 'Route de Betafo', 'Verger de litchis', 5]
      ]
    },
    {
      e: 2, L: 'FIA', resp: 4, users: [4, 5],
      ruchers: [
        ['Ambalavao Sud', 'Ambalavao, Fianarantsoa', 'Collines et vergers de pêchers', 6],
        ['Ialatsara', 'Ialatsara, Fianarantsoa', 'Lisière de forêt, près de la rivière', 5]
      ]
    }
  ];

  const reines = ['Reine 2025, marquée jaune', 'Reine 2026, marquée verte', 'Reine 2024, marquée bleue', "Reine d'élevage 2026, marquée blanche", 'Non renseignée'];
  const actTypes = ['Inspection', "Vérification de l'état", 'Nettoyage et entretien', 'Nourrissement', 'Réparation du matériel', 'Intervention sanitaire', 'Préparation de récolte', 'Récolte'];
  const actDesc = {
    'Inspection': 'Inspection complète des cadres, couvain et réserves.',
    "Vérification de l'état": 'Contrôle rapide de la population et de la ponte.',
    'Nettoyage et entretien': 'Nettoyage du plateau et grattage des cadres.',
    'Nourrissement': 'Apport de sirop de sucre (1:1).',
    'Réparation du matériel': 'Remplacement de cadres abîmés.',
    'Intervention sanitaire': 'Traitement préventif contre le varroa.',
    'Préparation de récolte': 'Pose des hausses et vérification de l’operculation.',
    'Récolte': 'Récolte des cadres operculés.'
  };
  const actCost = { 'Nourrissement': 15000, 'Réparation du matériel': 22000, 'Intervention sanitaire': 18000, 'Nettoyage et entretien': 5000, 'Préparation de récolte': 8000, 'Récolte': 12000 };

  for (const c of CFG) {
    const e = c.e;
    const ruchersIds = [];
    let n = 0;
    c.ruchers.forEach((ru, i) => {
      const rid = id();
      ruchersIds.push(rid);
      S.ruchers.push({ id: rid, exp: e, code: `RCH-${c.L}-${P(i + 1)}`, nom: ru[0], loc: ru[1], desc: ru[2], date: `2024-0${3 + i}-1${i}`, etat: 'Actif', obs: '' });
      for (let k = 0; k < ru[3]; k++) {
        n++;
        const last = i === c.ruchers.length - 1 && k === ru[3] - 1;
        const etat = last ? 'Faible' : (r() < 0.6 ? 'Bon' : (r() < 0.7 ? 'Moyen' : 'Faible'));
        const statut = last ? 'Hors service' : (r() < 0.88 ? 'Active' : 'Inactive');
        const hid = id();
        S.ruches.push({ id: hid, exp: e, code: `RU-${c.L}-${String(n).padStart(3, '0')}`, nom: `Ruche ${n}`, type: pick(['Langstroth', 'Dadant', 'Kényane']), rucher: rid, date: `2025-0${1 + Math.floor(r() * 8)}-${P(1 + Math.floor(r() * 27))}`, etat, statut, obs: '' });
        if (statut !== 'Hors service' && !(statut === 'Inactive' && r() < 0.5)) {
          S.colonies.push({ id: id(), exp: e, code: `COL-${c.L}-${String(n).padStart(3, '0')}`, ruche: hid, date: `2025-0${2 + Math.floor(r() * 7)}-${P(1 + Math.floor(r() * 27))}`, etat, dev: etat === 'Bon' ? pick(['Fort', 'Fort', 'Moyen']) : (etat === 'Moyen' ? 'Moyen' : 'Faible'), reine: pick(reines), statut: 'Active' });
        }
      }
    });
    const hv = S.ruches.filter(x => x.exp === e);
    const cols = S.colonies.filter(x => x.exp === e);

    // Campagnes
    const camps = e === 1 ? [
      ['CAMP-2026-LIT', 'Campagne litchi 2026', 'Miel', '2026-09-15', '2026-12-31', '', 'En cours', [ruchersIds[2], ruchersIds[1]], 'Floraison des litchis en cours, récolte prévue fin novembre.'],
      ['CAMP-2026-EUC', 'Campagne eucalyptus 2026', 'Miel', '2026-04-15', '2026-08-15', '2026-08-20', 'Terminée', [ruchersIds[0]], 'Très bonne saison sur les collines.'],
      ['CAMP-2027-FOR', 'Campagne miel de forêt 2027', 'Mixte', '2027-03-01', '2027-06-30', '', 'Prévue', [ruchersIds[0], ruchersIds[1]], 'À préparer : hausses et pots.']
    ] : [
      ['CAMP-2026-PEC', 'Campagne pêchers et fleurs 2026', 'Miel', '2026-08-10', '2026-12-15', '', 'En cours', [ruchersIds[0], ruchersIds[1]], ''],
      ['CAMP-2026-HIV', 'Campagne hiver 2026', 'Miel', '2026-05-01', '2026-07-31', '2026-07-28', 'Terminée', [ruchersIds[1]], '']
    ];
    const campIds = camps.map(x => { const cid = id(); S.campagnes.push({ id: cid, exp: e, code: x[0], nom: x[1], type: x[2], debut: x[3], finPrev: x[4], finReelle: x[5], statut: x[6], ruchers: x[7], obs: x[8] }); return cid; });
    const campFor = d => { const c = S.campagnes.find(x => x.exp === e && x.debut <= d && d <= (x.finReelle || x.finPrev)); return c ? c.id : ''; };

    // Activités
    const nAct = e === 1 ? 32 : 15;
    const staff = S.users.filter(u => c.users.includes(u.id));
    for (let i = 0; i < nAct; i++) {
      const t = pick(actTypes);
      const d = rdate(3, 11, i % 2 ? 27 : 18);
      const h = pick(hv.filter(x => x.statut === 'Active'));
      S.activites.push({ id: id(), exp: e, date: d <= TODAY ? d : '2026-11-10', type: t, desc: actDesc[t], cible: h.id, resp: pick(staff).nom, cout: actCost[t] || 0, campagne: campFor(d), obs: '' });
    }

    // Alertes sanitaires et interventions
    const mkAlert = (hIdx, grav, desc, d, statut, interv) => {
      const h = hv[hIdx]; const col = cols.find(x => x.ruche === h.id);
      const aid = id();
      S.alertes.push({ id: aid, exp: e, date: d, ruche: h.id, colonie: col ? col.id : null, gravite: grav, description: desc, statut, par: staff[1] ? staff[1].nom : staff[0].nom, clos: statut === 'Résolue' ? '2026-10-30' : '' });
      if (interv) S.interventions.push({ id: id(), exp: e, alerte: aid, ruche: h.id, colonie: col ? col.id : null, date: interv[0], desc: interv[1], resp: staff[0].nom });
    };
    if (e === 1) {
      mkAlert(2, 'Élevée', 'Varroa suspecté : abeilles à ailes déformées devant la ruche.', '2026-11-12', 'Ouverte');
      mkAlert(8, 'Moyenne', 'Population faible, réserves presque vides après les pluies.', '2026-11-08', 'Ouverte', ['2026-11-10', 'Nourrissement au sirop 1:1, 2 kg, contrôle prévu dans 10 jours.']);
      mkAlert(13, 'Faible', 'Fourmis sur le plateau.', '2026-10-22', 'Résolue', ['2026-10-24', 'Pose de barrières d’huile sur les pieds de la ruche.']);
      mkAlert(5, 'Critique', 'Reine absente, plus de couvain frais.', '2026-11-17', 'Ouverte');
      const col5 = S.colonies.find(x => x.ruche === hv[5].id); if (col5) { col5.statut = 'Orpheline'; col5.dev = 'Faible'; }
    } else {
      mkAlert(3, 'Moyenne', 'Traces de fausse teigne sur deux cadres.', '2026-11-14', 'Ouverte');
    }

    // Produits & stocks
    const prods = e === 1 ? [
      ['Combinaison de protection', 'Équipement de protection', 'pièce', 2, [4]],
      ['Enfumoir', 'Matériel apicole', 'pièce', 1, [3, -0]],
      ['Sirop de nourrissement', 'Nourriture des colonies', 'kg', 20, [40, -28]],
      ['Acide oxalique (dilué)', "Produit d'intervention", 'litre', 2, [3, -1.5]],
      ['Pots en verre 500 g', 'Emballage', 'pièce', 100, [500, -160]],
      ['Cadres cirés', 'Matériel apicole', 'pièce', 30, [80, -58]],
      ['Désinfectant pour matériel', "Produit d'entretien", 'litre', 2, [10, -3]]
    ] : [
      ['Combinaison de protection', 'Équipement de protection', 'pièce', 2, [3]],
      ['Sirop de nourrissement', 'Nourriture des colonies', 'kg', 15, [30, -10]],
      ['Pots en verre 500 g', 'Emballage', 'pièce', 80, [200, -90]],
      ['Cadres cirés', 'Matériel apicole', 'pièce', 20, [40, -36]],
      ['Extracteur à miel (location)', 'Matériel de récolte', 'jour', 1, [5, -2]]
    ];
    prods.forEach(p => {
      const pid = id();
      S.produits.push({ id: pid, exp: e, nom: p[0], cat: p[1], unite: p[2], seuil: p[3] });
      S.mouvements.push({ id: id(), exp: e, produit: pid, type: 'Entrée', qte: p[4][0], date: '2026-01-10', motif: 'Stock de départ', par: staff[0].nom });
      if (p[4][1]) S.mouvements.push({ id: id(), exp: e, produit: pid, type: 'Sortie', qte: -p[4][1], date: rdate(5, 10), motif: pick(['Utilisé lors des inspections', 'Utilisé pour une intervention', 'Utilisé lors de la récolte']), par: pick(staff).nom });
    });

    // Récoltes
    const rec = e === 1 ? [
      ['2026-06-12', "Miel d'eucalyptus", 46, 0, 1, 'Excellente'], ['2026-07-03', "Miel d'eucalyptus", 58, 0, 1, 'Bonne'],
      ['2026-07-27', "Miel d'eucalyptus", 41, 0, 1, 'Bonne'], ['2026-08-14', "Miel d'eucalyptus", 33, 0, 1, 'Moyenne'],
      ['2026-09-22', 'Miel toutes fleurs', 22, 1, 0, 'Bonne'], ['2026-10-05', 'Propolis', 1.8, 1, 0, 'Excellente'],
      ['2026-08-18', "Cire d'abeille", 6.5, 0, 1, 'Bonne'], ['2026-11-08', 'Miel de litchi', 27, 2, 0, 'Excellente'],
      ['2026-11-14', 'Miel de litchi', 31, 2, 0, 'Excellente'], ['2026-11-18', 'Miel de litchi', 19, 1, 0, 'Bonne']
    ] : [
      ['2026-06-20', 'Miel toutes fleurs', 24, 1, 1, 'Bonne'], ['2026-07-15', 'Miel toutes fleurs', 29, 1, 1, 'Bonne'],
      ['2026-10-10', 'Miel de pêcher', 16, 0, 0, 'Excellente'], ['2026-11-12', 'Miel de pêcher', 21, 0, 0, 'Bonne']
    ];
    rec.forEach(x => S.recoltes.push({ id: id(), exp: e, date: x[0], produit: x[1], qte: x[2], unite: 'kg', rucher: ruchersIds[x[3]], campagne: campIds[x[4]], qualite: x[5], obs: '' }));

    // Clients & ventes
    const cls = e === 1 ? [
      ['Épicerie fine Tsiky', 'Professionnel', '+261 34 11 222 33', 'contact@tsiky.mg', 'Rue Rainandriamampandry, Antsirabe'],
      ['Hôtel Les Thermes', 'Professionnel', '+261 32 44 555 66', 'achats@lesthermes.mg', 'Avenue de l’Indépendance, Antsirabe'],
      ['Mme Raharimalala', 'Particulier', '+261 33 12 000 45', '', 'Ampasambazaha, Antsirabe'],
      ['Boutique Vahiny', 'Professionnel', '+261 34 77 888 99', 'vahiny@gmail.com', 'Analakely, Antananarivo'],
      ['M. Rasolofo', 'Particulier', '+261 32 22 111 07', '', 'Tsarasaotra, Antsirabe'],
      ['Coopérative Tanjona', 'Professionnel', '+261 34 90 123 45', 'tanjona@coop.mg', 'Betafo']
    ] : [
      ['Restaurant Le Zébu Gourmand', 'Professionnel', '+261 34 50 600 70', '', 'Centre-ville, Fianarantsoa'],
      ['Mme Ravao', 'Particulier', '+261 33 40 500 60', '', 'Tanana Haute Ville'],
      ['Marché de la Haute Ville', 'Professionnel', '+261 32 10 200 30', '', 'Haute Ville, Fianarantsoa']
    ];
    const clIds = cls.map(x => { const cid = id(); S.clients.push({ id: cid, exp: e, nom: x[0], type: x[1], tel: x[2], email: x[3], adresse: x[4], obs: '' }); return cid; });
    const nV = e === 1 ? 10 : 5;
    for (let i = 0; i < nV; i++) {
      const lines = []; const used = new Set();
      for (let k = 0; k < 1 + Math.floor(r() * 3); k++) {
        const ci = Math.floor(r() * CATALOGUE.length); if (used.has(ci)) continue; used.add(ci);
        lines.push({ p: CATALOGUE[ci].n, q: 2 + Math.floor(r() * 10), pu: CATALOGUE[ci].pu });
      }
      const total = lines.reduce((s, l) => s + l.q * l.pu, 0);
      const mode = pick([1, 1, 2, 0]);
      const paye = mode === 1 ? total : (mode === 2 ? Math.round(total / 2 / 1000) * 1000 : 0);
      const vid = id(); const d = rdate(5, 11, 20);
      S.ventes.push({ id: vid, exp: e, date: d <= TODAY ? d : '2026-11-05', client: pick(clIds), lignes: lines, total, paye });
      if (paye > 0) S.finances.push({ id: id(), exp: e, date: d <= TODAY ? d : '2026-11-05', type: 'Recette', cat: 'Vente de miel', desc: `Paiement vente #${vid}`, montant: paye, ref: vid });
    }

    // Dépenses
    const deps = [
      ['Matériel', 'Achat de cadres et cire gaufrée', 185000], ['Consommables', 'Pots en verre et couvercles', 96000],
      ['Nourriture des colonies', 'Sucre pour sirop', 74000], ['Entretien des équipements', 'Réparation de l’enfumoir', 18000],
      ['Transport', 'Transport de hausses vers le rucher', 30000], ['Main-d’œuvre', 'Aide saisonnière à la récolte', 120000],
      ['Autres dépenses', 'Frais de marché', 25000], ['Matériel', 'Extracteur à miel (location)', 60000]
    ];
    deps.forEach(x => S.finances.push({ id: id(), exp: e, date: rdate(3, 11), type: 'Dépense', cat: x[0], desc: x[1], montant: e === 1 ? x[2] : Math.round(x[2] * 0.6 / 1000) * 1000, ref: null }));
    S.finances.push({ id: id(), exp: e, date: '2026-08-02', type: 'Recette', cat: 'Autres revenus', desc: 'Prestation de pollinisation', montant: 80000, ref: null });

    // Floraisons
    const flo = e === 1 ? [
      ['Litchi', 2, '2026-09-10', '2026-11-30', 'En cours', 'Pic de floraison début octobre'],
      ['Jacaranda', 1, '2026-10-05', '2026-11-25', 'En cours', ''],
      ['Eucalyptus', 0, '2026-04-20', '2026-08-10', 'Terminée', 'Source principale du miel de saison sèche'],
      ['Mimosa', 1, '2026-06-25', '2026-09-05', 'Terminée', ''],
      ['Tithonia (tournesol du Mexique)', 0, '2026-05-01', '2026-07-15', 'Terminée', ''],
      ['Bruyère malgache', 0, '2027-02-10', '2027-04-20', 'Prévue', 'À surveiller avant la campagne 2027']
    ] : [
      ['Pêcher', 0, '2026-08-05', '2026-10-05', 'Terminée', ''],
      ['Caféier', 1, '2026-10-01', '2026-11-30', 'En cours', ''],
      ['Eucalyptus', 1, '2026-05-10', '2026-07-30', 'Terminée', '']
    ];
    flo.forEach(x => S.floraisons.push({ id: id(), exp: e, plante: x[0], rucher: ruchersIds[x[1]], debut: x[2], fin: x[3], etat: x[4], obs: x[5] }));
  }

  S.journal.push(
    { t: '2026-11-18T08:12:00', u: 'Hery Rakoto', exp: 1, m: 'Récolte ajoutée : Miel de litchi, 19 kg' },
    { t: '2026-11-17T16:40:00', u: 'Soa Randria', exp: 1, m: 'Problème signalé : reine absente (critique)' },
    { t: '2026-11-14T10:05:00', u: 'Faly Andria', exp: 2, m: 'Récolte ajoutée : Miel de pêcher, 21 kg' },
    { t: '2026-11-02T09:00:00', u: 'Nirina Admin', exp: null, m: 'Exploitation EXP-SOF-03 désactivée (en attente de validation)' }
  );
  S.seq = seq;
  return S;
}
