<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    // ── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total'     => User::count(),
            'admins'    => User::where('role', 'admin')->count(),
            'hr'        => User::where('role', 'hr')->count(),
            'accounts'  => User::where('role', 'accounts')->count(),
            'employees' => User::where('role', 'employee')->count(),
            'active'    => User::where('is_active', true)->count(),
            'inactive'  => User::where('is_active', false)->count(),
        ];

        $recentUsers    = User::latest()->take(5)->get();
        $recentActivity = ActivityLog::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentActivity'));
    }

    // ── User List ─────────────────────────────────────────────────────────────

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    // ── Create User Form ──────────────────────────────────────────────────────

    public function createUser()
    {
        return view('admin.users.create');
    }

    // ── Store User ────────────────────────────────────────────────────────────

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users,email'],
            'employee_id' => ['nullable', 'string', 'unique:users,employee_id'],
            'department'  => ['nullable', 'string', 'max:100'],
            'role'        => ['required', Rule::in(['admin', 'hr', 'accounts', 'employee'])],
            'password'    => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'is_active'   => ['boolean'],
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        User::create($data);

        ActivityLog::record('created_user', $data['name'], "Role: {$data['role']}");

        return redirect()->route('admin.users')
            ->with('success', "User \"{$data['name']}\" created successfully.");
    }

    // ── Edit User Form ────────────────────────────────────────────────────────

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // ── Update User ───────────────────────────────────────────────────────────

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'employee_id' => ['nullable', 'string', Rule::unique('users')->ignore($user->id)],
            'department'  => ['nullable', 'string', 'max:100'],
            'role'        => ['required', Rule::in(['admin', 'hr', 'accounts', 'employee'])],
            'is_active'   => ['boolean'],
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Password::min(8)->letters()->numbers()],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);

        ActivityLog::record('updated_user', $user->name, "Role: {$data['role']}");

        return redirect()->route('admin.users')
            ->with('success', "User \"{$user->name}\" updated successfully.");
    }

    // ── Delete User ───────────────────────────────────────────────────────────

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::record('deleted_user', $name);

        return redirect()->route('admin.users')
            ->with('success', "User \"{$name}\" has been deleted.");
    }

    // ── Toggle Active Status ──────────────────────────────────────────────────

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['status' => 'You cannot deactivate your own account.']);
        }

        $user->update(['is_active' => ! $user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';

        ActivityLog::record('toggled_user', $user->name, ucfirst($status));

        return back()->with('success', "User \"{$user->name}\" has been {$status}.");
    }

    // ── Activity Log ──────────────────────────────────────────────────────────

    public function activity()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(25);

        return view('admin.activity', compact('logs'));
    }
}
