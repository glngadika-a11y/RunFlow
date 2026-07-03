<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $clients = User::where('role', 'Client')
            ->with('clientProfile')
            ->withCount('events')
            ->latest()
            ->get();

        return view('eo.users', compact('clients'));
    }

    public function toggleStatus(User $user)
    {
        $user->update([
            'status_akun' => $user->status_akun === 'Aktif' ? 'Nonaktif' : 'Aktif',
        ]);

        return back()->with('success', "Status akun {$user->name} berhasil diperbarui.");
    }
}
