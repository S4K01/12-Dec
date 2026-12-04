<?php
/** @var array $animConfigs @var array $animPresets @var string $lang @var callable $e @var callable $t */
?>
<div class="guide-banner"><?= $e($t('admin.animations.guide')) ?></div>

<div class="panel-card">
  <h2><?= $e($t('admin.animations.title')) ?></h2>
  <div class="anim-studio-grid">
    <?php foreach ($animConfigs as $secKey => $cfg): ?>
    <form class="anim-section-card js-anim-form" data-section="<?= $e($secKey) ?>">
      <div class="anim-card-head">
        <h3><?= $e($lang === 'ar' ? $cfg['label_ar'] : $cfg['label_en']) ?></h3>
        <label class="check-row">
          <input type="checkbox" name="enabled" value="1" <?= !empty($cfg['enabled']) ? 'checked' : '' ?>>
          <span><?= $e($t('admin.animations.enabled')) ?></span>
        </label>
      </div>

      <div class="anim-preview-stage">
        <div class="anim-preview-dots"><span></span><span></span><span></span><span></span></div>
      </div>

      <div class="form-grid-2">
        <div class="field-group span-2">
          <label>GSAP Motion Preset (20 Local Presets)</label>
          <select name="preset_key">
            <?php foreach ($animPresets as $pr): ?>
            <option value="<?= $e($pr['key']) ?>" <?= ($cfg['preset_key'] === $pr['key']) ? 'selected' : '' ?>>
              <?= $e($lang === 'ar' ? $pr['name_ar'] : $pr['name_en']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field-group"><label>Duration (ms)</label><input type="number" name="duration_ms" min="100" max="5000" step="50" value="<?= (int) $cfg['duration_ms'] ?>"></div>
        <div class="field-group"><label>Stagger (ms)</label><input type="number" name="stagger_ms" min="0" max="1000" step="10" value="<?= (int) $cfg['stagger_ms'] ?>"></div>
        <div class="field-group"><label>Delay (ms)</label><input type="number" name="delay_ms" min="0" max="3000" step="20" value="<?= (int) $cfg['delay_ms'] ?>"></div>
        <div class="field-group"><label>Intensity (0.2-2.5)</label><input type="number" name="intensity" min="0.2" max="2.5" step="0.05" value="<?= $e((string) $cfg['intensity']) ?>"></div>
        <div class="field-group"><label>Max Items</label><input type="number" name="item_count" min="1" max="200" value="<?= (int) $cfg['item_count'] ?>"></div>
        <div class="field-group">
          <label>Easing</label>
          <select name="easing">
            <?php foreach (['power3.out', 'power4.out', 'expo.out', 'power2.out', 'back.out(1.4)', 'elastic.out(1, 0.5)', 'sine.out', 'none'] as $ez): ?>
            <option value="<?= $e($ez) ?>" <?= ($cfg['easing'] === $ez) ? 'selected' : '' ?>><?= $e($ez) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="btn-group">
        <button type="button" class="btn-outline-sm js-anim-preview-btn"><?= $e($t('admin.animations.preview')) ?></button>
        <button type="submit" class="btn-gold-sm"><?= $e($t('admin.animations.save')) ?></button>
      </div>
    </form>
    <?php endforeach; ?>
  </div>
</div>
