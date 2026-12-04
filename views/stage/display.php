<?php
/** @var string $pageTitle @var array $branding @var array $stagePayload @var array $graduates @var array $valedictorians @var array $departments @var array $faculty @var array $memories @var array $section2Blocks @var array $section2Fields @var array $section2Style @var array $animConfigs @var string $lang @var string $dir @var callable $e @var callable $asset @var callable $url */
$activePalette = (string) ($stagePayload['state']['palette_override'] ?: ($branding['active_palette'] ?? 'monolith_gold'));
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>" dir="<?= $e($dir) ?>" data-palette="<?= $e($activePalette) ?>" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="app-base" content="<?= $e($app['base_path'] ?? '') ?>">
<title><?= $e($pageTitle) ?></title>
<link rel="stylesheet" href="<?= $e($asset('css/fonts.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/showcase-section2.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/stage-live.css')) ?>">
</head>
<body class="live-stage-body" data-lang="<?= $e($lang) ?>" data-dir="<?= $e($dir) ?>">
<script id="stageDisplayBootstrap" type="application/json"><?= json_encode([
    'lang'           => $lang,
    'branding'       => $branding,
    'initial'        => $stagePayload,
    'graduates'      => $graduates,
    'valedictorians' => $valedictorians,
    'departments'    => $departments,
    'faculty'        => $faculty,
    'memories'       => $memories,
    'section2Blocks' => $section2Blocks,
    'section2Fields' => $section2Fields,
    'section2Style'  => $section2Style,
    'animConfigs'    => $animConfigs,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>

<!-- Dedicated 4K Audience Projector Canvas (Zero Menus, Zero Scrollbars) -->
<div id="liveStageRoot" class="live-stage-canvas">
  <div class="stage-ambient-layer" aria-hidden="true"></div>
  <canvas id="stageParticlesCanvas" class="stage-particles-canvas" aria-hidden="true"></canvas>
  <div class="stage-frame-lines" aria-hidden="true"></div>

  <!-- Mode 1: Royal Standby Screen -->
  <section id="stageModeStandby" class="stage-mode-layer is-active">
    <div class="standby-center">
      <div id="standbyEmblemWrap" class="standby-emblem">
        <img src="<?= $e($url($branding['standby_logo_url'] ?? '/assets/demo/emblem-12dec.svg')) ?>" alt="12/DEC" width="210" height="210">
      </div>
      <div class="standby-eyebrow"><?= $e($branding['university_' . $lang] ?? '') ?></div>
      <h1 id="standbyBannerTitle" class="standby-title"><?= $e($stagePayload['state']['banner_text_' . $lang] ?? $branding['ceremony_title_' . $lang] ?? '') ?></h1>
      <p class="standby-sub"><?= $e($branding['college_' . $lang] ?? '') ?> &bull; <?= $e($branding['ceremony_date_' . $lang] ?? '') ?></p>
    </div>
  </section>

  <!-- Mode 2: Live Ceremony Countdown -->
  <section id="stageModeCountdown" class="stage-mode-layer" hidden>
    <div class="standby-center">
      <div class="standby-eyebrow"><?= $e($branding['college_' . $lang] ?? '') ?></div>
      <h1 class="standby-title" style="font-size:clamp(2rem,3.8vw,4.4rem);"><?= $e($branding['ceremony_title_' . $lang] ?? '') ?></h1>
      <div class="countdown-clock-box">
        <span id="stageCountdownDigits" class="countdown-digits tabular-nums">15:00</span>
      </div>
      <p class="standby-sub"><?= $e($branding['venue_' . $lang] ?? '') ?></p>
    </div>
  </section>

  <!-- Mode 3: Graduate Spotlight Reveal -->
  <section id="stageModeSpotlight" class="stage-mode-layer" hidden>
    <div class="spotlight-cinema-grid" id="stageSpotlightMount"></div>
  </section>

  <!-- Mode 4: Valedictorians & First-Class Honors Wall -->
  <section id="stageModeValedictorian" class="stage-mode-layer" hidden>
    <div class="stage-valedictorians-wall" id="stageValedictorianMount"></div>
  </section>

  <!-- Mode 5: Full-Screen Class Mosaic Wall -->
  <section id="stageModeMosaic" class="stage-mode-layer" hidden>
    <div class="stage-mosaic-wall" id="stageMosaicMount"></div>
  </section>

  <!-- Mode 6: Faculty Appreciation Wall -->
  <section id="stageModeFaculty" class="stage-mode-layer" hidden>
    <div class="stage-faculty-wall" id="stageFacultyMount"></div>
  </section>

  <!-- Mode 7: Class Memories Reel -->
  <section id="stageModeMemories" class="stage-mode-layer" hidden>
    <div class="stage-memories-wall" id="stageMemoriesMount"></div>
  </section>

  <!-- Mode 8: Intermission Curtain -->
  <section id="stageModePaused" class="stage-mode-layer" hidden>
    <div class="standby-center">
      <span class="paused-pill">INTERMISSION</span>
      <h1 class="standby-title"><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?></bdi></h1>
      <p class="standby-sub"><?= $e($branding['venue_' . $lang] ?? '') ?></p>
    </div>
  </section>

  <!-- Ceremonial Lower-Third Ticker -->
  <div id="stageLowerTicker" class="stage-lower-ticker">
    <span class="ticker-brand-pill"><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?></bdi></span>
    <span id="stageTickerCopy" class="ticker-copy"><?= $e($stagePayload['state']['ticker_text_' . $lang] ?? '') ?></span>
  </div>
</div>

<script src="<?= $e($asset('vendor/gsap/gsap.min.js')) ?>" defer></script>
<script src="<?= $e($asset('js/core-utils.js')) ?>" defer></script>
<script src="<?= $e($asset('js/gold-particles-engine.js')) ?>" defer></script>
<script src="<?= $e($asset('js/stage-display.js')) ?>" defer></script>
</body>
</html>
