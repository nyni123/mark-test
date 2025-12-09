@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard | Users Update')

@section('content')
<div class="row align-items-center">
    <div class="col-10">

        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard /</span> Users Edit
        </h4>
    </div>
    <div class="col-2">

    </div>
</div>

<!-- Basic Bootstrap Table -->
<div class="col-12">
    <div class="card-body">
        <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">

                <div>
                    <div class="d-flex justify-content-center mb-4">

                        @if ($user->profile)
                        <img id="selectedAvatar" src="{{ asset('storage/' . $user->profile) }}" class="rounded-circle"
                            style="width: 100px; height: 100px; object-fit: cover;" alt="" />
                        @else
                        <img id="selectedAvatar" src="https://mdbootstrap.com/img/Photos/Others/placeholder-avatar.jpg"
                            class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;"
                            alt="example placeholder" />
                        @endif

                    </div>
                    <div class="d-flex justify-content-center mb-4">
                        <div data-mdb-ripple-init class="btn btn-primary btn-rounded btn-sm">
                            <label class="form-label text-white m-1" for="customFile2">Choose file</label>
                            <input type="file" class="form-control d-none" name="profile" id="customFile2"
                                onchange="displaySelectedImage(event, 'selectedAvatar')" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name', $user->name) }}" placeholder="John Doe">
                        <label for="name">Name</label>
                        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group input-group-merge mb-4">
                        <div class="form-floating form-floating-outline">
                            <input type="text" id="email" name="email" class="form-control"
                                value="{{ old('email', $user->email) }}" placeholder="john.doe" aria-label="john.doe"
                                aria-describedby="basic-default-email2">
                            <label for="email">Email</label>
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Password">
                        <label for="password">Password</label>
                        @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" placeholder="Confirm Password">
                        <label for="password_confirmation">Confirm Password</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">


                        <select name="status" id="status" class="select2 form-select">
                            <option value="">
                                Select Status</option>
                            <option value="1" {{ old('status', $user->status) == '1' ? 'selected' : '' }}>
                                Active</option>
                            <option value="0" {{ old('status', $user->status) == '0' ? 'selected' : '' }}>
                                Inactive</option>
                        </select>
                        @error('status')
                        <div class="text-danger text-small" style="font-size: 12px;">
                            {{ $message }}
                        </div>
                        @enderror
                        <label for="password_confirmation">Select Status</label>
                    </div>
                </div>

            </div>



            <button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
        </form>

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
</script>

@endsection