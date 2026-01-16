<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DiveSite;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DiveSiteController extends Controller
{
    /**
     * Display a listing of dive sites
     */
    public function index(Request $request): JsonResponse
    {
        $query = DiveSite::query();

        // Filter by active status
        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        // Filter by featured status
        if ($request->has('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('marine_life', 'like', "%{$search}%");
            });
        }

        // Filter by difficulty
        if ($request->has('difficulty') && $request->difficulty) {
            $query->where('difficulty_level', $request->difficulty);
        }

        // Order results
        $query->ordered();

        // Paginate or get all
        if ($request->has('per_page')) {
            $diveSites = $query->paginate($request->per_page);
        } else {
            $diveSites = $query->get();
        }

        return response()->json([
            'success' => true,
            'data' => $diveSites,
        ]);
    }

    /**
     * Store a newly created dive site
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'depth_min' => 'required|integer|min:0',
            'depth_max' => 'required|integer|min:0|gte:depth_min',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'visibility' => 'required|integer|min:0',
            'best_time_to_visit' => 'required|string|max:255',
            'marine_life' => 'required|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
           'image' => 'nullable|mimes:jpeg,png,jpg,gif,webp,tiff,svg|max:20048',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // Move to public/uploads/dive-sites directory
            $destinationPath = public_path('uploads/dive-sites');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $image->move($destinationPath, $filename);
            $data['image'] = $filename;
        }

        $diveSite = DiveSite::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Dive site created successfully',
            'data' => $diveSite,
        ], 201);
    }

    /**
     * Display the specified dive site
     */
    public function show(DiveSite $diveSite): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $diveSite,
        ]);
    }

    /**
     * Update the specified dive site
     */
    public function update(Request $request, DiveSite $diveSite): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'location' => 'sometimes|required|string|max:255',
            'depth_min' => 'sometimes|required|integer|min:0',
            'depth_max' => 'sometimes|required|integer|min:0|gte:depth_min',
            'difficulty_level' => 'sometimes|required|in:beginner,intermediate,advanced',
            'visibility' => 'sometimes|required|integer|min:0',
            'best_time_to_visit' => 'sometimes|required|string|max:255',
            'marine_life' => 'sometimes|required|string',
            'is_featured' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($diveSite->image) {
                $oldImagePath = public_path('uploads/dive-sites/' . $diveSite->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $image = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // Move to public/uploads/dive-sites directory
            $destinationPath = public_path('uploads/dive-sites');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $image->move($destinationPath, $filename);
            $data['image'] = $filename;
        }

        $diveSite->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Dive site updated successfully',
            'data' => $diveSite,
        ]);
    }

    /**
     * Remove the specified dive site
     */
    public function destroy(DiveSite $diveSite): JsonResponse
    {
        if ($diveSite->image) {
            $imagePath = public_path('uploads/dive-sites/' . $diveSite->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $diveSite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dive site deleted successfully',
        ]);
    }

    /**
     * Get dive site statistics
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => DiveSite::count(),
            'active' => DiveSite::active()->count(),
            'featured' => DiveSite::featured()->count(),
            'by_difficulty' => [
                'beginner' => DiveSite::where('difficulty_level', 'beginner')->count(),
                'intermediate' => DiveSite::where('difficulty_level', 'intermediate')->count(),
                'advanced' => DiveSite::where('difficulty_level', 'advanced')->count(),
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
