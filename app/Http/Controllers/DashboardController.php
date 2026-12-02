<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Major;
use App\Models\Pkl;
use App\Support\Recommendation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load(['profile', 'skills', 'portfolios', 'majors', 'registrations.pkl']);

        $majors = Major::all()
            ->map(fn (Major $major) => (object) [
                'major' => $major,
                'score' => Recommendation::major($user, $major),
            ])
            ->sortByDesc('score')
            ->take(3)
            ->values();

        $pkls = Pkl::where('status', 'tersedia')->get()
            ->map(fn (Pkl $pkl) => (object) [
                'pkl' => $pkl,
                'score' => Recommendation::pkl($user, $pkl),
            ])
            ->sortByDesc('score')
            ->take(3)
            ->values();

        $careers = Career::all()
            ->map(fn (Career $career) => (object) [
                'career' => $career,
                'score' => Recommendation::career($user, $career),
            ])
            ->sortByDesc('score')
            ->take(3)
            ->values();

        $steps = [
            ['label' => 'Profil & potensi', 'done' => filled($user->profile?->minat) && filled($user->profile?->keahlian), 'route' => route('profile.edit')],
            ['label' => 'Pilihan jurusan', 'done' => $user->majors->isNotEmpty(), 'route' => route('majors.index')],
            ['label' => 'Skill', 'done' => $user->skills->isNotEmpty(), 'route' => route('skills.index')],
            ['label' => 'Portofolio', 'done' => $user->portfolios->isNotEmpty(), 'route' => route('portfolios.index')],
            ['label' => 'Pendaftaran PKL', 'done' => $user->registrations->isNotEmpty(), 'route' => route('pkls.index')],
        ];

        return view('dashboard', compact('user', 'majors', 'pkls', 'careers', 'steps'));
    }
}
