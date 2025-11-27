<?php

namespace App\Services;

use App\Repositories\TaxCalculationRepository;
use App\Models\TaxCalculation;
use Illuminate\Database\Eloquent\Collection;

class TaxCalculationService
{
    protected TaxCalculationRepository $repository;

    // Tax rates by country (simplified - in production, use detailed tax brackets)
    const TAX_RATES = [
        'Brazil' => [
            'income_tax' => 0.275, // 27.5% max
            'social_security' => 0.11,
            'other' => 0.05,
        ],
        'Portugal' => [
            'income_tax' => 0.48, // For NHR regime, can be 0-20%
            'social_security' => 0.11,
            'nhr_benefit' => true,
        ],
        'Dubai' => [
            'income_tax' => 0,
            'social_security' => 0,
            'vat' => 0.05,
        ],
        'Paraguay' => [
            'income_tax' => 0.10,
            'social_security' => 0.16,
            'other' => 0.02,
        ],
        'USA' => [
            'income_tax' => 0.37,
            'social_security' => 0.0765,
            'state_tax' => 0.05,
        ],
    ];

    public function __construct(TaxCalculationRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Calculate tax comparison.
     */
    public function calculate(int $userId, string $currentCountry, string $targetCountry, float $income): TaxCalculation
    {
        $currentTaxes = $this->calculateTaxForCountry($currentCountry, $income);
        $targetTaxes = $this->calculateTaxForCountry($targetCountry, $income);
        
        $results = [
            'current_country' => [
                'country' => $currentCountry,
                'gross_income' => $income,
                'total_tax' => $currentTaxes['total'],
                'net_income' => $income - $currentTaxes['total'],
                'effective_rate' => $currentTaxes['effective_rate'],
                'breakdown' => $currentTaxes['breakdown'],
            ],
            'target_country' => [
                'country' => $targetCountry,
                'gross_income' => $income,
                'total_tax' => $targetTaxes['total'],
                'net_income' => $income - $targetTaxes['total'],
                'effective_rate' => $targetTaxes['effective_rate'],
                'breakdown' => $targetTaxes['breakdown'],
            ],
            'comparison' => [
                'tax_savings' => $currentTaxes['total'] - $targetTaxes['total'],
                'savings_percentage' => (($currentTaxes['total'] - $targetTaxes['total']) / $currentTaxes['total']) * 100,
                'net_income_increase' => ($income - $targetTaxes['total']) - ($income - $currentTaxes['total']),
            ],
        ];

        return $this->repository->create([
            'user_id' => $userId,
            'current_country' => $currentCountry,
            'target_country' => $targetCountry,
            'income' => $income,
            'results' => $results,
        ]);
    }

    /**
     * Calculate tax for a specific country.
     */
    private function calculateTaxForCountry(string $country, float $income): array
    {
        $rates = self::TAX_RATES[$country] ?? self::TAX_RATES['Brazil'];
        
        $breakdown = [];
        $total = 0;

        foreach ($rates as $taxType => $rate) {
            if ($taxType === 'nhr_benefit') {
                continue;
            }
            
            $amount = $income * $rate;
            $breakdown[$taxType] = [
                'rate' => $rate * 100 . '%',
                'amount' => round($amount, 2),
            ];
            $total += $amount;
        }

        // Special handling for Portugal NHR
        if ($country === 'Portugal' && isset($rates['nhr_benefit'])) {
            $nhrRate = 0.20; // 20% flat rate for NHR
            $total = $income * $nhrRate;
            $breakdown = [
                'nhr_regime' => [
                    'rate' => '20%',
                    'amount' => round($total, 2),
                ],
            ];
        }

        return [
            'total' => round($total, 2),
            'effective_rate' => round(($total / $income) * 100, 2),
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Get all calculations for a user.
     */
    public function getUserCalculations(int $userId): Collection
    {
        return $this->repository->getByUserId($userId);
    }

    /**
     * Get calculation by ID.
     */
    public function getById(int $id): ?TaxCalculation
    {
        return $this->repository->findById($id);
    }

    /**
     * Get available countries.
     */
    public static function getAvailableCountries(): array
    {
        return array_keys(self::TAX_RATES);
    }

    /**
     * Delete calculation.
     */
    public function delete(TaxCalculation $calculation): bool
    {
        return $this->repository->delete($calculation);
    }
}
