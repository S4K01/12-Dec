<?php
/** @var string $pageTitle @var array $siteSettings @var array $kpis @var array $themePalettes @var array $departments @var array $graduates @var array $section2Blocks @var array $section2Fields @var array $section2Style @var array $layoutPresets @var array $blockTypes @var array $stageModes @var array $faculty @var array $horizons @var array $timeline @var array $memories @var array $scenes @var array $animConfigs @var array $animPresets @var array $mediaLibrary @var array $branding @var string $lang @var string $dir @var callable $e @var callable $t @var callable $url @var callable $asset @var callable $icon @var App\Core\View $view */
$otherLang = $lang === 'ar' ? 'en' : 'ar';
$activePalette = (string) ($branding['active_palette'] ?? 'monolith_gold');

$navGroups = [
    $t('admin.groups.command') => [
        'overview'      => ['label' => $t('admin.tabs.overview'),      'ico' => 'ico-grid'],
        'site_identity' => ['label' => $t('admin.tabs.site_identity'), 'ico' => 'ico-sliders'],
    ],
    $t('admin.groups.content') => [
        'graduates'        => ['label' => $t('admin.tabs.graduates'),        'ico' => 'ico-users',   'badge' => (string) ($kpis['graduates']['total'] ?? 0), 'kpi' => 'graduates_total'],
        'section2_builder' => ['label' => $t('admin.tabs.section2_builder'), 'ico' => 'ico-layers',  'badge' => (string) ($kpis['blocks_visible'] ?? 0),     'kpi' => 'blocks_visible'],
        'departments'      => ['label' => $t('admin.tabs.departments'),      'ico' => 'ico-book',    'badge' => (string) ($kpis['departments_count'] ?? 0),  'kpi' => 'departments_count'],
        'faculty'          => ['label' => $t('admin.tabs.faculty'),          'ico' => 'ico-award',   'badge' => (string) ($kpis['faculty_count'] ?? 0),      'kpi' => 'faculty_count'],
        'horizons'         => ['label' => $t('admin.tabs.horizons'),         'ico' => 'ico-compass', 'badge' => (string) ($kpis['horizons_count'] ?? 0),     'kpi' => 'horizons_count'],
        'program_scenes'   => ['label' => $t('admin.tabs.program_scenes'),   'ico' => 'ico-monitor', 'badge' => (string) ($kpis['scenes_count'] ?? 0),       'kpi' => 'scenes_count'],
    ],
    $t('admin.groups.motion_media') => [
        'animations'      => ['label' => $t('admin.tabs.animations'),      'ico' => 'ico-sparkle'],
        'media_snapshots' => ['label' => $t('admin.tabs.media_snapshots'), 'ico' => 'ico-image', 'badge' => (string) ($kpis['media_count'] ?? 0), 'kpi' => 'media_count'],
    ],
];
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
<link rel="stylesheet" href="<?= $e($asset('css/admin.css')) ?>">
</head>
<body class="admin-body" data-lang="<?= $e($lang) ?>" data-dir="<?= $e($dir) ?>">
<script id="adminCmsBootstrap" type="application/json"><?= json_encode([
    'lang'           => $lang,
    'siteSettings'   => $siteSettings,
    'themePalettes'  => $themePalettes,
    'departments'    => $departments,
    'graduates'      => $graduates,
    'section2Blocks' => $section2Blocks,
    'section2Fields' => $section2Fields,
    'section2Style'  => $section2Style,
    'layoutPresets'  => $layoutPresets,
    'blockTypes'     => $blockTypes,
    'stageModes'     => $stageModes,
    'faculty'        => $faculty,
    'horizons'       => $horizons,
    'timeline'       => $timeline,
    'memories'       => $memories,
    'scenes'         => $scenes,
    'animPresets'    => $animPresets,
    'mediaLibrary'   => $mediaLibrary,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>

<div class="admin-shell" id="adminShell">
  <div id="sidebarBackdrop" class="sidebar-backdrop" hidden></div>

  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <div>
        <div class="sidebar-monogram"><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?></bdi></div>
        <span class="sidebar-sub"><?= $e($t('admin.cms_label')) ?></span>
      </div>
      <button type="button" class="sidebar-collapse-btn" id="sidebarCollapseBtn" aria-label="Toggle Sidebar">
        <?= $icon('ico-prev', 15) ?>
      </button>
    </div>

    <nav class="sidebar-nav" id="adminTabNav">
      <?php foreach ($navGroups as $gLabel => $tabs): ?>
      <div class="nav-group">
        <div class="nav-group-label"><?= $e($gLabel) ?></div>
        <?php foreach ($tabs as $tabKey => $info): ?>
        <button type="button"
                class="nav-tab-btn <?= $tabKey === 'overview' ? 'is-active' : '' ?>"
                data-tab="<?= $e($tabKey) ?>"
                data-label="<?= $e($info['label']) ?>"
                data-group="<?= $e($gLabel) ?>">
          <span class="nav-ico"><?= $icon($info['ico'], 15) ?></span>
          <span class="nav-label"><?= $e($info['label']) ?></span>
          <?php if (isset($info['badge'])): ?>
          <span class="nav-badge tabular-nums"<?= isset($info['kpi']) ? ' data-kpi="' . $e($info['kpi']) . '"' : '' ?>><?= $e($info['badge']) ?></span>
          <?php endif; ?>
        </button>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
      <a href="<?= $e($url('/stage-controller')) ?>" class="btn-gold-sm full-w">
        <?= $icon('ico-monitor', 15) ?>
        <span class="nav-label"><?= $e($t('admin.launch_controller')) ?></span>
      </a>
      <a href="<?= $e($url('/stage')) ?>" target="_blank" rel="noopener" class="btn-outline-sm full-w">
        <?= $icon('ico-fullscreen', 15) ?>
        <span class="nav-label"><?= $e($t('admin.launch_projector')) ?></span>
      </a>
      <div class="localhost-mode-pill">
        <span class="dot-green"></span>
        <span class="nav-label">Localhost Direct (Zero Auth)</span>
      </div>
    </div>
  </aside>

  <main class="admin-main">
    <header class="admin-topbar">
      <div class="topbar-start">
        <button type="button" class="btn-ghost-sm mobile-menu-btn" id="mobileSidebarBtn" aria-label="Menu">&#9776;</button>
        <div>
          <div class="topbar-breadcrumb">
            <span class="muted" id="topbarGroupLabel"><?= $e($t('admin.groups.command')) ?></span>
            <span class="muted">/</span>
            <span class="active-tab-pill" id="activeTabTitle"><?= $e($t('admin.tabs.overview')) ?></span>
          </div>
          <h1><?= $e($t('admin.title')) ?></h1>
        </div>
      </div>

      <div class="topbar-controls">
        <a href="<?= $e($url('/')) ?>" target="_blank" rel="noopener" class="btn-outline-sm"><?= $icon('ico-eye', 14) ?> <span><?= $e($t('admin.back_public')) ?></span></a>
        <a href="<?= $e($url('/admin?lang=' . $otherLang)) ?>" class="btn-outline-sm"><?= $e($t('brand.switch_lang')) ?></a>
        <button type="button" class="btn-ghost-sm" id="adminThemeToggle" title="Dark / Light"><?= $icon('ico-sun', 15) ?></button>
        <button type="button" class="btn-gold-sm" id="refreshOverviewBtn">&#8635; <?= $e($t('admin.refresh')) ?></button>
      </div>
    </header>

    <div id="adminToast" class="toast-banner" hidden></div>

    <section class="tab-panel is-active" data-panel="overview">
      <?= $view->partial('admin/partials/overview', ['kpis' => $kpis, 'siteSettings' => $siteSettings, 'url' => $url, 'e' => $e, 't' => $t, 'icon' => $icon]) ?>
    </section>
    <section class="tab-panel" data-panel="site_identity" hidden>
      <?= $view->partial('admin/partials/site_identity', ['siteSettings' => $siteSettings, 'themePalettes' => $themePalettes, 'kpis' => $kpis, 'lang' => $lang, 'e' => $e, 't' => $t]) ?>
    </section>
    <section class="tab-panel" data-panel="graduates" hidden>
      <?= $view->partial('admin/partials/graduates', ['graduates' => $graduates, 'departments' => $departments, 'lang' => $lang, 'e' => $e, 't' => $t, 'url' => $url, 'icon' => $icon]) ?>
    </section>
    <section class="tab-panel" data-panel="section2_builder" hidden>
      <?= $view->partial('admin/partials/section2_builder', ['section2Blocks' => $section2Blocks, 'section2Fields' => $section2Fields, 'section2Style' => $section2Style, 'layoutPresets' => $layoutPresets, 'blockTypes' => $blockTypes, 'animPresets' => $animPresets, 'lang' => $lang, 'e' => $e, 't' => $t, 'icon' => $icon]) ?>
    </section>
    <section class="tab-panel" data-panel="departments" hidden>
      <?= $view->partial('admin/partials/departments', ['departments' => $departments, 'lang' => $lang, 'e' => $e, 't' => $t, 'icon' => $icon]) ?>
    </section>
    <section class="tab-panel" data-panel="faculty" hidden>
      <?= $view->partial('admin/partials/faculty', ['faculty' => $faculty, 'lang' => $lang, 'e' => $e, 't' => $t, 'url' => $url, 'icon' => $icon]) ?>
    </section>
    <section class="tab-panel" data-panel="horizons" hidden>
      <?= $view->partial('admin/partials/horizons', ['horizons' => $horizons, 'lang' => $lang, 'e' => $e, 't' => $t, 'icon' => $icon]) ?>
    </section>
    <section class="tab-panel" data-panel="program_scenes" hidden>
      <?= $view->partial('admin/partials/program_scenes', ['timeline' => $timeline, 'memories' => $memories, 'scenes' => $scenes, 'stageModes' => $stageModes, 'animPresets' => $animPresets, 'lang' => $lang, 'e' => $e, 't' => $t, 'icon' => $icon]) ?>
    </section>
    <section class="tab-panel" data-panel="animations" hidden>
      <?= $view->partial('admin/partials/animations', ['animConfigs' => $animConfigs, 'animPresets' => $animPresets, 'lang' => $lang, 'e' => $e, 't' => $t]) ?>
    </section>
    <section class="tab-panel" data-panel="media_snapshots" hidden>
      <?= $view->partial('admin/partials/media_snapshots', ['mediaLibrary' => $mediaLibrary, 'url' => $url, 'e' => $e, 't' => $t, 'icon' => $icon]) ?>
    </section>
  </main>
</div>

<!-- Shared Photo Upload, Client-Side Crop & Focal-Point Studio Modal -->
<div id="photoCropModal" class="stage-modal" hidden role="dialog" aria-modal="true">
  <div class="stage-modal-backdrop" id="cropModalBackdrop"></div>
  <div class="stage-modal-dialog crop-dialog">
    <div class="drawer-head">
      <h3><?= $e($t('admin.crop_title')) ?></h3>
      <button type="button" class="btn-ghost-sm" id="cropModalClose">&times;</button>
    </div>
    <div class="crop-grid">
      <div class="crop-stage-wrap">
        <canvas id="cropCanvas" width="480" height="580"></canvas>
        <div id="focalMarker" class="focal-marker" title="Click image to set focal point"></div>
      </div>
      <div class="crop-controls">
        <div class="field-group">
          <label><?= $e($t('admin.crop_upload_lbl')) ?></label>
          <input type="file" id="cropFileInput" accept="image/png,image/jpeg,image/webp">
        </div>
        <div class="field-group">
          <label><?= $e($t('admin.crop_zoom')) ?>: <span id="cropZoomVal">1.0x</span></label>
          <input type="range" id="cropZoomRange" min="1" max="2.6" step="0.05" value="1">
        </div>
        <div class="field-group">
          <label>Focal X / Y (%)</label>
          <div class="inline-row">
            <input type="number" id="cropFocalX" min="0" max="100" value="50">
            <input type="number" id="cropFocalY" min="0" max="100" value="30">
          </div>
          <small class="muted"><?= $e($t('admin.crop_focal_hint')) ?></small>
        </div>
        <div class="field-group">
          <label><?= $e($t('admin.crop_or_url')) ?></label>
          <input type="text" id="cropDirectUrl" placeholder="/assets/demo/grad_01.svg">
        </div>
        <div class="btn-group">
          <button type="button" class="btn-gold" id="cropApplyUploadBtn"><?= $e($t('admin.crop_save_btn')) ?></button>
          <button type="button" class="btn-outline" id="cropApplyUrlOnlyBtn"><?= $e($t('admin.crop_url_btn')) ?></button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 100% Local Offline Scripts -->
<script src="<?= $e($asset('vendor/gsap/gsap.min.js')) ?>" defer></script>
<script src="<?= $e($asset('js/core-utils.js')) ?>" defer></script>
<script src="<?= $e($asset('js/admin-core.js')) ?>" defer></script>
<script src="<?= $e($asset('js/admin-site-themes.js')) ?>" defer></script>
<script src="<?= $e($asset('js/admin-graduates.js')) ?>" defer></script>
<script src="<?= $e($asset('js/admin-section2-builder.js')) ?>" defer></script>
<script src="<?= $e($asset('js/admin-faculty-departments.js')) ?>" defer></script>
<script src="<?= $e($asset('js/admin-program-media-motion.js')) ?>" defer></script>
</body>
</html>
