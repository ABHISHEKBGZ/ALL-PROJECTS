<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function showReviewpage($id){
        $user = User::findOrFail($id);
        return view('front.review',[
            'user' => $user,
        ]);
    }

    public function submitReview(Request $request)
    {
        $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Review::create($request->all());

        return redirect()->back()->with('success', 'Thank You For Giving Review!');
    
    }
    public function showReview()
    {
        $user = Auth::user();

        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        // $Reviews = Review::oldest()->get(); // Fetch all suggestions
        // return view('admin.listReview', compact('Reviews'));
        return view('admin.listReview');
    }

    public function viewReview($id)
    {
        $user = Auth::user();
        // Only admin and creator can access
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }
        $Reviews = Review::where('id',$id)->get(); // Fetch all suggestions
        return view('admin.Reviewview', compact('Reviews'));
        
    }
    
    public function deleteReview($id)
    {
        $user = Auth::user();

        // Only admin or creator can delete
        if (!in_array($user->role, ['admin', 'creater'])) {
            abort(403, 'Unauthorized action.');
        }

        $Reviews = Review::findOrFail($id);
        $Reviews->delete();

        return redirect()->back()->with('success', 'Detail deleted successfully!');
    }
}
