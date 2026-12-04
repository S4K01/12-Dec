<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\DepartmentRepository;

final class DepartmentAdminController
{
    private DepartmentRepository $repo;

    public function __construct(DepartmentRepository $repo)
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
        $code = Validator::cleanCode($in['code'] ?? '', 24);
        $nameAr = Validator::cleanString($in['name_ar'] ?? '', 160);
        $nameEn = Validator::cleanString($in['name_en'] ?? '', 160);
        if ($code === '' || ($nameAr === '' && $nameEn === '')) {
            return Response::json(['ok' => false, 'error' => 'code_and_name_required'], 422);
        }

        $id = $this->repo->save([
            'id'           => (int) ($in['id'] ?? 0),
            'code'         => $code,
            'name_ar'      => $nameAr !== '' ? $nameAr : $nameEn,
            'name_en'      => $nameEn !== '' ? $nameEn : $nameAr,
            'head_name_ar' => Validator::cleanString($in['head_name_ar'] ?? '', 160),
            'head_name_en' => Validator::cleanString($in['head_name_en'] ?? '', 160),
            'accent_color' => Validator::cleanHex($in['accent_color'] ?? '#D4AF37', '#D4AF37'),
            'icon_key'     => Validator::cleanSlug($in['icon_key'] ?? 'ico-layers', 48) ?: 'ico-layers',
            'is_visible'   => array_key_exists('is_visible', $in) ? !empty($in['is_visible']) : true,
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
