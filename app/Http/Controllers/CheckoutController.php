<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPrice;
use App\Services\CartService;
use App\Services\KodPurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;

class CheckoutController
{
    protected CartService $cartService;
    protected KodPurchaseService $kodPurchaseService;

    public function __construct(CartService $cartService, KodPurchaseService $kodPurchaseService)
    {
        $this->cartService = $cartService;
        $this->kodPurchaseService = $kodPurchaseService;
    }

    public function checkout(Request $request)
    {
        try {
            Log::info('Starting checkout process with Stripe API v2');

            $stripe = new \Stripe\StripeClient([
                'api_key' => config('services.stripe.secret'),
                'stripe_version' => '2025-05-28.basil',
            ]);
            
            $cartItems = \Cart::getContent();
            Log::info('Cart items retrieved', ['count' => $cartItems->count()]);

            $lineItems = [];
            $sessionMetadata = [];

            foreach ($cartItems as $index => $item) {
                $subscriptionPrice = SubscriptionPrice::find($item->attributes['subscription_price_id']);

                if (!$subscriptionPrice || !$subscriptionPrice->stripe_price_id) {
                    Log::error("Stripe Price ID not found for cart item.", [
                        'item_id' => $item->id, 
                        'subscription_price_id' => $item->attributes['subscription_price_id']
                    ]);
                    continue;
                }

                $itemType = $item->attributes['type'] ?? '';
                Log::info('Processing cart item', [
                    'item_id' => $item->id,
                    'type' => $itemType,
                    'stripe_price_id' => $subscriptionPrice->stripe_price_id
                ]);
                
                // Handle free Core subscription
                if ($itemType === 'kod_subscription' && 
                    isset($item->attributes['plan_name']) && 
                    strtolower($item->attributes['plan_name']) === 'core') {
                    // Create a shorter key to stay within Stripe's 40 character metadata key limit
                    $sessionMetadata[$item->id] = json_encode([
                        'type' => $itemType,
                        'kod_id' => $item->attributes['kod_id'] ?? null,
                        'subscription_plan_id' => $item->attributes['subscription_plan_id'],
                        'subscription_price_id' => $item->attributes['subscription_price_id'],
                        'is_free_core_subscription' => true
                    ]);
                    continue;
                }
                
                $lineItems[] = [
                    'price' => $subscriptionPrice->stripe_price_id,
                    'quantity' => $item->quantity,
                ];

                // Create a shorter key to stay within Stripe's 40 character metadata key limit
                $sessionMetadata[$item->id] = json_encode([
                    'type' => $itemType,
                    'kod_id' => $item->attributes['kod_id'] ?? null,
                    'subscription_plan_id' => $item->attributes['subscription_plan_id'] ?? null,
                    'subscription_price_id' => $item->attributes['subscription_price_id'],
                ]);
            }

            Log::info('Line items before empty check', ['line_items' => $lineItems]);

            if (empty($lineItems)) {
                Log::warning('No valid line items found, redirecting to cart');
                return redirect()->route('cart')->withErrors(['checkout' => 'No items to checkout.']);
            }

            $sessionParams = [
                'line_items' => $lineItems,
                'mode' => 'subscription',
                'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout.cancel'),
                'metadata' => $sessionMetadata,
                'payment_method_collection' => 'always',
                'subscription_data' => [
                    'metadata' => ['source' => 'kod_checkout'],
                ],
            ];

            Log::info('Creating Stripe checkout session with API v2', [
                'params' => array_merge(
                    $sessionParams, 
                    ['line_items' => count($lineItems) . ' items', 'metadata' => count($sessionMetadata) . ' metadata entries']
                )
            ]);

            $idempotencyKey = $request->session()->getId() . '_' . time();
            
            // Log metadata keys to ensure they're within limits
            Log::info('Metadata keys for checkout session', [
                'keys' => array_keys($sessionMetadata),
                'key_lengths' => array_map('strlen', array_keys($sessionMetadata))
            ]);
            
            $session = $stripe->checkout->sessions->create($sessionParams, ['idempotency_key' => $idempotencyKey]);
            
            Log::info('Stripe checkout session created', [
                'session_id' => $session->id,
                'url' => $session->url
            ]);

            return redirect($session->url);
        } catch (ApiErrorException $e) {
            Log::error('Stripe checkout error: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('cart')->withErrors([
                'checkout' => 'An error occurred during checkout. Please try again or contact support.'
            ]);
        }
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        
        if (!$sessionId) {
            return redirect()->route('cart')
                ->withErrors(['checkout' => 'Missing checkout session ID']);
        }
        
        try {
            $stripe = new \Stripe\StripeClient([
                'api_key' => config('services.stripe.secret'),
                'stripe_version' => '2025-05-28.basil',
            ]);

            $session = $stripe->checkout->sessions->retrieve($sessionId, [
                'expand' => ['line_items', 'line_items.data.price.product', 'subscription'],
            ]);

            if ($session->payment_status === 'paid') {
                $this->processCheckoutSuccess($session);
                $this->cartService->clear();
                return redirect()->route('filament.app.pages.checkout-success', ['session_id' => $sessionId]);
            } else {
                Log::warning('Unpaid session', ['session_id' => $sessionId]);
                return redirect()->route('cart')->withErrors(['checkout' => 'Payment was not completed.']);
            }
        } catch (ApiErrorException $e) {
            Log::error('Error processing checkout success: ' . $e->getMessage(), [
                'session_id' => $sessionId,
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return redirect()->route('cart')->withErrors([
                'checkout' => 'An error occurred while processing your payment. Please contact support.'
            ]);
        }
    }

    private function processCheckoutSuccess($session): void
    {
        $sessionGlobalMetadata = $session->metadata ? $session->metadata->toArray() : [];
        $stripeLineItems = $session->line_items && $session->line_items->data ? $session->line_items->data : [];
        
        Log::info('Processing checkout success', [
            'session_id' => $session->id,
            'metadata_keys' => array_keys($sessionGlobalMetadata),
            'line_items_count' => count($stripeLineItems)
        ]);
        
        foreach ($stripeLineItems as $index => $stripeLineItem) {
            // Extract metadata using the new hash-based key format
            $metadataKey = null;
            $itemMetadataJson = null;
            
            // Look for a key that starts with 'item_' and contains metadata for this index
            foreach ($sessionGlobalMetadata as $key => $value) {
                if (strpos($key, 'item_') === 0) {
                    $decodedValue = json_decode($value, true);
                    if ($decodedValue && isset($decodedValue['subscription_price_id'])) {
                        // Found a matching item
                        $metadataKey = $key;
                        $itemMetadataJson = $value;
                        break;
                    }
                }
            }
            
            if (!$itemMetadataJson) {
                Log::warning("Missing metadata for line item index {$index} in session {$session->id}.");
                continue;
            }
            
            $itemSpecificMetadata = json_decode($itemMetadataJson, true);
            
            if (!$itemSpecificMetadata) {
                Log::error("Failed to decode metadata for line item index {$index} in session {$session->id}. JSON: " . $itemMetadataJson);
                continue;
            }

            $type = $itemSpecificMetadata['type'] ?? '';
            $kodId = $itemSpecificMetadata['kod_id'] ?? null;
            $subscriptionPlanId = $itemSpecificMetadata['subscription_plan_id'] ?? null;
            
            if ($kodId && $subscriptionPlanId) {
                $this->kodPurchaseService->processSubscription(
                    $type,
                    $kodId, 
                    $subscriptionPlanId,
                    $session->subscription ?? null,
                    $itemSpecificMetadata
                );
            } else {
                Log::warning("Missing kod_id or subscription_plan_id for item in session {$session->id}", [
                    'metadata' => $itemSpecificMetadata,
                ]);
            }
        }
        
        // Process free Core subscriptions
        foreach ($sessionGlobalMetadata as $key => $value) {
            if (strpos($key, 'item_') === 0) {
                $skippedItemMetadata = json_decode($value, true);
                
                if (!$skippedItemMetadata) {
                    continue;
                }
                
                if (isset($skippedItemMetadata['is_free_core_subscription']) && 
                    $skippedItemMetadata['is_free_core_subscription'] === true) {
                    
                    $kodId = $skippedItemMetadata['kod_id'] ?? null;
                    $subscriptionPlanId = $skippedItemMetadata['subscription_plan_id'] ?? null;
                    
                    if ($kodId && $subscriptionPlanId) {
                        $this->kodPurchaseService->processFreeCorePlan(
                            $kodId, 
                            $subscriptionPlanId,
                            $skippedItemMetadata
                        );
                    }
                }
            }
        }
    }

    public function cancel()
    {
        return redirect()->route('cart')->with('warning', 'Checkout was cancelled.');
    }
}