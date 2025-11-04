<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BankDetailsController extends Controller
{
       public function create()
    {
        // Check if already has bank details
        if (Auth::user()->account_number) {
            return redirect()->route('bank-details.show')
                   ->with('info', 'You already have bank details on file');
        }

        return view('bank-details.create');
    }

    // Store new bank details
    public function store(Request $request)
    {
        $rules = [
            'account_holder' => 'required|string|max:255',
            'account_number' => 'required|string|max:20|regex:/^[0-9]+$/',
            'bank_name' => 'required|string|max:255',
            'branch_code' => 'required|string|max:50',
            'account_type' => 'required|in:savings,checking,business',
        ];
       
        $validator = Validator::make($request->all(),$rules);
        if ($validator->passes()){
            $id=Auth::user()->id;
            $user = User::find($id);
            $user->account_holder = $request->account_holder;
            $user->account_number = $request->account_number;
            $user->bank_name = $request->bank_name;
            $user->branch_code = $request->branch_code;
            $user->account_type = $request->account_type;
            $user->save();

            session()->flash('success','Job Added Successfully.');
        
             return redirect()->route('bank-details.show')->with('success', 'Bank details added successfully!');
        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
        
    }
   public function showBankDetails()
    {
        $user = Auth::user();
        
        // Check if any bank detail exists
        if (!$user->account_holder && !$user->account_number && 
            !$user->bank_name && !$user->branch_code && !$user->account_type) {
            return view('bank-details.show', ['details' => null]);
        }

        // Prepare details (mask account number)
        $details = [
            'account_holder' => $user->account_holder,
            'account_number' => $user->account_number,
            'bank_name' => $user->bank_name,
            'branch_code' => $user->branch_code,
            'account_type' => $user->account_type
        ];

        return view('bank-details.show', ['details' => $details]);
    }

    public function edit()
{
        $ida=Auth::user()->id;
        $user = User::find($ida);

        if ($user == null){
            abort(404);
        }

        return view('bank-details.edit',[
            'user' =>$user
        ]);
}

public function update(Request $request)
{
    $rules = [
            'account_holder' => 'required|string|max:255',
            'account_number' => 'required|string',
            'bank_name' => 'required|string|max:255',
            'branch_code' => 'required|string|max:50',
            'account_type' => 'required|in:savings,checking,business',
        ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->passes()) {
           $ida=Auth::user()->id;
            $user = User::find($ida);
            $user->account_holder = $request->account_holder;
            $user->account_number = $request->account_number;
            $user->bank_name = $request->bank_name;
            $user->branch_code = $request->branch_code;
            $user->account_type = $request->account_type;
            $user->save();
    
    session()->flash('success', 'Job updated successfully.');
    return redirect()->route('bank-details.show')->with('success', 'Bank details added successfully!');
    } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
    }

}
}
