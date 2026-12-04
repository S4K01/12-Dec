<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Validator;
use App\Repositories\DepartmentRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\GraduateRepository;

/**
 * Frictionless Localhost Roster Bulk Importer & CSV/JSON Exporter.
 * Lets organizers paste CSV lines (`stage_number,full_name_ar,full_name_en,department_code,specialization_ar,project_title_ar,gpa_honors_ar`)
 * or JSON arrays directly inside the Admin Studio to populate real cohorts in seconds.
 */
final class RosterImportExportService
{
    private GraduateRepository $gradRepo;
    private FacultyRepository $facultyRepo;
    private DepartmentRepository $deptRepo;

    public function __construct(
        GraduateRepository $gradRepo,
        FacultyRepository $facultyRepo,
        DepartmentRepository $deptRepo
    ) {
        $this->gradRepo = $gradRepo;
        $this->facultyRepo = $facultyRepo;
        $this->deptRepo = $deptRepo;
    }

    public function importGraduatesText(string $rawText, string $format = 'csv'): array
    {
        $trimmed = trim($rawText);
        if ($trimmed === '') {
            return ['ok' => false, 'error' => 'empty_import_payload'];
        }

        $knownDepts = array_keys($this->deptRepo->asCodeMap(false));
        $defaultDept = $knownDepts[0] ?? 'MIS';
        $imported = 0;

        if ($format === 'json' || str_starts_with($trimmed, '[')) {
            $decoded = json_decode($trimmed, true);
            if (!is_array($decoded)) {
                return ['ok' => false, 'error' => 'invalid_json_array'];
            }
            foreach ($decoded as $idx => $row) {
                if (!is_array($row)) {
                    continue;
                }
                $nameAr = Validator::cleanString($row['full_name_ar'] ?? ($row['name_ar'] ?? ''), 180);
                $nameEn = Validator::cleanString($row['full_name_en'] ?? ($row['name_en'] ?? ''), 180);
                if ($nameAr === '' && $nameEn === '') {
                    continue;
                }
                $dept = Validator::cleanCode($row['department_code'] ?? $defaultDept, 24) ?: $defaultDept;
                $demoIdx = (($idx % 48) + 1);
                $this->gradRepo->save([
                    'stage_number'       => Validator::cleanString($row['stage_number'] ?? '', 24),
                    'full_name_ar'       => $nameAr !== '' ? $nameAr : $nameEn,
                    'full_name_en'       => $nameEn !== '' ? $nameEn : $nameAr,
                    'nickname_ar'        => Validator::cleanString($row['nickname_ar'] ?? '', 100),
                    'nickname_en'        => Validator::cleanString($row['nickname_en'] ?? '', 100),
                    'department_code'    => $dept,
                    'specialization_ar'  => Validator::cleanString($row['specialization_ar'] ?? '', 180),
                    'specialization_en'  => Validator::cleanString($row['specialization_en'] ?? '', 180),
                    'gpa_honors_ar'      => Validator::cleanString($row['gpa_honors_ar'] ?? '', 140),
                    'gpa_honors_en'      => Validator::cleanString($row['gpa_honors_en'] ?? '', 140),
                    'project_title_ar'   => Validator::cleanString($row['project_title_ar'] ?? '', 220),
                    'project_title_en'   => Validator::cleanString($row['project_title_en'] ?? '', 220),
                    'photo_url'          => Validator::safeUrl($row['photo_url'] ?? '', sprintf('/assets/demo/grad_%02d.svg', $demoIdx)),
                    'is_visible'         => true,
                ]);
                $imported++;
            }
            return ['ok' => true, 'imported' => $imported];
        }

        // CSV line parser (skips header line automatically if detected)
        $lines = preg_split('/\r?\n/', $trimmed) ?: [];
        foreach ($lines as $idx => $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $cols = str_getcsv($line);
            if ($idx === 0 && isset($cols[0]) && stripos($cols[0], 'stage') !== false) {
                continue;
            }
            if (count($cols) === 1) {
                $name = Validator::cleanString($cols[0], 180);
                if ($name === '') {
                    continue;
                }
                $demoIdx = (($imported % 48) + 1);
                $this->gradRepo->save([
                    'full_name_ar'    => $name,
                    'full_name_en'    => $name,
                    'department_code' => $defaultDept,
                    'photo_url'       => sprintf('/assets/demo/grad_%02d.svg', $demoIdx),
                    'is_visible'      => true,
                ]);
                $imported++;
                continue;
            }

            $stageNum = Validator::cleanString($cols[0] ?? '', 24);
            $nameAr   = Validator::cleanString($cols[1] ?? '', 180);
            $nameEn   = Validator::cleanString($cols[2] ?? '', 180);
            $dept     = Validator::cleanCode($cols[3] ?? $defaultDept, 24) ?: $defaultDept;
            $specAr   = Validator::cleanString($cols[4] ?? '', 180);
            $projAr   = Validator::cleanString($cols[5] ?? '', 220);
            $gpaAr    = Validator::cleanString($cols[6] ?? '', 140);
            $photo    = Validator::safeUrl($cols[7] ?? '', sprintf('/assets/demo/grad_%02d.svg', ($imported % 48) + 1));

            if ($nameAr === '' && $nameEn === '') {
                continue;
            }
            $this->gradRepo->save([
                'stage_number'      => $stageNum,
                'full_name_ar'      => $nameAr !== '' ? $nameAr : $nameEn,
                'full_name_en'      => $nameEn !== '' ? $nameEn : $nameAr,
                'department_code'   => $dept,
                'specialization_ar' => $specAr,
                'specialization_en' => $specAr,
                'project_title_ar'  => $projAr,
                'project_title_en'  => $projAr,
                'gpa_honors_ar'     => $gpaAr,
                'gpa_honors_en'     => $gpaAr,
                'photo_url'         => $photo,
                'is_visible'        => true,
            ]);
            $imported++;
        }

        return ['ok' => true, 'imported' => $imported];
    }

    public function exportGraduatesCsv(): string
    {
        $rows = $this->gradRepo->allOrdered(false);
        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF"); // UTF-8 BOM for clean Arabic Excel opening
        fputcsv($fh, [
            'stage_number', 'full_name_ar', 'full_name_en', 'department_code',
            'specialization_ar', 'project_title_ar', 'gpa_honors_ar', 'photo_url',
        ]);
        foreach ($rows as $r) {
            fputcsv($fh, [
                $r['stage_number'],
                $r['full_name_ar'],
                $r['full_name_en'],
                $r['department_code'],
                $r['specialization_ar'],
                $r['project_title_ar'],
                $r['gpa_honors_ar'],
                $r['photo_url'],
            ]);
        }
        rewind($fh);
        $csv = (string) stream_get_contents($fh);
        fclose($fh);
        return $csv;
    }
}
