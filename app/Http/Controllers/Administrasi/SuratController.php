<?php
// app/Http/Controllers/Administrasi/SuratController.php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Services\SuratFlowService;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function inbox()
    {
        $data = Surat::where('status','ADMINISTRASI_FINAL')->latest()->paginate(20);
        return view('administrasi.surat.inbox', compact('data'));
    }

    public function show($id)
    {
        $surat = Surat::with(['files','logs.user'])->findOrFail($id);
        return view('administrasi.surat.show', compact('surat'));
    }

    public function finalize($id, Request $r, SuratFlowService $flow)
    {
        $surat = Surat::findOrFail($id);
        $flow->setStatus($surat, 'COMPLETED', auth()->id(), $r->input('note','Finalized'));
        return back()->with('ok','Finalized (COMPLETED)');
    }

    public function archive($id, Request $r, SuratFlowService $flow)
    {
        $surat = Surat::findOrFail($id);
        $flow->setStatus($surat, 'COMPLETED', auth()->id(), $r->input('note','Archived'));
        return back()->with('ok','Archived');
    }
}
