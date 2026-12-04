<?php
/** @var array $mediaLibrary @var callable $url @var callable $e @var callable $t @var callable $icon */
?>
<div class="guide-banner"><?= $e($t('admin.media.guide')) ?></div>

<div class="builder-split-2">
  <div class="panel-card">
    <div class="panel-head">
      <h2><?= $e($t('admin.media.upload_title')) ?></h2>
      <button type="button" class="btn-emerald" id="autoSyncStaticFoldersBtn"><?= $icon('ico-check', 15) ?> Auto-Match Static Folders</button>
    </div>
    <p class="muted"><?= $e($t('admin.media.upload_hint')) ?></p>
    <div class="inline-row">
      <select id="directMediaBucket" style="width:auto;min-width:130px;">
        <option value="">General</option>
        <option value="students">students/</option>
        <option value="faculty">faculty/</option>
      </select>
      <input type="file" id="directMediaUploadInput" accept="image/png,image/jpeg,image/webp,image/svg+xml">
      <button type="button" class="btn-gold-sm" id="directMediaUploadBtn"><?= $icon('ico-upload', 15) ?> Upload</button>
    </div>
    <div id="staticSyncReportBox" class="muted" style="margin-top:0.65rem;"></div>
    <div id="mediaLibraryGrid" class="media-library-grid" style="margin-top:1rem;"></div>
  </div>

  <div>
    <div class="panel-card">
      <h2><?= $e($t('admin.media.snapshot_title')) ?></h2>
      <p class="muted"><?= $e($t('admin.media.snapshot_hint')) ?></p>
      <div class="btn-group" style="margin-bottom:1rem;">
        <a href="<?= $e($url('/api/admin/snapshot/export')) ?>" class="btn-gold-sm"><?= $icon('ico-download', 15) ?> <?= $e($t('admin.media.export_btn')) ?></a>
      </div>
      <div class="field-group">
        <label><?= $e($t('admin.media.restore_lbl')) ?></label>
        <input type="file" id="snapshotRestoreFile" accept=".json,application/json">
      </div>
      <button type="button" class="btn-outline-sm" id="snapshotRestoreBtn" style="margin-top:0.65rem;"><?= $e($t('admin.media.restore_btn')) ?></button>
    </div>

    <div class="panel-card">
      <h2><?= $e($t('admin.media.purge_title')) ?></h2>
      <p class="muted"><?= $e($t('admin.media.purge_hint')) ?></p>
      <div class="inline-row">
        <input type="text" id="purgeDemoInput" placeholder="PURGE DEMO">
        <button type="button" class="btn-danger-sm" id="purgeDemoBtn"><?= $e($t('admin.media.purge_btn')) ?></button>
      </div>
    </div>
  </div>
</div>
