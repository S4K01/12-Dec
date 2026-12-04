<?php
/** @var string $pageTitle @var array $graduates @var array $departments @var array $scenes @var array $timeline @var array $stagePayload @var array $animPresets @var array $branding @var array $themes @var string $lang @var string $dir @var callable $e @var callable $t @var callable $url @var callable $asset @var callable $icon */
$otherLang = $lang === 'ar' ? 'en' : 'ar';
$activePalette = (string) ($branding['active_palette'] ?? 'monolith_gold');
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
<link rel="stylesheet" href="<?= $e($asset('css/stage-live.css')) ?>">
</head>
<body class="operator-deck-body" data-lang="<?= $e($lang) ?>" data-dir="<?= $e($dir) ?>">
<script id="stageControllerBootstrap" type="application/json"><?= json_encode([
    'lang'      => $lang,
    'graduates' => $graduates,
    'scenes'    => $scenes,
    'initial'   => $stagePayload,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>

<header class="op-topbar">
  <div class="op-brand">
    <span class="brand-monogram" style="padding:0.35rem 0.8rem;border:1px solid var(--border-strong);border-radius:8px;color:var(--gold-300);font-family:var(--font-display);font-weight:800;"><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?></bdi></span>
    <div>
      <strong><?= $e($t('stage_ctrl.title')) ?></strong>
      <small><?= $e($t('stage_ctrl.subtitle')) ?></small>
    </div>
  </div>
  <div class="op-top-actions">
    <span class="sync-pill"><i class="dot-live"></i> Localhost Zero-Lag Sync</span>
    <label class="check-row" style="font-size:0.8rem;">
      <input type="checkbox" id="opChimeToggle" checked>
      <span><?= $e($t('stage_ctrl.chime_lbl')) ?></span>
    </label>
    <a href="<?= $e($url('/stage')) ?>" target="_blank" rel="noopener" class="btn-gold-sm">
      <?= $icon('ico-fullscreen', 15) ?>
      <span><?= $e($t('stage_ctrl.open_projector')) ?></span>
    </a>
    <a href="<?= $e($url('/stage-controller?lang=' . $otherLang)) ?>" class="btn-outline-sm"><?= $e($t('brand.switch_lang')) ?></a>
    <a href="<?= $e($url('/admin')) ?>" class="btn-outline-sm"><?= $e($t('stage_ctrl.back_admin')) ?></a>
    <a href="<?= $e($url('/')) ?>" class="btn-ghost-sm"><?= $e($t('admin.back_public')) ?></a>
  </div>
</header>

<main class="op-deck-grid">
  <!-- Column 1: Ordered Graduate Queue & Instant Dept/Text Filter -->
  <section class="op-panel">
    <div class="op-panel-head">
      <h2><?= $e($t('stage_ctrl.queue_title')) ?> (<span class="tabular-nums"><?= count($graduates) ?></span>)</h2>
    </div>
    <div class="op-queue-filters">
      <input type="search" id="opQueueSearch" placeholder="<?= $e($t('stage_ctrl.search_placeholder')) ?>">
      <select id="opDeptSelect" style="width:auto;min-width:92px;">
        <option value="ALL">ALL</option>
        <?php foreach ($departments as $d): ?>
        <option value="<?= $e($d['code']) ?>"><?= $e($d['code']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="op-queue-list" id="opQueueList">
      <?php foreach ($graduates as $idx => $g):
        $gName = $lang === 'ar' ? ($g['full_name_ar'] ?: $g['full_name_en']) : ($g['full_name_en'] ?: $g['full_name_ar']);
        $isAct = ($stagePayload['active_graduate']['id'] ?? 0) === $g['id'];
      ?>
      <button type="button"
              class="op-queue-item <?= $isAct ? 'is-active' : '' ?>"
              data-id="<?= (int) $g['id'] ?>"
              data-dept="<?= $e($g['department_code']) ?>"
              data-search="<?= $e(mb_strtolower($g['stage_number'] . ' ' . $g['full_name_ar'] . ' ' . $g['full_name_en'] . ' ' . $g['department_code'])) ?>">
        <span class="op-q-num tabular-nums">#<?= $e($g['stage_number'] ?: str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)) ?></span>
        <img src="<?= $e($url($g['photo_url'])) ?>" alt="" width="38" height="44" class="op-q-thumb">
        <span class="op-q-meta">
          <strong><?= $e($gName) ?></strong>
          <small><?= $e($g['department_code']) ?> &bull; <?= $e($lang === 'ar' ? $g['specialization_ar'] : $g['specialization_en']) ?></small>
        </span>
      </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Column 2: Live Stage Monitor + Transport + Banner & Ticker Controls -->
  <section>
    <div class="op-panel">
      <div class="op-panel-head">
        <h2><?= $e($t('stage_ctrl.live_monitor')) ?></h2>
        <div class="btn-group">
          <span class="badge-pill is-gold" id="opModeBadge"><?= $e(strtoupper((string) ($stagePayload['state']['mode'] ?? 'standby'))) ?></span>
          <button type="button" class="btn-outline-sm" id="opAutoPlayBtn"><?= $icon('ico-play', 14) ?> <span>Rehearsal Auto (5s)</span></button>
        </div>
      </div>
      <div id="opLiveMonitor" class="op-monitor-box"></div>
      <div class="op-up-next">
        <span class="muted"><?= $e($t('stage_ctrl.up_next')) ?></span>
        <strong id="opUpNextLabel">—</strong>
      </div>
    </div>

    <div class="op-panel">
      <div class="op-panel-head">
        <h2><?= $e($t('stage_ctrl.controls_title')) ?></h2>
        <select id="opEntranceSelect" style="width:auto;min-width:210px;" aria-label="Entrance Effect">
          <?php foreach ($animPresets as $pr): ?>
          <option value="<?= $e($pr['key']) ?>" <?= ($pr['key'] === ($stagePayload['state']['entrance_effect'] ?? 'spotlight_zoom')) ? 'selected' : '' ?>>
            <?= $e($lang === 'ar' ? $pr['name_ar'] : $pr['name_en']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="op-transport-grid">
        <button type="button" class="btn-outline op-big-btn" id="opPrevBtn"><?= $icon('ico-prev', 17) ?> <span><?= $e($t('stage_ctrl.btn_prev')) ?> (←)</span></button>
        <button type="button" class="btn-gold op-big-btn" id="opNextBtn"><span><?= $e($t('stage_ctrl.btn_next')) ?> (→)</span> <?= $icon('ico-next', 17) ?></button>
        <button type="button" class="btn-emerald op-big-btn" id="opRevealBtn"><?= $icon('ico-sparkle', 17) ?> <span><?= $e($t('stage_ctrl.btn_reveal')) ?> (Space)</span></button>
        <button type="button" class="btn-gold-sm op-big-btn" id="opCelebrateBtn"><?= $icon('ico-award', 17) ?> <span><?= $e($t('stage_ctrl.btn_celebrate')) ?> (C)</span></button>
        <button type="button" class="btn-outline op-big-btn" id="opStandbyBtn"><?= $icon('ico-monitor', 17) ?> <span><?= $e($t('stage_ctrl.btn_standby')) ?> (S)</span></button>
        <button type="button" class="btn-outline op-big-btn" id="opHonorsBtn"><?= $icon('ico-award', 17) ?> <span><?= $e($t('stage_ctrl.btn_honors')) ?> (H)</span></button>
        <button type="button" class="btn-outline op-big-btn" id="opMosaicBtn"><?= $icon('ico-grid', 17) ?> <span><?= $e($t('stage_ctrl.btn_mosaic')) ?> (M)</span></button>
        <button type="button" class="btn-outline op-big-btn" id="opFacultyBtn"><?= $icon('ico-users', 17) ?> <span><?= $e($t('stage_ctrl.btn_faculty')) ?> (F)</span></button>
        <button type="button" class="btn-outline op-big-btn" id="opMemoriesBtn"><?= $icon('ico-image', 17) ?> <span><?= $e($t('stage_ctrl.btn_memories')) ?></span></button>
        <button type="button" class="btn-danger-sm op-big-btn" id="opPauseBtn"><?= $icon('ico-pause', 17) ?> <span><?= $e($t('stage_ctrl.btn_pause')) ?> (P)</span></button>
      </div>

      <form id="opBannerForm" class="form-grid-2" style="padding-top:0.9rem;border-top:1px solid var(--border-hairline);">
        <div class="field-group">
          <label><?= $e($t('stage_ctrl.banner_ar')) ?></label>
          <input type="text" id="opBannerAr" value="<?= $e($stagePayload['state']['banner_text_ar'] ?? '') ?>">
        </div>
        <div class="field-group">
          <label><?= $e($t('stage_ctrl.banner_en')) ?></label>
          <input type="text" id="opBannerEn" value="<?= $e($stagePayload['state']['banner_text_en'] ?? '') ?>">
        </div>
        <div class="field-group">
          <label><?= $e($t('stage_ctrl.ticker_ar')) ?></label>
          <input type="text" id="opTickerAr" value="<?= $e($stagePayload['state']['ticker_text_ar'] ?? '') ?>">
        </div>
        <div class="field-group">
          <label><?= $e($t('stage_ctrl.ticker_en')) ?></label>
          <input type="text" id="opTickerEn" value="<?= $e($stagePayload['state']['ticker_text_en'] ?? '') ?>">
        </div>
        <div class="field-group">
          <label>Projector Palette Override</label>
          <select id="opPaletteSelect">
            <option value="">Default Site Palette</option>
            <?php foreach ($themes as $pKey => $pInfo): ?>
            <option value="<?= $e($pKey) ?>" <?= ($stagePayload['state']['palette_override'] ?? '') === $pKey ? 'selected' : '' ?>>
              <?= $e($lang === 'ar' ? $pInfo['name_ar'] : $pInfo['name_en']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field-group" style="justify-content:flex-end;">
          <div class="btn-group">
            <label class="check-row"><input type="checkbox" id="opShowTicker" <?= !empty($stagePayload['state']['show_ticker']) ? 'checked' : '' ?>> <span>Ticker</span></label>
            <label class="check-row"><input type="checkbox" id="opShowParticles" <?= !empty($stagePayload['state']['particles_enabled']) ? 'checked' : '' ?>> <span>Gold Dust</span></label>
            <button type="submit" class="btn-gold-sm"><?= $e($t('stage_ctrl.update_banner')) ?></button>
          </div>
        </div>
      </form>
    </div>
  </section>

  <!-- Column 3: One-Click Saved Stage Scenes & Keyboard Shortcuts -->
  <aside>
    <div class="op-panel">
      <div class="op-panel-head">
        <h2><?= $e($t('stage_ctrl.scenes_title')) ?></h2>
      </div>
      <div class="op-scenes-list" id="opScenesList">
        <?php foreach ($scenes as $sc): ?>
        <button type="button" class="op-scene-btn" data-scene-key="<?= $e($sc['scene_key']) ?>">
          <span><strong><?= $e($lang === 'ar' ? $sc['name_ar'] : $sc['name_en']) ?></strong></span>
          <span class="badge-pill is-gold"><?= $e($sc['target_mode']) ?></span>
        </button>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="op-panel">
      <div class="op-panel-head">
        <h2>Keyboard Shortcuts</h2>
      </div>
      <div class="kbd-list">
        <div class="kbd-row"><span>Next Graduate</span><kbd>&rarr;</kbd></div>
        <div class="kbd-row"><span>Previous Graduate</span><kbd>&larr;</kbd></div>
        <div class="kbd-row"><span>Cycle Reveal Step</span><kbd>Space</kbd></div>
        <div class="kbd-row"><span>Gold Confetti Burst</span><kbd>C</kbd></div>
        <div class="kbd-row"><span>Royal Standby</span><kbd>S</kbd></div>
        <div class="kbd-row"><span>Valedictorians Wall</span><kbd>H</kbd></div>
        <div class="kbd-row"><span>Full Class Mosaic</span><kbd>M</kbd></div>
        <div class="kbd-row"><span>Faculty Wall</span><kbd>F</kbd></div>
        <div class="kbd-row"><span>Intermission Pause</span><kbd>P</kbd></div>
      </div>
    </div>
  </aside>
</main>

<script src="<?= $e($asset('js/core-utils.js')) ?>" defer></script>
<script src="<?= $e($asset('js/audio-chime-synth.js')) ?>" defer></script>
<script src="<?= $e($asset('js/stage-controller.js')) ?>" defer></script>
</body>
</html>
