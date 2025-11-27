<?php

namespace App\Services;

use App\Repositories\QuestionnaireRepository;
use App\Models\Questionnaire;
use Illuminate\Database\Eloquent\Collection;

class QuestionnaireService
{
    protected QuestionnaireRepository $repository;
    protected OpenAIService $openAIService;

    public function __construct(
        QuestionnaireRepository $repository,
        OpenAIService $openAIService
    ) {
        $this->repository = $repository;
        $this->openAIService = $openAIService;
    }

    /**
     * Create a new questionnaire.
     */
    public function create(int $userId, array $data): Questionnaire
    {
        return $this->repository->create([
            'user_id' => $userId,
            'data' => $data,
        ]);
    }

    /**
     * Get all questionnaires for a user.
     */
    public function getUserQuestionnaires(int $userId): Collection
    {
        return $this->repository->getByUserId($userId);
    }

    /**
     * Get questionnaire by ID.
     */
    public function getById(int $id): ?Questionnaire
    {
        return $this->repository->findById($id);
    }

    /**
     * Analyze questionnaire with AI.
     */
    public function analyzeWithAI(Questionnaire $questionnaire): bool
    {
        $analysis = $this->openAIService->analyzeQuestionnaire($questionnaire->data);
        
        if ($analysis) {
            return $this->repository->updateAiAnalysis($questionnaire, $analysis);
        }
        
        return false;
    }

    /**
     * Get latest questionnaire for a user.
     */
    public function getLatestForUser(int $userId): ?Questionnaire
    {
        return $this->repository->getLatestByUserId($userId);
    }

    /**
     * Delete questionnaire.
     */
    public function delete(Questionnaire $questionnaire): bool
    {
        return $this->repository->delete($questionnaire);
    }
}
