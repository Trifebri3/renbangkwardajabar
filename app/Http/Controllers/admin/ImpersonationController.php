<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    /**
     * Masuk (impersonate) sebagai akun pengguna lain.
     * Hanya dapat dilakukan oleh Administrator atau pengguna yang sedang dalam sesi impersonasi aktif.
     */
    public function impersonate(Request $request, User $user): RedirectResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        $isImpersonating = session()->has('impersonator_id');
        $isAdmin = $currentUser->hasRole('admin') || $currentUser->hasRole('administrator');

        if (! $isAdmin && ! $isImpersonating) {
            abort(403, 'Hanya Administrator yang berhak menggunakan fitur impersonasi.');
        }

        if ($user->id === $currentUser->id) {
            return back()->with('error', 'Anda sudah login sebagai akun ini.');
        }

        // Catat ID admin pertama yang memulai impersonasi
        if (! session()->has('impersonator_id')) {
            session(['impersonator_id' => $currentUser->id]);
            session(['impersonator_name' => $currentUser->name]);
        }

        Auth::login($user);

        $bidangInfo = $user->bidangs->isNotEmpty()
            ? ' (Pengelola: '.$user->bidangs->pluck('name')->implode(', ').')'
            : '';

        return redirect()->route('dashboard')
            ->with('success', "Mode Impersonasi Aktif: Anda sekarang masuk sebagai '{$user->name}'{$bidangInfo}.");
    }

    /**
     * Keluar dari sesi penyamaran dan kembali ke akun Administrator asli.
     */
    public function leave(Request $request): RedirectResponse
    {
        if (! session()->has('impersonator_id')) {
            return redirect()->route('dashboard');
        }

        $adminId = session()->pull('impersonator_id');
        session()->forget('impersonator_name');

        $adminUser = User::find($adminId);

        if ($adminUser) {
            Auth::login($adminUser);

            return redirect()->route('admin.users.index')
                ->with('success', 'Sesi impersonasi diakhiri. Anda telah kembali ke akun Administrator.');
        }

        return redirect()->route('login');
    }
}
