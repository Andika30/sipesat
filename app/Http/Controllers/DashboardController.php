<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $title = "Dashboard";

        $laporan = new Laporan();

        $total = $laporan->count();
        $pending = $laporan->where('status', 'pending')->count();
        $proses = $laporan->where('status', 'proses')->count();
        $selesai = $laporan->where('status', 'selesai')->count();
        $tolak = $laporan->where('status', 'tolak')->count();

        return view("dashboard.index", compact('title', 'total', 'pending', 'proses', 'selesai'));
    }
}
