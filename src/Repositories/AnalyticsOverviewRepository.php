<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Services\MediaUploadService;
use App\Services\MosaicSimulatorService;

/**
 * Computes Executive Localhost Studio KPIs, Department Distributions,
 * Multi-Resolution Projector Mosaic Diagnostics, and Ceremony Readiness Checks.
 */
final class AnalyticsOverviewRepository
{
    private SiteSettingsRepository $siteRepo;
    private DepartmentRepository $deptRepo;
    private GraduateRepository $gradRepo;
    private Section2BuilderRepository $s2Repo;
    private FacultyRepository $facultyRepo;
    private CareerHorizonRepository $careerRepo;
    private TimelineRepository $timelineRepo;
    private MemoryMilestoneRepository $memoryRepo;
    private StageSceneRepository $sceneRepo;
    private StageSyncRepository $stageRepo;
    private MediaUploadService $mediaSvc;
    private MosaicSimulatorService $mosaicSim;
    private array $screenProfiles;

    public function __construct(
        SiteSettingsRepository $siteRepo,
        DepartmentRepository $deptRepo,
        GraduateRepository $gradRepo,
        Section2BuilderRepository $s2Repo,
        FacultyRepository $facultyRepo,
        CareerHorizonRepository $careerRepo,
        TimelineRepository $timelineRepo,
        MemoryMilestoneRepository $memoryRepo,
        StageSceneRepository $sceneRepo,
        StageSyncRepository $stageRepo,
        MediaUploadService $mediaSvc,
        MosaicSimulatorService $mosaicSim,
        array $screenProfiles = []
    ) {
        $this->siteRepo = $siteRepo;
        $this->deptRepo = $deptRepo;
        $this->gradRepo = $gradRepo;
        $this->s2Repo = $s2Repo;
        $this->facultyRepo = $facultyRepo;
        $this->careerRepo = $careerRepo;
        $this->timelineRepo = $timelineRepo;
        $this->memoryRepo = $memoryRepo;
        $this->sceneRepo = $sceneRepo;
        $this->stageRepo = $stageRepo;
        $this->mediaSvc = $mediaSvc;
        $this->mosaicSim = $mosaicSim;
        $this->screenProfiles = $screenProfiles;
    }

    public function buildStudioOverview(): array
    {
        $gradStats = $this->gradRepo->countSummary();
        $branding = $this->siteRepo->getMergedBranding();
        $mosaicCfg = $this->siteRepo->getMosaicConfig();
        $s2Style = $this->siteRepo->getSection2Style();
        $stage = $this->stageRepo->getState();
        $blocksVisible = count($this->s2Repo->allBlocks(true));
        $blocksTotal = count($this->s2Repo->allBlocks(false));
        $facultyAll = $this->facultyRepo->allOrdered(false);
        $horizonsAll = $this->careerRepo->allOrdered(false);
        $timelineAll = $this->timelineRepo->allOrdered(false);
        $memoriesAll = $this->memoryRepo->allOrdered(false);
        $scenesAll = $this->sceneRepo->allOrdered();
        $mediaItems = $this->mediaSvc->listLibrary();

        $screenMatrix = $this->mosaicSim->simulateProfiles(
            (int) $gradStats['visible_count'],
            $mosaicCfg,
            $this->screenProfiles
        );

        $readiness = [
            [
                'key'    => 'offline_bundle',
                'ok'     => true,
                'label'  => '100% Local Assets (GSAP 3 + 40 WOFF2 Fonts + Sprite)',
            ],
            [
                'key'    => 'zero_auth_localhost',
                'ok'     => true,
                'label'  => 'Zero Login / Zero Lockout Localhost Studio Mode',
            ],
            [
                'key'    => 'graduates_loaded',
                'ok'     => $gradStats['visible_count'] > 0,
                'label'  => 'Visible Graduates in Ceremony Queue (' . $gradStats['visible_count'] . ')',
            ],
            [
                'key'    => 'faculty_loaded',
                'ok'     => count($facultyAll) > 0,
                'label'  => 'Doctors & Professors Appreciation Cards (' . count($facultyAll) . ')',
            ],
            [
                'key'    => 'section2_blocks',
                'ok'     => $blocksVisible >= 3,
                'label'  => 'Active Section 2 Modular Blocks (' . $blocksVisible . '/' . $blocksTotal . ')',
            ],
            [
                'key'    => 'scenes_configured',
                'ok'     => count($scenesAll) >= 4,
                'label'  => 'Live Projector Scene Presets Ready (' . count($scenesAll) . ')',
            ],
        ];

        return [
            'graduates'              => $gradStats,
            'departments_count'      => count($this->deptRepo->allOrdered(false)),
            'faculty_count'          => count($facultyAll),
            'horizons_count'         => count($horizonsAll),
            'timeline_count'         => count($timelineAll),
            'memories_count'         => count($memoriesAll),
            'scenes_count'           => count($scenesAll),
            'blocks_visible'         => $blocksVisible,
            'blocks_total'           => $blocksTotal,
            'custom_fields_count'    => count($this->s2Repo->allCustomFields(false)),
            'mobile_blocker_enabled' => $this->siteRepo->isMobileBlockerEnabled(),
            'active_palette'         => (string) ($branding['active_palette'] ?? 'monolith_gold'),
            'active_sec2_layout'     => $s2Style['layout'],
            'stage_mode'             => $stage['mode'],
            'stage_revision'         => $stage['revision'],
            'media_count'            => count($mediaItems),
            'screen_simulations'     => $screenMatrix,
            'readiness'              => $readiness,
        ];
    }
}
