<?php

namespace App\Entrepreneurship\Support;

final class AssessmentScoreCalculator
{
    /**
     * Weighted sum of dimension ratings. Scoring informs decisions; it never auto-decides.
     *
     * @param  list<array{key: string, weight?: float|int|string}>  $dimensions
     * @param  array<string, float|int|string|null>  $ratings
     */
    public static function weightedTotal(array $dimensions, array $ratings): float
    {
        $total = 0.0;

        foreach ($dimensions as $dimension) {
            $key = (string) ($dimension['key'] ?? '');
            if ($key === '' || ! array_key_exists($key, $ratings)) {
                continue;
            }

            $raw = $ratings[$key];
            if ($raw === null || $raw === '') {
                continue;
            }

            $weight = (float) ($dimension['weight'] ?? 1);
            $total += ((float) $raw) * $weight;
        }

        return round($total, 2);
    }
}
