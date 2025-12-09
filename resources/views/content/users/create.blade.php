@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard | Users Create')

@section('content')
<div class="row align-items-center">
<div class="col-10">

  <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard /</span> Users Add
  </h4>
</div>
<div class="col-2">

</div>
</div>

<?php
$user = Auth::user();
$userId = $user->id;
?>

<!-- Basic Bootstrap Table -->
<div class="col-12">
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">

                <div>
                    <div class="d-flex justify-content-center mb-4">
                        <img id="selectedAvatar" src="https://mdbootstrap.com/img/Photos/Others/placeholder-avatar.jpg"
                        class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;" alt="example placeholder" />
                    </div>
                    <div class="d-flex justify-content-center mb-4">
                        <div data-mdb-ripple-init class="btn btn-primary btn-rounded btn-sm">
                            <label class="form-label text-white m-1" for="customFile2">Choose file</label>
                            <input type="file" class="form-control d-none" name="profile" id="customFile2" onchange="displaySelectedImage(event, 'selectedAvatar')" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe">
                        <label for="name">Name</label>
                        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group input-group-merge mb-4">
                        <div class="form-floating form-floating-outline">
                            <input type="text" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="john.doe" aria-label="john.doe" aria-describedby="basic-default-email2">
                            <label for="email">Email</label>
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password">
                        <label for="password">Password</label>
                        @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password">
                        <label for="password_confirmation">Confirm Password</label>
                    </div>
                    
                </div>

                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-4">
                        {{-- <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password"> --}}
                      
                        <select name="status" id="status"
                        class="select2 form-select @error('status') is-invalid @enderror">
                        <option value="">
                            Select Status
                        </option>
                        <option value="1"
                            {{ old('status') == '1' ? 'selected' : '' }}>Active
                        </option>
                        <option value="0"
                            {{ old('status') == '0' ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                    <label for="password_confirmation">Select Status</label>
                    </div>
                </div>

                <div class="col-md-6">

                <div class="form-floating form-floating-outline mb-3">
                    <select
                        class="form-select @error('security_question_1') is-invalid @enderror" 
                        id="security_question_1" 
                        onchange="showAnswerContainer(this)"
                        name="security_question_1">
                        <option value="">Select a security question</option>
                        @foreach(config('app.security_questions') as $key => $question)
                        <option value="{{ $key }}">{{ $question }}</option>
                        @endforeach
                    </select>
                    <label for="security_question_1">Security Question 1 (Required)</label>
                    @error('security_question_1')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    </div>
                    
                </div>

            <div class="col-md-6">
             
                <!-- Second Security Question (Hidden Initially) -->
            <div id="second-question">
                <div class="form-floating form-floating-outline mb-3">
                    <select
                    class="form-select @error('security_question_2') is-invalid @enderror" 
                    id="security_question_2" 
                    name="security_question_2"
                    onchange="showAnswerContainer(this)">
                    <option value="">Select a second security question</option>
                    @foreach(config('app.security_questions') as $key => $question)
                        <option value="{{ $key }}">{{ $question }}</option>
                    @endforeach
                    </select>
                    <label for="security_question_2">Security Question 2 (Optional)</label>
                    @error('security_question_2')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating form-floating-outline mb-3 d-none position-relative" id="security_answer_2_container">
                    <input 
                        type="text" 
                        class="form-control @error('security_answer_2') is-invalid @enderror" 
                        id="security_answer_2" 
                        name="security_answer_2" 
                        placeholder="Your answer"
                        value="{{ old('security_answer_2') }}"
                    >
                    <button type="button" class="btn btn-outline-danger btn-sm position-absolute" 
                        onclick="removeSecondQuestion()"
                        style="top: -10px; right: -10px; padding: 0.25rem 0.5rem; z-index: 10; background-color: #fff;">
                        <i class="mdi mdi-close"></i>
                    </button>
                    <label for="security_answer_2">Your Answer</label>
                    @error('security_answer_2')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            </div>

                <div class="col-md-6">
                    <div class="form-floating form-floating-outline mb-3 d-none" id="security_answer_1_container">
                        <input 
                            type="text" 
                            class="form-control @error('security_answer_1') is-invalid @enderror" 
                            id="security_answer_1" 
                            name="security_answer_1" 
                            placeholder="Your answer"
                            value="{{ old('security_answer_1') }}"  
                        >
                        <label for="security_answer_1">Your Answer</label>
                        @error('security_answer_1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <input type="hidden" name="main_user_id" value="{{ $userId }}">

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

<script>
  document.addEventListener('DOMContentLoaded', function() {
    function showAnswerContainer(selectElement) {
      const answerContainer = document.getElementById('security_answer_1_container');
      const answerContainer2 = document.getElementById('security_answer_2_container');
      const securityQuestion1 = document.getElementById('security_question_1');
      const securityQuestion2 = document.getElementById('security_question_2');

      if(securityQuestion1.value !== ''){
        answerContainer.classList.remove('d-none');
      } else {
        answerContainer.classList.add('d-none');
      }

      if(securityQuestion2.value !== ''){
        answerContainer2.classList.remove('d-none');
      } else {
        answerContainer2.classList.add('d-none');
      }
    }

    window.showAnswerContainer = showAnswerContainer;
    
    const securityQuestion1 = document.getElementById('security_question_1');
    const securityQuestion2 = document.getElementById('security_question_2');
    
    if(securityQuestion1 && securityQuestion1.value !== '') {
      document.getElementById('security_answer_1_container').classList.remove('d-none');
    }
    
    if(securityQuestion2 && securityQuestion2.value !== '') {
      document.getElementById('security_answer_2_container').classList.remove('d-none');
    }

  });

  function removeSecondQuestion() {
    const securityAnswer2Container = document.getElementById('security_answer_2_container');
    if(securityAnswer2Container) {
      securityAnswer2Container.classList.add('d-none');
    }
  }
</script>


@endsection
