<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Peran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountSettingController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['agen', 'peranRelasi']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('peran') && in_array($request->peran, ['Admin', 'Agen'])) {
            $query->where('peran', $request->peran);
        }

        if ($request->filled('status') && in_array($request->status, ['Aktif', 'Nonaktif'])) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('id_pengguna', 'desc')->paginate(10)->withQueryString();

        $totalUsers = User::count();
        $activeUsers = User::where('status', 'Aktif')->count();
        $inactiveUsers = User::where('status', 'Nonaktif')->count();

        $agents = Agent::orderBy('nama_toko', 'asc')->get();

        return view('admin.settings.index', compact('users', 'totalUsers', 'activeUsers', 'inactiveUsers', 'agents'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:pengguna,email,' . $user->id_pengguna . ',id_pengguna',
            'kata_sandi' => 'nullable|string|min:6|confirmed',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'kata_sandi.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        $user->nama_lengkap = $validated['nama_lengkap'];
        $user->email = $validated['email'];

        if (!empty($validated['kata_sandi'])) {
            $user->kata_sandi = Hash::make($validated['kata_sandi']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil admin berhasil diperbarui.');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:pengguna,username',
            'email' => 'required|email|max:255|unique:pengguna,email',
            'kata_sandi' => 'required|string|min:6',
            'id_agen' => 'nullable|exists:agen,id_agen',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username telah digunakan, silakan pilih username lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email telah digunakan.',
            'kata_sandi.required' => 'Kata sandi awal wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'id_agen.exists' => 'Data agen yang dipilih tidak valid.',
            'status.in' => 'Status akun harus Aktif atau Nonaktif.',
        ]);

        // Paksa peran menjadi 'Agen' di sisi backend agar tidak dapat dimanipulasi menjadi Admin
        $peranModel = Peran::where('kode_peran', 'agen')->firstOrFail();

        $user = User::create([
            'id_peran' => $peranModel->id_peran,
            'nama_lengkap' => $validated['nama_lengkap'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'kata_sandi' => Hash::make($validated['kata_sandi']),
            'peran' => 'Agen',
            'status' => $validated['status'],
        ]);

        if (!empty($validated['id_agen'])) {
            $agent = Agent::find($validated['id_agen']);
            if ($agent) {
                $agent->id_pengguna = $user->id_pengguna;
                $agent->save();
            }
        }

        return redirect()->route('admin.settings.index')->with('success', "Akun Agen '{$user->username}' berhasil dibuat.");
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id_pengguna === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang login.');
        }

        $user->status = $user->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $user->save();

        $statusStr = $user->status === 'Aktif' ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Akun '{$user->username}' berhasil {$statusStr}.");
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->kata_sandi = Hash::make('password123');
        $user->save();

        return redirect()->back()->with('success', "Kata sandi untuk akun '{$user->username}' telah di-reset menjadi 'password123'.");
    }
}
