<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.3/flatpickr.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.3/flatpickr.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>


<div id="deliverable" style="display: {{ isset($deliverables) && $deliverables->count() < 1 ? 'none' : 'none' }};">
    <div class="row">
        <div class="col-lg-11">
            <div class="card">
                <div class="d-flex">
                    <!-- Left side with card header -->
                    <div class="flex-grow-1">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between position-relative">
                                <h5 class="card-title m-0 me-2" ondblclick="enableAddDeliverable(this)">Add Deliverable Name</h5>
                                <input type="text" id="addDeliverableInput" 
                                       class="form-control form-control-sm" 
                                       style="display:none; position: absolute; left: 0; top: 0; width: 200px;"
                                       placeholder="Enter deliverable name">
                            </div>
                            <p class="mt-3"><span class="fw-medium">Added By: {{ auth()->user()->name ?? 'Unknown' }} </span></p>
                            <small>Notes</small>
                        </div>
                    </div>

                    <!-- Right side with launch date -->
                    <div class="p-3 position-relative d-flex flex-column" style="min-width: 250px;">
                        <!-- Add dropdown menu here -->
                        <div class="dropdown position-absolute" style="top: 15px; right: 15px;">
                            <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-dots-vertical mdi-24px"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
                                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                <a class="dropdown-item" href="javascript:void(0);">Share</a>
                                <a class="dropdown-item" href="javascript:void(0);">Update</a>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="avatar">
                                <div class="avatar-initial bg-primary rounded shadow rounded-circle">
                                    <i class="mdi mdi-trending-up mdi-24px"></i>
                                </div>
                            </div>
                            <button style="width: 40px; height: 40px; border: none;" 
                                    class="btn btn-warning rounded-circle" 
                                    onclick="hideDeliverable()">
                                <i class="mdi mdi-eye-off mdi-24px"></i>
                            </button>
                        </div>
                        
                        <p class="pb-0">Launch Date</p>
                        <div class="d-flex align-items-center gap-2">
                            <span id="launchDateText-new" 
                                  ondblclick="checkAndEnableLaunchDateEdit(this, null)" 
                                  style="cursor: not-allowed; opacity: 0.6;"
                                  class="text-muted">
                                Select Date
                            </span>
                            <input type="text" 
                                   id="launchDateInput-new" 
                                   class="form-control form-control-sm" 
                                   style="display: none;"
                                   placeholder="YYYY-MM-DD">
                            <span id="selectedDate-new" class="text-muted" style="display:none"></span>
                            <span id="dateError-new" class="text-danger" style="display:none">Please select a date</span>
                        </div>
                    </div>
                </div>

                <div class="card-body col-lg-11">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-primary rounded shadow">
                                        <i class="mdi mdi-trending-up mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Creators</div>
                                    <h5 class="mb-0">0</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-success rounded shadow">
                                        <i class="mdi mdi-account-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Content Guidelines</div>
                                    <h5 class="mb-0">0</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-warning rounded shadow">
                                        <i class="mdi mdi-cellphone-link mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Content Approvals</div>
                                    <h5 class="mb-0">0</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-info rounded shadow">
                                        <i class="mdi mdi-currency-usd mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Budgeting</div>
                                    <h5 class="mb-0">0</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add hidden input for campaign_id if not already present -->
<input type="hidden" name="campaign_id" value="{{ isset($updatecampaign) ? $updatecampaign->id : (isset($campaign) ? $campaign->id : '') }}">


<script>
    function hideDeliverable() {
        document.getElementById("deliverable").style.display = "none";
    }

    let isSubmittingDate = false;

    function checkAndEnableLaunchDateEdit(element, deliverableId) {
        // Check if deliverable exists and if the span is enabled
        if (element.style.cursor === 'not-allowed') {
            // alert('Please add a deliverable first before setting a launch date.');
            return;
        }

        // For new deliverable form, we'll save the date after the deliverable is created
        if (!deliverableId && element.style.cursor === 'pointer') {
            enableLaunchDateEdit(element, 'new');
        }
    }

    function enableLaunchDateEdit(element, identifier) {
        if (isSubmittingDate) return;

        const inputField = document.getElementById(`launchDateInput-${identifier}`);
        const textElement = document.getElementById(`launchDateText-${identifier}`);
        
        if (!inputField || !textElement) return;

        // Initialize flatpickr if not already initialized
        if (!inputField._flatpickr) {
            flatpickr(inputField, {
                dateFormat: "Y-m-d",
                minDate: "today",
                onChange: function(selectedDates, dateStr) {
                    if (selectedDates.length > 0) {
                        // For new deliverable, just update the display
                        if (identifier === 'new') {
                            updateDateDisplay(dateStr, identifier);
                        } else {
                            saveLaunchDate(dateStr, identifier);
                        }
                    }
                },
                onClose: function() {
                    if (!inputField.value) {
                        cancelLaunchDateEdit(identifier);
                    }
                }
            });
        }

        textElement.style.display = 'none';
        inputField.style.display = 'block';
        inputField.value = '';
        inputField._flatpickr.open();
    }

    function updateDateDisplay(dateStr, identifier) {
        const textElement = document.getElementById(`launchDateText-${identifier}`);
        const inputField = document.getElementById(`launchDateInput-${identifier}`);
        const selectedDateElement = document.getElementById(`selectedDate-${identifier}`);

        textElement.style.display = 'block';
        textElement.textContent = new Date(dateStr).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
        inputField.style.display = 'none';
        selectedDateElement.style.display = 'none';

        // Store the selected date to be used when creating the deliverable
        window.selectedLaunchDate = dateStr;
    }

    function saveLaunchDate(dateStr, deliverableId) {
        if (isSubmittingDate) return;
        if (deliverableId === 'new') return; // Don't make API call for new deliverable

        isSubmittingDate = true;

        fetch('/deliverables/update-launch-date', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                deliverable_id: deliverableId,
                launch_date: dateStr
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateDateDisplay(dateStr, deliverableId);
            } else {
                throw new Error(data.message || "Failed to update launch date");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Error updating launch date");
            cancelLaunchDateEdit(deliverableId);
        })
        .finally(() => {
            isSubmittingDate = false;
        });
    }

    function cancelLaunchDateEdit(identifier) {
        const textElement = document.getElementById(`launchDateText-${identifier}`);
        const inputField = document.getElementById(`launchDateInput-${identifier}`);
        const selectedDateElement = document.getElementById(`selectedDate-${identifier}`);

        textElement.style.display = 'block';
        inputField.style.display = 'none';
        selectedDateElement.style.display = 'none';
    }

    // Update the existing enableAddDeliverable function
    const originalEnableAddDeliverable = window.enableAddDeliverable;
    window.enableAddDeliverable = function(element) {
        // Call the original function
        if (originalEnableAddDeliverable) {
            originalEnableAddDeliverable(element);
        }

        // Enable the launch date span after deliverable is added
        const launchDateSpan = document.getElementById('launchDateText-new');
        if (launchDateSpan) {
            launchDateSpan.style.cursor = 'pointer';
            launchDateSpan.style.opacity = '1';
        }
    };

    function saveDeliverableName(inputField) {
        console.log("in save deliverable name");
        const parent = inputField.parentElement;
        const titleElement = parent.querySelector('.card-title');
        const campaignId = document.querySelector('input[name="campaign_id"]')?.value;

        if (!titleElement || !campaignId) {
            console.error("Missing required elements");
            return;
        }

        const newName = inputField.value.trim();
        
        if (newName === "") {
            // Reset to original state if empty
            titleElement.style.visibility = "visible";
            inputField.style.display = "none";
            return;
        }

        fetch('/deliverables/create', {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            },
            body: JSON.stringify({
                deliverable_name: newName,
                campaign_id: campaignId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.deliverable) {
                // Update UI
                titleElement.textContent = newName;
                titleElement.style.visibility = "visible";
                inputField.style.display = "none";
                
                inputField.placeholder = "Enter deliverable name here";
                console.log("Deliverable added successfully!");
                
                // Enable launch date selection with the new deliverable ID
                const launchDateSpan = document.getElementById('launchDateText-new');
                if (launchDateSpan) {
                    launchDateSpan.style.cursor = 'pointer';
                    launchDateSpan.style.opacity = '1';
                    // Update the ondblclick attribute with the new deliverable ID
                    launchDateSpan.setAttribute('ondblclick', `checkAndEnableLaunchDateEdit(this, ${data.deliverable.id})`);
                    // Update the ID to match the new deliverable
                    launchDateSpan.id = `launchDateText-${data.deliverable.id}`;
                    
                    // Also update related input and span IDs
                    const dateInput = document.getElementById('launchDateInput-new');
                    const selectedDate = document.getElementById('selectedDate-new');
                    const dateError = document.getElementById('dateError-new');
                    
                    if (dateInput) dateInput.id = `launchDateInput-${data.deliverable.id}`;
                    if (selectedDate) selectedDate.id = `selectedDate-${data.deliverable.id}`;
                    if (dateError) dateError.id = `dateError-${data.deliverable.id}`;
                }
                
                // Fetch and display latest deliverables
                fetchLatestDeliverables(campaignId);

                // Hide the form after a short delay
                const deliverableDiv = document.getElementById("deliverable");
                if (deliverableDiv) {
                    setTimeout(() => {
                        deliverableDiv.style.display = "none";
                    }, 500);
                }
                isSubmitting = false;
                inputField.disabled = false;
            } else {
                throw new Error(data.message || "Failed to create deliverable");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Error creating deliverable");
            
            // Reset to original state
            titleElement.style.visibility = "visible";
            inputField.style.display = "none";
        });
    }
</script>