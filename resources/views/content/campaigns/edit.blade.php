@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Campaigns Update')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/deliverable.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
    <script src="{{ asset('assets/js/ui-modals.js') }}"></script>
@endsection

@section('content')



    <!-- Modal -->
    @include('layouts/pageLoader')

    @include('layouts/dateTime-picker')
    <div class="modal fade" id="campaignUserModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" style="z-index: 2000;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalTitle">Add Campaign User</h4>
                    <button type="button" class="btn-close" onclick="closeCampaignUserModal()" aria-label="Close"></button>
                </div>
        @if ($updatecampaign->id)
            <!-- <form id="campaignUserForm" method="POST" enctype="multipart/form-data"> -->
            <form id="campaignUserForm" onsubmit="submitCampaignUserForm(event)">

                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                <div class="modal-body">
                    <!-- Saved Creators Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="savedCreatorSelect" class="form-label">
                                <i class="mdi mdi-account-heart text-primary me-1"></i> Select from Saved Creators
                            </label>
                            <select id="savedCreatorSelect" class="form-select" onchange="fillCreatorForm(this)">
                            <option value="">-- Select a saved creator --</option>
                            @php
                                $availableCreators = [];
                                $alreadyAddedCreators = [];
                                
                                foreach($favoriteCreatorsList as $favoriteCreator) {
                                    foreach($favoriteCreator as $creator) {
                                        $isAlreadyAdded = $campaignUsers->contains('id', $creator->id);
                                        
                                        if ($isAlreadyAdded) {
                                            $alreadyAddedCreators[] = $creator;
                                        } else {
                                            $availableCreators[] = $creator;
                                        }
                                    }
                                }
                                
                                usort($availableCreators, function($a, $b) {
                                    return strcmp($a->name, $b->name);
                                });
                                
                                usort($alreadyAddedCreators, function($a, $b) {
                                    return strcmp($a->name, $b->name);
                                });
                            @endphp
                            
                            @foreach($availableCreators as $creator)
                                <option value="{{ $creator->id }}"
                                        data-name="{{ $creator->name }}"
                                        data-email="{{ $creator->email }}"
                                        data-status="{{ $creator->status }}"
                                        data-profile="{{ $creator->profile_image }}">
                                    {{ $creator->name }}
                                </option>
                            @endforeach
                            
                            @foreach($alreadyAddedCreators as $creator)
                                <option value="{{ $creator->id }}"
                                        data-name="{{ $creator->name }}"
                                        data-email="{{ $creator->email }}"
                                        data-status="{{ $creator->status }}"
                                        data-profile="{{ $creator->profile_image }}"
                                        disabled>
                                    {{ $creator->name }} (Already Added)
                                </option>
                            @endforeach

                            @if(empty($favoriteCreatorsList))
                                <option value="" disabled>No saved creators available</option>
                            @endif
                        </select>
                        </div>
                    </div>

                    <div id="creatorFormContainer">
                        <div class="row">
                            <div class="col mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nameBasic" name="name" class="form-control"
                                        placeholder="Enter Name">
                                    <div class="text-danger mt-1 d-none" id="campaignUserFormNameError">
                                        <small>
                                            <i class="bi bi-exclamation-circle-fill me-1"></i>
                                            Please enter a name.
                                        </small>
                                    </div>
                                    <label for="nameBasic">Name</label>
                                </div>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col mb-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="email" id="emailBasic" name="email" class="form-control"
                                        placeholder="xxxx@xxx.xx">
                                    <div class="text-danger mt-1 d-none" id="campaignUserFormEmailError">
                                        <small>
                                            <i class="bi bi-exclamation-circle-fill me-1"></i>
                                            Please enter a valid email.
                                        </small>
                                    </div>
                                    <label for="emailBasic">Email</label>
                                </div>
                            </div>
                            <div class="col mb-4">
                                <div class="form-floating form-floating-outline">
                                    <select name="status" id="status" class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                    <div class="text-danger mt-1 d-none" id="campaignUserFormStatusError">
                                        <small>
                                            <i class="bi bi-exclamation-circle-fill me-1"></i>
                                            Please select a status.
                                        </small>
                                    </div>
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
                    </div>

                    <div id="campaignUserFormErrorAlert" class="alert alert-danger text-center" role="alert" style="display: none;">
                        Error
                    </div>

                    <!-- Hidden input for campaign_id -->
                    <input type="hidden" name="campaign_id" value="{{ $updatecampaign->id }}">
                    <input type="hidden" id="selectedCreatorId" name="selected_creator_id" value="">
                    <input type="hidden" id="is_saved_creator" name="is_saved_creator" value="false">
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <div class="form-check form-switch">
                       <div id="favorite_creator_div">
                        <input type="hidden" name="check_favorite_creator" id="hidden_favorite_creator" value="false">
                            <input class="form-check-input" type="checkbox" id="check_favorite_creator" 
                                onchange="updateFavoriteValue(this)">
                            <label class="form-check-label" for="check_favorite_creator">
                                <i class="mdi mdi-heart text-danger me-1"></i> Save as favorite
                            </label>
                       </div>
                       <div id="clear_creator_div" style="display: none;">
                        <button type="button" class="btn btn-outline-secondary" onclick="clearCreatorForm()">Add Manually</button>
                       </div>
                    </div>

                    <div>
                        <button type="button" class="btn btn-outline-secondary" onclick="closeCampaignUserModal()">Close</button>
                        <button type="submit" class="btn btn-primary" id="saveCampaignUserBtn">Save changes</button>
                    </div>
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


<!-- Add/Edit Guideline Modal -->
<div class="modal fade" 
     id="addGuidelineModal" 
     data-bs-keyboard="false" 
     tabindex="-1" 
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="guidelineModalTitle">Add New Guideline/Requirement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="currentDeliverableId">
                <input type="hidden" id="currentGuidelineId">
                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select class="form-select" id="newGuidelineType">
                        <option value="guideline">Guideline</option>
                        <option value="requirement">Requirement</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Creator</label>
                    <div class="creators-list mt-2" style="max-height: 200px; overflow-y: auto;">
                        <div class="list-group" id="creatorsListGroup">
                            @foreach($campaignUsers as $creator)
                            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item_guideline" 
                                 onclick="toggleCheckbox(this)"
                                 data-creator-name="{{ strtolower($creator->name) }}"
                                 data-creator-email="{{ strtolower($creator->email) }}"
                                 style="cursor: pointer;">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">{{ $creator->name }}</h6>
                                        <small class="text-muted">{{ $creator->email }}</small>
                                    </div>
                                </div>
                                <input type="checkbox"
                                       class="form-check-input guideline-creator-checkbox"
                                       data-creator-id="{{ $creator->id }}"
                                       onclick="event.stopPropagation()">
                            </div>
                            @endforeach
                            @if($campaignUsers->count() == 0)
                                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item_guideline" style="cursor: pointer;">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <h6 class="mb-0">No creators found</h6>
                                            <small class="text-muted">Please add creators to the campaign</small>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Details</label>
                    <textarea class="form-control" id="newGuidelineDetails" rows="3" placeholder="Enter details"></textarea>
                </div>

                <div class="d-flex align-items-center my-3">
                    <hr class="flex-grow-1 border-top custom-hr">
                    <span class="mx-3 text-muted fw-semibold">Or</span>
                    <hr class="flex-grow-1 border-top custom-hr">
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Image/Video</label>
                    <div class="card">
                        <div class="card-body text-center p-4">
                            <div class="dropzone-wrapper mb-2">
                                <div class="dropzone-desc">
                                    <i class="mdi mdi-cloud-upload-outline mdi-36px mb-2"></i>
                                    <p>[Select File] or Drag & Drop</p>
                                    <p class="text-muted small">
                                        Supported formats: JPG, PNG, MP4, MOV, PDF<br>
                                        Maximum file size: 5MB
                                    </p>
                                </div>
                                <input type="file" class="dropzone" id="contentFile">
                                <input type="hidden" id="removeExistingFile" value="0">
                            </div>
                            <div id="preview-container" class="d-none mt-3">
                                <div class="position-relative">
                                    <img id="preview-image" class="img-fluid rounded" src="" alt="Preview">
                                    <button type="button" class="btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-2" id="remove-preview">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="guidelineErrorAlert" class="alert alert-danger text-center" role="alert" style="display: none;">  
                    Error
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="saveGuidelineBtn">Save</button>
            </div>
        </div>
    </div>
</div>
    <!-- end for guidelines -->

    <!-- add for creators -->

    <div class="modal fade" id="addCreatorsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalTitle">Add Creators</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
        @if ($updatecampaign->id)
            <div class="modal-body">
                <div class="position-relative mb-3">
                    <input type="text" 
                           id="creatorSearchInput" 
                           class="form-control pe-5" 
                           placeholder="Search creators by name or email...">

                    <i class="menu-icon tf-icons mdi mdi-close fs-4 position-absolute clear-search-input-creators"
                        onclick="clearSearchInput()"
                        style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; display: none;"></i>
                </div>

                <div class="creators-list" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-group" id="creatorsListGroup">
                        @foreach($campaignUsers as $creator)
                        <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item" 
                             onclick="toggleCheckbox(this)"
                             data-creator-name="{{ strtolower($creator->name) }}"
                             data-creator-email="{{ strtolower($creator->email) }}"
                             style="cursor: pointer;">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="mb-0">{{ $creator->name }}</h6>
                                    <small class="text-muted">{{ $creator->email }}</small>
                                </div>
                            </div>
                            <input type="checkbox"
                                   class="form-check-input add-creator-checkbox" 
                                   data-creator-id="{{ $creator->id }}"
                                   onclick="event.stopPropagation()">
                        </div>
                        @endforeach
                        @if($campaignUsers->count() == 0)
                        <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item1" style="cursor: pointer;">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="mb-0">No creators found</h6>
                                    <small class="text-muted">Please add creators to the campaign</small>
                                </div>
                            </div>
                        </div>
                    @endif
                    </div>
                </div>

                <input type="hidden" name="campaign_id" value="{{ $updatecampaign->id }}">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning" onclick="window.CreatorsList.addSelectedCreators()" id="addSelectedCreatorsBtn">Add Selected</button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.CreatorsList.closeCreatorsTable()">Close</button>
            </div>
        @else
            <div class="alert alert-warning">
                No campaign selected. Please select a valid campaign to add users.
            </div>
        @endif
    </div>
</div>
</div>
    <!-- end for creatos -->

    <!-- campaign creators edit delete & favorite -->
    <div class="modal fade w-100" id="campaignCreatorsEditDeleteFavoriteModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" style="z-index: 1090;">
        <div class="modal-dialog" role="document" style="width: 700px; max-width: 900px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalTitle">Campaign Creators Edit Delete & Favorite</h4>
                    <button type="button" class="btn btn-warning" onclick="openModal('add')"><i class="menu-icon tf-icons mdi mdi-account-plus fs-4"></i></button>
                </div>
        @if ($updatecampaign->id)
            <div class="modal-body">
                <div class="mb-3 testing">
                    <div class="position-relative mb-3">
                        <input type="text" 
                               id="creatorsEditDeleteFavoriteSearchInput"
                               class="form-control pe-5" 
                               placeholder="Search creators by name or email...">
                        <i class="menu-icon tf-icons mdi mdi-close fs-4 position-absolute clear-search-input" 
                           onclick="clearSearchInput()"
                           style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; display: none;"></i>
                           
                    </div>
                </div>


                <div class="creators-list" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-group" id="creatorsListGroupEditDeleteFavorite">
                        @foreach($campaignUsers as $creator)
                        <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item"
                            data-user-id="{{ $creator->id }}"
                            data-creator-name="{{ strtolower($creator->name) }}"
                            data-creator-email="{{ strtolower($creator->email) }}">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="mb-0">{{ $creator->name }}</h6>
                                    <small class="text-muted">{{ $creator->email }}</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="dropdown-item waves-effect"
                                onclick="openModal('edit', { id: {{ $creator->id }}, name: '{{ $creator->name }}', email: '{{ $creator->email }}', status: '{{ $creator->status }}' })">
                                    <i class="menu-icon tf-icons mdi mdi-pencil fs-4"></i>
                                </a>
                                
                                <a href="javascript:void(0);" class="dropdown-item waves-effect" 
                                onclick="openDeleteModal({{ $creator->id }})">
                                    <i class="menu-icon tf-icons mdi mdi-delete fs-4"></i>
                                </a>

                                @php
                                    $isFavorite = $favoriteCreators->contains('campaign_user_id', $creator->id);
                                @endphp
                                <a href="javascript:void(0);" class="dropdown-item waves-effect"
                                onclick="addFavoriteCreator({{ $creator->id }}, this, {{ $updatecampaign->id }})">
                                    <i class="menu-icon tf-icons mdi mdi-heart fs-4" id="heart-icon-{{ $creator->id }}" 
                                    style="{{ $isFavorite ? 'color: red;' : '' }}"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <input type="hidden" name="campaign_id" value="{{ $updatecampaign->id }}">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" onclick="closeCampaignCreatorsEditDeleteFavoriteModal()">Close</button>
            </div>
        @else
            <div class="alert alert-warning">
                No campaign selected. Please select a valid campaign to add users.
            </div>
        @endif
    </div>
</div>
</div>
    <!-- end for campaign creators edit delete & favorite -->
        <!-- Add for budget Modal -->
    <div class="modal fade" id="addBudgetModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="budgetModalTitle">Add New Budget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="currentDeliverableId">
                    <input type="hidden" id="currentBudgetDeliverableId">
                    <div class="mb-3">
                        <label class="form-label">Creator (optional)</label>
                        <select class="form-select" id="newBudgetCreator">
                            <option value="">Select Creator</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expense</label>
                        <input type="text" class="form-control" id="newBudgetName" placeholder="Expense name">
                        <div class="text-danger mt-1 d-none" id="newBudgetNameError">
                            <small><i class="bi bi-exclamation-circle-fill me-1"></i> Please enter an expense name.</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" class="form-control" id="newBudgetPrice" placeholder="Enter price">
                        <div class="text-danger mt-1 d-none" id="newBudgetPriceError">
                            <small><i class="bi bi-exclamation-circle-fill me-1"></i> Please enter a price.</small>
                        </div>
                    </div>
                    <div id="budgetErrorAlert" class="alert alert-danger text-center d-none" role="alert"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="saveBudgetBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end for budget -->


        <!-- Add for deliverable Modal -->
    <div class="modal fade"
        id="addDeliverableModal"
        data-bs-keyboard="false"
        tabindex="-1"
        data-bs-backdrop="static"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deliverableModalTitle">Add New Deliverable</h5>
                    <button type="button" class="btn-close" onclick="closeDeliverableModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Deliverable Name</label>
                        <input type="text" class="form-control" id="newDeliverableName" placeholder="Enter deliverable name">
                        <div class="text-danger mt-1 d-none" id="newDeliverableNameError">
                            <small>
                                <i class="bi bi-exclamation-circle-fill me-1"></i>
                                Please enter a deliverable name.
                            </small>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-12">
                        <label class="form-label">Launch Date</label>
                        <div class="row">
                            <div class="col-lg-6 pe-1">
                                <input type="text" 
                                    class="form-control datePicker" 
                                    id="datePicker" 
                                    placeholder="YYYY-MM-DD">

                                <div class="text-danger mt-1 d-none" id="dateError">
                                    <small>
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>
                                        Please enter a launch date.
                                    </small>
                                </div>
                            </div>
                            <div class="col-lg-6 ps-1">
                                <input type="text" 
                                    class="form-control timepicker" 
                                id="timePicker" 
                                placeholder="Select time">

                                <div class="text-danger mt-1 d-none" id="timeError">
                                    <small>
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>
                                        Please enter a launch time.
                                    </small>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <div id="errorAlert" class="alert alert-danger text-center" role="alert" style="display: none;">
                    Error
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeDeliverableModal()">Cancel</button>
                    <button type="button" class="btn btn-warning" onclick="saveDeliverableName()" id="saveDeliverableBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end for deliverable -->


      <!-- Edit for deliverable Modal -->
      <div class="modal fade"
        id="editDeliverableModal"
        data-bs-keyboard="false"
        data-bs-backdrop="static"
        tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deliverableModalTitle">Edit Deliverable</h5>
                    <button type="button" class="btn-close" onclick="closeEditDeliverableModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Deliverable Name</label>

                        <input type="hidden" id="deliverableId">

                        <input type="text" class="form-control" id="editDeliverableName" placeholder="Enter deliverable name">
                        <div class="text-danger mt-1 d-none" id="editDeliverableNameError">
                            <small>
                                <i class="bi bi-exclamation-circle-fill me-1"></i>
                                Please enter a deliverable name.
                            </small>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-12">
                        <label class="form-label">Launch Date</label>
                        <div class="row">
                            <div class="col-lg-6 pe-1">
                                <input type="text" 
                                    class="form-control datePicker"
                                    id="editDeliverableLaunchDate"
                                    placeholder="YYYY-MM-DD">

                                <div class="text-danger mt-1 d-none" id="editDeliverableDateError">
                                    <small>
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>
                                        Please select a launch date.
                                    </small>
                                </div>

                            </div>
                            <div class="col-lg-6 ps-1">
                                <input type="text" 
                                    class="form-control flatpickr-date" 
                                    id="editDeliverableLaunchTime" 
                                    placeholder="HH:MM">

                                <div class="text-danger mt-1 d-none" id="editDeliverableTimeError">
                                    <small>
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>
                                        Please select a launch time.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="errorAlert" class="alert alert-danger text-center" role="alert" style="display: none;">
                    Error
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditDeliverableModal()">Cancel</button>
                    <button type="button" class="btn btn-warning" onclick="saveDeliverableEdit()" id="saveEditDeliverableBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end for deliverable -->

    <div id="activeFiltersContainer" class="d-flex flex-wrap gap-2 px-2"></div>

    <div class="row gy-4">
        <div class="col-lg-11 px-3 py-2">
            <div class="">
                <div class="card-header">
                    <h5 class="card-title">
                        <div class="editable" data-id="{{ $updatecampaign->id }}">

                            <div class="card" style="background-color: #9c67fdc2;">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                    <label class="form-label text-white">Select Campaign</label>

                                        <div class="align-items-center col-md-6">
                                            <select class="form-select w-100" onchange="window.location.href = this.value" style="border-radius: 8px; padding: 12px 12px;">
                                                <option value="" style="color: #666;">Select Campaign</option>
                                                @forelse ($campaigns as $campaign)
                                                    <option value="{{ route('campaigns.edit', $campaign->id) }}" 
                                                            {{ $updatecampaign->id == $campaign->id ? 'selected' : '' }}
                                                            style="padding: 8px 12px; color: #333;">
                                                        {{ $campaign->campaign_name }}
                                                    </option>
                                                @empty
                                                    <option value="" disabled style="color: #999;">No campaigns available</option>
                                                @endforelse
                                            </select>
                                        </div>

                                        <div class="col-md-6" style="padding-left: 5px;">
                                            <div class="d-flex align-items-center gap-2">
                                                <!-- Filter button - always visible -->
                                                <button class="btn btn-warning rounded-pill" id="filterButton" data-bs-toggle="modal" data-bs-target="#filterModal" aria-haspopup="true" aria-expanded="false">
                                                    <i class="mdi mdi-filter-outline me-1"></i>
                                                </button>

                                                <!-- Search container -->
                                                <div class="d-flex align-items-center flex-grow-1 position-relative">
                                                    <!-- Search input - hidden by default -->
                                                    <div class="position-relative flex-grow-1 d-none" id="searchContainer">
                                                        <i class="menu-icon tf-icons mdi mdi-magnify fs-4 position-absolute search-deliverable-icon"
                                                        style="left: 12px; top: 50%; transform: translateY(-50%); cursor: default; color: #6c757d;"></i>

                                                        <input type="text"
                                                            class="form-control form-control-sm"
                                                            id="searchDeliverable"
                                                            placeholder="Search deliverable"
                                                            style="border-radius: 8px; padding: 10px 36px 10px 38px;" />

                                                        <i class="menu-icon tf-icons mdi mdi-close fs-4 position-absolute clear-deliverable-search-input"
                                                        onclick="clearDeliverableSearchInput()"
                                                        style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; display: none;"></i>
                                                    </div>

                                                    <!-- Search toggle button - always on the right -->
                                                    <button class="btn btn-primary rounded-pill ms-2" id="toggleSearchButton">
                                                        <i class="mdi mdi-magnify" id="toggleSearchIcon"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </h5>
                </div>

            </div>
        </div>

        <!-- add dashboard box -->
        <div class="col-md-12 row">
        <div class="col-md-7 d-flex align-items-center mb-3 mt-0">
            <i class="menu-icon tf-icons mdi mdi-package-variant-closed-check"></i>
            <h6></h6>
            <h4 class="card-title mb-1">{{ $updatecampaign->campaign_name }}</h4>
        </div>
        <div class="col-md-4 d-flex align-items-center mb-3 mt-0 justify-content-end">
            <div class="d-flex" style="border-radius: 8px; padding: 12px 12px;">
                <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#campaignCreatorsEditDeleteFavoriteModal">
                    @foreach ($campaignUsers->take(4) as $user)
                        <!-- Show first 4 users -->
                        <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                            class="avatar avatar-xs pull-up" title="{{ $user->name }}">
                            @if ($user->profile_image)
                                <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Avatar"
                                    class="rounded-circle">
                            @else
                                <img src="{{ asset('assets/img/avatars/10.png') }}" alt="Avatar"
                                    class="rounded-circle">
                            @endif
                        </li>
                    @endforeach

                    @if ($campaignUsers->count() > 4)
                        <!-- Show "4+" if there are more than 4 users -->
                        <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                            class="avatar avatar-xs pull-up" title="More users">
                            <span class="badge bg-warning rounded-circle"
                                style="font-size: 1.4rem; width: 3rem; height: 3rem;">+{{ $campaignUsers->count() - 4 }}</span>
                        </li>
                    @endif
                </ul>
                <button class="btn btn-warning btn-sm rounded-circle waves-effect waves-light" onclick="openModal('add')"
                    data-bs-toggle="modal" style="width: 3rem; height: 3rem; padding: 0;"><i class="menu-icon tf-icons mdi mdi-account-plus creator-add-icon"></i></button>

                    <button id="floatingButton" class="btn btn-sm ms-3 rounded-circle btn-warning border-0 d-flex align-items-center justify-content-center shadow" data-bs-toggle="modal" data-bs-target="#addDeliverableModal">
                        <i class="menu-icon tf-icons mdi mdi-shape-plus fs-4"></i>
                    </button>

            </div>
        </div>
        </div>
        <div class="row mt-">
            <div class="col-sm-3">
                <div class="card h-100">
                <div class="card-body upcoming-deliverables-section">
                    @php
                        $upcomingDeliverableCount = isset($upcomingDeliverable) && count($upcomingDeliverable) > 0 ? count($upcomingDeliverable) : 0;
                        $latestLateDeliverableCount = isset($latestLateDeliverable) && count($latestLateDeliverable) > 0 ? count($latestLateDeliverable) : 0;
                    @endphp
                    <a href="javascript:;" class="btn btn-sm mb-3 mt-2 {{ $upcomingDeliverableCount > 0 ? 'btn-success' : ($latestLateDeliverableCount > 0 ? 'btn-danger' : 'btn-secondary') }}">{{ $upcomingDeliverableCount > 0 ? 'Upcoming Deliverables' : ($latestLateDeliverableCount > 0 ? 'Latest Late Deliverable' : 'No Upcoming Deliverables') }}</a>

                    @if($upcomingDeliverableCount > 0)
                        <p class="mt-2 upcoming-deliverable-name">{{ $upcomingDeliverable[0]->name }}</p>
                        <p class="mt-2 mb-0 upcoming-deliverable-date dashboard-launch-date">
                            {{ date('M d, Y', strtotime($upcomingDeliverable[0]->launch_date)) }}
                            {{ date('h:i A', strtotime($upcomingDeliverable[0]->launch_time)) }}

                        </p>
                    @else
                        @if($latestLateDeliverableCount  > 0)
                            <p class="mt-2 upcoming-deliverable-name">{{ $latestLateDeliverable[0]->name }}</p>
                            <p class="mt-2 upcoming-deliverable-date dashboard-launch-date">
                                {{ date('M d, Y', strtotime($latestLateDeliverable[0]->launch_date)) }}
                                {{ date('h:i A', strtotime($latestLateDeliverable[0]->launch_time)) }}
                            </p>
                        @else
                            <p class="mt-2 upcoming-deliverable-name">No upcoming deliverables</p>
                            <p class="mt-2 upcoming-deliverable-date dashboard-launch-date"></p>
                     @endif
                    @endif
                </div>
                </div>

            </div>

            <div class="col-sm-2">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="avatar">
                            <div class="avatar-initial bg-primary rounded-circle shadow">
                                <i class="mdi mdi-package-variant mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body mt-mg-1">
                        @php
                            $totalBudget = 0;
                            foreach ($deliverables as $deliverable) {
                                $totalBudget += $deliverable->deliverableBudgets->sum('price');
                            }
                        @endphp
                        <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
                            <h5 class="mb-0 budgeting-total campaign-total-deliverables" 
                                data-campaign-id="{{ $updatecampaign->id }}">{{ count($deliverables) }}</h5>
                        </div>
                        <small>Total Deliverables</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-2">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="avatar">
                            <div class="avatar-initial bg-warning rounded-circle shadow">
                                <i class="mdi mdi-currency-usd mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body mt-mg-1">
                        <!-- <h6 class="mb-2">Budget</h6> -->
                        @php
                            $totalBudget = 0;
                            foreach ($deliverables as $deliverable) {
                                $totalBudget += $deliverable->deliverableBudgets->sum('price');
                            }
                        @endphp
                        <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
                            <h5 class="mb-0 budgeting-total campaign-total-budget" 
                                data-campaign-id="{{ $updatecampaign->id }}">${{ number_format($totalBudget, 2) }}</h5>
                        </div>
                        <small>Total Budget</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-2">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="avatar">
                            <div class="avatar-initial bg-info rounded-circle shadow-sm">
                                <i class="mdi mdi-account-outline mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body mt-mg-1">
                        <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
                            <h4 class="mb-0 me-2">{{ count($campaignUsers) }}</h4>
                        </div>
                        <small>Total Creators</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-2">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="avatar">
                            <div class="avatar-initial bg-info rounded-circle shadow-sm">
                                <i class="mdi mdi-list-status mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body mt-mg-1">
                        <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
                            <h4 class="mb-0 me-2" id="contentApprovalsCount">{{ count($contentApprovals) }}</h4>
                        </div>
                        <small>Content Approvals</small>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- end dashboard box -->


        <!-- Filter Modal -->
        <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-right modal-md">
                <div class="modal-content border-0 rounded-3">
                    <div class="modal-header py-3 px-4 bg-white">
                        <h5 class="modal-title d-flex align-items-center fw-semibold text-dark" id="filterModalLabel">
                        <i class="mdi mdi-filter-variant text-warning me-2"></i> 
                        Filter Deliverables
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 py-3 bg-white">
                        
                        <!-- Status -->
                        <div class="mb-4">
                            <div class="filter-label">
                                <div class="icon"><i class="mdi mdi-flag text-primary"></i></div>
                                Status
                            </div>

                            <select id="deliverableStatus" class="form-select filter-input">
                                <option value="all">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="late">Late</option>
                            </select>
                        </div>


                        <div class="mb-4">
                            <div class="filter-label">
                                <div class="icon"><i class="mdi mdi-account text-success"></i></div>
                                Creator
                            </div>

                            <select id="creatorFilter" class="form-select filter-input">
                                <option value="all">All Creators</option>

                                @forelse($campaignUsers as $creator)
                                    <option value="{{ $creator->id }}">{{ $creator->name }}</option>
                                @empty
                                    <option value="all" disabled>No Creators Available in this campaign</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="mb-4">
                            <div class="filter-label">
                                <div class="icon"><i class="mdi mdi-calendar text-info"></i></div>
                                Launch Date Range
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" id="dateRangeStart" class="form-control mb-2 filter-input" placeholder="Start Date">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="dateRangeEnd" class="form-control mb-2 filter-input" placeholder="End Date">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="filter-label">
                                <div class="icon"><i class="mdi mdi-currency-usd text-warning"></i></div>
                                Budget Range
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="number" id="minBudget" class="form-control mb-2 filter-input" placeholder="Min Budget">
                                </div>
                                <div class="col-md-6">
                                    <input type="number" id="maxBudget" class="form-control mb-2 filter-input" placeholder="Max Budget">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer border-0 px-4 py-3 bg-white d-flex justify-content-between">
                        <button id="resetFilters" class="btn btn-sm btn-outline-secondary">
                            <i class="mdi mdi-refresh me-1"></i> Reset
                        </button>

                        <button type="button" id="applyFilters" class="btn btn-warning  px-4">
                            <i class="mdi mdi-filter-outline me-1"></i> APPLY FILTERS
                        </button>
                    </div>
                </div>
            </div>
        </div>

    <!-- add -->

    @php
        $nonCompletedDeliverables = $deliverables->filter(function($deliverable) {
            return $deliverable->status !== 'completed';
        });
        $completedDeliverables = $deliverables->filter(function($deliverable) {
            return $deliverable->status === 'completed';
        });
        $hasCompletedDeliverables = $completedDeliverables->count() > 0;
    @endphp

    @foreach ($nonCompletedDeliverables as $deliverable)

        <!-- Transactions -->
        <div class="col-lg-9" data-deliverable-id="{{ $deliverable->id }}" style="padding-right: 0px; display: none;">

            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2" ondblclick="enableDeliverableEdit(this, {{ $deliverable->id }})">{{ $deliverable->name }}</h5>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-dots-vertical mdi-24px"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
                                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                <a class="dropdown-item" href="javascript:void(0);">Share</a>
                                <a class="dropdown-item" href="javascript:void(0);">Update</a>
                                <a class="dropdown-item" href="javascript:void(0);" onclick="openDeliverableModel({{ $deliverable->id }})">Delete</a>
                            </div>
                        </div>
                    </div>
                    <p class="mt-3"><span class="fw-medium">Added By: {{ $deliverable->user->name ?? 'Unknown' }} </span></p>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-3 col-6">

                            <div class="d-flex align-items-center" onclick="window.CreatorsList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" style="cursor: pointer;">
                                <div class="avatar">
                                    <div class="avatar-initial bg-primary rounded shadow">
                                        <i class="mdi mdi-trending-up mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Creators</div>
                                    <h5 class="mb-0 creators-count">{{ count($deliverable->deliverableCreators) ?? 0 }}</h5>
                                </div>
                            </div>
                        </div>

                        

                        <!-- <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-success rounded shadow">
                                        <i class="mdi mdi-account-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Content Guidlines</div>
                                    <h5 class="mb-0">12.5k</h5>
                                </div>
                            </div>
                        </div> -->

                        <!-- Update the Content Guidelines div in the deliverable card -->
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center" onclick="window.GuidelinesList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" style="cursor: pointer;">
                                <div class="avatar">
                                    <div class="avatar-initial bg-success rounded shadow">
                                        <i class="mdi mdi-account-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Content Guidelines</div>
                                    <h5 class="mb-0">{{ count($deliverable->deliverableGuidelines) ?? 0 }}</h5>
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
                                    <div style="font-size: 10px;" class="small mb-1">Content Approvels</div>
                                    <h5 class="mb-0">0</h5>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-md-3 col-6">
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
                        </div> -->

                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center" onclick="window.BudgetingList.openModal({{ $deliverable->id }} , '{{ $deliverable->name }}', {{ $updatecampaign->id }})" style="cursor: pointer;">

                                <div class="avatar">
                                    <div class="avatar-initial bg-info rounded shadow">
                                        <i class="mdi mdi-currency-usd mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Budgeting</div>
                                    <h5 class="mb-0 budgeting-total" data-deliverable-id="{{ $deliverable->id }}">${{ number_format($deliverable->deliverableBudgets->sum('price'), 2) }}</h5>
                                </div>
                            </div>
                        </div>

                        
                    </div>



                </div>
               
                
                   
            </div>
              
            
        </div>

        <!-- Congratulations card -->
        <div class="col-md-12 col-lg-2" data-deliverable-id="{{ $deliverable->id }}" style="padding-left: 0px; box-shadow: 0px 0 0px rgba(0,0,0,0); border-left: 0px; display: none;">
            <div class="card launch-date-card">
                <div class="card-body">
                    <!-- <div class="d-flex align-items-center justify-content-between"> -->
                        <div class="avatar mb-4">
                            <div class="avatar-initial bg-primary rounded shadow rounded-circle">
                                <i class="mdi mdi-trending-up mdi-24px"></i>
                            </div>
                        </div>
                    <p class="pb-0">Launch Date</p>
                    <div class="d-flex align-items-center gap-2">
                        <span id="launchDateText1-{{ $deliverable->id }}" 
                              ondblclick="checkAndEnableLaunchDateEdit(this, {{ $deliverable->id }})" 
                              style="cursor: pointer; opacity: 1;"
                              class="text-muted">
                            {{ $deliverable->launch_date ? date('M d, Y', strtotime($deliverable->launch_date)) : 'Select Date' }}
                        </span>
                        <input type="text" 
                               id="launchDateInput1-{{ $deliverable->id }}" 
                               class="form-control form-control-sm" 
                               style="display: none;"
                               placeholder="YYYY-MM-DD">
                        <span id="selectedDate-{{ $deliverable->id }}" class="text-muted" style="display:none"></span>
                        <span id="dateError-{{ $deliverable->id }}" class="text-danger" style="display:none">Please select a date</span>
                    </div>
                </div>
            </div>
        </div>

        


        <!-- //#000000 -->

        <div data-deliverable-id1="{{ $deliverable->id }}">
    <div class="row">
        <div class="col-lg-9" data-deliverable-id="{{ $deliverable->id }}" style="padding-right: 0px;">
        <div class="card deliverable-card {{ (date('Y-m-d', strtotime($deliverable->launch_date)) < date('Y-m-d') || (date('Y-m-d', strtotime($deliverable->launch_date)) == date('Y-m-d') && date('H:i:s', strtotime($deliverable->launch_time)) < date('H:i:s'))) ? 'late-deliverable' : '' }}" data-deliverable-id="{{ $deliverable->id }}" data-launch-date="{{ $deliverable->launch_date }}">
            <div class="card">
                <div class="d-flex">
                    <!-- Left side with card header -->
                    <div class="flex-grow-1">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between position-relative">
                                <h5 class="card-title m-0 me-2" id="mainDeliverableName">{{ $deliverable->name }}</h5>
                                <input type="text" id="editDeliverableName" 
                                       class="form-control form-control-sm" 
                                       style="display:none; position: absolute; left: 0; top: 0; width: 200px;"
                                       placeholder="Enter deliverable name">
                            </div>
                            <p class="mt-3"><span class="fw-medium">Added By: {{ $deliverable->user->name ?? 'Unknown' }} </span></p>
                        </div>
                    </div>

                    <!-- Right side with launch date -->

                    





                    <div class="d-flex align-items-end me-5">

                            @if(date('Y-m-d', strtotime($deliverable->launch_date)) > date('Y-m-d') || (date('Y-m-d', strtotime($deliverable->launch_date)) == date('Y-m-d') && date('H:i:s', strtotime($deliverable->launch_time)) > date('H:i:s')))

                                <div class="me-3" style="text-align: center; width: 145px;">
                                    <div class="bg-primary rounded-circle py-2" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                        <i class="mdi mdi-trending-up text-white mdi-24px"></i>
                                    </div>
                                    <p class="pb-0 mt-3">Launch Date</p>
                                </div>

                            @else
                            <div class="me-3" style="text-align: center; width: 145px;">
                                <div class="bg-danger rounded-circle py-2" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <i class=" mdi mdi-clock-alert-outline text-white mdi-24px"></i>
                                </div>
                                <p class="pb-0 mt-3">Launch Date</p>
                            </div>
                            @endif

                            <div class="text-center mt-3 mb-3">

                            @if(date('Y-m-d', strtotime($deliverable->launch_date)) < date('Y-m-d') || (date('Y-m-d', strtotime($deliverable->launch_date)) == date('Y-m-d') && date('H:i:s', strtotime($deliverable->launch_time)) < date('H:i:s')))
                            <div class="status-badge late-badge">Late</div>

                            @endif


                            <p class="mb-0 text-muted small" id="launchTimeText-{{ $deliverable->id }}">{{ $deliverable->launch_time ? date('h:i A', strtotime($deliverable->launch_time)) : 'No Time' }}</p>

                                <h6 class="mb-1" id="launchDateText-{{ $deliverable->id }}">{{ $deliverable->launch_date ? date('M d, Y', strtotime($deliverable->launch_date)) : 'No Date' }}</h6>
                                <input type="text" 
                                    id="launchDateInput-{{ $deliverable->id }}" 
                                    class="form-control form-control-sm" 
                                    style="display: none;"
                                    placeholder="YYYY-MM-DD">
                                <span id="selectedDate-{{ $deliverable->id }}" class="text-muted" style="display:none"></span>
                                <span id="dateError-{{ $deliverable->id }}" class="text-danger" style="display:none">Please select a date</span>
                            </div>                       
                           
                            
                            <div class="dropdown position-absolute" style="top: 10px; right: 10px;">
                                <button class="btn btn-icon" type="button" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="openEditDeliverableModal({{ $deliverable->id }})">Edit</a>
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="openDeliverableModel({{ $deliverable->id }})">Delete</a>
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="changeDeliverableStatus({{ $deliverable->id }})">Mark as Completed</a>
                                </div>
                            </div>
                    </div>
             </div>
                <div class="card-body col-lg-12 deliverable-style">
                    <div class="row g-3 inactive-section">
                        <div class="col-md-3 col-6">
                             <div class="d-flex align-items-center"
                             data-icon-type="creators" onclick="window.CreatorsList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" style="cursor: pointer;">
                                    <div class="avatar">
                                        <div class="avatar-initial bg-primary rounded shadow">
                                            <i class="mdi mdi-trending-up mdi-24px deliverable-icon"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <div style="font-size: 10px;" class="small mb-1">Creators</div>
                                        <h5 class="mb-0 creators-count">{{ count($deliverable->deliverableCreators) ?? 0 }}</h5>
                                    </div>
                                </div>
                        </div>

                        <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center" 
                                    data-icon-type="guidelines"
                                    onclick="window.GuidelinesList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" 
                                    style="cursor: pointer;">
                                    <div class="avatar">
                                        <div class="avatar-initial bg-success rounded shadow">
                                            <!-- Add deliverable-icon class here -->
                                            <i class="mdi mdi-account-outline mdi-24px deliverable-icon"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <div style="font-size: 10px;" class="small mb-1">Content Guidelines</div>
                                        <h5 class="mb-0">{{ count($deliverable->deliverableGuidelines) ?? 0 }}</h5>
                                    </div>
                                </div>

                        </div>

                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center" 
                            data-icon-type="contentApprovals"
                            onclick="window.ContentApprovals.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }}, '{{ $deliverable->launch_date }}', '{{ $deliverable->launch_time }}')"
                            style="cursor: pointer;">
                                <div class="avatar">
                                    <div class="avatar-initial bg-warning rounded shadow">
                                        <i class="mdi mdi-cellphone-link mdi-24px deliverable-icon"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Content Approvals</div>
                                    <h5 class="mb-0">{{ count($deliverable->contentApprovals) ?? 0 }}</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center" 
                                data-icon-type="budgeting"
                                onclick="window.BudgetingList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" 
                                style="cursor: pointer;">
                                <div class="avatar">
                                    <div class="avatar-initial bg-info rounded shadow">
                                        <i class="mdi mdi-currency-usd mdi-24px deliverable-icon"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div style="font-size: 10px;" class="small mb-1">Budgeting</div>
                                    <h5 class="mb-0 budgeting-total" data-deliverable-id="{{ $deliverable->id }}">${{ number_format($deliverable->deliverableBudgets->sum('price'), 2) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

        <!-- //#000000 -->

        <!-- Include assign_user.blade.php for each deliverable -->
        <div id="assign-user-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.assign_user', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

        <!-- Include guidelines.blade.php for each deliverable -->
        <div id="guidelines-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.guidelines', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

        <!-- Include budget.blade.php for each deliverable -->
        <div id="budgeting-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.budgeting', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

        <!-- Include content_approval.blade.php for each deliverable -->
        <div id="content-approval-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.content_approval', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

    @endforeach



    @foreach ($completedDeliverables as $deliverable)
    <div data-deliverable-id1="{{ $deliverable->id }}">
        <div class="row">
            <div class="col-lg-9" data-deliverable-id="{{ $deliverable->id }}" style="padding-right: 0px;">
            <div class="card deliverable-card completed-deliverable" 
                data-deliverable-id="{{ $deliverable->id }}"
                data-launch-date="{{ $deliverable->launch_date }}"
                data-launch-time="{{ $deliverable->launch_time }}">
                <div class="card">
                    <div class="d-flex">
                        <!-- Left side with card header -->
                        <div class="flex-grow-1">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between position-relative">
                                    <h5 class="card-title m-0 me-2" id="mainDeliverableName">{{ $deliverable->name }}</h5>
                                    <input type="text" id="editDeliverableName" 
                                        class="form-control form-control-sm" 
                                        style="display:none; position: absolute; left: 0; top: 0; width: 200px;"
                                        placeholder="Enter deliverable name">
                                </div>
                                <p class="mt-3"><span class="fw-medium">Added By: {{ $deliverable->user->name ?? 'Unknown' }} </span></p>
                            </div>
                        </div>

                        <!-- Right side with launch date -->
                        <div class="d-flex align-items-end me-5">
                            <div class="me-3" style="text-align: center; width: 145px;">
                                <div class="bg-success rounded-circle py-2" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <i class="mdi mdi-check text-white mdi-24px"></i>
                                </div>
                                <p class="pb-0 mt-3">Launch Date</p>
                            </div>
                            
                            <div class="text-center mt-3 mb-3">
                                <div class="status-badge completed-badge">Completed</div>
                                <p class="mb-0 text-muted small" id="launchTimeText-{{ $deliverable->id }}">{{ $deliverable->launch_time ? date('h:i A', strtotime($deliverable->launch_time)) : 'No Time' }}</p>
                                <h6 class="mb-1" id="launchDateText-{{ $deliverable->id }}">{{ $deliverable->launch_date ? date('M d, Y', strtotime($deliverable->launch_date)) : 'No Date' }}</h6>
                                <input type="text"
                                    id="launchDateInput-{{ $deliverable->id }}" 
                                    class="form-control form-control-sm" 
                                    style="display: none;"
                                    placeholder="YYYY-MM-DD">
                                <span id="selectedDate-{{ $deliverable->id }}" class="text-muted" style="display:none"></span>
                                <span id="dateError-{{ $deliverable->id }}" class="text-danger" style="display:none">Please select a date</span>
                            </div>
                            
                            
                            <div class="dropdown position-absolute" style="top: 10px; right: 10px;">
                                <button class="btn btn-icon" type="button" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="openEditDeliverableModal({{ $deliverable->id }})">Edit</a>
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="openDeliverableModel({{ $deliverable->id }})">Delete</a>
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="changeDeliverableStatus({{ $deliverable->id }})">Mark as Pending</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body col-lg-12 deliverable-style">
                        <div class="row g-3 inactive-section">
                            <!-- Your existing card body content -->
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center"
                                data-icon-type="creators" onclick="window.CreatorsList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" style="cursor: pointer;">
                                        <div class="avatar">
                                            <div class="avatar-initial bg-primary rounded shadow">
                                                <i class="mdi mdi-trending-up mdi-24px deliverable-icon"></i>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <div style="font-size: 10px;" class="small mb-1">Creators</div>
                                            <h5 class="mb-0 creators-count">{{ count($deliverable->deliverableCreators) ?? 0 }}</h5>
                                        </div>
                                    </div>
                            </div>
                            <!-- Other card body sections -->
                            <div class="col-md-3 col-6">
                                    <div class="d-flex align-items-center" 
                                        data-icon-type="guidelines"
                                        onclick="window.GuidelinesList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" 
                                        style="cursor: pointer;">
                                        <div class="avatar">
                                            <div class="avatar-initial bg-success rounded shadow">
                                                <i class="mdi mdi-account-outline mdi-24px deliverable-icon"></i>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <div style="font-size: 10px;" class="small mb-1">Content Guidelines</div>
                                            <h5 class="mb-0">{{ count($deliverable->deliverableGuidelines) ?? 0 }}</h5>
                                        </div>
                                    </div>
                            </div>

                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center" 
                                data-icon-type="contentApprovals"
                                onclick="window.ContentApprovals.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }}, '{{ $deliverable->launch_date }}', '{{ $deliverable->launch_time }}')"
                                style="cursor: pointer;">
                                    <div class="avatar">
                                        <div class="avatar-initial bg-warning rounded shadow">
                                            <i class="mdi mdi-cellphone-link mdi-24px deliverable-icon"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <div style="font-size: 10px;" class="small mb-1">Content Approvals</div>
                                        <h5 class="mb-0">0</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center" 
                                    data-icon-type="budgeting"
                                    onclick="window.BudgetingList.openModal({{ $deliverable->id }}, '{{ $deliverable->name }}', {{ $updatecampaign->id }})" 
                                    style="cursor: pointer;">
                                    <div class="avatar">
                                        <div class="avatar-initial bg-info rounded shadow">
                                            <i class="mdi mdi-currency-usd mdi-24px deliverable-icon"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <div style="font-size: 10px;" class="small mb-1">Budgeting</div>
                                        <h5 class="mb-0 budgeting-total" data-deliverable-id="{{ $deliverable->id }}">${{ number_format($deliverable->deliverableBudgets->sum('price'), 2) }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>

        <div id="assign-user-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.assign_user', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

        <div id="guidelines-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.guidelines', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

        <div id="budgeting-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.budgeting', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

        <div id="content-approval-{{ $deliverable->id }}" style="display: none;" class="col-md-11">
            @include('content.campaigns_users.content_approval', ['deliverable' => $deliverable, 'updatecampaign' => $updatecampaign])
        </div>

    @endforeach


    @include('content.campaigns.deliverable-form')



    <!-- add for testing -->


    <div id="deliverable" style="display: none;">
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
                        <div class="d-flex align-items-center  gap-2">
                            <span id="launchDateText-new" class="text-muted">Select Date</span>
                            <input type="text" id="launchDateInput-new" class="form-control form-control-sm" style="display: none;" placeholder="YYYY-MM-DD">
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
                                    <div style="font-size: 10px;" class="small mb-1">Content Guidlines</div>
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
                                    <div style="font-size: 10px;" class="small mb-1">Content Approvels</div>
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

                <!-- Bottom section with icons in one row -->
                
            </div>
        </div>
    </div>
</div>

    <!-- end add for testing -->

    <!-- Modal -->

    <div class="modal fade" id="deliverableConfirmations" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Deliverable</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this deliverable?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteButton">Delete</button>
                </div>
            </div>
        </div>
    </div>

 
    <!-- modal for guidelines -->
    <div class="modal fade" id="deleteGuidelineModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Guideline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this guideline?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteGuidelineButton">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteCreatorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Creator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this creator?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="deleteCreator({{ $creator->id ?? 0 }}, {{ $updatecampaign->id ?? 0 }})" id="confirmDeleteCreatorButton">Delete</button>
                    </div>
            </div>
        </div>
    </div>
    <!-- modal for budget -->
    <div class="modal fade" id="deleteBudgetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Budget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this Budget?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBudgetButton">Delete</button>
                </div>
            </div>
        </div>
    </div>



    <!-- add en -->


        <!-- <div class="col-12">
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
                            @if ($updatecampaign->id)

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
                                                            action="{{ route('campaigns_users.destroy', [$campaignUser->id, $updatecampaign->id]) }}"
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
        </div> -->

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
            const isCheckedCreator = document.getElementById('check_favorite_creator');
            const isFavoriteCreator = document.getElementById('is_saved_creator');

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
                isCheckedCreator.checked = false;
                isFavoriteCreator.checked = false;
            } else if (action === 'edit' && user) {
                modalTitle.textContent = 'Edit Campaign User';
                form.action = `/campaigns-users/${user.id}`;
                formMethod.value = 'PUT';
                nameInput.value = user.name;
                emailInput.value = user.email;
                statusInput.value = user.status;
                profileImageInput.value = ''; // Reset file input for security
                isCheckedCreator.checked = user.is_favorite;
            }

            $('#campaignUserModal').modal('show');
        }

        function updateFavoriteValue(checkbox) {
            document.getElementById('hidden_favorite_creator').value = checkbox.checked ? 'true' : 'false';
        }
        function closeCampaignUserModal() {
            const modal = document.getElementById('campaignUserModal');
            
            document.getElementById('savedCreatorSelect').value = '';
            
            // Reset form fields
            document.getElementById('nameBasic').value = '';
            document.getElementById('emailBasic').value = '';
            document.getElementById('status').value = '';
            document.getElementById('selectedCreatorId').value = '';
            document.getElementById('is_saved_creator').value = 'false';
            document.getElementById('hidden_favorite_creator').value = 'false';

            document.getElementById('campaignUserFormNameError').classList.add('d-none');
            document.getElementById('campaignUserFormEmailError').classList.add('d-none');
            document.getElementById('campaignUserFormStatusError').classList.add('d-none');
            document.getElementById('campaignUserFormErrorAlert').style.display = 'none';

            document.getElementById('nameBasic').classList.remove('is-invalid');
            document.getElementById('emailBasic').classList.remove('is-invalid');
            document.getElementById('status').classList.remove('is-invalid');

            document.getElementById('check_favorite_creator').checked = false;
            
            document.getElementById('profile_image').value = '';
            const previewContainer = document.getElementById('profilePreviewContainer');
            if (previewContainer) {
                previewContainer.classList.add('d-none');
            }
            
            document.getElementById('creatorFormContainer').style.display = 'block';
            document.getElementById('favorite_creator_div').style.display = 'block';
            document.getElementById('clear_creator_div').style.display = 'none';
            
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) {
                bsModal.hide();
            }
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
        function enableEdit(element) {
            const parent = element.parentElement;
            const textSpan = parent.querySelector("#campaign-name-text");
            const inputField = parent.querySelector("#campaign-name-input");

            textSpan.style.display = "none";
            inputField.style.display = "block";
            inputField.focus();

            // Add event listener for 'Enter' key
            inputField.addEventListener("keydown", function(event) {
                if (event.key === "Enter") {
                    event.preventDefault(); // Prevent default form submission behavior
                    const campaignId = parent.getAttribute("data-id"); // Retrieve the campaign ID
                    saveCampaignName(inputField, campaignId);
                }
            });
        }


        function updateAllCreatorLists(userData, action = 'update') {
        // Update both modals with the latest data
        const creatorHtml = `
            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item"
                data-user-id="${userData.id}"
                data-creator-name="${userData.name.toLowerCase()}"
                data-creator-email="${userData.email.toLowerCase()}"
                style="cursor: pointer;">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">${userData.name}</h6>
                        <small class="text-muted">${userData.email}</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <a href="javascript:void(0);" class="dropdown-item waves-effect"
                    onclick="openModal('edit', { id: ${userData.id}, name: '${userData.name}', email: '${userData.email}', status: '${userData.status}' })">
                        <i class="menu-icon tf-icons mdi mdi-pencil fs-4"></i>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item waves-effect" 
                    onclick="openDeleteModal(${userData.id})">
                        <i class="menu-icon tf-icons mdi mdi-delete fs-4"></i>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item waves-effect"
                    onclick="addFavoriteCreator(${userData.id}, this, ${userData.campaign_id})">
                        <i class="menu-icon tf-icons mdi mdi-heart fs-4" id="heart-icon-${userData.id}" 
                        style="${userData.is_favorite ? 'color: red;' : ''}"></i>
                    </a>
                </div>
            </div>`;

        const creatorCheckboxHtml = `
            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item" 
                onclick="toggleCheckbox(this)"
                data-user-id="${userData.id}"
                data-creator-name="${userData.name.toLowerCase()}"
                data-creator-email="${userData.email.toLowerCase()}"
                style="cursor: pointer;">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">${userData.name}</h6>
                        <small class="text-muted">${userData.email}</small>
                    </div>
                </div>
                <input type="checkbox"
                    class="form-check-input add-creator-checkbox" 
                    data-creator-id="${userData.id}"
                    onclick="event.stopPropagation()">
            </div>`;

        // Update or remove from both modals based on action
        if (action === 'delete') {
            // Remove from both modals
            document.querySelectorAll(`[data-user-id="${userData.id}"]`).forEach(el => el.remove());
        } else {
            // Update in edit/delete/favorite modal
            const editModalList = document.getElementById('creatorsListGroupEditDeleteFavorite');
            const existingInEdit = editModalList?.querySelector(`[data-user-id="${userData.id}"]`);
            if (existingInEdit) {
                existingInEdit.outerHTML = creatorHtml;
            }

            // Update in creators list modal
            const creatorsList = document.getElementById('creatorsListGroup');
            const existingInList = creatorsList?.querySelector(`[data-user-id="${userData.id}"]`);
            if (existingInList) {
                existingInList.outerHTML = creatorCheckboxHtml;
            }
        }
    }


    function updateUserCount(increment = 0) {
        const userCountElement = document.querySelector('.card h4.mb-0');
        if (userCountElement) {
            const currentCount = parseInt(userCountElement.textContent);
            userCountElement.textContent = currentCount + increment;
        }
    }

    </script>

    <!-- for deliverable add -->

    <!-- for creators modal -->
    <script>

        function openCreatorsModal(deliverableId, deliverableName) {
            console.log("in open creators modal", deliverableId, deliverableName);
            const creatorsModal = document.getElementById('creatorsModal');
            if (creatorsModal) {
                console.log("in open creators modal 2", creatorsModal);
                creatorsModal.style.display = creatorsModal.style.display === 'block' ? 'none' : 'block';
                showCreators(deliverableId, deliverableName);
            }
        }

    </script>

    <script>
        // for launch date in deliverable form
        var launchDate = flatpickr('#launchDateInEdit', {});

        var launchDatePicker = flatpickr('#launchDateInEdit', {
                dateFormat: "Y-m-d",
                onChange: function(selectedDates, dateStr) {
                    if(!selectedDates || !selectedDates.length) {
                        document.getElementById("dateError").style.display = "block";
                        return;
                    }
                    
                    document.getElementById("launchDateInEdit").style.display = "none";
                    document.getElementById("selectedDate").style.display = "block";
                    document.getElementById("selectedDate").textContent = selectedDates[0].toLocaleDateString();
                    document.getElementById("dateError").style.display = "none";
                },
                onOpen: function() {
                    document.getElementById("dateError").style.display = "none";
                }
            });

            function showDate() {
                if (document.querySelector('#launchDateInEdit')._flatpickr) {
                    document.querySelector('#launchDateInEdit')._flatpickr.open();
                }
            }

    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#newDeliverableLaunchDate", {
                dateFormat: "Y-m-d",
                minDate: "today",
                enableTime: false,
                altInput: true,
                altFormat: "F j, Y",
                disableMobile: "true"
            });

            document.getElementById('addDeliverableModal').addEventListener('shown.bs.modal', function () {
                flatpickr("#newDeliverableLaunchDate", {
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    enableTime: false,
                    altInput: true,
                    altFormat: "F j, Y",
                    disableMobile: "true"
                });

                flatpickr("#newDeliverableLaunchTime", {
                    dateFormat: "H:i",
                    enableTime: true,
                    noCalendar: true,
                    altInput: true,
                    altFormat: "h:i K",
                    disableMobile: "true"
                });
            });
        });

    document.addEventListener('DOMContentLoaded', function () {
        const filterModal = document.getElementById('filterModal');
        const applyFiltersButton = document.getElementById('applyFilters');
        const resetFiltersButton = document.getElementById('resetFilters');
        const filterModalInstance = new bootstrap.Modal(filterModal);

        // Track active filters
        window.activeFilters = {
            status: 'all',
            creatorId: 'all',
            creatorName: '',
            startDate: '',
            endDate: '',
            minBudget: '',
            maxBudget: '',
            searchTerm: ''
        };

        // Focus management
        function moveFocusOutside() {
            document.activeElement.blur();
            setTimeout(() => {
                const filterButton = document.getElementById('filterButton');
                if (filterButton) filterButton.focus();
            }, 100);
        }

        filterModal.addEventListener('hidden.bs.modal', moveFocusOutside);

        applyFiltersButton.addEventListener('click', () => {
            
            if (window.CreatorsList) {
                window.CreatorsList.closeAllSliders();
            }
            if (window.GuidelinesList) {
                window.GuidelinesList.closeAllSliders();
            }
            if (window.BudgetingList) {
                window.BudgetingList.closeAllSliders();
            }
            if (window.ContentApprovals) {
                window.ContentApprovals.closeAllSliders();
            }

            // Update active filters
            activeFilters.status = document.getElementById('deliverableStatus').value;
            activeFilters.creatorId = document.getElementById('creatorFilter').value;
            activeFilters.startDate = document.getElementById('dateRangeStart').value;
            activeFilters.endDate = document.getElementById('dateRangeEnd').value;
            activeFilters.minBudget = document.getElementById('minBudget').value;
            activeFilters.maxBudget = document.getElementById('maxBudget').value;

            const creatorSelect = document.getElementById('creatorFilter');
            activeFilters.creatorName = creatorSelect.options[creatorSelect.selectedIndex].text;

            applyAllFilters();
            filterModalInstance.hide();
        });

        filterModal.querySelectorAll('.btn-close, .btn-secondary').forEach(button => {
            button.addEventListener('click', moveFocusOutside);
        });

        if (typeof M !== 'undefined' && M.Datepicker) {
            const setupDatepicker = (elementId) => {
                const el = document.getElementById(elementId);
                if (!el) return;
                M.Datepicker.init(el, {
                    format: 'yyyy-mm-dd',
                    autoClose: true,
                    onSelect: (date) => {
                        el.value = date.toISOString().slice(0, 10);
                    }
                });
            };

            setupDatepicker('dateRangeStart');
            setupDatepicker('dateRangeEnd');
        }

        // Combined function to apply all filters
        function applyAllFilters() {

            const deliverableCards = document.querySelectorAll('[data-deliverable-id1]');
            let visibleCount = 0;

            deliverableCards.forEach(container => {
                let showCard = true;
                const card = container.querySelector('.deliverable-card');
                if (!card) return;

                // Status filter
                if (activeFilters.status !== 'all') {
                    if (activeFilters.status === 'completed' && !card.classList.contains('completed-deliverable')) {
                        showCard = false;
                    } else if (activeFilters.status === 'pending' &&
                        (card.classList.contains('completed-deliverable') || card.classList.contains('late-deliverable'))) {
                        showCard = false;
                    } else if (activeFilters.status === 'late' && !card.classList.contains('late-deliverable')) {
                        showCard = false;
                    }
                }

                // Date filter
                if (showCard && (activeFilters.startDate || activeFilters.endDate)) {
                    const launchDate = card.getAttribute('data-launch-date');
                    if (launchDate) {
                        if (activeFilters.startDate && launchDate < activeFilters.startDate) showCard = false;
                        if (activeFilters.endDate && launchDate > activeFilters.endDate) showCard = false;
                    }
                }

                // Creator filter
                if (showCard && activeFilters.creatorId !== 'all') {
                    const creatorIdsString = document.querySelector(
                        `#creatorsModal-${card.getAttribute('data-deliverable-id')}`
                    )?.getAttribute('data-creator-ids');
                    const creatorIds = creatorIdsString ? creatorIdsString.split(',').map(id => id.trim()) : [];
                    if (!creatorIds.includes(activeFilters.creatorId)) showCard = false;
                }

                // Budget filter
                if (showCard && (activeFilters.minBudget || activeFilters.maxBudget)) {
                    const deliverableId = card.getAttribute('data-deliverable-id');
                    const budgetElement = document.querySelector(`.budgeting-total[data-deliverable-id="${deliverableId}"]`);

                    if (budgetElement) {
                        const budgetText = budgetElement.textContent;
                        const budget = parseFloat(budgetText.replace('$', '').replace(/,/g, ''));
                        if (activeFilters.minBudget && budget < parseFloat(activeFilters.minBudget)) showCard = false;
                        if (activeFilters.maxBudget && budget > parseFloat(activeFilters.maxBudget)) showCard = false;
                    }
                }

                // Search term filter
                if (showCard && activeFilters.searchTerm) {
                    const nameElement = card.querySelector('h5.card-title');
                    if (nameElement) {
                        const name = nameElement.textContent.toLowerCase();
                        if (!name.includes(activeFilters.searchTerm)) {
                            showCard = false;
                        }
                    } else {
                        showCard = false;
                    }
                }

                container.style.display = showCard ? 'block' : 'none';
                if (showCard) visibleCount++;
            });

            renderActiveFilterBadges();

            updateNoResultsForDeliverableMessage(visibleCount);
        }

        window.applyAllFilters = applyAllFilters;

        function updateNoResultsForDeliverableMessage(visibleCount) {
            const existingNoResultsRow = document.querySelector('.no-results-row');
            if (existingNoResultsRow) {
                existingNoResultsRow.remove();
            }
            
            if (visibleCount === 0) {
                createNoResultsRow();
            }
        }

        // for no results row
        function createNoResultsRow() {
            const noResultsRow = document.createElement('div');
            noResultsRow.className = 'row no-results-row';
            noResultsRow.innerHTML = `
                <div class="col-12 text-center my-5">
                    <div class="avatar avatar-lg mb-3 mx-auto">
                        <div class="avatar-initial bg-label-secondary rounded-circle">
                            <i class="mdi mdi-magnify mdi-36px"></i>
                        </div>
                    </div>
                    <h5>No deliverables found</h5>
                    <p class="mb-0">Try adjusting your search term or filters</p>
                    <button class="btn btn-outline-secondary btn-sm mt-3" onclick="clearAllFilters()">Clear All Filters</button>
                </div>
            `;
            
            const target = document.querySelector('.row .mt-') || document.querySelector('.row');
            if (target) {
                target.closest('.row').parentNode.appendChild(noResultsRow);
            }
            
            return noResultsRow;
        }

        // Reset filters
        function resetFilters() {
            const searchInput = document.getElementById('searchDeliverable');
            const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';

            activeFilters = {
                status: 'all',
                creatorId: 'all',
                creatorName: '',
                startDate: '',
                endDate: '',
                minBudget: '',
                maxBudget: '',
                searchTerm: searchTerm
            };

            // Reset form values
            document.getElementById('deliverableStatus').value = 'all';
            document.getElementById('creatorFilter').value = 'all';
            document.getElementById('dateRangeStart').value = '';
            document.getElementById('dateRangeEnd').value = '';
            document.getElementById('minBudget').value = '';
            document.getElementById('maxBudget').value = '';

            // Apply the updated filters
            applyAllFilters();

            // Close modal if open
            const filterModalElement = document.getElementById('filterModal');
            const filterModalInstance = bootstrap.Modal.getInstance(filterModalElement);
            if (filterModalInstance) {
                filterModalInstance.hide();
            }

            renderActiveFilterBadges();
        }

        // for use global reset filters
        window.resetFilters = resetFilters;

        if (resetFiltersButton) {
            resetFiltersButton.addEventListener('click', resetFilters);
        }

        const searchInput = document.getElementById('searchDeliverable');
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function(e) {
                activeFilters.searchTerm = e.target.value.toLowerCase().trim();
                
                const clearSearchInput = document.querySelector('.clear-deliverable-search-input');
                if (clearSearchInput) {
                    clearSearchInput.style.display = activeFilters.searchTerm !== '' ? 'block' : 'none';
                }
                
                applyAllFilters();
            }, 300));
        }

    });

    // for clear deliverable search input
    function clearDeliverableSearchInput() {
        const searchInput = document.getElementById('searchDeliverable');
        if (searchInput) {
            searchInput.value = '';
                    window.applyAllFilters = applyAllFilters;

            const clearSearchInput = document.querySelector('.clear-deliverable-search-input');
            if (clearSearchInput) {
                clearSearchInput.style.display = 'none';
            }
            
            // Update the global activeFilters object
            if (window.activeFilters) {
                window.activeFilters.searchTerm = '';
            }
            
            // Re-apply all filters without the search term
            if (typeof applyAllFilters === 'function') {
                applyAllFilters();
            } else {
                // Fallback if the function isn't accessible
                const deliverableItems = document.querySelectorAll('[data-deliverable-id1]');
                deliverableItems.forEach(item => {
                    item.style.display = 'block';
                });
            }
        }
    }

    function clearAllFilters() {
        // Reset search input
        clearDeliverableSearchInput();
        
        // Reset other filters
        const resetFiltersButton = document.getElementById('resetFilters');

        if (resetFiltersButton && typeof resetFilters === 'function') {
            resetFilters();
        }
    }

    // for render active filter badges
    function renderActiveFilterBadges() {
        const container = document.getElementById('activeFiltersContainer');
        container.innerHTML = '';

        const filters = window.activeFilters;

        const createBadge = (label, key) => {

            console.log("in create badge", label, key);
            const badge = document.createElement('span');
            badge.className = 'badge text-white d-flex align-items-center gap-1 px-2 py-1 active-filter-badge';
            badge.innerHTML = `
                ${label}
                <button type="button" class="btn-close btn-close-white btn-sm ms-1" aria-label="Remove" data-key="${key}"></button>
            `;
            container.appendChild(badge);
        };

        if (filters.status !== 'all') createBadge(`Status: ${filters.status}`, 'status');
        if (filters.creatorId !== 'all') createBadge(`Creator: ${filters.creatorName}`, 'creatorId');
        if (filters.startDate) createBadge(`From: ${filters.startDate}`, 'startDate');
        if (filters.endDate) createBadge(`To: ${filters.endDate}`, 'endDate');
        if (filters.minBudget) createBadge(`Min Budget: $${filters.minBudget}`, 'minBudget');
        if (filters.maxBudget) createBadge(`Max Budget: $${filters.maxBudget}`, 'maxBudget');
        if (filters.searchTerm) createBadge(`Search: ${filters.searchTerm}`, 'searchTerm');

        container.querySelectorAll('button[data-key]').forEach(btn => {
            btn.addEventListener('click', function () {
                const key = this.getAttribute('data-key');
                if (key in filters) {
                    // Reset the value
                    if (key === 'status' || key === 'creatorId') {
                        filters[key] = 'all';
                        document.getElementById(key === 'status' ? 'deliverableStatus' : 'creatorFilter').value = 'all';
                    } else if (key === 'searchTerm') {
                        filters[key] = '';
                        const input = document.getElementById('searchDeliverable');
                        if (input) input.value = '';
                        const clearBtn = document.querySelector('.clear-deliverable-search-input');
                        if (clearBtn) clearBtn.style.display = 'none';
                    } else {
                        filters[key] = '';
                        const fieldMap = {
                            startDate: 'dateRangeStart',
                            endDate: 'dateRangeEnd',
                            minBudget: 'minBudget',
                            maxBudget: 'maxBudget'
                        };
                        const field = document.getElementById(fieldMap[key]);
                        if (field) field.value = '';
                    }
                    applyAllFilters();
                }
            });
        });
    }

</script>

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

        function enableAddDeliverable1(element) {

            const parent = element.parentElement;
            const inputField = parent.querySelector("#addDeliverableInput");
            
            if (!inputField) return;
            
            // Store original text and hide the title
            element.dataset.original = element.textContent.trim();
            element.style.visibility = "hidden";
            
            // Show and setup input field
            inputField.style.display = "block";
            inputField.value = element.textContent.trim() === "Add Deliverable Name" ? "" : element.textContent.trim();
            inputField.focus();

            // Remove any existing event listeners
            inputField.removeEventListener("keydown", handleEnterKey);
            inputField.removeEventListener("blur", handleBlur);
            
            // Add event listeners
            inputField.addEventListener("keydown", handleEnterKey);
            inputField.addEventListener("blur", handleBlur);
        }



        function enableAddDeliverable1(element) {
            if (isSubmitting) return;

            console.log("in enable add deliverable 1", element);
            const parent = element.parentElement;
            const inputField = parent.querySelector("#addDeliverableInput");
            
            if (!inputField) return;
            
            // Reset title and input field
            element.textContent = "Add Deliverable Name";
            inputField.value = "";
            inputField.placeholder = "Enter deliverable name";
            
            // Hide title and show input
            element.style.visibility = "hidden";
            inputField.style.display = "block";
            inputField.focus();

            // Add event listeners
            inputField.removeEventListener("keydown", handleEnterKey);
            inputField.addEventListener("blur", handleBlur);
            
            inputField.addEventListener("keydown", handleEnterKey);
            inputField.addEventListener("blur", handleBlur);
        }


        function enableAddDeliverable(element) {
            console.log("in enable add deliverable", isSubmitting);
            if (isSubmitting) return;
            console.log("in enable add deliverable 2", isSubmitting);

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

        let isSubmitting = false;
        function handleEnterKey(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                const inputField = event.target;

                isSubmitting = true;
                
                inputField.disabled = true;
                
                saveDeliverableName(inputField)
                    // .finally(() => {
                    //     isSubmitting = false;
                    // });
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

        async function saveDeliverableName() {
            const errorAlert = document.getElementById('errorAlert');
            errorAlert.style.display = 'none';

            const deliverableName = document.getElementById('newDeliverableName').value.trim();
            const deliverableNameInput = document.getElementById('newDeliverableName');
            const launchDateInput = document.getElementById('datePicker');
            const launchTimeInput = document.getElementById('timePicker');

            const launchDate = launchDateInput.value;
            const launchTime = launchTimeInput.value;

            const campaignId = document.querySelector('input[name="campaign_id"]')?.value;

            const saveBtn = document.getElementById('saveDeliverableBtn');
            
            // Clear previous error states
            deliverableNameInput.classList.remove('is-invalid');
            document.getElementById('newDeliverableNameError').classList.add('d-none');
            document.getElementById('dateError').classList.add('d-none');
            document.getElementById('timeError').classList.add('d-none');

            let finalDeliverableName = deliverableName;

            try {
                if(!deliverableName){
                    const inputField = document.getElementById("addDeliverableInput");
                    if(!inputField) {
                        console.error("Could not find deliverable input field");
                        return;
                    }

                    finalDeliverableName = inputField.value.trim();
                }

                let hasError = false;

                if (!finalDeliverableName) {
                    deliverableNameInput.classList.add('is-invalid');
                    document.getElementById('newDeliverableNameError').classList.remove('d-none');
                    hasError = true;
                }

                if (!launchDate) {
                    launchDateInput.classList.add('is-invalid');
                    document.getElementById('dateError').classList.remove('d-none');
                    hasError = true;
                }

                if (!launchTime) {
                    launchTimeInput.classList.add('is-invalid');
                    document.getElementById('timeError').classList.remove('d-none');
                    hasError = true;
                }

                if (hasError) {
                    return;
                }

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding Deliverable...';

                const response = await fetch('/deliverables/create', {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    },
                    body: JSON.stringify({
                        deliverable_name: finalDeliverableName,
                        launch_date: launchDate,
                        launch_time: launchTime,
                        campaign_id: campaignId
                    })
                });

                const data = await response.json();

                if (data.success && data.deliverable) {
                    // Update UI with returned data
                    const deliverable = data.deliverable;
                    console.log("Created deliverable:", deliverable);
                    
                    // Reset form
                    const inputField = document.getElementById('newDeliverableName');
                    inputField.value = '';
                    inputField.placeholder = "Enter deliverable name";


                    const modal = bootstrap.Modal.getInstance(document.getElementById('addDeliverableModal'));
                    if (modal) {
                        modal.hide();
                    }

                    const deliverableDiv = document.getElementById("deliverable");
                        if (deliverableDiv) {
                            deliverableDiv.style.display = "none";
                        }

                    console.log("in save deliverable name 2", campaignId);
                    // Refresh deliverables list
                    window.location.reload();
                    
                } else {
                    throw new Error(data.message || "Failed to create deliverable");
                }
            } catch (error) {
                console.error("Error creating deliverable:", error);
                errorAlert.textContent = error.message || "Error creating deliverable";
                errorAlert.style.display = 'block';
            } finally {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save';
            }
        }

        function closeDeliverableModal() {
            const modal = bootstrap.Modal.getInstance(document.getElementById('addDeliverableModal'));
            const inputField = document.getElementById('newDeliverableName');
            const launchDateInput = document.getElementById('datePicker');
            const launchTimeInput = document.getElementById('timePicker');
            const newDeliverableNameError = document.getElementById('newDeliverableNameError');
            const dateError = document.getElementById('dateError');
            const timeError = document.getElementById('timeError');

            [newDeliverableNameError, dateError, timeError].forEach(error => {
                if(error) {
                    error.classList.add('d-none');
                }
            });

            if (modal) {
                modal.hide();
            }

            if(inputField) {
                inputField.value = "";
                inputField.classList.remove('is-invalid');
            }

            if(launchDateInput) {
                launchDateInput.value = "";
                launchDateInput.classList.remove('is-invalid');
            }

            if(launchTimeInput) {
                launchTimeInput.value = "";
                launchTimeInput.classList.remove('is-invalid');
            }

        }

        function updateDeliverableStats(deliverableId, stats) {
            if (stats.guidelinesCount !== undefined) {
                const guidelinesCountElement = document.querySelector(`#guidelinesCount-${deliverableId}`);
                if (guidelinesCountElement) {
                    guidelinesCountElement.textContent = stats.guidelinesCount;
                }
            }
        }

        function fetchLatestDeliverables1(campaignId) {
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
                    console.log("in fetch latest deliverables 2", data.deliverables);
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
                        transactionCard.className = 'col-lg-11';
                        transactionCard.setAttribute('data-deliverable-id', deliverable.id);
                        
                        const statsCard = document.createElement('div');
                        statsCard.className = 'col-md-12 col-lg-2';
                        statsCard.setAttribute('data-deliverable-id', deliverable.id);

                        const creatorCount = deliverable.deliverableCreators ? deliverable.deliverableCreators.length : 0;

                        const guidelinesCount = deliverable.deliverableGuidelines ? deliverable.deliverableGuidelines.length : 0;
                        const budgetCount = deliverable.deliverableBudgets ? deliverable.deliverableBudgets.reduce((sum, budget) => sum + parseFloat(budget.price), 0).toFixed(2) : '0.00';


                        transactionCard.innerHTML = `
                        <div class="card">
                            <div class="d-flex">
                                <!-- Left side with card header -->
                                <div class="flex-grow-1">
                                    <div class="card-header">
                                        <div class="d-flex align-items-center justify-content-between position-relative">
                                            <h5 class="card-title m-0 me-2" ondblclick="enableDeliverableEdit(this, ${deliverable.id})">${deliverable.name}</h5>
                                            <input type="text" id="addDeliverableInput" 
                                                class="form-control form-control-sm" 
                                                style="display:none; position: absolute; left: 0; top: 0; width: 200px;"
                                                placeholder="Enter deliverable name">
                                        </div>
                                        <p class="mt-3"><span class="fw-medium">Added By: ${deliverable.user_name}</span></p>
                                    </div>
                                </div>

                                <!-- Right side with launch date -->
                                <div class="p-3 position-relative d-flex flex-column" style="min-width: 250px;">
                                    <!-- Add dropdown menu here -->
                                    <div class="dropdown position-absolute" style="top: 15px; right: 15px;">
                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                            <i class="mdi mdi-dots-vertical mdi-24px"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                                            <a class="dropdown-item" href="javascript:void(0);">Share</a>
                                            <a class="dropdown-item" href="javascript:void(0);">Update</a>
                                            <a class="dropdown-item" href="javascript:void(0);" onclick="openDeliverableModel(${deliverable.id})">Delete</a>
                                        </div>
                                    </div>
                                    
                                    <div class="avatar mb-4">
                                        <div class="avatar-initial bg-primary rounded shadow rounded-circle">
                                            <i class="mdi mdi-trending-up mdi-24px"></i>
                                        </div>
                                    </div>
                                    <p class="pb-0">Launch Date</p>
                                    <div class="d-flex align-items-center gap-2">
                                        <span id="launchDateText-${deliverable.id}" 
                                            ondblclick="checkAndEnableLaunchDateEdit(this, ${deliverable.id})" 
                                            style="cursor: pointer; opacity: 1;"
                                            class="text-muted">
                                            ${deliverable.launch_date ? new Date(deliverable.launch_date).toLocaleDateString('en-US', {
                                                month: 'short',
                                                day: 'numeric',
                                                year: 'numeric'
                                            }) : 'Select Date'}
                                        </span>
                                        <input type="text" 
                                            id="launchDateInput-${deliverable.id}" 
                                            class="form-control form-control-sm" 
                                            style="display: none;"
                                            placeholder="YYYY-MM-DD">
                                        <span id="selectedDate-${deliverable.id}" class="text-muted" style="display:none"></span>
                                        <span id="dateError-${deliverable.id}" class="text-danger" style="display:none">Please select a date</span>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body col-lg-11">
                                <div class="row g-3">
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center" onclick="window.CreatorsList.openModal(${deliverable.id}, '${deliverable.name}', ${campaignId})">
                                            <div class="avatar">
                                                <div class="avatar-initial bg-primary rounded shadow">
                                                    <i class="mdi mdi-trending-up mdi-24px"></i>
                                                </div>
                                            </div>
                                            <div class="ms-3">
                                                <div style="font-size: 10px;" class="small mb-1">Creators</div>
                                                <h5 class="mb-0" id="creatorsCount-${deliverable.id}">${creatorCount}</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center" onclick="window.GuidelinesList.openModal(${deliverable.id}, '${deliverable.name}', ${campaignId})">
                                            <div class="avatar">
                                                <div class="avatar-initial bg-success rounded shadow">
                                                    <i class="mdi mdi-account-outline mdi-24px"></i>
                                                </div>
                                            </div>
                                            <div class="ms-3">
                                                <div style="font-size: 10px;" class="small mb-1">Content Guidelines</div>
                                                <h5 class="mb-0" id="guidelinesCount-${deliverable.id}">${guidelinesCount}</h5>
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
                                    <div class="col-md-3 col-6" onclick="window.BudgetingList.openModal(${deliverable.id}, '${deliverable.name}', ${campaignId})">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar">
                                                <div class="avatar-initial bg-info rounded shadow">
                                                    <i class="mdi mdi-currency-usd mdi-24px"></i>
                                                </div>
                                            </div>
                                            <div class="ms-3">
                                                <div style="font-size: 10px;" class="small mb-1">Budgeting</div>
                                                <h5 class="mb-0" id="budgetCount-${deliverable.id}">$${budgetCount}</h5>
                                            </div>
                                        </div>
                                    </div>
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

        function openEditDeliverableModal(deliverableId) {
            const modalElement = document.getElementById("editDeliverableModal");
            if (!modalElement) {
                console.error("Modal element not found!");
                return;
            }

            const deliverableCard = document.querySelector(`[data-deliverable-id1="${deliverableId}"]`);
            if (!deliverableCard) {
                console.error("Deliverable card not found!");
                return;
            }

            try {
                const deliverableName = deliverableCard.querySelector('#mainDeliverableName').textContent.trim();
                const launchDateText = deliverableCard.querySelector(`#launchDateText-${deliverableId}`).textContent.trim();
                const launchTimeText = deliverableCard.querySelector(`#launchTimeText-${deliverableId}`).textContent.trim();
                console.log("deliverableId", deliverableId);

                const nameInput = modalElement.querySelector('#editDeliverableName');
                const launchDateInput = modalElement.querySelector('#editDeliverableLaunchDate');
                const launchTimeInput = modalElement.querySelector('#editDeliverableLaunchTime');

                console.log("launchDateInput", launchDateInput);
                const hiddenInput = modalElement.querySelector('#deliverableId');

                // Set the value of the hidden input field
                if (hiddenInput) {
                    hiddenInput.value = deliverableId;
                }

                if (nameInput) {
                    nameInput.value = deliverableName;
                }

                if (launchDateInput && M && M.Datepicker) {
                    const dateInstance = M.Datepicker.getInstance(launchDateInput);
                    if (dateInstance) {
                        dateInstance.destroy();
                    }
                }

                if (launchTimeInput && M && M.Timepicker) {
                    const timeInstance = M.Timepicker.getInstance(launchTimeInput);
                    if (timeInstance) {
                        timeInstance.destroy();
                    }
                }

                // Parse existing date and time values
                let existingDate = null;
                if (launchDateText !== 'Select Date' && launchDateText !== 'No Date') {
                    try {
                        const dateParts = launchDateText.split(' ');
                        const monthMap = {
                            'Jan': 0, 'Feb': 1, 'Mar': 2, 'Apr': 3, 'May': 4, 'Jun': 5,
                            'Jul': 6, 'Aug': 7, 'Sep': 8, 'Oct': 9, 'Nov': 10, 'Dec': 11
                        };
                        
                        const month = monthMap[dateParts[0]];
                        const day = parseInt(dateParts[1].replace(',', ''));
                        const year = parseInt(dateParts[2]);
                        
                        if (!isNaN(month) && !isNaN(day) && !isNaN(year)) {
                            existingDate = new Date(year, month, day);
                            if (!isNaN(existingDate.getTime())) {
                                const formattedDate = existingDate.toISOString().split('T')[0];
                                launchDateInput.value = formattedDate;
                            }
                        }
                    } catch (dateError) {
                        console.error("Error parsing date:", dateError);
                    }
                }

                // Parse existing time
                let existingTime = null;
                if (launchTimeText !== 'No Time') {
                    try {
                        const timeRegex = /(\d+):(\d+)\s*(AM|PM)?/i;
                        const timeMatch = launchTimeText.match(timeRegex);
                        
                        if (timeMatch) {
                            let hours = parseInt(timeMatch[1]);
                            const minutes = timeMatch[2];
                            const ampm = timeMatch[3]?.toUpperCase();
                            
                            if (ampm) {
                                if (ampm === 'PM' && hours < 12) hours += 12;
                                if (ampm === 'AM' && hours === 12) hours = 0;
                            }
                            
                            existingTime = `${hours.toString().padStart(2, '0')}:${minutes}`;
                            launchTimeInput.value = existingTime;
                        }
                    } catch (timeError) {
                        console.error("Error parsing time:", timeError);
                    }
                }

                // Connect date and time pickers
                if (launchDateInput && launchTimeInput) {
                    launchDateInput.setAttribute('data-timepicker', '#' + launchTimeInput.id);
                }

                launchDateInput.classList.add('datepicker');
                launchTimeInput.classList.add('timepicker');

                // Initialize Materialize pickers after setting values
                setTimeout(() => {
                    if (typeof M !== 'undefined') {
                        if (launchDateInput) {
                            const datePickerInstance = M.Datepicker.init(launchDateInput, {
                                format: 'yyyy-mm-dd',
                                autoClose: true,
                                showClearBtn: true,
                                minDate: new Date(),
                                defaultDate: existingDate,
                                setDefaultDate: existingDate !== null,
                                onSelect: function(date) {
                                    const formattedDate = date.toISOString().split('T')[0];
                                    launchDateInput.value = formattedDate;
                                },
                            });
                            
                            if (existingDate) {
                                const yyyy = existingDate.getFullYear();
                                const mm = String(existingDate.getMonth() + 1).padStart(2, '0');
                                const dd = String(existingDate.getDate()).padStart(2, '0');
                                launchDateInput.value = `${yyyy}-${mm}-${dd}`;
                            }
                        }
                        
                        if (launchTimeInput) {
                            const timePickerInstance = M.Timepicker.init(launchTimeInput, {
                                twelveHour: true,
                                vibrate: true,
                                autoClose: true,
                                showClearBtn: true,
                                container: 'body',
                                defaultTime: existingTime || '12:00',
                                onSelect: function(hour, minute) {
                                    const formattedTime = `${hour}:${minute}`;
                                    launchTimeInput.value = formattedTime;
                                }
                            });
                        }
                    }
                }, 100);

                modalElement.dataset.deliverableId = deliverableId;

                const modalInstance = new bootstrap.Modal(modalElement);
                modalInstance.show();

            } catch (error) {
                console.error("Error in openEditDeliverableModal:", error);
            }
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
                        window.location.reload();
                        // fetchLatestDeliverables(campaignId);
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

    <!-- for deliverable edit -->
    <script>
        function enableDeliverableEdit(element, deliverableId) {
            const parent = element.parentElement;
            
            // Create input if it doesn't exist
            let inputField = parent.querySelector(".edit-deliverable-input");
            if (!inputField) {
                inputField = document.createElement("input");
                inputField.type = "text";
                inputField.className = "form-control form-control-sm edit-deliverable-input";
                inputField.style.position = "absolute";
                inputField.style.left = "0";
                inputField.style.top = "0";
                inputField.style.width = "200px";
                parent.style.position = "relative";
                parent.appendChild(inputField);
            }
            
            // Store original text and deliverable ID
            element.dataset.original = element.textContent.trim();
            inputField.dataset.deliverableId = deliverableId;
            
            // Show input and hide title
            element.style.visibility = "hidden";
            inputField.style.display = "block";
            inputField.value = element.textContent.trim();
            inputField.focus();

            // Add event listeners
            inputField.removeEventListener("keydown", handleDeliverableEditKey);
            inputField.removeEventListener("blur", handleDeliverableEditBlur);
            
            inputField.addEventListener("keydown", handleDeliverableEditKey);
            inputField.addEventListener("blur", handleDeliverableEditBlur);
        }

        function handleDeliverableEditKey(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                saveDeliverableEdit(event.target);
            } else if (event.key === "Escape") {
                cancelDeliverableEdit(event.target);
            }
        }

        function handleDeliverableEditBlur(event) {
            // Small delay to allow for Enter key processing
            setTimeout(() => {
                if (document.activeElement !== event.target) {
                    saveDeliverableEdit(event.target);
                }
            }, 100);
        }

        function fillCreatorForm(selectElement) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const creatorId = selectElement.value;
            
            document.getElementById('selectedCreatorId').value = creatorId;
            
            document.getElementById('is_saved_creator').value = 'true';
            
            const creatorFormContainer = document.getElementById('creatorFormContainer');
            creatorFormContainer.style.display = 'none';
            
            const favorite_creator_div = document.getElementById('favorite_creator_div');
            const clear_creator_div = document.getElementById('clear_creator_div');
            favorite_creator_div.style.display = 'none';
            clear_creator_div.style.display = 'block';
        }

        function clearCreatorForm() {
            document.getElementById('savedCreatorSelect').value = '';
            
            document.getElementById('creatorFormContainer').style.display = 'block';
            
            document.getElementById('nameBasic').value = '';
            document.getElementById('emailBasic').value = '';
            document.getElementById('status').value = '';
            document.getElementById('selectedCreatorId').value = '';
            
            document.getElementById('is_saved_creator').value = 'false';
            
            document.getElementById('favorite_creator_div').style.display = 'block';
            document.getElementById('clear_creator_div').style.display = 'none';
        }

        function saveDeliverableEdit() {
            const modal = document.getElementById("editDeliverableModal");

            const nameInput = modal.querySelector('#editDeliverableName');
            const dateInput = modal.querySelector('#editDeliverableLaunchDate');
            const timeInput = modal.querySelector('#editDeliverableLaunchTime');
            const deliverableId = modal.querySelector('#deliverableId').value;

            const nameError = modal.querySelector('#editDeliverableNameError');
            const dateError = modal.querySelector('#editDeliverableDateError');
            const timeError = modal.querySelector('#editDeliverableTimeError');
            const errorAlert = modal.querySelector('#errorAlert');
            const saveBtn = document.getElementById('saveEditDeliverableBtn');

            [nameError, dateError, timeError].forEach(err => {
                err.classList.add('d-none');
            });
            errorAlert.style.display = 'none';
            errorAlert.textContent = '';

            let hasError = false;

            if (!nameInput.value.trim()) {
                nameError.classList.remove('d-none');
                hasError = true;
            }
            if (!dateInput.value.trim()) {
                dateError.classList.remove('d-none');
                hasError = true;
            }
            if (!timeInput.value.trim()) {
                timeError.classList.remove('d-none');
                hasError = true;
            }

            if (hasError) return;

            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Updating Deliverable...';

            fetch(`/deliverables/update`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                },
                body: JSON.stringify({
                    id: deliverableId,
                    name: nameInput.value.trim(),
                    launch_date: dateInput.value.trim(),
                    launch_time: timeInput.value.trim()
                })
            })
            .then(response => response.json())
            .then(data => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save';

                if (data.success) {
                    const campaignId = document.querySelector('input[name="campaign_id"]')?.value;
                    updateUpcomingDashboard(campaignId);
                    window.location.reload();

                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                } else {
                    errorAlert.textContent = data.message || "Failed to update deliverable.";
                    errorAlert.style.display = 'block';
                }
            })
            .catch(error => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save';
                console.error("Error:", error);
                errorAlert.textContent = "A technical error occurred. Please try again.";
                errorAlert.style.display = 'block';
            });
        }

        function cancelDeliverableEdit(inputField) {
            const parent = inputField.parentElement;
            const titleElement = parent.querySelector('.card-title');
            
            if (titleElement) {
                titleElement.style.visibility = "visible";
                titleElement.textContent = titleElement.dataset.original || titleElement.textContent;
            }
            
            inputField.style.display = "none";
        }

        function closeEditDeliverableModal() {
            const modal = document.getElementById("editDeliverableModal");
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();

            document.getElementById("editDeliverableNameError").classList.add("d-none");
            document.getElementById("editDeliverableDateError").classList.add("d-none");
            document.getElementById("editDeliverableTimeError").classList.add("d-none");
        }
    </script>

    <script>
        //let isSubmittingDate = false;

        function checkAndEnableLaunchDateEdit(element, deliverableId) {
            console.log("in check and enable launch date edit");
            // In edit page, deliverable already exists, so enable directly
            if (deliverableId) {
                enableLaunchDateEdit(element, deliverableId);
            }
        }

        function enableLaunchDateEdit(element, deliverableId) {
            if (isSubmittingDate) return;

            const inputField = document.getElementById(`launchDateInput-${deliverableId}`);
            const textElement = document.getElementById(`launchDateText1-${deliverableId}`);
            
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
                            cancelLaunchDateEdit(deliverableId);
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
                    const textElement = document.getElementById(`launchDateText-${deliverableId}`);
                    const inputField = document.getElementById(`launchDateInput-${deliverableId}`);
                    const selectedDateElement = document.getElementById(`selectedDate-${deliverableId}`);

                    const campaignId = document.querySelector('input[name="campaign_id"]')?.value;
                    updateUpcomingDashboard(campaignId);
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
                toastr.error("Error updating launch date");
                cancelLaunchDateEdit(deliverableId);
            })
            .finally(() => {
                isSubmittingDate = false;
            });
        }

        function updateUpcomingDashboard(campaignId) {
            fetch(`/deliverables/upcoming/${campaignId}`)
                .then(response => response.json())
                .then(data => {
                    // Update selectors to match your HTML structure
                    const nameContainer = document.querySelector('.upcoming-deliverable-name');
                    const dateContainer = document.querySelector('.upcoming-deliverable-date');

                    if (data && data.length > 0) {
                        const deliverable = data[0];
                        
                        // Format the date
                        const formattedDate = new Date(deliverable.launch_date).toLocaleDateString('en-US', {
                            month: 'short',
                            day: 'numeric',
                            year: 'numeric'
                        });

                        // Create elements if they don't exist
                        if (!nameContainer || !dateContainer) {
                            const dashboardSection = document.querySelector('.upcoming-deliverables-section'); // Add this class to your dashboard section
                            if (dashboardSection) {
                                if (!nameContainer) {
                                    const newNameContainer = document.createElement('p');
                                    newNameContainer.className = 'mt-2 upcoming-deliverable-name';
                                    dashboardSection.appendChild(newNameContainer);
                                }
                                if (!dateContainer) {
                                    const newDateContainer = document.createElement('p');
                                    newDateContainer.className = 'mt-2 upcoming-deliverable-date dashboard-launch-date';
                                    dashboardSection.appendChild(newDateContainer);
                                }
                            }
                        }

                        // Update the containers
                        const updatedNameContainer = document.querySelector('.upcoming-deliverable-name');
                        const updatedDateContainer = document.querySelector('.upcoming-deliverable-date');
                        
                        if (updatedNameContainer) updatedNameContainer.textContent = deliverable.name;
                        if (updatedDateContainer) updatedDateContainer.textContent = formattedDate;
                    } else {
                        // No upcoming deliverables
                        if (nameContainer) nameContainer.textContent = 'No upcoming deliverables';
                        if (dateContainer) dateContainer.textContent = '';
                    }
                })
                .catch(error => {
                    console.error('Error updating upcoming dashboard:', error);
                    toastr.error('Error updating upcoming deliverables');
                });
        }

        function cancelLaunchDateEdit(deliverableId) {
            const textElement = document.getElementById(`launchDateText-${deliverableId}`);
            const inputField = document.getElementById(`launchDateInput-${deliverableId}`);
            const selectedDateElement = document.getElementById(`selectedDate-${deliverableId}`);

            textElement.style.display = 'block';
            inputField.style.display = 'none';
            selectedDateElement.style.display = 'none';
        }
    </script>



<!-- add for creators -->

<script>
function filterCreators(searchTerm) {
    console.log('Filtering with term:', searchTerm);
    const clearSearchInput = document.querySelector('.clear-search-input');
    const clearSearchInputCreators = document.querySelector('.clear-search-input-creators');

    if(searchTerm !== ''){
        clearSearchInput.style.display = 'block';
        clearSearchInputCreators.style.display = 'block';
    }
    else{
        clearSearchInput.style.display = 'none';
        clearSearchInputCreators.style.display = 'none';
    }

    searchTerm = searchTerm.toLowerCase().trim();
    
    const listGroup = document.getElementById('creatorsListGroup');
    const listGroupEditDeleteFavorite = document.getElementById('creatorsListGroupEditDeleteFavorite');
    const creatorItems = document.querySelectorAll('.creator-item');
    let hasResults = false;

    // First remove existing no results messages if they exist
    const existingMessages = document.querySelectorAll('.no-results-message');
    existingMessages.forEach(msg => msg.remove());

    creatorItems.forEach(item => {
        const name = item.querySelector('h6').textContent.toLowerCase();
        const email = item.querySelector('small').textContent.toLowerCase();
        
        if (name.includes(searchTerm) || email.includes(searchTerm)) {
            item.style.display = '';
            hasResults = true;
        } else {
            item.style.display = 'none';
        }
    });

    // If no results found, add the message right after the search input
    if (!hasResults && searchTerm !== '') {
        // For the Add Creators modal
        const creatorSearchInput = document.getElementById('creatorSearchInput');
        if (creatorSearchInput) {
            const noResultsMsg = document.createElement('div');
            noResultsMsg.className = 'alert alert-warning mt-2 no-results-message';
            noResultsMsg.textContent = 'No creators found matching "' + searchTerm + '"';
            
            // Insert after the search input container
            const inputContainer = creatorSearchInput.closest('.position-relative');
            if (inputContainer && inputContainer.nextSibling) {
                inputContainer.parentNode.insertBefore(noResultsMsg, inputContainer.nextSibling);
            } else if (inputContainer) {
                inputContainer.parentNode.appendChild(noResultsMsg);
            }
        }
        
        // For the Edit/Delete/Favorite modal
        const editDeleteSearchInput = document.getElementById('creatorsEditDeleteFavoriteSearchInput');
        if (editDeleteSearchInput) {
            const noResultsMsg2 = document.createElement('div');
            noResultsMsg2.className = 'alert alert-warning mt-2 no-results-message';
            noResultsMsg2.textContent = 'No creators found matching "' + searchTerm + '"';
            
            // Insert after the search input container
            const inputContainer = editDeleteSearchInput.closest('.position-relative');
            if (inputContainer && inputContainer.nextSibling) {
                inputContainer.parentNode.insertBefore(noResultsMsg2, inputContainer.nextSibling);
            } else if (inputContainer) {
                inputContainer.parentNode.appendChild(noResultsMsg2);
            }
        }
    }
}


function updateNoResultsMessage(hasResults) {
    const listGroup = document.getElementById('creatorsListGroup');
    let noResultsMsg = document.getElementById('noResultsMessage');

    if (!hasResults) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.id = 'noResultsMessage';
            noResultsMsg.className = 'text-center text-muted py-3';
            noResultsMsg.textContent = 'No creators found';
            listGroup.appendChild(noResultsMsg);
        }
        noResultsMsg.style.display = '';
    } else if (noResultsMsg) {
        noResultsMsg.style.display = 'none';
    }
}

function toggleCheckbox(element) {
    const checkbox = element.querySelector('.add-creator-checkbox');
    const checkboxGuideline = element.querySelector('.guideline-creator-checkbox');
    if (checkbox) {
        checkbox.checked = !checkbox.checked;
    }
    if (checkboxGuideline) {
        checkboxGuideline.checked = !checkboxGuideline.checked;
    }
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

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Get the search input element
    const searchInput = document.getElementById('creatorSearchInput');
    const addCreatorsModal = document.getElementById('creatorsEditDeleteFavoriteSearchInput');
    const clearSearchInput = document.querySelector('.clear-search-input');


    if (searchInput) {
        // Add input event listener with debounce
        searchInput.addEventListener('input', debounce(function(e) {
            filterCreators(e.target.value);
        }, 300));
    }
    if (addCreatorsModal) {
        addCreatorsModal.addEventListener('input', debounce(function(e) {
            filterCreators(e.target.value);
        }, 300));
    }
});
</script>

<script>
function addSelectedCreators() {
    const selectedCreators = document.querySelectorAll('.add-creator-checkbox:checked');
    const deliverableId = {{ $deliverable->id ?? 'null' }};
    const deliverableName = "{{ $deliverable->name ?? '' }}"; 
    const campaignId = {{ $updatecampaign->id ?? 'null' }};

    console.log("selectedCreators", selectedCreators);
    console.log("deliverableId", deliverableId);
    console.log("deliverableName", deliverableName);
    console.log("campaignId", campaignId);

    selectedCreators.forEach(checkbox => {
        const creatorId = checkbox.dataset.creatorId;
        
        const assignUserFrame = document.querySelector('[data-component="assign-user"]');
        if (assignUserFrame && assignUserFrame.contentWindow.CreatorsList) {
            assignUserFrame.contentWindow.CreatorsList.assignUser(
                creatorId, 
                deliverableId, 
                deliverableName,
                campaignId
            );
        }
    });

    $('#addCreatorsModal').modal('hide');
}
</script>

<!-- end for creators -->


<!-- add for campaign creators edit delete & favorite -->
 <script>

    function openDeleteModal(creatorId) {
        const deleteModal = document.getElementById('deleteCreatorModal');
        
        const modalInstance = new bootstrap.Modal(deleteModal);
        deleteModal.dataset.creatorId = creatorId;
        deleteModal._modalInstance = modalInstance;
        
        const deleteButton = deleteModal.querySelector('button[onclick*="deleteCreator"]');

        if (deleteButton) {
            deleteButton.onclick = function() {
                const modal = document.getElementById('deleteCreatorModal');
                const storedCreatorId = modal.dataset.creatorId;
                deleteCreator(storedCreatorId, modal._modalInstance, {{ $updatecampaign->id ?? 0 }});
            };
        }
        
        modalInstance.show();
    }

     function closeCampaignCreatorsEditDeleteFavoriteModal() {
        const searchInput = document.getElementById('creatorsEditDeleteFavoriteSearchInput');
        if (searchInput) {
            searchInput.value = '';
            filterCreators('');
        }
         $('#campaignCreatorsEditDeleteFavoriteModal').modal('hide');

     }
     function addFavoriteCreator(creatorId, element, campaignId) {
        const heartIcon = element.querySelector('.mdi-heart');
        
        if (!heartIcon) {
            console.error('Heart icon not found');
            return;
        }

        fetch(`/favorites-creators/${creatorId}/favorite`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                campaign_id: campaignId
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log("Response data:", data);
            
            if (data.success) {
                if (data.is_favorite) {
                    heartIcon.style.color = 'red';
                    toastr.success(data.message || 'Added to favorites');
                } else {
                    heartIcon.style.color = '';
                    toastr.info(data.message || 'Removed from favorites');
                }
            } else {
                heartIcon.style.color = '';
                toastr.error(data.message || 'Error updating favorite status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            heartIcon.style.color = '';
            toastr.error('Error updating favorite status');
        });
    }

    function updateCreatorCount(count) {
        const modalCountElement = document.querySelector('.modal-title .creator-count');
        if (modalCountElement) {
            modalCountElement.textContent = count;
        }
        
        const totalCountElement = document.querySelector('.creators-total');
        if (totalCountElement) {
            totalCountElement.textContent = count;
        }

        const dashboardCountElement = document.querySelector('.card-body .mb-0.me-2');
        if (dashboardCountElement) {
            dashboardCountElement.textContent = count;
        }
        
        const allCountElements = document.querySelectorAll('.creator-count');
        allCountElements.forEach(el => {
            el.textContent = count;
        });
    }

    function updateCampaignUsersList(userData) {
        updateAllCreatorLists(userData, 'update');
    }

    function clearSearchInput() {
        const searchInput = document.getElementById('creatorsEditDeleteFavoriteSearchInput');
        const clearSearchInputCreators = document.getElementById('creatorSearchInput');
        if (searchInput) {
            searchInput.value = '';
            filterCreators('');
        }
        if (clearSearchInputCreators) {
            clearSearchInputCreators.value = '';
            filterCreators('');
        }
    }
 </script>

<script>

    // Function to fetch and refresh creators list
    function refreshCreatorsList() {
        const campaignId = document.querySelector('input[name="campaign_id"]').value;
        
        fetch(`/campaigns-users/creators?campaign_id=${campaignId}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(creators => {
            if (Array.isArray(creators)) {
                // Update the creators list in add creators modal
                const creatorsListGroup = document.getElementById('creatorsListGroup');
                if (creatorsListGroup) {
                    creatorsListGroup.innerHTML = creators.map(creator => `
                        <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item" 
                            onclick="toggleCheckbox(this)"
                            data-user-id="${creator.id}"
                            data-creator-name="${creator.name.toLowerCase()}"
                            data-creator-email="${creator.email.toLowerCase()}"
                            style="cursor: pointer;">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="mb-0">${creator.name}</h6>
                                    <small class="text-muted">${creator.email}</small>
                                </div>
                            </div>
                            <input type="checkbox"
                                class="form-check-input add-creator-checkbox" 
                                data-creator-id="${creator.id}"
                                onclick="event.stopPropagation()">
                        </div>
                    `).join('');
                }

                // Update the creators list in edit/delete/favorite modal
                const editDeleteFavoriteGroup = document.getElementById('creatorsListGroupEditDeleteFavorite');
                if (editDeleteFavoriteGroup) {
                    editDeleteFavoriteGroup.innerHTML = creators.map(creator => `
                        <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center creator-item"
                            data-user-id="${creator.id}"
                            data-creator-name="${creator.name.toLowerCase()}"
                            data-creator-email="${creator.email.toLowerCase()}">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="mb-0">${creator.name}</h6>
                                    <small class="text-muted">${creator.email}</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="dropdown-item waves-effect"
                                onclick="openModal('edit', { id: ${creator.id}, name: '${creator.name}', email: '${creator.email}', status: ${creator.status} })">
                                    <i class="menu-icon tf-icons mdi mdi-pencil fs-4"></i>
                                </a>
                                <a href="javascript:void(0);" class="dropdown-item waves-effect" 
                                onclick="openDeleteModal(${creator.id})">
                                    <i class="menu-icon tf-icons mdi mdi-delete fs-4"></i>
                                </a>
                                <a href="javascript:void(0);" class="dropdown-item waves-effect"
                                onclick="addFavoriteCreator(${creator.id}, this, ${campaignId})">
                                    <i class="menu-icon tf-icons mdi mdi-heart fs-4" id="heart-icon-${creator.id}" 
                                    style="${creator.is_favorite ? 'color: red;' : ''}"></i>
                                </a>
                            </div>
                        </div>
                    `).join('');
                }

                // Update creator count
                updateCreatorCount(creators.length);

                // window.CreatorsList.loadCreators(426, '12 update', 12);

                
                const searchInput = document.getElementById('creatorSearchInput');
                if (searchInput && searchInput.value) {
                    filterCreators(searchInput.value);
                }
            } else {
                console.error('Invalid response format');
                toastr.error('Error refreshing creators list');
            }
        })
        .catch(error => {
            console.error('Error fetching creators:', error);
            toastr.error('Error refreshing creators list');
        });
    }

        // Call refreshCreatorsList after successful operations
        function deleteCreator(creatorId, modalInstance, campaignId) {
            const confirmDeleteCreatorButton = document.getElementById('confirmDeleteCreatorButton');
            confirmDeleteCreatorButton.disabled = true;
            confirmDeleteCreatorButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Deleting...';

            if (!creatorId) {
                console.error('No creator ID provided');
                return;
            }

            fetch(`/campaigns-users/creator/${creatorId}/campaign/${campaignId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    refreshCreatorsList();
                    window.location.reload();

                    if (modalInstance && typeof modalInstance.hide === 'function') {
                        modalInstance.hide();
                    }
                    confirmDeleteCreatorButton.disabled = false;
                    confirmDeleteCreatorButton.innerHTML = 'Delete';
                    toastr.success(data.message || 'Creator deleted successfully');
                } else {
                    confirmDeleteCreatorButton.disabled = false;
                    confirmDeleteCreatorButton.innerHTML = 'Delete';
                    toastr.error(data.message || 'Error deleting creator');
                }
            })
            .catch(error => {
                confirmDeleteCreatorButton.disabled = false;
                confirmDeleteCreatorButton.innerHTML = 'Delete';
                console.error('Error:', error);
                toastr.error('Error deleting creator');
            });
        }

        function submitCampaignUserForm(event) {
            event.preventDefault();

            const form = event.target;
            const formData = new FormData(form);

            const nameInput = document.getElementById('nameBasic');
            const emailInput = document.getElementById('emailBasic');
            const statusInput = document.getElementById('status');
            const nameError = document.getElementById('campaignUserFormNameError');
            const emailError = document.getElementById('campaignUserFormEmailError');
            const statusError = document.getElementById('campaignUserFormStatusError');
            const errorAlert = document.getElementById('campaignUserFormErrorAlert');

            // Reset all errors
            nameError.classList.add('d-none');
            emailError.classList.add('d-none');
            statusError.classList.add('d-none');
            errorAlert.style.display = 'none';
            
            nameInput.classList.remove('is-invalid');
            emailInput.classList.remove('is-invalid');
            statusInput.classList.remove('is-invalid');

            // Frontend validation
            if (formData.get('is_saved_creator') !== 'true') {
                let hasError = false;

                if (formData.get('name').trim() === '') {
                    nameError.classList.remove('d-none');
                    nameInput.classList.add('is-invalid');
                    hasError = true;
                }

                if (formData.get('email').trim() === '') {
                    emailError.classList.remove('d-none');
                    emailInput.classList.add('is-invalid');
                    hasError = true;
                }

                if (formData.get('status') === '') {
                    statusError.classList.remove('d-none');
                    statusInput.classList.add('is-invalid');
                    hasError = true;
                }

                if (hasError) return false;
            }

            const saveBtn = document.getElementById('saveCampaignUserBtn');
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save changes';

                if (data.success) {
                    refreshCreatorsList();
                    window.location.reload();

                    const modal = bootstrap.Modal.getInstance(document.getElementById('campaignUserModal'));
                    if (modal) {
                        modal.hide();
                    }
                } else {
                    errorAlert.textContent = data.message || 'Error updating user.';
                    errorAlert.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save changes';
                errorAlert.textContent = 'A technical error occurred. Please try again.';
                errorAlert.style.display = 'block';
            });
        }


        function changeDeliverableStatus(deliverableId){
            fetch('/deliverables/change-status', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ deliverable_id: deliverableId })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success){
                    toastr.success(data.message);
                    window.location.reload();
                } else {
                    toastr.error(data.message || 'Error marking deliverable as completed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                toastr.error('Error marking deliverable as completed');
            });
        }


        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('newDeliverableName');
            if (nameInput) {
                nameInput.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('is-invalid');
                        document.getElementById('newDeliverableNameError').classList.add('d-none');
                    }
                });
            }
            
            const dateInput = document.getElementById('datePicker');
            if (dateInput) {
                dateInput.addEventListener('change', function() {
                    if (this.value !== '') {
                        document.getElementById('dateError').classList.add('d-none');
                    }
                });
            }
            
            const timeInput = document.getElementById('timePicker');
            if (timeInput) {
                timeInput.addEventListener('change', function() {
                    if (this.value !== '') {
                        document.getElementById('timeError').classList.add('d-none');
                    }
                });
            }
        });
</script>
<!-- end for campaign creators edit delete & favorite -->

<div class="modal fade" id="contentReviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contentReviewModalTitle">Review Content</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Content Preview</h6>
                            </div>
                            <div class="card-body" id="contentPreviewContainer">
                            </div>
                        </div>
                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Caption</h6>
                            </div>
                            <div class="card-body" id="contentCaptionContainer">
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Feedback</h6>
                            </div>
                            <div class="card-body">
                                <textarea class="form-control" id="contentFeedbackInput" placeholder="Enter feedback"></textarea>
                            </div>
                        </div>
                        <div class="card mb-3" id="lateMessageContainer" style="display: none;">
                            <div class="alert alert-danger mb-0" id="lateMessage">
                                <h6 class="alert-heading mb-1"><i class="mdi mdi-clock-alert-outline me-1"></i> Deadline Passed</h6>
                                <p class="mb-0">The deadline for this deliverable has passed. If you need to request changes, please extend the launch date first. The creator cannot make further changes until the deadline is extended.</p>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <div class="d-flex align-items-center">
                    <div class="input-group">
                        <select name="submission_btn" id="submission_btn" class="form-select">
                            <option value="approved">Approve</option>
                            <option value="changes_requested">Request Changes</option>
                            <option value="rejected">Reject</option>
                        </select>
                        <button type="button" id="submitAction" class="btn btn-primary">
                            <i class="mdi mdi-check-circle me-1"></i>OK
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Review Modal -->
<div class="modal fade" id="contentReviewModal_old" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contentReviewModalTitle">Review Content</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Content Preview</h6>
                            </div>
                            <div class="card-body" id="contentPreviewContainer">
                                <!-- Content preview will be loaded here -->
                            </div>
                        </div>
                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Caption</h6>
                            </div>
                            <div class="card-body" id="contentCaptionContainer">
                                <!-- Caption will be loaded here -->
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Submission Details</h6>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Creator:</span>
                                        <span id="submissionCreator" class="fw-semibold"></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Submitted:</span>
                                        <span id="submissionDate" class="fw-semibold"></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Type:</span>
                                        <span id="submissionType" class="fw-semibold"></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Status:</span>
                                        <span id="contentStatusBadge" class="badge bg-label-warning"></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Feedback History</h6>
                            </div>
                            <div class="card-body p-0">
                                <p id="noFeedbackMessage" class="text-center p-3 text-muted">No feedback provided yet.</p>
                                <ul id="feedbackHistoryList" class="list-group list-group-flush">
                                    <!-- Feedback history will be loaded here -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#requestChangesModal">Request Changes</button>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectContentModal">Reject</button>
                <button type="button" class="btn btn-success" id="approveContentBtn">Approve</button>
            </div>
        </div>
    </div>
</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleSearchButton = document.getElementById('toggleSearchButton');
    const toggleSearchIcon = document.getElementById('toggleSearchIcon');
    const searchContainer = document.getElementById('searchContainer');
    const searchInput = document.getElementById('searchDeliverable');

    function toggleSearchState(show) {
        // Toggle icon
        toggleSearchIcon.classList.remove(show ? 'mdi-magnify' : 'mdi-close');
        toggleSearchIcon.classList.add(show ? 'mdi-close' : 'mdi-magnify');
        
        // Toggle button style
        toggleSearchButton.classList.remove(show ? 'btn-primary' : 'btn-danger');
        toggleSearchButton.classList.add(show ? 'btn-danger' : 'btn-primary');

        if (show) {
            // Show search
            searchContainer.classList.remove('d-none');
            searchContainer.style.opacity = '0';
            searchContainer.style.width = '0';
            setTimeout(() => {
                searchContainer.style.transition = 'all 0.3s ease-in-out';
                searchContainer.style.opacity = '1';
                searchContainer.style.width = '100%';
                // Focus the search input when shown
                searchInput.focus();
            }, 0);
        } else {
            // Hide search
            searchContainer.style.opacity = '0';
            searchContainer.style.width = '0';
            setTimeout(() => {
                searchContainer.classList.add('d-none');
                // Clear the search when hiding
                searchInput.value = '';
                document.querySelector('.clear-deliverable-search-input').style.display = 'none';
            }, 300);
            clearDeliverableSearchInput();
        }
    }

    toggleSearchButton.addEventListener('click', function() {
        toggleSearchState(searchContainer.classList.contains('d-none'));
    });

    // Close search on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !searchContainer.classList.contains('d-none')) {
            toggleSearchState(false);
        }
    });
});
</script>