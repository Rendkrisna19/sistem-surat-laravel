<?php
// app/Http/Controllers/Akademik/SuratController.php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Services\SuratFlowService;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function inbox()
    {
        $data = Surat::where('status','ACADEMIC_REVIEW')->latest()->paginate(20);
        return view('akademik.surat.inbox', compact('data'));
    }

    public function show($id)
    {
        $surat = Surat::with(['files','logs.user'])->findOrFail($id);
        return view('akademik.surat.show', compact('surat'));
    }

    public function approve($id, Request $r, SuratFlowService $flow)
    {
        $surat = Surat::findOrFail($id);
        $flow->forwardToRole($surat, 'ADMINISTRASI', auth()->id(), $r->input('note',''));
        return back()->with('ok','Approved & forwarded to Administrasi');
    }

    public function reject($id, Request $r, SuratFlowService $flow)
    {
        $surat = Surat::findOrFail($id);
        $flow->setStatus($surat, 'REJECTED', auth()->id(), $r->input('note',''));
        return back()->with('ok','Rejected');
    }
}
