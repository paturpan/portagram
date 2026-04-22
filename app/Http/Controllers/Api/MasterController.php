<?php

namespace App\Http\Controllers\Api;

use App\Models\Bidang;
use App\Models\Lokasi;
use App\Models\Pemeliharaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MasterController extends BaseApiController
{
    public function indexLokasis(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data' => Lokasi::all(),
        ]);
    }

    public function storeLokasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lokasi' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data lokasi tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $lokasi = Lokasi::create($request->only('nama_lokasi'));

        return response()->json([
            'status' => 'success',
            'data' => $lokasi,
        ], 201);
    }

    public function indexPemeliharaans(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data' => Pemeliharaan::all(),
        ]);
    }

    public function storePemeliharaan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_pemeliharaan' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pemeliharaan tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $pemeliharaan = Pemeliharaan::create($request->only('jenis_pemeliharaan'));

        return response()->json([
            'status' => 'success',
            'data' => $pemeliharaan,
        ], 201);
    }

    public function indexBidangs(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data' => Bidang::all(),
        ]);
    }

    public function storeBidang(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_bidang' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data bidang tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $bidang = Bidang::create($request->only('nama_bidang'));

        return response()->json([
            'status' => 'success',
            'data' => $bidang,
        ], 201);
    }
}
