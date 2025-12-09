@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Campaigns Add')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
    <script src="{{ asset('assets/js/ui-modals.js') }}"></script>
@endsection

<!-- add  -->
<style>

#floatingButton {
    top: 90px; 
    right: 50px;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    background: transparent;
    color: rgb(37, 7, 7) !important;
    z-index: 9999;
    transition: all 0.3s ease-in-out;
}

#floatingButton.scrolled {
    background: #f7f7f7 !important;
    color: #000000 !important;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
}
#floatingButton .menu-icon{
    margin-right: 0rem;
}
</style>

<!-- end add  -->

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $campaignId = session('campaign');
        $campaign = $campaignId ? \App\Models\Campaigns::find($campaignId) : null;
        $campaignUsers = $campaign ? \App\Models\CampaignsUsers::where('campaign_id', $campaignId)->get() : collect();
    @endphp
    <!-- Modal -->
    <div class="modal fade" id="campaignUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalTitle">Add Campaign User</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if ($campaign)
                    <form id="campaignUserForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="formMethod" name="_method" value="POST">
                        <div class="modal-body">

                            <div class="row">
                                <div class="col mb-4 mt-2">
                                    <div class="form-floating form-floating-outline">
                                        <input type="text" id="nameBasic" name="name" class="form-control"
                                            placeholder="Enter Name" required>
                                        <label for="nameBasic">Name</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col mb-4">
                                    <div class="form-floating form-floating-outline">
                                        <input type="email" id="emailBasic" name="email" class="form-control"
                                            placeholder="xxxx@xxx.xx" required>
                                        <label for="emailBasic">Email</label>
                                    </div>
                                </div>
                                <div class="col mb-4">
                                    <div class="form-floating form-floating-outline">
                                        <select name="status" id="status" class="form-control" required>
                                            <option value="">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <label for="status">Select Status</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-4 mt-2">
                                    <div class="form-floating form-floating-outline">
                                        <input type="file" id="profile_image" name="profile_image" class="form-control"
                                            placeholder="Enter Name">
                                        <label for="profile_image">Profile Image</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden input for campaign_id -->
                            <input type="hidden" name="campaign_id" value="{{ $campaign->id ?? '' }}">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning">
                        No campaign selected. Please select a valid campaign to add users.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-lg-9 p-3">
            <div class="">
                <div class="card-header">
                    @if ($campaign)
                        <h5 class="card-title" id="campaign-name">
                            <div class="editable" data-id="{{ $campaign->id }}">
                                <span id="campaign-name-text" ondblclick="enableEdit(this.parentElement)">
                                    {{ optional($campaign)->campaign_name ?? 'Add campaign name' }}
                                </span>
                                <input type="text" id="campaign-name-input"
                                    value="{{ optional($campaign)->campaign_name }}" placeholder="Enter campaign name"
                                    style="display: none; color: rgb(137, 134, 141);" />

                            </div>
                        </h5>
                    @else
                        <h5 class="card-title" id="campaign-name">
                            <div class="editable" data-id="null">
                                <span id="campaign-name-text" ondblclick="enableEdit(this.parentElement)">
                                    Add campaign name
                                </span>
                                <input type="text" id="campaign-name-input" class="form-control form-control-sm w-50"
                                    placeholder="Enter campaign name" style="display: none;"
                                    onblur="saveCampaignName(this)">
                            </div>
                        </h5>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-3 p-3">
            <div class="">
                <div class="card-body">

                 <!-- add deliverable -->
                 <button id="floatingButton" class="btn btn-light border-0 position-fixed d-flex align-items-center justify-content-center shadow"
                            onclick="{{ $campaign ? 'showDeliverable()' : '' }}"
                            style="{{ !$campaign ? 'cursor: not-allowed; opacity: 0.6;' : '' }}">
                            <i class="menu-icon tf-icons mdi mdi-shape-plus fs-4"></i>
                        </button>

                        
                    <div class="d-flex justify-content-end">

                        <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">
                            @foreach ($campaignUsers->take(4) as $user)
                                <!-- Show first 4 users -->
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar avatar-xs pull-up" title="{{ $user->name }}">
                                    @if ($user->profile_image)
                                        <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Avatar"
                                            class="rounded-circle">
                                    @else
                                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt="Avatar"
                                            class="rounded-circle">
                                    @endif
                                </li>
                            @endforeach

                            @if ($campaignUsers->count() > 4)
                                <!-- Show "4+" if there are more than 4 users -->
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar avatar-xs pull-up" title="More users">
                                    <span class="badge bg-primary rounded-circle"
                                        style="font-size: 12px;">+{{ $campaignUsers->count() - 4 }}</span>
                                </li>
                            @endif
                        </ul>


                        <button style="color: gray; background: none;" class="border-0" onclick="openModal('add')"
                            data-bs-toggle="modal"><i class="menu-icon tf-icons mdi mdi-account-plus"></i></button>

                    </div>

                </div>
            </div>
        </div>



        <!-- Transactions -->
        <div class="col-lg-11">
    <div class="card">
        <div class="d-flex">
            <!-- Left side with card header -->
            <div class="flex-grow-1">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between position-relative">
                        <h5 class="card-title m-0 me-2" 
                            ondblclick="{{ $campaign ? 'enableAddDeliverable(this)' : '' }}" 
                            style="{{ !$campaign ? 'cursor: not-allowed; opacity: 0.6;' : '' }}">
                            Deliverable Name
                        </h5>
                        <input type="text" id="addDeliverableInput" 
                               class="form-control form-control-sm" 
                               style="display:none; position: absolute; left: 0; top: 0; width: 200px;"
                               placeholder="Enter deliverable name">
                    </div>
                    <p class="mt-3"><span class="fw-medium">Added By: {{ $campaign ? auth()->user()->name : '' }}</span></p>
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

                <div class="avatar mb-4">
                    <div class="avatar-initial bg-primary rounded shadow rounded-circle">
                        <i class="mdi mdi-trending-up mdi-24px"></i>
                    </div>
                </div>
                <p class="pb-0">Launch Date</p>
                <div class="d-flex align-items-center gap-2">
                    <h4 class="text-primary mb-1">862</h4>
                    <div class="small text-danger"> -18%</div>
                </div>
                <span id="launchDateText" 
                      ondblclick="checkAndEnableLaunchDateEdit(this, {{ $deliverable->id ?? 'null' }})" 
                      style="{{ !isset($deliverable) ? 'cursor: not-allowed; opacity: 0.6;' : '' }}"
                      class="text-muted">
                    {{ isset($deliverable) && $deliverable->launch_date ? date('M d, Y', strtotime($deliverable->launch_date)) : 'Select Date' }}
                </span>
                <input type="text" 
                       id="launchDateInput" 
                       class="form-control form-control-sm" 
                       style="display: none;"
                       placeholder="YYYY-MM-DD">
                <span id="selectedDate" class="text-muted" style="display:none"></span>
                <span id="dateError" class="text-danger" style="display:none">Please select a date</span>
            </div>
        </div>

        <div class="card-body col-lg-11" style="{{ !$campaign ? 'cursor: not-allowed; opacity: 0.6;' : '' }}">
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

        @include('content.campaigns.deliverable-form')

        <div class="col-12">
            <div class="card">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th class="text-truncate">User</th>
                                <th class="text-truncate">Email</th>
                                <th class="text-truncate">Status</th>
                                <th class="text-truncate">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($campaign)

                                @if ($campaignUsers->isNotEmpty())
                                    @foreach ($campaignUsers as $campaignUser)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-3">
                                                        @if ($campaignUser->profile_image)
                                                            <img src="{{ asset('storage/' . $campaignUser->profile_image) }}"
                                                                alt="Avatar" class="rounded-circle">
                                                        @else
                                                            <img src="{{ asset('assets/img/avatars/1.png') }}"
                                                                alt="Avatar" class="rounded-circle">
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 text-truncate">{{ $campaignUser->name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-truncate">{{ $campaignUser->email }}</td>
                                            <td>
                                                @if ($campaignUser->status == 1)
                                                    <span class="badge bg-label-success rounded-pill">Active</span>
                                                @else
                                                    <span class="badge bg-label-warning rounded-pill">Inactive</span>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn p- 0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown"><i
                                                            class="mdi mdi-dots-vertical"></i></button>
                                                    <div class="dropdown-menu">
                                                        <a href="javascript:void(0);" class="dropdown-item waves-effect"
                                                            onclick="openModal('edit', { id: {{ $campaignUser->id }}, name: '{{ $campaignUser->name }}', email: '{{ $campaignUser->email }}', status: '{{ $campaignUser->status }}' })">
                                                            <i class="mdi mdi-pencil-outline me-1"></i> Edit
                                                        </a>
                                                        <a href="javascript:void(0);" class="dropdown-item waves-effect"
                                                            onclick="confirmDelete({{ $campaignUser->id }})">
                                                            <i class="mdi mdi-trash-can-outline me-1"></i> Delete
                                                        </a>
                                                        <form id="delete-form-{{ $campaignUser->id }}"
                                                            action="{{ route('campaigns_users.destroy', $campaignUser->id) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center">No users found for this campaign.</td>
                                    </tr>
                                @endif
                            @else
                                <tr>
                                    <td colspan="7" class="text-center">No users found for this campaign.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <script>
        function openModal(action, user = null) {
            const modalTitle = document.getElementById('modalTitle');
            const form = document.getElementById('campaignUserForm');
            const formMethod = document.getElementById('formMethod');
            const nameInput = document.getElementById('nameBasic');
            const emailInput = document.getElementById('emailBasic');
            const statusInput = document.getElementById('status');
            const profileImageInput = document.getElementById('profile_image');

            if (!modalTitle || !form || !formMethod || !nameInput || !emailInput || !statusInput || !profileImageInput) {
                alert('Error: No campaign add. Please add a valid campaign..');
                return;
            }

            if (action === 'add') {
                modalTitle.textContent = 'Add Campaign User';
                form.action = '{{ route('campaigns_users.store') }}';
                formMethod.value = 'POST';
                nameInput.value = '';
                emailInput.value = '';
                statusInput.value = '';
                profileImageInput.value = '';
            } else if (action === 'edit' && user) {
                modalTitle.textContent = 'Edit Campaign User';
                form.action = `/campaigns-users/${user.id}`;
                formMethod.value = 'PUT';
                nameInput.value = user.name;
                emailInput.value = user.email;
                statusInput.value = user.status;
                profileImageInput.value = ''; // Reset file input for security
            }

            $('#campaignUserModal').modal('show');
        }
    </script>

    <script>
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this user?')) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Event listener to save data when clicking outside the input
            // document.addEventListener("click", (event) => {
            //     const activeInput = document.querySelector(
            //         "#campaign-name-input:not([style*='display: none'])");
            //     if (activeInput && !activeInput.contains(event.target)) {
            //         saveCampaignName(activeInput);
            //     }
            // });
        });

        function enableEdit(element) {
            if (!element) {
                console.error("Element is not defined in enableEdit.");
                return;
            }

            const textElement = element.querySelector("#campaign-name-text");
            const inputElement = element.querySelector("#campaign-name-input");

            if (!textElement || !inputElement) {
                console.error("Text or input element is missing.");
                return;
            }

            const activeInput = document.querySelector("#campaign-name-input:not([style*='display: none'])");
            if (activeInput && activeInput !== inputElement) {
                const parent = activeInput.closest(".editable");
                cancelEdit(parent);
            }

            textElement.style.display = "none";
            inputElement.style.display = "inline";
            inputElement.focus();

            inputElement.addEventListener("keydown", function handleKeyDown(event) {
                if (event.key === "Enter") {
                    saveCampaignName(inputElement);
                    // inputElement.removeEventListener("keydown", handleKeyDown); // Clean up event listener
                    // window.location.href = '/campaigns/add';
                }
            });
        }

        function saveCampaignName(input) {
            const newName = input.value.trim();
            const parentElement = input.closest(".editable");
            const textElement = parentElement.querySelector("#campaign-name-text");
            const campaignId = parentElement.dataset.id;

            if (newName === "") {
                textElement.textContent = "Add campaign name"; // Restore placeholder text
                cancelEdit(parentElement);
                return;
            }

            const endpoint = campaignId === "null" ? '/campaigns/create' : '/campaigns/update';

            // AJAX request to create or update the campaign
            fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        id: campaignId !== "null" ? campaignId : null,
                        campaign_name: newName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update the text with the new name and set the campaign ID if it's newly created
                        textElement.textContent = newName;
                        parentElement.dataset.id = data.campaign_id || campaignId;
                        
                        // If this is a new campaign (campaignId was "null"), redirect to edit page
                        if (campaignId === "null" && data.campaign_id) {
                            window.location.href = `/campaigns/edit/${data.campaign_id}`;
                        } else {
                            // Otherwise just reload the current page
                            location.reload();
                        }
                    } else {
                        alert(data.message || "Failed to save campaign name.");
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                })
                .finally(() => {
                    cancelEdit(parentElement);
                });
        }

        function cancelEdit(element) {
            const textElement = element.querySelector("#campaign-name-text");
            const inputElement = element.querySelector("#campaign-name-input");

            // Restore the text or show the placeholder if the input is empty
            if (inputElement.value.trim() === "") {
                textElement.textContent = "Add campaign name";
            }

            textElement.style.display = "inline";
            inputElement.style.display = "none";
        }
    </script>







<!-- for deliverable add -->
<script>
        //add
        function showDeliverable() {
            const deliverableDiv = document.getElementById("deliverable");

            if (!deliverableDiv) return;

            const titleElement = deliverableDiv.querySelector(".card-title");
            const inputField = deliverableDiv.querySelector("#addDeliverableInput");

            if (titleElement && inputField) {
                titleElement.textContent = "Add Deliverable Name";
                titleElement.style.visibility = "visible";
                inputField.value = "";
                inputField.placeholder = "Enter deliverable name";
                inputField.style.display = "none";
            }

            deliverableDiv.style.display = "block";
        }


        function enableAddDeliverable(element) {

            console.log("in enable add deliverable");
            if (isSubmitting) return;

            console.log("in enable add deliverable 1", element);

            const parent = element.parentElement;
            const inputField = parent.querySelector("#addDeliverableInput");
            
            if (!inputField) return;
            
            const newInputField = inputField.cloneNode(true);
            inputField.parentNode.replaceChild(newInputField, inputField);
            
            newInputField.addEventListener("keydown", function(event) {
                if (event.key === "Enter") {
                    event.preventDefault();
                    if (!isSubmitting) {
                        handleEnterKey(event);
                    }
                }
            });
            newInputField.addEventListener("blur", function(event) {
                if (!isSubmitting) {
                    handleBlur(event);
                }
            });

            element.style.visibility = "hidden";
            newInputField.style.display = "block";
            newInputField.value = "";
            newInputField.placeholder = "Enter deliverable name";
            newInputField.focus();
        }




        function handleEnterKey1(event) {
            console.log("in handle enter key");
            if (event.key === "Enter") {
                event.preventDefault();
                saveDeliverableName(event.target);
            }
        }

        let isSubmitting = false;
        function handleEnterKey(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                const inputField = event.target;

                isSubmitting = true;
                
                inputField.disabled = true;
                
                saveDeliverableName(inputField)
                    .finally(() => {
                        isSubmitting = false;
                    });
            }
        }

        function handleBlur(event) {
            console.log("in handle blur");
            // Small delay to allow for Enter key processing
            setTimeout(() => {
                if (document.activeElement !== event.target) {
                    saveDeliverableName(event.target);
                }
            }, 100);
        }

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
                    console.log(inputField);
                  
                      
                    // Fetch and display latest deliverables
                    // fetchLatestDeliverables(campaignId);

                    // Hide the form after a short delay
                    // setTimeout(() => {
                        const deliverableDiv = document.getElementById("deliverable");
                        if (deliverableDiv) {
                            deliverableDiv.style.display = "none";
                        }
                    // }, 500);

                    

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

        function fetchLatestDeliverables(campaignId) {
            console.log("in fetch latest deliverables");
            fetch(`/deliverables/list?campaign_id=${campaignId}`, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.deliverables) {
                    // Find the container
                    const container = document.querySelector('.row.gy-4');
                    if (!container) {
                        console.error("Container not found");
                        return;
                    }
                    
                    // Remove only deliverable components
                    const existingDeliverables = container.querySelectorAll('[data-deliverable-id]');
                    existingDeliverables.forEach(el => el.remove());
                    
                    const campaignInfoElements = Array.from(container.children).slice(0, 2);
                    const insertPosition = campaignInfoElements[1] || container.firstChild;
                    
                    data.deliverables.forEach(deliverable => {
                        const transactionCard = document.createElement('div');
                        transactionCard.className = 'col-lg-9';
                        transactionCard.setAttribute('data-deliverable-id', deliverable.id);
                        
                        const statsCard = document.createElement('div');
                        statsCard.className = 'col-md-12 col-lg-2';
                        statsCard.setAttribute('data-deliverable-id', deliverable.id);

                        transactionCard.innerHTML = `
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h5 class="card-title m-0 me-2" ondblclick="enableDeliverableEdit(this, ${deliverable.id})">${deliverable.name}</h5>
                                        <div class="dropdown">
                                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                <i class="mdi mdi-dots-vertical mdi-24px"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Share</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Update</a>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-3"><span class="fw-medium">Added By: ${deliverable.user_name}</span></p>
                                    <small>Notes</small>
                                </div>
                                <div class="card-body">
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
                                                    <h5 class="mb-0">245k</h5>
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
                                                    <h5 class="mb-0">12.5k</h5>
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
                                                    <h5 class="mb-0">1.54k</h5>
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
                                                    <h5 class="mb-0">$88k</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        statsCard.innerHTML = `
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="avatar mb-4">
                                            <div class="avatar-initial bg-primary rounded shadow rounded-circle">
                                                <i class="mdi mdi-trending-up mdi-24px"></i>
                                            </div>
                                        </div>
                                        <div class="avatar mb-4">
                                            <button style="width: 40px; height: 40px; border: none;" 
                                                    class="btn btn-danger rounded-circle shadow d-flex align-items-center justify-content-center"
                                                    onclick="openDeliverableModel(${deliverable.id})">
                                                <i class="mdi mdi-close mdi-24px text-white"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <p class="pb-0">Launch Date</p>
                                    <div class="d-flex align-items-center gap-2">
                                        <h4 class="text-primary mb-1">862</h4>
                                        <div class="small text-danger">-18%</div>
                                    </div>
                                </div>
                            </div>
                        `;

                        // Insert after campaign info
                        if (insertPosition && insertPosition.nextSibling) {
                            insertPosition.parentNode.insertBefore(transactionCard, insertPosition.nextSibling);
                            insertPosition.parentNode.insertBefore(statsCard, transactionCard.nextSibling);
                        } else {
                            container.appendChild(transactionCard);
                            container.appendChild(statsCard);
                        }
                    });
                }
            })
            .catch(error => console.error("Error fetching deliverables:", error));
        }

        function addNewDeliverable(deliverableData) {
            console.log("in add new deliverable");
            if (!deliverableData || !deliverableData.id) {
                console.error("Invalid deliverable data:", deliverableData);
                return;
            }

            const container = document.querySelector('.row.gy-4');
            if (!container) {
                console.error("Container not found");
                return;
            }

            // Create the main deliverable card
            const transactionCard = document.createElement('div');
            transactionCard.className = 'col-lg-9';
            transactionCard.setAttribute('data-deliverable-id', deliverableData.id);
            
            // Create the stats card
            const statsCard = document.createElement('div');
            statsCard.className = 'col-md-12 col-lg-2';
            statsCard.setAttribute('data-deliverable-id', deliverableData.id);

        }

        function openDeliverableModel(deliverableId) {
            console.log("in open deliverable model");
            const modalElement = document.getElementById("deliverableConfirmations");
            if (!modalElement) {
                console.error("Modal element not found!");
                return;
            }

            const modalInstance = new bootstrap.Modal(modalElement);
            const confirmBtn = modalElement.querySelector("#confirmDeleteButton");
            
            if (confirmBtn) {
                // Remove any existing click handlers
                confirmBtn.replaceWith(confirmBtn.cloneNode(true));
                const newConfirmBtn = modalElement.querySelector("#confirmDeleteButton");
                
                // Add new click handler
                newConfirmBtn.addEventListener('click', () => {
                    closeDeliverable(deliverableId, modalInstance);
                });
            }

            modalInstance.show();
        }

        function closeDeliverable(deliverableId, modalInstance) {
            fetch(`/deliverables/delete`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                },
                body: JSON.stringify({ id: deliverableId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hide modal
                    modalInstance.hide();
                    
                    // Get campaign ID
                    const campaignId = document.querySelector('input[name="campaign_id"]')?.value;
                    if (campaignId) {
                        // Refresh deliverables
                        fetchLatestDeliverables(campaignId);
                    } else {
                        // Fallback to removing specific elements if campaign ID not found
                        document.querySelectorAll(`[data-deliverable-id="${deliverableId}"]`)
                            .forEach(el => el.remove());
                    }
                    
                    console.log("Deliverable deleted successfully!");
                } else {
                    throw new Error(data.message || "Failed to delete deliverable");
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert(error.message || "Error deleting deliverable");
            });
        }

        // Scroll event listener
        window.addEventListener("scroll", function () {
            var button = document.getElementById("floatingButton");
            if (button) {  // Add null check
            if (window.scrollY > 20) {
                button.classList.add("scrolled");
            } else {
                button.classList.remove("scrolled");
                }
            }
        });

    </script>



<script>
    function hideDeliverable() {
        document.getElementById("deliverable").style.display = "none";
    }

    let isSubmittingDate = false;

    function checkAndEnableLaunchDateEdit(element, deliverableId) {
        if (!deliverableId || deliverableId === 'null') {
            alert('Please add a deliverable first before setting a launch date.');
            return;
        }
        enableLaunchDateEdit(element, deliverableId);
    }

    function enableLaunchDateEdit(element, deliverableId) {
        if (isSubmittingDate) return;

        const inputField = document.getElementById('launchDateInput');
        const textElement = document.getElementById('launchDateText');
        
        if (!inputField || !textElement) return;

        // Initialize flatpickr if not already initialized
        if (!inputField._flatpickr) {
            flatpickr(inputField, {
                dateFormat: "Y-m-d",
                minDate: "today",
                onChange: function(selectedDates, dateStr) {
                    if (selectedDates.length > 0) {
                        saveLaunchDate(dateStr, deliverableId);
                    }
                },
                onClose: function() {
                    if (!inputField.value) {
                        cancelLaunchDateEdit();
                    }
                }
            });
        }

        textElement.style.display = 'none';
        inputField.style.display = 'block';
        inputField.value = '';
        inputField._flatpickr.open();
    }

    function saveLaunchDate(dateStr, deliverableId) {
        if (isSubmittingDate) return;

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
                const textElement = document.getElementById('launchDateText');
                const inputField = document.getElementById('launchDateInput');
                const selectedDateElement = document.getElementById('selectedDate');

                textElement.style.display = 'block';
                textElement.textContent = new Date(dateStr).toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });
                inputField.style.display = 'none';
                selectedDateElement.style.display = 'none';
            } else {
                throw new Error(data.message || "Failed to update launch date");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Error updating launch date");
            cancelLaunchDateEdit();
        })
        .finally(() => {
            isSubmittingDate = false;
        });
    }

    function cancelLaunchDateEdit() {
        const textElement = document.getElementById('launchDateText');
        const inputField = document.getElementById('launchDateInput');
        const selectedDateElement = document.getElementById('selectedDate');

        textElement.style.display = 'block';
        inputField.style.display = 'none';
        selectedDateElement.style.display = 'none';
    }
</script>

@endsection
