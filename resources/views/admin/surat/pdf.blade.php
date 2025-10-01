<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { font-size: 18px; margin-bottom: 0; }
    .muted { color:#666 }
    table { width:100%; border-collapse: collapse; }
    th, td { border:1px solid #ddd; padding:6px; }
    th { background:#f5f5f5; }
  </style>
</head>
<body>
  <h1>Ringkasan Pengajuan</h1>
  <p class="muted">Kode: <b>{{ $surat->tracking_code }}</b> &nbsp; | &nbsp; Status: <b>{{ $surat->status }}</b></p>

  <h3>Data Utama</h3>
  <table>
    <tr><th>Perihal</th><td>{{ $surat->perihal ?? '-' }}</td></tr>
    <tr><th>Tanggal</th><td>{{ $surat->tanggal_surat?->format('d M Y') ?? '-' }}</td></tr>
    <tr><th>Isi</th><td>{{ $surat->isi ?? '-' }}</td></tr>
  </table>

  <h3>Pengaju</h3>
  <table>
    <tr><th>Nama</th><td>{{ $surat->applicant_name }}</td></tr>
    <tr><th>Email</th><td>{{ $surat->email }}</td></tr>
    <tr><th>Instansi</th><td>{{ $surat->instansi ?? '-' }}</td></tr>
  </table>

  <h3>Riwayat Status</h3>
  <table>
    <thead><tr><th>Waktu</th><th>From</th><th>To</th><th>By</th><th>Note</th></tr></thead>
    <tbody>
      @foreach($surat->logs as $l)
      <tr>
        <td>{{ $l->created_at->format('d M Y H:i') }}</td>
        <td>{{ $l->from_status ?? '-' }}</td>
        <td>{{ $l->to_status }}</td>
        <td>{{ optional($l->user)->name ?? '-' }}</td>
        <td>{{ $l->note ?? '-' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
