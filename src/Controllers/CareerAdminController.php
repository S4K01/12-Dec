<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\CareerHorizonRepository;

final class CareerAdminController
{
    private CareerHorizonRepository $repo;

    public function __construct(CareerHorizonRepository $repo)
    {
        $this->repo = $repo;
    }

    public function list(): Response
    {
        return Response::json(['ok' => true, 'items' => $this->repo->allOrdered(false)]);
    }

    public function save(Request $request): Response
    {
        $in = $request->allInput();
        $titleAr = Validator::cleanString($in['title_ar'] ?? '', 160);
        $titleEn = Validator::cleanString($in['title_en'] ?? '', 160);
        if ($titleAr === '' && $titleEn === '') {
            return Response::json(['ok' => false, 'error' => 'title_required'], 422);
        }

        $skills = isset($in['skills_csv'])
            ? Validator::csvToArray($in['skills_csv'])
            : Validator::safeJsonArray($in['skills'] ?? []);
        $certs = isset($in['certifications_csv'])
            ? Validator::csvToArray($in['certifications_csv'])
            : Validator::safeJsonArray($in['certifications'] ?? []);
        $steps = isset($in['roadmap_lines'])
            ? Validator::linesToArray($in['roadmap_lines'])
            : Validator::safeJsonArray($in['roadmap_steps'] ?? []);

        $id = $this->repo->save([
            'id'                => (int) ($in['id'] ?? 0),
            'slug'              => Validator::cleanSlug($in['slug'] ?? $titleEn, 64),
            'icon_key'          => Validator::cleanSlug($in['icon_key'] ?? 'ico-compass', 48) ?: 'ico-compass',
            'title_ar'          => $titleAr !== '' ? $titleAr : $titleEn,
            'title_en'          => $titleEn !== '' ? $titleEn : $titleAr,
            'subtitle_ar'       => Validator::cleanString($in['subtitle_ar'] ?? '', 200),
            'subtitle_en'       => Validator::cleanString($in['subtitle_en'] ?? '', 200),
            'description_ar'    => Validator::cleanString($in['description_ar'] ?? '', 1200),
            'description_en'    => Validator::cleanString($in['description_en'] ?? '', 1200),
            'market_outlook_ar' => Validator::cleanString($in['market_outlook_ar'] ?? '', 160),
            'market_outlook_en' => Validator::cleanString($in['market_outlook_en'] ?? '', 160),
            'skills'            => $skills,
            'certifications'    => $certs,
            'roadmap_steps'     => $steps,
            'cta_label_ar'      => Validator::cleanString($in['cta_label_ar'] ?? '', 120),
            'cta_label_en'      => Validator::cleanString($in['cta_label_en'] ?? '', 120),
            'cta_url'           => Validator::safeUrl($in['cta_url'] ?? '#project-3-archive', '#project-3-archive'),
            'accent_color'      => Validator::cleanHex($in['accent_color'] ?? '#D4AF37', '#D4AF37'),
            'is_visible'        => array_key_exists('is_visible', $in) ? !empty($in['is_visible']) : true,
        ]);

        return Response::json(['ok' => true, 'id' => $id, 'items' => $this->repo->allOrdered(false)]);
    }

    public function reorder(Request $request): Response
    {
        $this->repo->reorder((array) $request->input('ordered_ids', []));
        return Response::json(['ok' => true, 'items' => $this->repo->allOrdered(false)]);
    }

    public function delete(array $params): Response
    {
        $this->repo->delete((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true, 'items' => $this->repo->allOrdered(false)]);
    }
}
