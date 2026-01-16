<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\CertificationApplication;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::orderBy('level')->get();

        return response()->json([
            'success' => true,
            'certifications' => $certifications
        ]);
    }

    /**
     * Store a newly created certification (Admin)
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'level' => 'required|string|in:Beginner,Intermediate,Advanced,Professional',
            'description' => 'required|string',
            'prerequisites' => 'nullable|array',
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'min_age' => 'required|integer|min:8|max:100',
            'max_depth' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();
            
            // Handle prerequisites array
            if ($request->has('prerequisites')) {
                $data['prerequisites'] = is_array($request->prerequisites) 
                    ? $request->prerequisites 
                    : json_decode($request->prerequisites, true) ?? [];
            } else {
                $data['prerequisites'] = [];
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                
                // Create directory if it doesn't exist
                $directory = 'images/certificates';
                if (!file_exists(public_path($directory))) {
                    mkdir(public_path($directory), 0755, true);
                }
                
                // Move image to public directory
                $image->move(public_path($directory), $imageName);
                $data['image'] = $directory . '/' . $imageName;
            }

            $certification = Certification::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Certification created successfully',
                'certification' => $certification
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create certification',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified certification (Admin)
     */
    public function show($id): JsonResponse
    {
        try {
            $certification = Certification::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'certification' => $certification
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Certification not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified certification (Admin)
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'level' => 'required|string|in:Beginner,Intermediate,Advanced,Professional',
            'description' => 'required|string',
            'prerequisites' => 'nullable|array',
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'min_age' => 'required|integer|min:8|max:100',
            'max_depth' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $certification = Certification::findOrFail($id);
            $data = $request->all();
            
            // Handle prerequisites array
            if ($request->has('prerequisites')) {
                $data['prerequisites'] = is_array($request->prerequisites) 
                    ? $request->prerequisites 
                    : json_decode($request->prerequisites, true) ?? [];
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($certification->image && file_exists(public_path($certification->image))) {
                    unlink(public_path($certification->image));
                }

                $image = $request->file('image');
                $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                
                // Create directory if it doesn't exist
                $directory = 'images/certificates';
                if (!file_exists(public_path($directory))) {
                    mkdir(public_path($directory), 0755, true);
                }
                
                // Move image to public directory
                $image->move(public_path($directory), $imageName);
                $data['image'] = $directory . '/' . $imageName;
            }

            $certification->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Certification updated successfully',
                'certification' => $certification
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update certification',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified certification (Admin)
     */
    public function destroy($id): JsonResponse
    {
        try {
            $certification = Certification::findOrFail($id);
            
            // Delete associated image if exists
            if ($certification->image && file_exists(public_path($certification->image))) {
                unlink(public_path($certification->image));
            }
            
            $certification->delete();

            return response()->json([
                'success' => true,
                'message' => 'Certification deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete certification',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Existing methods for user applications
    public function apply(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'certification_id' => 'required|exists:certifications,id',
            'preferred_start_date' => 'required|date|after_or_equal:today',
            'diving_experience_years' => 'required|integer|min:0',
            'total_dives' => 'required|integer|min:0',
            'deepest_dive' => 'required|integer|min:0',
            'last_dive_date' => 'nullable|date',
            'medical_conditions' => 'nullable|string',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'emergency_contact_relationship' => 'required|string|max:100',
            'payment_method' => 'required|string|in:gcash,maya,bank,cash',
            'screenshot_payment' => 'required_unless:payment_method,cash|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if user already has a pending application for this certification
        $existingApplication = CertificationApplication::where('user_id', $request->user()->id)
            ->where('certification_id', $request->certification_id)
            ->where('status', 'pending')
            ->exists();

        if ($existingApplication) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a pending application for this certification'
            ], 422);
        }

        $data = [
            'user_id' => $request->user()->id,
            'certification_id' => $request->certification_id,
            'preferred_start_date' => $request->preferred_start_date,
            'diving_experience_years' => $request->diving_experience_years,
            'total_dives' => $request->total_dives,
            'deepest_dive' => $request->deepest_dive,
            'last_dive_date' => $request->last_dive_date,
            'medical_conditions' => $request->medical_conditions,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_phone' => $request->emergency_contact_phone,
            'emergency_contact_relationship' => $request->emergency_contact_relationship,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ];

        // Handle payment screenshot upload
        if ($request->hasFile('screenshot_payment')) {
            $image = $request->file('screenshot_payment');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // Create directory if it doesn't exist
            $directory = 'payment_screenshots';
            if (!file_exists(public_path($directory))) {
                mkdir(public_path($directory), 0755, true);
            }
            
            // Move image to public directory
            $image->move(public_path($directory), $imageName);
            $data['screenshot_payment'] = $directory . '/' . $imageName;
        }

        $application = CertificationApplication::create($data);

        $application->load(['certification', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Certification application submitted successfully',
            'application' => $application
        ], 201);
    }

    public function getUserApplications($userId)
    {
        $applications = CertificationApplication::where('user_id', $userId)
            ->with(['certification'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'applications' => $applications
        ]);
    }

    public function updateApplication(Request $request, $id)
    {
        $application = CertificationApplication::find($id);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        $request->validate([
            'status' => 'sometimes|in:pending,approved,rejected,completed',
            'instructor_notes' => 'sometimes|string',
        ]);

        $application->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Application updated successfully',
            'application' => $application
        ]);
    }

    public function getApplications()
    {
        try {
            Log::info('Fetching certification applications');
            
            $applications = CertificationApplication::with(['certification', 'user'])
                ->orderBy('created_at', 'desc')
                ->get();

            Log::info('Found ' . $applications->count() . ' applications');

            return response()->json([
                'success' => true,
                'applications' => $applications,
                'count' => $applications->count()
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching applications: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch applications',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateApplicationStatus(Request $request, $id)
    {
        Log::info("=== STATUS UPDATE REQUEST ===");
        Log::info("Application ID: " . $id);
        Log::info("Request data: " . json_encode($request->all()));
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:pending,approved,ongoing,completed,cancelled,rejected'
        ]);

        if ($validator->fails()) {
            Log::error("Validation failed: " . json_encode($validator->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            Log::info("Looking for application with ID: " . $id);
            
            $application = CertificationApplication::find($id);
            
            if (!$application) {
                Log::error("Application not found with ID: " . $id);
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found',
                    'error' => 'No application exists with ID: ' . $id
                ], 404);
            }
            
            Log::info("Found application: " . json_encode($application->toArray()));
            
            $oldStatus = $application->status;
            $newStatus = $request->status;
            
            $application->update(['status' => $newStatus]);
            
            Log::info("Status updated from '{$oldStatus}' to '{$newStatus}'");
            
            $application->load(['certification', 'user']);
            
            Log::info("Successfully updated application status");

            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully',
                'application' => $application
            ]);
            
        } catch (\Exception $e) {
            Log::error("=== STATUS UPDATE ERROR ===");
            Log::error("Error message: " . $e->getMessage());
            Log::error("Error file: " . $e->getFile());
            Log::error("Error line: " . $e->getLine());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update application status',
                'error' => $e->getMessage(),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            ], 500);
        }
    }
}
