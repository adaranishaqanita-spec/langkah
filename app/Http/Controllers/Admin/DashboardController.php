<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Pkl;
use App\Models\PklRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $stats = [
            'siswa' => User::where('role', 'siswa')->count(),
            'major' => Major::count(),
            'pkl' => Pkl::count(),
            'pendaftar' => PklRegistration::count(),
        ];

        $recent = PklRegistration::with(['user', 'pkl'])->latest('tanggal_daftar')->take(6)->get();

        $months = collect(range(5, 0))->map(function ($i) {
            $date = now()->startOfMonth()->subMonths($i);

            return (object) [
                'label' => $date->translatedFormat('M'),
                'count' => PklRegistration::whereYear('tanggal_daftar', $date->year)
                    ->whereMonth('tanggal_daftar', $date->month)
                    ->count(),
            ];
        });

        $max = max(1, $months->max('count'));
        $pendingCount = PklRegistration::where('status', 'menunggu')->count();

        return view('admin.dashboard', compact('stats', 'recent', 'months', 'max', 'pendingCount'));
    }
}
