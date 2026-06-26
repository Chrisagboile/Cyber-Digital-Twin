<?php

namespace App\Services;

class RecommendationService
{
    /**
     * Generate rule-based recommendations for the MVP.
     * Azure OpenAI can be added later for richer narrative recommendations.
     */
    public function generate(array $risk, array $compliance, array $behaviour): array
    {
        $recommendations = [];

        if (($risk['score'] ?? 0) >= 50) {
            $recommendations[] = [
                'category' => 'Risk Management',
                'priority' => 'High',
                'recommendation' => 'Review the highest-risk areas and assign remediation owners with target completion dates.',
                'expected_benefit' => 'Reduces overall cyber risk exposure.',
            ];
        }

        if (($compliance['non_compliant_controls'] ?? 0) > 0) {
            $recommendations[] = [
                'category' => 'Compliance',
                'priority' => 'High',
                'recommendation' => 'Create remediation plans for non-compliant controls and upload supporting evidence.',
                'expected_benefit' => 'Improves compliance readiness and audit preparedness.',
            ];
        }

        if (($behaviour['behaviour_risk'] ?? 0) >= 25) {
            $recommendations[] = [
                'category' => 'People and Training',
                'priority' => 'Medium',
                'recommendation' => 'Deliver targeted awareness training and track completion for higher-risk user groups.',
                'expected_benefit' => 'Improves security behaviour and reduces human-related risk.',
            ];
        }

        if (empty($recommendations)) {
            $recommendations[] = [
                'category' => 'Continuous Improvement',
                'priority' => 'Low',
                'recommendation' => 'Maintain current controls and schedule the next risk and compliance review.',
                'expected_benefit' => 'Sustains current cyber resilience.',
            ];
        }

        return $recommendations;
    }
}
