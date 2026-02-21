<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function redirect(): \Illuminate\Http\RedirectResponse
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
        return view('dashboard.manager');
    }

    public function cashier(): View
    {
        return view('dashboard.cashier');
    }

    public function barista(): View
    {
        return view('dashboard.barista');
    }
}