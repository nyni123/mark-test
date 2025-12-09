<?php

namespace App\Http\Controllers\campaigns;

use App\Http\Controllers\Controller;
use App\Models\DeliverableGuideline;
use App\Models\Deliverable;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\DeliverableGuidelineCreator;

class DeliverableGuidelinesController extends Controller
{
    /**
     * Get guidelines for a specific deliverable
     */
    public function getGuidelines($deliverableId): JsonResponse
    {
        try {
            $guidelines = DeliverableGuideline::where('deliverable_id', $deliverableId)
                ->select('id', 'deliverable_id', 'details', 'type', 'file', 'file_type')
                ->get()
                ->map(function ($guideline) {
                    return [
                        'id' => $guideline->id,
                        'deliverable_id' => $guideline->deliverable_id,
                        'details' => $guideline->details,
                        'type' => $guideline->type,
                        'file' => $guideline->file,
                        'file_type' => $guideline->file_type
                    ];
                });

            return response()->json([
                'success' => true,
                'guidelines' => $guidelines
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching guidelines: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getGuideline($guidelineId): JsonResponse
    {
        try {
            $guideline = DeliverableGuideline::with('creators')->findOrFail($guidelineId);
            
            return response()->json([
                'success' => true,
                'guideline' => [
                    'id' => $guideline->id,
                    'deliverable_id' => $guideline->deliverable_id,
                    'details' => $guideline->details,
                    'type' => $guideline->type,
                    'file' => $guideline->file,
                    'file_type' => $guideline->file_type,
                    'creators' => $guideline->creators->map(function($creator) {
                        return [
                            'id' => $creator->id,
                            'name' => $creator->name,
                            'email' => $creator->email
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching guideline: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new guideline
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'deliverable_id' => 'required|exists:deliverables,id',
                'details' => 'nullable|string',
                'type' => 'required|in:guideline,requirement',
                'creator_ids' => 'nullable|array',
                'creator_ids.*' => 'exists:campaigns_users,id',
                'file' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,pdf|max:102400'
            ]);

            $guideline = new DeliverableGuideline();
            $guideline->deliverable_id = $validated['deliverable_id'];
            $guideline->details = $validated['details'];
            $guideline->type = $validated['type'];

            if ($request->hasFile('file')) {
                $storagePath = 'content_guidelines/deliverable_' . $validated['deliverable_id'];
                $timestamp = now()->format('Ymd_His');
                $filename = Str::slug($validated['details']) . '_' . $timestamp . '.' . $request->file('file')->getClientOriginalExtension();

                $filePath = $request->file('file')->storeAs($storagePath, $filename, 'public');
                $guideline->file = $filePath;
                $guideline->file_type = $request->file('file')->getClientOriginalExtension();
            }

            $guideline->save();

            if ($request->has('creator_ids') && is_array($request->creator_ids)) {
                foreach ($request->creator_ids as $creatorId) {
                    DeliverableGuidelineCreator::create([
                        'guideline_id' => $guideline->id,
                        'campaign_user_id' => $creatorId
                    ]);
                }
            }

            $guideline->load('creators');

            return response()->json([
                'success' => true,
                'message' => 'Guideline created successfully',
                'guideline' => [
                    'id' => $guideline->id,
                    'details' => $guideline->details,
                    'type' => $guideline->type,
                    'file' => $guideline->file,
                    'file_type' => $guideline->file_type,
                    'creators' => $guideline->creators->map(function($creator) {
                        return [
                            'id' => $creator->id,
                            'name' => $creator->name,
                            'email' => $creator->email
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating guideline: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'details' => 'nullable|string',
                'type' => 'required|in:guideline,requirement',
                'creator_ids' => 'nullable|array',
                'creator_ids.*' => 'exists:campaigns_users,id',
                'file' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,pdf|max:102400'
            ]);

            $guideline = DeliverableGuideline::findOrFail($id);
            $guideline->details = $validated['details'];
            $guideline->type = $validated['type'];

            if ($request->hasFile('file')) {
                if ($guideline->file) {
                    Storage::disk('public')->delete($guideline->file);
                }

                $storagePath = 'content_guidelines/deliverable_' . $guideline->deliverable_id;
                $timestamp = now()->format('Ymd_His');
                $filename = Str::slug($validated['details']) . '_' . $timestamp . '.' . $request->file('file')->getClientOriginalExtension();

                $filePath = $request->file('file')->storeAs($storagePath, $filename, 'public');
                $guideline->file = $filePath;
                $guideline->file_type = $request->file('file')->getClientOriginalExtension();
            } else {
                if ($request->has('remove_file') && $request->boolean('remove_file')) {
                    if ($guideline->file && Storage::disk('public')->exists($guideline->file)) {
                        Storage::disk('public')->delete($guideline->file);
                    }
                    $guideline->file = null;
                    $guideline->file_type = null;
                }
            }
            
            $guideline->save();

            if ($request->has('creator_ids')) {
                DeliverableGuidelineCreator::where('guideline_id', $guideline->id)->delete();
                
                if (is_array($request->creator_ids)) {
                    foreach ($request->creator_ids as $creatorId) {
                        DeliverableGuidelineCreator::create([
                            'guideline_id' => $guideline->id,
                            'campaign_user_id' => $creatorId
                        ]);
                    }
                }
            }

            $guideline->load('creators');

            return response()->json([
                'success' => true,
                'message' => 'Guideline updated successfully',
                'guideline' => [
                    'id' => $guideline->id,
                    'details' => $guideline->details,
                    'type' => $guideline->type,
                    'file' => $guideline->file,
                    'file_type' => $guideline->file_type,
                    'creators' => $guideline->creators->map(function($creator) {
                        return [
                            'id' => $creator->id,
                            'name' => $creator->name,
                            'email' => $creator->email
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating guideline: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $guideline = DeliverableGuideline::findOrFail($id);

            if (!$guideline) {
                return response()->json([
                    'success' => false,
                    'message' => 'Guideline not found'
                ], 404);
            }

            if ($guideline->file) {
                Storage::disk('public')->delete($guideline->file);
            }

            $guideline->delete();

            return response()->json([
                'success' => true,
                'message' => 'Guideline deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting guideline: ' . $e->getMessage()
            ], 500);
        }
    }
} 