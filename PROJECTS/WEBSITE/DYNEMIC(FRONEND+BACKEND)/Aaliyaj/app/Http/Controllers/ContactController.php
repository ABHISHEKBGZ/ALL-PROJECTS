<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function showForm()
    { 
        $user = Auth::user();
        return view('contact',[
            'user' => $user,
        ]);
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($request->all());

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
    public function showContacts()
    {
        $user = Auth::user();

        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        $contacts = Contact::latest()->get(); // Fetch all complaints
        return view('admin.contacts', compact('contacts'));
    }
    public function viewContact($id)
    {
        $user = Auth::user();

        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }
        $contacts = Contact::where('id',$id)->get(); // Fetch all complaints
        return view('admin.contactview', compact('contacts'));
        
    }
    public function deleteContact($id)
    {
        $user = Auth::user();

        // Only admin or creator can delete
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Detail deleted successfully!');
    }
    }
