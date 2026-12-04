<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\AnalyticsOverviewRepository;
use App\Repositories\AnimationRepository;
use App\Repositories\CareerHorizonRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\GraduateRepository;
use App\Repositories\MemoryMilestoneRepository;
use App\Repositories\Section2BuilderRepository;
use App\Repositories\SiteSettingsRepository;
use App\Repositories\StageSceneRepository;
use App\Repositories\TimelineRepository;
use App\Services\MediaUploadService;
use App\Services\MosaicSimulatorService;

/**
 * Zero-Login Localhost Executive Stage Studio CMS Controller.
 */
final class AdminDashboardController
{
    private View $view;
    private SiteSettingsRepository $siteRepo;
    private DepartmentRepository $deptRepo;
    private GraduateRepository $gradRepo;
    private Section2BuilderRepository $s2Repo;
    private FacultyRepository $facultyRepo;
    private CareerHorizonRepository $careerRepo;
    private TimelineRepository $timelineRepo;
    private MemoryMilestoneRepository $memoryRepo;
    private StageSceneRepository $sceneRepo;
    private AnimationRepository $animRepo;
    private AnalyticsOverviewRepository $analyticsRepo;
    private MediaUploadService $mediaSvc;
    private MosaicSimulatorService $mosaicSim;
    private string $rootDir;
    private array $ceremonyPresets;

    public function __construct(
        View $view,
        SiteSettingsRepository $siteRepo,
        DepartmentRepository $deptRepo,
        GraduateRepository $gradRepo,
        Section2BuilderRepository $s2Repo,
        FacultyRepository $facultyRepo,
        CareerHorizonRepository $careerRepo,
        TimelineRepository $timelineRepo,
        MemoryMilestoneRepository $memoryRepo,
        StageSceneRepository $sceneRepo,
        AnimationRepository $animRepo,
        AnalyticsOverviewRepository $analyticsRepo,
        MediaUploadService $mediaSvc,
        MosaicSimulatorService $mosaicSim,
        string $rootDir,
        array $ceremonyPresets = []
    ) {
        $this->view = $view;
        $this->siteRepo = $siteRepo;
        $this->deptRepo = $deptRepo;
        $this->gradRepo = $gradRepo;
        $this->s2Repo = $s2Repo;
        $this->facultyRepo = $facultyRepo;
        $this->careerRepo = $careerRepo;
        $this->timelineRepo = $timelineRepo;
        $this->memoryRepo = $memoryRepo;
        $this->sceneRepo = $sceneRepo;
        $this->animRepo = $animRepo;
        $this->analyticsRepo = $analyticsRepo;
        $this->mediaSvc = $mediaSvc;
        $this->mosaicSim = $mosaicSim;
        $this->rootDir = rtrim($rootDir, '/\\');
        $this->ceremonyPresets = $ceremonyPresets;
    }

    public function dashboard(): Response
    {
        $branding = $this->siteRepo->getMergedBranding();
        $view = $this->view->withBranding($branding);

        $layoutFile = $this->rootDir . '/public/assets/data/section2-layout-presets.json';
        $paletteFile = $this->rootDir . '/public/assets/data/theme-palettes.json';

        $layoutPresets = is_file($layoutFile) ? (json_decode((string) file_get_contents($layoutFile), true) ?: []) : [];
        $themePalettes = is_file($paletteFile) ? (json_decode((string) file_get_contents($paletteFile), true) ?: []) : [];

        $html = $view->render('admin/dashboard', [
            'pageTitle'        => ($branding['brand_mark'] ?? '12/DEC') . ' — Localhost Stage Studio v2',
            'siteSettings'     => $this->siteRepo->allSettings(),
            'kpis'             => $this->analyticsRepo->buildStudioOverview(),
            'themePalettes'    => $themePalettes,
            'departments'      => $this->deptRepo->allOrdered(false),
            'graduates'        => $this->gradRepo->allOrdered(false),
            'section2Blocks'   => $this->s2Repo->allBlocks(false),
            'section2Fields'   => $this->s2Repo->allCustomFields(false),
            'section2Style'    => $this->siteRepo->getSection2Style(),
            'layoutPresets'    => $layoutPresets,
            'blockTypes'       => $this->ceremonyPresets['block_types'] ?? [],
            'stageModes'       => $this->ceremonyPresets['stage_modes'] ?? [],
            'faculty'          => $this->facultyRepo->allOrdered(false),
            'horizons'         => $this->careerRepo->allOrdered(false),
            'timeline'         => $this->timelineRepo->allOrdered(false),
            'memories'         => $this->memoryRepo->allOrdered(false),
            'scenes'           => $this->sceneRepo->allOrdered(),
            'animConfigs'      => $this->animRepo->allConfigs(),
            'animPresets'      => $this->animRepo->presets(),
            'mediaLibrary'     => $this->mediaSvc->listLibrary(),
        ]);

        return Response::html($html, 200, true);
    }

    public function apiOverview(): Response
    {
        return Response::json([
            'ok'   => true,
            'kpis' => $this->analyticsRepo->buildStudioOverview(),
        ]);
    }

    public function apiSaveSiteSettings(Request $request): Response
    {
        $in = $request->allInput();
        $allowedTextKeys = [
            'brand_mark', 'class_year', 'active_palette', 'color_mode',
            'university_ar', 'university_en', 'college_ar', 'college_en',
            'ceremony_title_ar', 'ceremony_title_en', 'ceremony_date_ar', 'ceremony_date_en',
            'ceremony_iso_dt', 'venue_ar', 'venue_en', 'dean_name_ar', 'dean_name_en',
            'loader_headline_ar', 'loader_headline_en', 'hero_badge_ar', 'hero_badge_en',
            'sec1_title_ar', 'sec1_title_en', 'sec1_sub_ar', 'sec1_sub_en',
            'sec2_title_ar', 'sec2_title_en', 'sec2_sub_ar', 'sec2_sub_en',
            'program_title_ar', 'program_title_en', 'program_sub_ar', 'program_sub_en',
            'sec3_title_ar', 'sec3_title_en', 'sec3_message_ar', 'sec3_message_en',
            'sec4_title_ar', 'sec4_title_en', 'sec4_sub_ar', 'sec4_sub_en',
            'footer_title_ar', 'footer_title_en', 'footer_cta_ar', 'footer_cta_en',
            'project3_url', 'standby_logo_url',
        ];

        $toSave = [];
        foreach ($allowedTextKeys as $key) {
            if (array_key_exists($key, $in)) {
                $toSave[$key] = str_ends_with($key, '_url')
                    ? Validator::safeUrl($in[$key], '')
                    : Validator::cleanString($in[$key], 900);
            }
        }

        foreach (['mobile_blocker_enabled', 'show_program_strip', 'show_memories_wall', 'show_honor_strip'] as $boolKey) {
            if (array_key_exists($boolKey, $in)) {
                $toSave[$boolKey] = !empty($in[$boolKey]) ? '1' : '0';
            }
        }

        if (array_key_exists('mosaic_min_tile_w', $in)) {
            $toSave['mosaic_min_tile_w'] = (string) Validator::clampInt($in['mosaic_min_tile_w'], 120, 420, 195);
        }
        if (array_key_exists('mosaic_min_tile_h', $in)) {
            $toSave['mosaic_min_tile_h'] = (string) Validator::clampInt($in['mosaic_min_tile_h'], 140, 520, 240);
        }
        if (array_key_exists('mosaic_gutter', $in)) {
            $toSave['mosaic_gutter'] = (string) Validator::clampInt($in['mosaic_gutter'], 6, 44, 16);
        }
        if (array_key_exists('mosaic_aspect_ratio', $in)) {
            $toSave['mosaic_aspect_ratio'] = number_format(Validator::clampFloat($in['mosaic_aspect_ratio'], 0.55, 1.50, 0.80), 2, '.', '');
        }
        if (array_key_exists('mosaic_batch_size', $in)) {
            $toSave['mosaic_batch_size'] = (string) Validator::clampInt($in['mosaic_batch_size'], 4, 60, 12);
        }

        if (!empty($toSave)) {
            $this->siteRepo->saveMany($toSave);
        }

        return Response::json([
            'ok'       => true,
            'settings' => $this->siteRepo->allSettings(),
            'kpis'     => $this->analyticsRepo->buildStudioOverview(),
        ]);
    }

    public function apiSimulateMosaic(Request $request): Response
    {
        $count = Validator::clampInt($request->input('count', 48), 1, 1000, 48);
        $cfg = [
            'min_tile_width'  => Validator::clampInt($request->input('min_tile_w', 195), 120, 420, 195),
            'min_tile_height' => Validator::clampInt($request->input('min_tile_h', 240), 140, 520, 240),
            'gutter'          => Validator::clampInt($request->input('gutter', 16), 6, 44, 16),
            'aspect_ratio'    => Validator::clampFloat($request->input('aspect_ratio', 0.80), 0.55, 1.50, 0.80),
        ];
        $profiles = $this->ceremonyPresets['screen_profiles'] ?? [];
        return Response::json([
            'ok'          => true,
            'simulations' => $this->mosaicSim->simulateProfiles($count, $cfg, $profiles),
        ]);
    }
}
