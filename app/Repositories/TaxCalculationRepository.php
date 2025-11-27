<?php

namespace App\Repositories;

use App\Models\TaxCalculation;
use Illuminate\Database\Eloquent\Collection;

class TaxCalculationRepository
{
    /**
     * Find tax calculation by ID.
     */
    public function findById(int $id): ?TaxCalculation
    {
        return TaxCalculation::find($id);
    }

    /**
     * Get all tax calculations for a user.
     */
    public function getByUserId(int $userId): Collection
    {
        return TaxCalculation::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Create a new tax calculation.
     */
    public function create(array $data): TaxCalculation
    {
        return TaxCalculation::create($data);
    }

    /**
     * Update tax calculation.
     */
    public function update(TaxCalculation $calculation, array $data): bool
    {
        return $calculation->update($data);
    }

    /**
     * Delete tax calculation.
     */
    public function delete(TaxCalculation $calculation): bool
    {
        return $calculation->delete();
    }

    /**
     * Get calculations by country.
     */
    public function getByCountry(int $userId, string $country): Collection
    {
        return TaxCalculation::where('user_id', $userId)
            ->where(function($query) use ($country) {
                $query->where('current_country', $country)
                      ->orWhere('target_country', $country);
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
