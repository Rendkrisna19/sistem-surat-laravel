<?php

namespace App\Http\Controllers;

use App\Models\SuratFile;                 // sesuaikan nama model lampiranmu
use Illuminate\Support\Facades\Storage;

class DownloadLampiranController extends Controller
{
    // Route-model binding: {file} pada route = instance SuratFile
    public function show(SuratFile $file)
    {
        // Opsi tambahan: validasi akses, status surat, dll.

        // Pastikan path tersimpan di kolom 'path' & nama asli di 'original_name'
        return Storage::download($file->path, $file->original_name);
    }
}
