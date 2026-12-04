<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\Section2BuilderRepository;
use App\Repositories\SiteSettingsRepository;

final class Section2BuilderController
{
    private Section2BuilderRepository $repo;
    private SiteSettingsRepository $siteRepo;

    public function __construct(Section2BuilderRepository $repo, SiteSettingsRepository $siteRepo)
    {
        $this->repo = $repo;
        $this->siteRepo = $siteRepo;
    }

    public function list(): Response
    {
        return Response::json([
            'ok'     => true,
            'style'  => $this->siteRepo->getSection2Style(),
            'blocks' => $this->repo->allBlocks(false),
            'fields' => $this->repo->allCustomFields(false),
        ]);
    }

    public function saveStyle(Request $request): Response
    {
        $in = $request->allInput();
        $allowedLayouts = ['spiral_3d', 'stage_spotlight', 'editorial_split', 'royal_podium', 'timeline_carousel', 'cinematic_grid'];
        $layout = in_array($in['layout'] ?? '', $allowedLayouts, true) ? (string) $in['layout'] : 'spiral_3d';

        $this->siteRepo->saveMany([
            'sec2_layout'         => $layout,
            'sec2_bg_color'       => Validator::cleanHex($in['bg_color'] ?? '#0B0E17', '#0B0E17'),
            'sec2_accent_color'   => Validator::cleanHex($in['accent_color'] ?? '#D4AF37', '#D4AF37'),
            'sec2_text_scale'     => number_format(Validator::clampFloat($in['text_scale'] ?? 1.0, 0.8, 1.4, 1.0), 2, '.', ''),
            'sec2_visible_photos' => (string) Validator::clampInt($in['visible_photos'] ?? 3, 1, 6, 3),
            'sec2_transition_ms'  => (string) Validator::clampInt($in['transition_ms'] ?? 750, 200, 2200, 750),
        ]);

        return Response::json(['ok' => true, 'style' => $this->siteRepo->getSection2Style()]);
    }

    public function saveBlock(Request $request): Response
    {
        $in = $request->allInput();
        $id = $this->repo->saveBlock([
            'id'               => (int) ($in['id'] ?? 0),
            'block_key'        => Validator::cleanSlug($in['block_key'] ?? '', 64),
            'block_type'       => Validator::cleanSlug($in['block_type'] ?? 'custom_text_block', 48) ?: 'custom_text_block',
            'title_ar'         => Validator::cleanString($in['title_ar'] ?? '', 160),
            'title_en'         => Validator::cleanString($in['title_en'] ?? '', 160),
            'is_visible'       => !empty($in['is_visible']),
            'animation_preset' => Validator::cleanSlug($in['animation_preset'] ?? 'monolith_rise', 64) ?: 'monolith_rise',
            'span_cols'        => Validator::clampInt($in['span_cols'] ?? 2, 1, 2, 2),
            'config'           => Validator::safeJsonArray($in['config'] ?? []),
        ]);

        return Response::json(['ok' => true, 'id' => $id, 'blocks' => $this->repo->allBlocks(false)]);
    }

    public function reorderBlocks(Request $request): Response
    {
        $this->repo->reorderBlocks((array) $request->input('ordered_ids', []));
        return Response::json(['ok' => true, 'blocks' => $this->repo->allBlocks(false)]);
    }

    public function deleteBlock(array $params): Response
    {
        $this->repo->deleteBlock((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true, 'blocks' => $this->repo->allBlocks(false)]);
    }

    public function saveField(Request $request): Response
    {
        $in = $request->allInput();
        $labelAr = Validator::cleanString($in['label_ar'] ?? '', 140);
        $labelEn = Validator::cleanString($in['label_en'] ?? '', 140);
        if ($labelAr === '' && $labelEn === '') {
            return Response::json(['ok' => false, 'error' => 'label_required'], 422);
        }
        $id = $this->repo->saveCustomField([
            'id'         => (int) ($in['id'] ?? 0),
            'field_key'  => Validator::cleanSlug($in['field_key'] ?? $labelEn, 64),
            'label_ar'   => $labelAr !== '' ? $labelAr : $labelEn,
            'label_en'   => $labelEn !== '' ? $labelEn : $labelAr,
            'field_type' => (string) ($in['field_type'] ?? 'text'),
            'is_visible' => array_key_exists('is_visible', $in) ? !empty($in['is_visible']) : true,
        ]);
        return Response::json(['ok' => true, 'id' => $id, 'fields' => $this->repo->allCustomFields(false)]);
    }

    public function deleteField(array $params): Response
    {
        $this->repo->deleteCustomField((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true, 'fields' => $this->repo->allCustomFields(false)]);
    }
}
