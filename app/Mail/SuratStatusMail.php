<?php

namespace App\Mail;

use App\Models\Surat;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SuratStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $surat;
    public $note;

    public function __construct(Surat $surat, $note = null)
    {
        $this->surat = $surat;
        $this->note  = $note;
    }

    public function build()
    {
        return $this->subject("Update Surat [{$this->surat->tracking_code}] - {$this->surat->status}")
                    ->markdown('emails.surat.status');
    }
}
