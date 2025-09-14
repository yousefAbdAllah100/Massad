<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerform()
    {
        return view('Auth.registerform');
    }
    public function register(Request $request)
    {
       $request->validate([
           'name' => 'required',
           'email' => 'required|email|unique:users',
           'password' => 'required|min:6',

       ]);


        $user= User::create([
          'name'=>$request->name,
          'email'=>$request->email,
          'password'=>Hash::make($request->password),
          'role'=>$request->role
       ]);



        // $user->save();
      Auth::login($user);
      if($user->role == 'company') {
          return redirect()->route('company.create');
      }
      return redirect()->route('dashboard');
    }
    public function loginform()
    {
        return view('Auth.loginform');

    }
    public function login(Request $request)
    {
       $data= $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',

        ]);

        if(auth::attempt($data)){
            $request->session()->regenerate();
            if(auth()->user()->role=='company') {
                return redirect()->route('company.create');
            }
            return redirect()->route('dashboard');
        }
        return back()->withErrors([
            'email'=>'email or password غير صحيح',
        ]);

    }
    public function logout(Request $request ){
        auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');


        }}



