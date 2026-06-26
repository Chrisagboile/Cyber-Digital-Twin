<?php

namespace App\Services;

class ComplianceService
{
    /**
     * Calculate framework readiness from control statuses.
     *
     * Each control should contain:
     * - status: compliant, partial, non_compliant, or not_applicable
     */
    public function calculateReadiness(array $controls): array
    {
        $applicableControls = array_filter(
            $controls,
            fn (array $control) => ($control['status'] ?? '') !== 'not_applicable'
        );

        if (count($applicableControls) === 0) {
            return [
                'readiness_score' => 0,
                'total_controls' => 0,
                'compliant_controls' => 0,
                'partial_controls' => 0,
                'non_compliant_controls' => 0,
                'status' => 'No controls assessed',
            ];
        }

        $compliant = 0;
        $partial = 0;
        $nonCompliant = 0;
        $points = 0;

        foreach ($applicableControls as $control) {
            match ($control['status'] ?? 'non_compliant') {
                'compliant' => [$compliant++, $points += 1],
                'partial' => [$partial++, $points += 0.5],
                default => $nonCompliant++,
            };
        }

        $total = count($applicableControls);
        $score = round(($points / $total) * 100, 2);

        return [
            'readiness_score' => $score,
            'total_controls' => $total,
            'compliant_controls' => $compliant,
            'partial_controls' => $partial,
            'non_compliant_controls' => $nonCompliant,
            'status' => $this->readinessLevel($score),
        ];
    }

    private function readinessLevel(float $score): string
    {
        return match (true) {
            $score >= 85 => 'Audit Ready',
            $score >= 70 => 'Mostly Ready',
            $score >= 50 => 'Partially Ready',
            default => 'Not Ready',
        };
    }
}