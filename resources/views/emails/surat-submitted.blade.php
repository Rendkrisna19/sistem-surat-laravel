<p>Halo {{ $surat->applicant_name }},</p>
<p>Pengajuan Anda telah diterima.</p>
<p><b>Kode Tracking:</b> {{ $surat->tracking_code }}</p>
<p>Status saat ini: {{ $surat->status }}</p>
<p>Anda dapat melacak di {{ url('/tracking/'.$surat->tracking_code) }}</p>
