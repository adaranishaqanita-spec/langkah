<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Major;
use App\Models\Pkl;
use App\Models\Portfolio;
use App\Models\User;
use App\Support\Recommendation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function landing(Request $request): View
    {
        $featuredPkl = Pkl::where('status', 'tersedia')->latest()->take(3)->get();
        $counts = [
            'jurusan' => Major::count(),
            'pkl' => Pkl::where('status', 'tersedia')->count(),
            'karier' => Career::count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];

        $registeredPkl = collect();
        if ($request->user()?->role === 'siswa') {
            $registeredPkl = $request->user()->registrations()->pluck('pkl_id');
        }

        $showcase = Portfolio::with('user')->latest()->take(2)->get();

        return view('landing', compact('featuredPkl', 'counts', 'registeredPkl', 'showcase'));
    }

    public function howItWorks(Request $request): View
    {
        $user = $request->user();
        $recommendedMajor = null;

        if ($user?->role === 'siswa') {
            $user->load(['profile', 'skills']);
            $recommendedMajor = Major::all()
                ->map(fn (Major $major) => (object) ['major' => $major, 'score' => Recommendation::major($user, $major)])
                ->sortByDesc('score')
                ->first();
        }

        return view('cara-kerja', compact('recommendedMajor'));
    }
}
