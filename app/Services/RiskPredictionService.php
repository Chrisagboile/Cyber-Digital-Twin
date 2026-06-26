<?php

namespace App\Services;

class RiskPredictionService
{
    /**
     * Calculate a 0–100 risk score.
     *
     * Higher values represent higher cyber risk.
     */
    public function calculate(array $metrics): array
    {
        $assessmentRisk = $this->clamp((float) ($metrics['assessment_risk'] ?? 0));
        $complianceGap = $this->clamp((float) ($metrics['compliance_gap'] ?? 0));
        $behaviourRisk = $this->clamp((float) ($metrics['behaviour_risk'] ?? 0));
        $incidentRisk = $this->clamp((float) ($metrics['incident_risk'] ?? 0));

        $score = round(
            ($assessmentRisk * 0.30) +
            ($complianceGap * 0.25) +
            ($behaviourRisk * 0.20) +
            ($incidentRisk * 0.25),
            2
        );

        return [
            'score' => $score,
            'level' => $this->riskLevel($score),
            'factors' => [
                'assessment_risk' => $assessmentRisk,
                'compliance_gap' => $complianceGap,
                'behaviour_risk' => $behaviourRisk,
                'incident_risk' => $incidentRisk,
            ],
        ];
    }

    private function riskLevel(float $score): string
    {
        return match (true) {
            $score >= 75 => 'Critical',
            $score >= 50 => 'High',
            $score >= 25 => 'Medium',
            default => 'Low',
        };
    }

    private function clamp(float $value): float
    {
        return max(0, min(100, $value));
    }
}