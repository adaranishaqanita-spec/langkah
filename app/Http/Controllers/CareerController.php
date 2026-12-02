<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Support\Recommendation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['profile', 'skills']);

        $careers = Career::query()
            ->when($request->filled('q'), fn ($query) => $query->where('nama_karier', 'like', '%'.$request->q.'%'))
            ->when($request->filled('bidang'), fn ($query) => $query->where('bidang', $request->bidang))
            ->get()
            ->map(fn (Career $career) => (object) [
                'career' => $career,
                'score' => Recommendation::career($user, $career),
            ])
            ->sortByDesc('score')
            ->values();

        $bidang = Career::query()->distinct()->orderBy('bidang')->pluck('bidang');

        return view('careers.index', compact('careers', 'bidang'));
    }
}
