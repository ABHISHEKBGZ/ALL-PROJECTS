<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    public function index(){
       $applications = JobApplication::orderBy('created_at','DESC')
                                ->with('job','user','employer')
                                 ->paginate(10);
        return view('admin.job-applications.list',[
            'applications' => $applications,
        ]);
    }

     public function destroy(Request $request){
        $id = $request->id;
        $jobApplications = JobApplication::find($id);

        if ($jobApplications == null){
            session()->flash('error','Job application deleted or not found.');
            return response()->json([
                'status' => false,
            ]);
        }
        $jobApplications->delete();

         session()->flash('success','Job application deleted successfully.');
            return response()->json([
                'status' => true,
            ]);
    }
}
