<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountSettingController extends Controller
{
    /**
     * Display accounts management & admin settings (Mockup Gambar B.10).
     */
    public function index(Request $request)
    {
        $query = User::with('agent');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['admin', 'agent'])) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'])) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();

        // Agents available for linking (unlinked or active)
        $agents = Agent::orderBy('store_name', 'asc')->get();

        return view('admin.settings.index', compact('users', 'totalUsers', 'activeUsers', 'inactiveUsers', 'agents'));
    }

    /**
     * Update current logged in admin credentials.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil admin berhasil diperbarui.');
    }

    /**
     * Create a new user account (Admin or Agent) as per Gambar B.10.
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,agent',
            'agent_id' => 'nullable|exists:agents,id',
            'is_active' => 'required|boolean',
        ], [
            'username.unique' => 'Username telah digunakan, silakan pilih username lain.',
            'email.unique' => 'Email telah digunakan.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => (bool) $validated['is_active'],
        ]);

        // Link with selected agent if role is agent
        if ($validated['role'] === 'agent' && !empty($validated['agent_id'])) {
            $agent = Agent::find($validated['agent_id']);
            if ($agent) {
                $agent->user_id = $user->id;
                $agent->save();
            }
        }

        return redirect()->route('admin.settings.index')->with('success', "Akun '{$user->username}' berhasil dibuat.");
    }

    /**
     * Toggle active / inactive status of an account.
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang login.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $statusStr = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Akun '{$user->username}' berhasil {$statusStr}.");
    }

    /**
     * Reset password of an account to default (password123).
     */
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = Hash::make('password123');
        $user->save();

        return redirect()->back()->with('success', "Password untuk akun '{$user->username}' telah di-reset menjadi 'password123'.");
    }
}
