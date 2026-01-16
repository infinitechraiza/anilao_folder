<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class TestimonialController extends Controller
{
    /**
     * Display a listing of testimonials
     */
    public function index(Request $request): JsonResponse
    {
        $query = Testimonial::query();

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by rating
        if ($request->has('min_rating')) {
            $query->where('rating', '>=', $request->min_rating);
        }

        // Order by creation date (newest first)
        $query->orderBy('created_at', 'desc');

        // Limit results
        $limit = $request->get('limit', 20);
        $testimonials = $query->limit($limit)->get();

        return response()->json([
            'success' => true,
            'data' => $testimonials,
            'count' => $testimonials->count()
        ]);
    }

    /**
     * Store a newly created testimonial
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'location' => 'nullable|string|max:255',
            'diving_experience' => ['nullable', Rule::in(['beginner', 'intermediate', 'advanced', 'expert'])],
            'rating' => 'required|integer|min:1|max:5',
            'testimonial' => 'required|string|min:10|max:2000',
            'course_taken' => 'nullable|string|max:255',
        ]);

        try {
            $testimonial = Testimonial::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'location' => $validated['location'] ?? null,
                'diving_experience' => $validated['diving_experience'] ?? null,
                'rating' => $validated['rating'],
                'testimonial' => $validated['testimonial'],
                'course_taken' => $validated['course_taken'] ?? null,
                'status' => 'pending', // Default to pending for moderation
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Testimonial submitted successfully and is pending approval.',
                'data' => $testimonial
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit testimonial. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Display the specified testimonial
     */
    public function show(Testimonial $testimonial): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $testimonial
        ]);
    }



    /**
 * Update the specified testimonial
 */
public function update(Request $request, Testimonial $testimonial): JsonResponse
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'location' => 'nullable|string|max:255',
        'diving_experience' => ['nullable', Rule::in(['beginner', 'intermediate', 'advanced', 'expert'])],
        'rating' => 'required|integer|min:1|max:5',
        'testimonial' => 'required|string|min:10|max:2000',
        'course_taken' => 'nullable|string|max:255',
        'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
    ]);

    try {
        $testimonial->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'location' => $validated['location'] ?? null,
            'diving_experience' => $validated['diving_experience'] ?? null,
            'rating' => $validated['rating'],
            'testimonial' => $validated['testimonial'],
            'course_taken' => $validated['course_taken'] ?? null,
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial updated successfully.',
            'data' => $testimonial
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update testimonial.',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}




    /**
     * Update testimonial status (for admin use)
     */
    public function updateStatus(Request $request, Testimonial $testimonial): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $testimonial->update([
            'status' => $validated['status'],
            'moderated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial status updated successfully.',
            'data' => $testimonial
        ]);
    }

    /**
     * Remove the specified testimonial
     */
    public function destroy(Testimonial $testimonial): JsonResponse
    {
        try {
            $testimonial->delete();

            return response()->json([
                'success' => true,
                'message' => 'Testimonial deleted successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete testimonial.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get testimonial statistics
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => Testimonial::count(),
            'pending' => Testimonial::where('status', 'pending')->count(),
            'approved' => Testimonial::where('status', 'approved')->count(),
            'rejected' => Testimonial::where('status', 'rejected')->count(),
            'average_rating' => round(Testimonial::where('status', 'approved')->avg('rating'), 2),
            'rating_distribution' => [
                '5_stars' => Testimonial::where('status', 'approved')->where('rating', 5)->count(),
                '4_stars' => Testimonial::where('status', 'approved')->where('rating', 4)->count(),
                '3_stars' => Testimonial::where('status', 'approved')->where('rating', 3)->count(),
                '2_stars' => Testimonial::where('status', 'approved')->where('rating', 2)->count(),
                '1_star' => Testimonial::where('status', 'approved')->where('rating', 1)->count(),
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
