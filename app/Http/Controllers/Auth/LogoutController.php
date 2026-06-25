<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Log out all possible guards (driver, admin, default) and redirect
     * to the custom landing/auth page.
     */
    public function logout(Request $request)
    {
        // Log out driver if logged in
        if (Auth::guard('driver')->check()) {
            Auth::guard('driver')->logout();
        }

        // Log out admin if logged in
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        // Log out default user guard if any
        if (Auth::check()) {
            Auth::logout();
        }

        // Invalidate session & regenerate token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to your custom auth/landing page (replace 'landing' if your route name differs)
        return redirect()->route('landing');
    }
}
