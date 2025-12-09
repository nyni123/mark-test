<?php

namespace App\Http\Controllers\campaigns;

use App\Http\Controllers\Controller;
use App\Models\DeliverableGuideline;
use App\Models\Deliverable;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DeliverableGuidelinesController extends Controller
{
    /**
     * Get guidelines for a specific deliverable
     */
    public function getGuidelines($deliverableId): JsonResponse
    {
        try {
            $guidelines = DeliverableGuideline::where('deliverable_id', $deliverableId)
                ->select('id', 'deliverable_id', 'details', 'type')
                ->get()
                ->map(function ($guideline) {
                    return [
                        'id' => $guideline->id,
                        'deliverable_id' => $guideline->deliverable_id,
                        'details' => $guideline->details,
                        'type' => $guideline->type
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
            $guideline = DeliverableGuideline::findOrFail($guidelineId);
            return response()->json([
                'success' => true,
                'guideline' => [
                    'id' => $guideline->id,
                    'deliverable_id' => $guideline->deliverable_id,
                    'details' => $guideline->details,
                    'type' => $guideline->type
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
                'details' => 'required|string',
                'type' => 'required|in:guideline,requirement'
            ]);

            $guideline = new DeliverableGuideline();
            $guideline->deliverable_id = $validated['deliverable_id'];
            $guideline->details = $validated['details'];
            $guideline->type = $validated['type'];
            $guideline->save();

            return response()->json([
                'success' => true,
                'message' => 'Guideline created successfully',
                'guideline' => [
                    'id' => $guideline->id,
                    'details' => $guideline->details,
                    'type' => $guideline->type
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
                'details' => 'required|string',
                'type' => 'required|in:guideline,requirement'
            ]);

            $guideline = DeliverableGuideline::findOrFail($id);
            $guideline->details = $validated['details'];
            $guideline->type = $validated['type'];
            $guideline->save();

            return response()->json([
                'success' => true,
                'message' => 'Guideline updated successfully',
                'guideline' => [
                    'id' => $guideline->id,
                    'details' => $guideline->details,
                    'type' => $guideline->type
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