<?php

namespace App\Repositories;

use App\Models\Roadmap;
use Illuminate\Database\Eloquent\Collection;

class RoadmapRepository
{
    /**
     * Find roadmap by ID.
     */
    public function findById(int $id): ?Roadmap
    {
        return Roadmap::find($id);
    }

    /**
     * Get all roadmaps for a user.
     */
    public function getByUserId(int $userId): Collection
    {
        return Roadmap::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Create a new roadmap.
     */
    public function create(array $data): Roadmap
    {
        return Roadmap::create($data);
    }

    /**
     * Update roadmap.
     */
    public function update(Roadmap $roadmap, array $data): bool
    {
        return $roadmap->update($data);
    }

    /**
     * Delete roadmap.
     */
    public function delete(Roadmap $roadmap): bool
    {
        return $roadmap->delete();
    }

    /**
     * Get roadmap by questionnaire ID.
     */
    public function getByQuestionnaireId(int $questionnaireId): ?Roadmap
    {
        return Roadmap::where('questionnaire_id', $questionnaireId)
            ->orderBy('created_at', 'desc')
            ->first();
    }
}
