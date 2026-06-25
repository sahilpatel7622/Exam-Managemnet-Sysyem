<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Login Page
    public function login()
    {
        if (session()->has('user_logged_in')) {
            return redirect()->route('user.dashboard');
        }
        return view('user.login');
    }

    // Login
    public function login_store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_logged_in' => true,
            ]);

            return redirect()->route('user.dashboard')
            ->with('success', 'Login successful. Welcome '.$user->name.'!');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    // Register Page
    public function register()
    {
        if (session()->has('user_logged_in')) {
            return redirect()->route('user.dashboard');
        }
        return view('user.register');
    }

    // Register
    public function register_store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'number' => 'required|digits:10|unique:users,number',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'number' => $request->number,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.login')
            ->with('success', 'Registration Successful');
    }

    // Dashboard
    public function dashboard()
    {
        return view('user.dashboard');
    }

    // Logout
    public function logout()
    {
        session()->forget([
            'user_id',
            'user_name',
            'user_logged_in'
        ]);

        return redirect()->route('user.login')
            ->with('success', 'Logout Successfully');
    }

    // Profile
    public function profile()
    {
        $user = User::findOrFail(session('user_id'));
        return view('user.profile', compact('user'));
    }

    public function profile_update(Request $request)
    {
        $user = User::findOrFail(session('user_id'));
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:users,email,'.$user->id,
            'number' => 'required|digits:10|unique:users,number,'.$user->id,
        ]);
        if (
            $user->name == $request->name &&
            $user->email == $request->email &&
            $user->number == $request->number
        ) {
            return back()->with('error', 'No changes found.');
        }

        $user->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'number' => $request->number,
        ]);
        session(['user_name' => $request->name]);
        return back()->with('success', 'Profile updated successfully.');
    }

    public function change_password_update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail(session('user_id'));

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect');
        }
        if (Hash::check($request->password, $user->password)) {
            return back()->with('error', 'New password cannot be the same as the current password.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully');
    }

}