<?php
/** @var array $timeline @var array $memories @var array $scenes @var array $stageModes @var array $animPresets @var string $lang @var callable $e @var callable $t @var callable $icon */
?>
<div class="guide-banner">Manage the Ceremony Run-of-Show schedule, 4-Year Class Journey Memories, and One-Click Auditorium Stage Scenes for <code>/stage-controller</code>.</div>

<!-- 1. Ceremony Run-of-Show Program Schedule -->
<div class="panel-card">
  <div class="panel-head">
    <h2>Ceremony Run-of-Show Schedule (<span id="timelineCountHead"><?= count($timeline) ?></span>)</h2>
  </div>
  <form id="timelineQuickForm" class="form-grid-4" style="margin-bottom:1rem;">
    <input type="hidden" id="tlId" value="">
    <div class="field-group"><label>Time Slot</label><input type="text" id="tlTime" value="18:00" required></div>
    <div class="field-group"><label>Duration (mins)</label><input type="number" id="tlDur" value="15" min="1" max="240"></div>
    <div class="field-group">
      <label>Status</label>
      <select id="tlStatus">
        <option value="upcoming">Upcoming</option>
        <option value="active">Active Now</option>
        <option value="completed">Completed</option>
      </select>
    </div>
    <div class="field-group">
      <label>Stage Mode Hint</label>
      <select id="tlModeHint">
        <?php foreach ($stageModes as $mKey => $mLabels): ?>
        <option value="<?= $e($mKey) ?>"><?= $e($mKey) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field-group span-2"><label>Segment Title (AR) *</label><input type="text" id="tlTitleAr" required placeholder="فقرة تكريم الخريجين"></div>
    <div class="field-group span-2"><label>Segment Title (EN) *</label><input type="text" id="tlTitleEn" required placeholder="Graduates Stage Walk"></div>
    <div class="field-group"><label>Speaker / Lead (AR)</label><input type="text" id="tlSpkAr"></div>
    <div class="field-group"><label>Speaker / Lead (EN)</label><input type="text" id="tlSpkEn"></div>
    <div class="field-group"><label>Brief Note (AR)</label><input type="text" id="tlDescAr"></div>
    <div class="field-group"><label>Brief Note (EN)</label><input type="text" id="tlDescEn"></div>
    <div class="field-actions span-2">
      <button type="submit" class="btn-gold-sm">Save Program Item</button>
      <button type="button" class="btn-ghost-sm" id="tlResetBtn">Clear</button>
    </div>
  </form>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>Time</th>
          <th>Title (AR / EN)</th>
          <th>Speaker</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="adminTimelineBody"></tbody>
    </table>
  </div>
</div>

<!-- 2. Class Journey Memories & Stage Scenes -->
<div class="builder-split-2">
  <div class="panel-card">
    <h2>Class Journey Memories (<span id="memoriesCountHead"><?= count($memories) ?></span>)</h2>
    <form id="memoryQuickForm" class="form-grid-2" style="margin-bottom:1rem;">
      <input type="hidden" id="memId" value="">
      <div class="field-group"><label>Year / Tag</label><input type="text" id="memYear" value="2026 • GALA" required></div>
      <div class="field-group"><label>Photo URL</label><input type="text" id="memPhoto" value="/assets/demo/grad_01.svg"></div>
      <div class="field-group"><label>Badge (AR)</label><input type="text" id="memBadgeAr" placeholder="ذكرى خالدة"></div>
      <div class="field-group"><label>Badge (EN)</label><input type="text" id="memBadgeEn" placeholder="Milestone"></div>
      <div class="field-group"><label>Title (AR) *</label><input type="text" id="memTitleAr" required></div>
      <div class="field-group"><label>Title (EN) *</label><input type="text" id="memTitleEn" required></div>
      <div class="field-group span-2"><label>Story (AR)</label><input type="text" id="memStoryAr"></div>
      <div class="field-group span-2"><label>Story (EN)</label><input type="text" id="memStoryEn"></div>
      <div class="field-actions span-2">
        <button type="submit" class="btn-gold-sm">Save Memory Card</button>
        <button type="button" class="btn-ghost-sm" id="memResetBtn">Clear</button>
      </div>
    </form>
    <div id="adminMemoriesList" class="builder-fields-list"></div>
  </div>

  <div class="panel-card">
    <h2>Projector Scene Presets (<span id="scenesCountHead"><?= count($scenes) ?></span>)</h2>
    <form id="sceneQuickForm" class="form-grid-2" style="margin-bottom:1rem;">
      <input type="hidden" id="scId" value="">
      <div class="field-group"><label>Scene Name (AR) *</label><input type="text" id="scNameAr" required></div>
      <div class="field-group"><label>Scene Name (EN) *</label><input type="text" id="scNameEn" required></div>
      <div class="field-group">
        <label>Projector Mode</label>
        <select id="scMode">
          <?php foreach ($stageModes as $mKey => $mLabels): ?>
          <option value="<?= $e($mKey) ?>"><?= $e($mKey) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field-group">
        <label>Entrance Motion</label>
        <select id="scEffect">
          <?php foreach ($animPresets as $pr): ?>
          <option value="<?= $e($pr['key']) ?>"><?= $e($pr['name_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field-group"><label>Banner Text (AR)</label><input type="text" id="scBannerAr"></div>
      <div class="field-group"><label>Banner Text (EN)</label><input type="text" id="scBannerEn"></div>
      <div class="field-group"><label>Lower Ticker (AR)</label><input type="text" id="scTickerAr"></div>
      <div class="field-group"><label>Lower Ticker (EN)</label><input type="text" id="scTickerEn"></div>
      <div class="field-actions span-2">
        <button type="submit" class="btn-gold-sm">Save Stage Scene</button>
        <button type="button" class="btn-ghost-sm" id="scResetBtn">Clear</button>
      </div>
    </form>
    <div id="adminScenesList" class="builder-fields-list"></div>
  </div>
</div>
