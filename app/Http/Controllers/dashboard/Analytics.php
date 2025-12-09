<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaigns;
use App\Models\CampaignsUsers;
use App\Models\Deliverable;
use App\Models\DeliverableBudget;
use App\Models\ContentSubmission;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Analytics extends Controller
{
    public function index()
    {
        $deliverables = Deliverable::with(['campaign', 'creators'])
            ->where('launch_date', '>=', now()->subMonths(1))
            ->where('launch_date', '<=', now()->addMonths(2))
            ->where('created_by', auth()->user()->id)
            ->get();

        $campaigns = Campaigns::select('id', 'campaign_name as name')->where('created_by', auth()->user()->id)->get();

        $campaignColors = $campaigns->mapWithKeys(function($campaign, $index) {
            $hue = ($index * 137.508) % 360;
            return [$campaign->id => "hsl($hue, 70%, 50%)"];
        })->toArray();

        $calendarEvents = $deliverables->map(function($deliverable) use ($campaignColors) {
            // Use green for completed, campaign color for all others
            $backgroundColor = $deliverable->status === 'completed' 
                ? '#28c76f'  // Green for completed
                : ($campaignColors[$deliverable->campaign_id] ?? '#82868b');  // Campaign color or gray if no campaign

            return [
                'id' => $deliverable->id,
                'title' => $deliverable->name,
                'start' => $deliverable->launch_date->format('Y-m-d') . ' ' . $deliverable->launch_time->format('H:i:s'),
                'backgroundColor' => $backgroundColor,
                'borderColor' => $backgroundColor,
                'extendedProps' => [
                    'campaign' => optional($deliverable->campaign)->campaign_name ?? 'N/A',
                    'status' => $deliverable->status,
                    'creators' => $deliverable->creators->count(),
                    'campaignColor' => $campaignColors[$deliverable->campaign_id] ?? '#82868b'
                ]
            ];
        })->toArray();
        

        $startDate = request('start_date', now()->subDays(30));
        $endDate = request('end_date', now());

        $deliverables = Deliverable::with(['campaign', 'creators'])
            ->whereBetween('launch_date', [$startDate, $endDate])
            ->get();
       

        $upcomingDeliverables = Deliverable::with(['campaign', 'creators' => function ($query) {
            $query->where('status', 1);
        }])
        ->where(function ($query) {
            $currentDate = now()->format('Y-m-d');
            $currentTime = now()->format('H:i:s');
    
            $query->where('launch_date', '>', $currentDate)
                ->orWhere(function ($q) use ($currentDate, $currentTime) {
                    $q->where('launch_date', '=', $currentDate)
                        ->where('launch_time', '>', $currentTime);
                });
        })
        ->where('status', '!=', 'completed')
        ->where('created_by', auth()->user()->id)
        ->orderBy('launch_date', 'asc')
        ->orderBy('launch_time', 'asc')
        ->limit(5)
        ->get();

        $performanceData = collect(range(0, 29))->map(function($days) {
            $date = now()->subDays($days);
            return [
                'date' => $date->format('Y-m-d'),
                'submissions' => rand(10, 100),
                'completion_rate' => rand(60, 100),
                'budget' => rand(1000, 5000)
            ];
        })->reverse()->values()->all();

        $totalActiveCampaigns = Campaigns::where('created_by', auth()->user()->id)->count();
        $campaignTrend = $this->calculateTrend('campaigns');

        $campaignTrendData = $this->getTrendData('campaigns');

        $totalBudget = DeliverableBudget::whereHas('deliverable', function ($query) {
            $query->where('created_by', auth()->user()->id);
        })->sum('price');

        
        $budgetTrend = $this->calculateTrend('budget');
        $budgetTrendData = $this->getTrendData('budget');

        $activeCreators = CampaignsUsers::where('status', 1)->where('created_by', auth()->user()->id)->count();
        $creatorTrend = $this->calculateTrend('creators');

        $creatorTrendData = $this->getTrendData('creators');

        $completionRate = $this->calculateCompletionRate();
        $completionTrend = $this->calculateTrend('completion');
        $completionTrendData = $this->getTrendData('completion');

        $campaignsCompletionRate = $this->getCampaignsCompletionRate();

        $topCreators = DB::table('deliverable_creators')
            ->select('user_id', DB::raw('COUNT(*) as assigned_count'))
            ->groupBy('user_id')
            ->orderByDesc('assigned_count')
            ->take(5)
            ->get()
            ->map(function ($row) {
                $userId = $row->user_id;
                $assignedCount = $row->assigned_count;

                $approvedCount = ContentSubmission::where('creator_id', $userId)
                    ->where('status', 'approved')
                    ->count();

                $completionRate = $assignedCount > 0
                    ? ($approvedCount / $assignedCount) * 100
                    : 0;

                $creator = CampaignsUsers::find($userId);
                return [
                    'id' => $creator->id,
                    'name' => $creator->name,
                    'assigned_deliverables' => $assignedCount,
                    'completed_deliverables' => $approvedCount,
                    'completion_rate' => round($completionRate, 1),
                    'profile_image' => $creator->profile_image
                ];
            });

        $campaignStatuses = Campaigns::all();

        $creators = CampaignsUsers::select('id', 'name')->get();

        return view('content.dashboard.dashboards-analytics', [
            'calendarEvents' => $calendarEvents,
            'upcomingDeliverables' => $upcomingDeliverables,
            'performanceData' => $performanceData,
            'totalActiveCampaigns' => $totalActiveCampaigns,
            'campaignTrend' => $campaignTrend,
            'campaignTrendData' => $campaignTrendData,
            'totalBudget' => $totalBudget,
            'budgetTrend' => $budgetTrend,
            'budgetTrendData' => $budgetTrendData,
            'activeCreators' => $activeCreators,
            'creatorTrend' => $creatorTrend,
            'creatorTrendData' => $creatorTrendData,
            'completionRate' => $completionRate,
            'completionTrend' => $completionTrend,
            'completionTrendData' => $completionTrendData,
            'campaignStatuses' => $campaignStatuses,
            'creators' => $creators,
            'campaigns' => $campaigns,
            'campaignsCompletionRate' => $campaignsCompletionRate,
            'campaignColors' => $campaignColors
        ]);
    }

    private function calculateTrend($metric)
    {
        $now = Carbon::now();

        $currentPeriod = match($metric) {
            'campaigns' => Campaigns::whereBetween('created_at', [$now->copy()->subDays(30), $now])->where('created_by', auth()->user()->id)->count(),
            'budget' => DeliverableBudget::whereHas('deliverable', function ($query) {
                $query->where('created_by', auth()->user()->id);
            })->whereBetween('created_at', [$now->copy()->subDays(30), $now])->sum('price'),
            'creators' => CampaignsUsers::whereBetween('created_at', [$now->copy()->subDays(30), $now])
                                        ->where('status', 1)
                                        ->where('created_by', auth()->user()->id)
                                        ->count(),
            'completion' => $this->calculateCompletionRate($now->copy()->subDays(30), $now),
            'deliverables' => Deliverable::whereBetween('created_at', [$now->copy()->subDays(30), $now])->count(),
        };

        $previousPeriod = match($metric) {
            'campaigns' => Campaigns::whereBetween('created_at', [$now->copy()->subDays(60), $now->copy()->subDays(30)])->where('created_by', auth()->user()->id)->count(),
            'budget' => DeliverableBudget::whereHas('deliverable', function ($query) {
                $query->where('created_by', auth()->user()->id);
            })->whereBetween('created_at', [$now->copy()->subDays(60), $now->copy()->subDays(30)])->sum('price'),
            'creators' => CampaignsUsers::whereBetween('created_at', [$now->copy()->subDays(60), $now->copy()->subDays(30)])
                                        ->where('status', 1)
                                        ->where('created_by', auth()->user()->id)
                                        ->count(),
            'completion' => $this->calculateCompletionRate($now->copy()->subDays(60), $now->copy()->subDays(30)),
        };

        if ($previousPeriod == 0) return 0;
        return round((($currentPeriod - $previousPeriod) / $previousPeriod) * 100, 2);
    }

    private function getTrendData($metric)
    {
        $data = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $value = match($metric) {
                'campaigns' => Campaigns::whereDate('created_at', $date)->count(),
                'budget' => DeliverableBudget::whereDate('created_at', $date)->sum('price'),
                'creators' => CampaignsUsers::whereDate('created_at', $date)->count(),
                'completion' => $this->calculateCompletionRate($date->copy()->startOfDay(), $date->copy()->endOfDay()),
            };
            $data->push($value);
        }
        return $data;
    }

    private function calculateCompletionRate($start = null, $end = null)
    {
        $query = ContentSubmission::whereHas('deliverable', function ($q) {
            $q->where('created_by', auth()->user()->id);
        });
        
        if ($start && $end) {
            $query->whereBetween('created_at', [$start, $end]);
        }
        
        $total = $query->count();

        if ($total == 0) return 0;
        $completed = $query->where('status', 'approved')->count();
        return round(($completed / $total) * 100, 1);
    }

    private function getPerformanceData($startDate, $endDate)
    {
        $data = [];
        $currentDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        while ($currentDate <= $endDate) {
            $date = $currentDate->format('Y-m-d');
            
            $data[] = [
                'date' => $date,
                'submissions' => ContentSubmission::whereHas('deliverable', function ($q) {
                    $q->where('created_by', auth()->user()->id);
                })->whereDate('created_at', $date)->count(),
                'completion_rate' => $this->calculateCompletionRate($date),
                'budget' => $this->calculateBudgetUtilization($date)
            ];

            $currentDate->addDay();
        }

        return $data;
    }

    private function calculateBudgetUtilization($date)
    {
        return DeliverableBudget::whereHas('deliverable', function($query) use ($date) {
            $query->whereDate('launch_date', $date);
        })->sum('price');
    }

    private function getStatusColor($status)
    {
        return match($status) {
            Deliverable::STATUS_COMPLETED => '#28c76f',
            Deliverable::STATUS_IN_PROGRESS => '#7367f0',
            Deliverable::STATUS_PENDING => '#ff9f43',
            Deliverable::STATUS_LATE => '#ea5455',
            default => '#82868b'
        };
    }

    // private function getCampaignsCompletionRate()
    // {
    //     $campaigns = Campaigns::all();

    //     $campaignsArray = [];
    //     foreach ($campaigns as $campaign) {
    //         $deliverables = Deliverable::where('campaign_id', $campaign->id)->get();
            
    //         $completedDeliverables = $deliverables->where('status', Deliverable::STATUS_COMPLETED);
    //         $completedDeliverables = $completedDeliverables->count();

    //         $totalDeliverables = Deliverable::where('campaign_id', $campaign->id)->count();
           
    //         $completionRate =  $totalDeliverables > 0 ? ($completedDeliverables / $totalDeliverables) * 100 : 0;
    //         $campaign->completion_rate = $completionRate;

    //         $campaignsArray[] = $campaign;
    //     }

    //     return $campaignsArray;
    // }


    private function getCampaignsCompletionRate()
    {
        $campaigns = Campaigns::all();

        $campaignsArray = [];
        foreach ($campaigns as $campaign) {
            $deliverables = Deliverable::where('campaign_id', $campaign->id)->where('created_by', auth()->user()->id)->get();
            
            $completedDeliverables = $deliverables->where('status', Deliverable::STATUS_COMPLETED)->count();
            $totalDeliverables = $deliverables->count();
        
            $completionRate =  $totalDeliverables > 0 ? ($completedDeliverables / $totalDeliverables) * 100 : 0;
            $campaign->completion_rate = $completionRate;

            // Use campaign ID as key
            $campaignsArray[$campaign->id] = $campaign;
        }

        return $campaignsArray;
    }


}
