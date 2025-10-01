<p>Halo Tim {{ $targetRole }},</p>
<p>Ada surat yang menunggu tindakan Anda.</p>
<p><b>Kode:</b> {{ $surat->tracking_code }} | <b>Perihal:</b> {{ $surat->perihal ?? '-' }}</p>
<p>Pengaju: {{ $surat->applicant_name }} ({{ $surat->email }})</p>
<p>Detail: {{ url('/'.$this->routePath($targetRole)) }}</p>

@php
// opsional: generate path contoh
@endphp
