<?php
/** @var array $section2Blocks @var array $section2Fields @var array $section2Style @var array $layoutPresets @var array $blockTypes @var array $animPresets @var string $lang @var callable $e @var callable $t @var callable $icon */
?>
<div class="guide-banner"><?= $e($t('admin.sec2.guide')) ?></div>

<!-- 1. 6 Switchable Section 2 Layout Templates & Visual Styling -->
<div class="panel-card">
  <h2><?= $e($t('admin.sec2.layout_title')) ?></h2>
  <form id="sec2StyleForm">
    <div class="layout-cards-6">
      <?php foreach ($layoutPresets as $lp):
        $k = (string) ($lp['key'] ?? '');
        $active = ($section2Style['layout'] ?? 'spiral_3d') === $k;
      ?>
      <label class="layout-pick-card <?= $active ? 'is-active' : '' ?>">
        <input type="radio" name="layout" value="<?= $e($k) ?>" <?= $active ? 'checked' : '' ?> hidden>
        <strong><?= $e($lang === 'ar' ? $lp['name_ar'] : $lp['name_en']) ?></strong>
        <small class="muted"><?= $e($lang === 'ar' ? $lp['desc_ar'] : $lp['desc_en']) ?></small>
      </label>
      <?php endforeach; ?>
    </div>

    <div class="form-grid-4" style="margin-top:1rem;">
      <div class="field-group"><label>Section 2 Surface Color</label><input type="color" name="bg_color" value="<?= $e($section2Style['bg_color'] ?? '#0B0E17') ?>"></div>
      <div class="field-group"><label>Section 2 Gold Accent</label><input type="color" name="accent_color" value="<?= $e($section2Style['accent_color'] ?? '#D4AF37') ?>"></div>
      <div class="field-group"><label>Typography Scale (0.8 - 1.4)</label><input type="number" step="0.05" min="0.8" max="1.4" name="text_scale" value="<?= $e((string) ($section2Style['text_scale'] ?? '1.00')) ?>"></div>
      <div class="field-group"><label>Visible Memory Photos (1 - 6)</label><input type="number" min="1" max="6" name="visible_photos" value="<?= (int) ($section2Style['visible_photos'] ?? 3) ?>"></div>
      <div class="field-group"><label>Transition Timing (ms)</label><input type="number" min="200" max="2200" step="50" name="transition_ms" value="<?= (int) ($section2Style['transition_ms'] ?? 750) ?>"></div>
      <div class="field-actions" style="align-items:flex-end;">
        <button type="submit" class="btn-gold"><?= $e($t('admin.sec2.save_style')) ?></button>
      </div>
    </div>
  </form>
</div>

<!-- 2. Modular Drag-and-Drop Blocks & Dynamic Custom Fields -->
<div class="builder-split-2">
  <div class="panel-card">
    <div class="panel-head">
      <h2><?= $e($t('admin.sec2.blocks_title')) ?></h2>
      <div class="btn-group">
        <select id="newBlockTypeSelect" style="width:auto;min-width:170px;">
          <?php foreach ($blockTypes as $btKey => $btLabels): ?>
          <option value="<?= $e($btKey) ?>" <?= $btKey === 'custom_text_block' ? 'selected' : '' ?>>
            <?= $e($lang === 'ar' ? $btLabels['label_ar'] : $btLabels['label_en']) ?>
          </option>
          <?php endforeach; ?>
        </select>
        <button type="button" class="btn-gold-sm" id="addCustomBlockBtn"><?= $icon('ico-plus', 14) ?> <?= $e($t('admin.sec2.add_block')) ?></button>
        <button type="button" class="btn-outline-sm" id="saveBlocksOrderBtn"><?= $e($t('admin.sec2.save_order')) ?></button>
      </div>
    </div>
    <p class="muted"><?= $e($t('admin.sec2.blocks_hint')) ?></p>
    <div id="sec2BlocksList" class="builder-blocks-list"></div>
  </div>

  <div class="panel-card">
    <div class="panel-head">
      <h2><?= $e($t('admin.sec2.fields_title')) ?></h2>
    </div>
    <p class="muted"><?= $e($t('admin.sec2.fields_hint')) ?></p>

    <form id="sec2NewFieldForm" class="form-grid-2" style="margin-bottom:1rem;">
      <div class="field-group"><label>Field Label (AR)</label><input type="text" name="label_ar" required placeholder="مثال: الشركة الحالية"></div>
      <div class="field-group"><label>Field Label (EN)</label><input type="text" name="label_en" required placeholder="e.g. Current Company"></div>
      <div class="field-group">
        <label>Display Style</label>
        <select name="field_type">
          <option value="text">Standard Text Card</option>
          <option value="badge">Gold Highlight Badge</option>
          <option value="url">Clickable External Link</option>
          <option value="multiline">Multi-Line Paragraph</option>
        </select>
      </div>
      <div class="field-actions" style="align-items:flex-end;">
        <button type="submit" class="btn-gold-sm"><?= $icon('ico-plus', 14) ?> <?= $e($t('admin.sec2.add_field')) ?></button>
      </div>
    </form>

    <div id="sec2FieldsList" class="builder-fields-list"></div>
  </div>
</div>
