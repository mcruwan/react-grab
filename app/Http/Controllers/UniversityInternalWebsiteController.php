<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\UniversityInternalWebsite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UniversityInternalWebsiteController extends Controller
{
    /**
     * Get all internal websites for a university.
     */
    public function index(University $university)
    {
        $websites = $university->internalWebsites()
            ->orderByDesc('is_default')
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $websites,
        ]);
    }

    /**
     * Store a new internal website.
     */
    public function store(Request $request, University $university)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to add internal websites. View-only access.',
            ], 403);
        }

        $validated = $request->validate([
            'url' => 'required|url|max:500',
            'label' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1990|max:' . (date('Y') + 5),
            'is_default' => 'boolean',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['university_id'] = $university->id;

        DB::beginTransaction();
        try {
            // If this is set as default, unset all other defaults
            if (!empty($validated['is_default'])) {
                $university->internalWebsites()->update(['is_default' => false]);
            }

            // If this is the first internal website, make it default
            if ($university->internalWebsites()->count() === 0) {
                $validated['is_default'] = true;
            }

            $website = UniversityInternalWebsite::create($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Internal website added successfully.',
                'data' => $website,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to add internal website: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update an internal website.
     */
    public function update(Request $request, University $university, UniversityInternalWebsite $internalWebsite)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit internal websites. View-only access.',
            ], 403);
        }

        // Ensure the website belongs to the university
        if ($internalWebsite->university_id !== $university->id) {
            return response()->json([
                'success' => false,
                'message' => 'Internal website does not belong to this university.',
            ], 404);
        }

        $validated = $request->validate([
            'url' => 'required|url|max:500',
            'label' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1990|max:' . (date('Y') + 5),
            'is_default' => 'boolean',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            // If this is set as default, unset all other defaults
            if (!empty($validated['is_default'])) {
                $university->internalWebsites()
                    ->where('id', '!=', $internalWebsite->id)
                    ->update(['is_default' => false]);
            }

            $internalWebsite->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Internal website updated successfully.',
                'data' => $internalWebsite->fresh(),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update internal website: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete an internal website.
     */
    public function destroy(University $university, UniversityInternalWebsite $internalWebsite)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete internal websites. View-only access.',
            ], 403);
        }

        // Ensure the website belongs to the university
        if ($internalWebsite->university_id !== $university->id) {
            return response()->json([
                'success' => false,
                'message' => 'Internal website does not belong to this university.',
            ], 404);
        }

        $wasDefault = $internalWebsite->is_default;

        $internalWebsite->delete();

        // If deleted website was default, set another one as default
        if ($wasDefault) {
            $newDefault = $university->internalWebsites()
                ->orderByDesc('year')
                ->orderByDesc('created_at')
                ->first();
            
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Internal website deleted successfully.',
        ]);
    }

    /**
     * Set an internal website as the default.
     */
    public function setDefault(University $university, UniversityInternalWebsite $internalWebsite)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to modify internal websites. View-only access.',
            ], 403);
        }

        // Ensure the website belongs to the university
        if ($internalWebsite->university_id !== $university->id) {
            return response()->json([
                'success' => false,
                'message' => 'Internal website does not belong to this university.',
            ], 404);
        }

        $internalWebsite->setAsDefault();

        return response()->json([
            'success' => true,
            'message' => 'Default internal website updated successfully.',
            'data' => $internalWebsite->fresh(),
        ]);
    }
}
