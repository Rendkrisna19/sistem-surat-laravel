<?php
// app/Http/Controllers/Public/TrackingController.php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Surat;

class TrackingController extends Controller
{
    public function show(string $kode)
    {
        $surat = Surat::with(['logs' => function($q){
            $q->orderBy('created_at'); // urut kronologis
        }])->where('tracking_code', $kode)->firstOrFail();

        // Definisi tahapan (urut business flow kamu)
        $steps = [
            ['key' => 'SUBMITTED',          'label' => 'Diajukan',      'desc_default' => 'Form berhasil dikirim'],
            ['key' => 'FINANCE_REVIEW',     'label' => 'Finance',       'desc_default' => 'Menunggu verifikasi'],
            ['key' => 'ACADEMIC_REVIEW',    'label' => 'Akademik',      'desc_default' => 'Menunggu validasi'],
            ['key' => 'ADMINISTRASI_FINAL', 'label' => 'Administrasi',  'desc_default' => 'Finalisasi & Arsip'],
            ['key' => 'COMPLETED',          'label' => 'Selesai',       'desc_default' => 'Proses selesai'],
        ];

        // Tandai step yang sudah tercapai berdasarkan logs->to_status
        $reached = [];
        foreach ($surat->logs as $log) {
            $reached[$log->to_status] = [
                'time' => $log->created_at,
                'note' => $log->note,
            ];
        }

        // Build view model: waktu, note, status step (done/current/pending/rejected)
        $vm = [];
        $currentFound = false;
        foreach ($steps as $i => $s) {
            $hit = $reached[$s['key']] ?? null;
            $isDone   = (bool) $hit;
            $isReject = ($surat->status === 'REJECTED');

            $state = 'pending';
            if ($isReject) {
                // kalau REJECTED, semua yg belum tercapai pending, dan tandai ada rejected di bawah
                $state = $isDone ? 'done' : 'pending';
            } else {
                if ($isDone) {
                    $state = 'done';
                } else if (!$currentFound) {
                    $state = 'current';
                    $currentFound = true;
                } else {
                    $state = 'pending';
                }
            }

            $vm[] = [
                'key'   => $s['key'],
                'label' => $s['label'],
                'desc'  => $hit['note'] ?? $s['desc_default'],
                'time'  => $hit['time'] ?? null,
                'state' => $state,
            ];
        }

        // Kalau status REJECTED, sisipkan node REJECTED terakhir
        $rejectedLog = $surat->logs->where('to_status','REJECTED')->last();
        $hasRejected = (bool) $rejectedLog;

        // Hitung progress (berapa step yang done dari total step non-rejected)
        $doneCount = collect($vm)->where('state','done')->count();
        $totalCount = count($vm);
        $progressPct = (int) floor(($doneCount / max(1,$totalCount)) * 100);

        return view('public.tracking-show', [
            'surat'        => $surat,
            'steps'        => $vm,
            'hasRejected'  => $hasRejected,
            'rejectedLog'  => $rejectedLog,
            'progressPct'  => $progressPct,
        ]);
    }
}
