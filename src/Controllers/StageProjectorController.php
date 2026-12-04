<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\AnimationRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\GraduateRepository;
use App\Repositories\MemoryMilestoneRepository;
use App\Repositories\Section2BuilderRepository;
use App\Repositories\SiteSettingsRepository;
use App\Repositories\StageSceneRepository;
use App\Repositories\StageSyncRepository;
use App\Repositories\TimelineRepository;
use App\Services\StageBroadcastService;

/**
 * Dedicated Dual-Screen Auditorium Projector (`/stage`) & Operator Deck (`/stage-controller`).
 * Zero login wall on localhost — opens instantaneously during live ceremony operation.
 */
final class StageProjectorController
{
    private View $view;
    private SiteSettingsRepository $siteRepo;
    private DepartmentRepository $deptRepo;
    private GraduateRepository $gradRepo;
    private FacultyRepository $facultyRepo;
    private Section2BuilderRepository $s2Repo;
    private MemoryMilestoneRepository $memoryRepo;
    private TimelineRepository $timelineRepo;
    private StageSceneRepository $sceneRepo;
    private StageSyncRepository $stageRepo;
    private StageBroadcastService $bcast;
    private AnimationRepository $animRepo;

    public function __construct(
        View $view,
        SiteSettingsRepository $siteRepo,
        DepartmentRepository $deptRepo,
        GraduateRepository $gradRepo,
        FacultyRepository $facultyRepo,
        Section2BuilderRepository $s2Repo,
        MemoryMilestoneRepository $memoryRepo,
        TimelineRepository $timelineRepo,
        StageSceneRepository $sceneRepo,
        StageSyncRepository $stageRepo,
        StageBroadcastService $bcast,
        AnimationRepository $animRepo
    ) {
        $this->view = $view;
        $this->siteRepo = $siteRepo;
        $this->deptRepo = $deptRepo;
        $this->gradRepo = $gradRepo;
        $this->facultyRepo = $facultyRepo;
        $this->s2Repo = $s2Repo;
        $this->memoryRepo = $memoryRepo;
        $this->timelineRepo = $timelineRepo;
        $this->sceneRepo = $sceneRepo;
        $this->stageRepo = $stageRepo;
        $this->bcast = $bcast;
        $this->animRepo = $animRepo;
    }

    public function display(): Response
    {
        $branding = $this->siteRepo->getMergedBranding();
        $view = $this->view->withBranding($branding);
        $html = $view->render('stage/display', [
            'pageTitle'      => ($branding['brand_mark'] ?? '12/DEC') . ' — 4K Auditorium Projector',
            'stagePayload'   => $this->bcast->currentHydratedPayload(),
            'graduates'      => $this->gradRepo->allOrdered(true),
            'valedictorians' => $this->gradRepo->valedictorians(),
            'departments'    => $this->deptRepo->asCodeMap(true),
            'faculty'        => $this->facultyRepo->allOrdered(true),
            'memories'       => $this->memoryRepo->allOrdered(true),
            'section2Blocks' => $this->s2Repo->allBlocks(true),
            'section2Fields' => $this->s2Repo->allCustomFields(true),
            'section2Style'  => $this->siteRepo->getSection2Style(),
            'animConfigs'    => $this->animRepo->allConfigs(),
        ]);
        return Response::html($html, 200, true);
    }

    public function controller(): Response
    {
        $branding = $this->siteRepo->getMergedBranding();
        $view = $this->view->withBranding($branding);
        $html = $view->render('stage/controller', [
            'pageTitle'    => ($branding['brand_mark'] ?? '12/DEC') . ' — Live Stage Operator Deck',
            'graduates'    => $this->gradRepo->allOrdered(true),
            'departments'  => $this->deptRepo->allOrdered(true),
            'scenes'       => $this->sceneRepo->allOrdered(),
            'timeline'     => $this->timelineRepo->allOrdered(true),
            'stagePayload' => $this->bcast->currentHydratedPayload(),
            'animPresets'  => $this->animRepo->presets(),
        ]);
        return Response::html($html, 200, true);
    }

    public function apiState(): Response
    {
        return Response::json(['ok' => true] + $this->bcast->currentHydratedPayload());
    }

    public function apiStream(Request $request): never
    {
        $rev = max(0, (int) $request->query('rev', 0));
        $this->bcast->streamSse($rev, 18);
        exit;
    }

    public function apiCommand(Request $request): Response
    {
        $cmd = Validator::cleanSlug($request->input('command', ''), 36);
        $effect = Validator::cleanSlug($request->input('entrance_effect', 'spotlight_zoom'), 64) ?: 'spotlight_zoom';
        $allowedModes = ['standby', 'countdown', 'spotlight', 'valedictorian', 'mosaic', 'faculty', 'memories', 'paused'];

        if ($cmd === 'next') {
            $payload = $this->bcast->stepQueue(1, $effect);
        } elseif ($cmd === 'prev') {
            $payload = $this->bcast->stepQueue(-1, $effect);
        } elseif ($cmd === 'jump') {
            $gradId = (int) $request->input('graduate_id', 0);
            $ordered = $this->gradRepo->allOrdered(true);
            $idx = 0;
            foreach ($ordered as $i => $g) {
                if ($g['id'] === $gradId) {
                    $idx = $i;
                    break;
                }
            }
            $this->stageRepo->updateState([
                'mode'               => 'spotlight',
                'active_graduate_id' => $gradId > 0 ? $gradId : null,
                'active_order_index' => $idx,
                'reveal_step'        => 3,
                'entrance_effect'    => $effect,
            ]);
            $payload = $this->bcast->currentHydratedPayload();
        } elseif ($cmd === 'scene') {
            $sceneKey = Validator::cleanString($request->input('scene_key', ''), 64);
            $payload = $this->bcast->applyScene($sceneKey) ?? $this->bcast->currentHydratedPayload();
        } elseif (in_array($cmd, $allowedModes, true)) {
            $patch = [
                'mode'            => $cmd,
                'entrance_effect' => $effect,
            ];
            if ($request->input('countdown_minutes') !== null) {
                $patch['countdown_minutes'] = Validator::clampInt($request->input('countdown_minutes'), 1, 180, 15);
            }
            $this->stageRepo->updateState($patch);
            $payload = $this->bcast->currentHydratedPayload();
        } elseif ($cmd === 'reveal') {
            $cur = $this->stageRepo->getState();
            $nextStep = $cur['reveal_step'] >= 3 ? 1 : ($cur['reveal_step'] + 1);
            $this->stageRepo->updateState([
                'mode'            => 'spotlight',
                'reveal_step'     => $nextStep,
                'entrance_effect' => $effect,
            ]);
            $payload = $this->bcast->currentHydratedPayload();
        } elseif ($cmd === 'celebrate') {
            $this->stageRepo->updateState([
                'particles_enabled'   => true,
                'trigger_celebration' => true,
            ]);
            $payload = $this->bcast->currentHydratedPayload();
        } elseif ($cmd === 'banner') {
            $this->stageRepo->updateState([
                'banner_text_ar'    => Validator::cleanString($request->input('banner_text_ar', ''), 240),
                'banner_text_en'    => Validator::cleanString($request->input('banner_text_en', ''), 240),
                'ticker_text_ar'    => Validator::cleanString($request->input('ticker_text_ar', ''), 260),
                'ticker_text_en'    => Validator::cleanString($request->input('ticker_text_en', ''), 260),
                'show_ticker'       => !empty($request->input('show_ticker', true)),
                'show_standby_logo' => !empty($request->input('show_standby_logo', true)),
                'particles_enabled' => !empty($request->input('particles_enabled', true)),
                'palette_override'  => Validator::cleanSlug($request->input('palette_override', ''), 40),
            ]);
            $payload = $this->bcast->currentHydratedPayload();
        } else {
            return Response::json(['ok' => false, 'error' => 'unknown_stage_command'], 422);
        }

        return Response::json(['ok' => true] + $payload);
    }
}
