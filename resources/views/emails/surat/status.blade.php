@component('mail::message')
# Update Pengajuan Surat

Kode Tracking: **{{ $surat->tracking_code }}**  
Status terbaru: **{{ $surat->status }}**

@if($note)
> Catatan: {{ $note }}
@endif

Perihal: {{ $surat->perihal ?? '-' }}

@component('mail::button', ['url' => url('/tracking/'.$surat->tracking_code)])
Lihat Tracking
@endcomponent

Terima kasih,  
**Surat System**
@endcomponent
