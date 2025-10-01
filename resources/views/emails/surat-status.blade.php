<p>Halo {{ $surat->applicant_name }},</p>
<p>Status surat Anda berubah menjadi: <b>{{ $surat->status }}</b></p>
@if($note)<p>Catatan: {{ $note }}</p>@endif
<p>Kode: {{ $surat->tracking_code }}</p>
<p>Lacak: {{ url('/tracking/'.$surat->tracking_code) }}</p>
