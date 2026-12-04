<?php
declare(strict_types=1);

/**
 * 12/DEC Project 2 v2 — Pure Localhost Offline Stage Studio Front Controller.
 * Zero Auth Walls • Zero Firewalls • Zero Session Locks • 100% Localhost Speed.
 */

$rootDir = dirname(__DIR__);
require_once $rootDir . '/src/Core/Autoloader.php';
\App\Core\Autoloader::register($rootDir . '/src');

$bootstrap = new \App\Core\Bootstrap($rootDir);
$request   = $bootstrap->makeRequest();
$lang      = $bootstrap->resolveLang($request);
$i18n      = $bootstrap->makeI18n($lang);
$view      = $bootstrap->makeView($i18n);

try {
    $s = $bootstrap->services();
} catch (\Throwable $e) {
    $msg = $bootstrap->appConfig['debug'] ? $e->getMessage() : $i18n->t('errors.db_unavailable');
    \App\Core\Response::html(
        '<!DOCTYPE html><html lang="en"><body style="background:#07080C;color:#F8F7F4;font-family:sans-serif;display:grid;place-items:center;min-height:100vh;text-align:center;"><div><h1 style="color:#D4AF37;">12/DEC Stage v2 — Database Initializing</h1><p>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</p></div></body></html>',
        503,
        true
    )->send();
    exit;
}

$publicCtrl = new \App\Controllers\PublicShowcaseController(
    $view, $s['siteRepo'], $s['deptRepo'], $s['gradRepo'], $s['s2Repo'],
    $s['facultyRepo'], $s['careerRepo'], $s['timelineRepo'], $s['memoryRepo'],
    $s['animRepo'], $s['stageBcast']
);
$stageCtrl = new \App\Controllers\StageProjectorController(
    $view, $s['siteRepo'], $s['deptRepo'], $s['gradRepo'], $s['facultyRepo'],
    $s['s2Repo'], $s['memoryRepo'], $s['timelineRepo'], $s['sceneRepo'],
    $s['stageRepo'], $s['stageBcast'], $s['animRepo']
);
$adminCtrl = new \App\Controllers\AdminDashboardController(
    $view, $s['siteRepo'], $s['deptRepo'], $s['gradRepo'], $s['s2Repo'],
    $s['facultyRepo'], $s['careerRepo'], $s['timelineRepo'], $s['memoryRepo'],
    $s['sceneRepo'], $s['animRepo'], $s['analyticsRepo'], $s['mediaSvc'],
    $s['mosaicSim'], $rootDir, $bootstrap->ceremonyPresets
);
$deptCtrl   = new \App\Controllers\DepartmentAdminController($s['deptRepo']);
$gradCtrl   = new \App\Controllers\GraduateAdminController($s['gradRepo'], $s['rosterSvc']);
$s2Ctrl     = new \App\Controllers\Section2BuilderController($s['s2Repo'], $s['siteRepo']);
$facCtrl    = new \App\Controllers\FacultyAdminController($s['facultyRepo']);
$careerCtrl = new \App\Controllers\CareerAdminController($s['careerRepo']);
$progCtrl   = new \App\Controllers\CeremonyProgramAdminController($s['timelineRepo'], $s['memoryRepo'], $s['sceneRepo']);
$mediaCtrl  = new \App\Controllers\MediaAdminController($s['mediaSvc']);
$animSnapCtrl = new \App\Controllers\AnimationSnapshotAdminController(
    $s['animRepo'], $s['snapshotSvc'], $s['gradRepo'], $s['analyticsRepo'], $rootDir
);

$router = new \App\Core\Router();

// Public 4-Section Showcase & Small-Screen Blocker
$router->get('/', fn($req) => $publicCtrl->home($req));
$router->get('/mobile-blocked', fn($req) => $publicCtrl->mobileBlocked($req));
$router->get('/api/public/showcase-data', fn() => $publicCtrl->apiShowcaseData());
$router->get('/api/public/graduates-batch', fn($req) => $publicCtrl->apiGraduatesBatch($req));

// Dedicated Dual-Screen Auditorium Projector & Operator Deck (Direct Zero-Login Access)
$router->get('/stage', fn() => $stageCtrl->display());
$router->get('/stage-controller', fn() => $stageCtrl->controller());
$router->get('/api/public/stage-state', fn() => $stageCtrl->apiState());
$router->get('/api/public/stage-stream', fn($req) => $stageCtrl->apiStream($req));
$router->post('/api/stage/command', fn($req) => $stageCtrl->apiCommand($req));

// Executive Localhost Stage Studio CMS (Direct Zero-Login Access)
$router->get('/admin', fn() => $adminCtrl->dashboard());
$router->get('/api/admin/overview', fn() => $adminCtrl->apiOverview());
$router->post('/api/admin/site-settings', fn($req) => $adminCtrl->apiSaveSiteSettings($req));
$router->post('/api/admin/mosaic-simulate', fn($req) => $adminCtrl->apiSimulateMosaic($req));

// Departments APIs
$router->get('/api/admin/departments', fn() => $deptCtrl->list());
$router->post('/api/admin/departments/save', fn($req) => $deptCtrl->save($req));
$router->post('/api/admin/departments/reorder', fn($req) => $deptCtrl->reorder($req));
$router->post('/api/admin/departments/{id}/delete', fn($req, $p) => $deptCtrl->delete($p));

// Graduates Roster, Custom Ordering & Bulk CSV/JSON Import/Export APIs
$router->get('/api/admin/graduates', fn($req) => $gradCtrl->list($req));
$router->post('/api/admin/graduates/save', fn($req) => $gradCtrl->save($req));
$router->post('/api/admin/graduates/reorder', fn($req) => $gradCtrl->reorder($req));
$router->post('/api/admin/graduates/bulk-import', fn($req) => $gradCtrl->bulkImport($req));
$router->get('/api/admin/graduates/export-csv', fn() => $gradCtrl->exportCsv());
$router->post('/api/admin/graduates/{id}/photo', fn($req, $p) => $gradCtrl->updatePhoto($req, $p));
$router->post('/api/admin/graduates/{id}/flags', fn($req, $p) => $gradCtrl->toggleFlags($req, $p));
$router->post('/api/admin/graduates/{id}/delete', fn($req, $p) => $gradCtrl->delete($p));

// Dynamic Section 2 Mini Page & Block Builder APIs
$router->get('/api/admin/section2', fn() => $s2Ctrl->list());
$router->post('/api/admin/section2/style', fn($req) => $s2Ctrl->saveStyle($req));
$router->post('/api/admin/section2/blocks/save', fn($req) => $s2Ctrl->saveBlock($req));
$router->post('/api/admin/section2/blocks/reorder', fn($req) => $s2Ctrl->reorderBlocks($req));
$router->post('/api/admin/section2/blocks/{id}/delete', fn($req, $p) => $s2Ctrl->deleteBlock($p));
$router->post('/api/admin/section2/fields/save', fn($req) => $s2Ctrl->saveField($req));
$router->post('/api/admin/section2/fields/{id}/delete', fn($req, $p) => $s2Ctrl->deleteField($p));

// Faculty Appreciation Wall APIs
$router->get('/api/admin/faculty', fn() => $facCtrl->list());
$router->post('/api/admin/faculty/save', fn($req) => $facCtrl->save($req));
$router->post('/api/admin/faculty/reorder', fn($req) => $facCtrl->reorder($req));
$router->post('/api/admin/faculty/{id}/photo', fn($req, $p) => $facCtrl->updatePhoto($req, $p));
$router->post('/api/admin/faculty/{id}/delete', fn($req, $p) => $facCtrl->delete($p));

// Career Horizons APIs
$router->get('/api/admin/careers', fn() => $careerCtrl->list());
$router->post('/api/admin/careers/save', fn($req) => $careerCtrl->save($req));
$router->post('/api/admin/careers/reorder', fn($req) => $careerCtrl->reorder($req));
$router->post('/api/admin/careers/{id}/delete', fn($req, $p) => $careerCtrl->delete($p));

// Ceremony Run-of-Show Timeline, Class Memories & Projector Scenes APIs
$router->get('/api/admin/program', fn() => $progCtrl->listAll());
$router->post('/api/admin/timeline/save', fn($req) => $progCtrl->saveTimeline($req));
$router->post('/api/admin/timeline/reorder', fn($req) => $progCtrl->reorderTimeline($req));
$router->post('/api/admin/timeline/{id}/delete', fn($req, $p) => $progCtrl->deleteTimeline($p));
$router->post('/api/admin/memories/save', fn($req) => $progCtrl->saveMemory($req));
$router->post('/api/admin/memories/{id}/delete', fn($req, $p) => $progCtrl->deleteMemory($p));
$router->post('/api/admin/scenes/save', fn($req) => $progCtrl->saveScene($req));
$router->post('/api/admin/scenes/{id}/delete', fn($req, $p) => $progCtrl->deleteScene($p));

// Local Media Manager, Static Folder Auto-Sync, GSAP Motion & Full-Site JSON Snapshots
$router->get('/api/admin/media', fn() => $mediaCtrl->list());
$router->post('/api/admin/media/upload', fn($req) => $mediaCtrl->upload($req));
$router->post('/api/admin/media/delete', fn($req) => $mediaCtrl->delete($req));
$router->post('/api/admin/media/sync-static', fn($req) => $mediaCtrl->syncStaticFolders($req));
$router->get('/api/admin/animations', fn() => $animSnapCtrl->listAnimations());
$router->post('/api/admin/animations/save', fn($req) => $animSnapCtrl->saveAnimation($req));
$router->get('/api/admin/snapshot/export', fn() => $animSnapCtrl->exportSnapshot());
$router->post('/api/admin/snapshot/restore', fn($req) => $animSnapCtrl->restoreSnapshot($req));
$router->post('/api/admin/purge-demo', fn($req) => $animSnapCtrl->purgeDemo($req));

$response = $router->dispatch($request);
if ($response === null) {
    $response = $request->isJsonExpected()
        ? \App\Core\Response::json(['ok' => false, 'error' => 'not_found'], 404)
        : \App\Core\Response::redirect('/');
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $response = $response->withCookie('dec12_lang', (string) $_GET['lang'], time() + 86400 * 90);
}
$response->send();
