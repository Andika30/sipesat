<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $title = "Laporan";

        $laporan = Laporan::when(
            $request->q,
            fn($q) =>
            $q->where('deskripsi', 'like', "%$request->q%")
                ->orWhere('alamat', 'like', "%$request->q%")
        )->when(
            $request->status,
            fn($q) =>
            $q->where('status', $request->status)
        )
            ->orderBy('tgl_laporan', 'desc')
            ->paginate($request->limit ?? 10);


        return view('laporan.index', compact('title', 'laporan'));
    }

    public function updateStatus($id, $status)
    {
        Laporan::where('laporan_id', $id)->update(['status' => $status]);
        return back()->with('success', 'Status diperbarui');
    }
}
