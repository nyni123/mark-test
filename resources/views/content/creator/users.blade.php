@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard | CampaignUsers')

@section('content')
<div class="d-flex align-items-center flex-wrap justify-content-between">
    <div>

        <h4 class="py-3 m-0"><span class="text-muted fw-light">Dashboard /</span> Campaign Users
        </h4>
    </div>
    <div>

        <a href="{{route('creator.users.add')}}" class="btn btn-primary waves-effect waves-light">Add Campaign User</a>
    </div>
</div>

<div class="row my-3 justify-content-end">
    <div class="col-md-3">
        <div class="position-relative mb-3">
            <input type="text" name="search" id="search-users-input" class="form-control form-control-sm"
                placeholder="Search for users..." value="{{ request()->search }}" />
            
            <i class="menu-icon tf-icons mdi mdi-close fs-4 position-absolute clear-search-input" 
                onclick="clearSearchInput()"
                style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; display: none;"></i>
        </div>
    </div>
</div>

<!-- Basic Bootstrap Table -->
<div class="col-12 mt-3">
    <div class="card">
        <div id="users-table-container">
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
                       
                        @if ($creatorUsers->isNotEmpty())
                        @foreach ($creatorUsers as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-3">
                                        @if ($user->profile)
                                        <img src="{{url('/storage',$user->profile)}}" alt="Avatar" class="rounded-circle">
                                        @else
                                        <img src="{{url('assets/img/avatars/1.png')}}" alt="Avatar"
                                            class="rounded-circle">
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-truncate">{{$user->name}}</h6>
                                    </div>
                                </div>
                            </td>
                            <td class="text-truncate">{{$user->email}}</td>
                            <td>
                                @if ($user->status == 1)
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
                                        <a class="dropdown-item waves-effect" href="{{ route('users.edit', $user->id) }}"><i
                                                class="mdi mdi-pencil-outline me-1"></i> Edit</a>
                                        <a class="dropdown-item waves-effect" data-id="{{ $user->id }}"
                                            data-toggle="tooltip" data-original-title="Delete Property"
                                            onclick="confirmDelete({{ $user->id }})" href="javascript:void(0);"><i
                                                class="mdi mdi-trash-can-outline me-1"></i> Delete</a>
                                        <!-- Hidden Form for Deletion -->
                                        <form id="delete-form-{{ $user->id }}"
                                            action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            style="display: none;">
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
                            <td colspan="4" class="text-center">No users found.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this item?')) {
            document.getElementById('delete-form-' + id).submit();
        }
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
        
        // Add event listener for search input
        const searchInput = document.getElementById('search-users-input');
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function(e) {
                filterUsers(e.target.value);
            }, 300));
        }
    });

    function loadPage(page) {
        // Show loading indicator
        const tableContainer = document.getElementById('users-table-container');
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
            const newTableContainer = doc.getElementById('users-table-container');
            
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

    function filterUsers(searchTerm) {
        const clearSearchInput = document.querySelector('.clear-search-input');
        clearSearchInput.style.display = searchTerm ? 'block' : 'none';

        if(!searchTerm){
            setTimeout(() => {
                document.getElementById('search-users-input').value = '';
                loadPage(1);
            }, 0);
            return;
        }

        const paginationContainer = document.querySelector('.card-footer');
        if (paginationContainer) {
            paginationContainer.style.display = searchTerm ? 'none' : 'block';
        }

        fetch(`/users/search?search=${encodeURIComponent(searchTerm)}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const users = response.data;
                const tbody = document.querySelector('.table tbody');
                
                if (users.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center">No users found.</td></tr>';
                    return;
                }
                
                let html = '';
                users.forEach(user => {
                    html += buildUserRow(user);
                });
                
                tbody.innerHTML = html;
            }
        })
        .catch(error => {
            console.error('Error fetching users:', error);
        });
    }

    function buildUserRow(user) {
        const profileImg = user.profile 
            ? `/storage/${user.profile}` 
            : 'assets/img/avatars/1.png';
        
        const statusBadge = user.status == 1
            ? '<span class="badge bg-label-success rounded-pill">Active</span>'
            : '<span class="badge bg-label-warning rounded-pill">Inactive</span>';
        
        return `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <img src="${profileImg}" alt="Avatar" class="rounded-circle">
                        </div>
                        <div>
                            <h6 class="mb-0 text-truncate">${user.name}</h6>
                        </div>
                    </div>
                </td>
                <td class="text-truncate">${user.email}</td>
                <td>${statusBadge}</td>
                <td>
                    <div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                            data-bs-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item waves-effect" href="/users/edit/${user.id}"><i
                                    class="mdi mdi-pencil-outline me-1"></i> Edit</a>
                            <a class="dropdown-item waves-effect" data-id="${user.id}"
                                data-toggle="tooltip" data-original-title="Delete Property"
                                onclick="confirmDelete(${user.id})" href="javascript:void(0);"><i
                                    class="mdi mdi-trash-can-outline me-1"></i> Delete</a>
                            <!-- Hidden Form for Deletion -->
                            <form id="delete-form-${user.id}"
                                action="/users/${user.id}" method="POST"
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
        const searchInput = document.getElementById('search-users-input');
        if (searchInput) {
            searchInput.value = '';
            
            const clearSearchInput = document.querySelector('.clear-search-input');
            if (clearSearchInput) {
                clearSearchInput.style.display = 'none';
            }
            
            const paginationContainer = document.querySelector('.card-footer');
            if (paginationContainer) {
                paginationContainer.style.display = 'block';
            }
            
            loadPage(1);
        }
    }
</script>
@endsection