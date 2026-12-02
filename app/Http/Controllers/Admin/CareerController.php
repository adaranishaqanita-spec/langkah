<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CareerRequest;
use App\Models\Career;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(Request $request): View
    {
        $careers = Career::query()
            ->when($request->filled('q'), fn ($query) => $query->where('nama_karier', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.careers.index', compact('careers'));
    }

    public function create(): View
    {
        return view('admin.careers.form', ['career' => new Career()]);
    }

    public function store(CareerRequest $request): RedirectResponse
    {
        Career::create($request->validated());

        return redirect()->route('admin.careers.index')->with('success', 'Data karier berhasil ditambahkan.');
    }

    public function edit(Career $career): View
    {
        return view('admin.careers.form', compact('career'));
    }

    public function update(CareerRequest $request, Career $career): RedirectResponse
    {
        $career->update($request->validated());

        return redirect()->route('admin.careers.index')->with('success', 'Data karier berhasil diperbarui.');
    }

    public function destroy(Career $career): RedirectResponse
    {
        $career->delete();

        return back()->with('success', 'Data karier dihapus.');
    }
}
