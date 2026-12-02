<?php

namespace App\Http\Controllers;

use App\Models\Pkl;
use App\Support\Recommendation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PklController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['profile', 'skills', 'registrations']);

        $pkls = Pkl::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('nama_perusahaan', 'like', '%'.$request->q.'%')
                        ->orWhere('posisi', 'like', '%'.$request->q.'%')
                        ->orWhere('lokasi', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('lokasi'), fn ($query) => $query->where('lokasi', $request->lokasi))
            ->when($request->input('status') !== 'semua', fn ($query) => $query->where('status', 'tersedia'))
            ->get()
            ->map(fn (Pkl $pkl) => (object) [
                'pkl' => $pkl,
                'score' => Recommendation::pkl($user, $pkl),
            ])
            ->sortByDesc('score')
            ->values();

        $lokasi = Pkl::query()->distinct()->orderBy('lokasi')->pluck('lokasi');
        $appliedIds = $user->registrations->pluck('pkl_id');

        return view('pkls.index', compact('pkls', 'lokasi', 'appliedIds'));
    }

    public function show(Request $request, Pkl $pkl): View
    {
        $user = $request->user()->load(['profile', 'skills', 'registrations']);
        $score = Recommendation::pkl($user, $pkl);
        $registration = $user->registrations->firstWhere('pkl_id', $pkl->id);

        return view('pkls.show', compact('pkl', 'score', 'registration'));
    }

    public function register(Request $request, Pkl $pkl): RedirectResponse
    {
        $user = $request->user();

        if (! $pkl->isOpen()) {
            return back()->withErrors(['pkl' => 'Kesempatan PKL ini sudah ditutup.']);
        }

        if ($user->registrations()->where('pkl_id', $pkl->id)->exists()) {
            return back()->withErrors(['pkl' => 'Kamu sudah mendaftar pada posisi ini.']);
        }

        DB::transaction(function () use ($user, $pkl) {
            $user->registrations()->create([
                'pkl_id' => $pkl->id,
                'status' => 'menunggu',
                'tanggal_daftar' => now()->toDateString(),
            ]);
        });

        return redirect()->route('registrations.index')
            ->with('success', 'Pendaftaran PKL di '.$pkl->nama_perusahaan.' berhasil dikirim.');
    }
}
