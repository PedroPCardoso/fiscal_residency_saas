<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaxCalculationRequest;
use App\Services\TaxCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaxCalculatorController extends Controller
{
    protected TaxCalculationService $taxCalculationService;

    public function __construct(TaxCalculationService $taxCalculationService)
    {
        $this->taxCalculationService = $taxCalculationService;
    }

    /**
     * Get all tax calculations for authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $calculations = $this->taxCalculationService->getUserCalculations($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => $calculations,
        ]);
    }

    /**
     * Calculate tax comparison.
     */
    public function calculate(TaxCalculationRequest $request): JsonResponse
    {
        try {
            $calculation = $this->taxCalculationService->calculate(
                $request->user()->id,
                $request->input('current_country'),
                $request->input('target_country'),
                $request->input('income')
            );

            return response()->json([
                'success' => true,
                'message' => 'Cálculo realizado com sucesso!',
                'data' => $calculation,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao calcular impostos.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get specific tax calculation.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $calculation = $this->taxCalculationService->getById($id);

        if (!$calculation || $calculation->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Cálculo não encontrado.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $calculation,
        ]);
    }

    /**
     * Get available countries.
     */
    public function countries(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => TaxCalculationService::getAvailableCountries(),
        ]);
    }

    /**
     * Delete tax calculation.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $calculation = $this->taxCalculationService->getById($id);

        if (!$calculation || $calculation->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Cálculo não encontrado.',
            ], 404);
        }

        try {
            $this->taxCalculationService->delete($calculation);

            return response()->json([
                'success' => true,
                'message' => 'Cálculo excluído com sucesso!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir cálculo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
