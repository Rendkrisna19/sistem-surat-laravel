<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Kartu statistik
        $total      = Surat::count();
        $submitted  = Surat::where('status','SUBMITTED')->count();
        $finance    = Surat::where('status','FINANCE_REVIEW')->count();
        $academic   = Surat::where('status','ACADEMIC_REVIEW')->count();
        $adminis    = Surat::where('status','ADMINISTRASI_FINAL')->count();
        $rejected   = Surat::where('status','REJECTED')->count();
        $completed  = Surat::where('status','COMPLETED')->count();

        // Grafik: 14 hari terakhir (jumlah pengajuan per hari)
        $start = Carbon::now()->subDays(13)->startOfDay();
        $series = Surat::select(DB::raw('DATE(created_at) as d'), DB::raw('COUNT(*) as c'))
            ->where('created_at','>=',$start)
            ->groupBy('d')->orderBy('d')
            ->get();

        $labels = [];
        $values = [];
        for ($i=0;$i<14;$i++) {
            $day = $start->copy()->addDays($i)->toDateString();
            $labels[] = Carbon::parse($day)->isoFormat('DD MMM');
            $values[] = (int) ($series->firstWhere('d',$day)->c ?? 0);
        }

        // Tabel: 10 terbaru
        $recent = Surat::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'total','submitted','finance','academic','adminis','rejected','completed',
            'labels','values','recent'
        ));
    }
}
