<?php
// app/Http/Controllers/MailActionController.php
namespace App\Http\Controllers;

use App\Models\Surat;
use App\Services\SuratFlowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class MailActionController extends Controller
{
    public function handle(Request $r, Surat $surat, string $action, SuratFlowService $flow)
    {
        // Validasi token & expiry
        if (!$surat->email_approval_token ||
            !$surat->email_approval_expires_at ||
            $surat->email_approval_expires_at->isPast() ||
            $surat->email_approval_used_at ||
            !hash_equals($surat->email_approval_token, (string) $r->query('token'))) {
            abort(403, 'Tautan tidak valid atau kadaluarsa.');
        }

        // Jalankan aksi
        $note = 'Aksi via email';
        $by   = null; // tidak ada user login; kalau mau, bisa buat user “SYSTEM_EMAIL”
        $role = strtoupper((string) $r->query('role')); // FINANCE/ACADEMIC/ADMINISTRASI

        if ($action === 'approve') {
            // ke tahap berikutnya:
            $next = match ($role) {
                'FINANCE'      => 'ACADEMIC',       // dari finance ke akademik
                'ACADEMIC'     => 'ADMINISTRASI',   // dari akademik ke administrasi
                'ADMINISTRASI' => null,             // finalisasi manual di dashboard atau auto DONE
                default        => null,
            };

            if ($next) {
                $flow->forwardToRole($surat, $next, $by, $note);
            } else {
                // contoh: administrasi approve = final
                $flow->setStatus($surat, 'SELESAI', $by, $note);
            }
        } elseif ($action === 'reject') {
            $flow->setStatus($surat, 'REJECTED', $by, $note);
        } else {
            abort(400, 'Aksi tidak dikenal.');
        }

        // tandai token terpakai
        $surat->forceFill(['email_approval_used_at' => now()])->save();

        // Redirect ke halaman ringkas sukses
        return redirect()->route('public.tracking.show', $surat->tracking_code)
            ->with('ok', 'Aksi berhasil diproses.');
    }
}
