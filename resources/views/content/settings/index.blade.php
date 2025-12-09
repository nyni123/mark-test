@extends('layouts/contentNavbarLayout')

@section('title', 'Settings - CreatorPilot')

@section('vendor-style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
@endsection

@section('vendor-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
@endsection

<style>
    .pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
}

.pagination .page-item .page-link {
    border-radius: 4px;
    padding: 8px 16px;
    color: #6c757d;
    background-color: #fff;
    border: 1px solid #dee2e6;
    transition: all 0.2s ease;
}

.pagination .page-item.active .page-link {
    background-color: #696cff;
    border-color: #696cff;
    color: #fff;
    font-weight: 500;
}

.pagination .page-item .page-link:hover {
    background-color: #f8f9fa;
    color: #696cff;
    border-color: #dee2e6;
}

.pagination .page-item.disabled .page-link {
    color: #c3c3c3;
    pointer-events: none;
    background-color: #fff;
}

/* Add some spacing to the pagination container */
#pagination-container {
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #f0f0f0;
}
</style>


@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">System Settings</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Partner Access Password Section -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="fw-semibold mb-3">
                            <i class="mdi mdi-shield-key-outline me-1"></i> Partner Access Management
                        </h6>
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-9">
                                        <p class="mb-2">
                                            <i class="mdi mdi-information-outline text-primary me-1"></i>
                                            This password applies to all partners. Only added emails can log in.
                                        </p>
                                        <div class="d-flex align-items-center">
                                            @if(!$partnerPasswordLastUpdated)
                                                <button type="button" class="btn btn-primary me-3" data-bs-toggle="modal" data-bs-target="#setPartnerPasswordModal">
                                                    <i class="mdi mdi-key-outline me-1"></i> Set Partner Access Password
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-primary me-3" data-bs-toggle="modal" data-bs-target="#viewPartnerPasswordModal">
                                                    <i class="mdi mdi-eye-outline me-1"></i> View Password
                                                </button>
                                                
                                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#resetPartnerPasswordModal">
                                                    <i class="mdi mdi-lock-reset me-1"></i> Reset Password
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3 text-center">
                                        <div class="alert alert-info mb-0 p-2">
                                            <small>
                                                <i class="mdi mdi-shield-lock-outline me-1"></i>
                                                Last updated: {{ $partnerPasswordLastUpdated ?? 'Never' }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Other settings sections can be added here -->
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Partner List</h5>
            </div>
            <div class="card-body">
                <div id="partner-list-container">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Access</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($partnerList as $partner)
                                <tr>
                                    <td>{{ $partner->name }}</td>
                                    <td>{{ $partner->email }}</td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                id="partnerAccess{{ $partner->id }}"
                                                onchange="updatePartnerAccess({{ $partner->id }}, this)"
                                                {{ $partner->status ? 'checked' : '' }}
                                            >
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        @if($partnerList->isEmpty())
                            <tr>
                                <td colspan="3" class="text-center">No partners found</td>
                            </tr>
                        @endif
                    </table>

                    <div class="mt-3 d-flex justify-content-center align-items-center" id="pagination-container">
                        {{ $partnerList->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Set Partner Password Modal -->
<div class="modal fade" id="setPartnerPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-center w-100 text-white mb-2"><i class="mdi mdi-key-outline me-1"></i> Set Partner Access Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-warning mb-4">
                    <i class="mdi mdi-alert-circle-outline me-1"></i>
                    This password will be used by all partners to access the system.
                </div>

                <div class="mb-4 position-relative">
                    <label class="form-label fw-semibold">New Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="partnerPassword" oninput="showIconPassword('partnerPassword')" name="partner_password" required>
                        <span class="input-group-text bg-light cursor-pointer" onclick="togglePassword('partnerPassword')">
                            <i id="partnerPasswordEye" class="mdi mdi-eye-outline"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-4 position-relative">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="partnerPasswordConfirmation" oninput="showIconPassword('partnerPasswordConfirmation')" name="partner_password_confirmation" required>
                        <span class="input-group-text bg-light cursor-pointer" onclick="togglePassword('partnerPasswordConfirmation')">
                            <i id="partnerPasswordConfirmationEye" class="mdi mdi-eye-outline"></i>
                        </span>
                    </div>
                </div>

                <div class="text-center text-muted">
                    <i class="mdi mdi-information-outline me-1"></i>
                    Password must be at least 6 characters long.
                </div>
                
                <div id="partnerPasswordError" class="alert alert-danger text-center d-none"></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary btn-sm mt-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm mt-3 disabled" id="savePartnerPassword" onclick="saveCreatorPassword();">
                    <i class="mdi mdi-content-save-outline me-1"></i> Save Password
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reset Partner Password Modal -->
<div class="modal fade" id="resetPartnerPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="mdi mdi-lock-reset me-1"></i> Reset Partner Access Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-danger mb-4">
                    <i class="mdi mdi-alert-circle-outline me-1"></i>
                    <strong>Warning:</strong> Resetting the password will require all partners to use the new password.
                </div>
                <p class="mb-0">Are you sure you want to reset the partner access password?</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary btn-sm mt-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm mt-3" onclick="resetPartnerPassword()">
                    <i class="mdi mdi-lock-reset me-1"></i> Reset Password
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Partner Password Modal -->
<div class="modal fade" id="viewPartnerPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white text-center w-100"><i class="mdi mdi-eye-outline me-1"></i> View Partner Access Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="alert alert-info mb-4">
                    <i class="mdi mdi-information-outline me-1"></i>
                    This is the current password for all partner access.
                </div>
                
                <div class="input-group mb-3">
                    <input type="text" id="partnerPasswordDisplayInput" class="form-control text-center fw-bold" 
                           value="{{ $partnerPasswordSetting ? Crypt::decryptString($partnerPasswordSetting->meta) : '' }}" readonly>
                    <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('partnerPasswordDisplayInput')">
                        <i class="mdi mdi-content-copy"></i>
                    </button>
                </div>
                <small class="text-muted">Keep this password secure and share only with authorized partners.</small>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary btn-sm mt-3" data-bs-dismiss="modal">
                    <i class="mdi mdi-close me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-bottom-left",
        timeOut: 5000
    };
    
    $('#setPartnerPasswordModal').on('hidden.bs.modal', function () {
        clearPasswordFields();
    });

    // Add this for AJAX pagination
    $(document).on('click', '#pagination-container a', function(e) {
        e.preventDefault();
        
        var page = $(this).attr('href').split('page=')[1];
        fetchPartners(page);
    });
});

function clearPasswordFields() {
    document.getElementById('partnerPassword').value = '';
    document.getElementById('partnerPasswordConfirmation').value = '';
    document.getElementById('partnerPasswordError').classList.add('d-none');
    document.getElementById('partnerPasswordError').innerHTML = '';
    document.getElementById('savePartnerPassword').classList.add('disabled');
    
    // Reset eye icons
    document.getElementById('partnerPasswordEye').classList.add('d-none');
    document.getElementById('partnerPasswordConfirmationEye').classList.add('d-none');
}

function resetPartnerPassword() {
    $('#resetPartnerPasswordModal').modal('hide');
    
    clearPasswordFields();
    
    $('#setPartnerPasswordModal').modal('show');
}

function saveCreatorPassword() {
    const partnerPassword = document.querySelector('input[name="partner_password"]').value;
    const partnerPasswordConfirmation = document.querySelector('input[name="partner_password_confirmation"]').value;
    const partnerPasswordError = document.getElementById('partnerPasswordError');

    partnerPasswordError.classList.add('d-none');
    partnerPasswordError.classList.remove('alert-danger', 'alert-success');
    partnerPasswordError.innerHTML = '';

    if (partnerPassword !== partnerPasswordConfirmation) {
        partnerPasswordError.classList.remove('d-none');
        partnerPasswordError.classList.add('alert-danger');
        partnerPasswordError.innerHTML = 'Passwords do not match';
        return;
    }

    if (partnerPassword.length < 6) {
        partnerPasswordError.classList.remove('d-none');
        partnerPasswordError.classList.add('alert-danger');
        partnerPasswordError.innerHTML = 'Password must be at least 6 characters long';
        return;
    }

    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
    formData.append('partner_password', partnerPassword);

    fetch('{{ route('settings.update-partner-password') }}', {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        return response.json().then(data => {
            if (!response.ok) {
                throw new Error(data.message || 'Network response was not ok');
            }
            return data;
        });
    })
    .then(data => {
        partnerPasswordError.classList.remove('d-none');
        partnerPasswordError.classList.remove('alert-danger');
        partnerPasswordError.classList.add('alert-success');
        partnerPasswordError.innerHTML = data.message || 'Password updated!';
        
        setTimeout(() => {
            window.location.reload();
        }, 200);
    })
    .catch(error => {
        console.error('Error:', error);
        partnerPasswordError.classList.remove('d-none');
        partnerPasswordError.classList.remove('alert-success');
        partnerPasswordError.classList.add('alert-danger');
        partnerPasswordError.innerHTML = error.message || 'Something went wrong. Please try again.';
    });
}

function updatePartnerAccess(partnerId, toggleElement) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const enable = toggleElement.checked ? 1 : 0;

    const data = {
        partner_id: partnerId,
        status: enable
    };

    fetch('/settings/update-partner-access', {
        method: 'PATCH',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            toastr.success('Partner access updated successfully.');
        } else {
            toastr.error(data.message || 'Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error('Something went wrong. Please try again.');
    });
}

function showIconPassword(inputId) {
    const input = document.getElementById(inputId);
    const eyeIcon = document.getElementById(`${inputId}Eye`);
    const enterPartnerPassword = document.getElementById('partnerPassword');
    const enterPartnerPasswordConfirmation = document.getElementById('partnerPasswordConfirmation');
    
    // Show/hide eye icon
    if (input.value.length > 0) {
        eyeIcon.classList.remove('d-none');
    } else {
        eyeIcon.classList.add('d-none');
    }

    // Enable save button if both passwords are entered and match
    if (enterPartnerPassword.value.length >= 6 && 
        enterPartnerPasswordConfirmation.value.length >= 6 && 
        enterPartnerPassword.value === enterPartnerPasswordConfirmation.value) {
        document.getElementById('savePartnerPassword').classList.remove('disabled');
    } else {
        document.getElementById('savePartnerPassword').classList.add('disabled');
    }
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const eyeIcon = document.getElementById(`${inputId}Eye`);

    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    eyeIcon.classList.toggle('mdi-eye-outline', !isPassword);
    eyeIcon.classList.toggle('mdi-eye-off-outline', isPassword);
}

function copyToClipboard(elementId) {
    const element = document.getElementById(elementId);
    element.select();
    document.execCommand('copy');
    
    // Show toast notification
    toastr.success('Password copied to clipboard');
}

function fetchPartners(page) {
    $.ajax({
        url: '{{ route("settings.index") }}?page=' + page,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    }).done(function(data) {
        // Extract the partner list HTML from the response
        var tempDiv = document.createElement('div');
        tempDiv.innerHTML = data;
        
        var newPartnerList = tempDiv.querySelector('#partner-list-container').innerHTML;
        $('#partner-list-container').html(newPartnerList);
    }).fail(function(jqXHR, textStatus) {
        toastr.error('Failed to load partners: ' + textStatus);
    });
}
</script>
@endsection
