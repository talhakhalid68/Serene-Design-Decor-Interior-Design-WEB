<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Service;
use App\Models\Project;
use App\Models\Blog;
use App\Models\ContactMessage;

class AdminController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    // Handle login authentication
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if (Auth::attempt($credentials)) {
       
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid email or password'])->withInput();
    }

    // Logout function
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }


    public function dashboard(Request $request)
    {
        $services=Service::where('status',1)->get();
        $projects=Project::where('status',1)->get();
        $blogs=Blog::where('status',1)->get();
        $contacts=ContactMessage::all();
        return view('admin.dashboard',compact('services','projects','blogs','contacts'));
    }
}


