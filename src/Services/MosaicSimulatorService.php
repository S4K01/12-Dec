<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Server-Side Mathematical Mosaic Geometry & Orphan Balancer Simulator.
 * Mirrors `mosaic-math-engine.js` so Admin Studio can preview exact columns, rows,
 * tile pixel dimensions, and "See More" thresholds across 1080p, 4K & Ultrawide screens.
 */
final class MosaicSimulatorService
{
    public function computeLayout(int $count, int $viewportW, int $targetH, array $mosaicCfg): array
    {
        $n = max(0, $count);
        $w = max(320, $viewportW);
        $hTarget = max(360, $targetH);
        $g = max(6, min(44, (int) ($mosaicCfg['gutter'] ?? 16)));
        $r = max(0.55, min(1.50, (float) ($mosaicCfg['aspect_ratio'] ?? 0.80)));
        $minW = max(120, (int) ($mosaicCfg['min_tile_width'] ?? 195));
        $minH = max(140, (int) ($mosaicCfg['min_tile_height'] ?? 240));

        if ($n === 0) {
            return [
                'columns'          => 1,
                'rows'             => 0,
                'visible_capacity' => 0,
                'tile_width'       => $minW,
                'tile_height'      => $minH,
                'overflow_active'  => false,
                'remaining_hidden' => 0,
                'row_counts'       => [],
            ];
        }

        $maxCols = max(1, (int) floor(($w + $g) / ($minW + $g)));
        $maxRows = max(1, (int) floor(($hTarget + $g) / ($minH + $g)));
        $capByThresholds = max(1, $maxCols * $maxRows);

        $overflow = $n > $capByThresholds;
        $activeCount = $overflow ? $capByThresholds : $n;
        $upperCols = min($maxCols, $activeCount);

        $best = null;
        for ($cols = 1; $cols <= $upperCols; $cols++) {
            $rows = (int) ceil($activeCount / $cols);
            $tileW = ($w - ($cols - 1) * $g) / $cols;
            $idealH = $tileW / $r;
            $maxAllowH = min(420.0, max((float) $minH, ($hTarget - ($rows - 1) * $g) / $rows));
            $tileH = max((float) $minH, min($idealH, $overflow ? $maxAllowH : min(390.0, $idealH)));

            $ratioPenalty = abs(($tileW / $tileH) - $r) * 2.2;
            $heightRatio = ($rows * $tileH + ($rows - 1) * $g) / $hTarget;
            $heightPenalty = abs(1.0 - $heightRatio) * 1.15;
            $rem = $activeCount % $cols;
            $orphanPenalty = ($rem === 1 && $rows > 1) ? 1.4 : ($rem === 0 ? 0.0 : (($cols - $rem) / $cols * 0.45));
            $score = $ratioPenalty + $heightPenalty + $orphanPenalty;

            if ($best === null || $score < $best['score']) {
                $best = [
                    'columns'     => $cols,
                    'tile_width'  => (int) round($tileW),
                    'tile_height' => (int) round($tileH),
                    'score'       => $score,
                ];
            }
        }

        $chosenCols = $best ? $best['columns'] : min(4, $activeCount);
        $chosenW = $best ? $best['tile_width'] : (int) round(($w - ($chosenCols - 1) * $g) / $chosenCols);
        $chosenH = $best ? $best['tile_height'] : (int) round(max($minH, $chosenW / $r));

        $visibleCap = $activeCount;
        if ($overflow) {
            $fullRowsCap = max($chosenCols, (int) (floor($capByThresholds / $chosenCols) * $chosenCols));
            $visibleCap = min($n, max($chosenCols, $fullRowsCap));
        }
        $rowCounts = $this->balanceRows($visibleCap, $chosenCols);

        return [
            'columns'          => $chosenCols,
            'rows'             => count($rowCounts),
            'visible_capacity' => $visibleCap,
            'tile_width'       => $chosenW,
            'tile_height'      => $chosenH,
            'overflow_active'  => $n > $visibleCap,
            'remaining_hidden' => max(0, $n - $visibleCap),
            'row_counts'       => $rowCounts,
        ];
    }

    public function balanceRows(int $totalCount, int $columns): array
    {
        $cols = max(1, $columns);
        if ($totalCount <= 0) {
            return [];
        }
        if ($totalCount <= $cols) {
            return [$totalCount];
        }
        $full = intdiv($totalCount, $cols);
        $rem = $totalCount % $cols;
        if ($rem === 0) {
            return array_fill(0, $full, $cols);
        }
        $out = [];
        if ($rem === 1 && $cols >= 3 && $full >= 1) {
            for ($i = 0; $i < $full - 1; $i++) {
                $out[] = $cols;
            }
            $pair = $cols + 1;
            $first = (int) ceil($pair / 2);
            $out[] = $first;
            $out[] = $pair - $first;
            return $out;
        }
        for ($i = 0; $i < $full; $i++) {
            $out[] = $cols;
        }
        $out[] = $rem;
        return $out;
    }

    public function simulateProfiles(int $graduateCount, array $mosaicCfg, array $profiles): array
    {
        $results = [];
        foreach ($profiles as $p) {
            $sim = $this->computeLayout(
                $graduateCount,
                (int) ($p['w'] ?? 1760),
                (int) ($p['h'] ?? 740),
                $mosaicCfg
            );
            $results[] = array_merge($p, $sim);
        }
        return $results;
    }
}
