<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the application dashboard tailored to user permissions.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user()->load('roles.permissions', 'bidangs');

        // Pengguna Pimpinan langsung diarahkan ke Dashboard Eksekutif
        if ($user->hasRole('pimpinan-kwarda') || $user->hasRole('pimpinan') || str_contains(strtolower($user->roles->pluck('name')->implode(' ')), 'pimpinan')) {
            return redirect()->route('eksekutif.index');
        }

        $activePeriod = PlanningPeriod::where('is_active', true)->first() ?? PlanningPeriod::latest('start_year')->first();

        $canAccessAll = $user->canAccessAllBidangs();
        $accessibleBidangIds = $user->accessibleBidangIds();
        $accessibleBidangs = $user->accessibleBidangs();

        $stats = [
            'is_global' => $canAccessAll,
            'total_users' => User::count(),
            'total_roles' => Role::count(),
            'total_periode' => PlanningPeriod::count(),
            'total_bidang' => $canAccessAll ? Bidang::where('is_active', true)->count() : count($accessibleBidangIds),
            'total_program' => $canAccessAll
                ? Program::count()
                : Program::whereIn('bidang_id', $accessibleBidangIds)->count(),
            'active_period_name' => $activePeriod ? $activePeriod->name : 'Belum Ditentukan',
            'accessible_bidangs' => $accessibleBidangs,
        ];

        return view('dashboard', compact('user', 'stats'));
    }
}
