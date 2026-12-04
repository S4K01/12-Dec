<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\DeviceDetector;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\AnimationRepository;
use App\Repositories\CareerHorizonRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\GraduateRepository;
use App\Repositories\MemoryMilestoneRepository;
use App\Repositories\Section2BuilderRepository;
use App\Repositories\SiteSettingsRepository;
use App\Repositories\TimelineRepository;
use App\Services\StageBroadcastService;

final class PublicShowcaseController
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
    private AnimationRepository $animRepo;
    private StageBroadcastService $stageBcast;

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
        AnimationRepository $animRepo,
        StageBroadcastService $stageBcast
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
        $this->animRepo = $animRepo;
        $this->stageBcast = $stageBcast;
    }

    public function home(Request $request): Response
    {
        $blockerOn = $this->siteRepo->isMobileBlockerEnabled();
        if (DeviceDetector::shouldBlockMobile($request, $blockerOn)) {
            return $this->mobileBlocked($request);
        }

        $branding = $this->siteRepo->getMergedBranding();
        $view = $this->view->withBranding($branding);
        $lang = $request->query('lang') === 'en' ? 'en' : 'ar';

        $graduates = $this->gradRepo->allOrdered(true);
        $valedictorians = $this->gradRepo->valedictorians();
        $departments = $this->deptRepo->allOrdered(true);
        $deptMap = $this->deptRepo->asCodeMap(true);
        $blocks = $this->s2Repo->allBlocks(true);
        $customFields = $this->s2Repo->allCustomFields(true);
        $faculty = $this->facultyRepo->allOrdered(true);
        $horizons = $this->careerRepo->allOrdered(true);
        $timeline = $this->timelineRepo->allOrdered(true);
        $memories = $this->memoryRepo->allOrdered(true);
        $animConfigs = $this->animRepo->allConfigs();
        $mosaicConfig = $this->siteRepo->getMosaicConfig();
        $sec2Style = $this->siteRepo->getSection2Style();

        $html = $view->render('public/showcase', [
            'pageTitle'            => ($branding['brand_mark'] ?? '12/DEC') . ' — ' . ($branding['ceremony_title_' . $lang] ?? $branding['ceremony_title_ar'] ?? 'Stage Showcase'),
            'graduates'            => $graduates,
            'valedictorians'       => $valedictorians,
            'departments'          => $departments,
            'departmentMap'        => $deptMap,
            'section2Blocks'       => $blocks,
            'section2Fields'       => $customFields,
            'section2Style'        => $sec2Style,
            'mosaicConfig'         => $mosaicConfig,
            'faculty'              => $faculty,
            'horizons'             => $horizons,
            'timeline'             => $timeline,
            'memories'             => $memories,
            'animConfigs'          => $animConfigs,
            'mobileBlockerEnabled' => $blockerOn,
            'stagePayload'         => $this->stageBcast->currentHydratedPayload(),
        ], 'public');

        return Response::html($html, 200);
    }

    public function mobileBlocked(Request $request): Response
    {
        $branding = $this->siteRepo->getMergedBranding();
        $view = $this->view->withBranding($branding);
        return Response::html($view->render('public/mobile_blocker', [
            'pageTitle' => ($branding['brand_mark'] ?? '12/DEC') . ' — Big Screen Experience',
        ]), 200);
    }

    public function apiShowcaseData(): Response
    {
        return Response::json([
            'ok'                     => true,
            'edition'                => 'v2-localhost-offline',
            'branding'               => $this->siteRepo->getMergedBranding(),
            'mobile_blocker_enabled' => $this->siteRepo->isMobileBlockerEnabled(),
            'departments'            => $this->deptRepo->allOrdered(true),
            'mosaic'                 => $this->siteRepo->getMosaicConfig(),
            'section2_style'         => $this->siteRepo->getSection2Style(),
            'section2_blocks'        => $this->s2Repo->allBlocks(true),
            'section2_fields'        => $this->s2Repo->allCustomFields(true),
            'graduates'              => $this->gradRepo->allOrdered(true),
            'valedictorians'         => $this->gradRepo->valedictorians(),
            'faculty'                => $this->facultyRepo->allOrdered(true),
            'horizons'               => $this->careerRepo->allOrdered(true),
            'timeline'               => $this->timelineRepo->allOrdered(true),
            'memories'               => $this->memoryRepo->allOrdered(true),
            'animations'             => $this->animRepo->allConfigs(),
        ]);
    }

    public function apiGraduatesBatch(Request $request): Response
    {
        $all = $this->gradRepo->allOrdered(true);
        $offset = max(0, (int) $request->query('offset', 0));
        $limit = max(1, min(100, (int) $request->query('limit', 12)));
        $slice = array_slice($all, $offset, $limit);
        return Response::json([
            'ok'        => true,
            'total'     => count($all),
            'offset'    => $offset,
            'remaining' => max(0, count($all) - ($offset + count($slice))),
            'items'     => $slice,
        ]);
    }
}
