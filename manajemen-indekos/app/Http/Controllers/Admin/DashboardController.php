<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penghuni;

class DashboardController extends Controller
{
    public function index()
    {
        $penghuni = Penghuni::whereHas('kamar', function ($query) {
            $query->where('status', 'terisi');
        })->count();

        return view('admin.dashboard', compact('penghuni'));
    }
}