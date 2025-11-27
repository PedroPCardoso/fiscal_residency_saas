<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;
use Stripe\Exception\ApiErrorException;

class StripeService
{
    protected StripeClient $stripe;
    
    // Plan pricing in cents
    const PLANS = [
        'free' => ['price' => 0, 'name' => 'Free Plan'],
        'premium' => ['price' => 4900, 'name' => 'Premium Plan', 'price_id' => null],
        'pro' => ['price' => 9900, 'name' => 'Pro Plan', 'price_id' => null],
    ];

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    /**
     * Create a Stripe customer.
     */
    public function createCustomer(string $email, string $name): ?string
    {
        try {
            $customer = $this->stripe->customers->create([
                'email' => $email,
                'name' => $name,
            ]);

            return $customer->id;
        } catch (ApiErrorException $e) {
            Log::error('Stripe Create Customer Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create a subscription.
     */
    public function createSubscription(string $customerId, string $plan): ?array
    {
        try {
            if (!isset(self::PLANS[$plan])) {
                throw new \InvalidArgumentException('Invalid plan');
            }

            // For demo purposes, we'll create a simple subscription
            // In production, you should create actual price IDs in Stripe Dashboard
            $subscription = $this->stripe->subscriptions->create([
                'customer' => $customerId,
                'items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => self::PLANS[$plan]['name'],
                        ],
                        'unit_amount' => self::PLANS[$plan]['price'],
                        'recurring' => [
                            'interval' => 'month',
                        ],
                    ],
                ]],
                'payment_behavior' => 'default_incomplete',
                'payment_settings' => ['save_default_payment_method' => 'on_subscription'],
                'expand' => ['latest_invoice.payment_intent'],
            ]);

            return [
                'subscription_id' => $subscription->id,
                'client_secret' => $subscription->latest_invoice->payment_intent->client_secret,
                'status' => $subscription->status,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe Create Subscription Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Cancel a subscription.
     */
    public function cancelSubscription(string $subscriptionId): bool
    {
        try {
            $this->stripe->subscriptions->cancel($subscriptionId, []);
            return true;
        } catch (ApiErrorException $e) {
            Log::error('Stripe Cancel Subscription Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update a subscription.
     */
    public function updateSubscription(string $subscriptionId, string $newPlan): bool
    {
        try {
            if (!isset(self::PLANS[$newPlan])) {
                throw new \InvalidArgumentException('Invalid plan');
            }

            $subscription = $this->stripe->subscriptions->retrieve($subscriptionId);
            
            $this->stripe->subscriptions->update($subscriptionId, [
                'items' => [[
                    'id' => $subscription->items->data[0]->id,
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => self::PLANS[$newPlan]['name'],
                        ],
                        'unit_amount' => self::PLANS[$newPlan]['price'],
                        'recurring' => [
                            'interval' => 'month',
                        ],
                    ],
                ]],
            ]);

            return true;
        } catch (ApiErrorException $e) {
            Log::error('Stripe Update Subscription Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Retrieve subscription.
     */
    public function getSubscription(string $subscriptionId): ?array
    {
        try {
            $subscription = $this->stripe->subscriptions->retrieve($subscriptionId);
            
            return [
                'id' => $subscription->id,
                'status' => $subscription->status,
                'current_period_end' => $subscription->current_period_end,
                'cancel_at_period_end' => $subscription->cancel_at_period_end,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe Get Subscription Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create a payment intent for one-time payments.
     */
    public function createPaymentIntent(int $amount, string $currency = 'usd'): ?array
    {
        try {
            $intent = $this->stripe->paymentIntents->create([
                'amount' => $amount,
                'currency' => $currency,
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            return [
                'client_secret' => $intent->client_secret,
                'id' => $intent->id,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe Create Payment Intent Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Construct webhook event.
     */
    public function constructWebhookEvent(string $payload, string $signature)
    {
        try {
            return \Stripe\Webhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            Log::error('Stripe Webhook Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get available plans.
     */
    public static function getPlans(): array
    {
        return self::PLANS;
    }
}
