<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionnaireRequest;
use App\Services\QuestionnaireService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    protected QuestionnaireService $questionnaireService;

    public function __construct(QuestionnaireService $questionnaireService)
    {
        $this->questionnaireService = $questionnaireService;
    }

    /**
     * Get all questionnaires for authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $questionnaires = $this->questionnaireService->getUserQuestionnaires($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => $questionnaires,
        ]);
    }

    /**
     * Store a new questionnaire.
     */
    public function store(QuestionnaireRequest $request): JsonResponse
    {
        try {
            $questionnaire = $this->questionnaireService->create(
                $request->user()->id,
                $request->validated()['data']
            );

            return response()->json([
                'success' => true,
                'message' => 'Questionário criado com sucesso!',
                'data' => $questionnaire,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar questionário.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get specific questionnaire.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $questionnaire = $this->questionnaireService->getById($id);

        if (!$questionnaire || $questionnaire->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Questionário não encontrado.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $questionnaire,
        ]);
    }

    /**
     * Analyze questionnaire with AI.
     */
    public function analyze(Request $request, int $id): JsonResponse
    {
        $questionnaire = $this->questionnaireService->getById($id);

        if (!$questionnaire || $questionnaire->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Questionário não encontrado.',
            ], 404);
        }

        // Check if user has premium access
        if (!$request->user()->hasPremiumAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Esta funcionalidade requer plano Premium ou Pro.',
            ], 403);
        }

        try {
            $success = $this->questionnaireService->analyzeWithAI($questionnaire);

            if ($success) {
                $questionnaire->refresh();
                return response()->json([
                    'success' => true,
                    'message' => 'Análise realizada com sucesso!',
                    'data' => $questionnaire,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao analisar questionário com IA.',
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao analisar questionário.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete questionnaire.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $questionnaire = $this->questionnaireService->getById($id);

        if (!$questionnaire || $questionnaire->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Questionário não encontrado.',
            ], 404);
        }

        try {
            $this->questionnaireService->delete($questionnaire);

            return response()->json([
                'success' => true,
                'message' => 'Questionário excluído com sucesso!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir questionário.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
