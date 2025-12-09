@extends('layouts/blankLayout')

@section('title', 'CreatorPilot | Sign Up')

@section('page-style')
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}">
@endsection

@section('content')
    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-4">

                <!-- Login -->
                <div class="card p-2">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center mt-5">
                        <a href="{{ url('/') }}" class="app-brand-link gap-2">
                            <img src="{{ asset('assets/img/logo/logo1.webp') }}" width="200px" alt="">
                            {{-- <span class="app-brand-logo demo">@include('_partials.macros',["height"=>20,"withbg"=>'fill: #fff;'])</span>
            <span class="app-brand-text demo text-heading fw-semibold">{{config('variables.templateName')}}</span> --}}
                        </a>
                    </div>
                    <!-- /Logo -->

                    <div id="error-container" class="alert alert-danger text-center mb-1 mt-3 d-none">
                       
                    </div>

                    <div class="card-body mt-2">
                        <h4 class="mb-2">Welcome to Creatorpilot! 👋</h4>
                        <p class="mb-4">Please sign-in to your account and start the adventure</p>

                        <form id="formAuthentication" class="mb-3" action="{{ route('auth-login') }}" method="POST">
                            @csrf
                            <div class="form-floating form-floating-outline mb-3">
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter your email" autofocus>
                                <label for="email">Email</label>
                            </div>
                            <div class="mb-3">
                                <div class="form-password-toggle">
                                    <div class="input-group input-group-merge">
                                        <div class="form-floating form-floating-outline">
                                            <input type="password" id="password" class="form-control" name="password"
                                                placeholder="Password">
                                            <label for="password">Password</label>
                                        </div>
                                        <span class="input-group-text cursor-pointer"><i
                                                class="mdi mdi-eye-off-outline"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 d-flex justify-content-between">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember-me">
                                    <label class="form-check-label" for="remember-me">Remember Me</label>
                                </div>
                                <a href="{{ route('reset-password') }}" class="float-end mb-1">Forgot Password?</a>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary w-100" id="signInButton" type="submit">Sign In</button>
                            </div>
                        </form>

                        <p class="text-center">
                            <span>New on our platform?</span>
                            <a href="{{ route('register') }}">
                                <span>Create an account</span>
                            </a>
                        </p>
                    </div>
                </div>
                <!-- /Login -->
                <img src="{{ asset('assets/img/illustrations/tree-3.png') }}" alt="auth-tree"
                    class="authentication-image-object-left d-none d-lg-block">
                <img src="{{ asset('assets/img/illustrations/auth-basic-mask-light.png') }}"
                    class="authentication-image d-none d-lg-block" alt="triangle-bg">
                <img src="{{ asset('assets/img/illustrations/tree.png') }}" alt="auth-tree"
                    class="authentication-image-object-right d-none d-lg-block">
            </div>
        </div>
    </div>

    <!-- Security Question Modal -->
    <div class="modal fade" id="securityQuestionModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white text-center w-100 pb-3">
                        <i class="mdi mdi-shield-check-outline me-1"></i> Security Verification
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info mb-3">
                        <i class="mdi mdi-information-outline me-1"></i>
                        Please answer your security question to continue
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" id="securityQuestionLabel"></label>
                        <div class="form-password-toggle">
                            <div class="input-group input-group-merge">
                                <div class="form-floating form-floating-outline">
                                    <input type="password" class="form-control" id="securityAnswer" placeholder="Enter your answer">
                                    <label for="securityAnswer">Security Answer</label>
                                </div>
                                <span class="input-group-text cursor-pointer">
                                    <i class="mdi mdi-eye-off-outline"></i>
                                </span>
                            </div>
                        </div>
                        <div id="securityAnswerError" class="invalid-feedback d-block"></div>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="verifyButton" onclick="verifySecurityAnswer()">
                        <i class="mdi mdi-lock-check-outline me-1"></i> Verify & Login
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
<script>
    document.getElementById('formAuthentication').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const errorContainer = document.getElementById('error-container');
        const signInButton = document.getElementById('signInButton');
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        errorContainer.classList.add('d-none');

        if(!email && !password) {
            errorContainer.innerHTML = 'Please enter your email and password';
            errorContainer.classList.remove('d-none');
            return;
        }

        if(!email) {
            errorContainer.innerHTML = 'Please enter your email';
            errorContainer.classList.remove('d-none');
            return;
        }

        if(!password) {
            errorContainer.innerHTML = 'Please enter your password';
            errorContainer.classList.remove('d-none');
            return;
        }

        signInButton.disabled = true;
        signInButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing in...';
        
        try {
            const response = await fetch('{{ route("verify-credentials") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                signInButton.disabled = false;
                signInButton.innerHTML = 'Sign In';
                // Show security question modal
                document.getElementById('securityQuestionLabel').textContent = data.security_question;
                const modal = new bootstrap.Modal(document.getElementById('securityQuestionModal'));
                modal.show();
                
                // Clear any existing errors
                errorContainer.innerHTML = '';
            } else {
                signInButton.disabled = false;
                signInButton.innerHTML = 'Sign In';
                // Show error message in the error container
                errorContainer.classList.remove('d-none');
                errorContainer.innerHTML = data.message || 'Invalid credentials';
            }
        } catch (error) {
            signInButton.disabled = false;
            signInButton.innerHTML = 'Sign In';
            console.error('Error:', error);
            errorContainer.classList.remove('d-none');
            errorContainer.innerHTML = 'Something went wrong. Please try again.';
        }
    });

    async function verifySecurityAnswer() {

        const answer = document.getElementById('securityAnswer').value;
        const errorContainer = document.getElementById('error-container');
        const verifyButton = document.getElementById('verifyButton');
        if (!answer) {
            document.getElementById('securityAnswer').classList.add('is-invalid');
            document.getElementById('securityAnswerError').textContent = 'Please enter your answer';
            return;
        }

        verifyButton.disabled = true;
        verifyButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Verifying...';
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('security_answer', answer);

        try {
            const response = await fetch('{{ route("auth-login") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                verifyButton.disabled = false;
                verifyButton.innerHTML = '<i class="mdi mdi-check-circle-outline me-1"></i> Successfully Verified';
                verifyButton.classList.remove('btn-primary');
                verifyButton.classList.add('btn-success');
                
                setTimeout(() => {
                    verifyButton.innerHTML = '<i class="mdi mdi-arrow-right-top me-1"> </i> Redirecting...';
                    verifyButton.classList.remove('btn-success');
                    verifyButton.classList.add('btn-warning');
                }, 500);

                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else {
                verifyButton.disabled = false;
                verifyButton.innerHTML = 'Verify & Login';
                // Show error in the error container
                errorContainer.innerHTML = `
                    <div class="alert alert-danger">
                        <ul>
                            <li>${data.message || 'Incorrect security answer'}</li>
                        </ul>
                    </div>`;
                
                // Also show error in the modal
                document.getElementById('securityAnswer').classList.add('is-invalid');
                document.getElementById('securityAnswerError').textContent = data.message;
            }
        } catch (error) {
            verifyButton.disabled = false;
            verifyButton.innerHTML = 'Verify & Login';
            console.error('Error:', error);
            errorContainer.innerHTML = `
                <div class="alert alert-danger">
                    <ul>
                        <li>Something went wrong. Please try again.</li>
                    </ul>
                </div>`;
        }
    }

    // Clear errors when modal is closed
    document.getElementById('securityQuestionModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('securityAnswer').value = '';
        document.getElementById('securityAnswer').classList.remove('is-invalid');
        document.getElementById('securityAnswerError').textContent = '';
        document.getElementById('error-container').innerHTML = '';
    });
</script>
@endsection
