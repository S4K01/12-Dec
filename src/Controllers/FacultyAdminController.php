<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\FacultyRepository;

final class FacultyAdminController
{
    private FacultyRepository $repo;

    public function __construct(FacultyRepository $repo)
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
        $nameAr = Validator::cleanString($in['full_name_ar'] ?? '', 180);
        $nameEn = Validator::cleanString($in['full_name_en'] ?? '', 180);
        if ($nameAr === '' && $nameEn === '') {
            return Response::json(['ok' => false, 'error' => 'name_required'], 422);
        }

        $id = $this->repo->save([
            'id'                => (int) ($in['id'] ?? 0),
            'full_name_ar'      => $nameAr !== '' ? $nameAr : $nameEn,
            'full_name_en'      => $nameEn !== '' ? $nameEn : $nameAr,
            'academic_title_ar' => Validator::cleanString($in['academic_title_ar'] ?? '', 150),
            'academic_title_en' => Validator::cleanString($in['academic_title_en'] ?? '', 150),
            'department_ar'     => Validator::cleanString($in['department_ar'] ?? '', 160),
            'department_en'     => Validator::cleanString($in['department_en'] ?? '', 160),
            'role_ar'           => Validator::cleanString($in['role_ar'] ?? '', 140),
            'role_en'           => Validator::cleanString($in['role_en'] ?? '', 140),
            'message_ar'        => Validator::cleanString($in['message_ar'] ?? '', 1200),
            'message_en'        => Validator::cleanString($in['message_en'] ?? '', 1200),
            'photo_url'         => Validator::safeUrl($in['photo_url'] ?? '', '/assets/demo/prof_01.svg'),
            'focal_x'           => Validator::clampInt($in['focal_x'] ?? 50, 0, 100, 50),
            'focal_y'           => Validator::clampInt($in['focal_y'] ?? 28, 0, 100, 28),
            'is_dean_highlight' => !empty($in['is_dean_highlight']),
            'is_featured'       => !empty($in['is_featured']),
            'is_visible'        => array_key_exists('is_visible', $in) ? !empty($in['is_visible']) : true,
        ]);

        return Response::json(['ok' => true, 'id' => $id, 'items' => $this->repo->allOrdered(false)]);
    }

    public function reorder(Request $request): Response
    {
        $this->repo->reorder((array) $request->input('ordered_ids', []));
        return Response::json(['ok' => true, 'items' => $this->repo->allOrdered(false)]);
    }

    public function updatePhoto(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $url = Validator::safeUrl($request->input('photo_url', ''), '');
        if ($id <= 0 || $url === '') {
            return Response::json(['ok' => false, 'error' => 'invalid_photo'], 422);
        }
        $this->repo->updatePhoto(
            $id,
            $url,
            Validator::clampInt($request->input('focal_x', 50), 0, 100, 50),
            Validator::clampInt($request->input('focal_y', 28), 0, 100, 28)
        );
        return Response::json(['ok' => true, 'member' => $this->repo->findById($id)]);
    }

    public function delete(array $params): Response
    {
        $this->repo->delete((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true, 'items' => $this->repo->allOrdered(false)]);
    }
}
