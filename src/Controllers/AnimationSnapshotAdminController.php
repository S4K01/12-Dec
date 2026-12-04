<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\AnalyticsOverviewRepository;
use App\Repositories\AnimationRepository;
use App\Repositories\GraduateRepository;
use App\Services\SnapshotService;

final class AnimationSnapshotAdminController
{
    private AnimationRepository $animRepo;
    private SnapshotService $snapshotSvc;
    private GraduateRepository $gradRepo;
    private AnalyticsOverviewRepository $analyticsRepo;
    private string $rootDir;

    public function __construct(
        AnimationRepository $animRepo,
        SnapshotService $snapshotSvc,
        GraduateRepository $gradRepo,
        AnalyticsOverviewRepository $analyticsRepo,
        string $rootDir
    ) {
        $this->animRepo = $animRepo;
        $this->snapshotSvc = $snapshotSvc;
        $this->gradRepo = $gradRepo;
        $this->analyticsRepo = $analyticsRepo;
        $this->rootDir = rtrim($rootDir, '/\\');
    }

    public function listAnimations(): Response
    {
        return Response::json([
            'ok'      => true,
            'configs' => $this->animRepo->allConfigs(),
            'presets' => $this->animRepo->presets(),
        ]);
    }

    public function saveAnimation(Request $request): Response
    {
        $key = Validator::cleanSlug($request->input('section_key', ''), 64);
        if ($key === '') {
            return Response::json(['ok' => false, 'error' => 'missing_section_key'], 422);
        }
        $this->animRepo->saveConfig($key, $request->allInput());
        return Response::json(['ok' => true, 'configs' => $this->animRepo->allConfigs()]);
    }

    public function exportSnapshot(): Response
    {
        $snap = $this->snapshotSvc->exportSnapshot();
        $json = (string) json_encode($snap, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return Response::download($json, '12dec_stage_v2_snapshot_' . date('Ymd_His') . '.json');
    }

    public function restoreSnapshot(Request $request): Response
    {
        $payload = $request->input('snapshot');
        if (is_string($payload)) {
            $payload = json_decode($payload, true);
        }
        if (!is_array($payload)) {
            return Response::json(['ok' => false, 'error' => 'invalid_json_snapshot'], 422);
        }
        $res = $this->snapshotSvc->restoreSnapshot($payload);
        return Response::json($res, $res['ok'] ? 200 : 422);
    }

    public function purgeDemo(Request $request): Response
    {
        $phrase = strtoupper(trim((string) $request->input('confirm_phrase', '')));
        if ($phrase !== 'PURGE DEMO') {
            return Response::json(['ok' => false, 'error' => 'type_PURGE_DEMO_to_confirm'], 422);
        }
        $deleted = $this->gradRepo->purgeDemoData();
        return Response::json([
            'ok'      => true,
            'deleted' => $deleted,
            'kpis'    => $this->analyticsRepo->buildStudioOverview(),
        ]);
    }
}
