@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard | Users Create')

@section('content')
<div class="row align-items-center">
    <div class="col-10">
        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard /</span> Users Add</h4>
    </div>
    <div class="col-2">
        <a href="{{ route('creator.users.index') }}" class="btn btn-primary">Back to Users</a>
    </div>
</div>

<!-- Basic Bootstrap Table -->
<div class="col-12">
    <div class="card">
        <div class="card-body">
            <form id="createUserForm" action="{{ route('creator.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12 text-center mb-4">
                        <div class="d-flex justify-content-center mb-4">
                            <img id="selectedAvatar" src="{{ asset('assets/img/avatars/1.png') }}"
                                class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;" alt="Profile Image" />
                        </div>
                        <div class="d-flex justify-content-center">
                            <div class="btn btn-primary btn-sm">
                                <label class="form-label text-white m-1" for="profile_image">Choose file</label>
                                <input type="file" class="form-control d-none" name="profile_image" id="profile_image" onchange="displaySelectedImage(event, 'selectedAvatar')" />
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                id="name" name="name" value="{{ old('name') }}" placeholder="John Doe">
                            <label for="name">Name</label>
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com">
                            <label for="email">Email</label>
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline mb-4">
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="">Select Status</option>
                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <label for="status">Status</label>
                            @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function displaySelectedImage(event, elementId) {
        const selectedImage = document.getElementById(elementId);
        const fileInput = event.target;

        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                selectedImage.src = e.target.result;
            };
            reader.readAsDataURL(fileInput.files[0]);
        }
    }

    // Form submission handling
    document.getElementById('createUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                alert(data.message);
                // Redirect to users list
                window.location.href = '{{ route("creator.users.index") }}';
            } else {
                // Show error message
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while creating the user.');
        });
    });
</script>
@endsection
