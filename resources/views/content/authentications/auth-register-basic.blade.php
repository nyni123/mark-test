@extends('layouts/blankLayout')

@section('title', 'CreatorPilot | Sign Up')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection


@section('content')
<div class="position-relative">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">

      <!-- Register Card -->
      <div class="card p-2">
        <!-- Logo -->
        <div class="app-brand justify-content-center mt-5">
          <a href="{{url('/')}}" class="app-brand-link gap-2">
            <img src="{{asset('assets/img/logo/logo1.webp')}}" width="200px" alt="">
            {{-- <span class="app-brand-logo demo">@include('_partials.macros',["height"=>20])</span>
            <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span> --}}
          </a>
        </div>
        <!-- /Logo -->
        <div class="card-body mt-2">
          <h4 class="mb-2">Adventure starts here 🚀</h4>
          <p class="mb-4">Make your app management easy and fun!</p>

          <form id="formAuthentication" class="mb-3" action="{{ route('auth-register') }}" method="POST">
            @csrf
            <div class="form-floating form-floating-outline mb-3">
              <input 
                type="text" 
                class="form-control @error('name') is-invalid @enderror" 
                id="name" 
                name="name" 
                placeholder="Enter your username" 
                value="{{ old('name') }}" 
                autofocus
              >
              <label for="name">Username</label>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          
            <div class="form-floating form-floating-outline mb-3">
              <input 
                type="email" 
                class="form-control @error('email') is-invalid @enderror" 
                id="email" 
                name="email" 
                placeholder="Enter your email" 
                value="{{ old('email') }}"
              >
              <label for="email">Email</label>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          
            <div class="mb-3 form-password-toggle">
              <div class="input-group input-group-merge">
                <div class="form-floating form-floating-outline">
                  <input 
                    type="password" 
                    id="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    name="password" 
                    placeholder="Password"
                  >
                  <label for="password">Password</label>
                </div>
                <span class="input-group-text cursor-pointer"><i class="mdi mdi-eye-off-outline"></i></span>
              </div>
              @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3 form-password-toggle">
              <div class="input-group input-group-merge">
                <div class="form-floating form-floating-outline">
                  <input 
                    type="password" 
                    id="confirm_password" 
                    class="form-control @error('confirm_password') is-invalid @enderror" 
                    name="confirm_password" 
                    placeholder="Confirm Password"
                  >
                  <label for="confirm_password">Confirm Password</label>
                </div>
                <span class="input-group-text cursor-pointer"><i class="mdi mdi-eye-off-outline"></i></span>
              </div>
              @error('confirm_password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
           
            <!-- First Security Question -->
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

            <div class="mb-3">
              <div class="form-check">
                <input 
                  class="form-check-input @error('terms') is-invalid @enderror" 
                  type="checkbox" 
                  id="terms-conditions" 
                  name="terms"
                >
                <label class="form-check-label" for="terms-conditions">
                  I agree to <a href="javascript:void(0);">privacy policy & terms</a>
                </label>
                @error('terms')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          
            <button type="submit" class="btn btn-primary d-grid w-100">
              Sign up
            </button>
          </form>
          
          <p class="text-center">
            <span>Already have an account?</span>
            <a href="{{route('login')}}">
              <span>Sign in instead</span>
            </a>
          </p>
        </div>
      </div>
      <!-- Register Card -->
      <img src="{{asset('assets/img/illustrations/tree-3.png')}}" alt="auth-tree" class="authentication-image-object-left d-none d-lg-block">
      <img src="{{asset('assets/img/illustrations/auth-basic-mask-light.png')}}" class="authentication-image d-none d-lg-block" alt="triangle-bg">
      <img src="{{asset('assets/img/illustrations/tree.png')}}" alt="auth-tree" class="authentication-image-object-right d-none d-lg-block">
    </div>
  </div>
</div>
@endsection

@section('page-script')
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
