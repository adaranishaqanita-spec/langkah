<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $portfolios = $request->user()->portfolios()->get();

        return view('portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        return view('portfolios.form', ['portfolio' => new Portfolio(['tahun' => date('Y')])]);
    }

    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('portfolios', 'public');
        }

        $request->user()->portfolios()->create($data);

        return redirect()->route('portfolios.index')->with('success', 'Karya berhasil ditambahkan ke portofolio.');
    }

    public function edit(Request $request, Portfolio $portfolio): View
    {
        abort_unless($portfolio->user_id === $request->user()->id, 403);

        return view('portfolios.form', compact('portfolio'));
    }

    public function update(StorePortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        abort_unless($portfolio->user_id === $request->user()->id, 403);

        $data = $request->validated();
        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            if ($portfolio->gambar) {
                Storage::disk('public')->delete($portfolio->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('portfolios', 'public');
        }

        $portfolio->update($data);

        return redirect()->route('portfolios.index')->with('success', 'Karya berhasil diperbarui.');
    }

    public function destroy(Request $request, Portfolio $portfolio): RedirectResponse
    {
        abort_unless($portfolio->user_id === $request->user()->id, 403);

        if ($portfolio->gambar) {
            Storage::disk('public')->delete($portfolio->gambar);
        }

        $portfolio->delete();

        return back()->with('success', 'Karya dihapus dari portofolio.');
    }
}
