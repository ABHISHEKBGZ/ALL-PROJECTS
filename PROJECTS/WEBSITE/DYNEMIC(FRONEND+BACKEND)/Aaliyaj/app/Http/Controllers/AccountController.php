<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordEmail;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobType;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    //this method will show user register page
    public function registration(){
        return view('front.account.registration');
    }
    //This method will save user
  public function processRegistration(Request $request){
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:5|same:confirm_password',
        'confirm_password' => 'required',
        // 'role' => ,
    ]);

    if ($validator->passes()) {

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = (!empty($request->role)) ? $request->role : "user";
        $user->save();

        session()->flash('success','You have Registered Successfully');

        return response()->json([
            'status' => True,
            'errors' => []
        ]);
    } else {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }
}


    //this method will show user login page 
    public function login(){
        return view('front.account.login');
    }

    public function authenticate(Request $request){
            $validator = Validator::make($request->all(),[
                'email'=> 'required|email',
                'password'=> 'required'
            ]);

            if ($validator->passes()){
                if (Auth::attempt(['email' => $request->email,'password' => $request->password])){
                    return redirect()->route('account.profile');
                }else{
                    return redirect()->route('account.login')->with('error','Either email/password is incorrect');
                }
            }else{
                return redirect()
                ->route('account.login')
                ->withErrors($validator)
                ->withInput($request->only('email,'));
            }
    }

    public function profile(){
        $id=Auth::user()->id;
        $user = User::where('id',$id)->first();
        //$user = User::find($id);

        return view('front.account.profile',[
            'user' => $user
        ]);
    }

    public function updateProfile(Request $request){

        $id = Auth::user()->id;

        $validator = Validator::make($request->all(),[
            'name'=> 'required|min:5|max:30',
            'email'=> 'required|email|unique:users,email,'.$id.',id'
        ]);

        if ($validator->passes()){
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->designation = $request->designation;
            $user->mobile = $request->mobile;
            $user->location= $request->location;
            $user->save();

            session()->flash('success','Profile updated successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
    
    public function updateProfilePic(Request $request){
        
        $id = Auth::user()->id;

        $validator = Validator::make($request->all(),[
            'image'=> 'required|image'
        ]);

        if ($validator->passes()){
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = $id.'-'.time().'.'.$ext;
            $image->move(public_path('/profile_pic/'),$imageName);

            $sourcePath = public_path('/profile_pic/'.$imageName);
            // create new image instance (800 x 600)
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);

            // crop the best fitting 5:3 (600x360) ratio and resize to 600x360 pixel
            $image->cover(150, 150);
            $image->toPng()->save(public_path('/profile_pic/thumb/'.$imageName));

            //Delete old profile pic
            File::delete(public_path('/profile_pic/thumb/'.Auth::user()->iamge));
            File::delete(public_path('/profile_pic/'.Auth::user()->iamge));


            User::where('id',$id)->update(['image' =>$imageName ]);

            session()->flash('success','Profile picture Update successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);
        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    } 

    public function logout(){
        Auth::logout();
        return redirect()->route('account.login');
    }

    public function createJob(){
        $id=Auth::user()->id;
        $user = User::find($id);
        $categories = Category::orderBy('name','ASC')->where('status',1)->get();
        $jobTypes = JobType::orderBy('name','ASC')->where('status',1)->get();
        return view('front.account.job.create',[
            'categories' => $categories,
            'jobTypes'   => $jobTypes,
            'user' => $user,
        ]);
    }

    public function saveJob(Request $request){

        $rules = [
        'title' => 'required|min:5|max:100',
        'category' => 'required',
        'jobType' => 'required',
        'vacancy' => 'integer',
        // 'vacancy' => 'required|integer',
        'location' => 'required|max:50',
        'description' => 'required',
        ];

        $validator = Validator::make($request->all(),$rules);

        if ($validator->passes()){
            $id=Auth::user()->id;
            $user = User::find($id);
            $job = new Job();
            $job->title = $request->title;
            $job->category_id = $request->category;
            $job->job_type_id = $request->jobType;
            $job->user_id = Auth::user()->id;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualifications = $request->qualifications;
            $job->keywords = $request->keywords;
            $job->experience = $request->experience;
            $user->account_holder = $request->account_holder;
            $user->account_number = $request->account_number;
            $user->bank_name = $request->bank_name;
            $user->branch_code = $request->branch_code;
            $user->account_type = $request->account_type;
            $user->save();
            $job->save();

            session()->flash('success','Job Added Successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);
        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

    }

    public function myJobs(){

        $jobs = Job::where('user_id',Auth::user()->id)->with('jobType')->orderBy('created_at','DESC')->paginate(10);


       return view('front.account.job.my-jobs',[
        'jobs' => $jobs,
       ]);
    }

    public function editJob(Request $request, $id){
        $categories = Category::orderBy('name','ASC')->where('status',1)->get();
        $jobTypes = JobType::orderBy('name','ASC')->where('status',1)->get();
        $ida=Auth::user()->id;
        $user = User::find($ida);
        $job = Job::where([
            'user_id' => Auth::user()->id,
            'id' => $id
        ])->first();

        if ($job == null){
            abort(404);
        }

        return view('front.account.job.edit',[
            'categories' => $categories,
            'jobTypes' => $jobTypes,
            'job' => $job,
            'user' =>$user
        ]);
    }

    public function updateJob(Request $request, $id) {
        $rules = [
            'title' => 'required|min:5|max:100',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'integer',
            // 'vacancy' => 'required|integer',
            'location' => 'required|max:50',
            'description' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->passes()) {
            // Find the job by the provided $id (from route parameter)
            $job = Job::find($id);
            
            // Verify the job exists and belongs to the authenticated user
            if (!$job || $job->user_id != Auth::id()) {
                return response()->json([
                    'status' => false,
                    'errors' => ['Unauthorized action or job not found']
                ]);
            }

            // Update job details
            $job->title = $request->title;
            $job->category_id = $request->category;
            $job->job_type_id = $request->jobType;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualifications = $request->qualifications;
            $job->keywords = $request->keywords;
            $job->experience = $request->experience;
            $job->save();

            // Update user bank details (if needed)
            $user = Auth::user();
            $user->account_holder = $request->account_holder;
            $user->account_number = $request->account_number;
            $user->bank_name = $request->bank_name;
            $user->branch_code = $request->branch_code;
            $user->account_type = $request->account_type;
            $user->save();

            session()->flash('success', 'Job updated successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
    // public function updateJob(Request $request,$id){

    //     $rules = [
    //     'title' => 'required|min:5|max:100',
    //     'category' => 'required',
    //     'jobType' => 'required',
    //     'vacancy' => 'required|integer',
    //     'location' => 'required|max:50',
    //     'description' => 'required',
    //     ];

    //     $validator = Validator::make($request->all(),$rules);

    //     if ($validator->passes()){
    //         $id=Auth::user()->id;
    //         $user = User::find($id);
    //         $job = Job::find($id);
    //         $job->title = $request->title;
    //         $job->category_id = $request->category;
    //         $job->job_type_id = $request->jobType;
    //         $job->user_id = Auth::user()->id;
    //         $job->vacancy = $request->vacancy;
    //         $job->salary = $request->salary;
    //         $job->location = $request->location;
    //         $job->description = $request->description;
    //         $job->benefits = $request->benefits;
    //         $job->responsibility = $request->responsibility;
    //         $job->qualifications = $request->qualifications;
    //         $job->keywords = $request->keywords;
    //         $job->experience = $request->experience;
    //         $user->account_holder = $request->account_holder;
    //         $user->account_number = $request->account_number;
    //         $user->bank_name = $request->bank_name;
    //         $user->branch_code = $request->branch_code;
    //         $user->account_type = $request->account_type;
    //         $user->save();
    //         $job->save();

    //         session()->flash('success','Job updated Successfully.');

    //         return response()->json([
    //             'status' => true,
    //             'errors' => []
    //         ]);
    //     }else{
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $validator->errors()
    //         ]);
    //     }

    // }

    public function deleteJob(Request $request){
        $job = Job::where([
            'user_id' => Auth::user()->id,
            'id' => $request->jobId
        ])->first();

        if ($job == null){
            session()->flash('error','Either job deleted or not found.');
            return response()->json([
                'status' => true
            ]);
        }
        Job::where('id',$request->jobId)->delete();
          session()->flash('success','Job deleted successfully.');
          return response()->json([
                'status' => true
            ]);
        

        
    }

    public function myJobApplications(){
        $jobApplications = JobApplication::where('user_id',Auth::user()->id)
        ->with('Job','job.jobType','job.applications')
        ->orderBy('created_at','DESC')
        ->paginate(10);

        return view('front.account.job.my-job-applications',[
            'jobApplications' => $jobApplications,
        ]);
        
    }

    public function removeJobs(Request $request){
        $jobApplications = JobApplication::where([
            'id' => $request->id,
            'user_id' => Auth::user()->id,
        ])->first();

        if ($jobApplications == null){
            session()->flash('error','Job application not found.');
            return response()->json([
                'status' => false,
            ]);
        }
        JobApplication::find($request->id)->delete();

         session()->flash('success','Job application removed successfully.');
            return response()->json([
                'status' => true,
            ]);
    }

    public function savedJobs(){
        //   $jobApplications = JobApplication::where('user_id',Auth::user()->id)
        // ->with('Job','job.jobType','job.applications')->paginate(10);

        $savedJobs = SavedJob::where([
            'user_id' => Auth::user()->id
        ])->with('Job','job.jobType','job.applications')
        ->orderBy('created_at','DESC')
        ->paginate(10);

        return view('front.account.job.saved-jobs',[
            'savedJobs' => $savedJobs ,
        ]);
    }

    public function removeSavedJob(Request $request){
        $savedJob = SavedJob::where([
            'id' => $request->id,
            'user_id' => Auth::user()->id,
        ])->first();

        if ($savedJob == null){
            session()->flash('error','Job not found.');
            return response()->json([
                'status' => false,
            ]);
        }
        SavedJob::find($request->id)->delete();

         session()->flash('success','Job  removed successfully.');
            return response()->json([
                'status' => true,
            ]);
    }

    public function updatePassword(Request $request){
        $validator = Validator::make($request->all(),[
            'old_password' => 'required',
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        if (Hash::check($request->old_password,Auth::user()->password) == false) {
                session()->flash('error','Your old password is incurrect.');
                return response()->json([
                    'status' => true
                ]);
        }

        $user = User::find(Auth::user()->id);
        $user->password = Hash::make($request->new_password);
        $user->save();

        session()->flash('success','Your password updated  successfully.');
                return response()->json([
                    'status' => true
                ]);
    }

    public function forgotPassword(){
        return view('front.account.forgot-password');
    }

    public function processForgotPassword(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
           return redirect()->route('account.forgotPassword')->withInput()->withErrors($validator);
        }

        $token = Str::random(60);

        \DB::table('password_reset_tokens')->where('email',$request->email)->delete();

        \DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now(),
        ]);

        //send email here
        $user = User::where('email',$request->email)->first();
        $mailData = [
            'token' => $token,
            'user' => $user,
            'subject' => 'You have requested to change your password.',

        ];
        Mail::to($request->email)->send(new ResetPasswordEmail($mailData ));
        return redirect()->route('account.forgotPassword')->with('success','Reset password email has been sent to your inbox.');

    }

    public function resetPassword($tokenString){
        $token = \DB::table('password_reset_tokens')->where('token',$tokenString)->first();

        if ($token == null) {
         return redirect()->route('account.forgotPassword')->with('error','Invailid token.');
        }

        return view('front.account.reset-password',[
            'tokenString' => $tokenString,
        ]);
    }

    public function processResetPassword(Request $request){
        $token = \DB::table('password_reset_tokens')->where('token',$request->token)->first();

        if ($token == null) {
         return redirect()->route('account.forgotPassword')->with('error','Invailid token.');
        }
         
         $validator = Validator::make($request->all(),[
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
           return redirect()->route('account.resetPassword',$request->token)->withErrors($validator);
        } 

        User::where('email',$token->email)->update([
            'password' => Hash::make($request->new_password)
        ]);
        return redirect()->route('account.login')->with('success','You have successfully changed your password .');
    }


    public function bankDetail(){
        try {
            $user = Auth::user();
            
            // Verify user has bank details set
            if (!$user->account_number) {
                return redirect()->back()->with('error', 'Bank details not found');
            }

            // Prepare the data with proper security measures
            $bankDetails = [
                'account_holder' => $user->account_holder,
                'bank_name' => $user->bank_name,
                'account_number' => '••••' . substr(decrypt($user->account_number), -4), // Show only last 4 digits
                'branch_code' => $user->branch_code,
                'account_type' => $user->account_type,
                'updated_at' => $user->updated_at->format('m/d/Y')
            ];

            return view('account.bank-details', [
                'bankDetails' => $bankDetails,
                'user' => $user
            ]);

        } catch (\Exception $e) {
            Log::error('Bank detail view error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load bank details');
        }
    }

    public function wallet(){
        $user = Auth::user();

        // Get payments sent by this user (when they paid for jobs)
        $sentPayments = \App\Models\Payment::where('user_id', $user->id)->with('job')->get();

        // Get payments received by this user (when someone paid for their jobs)
        $receivedPayments = \App\Models\Payment::whereHas('job', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with('job')->get();

        // Calculate totals
        $totalSent = $sentPayments->where('status', 'completed')->sum(function($payment) {
            return $payment->job->salary;
        });

        $totalReceived = $receivedPayments->where('status', 'completed')->sum(function($payment) {
            return $payment->job->salary;
        });

        // Calculate pending counts
        $pendingSent = $sentPayments->where('status', 'pending')->count();
        $pendingReceived = $receivedPayments->where('status', 'pending')->count();

        // Get recent transactions for both sent and received
        $recentSentTransactions = $sentPayments->sortByDesc('created_at')->take(10);
        $recentReceivedTransactions = $receivedPayments->sortByDesc('created_at')->take(10);

        return view('front.account.wallet', [
            'totalSent' => $totalSent,
            'totalReceived' => $totalReceived,
            'pendingSent' => $pendingSent,
            'pendingReceived' => $pendingReceived,
            'recentSentTransactions' => $recentSentTransactions,
            'recentReceivedTransactions' => $recentReceivedTransactions,
            'user' => $user,
            'isWorkperson' => $user->role != 'user'
        ]);
    }

    //this method will show professional register page
    public function professionalRegistration(){
        return view('front.account.professional-registration');
    }
    //This method will save user
  
    //This method will save professional user
    public function processProfessionalRegistration(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|same:confirm_password',
            'confirm_password' => 'required',
            'pan_number' => 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'date_of_birth' => 'required|date|before:today',
            'role' => 'required|in:workperson',
        ]);

        if ($validator->passes()) {

            // Verify PAN number with Eko India API
            $panVerification = $this->verifyPanWithEko($request->pan_number, $request->name, $request->date_of_birth);

            if (!$panVerification['status']) {
                return response()->json([
                    'status' => false,
                    'errors' => ['pan_number' => ['PAN verification failed: ' . $panVerification['message']]]
                ]);
            }

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->role = $request->role;
            $user->pan_number = $request->pan_number;
            $user->date_of_birth = $request->date_of_birth;
            $user->pan_verified = true; // Mark PAN as verified
            $user->save();

            session()->flash('success','You have Registered as Professional Successfully');

            return response()->json([
                'status' => True,
                'errors' => []
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }


    // Method to verify PAN with Eko India API
    private function verifyPanWithEko($panNumber, $name, $dateOfBirth)
    {
        try {
            $response = Http::post('https://api.eko.in/verify-pan', [
                'pan' => $panNumber,
                'name' => $name,
                'dob' => $dateOfBirth,
                'api_key' => config('services.eko.api_key')
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'status' => $data['status'] ?? false,
                    'message' => $data['message'] ?? 'Verification failed'
                ];
            }

            return [
                'status' => false,
                'message' => 'API request failed'
            ];
        } catch (\Exception $e) {
            Log::error('PAN verification error: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Verification service unavailable'
            ];
        }
    }
}

