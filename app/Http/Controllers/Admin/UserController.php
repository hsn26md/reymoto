<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $all = User::all();
        $stats = [
            'total' => $all->count(),
            'owner' => $all->where('role', 'pemilik')->count(),
            'admin' => $all->where('role', 'admin')->count(),
            'active' => $all->where('is_active', true)->count(),
            'suspended' => $all->where('is_active', false)->count(),
            'active_percent' => $all->count() ? round(($all->where('is_active', true)->count() / $all->count()) * 100, 1) : 0,
        ];

        $query = User::query();
        $status = $request->query('status', 'semua');
        if ($status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($status === 'suspended') {
            $query->where('is_active', false);
        }

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderByRaw("CASE role WHEN 'pemilik' THEN 1 ELSE 2 END")->orderBy('id', 'asc')->get();

        return view('admin.users.index', compact('users', 'stats', 'status', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,pemilik'],
            'can_manage_units' => ['nullable', 'boolean'],
            'can_manage_transactions' => ['nullable', 'boolean'],
            'can_view_finance' => ['nullable', 'boolean'],
        ]);

        $isOwner = $validated['role'] === 'pemilik';

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
            'can_manage_units' => $isOwner ? true : $request->boolean('can_manage_units'),
            'can_manage_transactions' => $isOwner ? true : $request->boolean('can_manage_transactions'),
            'can_view_finance' => $isOwner ? true : $request->boolean('can_view_finance'),
            'joined_at' => now(),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,pemilik'],
        ]);

        $isOwner = $validated['role'] === 'pemilik';

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'can_manage_units' => $isOwner ? true : $request->boolean('can_manage_units'),
            'can_manage_transactions' => $isOwner ? true : $request->boolean('can_manage_transactions'),
            'can_view_finance' => $isOwner ? true : $request->boolean('can_view_finance'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggle(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $user->update(['is_active' => !$user->is_active]);

        return redirect()->route('admin.users.index')->with('success', "Status akun {$user->name} berhasil diubah.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id() || $user->isOwner()) {
            return redirect()->route('admin.users.index')->with('error', 'Akun Pemilik atau akun aktif sendiri tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
