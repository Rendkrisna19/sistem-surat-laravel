<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\SuratSubmittedToApplicant;
use App\Models\Surat;
use App\Models\SuratFile;
use App\Services\SuratFlowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SuratSubmitController extends Controller
{
    public function submit(Request $r, SuratFlowService $flow)
    {
        abort_unless(session()->has('pengajuan.step1'), 302, 'Silakan isi data terlebih dahulu.');

        $data = $r->validate([
            'tipe_dokumen' => 'required|in:LPJ,Nota Dinas,Proposal',
            'lampiran'     => 'required|array|max:5',
            'lampiran.*'   => 'required|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,zip',
            'perihal'      => 'nullable|max:160',
            'isi'          => 'nullable|max:3000',
            'tanggal_surat'=> 'nullable|date',
        ]);

        $step1 = session('pengajuan.step1');

        DB::transaction(function () use ($step1, $data, $r, $flow, &$surat){
            // generate kode unik
            $kode = strtoupper(Str::random(6));

            $surat = Surat::create([
                'tracking_code' => $kode,
                'first_name'    => $step1['first_name'],
                'middle_name'   => $step1['middle_name'] ?? null,
                'last_name'     => $step1['last_name'],
                'gender'        => $step1['gender'],
                'email'         => $step1['email'],
                'perihal'       => $data['perihal'] ?? null,
                'jenis'         => match ($data['tipe_dokumen']) {
                    'LPJ'        => 'Umum',
                    'Nota Dinas' => 'Umum',
                    'Proposal'   => 'Permohonan',
                    default      => 'Umum'
                },
                'tanggal_surat' => $data['tanggal_surat'] ?? null,
                'isi'           => $data['isi'] ?? null,
                'status'        => 'SUBMITTED',
            ]);

            // simpan file
            foreach ($r->file('lampiran') as $file) {
                $path = $file->store('surat/'.date('Y/m'), 'public'); // storage/app/public/...
                SuratFile::create([
                    'surat_id'      => $surat->id,
                    'path'          => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime'          => $file->getClientMimeType(),
                    'size'          => $file->getSize(),
                ]);
            }

            // email ke pengaju (terima)
            Mail::to($surat->email)->queue(new SuratSubmittedToApplicant($surat));

            // forward awal: FINANCE
            $flow->forwardToRole($surat, 'FINANCE', null, 'Surat baru diajukan');
        });

        session()->forget('pengajuan');

        return to_route('public.surat.success')->with('success_email', $step1['email']);
    }
}
