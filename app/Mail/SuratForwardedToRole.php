<?php

namespace App\Mail;

use App\Models\Surat;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SuratForwardedToRole extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Surat $surat, public string $targetRole){}

    public function build()
    {
        return $this->subject('Surat Baru Menunggu Aksi ('.$this->targetRole.') - '.$this->surat->tracking_code)
            ->view('emails.surat-forwarded');
    }
}
