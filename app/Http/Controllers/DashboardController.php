<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirect to appropriate dashboard based on user role
     */
    public function redirect()
{
    $user = auth()->user();

    if ($user->role === 'manager') {
        return redirect()->route('dashboard.manager');
    } elseif ($user->role === 'cashier') {
        return redirect()->route('dashboard.cashier');
    } elseif ($user->role === 'barista') {
        return redirect()->route('dashboard.barista');
    }

    // If role is missing/invalid, log out and show login page
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login')->withErrors([
        'role' => 'Your account has no valid role. Please contact admin.',
    ]);
}

    /**
     * Manager dashboard
     */
    public function manager()
    {
        // Verify user is manager
        if (auth()->user()->role !== 'manager') {
            abort(403, 'Unauthorized access');
        }

        return view('dashboard.manager');
    }

    /**
     * Cashier dashboard
     */
    public function cashier()
    {
        // Verify user is cashier
        if (auth()->user()->role !== 'cashier') {
            abort(403, 'Unauthorized access');
        }

        return view('dashboard.cashier');
    }

    /**
     * Barista dashboard
     */
    public function barista()
    {
        // Verify user is barista
        if (auth()->user()->role !== 'barista') {
            abort(403, 'Unauthorized access');
        }

        return view('dashboard.barista');
    }
}
