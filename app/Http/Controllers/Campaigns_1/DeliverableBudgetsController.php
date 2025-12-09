<?php

namespace App\Http\Controllers\Campaigns;

use App\Http\Controllers\Controller;
use App\Models\DeliverableBudget;
use App\Models\User;
use App\Models\Deliverable;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DeliverableBudgetsController extends Controller
{
    /**
     * Get budgets for a specific deliverable
     */
    public function getBudgets($deliverableId): JsonResponse
    {
        try {
            $budgets = DeliverableBudget::where('deliverable_id', $deliverableId)
                ->select('id', 'deliverable_id', 'name', 'price', 'creator_id')
                ->get();

            return response()->json([
                'success' => true,
                'budgets' => $budgets,
                'total' => $budgets->sum('price')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching budgets: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new budget item
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'deliverable_id' => 'required|exists:deliverables,id',
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'creator_id' => [
                    'nullable',
                    'exists:campaigns_users,id',
                    function ($attribute, $value, $fail) use ($request) {
                        // Check if the creator is assigned to the campaign
                        $deliverable = Deliverable::find($request->deliverable_id);
                        if ($value && $deliverable) {
                            $isCreatorInCampaign = DB::table('campaigns_users')
                                ->where('id', $value)
                                ->where('campaign_id', $deliverable->campaign_id)
                                ->exists();

                            if (!$isCreatorInCampaign) {
                                $fail('The selected creator is not assigned to this campaign.');
                            }
                        }
                    }
                ]
            ]);

            $budget = new DeliverableBudget();
            $budget->deliverable_id = $validated['deliverable_id'];
            $budget->name = $validated['name'];
            $budget->price = $validated['price'];
            $budget->creator_id = $validated['creator_id'] ?? null;
            $budget->save();

            // Get updated total for this deliverable
            $total = DeliverableBudget::where('deliverable_id', $validated['deliverable_id'])
                ->sum('price');

            return response()->json([
                'success' => true,
                'message' => 'Budget item created successfully',
                'budget' => $budget,
                'total' => $total
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating budget item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a budget item
     */
    public function destroy($id): JsonResponse
    {
        try {
            $budget = DeliverableBudget::findOrFail($id);
            $deliverableId = $budget->deliverable_id;
            $budget->delete();

            // Get updated total for this deliverable
            $total = DeliverableBudget::where('deliverable_id', $deliverableId)
                ->sum('price');

            return response()->json([
                'success' => true,
                'message' => 'Budget item deleted successfully',
                'deliverable_id' => $deliverableId,
                'total' => $total
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting budget item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a budget item
     */
    public function getBudget($budgetId): JsonResponse
    {
        try {
            $budget = DeliverableBudget::findOrFail($budgetId)
                ->select('id', 'deliverable_id', 'name', 'price', 'creator_id')
                ->where('id', $budgetId)
                ->first();
            return response()->json([
                'success' => true,
                'budget' => $budget
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching budget item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function editBudget(Request $request)
    {
        $budgetId = $request->input('id');
        $newName = $request->input('name');
        $newPrice = $request->input('price');
        $newCreatorId = $request->input('creator_id');
        if (!$budgetId || !$newName) {
            return response()->json(['success' => false, 'message' => 'Invalid input'], 400);
        }

        $budget = DeliverableBudget::find($budgetId);

        if (!$budget) {
            return response()->json(['success' => false, 'message' => 'Budget not found'], 404);
        }

        $budget->name = $newName;
        $budget->price = $newPrice;
        $budget->creator_id = $newCreatorId;
        $budget->save();

        return response()->json([
            'success' => true,
            'message' => 'Budget updated successfully!'
        ]);
    }

    public function getAllDeliverableBudgets($campaignId): JsonResponse
    {
        try {
            $budgets = DeliverableBudget::whereHas('deliverable', function($query) use ($campaignId) {
                $query->where('campaign_id', $campaignId);
            })
            ->select('id', 'deliverable_id', 'name', 'price', 'creator_id')
            ->get();

            return response()->json([
                'success' => true,
                'budgets' => $budgets
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching budget items: ' . $e->getMessage()
            ], 500);
        }
    }

}
