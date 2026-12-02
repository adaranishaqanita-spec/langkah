<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(Request $request): View
    {
        $skills = $request->user()->skills()->get();

        return view('skills.index', compact('skills'));
    }

    public function store(StoreSkillRequest $request): RedirectResponse
    {
        $request->user()->skills()->create($request->validated());

        return back()->with('success', 'Skill berhasil ditambahkan.');
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        abort_unless($skill->user_id === $request->user()->id, 403);

        $data = $request->validate(['level' => ['required', 'integer', 'between:1,5']]);
        $skill->update($data);

        return back()->with('success', 'Level skill diperbarui.');
    }

    public function destroy(Request $request, Skill $skill): RedirectResponse
    {
        abort_unless($skill->user_id === $request->user()->id, 403);

        $skill->delete();

        return back()->with('success', 'Skill dihapus.');
    }
}
