<?php
/** @var array $horizons @var string $lang @var callable $e @var callable $t @var callable $icon */
?>
<div class="guide-banner"><?= $e($t('admin.horizons.guide')) ?></div>

<div class="panel-card">
  <div class="panel-head">
    <h2><?= $e($t('admin.horizons.title')) ?> (<span id="horizonsCountHead"><?= count($horizons) ?></span>)</h2>
    <button type="button" class="btn-gold-sm" id="openNewHorizonBtn"><?= $icon('ico-plus', 14) ?> <span><?= $e($t('admin.horizons.add_btn')) ?></span></button>
  </div>
  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Pathway Title</th>
          <th>Key Skills &amp; Certifications</th>
          <th>CTA Link</th>
          <th>Visible</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="adminHorizonsBody"></tbody>
    </table>
  </div>
</div>

<aside id="horizonEditorDrawer" class="slide-drawer" hidden>
  <div class="drawer-backdrop" id="hzDrawerBackdrop"></div>
  <div class="drawer-panel drawer-wide">
    <div class="drawer-head">
      <h3><?= $e($t('admin.horizons.drawer_title')) ?></h3>
      <button type="button" class="btn-ghost-sm" id="hzDrawerClose">&times;</button>
    </div>
    <div class="drawer-body">
      <form id="horizonEditorForm" class="form-grid-2">
        <input type="hidden" name="id" id="hzId" value="">
        <div class="field-group"><label>Title (AR) *</label><input type="text" name="title_ar" id="hzTitleAr" required></div>
        <div class="field-group"><label>Title (EN) *</label><input type="text" name="title_en" id="hzTitleEn" required></div>
        <div class="field-group"><label>Subtitle (AR)</label><input type="text" name="subtitle_ar" id="hzSubAr"></div>
        <div class="field-group"><label>Subtitle (EN)</label><input type="text" name="subtitle_en" id="hzSubEn"></div>
        <div class="field-group"><label>Market Outlook Badge (AR)</label><input type="text" name="market_outlook_ar" id="hzOutAr"></div>
        <div class="field-group"><label>Market Outlook Badge (EN)</label><input type="text" name="market_outlook_en" id="hzOutEn"></div>
        <div class="field-group span-2"><label>Description (AR)</label><textarea name="description_ar" id="hzDescAr" rows="2"></textarea></div>
        <div class="field-group span-2"><label>Description (EN)</label><textarea name="description_en" id="hzDescEn" rows="2"></textarea></div>
        <div class="field-group span-2"><label>Core Skills (comma-separated)</label><input type="text" name="skills_csv" id="hzSkillsCsv"></div>
        <div class="field-group span-2"><label>Recommended Certifications (comma-separated)</label><input type="text" name="certifications_csv" id="hzCertsCsv"></div>
        <div class="field-group span-2"><label>Action Roadmap Steps (one step per line)</label><textarea name="roadmap_lines" id="hzRoadmapLines" rows="4"></textarea></div>
        <div class="field-group"><label>CTA Label (AR)</label><input type="text" name="cta_label_ar" id="hzCtaAr"></div>
        <div class="field-group"><label>CTA Label (EN)</label><input type="text" name="cta_label_en" id="hzCtaEn"></div>
        <div class="field-group"><label>CTA Link (Project 3 / URL)</label><input type="text" name="cta_url" id="hzCtaUrl" value="#project-3-archive"></div>
        <div class="field-group"><label>Accent Color</label><input type="color" name="accent_color" id="hzColor" value="#D4AF37"></div>
        <div class="field-group">
          <label>Icon</label>
          <select name="icon_key" id="hzIcon">
            <option value="ico-code">Software / Code</option>
            <option value="ico-database">BI / Database</option>
            <option value="ico-layers">ERP / Systems</option>
            <option value="ico-shield">Cybersecurity</option>
            <option value="ico-cloud">Cloud / DevOps</option>
            <option value="ico-sparkle">AI / UX</option>
            <option value="ico-briefcase">Ventures / Freelancing</option>
            <option value="ico-book">Fellowships / MSc</option>
            <option value="ico-check">QA / Reliability</option>
            <option value="ico-compass">Compass</option>
          </select>
        </div>
        <div class="field-group"><label class="check-row"><input type="checkbox" name="is_visible" id="hzVisible" value="1" checked> <span>Visible in Section 4</span></label></div>
        <div class="field-actions span-2">
          <button type="submit" class="btn-gold"><?= $e($t('admin.horizons.save_btn')) ?></button>
        </div>
      </form>
    </div>
  </div>
</aside>
