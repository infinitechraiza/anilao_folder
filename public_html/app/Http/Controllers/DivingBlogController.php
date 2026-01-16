<?php
// Laravel Controller for Diving Blog Posts
// Save as: app/Http/Controllers/DivingBlogController.php

namespace App\Http\Controllers;

use App\Models\DivingBlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DivingBlogController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = DivingBlogPost::query();

            // Search functionality
            if ($request->has('search') && $request->search) {
                $query->search($request->search);
            }

            // Category filter
            if ($request->has('category') && $request->category !== 'all') {
                $query->byCategory($request->category);
            }

            // Status filter
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // For public API, only show published posts
            if ($request->is('api/public/*')) {
                $query->published();
            }

            $blogs = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'blogs' => $blogs,
                'total' => $blogs->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch diving blog posts',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'content' => 'nullable|string',
                'category' => 'required|in:scuba-diving,freediving,underwater-photography,marine-life,dive-sites,diving-equipment,diving-safety,diving-courses',
                'duration' => 'nullable|string|max:20',
                'status' => 'required|in:published,draft,archived',
                'video' => 'nullable|file|mimes:mp4,avi,mov,wmv|max:102400', // 100MB max
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240' // 10MB max
            ]);

            $blogPost = new DivingBlogPost($validated);

            // Handle video upload to public path
            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $videoName = time() . '_' . Str::random(10) . '.' . $video->getClientOriginalExtension();
                $video->move(public_path('videos/diving'), $videoName);
                $blogPost->video_url = '/videos/diving/' . $videoName;
            }

            // Handle thumbnail upload to public path
            if ($request->hasFile('thumbnail')) {
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = time() . '_' . Str::random(10) . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move(public_path('images/diving'), $thumbnailName);
                $blogPost->thumbnail_url = '/images/diving/' . $thumbnailName;
            }

            $blogPost->save();

            return response()->json([
                'success' => true,
                'message' => 'Diving blog post created successfully',
                'blog' => $blogPost
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create diving blog post',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $blog = DivingBlogPost::findOrFail($id);
            
            // Increment views
            $blog->increment('views');

            return response()->json([
                'success' => true,
                'blog' => $blog
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Diving blog post not found'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $blog = DivingBlogPost::findOrFail($id);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'content' => 'nullable|string',
                'category' => 'required|in:scuba-diving,freediving,underwater-photography,marine-life,dive-sites,diving-equipment,diving-safety,diving-courses',
                'duration' => 'nullable|string|max:20',
                'status' => 'required|in:published,draft,archived',
                'video' => 'nullable|file|mimes:mp4,avi,mov,wmv|max:102400',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
            ]);

            // Handle video upload
            if ($request->hasFile('video')) {
                // Delete old video if exists
                if ($blog->video_url && file_exists(public_path($blog->video_url))) {
                    unlink(public_path($blog->video_url));
                }

                $video = $request->file('video');
                $videoName = time() . '_' . Str::random(10) . '.' . $video->getClientOriginalExtension();
                $video->move(public_path('videos/diving'), $videoName);
                $validated['video_url'] = '/videos/diving/' . $videoName;
            }

            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                // Delete old thumbnail if exists
                if ($blog->thumbnail_url && file_exists(public_path($blog->thumbnail_url))) {
                    unlink(public_path($blog->thumbnail_url));
                }

                $thumbnail = $request->file('thumbnail');
                $thumbnailName = time() . '_' . Str::random(10) . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move(public_path('images/diving'), $thumbnailName);
                $validated['thumbnail_url'] = '/images/diving/' . $thumbnailName;
            }

            $blog->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Diving blog post updated successfully',
                'blog' => $blog
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update diving blog post',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $blog = DivingBlogPost::findOrFail($id);

            // Delete associated files
            if ($blog->video_url && file_exists(public_path($blog->video_url))) {
                unlink(public_path($blog->video_url));
            }
            if ($blog->thumbnail_url && file_exists(public_path($blog->thumbnail_url))) {
                unlink(public_path($blog->thumbnail_url));
            }

            $blog->delete();

            return response()->json([
                'success' => true,
                'message' => 'Diving blog post deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete diving blog post',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function like($id)
    {
        try {
            $blog = DivingBlogPost::findOrFail($id);
            $blog->increment('likes');

            return response()->json([
                'success' => true,
                'likes' => $blog->likes
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to like post'
            ], 500);
        }
    }
}
