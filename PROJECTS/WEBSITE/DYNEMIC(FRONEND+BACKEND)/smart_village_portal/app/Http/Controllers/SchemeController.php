<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scheme;
use Illuminate\Routing\Controller;

class SchemeController extends Controller {
    public function index() {
        $schemes = Scheme::all();
        return view('user.schemes', compact('schemes'));
    }

    public function create() {
        return view('admin.scheme_create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'eligibility' => 'required',
            'document' => 'nullable|file',
        ]);
        if ($request->hasFile('document')) {
            $data['document'] = $request->file('document')->store('documents', 'public');
        }
        Scheme::create($data);
        return redirect()->back()->with('success', 'Scheme added successfully');
    }
}
