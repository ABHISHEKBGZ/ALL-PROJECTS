@extends('front.layouts.app')

 @section('main')
    @if (Auth::user()->role != 'user')
        @if ( ($user->role == 'creater'))  
            <div class="col-lg-12">
                    @include('front.message')
                <div class="card border-0 shadow mb-4">
                    <div class="card-body dashboard text-center">
                        <p class="h2">THIS IS CREATOR ACCOUNT!!</p>
                    </div>
                </div>
            </div>
@else
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.users') }}">User</a></li>
                        <li class="breadcrumb-item active">Edit User</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                @include('admin.sidebar')
            </div>
            <div class="col-lg-9">
                  @include('front.message')
                <div class="card border-0 shadow mb-4">
                    <div class="card-body card-form">
                         <form action="" method="post" id="userForm" name="userForm">
                            <div class="card-body  p-4">
                                <h3 class="fs-4 mb-1">User / Edit</h3>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Name*</label>
                                    <input type="text" name="name" id="name" placeholder="Enter Name" class="form-control"  value="{{ $user->name }}">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Email*</label>
                                    <input type="text" name="email" id="email" placeholder="Enter Email" class="form-control" value="{{ $user->email }}">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Designation</label>
                                    <input type="text" name="designation" placeholder="Designation" class="form-control"  value="{{ $user->designation }}">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Mobile</label>
                                    <input type="text" name="mobile" placeholder="Mobile" class="form-control" value="{{ $user->mobile }}">
                                    <p></p>
                                </div>  
                                <h3 class="fs-4 mb-1 mt-5 border-top pt-5">Account  Details</h3>
                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Account Holder Name:<span class="req">*</span></label>
                                    <input type="text" placeholder="Account holder" id="account_holder" name="account_holder" class="form-control" value="{{ $user->account_holder }}">
                                </div>
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Account Number:</label>
                                    <input type="text" placeholder="Account number" id="account_number" name="account_number" class="form-control" value="{{ $user->account_number }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Bank Name:</label>
                                    <input type="text" placeholder="Bank Name" id="bank_name" name="bank_name" class="form-control" value="{{ $user->bank_name }}">
                                    <p></p>
                                </div>
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Branch Code:</label>
                                    <input type="text" placeholder="Branch code" id="branch_code" name="branch_code" class="form-control" value="{{ $user->branch_code }}">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="account_type" class="mb-2">Account Type:</label><br>
                                <select id="account_type" name="Account_type" required>
                                    <option value="savings">Savings</option>
                                    <option value="checking">Checking</option>
                                    <option value="business">Business</option>
                                </select>
                            </div>
                                 <div class="form-check">
                                    <input {{ ($user->role == "admin") ? 'checked' : 'admin' }} class="form-check-input" type="radio" value="admin" id="role" name="role">
                                    <label class="form-check-label" for="role" style="font-size: 13px;">
                                    MAKE ADMIN
                                   </label><br>
                                   <input {{ ($user->role == "workperson") ? 'checked' : 'workperson' }} class="form-check-input" type="radio" value="workperson" id="role" name="role">
                                    <label class="form-check-label" for="role" style="font-size: 13px;">
                                    MAKE WORKPERSON
                                   </label><br>
                                   <input {{ ($user->role == "user") ? 'checked' : 'user' }} class="form-check-input" type="radio" value="user" id="role" name="role">
                                    <label class="form-check-label" for="role" style="font-size: 13px;">
                                    MAKE USER
                                   </label>
                                </div>                      
                            </div>
                            <div class="card-footer  p-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
     @else
        <div class="col-lg-12">
                @include('front.message')
            <div class="card border-0 shadow mb-4">
                <div class="card-body dashboard text-center">
                    <p class="h2"> USER NOT ALLOWED!!</p>
                </div>
            </div>
        </div>
    @endif
 @endsection

 @section('customjs')
 <script type="text/javascript">
$("#userForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: '{{ route("admin.users.update",$user->id) }}',
        type: 'put',
        dataType:'json',
        data: $("#userForm").serializeArray(),
        success: function(response){
            if(response.status == true){
                 $("#name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                $("#email").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                window.location.href="{{ route('admin.users') }}";
            }else{
                var errors = response.errors;

                if (errors.name){
                    $("#name").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.name)
                }else{
                   $("#name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.email){
                    $("#email").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.email)
                }else{
                    $("#email").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
            }
        } 
            
    });
});

 </script>
 
 @endsection