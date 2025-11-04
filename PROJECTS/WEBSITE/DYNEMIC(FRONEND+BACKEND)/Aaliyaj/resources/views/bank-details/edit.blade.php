@extends('front.layouts.app')

@section('main')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-black">
                    @include('front.message')
                    <h5 class="mb-0 p-3">Edit Bank Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('bank-details.store') }}" >
                       @csrf
                        <div class="mb-3">
                            <label class="form-label">Account Holder Name</label>
                            <input type="text" name="account_holder" class="form-control" 
                                   value="{{ $user->account_holder }}" required>
                                   <p></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Number</label>
                            <input type="text" name="account_number" class="form-control" 
                                   value="{{ $user->account_number }}" required>
                                   <p></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control" 
                                   value="{{ $user->bank_name }}" required>
                                   <p></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Branch Code</label>
                            <input type="text" name="branch_code" class="form-control" 
                                   value="{{ $user->branch_code }}" required>
                                   <p></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Type</label>
                                <select id="account_type" name="account_type" class="form-select" required>
                                    <option value="" disabled>Select Account Type</option>
                                    <option value="savings" {{ ($user->account_type == 'savings') ? 'selected' : ''}}>Savings</option>
                                    <option value="checking" {{ ($user->account_type == 'checking') ? 'selected' : ''}}>Checking</option>
                                    <option value="business" {{ ($user->account_type == 'business') ? 'selected' : ''}}>Business</option>
                                </select>
                                <p></p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('bank-details.show') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Update Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$("#editBankForm").submit(function(e){
    e.preventDefault();
    //$("button[type='submit']").prop('disabled',true);
   $("#editBankForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: '{{ route("bank-details.update") }}',
        type: 'put',
        dataType:'json',
        data: $("#editBankForm").serializeArray(),
        success: function(response){
        //$("button[type='submit']").prop('disabled',false);
            if(response.status == true){
                  $("#account_holder").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#account_number").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#bank_name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#branch_code").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                window.location.href='{{ route("account.myJobs") }}';
            }else{
                var errors = response.errors;

                if (errors.account_holder){
                    $("#account_holder").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.account_holder)
                }else{
                   $("#account_holder").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.account_number){
                    $("#account_number").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.account_number)
                }else{
                    $("#account_number").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.bank_name){
                    $("#bank_name").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.bank_name)
                }else{
                    $("#bank_name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.account_number){
                    $("#branch_code").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.branch_code)
                }else{
                    $("#branch_code").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.account_type){
                    $("#account_type").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.account_type)
                }else{
                    $("#account_type").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

               


            } 
        }

        });
    });    
});
    // $("button[type='submit']").prop('disabled',true);
   $("#editBankForm").submit(function(e) {
    e.preventDefault();
    
    $.ajax({
        url: '{{ route("bank-details.store") }}',
        type: 'put',
        dataType: 'json',
        data: $(this).serialize(),
        success: function(response) {
            if(response.status == true) {
                // Redirect to show page instead of home
                window.location.href = '{{ route("bank-details.show") }}';
            } else {
                if(response.errors) {
                    $.each(response.errors, function(key, value) {
                        $('#'+key+'_error').html(value[0]);
                    });
                }
            }
        },
        error: function(xhr) {
            let errorMsg = xhr.responseJSON?.message || 'An error occurred';
            toastr.error(errorMsg); // Using toastr for better alerts
        }
    });
});
</script>
@endsection