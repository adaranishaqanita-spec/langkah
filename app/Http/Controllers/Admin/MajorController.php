<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MajorRequest;
use App\Models\Major;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MajorController extends Controller
{
    public function index(Request $request): View
    {
        $majors = Major::query()
            ->when($request->filled('q'), fn ($query) => $query->where('nama_jurusan', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.majors.index', compact('majors'));
    }

    public function create(): View
    {
        return view('admin.majors.form', ['major' => new Major()]);
    }

    public function store(MajorRequest $request): RedirectResponse
    {
        Major::create($request->validated());

        return redirect()->route('admin.majors.index')->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Major $major): View
    {
        return view('admin.majors.form', compact('major'));
    }

    public function update(MajorRequest $request, Major $major): RedirectResponse
    {
        $major->update($request->validated());

        return redirect()->route('admin.majors.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major): RedirectResponse
    {
        $major->delete();

        return back()->with('success', 'Jurusan dihapus.');
    }
}
