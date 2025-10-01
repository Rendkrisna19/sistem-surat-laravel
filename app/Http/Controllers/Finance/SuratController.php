<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Services\SuratFlowService;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function inbox()
    {
        $data = Surat::whereIn('status', ['SUBMITTED','FINANCE_REVIEW'])->latest()->paginate(20);
        return view('finance.surat.inbox', compact('data'));
    }

    public function show($id)
    {
        $surat = Surat::with(['files','logs'])->findOrFail($id);
        return view('finance.surat.show', compact('surat'));
    }

    public function approve($id, Request $r, SuratFlowService $flow)
    {
        $surat = Surat::findOrFail($id);
        $flow->forwardToRole($surat, 'ACADEMIC', auth()->id(), $r->input('note',''));
        return back()->with('ok','Approved & forwarded to Akademik');
    }

    public function reject($id, Request $r, SuratFlowService $flow)
    {
        $surat = Surat::findOrFail($id);
        $flow->setStatus($surat, 'REJECTED', auth()->id(), $r->input('note',''));
        return back()->with('ok','Rejected');
    }
}
