<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PklRequest;
use App\Models\Pkl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PklController extends Controller
{
    public function index(Request $request): View
    {
        $pkls = Pkl::query()
            ->withCount('registrations')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('nama_perusahaan', 'like', '%'.$request->q.'%')
                        ->orWhere('posisi', 'like', '%'.$request->q.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pkls.index', compact('pkls'));
    }

    public function create(): View
    {
        return view('admin.pkls.form', ['pkl' => new Pkl(['status' => 'tersedia'])]);
    }

    public function store(PklRequest $request): RedirectResponse
    {
        Pkl::create($request->validated());

        return redirect()->route('admin.pkls.index')->with('success', 'Data PKL berhasil ditambahkan.');
    }

    public function edit(Pkl $pkl): View
    {
        return view('admin.pkls.form', compact('pkl'));
    }

    public function update(PklRequest $request, Pkl $pkl): RedirectResponse
    {
        $pkl->update($request->validated());

        return redirect()->route('admin.pkls.index')->with('success', 'Data PKL berhasil diperbarui.');
    }

    public function destroy(Pkl $pkl): RedirectResponse
    {
        $pkl->delete();

        return back()->with('success', 'Data PKL dihapus.');
    }
}
