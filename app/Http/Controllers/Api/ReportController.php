<?php

namespace App\Http\Controllers\Api;

use App\Models\PostingLaporanKerusakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ReportController extends BaseApiController
{
    // Update status laporan (process -> worked -> done)
    public function updateStatus(Request $request, $id)
    {
        $user = $this->apiUser($request);
        if (! $user) {
            return $this->unauthorizedResponse();
        }
        $request->validate([
            'status_laporan' => 'required|in:inbox,process,worked,done,report',
        ]);
        $report = PostingLaporanKerusakan::find($id);
        if (! $report) {
            return response()->json(['status' => 'error', 'message' => 'Laporan tidak ditemukan.'], 404);
        }
        $report->status_laporan = $request->status_laporan;
        if ($request->has('tanggal_perawatan_selesai')) {
            $report->tanggal_perawatan_selesai = $request->tanggal_perawatan_selesai;
        }
        $report->save();
        return response()->json(['status' => 'success', 'data' => $this->formatReport($report)]);
    }

    // Filter tab laporan (diproses, dikerjakan, selesai, bintang)
    public function filterTab(Request $request)
    {
        $user = $this->apiUser($request);
        if (! $user) {
            return $this->unauthorizedResponse();
        }
        $tab = $request->input('tab');
        $query = PostingLaporanKerusakan::with(['user', 'lokasi', 'pemeliharaan', 'bidang', 'jenisKerusakan']);
        switch ($tab) {
            case 'diproses':
                $query->where('status_laporan', 'process');
                break;
            case 'dikerjakan':
                $query->where('status_laporan', 'worked');
                break;
            case 'selesai':
                $query->where('status_laporan', 'done');
                break;
            case 'bintang':
                $query->whereHas('ratings', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
                break;
            default:
                // all
                break;
        }
        $reports = $query->get();
        $data = $reports->map(fn ($report) => $this->formatReport($report));
        return response()->json(['status' => 'success', 'data' => $data]);
    }
    public function index(Request $request)
    {
        $reports = PostingLaporanKerusakan::with(['user', 'lokasi', 'pemeliharaan', 'bidang'])->get();
        $data = $reports->map(fn ($report) => $this->formatReport($report));

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function show(Request $request, int $id)
    {
        $report = PostingLaporanKerusakan::with(['user', 'lokasi', 'pemeliharaan', 'bidang'])->find($id);
        if (! $report) {
            return response()->json([
                'status' => 'error',
                'message' => 'Laporan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->formatReport($report),
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->apiUser($request);
        if (! $user) {
            return $this->unauthorizedResponse();
        }

        $validator = Validator::make($request->all(), [
            'keterangan_posting' => ['required', 'string'],
            'id_lokasi' => ['required', 'integer', 'exists:lokasis,id'],
            'id_pemeliharaan' => ['nullable', 'integer', 'exists:pemeliharaans,id'],
            'id_bidang' => ['nullable', 'integer', 'exists:bidangs,id'],
            'id_jenis_kerusakan' => ['nullable', 'integer', 'exists:jenis_kerusakan,id'],
            'nominal_biaya' => ['nullable', 'numeric'],
            'tanggal_perawatan_selesai' => ['nullable', 'date'],
            'status_laporan' => ['nullable', 'in:inbox,process,worked,done,report'],
            'posting_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp'],
            'posting_vidio' => ['nullable', 'file', 'mimes:mp4,mov,avi,3gp,mkv'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data laporan tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $imagePath = null;
        if ($request->hasFile('posting_image')) {
            $imagePath = $request->file('posting_image')->store('reports/images', 'public');
        }

        $videoPath = null;
        if ($request->hasFile('posting_vidio')) {
            $videoPath = $request->file('posting_vidio')->store('reports/videos', 'public');
        }

        $report = PostingLaporanKerusakan::create([
            'keterangan_posting' => $request->input('keterangan_posting'),
            'posting_image' => $imagePath,
            'posting_vidio' => $videoPath,
            'id_lokasi' => $request->input('id_lokasi'),
            'id_pemeliharaan' => $request->input('id_pemeliharaan'),
            'id_bidang' => $request->input('id_bidang'),
            'id_jenis_kerusakan' => $request->input('id_jenis_kerusakan'),
            'nominal_biaya' => $request->input('nominal_biaya'),
            'tanggal_perawatan_selesai' => $request->input('tanggal_perawatan_selesai'),
            'status_laporan' => $request->input('status_laporan', 'inbox'),
            'create_date' => now(),
            'user_id' => $user->id,
        ]);

        $report->load(['user', 'lokasi', 'pemeliharaan', 'bidang', 'jenisKerusakan']);

        return response()->json([
            'status' => 'success',
            'data' => $this->formatReport($report),
        ], 201);
    }

    private function formatReport(PostingLaporanKerusakan $report): array
    {
        $imageUrl = $report->posting_image
            ? 'storage/'.ltrim($report->posting_image, '/')
            : null;
        $videoUrl = $report->posting_vidio
            ? 'storage/'.ltrim($report->posting_vidio, '/')
            : null;

        $reportArray = $report->toArray();
        $reportArray['posting_image'] = $imageUrl;
        $reportArray['posting_vidio'] = $videoUrl;

        if (isset($reportArray['user']) && is_array($reportArray['user'])) {
            $reportArray['user'] = array_merge($reportArray['user'], [
                'profile_image' => $reportArray['user']['profile_image'] ?? null,
            ]);
        }

        return $reportArray;
    }
}
