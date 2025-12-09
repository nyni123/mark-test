@extends('layouts/contentNavbarLayout')

@section('title', 'Account settings - Account')

@section('vendor-style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
@endsection

@section('vendor-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/pages-account-settings-account.js') }}"></script>
    <script src="{{ asset('assets/js/ui-toasts.js') }}"></script>
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Account Settings /</span> Account
    </h4>

    <div class="row">
        <div class="col-md-12">
            {{-- <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="mdi mdi-account-outline mdi-20px me-1"></i>Account</a></li>
      <li class="nav-item"><a class="nav-link" href="{{url('pages/account-settings-notifications')}}"><i
      class="mdi mdi-bell-outline mdi-20px me-1"></i>Notifications</a></li>
    <li class="nav-item"><a class="nav-link" href="{{url('pages/account-settings-connections')}}"><i
          class="mdi mdi-link mdi-20px me-1"></i>Connections</a></li>
    </ul> --}}
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    </button>
                </div>
            @endif

            <div class="card mb-4">
                <h4 class="card-header">Profile Details</h4>
                <!-- Account -->
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="d-flex align-items-start align-items-sm-center gap-4">
                            @if (isset(session()->get('main_user')->profile))
                                <img src="{{ asset('storage/' . session()->get('main_user')->profile) }}" alt="user-avatar"
                                    class="d-block w-px-120 h-px-120 rounded" id="uploadedAvatar" />
                            @else
                                <img src="{{ asset('assets/img/avatars/1.png') }}" alt="user-avatar"
                                    class="d-block w-px-120 h-px-120 rounded" id="uploadedAvatar" />
                            @endif

                            <div class="button-wrapper">
                                <label for="upload" class="btn btn-primary me-2 mb-3" tabindex="0">
                                    <span class="d-none d-sm-block">Upload new photo</span>
                                    <i class="mdi mdi-tray-arrow-up d-block d-sm-none"></i>
                                    <input type="file" name="profile" id="upload" class="account-file-input" hidden
                                        accept="image/png, image/jpeg" />
                                </label>
                                <button type="button" class="btn btn-outline-danger account-image-reset mb-3">
                                    <i class="mdi mdi-reload d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Reset</span>
                                </button>

                                <div class="text-muted small">Allowed JPG, GIF or PNG. Max size of 800K</div>
                            </div>
                        </div>

                        <div class="card-body pt-2 mt-1">

                            <div class="row mt-2 gy-4">
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control  @error('name') is-invalid @enderror" type="text"
                                            id="firstName" name="name" value="{{ session()->get('main_user')->name ?? '' }}" />
                                        <label for="firstName">Name</label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control @error('email') is-invalid @enderror" type="text"
                                            id="email" name="email" value="{{ session()->get('main_user')->email ?? '' }}"
                                            placeholder="john.doe@example.com" />
                                        <label for="email">E-mail</label>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- custom fields start -->

                                <!-- <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <input type="text" class="form-control" id="organization" name="organization"
                                  value="{{ config('variables.creatorName') }}" />
                                <label for="organization">Organization</label>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="input-group input-group-merge">
                                <div class="form-floating form-floating-outline">
                                  <input type="text" id="phoneNumber" name="phoneNumber" class="form-control"
                                    placeholder="202 555 0111" />
                                  <label for="phoneNumber">Phone Number</label>
                                </div>
                                <span class="input-group-text">US (+1)</span>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <input type="text" class="form-control" id="address" name="address"
                                  placeholder="Address" />
                                <label for="address">Address</label>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <input class="form-control" type="text" id="state" name="state"
                                  placeholder="California" />
                                <label for="state">State</label>
                                add
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <input type="text" class="form-control" id="zipCode" name="zipCode" placeholder="231465"
                                  maxlength="6" />
                                <label for="zipCode">Zip Code</label>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <select id="country" class="select2 form-select">
                                  <option value="">Select</option>
                                  <option value="Australia">Australia</option>
                                  <option value="Bangladesh">Bangladesh</option>
                                  <option value="Belarus">Belarus</option>
                                  <option value="Brazil">Brazil</option>
                                  <option value="Canada">Canada</option>
                                  <option value="China">China</option>
                                  <option value="France">France</option>
                                  <option value="Germany">Germany</option>
                                  <option value="India">India</option>
                                  <option value="Indonesia">Indonesia</option>
                                  <option value="Israel">Israel</option>
                                  <option value="Italy">Italy</option>
                                  <option value="Japan">Japan</option>
                                  <option value="Korea">Korea, Republic of</option>
                                  <option value="Mexico">Mexico</option>
                                  <option value="Philippines">Philippines</option>
                                  <option value="Russia">Russian Federation</option>
                                  <option value="South Africa">South Africa</option>
                                  <option value="Thailand">Thailand</option>
                                  <option value="Turkey">Turkey</option>
                                  <option value="Ukraine">Ukraine</option>
                                  <option value="United Arab Emirates">United Arab Emirates</option>
                                  <option value="United Kingdom">United Kingdom</option>
                                  <option value="United States">United States</option>
                                </select>
                                <label for="country">Country</label>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <select id="language" class="select2 form-select">
                                  <option value="">Select Language</option>
                                  <option value="en">English</option>
                                  <option value="fr">French</option>
                                  <option value="de">German</option>
                                  <option value="pt">Portuguese</option>
                                </select>
                                <label for="language">Language</label>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <select id="timeZones" class="select2 form-select">
                                  <option value="">Select Timezone</option>
                                  <option value="-12">(GMT-12:00) International Date Line West</option>
                                  <option value="-11">(GMT-11:00) Midway Island, Samoa</option>
                                  <option value="-10">(GMT-10:00) Hawaii</option>
                                  <option value="-9">(GMT-09:00) Alaska</option>
                                  <option value="-8">(GMT-08:00) Pacific Time (US & Canada)</option>
                                  <option value="-8">(GMT-08:00) Tijuana, Baja California</option>
                                  <option value="-7">(GMT-07:00) Arizona</option>
                                  <option value="-7">(GMT-07:00) Chihuahua, La Paz, Mazatlan</option>
                                  <option value="-7">(GMT-07:00) Mountain Time (US & Canada)</option>
                                  <option value="-6">(GMT-06:00) Central America</option>
                                  <option value="-6">(GMT-06:00) Central Time (US & Canada)</option>
                                  <option value="-6">(GMT-06:00) Guadalajara, Mexico City, Monterrey</option>
                                  <option value="-6">(GMT-06:00) Saskatchewan</option>
                                  <option value="-5">(GMT-05:00) Bogota, Lima, Quito, Rio Branco</option>
                                  <option value="-5">(GMT-05:00) Eastern Time (US & Canada)</option>
                                  <option value="-5">(GMT-05:00) Indiana (East)</option>
                                  <option value="-4">(GMT-04:00) Atlantic Time (Canada)</option>
                                  <option value="-4">(GMT-04:00) Caracas, La Paz</option>
                                </select>
                                <label for="timeZones">Timezone</label>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-floating form-floating-outline">
                                <select id="currency" class="select2 form-select">
                                  <option value="">Select Currency</option>
                                  <option value="usd">USD</option>
                                  <option value="euro">Euro</option>
                                  <option value="pound">Pound</option>
                                  <option value="bitcoin">Bitcoin</option>
                                </select>
                                <label for="currency">Currency</label>
                              </div>
                            </div> -->

                                <!-- custom fields end -->


                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                <!-- <button type="reset" class="btn btn-outline-secondary">Reset</button> -->
                            </div>

                        </div>
                    </form>
                </div>
                <!-- /Account -->
            </div>

            <!-- password change -->

            <div class="card my-4">
                <h5 class="card-header fw-normal">Change Password</h5>
                <div class="card-body">
                    <div class="mb-3 col-12 mb-0">
                        <div class="alert alert-warning">
                            <h6 class="alert-heading mb-1">Are you sure you want to change your password?</h6>
                            <p class="mb-0">You should keep your new password strong and remember it.</p>
                        </div>
                    </div>
                    <form action="{{ route('password.change') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-floating form-floating-outline mb-3">
                            <input type="password" class="form-control @error('currentPassword') is-invalid @enderror"
                                id="currentPassword" name="currentPassword" placeholder="Current Password" />
                            <label for="currentPassword">Current Password</label>
                            @error('currentPassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating form-floating-outline mb-3">
                            <input type="password" class="form-control @error('newPassword') is-invalid @enderror"
                                id="newPassword" name="newPassword" placeholder="New Password" />
                            <label for="newPassword">New Password</label>
                            @error('newPassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating form-floating-outline mb-3">
                            <input type="password"
                                class="form-control @error('newPassword_confirmation') is-invalid @enderror"
                                id="confirmPassword" name="newPassword_confirmation" placeholder="Confirm Password" />
                            <label for="confirmPassword">Confirm Password</label>
                            @error('newPassword_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>

            <!-- security questions -->

            <div class="card my-4">
              <h5 class="card-header fw-normal">Security Questions</h5>
              <div class="card-body">
                <div class="mb-3 col-12 mb-0">
                <div class="row align-items-center">
                        <div class="col-md-9">
                          <div class="d-flex align-items-center">
                              <button type="button" class="btn btn-primary me-3" onclick="openVerificationModal('viewSecurityQuestionsModal')">
                                  <i class="mdi mdi-eye-outline me-1"></i> View Security Questions
                              </button>
                          </div>
                      </div>
                      <div class="col-md-3 text-center">
                          <div class="alert alert-info mb-0 p-2">
                              <small>
                                  <i class="mdi mdi-shield-lock-outline me-1"></i>
                                  Last updated: {{ $securityQuestions[0]['last_updated'] ?? 'Never' }}
                              </small>
                          </div>
                      </div>
                    </div>
                </div>
            </div>
            </div>


            <div class="card">
                <h5 class="card-header fw-normal">Delete Account</h5>
                <div class="card-body">
                    <div class="mb-3 col-12 mb-0">
                        <div class="alert alert-warning">
                            <h6 class="alert-heading mb-1">Are you sure you want to delete your account?</h6>
                            <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                        </div>
                    </div>
                    <form action="{{ route('account.delete') }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <div class="form-check mb-3 ms-3">
                            <input class="form-check-input" type="checkbox" name="accountActivation"
                                id="accountActivation" required />
                            <label class="form-check-label" for="accountActivation">I confirm my account
                                deactivation</label>
                        </div>
                        <button type="submit" class="btn btn-danger">Deactivate Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@include('content.settings.security-question')