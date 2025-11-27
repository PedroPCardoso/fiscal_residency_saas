<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RoadmapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoadmapController extends Controller
{
    protected RoadmapService $roadmapService;

    public function __construct(RoadmapService $roadmapService)
    {
        $this->roadmapService = $roadmapService;
    }

    /**
     * Get all roadmaps for authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $roadmaps = $this->roadmapService->getUserRoadmaps($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => $roadmaps,
        ]);
    }

    /**
     * Generate roadmap from questionnaire.
     */
    public function generateFromQuestionnaire(Request $request): JsonResponse
    {
        // Check if user has premium access
        if (!$request->user()->hasPremiumAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Esta funcionalidade requer plano Premium ou Pro.',
            ], 403);
        }

        $request->validate([
            'questionnaire_id' => ['required', 'integer', 'exists:questionnaires,id'],
        ]);

        try {
            $roadmap = $this->roadmapService->generateFromQuestionnaire(
                $request->user()->id,
                $request->input('questionnaire_id')
            );

            if (!$roadmap) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao gerar roadmap.',
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Roadmap gerado com sucesso!',
                'data' => $roadmap,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar roadmap.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate roadmap from custom data.
     */
    public function generateFromData(Request $request): JsonResponse
    {
        // Check if user has pro access
        if (!$request->user()->hasProAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Esta funcionalidade requer plano Pro.',
            ], 403);
        }

        $request->validate([
            'data' => ['required', 'array'],
        ]);

        try {
            $roadmap = $this->roadmapService->generateFromData(
                $request->user()->id,
                $request->input('data')
            );

            if (!$roadmap) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao gerar roadmap.',
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Roadmap gerado com sucesso!',
                'data' => $roadmap,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar roadmap.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get specific roadmap.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $roadmap = $this->roadmapService->getById($id);

        if (!$roadmap || $roadmap->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Roadmap não encontrado.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $roadmap,
        ]);
    }

    /**
     * Delete roadmap.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $roadmap = $this->roadmapService->getById($id);

        if (!$roadmap || $roadmap->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Roadmap não encontrado.',
            ], 404);
        }

        try {
            $this->roadmapService->delete($roadmap);

            return response()->json([
                'success' => true,
                'message' => 'Roadmap excluído com sucesso!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir roadmap.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
