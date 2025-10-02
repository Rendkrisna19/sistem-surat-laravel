<?php

namespace App\Services;

use App\Mail\SuratStatusMail;
use App\Mail\SuratForwardedToRole;
use App\Models\Surat;
use App\Models\SuratStatusLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class SuratFlowService
{
    /**
     * Ubah status surat, catat log, dan kirim email ke pengaju.
     * Email menyertakan daftar lampiran dengan signed URL (expired 3 hari).
     */
    public function setStatus(Surat $surat, string $toStatus, ?int $byUserId = null, ?string $note = null): void
    {
        $from = $surat->status;

        // 1) Update status
        $surat->update(['status' => $toStatus]);

        // 2) Log status
        SuratStatusLog::create([
            'surat_id'    => $surat->id,
            'from_status' => $from,
            'to_status'   => $toStatus,
            'by_user_id'  => $byUserId,
            'note'        => $note,
        ]);

        // 3) Build signed links untuk lampiran (expired 3 hari)
        $links = [];
        $surat->loadMissing('files');
        foreach ($surat->files as $f) {
            $links[] = [
                'name' => $f->original_name,
                'url'  => URL::signedRoute('dl.surat.file', ['file' => $f->id], now()->addDays(3)),
            ];
        }

        // 4) Kirim email ke pengaju (tanpa queue agar mudah debug)
        try {
            if ($surat->email) {
                Mail::to($surat->email)
                    ->send(new SuratStatusMail($surat, $note, $links));
            }
            Log::info('MAIL sent to applicant', [
                'tracking' => $surat->tracking_code,
                'to'       => $surat->email,
                'status'   => $toStatus,
            ]);
        } catch (\Throwable $e) {
            Log::error('MAIL error to applicant', [
                'tracking' => $surat->tracking_code,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    /**
     * Forward ke role target:
     * - Set status sesuai role
     * - Generate token approve-by-email + expiry
     * - Email ke role (approve/reject via signed URL), CC admin bila diset
     */
    public function forwardToRole(Surat $surat, string $roleTarget, ?int $byUserId = null, ?string $note = null): void
    {
        $statusMap = [
            'FINANCE'      => 'FINANCE_REVIEW',
            'ACADEMIC'     => 'ACADEMIC_REVIEW',
            'ADMINISTRASI' => 'ADMINISTRASI_FINAL',
        ];

        // 1) Set status (juga kirim email ke pengaju)
        $this->setStatus(
            $surat,
            $statusMap[$roleTarget] ?? $surat->status,
            $byUserId,
            $note
        );

        // 2) Siapkan token untuk approve via email (sekali pakai, expired 3 hari)
        $surat->forceFill([
            'email_approval_token'      => bin2hex(random_bytes(16)), // 32 hex chars
            'email_approval_expires_at' => now()->addDays(3),
            'email_approval_used_at'    => null,
        ])->save();

        // 3) Kumpulkan penerima internal berdasarkan role
        $emails = User::where('role', strtoupper($roleTarget))
            ->pluck('email')->filter()->values()->all();

        // Fallback dari ENV jika tidak ada user
        if (empty($emails)) {
            $envKey  = 'ROLE_' . strtoupper($roleTarget) . '_EMAILS';
            $emails  = array_filter(array_map('trim', explode(',', (string) env($envKey, ''))));
        }

        // Tambahkan CC admin (opsional, ENV ADMIN_NOTIF_EMAILS="admin@...,admin2@...")
        $ccAdmins = $this->getAdminEmails();

        if (!empty($emails)) {
            try {
                $mailable = new SuratForwardedToRole($surat, strtoupper($roleTarget));

                $mailer = Mail::to($emails);
                if (!empty($ccAdmins)) {
                    $mailer->cc($ccAdmins);
                }
                $mailer->send($mailable);

                Log::info('MAIL forwarded to role', [
                    'role'     => $roleTarget,
                    'emails'   => $emails,
                    'cc'       => $ccAdmins,
                    'tracking' => $surat->tracking_code,
                ]);
            } catch (\Throwable $e) {
                Log::error('MAIL error forward role', [
                    'role'     => $roleTarget,
                    'tracking' => $surat->tracking_code,
                    'error'    => $e->getMessage(),
                ]);
            }
        } else {
            Log::warning('No recipient for role', ['role' => $roleTarget]);
        }
    }

    /**
     * Ambil daftar email admin untuk di-CC pada notifikasi internal.
     * .env: ADMIN_NOTIF_EMAILS="admin1@...,admin2@..."
     */
    protected function getAdminEmails(): array
    {
        $env = (string) env('ADMIN_NOTIF_EMAILS', '');
        return array_values(array_filter(array_map('trim', explode(',', $env))));
    }
}
