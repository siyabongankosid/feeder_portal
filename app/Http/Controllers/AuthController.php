<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(){
        return view("index");
    }

    function loginPost(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        if(Auth::attempt($credentials)){
            return redirect()->route('dashboard');
        }
        return redirect(route('index'))->with('error', 'Invalid email or password');
    }

    function signupPost(Request $request){
        $request->validate([
            'email'=> 'required|email|unique:users,email',
            'password' => 'required',
        ]);
        $admin = new User();
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);
        if($admin->save()){
            return redirect()->route('index');
        }
        return redirect(route("signup"))->with("error", "Failed to create an account");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    }
}
