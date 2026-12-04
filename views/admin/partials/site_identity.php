<?php
/** @var array $siteSettings @var array $themePalettes @var array $kpis @var string $lang @var callable $e @var callable $t */
$s = $siteSettings;
$curPalette = (string) ($s['active_palette'] ?? 'monolith_gold');
?>
<div class="guide-banner"><?= $e($t('admin.site.guide')) ?></div>

<form id="siteSettingsForm">
  <!-- 8-Palette Luxury Gala Theme Swatches -->
  <div class="panel-card">
    <div class="panel-head">
      <h2>8 Luxury Stage Theme Palettes (Instant Live Switch)</h2>
      <button type="submit" class="btn-gold"><?= $e($t('admin.site.save_btn')) ?></button>
    </div>

    <div class="palette-swatches-grid" id="adminPaletteSwatches">
      <?php foreach ($themePalettes as $tp):
        $pk = (string) ($tp['key'] ?? '');
        $act = $pk === $curPalette;
      ?>
      <label class="palette-swatch-card <?= $act ? 'is-active' : '' ?>">
        <input type="radio" name="active_palette" value="<?= $e($pk) ?>" <?= $act ? 'checked' : '' ?> hidden>
        <span class="palette-dots">
          <i style="background:<?= $e($tp['canvas'] ?? '#07080C') ?>;"></i>
          <i style="background:<?= $e($tp['surface'] ?? '#0F121A') ?>;"></i>
          <i style="background:<?= $e($tp['accent'] ?? '#D4AF37') ?>;"></i>
        </span>
        <span style="min-width:0;">
          <strong style="display:block;font-size:0.84rem;"><?= $e($lang === 'ar' ? $tp['name_ar'] : $tp['name_en']) ?></strong>
          <small class="muted"><?= $e($pk) ?></small>
        </span>
      </label>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Editable Ceremony, University & College Identity -->
  <div class="panel-card">
    <h2><?= $e($t('admin.site.identity_title')) ?></h2>
    <div class="form-grid-4">
      <div class="field-group"><label>Event / Batch Mark</label><input type="text" name="brand_mark" value="<?= $e($s['brand_mark'] ?? '12/DEC') ?>"></div>
      <div class="field-group"><label>Class Year</label><input type="text" name="class_year" value="<?= $e($s['class_year'] ?? '2026') ?>"></div>
      <div class="field-group"><label>Standby Emblem / Crest URL</label><input type="text" name="standby_logo_url" value="<?= $e($s['standby_logo_url'] ?? '/assets/demo/emblem-12dec.svg') ?>"></div>
      <div class="field-group"><label>Project 3 Archive Link</label><input type="text" name="project3_url" value="<?= $e($s['project3_url'] ?? '#project-3-archive') ?>"></div>

      <div class="field-group span-2"><label>University Name (AR)</label><input type="text" name="university_ar" value="<?= $e($s['university_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>University Name (EN)</label><input type="text" name="university_en" value="<?= $e($s['university_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>College / Institute (AR)</label><input type="text" name="college_ar" value="<?= $e($s['college_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>College / Institute (EN)</label><input type="text" name="college_en" value="<?= $e($s['college_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>Ceremony Title (AR)</label><input type="text" name="ceremony_title_ar" value="<?= $e($s['ceremony_title_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Ceremony Title (EN)</label><input type="text" name="ceremony_title_en" value="<?= $e($s['ceremony_title_en'] ?? '') ?>"></div>

      <div class="field-group"><label>Ceremony Date (AR)</label><input type="text" name="ceremony_date_ar" value="<?= $e($s['ceremony_date_ar'] ?? '') ?>"></div>
      <div class="field-group"><label>Ceremony Date (EN)</label><input type="text" name="ceremony_date_en" value="<?= $e($s['ceremony_date_en'] ?? '') ?>"></div>
      <div class="field-group"><label>Auditorium Venue (AR)</label><input type="text" name="venue_ar" value="<?= $e($s['venue_ar'] ?? '') ?>"></div>
      <div class="field-group"><label>Auditorium Venue (EN)</label><input type="text" name="venue_en" value="<?= $e($s['venue_en'] ?? '') ?>"></div>
    </div>
  </div>

  <!-- Editable Section Headings & Copy -->
  <div class="panel-card">
    <h2><?= $e($t('admin.site.sections_title')) ?></h2>
    <div class="form-grid-4">
      <div class="field-group span-2"><label>0%→100% Loader Headline (AR)</label><input type="text" name="loader_headline_ar" value="<?= $e($s['loader_headline_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>0%→100% Loader Headline (EN)</label><input type="text" name="loader_headline_en" value="<?= $e($s['loader_headline_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>Hero Eyebrow Badge (AR)</label><input type="text" name="hero_badge_ar" value="<?= $e($s['hero_badge_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Hero Eyebrow Badge (EN)</label><input type="text" name="hero_badge_en" value="<?= $e($s['hero_badge_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>Section 1 Title (AR)</label><input type="text" name="sec1_title_ar" value="<?= $e($s['sec1_title_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 1 Title (EN)</label><input type="text" name="sec1_title_en" value="<?= $e($s['sec1_title_en'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 1 Subtitle (AR)</label><input type="text" name="sec1_sub_ar" value="<?= $e($s['sec1_sub_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 1 Subtitle (EN)</label><input type="text" name="sec1_sub_en" value="<?= $e($s['sec1_sub_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>Section 2 Title (AR)</label><input type="text" name="sec2_title_ar" value="<?= $e($s['sec2_title_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 2 Title (EN)</label><input type="text" name="sec2_title_en" value="<?= $e($s['sec2_title_en'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 2 Subtitle (AR)</label><input type="text" name="sec2_sub_ar" value="<?= $e($s['sec2_sub_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 2 Subtitle (EN)</label><input type="text" name="sec2_sub_en" value="<?= $e($s['sec2_sub_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>Program &amp; Honor Strip Title (AR)</label><input type="text" name="program_title_ar" value="<?= $e($s['program_title_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Program &amp; Honor Strip Title (EN)</label><input type="text" name="program_title_en" value="<?= $e($s['program_title_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>Section 3 Title (AR)</label><input type="text" name="sec3_title_ar" value="<?= $e($s['sec3_title_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 3 Title (EN)</label><input type="text" name="sec3_title_en" value="<?= $e($s['sec3_title_en'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 3 College Tribute Message (AR)</label><textarea name="sec3_message_ar" rows="3"><?= $e($s['sec3_message_ar'] ?? '') ?></textarea></div>
      <div class="field-group span-2"><label>Section 3 College Tribute Message (EN)</label><textarea name="sec3_message_en" rows="3"><?= $e($s['sec3_message_en'] ?? '') ?></textarea></div>

      <div class="field-group span-2"><label>Section 4 Horizons Title (AR)</label><input type="text" name="sec4_title_ar" value="<?= $e($s['sec4_title_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Section 4 Horizons Title (EN)</label><input type="text" name="sec4_title_en" value="<?= $e($s['sec4_title_en'] ?? '') ?>"></div>

      <div class="field-group span-2"><label>Elastic Footer Headline (AR)</label><input type="text" name="footer_title_ar" value="<?= $e($s['footer_title_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Elastic Footer Headline (EN)</label><input type="text" name="footer_title_en" value="<?= $e($s['footer_title_en'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Footer CTA Label (AR)</label><input type="text" name="footer_cta_ar" value="<?= $e($s['footer_cta_ar'] ?? '') ?>"></div>
      <div class="field-group span-2"><label>Footer CTA Label (EN)</label><input type="text" name="footer_cta_en" value="<?= $e($s['footer_cta_en'] ?? '') ?>"></div>
    </div>
  </div>

  <!-- Mobile Blocker Toggle, Optional Showcase Strips & Mosaic Thresholds -->
  <div class="panel-card">
    <h2><?= $e($t('admin.site.display_mosaic_title')) ?></h2>
    <div class="form-grid-2" style="margin-bottom:1rem;">
      <div class="toggle-banner">
        <label class="check-row">
          <input type="checkbox" name="mobile_blocker_enabled" id="mobileBlockerToggle" value="1" <?= ($s['mobile_blocker_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
          <span><strong><?= $e($t('admin.site.mobile_blocker_lbl')) ?></strong> — <?= $e($t('admin.site.mobile_blocker_hint')) ?></span>
        </label>
      </div>

      <div class="toggle-banner" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:center;">
        <label class="check-row"><input type="checkbox" id="showProgramToggle" <?= ($s['show_program_strip'] ?? '1') === '1' ? 'checked' : '' ?>> <span>Run-of-Show Strip</span></label>
        <label class="check-row"><input type="checkbox" id="showHonorToggle" <?= ($s['show_honor_strip'] ?? '1') === '1' ? 'checked' : '' ?>> <span>Valedictorians Ribbon</span></label>
        <label class="check-row"><input type="checkbox" id="showMemoriesToggle" <?= ($s['show_memories_wall'] ?? '1') === '1' ? 'checked' : '' ?>> <span>Class Memories Wall</span></label>
      </div>
    </div>

    <div class="form-grid-4">
      <div class="field-group"><label>Mosaic Min Tile Width (px)</label><input type="number" name="mosaic_min_tile_w" id="simMinW" min="120" max="420" value="<?= $e($s['mosaic_min_tile_w'] ?? '195') ?>"></div>
      <div class="field-group"><label>Mosaic Min Tile Height (px)</label><input type="number" name="mosaic_min_tile_h" id="simMinH" min="140" max="520" value="<?= $e($s['mosaic_min_tile_h'] ?? '240') ?>"></div>
      <div class="field-group"><label>Mosaic Gutter (px)</label><input type="number" name="mosaic_gutter" id="simGutter" min="6" max="44" value="<?= $e($s['mosaic_gutter'] ?? '16') ?>"></div>
      <div class="field-group"><label>See More Batch Size</label><input type="number" name="mosaic_batch_size" min="4" max="60" value="<?= $e($s['mosaic_batch_size'] ?? '12') ?>"></div>
    </div>

    <div class="btn-group" style="margin-top:1.1rem;">
      <button type="submit" class="btn-gold"><?= $e($t('admin.site.save_btn')) ?></button>
      <button type="button" class="btn-outline" id="runMosaicSimBtn">Preview 1080p / 4K Tile Math</button>
    </div>
    <div id="liveMosaicSimOutput" style="margin-top:1rem;"></div>
  </div>
</form>
