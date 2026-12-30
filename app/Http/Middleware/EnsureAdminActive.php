<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminActive
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi pemilik showroom.',
            ]);
        }

        if ($permission === 'owner' && !$user->isOwner()) {
            return redirect()->route('admin.units.index')->with('error', 'Halaman ini hanya dapat diakses oleh akun Pemilik.');
        }

        if ($permission === 'finance' && !$user->canViewFinance()) {
            return redirect()->route('admin.units.index')->with('error', 'Akses laporan keuangan dibatasi hanya untuk Pemilik atau staf yang berwenang.');
        }

        if ($permission === 'units' && !$user->isOwner() && !$user->can_manage_units) {
            return redirect()->route('admin.transactions.index')->with('error', 'Anda tidak memiliki akses ke modul Unit & Stok.');
        }

        if ($permission === 'transactions' && !$user->isOwner() && !$user->can_manage_transactions) {
            return redirect()->route('admin.units.index')->with('error', 'Anda tidak memiliki akses ke modul Transaksi.');
        }

        return $next($request);
    }
}
