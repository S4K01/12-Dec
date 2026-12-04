<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\GraduateRepository;
use App\Services\RosterImportExportService;

final class GraduateAdminController
{
    private GraduateRepository $repo;
    private RosterImportExportService $roster;

    public function __construct(GraduateRepository $repo, RosterImportExportService $roster)
    {
        $this->repo = $repo;
        $this->roster = $roster;
    }

    public function list(Request $request): Response
    {
        $q = Validator::cleanString($request->query('q', ''), 120);
        $dept = Validator::cleanCode($request->query('department', ''), 24);
        $honorsOnly = $request->query('honors') === '1';
        return Response::json([
            'ok'    => true,
            'items' => $this->repo->searchFiltered($q, $dept, $honorsOnly),
        ]);
    }

    public function save(Request $request): Response
    {
        $in = $request->allInput();
        $nameAr = Validator::cleanString($in['full_name_ar'] ?? '', 180);
        $nameEn = Validator::cleanString($in['full_name_en'] ?? '', 180);
        if ($nameAr === '' && $nameEn === '') {
            return Response::json(['ok' => false, 'error' => 'name_required'], 422);
        }

        $achievements = isset($in['achievements_csv'])
            ? Validator::csvToArray($in['achievements_csv'])
            : Validator::safeJsonArray($in['achievements'] ?? []);
        $techStack = isset($in['tech_stack_csv'])
            ? Validator::csvToArray($in['tech_stack_csv'])
            : Validator::safeJsonArray($in['tech_stack'] ?? []);
        $gallery = isset($in['gallery_csv'])
            ? Validator::csvToArray($in['gallery_csv'], true)
            : Validator::safeJsonArray($in['gallery_photos'] ?? []);

        $savedId = $this->repo->save([
            'id'                 => (int) ($in['id'] ?? 0),
            'stage_number'       => Validator::cleanString($in['stage_number'] ?? '', 24),
            'full_name_ar'       => $nameAr !== '' ? $nameAr : $nameEn,
            'full_name_en'       => $nameEn !== '' ? $nameEn : $nameAr,
            'nickname_ar'        => Validator::cleanString($in['nickname_ar'] ?? '', 100),
            'nickname_en'        => Validator::cleanString($in['nickname_en'] ?? '', 100),
            'department_code'    => Validator::cleanCode($in['department_code'] ?? 'MIS', 24) ?: 'MIS',
            'specialization_ar'  => Validator::cleanString($in['specialization_ar'] ?? '', 180),
            'specialization_en'  => Validator::cleanString($in['specialization_en'] ?? '', 180),
            'gpa_value'          => $in['gpa_value'] ?? null,
            'gpa_honors_ar'      => Validator::cleanString($in['gpa_honors_ar'] ?? '', 140),
            'gpa_honors_en'      => Validator::cleanString($in['gpa_honors_en'] ?? '', 140),
            'project_title_ar'   => Validator::cleanString($in['project_title_ar'] ?? '', 220),
            'project_title_en'   => Validator::cleanString($in['project_title_en'] ?? '', 220),
            'project_summary_ar' => Validator::cleanString($in['project_summary_ar'] ?? '', 1200),
            'project_summary_en' => Validator::cleanString($in['project_summary_en'] ?? '', 1200),
            'tech_stack'         => $techStack,
            'quote_ar'           => Validator::cleanString($in['quote_ar'] ?? '', 600),
            'quote_en'           => Validator::cleanString($in['quote_en'] ?? '', 600),
            'dedication_ar'      => Validator::cleanString($in['dedication_ar'] ?? '', 240),
            'dedication_en'      => Validator::cleanString($in['dedication_en'] ?? '', 240),
            'achievements'       => $achievements,
            'custom_fields'      => Validator::safeJsonArray($in['custom_fields'] ?? []),
            'photo_url'          => Validator::safeUrl($in['photo_url'] ?? '', '/assets/demo/grad_01.svg'),
            'focal_x'            => Validator::clampInt($in['focal_x'] ?? 50, 0, 100, 50),
            'focal_y'            => Validator::clampInt($in['focal_y'] ?? 30, 0, 100, 30),
            'gallery_photos'     => $gallery,
            'is_valedictorian'   => !empty($in['is_valedictorian']),
            'is_featured'        => !empty($in['is_featured']),
            'is_visible'         => array_key_exists('is_visible', $in) ? !empty($in['is_visible']) : true,
        ]);

        return Response::json([
            'ok'       => true,
            'id'       => $savedId,
            'graduate' => $this->repo->findById($savedId),
        ]);
    }

    public function reorder(Request $request): Response
    {
        $updated = $this->repo->reorder((array) $request->input('ordered_ids', []));
        return Response::json(['ok' => true, 'updated' => $updated]);
    }

    public function updatePhoto(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $url = Validator::safeUrl($request->input('photo_url', ''), '');
        if ($id <= 0 || $url === '') {
            return Response::json(['ok' => false, 'error' => 'invalid_photo_payload'], 422);
        }
        $this->repo->updatePhoto(
            $id,
            $url,
            Validator::clampInt($request->input('focal_x', 50), 0, 100, 50),
            Validator::clampInt($request->input('focal_y', 30), 0, 100, 30)
        );
        return Response::json(['ok' => true, 'graduate' => $this->repo->findById($id)]);
    }

    public function toggleFlags(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $updated = $this->repo->toggleFlags($id, $request->allInput());
        if ($updated === null) {
            return Response::json(['ok' => false, 'error' => 'not_found'], 404);
        }
        return Response::json(['ok' => true, 'graduate' => $updated]);
    }

    public function bulkImport(Request $request): Response
    {
        $raw = (string) $request->input('raw_text', '');
        $fmt = strtolower((string) $request->input('format', 'csv'));
        $res = $this->roster->importGraduatesText($raw, $fmt === 'json' ? 'json' : 'csv');
        if (!$res['ok']) {
            return Response::json($res, 422);
        }
        return Response::json($res + ['items' => $this->repo->allOrdered(false)]);
    }

    public function exportCsv(): Response
    {
        return Response::download(
            $this->roster->exportGraduatesCsv(),
            '12dec_graduates_roster_' . date('Ymd_His') . '.csv',
            'text/csv; charset=UTF-8'
        );
    }

    public function delete(array $params): Response
    {
        $this->repo->delete((int) ($params['id'] ?? 0));
        return Response::json(['ok' => true]);
    }
}
