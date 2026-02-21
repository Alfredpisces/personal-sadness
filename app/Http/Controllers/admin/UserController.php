<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Sale;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display staff index page (excluding managers)
     */
    public function index()
    {
        $staff = User::whereIn('role', ['barista', 'cashier'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('manager.staff.index', ['users' => $staff]);
    }

    /**
     * Get staff as JSON (excluding managers)
     */
    public function getStaff(Request $request)
    {
        $staff = User::whereIn('role', ['barista', 'cashier'])
            ->where('status', 'active')
            ->select('id', 'name', 'email', 'role', 'phone', 'created_at', 'updated_at')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'phone' => $user->phone,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                    'active' => true,
                ];
            });

        return response()->json($staff);
    }

    /**
     * Get staff performance metrics (excluding managers)
     */
    public function getStaffPerformance(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfDay());
        $endDate = $request->query('end_date', now()->endOfDay());

        $performance = User::whereIn('role', ['barista', 'cashier'])
            ->where('status', 'active')
            ->get()
            ->map(function ($user) use ($startDate, $endDate) {
                $sales = $user->sales()
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();

                $totalSales = $sales->sum('total');
                $orderCount = $sales->count();
                $averageSale = $orderCount > 0 ? $totalSales / $orderCount : 0;

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->role,
                    'total_sales' => $totalSales,
                    'order_count' => $orderCount,
                    'average_sale' => $averageSale,
                    'rating' => 5.0,
                ];
            });

        return response()->json($performance);
    }

    /**
     * Get individual staff sales
     */
    public function getStaffSales(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $startDate = $request->query('start_date', now()->startOfDay());
        $endDate = $request->query('end_date', now()->endOfDay());

        $sales = Sale::where('user_id', $id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'user' => $user->only('id', 'name', 'role'),
            'sales' => $sales,
            'total_sales' => $sales->sum('total'),
            'order_count' => $sales->count(),
        ]);
    }

    /**
     * Show the form for creating a new staff member (barista/cashier only)
     */
    public function create()
    {
        return view('manager.staff.create');
    }

    /**
     * Store a newly created staff member
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:barista,cashier'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'phone' => $validated['phone'] ?? null,
                'status' => 'active',
            ]);

            return redirect()->route('manager.staff.index')
                ->with('success', 'Staff member "' . $user->name . '" created successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withError('Error creating staff member: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing
     */
    public function edit(User $user)
    {
        // Only allow editing barista/cashier
        if (!in_array($user->role, ['barista', 'cashier'])) {
            abort(403, 'Unauthorized');
        }

        return view('manager.staff.edit', compact('user'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        // Only allow editing barista/cashier
        if (!in_array($user->role, ['barista', 'cashier'])) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:barista,cashier'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        try {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];
            $user->phone = $validated['phone'] ?? null;

            if ($request->filled('password')) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            return back()
                ->with('success', 'Staff member "' . $user->name . '" updated successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withError('Error updating staff member: ' . $e->getMessage());
        }
    }

    /**
     * Deactivate a user
     */
    public function deactivate(User $user)
    {
        if (!in_array($user->role, ['barista', 'cashier'])) {
            abort(403, 'Unauthorized');
        }

        try {
            $user->deactivate();

            return redirect()->route('manager.staff.edit', $user->id)
                ->with('success', 'Staff member "' . $user->name . '" has been deactivated.');
        } catch (\Exception $e) {
            return back()
                ->withError('Error deactivating staff member: ' . $e->getMessage());
        }
    }

    /**
     * Reactivate a user
     */
    public function reactivate(User $user)
    {
        if (!in_array($user->role, ['barista', 'cashier'])) {
            abort(403, 'Unauthorized');
        }

        try {
            $user->reactivate();

            return redirect()->route('manager.staff.edit', $user->id)
                ->with('success', 'Staff member "' . $user->name . '" has been reactivated.');
        } catch (\Exception $e) {
            return back()
                ->withError('Error reactivating staff member: ' . $e->getMessage());
        }
    }

    /**
     * Delete a user permanently
     */
    public function destroy(User $user)
    {
        if (!in_array($user->role, ['barista', 'cashier'])) {
            abort(403, 'Unauthorized');
        }

        try {
            $userName = $user->name;
            $user->delete();

            return redirect()->route('manager.staff.index')
                ->with('success', 'Staff member "' . $userName . '" has been permanently deleted!');
        } catch (\Exception $e) {
            return back()
                ->withError('Error deleting staff member: ' . $e->getMessage());
        }
    }
}
