# Typekits 1.1.0

MediaWiki 1.47.2 review build. The manifest retains the original 1.43 minimum.
Copy the Typekits directory to extensions/Typekits and put this in LocalSettings.php.

```php
wfLoadExtension( 'Typekits' );
```

Remove any old hook that adds the same font links. Existing installations can keep their load line.
Use individual overrides to preserve all other defaults.

```php
$wgTypekitsEnabledFonts['gotham-narrow'] = true;
$wgTypekitsEnabledFonts['ivyora-text'] = false;
// Example of an optional CSS family override
$wgTypekitsFontFamilies['pt-serif'] = 'pt-serif-pro';
```

Use boolean switches and plain family names. Rename existing katha settings to katha-latin.
Gotham and Gotham Narrow have independent switches. Both default off, as does Katha Latin.
Review any old PT or Iowan overrides. The table follows the supplied PHP registry, including
the Iowan titling mapping. Confirm those names against the published Adobe projects.

Bunny Noto and the local fallback module load even with all switches off.
A shared Adobe project loads once if any of its families are active. Disabling a switch
removes its variable, though the project may still supply that face.
Apply the variables in your skin or site CSS.

```css
body { font-family: var(--font-family-darkmode-on-cc, var(--font-fallback-sans)); }
code { font-family: var(--font-family-darkmode-mono-on, var(--font-fallback-monospace)); }
```

## Live check

After deployment, reload an uncached wiki page and run the contents of tests/check-page.js
in the browser console. It reads the page without changing it. Compare its enabled rows
with your settings. Check the Network panel for failed stylesheet or font requests and the
browser's rendered fonts panel on an element using your chosen family. The script checks
registered faces, not glyph coverage or successful font downloads.

## Registry

| Switch and --font-family- suffix | Default | Project | CSS family | Fallback |
| --- | --- | --- | --- | --- |
| `darkmode-mono-off` | off | `tpt1ubs` | `darkmode-mono-off` | monospace |
| `darkmode-off-cc` | off | `inn6pos` | `darkmode-off-cc` | sans |
| `darkmode-mono-on` | on | `kls6vob` | `darkmode-mono-on` | monospace |
| `darkmode-on-cc` | on | `enq4uot` | `darkmode-on-cc` | sans |
| `early-sans` | off | `lve1qcg` | `early-sans-variable` | sans |
| `gotham-narrow` | off | `oco8nnt` | `gotham-narrow` | sans |
| `hardcover` | on | `gcb6fka` | `hardcover-vf` | serif |
| `late-serif` | off | `odv1vbp` | `late-serif-variable` | serif |
| `neue-frutiger-world` | off | `kpd4hmf` | `neue-frutiger-world` | sans |
| `optima-nova-lt` | off | `kgl8dan` | `optima-nova-lt-pro` | sans |
| `optima-nova-lt-titling` | off | `bna8epi` | `optima-nova-lt-pro-titling` | sans |
| `proxima-nova` | off | `xej8fvq` | `proxima-nova` | sans |
| `proxima-sera` | off | `wqb2luw` | `proxima-sera` | serif |
| `the-henston` | on | `jjv4ikq` | `the-henston` | serif |
| `the-seasons` | on | `yjl5byn` | `the-seasons` | serif |
| `trust-1a` | off | `zpp0qgm` | `trust-1a` | sans |
| `trust-3a` | off | `kid0cxf` | `trust-3a` | serif |
| `jovie-glow` | off | `ojs6fgb` | `jovie-glow` | serif |
| `jovie` | off | `nau2avx` | `jovie` | serif |
| `calvino` | off | `fqk0vtp` | `calvino` | serif |
| `la-mericana` | on | `yer0gfn` | `la-mericana` | serif |
| `nimbus-roman` | off | `pmz2qpy` | `nimbus-roman` | serif |
| `estratto` | off | `tkg2lry` | `estratto` | serif |
| `monarcha` | off | `odp0wju` | `monarcha` | serif |
| `merriweather` | off | `gac1axk` | `merriweather` | serif |
| `differently` | on | `wze7sch` | `differently` | serif |
| `ivymazarin` | on | `hlt4wpq` | `ivymazarin-vf` | serif |
| `ivyora-text` | on | `hdr8gsm` | `ivyora-text` | serif |
| `ivyora-display` | on | `hdr8gsm` | `ivyora-display` | serif |
| `ivyjournal` | on | `dud8mzh` | `ivyjournal` | serif |
| `ivypresto-display` | on | `ouh3xfe` | `ivypresto-display` | serif |
| `ivypresto-text` | on | `ouh3xfe` | `ivypresto-text` | serif |
| `ivypresto-headline` | on | `ouh3xfe` | `ivypresto-headline` | serif |
| `gotham` | off | `bdg7ton` | `gotham` | sans |
| `myriad-pro` | off | `cpa3wtf` | `myriad-pro` | sans |
| `comma-sans` | on | `zzf5fqc` | `comma-sans` | sans |
| `comma-serif` | on | `edc7dml` | `comma-serif` | serif |
| `comma-base` | off | `ecn3pap` | `comma-base` | sans |
| `katha-latin` | off | `lum0hmc` | `katha-latin` | serif |
| `iowan-old-style-titling` | off | `htx4wzs` | `iowan-old-style-bt-pro` | serif |
| `iowan-old-style` | off | `uqy8tea` | `iowan-old-style-bt` | serif |
| `pt-serif` | off | `qab3uxs` | `pt-serif-pro` | serif |
| `pt-serif-narrow` | off | `saz2iej` | `pt-serif-pro-narrow` | serif |
| `pt-sans-narrow` | off | `pop0eke` | `pt-sans-pro-narrow` | sans |
| `pt-sans` | off | `qho0ddd` | `pt-sans-pro` | sans |
| `pt-serif-caption` | off | `bsl3xtx` | `pt-serif-pro-caption` | serif |
| `pt-sans-caption` | off | `mth5zxx` | `pt-sans-pro-caption` | sans |
