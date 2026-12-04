<?php
/** @var array $branding @var array $graduates @var array $valedictorians @var array $departments @var array $departmentMap @var array $section2Blocks @var array $section2Fields @var array $section2Style @var array $mosaicConfig @var array $faculty @var array $horizons @var array $timeline @var array $memories @var array $animConfigs @var string $lang @var callable $e @var callable $t @var callable $icon @var callable $url @var callable $crest */
$deanCard = null;
$facultyGrid = [];
foreach ($faculty as $fItem) {
    if ($deanCard === null && !empty($fItem['is_dean_highlight'])) {
        $deanCard = $fItem;
    } else {
        $facultyGrid[] = $fItem;
    }
}
?>
<script id="showcaseBootstrapJson" type="application/json"><?= json_encode([
    'lang'           => $lang,
    'branding'       => $branding,
    'departments'    => $departments,
    'departmentMap'  => $departmentMap,
    'graduates'      => $graduates,
    'valedictorians' => $valedictorians,
    'section2Blocks' => $section2Blocks,
    'section2Fields' => $section2Fields,
    'section2Style'  => $section2Style,
    'mosaicConfig'   => $mosaicConfig,
    'faculty'        => $faculty,
    'horizons'       => $horizons,
    'timeline'       => $timeline,
    'memories'       => $memories,
    'animConfigs'    => $animConfigs,
    'i18n'           => [
        'see_more'      => $t('public.see_more'),
        'showing'       => $t('public.showing_of'),
        'all_loaded'    => $t('public.all_loaded'),
        'open_in_stage' => $t('public.open_in_stage'),
        'stage_num'     => $t('public.stage_num'),
        'project_label' => $t('public.project_label'),
        'skills_label'  => $t('public.skills_label'),
        'certs_label'   => $t('public.certs_label'),
        'roadmap_label' => $t('public.roadmap_label'),
        'valedictorian' => $t('public.valedictorian_badge'),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>

<!-- =========================================================================
     SECTION 1 — MONUMENTAL HERO & MATHEMATICALLY BALANCED GRADUATES MOSAIC
     ========================================================================= -->
<section id="section-mosaic" class="stage-section section-mosaic" data-anim-section="sec1_header">
  <div class="stage-container">
    <div class="monolith-hero-bar">
      <div class="hero-copy-col">
        <span class="monolith-eyebrow" data-anim-item>
          <span class="eyebrow-dot"></span>
          <span><?= $e($branding['hero_badge_' . $lang] ?? '') ?></span>
        </span>
        <h1 class="monumental-title" data-anim-item><?= $e($branding['ceremony_title_' . $lang] ?? '') ?></h1>
        <p class="monolith-lead" data-anim-item><?= $e($branding['sec1_sub_' . $lang] ?? '') ?></p>

        <div class="ceremony-date-lockup" data-anim-item>
          <div class="cdl-col">
            <small><?= $e($t('public.date_label')) ?></small>
            <strong><?= $e($branding['ceremony_date_' . $lang] ?? '') ?></strong>
          </div>
          <div class="cdl-divider" aria-hidden="true"></div>
          <div class="cdl-col">
            <small><?= $e($t('public.venue_label')) ?></small>
            <strong><?= $e($branding['venue_' . $lang] ?? '') ?></strong>
          </div>
          <div class="cdl-divider" aria-hidden="true"></div>
          <div class="cdl-col">
            <small><?= $e($t('public.cohort_label')) ?></small>
            <strong><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?> &bull; <?= $e($branding['class_year'] ?? '2026') ?></bdi></strong>
          </div>
        </div>
      </div>

      <div class="hero-side-panel" data-anim-item>
        <div class="hero-crest-banner">
          <?= $crest($branding['brand_mark'] ?? '12/DEC', $branding['class_year'] ?? '2026', 68) ?>
          <div class="hero-crest-copy">
            <strong><?= $e($branding['college_' . $lang] ?? '') ?></strong>
            <small><?= $e($branding['university_' . $lang] ?? '') ?></small>
          </div>
        </div>

        <div class="hero-metrics-grid">
          <div class="metric-cell">
            <span class="metric-k"><?= $e($t('public.kpi_graduates')) ?></span>
            <strong class="metric-v tabular-nums"><?= count($graduates) ?></strong>
          </div>
          <div class="metric-cell">
            <span class="metric-k"><?= $e($t('public.kpi_departments')) ?></span>
            <strong class="metric-v tabular-nums"><?= count($departments) ?></strong>
          </div>
          <div class="metric-cell">
            <span class="metric-k"><?= $e($t('public.kpi_layout')) ?></span>
            <strong class="metric-v tabular-nums" id="mosaicTelemetryBadge">--</strong>
          </div>
          <div class="metric-cell">
            <span class="metric-k"><?= $e($t('public.kpi_faculty')) ?></span>
            <strong class="metric-v tabular-nums"><?= count($faculty) ?></strong>
          </div>
        </div>
      </div>
    </div>

    <div class="mosaic-toolbar">
      <div class="mosaic-title-meta">
        <h2><?= $e($branding['sec1_title_' . $lang] ?? '') ?></h2>
        <span class="muted tabular-nums" id="mosaicStatusLabel"></span>
      </div>

      <div class="mosaic-controls-right">
        <input type="search" id="mosaicSearchInput" class="mosaic-search-input" placeholder="<?= $e($t('public.search_graduates')) ?>">
        <div class="mosaic-filters" id="mosaicDeptFilters">
          <button type="button" class="pill-filter is-active" data-dept="ALL"><?= $e($t('public.filter_all')) ?></button>
          <button type="button" class="pill-filter" data-dept="HONORS"><?= $e($t('public.filter_honors')) ?></button>
          <?php foreach ($departments as $d): ?>
          <button type="button" class="pill-filter" data-dept="<?= $e($d['code']) ?>"><bdi dir="ltr"><?= $e($d['code']) ?></bdi></button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div id="graduatesMosaicViewport" class="mosaic-viewport" data-anim-section="sec1_mosaic">
      <div id="graduatesMosaicGrid" class="mosaic-grid" role="list"></div>
    </div>

    <div class="mosaic-footer-bar">
      <button type="button" id="mosaicSeeMoreBtn" class="btn-gold" hidden>
        <span id="mosaicSeeMoreText"><?= $e($t('public.see_more')) ?></span>
        <span id="mosaicRemainingPill" class="count-pill tabular-nums">+0</span>
      </button>
      <a href="#section-stage" class="btn-outline">
        <span><?= $e($t('public.jump_stage')) ?></span>
        <?= $icon('ico-next', 16) ?>
      </a>
    </div>
  </div>
</section>

<!-- =========================================================================
     SECTION 2 — DYNAMIC GRADUATES STAGE SHOWCASE (6 LAYOUTS + 12 BLOCKS)
     ========================================================================= -->
<section id="section-stage"
         class="stage-section section-stage-showcase"
         data-layout="<?= $e($section2Style['layout'] ?? 'spiral_3d') ?>"
         style="--s2-bg:<?= $e($section2Style['bg_color'] ?? '#0B0E17') ?>;--s2-accent:<?= $e($section2Style['accent_color'] ?? '#D4AF37') ?>;--s2-scale:<?= $e((string) ($section2Style['text_scale'] ?? 1.0)) ?>;">
  <div class="stage-container">
    <div class="section-header-split">
      <div>
        <span class="monolith-eyebrow">02 &mdash; <?= $e($t('nav.sec2')) ?></span>
        <h2 class="section-monumental"><?= $e($branding['sec2_title_' . $lang] ?? '') ?></h2>
        <p class="monolith-lead"><?= $e($branding['sec2_sub_' . $lang] ?? '') ?></p>
      </div>

      <div class="s2-controls-bar">
        <div class="s2-layout-switcher" id="publicLayoutSwitcher" role="group" aria-label="Section 2 Layout">
          <?php
          $layoutButtons = [
              'spiral_3d'         => $t('public.layout_spiral'),
              'stage_spotlight'   => $t('public.layout_spotlight'),
              'editorial_split'   => $t('public.layout_editorial'),
              'royal_podium'      => $t('public.layout_podium'),
              'timeline_carousel' => $t('public.layout_filmstrip'),
              'cinematic_grid'    => $t('public.layout_grid'),
          ];
          $curLay = $section2Style['layout'] ?? 'spiral_3d';
          foreach ($layoutButtons as $lKey => $lLabel):
          ?>
          <button type="button" class="pill-filter <?= $curLay === $lKey ? 'is-active' : '' ?>" data-layout="<?= $e($lKey) ?>"><?= $e($lLabel) ?></button>
          <?php endforeach; ?>
        </div>

        <div class="s2-queue-nav">
          <button type="button" class="btn-outline-sm" id="s2PrevBtn" aria-label="Previous"><?= $icon('ico-prev', 15) ?></button>
          <span class="tabular-nums queue-counter" id="s2QueueCounter">01 / <?= str_pad((string) count($graduates), 2, '0', STR_PAD_LEFT) ?></span>
          <button type="button" class="btn-outline-sm" id="s2NextBtn" aria-label="Next"><?= $icon('ico-next', 15) ?></button>
        </div>
      </div>
    </div>

    <div id="section2DynamicMount" class="s2-dynamic-mount"></div>
  </div>
</section>

<!-- =========================================================================
     SECTION 2B — CEREMONY RUN-OF-SHOW PROGRAM & VALEDICTORIAN HONOR ROLL
     ========================================================================= -->
<?php if (($branding['show_program_strip'] ?? '1') === '1' && (!empty($timeline) || !empty($valedictorians))): ?>
<section id="section-program" class="stage-section section-program" data-anim-section="program_strip">
  <div class="stage-container">
    <div class="section-header-split">
      <div>
        <span class="monolith-eyebrow">02B &mdash; <?= $e($t('nav.program')) ?></span>
        <h2 class="section-monumental"><?= $e($branding['program_title_' . $lang] ?? '') ?></h2>
        <p class="monolith-lead"><?= $e($branding['program_sub_' . $lang] ?? '') ?></p>
      </div>
    </div>

    <?php if (($branding['show_honor_strip'] ?? '1') === '1' && !empty($valedictorians)): ?>
    <div class="valedictorians-ribbon">
      <?php foreach ($valedictorians as $v):
        $vName = $lang === 'ar' ? ($v['full_name_ar'] ?: $v['full_name_en']) : ($v['full_name_en'] ?: $v['full_name_ar']);
        $vHonor = $lang === 'ar' ? ($v['gpa_honors_ar'] ?: $v['gpa_honors_en']) : ($v['gpa_honors_en'] ?: $v['gpa_honors_ar']);
      ?>
      <article class="valedictorian-card js-valedictorian-jump" data-grad-id="<?= (int) $v['id'] ?>" data-anim-item>
        <img src="<?= $e($url($v['photo_url'])) ?>" alt="<?= $e($vName) ?>" loading="lazy" style="object-position:<?= (int) $v['focal_x'] ?>% <?= (int) $v['focal_y'] ?>%;">
        <div class="valedictorian-meta">
          <small><bdi dir="ltr"><?= $e($v['department_code']) ?></bdi> &bull; <?= $e($t('public.valedictorian_badge')) ?></small>
          <strong><?= $e($vName) ?></strong>
          <span class="muted" style="font-size:0.75rem;"><?= $e($vHonor) ?></span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($timeline)): ?>
    <div class="timeline-cards-grid">
      <?php foreach ($timeline as $tStep):
        $tTitle = $lang === 'ar' ? ($tStep['title_ar'] ?: $tStep['title_en']) : ($tStep['title_en'] ?: $tStep['title_ar']);
        $tSpk   = $lang === 'ar' ? ($tStep['speaker_ar'] ?: $tStep['speaker_en']) : ($tStep['speaker_en'] ?: $tStep['speaker_ar']);
        $tDesc  = $lang === 'ar' ? ($tStep['description_ar'] ?: $tStep['description_en']) : ($tStep['description_en'] ?: $tStep['description_ar']);
      ?>
      <article class="timeline-step-card <?= $tStep['status'] === 'active' ? 'is-active' : '' ?>" data-anim-item>
        <div class="timeline-step-top">
          <span class="timeline-time-pill tabular-nums"><bdi dir="ltr"><?= $e($tStep['time_slot']) ?></bdi></span>
          <span class="badge-pill <?= $tStep['status'] === 'active' ? 'is-gold' : ($tStep['status'] === 'completed' ? 'is-ok' : '') ?>">
            <?= $e(strtoupper($tStep['status'])) ?> &bull; <?= (int) $tStep['duration_mins'] ?>m
          </span>
        </div>
        <strong style="font-size:1.02rem;"><?= $e($tTitle) ?></strong>
        <?php if ($tSpk !== ''): ?>
        <div style="color:var(--gold-300);font-size:0.8rem;font-weight:700;"><?= $e($tSpk) ?></div>
        <?php endif; ?>
        <?php if ($tDesc !== ''): ?>
        <p class="muted" style="margin:0;font-size:0.83rem;"><?= $e($tDesc) ?></p>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- =========================================================================
     SECTION 3 — COLLEGE TRIBUTE, DEAN SPOTLIGHT, FACULTY WALL & MEMORIES
     ========================================================================= -->
<section id="section-faculty" class="stage-section section-faculty" data-anim-section="sec3_tribute">
  <div class="stage-container">
    <div class="section-header-split">
      <div>
        <span class="monolith-eyebrow">03 &mdash; <?= $e($branding['college_' . $lang] ?? '') ?></span>
        <h2 class="section-monumental"><?= $e($branding['sec3_title_' . $lang] ?? '') ?></h2>
      </div>
    </div>

    <?php if ($deanCard !== null):
      $dName  = $lang === 'ar' ? ($deanCard['full_name_ar'] ?: $deanCard['full_name_en']) : ($deanCard['full_name_en'] ?: $deanCard['full_name_ar']);
      $dTitle = $lang === 'ar' ? ($deanCard['academic_title_ar'] ?: $deanCard['academic_title_en']) : ($deanCard['academic_title_en'] ?: $deanCard['academic_title_ar']);
      $dMsg   = $lang === 'ar' ? ($deanCard['message_ar'] ?: $deanCard['message_en']) : ($deanCard['message_en'] ?: $deanCard['message_ar']);
    ?>
    <article class="dean-spotlight-card" data-anim-item>
      <div class="dean-portrait-box">
        <img src="<?= $e($url($deanCard['photo_url'])) ?>" alt="<?= $e($dName) ?>" loading="lazy" style="object-position:<?= (int) $deanCard['focal_x'] ?>% <?= (int) $deanCard['focal_y'] ?>%;">
      </div>
      <div>
        <span class="badge-pill is-gold"><?= $icon('ico-award', 14) ?> <?= $e($dTitle) ?></span>
        <h3 style="margin:0.55rem 0 0.3rem;font-family:var(--font-display);font-size:clamp(1.5rem,2.3vw,2.2rem);"><?= $e($dName) ?></h3>
        <div class="muted"><?= $e($branding['college_' . $lang] ?? '') ?> &bull; <?= $e($branding['university_' . $lang] ?? '') ?></div>
        <blockquote class="tribute-quote"><?= $e($dMsg ?: ($branding['sec3_message_' . $lang] ?? '')) ?></blockquote>
      </div>
    </article>
    <?php endif; ?>

    <div class="faculty-wall-grid" data-anim-section="sec3_faculty">
      <?php foreach ($facultyGrid as $member):
        $mName  = $lang === 'ar' ? ($member['full_name_ar'] ?: $member['full_name_en']) : ($member['full_name_en'] ?: $member['full_name_ar']);
        $mTitle = $lang === 'ar' ? ($member['academic_title_ar'] ?: $member['academic_title_en']) : ($member['academic_title_en'] ?: $member['academic_title_ar']);
        $mDept  = $lang === 'ar' ? ($member['department_ar'] ?: $member['department_en']) : ($member['department_en'] ?: $member['department_ar']);
        $mRole  = $lang === 'ar' ? ($member['role_ar'] ?: $member['role_en']) : ($member['role_en'] ?: $member['role_ar']);
        $mMsg   = $lang === 'ar' ? ($member['message_ar'] ?: $member['message_en']) : ($member['message_en'] ?: $member['message_ar']);
      ?>
      <article class="faculty-card <?= !empty($member['is_featured']) ? 'is-featured' : '' ?>" data-anim-item>
        <div class="faculty-portrait-wrap">
          <img src="<?= $e($url($member['photo_url'])) ?>"
               alt="<?= $e($mName) ?>"
               loading="lazy"
               style="object-position:<?= (int) $member['focal_x'] ?>% <?= (int) $member['focal_y'] ?>%;">
          <?php if (!empty($member['is_featured']) && $mRole !== ''): ?>
          <span class="featured-ribbon"><?= $icon('ico-award', 14) ?> <?= $e($mRole) ?></span>
          <?php endif; ?>
        </div>
        <div class="faculty-body">
          <span class="faculty-title-tag"><?= $e($mTitle) ?></span>
          <h3><?= $e($mName) ?></h3>
          <div class="faculty-dept"><?= $e($mDept) ?></div>
          <p class="faculty-msg"><?= $e($mMsg) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <?php if (($branding['show_memories_wall'] ?? '1') === '1' && !empty($memories)): ?>
    <div class="memories-grid-6" data-anim-section="memories_strip">
      <?php foreach ($memories as $mem):
        $memBadge = $lang === 'ar' ? ($mem['badge_ar'] ?: $mem['badge_en']) : ($mem['badge_en'] ?: $mem['badge_ar']);
        $memTitle = $lang === 'ar' ? ($mem['title_ar'] ?: $mem['title_en']) : ($mem['title_en'] ?: $mem['title_ar']);
        $memStory = $lang === 'ar' ? ($mem['story_ar'] ?: $mem['story_en']) : ($mem['story_en'] ?: $mem['story_ar']);
      ?>
      <article class="memory-milestone-card" data-anim-item>
        <div class="memory-thumb">
          <img src="<?= $e($url($mem['photo_url'])) ?>" alt="<?= $e($memTitle) ?>" loading="lazy">
          <span class="memory-year-tag"><bdi dir="ltr"><?= $e($mem['year_label']) ?></bdi></span>
        </div>
        <div class="memory-body">
          <span class="badge-pill is-gold"><?= $e($memBadge) ?></span>
          <h4><?= $e($memTitle) ?></h4>
          <p class="muted" style="margin:0;font-size:0.84rem;"><?= $e($memStory) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- =========================================================================
     SECTION 4 — POST-GRADUATION CAREER HORIZONS & ACTION ROADMAPS
     ========================================================================= -->
<section id="section-horizons" class="stage-section section-horizons" data-anim-section="sec4_horizons">
  <div class="stage-container">
    <div class="section-header-split">
      <div>
        <span class="monolith-eyebrow">04 &mdash; <?= $e($t('nav.sec4')) ?></span>
        <h2 class="section-monumental"><?= $e($branding['sec4_title_' . $lang] ?? '') ?></h2>
        <p class="monolith-lead"><?= $e($branding['sec4_sub_' . $lang] ?? '') ?></p>
      </div>
    </div>

    <div class="horizons-grid">
      <?php foreach ($horizons as $idx => $h):
        $hTitle = $lang === 'ar' ? ($h['title_ar'] ?: $h['title_en']) : ($h['title_en'] ?: $h['title_ar']);
        $hSub   = $lang === 'ar' ? ($h['subtitle_ar'] ?: $h['subtitle_en']) : ($h['subtitle_en'] ?: $h['subtitle_ar']);
        $hDesc  = $lang === 'ar' ? ($h['description_ar'] ?: $h['description_en']) : ($h['description_en'] ?: $h['description_ar']);
        $hOut   = $lang === 'ar' ? ($h['market_outlook_ar'] ?: $h['market_outlook_en']) : ($h['market_outlook_en'] ?: $h['market_outlook_ar']);
        $hCta   = $lang === 'ar' ? ($h['cta_label_ar'] ?: $h['cta_label_en']) : ($h['cta_label_en'] ?: $h['cta_label_ar']);
      ?>
      <article class="horizon-card" data-horizon-id="<?= (int) $h['id'] ?>" data-anim-item style="--hz-accent:<?= $e($h['accent_color'] ?? '#D4AF37') ?>;">
        <div class="horizon-top">
          <span class="horizon-ico"><?= $icon((string) ($h['icon_key'] ?? 'ico-compass'), 22) ?></span>
          <span class="horizon-num tabular-nums"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <h3><?= $e($hTitle) ?></h3>
        <div class="horizon-sub"><?= $e($hSub) ?></div>
        <p class="horizon-desc"><?= $e($hDesc) ?></p>
        <?php if ($hOut !== ''): ?>
        <div class="badge-pill is-ok" style="width:fit-content;"><?= $e($hOut) ?></div>
        <?php endif; ?>
        <div class="horizon-skills">
          <?php foreach (array_slice($h['skills'] ?? [], 0, 4) as $sk): ?>
          <span class="skill-chip"><?= $e($sk) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="horizon-foot" style="margin-top:0.35rem;">
          <button type="button" class="btn-outline-sm js-open-horizon" data-horizon-id="<?= (int) $h['id'] ?>">
            <?= $e($hCta ?: $t('public.view_roadmap')) ?>
          </button>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Quick Graduate Spotlight Modal -->
<div id="graduateSpotlightModal" class="stage-modal" hidden role="dialog" aria-modal="true">
  <div class="stage-modal-backdrop" id="gradModalBackdrop"></div>
  <div class="stage-modal-dialog">
    <button type="button" class="modal-close-btn" id="gradModalClose" aria-label="Close">&times;</button>
    <div id="gradModalContent"></div>
  </div>
</div>

<!-- Career Horizon Roadmap & Certifications Drawer -->
<aside id="horizonDrawer" class="stage-drawer" hidden>
  <div class="stage-drawer-backdrop" id="horizonDrawerBackdrop"></div>
  <div class="stage-drawer-panel">
    <div class="drawer-head">
      <h3 id="horizonDrawerTitle">—</h3>
      <button type="button" class="btn-ghost-sm" id="horizonDrawerClose">&times;</button>
    </div>
    <div class="drawer-body" id="horizonDrawerBody"></div>
  </div>
</aside>
