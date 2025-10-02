<!doctype html>
<html>
<head><meta charset="utf-8"><title>Action required</title></head>
<body style="margin:0;padding:0;background:#f6f7fb;font-family:Arial,Helvetica,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f6f7fb;padding:24px 0;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;">
        <tr>
          <td style="padding:16px 20px;border-bottom:1px solid #eef0f4;background:#fafbff;">
            <img src="{{ $logoCid }}" alt="Logo" style="height:32px">
          </td>
        </tr>
        <tr><td style="padding:20px;">
          <h2 style="margin:0 0 10px;color:#111827;font-size:18px;">Your action required</h2>
          <p style="margin:0 0 14px;color:#374151;font-size:14px;">
            Kode: <b>{{ $surat->tracking_code }}</b><br>
            Perihal: {{ $surat->perihal ?? '-' }}<br>
            Pengaju: {{ $surat->applicant_name }} ({{ $surat->email }})
          </p>

          <div style="margin:14px 0 20px;">
            <a href="{{ $approveUrl }}" style="background:#16a34a;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px;margin-right:8px;display:inline-block;">Approve</a>
            <a href="{{ $rejectUrl }}"  style="background:#dc2626;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px;display:inline-block;">Reject</a>
          </div>

          <p style="margin:8px 0 0;color:#6b7280;font-size:12px;">Link berlaku 3 hari, sekali pakai.</p>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
