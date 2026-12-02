<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PklRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = PklRegistration::with(['user', 'pkl'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereHas('user', fn ($query) => $query->where('name', 'like', '%'.$request->q.'%'));
            })
            ->latest('tanggal_daftar')
            ->paginate(12)
            ->withQueryString();

        return view('admin.registrations.index', compact('registrations'));
    }

    public function update(Request $request, PklRegistration $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu,diterima,ditolak'],
        ]);

        $registration->update($data);

        return back()->with('success', 'Status pendaftaran diperbarui.');
    }
}
