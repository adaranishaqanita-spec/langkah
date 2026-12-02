<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = $request->user()->registrations()
            ->with('pkl')
            ->get();

        return view('registrations.index', compact('registrations'));
    }
}
