<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = User::find(session('id_user'));

        $barangHilang = $user->barangHilang()
            ->orderBy('created_at', 'desc')
            ->get();

        $barangTemuan = $user->barangTemuan()
            ->orderBy('created_at', 'desc')
            ->get();

        $totalHilang = $barangHilang->count();
        $totalTemuan = $barangTemuan->count();

        return view('user.dashboard', compact(
            'barangHilang',
            'barangTemuan',
            'totalHilang',
            'totalTemuan'
        ));
    }
}