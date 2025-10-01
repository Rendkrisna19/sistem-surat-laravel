<?php

namespace App\Services;

use App\Mail\SuratStatusMail;
use App\Mail\SuratForwardedToRole;
use App\Models\Surat;
use App\Models\SuratStatusLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SuratFlowService
{
    /**
     * Ubah status surat, catat log, dan email ke pengaju.
     */
    public function setStatus(Surat $surat, string $toStatus, ?int $byUserId = null, ?string $note = null): void
    {
        $from = $surat->status;

        $surat->update(['status' => $toStatus]);

        SuratStatusLog::create([
            'surat_id'    => $surat->id,
            'from_status' => $from,
            'to_status'   => $toStatus,
            'by_user_id'  => $byUserId,
            'note'        => $note,
        ]);

        // Kirim email ke pengaju (langsung, tanpa queue supaya mudah debug)
        try {
            if ($surat->email) {
                Mail::to($surat->email)->send(new SuratStatusMail($surat, $note));
            }
            Log::info('MAIL sent to applicant', ['tracking' => $surat->tracking_code, 'to' => $surat->email, 'status' => $toStatus]);
        } catch (\Throwable $e) {
            Log::error('MAIL error to applicant', ['e' => $e->getMessage()]);
        }
    }

    /**
     * Forward ke role target: set status sesuai role + email role tsb.
     */
    public function forwardToRole(Surat $surat, string $roleTarget, ?int $byUserId = null, ?string $note = null): void
    {
        $statusMap = [
            'FINANCE'      => 'FINANCE_REVIEW',
            'ACADEMIC'     => 'ACADEMIC_REVIEW',
            'ADMINISTRASI' => 'ADMINISTRASI_FINAL',
        ];

        $this->setStatus($surat, $statusMap[$roleTarget] ?? $surat->status, $byUserId, $note);

        // dapatkan penerima internal (user by role atau fallback ENV)
        $emails = User::where('role', $roleTarget)->pluck('email')->filter()->values()->all();

        if (empty($emails)) {
            $envKey  = 'ROLE_' . strtoupper($roleTarget) . '_EMAILS';
            $fallback = array_filter(array_map('trim', explode(',', (string) env($envKey, ''))));
            $emails   = $fallback;
        }

        if (!empty($emails)) {
            try {
                Mail::to($emails)->send(new SuratForwardedToRole($surat, $roleTarget));
                Log::info('MAIL forwarded to role', ['role' => $roleTarget, 'emails' => $emails, 'tracking' => $surat->tracking_code]);
            } catch (\Throwable $e) {
                Log::error('MAIL error forward role', ['role' => $roleTarget, 'e' => $e->getMessage()]);
            }
        } else {
            Log::warning('No recipient for role', ['role' => $roleTarget]);
        }
    }
}
