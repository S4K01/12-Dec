<?php
/** @var array $faculty @var string $lang @var callable $e @var callable $t @var callable $url @var callable $icon */
?>
<div class="guide-banner"><?= $e($t('admin.faculty.guide')) ?></div>

<div class="panel-card">
  <div class="panel-head">
    <h2><?= $e($t('admin.faculty.title')) ?> (<span id="facultyCountHead"><?= count($faculty) ?></span>)</h2>
    <div class="btn-group">
      <button type="button" class="btn-outline-sm" id="saveFacultyOrderBtn"><?= $e($t('admin.faculty.save_order')) ?></button>
      <button type="button" class="btn-gold-sm" id="openNewFacultyBtn"><?= $icon('ico-plus', 14) ?> <span><?= $e($t('admin.faculty.add_btn')) ?></span></button>
    </div>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th width="44">Drag</th>
          <th>Photo</th>
          <th>Full Name &amp; Academic Title</th>
          <th>Department &amp; Role</th>
          <th>Highlight</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="adminFacultyBody"></tbody>
    </table>
  </div>
</div>

<!-- Slide-Over Faculty Editor Drawer -->
<aside id="facultyEditorDrawer" class="slide-drawer" hidden>
  <div class="drawer-backdrop" id="facDrawerBackdrop"></div>
  <div class="drawer-panel">
    <div class="drawer-head">
      <h3 id="facDrawerHeading"><?= $e($t('admin.faculty.drawer_title')) ?></h3>
      <button type="button" class="btn-ghost-sm" id="facDrawerClose">&times;</button>
    </div>
    <div class="drawer-body">
      <form id="facultyEditorForm" class="form-grid-2">
        <input type="hidden" name="id" id="feId" value="">
        <div class="field-group"><label>Full Name (AR) *</label><input type="text" name="full_name_ar" id="feNameAr" required></div>
        <div class="field-group"><label>Full Name (EN)</label><input type="text" name="full_name_en" id="feNameEn"></div>
        <div class="field-group"><label>Academic Title (AR)</label><input type="text" name="academic_title_ar" id="feTitleAr"></div>
        <div class="field-group"><label>Academic Title (EN)</label><input type="text" name="academic_title_en" id="feTitleEn"></div>
        <div class="field-group"><label>Department (AR)</label><input type="text" name="department_ar" id="feDeptAr"></div>
        <div class="field-group"><label>Department (EN)</label><input type="text" name="department_en" id="feDeptEn"></div>
        <div class="field-group"><label>Role Badge (AR)</label><input type="text" name="role_ar" id="feRoleAr"></div>
        <div class="field-group"><label>Role Badge (EN)</label><input type="text" name="role_en" id="feRoleEn"></div>
        <div class="field-group span-2"><label>Appreciation / Tribute Message (AR)</label><textarea name="message_ar" id="feMsgAr" rows="3"></textarea></div>
        <div class="field-group span-2"><label>Appreciation / Tribute Message (EN)</label><textarea name="message_en" id="feMsgEn" rows="3"></textarea></div>
        <div class="field-group span-2">
          <label>Portrait Photo URL</label>
          <div class="inline-row">
            <input type="text" name="photo_url" id="fePhotoUrl" placeholder="/assets/demo/prof_01.svg">
            <button type="button" class="btn-outline-sm" id="feOpenCropBtn"><?= $icon('ico-crop', 14) ?> Upload / Crop</button>
          </div>
        </div>
        <div class="field-group"><label>Focal X (%)</label><input type="number" name="focal_x" id="feFocalX" min="0" max="100" value="50"></div>
        <div class="field-group"><label>Focal Y (%)</label><input type="number" name="focal_y" id="feFocalY" min="0" max="100" value="28"></div>
        <div class="span-2" style="display:flex;flex-wrap:wrap;gap:1rem;">
          <label class="check-row"><input type="checkbox" name="is_dean_highlight" id="feDean" value="1"> <span>Dean Hero Card</span></label>
          <label class="check-row"><input type="checkbox" name="is_featured" id="feFeatured" value="1"> <span>Featured Ribbon</span></label>
          <label class="check-row"><input type="checkbox" name="is_visible" id="feVisible" value="1" checked> <span>Visible on Wall</span></label>
        </div>
        <div class="field-actions span-2">
          <button type="submit" class="btn-gold"><?= $e($t('admin.faculty.save_btn')) ?></button>
        </div>
      </form>
    </div>
  </div>
</aside>
