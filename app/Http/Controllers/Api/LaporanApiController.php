<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class LaporanApiController extends Controller
{
    public function getDashboard(Request $request)
    {
        try {
            // user dari Passport token
            $user = $request->user();

            // total laporan user
            $total = Laporan::where('user_id', $user->id)->count();

            // jumlah per status
            $perStatus = Laporan::where('user_id', $user->id)
                ->selectRaw('status, COUNT(*) as jumlah')
                ->groupBy('status')
                ->get()
                ->pluck('jumlah', 'status');

            return response()->json([
                'success' => true,
                'data' => [
                    'total_laporan' => $total,
                    'pending' => $perStatus['pending'] ?? 0,
                    'proses'  => $perStatus['proses'] ?? 0,
                    'selesai' => $perStatus['selesai'] ?? 0,
                    'tolak'   => $perStatus['tolak'] ?? 0,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dashboard'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            // 1. Validasi
            $validator = Validator::make($request->all(), [
                'deskripsi' => 'required|string',
                'latitude'  => 'required',
                'longitude' => 'required',
                'alamat'    => 'required|string',
                'foto'      => 'required|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            // 2. Upload foto
            if (!$request->hasFile('foto')) {
                return response()->json([
                    'success' => false,
                    'message' => 'File foto tidak ditemukan'
                ], 400);
            }

            $fotoPath = $request->file('foto')->store('laporan', 'public');

            $user = $request->user();

            // 3. Simpan data laporan
            $laporan = Laporan::create([
                'user_id'     => $user->id,
                'deskripsi'   => $request->deskripsi,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
                'alamat'      => $request->alamat,
                'status'      => 'pending',
                'tgl_laporan' => Carbon::now(),
                'foto'        => $fotoPath
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dikirim',
                'data'    => $laporan
            ], 201);
        } catch (Exception $e) {

            DB::rollBack();

            Log::error('Gagal menyimpan laporan', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }

    public function riwayat(Request $request)
    {
        try {
            $user = $request->user();

            $laporan = Laporan::where('user_id', $user->id)
                ->orderBy('tgl_laporan', 'desc')
                ->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'Riwayat laporan berhasil diambil',
                'data' => $laporan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat laporan'
            ], 500);
        }
    }

    public function detail(Request $request, $id)
    {
        try {
            $user = $request->user();

            $laporan = Laporan::where('laporan_id', $id)
                ->where('user_id', $user->id) // pastikan hanya milik user
                ->first();

            if (!$laporan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Detail laporan berhasil diambil',
                'data' => [
                    'laporan_id'  => $laporan->laporan_id,
                    'deskripsi'   => $laporan->deskripsi,
                    'status'      => $laporan->status,
                    'tgl_laporan' => $laporan->tgl_laporan,
                    'latitude'    => $laporan->latitude,
                    'longitude'   => $laporan->longitude,
                    'alamat'      => $laporan->alamat,
                    'foto_url'    => asset('storage/' . $laporan->foto),
                    'created_at'  => $laporan->created_at,
                    'updated_at'  => $laporan->updated_at
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail laporan'
            ], 500);
        }
    }
}
