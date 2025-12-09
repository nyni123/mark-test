@extends('layouts/creatorLayout')

@section('title', 'Creator Dashboard')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/css/creator-deliverables.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<script>
    window.SITE_URL = "{{ config('app.url') }}";
</script>
<script src="{{ asset('assets/js/shared/file-viewer.js') }}"></script>
@endsection

@include('content.creator.content-submission-modal')

@php
    $deliverables = $creatorData['deliverables'];
    $deliverableIds = $deliverables->pluck('id');
    
    // Group submissions by status
    $approvedContentSubmissions = $contentSubmissions->where('status', 'approved');
    $pendingContentSubmissions = $contentSubmissions->where('status', 'pending');
    $changesRequestedContentSubmissions = $contentSubmissions->where('status', 'changes_requested');
    $rejectedContentSubmissions = $contentSubmissions->where('status', 'rejected');
    $totalInProgress = $pendingContentSubmissions->merge($changesRequestedContentSubmissions);
    
    // Define current date/time for comparison
    $currentDate = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    // Identify late deliverables
    $lateDeliverables = $deliverables->filter(function($deliverable) use ($currentDate, $currentTime) {
        return date('Y-m-d', strtotime($deliverable->launch_date)) < $currentDate || 
               (date('Y-m-d', strtotime($deliverable->launch_date)) == $currentDate && 
                date('H:i:s', strtotime($deliverable->launch_time)) < $currentTime);
    });
    
    // Define status badge classes for reuse
    $statusBadgeClasses = [
        'in_progress' => 'warning',
        'completed' => 'success',
        'late' => 'danger',
        'default' => 'info'
    ];
    
    // Define button classes for submission statuses
    $submissionButtonClasses = [
        'approved' => 'btn-success',
        'rejected' => 'btn-danger',
        'pending' => 'btn-warning',
        'changes_requested' => 'btn-warning',
        'default' => 'disabled'
    ];
    
    // Define icon classes for submission statuses
    $submissionIconClasses = [
        'approved' => 'mdi-check-circle',
        'rejected' => 'mdi-close-circle',
        'pending' => 'mdi-clock-outline',
        'changes_requested' => 'mdi-alert-circle-outline',
        'default' => 'mdi-information-outline'
    ];
@endphp

@section('content')
@include('layouts/pageLoader')
<div class="row d-none d-sm-flex">
    <!-- Creator Info Card -->
    <div class="col-12 mb-4">
        <div class="card text-white" style="background: #b087fd;">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <div>
                        <h4 class="card-title mb-1 text-white">Welcome, {{ session()->get('main_creator') ? session()->get('main_creator')->name : 'Something went wrong' }}</h4>
                    </div>
                    <div class="text-start text-md-end mt-2 mt-md-0">
                        <span class="badge bg-white text-primary">Creator</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="col-6 col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="card-text mb-0">Total Deliverables</p>
                        <div class="d-flex align-items-end mb-2">
                            <h4 class="card-title mb-0 me-2">{{ count($creatorData['deliverables']) }}</h4>
                        </div>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="mdi mdi-package-variant mdi-24px"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="card-text mb-0">In Progress</p>
                        <div class="d-flex align-items-end mb-2">
                            <h4 class="card-title mb-0 me-2">{{ $contentSubmissions->whereIn('status', ['pending', 'changes_requested'])->count() }}</h4>
                        </div>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-warning rounded p-2">
                            <i class="mdi mdi-progress-clock mdi-24px"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="card-text mb-0">Completed</p>
                        <div class="d-flex align-items-end mb-2">
                            <h4 class="card-title mb-0 me-2">{{ $contentSubmissions->where('status', 'approved')->count() }}</h4>
                        </div>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-success rounded p-2">
                            <i class="mdi mdi-check-circle-outline mdi-24px"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="card-text mb-0">Total Budget</p>
                        <div class="d-flex align-items-end mb-2">
                            @php
                                $totalBudget = 0;
                                foreach ($creatorData['deliverables'] as $deliverable) {
                                    foreach ($deliverable['deliverableBudgets'] as $budget) {
                                        $totalBudget += $budget->price;
                                    }
                                }
                            @endphp
                            <h4 class="card-title mb-0 me-2">${{ number_format($totalBudget, 2) }}</h4>
                        </div>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-info rounded p-2">
                            <i class="mdi mdi-currency-usd mdi-24px"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Deadlines -->
    <div class="col-12 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0">Upcoming Deadlines</h5>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="deadlineOptions" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="deadlineOptions">
                        <a class="dropdown-item" href="javascript:void(0);">View All</a>
                        <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    @foreach($creatorData['deliverables']->sortBy('launch_date') as $deliverable)
                    <li class="d-flex mb-3 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            @if(strtotime($deliverable['launch_date']) < strtotime('+1 week'))
                                <span class="avatar-initial rounded bg-label-danger"><i class="mdi mdi-calendar-alert"></i></span>
                            @elseif(strtotime($deliverable['launch_date']) < strtotime('+1 month'))
                                <span class="avatar-initial rounded bg-label-warning"><i class="mdi mdi-calendar-alert"></i></span>
                            @else
                                <span class="avatar-initial rounded bg-label-success"><i class="mdi mdi-calendar-alert"></i></span>
                            @endif
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $deliverable['name'] }}</h6>
                                <small class="text-muted d-block">Due in {{ date('M d, Y', strtotime($deliverable['launch_date'])) }}</small>
                            </div>
                            @if($lateDeliverables->contains('id', $deliverable['id']))
                                <div class="badge bg-label-danger">Late</div>
                            @elseif(strtotime($deliverable['launch_date']) < strtotime('+1 week'))
                                <div class="badge bg-label-danger">Urgent</div>
                            @elseif(strtotime($deliverable['launch_date']) < strtotime('+1 month'))
                                <div class="badge bg-label-warning">Upcoming</div>
                            @else
                                <div class="badge bg-label-success">Planned</div>
                            @endif
                        </div>
                    </li>
                    @endforeach
                    @if(count($creatorData['deliverables']) == 0)
                        <li class="d-flex mb-3 pb-1">
                            <div class="card shadow-none border mb-3 w-100">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-3">No Upcoming Deadlines</h5>
                                    <p class="card-text">You don't have any upcoming deadlines to display.</p>
                                </div>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <!-- Your Deliverables -->
    <div class="col-12 col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Your Deliverables</h5>
                <div class="card-tools">
                    <button class="btn btn-outline-primary btn-sm" id="filterButton" data-bs-toggle="modal" data-bs-target="#filterModal" aria-haspopup="true" aria-expanded="false">
                        <i class="mdi mdi-filter-outline me-1"></i> Filter
                    </button>
                </div>
            </div>
            
            <div class="card-body deliverable-list" style="max-height: 800px; overflow-y: auto;">
                @foreach($creatorData['deliverables'] as $deliverable)

                <div class="card shadow-none border mb-3 {{ $lateDeliverables->contains('id', $deliverable['id']) ? 'late-deliverable border-danger' : '' }}">
                    <!-- Card Header with Status Badge -->
                    <div class="card-header bg-transparent p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">{{ $deliverable['name'] }}</h5>
                            
                            @php
                                $isLate = $lateDeliverables->contains('id', $deliverable['id']);
                                // Determine the status to display
                                $displayStatus = $isLate ? 'Late' : $deliverable['status'];
                                $badgeClass = $isLate ? 'danger' : ($statusBadgeClasses[$deliverable['status']] ?? $statusBadgeClasses['default']);
                            @endphp
                            
                            <span class="badge bg-label-{{ $badgeClass }}">
                                {{ ucfirst(str_replace('_', ' ', $displayStatus)) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="mb-0 text-muted small">Platform: {{ $deliverable['content_type'] ?? 'N/A' }}</p>
                            
                            @if($isLate)
                                <p class="mb-0 text-danger small">
                                    <i class="mdi mdi-clock-alert-outline me-1"></i>
                                    Overdue: {{ date('M d, Y', strtotime($deliverable['launch_date'])) }}
                                    <br>
                                    <i class="mdi mdi-clock-outline me-1"></i>
                                    {{ date('h:i:s A', strtotime($deliverable['launch_time'])) }}
                                </p>
                            @else
                                <p class="mb-0 small">
                                    Due: {{ date('M d, Y', strtotime($deliverable['launch_date'])) }}
                                    <br>
                                    <i class="mdi mdi-clock-outline me-1"></i>
                                    {{ date('h:i:s A', strtotime($deliverable['launch_time'])) }}
                                </p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-body p-3">
                        <!-- Info Cards Grid -->
                        <div class="row g-2 mb-3">
                            <!-- Requirements Card -->
                            <div class="col-4">
                                <div class="card bg-white h-100 mb-0">
                                    <div class="card-body p-2 text-center">
                                        <div class="avatar mx-auto mb-2">
                                            <span class="avatar-initial rounded bg-success"><i class="mdi mdi-clipboard-list-outline"></i></span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ count($deliverable['deliverableGuidelines']) }}</h6>
                                            <small class="text-muted">Requirements</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Content Type Card -->
                            <div class="col-4">
                                <div class="card bg-white h-100 mb-0">
                                    <div class="card-body p-2 text-center">
                                        <div class="avatar mx-auto mb-2">
                                            <span class="avatar-initial rounded bg-warning"><i class="mdi mdi-file-document-outline"></i></span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-truncate" title="{{ $deliverable['content_type'] ?? 'N/A' }}">
                                                {{ $deliverable['content_type'] ?? 'N/A' }}
                                            </h6>
                                            <small class="text-muted">Content Type</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Budget Card -->
                            <div class="col-4">
                                <div class="card bg-white h-100 mb-0">
                                    <div class="card-body p-2 text-center">
                                        <div class="avatar mx-auto mb-2">
                                            <span class="avatar-initial rounded bg-info"><i class="mdi mdi-currency-usd"></i></span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">
                                                @if(count($deliverable['deliverableBudgets']) > 0)
                                                    @php
                                                        $totalBudget = 0;
                                                        foreach($deliverable['deliverableBudgets'] as $budget) {
                                                            $totalBudget += $budget->price;
                                                        }
                                                    @endphp
                                                    ${{ number_format($totalBudget, 2) }}
                                                @else
                                                    $0.00
                                                @endif
                                            </h6>
                                            <small class="text-muted">Budget</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Requirements Section -->
                        <div class="mt-3">
                            <h6 class="fw-semibold mb-2">Requirements:</h6>
                            <div class="bg-white p-2 rounded">
                                @if(count($deliverable['deliverableGuidelines']) > 0)
                                    <ul class="ps-3 mb-0">
                                        @foreach($deliverable['deliverableGuidelines'] as $guideline)
                                      <li class="mb-1">{{ $guideline->details }}
                                            @if($guideline->file)
                                                <a href="javascript:void(0)" onclick="openViewFileModal({
                                                    name: '{{ basename($guideline->file) }}',
                                                    type: '{{ $guideline->file_type }}',
                                                    details: '{{ $guideline->details }}',
                                                    url: '{{ Storage::url($guideline->file) }}'
                                                })">
                                                    <i class="mdi mdi-eye me-1"></i>View File
                                                </a>
                                            @endif
                                        </li>

                                        @endforeach
                                    </ul>
                                @else
                                    <p class="mb-0 text-center text-muted">No requirements specified</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-end mt-3">
                            <button class="btn btn-outline-primary btn-sm" onclick="openViewDetailsModal('{{ $deliverable['id'] }}')">
                                <i class="mdi mdi-eye-outline me-1"></i> VIEW DETAILS
                            </button>
                          
                            @php
                                $submission = $contentSubmissions->where('deliverable_id', $deliverable['id'])->first();
                                $isLate = $lateDeliverables->contains('id', $deliverable['id']);
                            @endphp
                            
                            @if($isLate)
                                <!-- Late deliverable - always show deadline passed button -->
                                <button class="btn btn-danger btn-sm content-submission-btn" disabled>
                                    <i class="mdi mdi-clock-alert-outline me-1"></i> DEADLINE PASSED
                                </button>
                            @elseif($deliverable['status'] !== 'completed' && $submission === null)
                                <!-- New submission button -->
                                <button class="btn btn-primary btn-sm content-submission-btn contentSubmissionBtn-{{ $deliverable['id'] }}" 
                                        id="contentSubmissionBtn-{{ $deliverable['id'] }}" 
                                        onclick="openContentSubmissionModal('{{ $deliverable['id'] }}')">
                                    <i class="mdi mdi-upload-outline me-1"></i> SUBMIT CONTENT
                                </button>
                            @elseif($deliverable['status'] !== 'completed' && $submission && $submission->status === 'changes_requested')
                                <!-- Resubmit button for changes requested -->
                                <button class="btn btn-warning btn-sm content-submission-btn contentSubmissionBtn-{{ $deliverable['id'] }}" 
                                        onclick="openContentSubmissionModal('{{ $deliverable['id'] }}')">
                                    <i class="mdi mdi-refresh me-1"></i> RESUBMIT CONTENT
                                </button>
                            @else
                                @php
                                    $status = $submission ? $submission->status : 'default';
                                    $buttonClass = $submissionButtonClasses[$status] ?? $submissionButtonClasses['default'];
                                    $iconClass = $submissionIconClasses[$status] ?? $submissionIconClasses['default'];
                                    
                                    if ($submission) {
                                        if ($submission->status === 'pending') {
                                            $statusText = 'PENDING REVIEW';
                                        } elseif ($submission->status === 'approved') {
                                            $statusText = 'APPROVED';
                                        } elseif ($submission->status === 'rejected') {
                                            $statusText = 'REJECTED';
                                        } elseif ($submission->status === 'changes_requested') {
                                            $statusText = 'CHANGES REQUESTED';
                                            $buttonClass = 'btn-warning';
                                        } else {
                                            $statusText = 'SUBMITTED';
                                        }
                                    } else {
                                        $statusText = 'SUBMITTED';
                                    }
                                @endphp
                                
                                <button class="btn {{ $buttonClass }} btn-sm content-submission-btn" 
                                        id="contentSubmissionBtn-{{ $deliverable['id'] }}">
                                    <i class="mdi {{ $iconClass }} me-1"></i> 
                                    {{ $statusText }}
                                </button>
                            @endif
                        </div>

                        @if($isLate)
                            <div class="alert alert-danger mt-2">
                                <h6 class="alert-heading"><i class="mdi mdi-clock-alert-outline me-1"></i> Deadline Passed</h6>
                                <p class="mb-0">The deadline for this deliverable has passed. Please contact the campaign manager to request a deadline extension.</p>
                            </div>
                        @elseif($submission && $submission->status === 'changes_requested' && !empty($submission->feedback))
                        <div class="alert alert-warning mt-2">
                                <h6 class="alert-heading"><i class="mdi mdi-alert-circle-outline me-1"></i> Changes Requested</h6>
                                <p class="mb-0">{{ $submission->feedback }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
                
                @if(count($creatorData['deliverables']) == 0)
                <div class="card shadow-none border mb-3">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3">
                            <span class="avatar-initial rounded-circle bg-label-primary">
                                <i class="mdi mdi-file-document-outline mdi-24px"></i>
                            </span>
                        </div>
                        <h5 class="card-title mb-2">No Deliverables Found</h5>
                        <p class="card-text text-muted">You don't have any deliverables to display.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Filter Modal - Right Side -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-right">
        <div class="card p-3 h-100">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Deliverables</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="statusFilter" disabled>
                            <option value="">All</option>
                            <option value="in_progress">In Progress</option>
                            <option value="pending_review">Pending Review</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Platform</label>
                        <select class="form-select" id="platformFilter" disabled>
                            <option value="">All</option>
                            <option value="instagram">Instagram</option>
                            <option value="tiktok">TikTok</option>
                            <option value="youtube">YouTube</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <select class="form-select" id="dueDateFilter">
                            <option value="">All</option>
                            <option value="this_week">This Week</option>
                            <option value="next_week">Next Week</option>
                            <option value="this_month">This Month</option>
                            <option value="next_month">Next Month</option>
                            <option value="next_3_months">Next 3 Months</option>
                            <option value="next_6_months">Next 6 Months</option>
                            <option value="next_year">Next Year</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="applyFiltersButton">Apply Filters</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile View Content - Only visible on xs screens -->
<div class="d-block d-sm-none mt-3">

    <!-- Mobile Stats Cards -->
    <div class="mobile-stats mb-4">
        <div class="row g-3">
            <div class="col-4">
                <div class="btn btn-quick-action shadow-sm">
                    <div class="quick-action-icon bg-white">
                        <span class="fw-bold text-primary">{{ count($creatorData['deliverables']) }}</span>
                    </div>
                    <span>{{ __('Total') }}</span>
                </div>
            </div>

            <div class="col-4">
                <div class="btn btn-quick-action shadow-sm">
                    <div class="quick-action-icon bg-white">
                        <span class="fw-bold text-warning">{{ $contentSubmissions->whereIn('status', ['pending', 'changes_requested'])->count() }}</span>
                    </div>
                    <span>{{ __('In Progress') }}</span>
                </div>
            </div>
            <div class="col-4">
                <div class="btn btn-quick-action shadow-sm">
                    <div class="quick-action-icon bg-white">
                        <span class="fw-bold text-success">{{ $contentSubmissions->where('status', 'approved')->count() }}</span>
                    </div>
                    <span>{{ __('Completed') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Quick Actions -->
    <div class="mobile-quick-actions mb-4">
        <div class="row g-3">
            <div class="col-4">
                <div class="btn btn-quick-action shadow-sm">
                    <div class="quick-action-icon bg-white">
                        <span class="fw-bold text-danger">{{ $lateDeliverables->count() }}</span>
                    </div>
                    <span>{{ __('Late') }}</span>
                </div>
            </div>
            <div class="col-4">
                <div class="btn btn-quick-action shadow-sm">
                    <div class="quick-action-icon bg-white">
                        <i class="mdi mdi-currency-usd text-info"></i>
                    </div>
                    <div class="d-flex flex-column align-items-center">
                        @php
                            $totalBudget = 0;
                            foreach ($creatorData['deliverables'] as $deliverable) {
                                foreach ($deliverable['deliverableBudgets'] as $budget) {
                                    $totalBudget += $budget->price;
                                }
                            }
                        @endphp
                        <span class="fw-bold">${{ number_format($totalBudget, 2) }}</span>
                        <span class="small">{{ __('T/B') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <button class="btn btn-quick-action shadow-sm" onclick="window.location.href='{{ route('creator.chat') }}'">
                    <div class="quick-action-icon bg-white position-relative">
                        <i class="mdi mdi-message-outline text-warning"></i>
                    </div>
                    <span>{{ __('Messages') }}</span>
                </button>
            </div>
        </div>
    </div>

    

    <!-- Mobile Deliverables Header -->
    <div class="mobile-deliverables-header mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Deliverables') }}</h5>
        </div>
    </div>

    <div class="deliverable-tabs mb-3">
        <div class="nav nav-pills nav-fill" id="deliverable-tabs" role="tablist">
            <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming-deliverables" type="button" role="tab" aria-controls="upcoming-deliverables" aria-selected="true">
                <i class="mdi mdi-calendar-clock me-1"></i> {{ __('Upcoming') }}
            </button>
        
            <button class="nav-link" id="attention-tab" data-bs-toggle="tab" data-bs-target="#attention-deliverables" type="button" role="tab" aria-controls="attention-deliverables" aria-selected="false">
                <i class="mdi mdi-alert-circle-outline me-1"></i> {{ __('Attention') }}
            </button>
            
        </div>
    </div>


    <!-- Mobile Deliverables List -->
<div class="tab-content p-0" id="deliverableTabContent">
    <!-- Upcoming Deliverables Tab -->
    <div class="tab-pane fade show active" id="upcoming-deliverables" role="tabpanel" aria-labelledby="upcoming-tab">
        <div class="mobile-deliverables-list">
            @php
                // Get upcoming deliverables (not late, sorted by closest deadline)
                $upcomingDeliverables = $creatorData['deliverables']->filter(function($deliverable) use ($currentDate, $currentTime) {
                    return date('Y-m-d', strtotime($deliverable->launch_date)) > $currentDate || 
                           (date('Y-m-d', strtotime($deliverable->launch_date)) == $currentDate && 
                            date('H:i:s', strtotime($deliverable->launch_time ?? '00:00:00')) > $currentTime);
                })->sortBy('launch_date')->take(5);
            @endphp
            
            @forelse($upcomingDeliverables as $deliverable)
            <div class="mobile-deliverable-card mb-3 shadow-sm">
                <div class="card-body">
                    @php
                        // Check if deliverable is late
                        $isLate = date('Y-m-d', strtotime($deliverable['launch_date'])) < date('Y-m-d') || 
                                 (date('Y-m-d', strtotime($deliverable['launch_date'])) == date('Y-m-d') && 
                                  date('H:i:s', strtotime($deliverable['launch_time'] ?? '00:00:00')) < date('H:i:s'));
                        
                        // Find submission for this deliverable
                        $submission = $contentSubmissions->where('deliverable_id', $deliverable['id'])->first();
                        
                        // Determine status
                        $status = $submission ? $submission->status : 'pending';
                    @endphp
                    
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="deliverable-title mb-0">{{ $deliverable['name'] }}</h6>
                        
                        @if($isLate)
                            <span class="status-badge late">{{ __('Late') }}</span>
                        @elseif($status == 'approved')
                            <span class="status-badge approved">{{ __('Approved') }}</span>
                        @elseif($status == 'changes_requested')
                            <span class="status-badge changes_requested">{{ __('Changes Requested') }}</span>
                        @else
                            <span class="status-badge pending">{{ __('Pending') }}</span>
                        @endif
                    </div>
                    
                    <div class="deliverable-date mb-3">
                        <i class="mdi mdi-calendar-outline text-muted"></i>
                        <span>{{ date('M d, Y', strtotime($deliverable['launch_date'])) }}</span>
                    </div>
                    
                    <div class="deliverable-meta mb-3">
                        <div class="d-flex gap-2">
                            <div class="meta-item">
                                <i class="mdi mdi-file-document-outline text-muted"></i>
                                <span>{{ count($deliverable['deliverableGuidelines']) }} {{ __('Reqs') }}</span>
                            </div>

                            <div class="meta-item">
                                <span>
                                    @if(count($deliverable['deliverableBudgets']) > 0)
                                        @php
                                            $totalBudget = 0;
                                            foreach($deliverable['deliverableBudgets'] as $budget) {
                                                $totalBudget += $budget->price;
                                            }
                                        @endphp
                                        ${{ number_format($totalBudget, 2) }}
                                    @else
                                        $0.00
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="deliverable-actions">
                        <div class="row g-2">
                            <div class="col-6">
                                <button class="btn btn-outline-primary w-100 rounded-pill" onclick="openViewDetailsModal('{{ $deliverable['id'] }}')">
                                    <i class="mdi mdi-eye-outline"></i> {{ __('Details') }}
                                </button>
                            </div>
                            <div class="col-6">
                                @if($isLate)
                                    <!-- Late deliverable - always show deadline passed button -->
                                    <button class="btn btn-danger w-100 rounded-pill" disabled>
                                        <i class="mdi mdi-clock-alert-outline"></i> {{ __('Deadline Passed') }}
                                    </button>
                                @elseif($deliverable['status'] !== 'completed' && $submission === null)
                                    <!-- New submission button -->
                                    <button class="btn btn-primary w-100 rounded-pill contentSubmissionBtn-{{ $deliverable['id'] }}"
                                            onclick="openContentSubmissionModal('{{ $deliverable['id'] }}')">
                                        <i class="mdi mdi-upload-outline"></i> {{ __('Submit') }}
                                    </button>
                                @elseif($deliverable['status'] !== 'completed' && $submission && $submission->status === 'changes_requested')
                                    <!-- Resubmit button for changes requested -->
                                    <button class="btn btn-info w-100 rounded-pill contentSubmissionBtn-{{ $deliverable['id'] }}"
                                            onclick="openContentSubmissionModal('{{ $deliverable['id'] }}')">
                                        <i class="mdi mdi-refresh"></i> {{ __('Resubmit') }}
                                    </button>
                                @else
                                    @php
                                        $buttonClass = '';
                                        $iconClass = '';
                                        $statusText = '';
                                        
                                        if ($submission) {
                                            if ($submission->status === 'pending') {
                                                $buttonClass = 'btn-warning';
                                                $iconClass = 'mdi-clock-outline';
                                                $statusText = __('Pending Review');
                                            } elseif ($submission->status === 'approved') {
                                                $buttonClass = 'btn-success';
                                                $iconClass = 'mdi-check-circle-outline';
                                                $statusText = __('Approved');
                                            } elseif ($submission->status === 'rejected') {
                                                $buttonClass = 'btn-danger';
                                                $iconClass = 'mdi-close-circle';
                                                $statusText = __('Rejected');
                                            } elseif ($submission->status === 'changes_requested') {
                                                $buttonClass = 'btn-warning';
                                                $iconClass = 'mdi-alert-circle-outline';
                                                $statusText = __('Changes Requested');
                                            } else {
                                                $buttonClass = 'btn-info';
                                                $iconClass = 'mdi-information-outline';
                                                $statusText = __('Submitted');
                                            }
                                        } else {
                                            $buttonClass = 'btn-info';
                                            $iconClass = 'mdi-information-outline';
                                            $statusText = __('Submitted');
                                        }
                                    @endphp
                                    
                                    <button class="btn {{ $buttonClass }} w-100 rounded-pill">
                                        <i class="mdi {{ $iconClass }}"></i> {{ $statusText }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($isLate)
                    <div class="late-indicator"></div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-4">
                <div class="mb-3">
                    <i class="mdi mdi-calendar-check text-muted" style="font-size: 2.5rem;"></i>
                </div>
                <h6 class="text-muted">{{ __('No upcoming deliverables') }}</h6>
                <p class="small text-muted">{{ __('You don\'t have any upcoming deadlines at the moment.') }}</p>
            </div>
            @endforelse
        </div>

    </div>

    <!-- Needs Attention Tab -->
    <div class="tab-pane fade" id="attention-deliverables" role="tabpanel" aria-labelledby="attention-tab">
        <div class="mobile-deliverables-list">
            @php
                // Get deliverables that need attention (late or changes requested)
                $lateDeliverables = $creatorData['deliverables']->filter(function($deliverable) use ($currentDate, $currentTime) {
                    return date('Y-m-d', strtotime($deliverable->launch_date)) < $currentDate || 
                           (date('Y-m-d', strtotime($deliverable->launch_date)) == $currentDate && 
                            date('H:i:s', strtotime($deliverable->launch_time ?? '00:00:00')) < $currentTime);
                });
                
                $changesRequestedIds = $contentSubmissions->where('status', 'changes_requested')->pluck('deliverable_id');
                $changesRequestedDeliverables = $creatorData['deliverables']->whereIn('id', $changesRequestedIds);
                
                $attentionDeliverables = $lateDeliverables->merge($changesRequestedDeliverables)->unique('id');
            @endphp
            
            @forelse($attentionDeliverables as $deliverable)
            <div class="mobile-deliverable-card mb-3 shadow-sm">
                <div class="card-body">
                    @php
                        $isLate = date('Y-m-d', strtotime($deliverable['launch_date'])) < date('Y-m-d') || 
                                 (date('Y-m-d', strtotime($deliverable['launch_date'])) == date('Y-m-d') && 
                                  date('H:i:s', strtotime($deliverable['launch_time'] ?? '00:00:00')) < date('H:i:s'));
                        
                        $submission = $contentSubmissions->where('deliverable_id', $deliverable['id'])->first();
                        
                        $status = $submission ? $submission->status : 'pending';
                    @endphp
                    
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="deliverable-title mb-0">{{ $deliverable['name'] }}</h6>
                        
                        @if($isLate)
                            <span class="status-badge late">{{ __('Late') }}</span>
                        @elseif($status == 'changes_requested')
                            <span class="status-badge changes_requested">{{ __('Changes Requested') }}</span>
                        @endif
                    </div>
                    
                    <div class="deliverable-date mb-3">
                        <i class="mdi mdi-calendar-outline text-muted"></i>
                        <span>{{ date('M d, Y', strtotime($deliverable['launch_date'])) }}</span>
                    </div>
                    
                    <div class="deliverable-meta mb-3">
                        <div class="d-flex gap-2">
                            <div class="meta-item">
                                <i class="mdi mdi-file-document-outline text-muted"></i>
                                <span>{{ count($deliverable['deliverableGuidelines']) }} {{ __('Reqs') }}</span>
                            </div>

                            <div class="meta-item">
                                <span>
                                    @if(count($deliverable['deliverableBudgets']) > 0)
                                        @php
                                            $totalBudget = 0;
                                            foreach($deliverable['deliverableBudgets'] as $budget) {
                                                $totalBudget += $budget->price;
                                            }
                                        @endphp
                                        ${{ number_format($totalBudget, 2) }}
                                    @else
                                        $0.00
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="deliverable-actions">
                        <div class="row g-2">
                            <div class="col-6">
                                <button class="btn btn-outline-primary w-100 rounded-pill" onclick="openViewDetailsModal('{{ $deliverable['id'] }}')">
                                    <i class="mdi mdi-eye-outline"></i> {{ __('Details') }}
                                </button>
                            </div>
                            <div class="col-6">
                                @if($isLate)
                                    <button class="btn btn-danger w-100 rounded-pill" disabled>
                                        <i class="mdi mdi-clock-alert-outline"></i> {{ __('Deadline Passed') }}
                                    </button>
                                @elseif($deliverable['status'] !== 'completed' && $submission === null)
                                    <button class="btn btn-primary w-100 rounded-pill" 
                                            onclick="openContentSubmissionModal('{{ $deliverable['id'] }}')">
                                        <i class="mdi mdi-upload-outline"></i> {{ __('Submit') }}
                                    </button>
                                @elseif($deliverable['status'] !== 'completed' && $submission && $submission->status === 'changes_requested')
                                    <button class="btn btn-info w-100 rounded-pill" 
                                            onclick="openContentSubmissionModal('{{ $deliverable['id'] }}')">
                                        <i class="mdi mdi-refresh"></i> {{ __('Resubmit') }}
                                    </button>
                                @else
                                    @php
                                        $buttonClass = '';
                                        $iconClass = '';
                                        $statusText = '';
                                        
                                        if ($submission) {
                                            if ($submission->status === 'pending') {
                                                $buttonClass = 'btn-warning';
                                                $iconClass = 'mdi-clock-outline';
                                                $statusText = __('Pending Review');
                                            } elseif ($submission->status === 'approved') {
                                                $buttonClass = 'btn-success';
                                                $iconClass = 'mdi-check-circle-outline';
                                                $statusText = __('Approved');
                                            } elseif ($submission->status === 'rejected') {
                                                $buttonClass = 'btn-danger';
                                                $iconClass = 'mdi-close-circle';
                                                $statusText = __('Rejected');
                                            } elseif ($submission->status === 'changes_requested') {
                                                $buttonClass = 'btn-warning';
                                                $iconClass = 'mdi-alert-circle-outline';
                                                $statusText = __('Changes Requested');
                                            } else {
                                                $buttonClass = 'btn-info';
                                                $iconClass = 'mdi-information-outline';
                                                $statusText = __('Submitted');
                                            }
                                        } else {
                                            $buttonClass = 'btn-info';
                                            $iconClass = 'mdi-information-outline';
                                            $statusText = __('Submitted');
                                        }
                                    @endphp
                                    
                                    <button class="btn {{ $buttonClass }} w-100 rounded-pill">
                                        <i class="mdi {{ $iconClass }}"></i> {{ $statusText }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($isLate)
                    <div class="late-indicator"></div>
                    @endif
                    
                    @if($submission && $submission->status === 'changes_requested' && !empty($submission->feedback))
                    <div class="changes-requested-container mt-2">
                        <button type="button" class="btn btn-warning w-100 rounded-pill changes-toggle" data-deliverable-id="{{ $deliverable['id'] }}">
                            <i class="mdi mdi-alert-circle-outline me-1"></i> {{ __('VIEW CHANGES REQUESTED') }}
                            <i class="mdi mdi-chevron-down ms-auto changes-toggle-icon"></i>
                        </button>
                        
                        <div class="changes-content" id="view-changes-content-attention-{{ $deliverable['id'] }}" style="display: none; max-height: 0; overflow: hidden;">
                            <div class="changes-panel mt-2">
                                <div class="changes-feedback-section">
                                    <div class="changes-header">
                                        <i class="mdi mdi-alert-circle-outline text-warning me-2"></i>
                                        <span>{{ __('Changes Requested') }}</span>
                                    </div>
                                    <div class="changes-body">
                                        {{ $submission->feedback }}
                                    </div>
                                </div>
                                
                                @if(isset($submission->contentSubmissionHistories) && $submission->contentSubmissionHistories->count() > 0)
                                    <div class="submission-history-section mt-3">
                                        <div class="history-header">
                                            <i class="mdi mdi-history text-primary me-2"></i>
                                            <span>{{ __('Submission History') }}</span>
                                        </div>
                                        <div class="submission-history">
                                            @foreach($submission->contentSubmissionHistories as $history)
                                                <div class="history-item">
                                                    <div class="history-item-header">
                                                        <div class="history-date">
                                                            <i class="mdi mdi-calendar-outline text-muted me-1"></i>
                                                            {{ date('M d, Y g:i A', strtotime($history->created_at)) }}
                                                        </div>
                                                        <div class="history-status">
                                                            @php
                                                                $statusClass = 'info';
                                                                if ($history->status === 'approved') {
                                                                    $statusClass = 'success';
                                                                } elseif ($history->status === 'changes_requested') {
                                                                    $statusClass = 'warning';
                                                                } elseif ($history->status === 'rejected') {
                                                                    $statusClass = 'danger';
                                                                } elseif ($history->status === 'submitted') {
                                                                    $statusClass = 'info';
                                                                }
                                                            @endphp
                                                            <span class="badge bg-{{ $statusClass }}">
                                                                {{ ucfirst(str_replace('_', ' ', $history->status)) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @if(!empty($history->feedback))
                                                        <div class="history-feedback">
                                                            {{ $history->feedback }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-4">
                <div class="mb-3">
                    <i class="mdi mdi-check-circle text-success" style="font-size: 2.5rem;"></i>
                </div>
                <h6 class="text-success">{{ __('All caught up!') }}</h6>
                <p class="small text-muted">{{ __('You don\'t have any deliverables that need attention.') }}</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

    @include('content.creator.mobile-navigation')
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get elements
    const filterModal = document.getElementById('filterModal');
    const applyFiltersButton = document.getElementById('applyFiltersButton');
    const filterModalInstance = new bootstrap.Modal(filterModal);
    
    // Function to safely move focus outside modal
    function moveFocusOutside() {
        document.activeElement.blur();
        setTimeout(function() {
            const filterButton = document.getElementById('filterButton');
            if (filterButton) filterButton.focus();
        }, 100);
    }
    
    // Event listeners
    filterModal.addEventListener('hidden.bs.modal', moveFocusOutside);
    
    applyFiltersButton.addEventListener('click', function() {
        applyFilters();
        filterModalInstance.hide();
    });
    
    // Add click handlers to close buttons
    filterModal.querySelectorAll('.btn-close, .btn-secondary').forEach(button => {
        button.addEventListener('click', moveFocusOutside);
    });
});

function applyFilters() {
    // Get filter values
    const statusFilter = document.getElementById('statusFilter').value;
    const platformFilter = document.getElementById('platformFilter').value;
    const dueDateFilter = document.getElementById('dueDateFilter').value;
    
    // Show loading indicator
    const deliverableList = document.querySelector('.deliverable-list');
    deliverableList.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading...</p></div>';
    
    // Prepare data and send request
    const formData = new FormData();
    formData.append('status', statusFilter);
    formData.append('platform', platformFilter);
    formData.append('dueDate', dueDateFilter);
    formData.append('_token', '{{ csrf_token() }}');
    
    // Send request
    fetch('/creator/filter-deliverables', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            console.log('data', data);
            console.log('deliverableList', data.deliverables);
            // Handle successful response
            displayDeliverables(data.deliverables, deliverableList);
            updateActiveFilterBadges(statusFilter, platformFilter, dueDateFilter);
        })
        .catch(error => {
            // Handle error
            console.error('Error:', error);
            deliverableList.innerHTML = '<div class="alert alert-danger">Error loading deliverables</div>';
        });
}

// Helper function to display deliverables
function displayDeliverables(deliverables, container) {
    container.innerHTML = '';
    
    if (deliverables.length === 0) {
        container.innerHTML = `
            <div class="card shadow-none border mb-3 no-results-message">
                <div class="card-body text-center">
                    <h5 class="card-title mb-3">No Deliverables Found</h5>
                    <p class="card-text">No deliverables match your filter criteria.</p>
                    <button class="btn btn-outline-primary" onclick="clearFilters()">Clear Filters</button>
                </div>
            </div>
        `;
        return;
    }
    
    // Create and append each deliverable card
    deliverables.forEach(deliverable => {
        const card = createDeliverableCard(deliverable);
        container.appendChild(card);
    });
}

// Helper function to create a deliverable card
function createDeliverableCard(deliverable) {
    const card = document.createElement('div');
    
    const isLate = new Date(deliverable.launch_date) < new Date() || 
                  (new Date(deliverable.launch_date).toDateString() === new Date().toDateString() && 
                   new Date(`1970-01-01T${deliverable.launch_time}`).getTime() < new Date().getTime());
    
    card.className = `card shadow-none border mb-3 ${isLate ? 'late-deliverable border-danger' : ''}`;
    
    const launchDate = new Date(deliverable.launch_date);
    const formattedDate = launchDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    const formattedTime = deliverable.launch_time ? new Date(`1970-01-01T${deliverable.launch_time}`).toLocaleTimeString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true }) : '';
    
    let statusClass = 'info';
    if (deliverable.status === 'in_progress') statusClass = 'warning';
    if (deliverable.status === 'completed') statusClass = 'success';
    if (isLate) statusClass = 'danger';
    
    const displayStatus = isLate ? 'Late' : (deliverable.status ? deliverable.status.replace('_', ' ') : 'Pending');
    
    const guidelines = deliverable.deliverableGuidelines || [];
    const budgets = deliverable.deliverableBudgets || [];
    
    const submission = deliverable.contentSubmission || null;
    
    console.log("here is the deliverable", deliverable);
    console.log("here is the submission", submission);
    card.innerHTML = `
        <div class="card-header bg-transparent p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="card-title mb-0">${deliverable.name}</h5>
                <span class="badge bg-label-${statusClass}">
                    ${displayStatus.charAt(0).toUpperCase() + displayStatus.slice(1)}
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0 text-muted small">Platform: ${deliverable.content_type || 'N/A'}</p>
                
                ${isLate ? `
                    <p class="mb-0 text-danger small">
                        <i class="mdi mdi-clock-alert-outline me-1"></i>
                        Overdue: ${formattedDate}
                        <br>
                        <i class="mdi mdi-clock-outline me-1"></i>
                        ${formattedTime}
                    </p>
                ` : `
                    <p class="mb-0 small">
                        Due: ${formattedDate}
                        <br>
                        <i class="mdi mdi-clock-outline me-1"></i>
                        ${formattedTime}
                    </p>
                `}
            </div>
        </div>
        
        <div class="card-body p-3">
            <!-- Info Cards Grid -->
            <div class="row g-2 mb-3">
                <!-- Requirements Card -->
                <div class="col-4">
                    <div class="card bg-white h-100 mb-0">
                        <div class="card-body p-2 text-center">
                            <div class="avatar mx-auto mb-2">
                                <span class="avatar-initial rounded bg-success"><i class="mdi mdi-clipboard-list-outline"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">${guidelines.length}</h6>
                                <small class="text-muted">Requirements</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Content Type Card -->
                <div class="col-4">
                    <div class="card bg-white h-100 mb-0">
                        <div class="card-body p-2 text-center">
                            <div class="avatar mx-auto mb-2">
                                <span class="avatar-initial rounded bg-warning"><i class="mdi mdi-file-document-outline"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0 text-truncate" title="${deliverable.content_type || 'N/A'}">
                                    ${deliverable.content_type || 'N/A'}
                                </h6>
                                <small class="text-muted">Content Type</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Budget Card -->
                <div class="col-4">
                    <div class="card bg-white h-100 mb-0">
                        <div class="card-body p-2 text-center">
                            <div class="avatar mx-auto mb-2">
                                <span class="avatar-initial rounded bg-info"><i class="mdi mdi-currency-usd"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">
                                    @if(isset($deliverable) && isset($deliverable['deliverableBudgets']) && count($deliverable['deliverableBudgets']) > 0)
                                        @php
                                            $totalBudget = 0;
                                            foreach($deliverable['deliverableBudgets'] as $budget) {
                                                $totalBudget += $budget->price;
                                            }
                                        @endphp
                                        ${{ number_format($totalBudget, 2) }}
                                    @else
                                        $0.00
                                    @endif
                                </h6>
                                <small class="text-muted">Budget</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Requirements Section -->
            <div class="mt-3">
                <h6 class="fw-semibold mb-2">Requirements:</h6>
                <div class="bg-white p-2 rounded">
                    ${guidelines.length > 0 ? 
                        `<ul class="ps-3 mb-0">
                            ${guidelines.map(guideline => `<li class="mb-1">${guideline.details}</li>`).join('')}
                        </ul>` :
                        `<p class="mb-0 text-center text-muted">No requirements specified</p>`
                    }
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-end mt-3">
                <button class="btn btn-outline-primary btn-sm" onclick="openViewDetailsModal('${deliverable.id}')">
                    <i class="mdi mdi-eye-outline me-1"></i> VIEW DETAILS
                </button>
                
                ${(() => {
                    if (isLate) {
                        return `
                            <button class="btn btn-danger btn-sm content-submission-btn" disabled>
                                <i class="mdi mdi-clock-alert-outline me-1"></i> DEADLINE PASSED
                            </button>
                        `;
                    } else if (deliverable.status !== 'completed' && !submission) {
                        return `
                            <button class="btn btn-primary btn-sm content-submission-btn contentSubmissionBtn-${deliverable.id}" 
                                    id="contentSubmissionBtn-${deliverable.id}" 
                                    onclick="openContentSubmissionModal('${deliverable.id}')">
                                <i class="mdi mdi-upload-outline me-1"></i> SUBMIT CONTENT
                            </button>
                        `;
                    } else if (deliverable.status !== 'completed' && submission && submission.status === 'changes_requested') {
                        return `
                            <button class="btn btn-warning btn-sm content-submission-btn contentSubmissionBtn-${deliverable.id}" 
                                    onclick="openContentSubmissionModal('${deliverable.id}')">
                                <i class="mdi mdi-refresh me-1"></i> RESUBMIT CONTENT
                            </button>
                        `;
                    } else {
                        let buttonClass = 'btn-info';
                        let iconClass = '';
                        let statusText = 'SUBMITTED';
                        
                        if (submission) {
                            if (submission.status === 'pending') {
                                buttonClass = 'btn-warning';
                                iconClass = 'mdi-clock-outline';
                                statusText = 'PENDING REVIEW';
                            } else if (submission.status === 'approved') {
                                buttonClass = 'btn-success';
                                iconClass = 'mdi-check-circle-outline';
                                statusText = 'APPROVED';
                            } else if (submission.status === 'rejected') {
                                buttonClass = 'btn-danger';
                                iconClass = 'mdi-close-circle';
                                statusText = 'REJECTED';
                            } else if (submission.status === 'changes_requested') {
                                buttonClass = 'btn-warning';
                                iconClass = 'mdi-alert-circle-outline';
                                statusText = 'CHANGES REQUESTED';
                            }
                        }
                        
                        return `
                            <button class="btn ${buttonClass} btn-sm content-submission-btn" 
                                    id="contentSubmissionBtn-${deliverable.id}">
                                <i class="mdi ${iconClass} me-1"></i> 
                                ${statusText}
                            </button>
                        `;
                    }
                })()}
            </div>
            
            ${isLate ? `
                <div class="alert alert-danger mt-2">
                    <h6 class="alert-heading"><i class="mdi mdi-clock-alert-outline me-1"></i> Deadline Passed</h6>
                    <p class="mb-0">The deadline for this deliverable has passed. Please contact the campaign manager to request a deadline extension.</p>
                </div>
            ` : ''}
            
            ${submission && submission.status === 'changes_requested' && submission.feedback ? `
                <div class="alert alert-warning mt-2">
                    <h6 class="alert-heading"><i class="mdi mdi-alert-circle-outline me-1"></i> Changes Requested</h6>
                    <p class="mb-0">${submission.feedback}</p>
                </div>
            ` : ''}
        </div>
    `;
    
    return card;
}

function updateActiveFilterBadges(statusFilter, platformFilter, dueDateFilter) {
    // Create or get the active filters container
    let activeFiltersContainer = document.querySelector('.active-filters');
    if (!activeFiltersContainer) {
        activeFiltersContainer = document.createElement('div');
        activeFiltersContainer.className = 'active-filters d-flex flex-wrap gap-2 mb-3';
        // document.querySelector('.deliverable-list').before(activeFiltersContainer);
    }
    
    // Clear existing badges
    activeFiltersContainer.innerHTML = '';
    
    // Add heading if any filters are active
    if (statusFilter || platformFilter || dueDateFilter) {
        const heading = document.createElement('div');
        heading.className = 'me-2 mb-2 ps-3';
        heading.textContent = 'Active Filters:';
        activeFiltersContainer.appendChild(heading);
    }
    
    // Add status badge if active
    if (statusFilter) {
        const badge = createFilterBadge('Status: ' + statusFilter.replace('_', ' '), function() {
            document.getElementById('statusFilter').value = '';
            applyFilters();
        });
        activeFiltersContainer.appendChild(badge);
    }
    
    // Add platform badge if active
    if (platformFilter) {
        const badge = createFilterBadge('Platform: ' + platformFilter, function() {
            document.getElementById('platformFilter').value = '';
            applyFilters();
        });
        activeFiltersContainer.appendChild(badge);
    }
    
    // Add due date badge if active
    if (dueDateFilter) {
        const badge = createFilterBadge('Due: ' + dueDateFilter.replace('_', ' '), function() {
            document.getElementById('dueDateFilter').value = '';
            applyFilters();
        });
        activeFiltersContainer.appendChild(badge);
    }
}

function createFilterBadge(text, removeCallback) {
    const badge = document.createElement('div');

    badge.className = 'badge bg-primary d-flex align-items-center';
    badge.innerHTML = `
        ${text}
        <button type="button" class="btn-close btn-close-white ms-2" aria-label="Remove filter"></button>
    `;
    badge.querySelector('.btn-close').addEventListener('click', removeCallback);
    return badge;
}

function clearFilters(){
    const statusFilter = document.getElementById('statusFilter');
    const platformFilter = document.getElementById('platformFilter');
    const dueDateFilter = document.getElementById('dueDateFilter');
    statusFilter.value = '';
    platformFilter.value = '';
    dueDateFilter.value = '';
    applyFilters();
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const changesToggleButtons = document.querySelectorAll('.changes-toggle');
    
    changesToggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const deliverableId = this.getAttribute('data-deliverable-id');
            const changesContent = document.getElementById(`view-changes-content-attention-${deliverableId}`);
            
            if (!changesContent) {
                console.error(`Element with ID changes-content-${deliverableId} not found`);
                return;
            }
            
            const toggleIcon = this.querySelector('.changes-toggle-icon');
            
            if (changesContent.style.display === 'none' || changesContent.style.display === '') {
                changesContent.style.display = 'block';
                changesContent.style.maxHeight = '0px';
                
                setTimeout(() => {
                    changesContent.style.transition = 'max-height 0.3s ease-in-out';
                    changesContent.style.maxHeight = changesContent.scrollHeight + 'px';
                    toggleIcon.style.transform = 'rotate(180deg)';
                    this.classList.remove('btn-warning');
                    this.classList.add('btn-warning');
                    this.style.borderBottomLeftRadius = '0';
                    this.style.borderBottomRightRadius = '0';
                }, 10);
            } else {
                changesContent.style.maxHeight = '0px';
                toggleIcon.style.transform = 'rotate(0deg)';
                this.style.borderBottomLeftRadius = '50rem';
                this.style.borderBottomRightRadius = '50rem';
                
                setTimeout(() => {
                    changesContent.style.display = 'none';
                }, 300);
            }
        });
    });

    document.querySelectorAll('.history-item').forEach(item => {
        const statusBadge = item.querySelector('.badge');
        if (statusBadge) {
            const status = statusBadge.textContent.trim().toLowerCase().replace(' ', '_');
            item.classList.add(status);
        }
    });
});
</script>
<script>
    setInterval(() => {
        fetch('/creator/ping-activity', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
    }, 300000);
</script>

<style>
.modal-dialog-right {
    position: fixed;
    margin: auto;
    width: 400px;
    height: 100%;
    right: 0;
    top: 0;
}

.modal-dialog-right .modal-content {
    height: 100%;
    border-radius: 0;
    border: none;
}

.modal-dialog-right .modal-body {
    overflow-y: auto;
}

.modal.fade .modal-dialog-right {
    transform: translateX(100%);
    transition: transform 0.3s ease-out;
}

.modal.show .modal-dialog-right {
    transform: translateX(0);
}

/* Responsive styles for cards */
@media (max-width: 767px) {
    .card-header {
        padding: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .deliverable-list {
        padding: 0.5rem;
        max-height: 600px;
    }
    
    .row {
        margin-right: -0.5rem;
        margin-left: -0.5rem;
    }
    
    .col-md-4, .col-md-8, .col-lg-3, .col-sm-6 {
        padding-right: 0.5rem;
        padding-left: 0.5rem;
    }
    
    .badge {
        font-size: 0.7rem;
    }
    
    .btn {
        padding: 0.4rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .modal-dialog-right {
        width: 90%;

    }
    .modal-dialog-right {
        right: 5%;
    }
}

/* Improve small screen layout */
@media (max-width: 576px) {
    .container-xxl {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
    
    h4.card-title {
        font-size: 1.25rem;
    }
    
    h5.card-title {
        font-size: 1.1rem;
    }
    
    .card-text {
        font-size: 0.875rem;
    }
    
    .avatar-initial {
        width: 32px;
        height: 32px;
    }
    
    .mdi-24px {
        font-size: 20px;
    }
}

.late-deliverable {
    border-left: 4px solid #ff0000 !important;
}
</style>
@endsection