<?php


use App\Http\Controllers\AccountController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\JobApplicationController;
use App\Http\Controllers\admin\JobController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\BankDetailsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

//
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Listcontroller;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\ReviewController;

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/jobs',[JobsController::class,'index'])->name('jobs');
Route::get('/jobs/detail/{id}',[JobsController::class,'detail'])->name('jobDetail');
Route::post('/apply-job',[JobsController::class,'applyJob'])->name('applyJob')->middleware('auth');
Route::post('/save-job',[JobsController::class,'saveJob'])->name('saveJob')->middleware('auth');

Route::get('/forgot-passsword',[AccountController::class,'forgotPassword'])->name('account.forgotPassword');
Route::post('/process-forgot-passsword',[AccountController::class,'processForgotPassword'])->name('account.processForgotPassword');
Route::get('/reset-passsword/{token}',[AccountController::class,'resetPassword'])->name('account.resetPassword');
Route::post('/process-reset-passsword',[AccountController::class,'processResetPassword'])->name('account.processResetPassword');



Route::middleware('auth')->group(function () {
    // 1️⃣ Show checkout page for a specific job
    Route::get('/checkout/{job_id}', [PaymentController::class, 'createOrder'])
        ->name('checkout');
    Route::post('/verify-payment', [PaymentController::class, 'verifyPayment'])
        ->name('payment.verify');
    // 2️⃣ Handle Razorpay payment success response
    Route::get('/payment/success/{job_id}/{payment_id}', [PaymentController::class, 'paymentSuccess'])
        ->name('payment.success');
    // 3️⃣ Wallet page for workpersons
    Route::get('/account/wallet', [AccountController::class, 'wallet'])
        ->name('account.wallet');
});




Route::group([
    'prefix' => 'admin',
    // 'middleware' => ['auth', 'check.admin']
], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('admin.users');
    Route::get('/users/{id}', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/jobs', [JobController::class, 'index'])->name('admin.jobs');
    Route::get('/jobs/edit/{id}', [JobController::class, 'edit'])->name('admin.jobs.edit');
    Route::put('/jobs/{id}', [JobController::class, 'update'])->name('admin.jobs.update');
    Route::delete('/jobs', [JobController::class, 'destroy'])->name('admin.jobs.destroy');
    Route::get('/job-applications', [JobApplicationController::class, 'index'])->name('admin.jobApplications');
    Route::delete('/job-applications', [JobApplicationController::class, 'destroy'])->name('admin.jobapplication.destroy');
});




Route::group(['prefix' => 'account'],function(){
    //Guest Routes
    Route::group(['middleware' => 'guest'],function(){
        Route::get('/register',[AccountController::class,'registration'])->name('account.registration');
        Route::post('/process-register', [AccountController::class, 'processRegistration'])->name('account.processRegistration');
        Route::get('/professional-register',[AccountController::class,'professionalRegistration'])->name('account.professionalRegistration');
        Route::post('/process-professional-register', [AccountController::class, 'processProfessionalRegistration'])->name('account.processProfessionalRegistration');
        Route::get('/login',[AccountController::class,'login'])->name('account.login');
        Route::post('/authenticate',[AccountController::class,'authenticate'])->name('account.authenticate');
   });
    //Authenticated routes for the account section
    // Route::group(['middleware' => 'auth'],function(){
        Route::get('/profile',[AccountController::class,'profile'])->name('account.profile');
        Route::put('/update-profile',[AccountController::class,'updateProfile'])->name('account.updateProfile');
        Route::post('/update-profile-pic',[AccountController::class,'updateProfilePic'])->name('account.updateProfilePic');
        Route::get('/logout',[AccountController::class,'logout'])->name('account.logout');
        Route::get('/create-job',[AccountController::class,'createJob'])->name('account.createJob');
        Route::post('/save-job', [AccountController::class, 'saveJob'])->name('account.saveJob');
        Route::get('/my-jobs',[AccountController::class,'myJobs'])->name('account.myJobs');
        Route::get('/my-jobs/edit/{jobId}',[AccountController::class,'editJob'])->name('account.editJob');
        Route::post('/update-job/{jobId}', [AccountController::class, 'updateJob'])->name('account.updateJob');
        Route::post('/delete-job', [AccountController::class, 'deleteJob'])->name('account.deleteJob');
        Route::get('/my-job-applications', [AccountController::class, 'myJobApplications'])->name('account.myJobApplications');
        Route::post('/remove-job-application', [AccountController::class, 'removeJobs'])->name('account.removeJobs');
        Route::get('/saved-jobs', [AccountController::class, 'savedJobs'])->name('account.savedJobs');
        Route::post('/remove-saved-job', [AccountController::class, 'removeSavedJob'])->name('account.removeSavedJob');
        Route::post('/update-password', [AccountController::class, 'updatePassword'])->name('account.updatePassword');
        Route::get('/bank-details', [BankDetailsController::class, 'showBankDetails'])
         ->name('bank-details.show');
        Route::get('/bank-details/edit', [BankDetailsController::class, 'edit'])
         ->name('bank-details.edit');

    // Update details
         Route::post('/bank-details/update', [BankDetailsController::class, 'update'])
        ->name('bank-details.update');
         Route::get('/bank-details/add', [BankDetailsController::class, 'create'])
         ->name('bank-details.create');

    // Store new details
        Route::post('/bank-details', [BankDetailsController::class, 'store'])
            ->name('bank-details.store');

    // });
});






//
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('/contact/submit', [ContactController::class, 'submitForm'])->name('contact.submit');
Route::group(['prefix' => 'admin',
//  'middleware' => ['auth', 'check.admin']
], function() {
    Route::get('/conatct', [ContactController::class, 'showContacts'])->name('admin.contacts');
    Route::delete('/contact/{id}', [ContactController::class, 'deleteContact'])->name('admin.contact.delete');
    Route::get('/View/contacts/{id}', [ContactController::class, 'viewContact'])->name('View.contacts');
});


//
Route::get('/complaint', [ComplaintController::class, 'showForm'])->name('complaint.form');
Route::post('/contact', [ComplaintController::class, 'submitForm'])->name('complaint.submit');
Route::group(['prefix' => 'admin',
//  'middleware' => ['auth', 'check.admin']
], function() {
    Route::get('/complaints', [ComplaintController::class, 'showComplaints'])->name('admin.complaints');
    Route::get('/View/complaints/{id}', [ComplaintController::class, 'viewComplaints'])->name('View.complaints');
    Route::delete('/complaints/{id}', [ComplaintController::class, 'deleteComplaint'])->name('admin.complaints.delete');
});

//
Route::get('/list/professionals', [Listcontroller::class, 'listprofessional'])->name('list.professional');
Route::get('/list/job/{id}', [Listcontroller::class, 'listjobs'])->name('list.jobs');

//
Route::get('/Help', [QueryController::class, 'showQuerypage'])->name('Query.page');
Route::post('/Query/submit', [QueryController::class, 'submitQuery'])->name('Query.submit');
Route::group(['prefix' => 'admin',
//  'middleware' => ['auth', 'check.admin']
], function() {
    Route::get('/Query', [QueryController::class, 'showQuery'])->name('admin.Query');
    Route::get('/View/Query/{id}', [QueryController::class, 'viewquery'])->name('View.faq');
    Route::delete('/faq/{id}', [QueryController::class, 'deletequery'])->name('admin.faq.delete');
});

//
Route::get('/Review/{id}', [ReviewController::class, 'showReviewpage'])->name('Review.page');
Route::post('/Review/submit', [ReviewController::class, 'submitReview'])->name('Review.submit');
Route::group(['prefix' => 'admin',
//  'middleware' => ['auth', 'check.admin']
], function() {
    Route::get('/Review', [ReviewController::class, 'showReview'])->name('admin.Review');
    Route::get('/View/Review/{id}', [ReviewController::class, 'viewReview'])->name('View.Review');
    Route::delete('/Review/{id}', [ReviewController::class, 'deleteReview'])->name('admin.Review.delete');
});