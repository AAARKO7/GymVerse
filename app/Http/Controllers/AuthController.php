<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    // Show the signup form
    public function viewSignup()
    {
        return view('pages.signup');
    }

    // Handle signup form submission
    public function signup(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'min:3'],
            'email'    => ['required', 'email', 'unique:users'],
            'phone'    => ['required'],
            'password' => ['required', 'min:6', 'confirmed'],
            'age'      => ['nullable', 'integer', 'min:10', 'max:100'],
            'gender'   => ['nullable', 'string', 'in:Male,Female'],
            'height'   => ['nullable', 'integer', 'min:50', 'max:250'],
            'weight'   => ['nullable', 'numeric', 'min:20', 'max:300'],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => $request->password,
            'age'      => $request->age,
            'gender'   => $request->gender,
            'height'   => $request->height,
            'weight'   => $request->weight,
        ]);

        Alert::success('Welcome!', 'Account created. Please log in.');
        return redirect()->route('login');
    }

    // Handle login form submission
    public function loginCheck(Request $request)
    {
        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            if (Auth::user()->isAdmin == 1) {
                Alert::success('Welcome Back!', 'Admin login successful.');
            } else {
                Alert::success('Welcome Back!', 'Login successful.');
            }
            return redirect()->route('home');
        }

        return redirect()->back()
            ->withErrors([
                'email' => 'The email or password you entered is incorrect.',
            ])
            ->withInput($request->only('email'));
    }

    // Handle logout
    public function logout()
    {
        Auth::logout();
        Alert::success('Goodbye!', 'You have been logged out.');
        return redirect()->route('login');
    }

    // Show the user profile dashboard
    public function viewProfile()
    {
        $bookings = Auth::user()->bookings()->with('service')->latest()->get();
        return view('pages.profile', compact('bookings'));
    }

    // Handle profile update
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'   => ['required', 'min:3'],
            'phone'  => ['required'],
            'age'    => ['nullable', 'integer', 'min:10', 'max:100'],
            'gender' => ['nullable', 'string', 'in:Male,Female'],
            'height' => ['nullable', 'integer', 'min:50', 'max:250'],
            'weight' => ['nullable', 'numeric', 'min:20', 'max:300'],
        ]);

        $user->update([
            'name'   => $request->name,
            'phone'  => $request->phone,
            'age'    => $request->age,
            'gender' => $request->gender,
            'height' => $request->height,
            'weight' => $request->weight,
        ]);

        Alert::success('Profile Updated', 'Your profile details have been saved.');
        return redirect()->back();
    }

    // Handle password update
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'min:6', 'confirmed'],
        ]);

        $user->update([
            'password' => $request->password,
        ]);

        Alert::success('Password Changed', 'Your password has been updated successfully.');
        return redirect()->back();
    }
}

