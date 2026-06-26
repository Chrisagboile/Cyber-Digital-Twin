<?php

namespace App\Services;

class BehaviourAnalyticsService
{
    /**
     * Returns a 0–100 behaviour risk score.
     * Higher values represent higher behavioural risk.
     */
    public function calculate(array $metrics): array
    {
        // These values are positive performance measures: 100 is best.
        $trainingCompletion = $this->clamp((float) ($metrics['training_completion'] ?? 0));
        $assessmentActivity = $this->clamp((float) ($metrics['assessment_activity'] ?? 0));
        $policyCompliance = $this->clamp((float) ($metrics['policy_compliance'] ?? 0));
        $incidentReporting = $this->clamp((float) ($metrics['incident_reporting'] ?? 0));
        $securityCulture = $this->clamp((float) ($metrics['security_culture'] ?? 0));

        $positiveScore = (
            ($trainingCompletion * 0.30) +
            ($assessmentActivity * 0.25) +
            ($policyCompliance * 0.20) +
            ($incidentReporting * 0.15) +
            ($securityCulture * 0.10)
        );

        $behaviourRisk = round(100 - $positiveScore, 2);

        return [
            'behaviour_score' => round($positiveScore, 2),
            'behaviour_risk' => $behaviourRisk,
            'level' => $this->riskLevel($behaviourRisk),
        ];
    }

    private function riskLevel(float $risk): string
    {
        return match (true) {
            $risk >= 75 => 'Critical',
            $risk >= 50 => 'High',
            $risk >= 25 => 'Medium',
            default => 'Low',
        };
    }

    private function clamp(float $value): float
    {
        return max(0, min(100, $value));
    }
}