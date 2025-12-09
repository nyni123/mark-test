@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - CreatorPilot')

@section('vendor-style')
<link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css' rel='stylesheet'>
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.10/main.min.css' rel='stylesheet'>
@endsection

@section('vendor-script')
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src='https://cdn.jsdelivr.net/combine/
npm/@fullcalendar/core@6.1.10/index.global.min.js,
npm/@fullcalendar/daygrid@6.1.10/index.global.min.js,
npm/@fullcalendar/timegrid@6.1.10/index.global.min.js,
npm/@fullcalendar/list@6.1.10/index.global.min.js,
npm/@fullcalendar/bootstrap5@6.1.10/index.global.min.js'></script>
@endsection

<style>
.fc-daygrid-day {
    height: 30px !important;
    max-height: 30px !important;
    border: 1px solid #dcdcdc !important;
    transition: background-color 0.2s ease;
}

.fc-daygrid-day-frame {
    min-height: 30px !important;
    padding: 1px !important;
}

.fc-daygrid-day:hover {
    background-color: #f9f9f9;
    cursor: pointer;
}

.fc .fc-day-today {
    background-color: #f0f4ff !important;
    border: 2px solid rgb(191, 191, 192) !important;
    border-radius: 8px;
}

.fc .fc-daygrid-day-top {
    flex-direction: row !important;
    padding: 2px 4px !important;
}

.fc .fc-daygrid-day-number {
    font-weight: 600;
    font-size: 0.75rem !important;
    padding: 1px !important;
    color: #6e6b7b;
}

.fc-event {
    padding: 4px 6px;
    border-radius: 4px;
    font-weight: 500;
    font-size: 0.85rem;
    border: none;
    margin-top: 4px;
    transition: background-color 0.3s ease;
    color: #ffffff !important;
    background-color: #5d3fd3 !important;

}

.fc-event[data-status="completed"] {
    background-color: #1fab5b !important;
}

.fc-daygrid-event {
    font-size: 0.7rem !important;
    margin: 1px 2px !important;
}

.fc .fc-daygrid-event-dot {
    background-color: #f97316 !important;
}

.fc .fc-header-toolbar {
    margin-bottom: 0.5rem !important;
}

.fc .fc-col-header-cell-cushion {
    font-weight: 700;
    font-size: 0.8rem !important;
    color: #444;
    padding: 4px !important;
}

.fc-button {
    border-radius: 6px !important;
    font-size: 14px;
    font-weight: 500;
    padding: 6px 10px !important;
    text-transform: capitalize;
}

.fc-button-primary {
    background-color: #7a5af8;
    border-color: #7a5af8;
}

.fc-button-primary:not(:disabled):hover {
    background-color: #5d3fd3;
    border-color: #5d3fd3;
}

.fc .fc-daygrid-body-balanced .fc-daygrid-day-events {
    margin-top: 2px !important;
}

.fc-daygrid-day-events {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

.fc-daygrid-more-link {
    font-size: 0.7rem !important;
    margin: 0 2px !important;
    padding: 0 !important;
}

.fc-view-harness {
    height: auto !important;
    min-height: 400px !important;
}
</style>


@section('content')
@include('layouts/pageLoader')

<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Quick Stats</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Active Campaigns -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar btn-primary rounded p-2">
                                <i class="mdi mdi-bullhorn mdi-24px"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Active Campaigns</h6>
                                <h4 class="mb-0">{{ $totalActiveCampaigns }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar btn-success rounded p-2">
                                <i class="mdi mdi-currency-usd mdi-24px"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Total Budget</h6>
                                <h4 class="mb-0">${{ number_format($totalBudget) }}</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Active Creators -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar btn-info rounded p-2">
                                <i class="mdi mdi-account-group mdi-24px"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Active Creators</h6>
                                <h4 class="mb-0">{{ $activeCreators }}</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Completion Rate -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar btn-warning rounded p-2">
                                <i class="mdi mdi-finance mdi-24px"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Completion Rate</h6>
                                <h4 class="mb-0">{{ number_format($completionRate) }}%</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Campaign Overview -->
    <div class="col-12 col-xl-8 mb-4">
        <div class="card h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Campaign Overview</h5>
                </div>
                <button class="btn btn-primary waves-effect waves-light m-3" data-bs-toggle="modal" onclick="openAddCampaignModal()">Add Campaign</button>

            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Deliverables</th>
                                <th>Budget</th>
                                <th>Progress</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaigns as $campaign)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div>
                                            <h6 class="mb-0"><a href="{{ route('campaigns.edit', $campaign) }}">{{  $campaign->name }}</a></h6>
                                        </div>
                                    </div>
                                </td>
                               
                                <td>{{ $campaign->deliverables()->count() }}</td>
                                <td>${{ number_format($campaign->totalBudget()) }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress w-100" style="height: 4px;">
                                            <div class="progress-bar bg-primary" style="width: {{ $campaignsCompletionRate[$campaign->id]->completion_rate }}%"></div>
                                        </div>
                                        <small>{{ number_format($campaignsCompletionRate[$campaign->id]->completion_rate) }}%</small>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-icon btn-outline-secondary" data-bs-toggle="dropdown">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('campaigns.edit', $campaign) }}" class="dropdown-item">
                                                <i class="mdi mdi-pencil-outline me-2"></i>Edit
                                            </a>
                                            <form id="delete-campaign-{{ $campaign->id }}" 
                                                  action="{{ route('campaigns.destroy', $campaign) }}" 
                                                  method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No campaigns found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Deliverables -->
    <div class="col-12 col-xl-4 mb-4">
        <div class="card shadow-sm h-100 border-0 rounded-4">
            <div class="card-header bg-white border-bottom-0 pb-2">
                <h5 class="card-title mb-0 fw-semibold">📅 Upcoming Deliverables</h5>
            </div>
            <div class="card-body py-2 px-4">
                <div class="timeline">
                    @forelse($upcomingDeliverables ?? [] as $deliverable)
                        <div class="timeline-item position-relative ps-3 mb-4">
                            @php
                                $displayColor = $deliverable->status === 'completed' 
                                    ? '#28c76f' 
                                    : ($campaignColors[$deliverable->campaign_id] ?? '#82868b');
                            @endphp
                            <span class="timeline-point position-absolute top-0 start-0 translate-middle-y rounded-circle" 
                                  style="width: 12px; height: 12px; background-color: {{ $displayColor }}; margin-top: 12px;">
                            </span>
                            <div class="ps-3">
                                <h6 class="fw-semibold mb-2">
                                    <span class="badge mb-2 d-inline-block" style="background-color: {{ $displayColor }};">
                                        {{ optional($deliverable->campaign)->campaign_name ?? 'N/A' }}
                                    </span>
                                    <div class="mt-1">{{ $deliverable->name }}</div>
                                </h6>
                                <div class="small text-muted mb-2">
                                    <i class="mdi mdi-calendar-outline me-1"></i>
                                    {{ $deliverable->launch_date->format('M d, Y') }}
                                    <i class="mdi mdi-clock-outline ms-2 me-1"></i>
                                    {{ $deliverable->launch_time->format('g:i A') }}
                                </div>
                                <div class="small">
                                    <i class="mdi mdi-account-group-outline me-1"></i>
                                    {{ $deliverable->creators->count() }} Creator{{ $deliverable->creators->count() !== 1 ? 's' : '' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted mb-0">No upcoming deliverables</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>


    <!-- Calendar Section -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Campaign Calendar</h5>
                
            </div>
            <div class="card-body">
                <div id="campaignCalendar"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addCampaignModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="campaignModalTitle">Add New Campaign</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Campaign Name</label>
                        <input type="text" class="form-control" id="newCampaignName" placeholder="Enter campaign name" required>
                        <div class="text-danger mt-1 d-none" id="nameError">
                            <small>
                                <i class="bi bi-exclamation-circle-fill me-1"></i>
                                Please enter a campaign name.
                            </small>
                        </div>
                    </div>
                </div>
                <div id="errorAlert" class="alert alert-danger text-center" role="alert" style="display: none;">
                    Error
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveCampaignBtn" onclick="saveCampaignName()">Add Campaign</button>
                </div>
            </div>
        </div>
    </div>


<!-- Initialize calendar events -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Calendar events data
        const calendarEvents = {!! json_encode($calendarEvents) !!};
        
        // Calendar element
        const calendarEl = document.getElementById('campaignCalendar');
        
        if (calendarEl) {
            // Initialize calendar
            const calendar = new FullCalendar.Calendar(calendarEl, {
                themeSystem: 'bootstrap5',
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                events: calendarEvents,
                editable: false,
                dayMaxEvents: true,
               
                eventDidMount: function(info) {
                    // Add status as data attribute
                    info.el.setAttribute('data-status', info.event.extendedProps.status);

                    new bootstrap.Tooltip(info.el, {
                        title: `
                            <div>
                                <strong>${info.event.title.charAt(0).toUpperCase() + info.event.title.slice(1)}</strong><br>
                                Campaign: ${info.event.extendedProps.campaign.charAt(0).toUpperCase() + info.event.extendedProps.campaign.slice(1)}<br>
                                Status: ${info.event.extendedProps.status.charAt(0).toUpperCase() + info.event.extendedProps.status.slice(1)}<br>
                                Creators: ${Array.isArray(info.event.extendedProps.creators) ? info.event.extendedProps.creators.join(', ') : info.event.extendedProps.creators}
                            </div>
                        `,
                        html: true,
                        placement: 'auto',
                        trigger: 'hover',
                        container: 'body',
                        boundary: 'window',
                        offset: [0, 5],
                        popperConfig: {
                            modifiers: [{
                                name: 'preventOverflow',
                                options: {
                                    boundary: 'viewport'
                                }
                            }]
                        }
                    });
                }
            });

            calendar.render();

            document.querySelectorAll('[data-calendar-view]').forEach(button => {
                button.addEventListener('click', (e) => {
                    const view = e.target.dataset.calendarView;
                    calendar.changeView(view);
                    
                    document.querySelectorAll('[data-calendar-view]').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    e.target.classList.add('active');
                });
            });

            // Debug info
            console.log('Calendar initialized with events:', calendarEvents);
        } else {
            console.error('Calendar element not found');
        }
    });

    function openAddCampaignModal() {
        const nameInput = document.getElementById('newCampaignName');
        const nameError = document.getElementById('nameError');
        const errorAlert = document.getElementById('errorAlert');

        nameInput.value = '';
        nameInput.style.borderColor = '';
        nameInput.style.boxShadow = '';

        nameError.classList.add('d-none');

        errorAlert.style.display = 'none';
        errorAlert.textContent = 'Error';

        const modal = new bootstrap.Modal(document.getElementById('addCampaignModal'));
        modal.show();
    }
    async function saveCampaignName() {
            const newName = document.getElementById('newCampaignName').value.trim();
            const errorAlert = document.getElementById('errorAlert');

            // Reset error alert
            errorAlert.style.display = 'none';
            errorAlert.textContent = 'Error';

            if (newName === "") {
                document.getElementById('nameError').classList.remove('d-none');
                document.getElementById('newCampaignName').style.borderColor = 'red';
                document.getElementById('newCampaignName').style.boxShadow = '0 0 5px 0 rgba(255, 0, 0, 0.5)';
                return;
            }

            startLoader();

            const saveBtn = document.getElementById('saveCampaignBtn');
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';

            try {
                const response = await fetch('/campaigns/create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        campaign_name: newName
                    })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = `/campaigns/edit/${data.campaign_id}`;
                } else {
                    errorAlert.textContent = data.message || "Failed to save campaign name.";
                    errorAlert.style.display = 'block';
                }
            } catch (error) {
                console.error("Error:", error);
                errorAlert.textContent = "An unexpected error occurred. Please try again.";
                errorAlert.style.display = 'block';
            } finally {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Add Campaign';
                finishLoader();
            }
        }

</script>

@push('page-script')
<script>
// Define config object
const config = {
    colors: {
        primary: '#7367f0',
        secondary: '#82868b',
        success: '#28c76f',
        info: '#00cfe8',
        warning: '#ff9f43',
        danger: '#ea5455',
        dark: '#4b4b4b',
        black: '#000',
        white: '#fff',
        cardColor: '#fff',
        bodyBg: '#f8f7fa',
        bodyColor: '#6e6b7b',
        textMuted: '#b9b9c3',
        borderColor: '#ebe9f1',
        chartBgColor: '#f8f7fa'
    }
};


</script>
@endpush
@endsection