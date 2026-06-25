<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DriverAuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.driver-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:drivers',
            'phone' => 'required|unique:drivers',
            'password' => 'required|min:6|confirmed',
        ]);

        Driver::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => 'pending',
        ]);

        // return redirect()->route('driver.login')->with('success', 'Registration successful! Wait for admin approval.');
        return redirect('/#driver-login')->with('success', 'Registration submitted. Wait for admin approval.');

    }

    public function showLoginForm()
    {
        return view('auth.driver-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('driver')->attempt($credentials)) {
            $driver = Auth::guard('driver')->user();
            if ($driver->status !== 'accepted') {
                Auth::guard('driver')->logout();
                return back()->withErrors(['email' => 'Your account is not approved yet.']);
            }
            return redirect()->route('driver.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout()
    {
        Auth::guard('driver')->logout();
        return redirect()->route('driver.login');
    }
}
