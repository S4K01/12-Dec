<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\GraduateRepository;
use App\Repositories\StageSceneRepository;
use App\Repositories\StageSyncRepository;

/**
 * Dual-Screen Auditorium Live Sync Service (SSE + Hydrated State + Scene Launcher).
 */
final class StageBroadcastService
{
    private StageSyncRepository $stageRepo;
    private GraduateRepository $gradRepo;
    private StageSceneRepository $sceneRepo;

    public function __construct(
        StageSyncRepository $stageRepo,
        GraduateRepository $gradRepo,
        StageSceneRepository $sceneRepo
    ) {
        $this->stageRepo = $stageRepo;
        $this->gradRepo = $gradRepo;
        $this->sceneRepo = $sceneRepo;
    }

    public function currentHydratedPayload(): array
    {
        $state = $this->stageRepo->getState();
        $ordered = $this->gradRepo->allOrdered(true);
        $total = count($ordered);
        $activeGrad = null;
        $resolvedIdx = 0;

        if ($total > 0) {
            foreach ($ordered as $idx => $g) {
                if ($state['active_graduate_id'] !== null && $g['id'] === $state['active_graduate_id']) {
                    $activeGrad = $g;
                    $resolvedIdx = $idx;
                    break;
                }
            }
            if ($activeGrad === null) {
                $resolvedIdx = min($total - 1, max(0, $state['active_order_index']));
                $activeGrad = $ordered[$resolvedIdx];
            }
        }

        $prevGrad = ($total > 0 && isset($ordered[$resolvedIdx - 1])) ? $ordered[$resolvedIdx - 1] : null;
        $nextGrad = ($total > 0 && isset($ordered[$resolvedIdx + 1])) ? $ordered[$resolvedIdx + 1] : null;

        return [
            'state'           => $state,
            'active_graduate' => $activeGrad,
            'queue_index'     => $resolvedIdx,
            'queue_total'     => $total,
            'prev_graduate'   => $prevGrad ? [
                'id'           => $prevGrad['id'],
                'stage_number' => $prevGrad['stage_number'],
                'full_name_ar' => $prevGrad['full_name_ar'],
                'full_name_en' => $prevGrad['full_name_en'],
            ] : null,
            'next_graduate'   => $nextGrad ? [
                'id'           => $nextGrad['id'],
                'stage_number' => $nextGrad['stage_number'],
                'full_name_ar' => $nextGrad['full_name_ar'],
                'full_name_en' => $nextGrad['full_name_en'],
            ] : null,
        ];
    }

    public function stepQueue(int $delta, string $effect = 'spotlight_zoom'): array
    {
        $ordered = $this->gradRepo->allOrdered(true);
        $total = count($ordered);
        if ($total === 0) {
            return $this->currentHydratedPayload();
        }
        $cur = $this->currentHydratedPayload();
        $nextIdx = ($cur['queue_index'] + $delta + $total) % $total;
        $target = $ordered[$nextIdx];

        $this->stageRepo->updateState([
            'mode'               => 'spotlight',
            'active_graduate_id' => $target['id'],
            'active_order_index' => $nextIdx,
            'reveal_step'        => 3,
            'entrance_effect'    => $effect,
        ]);
        return $this->currentHydratedPayload();
    }

    public function applyScene(string|int $sceneKeyOrId): ?array
    {
        $scene = $this->sceneRepo->findByKeyOrId($sceneKeyOrId);
        if ($scene === null) {
            return null;
        }
        $patch = [
            'mode'              => $scene['target_mode'],
            'entrance_effect'   => $scene['entrance_effect'],
            'particles_enabled' => $scene['gold_particles'],
        ];
        if ($scene['banner_ar'] !== '') {
            $patch['banner_text_ar'] = $scene['banner_ar'];
        }
        if ($scene['banner_en'] !== '') {
            $patch['banner_text_en'] = $scene['banner_en'];
        }
        if ($scene['ticker_ar'] !== '' || $scene['ticker_en'] !== '') {
            $patch['ticker_text_ar'] = $scene['ticker_ar'];
            $patch['ticker_text_en'] = $scene['ticker_en'];
            $patch['show_ticker'] = true;
        }
        $this->stageRepo->updateState($patch);
        return $this->currentHydratedPayload();
    }

    public function streamSse(int $lastRevision = 0, int $maxSeconds = 18): void
    {
        if (!headers_sent()) {
            header('Content-Type: text/event-stream; charset=UTF-8');
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('X-Accel-Buffering: no');
            header('Connection: keep-alive');
        }
        @ini_set('output_buffering', 'off');
        @ini_set('zlib.output_compression', '0');

        $start = time();
        $sentRev = $lastRevision;
        while ((time() - $start) < $maxSeconds && !connection_aborted()) {
            $payload = $this->currentHydratedPayload();
            $rev = (int) ($payload['state']['revision'] ?? 0);
            if ($rev !== $sentRev) {
                $sentRev = $rev;
                echo "event: stage_state\n";
                echo 'data: ' . json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n\n";
                @ob_flush();
                @flush();
            } else {
                echo ": keepalive\n\n";
                @ob_flush();
                @flush();
            }
            usleep(550000);
        }
    }
}
