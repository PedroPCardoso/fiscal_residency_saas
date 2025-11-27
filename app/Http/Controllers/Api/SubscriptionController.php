<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionRequest;
use App\Services\SubscriptionService;
use App\Services\StripeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Get user subscriptions.
     */
    public function index(Request $request): JsonResponse
    {
        $subscriptions = $this->subscriptionService->getUserSubscriptions($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => $subscriptions,
        ]);
    }

    /**
     * Get active subscription.
     */
    public function active(Request $request): JsonResponse
    {
        $subscription = $this->subscriptionService->getActiveSubscription($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => $subscription,
        ]);
    }

    /**
     * Create new subscription.
     */
    public function store(SubscriptionRequest $request): JsonResponse
    {
        try {
            $result = $this->subscriptionService->create(
                $request->user(),
                $request->input('plan')
            );

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao criar assinatura.',
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Assinatura criada com sucesso!',
                'data' => $result,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar assinatura.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel subscription.
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $subscription = $this->subscriptionService->getActiveSubscription($request->user()->id);

        if (!$subscription || $subscription->id !== $id) {
            return response()->json([
                'success' => false,
                'message' => 'Assinatura não encontrada.',
            ], 404);
        }

        try {
            $success = $this->subscriptionService->cancel($subscription);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'Assinatura cancelada com sucesso!',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao cancelar assinatura.',
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao cancelar assinatura.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available plans.
     */
    public function plans(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => StripeService::getPlans(),
        ]);
    }

    /**
     * Handle Stripe webhook.
     */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        try {
            $this->subscriptionService->handleWebhook($payload, $signature);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
