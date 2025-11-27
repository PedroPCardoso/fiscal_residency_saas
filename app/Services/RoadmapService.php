<?php

namespace App\Services;

use App\Repositories\RoadmapRepository;
use App\Repositories\QuestionnaireRepository;
use App\Models\Roadmap;
use Illuminate\Database\Eloquent\Collection;

class RoadmapService
{
    protected RoadmapRepository $repository;
    protected QuestionnaireRepository $questionnaireRepository;
    protected OpenAIService $openAIService;

    public function __construct(
        RoadmapRepository $repository,
        QuestionnaireRepository $questionnaireRepository,
        OpenAIService $openAIService
    ) {
        $this->repository = $repository;
        $this->questionnaireRepository = $questionnaireRepository;
        $this->openAIService = $openAIService;
    }

    /**
     * Generate roadmap from questionnaire.
     */
    public function generateFromQuestionnaire(int $userId, int $questionnaireId): ?Roadmap
    {
        $questionnaire = $this->questionnaireRepository->findById($questionnaireId);
        
        if (!$questionnaire || $questionnaire->user_id !== $userId) {
            return null;
        }

        $content = $this->openAIService->generateRoadmap(
            $questionnaire->data,
            $questionnaire->ai_analysis
        );

        if (!$content) {
            return null;
        }

        return $this->repository->create([
            'user_id' => $userId,
            'questionnaire_id' => $questionnaireId,
            'content' => $content,
        ]);
    }

    /**
     * Generate roadmap from custom data.
     */
    public function generateFromData(int $userId, array $data): ?Roadmap
    {
        $content = $this->openAIService->generateRoadmap($data);

        if (!$content) {
            return null;
        }

        return $this->repository->create([
            'user_id' => $userId,
            'content' => $content,
        ]);
    }

    /**
     * Get all roadmaps for a user.
     */
    public function getUserRoadmaps(int $userId): Collection
    {
        return $this->repository->getByUserId($userId);
    }

    /**
     * Get roadmap by ID.
     */
    public function getById(int $id): ?Roadmap
    {
        return $this->repository->findById($id);
    }

    /**
     * Delete roadmap.
     */
    public function delete(Roadmap $roadmap): bool
    {
        return $this->repository->delete($roadmap);
    }
}
