<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

       $user = User::where('email', $request->email)->first();

    if ($user && \Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {

        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect('/dashboard')->with('success', 'Login successful!');
    }
     return back()->withErrors(['error' => 'Invalid Credentials'])->onlyInput('email');

    }


    public function logout(){
        session()->flush();
        return redirect('/login');
    }

    public function view(){
        return view('register');
    }
   public function register(Request $request)
{
    // ✅ 1. Validate input
    $request->validate([
        'username' => 'required|string|max:255',
        'email' => 'required',
        'password' => 'required|confirmed|min:6',
        'mobile' => 'required|digits:10|unique:users,mobile',
        'address' => 'required|string|max:255',
        'state' => 'required|string|max:100',
        'city' => 'required|string|max:100',
        'pincode' => 'required|digits:6'
    ]);

    // ✅ 2. Create user in 'users' table
    $user = User::create([
        'name' => $request->username,
        'email' => $request->email,
        'mobile' => $request->mobile,
        'password' => Hash::make($request->password),
        'role' => 3, // Regular user
    ]);

    // ✅ 3. Insert details into 'user_details' table
    UserDetail::create([
        'user_id' => $user->id,
        'username' => $request->username,
        'address' => $request->address,
        'state' => $request->state,
        'city' => $request->city,
        'pincode' => $request->pincode,
    ]);

    // ✅ 4. Redirect or respond
    return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
}


}
