<?php
/** @var string $pageTitle @var string $content @var string $lang @var string $dir @var callable $e @var callable $t @var callable $url @var callable $asset @var callable $icon @var callable $crest @var array $branding @var array $themes @var bool $mobileBlockerEnabled */
$otherLang = $lang === 'ar' ? 'en' : 'ar';
$activePalette = (string) ($branding['active_palette'] ?? 'monolith_gold');
$colorMode = ($activePalette === 'pearl_ivory' || ($branding['color_mode'] ?? 'dark') === 'light') ? 'light' : 'dark';
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>" dir="<?= $e($dir) ?>" data-palette="<?= $e($activePalette) ?>" data-theme="<?= $e($colorMode) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="app-base" content="<?= $e($app['base_path'] ?? '') ?>">
<meta name="mobile-blocker" content="<?= !empty($mobileBlockerEnabled) ? '1' : '0' ?>">
<title><?= $e($pageTitle) ?></title>
<link rel="stylesheet" href="<?= $e($asset('css/fonts.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/loader.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/showcase-header-hero.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/showcase-mosaic.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/showcase-section2.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/showcase-faculty-horizons.css')) ?>">
<script>
(function(){
  var on = document.querySelector('meta[name="mobile-blocker"]')?.content === '1';
  var qs = new URLSearchParams(window.location.search);
  if (on && window.innerWidth < 1024 && qs.get('force_desktop') !== '1') {
    var base = document.querySelector('meta[name="app-base"]')?.content || '';
    window.location.replace(base + '/mobile-blocked?lang=<?= $e($lang) ?>');
  }
})();
</script>
</head>
<body class="monolith-body" data-lang="<?= $e($lang) ?>" data-dir="<?= $e($dir) ?>">

<!-- 0% -> 100% GSAP Kinetic Preloader & Split Curtain -->
<div id="stageLoader" class="stage-loader" aria-live="polite">
  <div class="loader-curtain-panel panel-top"></div>
  <div class="loader-curtain-panel panel-bottom"></div>
  <div class="loader-core">
    <div class="loader-emblem-ring">
      <?= $crest($branding['brand_mark'] ?? '12/DEC', $branding['class_year'] ?? '2026', 112) ?>
    </div>
    <div class="loader-counter-wrap">
      <span id="loaderCounter" class="loader-counter tabular-nums">00</span>
      <span class="loader-pct">%</span>
    </div>
    <p class="loader-headline"><?= $e($branding['loader_headline_' . $lang] ?? '') ?></p>
    <div class="loader-progress-rail">
      <div id="loaderProgressFill" class="loader-progress-fill"></div>
    </div>
    <div class="loader-meta">
      <span><?= $e($branding['university_' . $lang] ?? '') ?></span>
      <span>&bull;</span>
      <span><?= $e($branding['ceremony_date_' . $lang] ?? '') ?></span>
    </div>
  </div>
</div>

<!-- Non-Sticky Monolith Architectural Header -->
<header class="monolith-header">
  <div class="stage-container header-row">
    <a href="<?= $e($url('/')) ?>" class="brand-lockup">
      <span class="brand-monogram"><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?></bdi></span>
      <span class="brand-copy">
        <strong><?= $e($branding['college_' . $lang] ?? '') ?></strong>
        <small><?= $e($branding['university_' . $lang] ?? '') ?></small>
      </span>
    </a>

    <nav class="primary-nav" aria-label="Showcase Sections">
      <a href="#section-mosaic"><span class="nav-num">01</span> <?= $e($t('nav.sec1')) ?></a>
      <a href="#section-stage"><span class="nav-num">02</span> <?= $e($t('nav.sec2')) ?></a>
      <?php if (($branding['show_program_strip'] ?? '1') === '1'): ?>
      <a href="#section-program"><span class="nav-num">02B</span> <?= $e($t('nav.program')) ?></a>
      <?php endif; ?>
      <a href="#section-faculty"><span class="nav-num">03</span> <?= $e($t('nav.sec3')) ?></a>
      <a href="#section-horizons"><span class="nav-num">04</span> <?= $e($t('nav.sec4')) ?></a>
    </nav>

    <div class="header-actions">
      <select id="publicPaletteSelect" class="palette-quick-select" aria-label="Stage Palette">
        <?php foreach ($themes as $pKey => $pInfo): ?>
        <option value="<?= $e($pKey) ?>" <?= $pKey === $activePalette ? 'selected' : '' ?>>
          <?= $e($lang === 'ar' ? $pInfo['name_ar'] : $pInfo['name_en']) ?>
        </option>
        <?php endforeach; ?>
      </select>
      <a href="<?= $e($url('/stage')) ?>" target="_blank" rel="noopener" class="btn-outline-sm">
        <?= $icon('ico-fullscreen', 15) ?>
        <span><?= $e($t('nav.live_stage')) ?></span>
      </a>
      <a href="<?= $e($url('/stage-controller')) ?>" class="btn-outline-sm">
        <?= $icon('ico-monitor', 15) ?>
        <span><?= $e($t('nav.operator')) ?></span>
      </a>
      <a href="<?= $e($url('/?lang=' . $otherLang)) ?>" class="btn-ghost-sm">
        <?= $icon('ico-globe', 15) ?>
        <span><?= $e($t('brand.switch_lang')) ?></span>
      </a>
      <a href="<?= $e($url('/admin')) ?>" class="btn-gold-sm">
        <?= $icon('ico-sliders', 14) ?>
        <span><?= $e($t('nav.admin')) ?></span>
      </a>
    </div>
  </div>
</header>

<main id="showcaseMain">
<?= $content ?>
</main>

<!-- GSAP Elastic Footer Bounce (Interactive SVG Bézier Curve Morphing) -->
<footer id="elasticFooterSection" class="elastic-footer-wrap">
  <div class="elastic-curve-stage" aria-hidden="true">
    <svg id="elasticFooterSvg" class="elastic-footer-svg" viewBox="0 0 1440 160" preserveAspectRatio="none">
      <path id="elasticFooterPath" d="M 0 120 Q 720 120 1440 120 L 1440 160 L 0 160 Z" fill="var(--bg-footer)"/>
      <path id="elasticFooterStroke" d="M 0 120 Q 720 120 1440 120" fill="none" stroke="var(--gold-400)" stroke-width="1.6" stroke-opacity="0.78"/>
    </svg>
  </div>

  <div class="elastic-footer-body">
    <div class="stage-container footer-grid">
      <div class="footer-hero-col">
        <span class="monolith-eyebrow"><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?></bdi> &bull; <?= $e($branding['class_year'] ?? '2026') ?></span>
        <h2 class="footer-monumental"><?= $e($branding['footer_title_' . $lang] ?? '') ?></h2>
        <p class="footer-sub"><?= $e($branding['university_' . $lang] ?? '') ?> &mdash; <?= $e($branding['venue_' . $lang] ?? '') ?></p>
        <div class="footer-cta-row">
          <a href="<?= $e($branding['project3_url'] ?? '#project-3-archive') ?>" class="btn-gold">
            <span><?= $e($branding['footer_cta_' . $lang] ?? '') ?></span>
            <?= $icon('ico-next', 16) ?>
          </a>
          <a href="<?= $e($url('/stage-controller')) ?>" class="btn-outline">
            <?= $icon('ico-monitor', 16) ?>
            <span><?= $e($t('nav.operator')) ?></span>
          </a>
          <a href="<?= $e($url('/admin')) ?>" class="btn-outline">
            <?= $icon('ico-sliders', 16) ?>
            <span><?= $e($t('nav.admin')) ?></span>
          </a>
        </div>
      </div>

      <div class="footer-meta-col">
        <div class="footer-meta-card">
          <span class="meta-lbl"><?= $e($t('public.offline_badge')) ?></span>
          <strong>60 FPS &bull; 100% Localhost Studio (Zero Auth)</strong>
          <small><?= $e($t('public.offline_note')) ?></small>
        </div>
        <div class="footer-links-row">
          <a href="#section-mosaic">01 <?= $e($t('nav.sec1')) ?></a>
          <a href="#section-stage">02 <?= $e($t('nav.sec2')) ?></a>
          <a href="#section-faculty">03 <?= $e($t('nav.sec3')) ?></a>
          <a href="#section-horizons">04 <?= $e($t('nav.sec4')) ?></a>
          <a href="<?= $e($url('/stage')) ?>"><?= $e($t('nav.live_stage')) ?></a>
          <a href="<?= $e($url('/admin')) ?>"><?= $e($t('nav.admin')) ?></a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- 100% Local Offline Scripts -->
<script src="<?= $e($asset('vendor/gsap/gsap.min.js')) ?>" defer></script>
<script src="<?= $e($asset('vendor/gsap/ScrollTrigger.min.js')) ?>" defer></script>
<script src="<?= $e($asset('js/core-utils.js')) ?>" defer></script>
<script src="<?= $e($asset('js/loader-engine.js')) ?>" defer></script>
<script src="<?= $e($asset('js/mosaic-math-engine.js')) ?>" defer></script>
<script src="<?= $e($asset('js/spiral-3d-engine.js')) ?>" defer></script>
<script src="<?= $e($asset('js/ceremony-program-memories.js')) ?>" defer></script>
<script src="<?= $e($asset('js/elastic-footer-engine.js')) ?>" defer></script>
<script src="<?= $e($asset('js/animation-engine.js')) ?>" defer></script>
<script src="<?= $e($asset('js/showcase-app.js')) ?>" defer></script>
</body>
</html>
