<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class SuratController extends Controller
{
    public function index(Request $r)
    {
        $q      = trim((string) $r->input('q'));
        $status = $r->input('status');

        $data = Surat::query()
            ->when($q, function($w) use ($q) {
                $w->where(function($x) use ($q){
                    $x->where('tracking_code','like',"%$q%")
                      ->orWhere('email','like',"%$q%")
                      ->orWhere('first_name','like',"%$q%")
                      ->orWhere('last_name','like',"%$q%")
                      ->orWhere('perihal','like',"%$q%");
                });
            })
            ->when($status, fn($w)=>$w->where('status',$status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.surat.index', compact('data','q','status'));
    }

    public function show($id)
    {
        $surat = Surat::with(['files','logs.user'])->findOrFail($id);
        return view('admin.surat.show', compact('surat'));
    }

    // opsional: hapus (beserta file & log) – pastikan sudah ada cascading di migration
    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);
        $surat->delete();
        return redirect()->route('admin.surat.index')->with('ok','Surat dihapus.');
    }
    public function downloadZip($id)
    {
        $surat = Surat::with('files')->findOrFail($id);

        if ($surat->files->isEmpty()) {
            return back()->with('ok', 'Tidak ada lampiran untuk diunduh.');
        }

        $zipName = 'lampiran-'.$surat->tracking_code.'.zip';
        $tmpPath = storage_path('app/tmp/'.$zipName);
        @mkdir(dirname($tmpPath), 0775, true);

        $zip = new ZipArchive;
        if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            abort(500, 'Gagal membuat arsip ZIP');
        }

        foreach ($surat->files as $i => $f) {
            $abs = Storage::path($f->path);
            if (is_file($abs)) {
                $nameInZip = ($i+1).' - '.$f->original_name;
                $zip->addFile($abs, $nameInZip);
            }
        }
        $zip->close();

        return response()->download($tmpPath, $zipName)->deleteFileAfterSend(true);
    }

    /**
     * (Opsional) Download ringkasan surat sebagai PDF.
     * Perlu package: composer require barryvdh/laravel-dompdf
     */
    public function downloadPdf($id)
    {
        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            abort(501, 'PDF belum diaktifkan. Jalankan: composer require barryvdh/laravel-dompdf');
        }

        $surat = Surat::with(['files','logs.user'])->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.surat.pdf', compact('surat'));

        $filename = 'ringkasan-'.$surat->tracking_code.'.pdf';
        return $pdf->download($filename);
    }

    /**
     * Daftar pemohon (email & nama) + jumlah pengajuan.
     */
    public function applicants(Request $r)
    {
        $q = trim((string) $r->input('q'));

        $rows = Surat::query()
            ->when($q, function($w) use ($q) {
                $w->where(function($x) use ($q){
                    $x->where('email','like',"%$q%")
                      ->orWhere('first_name','like',"%$q%")
                      ->orWhere('last_name','like',"%$q%");
                });
            })
            ->select([
                'email',
                DB::raw('MIN(CONCAT(COALESCE(first_name,"")," ",COALESCE(middle_name,"")," ",COALESCE(last_name,""))) as name'),
                DB::raw('COUNT(*) as jumlah'),
                DB::raw('MAX(created_at) as terakhir'),
            ])
            ->groupBy('email')
            ->orderByDesc('terakhir')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pemohon.index', ['rows' => $rows, 'q' => $q]);
    }
}
    