<?php

namespace App\Services;

class AiPrioritizationService
{
    public function scoreApplication($application): int
    {
        $score = 0;

        if ($application->monthly_income <= 5000) {
            $score += 30;
        } elseif ($application->monthly_income <= 10000) {
            $score += 20;
        } elseif ($application->monthly_income <= 15000) {
            $score += 10;
        }

        if ($application->household_size >= 6) {
            $score += 20;
        } elseif ($application->household_size >= 4) {
            $score += 15;
        } elseif ($application->household_size >= 2) {
            $score += 10;
        }

        $classificationName = optional($application->classification)->name;

        if (in_array($classificationName, ['PWD', 'Senior Citizen', 'Solo Parent'], true)) {
            $score += 20;
        }

        if ($application->employment_status === 'Unemployed') {
            $score += 15;
        }

        if (! empty($application->reason_for_assistance)) {
            $score += 5;
        }

        return min($score, 100);
    }
}
