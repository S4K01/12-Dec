<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\MemoryMilestoneRepository;
use App\Repositories\StageSceneRepository;
use App\Repositories\TimelineRepository;

/**
 * Manages Ceremony Run-of-Show Timeline, Class Memories & Saved Stage Scenes.
 */
final class CeremonyProgramAdminController
{
    private TimelineRepository $timelineRepo;
    private MemoryMilestoneRepository $memoryRepo;
    private StageSceneRepository $sceneRepo;

    public function __construct(
        TimelineRepository $timelineRepo,
        MemoryMilestoneRepository $memoryRepo,
        StageSceneRepository $sceneRepo
    ) {
        $this->timelineRepo = $timelineRepo;
        $this->memoryRepo = $memoryRepo;
        $this->sceneRepo = $sceneRepo;
    }

    public function listAll(): Response
    {
        return Response::json([
            'ok'       => true,
            'timeline' => $this->timelineRepo->allOrdered(false),
            'memories' => $this->memoryRepo->allOrdered(false),
            'scenes'   => $this->sceneRepo->allOrdered(),
        ]);
    }

    public function saveTimeline(Request $request): Response
    {
        $in = $request->allInput();
        $titleAr = Validator::cleanString($in['title_ar'] ?? '', 180);
        $titleEn = Validator::cleanString($in['title_en'] ?? '', 180);
        if ($titleAr === '' && $titleEn === '') {
            return Response::json(['ok' => false, 'error' => 'title_required'], 422);
        }

        $id = $this->timelineRepo->save([
            'id'              => (int) ($in['id'] ?? 0),
            'time_slot'       => Validator::cleanString($in['time_slot'] ?? '18:00', 40) ?: '18:00',
            'duration_mins'   => Validator::clampInt($in['duration_mins'] ?? 15, 1, 240, 15),
            'title_ar'        => $titleAr !== '' ? $titleAr : $titleEn,
            'title_en'        => $titleEn !== '' ? $titleEn : $titleAr,
            'speaker_ar'      => Validator::cleanString($in['speaker_ar'] ?? '', 160),
            'speaker_en'      => Validator::cleanString($in['speaker_en'] ?? '', 160),
            'description_ar'  => Validator::cleanString($in['description_ar'] ?? '', 320),
            'description_en'  => Validator::cleanString($in['description_en'] ?? '', 320),
            'stage_mode_hint' => Validator::cleanSlug($in['stage_mode_hint'] ?? 'standby', 32) ?: 'standby',
            'status'          => Validator::cleanSlug($in['status'] ?? 'upcoming', 20) ?: 'upcoming',
            'is_visible'      => array_key_exists('is_visible', $in) ? !empty($in['is_visible']) : true,
        ]);

        return Response::json(['ok' => true, 'id' => $id, 'items' => $this->timelineRepo->allOrdered(false)]);
    }

    public function reorderTimeline(Request $request): Response
    {
        $this->timelineRepo->reorder((array) $request->input('ordered_ids', []));
        return Response::json(['ok' => true, 'items' => $this->timelineRepo->allOrdered(false)]);
    }

    public function deleteTimeline(array $params): Response
    {
        $this->timelineRepo->delete((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true, 'items' => $this->timelineRepo->allOrdered(false)]);
    }

    public function saveMemory(Request $request): Response
    {
        $in = $request->allInput();
        $titleAr = Validator::cleanString($in['title_ar'] ?? '', 180);
        $titleEn = Validator::cleanString($in['title_en'] ?? '', 180);
        if ($titleAr === '' && $titleEn === '') {
            return Response::json(['ok' => false, 'error' => 'title_required'], 422);
        }

        $id = $this->memoryRepo->save([
            'id'           => (int) ($in['id'] ?? 0),
            'year_label'   => Validator::cleanString($in['year_label'] ?? '2026', 32) ?: '2026',
            'badge_ar'     => Validator::cleanString($in['badge_ar'] ?? '', 100),
            'badge_en'     => Validator::cleanString($in['badge_en'] ?? '', 100),
            'title_ar'     => $titleAr !== '' ? $titleAr : $titleEn,
            'title_en'     => $titleEn !== '' ? $titleEn : $titleAr,
            'story_ar'     => Validator::cleanString($in['story_ar'] ?? '', 800),
            'story_en'     => Validator::cleanString($in['story_en'] ?? '', 800),
            'photo_url'    => Validator::safeUrl($in['photo_url'] ?? '', '/assets/demo/grad_01.svg'),
            'accent_color' => Validator::cleanHex($in['accent_color'] ?? '#D4AF37', '#D4AF37'),
            'is_visible'   => array_key_exists('is_visible', $in) ? !empty($in['is_visible']) : true,
        ]);

        return Response::json(['ok' => true, 'id' => $id, 'items' => $this->memoryRepo->allOrdered(false)]);
    }

    public function deleteMemory(array $params): Response
    {
        $this->memoryRepo->delete((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true, 'items' => $this->memoryRepo->allOrdered(false)]);
    }

    public function saveScene(Request $request): Response
    {
        $in = $request->allInput();
        $nameAr = Validator::cleanString($in['name_ar'] ?? '', 140);
        $nameEn = Validator::cleanString($in['name_en'] ?? '', 140);
        if ($nameAr === '' && $nameEn === '') {
            return Response::json(['ok' => false, 'error' => 'scene_name_required'], 422);
        }

        $id = $this->sceneRepo->save([
            'id'              => (int) ($in['id'] ?? 0),
            'scene_key'       => Validator::cleanSlug($in['scene_key'] ?? $nameEn, 48),
            'name_ar'         => $nameAr !== '' ? $nameAr : $nameEn,
            'name_en'         => $nameEn !== '' ? $nameEn : $nameAr,
            'target_mode'     => Validator::cleanSlug($in['target_mode'] ?? 'standby', 32) ?: 'standby',
            'entrance_effect' => Validator::cleanSlug($in['entrance_effect'] ?? 'spotlight_zoom', 64) ?: 'spotlight_zoom',
            'banner_ar'       => Validator::cleanString($in['banner_ar'] ?? '', 220),
            'banner_en'       => Validator::cleanString($in['banner_en'] ?? '', 220),
            'ticker_ar'       => Validator::cleanString($in['ticker_ar'] ?? '', 240),
            'ticker_en'       => Validator::cleanString($in['ticker_en'] ?? '', 240),
            'gold_particles'  => array_key_exists('gold_particles', $in) ? !empty($in['gold_particles']) : true,
        ]);

        return Response::json(['ok' => true, 'id' => $id, 'items' => $this->sceneRepo->allOrdered()]);
    }

    public function deleteScene(array $params): Response
    {
        $this->sceneRepo->delete((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true, 'items' => $this->sceneRepo->allOrdered()]);
    }
}
