# Typekits 1.0.1

A MediaWiki extension for configurable Adobe Fonts loading and always-on Noto fallbacks. Targets MediaWiki 1.46; requires 1.43 or newer. No npm, Composer, database update, or sudo needed.

## Installation

1. Extract the Typekits folder into your MediaWiki extensions directory.
2. Remove the font links and resource hints from the old BeforePageDisplay hook to prevent duplicate loading. Keep system-preferences.js in its existing hook if you still use it; this extension does not replace that script.
3. Add `wfLoadExtension( 'Typekits' );` to LocalSettings.php.
4. Copy the switches from LocalSettings.example.php and set any unwanted families to false.

All 17 Adobe families are enabled by default. Unspecified switches stay enabled. Settings are site-wide booleans, not per-user preferences. Disabling a family removes its link and its variable. The supplied Bunny stylesheet and three resource hints remain present even if all Adobe families are disabled.

## CSS usage

```css
body {
    font-family: var(--font-family-darkmode-on-cc, var(--font-fallback-sans));
}
pre, code {
    font-family: var(--font-family-darkmode-mono-on, var(--font-fallback-monospace));
}
```

Use the second argument of var() where a family might be disabled. Loading fonts and exposing variables does not assign them to page elements.

## Family registry

| Switch | Variable | Kit | Fallback | Default CSS family name |
| --- | --- | --- | --- | --- |
| `darkmode-mono-on` | `--font-family-darkmode-mono-on` | `kls6vob` | monospace | `darkmode-mono-on` |
| `darkmode-on-cc` | `--font-family-darkmode-on-cc` | `enq4uot` | sans | `darkmode-on-cc` |
| `early-sans` | `--font-family-early-sans` | `lve1qcg` | sans | `early-sans-variable` |
| `gotham-narrow` | `--font-family-gotham-narrow` | `oco8nnt` | sans | `gotham-narrow` |
| `hardcover` | `--font-family-hardcover` | `gcb6fka` | serif | `hardcover-vf` |
| `late-serif` | `--font-family-late-serif` | `odv1vbp` | serif | `late-serif-variable` |
| `neue-frutiger-world` | `--font-family-neue-frutiger-world` | `kpd4hmf` | sans | `neue-frutiger-world` |
| `optima-nova-lt` | `--font-family-optima-nova-lt` | `kgl8dan` | sans | `optima-nova-lt-pro` |
| `optima-nova-lt-titling` | `--font-family-optima-nova-lt-titling` | `bna8epi` | sans | `optima-nova-lt-pro-titling` |
| `proxima-nova` | `--font-family-proxima-nova` | `xej8fvq` | sans | `proxima-nova` |
| `proxima-sera` | `--font-family-proxima-sera` | `wqb2luw` | serif | `proxima-sera` |
| `pt-sans` | `--font-family-pt-sans` | `mzh1xjy` | sans | `pt-sans` |
| `pt-serif` | `--font-family-pt-serif` | `rid2eib` | serif | `pt-serif` |
| `the-henston` | `--font-family-the-henston` | `jjv4ikq` | serif | `the-henston` |
| `the-seasons` | `--font-family-the-seasons` | `yjl5byn` | serif | `the-seasons` |
| `trust-1a` | `--font-family-trust-1a` | `zpp0qgm` | sans | `trust-1a` |
| `trust-3a` | `--font-family-trust-3a` | `kid0cxf` | serif | `trust-3a` |

## Family-name overrides

The kit IDs, CSS family names, and configuration keys match the supplied registry. Both Optima families use sans fallbacks. You can still override a family name without editing the extension:

```php
$wgTypekitsFontFamilies['optima-nova-lt'] = 'optima-nova-lt-pro';
```

Hardcover, The Henston, and The Seasons use serif fallbacks. Change the fallback category in includes/Hooks.php if you prefer another classification. Generic family names are placed after the symbol fonts as requested. Removed the unresolved LESS interpolation @{symbols}; this is plain CSS.

## Validation and limits

Validated manifest JSON, all 17 kit mappings, default switches, variable names, Noto URL families/weights, and zip contents. PHP CLI and a MediaWiki installation were unavailable, so PHP lint and live MediaWiki integration were not run. No font binaries are bundled. Existing CSP restrictions must permit the external providers, as with the original links.


## Changes in 1.0.1

Updated all family names to the supplied Typekit CSS names and added Optima Nova LT Titling. Configuration keys and variable suffixes changed from darkmode-on-mono to darkmode-mono-on, pt-sans-pro to pt-sans, and pt-serif-pro to pt-serif. Update existing LocalSettings and CSS references to these keys.
