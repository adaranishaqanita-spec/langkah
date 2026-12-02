<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Support\Recommendation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MajorController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['profile', 'skills', 'majors']);

        $majors = Major::query()
            ->when($request->filled('q'), fn ($query) => $query->where('nama_jurusan', 'like', '%'.$request->q.'%'))
            ->when($request->filled('bidang'), fn ($query) => $query->where('bidang', $request->bidang))
            ->get()
            ->map(fn (Major $major) => (object) [
                'major' => $major,
                'score' => Recommendation::major($user, $major),
            ])
            ->sortByDesc('score')
            ->values();

        $bidang = Major::query()->distinct()->orderBy('bidang')->pluck('bidang');
        $selectedIds = $user->majors->pluck('id');

        return view('majors.index', compact('majors', 'bidang', 'selectedIds', 'user'));
    }

    public function show(Request $request, Major $major): View
    {
        $user = $request->user()->load(['profile', 'skills', 'majors']);
        $score = Recommendation::major($user, $major);
        $saved = $user->majors->contains($major->id);

        $related = Major::where('bidang', $major->bidang)->whereKeyNot($major->id)->take(3)->get();

        return view('majors.show', compact('major', 'score', 'saved', 'related'));
    }

    public function save(Request $request, Major $major): RedirectResponse
    {
        $user = $request->user();
        $isPrimary = $request->boolean('primary');

        if ($isPrimary && $user->majors->isNotEmpty()) {
            $user->majors()->updateExistingPivot($user->majors->pluck('id')->all(), ['is_primary' => false]);
        }

        $user->majors()->syncWithoutDetaching([
            $major->id => ['is_primary' => $isPrimary || $user->majors()->count() === 0],
        ]);

        return back()->with('success', $major->nama_jurusan.' disimpan sebagai pilihan jurusanmu.');
    }

    public function unsave(Request $request, Major $major): RedirectResponse
    {
        $request->user()->majors()->detach($major->id);

        return back()->with('success', 'Pilihan jurusan dihapus.');
    }
}
