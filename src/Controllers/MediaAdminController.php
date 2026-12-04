<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Services\MediaUploadService;

final class MediaAdminController
{
    private MediaUploadService $media;

    public function __construct(MediaUploadService $media)
    {
        $this->media = $media;
    }

    public function list(): Response
    {
        return Response::json(['ok' => true, 'items' => $this->media->listLibrary()]);
    }

    public function upload(Request $request): Response
    {
        $prefix = Validator::cleanSlug($request->input('prefix', 'photo'), 24) ?: 'photo';
        $bucket = Validator::cleanSlug($request->input('bucket', ''), 24);
        $dataUrl = (string) $request->input('cropped_data_url', '');

        if ($dataUrl !== '') {
            $res = $this->media->handleBase64DataUrl($dataUrl, $prefix);
        } else {
            $file = $request->file('file');
            if ($file === null) {
                return Response::json(['ok' => false, 'error' => 'missing_file'], 422);
            }
            $res = $this->media->handleUpload($file, $prefix, $bucket);
        }

        if (!$res['ok']) {
            return Response::json($res, 422);
        }
        return Response::json($res + ['library' => $this->media->listLibrary()]);
    }

    public function delete(Request $request): Response
    {
        $filename = Validator::cleanString($request->input('filename', ''), 180);
        $ok = $this->media->deleteUploaded($filename);
        return Response::json(['ok' => $ok, 'library' => $this->media->listLibrary()]);
    }

    public function syncStaticFolders(Request $request): Response
    {
        $apply = !empty($request->input('apply', true));
        $fx = Validator::clampInt($request->input('focal_x', 50), 0, 100, 50);
        $fy = Validator::clampInt($request->input('focal_y', 30), 0, 100, 30);
        return Response::json($this->media->syncStaticFolders($apply, $fx, $fy));
    }
}
