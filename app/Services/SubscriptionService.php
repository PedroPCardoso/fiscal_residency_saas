<?php

namespace App\Services;

use App\Repositories\SubscriptionRepository;
use App\Repositories\UserRepository;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SubscriptionService
{
    protected SubscriptionRepository $repository;
    protected UserRepository $userRepository;
    protected StripeService $stripeService;

    public function __construct(
        SubscriptionRepository $repository,
        UserRepository $userRepository,
        StripeService $stripeService
    ) {
        $this->repository = $repository;
        $this->userRepository = $userRepository;
        $this->stripeService = $stripeService;
    }

    /**
     * Create a new subscription.
     */
    public function create(User $user, string $plan): ?array
    {
        // Create Stripe customer if doesn't exist
        if (!$user->stripe_customer_id) {
            $customerId = $this->stripeService->createCustomer($user->email, $user->name);
            if (!$customerId) {
                return null;
            }
            $this->userRepository->updateStripeCustomerId($user, $customerId);
            $user->refresh();
        }

        // Create Stripe subscription
        $stripeSubscription = $this->stripeService->createSubscription($user->stripe_customer_id, $plan);
        if (!$stripeSubscription) {
            return null;
        }

        // Create local subscription record
        $subscription = $this->repository->create([
            'user_id' => $user->id,
            'stripe_subscription_id' => $stripeSubscription['subscription_id'],
            'plan' => $plan,
            'status' => $stripeSubscription['status'],
        ]);

        // Update user subscription tier
        $this->userRepository->updateSubscriptionTier($user, $plan);

        return [
            'subscription' => $subscription,
            'client_secret' => $stripeSubscription['client_secret'],
        ];
    }

    /**
     * Cancel subscription.
     */
    public function cancel(Subscription $subscription): bool
    {
        if ($this->stripeService->cancelSubscription($subscription->stripe_subscription_id)) {
            $this->repository->cancel($subscription);
            
            // Update user tier to free
            $user = $subscription->user;
            $this->userRepository->updateSubscriptionTier($user, 'free');
            
            return true;
        }
        
        return false;
    }

    /**
     * Update subscription plan.
     */
    public function updatePlan(Subscription $subscription, string $newPlan): bool
    {
        if ($this->stripeService->updateSubscription($subscription->stripe_subscription_id, $newPlan)) {
            $subscription->update(['plan' => $newPlan]);
            
            // Update user tier
            $user = $subscription->user;
            $this->userRepository->updateSubscriptionTier($user, $newPlan);
            
            return true;
        }
        
        return false;
    }

    /**
     * Get user subscriptions.
     */
    public function getUserSubscriptions(int $userId): Collection
    {
        return $this->repository->getByUserId($userId);
    }

    /**
     * Get active subscription for user.
     */
    public function getActiveSubscription(int $userId): ?Subscription
    {
        return $this->repository->getActiveByUserId($userId);
    }

    /**
     * Handle Stripe webhook.
     */
    public function handleWebhook(string $payload, string $signature): void
    {
        $event = $this->stripeService->constructWebhookEvent($payload, $signature);

        switch ($event->type) {
            case 'customer.subscription.updated':
                $this->handleSubscriptionUpdated($event->data->object);
                break;
            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($event->data->object);
                break;
            case 'invoice.payment_succeeded':
                $this->handlePaymentSucceeded($event->data->object);
                break;
            case 'invoice.payment_failed':
                $this->handlePaymentFailed($event->data->object);
                break;
        }
    }

    /**
     * Handle subscription updated webhook.
     */
    private function handleSubscriptionUpdated($stripeSubscription): void
    {
        $subscription = $this->repository->findByStripeSubscriptionId($stripeSubscription->id);
        if ($subscription) {
            $subscription->update(['status' => $stripeSubscription->status]);
        }
    }

    /**
     * Handle subscription deleted webhook.
     */
    private function handleSubscriptionDeleted($stripeSubscription): void
    {
        $subscription = $this->repository->findByStripeSubscriptionId($stripeSubscription->id);
        if ($subscription) {
            $this->repository->cancel($subscription);
            $this->userRepository->updateSubscriptionTier($subscription->user, 'free');
        }
    }

    /**
     * Handle payment succeeded webhook.
     */
    private function handlePaymentSucceeded($invoice): void
    {
        // Log successful payment or send notification
    }

    /**
     * Handle payment failed webhook.
     */
    private function handlePaymentFailed($invoice): void
    {
        // Send payment failed notification to user
    }
}
