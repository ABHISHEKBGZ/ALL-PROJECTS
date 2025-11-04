<?php

namespace App\Http\Controllers;

use App\Mail\JobNotificationEmail;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobType;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class JobsController extends Controller
{
    //this method will show jobs page
    public function index(Request $request){
        // $id=Auth::user()->id;
        $categories = Category::where('status',1)->get();
        $jobTypes = JobType::where('status',1)->get();
        // $user = User::where('id',$id)->first();
        $jobs = Job::where('status',1);
        //Search using keyword
        if (!empty($request->keyword)) {
           $jobs = $jobs->where(function($query) use ($request) {
            $query->orWhere('title','like','%'.$request->keyword.'%','keywords');
            $query->orWhere('keywords','like','%'.$request->keyword.'%','keywords');
           });
        }

        //Search using location
        if (!empty($request->location)) {
            $jobs = $jobs->where('location',$request->location);
        }

        //Search using category
        if (!empty($request->category)) {
            $jobs = $jobs->where('category_id',$request->category);
        }

        

         //Search using experience
        if (!empty($request->experience)) {
            $jobs = $jobs->where('experience',$request->experience);
        }
        $jobTypeArray = [];

        //Search using jobType
        if (!empty($request->jobType)) {
            $jobTypeArray = explode(',',$request->jobType);
            $jobs = $jobs->whereIn('job_type_id',$jobTypeArray);
        }

        $jobs = $jobs->with('jobType','category');
        if ( $request->sort == '0') {
            $jobs = $jobs->orderBy('created_at','ASC');
        }else{
            $jobs = $jobs->orderBy('created_at','DESC');
        }
        $jobs = $jobs->paginate(9);
        

        return view('front.jobs',[
            'categories' => $categories,
            'jobTypes' => $jobTypes,
            'jobs' => $jobs,
            'jobTypeArray' => $jobTypeArray,

        ]);
    }

    //this mehod will show job ditail page
    public function detail($id){
        
        $categories = Category::where('id',$id)->get();


        $job = Job::where([
        'id' => $id ,
        'status' =>1, 
        ])->with('jobType','category')->first();
        if ($job == null) {
            abort(404);
        }
        $count = 0;
        if (Auth::user()){
            $count = SavedJob::where([
            'user_id' => Auth::user()->id,
            'job_id' => $id
            ])->count();
        }

        //fetch applications
        $applications = JobApplication::where('job_id',$id)->with('user')->get();
        
        return view('front.jobDetail',['job' => $job,
                                        'count' => $count,
                                        'applications' => $applications,
                                        'categories' => $categories,
                                    ]);
    }

    public function applyJob(Request $request){
         $id = $request->id;
        $job = Job::where('id',$id)->first();

        //if job is not found in database 
        if ($job == null) {
            session()->flash('error','Job does not exist');
           return response()->json([
            'status' => false,
            'message' => 'Job does not exist'
           ]);
        }

        // you cannot apply on your own job
        $employer_id = $job->user_id;
        if ($employer_id == Auth::user()->id) {
            session()->flash('error','you cannot apply on your own job.');
            return response()->json([
                'status' => false,
                'message' => 'you cannot apply on your own job.'
            ]);
        }

        // you cannot apply on a job twise
        $jobApplicationCount  = JobApplication::where([
            'user_id' => Auth::user()->id,
            'job_id' => $id
        ])->count();

        if ($jobApplicationCount > 0) {
            session()->flash('error','you already applied on this job.');
            return response()->json([
                'status' => false,
                'message' => 'you already applied on this job.'
            ]);
        }

        $application = new JobApplication();
        $application->job_id = $id;
        $application->user_id = Auth::user()->id;
        $application->employer_id = $employer_id;
        $application->applied_date = now();
        $application->save();


        //send notification email  to employer
        $employer = User::where('id',$employer_id)->first();
        $mailData = [
            'employer' => $employer,
            'user' => Auth::user(),
            'job' => $job,
        ];
        session()->flash('success','you have successfully applied.');
            return response()->json([
                'status' => true,
                'message' => 'you have successfully applied.'
            ]);

        Mail::to($employer->email)->send(new JobNotificationEmail($mailData));
        
         
    }

    public function saveJob(Request $request) {
        $id = $request->id;
        $job = Job::find($id);
        //if job is not found in database 
        if ($job == null) {
            session()->flash('error','Job does not exist');
           return response()->json([
            'status' => false,
           ]);
        }

        

        // you cannot apply on a job twise
        $count  = SavedJob::where([
            'user_id' => Auth::user()->id,
            'job_id' => $id
        ])->count();

        if ($count  > 0) {
            session()->flash('error','you already saved  this job.');
            return response()->json([
                'status' => false,
            ]);
        }

        $savedjob = new SavedJob();
        $savedjob->job_id = $id;
        $savedjob->user_id = Auth::user()->id;
        $savedjob->save();

        session()->flash('success','you have Successfully saved this job.');
            return response()->json([ 
                'status' => true,
            ]);
    
    }

    
}
