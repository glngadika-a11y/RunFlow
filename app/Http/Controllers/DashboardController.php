<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            'Client' => redirect()->route('client.dashboard'),
            'EO'     => redirect()->route('eo.dashboard'),
            default  => abort(403),
        };
    }
}
