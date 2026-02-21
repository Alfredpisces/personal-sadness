<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function redirect()
    {
        $user = auth()->user();

        // Admin and Manager both go to manager dashboard
        if ($user->hasAnyRole(['admin', 'manager'])) {
            return redirect()->route('dashboard.manager');
        }

        if ($user->isCashier()) {
            return redirect()->route('dashboard.cashier');
        }

        if ($user->isBarista()) {
            return redirect()->route('dashboard.barista');
        }

        abort(403, 'No appropriate dashboard found for your role.');
    }

    public function manager(): View
    {
        $user = auth()->user();
        
        // Only allow admin and manager
        if (!$user->hasAnyRole(['admin', 'manager'])) {
            abort(403, 'Unauthorized access.');
        }

        return view('dashboard.manager');
    }

    public function cashier(): View
    {
        $user = auth()->user();
        
        // Only allow cashier
        if (!$user->isCashier()) {
            abort(403, 'Unauthorized access.');
        }

        return view('dashboard.cashier');
    }

    public function barista(): View
    {
        $user = auth()->user();
        
        // Only allow barista
        if (!$user->isBarista()) {
            abort(403, 'Unauthorized access.');
        }

        return view('dashboard.barista');
    }
}