@extends('layouts.app')

@section('content')
<div class="content-wrapper-scroll">
    <div class="content-wrapper">

        <!-- Row start -->
        <div class="row gutters">
            <div class="col-sm-12 col-12">

                <div class="profile-header">
                    @auth
                    @php
                    $fname = explode(' ', $clientinfo->name);
                    @endphp
                    @endauth
                    <h1>Welcome, {{ ucfirst($fname[0]) }}</h1>
                    <div class="profile-header-content">
                        <div class="profile-header-tiles">
                            <div class="row gutters">
                                <div class="col-sm-3 col-12">
                                    <div class="profile-tile">
                                        <span class="icon">
                                            <i class="bi bi-pentagon"></i>
                                        </span>
                                        <h6>Name - <span>{{ $clientinfo->name }}  </span></h6>
                                    </div>
                                    
                                    <a href="#" class="edit-profile btn btn-primary btn-sm mt-1 p-2" style="font-size:12px;" data-bs-toggle="modal" data-bs-target="#manageInfo"> Edit Info <i class="bi bi-pencil"></i></a>
                                    
                                </div>

                                <div class="col-sm-3 col-12">
                                    <div class="profile-tile">
                                        <span class="icon">
                                            <i class="bi bi-wifi"></i>
                                        </span>
                                        <h6>Plan - <span>{{ $clientinfo->plan }} mbps</span></h6>
                                    </div>
                                </div>

                                <div class="col-sm-3 col-12">
                                    <div class="profile-tile">
                                        <span class="icon">
                                            <i class="bi bi-pin-angle"></i>
                                        </span>
                                        <h6>Address - <span>{{ $clientinfo->address }}</span></h6>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-12">
                                    <div class="profile-tile">
                                        <span class="icon">
                                            <i class="bi bi-telephone"></i>
                                        </span>
                                        <h6>Phone - <span>{{ $clientinfo->cp_number }}</span></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="profile-avatar-tile d-flex flex-column">
                            
                            @auth
                            @if(Auth::user()->profile == null)
                            <img src="{{ asset('noprofile.png') }}" class="img-fluid" alt="no profile" />
                            @else
                            <img src="{{ asset(Auth::user()->profile) }}" class="img-fluid" alt="no profile" />
                            @endif
                            @endauth
                            
                           <a href="#" class="edit-profile btn btn-primary btn-sm mt-1 p-1" data-bs-toggle="modal" data-bs-target="#manageProfile"> Edit Profile <i class="bi bi-pencil"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Row end -->

        <!-- Row start -->
        <div class="row gutters">
            <div class="col-sm-12 col-12">
                <!-- Row start -->
                <div class="row gutters">
                    <div class="col-sm-12 col-12">
                        <!-- Card start -->
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Account Details</div>
                               
                            </div>
                            <div class="card-body">

                                <div class="contact-card">
                                    <ul class="list-group">
                                        <li class="list-group-item"><span>Email: </span>{{ $userinfo->email }}   
                                        <a href="#" class="edit-email" data-bs-toggle="modal" data-bs-target="#manageEmail"> <i class="bi bi-pencil"></i></a>   
                                        </li>
                                        <li class="list-group-item"><span>Username: </span>{{ $userinfo->username }}
                                         <a href="#" class="edit-username" data-bs-toggle="modal" data-bs-target="#manageUsername"> <i class="bi bi-pencil"></i></a>
                                        </li>
                                        <li class="list-group-item"><span>Password: </span>*********
                                         <a href="#" class="edit-password" data-bs-toggle="modal" data-bs-target="#managePassword"> <i class="bi bi-pencil"></i></a>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <!-- Card end -->
                    </div>
                </div>
                <!-- Row end -->
            </div>
        </div>
        <!-- Row end -->

    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="manageInfo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="manageInfoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactLabel">Edit Info</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editPersonalInfoForm" enctype="multipart/form-data">
                    @csrf
                    @php
                        $name = explode(' ', $clientinfo->name);
                    @endphp
                    

                    <div class="mb-3">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstname" name="firstname" value="{{ $name[0] }}">
                        <span class="invalid-feedback d-block" id="firstnameError" role="alert"></span>
                    </div>
                
                    <div class="mb-3">
                        <label for="lastname" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lastname" name="lastname" value="{{ $name[1] }}">
                        <span class="invalid-feedback d-block" id="lastnameError" role="alert"></span>
                    </div>
                
                    <div class="mb-3">
                        <label for="messenger" class="form-label">Messenger</label>
                        <input type="text" class="form-control" id="messenger" name="messenger" value="{{ $clientinfo->fb_messenger }}">
                        <span class="invalid-feedback d-block" id="messengerError" role="alert"></span>
                    </div>
                
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address" value="{{ $clientinfo->address }}">
                        <span class="invalid-feedback d-block" id="addressError" role="alert"></span>
                    </div>
                
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ preg_replace('/^\+63/', '0', $clientinfo->cp_number) }}">
                        <span class="invalid-feedback d-block" id="phoneError" role="alert"></span>
                    </div>

                    <div class="float-end">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success submit-btn">
                            
                            <span class="waiting-msg" style="display:none;">Please wait...</span>
                            <span class="front-text">Save Changes</span>
                        
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

                            
<div class="modal fade" id="manageProfile" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="manageInfoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div class="modal-body">
            <form id="editProfileForm" enctype="multipart/form-data" method="POST">
                @csrf
               <div class="mb-3">
                    <label for="profile" class="form-label">Profile Image:</label>
                    <input type="file" class="form-control" id="profile" name="profile" accept="image/*">
                    <span class="invalid-feedback" id="profileError" role="alert"></span>
                </div>
                <div class="float-end">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success submit-btn">
                        <span class="waiting-msg" style="display:none;">Please wait...</span>
                        <span class="front-text">Save Changes</span>
                    </button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="manageEmail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="manageInfoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactLabel">Edit Email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div class="modal-body">
             <form id="emailForm" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Address" value="{{ old('email') }}">
                    <span class="invalid-feedback" id="emailError"></span>
                </div>
                <div class="float-end">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success submit-btn">
                        <span class="waiting-msg" style="display:none;">Please wait...</span>
                        <span class="front-text">Save Changes</span>
                    </button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="manageUsername" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="manageInfoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editContactLabel">Edit Username</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div class="modal-body">
              <form id="usernameForm" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username:</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username" value="{{ old('username') }}">
                    <span class="invalid-feedback" id="usernameError"></span>
                </div>
                <div class="float-end">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success submit-btn">
                        <span class="waiting-msg" style="display:none;">Please wait...</span>
                        <span class="front-text">Save Changes</span>
                    </button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="managePassword" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="managePasswordLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="managePasswordLabel">Edit Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="passwordForm">
                    @csrf
                    <div class="mb-3">
                        <label for="old_password" class="form-label">Old Password:</label>
                        <input type="password" class="form-control" id="old_password" name="old_password" placeholder="Enter old password">
                        <span id="oldPasswordError" class="text-danger" style="display:none;"></span>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password:</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password">
                        <span id="newPasswordError" class="text-danger" style="display:none;"></span>
                    </div>

                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Confirm New Password:</label>
                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" placeholder="Confirm new password">
                    </div>

                    <div class="float-end">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success submit-btn">
                            <span class="waiting-msg" style="display:none;">Please wait...</span>
                            <span class="front-text">Save Changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
    $(document).ready(function() {

    // Handle email form submission
    $('#emailForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let actionUrl = '{{ route("email.account") }}';

        $.ajax({
            type: 'POST',
            url: actionUrl,
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    $('#manageEmail').modal('hide');
                     setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $('#emailError').text(errors.email ? errors.email[0] : '').show();
                }
            }
        });
    });

    // Handle username form submission
    $('#usernameForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let actionUrl = '{{ route("user.account") }}';

        $.ajax({
            type: 'POST',
            url: actionUrl,
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    $('#manageUsername').modal('hide');
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $('#usernameError').text(errors.username ? errors.username[0] : '').show();
                }
            }
        });
    });
    
    
    
    $('#passwordForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let actionUrl = '{{ route("password.account") }}';

        $.ajax({
            type: 'POST',
            url: actionUrl,
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    $('#managePassword').modal('hide');
                    setTimeout(function() {
                        location.reload();  // Reload the page after 2 seconds
                    }, 2000);  // 2 seconds delay
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $('#oldPasswordError').text(errors.old_password ? errors.old_password : '').show();
                    $('#newPasswordError').text(errors.new_password ? errors.new_password[0] : '').show();
                }
            }
        });
    });
    
    $('#editProfileForm').submit(function(event) {
        event.preventDefault();

        let formData = new FormData(this)
        $('.submit-btn').prop('disabled', true);

        $.ajax({
            url: '{{ route("profile.account") }}',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                // Handle success
                $('.submit-btn').prop('disabled', false);
                if (response.success) {
                    alert(response.message);
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(xhr) {
                $('.submit-btn').prop('disabled', false);
                // Handle validation errors
                let errors = xhr.responseJSON.errors;
                if (errors) {
                    $('#profileError').text(errors.profile[0]);
                }
            }
        });
    });
    
    
    $('#editPersonalInfoForm').submit(function(event) {
            event.preventDefault(); // Prevent default form submission

            let formData = $(this).serialize(); // Serialize form data
            $('.submit-btn').prop('disabled', true); // Disable button to prevent multiple submissions
            
            // Clear previous error messages
            $('.invalid-feedback').text('');

            $.ajax({
                url: '{{ route("info.account") }}', // Update with your correct route
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('.submit-btn').prop('disabled', false); // Re-enable button
                    if (response.success) {
                        alert(response.message);
                        setTimeout(function() {
                            location.reload(); // Reload after 2 seconds
                        }, 2000);
                    }
                },
                error: function(xhr) {
                    
                     $('.submit-btn').prop('disabled', false);
                     
                     console.log(xhr.responseJSON);
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
    
                        // Check if there are validation errors and display them
                        $('#firstnameError').text(errors.firstname ? errors.firstname[0] : '');
                        $('#lastnameError').text(errors.lastname ? errors.lastname[0] : '');
                        $('#messengerError').text(errors.messenger ? errors.messenger[0] : '');
                        $('#addressError').text(errors.address ? errors.address[0] : '');
                        $('#phoneError').text(errors.phone ? errors.phone[0] : '');
                    }
                }
            });
    });

    
    
    
    
    
    
    
});

</script>
@endpush

















