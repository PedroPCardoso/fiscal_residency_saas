<?php

namespace App\Repositories;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Collection;

class SubscriptionRepository
{
    /**
     * Find subscription by ID.
     */
    public function findById(int $id): ?Subscription
    {
        return Subscription::find($id);
    }

    /**
     * Find subscription by Stripe subscription ID.
     */
    public function findByStripeSubscriptionId(string $stripeSubscriptionId): ?Subscription
    {
        return Subscription::where('stripe_subscription_id', $stripeSubscriptionId)->first();
    }

    /**
     * Get all subscriptions for a user.
     */
    public function getByUserId(int $userId): Collection
    {
        return Subscription::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get active subscription for a user.
     */
    public function getActiveByUserId(int $userId): ?Subscription
    {
        return Subscription::where('user_id', $userId)
            ->where('status', 'active')
            ->first();
    }

    /**
     * Create a new subscription.
     */
    public function create(array $data): Subscription
    {
        return Subscription::create($data);
    }

    /**
     * Update subscription.
     */
    public function update(Subscription $subscription, array $data): bool
    {
        return $subscription->update($data);
    }

    /**
     * Cancel subscription.
     */
    public function cancel(Subscription $subscription): bool
    {
        return $subscription->update([
            'status' => 'canceled',
            'ends_at' => now(),
        ]);
    }

    /**
     * Delete subscription.
     */
    public function delete(Subscription $subscription): bool
    {
        return $subscription->delete();
    }
}
