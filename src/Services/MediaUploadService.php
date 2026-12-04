<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\FacultyRepository;
use App\Repositories\GraduateRepository;

/**
 * Local Offline Media Upload, Cropped Portrait Exporter & Static Folder Auto-Matcher.
 */
final class MediaUploadService
{
    private string $uploadsDir;
    private string $demoDir;
    private GraduateRepository $gradRepo;
    private FacultyRepository $facultyRepo;

    public function __construct(
        string $uploadsDir,
        string $demoDir,
        GraduateRepository $gradRepo,
        FacultyRepository $facultyRepo
    ) {
        $this->uploadsDir = rtrim($uploadsDir, '/\\');
        $this->demoDir = rtrim($demoDir, '/\\');
        $this->gradRepo = $gradRepo;
        $this->facultyRepo = $facultyRepo;

        foreach ([$this->uploadsDir, $this->uploadsDir . '/students', $this->uploadsDir . '/faculty'] as $d) {
            if (!is_dir($d)) {
                @mkdir($d, 0775, true);
            }
        }
    }

    public function handleUpload(array $file, string $prefix = 'media', string $subFolder = ''): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'upload_error'];
        }
        if ((int) ($file['size'] ?? 0) > 25 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'file_too_large_max_25mb'];
        }
        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_file($tmp)) {
            return ['ok' => false, 'error' => 'missing_tmp_file'];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmp);
        $extMap = [
            'image/jpeg'    => 'jpg',
            'image/png'     => 'png',
            'image/webp'    => 'webp',
            'image/svg+xml' => 'svg',
        ];
        if (!isset($extMap[$mime])) {
            return ['ok' => false, 'error' => 'unsupported_mime_' . $mime];
        }

        $safeSub = in_array($subFolder, ['students', 'faculty'], true) ? $subFolder : '';
        $targetDir = $safeSub !== '' ? ($this->uploadsDir . '/' . $safeSub) : $this->uploadsDir;
        $webPrefix = $safeSub !== '' ? ('/assets/uploads/' . $safeSub . '/') : '/assets/uploads/';

        $safePrefix = preg_replace('/[^a-z0-9_\-]/i', '', $prefix) ?: 'media';
        $ext = $extMap[$mime];
        $filename = sprintf('%s_%s_%s.%s', $safePrefix, date('Ymd_His'), bin2hex(random_bytes(4)), $ext);
        $dest = $targetDir . DIRECTORY_SEPARATOR . $filename;

        if ($ext === 'svg') {
            $raw = (string) file_get_contents($tmp);
            if (preg_match('/<script\b|on[a-z]+\s*=/i', $raw) === 1) {
                return ['ok' => false, 'error' => 'unsafe_svg_content'];
            }
            if (file_put_contents($dest, $raw) === false) {
                return ['ok' => false, 'error' => 'save_failed'];
            }
        } elseif (!move_uploaded_file($tmp, $dest)) {
            if (!copy($tmp, $dest)) {
                return ['ok' => false, 'error' => 'save_failed'];
            }
        }

        return [
            'ok'       => true,
            'name'     => $filename,
            'filename' => $filename,
            'url'      => $webPrefix . $filename,
            'mime'     => $mime,
            'size'     => (int) filesize($dest),
        ];
    }

    public function handleBase64DataUrl(string $dataUrl, string $prefix = 'crop'): array
    {
        if (preg_match('#^data:image/(png|jpeg|webp);base64,(.+)$#s', trim($dataUrl), $m) !== 1) {
            return ['ok' => false, 'error' => 'invalid_data_url'];
        }
        $raw = base64_decode($m[2], true);
        if ($raw === false || strlen($raw) < 64 || strlen($raw) > 16 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'invalid_image_bytes'];
        }
        $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
        $safePrefix = preg_replace('/[^a-z0-9_\-]/i', '', $prefix) ?: 'crop';
        $filename = sprintf('%s_%s_%s.%s', $safePrefix, date('Ymd_His'), bin2hex(random_bytes(4)), $ext);
        $dest = $this->uploadsDir . DIRECTORY_SEPARATOR . $filename;
        if (file_put_contents($dest, $raw) === false) {
            return ['ok' => false, 'error' => 'write_failed'];
        }
        return [
            'ok'       => true,
            'name'     => $filename,
            'filename' => $filename,
            'url'      => '/assets/uploads/' . $filename,
            'size'     => strlen($raw),
        ];
    }

    public function listLibrary(): array
    {
        $items = [];
        $sources = [
            [$this->uploadsDir, '/assets/uploads/', 'uploaded'],
            [$this->uploadsDir . '/students', '/assets/uploads/students/', 'uploaded_students'],
            [$this->uploadsDir . '/faculty', '/assets/uploads/faculty/', 'uploaded_faculty'],
            [$this->demoDir, '/assets/demo/', 'demo'],
        ];

        foreach ($sources as [$dir, $webPrefix, $sourceTag]) {
            if (!is_dir($dir)) {
                continue;
            }
            $files = scandir($dir) ?: [];
            foreach ($files as $f) {
                if ($f === '.' || $f === '..' || str_starts_with($f, '.')) {
                    continue;
                }
                $abs = $dir . DIRECTORY_SEPARATOR . $f;
                if (!is_file($abs)) {
                    continue;
                }
                $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                    continue;
                }
                $relDelete = ($sourceTag === 'uploaded_students')
                    ? ('students/' . $f)
                    : (($sourceTag === 'uploaded_faculty') ? ('faculty/' . $f) : $f);

                $items[] = [
                    'name'       => $f,
                    'filename'   => $relDelete,
                    'url'        => $webPrefix . $f,
                    'source'     => str_starts_with($sourceTag, 'uploaded') ? 'uploaded' : 'demo',
                    'bucket'     => $sourceTag,
                    'size'       => (int) filesize($abs),
                    'mtime'      => date('Y-m-d H:i', (int) filemtime($abs)),
                ];
            }
        }
        usort($items, static fn(array $a, array $b): int => strcmp($b['source'] . $b['mtime'], $a['source'] . $a['mtime']));
        return $items;
    }

    public function deleteUploaded(string $relFilename): bool
    {
        $clean = ltrim(str_replace('\\', '/', trim($relFilename)), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            return false;
        }
        $parts = explode('/', $clean);
        if (count($parts) === 2 && in_array($parts[0], ['students', 'faculty'], true)) {
            $target = $this->uploadsDir . '/' . $parts[0] . '/' . basename($parts[1]);
        } elseif (count($parts) === 1) {
            $target = $this->uploadsDir . '/' . basename($parts[0]);
        } else {
            return false;
        }
        return is_file($target) && @unlink($target);
    }

    /**
     * Scans `public/assets/uploads/students/` & `public/assets/uploads/faculty/`
     * and auto-binds static files (e.g. `001.jpg`, `002.png`, `prof_01.jpg`) to MySQL rows.
     */
    public function syncStaticFolders(bool $apply = true, int $focalX = 50, int $focalY = 30): array
    {
        $studentMap = $this->indexFolder($this->uploadsDir . '/students', '/assets/uploads/students');
        $facultyMap = $this->indexFolder($this->uploadsDir . '/faculty', '/assets/uploads/faculty');

        $matchedStudents = [];
        foreach ($this->gradRepo->allOrdered(false) as $g) {
            $candidates = array_filter([
                strtolower((string) ($g['stage_number'] ?? '')),
                (string) ((int) ($g['stage_number'] ?? 0)),
                (string) ((int) ($g['display_order'] ?? 0)),
                (string) ((int) ($g['id'] ?? 0)),
                'grad_' . str_pad((string) ((int) ($g['display_order'] ?? 0)), 2, '0', STR_PAD_LEFT),
            ], static fn(string $k): bool => $k !== '' && $k !== '0');

            foreach ($candidates as $key) {
                if (isset($studentMap[$key])) {
                    $url = $studentMap[$key];
                    if ($apply) {
                        $this->gradRepo->updatePhoto((int) $g['id'], $url, $focalX, $focalY);
                    }
                    $matchedStudents[] = [
                        'id'           => (int) $g['id'],
                        'stage_number' => $g['stage_number'],
                        'name'         => $g['full_name_en'] ?: $g['full_name_ar'],
                        'url'          => $url,
                    ];
                    break;
                }
            }
        }

        $matchedFaculty = [];
        foreach ($this->facultyRepo->allOrdered(false) as $m) {
            $candidates = array_filter([
                (string) ((int) ($m['display_order'] ?? 0)),
                str_pad((string) ((int) ($m['display_order'] ?? 0)), 2, '0', STR_PAD_LEFT),
                (string) ((int) ($m['id'] ?? 0)),
                'prof_' . str_pad((string) ((int) ($m['display_order'] ?? 0)), 2, '0', STR_PAD_LEFT),
            ], static fn(string $k): bool => $k !== '' && $k !== '0');

            foreach ($candidates as $key) {
                if (isset($facultyMap[$key])) {
                    $url = $facultyMap[$key];
                    if ($apply) {
                        $this->facultyRepo->updatePhoto((int) $m['id'], $url, $focalX, max(20, $focalY - 2));
                    }
                    $matchedFaculty[] = [
                        'id'   => (int) $m['id'],
                        'name' => $m['full_name_en'] ?: $m['full_name_ar'],
                        'url'  => $url,
                    ];
                    break;
                }
            }
        }

        return [
            'ok'                => true,
            'applied'           => $apply,
            'students_matched'  => count($matchedStudents),
            'faculty_matched'   => count($matchedFaculty),
            'students_details'  => $matchedStudents,
            'faculty_details'   => $matchedFaculty,
            'students_indexed'  => count($studentMap),
            'faculty_indexed'   => count($facultyMap),
        ];
    }

    private function indexFolder(string $dir, string $urlPrefix): array
    {
        $map = [];
        if (!is_dir($dir)) {
            return $map;
        }
        $entries = scandir($dir) ?: [];
        sort($entries);
        foreach ($entries as $f) {
            if ($f === '.' || $f === '..' || str_starts_with($f, '.')) {
                continue;
            }
            $abs = $dir . '/' . $f;
            if (!is_file($abs)) {
                continue;
            }
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                continue;
            }
            $stem = strtolower(pathinfo($f, PATHINFO_FILENAME));
            $url = rtrim($urlPrefix, '/') . '/' . $f;
            $map[$stem] = $url;
            if (preg_match('/(\d+)/', $stem, $m)) {
                $numInt = (string) ((int) $m[1]);
                $map[$numInt] ??= $url;
                $map[str_pad($numInt, 2, '0', STR_PAD_LEFT)] ??= $url;
                $map[str_pad($numInt, 3, '0', STR_PAD_LEFT)] ??= $url;
            }
        }
        return $map;
    }
}
