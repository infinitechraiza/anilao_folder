<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\NewsletterWelcome;

class NewsletterController extends Controller
{
    /**
     * Subscribe to newsletter
     */
    public function subscribe(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->input('email');

        try {
            // Check if email already exists
            $existingSubscription = NewsletterSubscription::where('email', $email)->first();

            if ($existingSubscription) {
                if ($existingSubscription->is_active) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Email is already subscribed to our newsletter'
                    ], 409);
                } else {
                    // Reactivate existing subscription
                    $existingSubscription->update([
                        'is_active' => true,
                        'subscribed_at' => now()
                    ]);
                    $subscription = $existingSubscription;
                }
            } else {
                // Create new subscription
                $subscription = NewsletterSubscription::create([
                    'email' => $email,
                    'is_active' => true,
                    'subscribed_at' => now(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            }

            // Send welcome email (optional)
            try {
                Mail::to($email)->send(new NewsletterWelcome($subscription));
            } catch (\Exception $e) {
                // Log email error but don't fail the subscription
                Log::warning('Failed to send newsletter welcome email: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Successfully subscribed to newsletter!',
                'data' => [
                    'id' => $subscription->id,
                    'email' => $subscription->email,
                    'subscribed_at' => $subscription->subscribed_at
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('Newsletter subscription error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to subscribe. Please try again later.'
            ], 500);
        }
    }

    /**
     * Unsubscribe from newsletter
     */
    public function unsubscribe(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->input('email');

        try {
            $subscription = NewsletterSubscription::where('email', $email)->first();

            if (!$subscription) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email not found in our newsletter list'
                ], 404);
            }

            $subscription->update([
                'is_active' => false,
                'unsubscribed_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully unsubscribed from newsletter'
            ]);

        } catch (\Exception $e) {
            Log::error('Newsletter unsubscribe error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to unsubscribe. Please try again later.'
            ], 500);
        }
    }

    /**
     * Get newsletter statistics (admin only)
     */
    public function getStats(): JsonResponse
    {
        try {
            $stats = [
                'total_subscribers' => NewsletterSubscription::where('is_active', true)->count(),
                'total_unsubscribed' => NewsletterSubscription::where('is_active', false)->count(),
                'recent_subscribers' => NewsletterSubscription::where('is_active', true)
                    ->where('subscribed_at', '>=', now()->subDays(30))
                    ->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Newsletter stats error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve newsletter statistics'
            ], 500);
        }
    }
}
