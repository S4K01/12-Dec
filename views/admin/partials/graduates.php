<?php
/** @var array $graduates @var array $departments @var string $lang @var callable $e @var callable $t @var callable $url @var callable $icon */
?>
<div class="guide-banner"><?= $e($t('admin.graduates.guide')) ?></div>

<div class="panel-card">
  <div class="panel-head">
    <h2><?= $e($t('admin.graduates.title')) ?> (<span id="gradCountHead"><?= count($graduates) ?></span>)</h2>
    <div class="btn-group">
      <input type="search" id="adminGradSearch" style="width:220px;" placeholder="<?= $e($t('admin.graduates.search_ph')) ?>">
      <select id="adminGradDeptFilter" style="width:auto;min-width:110px;">
        <option value="ALL">All Depts</option>
        <?php foreach ($departments as $d): ?>
        <option value="<?= $e($d['code']) ?>"><?= $e($d['code']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="button" class="btn-outline-sm" id="openBulkImportBtn"><?= $icon('ico-upload', 14) ?> Bulk Paste CSV</button>
      <a href="<?= $e($url('/api/admin/graduates/export-csv')) ?>" class="btn-outline-sm"><?= $icon('ico-download', 14) ?> Export CSV</a>
      <button type="button" class="btn-outline-sm" id="saveGradOrderBtn"><?= $e($t('admin.graduates.save_order')) ?></button>
      <button type="button" class="btn-gold-sm" id="openNewGradBtn"><?= $icon('ico-plus', 14) ?> <span><?= $e($t('admin.graduates.add_btn')) ?></span></button>
    </div>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th width="44">Drag</th>
          <th>Stage #</th>
          <th>Photo</th>
          <th>Graduate Name (AR / EN)</th>
          <th>Dept &amp; Specialization</th>
          <th>Capstone Project</th>
          <th>Honors &amp; Visibility</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="adminGraduatesBody"></tbody>
    </table>
  </div>
</div>

<!-- Bulk CSV / Plain-Names Paste Importer Drawer -->
<aside id="bulkImportDrawer" class="slide-drawer" hidden>
  <div class="drawer-backdrop" id="bulkDrawerBackdrop"></div>
  <div class="drawer-panel">
    <div class="drawer-head">
      <h3>Bulk Paste Graduates (CSV or One Name Per Line)</h3>
      <button type="button" class="btn-ghost-sm" id="bulkDrawerClose">&times;</button>
    </div>
    <div class="drawer-body">
      <p class="muted">Paste either one student name per line, or CSV lines: <code>stage_number,full_name_ar,full_name_en,department_code,specialization_ar,project_title_ar,gpa_honors_ar</code></p>
      <form id="bulkImportForm" style="display:flex;flex-direction:column;gap:0.85rem;">
        <textarea id="bulkImportTextarea" rows="10" placeholder="049,كريم محمد علي,Karim Mohamed Ali,MIS,نظم الأعمال,منصة ذكية,امتياز"></textarea>
        <button type="submit" class="btn-gold">Import Graduates Now</button>
      </form>
    </div>
  </div>
</aside>

<!-- Full Slide-Over Graduate Editor Drawer -->
<aside id="gradEditorDrawer" class="slide-drawer" hidden>
  <div class="drawer-backdrop" id="gradDrawerBackdrop"></div>
  <div class="drawer-panel drawer-wide">
    <div class="drawer-head">
      <h3 id="gradDrawerHeading"><?= $e($t('admin.graduates.drawer_title')) ?></h3>
      <button type="button" class="btn-ghost-sm" id="gradDrawerClose">&times;</button>
    </div>
    <div class="drawer-body">
      <form id="gradEditorForm" class="form-grid-2">
        <input type="hidden" name="id" id="geId" value="">
        <div class="field-group"><label>Full Name (AR) *</label><input type="text" name="full_name_ar" id="geNameAr" required></div>
        <div class="field-group"><label>Full Name (EN)</label><input type="text" name="full_name_en" id="geNameEn"></div>
        <div class="field-group"><label>Nickname (AR)</label><input type="text" name="nickname_ar" id="geNickAr"></div>
        <div class="field-group"><label>Nickname (EN)</label><input type="text" name="nickname_en" id="geNickEn"></div>
        <div class="field-group"><label>Stage Number</label><input type="text" name="stage_number" id="geStageNum" placeholder="001"></div>
        <div class="field-group">
          <label>Department</label>
          <select name="department_code" id="geDept">
            <?php foreach ($departments as $d): ?>
            <option value="<?= $e($d['code']) ?>"><?= $e($d['code']) ?> — <?= $e($lang === 'ar' ? $d['name_ar'] : $d['name_en']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field-group"><label>Specialization (AR)</label><input type="text" name="specialization_ar" id="geSpecAr"></div>
        <div class="field-group"><label>Specialization (EN)</label><input type="text" name="specialization_en" id="geSpecEn"></div>
        <div class="field-group"><label>GPA Numeric (0.00 - 4.00)</label><input type="number" step="0.01" min="0" max="4" name="gpa_value" id="geGpaVal"></div>
        <div class="field-group"><label>GPA / Honors Label (AR)</label><input type="text" name="gpa_honors_ar" id="geGpaAr"></div>
        <div class="field-group span-2"><label>GPA / Honors Label (EN)</label><input type="text" name="gpa_honors_en" id="geGpaEn"></div>
        <div class="field-group"><label>Graduation Project (AR)</label><input type="text" name="project_title_ar" id="geProjAr"></div>
        <div class="field-group"><label>Graduation Project (EN)</label><input type="text" name="project_title_en" id="geProjEn"></div>
        <div class="field-group span-2"><label>Project Summary (AR)</label><textarea name="project_summary_ar" id="geProjSumAr" rows="2"></textarea></div>
        <div class="field-group span-2"><label>Project Summary (EN)</label><textarea name="project_summary_en" id="geProjSumEn" rows="2"></textarea></div>
        <div class="field-group span-2"><label>Project Tech Stack (comma-separated)</label><input type="text" name="tech_stack_csv" id="geTechCsv" placeholder="PHP 8.3, MySQL, Docker, GSAP"></div>
        <div class="field-group span-2"><label>Commencement Quote (AR)</label><input type="text" name="quote_ar" id="geQuoteAr"></div>
        <div class="field-group span-2"><label>Commencement Quote (EN)</label><input type="text" name="quote_en" id="geQuoteEn"></div>
        <div class="field-group"><label>Personal Dedication (AR)</label><input type="text" name="dedication_ar" id="geDedAr"></div>
        <div class="field-group"><label>Personal Dedication (EN)</label><input type="text" name="dedication_en" id="geDedEn"></div>
        <div class="field-group span-2"><label>Achievements &amp; Awards (comma-separated)</label><input type="text" name="achievements_csv" id="geAchCsv"></div>
        <div class="field-group span-2">
          <label>Portrait Photo URL (Local Upload or Placeholder)</label>
          <div class="inline-row">
            <input type="text" name="photo_url" id="gePhotoUrl" placeholder="/assets/demo/grad_01.svg">
            <button type="button" class="btn-outline-sm" id="geOpenCropBtn"><?= $icon('ico-crop', 14) ?> Crop / Upload</button>
          </div>
        </div>
        <div class="field-group"><label>Focal X (%)</label><input type="number" name="focal_x" id="geFocalX" min="0" max="100" value="50"></div>
        <div class="field-group"><label>Focal Y (%)</label><input type="number" name="focal_y" id="geFocalY" min="0" max="100" value="30"></div>
        <div class="field-group span-2"><label>Memory Strip Photos (comma-separated URLs)</label><input type="text" name="gallery_csv" id="geGalleryCsv"></div>

        <!-- Dynamic Custom Fields Container -->
        <div class="span-2 custom-fields-mount" id="geCustomFieldsMount"></div>

        <div class="span-2" style="display:flex;flex-wrap:wrap;gap:1.2rem;">
          <label class="check-row"><input type="checkbox" name="is_valedictorian" id="geValedictorian" value="1"> <span>Valedictorian / 1st in Dept</span></label>
          <label class="check-row"><input type="checkbox" name="is_featured" id="geFeatured" value="1"> <span>Featured Highlight</span></label>
          <label class="check-row"><input type="checkbox" name="is_visible" id="geVisible" value="1" checked> <span>Visible on Big Screen</span></label>
        </div>

        <div class="field-actions span-2">
          <button type="submit" class="btn-gold"><?= $e($t('admin.graduates.save_btn')) ?></button>
        </div>
      </form>
    </div>
  </div>
</aside>
