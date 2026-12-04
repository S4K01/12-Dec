<?php
/** @var array $departments @var string $lang @var callable $e @var callable $t @var callable $icon */
?>
<div class="guide-banner">Manage academic departments, filter codes, department head names, and custom badge accent colors displayed across Section 1 and Section 2.</div>

<div class="builder-split-2">
  <div class="panel-card">
    <div class="panel-head">
      <h2>Academic Departments (<span id="deptCountHead"><?= count($departments) ?></span>)</h2>
    </div>
    <div class="table-scroll">
      <table class="data-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Department Name (AR / EN)</th>
            <th>Department Head</th>
            <th>Color</th>
            <th>Visible</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="adminDepartmentsBody"></tbody>
      </table>
    </div>
  </div>

  <div class="panel-card">
    <h2 id="deptFormHeading">Add / Edit Department</h2>
    <form id="departmentEditorForm" class="form-grid-2">
      <input type="hidden" id="dpId" value="">
      <div class="field-group"><label>Short Code (e.g. MIS, CS) *</label><input type="text" id="dpCode" required maxlength="16" placeholder="MIS"></div>
      <div class="field-group"><label>Accent Color</label><input type="color" id="dpColor" value="#D4AF37"></div>
      <div class="field-group span-2"><label>Department Name (AR) *</label><input type="text" id="dpNameAr" required></div>
      <div class="field-group span-2"><label>Department Name (EN) *</label><input type="text" id="dpNameEn" required></div>
      <div class="field-group"><label>Department Head (AR)</label><input type="text" id="dpHeadAr"></div>
      <div class="field-group"><label>Department Head (EN)</label><input type="text" id="dpHeadEn"></div>
      <div class="field-group span-2"><label class="check-row"><input type="checkbox" id="dpVisible" checked> <span>Visible in Showcase Filters</span></label></div>
      <div class="field-actions span-2">
        <button type="submit" class="btn-gold-sm">Save Department</button>
        <button type="button" class="btn-ghost-sm" id="dpResetBtn">Reset</button>
      </div>
    </form>
  </div>
</div>
