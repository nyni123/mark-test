<?php
namespace App\Http\Controllers\campaigns;

use App\Http\Controllers\Controller;
use App\Models\Deliverable;
use App\Models\DeliverableCreator;
use App\Models\CampaignsUsers;
use App\Models\Campaign;
use App\Models\Notification;
use App\Models\CampaignCreator;
use Illuminate\Http\Request;
use App\Events\NewNotification;
use App\Mail\GeneralNotificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

use App\Mail\TestEmail;

class DeliverableController extends Controller
{

    public function list(Request $request)
    {
        $deliverables = Deliverable::where('campaign_id', $request->campaign_id)
            ->with('user')
            ->with('deliverableCreators')
            ->with('deliverableGuidelines')
            ->with('deliverableBudgets')
            ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
            ->orderBy('launch_date', 'asc')
            ->orderBy('launch_time', 'asc')
            ->get()
            ->map(function ($deliverable) {
                return [
                    'id' => $deliverable->id,
                    'name' => $deliverable->name,
                    'user_name' => $deliverable->user ? $deliverable->user->name : 'Unknown',
                    'launch_date' => $deliverable->launch_date,
                    'launch_time' => $deliverable->launch_time,
                    'status' => $deliverable->status,
                    'created_at' => $deliverable->created_at,
                    'deliverableCreators' => $deliverable->deliverableCreators,
                    'deliverableGuidelines' => $deliverable->deliverableGuidelines,
                    'deliverableBudgets' => $deliverable->deliverableBudgets
                ];
            });

        return response()->json([
            'success' => true,
            'deliverables' => $deliverables
        ]);
    }

    public function create(Request $request)
    {
        $deliverable = new Deliverable();
        $deliverable->name = $request->input('deliverable_name');
        $deliverable->campaign_id = $request->input('campaign_id');
        $deliverable->launch_date = $request->input('launch_date');

        $launchTime = $request->input('launch_time');
        $deliverable->launch_time = $this->convertTo24Hour($launchTime);

        $deliverable->created_by = auth()->user()->id;
        $deliverable->save();

        return response()->json([
            'success' => true,
            'message' => 'Deliverable created successfully!',
            'deliverable' => [
                'id' => $deliverable->id,
                'name' => $deliverable->name,
                'launch_date' => $deliverable->launch_date,
                'launch_time' => $deliverable->launch_time,
                'user_name' => $deliverable->created_by
            ]
        ]);
    }

    public function destroy(Request $request)
    {
        $deliverableId = $request->input('id');
        if (!$deliverableId) {
            return response()->json(['success' => false, 'message' => 'Invalid ID'], 400);
        }

        $deliverable = Deliverable::find($deliverableId);
        if (!$deliverable) {
            return response()->json(['success' => false, 'message' => 'Deliverable not found'], 404);
        }
        $deliverable->delete();

        return response()->json(['success' => true, 'message' => 'Deliverable deleted successfully!']);
    }

    public function update(Request $request)
    {
        $deliverableId = $request->input('id');
        $newName = $request->input('name');
        $newLaunchDate = $request->input('launch_date');
        $newLaunchTime = $this->convertTo24Hour($request->input('launch_time'));

        if (!$deliverableId || !$newName) {
            return response()->json(['success' => false, 'message' => 'Invalid input'], 400);
        }

        $deliverable = Deliverable::find($deliverableId);

        if (!$deliverable) {
            return response()->json(['success' => false, 'message' => 'Deliverable not found'], 404);
        }

        $deliverable->name = $newName;
        $deliverable->launch_date = $newLaunchDate;
        $deliverable->launch_time = $newLaunchTime;
        $deliverable->save();

        return response()->json([
            'success' => true,
            'message' => 'Deliverable updated successfully!'
        ]);
    }

    public function updateLaunchDate(Request $request)
    {
        try {
            $validated = $request->validate([
                'deliverable_id' => 'required|exists:deliverables,id',
                'launch_date' => 'required|date|after_or_equal:today',
            ]);

            $deliverable = Deliverable::findOrFail($validated['deliverable_id']);
            $deliverable->launch_date = $validated['launch_date'];
            $deliverable->save();

            return response()->json([
                'success' => true,
                'message' => 'Launch date updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update launch date: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCreators(Request $request)
    {
        $deliverableId = $request->input('deliverable_id');
        $creators = DeliverableCreator::where('deliverable_id', $deliverableId)->get();

        return response()->json([
            'success' => true,
            'creators' => $creators
        ]);
    }
    
    /**
     * Convert time from 12-hour (e.g. "03:25 PM") to 24-hour (e.g. "15:25")
     */
    private function convertTo24Hour(string $time12h): string
    {
        try {
            return \Carbon\Carbon::createFromFormat('h:i A', $time12h)->format('H:i');
        } catch (\Exception $e) {
            return $time12h;
        }
    }



    public function assignCreator(Request $request)
    {

        $deliverableId = $request->input('deliverable_id');
        $creatorId = $request->input('creator_id');
        $campaignId = $request->input('campaign_id');
        $deliverableName = $request->input('deliverable_name');
        $deliverableCreator = new DeliverableCreator();
        $deliverableCreator->deliverable_id = $deliverableId;
        $deliverableCreator->user_id = $creatorId;
        $deliverableCreator->save();

        $creator = CampaignsUsers::where('id', $creatorId)->first();

        $notification = Notification::create([
            'recipient_id' => $creatorId,
            'recipient_type' => 'creator', 
            'sender_id' => auth()->id(),
            'sender_type' => 'admin',
            'type' => 'deliverable_assigned',
            'title' => 'New Deliverable Assigned',
            'message' => 'You have been assigned to a new deliverable: ' . $deliverableName,
            'link' => '/creator/dashboard',
            'data' => [
                'deliverable_id' => $deliverableId,
                'campaign_id' => $campaignId,
                'deliverable_name' => $deliverableName
            ],
            'is_read' => false
        ]);

        try {
            Mail::to($creator->email)->send(new GeneralNotificationMail(
                'New Deliverable Assigned',
                'emails.deliverable_assigned',
                [
                    'name' => $creator->name,
                    'deliverableName' => $deliverableName,
                    'campaignId' => $campaignId,
                    'deliverableId' => $deliverableId,
                    'creatorId' => $creatorId,
                    'creatorName' => $creator->name,
                    'creatorEmail' => $creator->email,
                    'creatorPhone' => $creator->phone,
                ]
            ));
        } catch (\Exception $e) {
            \Log::error('Failed to send email notification', [
                'error' => $e->getMessage(),
                'creator_email' => $creator->email,
                'deliverable' => $deliverableName,
                'campaign_id' => $campaignId
            ]);
            // Continue execution without throwing the error
        }

        event(new NewNotification($notification));

        return response()->json([
            'success' => true,
            'message' => 'Creator assigned successfully'
        ]);
    }

    public function unassignCreator(Request $request)
    {
        $deliverableId = $request->input('deliverable_id');
        $creatorId = $request->input('creator_id');

        $deliverableCreator = DeliverableCreator::where('deliverable_id', $deliverableId)->where('user_id', $creatorId)->first();
        $deliverableCreator->delete();

        return response()->json([
            'success' => true,
            'message' => 'Creator unassigned successfully'
        ]);
    }


    public function getAssignedCreators($id)
    {
        $deliverable = Deliverable::findOrFail($id);
        $campaignCreatorsIds = CampaignCreator::where('campaign_id', $deliverable->campaign_id)->pluck('creator_id');
        $campaignUsers = CampaignsUsers::whereIn('id', $campaignCreatorsIds)
            ->whereIn('id', function($query) use ($deliverable) {
                $query->select('user_id')
                    ->from('deliverable_creators')
                    ->where('deliverable_id', $deliverable->id);
            })
            ->get();

        return response()->json($campaignUsers);
    }
    public function getUpcomingDeliverables($campaignId)
    {
        $upcomingLaunchDate = Deliverable::where('campaign_id', $campaignId)
            ->where('status', '!=', Deliverable::STATUS_COMPLETED)
            ->orderBy('launch_date', 'asc')
            ->orderBy('launch_time', 'asc')
            ->limit(1)
            ->get()
            ->map(function ($deliverable) {
                return [
                    'id' => $deliverable->id,
                    'name' => $deliverable->name,
                    'launch_date' => $deliverable->launch_date,
                    'launch_time' => $deliverable->launch_time,
                    'status' => $deliverable->status
                ];
            });

        return response()->json($upcomingLaunchDate);
    }
    
    public function filterDeliverables(Request $request)
    {
        $status = $request->input('status');
        $platform = $request->input('platform');
        $dueDate = $request->input('dueDate');
        
        $userId = auth('campaigns_users')->id();

        $query = Deliverable::whereHas('deliverableCreators', function($query) use ($userId) {
            $query->where('user_id', $userId);
        });
        
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($platform) {
            $query->where('content_type', $platform);
        }
    
        if ($dueDate) {
            $today = now();
            
            if ($dueDate === 'this_week') {
                $endOfWeek = now()->endOfWeek();
                $query->whereBetween('launch_date', [$today, $endOfWeek]);
            } elseif ($dueDate === 'next_week') {
                $startOfNextWeek = now()->endOfWeek()->addDay();
                $endOfNextWeek = $startOfNextWeek->copy()->addDays(6);
                $query->whereBetween('launch_date', [$startOfNextWeek, $endOfNextWeek]);
            } elseif ($dueDate === 'this_month') {
                $endOfMonth = now()->endOfMonth();
                $query->whereBetween('launch_date', [$today, $endOfMonth]);
            } elseif ($dueDate === 'next_month') {
                $startOfNextMonth = now()->endOfMonth()->addDay();
                $endOfNextMonth = $startOfNextMonth->copy()->endOfMonth();
                $query->whereBetween('launch_date', [$startOfNextMonth, $endOfNextMonth]);
            } elseif ($dueDate === 'next_3_months') {
                $startOfNext3Months = now()->endOfMonth()->addMonth(3);
                $endOfNext3Months = $startOfNext3Months->copy()->endOfMonth();
                $query->whereBetween('launch_date', [$startOfNext3Months, $endOfNext3Months]);
            } elseif ($dueDate === 'next_6_months') {
                $startOfNext6Months = now()->endOfMonth()->addMonth(6);
                $endOfNext6Months = $startOfNext6Months->copy()->endOfMonth();
                $query->whereBetween('launch_date', [$startOfNext6Months, $endOfNext6Months]);
            } elseif ($dueDate === 'next_year') {
                $startOfNextYear = now()->endOfMonth()->addYear();
                $endOfNextYear = $startOfNextYear->copy()->endOfYear();
                $query->whereBetween('launch_date', [$startOfNextYear, $endOfNextYear]);
            }
        }
        
        $deliverables = $query->with([
            'deliverableGuidelines', 
            'deliverableBudgets',
            'contentApprovals' => function($query) use ($userId) {
                $query->where('creator_id', $userId)
                      ->with('contentSubmissionHistories');
            }
        ])
        ->orderBy('launch_date', 'asc')
        ->get();
        
        $formattedDeliverables = $deliverables->map(function($deliverable) {
            
            $submission = $deliverable->contentApprovals->first();
            
            return [
                'id' => $deliverable->id,
                'name' => $deliverable->name,
                'launch_date' => $deliverable->launch_date,
                'launch_time' => $deliverable->launch_time,
                'status' => $deliverable->status,
                'content_type' => $deliverable->content_type ?? '',
                'deliverableGuidelines' => $deliverable->deliverableGuidelines,
                'deliverableBudgets' => $deliverable->deliverableBudgets,
                'contentSubmission' => $submission ? [
                    'id' => $submission->id,
                    'status' => $submission->status,
                    'feedback' => $submission->feedback,
                    'created_at' => $submission->created_at,
                    'contentSubmissionHistories' => $submission->contentSubmissionHistories->map(function($history) {
                        return [
                            'id' => $history->id,
                            'status' => $history->status,
                            'feedback' => $history->feedback,
                            'created_at' => $history->created_at
                        ];
                    })
                ] : null
            ];
        });
        
        return response()->json([
            'success' => true,
            'deliverables' => $formattedDeliverables,
            'html' => view('content.creator.deliverable-cards', ['deliverables' => $formattedDeliverables])->render()
        ]);
    }

    public function changeDeliverableStatus(Request $request){

        $deliverableId = $request->json('deliverable_id');
    
        $deliverable = Deliverable::find($deliverableId);
    
        if(!$deliverable){
            return response()->json([
                'success' => false,
                'message' => 'Deliverable not found',
            ]);
        }
    
        if ($deliverable->status === Deliverable::STATUS_COMPLETED) {
            $deliverable->status = Deliverable::STATUS_PENDING;
        } else {
            $deliverable->status = Deliverable::STATUS_COMPLETED;
        }
        
        $deliverable->save();
    
        return response()->json([
            'success' => true,
            'message' => $deliverable->status === Deliverable::STATUS_COMPLETED ? 
                        'Deliverable marked as completed' : 
                        'Deliverable marked as pending',
            'status' => $deliverable->status
        ]);
    }
    
}

?>