@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard | Saved Creators')

@section('vendor-style')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endsection

@section('vendor-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection

@section('content')
@include('layouts/pageLoader')
<div class="d-flex align-items-center flex-wrap justify-content-between">
    <div>

        <h4 class="py-3 m-0"><span class="text-muted fw-light">Dashboard /</span> Saved Creators
        </h4>
    </div>
    <div>

    </div>
</div>

<div class="row my-3 justify-content-end">
    <div class="col-md-3">
        @if($savedCreators->isNotEmpty())
            <div class="input-group">
                <div class="position-relative mb-3">
                    <input type="text" 
                            id="savedCreatorsSearchInput"
                            class="form-control pe-5" 
                            placeholder="Search by name or email...">
                    <i class="menu-icon  mdi mdi-close fs-4 position-absolute clear-search-input" 
                        onclick="clearSearchInput()"
                        style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; display: none;"></i>
                        
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Basic Bootstrap Table -->
<div class="col-12 mt-3">
    <div class="card">
        <div id="saved-creators-table-container">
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
                    <tbody id="savedCreatorsListGroup">

                        @if ($savedCreators->isNotEmpty())
                            @foreach ($savedCreators as $savedCreator)

                            <tr class="favorite-creator-item">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            @if ($savedCreator->profile)

                                            <img src="{{url('/storage',$savedCreator->profile)}}" alt="Avatar" class="rounded-circle">
                                            @else
                                            <img src="{{url('assets/img/avatars/1.png')}}" alt="Avatar"
                                                class="rounded-circle">
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-truncate">{{$savedCreator->name}}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-truncate creator-email">{{$savedCreator->email}}</td>
                                <td>
                                    @if ($savedCreator->status == 1)
                                    <span class="badge bg-label-success rounded-pill">Active</span>

                                    @else
                                    <span class="badge bg-label-warning rounded-pill">Inactive</span>

                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item waves-effect" data-bs-toggle="modal" data-bs-target="#editSavedCreatorModal" href="javascript:void(0);" data-id="{{ $savedCreator->id }}" data-name="{{ $savedCreator->name }}" data-email="{{ $savedCreator->email }}" data-status="{{ $savedCreator->status }}" data-profile="{{ $savedCreator->profile }}"><i
                                                    class="mdi mdi-pencil-outline me-1"></i> Edit</a>
                                            <a class="dropdown-item waves-effect" data-bs-toggle="modal" data-bs-target="#addToCampaignModal" href="javascript:void(0);" 
                                                data-id="{{ $savedCreator->id }}" 
                                                data-name="{{ $savedCreator->name }}" 
                                                data-email="{{ $savedCreator->email }}"
                                                data-status="{{ $savedCreator->status }}"
                                                data-profile="{{ $savedCreator->profile }}"
                                                >
                                                <i class="mdi mdi-plus-circle-outline me-1"></i> Add To Campaign
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                        <td colspan="4" class="text-center">No saved creators found.</td>
                        @endif

    @yield('tableRows')
</tbody>

                </table>
            </div>
            
            <!-- Pagination -->
            @if($savedCreators->isNotEmpty())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        Showing {{ $savedCreators->firstItem() }} to {{ $savedCreators->lastItem() }} of {{ $savedCreators->total() }} results
                    </div>
                    <div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-round mb-0">
                                <!-- Previous Button -->
                                @if ($savedCreators->onFirstPage())
                                    <li class="page-item disabled">
                                        <a class="page-link" href="javascript:void(0);" style="border-radius: 30px; margin-right: 5px; background-color: rgb(243 243 244); color: rgb(166 166 171);">
                                            Previous
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link ajax-page-link" href="javascript:void(0);" data-page="{{ $savedCreators->currentPage() - 1 }}" style="border-radius: 30px; margin-right: 5px; background-color: rgb(243 243 244); color: rgb(56 56 56) !important;">
                                            Previous
                                        </a>
                                    </li>
                                @endif
                                
                                <!-- Pagination Numbers -->
                                @php
                                    $currentPage = $savedCreators->currentPage();
                                    $lastPage = $savedCreators->lastPage();
                                    $window = 2; // Number of pages to show on each side of current page
                                @endphp
                                
                                <!-- First Page -->
                                @if($currentPage > ($window + 2))
                                    <li class="page-item">
                                        <a class="page-link ajax-page-link" href="javascript:void(0);" data-page="1" style="border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; margin: 0 3px; color: rgb(150 95 253); border-color: #d9dee3;">1</a>
                                    </li>
                                    
                                    <!-- Ellipsis after first page -->
                                    @if($currentPage > ($window + 3))
                                        <li class="page-item disabled">
                                            <a class="page-link" href="javascript:void(0);" style="border: none; background: transparent; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">...</a>
                                        </li>
                                    @endif
                                @endif
                                
                                <!-- Page Window -->
                                @for($i = max(1, $currentPage - $window); $i <= min($lastPage, $currentPage + $window); $i++)
                                    <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                        <a class="page-link ajax-page-link" href="javascript:void(0);" data-page="{{ $i }}" style="border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; margin: 0 3px; {{ $i == $currentPage ? 'background-color: rgb(150 95 253); color: white; border-color: rgb(150 95 253);' : 'color: rgb(150 95 253); border-color: #d9dee3;' }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                
                                <!-- Ellipsis before last page -->
                                @if($currentPage < ($lastPage - $window - 2))
                                    <li class="page-item disabled">
                                        <a class="page-link" href="javascript:void(0);" style="border: none; background: transparent; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">...</a>
                                    </li>
                                @endif
                                
                                <!-- Last Page -->
                                @if($currentPage < ($lastPage - $window - 1))
                                    <li class="page-item">
                                        <a class="page-link ajax-page-link" href="javascript:void(0);" data-page="{{ $lastPage }}" style="border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; margin: 0 3px; color: rgb(150 95 253); border-color: #d9dee3;">{{ $lastPage }}</a>
                                    </li>
                                @endif
                                
                                <!-- Next Button -->
                                @if ($savedCreators->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link ajax-page-link" href="javascript:void(0);" data-page="{{ $savedCreators->currentPage() + 1 }}" style="border-radius: 30px; margin-left: 5px; background-color: rgb(243 243 244); color: rgb(56 56 56) !important;">
                                            Next
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <a class="page-link" href="javascript:void(0);" style="border-radius: 30px; margin-left: 5px; background-color: rgb(243 243 244); color: rgb(166 166 171);">
                                            Next
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="editSavedCreatorModal" tabindex="-1" aria-hidden="true" style="z-index: 2000;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalTitle">Edit Saved Creator</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="campaignUserForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="PUT">
                <input type="hidden" id="creatorId" name="creator_id" value="">
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-4 mt-2">
                            <div class="form-floating form-floating-outline">
                                <input type="text" id="nameBasic" name="name" class="form-control"
                                    placeholder="Enter Name">
                                <label for="nameBasic">Name</label>
                            </div>
                            <div class="text-danger mt-1 d-none" id="savedCreatorNameError">
                                <small><i class="bi bi-exclamation-circle-fill me-1"></i> Please enter a name.</small>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col mb-4">
                            <div class="form-floating form-floating-outline">
                                <input type="email" id="emailBasic" name="email" class="form-control"
                                    placeholder="xxxx@xxx.xx">
                                <label for="emailBasic">Email</label>
                            </div>
                            <div class="text-danger mt-1 d-none" id="savedCreatorEmailError">
                                <small><i class="bi bi-exclamation-circle-fill me-1"></i> Please enter a email.</small>
                            </div>
                        </div>
                        <div class="col mb-4">
                            <div class="form-floating form-floating-outline">
                                <select name="status" id="status" class="form-control">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                <label for="status">Select Status</label>
                            </div>
                            <div class="text-danger mt-1 d-none" id="savedCreatorStatusError">
                                <small><i class="bi bi-exclamation-circle-fill me-1"></i> Please select a status.</small>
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
                    <input type="hidden" name="check_favorite_creator" id="hidden_favorite_creator" value="true">
                </div>
                <div id="savedCreatorTechnicalError" class="alert alert-danger text-center d-none" role="alert"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveSavedCreatorbtn">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addToCampaignModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" style="z-index: 2000;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Creator To Campaign</h4>
                <button type="button" class="btn-close" onclick="closeAddToCampaignModal()" aria-label="Close"></button>
            </div>
            <form id="addToCampaignForm" method="POST">
                @csrf
                <input type="hidden" id="addCreatorId" name="creator_id" value="">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="creator-info">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar avatar-sm me-3">
                                        <img id="addCreatorImage" src="{{url('assets/img/avatars/1.png')}}" alt="Avatar" class="rounded-circle">
                                    </div>
                                    <div>
                                        <h6 id="addCreatorName" class="mb-0"></h6>
                                        <small id="addCreatorEmail" class="text-muted"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="form-floating form-floating-outline">
                                <select name="campaign_id" id="campaignSelect" class="form-select select2">
                                    <option value="">Select Campaign</option>
                                    @foreach($campaigns as $campaign)
                                        <option value="{{ $campaign->id }}" data-campaign-id="{{ $campaign->id }}">
                                            {{ $campaign->campaign_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="campaignSelect">Select Campaign</label>
                            </div>
                            <div class="text-danger mt-1 d-none" id="selectCampaignError">
                                <small><i class="bi bi-exclamation-circle-fill me-1"></i> Please select a campaign.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="addToCampaignTechnicalError" class="alert alert-danger text-center d-none" role="alert"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" onclick="closeAddToCampaignModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add To Campaign</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>

function createNoResultsRow() {
    const tbody = document.getElementById('savedCreatorsListGroup');
    const noResultsRow = document.createElement('tr');
    noResultsRow.className = 'no-results-row';
    noResultsRow.innerHTML = '<td colspan="4" class="text-center">No Saved Creators Found</td>';
    tbody.appendChild(noResultsRow);
    return noResultsRow;
}


function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function clearSearchInput() {
    const searchInput = document.getElementById('savedCreatorsSearchInput');
    if (searchInput) {
        searchInput.value = '';
        
        // Show pagination again when search is cleared
        const paginationContainer = document.querySelector('.card-footer');
        if (paginationContainer) {
            paginationContainer.style.display = 'block';
        }
        
        // Hide the clear search button
        const clearSearchInput = document.querySelector('.clear-search-input');
        if (clearSearchInput) {
            clearSearchInput.style.display = 'none';
        }
        
        // Show loading indicator
        const listContainer = document.getElementById('savedCreatorsListGroup');
        listContainer.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        
        // Fetch the first page of paginated results
        fetch(window.location.pathname, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Extract the content from the parsed HTML
            const newListContainer = doc.getElementById('savedCreatorsListGroup');
            if (newListContainer) {
                listContainer.innerHTML = newListContainer.innerHTML;
            } else {
                console.error('Could not find savedCreatorsListGroup in response');
                // Fallback - reload the page
                window.location.reload();
                return;
            }
            
            // Update the pagination
            const newPagination = doc.querySelector('.card-footer');
            if (newPagination && paginationContainer) {
                paginationContainer.innerHTML = newPagination.innerHTML;
            }
            
            // Re-attach event listeners
            attachEventListeners();
        })
        .catch(error => {
            console.error('Error restoring pagination:', error);
            // Fallback - reload the page
            window.location.reload();
        });
    }
}

// Helper function to attach all necessary event listeners
function attachEventListeners() {
    // Attach event listeners to pagination links
    document.querySelectorAll('.ajax-page-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const page = this.getAttribute('data-page');
            loadPage(page);
        });
    });
    
    // Attach event listeners to edit buttons
    document.querySelectorAll('[data-bs-target="#editSavedCreatorModal"]').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('savedCreatorNameError').classList.add('d-none');
            document.getElementById('savedCreatorEmailError').classList.add('d-none');
            document.getElementById('savedCreatorStatusError').classList.add('d-none');
            document.getElementById('savedCreatorTechnicalError').classList.add('d-none');
            
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const email = this.getAttribute('data-email');
            const status = this.getAttribute('data-status');
            
            const form = document.getElementById('campaignUserForm');
            form.action = `/campaigns-users/${id}`;
            
            document.getElementById('creatorId').value = id;
            document.getElementById('nameBasic').value = name;
            document.getElementById('emailBasic').value = email;
            document.getElementById('status').value = status;
            
            document.getElementById('hidden_favorite_creator').value = 'true';
        });
    });
    
    // Attach event listeners to add to campaign buttons
    document.querySelectorAll('[data-bs-target="#addToCampaignModal"]').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const email = this.getAttribute('data-email');
            const profile = this.getAttribute('data-profile');
            
            document.getElementById('addCreatorId').value = id;
            document.getElementById('addCreatorName').textContent = name;
            document.getElementById('addCreatorEmail').textContent = email;
            
            const profileImg = profile ? `/storage/${profile}` : 'assets/img/avatars/1.png';
            document.getElementById('addCreatorImage').src = profileImg;
            
            updateCampaignSelectOptions(id);
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('savedCreatorsSearchInput');

    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            filterSavedCreators(e.target.value);
        }, 300));
    }
    
    // Add event listeners to all pagination links
    document.querySelectorAll('.ajax-page-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const page = this.getAttribute('data-page');
            loadPage(page);
        });
    });

    document.querySelectorAll('[data-bs-target="#editSavedCreatorModal"]').forEach(button => {
        button.addEventListener('click', function() {

            document.getElementById('savedCreatorNameError').classList.add('d-none');
            document.getElementById('savedCreatorEmailError').classList.add('d-none');
            document.getElementById('savedCreatorStatusError').classList.add('d-none');
            document.getElementById('savedCreatorTechnicalError').classList.add('d-none');

            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const email = this.getAttribute('data-email');
            const status = this.getAttribute('data-status');
            
            const form = document.getElementById('campaignUserForm');
            form.action = `/campaigns-users/${id}`;
            
            document.getElementById('creatorId').value = id;
            document.getElementById('nameBasic').value = name;
            document.getElementById('emailBasic').value = email;
            document.getElementById('status').value = status;
            
            document.getElementById('hidden_favorite_creator').value = 'true';
        });
    });
    
    document.getElementById('campaignUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let hasError = false;
        document.getElementById('savedCreatorNameError').classList.add('d-none');
        document.getElementById('savedCreatorEmailError').classList.add('d-none');
        document.getElementById('savedCreatorStatusError').classList.add('d-none');
        document.getElementById('savedCreatorTechnicalError').classList.add('d-none');

        const formData = new FormData(this);
        
        if(formData.get('name') == ''){
            document.getElementById('savedCreatorNameError').classList.remove('d-none');
            hasError = true;
        }
        if(formData.get('email') == ''){
            document.getElementById('savedCreatorEmailError').classList.remove('d-none');
            hasError = true;
        }
        if(formData.get('status') == ''){
            document.getElementById('savedCreatorStatusError').classList.remove('d-none');
            hasError = true;
        }

        if(hasError){
            return;
        }
        startLoader();
        const savebtn = document.getElementById('saveSavedCreatorbtn');
        savebtn.disabled = true;
        savebtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            finishLoader();
            savebtn.disabled = false;
            savebtn.innerHTML = 'Save changes';
            if (data.success) {
                toastr.success(data.message);
                bootstrap.Modal.getInstance(document.getElementById('editSavedCreatorModal')).hide();
                    window.location.reload();
            } else {
                document.getElementById('savedCreatorTechnicalError').classList.remove('d-none');
                document.getElementById('savedCreatorTechnicalError').innerText = data.message || 'Something went wrong.';
                console.error(data.message || 'Error updating creator');
            }
        })
        .catch(error => {
            finishLoader();
            savebtn.disabled = false;
            savebtn.innerHTML = 'Save changes';
            document.getElementById('savedCreatorTechnicalError').classList.remove('d-none');
            document.getElementById('savedCreatorTechnicalError').innerText = 'A Technical Error Occured Please Try Again Later.';
            console.error('Error:', error);
        });
    });

    // Add event listeners for the "Add To Campaign" modal
    document.querySelectorAll('[data-bs-target="#addToCampaignModal"]').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const email = this.getAttribute('data-email');
            const profile = this.getAttribute('data-profile');
            
            document.getElementById('addCreatorId').value = id;
            document.getElementById('addCreatorName').textContent = name;
            document.getElementById('addCreatorEmail').textContent = email;
            
            if (profile) {
                document.getElementById('addCreatorImage').src = `/storage/${profile}`;
            } else {
                document.getElementById('addCreatorImage').src = "{{url('assets/img/avatars/1.png')}}";
            }
            
            updateCampaignSelectOptions(id);
        });
    });
    
    // Handle form submission for adding creator to campaign
    document.getElementById('addToCampaignForm').addEventListener('submit', function(e) {
        e.preventDefault();
        document.getElementById('selectCampaignError').classList.add('d-none');
        document.getElementById('addToCampaignTechnicalError').classList.add('d-none');
        const formData = new FormData(this);

        if(formData.get('campaign_id') == ''){
            document.getElementById('campaignSelect').classList.add('is-invalid');
            document.getElementById('selectCampaignError').classList.remove('d-none');
            return;
        }
        
        fetch('/add-creator-to-campaign', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('addToCampaignModal')).hide();

                toastr.success(data.message);
            } else {
                document.getElementById('addToCampaignTechnicalError').classList.remove('d-none');
                document.getElementById('addToCampaignTechnicalError').innerText = data.message || 'Error adding creator to campaign';
            }
        })
        .catch(error => {
            document.getElementById('addToCampaignTechnicalError').classList.remove('d-none');
            document.getElementById('addToCampaignTechnicalError').innerText = 'A Technical Error Occured Please Try Again Later.';
            console.error('Error:', error);
        });
    });
});

function closeAddToCampaignModal() {
    // Reset form fields
    document.getElementById('addCreatorId').value = '';
    document.getElementById('addCreatorName').textContent = '';
    document.getElementById('addCreatorEmail').textContent = '';
    document.getElementById('campaignSelect').value = '';
    document.getElementById('selectCampaignError').classList.add('d-none');
    document.getElementById('addToCampaignTechnicalError').classList.add('d-none');
    document.getElementById('campaignSelect').classList.remove('is-invalid');
    
    // Reset creator image to default
    document.getElementById('addCreatorImage').src = "{{url('assets/img/avatars/1.png')}}";
    
    // Close the modal
    const modal = document.getElementById('addToCampaignModal');
    const bsModal = bootstrap.Modal.getInstance(modal);
    if (bsModal) {
        bsModal.hide();
    }
}

function loadPage(page) {
    // Show loading indicator
    const tableContainer = document.getElementById('saved-creators-table-container');
    tableContainer.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    
    fetch(url.toString(), {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newTableContainer = doc.getElementById('saved-creators-table-container');
        
        tableContainer.innerHTML = newTableContainer.innerHTML;
        
        document.querySelectorAll('.ajax-page-link').forEach(newLink => {
            newLink.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.getAttribute('data-page');
                loadPage(page);
            });
        });
        
        const searchInput = document.getElementById('savedCreatorsSearchInput');
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function(e) {
                filterSavedCreators(e.target.value);
            }, 300));
        }
    })
    .catch(error => {
        console.error('Error loading page:', error);
        tableContainer.innerHTML = '<div class="alert alert-danger">Error loading data. Please try again.</div>';
    });
}

function updateFavoriteValue(checkbox) {
    document.getElementById('hidden_favorite_creator').value = checkbox.checked ? 'true' : 'false';
}

window.creatorCampaignRelationships = [];

@foreach(\App\Models\CampaignCreator::all() as $campaignCreator)
    window.creatorCampaignRelationships.push({
        creator_id: "{{ $campaignCreator->creator_id }}",
        campaign_id: "{{ $campaignCreator->campaign_id }}"
    });
@endforeach

function isCreatorInCampaign(creatorId, campaignId) {
    return window.creatorCampaignRelationships.some(relation => 
        relation.creator_id.toString() === creatorId.toString() && 
        relation.campaign_id.toString() === campaignId.toString()
    );
}


function updateCampaignSelectOptions(creatorId) {
    const campaignSelect = document.getElementById('campaignSelect');
    
    Array.from(campaignSelect.options).forEach(option => {
        option.disabled = false;
    });
    
    window.creatorCampaignRelationships.forEach(relation => {
        if (relation.creator_id.toString() === creatorId.toString()) {
            const option = Array.from(campaignSelect.options).find(opt => 
                opt.value.toString() === relation.campaign_id.toString()
            );
            if (option) {
                option.disabled = true;
            }
        }
    });
    
    $('#campaignSelect').select2({
        theme: 'bootstrap-5',
        width: '100%',
        dropdownParent: $('#addToCampaignModal'),
        templateResult: formatCampaignOption,
        templateSelection: formatCampaignSelection,
        dropdownCssClass: 'campaign-dropdown',
        escapeMarkup: function(markup) {
            return markup;
        },
        placeholder: 'Select Campaign', 
        allowClear: true, // Allow clearing the selection
        sorter: function(data) {
            return data.sort((a, b) => {
                // Always keep placeholder at the top
                if (a.id === '') return -1;
                if (b.id === '') return 1;
                
                const aDisabled = $(a.element).prop('disabled');
                const bDisabled = $(b.element).prop('disabled');
                
                // Sort enabled options before disabled ones
                if (aDisabled && !bDisabled) return 1;
                if (!aDisabled && bDisabled) return -1;
                
                // Sort alphabetically within each group
                return a.text.localeCompare(b.text);
            });
        }
    });
    
    $('#campaignSelect').val('').trigger('change');
}

function refreshRelationships() {
    return $.ajax({
        url: '/get-creator-campaign-relationships',
        type: 'GET',
        dataType: 'json'
    }).then(function(data) {
        if (data.success) {
            window.creatorCampaignRelationships = data.relationships;
            return window.creatorCampaignRelationships;
        } else {
            return window.creatorCampaignRelationships;
        }
    }).catch(function(error) {
        console.error('Error fetching relationships:', error);
        return window.creatorCampaignRelationships;
    });
}

function filterSavedCreators(searchTerm) {
    const clearSearchInput = document.querySelector('.clear-search-input');
    clearSearchInput.style.display = searchTerm ? 'block' : 'none';
    
    if(!searchTerm){
        setTimeout(() => {
            document.getElementById('savedCreatorsSearchInput').value = '';
            loadPage(1);
        }, 0);
        return;
    }
    
    // Show/hide pagination based on search
    const paginationContainer = document.querySelector('.card-footer');
    if (paginationContainer) {
        paginationContainer.style.display = searchTerm ? 'none' : 'block';
    }

    fetch(`/saved-creators/search?search=${encodeURIComponent(searchTerm)}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            const creators = response.data;
            const container = document.getElementById('savedCreatorsListGroup');
            
            if (creators.length === 0) {
                container.innerHTML = '<tr><td colspan="4" class="text-center">No saved creators found.</td></tr>';
                return;
            }
            
            let html = '';
            creators.forEach(creator => {
                html += buildCreatorRow(creator);
            });
            
            container.innerHTML = html;
            
            // Re-attach event listeners to the new elements
            document.querySelectorAll('[data-bs-target="#editSavedCreatorModal"]').forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('savedCreatorNameError').classList.add('d-none');
                    document.getElementById('savedCreatorEmailError').classList.add('d-none');
                    document.getElementById('savedCreatorStatusError').classList.add('d-none');
                    document.getElementById('savedCreatorTechnicalError').classList.add('d-none');
                    
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const email = this.getAttribute('data-email');
                    const status = this.getAttribute('data-status');
                    
                    const form = document.getElementById('campaignUserForm');
                    form.action = `/campaigns-users/${id}`;
                    
                    document.getElementById('creatorId').value = id;
                    document.getElementById('nameBasic').value = name;
                    document.getElementById('emailBasic').value = email;
                    document.getElementById('status').value = status;
                    
                    document.getElementById('hidden_favorite_creator').value = 'true';
                });
            });
            
            document.querySelectorAll('[data-bs-target="#addToCampaignModal"]').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const email = this.getAttribute('data-email');
                    const profile = this.getAttribute('data-profile');
                    
                    document.getElementById('addCreatorId').value = id;
                    document.getElementById('addCreatorName').textContent = name;
                    document.getElementById('addCreatorEmail').textContent = email;
                    
                    const profileImg = profile ? `/storage/${profile}` : 'assets/img/avatars/1.png';
                    document.getElementById('addCreatorImage').src = profileImg;
                    
                    updateCampaignSelectOptions(id);
                });
            });
        }
    })
    .catch(error => {
        console.error('Error fetching saved creators:', error);
    });
}

function buildCreatorRow(creator) {
    const profileImg = creator.profile 
        ? `/storage/${creator.profile}` 
        : 'assets/img/avatars/1.png';
    
    const statusBadge = creator.status == 1
        ? '<span class="badge bg-label-success rounded-pill">Active</span>'
        : '<span class="badge bg-label-warning rounded-pill">Inactive</span>';
    
    return `
        <tr class="favorite-creator-item">
            <td>
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                        <img src="${profileImg}" alt="Avatar" class="rounded-circle">
                    </div>
                    <div>
                        <h6 class="mb-0 text-truncate">${creator.name}</h6>
                    </div>
                </div>
            </td>
            <td class="text-truncate creator-email">${creator.email}</td>
            <td>${statusBadge}</td>
            <td>
                <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item waves-effect" data-bs-toggle="modal" data-bs-target="#editSavedCreatorModal" 
                           href="javascript:void(0);" data-id="${creator.id}" data-name="${creator.name}" 
                           data-email="${creator.email}" data-status="${creator.status}" data-profile="${creator.profile}">
                           <i class="mdi mdi-pencil-outline me-1"></i> Edit
                        </a>
                        <a class="dropdown-item waves-effect" data-bs-toggle="modal" data-bs-target="#addToCampaignModal" 
                           href="javascript:void(0);" data-id="${creator.id}" data-name="${creator.name}" 
                           data-email="${creator.email}" data-status="${creator.status}" data-profile="${creator.profile}">
                           <i class="mdi mdi-plus-circle-outline me-1"></i> Add To Campaign
                        </a>
                    </div>
                </div>
            </td>
        </tr>
    `;
}

document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined') {
        $('#campaignSelect').select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownParent: $('#addToCampaignModal'),
            templateResult: formatCampaignOption,
            templateSelection: formatCampaignSelection,
            dropdownCssClass: 'campaign-dropdown',
            escapeMarkup: function(markup) {
                return markup;
            },
            sorter: function(data) {
                return data.sort(function(a, b) {
                    const aDisabled = $(a.element).prop('disabled');
                    const bDisabled = $(b.element).prop('disabled');
                    
                    if (aDisabled && !bDisabled) return 1;
                    if (!aDisabled && bDisabled) return -1;
                    
                    // Otherwise, sort alphabetically
                    return a.text.localeCompare(b.text);
                });
            }
        });
        
        $('<style>')
            .prop('type', 'text/css')
            .html(`
                .campaign-dropdown .select2-results__option {
                    padding: 10px 12px;
                    border-bottom: 1px solid rgba(0,0,0,0.05);
                }
                .campaign-dropdown .select2-results__option:last-child {
                    border-bottom: none;
                }
                .campaign-dropdown .select2-results__option--disabled {
                    background-color: rgba(0,0,0,0.03) !important;
                }
                .campaign-dropdown .campaign-option {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                }
                .campaign-dropdown .campaign-option-left {
                    display: flex;
                    align-items: center;
                }
                .campaign-dropdown .campaign-icon {
                    width: 36px;
                    height: 36px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 8px;
                    margin-right: 12px;
                    background-color: rgba(105, 108, 255, 0.16);
                    color: #696cff;
                }
                .campaign-dropdown .campaign-badge {
                    padding: 4px 8px;
                    border-radius: 4px;
                    font-size: 0.75rem;
                    font-weight: 500;
                    display: flex;
                    align-items: center;
                    gap: 4px;
                }
                .select2-container--bootstrap-5.select2-container--focus .select2-selection,
                .select2-container--bootstrap-5.select2-container--open .select2-selection {
                    box-shadow: 0 0 0 0.25rem rgba(105, 108, 255, 0.25);
                    border-color: #696cff;
                }
                .modal-overlay {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background-color: rgba(255, 255, 255, 0.7);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    z-index: 1060;
                    border-radius: 0.5rem;
                }
                .spinner {
                    width: 40px;
                    height: 40px;
                    border: 4px solid rgba(105, 108, 255, 0.3);
                    border-radius: 50%;
                    border-top-color: #696cff;
                    animation: spin 1s ease-in-out infinite;
                }
                @keyframes spin {
                    to { transform: rotate(360deg); }
                }
            `)
            .appendTo('head');
        
        document.querySelectorAll('[data-bs-target="#addToCampaignModal"]').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const email = this.getAttribute('data-email');
                const profile = this.getAttribute('data-profile');
                
                const modalContent = $('#addToCampaignModal .modal-content');
                const overlay = $('<div class="modal-overlay"><div class="spinner"></div></div>');
                modalContent.append(overlay);
                
                refreshRelationships().then(function() {
                    // Remove loading overlay
                    overlay.remove();
                    
                    document.getElementById('addCreatorId').value = id;
                    document.getElementById('addCreatorName').textContent = name;
                    document.getElementById('addCreatorEmail').textContent = email;
                    
                    if (profile) {
                        document.getElementById('addCreatorImage').src = `/storage/${profile}`;
                    } else {
                        document.getElementById('addCreatorImage').src = "{{url('assets/img/avatars/1.png')}}";
                    }
                    
                    updateCampaignSelectOptions(id);
                });
            });
        });
    } else {
        console.error('jQuery is not loaded. Select2 initialization failed.');
    }
});

function formatCampaignOption(campaign) {
    if (!campaign.id) {
        return campaign.text;
    }
    
    let statusBadge = '';
    if ($(campaign.element).prop('disabled')) {
        statusBadge = `
            <div class="campaign-badge" style="background-color: rgba(255, 171, 0, 0.16); color: #ffab00;">
                <i class="mdi mdi-account-check"></i>
                <span>Already Added</span>
            </div>
        `;
    }
    
    return `
        <div class="campaign-option">
            <div class="campaign-option-left">
                <div class="campaign-icon">
                    <i class="mdi mdi-bullhorn-outline fs-4"></i>
                </div>
                <div>
                    <div class="fw-semibold">${campaign.text}</div>
                    <div class="text-muted small">Campaign ID: ${$(campaign.element).data('campaign-id')}</div>
                </div>
            </div>
            ${statusBadge}
        </div>
    `;
}

function formatCampaignSelection(campaign) {
    if (!campaign.id) {
        return campaign.text;
    }
    return `
        <div class="d-flex align-items-center">
            <i class="mdi mdi-bullhorn-outline text-primary me-2"></i>
            <span>${campaign.text}</span>
        </div>
    `;
}
</script>
@endsection