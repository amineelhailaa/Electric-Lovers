<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class OperatorController extends Controller
{
    public function index()
    {
        $operators = User::where('role', 'operator')
            ->withCount('assignedOrders')
            ->latest()
            ->paginate(20);

        return view('admin.operators.index', compact('operators'));
    }

    public function create()
    {
        return view('admin.operators.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'operator',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.operators.index')->with('success', __('operators.created'));
    }

    public function edit(User $operator)
    {
        abort_if($operator->role !== 'operator', 404);
        return view('admin.operators.edit', compact('operator'));
    }

    public function update(Request $request, User $operator)
    {
        abort_if($operator->role !== 'operator', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $operator->id,
            'phone' => 'nullable|string|max:20',
            'password' => ['nullable', Rules\Password::defaults()],
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $operator->update($data);

        return redirect()->route('admin.operators.index')->with('success', __('operators.updated'));
    }

    public function destroy(User $operator)
    {
        abort_if($operator->role !== 'operator', 404);

        // Unassign orders before deactivating
        $operator->assignedOrders()->update(['assigned_to' => null]);
        $operator->update(['is_active' => false]);

        return redirect()->route('admin.operators.index')->with('success', __('operators.deactivated'));
    }

    public function toggleActive(User $operator)
    {
        abort_if($operator->role !== 'operator', 404);

        $operator->update(['is_active' => !$operator->is_active]);

        // If deactivating, unassign their orders
        if (!$operator->is_active) {
            $operator->assignedOrders()->whereIn('status', ['pending'])->update(['assigned_to' => null]);
        }

        $status = $operator->is_active ? __('operators.activated') : __('operators.deactivated');
        return redirect()->route('admin.operators.index')->with('success', $status);
    }
}
