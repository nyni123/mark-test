@extends('layouts/creatorLayout')

@section('title', 'Creator Deliverables')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
<link rel="stylesheet" href="{{asset('assets/css/creator-deliverables.css')}}" />

@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
@endsection

<script>
    window.SITE_URL = "{{ config('app.url') }}";
</script>
<script src="{{ asset('assets/js/shared/file-viewer.js') }}"></script>

<!-- @include('layouts.sections.scripts.chat-notifications') -->
@include('content.creator.content-submission-modal')

@php
    $deliverables = $creatorData['deliverables'];
    $deliverableIds = $deliverables->pluck('id');
    
    $currentDate = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    // Identify late deliverables
    $lateDeliverables = $deliverables->filter(function($deliverable) use ($currentDate, $currentTime) {
        return date('Y-m-d', strtotime($deliverable->launch_date)) < $currentDate || 
               (date('Y-m-d', strtotime($deliverable->launch_date)) == $currentDate && 
                date('H:i:s', strtotime($deliverable->launch_time)) < $currentTime);
    });
@endphp

@section('content')
@include('layouts/pageLoader')
<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="filterModalLabel">Filter Deliverables</h5>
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
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="applyFiltersButton">Apply Filters</button>
            </div>
        </div>
    </div>
</div>

<!-- Mobile View Content -->
<div class="mobile-view">
    <!-- Mobile Header -->
    <div class="mobile-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0">{{ __('Your Deliverables') }}</h4>
                <p class="text-muted mb-0">{{ __('Manage your content deliverables') }}</p>
            </div>
            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="mdi mdi-filter-outline me-1"></i> {{ __('Filter') }}
            </button>
        </div>
    </div>

    <!-- Mobile Deliverables List -->
    <div class="mobile-deliverables-list">
        @forelse($deliverables as $deliverable)
        <div class="mobile-deliverable-card mb-3 shadow-sm">
            <div class="card-body">
                @php
                    $isLate = $lateDeliverables->contains('id', $deliverable['id']);
                    $submission = $contentSubmissions->where('deliverable_id', $deliverable['id'])->first();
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
                        
                        @if(count($deliverable['deliverableBudgets']) > 0)
                            @php
                                $totalBudget = 0;
                                foreach($deliverable['deliverableBudgets'] as $budget) {
                                    $totalBudget += $budget->price;
                                }
                            @endphp
                            <div class="meta-item">
                                <span>
                                    ${{ number_format($totalBudget, 2) }}
                                </span>
                            </div>
                        @else
                            <div class="meta-item">
                                <span>
                                    $0.00
                                </span>
                            </div>
                        @endif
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
                                <button class="btn btn-primary w-100 rounded-pill contentSubmissionBtn-{{ $deliverable['id'] }}" 
                                        onclick="openContentSubmissionModal('{{ $deliverable['id'] }}')">
                                    <i class="mdi mdi-upload-outline"></i> {{ __('Submit') }}
                                </button>
                            @elseif($deliverable['status'] !== 'completed' && $submission && $submission->status === 'changes_requested')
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
                
                @if($submission && $submission->status === 'changes_requested' && !empty($submission->feedback))
                <div class="changes-requested-container mt-2">
                    <button class="btn btn-warning w-100 rounded-pill changes-toggle" data-deliverable-id="{{ $deliverable['id'] }}">
                        <i class="mdi mdi-alert-circle-outline me-1"></i> {{ __('VIEW CHANGES REQUESTED') }}
                        <i class="mdi mdi-chevron-down ms-auto changes-toggle-icon"></i>
                    </button>
                    
                    <div class="changes-content" id="changes-content-{{ $deliverable['id'] }}" style="display: none; max-height: 0; overflow: hidden;">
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
                            
                            @if($submission->contentSubmissionHistories && $submission->contentSubmissionHistories->count() > 0)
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
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="mdi mdi-package-variant-closed text-muted" style="font-size: 3rem;"></i>
            </div>
            <h6 class="text-muted">{{ __('No deliverables found') }}</h6>
            <p class="small text-muted">{{ __('You don\'t have any deliverables assigned yet.') }}</p>
        </div>
        @endforelse
    </div>
</div>

@include('content.creator.mobile-navigation')


<script>
document.addEventListener('DOMContentLoaded', function() {
    function redirectBasedOnSize() {
        if (window.innerWidth >= 576) {
            window.location.href = 'dashboard';
        }
    }
    
    redirectBasedOnSize();
    window.addEventListener('resize', function() {
        clearTimeout(window.resizeTimer);
        window.resizeTimer = setTimeout(redirectBasedOnSize, 50);
    });
    
    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const x = e.clientX - e.target.getBoundingClientRect().left;
            const y = e.clientY - e.target.getBoundingClientRect().top;
            
            const ripple = document.createElement('span');
            ripple.classList.add('ripple-effect');
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // FILTER FUNCTIONALITY
    const filterModal = document.getElementById('filterModal');
    const applyFiltersButton = document.getElementById('applyFiltersButton');
    
    if (filterModal && applyFiltersButton) {
        const filterModalInstance = new bootstrap.Modal(filterModal);
        
        function moveFocusOutside() {
            document.activeElement.blur();
            setTimeout(function() {
                const filterButton = document.getElementById('filterButton');
                if (filterButton) filterButton.focus();
            }, 100);
        }
        
        filterModal.addEventListener('hidden.bs.modal', moveFocusOutside);
        
        applyFiltersButton.addEventListener('click', function() {
            applyFilters();
            filterModalInstance.hide();
        });
        
        // Add click handlers to close buttons
        filterModal.querySelectorAll('.btn-close, .btn-secondary').forEach(button => {
            button.addEventListener('click', moveFocusOutside);
        });
    }
    
    // Changes requested toggle functionality
    const changesToggleButtons = document.querySelectorAll('.changes-toggle');
    changesToggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const deliverableId = this.getAttribute('data-deliverable-id');
            const changesContent = document.getElementById(`view-changes-content-${deliverableId}`);
            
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

    // Add color-coding to history items based on status
    document.querySelectorAll('.history-item').forEach(item => {
        const statusBadge = item.querySelector('.badge');
        if (statusBadge) {
            const status = statusBadge.textContent.trim().toLowerCase().replace(' ', '_');
            item.classList.add(status);
        }
    });
});

const FilterManager = {
    apply: function() {
        const filters = {
            status: document.getElementById('statusFilter')?.value || '',
            platform: document.getElementById('platformFilter')?.value || '',
            dueDate: document.getElementById('dueDateFilter')?.value || ''
        };
        
        const deliverableList = document.querySelector('.mobile-deliverables-list');
        if (!deliverableList) {
            console.error('Error: Could not find .mobile-deliverables-list element');
            return;
        }
        
        // Show loading indicator
        deliverableList.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading...</p></div>';
        
        // Prepare data
        const formData = new FormData();
        formData.append('status', filters.status);
        formData.append('platform', filters.platform);
        formData.append('dueDate', filters.dueDate);
        formData.append('_token', '{{ csrf_token() }}');
        
        // Send request
        fetch('/creator/filter-deliverables', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Update filter badges
            this.updateBadges(filters.status, filters.platform, filters.dueDate);
            
            // Update the content
            if (data.html) {
                deliverableList.innerHTML = data.html;
                initializeEventListeners();
            } else {
                deliverableList.innerHTML = '<div class="alert alert-danger">Error: No content received</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            deliverableList.innerHTML = '<div class="alert alert-danger">Error loading deliverables</div>';
        });
    },
    
    // Update filter badges
    updateBadges: function(status, platform, dueDate) {
        const existingBadges = document.querySelector('.filter-badges-container');
        if (existingBadges) {
            existingBadges.remove();
        }
        
        if (!status && !platform && !dueDate) {
            return;
        }
        
        const container = document.createElement('div');
        container.className = 'filter-badges-container d-flex align-items-center mb-3 mt-2';
        
        const filtersLabel = document.createElement('div');
        filtersLabel.className = 'me-2 text-muted';
        filtersLabel.textContent = 'Active Filters:';
        container.appendChild(filtersLabel);
        
        const badgesContainer = document.createElement('div');
        badgesContainer.className = 'd-flex flex-wrap gap-2';
        container.appendChild(badgesContainer);
        
        const statusText = status ? document.querySelector(`#statusFilter option[value="${status}"]`)?.textContent : '';
        const platformText = platform ? document.querySelector(`#platformFilter option[value="${platform}"]`)?.textContent : '';
        const dueDateText = dueDate ? document.querySelector(`#dueDateFilter option[value="${dueDate}"]`)?.textContent : '';
        
        if (status && statusText) {
            this.addBadge(badgesContainer, 'Status', statusText, () => {
                document.getElementById('statusFilter').value = '';
                this.apply();
            });
        }
        
        if (platform && platformText) {
            this.addBadge(badgesContainer, 'Platform', platformText, () => {
                document.getElementById('platformFilter').value = '';
                this.apply();
            });
        }
        
        if (dueDate && dueDateText) {
            this.addBadge(badgesContainer, 'Due', dueDateText, () => {
                document.getElementById('dueDateFilter').value = '';
                this.apply();
            });
        }
        
        const clearButton = document.createElement('button');
        clearButton.className = 'btn btn-sm btn-outline-secondary ms-auto';
        clearButton.textContent = 'Clear All';
        clearButton.onclick = clearFilters;
        container.appendChild(clearButton);
        
        const deliverableList = document.querySelector('.mobile-deliverables-list');
        if (deliverableList) {
            deliverableList.parentNode.insertBefore(container, deliverableList);
        }
    },
    
    addBadge: function(container, label, value, removeCallback) {
        const badge = document.createElement('div');
        badge.className = 'badge bg-primary d-flex align-items-center';
        
        const text = document.createElement('span');
        text.textContent = `${label}: ${value}`;
        badge.appendChild(text);
        
        const closeButton = document.createElement('button');
        closeButton.className = 'btn-close btn-close-white ms-2';
        closeButton.setAttribute('aria-label', 'Remove filter');
        closeButton.onclick = removeCallback;
        badge.appendChild(closeButton);
        
        container.appendChild(badge);
    },
    
    clear: function() {
        const statusFilter = document.getElementById('statusFilter');
        const platformFilter = document.getElementById('platformFilter');
        const dueDateFilter = document.getElementById('dueDateFilter');
        
        if (statusFilter) statusFilter.value = '';
        if (platformFilter) platformFilter.value = '';
        if (dueDateFilter) dueDateFilter.value = '';
        
        const existingBadges = document.querySelector('.filter-badges-container');
        if (existingBadges) {
            existingBadges.remove();
        }
        
        this.apply();
    }
};

function initializeEventListeners() {
    const changesToggleButtons = document.querySelectorAll('.changes-toggle');
    changesToggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const deliverableId = this.getAttribute('data-deliverable-id');
            const changesContent = document.getElementById(`changes-content-${deliverableId}`);
            const toggleIcon = this.querySelector('.changes-toggle-icon');
            
            if (changesContent.style.display === 'none' || changesContent.style.display === '') {
                changesContent.style.display = 'block';
                changesContent.style.maxHeight = '0px';
                
                setTimeout(() => {
                    changesContent.style.transition = 'max-height 0.5s ease-in-out';
                    changesContent.style.maxHeight = changesContent.scrollHeight + 'px';
                    toggleIcon.style.transform = 'rotate(180deg)';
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
                }, 500);
            }
        });
    });
}

function applyFilters() {
    FilterManager.apply();
}

function clearFilters() {
    FilterManager.clear();
}

document.addEventListener('DOMContentLoaded', function() {
    const filterButton = document.getElementById('applyFiltersButton');
    if (filterButton) {
        const newFilterButton = filterButton.cloneNode(true);
        filterButton.parentNode.replaceChild(newFilterButton, filterButton);
        
        newFilterButton.addEventListener('click', function() {
            FilterManager.apply();
            const filterModal = bootstrap.Modal.getInstance(document.getElementById('filterModal'));
            if (filterModal) {
                filterModal.hide();
            }
        });
    }
    
    initializeEventListeners();
});

</script>
@endsection