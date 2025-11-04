<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;

class Listcontroller extends Controller

{
    public function listprofessional(){
        $users = User::orderBy('created_at','DESC')->paginate(10);
        return view('front.listprofessional',[
            'users' => $users,
        ]);
    }

    public function listjobs($id){
        $user = User::findOrFail($id);
        $jobs = Job::where('user_id',$user->id)->with('jobType')->orderBy('created_at','DESC')->paginate(10);

       return view('front.listjob',[
        'user' => $user,
        'jobs' => $jobs,
       ]);
    }

   
    

}
