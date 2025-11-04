<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\confirm;

class UserController extends Controller
{
    public function index(){
        $users = User::orderBy('created_at','DESC')->paginate(10);
        return view('admin.users.list',[
            'users' => $users,
        ]);
    }

    public function edit($id){
        $user = User::findOrFail($id);
        
        return view('admin.users.edit',[
            'user' => $user,
        ]);
    }

    public function update($id,Request $request){
           
          $validator = Validator::make($request->all(),[
                'name'=> 'required|min:5|max:30',
                'email'=> 'required|email|unique:users,email,'.$id.',id',
            ]);

            if ($validator->passes()){
                $user = User::find($id);
                $user->name = $request->name;
                $user->email = $request->email;
                $user->designation = $request->designation;
                $user->mobile = $request->mobile;
                $user->role = (!empty($request->role)) ? $request->role : "user";
                $user->account_holder = $request->account_holder;
                $user->account_number = $request->account_number;
                $user->bank_name = $request->bank_name;
                $user->branch_code = $request->branch_code;
                $user->account_type = $request->account_type;
                $user->save();

                session()->flash('success','User information updated successfully.');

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
    
    
    public function destroy(Request $request){
        $id = $request->id;

        $user = User::find($id);

        if ($user == null) {
            session()->flash('error','User not found.');
            return response()->json([
                    'status' => false,
                ]);
        }
        elseif ($user->role == 'creater'){
                if ( $user->id == Auth::user()->id ) {
                        session()->flash('error','You cannot delete your own account');
                        return response()->json([
                        'status' => true,
                        ]);
                    }
                    else {
                        session()->flash('error','You cannot delete  Creater account');
                        return response()->json([
                        'status' => true,
                    ]);  
                    }
            
            
        }
        elseif ($user->role == 'admin' && Auth::user()->role != 'user') {
            if ($user == $id) {
               $user->delete();
                session()->flash('error','Your account deleted successfully.');
                return redirect('/');
            }
            else {
                $user->delete();
                session()->flash('error','Admin account deleted successfully.');
                return response()->json([
                    'status' => true,
                ]);  
            }
                
        }

        
        
        // elseif (Auth::user()->id != $id && Auth::user()->role == 'creater') {
        //      session()->flash('error','You cannot delete creator account');
        //     return response()->json([
        //         'status' => true,
        //     ]);  
        // }
         elseif (Auth::user()->role == 'creater' || Auth::user()->role == 'admin' ) {
            $user->delete();
            session()->flash('success','User deleted successfully.');
            return response()->json([
                    'status' => true,
                ]);
        }
         elseif (Auth::user()->role == 'user') {
            session()->flash('error','You can`t delete account');
            return response()->json([
                    'status' => true,
                ]);
        }
    }
}
