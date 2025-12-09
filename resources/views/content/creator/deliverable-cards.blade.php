@if(count($deliverables) > 0)
    @foreach($deliverables as $deliverable)
        @php
            $submission = $deliverable['contentSubmission'] ?? null;
            $status = $submission ? $submission['status'] : '';
            
            $launchDate = $deliverable['launch_date'];
            $currentDate = date('Y-m-d');
            $isLate = strtotime($launchDate) < strtotime($currentDate);
            
            if ($isLate) {
                $badgeClass = 'status-badge late';
                $badgeText = __('LATE');
                $buttonClass = 'btn-outline-danger';
                $buttonIcon = 'mdi-clock-alert-outline';
                $buttonText = __('DEADLINE PASSED');
                $buttonDisabled = 'disabled';
                $buttonAction = '';
            } elseif ($status === 'approved') {
                $badgeClass = 'status-badge approved';
                $badgeText = __('APPROVED');
                $buttonClass = 'btn-success';
                $buttonIcon = 'mdi-check-circle-outline';
                $buttonText = __('APPROVED');
                $buttonDisabled = '';
                $buttonAction = '';
            } elseif ($status === 'changes_requested') {
                $badgeClass = 'status-badge changes_requested';
                $badgeText = __('CHANGES REQUESTED');
                $buttonClass = 'btn-info';
                $buttonIcon = 'mdi-refresh';
                $buttonText = __('RESUBMIT');
                $buttonDisabled = '';
                $buttonAction = "onclick=\"openContentSubmissionModal('{$deliverable['id']}')\"";
            } elseif ($status === 'pending' || $status === 'submitted') {
                $badgeClass = 'status-badge pending';
                $badgeText = __('PENDING REVIEW');
                $buttonClass = 'btn-warning';
                $buttonIcon = 'mdi-clock-outline';
                $buttonText = __('PENDING REVIEW');
                $buttonDisabled = '';
                $buttonAction = '';
            } elseif ($status === 'rejected') {
                $badgeClass = 'status-badge rejected';
                $badgeText = __('REJECTED');
                $buttonClass = 'btn-danger';
                $buttonIcon = 'mdi-close-circle-outline';
                $buttonText = __('REJECTED');
                $buttonDisabled = '';
                $buttonAction = '';
            } else {
                $badgeClass = 'status-badge pending';
                $badgeText = __('PENDING');
                $buttonClass = 'btn-primary';
                $buttonIcon = 'mdi-upload-outline';
                $buttonText = __('SUBMIT');
                $buttonDisabled = '';
                $buttonAction = "onclick=\"openContentSubmissionModal('{$deliverable['id']}')\"";
            }
        @endphp

        <div class="mobile-deliverable-card mb-3 shadow-sm {{ $isLate ? 'border-danger border-3 border-start' : '' }}">
            <div class="card-body">

                @if($isLate)
                    <div class="late-indicator"></div>
                @endif

                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="deliverable-title mb-0">{{ $deliverable['name'] }}</h6>
                    <span class="badge {{ $badgeClass }} rounded-pill">{{ $badgeText }}</span>
                </div>
                
                <div class="deliverable-date mb-3">
                    <i class="mdi mdi-calendar-outline text-muted"></i>
                    <span>{{ date('M d, Y', strtotime($deliverable['launch_date'])) }}</span>
                </div>
                
                <div class="deliverable-meta mb-3">
                    <div class="d-flex gap-2">
                        <div class="meta-item">
                            <i class="mdi mdi-file-document-outline text-muted"></i>
                            <span>{{ count($deliverable['deliverableGuidelines'] ?? []) }} {{ __('Reqs') }}</span>
                        </div>
                        
                        @if(!empty($deliverable['deliverableBudgets']))
                            <div class="meta-item">
                                <i class="mdi mdi-currency-usd text-muted"></i>
                                <span>
                                    @php
                                        $totalBudget = 0;
                                        foreach($deliverable['deliverableBudgets'] as $budget) {
                                            $totalBudget += $budget['price'] ?? 0;
                                        }
                                    @endphp
                                    {{ number_format($totalBudget, 2) }}
                                </span>
                            </div>
                        @else
                            <div class="meta-item">
                                <i class="mdi mdi-currency-usd text-muted"></i>
                                <span>
                                    0.00
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="deliverable-actions">
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-outline-primary w-100 rounded-pill" onclick="openViewDetailsModal('{{ $deliverable['id'] }}')">
                                <i class="mdi mdi-eye-outline"></i> {{ __('DETAILS') }}
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn {{ $buttonClass }} w-100 rounded-pill contentSubmissionBtn-{{ $deliverable['id'] }}" {{ $buttonDisabled }} {!! $buttonAction !!}>
                                <i class="mdi {{ $buttonIcon }}"></i> {{ $buttonText }}
                            </button>
                        </div>
                    </div>
                </div>
                
                {{-- Changes requested feedback section --}}
                @if($submission && $status === 'changes_requested' && !empty($submission['feedback']))
                    <div class="changes-requested-container mt-3">
                        <button class="btn btn-warning w-100 rounded-pill changes-toggle" data-deliverable-id="{{ $deliverable['id'] }}">
                            <i class="mdi mdi-alert-circle-outline me-1"></i> {{ __('VIEW CHANGES REQUESTED') }}
                            <i class="mdi mdi-chevron-down ms-auto changes-toggle-icon"></i>
                        </button>
                        
                        <div class="changes-content" id="changes-content-{{ $deliverable['id'] }}" style="display: none; max-height: 0; overflow: hidden;">
                            <div class="changes-panel mt-2">
                                <div class="changes-feedback-section">
                                    <div class="changes-header mb-2">
                                        <i class="mdi mdi-alert-circle-outline text-warning me-2"></i>
                                        <span class="fw-bold">{{ __('Changes Requested') }}</span>
                                    </div>
                                    <div class="changes-body">
                                        {{ $submission['feedback'] }}
                                    </div>
                                </div>
                                
                                @if(isset($submission['contentSubmissionHistories']) && count($submission['contentSubmissionHistories']) > 0)
                                    <div class="submission-history-section mt-3 pt-3 border-top">
                                        <div class="history-header mb-2">
                                            <i class="mdi mdi-history text-primary me-2"></i>
                                            <span class="fw-bold">{{ __('Submission History') }}</span>
                                        </div>
                                        <div class="submission-history">
                                            @foreach($submission['contentSubmissionHistories'] as $history)
                                                <div class="history-item mb-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                                    <div class="history-item-header d-flex justify-content-between align-items-center mb-1">
                                                        <div class="history-date">
                                                            <i class="mdi mdi-calendar-outline text-muted me-1"></i>
                                                            {{ date('M d, Y g:i A', strtotime($history['created_at'])) }}
                                                        </div>
                                                        <div class="history-status">
                                                            @php
                                                                $statusClass = 'info';
                                                                if ($history['status'] === 'approved') {
                                                                    $statusClass = 'success';
                                                                } elseif ($history['status'] === 'changes_requested') {
                                                                    $statusClass = 'warning';
                                                                } elseif ($history['status'] === 'rejected') {
                                                                    $statusClass = 'danger';
                                                                } elseif ($history['status'] === 'submitted') {
                                                                    $statusClass = 'info';
                                                                }
                                                            @endphp
                                                            <span class="badge bg-{{ $statusClass }}">
                                                                {{ ucfirst(str_replace('_', ' ', $history['status'])) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @if(!empty($history['feedback']))
                                                        <div class="history-feedback">
                                                            {{ $history['feedback'] }}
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
    @endforeach
@else
    <div class="text-center py-5">
        <div class="mb-3">
            <i class="mdi mdi-package-variant-closed text-muted" style="font-size: 3rem;"></i>
        </div>
        <h6 class="text-muted">{{ __('No deliverables found') }}</h6>
        <p class="small text-muted">{{ __('No deliverables match your filter criteria.') }}</p>
        <button class="btn btn-outline-primary" onclick="clearFilters()">{{ __('Clear Filters') }}</button>
    </div>
@endif