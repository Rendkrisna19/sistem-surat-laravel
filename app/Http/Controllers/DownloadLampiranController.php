<?php

namespace App\Http\Controllers;

use App\Models\SuratFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadLampiranController extends Controller
{
    // route: GET /dl/surat/{file}  -> name: dl.surat.file  (signed)
    public function show(SuratFile $file, Request $request)
    {
        // Optional: validasi signature
        if (! $request->hasValidSignature()) {
            abort(401, 'Link download tidak valid / kedaluwarsa');
        }

        $disk = 'public';
        $path = ltrim($file->path, '/'); // jaga-jaga jika ada leading slash

        if (! Storage::disk($disk)->exists($path)) {
            abort(404, 'File tidak ditemukan pada server.');
        }

        $downloadName = $file->original_name ?: basename($path);
        $mime = $file->mime ?: (Storage::disk($disk)->mimeType($path) ?? 'application/octet-stream');

        // Pakai stream supaya aman untuk file besar, dan tidak memanggil file_size driver
        $stream = Storage::disk($disk)->readStream($path);

        return response()->streamDownload(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) fclose($stream);
        }, $downloadName, [
            'Content-Type' => $mime,
        ]);
    }
}
