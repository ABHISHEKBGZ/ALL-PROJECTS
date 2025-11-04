<?php

namespace App\Http\Controllers;

use App\Models\suggestion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueryController extends Controller
{
    public function showQuerypage(){
        $user = Auth::user();
        return view('front.listquery',[
            'user' => $user,
        ]);
    }

    public function submitQuery(Request $request)
    {
        $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        suggestion::create($request->all());

        return redirect()->back()->with('success', 'Your Query has been sent successfully!');
    }

    public function showQuery()
    {
        $user = Auth::user();

        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        $suggestions = suggestion::oldest()->get(); // Fetch all suggestions
        return view('admin.listfaq', compact('suggestions'));
    }

    public function viewquery($id)
    {
        $user = Auth::user();
        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }
        $suggestions = suggestion::where('id',$id)->get(); // Fetch all suggestions
        return view('admin.faqview', compact('suggestions'));
        
    }
    
    public function deletequery($id)
    {
        $user = Auth::user();

        // Only admin or creator can delete
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        $suggestions = suggestion::findOrFail($id);
        $suggestions->delete();

        return redirect()->back()->with('success', 'Query deleted successfully!');
    }
}
