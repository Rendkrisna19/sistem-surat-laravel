<?php

namespace App\Mail;

use App\Models\Surat;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SuratSubmittedToApplicant extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Surat $surat){}

    public function build()
    {
        return $this->subject('Pengajuan Diterima - Kode '.$this->surat->tracking_code)
            ->view('emails.surat-submitted');
    }
}
