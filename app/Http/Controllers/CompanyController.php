<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::all();
        return view('dashboard', compact('companies'));
    }

    public function show($id)
    {
        $company = Company::with('products')->findOrFail($id);
        return view('company.show', compact('company'));
    }

    public function create()
    {
        return view('company.create');


    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $image_path = $request->file('profile_image')->store('images', 'public');

        Company::create([
            'name' => $request->name,
            'profile_image' => $image_path,
            'user_id' => Auth::id()
        ]);
        return redirect()->route('company.index');
    }
}
