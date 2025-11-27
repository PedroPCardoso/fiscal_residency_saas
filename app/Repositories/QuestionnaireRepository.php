<?php

namespace App\Repositories;

use App\Models\Questionnaire;
use Illuminate\Database\Eloquent\Collection;

class QuestionnaireRepository
{
    /**
     * Find questionnaire by ID.
     */
    public function findById(int $id): ?Questionnaire
    {
        return Questionnaire::find($id);
    }

    /**
     * Get all questionnaires for a user.
     */
    public function getByUserId(int $userId): Collection
    {
        return Questionnaire::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Create a new questionnaire.
     */
    public function create(array $data): Questionnaire
    {
        return Questionnaire::create($data);
    }

    /**
     * Update questionnaire.
     */
    public function update(Questionnaire $questionnaire, array $data): bool
    {
        return $questionnaire->update($data);
    }

    /**
     * Delete questionnaire.
     */
    public function delete(Questionnaire $questionnaire): bool
    {
        return $questionnaire->delete();
    }

    /**
     * Update AI analysis.
     */
    public function updateAiAnalysis(Questionnaire $questionnaire, string $analysis): bool
    {
        return $questionnaire->update(['ai_analysis' => $analysis]);
    }

    /**
     * Get latest questionnaire for a user.
     */
    public function getLatestByUserId(int $userId): ?Questionnaire
    {
        return Questionnaire::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->first();
    }
}
