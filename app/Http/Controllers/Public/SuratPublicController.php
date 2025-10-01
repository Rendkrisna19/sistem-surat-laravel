<?php
// app/Http/Controllers/Public/SuratPublicController.php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;

class SuratPublicController extends Controller
{
    // Form input email
    public function form()
    {
        return view('public.pengajuan-my-form');
    }

    // Tampilkan daftar surat milik email tsb
    public function indexByEmail(Request $r)
    {
        $data = $r->validate([
            'email' => 'required|email:rfc|max:140',
        ]);

        // simpan email ke session public
        session(['public.email' => $data['email']]);

        $surat = Surat::where('email', $data['email'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('public.pengajuan-my-list', [
            'email' => $data['email'],
            'surat' => $surat,
        ]);
    }

    // Detail surat (cek kepemilikan via email di session)
    public function detail(Request $r, string $kode)
    {
        $item = Surat::with(['files','logs'])->where('tracking_code', $kode)->firstOrFail();

        $sessionEmail = session('public.email');

        // Jika email di session cocok -> tampilkan detail lengkap
        $owns = $sessionEmail && strcasecmp($sessionEmail, $item->email) === 0;

        return view('public.pengajuan-detail', [
            'item'  => $item,
            'owns'  => $owns,          // penanda kepemilikan
            'email' => $sessionEmail,  // untuk informasi di UI
        ]);
    }
}
