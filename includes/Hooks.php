<?php
namespace MediaWiki\Extension\Typekits;
use InvalidArgumentException;
use MediaWiki\Config\Config;
use MediaWiki\Html\Html;
use MediaWiki\Output\Hook\BeforePageDisplayHook; /** Server-side font switches, independent of skin and user preferences. */
class Hooks implements BeforePageDisplayHook
{
  private Config $config;
  private const FONTS = [
    "darkmode-mono-off" => ["tpt1ubs", "darkmode-mono-off", "monospace"],
    "darkmode-off-cc" => ["inn6pos", "darkmode-off-cc", "sans"],
    "darkmode-mono-on" => ["kls6vob", "darkmode-mono-on", "monospace"],
    "darkmode-on-cc" => ["enq4uot", "darkmode-on-cc", "sans"],
    "early-sans" => ["lve1qcg", "early-sans-variable", "sans"],
    "gotham-narrow" => ["oco8nnt", "gotham-narrow", "sans"],
    "hardcover" => ["gcb6fka", "hardcover-vf", "serif"],
    "late-serif" => ["odv1vbp", "late-serif-variable", "serif"],
    "neue-frutiger-world" => ["kpd4hmf", "neue-frutiger-world", "sans"],
    "optima-nova-lt" => ["kgl8dan", "optima-nova-lt-pro", "sans"],
    "optima-nova-lt-titling" => [
      "bna8epi",
      "optima-nova-lt-pro-titling",
      "sans",
    ],
    "proxima-nova" => ["xej8fvq", "proxima-nova", "sans"],
    "proxima-sera" => ["wqb2luw", "proxima-sera", "serif"],
    "the-henston" => ["jjv4ikq", "the-henston", "serif"],
    "the-seasons" => ["yjl5byn", "the-seasons", "serif"],
    "trust-1a" => ["zpp0qgm", "trust-1a", "sans"],
    "trust-3a" => ["kid0cxf", "trust-3a", "serif"],
    "jovie-glow" => ["ojs6fgb", "jovie-glow", "serif"],
    "jovie" => ["nau2avx", "jovie", "serif"],
    "calvino" => ["fqk0vtp", "calvino", "serif"],
    "la-mericana" => ["yer0gfn", "la-mericana", "serif"],
    "nimbus-roman" => ["pmz2qpy", "nimbus-roman", "serif"],
    "estratto" => ["tkg2lry", "estratto", "serif"],
    "monarcha" => ["odp0wju", "monarcha", "serif"],
    "merriweather" => ["gac1axk", "merriweather", "serif"],
    "differently" => ["wze7sch", "differently", "serif"],
    "ivymazarin" => ["hlt4wpq", "ivymazarin-vf", "serif"],
    "ivyora-text" => ["hdr8gsm", "ivyora-text", "serif"],
    "ivyora-display" => ["hdr8gsm", "ivyora-display", "serif"],
    "ivyjournal" => ["dud8mzh", "ivyjournal", "serif"],
    "ivypresto-display" => ["ouh3xfe", "ivypresto-display", "serif"],
    "ivypresto-text" => ["ouh3xfe", "ivypresto-text", "serif"],
    "ivypresto-headline" => ["ouh3xfe", "ivypresto-headline", "serif"],
    "gotham" => ["bdg7ton", "gotham", "sans" ],
    "myriad-pro" => [ "cpa3wtf", "myriad-pro", "sans" ],
    "comma-sans" => [ "zzf5fqc", "comma-sans", "sans" ],
    "comma-serif" => [ "edc7dml", "comma-serif", "serif" ],
    "comma-base" => [ "ecn3pap", "comma-base", "sans" ],
    "katha-latin" => [ "lum0hmc", "katha-latin", "serif" ],
    "iowan-old-style-titling" => [ "htx4wzs", "iowan-old-style-bt-pro", "serif" ],
    "iowan-old-style" => [ "uqy8tea", "iowan-old-style-bt", "serif" ],
    "pt-serif" => [ "qab3uxs", "pt-serif-pro", "serif" ],
    "pt-serif-narrow" => [ "saz2iej", "pt-serif-pro-narrow", "serif" ],
    "pt-sans-narrow" => [ "pop0eke", "pt-sans-pro-narrow", "sans" ],
    "pt-sans" => [ "qho0ddd", "pt-sans-pro", "sans" ],
    "pt-serif-caption" => [ "bsl3xtx", "pt-serif-pro-caption", "serif" ],
    "pt-sans-caption" => [ "mth5zxx", "pt-sans-pro-caption", "sans" ],
  ];
  private const NOTO_URL = "https://fonts.bunny.net/css?family=noto-color-emoji:400|noto-emoji:300,400,500,600,700|noto-music:400|noto-sans:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i|noto-sans-display:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i|noto-sans-gothic:400|noto-sans-math:400|noto-sans-mono:100,200,300,400,500,600,700,800,900|noto-sans-old-italic:400|noto-sans-symbols:100,200,300,400,500,600,700,800,900|noto-sans-symbols-2:400|noto-serif:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i|noto-serif-display:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i";
  public function __construct(Config $config)
  {
    $this->config = $config;
  }
  public function onBeforePageDisplay($out, $skin): void
  {
    $enabled = $this->config->get("TypekitsEnabledFonts");
    $families = $this->config->get("TypekitsFontFamilies");
    if (!is_array($enabled) || !is_array($families)) {
      throw new InvalidArgumentException(
        "Typekits configuration must use arrays."
      );
    }
    $out->addHeadItem(
      "typekits-resource-hints",
      implode("\n", [
        Html::element("link", [
          "rel" => "preconnect",
          "href" => "https://fonts.bunny.net",
        ]),
        Html::element("link", [
          "rel" => "dns-prefetch",
          "href" => "//use.typekit.net",
        ]),
        Html::element("link", [
          "rel" => "dns-prefetch",
          "href" => "//p.typekit.net",
        ]),
      ])
    );
    $out->addHeadItem(
      "typekits-noto",
      Html::element("link", [
        "rel" => "stylesheet",
        "href" => self::NOTO_URL,
      ])
    );
    $out->addModuleStyles("ext.typekits.fallbacks");
    $variables = [];
    foreach (self::FONTS as $key => [$kit, $defaultFamily, $fallback]) {
      $active = $enabled[$key] ?? true;
      if (!is_bool($active)) {
        throw new InvalidArgumentException(
          "TypekitsEnabledFonts[$key] must be true or false."
        );
      }
      if (!$active) {
        continue;
      }
      $family = $families[$key] ?? $defaultFamily;
      // Only plain family names are accepted: no CSS syntax or HTML.
      if (
        !is_string($family) ||
        !preg_match("/\A[a-zA-Z0-9][a-zA-Z0-9 _-]*\z/", $family)
      ) {
        throw new InvalidArgumentException(
          "Invalid Typekits CSS family name for $key."
        );
      }
      $out->addHeadItem(
        "typekits-" . $key,
        Html::element("link", [
          "rel" => "stylesheet",
          "href" => "https://use.typekit.net/$kit.css",
        ])
      );
      $variables[] = "--font-family-$key: \"$family\", var(--font-fallback-$fallback);";
    }
    if ($variables) {
      $out->addInlineStyle(":root { " . implode(" ", $variables) . " }");
    }
  }
}
