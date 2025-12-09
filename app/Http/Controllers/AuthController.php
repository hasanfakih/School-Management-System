<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AuthController extends Controller {
   // Show the login form
   public function showAdminLoginForm() {
      return view('admin.login');
   }

  //Retrieve the login form request(content of the login form) and examinate(check if exist in database) it 
  //If the account is accepted then open the admin dashboard page
  //If not, the controller will re-open the login form page with notification error message

  // Handle login request
  public function login(Request $request) {
     // Validate the login form data
     $request->validate([
         'email' => 'required|string|email', 
         'password' => 'required|string',
     ]);

    //Check if the password is correct according to the database (match pass)
     $admin = Admin::where('email', $request->email)->first();


        // Check if admin exists and password matches
        if ($admin && $request->password === $admin->password) {
            Auth::login($admin);
            return redirect()->route('admin.index'); // Redirect to admin dashboard
        }  


     //If login fails, generate a notification error message and back to login form
     return back()->withErrors([
         'email' => 'The provided credentials do not match our records.',
     ]);
   
  }

  //Logout process
  public function logout() {
      Auth::logout();
      return redirect('/');
  }
}

