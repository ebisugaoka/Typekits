(async () => {
  await document.fonts.ready;
  const projects = {
    "darkmode-mono-off": "tpt1ubs",
    "darkmode-off-cc": "inn6pos",
    "darkmode-mono-on": "kls6vob",
    "darkmode-on-cc": "enq4uot",
    "early-sans": "lve1qcg",
    "gotham-narrow": "oco8nnt",
    "hardcover": "gcb6fka",
    "late-serif": "odv1vbp",
    "neue-frutiger-world": "kpd4hmf",
    "optima-nova-lt": "kgl8dan",
    "optima-nova-lt-titling": "bna8epi",
    "proxima-nova": "xej8fvq",
    "proxima-sera": "wqb2luw",
    "the-henston": "jjv4ikq",
    "the-seasons": "yjl5byn",
    "trust-1a": "zpp0qgm",
    "trust-3a": "kid0cxf",
    "jovie-glow": "ojs6fgb",
    "jovie": "nau2avx",
    "calvino": "fqk0vtp",
    "la-mericana": "yer0gfn",
    "nimbus-roman": "pmz2qpy",
    "estratto": "tkg2lry",
    "monarcha": "odp0wju",
    "merriweather": "gac1axk",
    "differently": "wze7sch",
    "ivymazarin": "hlt4wpq",
    "ivyora-text": "hdr8gsm",
    "ivyora-display": "hdr8gsm",
    "ivyjournal": "dud8mzh",
    "ivypresto-display": "ouh3xfe",
    "ivypresto-text": "ouh3xfe",
    "ivypresto-headline": "ouh3xfe",
    "gotham": "bdg7ton",
    "myriad-pro": "cpa3wtf",
    "comma-sans": "zzf5fqc",
    "comma-serif": "edc7dml",
    "comma-base": "ecn3pap",
    "katha-latin": "lum0hmc",
    "iowan-old-style-titling": "htx4wzs",
    "iowan-old-style": "uqy8tea",
    "pt-serif": "qab3uxs",
    "pt-serif-narrow": "saz2iej",
    "pt-sans-narrow": "pop0eke",
    "pt-sans": "qho0ddd",
    "pt-serif-caption": "bsl3xtx",
    "pt-sans-caption": "mth5zxx"
};
  const css = getComputedStyle(document.documentElement);
  const faces = new Set(Array.from(document.fonts, f => f.family.replace(/["']/g, '').toLowerCase()));
  const links = Array.from(document.querySelectorAll('link[rel~="stylesheet"]'));
  const rows = [];
  const expected = new Set();
  for (const [key, kit] of Object.entries(projects)) {
    const value = css.getPropertyValue('--font-family-' + key).trim();
    if (!value) continue;
    expected.add(kit);
    const family = value.split(',')[0].replace(/["']/g, '').trim();
    const matches = links.filter(l => l.href === 'https://use.typekit.net/' + kit + '.css');
    rows.push({ key, family, kit, links: matches.length, sheet: !!matches[0]?.sheet,
      registered: faces.has(family.toLowerCase()) });
  }
  console.table(rows);
  const summary = {
    enabled: rows.length, expectedKits: expected.size,
    adobeLinks: links.filter(l => l.hostname === 'use.typekit.net').length,
    bunnySheet: links.some(l => l.hostname === 'fonts.bunny.net' && !!l.sheet),
    notoSans: faces.has('noto sans'),
    fallbacks: ['sans', 'serif', 'monospace'].every(k => !!css.getPropertyValue('--font-fallback-' + k).trim()),
    review: rows.filter(r => r.links !== 1 || !r.sheet || !r.registered).map(r => r.key)
  };
  console.log(summary);
  return summary;
})()
