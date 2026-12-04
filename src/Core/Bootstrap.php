<?php
declare(strict_types=1);

namespace App\Core;

use App\Repositories\AnalyticsOverviewRepository;
use App\Repositories\AnimationRepository;
use App\Repositories\CareerHorizonRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\GraduateRepository;
use App\Repositories\MemoryMilestoneRepository;
use App\Repositories\Section2BuilderRepository;
use App\Repositories\SiteSettingsRepository;
use App\Repositories\StageSceneRepository;
use App\Repositories\StageSyncRepository;
use App\Repositories\TimelineRepository;
use App\Services\MediaUploadService;
use App\Services\MosaicSimulatorService;
use App\Services\RosterImportExportService;
use App\Services\SnapshotService;
use App\Services\StageBroadcastService;

/**
 * Pure Localhost Offline Bootstrap (Zero Auth / Zero Firewall / Zero Session Locks).
 */
final class Bootstrap
{
    public string $rootDir;
    public array $appConfig;
    public array $dbConfig;
    public array $brandingDefaults;
    public array $themePalettes;
    public array $ceremonyPresets;
    private ?array $container = null;

    public function __construct(string $rootDir)
    {
        $this->rootDir = rtrim($rootDir, '/\\');
        $this->loadDotEnv($this->rootDir . '/.env');
        $this->appConfig = require $this->rootDir . '/config/app.php';
        $this->dbConfig = require $this->rootDir . '/config/database.php';
        $this->brandingDefaults = require $this->rootDir . '/config/branding.php';
        $this->themePalettes = require $this->rootDir . '/config/themes.php';
        $this->ceremonyPresets = require $this->rootDir . '/config/ceremony_presets.php';
        date_default_timezone_set((string) ($this->appConfig['timezone'] ?? 'Africa/Cairo'));
    }

    public function makeRequest(): Request
    {
        return new Request((string) ($this->appConfig['base_path'] ?? ''));
    }

    public function resolveLang(Request $request): string
    {
        $q = strtolower(trim((string) $request->query('lang', '')));
        if (in_array($q, ['ar', 'en'], true)) {
            return $q;
        }
        $cookie = strtolower(trim((string) $request->cookie('dec12_lang', '')));
        if (in_array($cookie, ['ar', 'en'], true)) {
            return $cookie;
        }
        return (string) ($this->appConfig['default_lang'] ?? 'ar');
    }

    public function makeI18n(string $lang): I18n
    {
        return new I18n($this->rootDir . '/i18n', $lang);
    }

    public function makeView(I18n $i18n): View
    {
        return new View(
            $this->rootDir . '/views',
            $this->appConfig,
            $i18n,
            $this->brandingDefaults,
            $this->themePalettes
        );
    }

    public function services(): array
    {
        if ($this->container !== null) {
            return $this->container;
        }

        $db = new Database($this->dbConfig);
        $siteRepo = new SiteSettingsRepository($db, $this->brandingDefaults, $this->themePalettes);
        $deptRepo = new DepartmentRepository($db);
        $gradRepo = new GraduateRepository($db);
        $s2Repo = new Section2BuilderRepository($db);
        $facultyRepo = new FacultyRepository($db);
        $careerRepo = new CareerHorizonRepository($db);
        $timelineRepo = new TimelineRepository($db);
        $memoryRepo = new MemoryMilestoneRepository($db);
        $sceneRepo = new StageSceneRepository($db);
        $animRepo = new AnimationRepository($db, $this->rootDir . '/public/assets/data/animation-presets.json');
        $stageRepo = new StageSyncRepository($db);

        $mediaSvc = new MediaUploadService(
            $this->rootDir . '/public/assets/uploads',
            $this->rootDir . '/public/assets/demo',
            $gradRepo,
            $facultyRepo
        );
        $mosaicSim = new MosaicSimulatorService();
        $analyticsRepo = new AnalyticsOverviewRepository(
            $siteRepo,
            $deptRepo,
            $gradRepo,
            $s2Repo,
            $facultyRepo,
            $careerRepo,
            $timelineRepo,
            $memoryRepo,
            $sceneRepo,
            $stageRepo,
            $mediaSvc,
            $mosaicSim,
            $this->ceremonyPresets['screen_profiles'] ?? []
        );
        $snapshotSvc = new SnapshotService(
            $db,
            $siteRepo,
            $deptRepo,
            $gradRepo,
            $s2Repo,
            $facultyRepo,
            $careerRepo,
            $timelineRepo,
            $memoryRepo,
            $sceneRepo,
            $animRepo
        );
        $rosterSvc = new RosterImportExportService($gradRepo, $facultyRepo, $deptRepo);
        $stageBcast = new StageBroadcastService($stageRepo, $gradRepo, $sceneRepo);

        $this->container = [
            'db'           => $db,
            'siteRepo'     => $siteRepo,
            'deptRepo'     => $deptRepo,
            'gradRepo'     => $gradRepo,
            's2Repo'       => $s2Repo,
            'facultyRepo'  => $facultyRepo,
            'careerRepo'   => $careerRepo,
            'timelineRepo' => $timelineRepo,
            'memoryRepo'   => $memoryRepo,
            'sceneRepo'    => $sceneRepo,
            'animRepo'     => $animRepo,
            'stageRepo'    => $stageRepo,
            'analyticsRepo'=> $analyticsRepo,
            'mediaSvc'     => $mediaSvc,
            'mosaicSim'    => $mosaicSim,
            'snapshotSvc'  => $snapshotSvc,
            'rosterSvc'    => $rosterSvc,
            'stageBcast'   => $stageBcast,
        ];
        return $this->container;
    }

    private function loadDotEnv(string $file): void
    {
        if (!is_file($file)) {
            return;
        }
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$k, $v] = explode('=', $trimmed, 2);
            $key = trim($k);
            $val = trim($v, " \t\n\r\0\x0B\"'");
            if ($key !== '' && getenv($key) === false) {
                putenv($key . '=' . $val);
                $_ENV[$key] = $val;
            }
        }
    }
}
