<?php

namespace App\Http\Controllers;

use App\Models\complaint;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function showForm()
    {
        $user = Auth::user();
        return view('complaint',[
            'user' => $user,
        ]);
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        complaint::create($request->all());

        return redirect()->back()->with('success', 'Your Complaint has been sent successfully!');
    }
    public function showComplaints()
    {
        $user = Auth::user();

        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        $complaints = complaint::latest()->get(); // Fetch all complaints
        return view('admin.complaints', compact('complaints'));
    }
    public function viewComplaints($id)
    {
        $user = Auth::user();
        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }
        $complaints = complaint::where('id',$id)->get(); // Fetch all complaints
        return view('admin.complaintview', compact('complaints'));
        
    }
    public function deleteComplaint($id)
    {
        $user = Auth::user();

        // Only admin or creator can delete
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        $complaint = complaint::findOrFail($id);
        $complaint->delete();

        return redirect()->back()->with('success', 'Complaint deleted successfully!');
    }
    }
