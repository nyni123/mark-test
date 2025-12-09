<!-- verification modal -->
<div class="modal fade" id="verificationModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-center w-100 text-white mb-2"><i class="mdi mdi-lock-reset me-1"></i> Verification</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">

                <div class="form-floating form-floating-outline mb-3">
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        id="password" name="password" placeholder="Enter your password" autofocus
                        value="{{ old('password') }}">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <label for="password">Password</label>
                </div>

                <div id="passwordError" class="alert alert-danger text-center d-none"></div>

                <button class="btn btn-primary w-100" id="verifyPasswordButton" onclick="verifyPassword()">
                    <i class="mdi mdi-lock-reset me-1"></i> Verify
                </button>

            </div>
        </div>
    </div>
</div>

<!-- Set Security Questions Modal -->
<div class="modal fade" id="setSecurityQuestionsModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-center w-100 text-white mb-2"><i class="mdi mdi-account-question-outline me-1"></i> Update Security Questions</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-primary text-center mb-4">
                    <i class="mdi mdi-information-outline me-1"></i>
                    Security questions help protect your account. You'll need to answer these questions when logging in.
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Security Question 1</label>
                    <select class="form-select" id="securityQuestion1" name="security_question_1" required>
                        <option value="">Select a security question</option>
                        @foreach(config('app.security_questions') as $key => $question)
                            <option value="{{ $key }}">{{ $question }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Answer 1</label>
                    <input type="text" class="form-control" id="securityAnswer1" name="security_answer_1" required>
                </div>

                <div class="mb-4 position-relative">
                    <label class="form-label fw-semibold">Security Question 2(Optional)</label>
                    <div class="input-group">
                        <select class="form-select" id="securityQuestion2" name="security_question_2" required>
                            <option value="">Select a security question</option>
                            @foreach(config('app.security_questions') as $key => $question)
                                <option value="{{ $key }}">{{ $question }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-outline-secondary" 
                            onclick="removeSecondQuestion()">
                            <i class="mdi mdi-close"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Answer 2</label>
                    <input type="text" class="form-control" id="securityAnswer2" name="security_answer_2" required>
                </div>
                
                <div id="securityQuestionsError" class="alert alert-danger text-center d-none"></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary btn-sm mt-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm mt-3" id="saveSecurityQuestions" onclick="saveSecurityQuestions();">
                    <i class="mdi mdi-content-save-outline me-1"></i> Save Questions
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Security Questions Modal -->
<div class="modal fade" id="viewSecurityQuestionsModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white pb-3">
                <h5 class="modal-title text-white text-center w-100">
                    <i class="mdi mdi-eye-outline me-1"></i> View Security Questions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div class="alert alert-primary mb-4">
                    <i class="mdi mdi-information-outline me-1"></i>
                    These are your current security questions and answers.
                </div>

                @foreach(isset($securityQuestions) ? $securityQuestions : [] as $index => $question)
                    <div class="mb-4">
                        <h6 class="fw-semibold">Question {{ $index + 1 }}:</h6>
                        <p class="p-2 bg-light rounded">{{ $question['question'] }}</p>

                        <h6 class="fw-semibold mt-3">Answer:</h6>
                        <div class="input-group">
                            <input type="text" 
                                   id="viewAnswer{{ $index }}" 
                                   class="form-control" 
                                   value="{{ $question['answer'] }}" 
                                   readonly>
                            <button class="btn btn-outline-secondary" 
                                    type="button" 
                                    onclick="copyAnswerToClipboard('viewAnswer{{ $index }}')">
                                <i class="mdi mdi-content-copy"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="modal-footer bg-light pt-3">
                <button type="button" class="btn bg-primary text-white btn-sm" onclick="openVerificationModal('resetSecurityQuestionsModal')">
                    <i class="mdi mdi-update me-1"></i> Update Questions
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reset Security Questions Modal -->
<div class="modal fade" id="resetSecurityQuestionsModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-center w-100 text-white mb-2"><i class="mdi mdi-lock-reset me-1"></i> Reset Security Questions</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-danger text-center mb-4">
                    <i class="mdi mdi-alert-circle-outline me-1"></i>
                    <strong>Warning:</strong> Resetting your security questions will remove your current questions and answers.
                </div>
                <p class="mb-0 text-center">Are you sure you want to reset your security questions?</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary btn-sm mt-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm mt-3" onclick="resetSecurityQuestions()">
                    <i class="mdi mdi-lock-reset me-1"></i> Reset Questions
                </button>
            </div>
        </div>
    </div>
</div>

@push('page-script')
<script>
    // Use const instead of var for better scoping
    const userState = {
        verified: false
    };
    
    window.openVerificationModal = function(modalId) {
        // Remove console.logs in production
        if(userState.verified) {
            const modalMap = {
                'viewSecurityQuestionsModal': () => {
                    $('#verificationModal').modal('hide');
                    $('#viewSecurityQuestionsModal').modal('show');
                },
                'resetSecurityQuestionsModal': () => {
                    $('#verificationModal, #viewSecurityQuestionsModal').modal('hide');
                    $('#resetSecurityQuestionsModal').modal('show');
                },
                'setSecurityQuestionsModal': () => {
                    $('#verificationModal, #viewSecurityQuestionsModal').modal('hide');
                    $('#setSecurityQuestionsModal').modal('show');
                }
            };

            if (modalMap[modalId]) {
                modalMap[modalId]();
            } else {
                $('#verificationModal').modal('show');
            }
            return;
        }

        // Reset verification modal state
        const password = document.getElementById('password');
        const passwordError = document.getElementById('passwordError');
        
        password.value = '';
        passwordError.classList.add('d-none');
        passwordError.innerHTML = '';
        
        $('#verificationModal').modal('show');
    };

    window.verifyPassword = async function() {
        const verifyPasswordButton = document.getElementById('verifyPasswordButton');
        const passwordError = document.getElementById('passwordError');
        
        try {
            // Disable button and show loading state
            verifyPasswordButton.disabled = true;
            verifyPasswordButton.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Verifying...';
            
            const response = await fetch('{{ route('users.verify-user') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    password: document.getElementById('password').value
                })
            });

            const data = await response.json();
            
            if (data.success) {
                userState.verified = true;
                $('#verificationModal').modal('hide');
                $(data.securityQuestions ? '#viewSecurityQuestionsModal' : '#setSecurityQuestionsModal').modal('show');
            } else {
                throw new Error(data.message || 'Invalid password');
            }
        } catch (error) {
            passwordError.classList.remove('d-none');
            passwordError.innerHTML = error.message || 'Something went wrong. Please try again.';
        } finally {
            verifyPasswordButton.disabled = false;
            verifyPasswordButton.innerHTML = '<i class="mdi mdi-lock-reset me-1"></i> Verify';
        }
    };
    
    window.saveSecurityQuestions = function() {
        const question1 = document.getElementById('securityQuestion1');
        const answer1 = document.getElementById('securityAnswer1');
        const question2 = document.getElementById('securityQuestion2');
        const answer2 = document.getElementById('securityAnswer2');
        const errorElement = document.getElementById('securityQuestionsError');
        const saveButton = document.getElementById('saveSecurityQuestions');

        saveButton.disabled = true;
        saveButton.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Saving...';

        // Reset previous error states
        errorElement.classList.add('d-none');
        errorElement.innerHTML = '';
        [question1, answer1, question2, answer2].forEach(field => {
            field.classList.remove('is-invalid');
        });

        let hasError = false;
        let errorMessages = [];

        // Check if at least one question is selected
        if (!question1.value && !question2.value) {
            question1.classList.add('is-invalid');
            question2.classList.add('is-invalid');
            errorMessages.push('Please select at least one security question');
            hasError = true;
        }

        // Validate Question 1 and its answer if selected
        if (question1.value && !answer1.value) {
            answer1.classList.add('is-invalid');
            errorMessages.push('Please provide an answer for your first security question');
            hasError = true;
        }

        // Validate Question 2 and its answer if selected
        if (question2.value && !answer2.value) {
            answer2.classList.add('is-invalid');
            errorMessages.push('Please provide an answer for your second security question');
            hasError = true;
        }

        // Check for duplicate questions only if both are selected
        if (question1.value && question2.value && question1.value === question2.value) {
            question1.classList.add('is-invalid');
            question2.classList.add('is-invalid');
            errorMessages.push('Please select different security questions');
            hasError = true;
        }

        if (hasError) {
            errorElement.classList.remove('d-none');
            errorElement.innerHTML = errorMessages.join('<br>');
            saveButton.disabled = false;
            saveButton.innerHTML = '<i class="mdi mdi-content-save-outline me-1"></i> Save Questions';
            return;
        }

        const formData = new FormData();
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        if (question1.value && answer1.value) {
            formData.append('question1', question1.value);
            formData.append('answer1', answer1.value);
        }
        if (question2.value && answer2.value) {
            formData.append('question2', question2.value);
            formData.append('answer2', answer2.value);
        }

        fetch('{{ route('users.update-security-questions') }}', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            return response.json().then(data => {
                saveButton.disabled = false;
                saveButton.innerHTML = '<i class="mdi mdi-content-save-outline me-1"></i> Save Questions';
                if (!response.ok) {
                    throw new Error(data.message || 'Network response was not ok');
                }
                return data;
            });
        })
        .then(data => {
            toastr.success(data.message || 'Security questions updated!');
            saveButton.disabled = false;
            saveButton.classList.remove('btn-primary');
            saveButton.classList.add('btn-success');
            saveButton.innerHTML = '<i class="mdi mdi-check-outline me-1"></i> Questions Updated';
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        })
        .catch(error => {
            console.error('Error:', error);
            errorElement.classList.remove('d-none');
            errorElement.innerHTML = error.message || 'Something went wrong. Please try again.';
            saveButton.disabled = false;
            saveButton.innerHTML = '<i class="mdi mdi-content-save-outline me-1"></i> Save Questions';
        });
    };
    
    window.resetSecurityQuestions = function() {
        const formFields = ['securityQuestion1', 'securityAnswer1', 'securityQuestion2', 'securityAnswer2'];
        const securityQuestionsError = document.getElementById('securityQuestionsError');
        const question1 = document.getElementById('securityQuestion1');
        const answer1 = document.getElementById('securityAnswer1');
        const question2 = document.getElementById('securityQuestion2');
        const answer2 = document.getElementById('securityAnswer2');
        
        $('#resetSecurityQuestionsModal').modal('hide');
        
        question1.classList.remove('is-invalid');
        answer1.classList.remove('is-invalid');
        question2.classList.remove('is-invalid');
        answer2.classList.remove('is-invalid');
        // Clear form fields
        formFields.forEach(field => {
            document.getElementById(field).value = '';
        });

        securityQuestionsError.classList.add('d-none');
        $('#setSecurityQuestionsModal').modal('show');
    };

    window.copyAnswerToClipboard = async function(elementId) {
        try {
            const element = document.getElementById(elementId);
            // Use modern clipboard API
            await navigator.clipboard.writeText(element.value);
            toastr.success('Answer copied to clipboard');
        } catch (err) {
            toastr.error('Failed to copy text');
        }
    };

    window.removeSecondQuestion = function() {
        const question2 = document.getElementById('securityQuestion2');
        const answer2 = document.getElementById('securityAnswer2');
        const errorElement = document.getElementById('securityQuestionsError');
        
        question2.value = '';
        
        if (answer2) {
            answer2.value = '';
            answer2.classList.remove('is-invalid');
        }
        if (errorElement) {
            errorElement.classList.add('d-none');
        }
    }

    // Add input event listeners to clear validation states
    document.addEventListener('DOMContentLoaded', function() {
        const fields = ['securityQuestion1', 'securityAnswer1', 'securityQuestion2', 'securityAnswer2'];
        const question1 = document.getElementById('securityQuestion1');
        const question2 = document.getElementById('securityQuestion2');
        
        fields.forEach(fieldId => {
            const element = document.getElementById(fieldId);
            element.addEventListener('input', function() {
                this.classList.remove('is-invalid');
                
                if ((this === question1 || this === question2) && this.value) {
                    question1.classList.remove('is-invalid');
                    question2.classList.remove('is-invalid');
                }
                
                if (question1.value || question2.value) {
                    document.getElementById('securityQuestionsError').classList.add('d-none');
                }
            });
        });
    });
</script>
@endpush