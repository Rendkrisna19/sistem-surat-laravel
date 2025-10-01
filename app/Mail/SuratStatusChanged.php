<?php

namespace App\Mail;

use App\Models\Surat;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SuratStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Surat $surat, public string $note = ''){}

    public function build()
    {
        return $this->subject('Status Surat: '.$this->surat->status.' - '.$this->surat->tracking_code)
            ->view('emails.surat-status');
    }
}
