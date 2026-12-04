<?php
/** @var array $kpis @var array $siteSettings @var callable $url @var callable $e @var callable $t @var callable $icon */
$g = $kpis['graduates'] ?? [];
$blockerOn = !empty($kpis['mobile_blocker_enabled']);
?>
<div class="kpi-grid-4">
  <article class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label"><?= $e($t('admin.kpi.graduates')) ?></span>
      <span class="kpi-ico"><?= $icon('ico-users', 16) ?></span>
    </div>
    <strong class="kpi-val tabular-nums" data-kpi="graduates_total"><?= (int) ($g['total'] ?? 0) ?></strong>
    <small class="muted"><?= $e($t('admin.kpi.visible')) ?>: <span data-kpi="graduates_visible"><?= (int) ($g['visible_count'] ?? 0) ?></span> &bull; Honors: <span data-kpi="valedictorian_count"><?= (int) ($g['valedictorian_count'] ?? 0) ?></span></small>
  </article>

  <article class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label"><?= $e($t('admin.kpi.faculty')) ?></span>
      <span class="kpi-ico"><?= $icon('ico-award', 16) ?></span>
    </div>
    <strong class="kpi-val tabular-nums" data-kpi="faculty_count"><?= (int) ($kpis['faculty_count'] ?? 0) ?></strong>
    <small class="muted"><?= $e($t('admin.kpi.horizons')) ?>: <span data-kpi="horizons_count"><?= (int) ($kpis['horizons_count'] ?? 0) ?></span> &bull; Depts: <span data-kpi="departments_count"><?= (int) ($kpis['departments_count'] ?? 0) ?></span></small>
  </article>

  <article class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label"><?= $e($t('admin.kpi.sec2_layout')) ?></span>
      <span class="kpi-ico"><?= $icon('ico-layers', 16) ?></span>
    </div>
    <strong class="kpi-val kpi-val-sm" data-kpi="active_sec2_layout"><?= $e((string) ($kpis['active_sec2_layout'] ?? 'spiral_3d')) ?></strong>
    <small class="muted"><?= $e($t('admin.kpi.blocks_active')) ?>: <span data-kpi="blocks_visible"><?= (int) ($kpis['blocks_visible'] ?? 0) ?></span> / <?= (int) ($kpis['blocks_total'] ?? 0) ?></small>
  </article>

  <article class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label"><?= $e($t('admin.kpi.mobile_blocker')) ?></span>
      <span class="kpi-ico"><?= $icon('ico-monitor', 16) ?></span>
    </div>
    <strong class="kpi-val kpi-val-sm" data-kpi="mobile_blocker_state"><?= $blockerOn ? 'ON (Big Screen)' : 'OFF (All Devices)' ?></strong>
    <small class="muted">Palette: <span data-kpi="active_palette"><?= $e((string) ($kpis['active_palette'] ?? 'monolith_gold')) ?></span> &bull; Stage: <span data-kpi="stage_mode"><?= $e($kpis['stage_mode'] ?? 'standby') ?></span></small>
  </article>
</div>

<div class="panel-card">
  <div class="panel-head">
    <h2><?= $e($t('admin.overview.auditorium_title')) ?></h2>
    <span class="badge-pill is-ok">Zero Login &bull; 100% Localhost Offline @ 60 FPS</span>
  </div>
  <p class="muted"><?= $e($t('admin.overview.auditorium_desc')) ?></p>
  <div class="quick-grid-4">
    <a href="<?= $e($url('/stage')) ?>" target="_blank" rel="noopener" class="quick-tile">
      <span class="quick-num">01</span>
      <strong><?= $e($t('admin.launch_projector')) ?></strong>
      <small><?= $e($t('admin.overview.q1_desc')) ?></small>
    </a>
    <a href="<?= $e($url('/stage-controller')) ?>" class="quick-tile is-gold">
      <span class="quick-num">02</span>
      <strong><?= $e($t('admin.launch_controller')) ?></strong>
      <small><?= $e($t('admin.overview.q2_desc')) ?></small>
    </a>
    <button type="button" class="quick-tile js-jump-tab" data-tab="site_identity">
      <span class="quick-num">03</span>
      <strong><?= $e($t('admin.tabs.site_identity')) ?></strong>
      <small><?= $e($t('admin.overview.q3_desc')) ?></small>
    </button>
    <button type="button" class="quick-tile js-jump-tab" data-tab="section2_builder">
      <span class="quick-num">04</span>
      <strong><?= $e($t('admin.tabs.section2_builder')) ?></strong>
      <small><?= $e($t('admin.overview.q4_desc')) ?></small>
    </button>
  </div>
</div>

<div class="builder-split-2">
  <div class="panel-card">
    <h2>Multi-Screen Mosaic Geometry Matrix (Live Cohort Simulation)</h2>
    <div class="table-scroll">
      <table class="data-table">
        <thead>
          <tr>
            <th>Display Profile</th>
            <th>Grid (C&times;R)</th>
            <th>Tile Size</th>
            <th>Initial Cap</th>
            <th>See More</th>
          </tr>
        </thead>
        <tbody id="overviewSimTableBody">
          <?php foreach (($kpis['screen_simulations'] ?? []) as $sim): ?>
          <tr>
            <td><strong><?= $e($sim['label'] ?? '') ?></strong></td>
            <td class="tabular-nums"><?= (int) $sim['columns'] ?> &times; <?= (int) $sim['rows'] ?></td>
            <td class="tabular-nums"><?= (int) $sim['tile_width'] ?> &times; <?= (int) $sim['tile_height'] ?> px</td>
            <td class="tabular-nums"><?= (int) $sim['visible_capacity'] ?></td>
            <td>
              <?php if (!empty($sim['overflow_active'])): ?>
              <span class="badge-pill is-gold">+<?= (int) $sim['remaining_hidden'] ?> auto</span>
              <?php else: ?>
              <span class="badge-pill is-ok">All Fit</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel-card">
    <h2>Ceremony Day Readiness Checklist</h2>
    <div class="readiness-grid">
      <?php foreach (($kpis['readiness'] ?? []) as $rItem): ?>
      <div class="readiness-item">
        <span class="badge-pill <?= !empty($rItem['ok']) ? 'is-ok' : 'is-warn' ?>"><?= !empty($rItem['ok']) ? 'READY' : 'CHECK' ?></span>
        <span><?= $e($rItem['label'] ?? '') ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
