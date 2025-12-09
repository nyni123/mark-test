@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard | Campaigns')

@section('vendor-style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection

@section('vendor-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        // Global AJAX error handler for unauthorized access
        $(document).ajaxError(function(event, jqXHR, settings, thrownError) {
            if (jqXHR.status === 403 && jqXHR.responseJSON) {
                if (jqXHR.responseJSON.redirect_url) {
                    window.location.href = jqXHR.responseJSON.redirect_url;
                }
            }
        });
    </script>
@endsection

@section('content')
    @include('layouts/pageLoader')
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex align-items-center flex-wrap justify-content-between">
        <div>
            <h4 class="py-3 m-0"><span class="text-muted fw-light">Dashboard /</span> Campaigns</h4>
        </div>
        <div>
        <button class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" onclick="openAddCampaignModal()">Add Campaign</button>

        </div>
    </div>

    @php
        session()->forget('campaign');
    @endphp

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


    <div class="row my-3 justify-content-end">
        <div class="col-md-3">
                <div class="position-relative mb-3">
                    <input type="text" name="search" id="campaignsSearchInput" class="form-control form-control-sm"
                        placeholder="Search for campaigns..." value="{{ request()->search }}" />
                   
                    <i class="menu-icon tf-icons mdi mdi-close fs-4 position-absolute clear-search-input" 
                        onclick="clearSearchInput()"
                        style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; display: none;"></i>

                </div>
        </div>
    </div>

    <div class="col-12 mt-3">
        <div class="card">
            <div id="campaigns-table-container">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>S.No</th>
                                <th>Campaign Name</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="campaigns-table-body">
                            @php $i = $campaigns->firstItem(); @endphp
                            @forelse ($campaigns as $campaign)
                                <tr class="campaign-item">
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        <a class="text-decoration-none" href="{{ route('campaigns.edit', $campaign->id) }}">
                                            {{ $campaign->campaign_name }}
                                        </a>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($campaign->created_at)->format('d-m-Y') }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                                <i class="mdi mdi-dots-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('campaigns.edit', $campaign->id) }}">
                                                    <i class="mdi mdi-pencil-outline me-1"></i> Edit
                                                </a>
                                                <a class="dropdown-item" href="javascript:void(0);"
                                                    onclick="confirmDelete({{ $campaign->id }})">
                                                    <i class="mdi mdi-trash-can-outline me-1"></i> Delete
                                                </a>
                                                <form id="delete-form-{{ $campaign->id }}"
                                                    action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST"
                                                    style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No campaigns found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($campaigns->isNotEmpty())
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            Showing {{ $campaigns->firstItem() }} to {{ $campaigns->lastItem() }} of {{ $campaigns->total() }} results
                        </div>
                        <div>
                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-round mb-0">
                                    <!-- Previous Button -->
                                    @if ($campaigns->onFirstPage())
                                        <li class="page-item disabled">
                                            <a class="page-link" href="javascript:void(0);" style="border-radius: 30px; margin-right: 5px; background-color: rgb(243 243 244); color: rgb(166 166 171);">
                                                Previous
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link ajax-page-link" href="javascript:void(0);" data-page="{{ $campaigns->currentPage() - 1 }}" style="border-radius: 30px; margin-right: 5px; background-color: rgb(243 243 244); color: rgb(56 56 56) !important;">
                                                Previous
                                            </a>
                                        </li>
                                    @endif
                                    
                                    <!-- Pagination Numbers -->
                                    @php
                                        $currentPage = $campaigns->currentPage();
                                        $lastPage = $campaigns->lastPage();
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
                                    @if ($campaigns->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link ajax-page-link" href="javascript:void(0);" data-page="{{ $campaigns->currentPage() + 1 }}" style="border-radius: 30px; margin-left: 5px; background-color: rgb(243 243 244); color: rgb(56 56 56) !important;">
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
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal for deleting a campaign -->
    <div class="modal fade" id="deleteCampaignModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Campaign</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this campaign?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteButton">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            const modal = new bootstrap.Modal(document.getElementById('deleteCampaignModal'));
            modal.show();
            document.getElementById('confirmDeleteButton').addEventListener('click', function() {
                document.getElementById('delete-form-' + id).submit();
                modal.hide();
                toastr.success('Campaign deleted successfully');
            });
        }

        // AJAX Pagination
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners to all pagination links
            document.querySelectorAll('.ajax-page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const page = this.getAttribute('data-page');
                    loadPage(page);
                });
            });

            const searchInput = document.getElementById('campaignsSearchInput');

            if (searchInput) {
                searchInput.addEventListener('input', debounce(function(e) {
                    filterCampaigns(e.target.value);
                }, 300));
            }

        });

        function loadPage(page) {
            // Show loading indicator
            const tableContainer = document.getElementById('campaigns-table-container');
            tableContainer.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
            
            // Fetch the page content via AJAX
            const url = new URL(window.location.href);
            url.searchParams.set('page', page);
            
            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                // Parse the HTML and extract only the table container
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTableContainer = doc.getElementById('campaigns-table-container');
                
                // Replace the current table with the new one
                tableContainer.innerHTML = newTableContainer.innerHTML;
                
                // Re-attach event listeners to the new pagination links
                document.querySelectorAll('.ajax-page-link').forEach(newLink => {
                    newLink.addEventListener('click', function(e) {
                        e.preventDefault();
                        const page = this.getAttribute('data-page');
                        loadPage(page);
                    });
                });
            })
            .catch(error => {
                console.error('Error loading page:', error);
                tableContainer.innerHTML = '<div class="alert alert-danger">Error loading data. Please try again.</div>';
            });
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

        function filterCampaigns(searchTerm) {
            const clearSearchInput = document.querySelector('.clear-search-input');
            if(searchTerm !== ''){
                clearSearchInput.style.display = 'block';
            }
            else{
                clearSearchInput.style.display = 'none';
            }

            if(!searchTerm){
                setTimeout(() => {
                    document.getElementById('campaignsSearchInput').value = '';
                    loadPage(1);
                }, 0);
                return;
            }

            const paginationContainer = document.querySelector('.card-footer');
            if (paginationContainer) {
                paginationContainer.style.display = searchTerm ? 'none' : 'block';
            }

            fetch(`/campaigns/search?search=${encodeURIComponent(searchTerm)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    const campaigns = response.data;
                    const tbody = document.getElementById('campaigns-table-body');
                    
                    if (campaigns.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center">No campaigns found.</td></tr>';
                        return;
                    }
                    
                    let html = '';
                    let i = 1; 
                    
                    campaigns.forEach(campaign => {
                        html += buildCampaignRow(campaign, i++);
                    });
                    
                    tbody.innerHTML = html;
                }
            })
            .catch(error => {
                console.error('Error fetching campaigns:', error);
            });
        }

        function buildCampaignRow(campaign, index) {
            const createdDate = new Date(campaign.created_at);
            const formattedDate = `${createdDate.getDate().toString().padStart(2, '0')}-${(createdDate.getMonth() + 1).toString().padStart(2, '0')}-${createdDate.getFullYear()}`;
            
            return `
                <tr class="campaign-item">
                    <td>${index}</td>
                    <td>
                        <a class="text-decoration-none" href="/campaigns/edit/${campaign.id}">
                            ${campaign.campaign_name}
                        </a>
                    </td>
                    <td>${formattedDate}</td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                data-bs-toggle="dropdown">
                                <i class="mdi mdi-dots-vertical"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="/campaigns/edit/${campaign.id}">
                                    <i class="mdi mdi-pencil-outline me-1"></i> Edit
                                </a>
                                <a class="dropdown-item" href="javascript:void(0);"
                                    onclick="confirmDelete(${campaign.id})">
                                    <i class="mdi mdi-trash-can-outline me-1"></i> Delete
                                </a>
                                <form id="delete-form-${campaign.id}"
                                    action="/campaigns/${campaign.id}" method="POST"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
        }

        function clearSearchInput() {
            const searchInput = document.getElementById('campaignsSearchInput');
            if (searchInput) {
                searchInput.value = '';
              
                const clearSearchInput = document.querySelector('.clear-search-input');
                if (clearSearchInput) {
                    clearSearchInput.style.display = 'none';
                }
                
                fetch(window.location.pathname, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    const newTableBody = doc.querySelector('.table tbody');
                    if (newTableBody) {
                        document.querySelector('.table tbody').innerHTML = newTableBody.innerHTML;
                    }
                      
                    const paginationContainer = document.querySelector('.card-footer');
                    if (paginationContainer) {
                        paginationContainer.style.display = 'block';
                    }
                    
                    const newPagination = doc.querySelector('.card-footer');
                    if (newPagination && paginationContainer) {
                        paginationContainer.innerHTML = newPagination.innerHTML;
                        
                        // Re-attach event listeners to pagination links
                        document.querySelectorAll('.ajax-page-link').forEach(link => {
                            link.addEventListener('click', function(e) {
                                e.preventDefault();
                                const page = this.getAttribute('data-page');
                                loadPage(page);
                            });
                        });
                    }
                })
                .catch(error => {
                    console.error('Error restoring pagination:', error);
                });
            }
        }

    </script>

    <script>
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


        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('newCampaignName');
            if (nameInput) {
                nameInput.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('is-invalid');
                        document.getElementById('nameError').classList.add('d-none');
                        document.getElementById('newCampaignName').style.borderColor = 'rgb(150 95 253)';
                        document.getElementById('newCampaignName').style.boxShadow = '0 0 5px 0 rgba(150, 95, 253, 0.5)';
                    }
                });
            }
        });

    </script>
@endsection
