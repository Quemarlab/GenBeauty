<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $heading }}</title></head>
<body style="margin:0;padding:0;background:#f5ede8;font-family:Georgia,'Times New Roman',serif;color:#2b1d24;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5ede8;padding:32px 12px;">
<tr><td align="center">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;">
    <tr><td align="center" style="padding:8px 0 22px;">
      <span style="font-size:34px;letter-spacing:.5px;color:#2b1d24;">Gen<span style="font-style:italic;color:{{ $primary }};">Beauty</span></span><br>
      <span style="display:inline-block;margin-top:10px;width:80px;height:1px;background:{{ $accent }};"></span>
    </td></tr>
    <tr><td style="background:#ffffff;border-radius:18px;padding:40px 36px;box-shadow:0 8px 30px rgba(61,36,51,.08);">
      <h1 style="margin:0 0 18px;font-size:30px;font-weight:normal;color:#2b1d24;line-height:1.2;">{{ $heading }}</h1>
      @foreach($lines as $line)
        <p style="margin:0 0 14px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.65;color:#4a3a42;">{{ $line }}</p>
      @endforeach

      @if(count($details))
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:22px 0 6px;border-top:1px solid #eadfd9;">
        @foreach($details as $label => $value)
          <tr>
            <td style="padding:11px 0;border-bottom:1px solid #eadfd9;font-family:Arial,Helvetica,sans-serif;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#9a8790;width:34%;vertical-align:top;">{{ $label }}</td>
            <td style="padding:11px 0;border-bottom:1px solid #eadfd9;font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#2b1d24;vertical-align:top;">{{ $value }}</td>
          </tr>
        @endforeach
      </table>
      @endif

      @if($actionLabel && $actionUrl)
        <p style="margin:28px 0 4px;text-align:center;">
          <a href="{{ $actionUrl }}" style="display:inline-block;background:{{ $primary }};color:#ffffff;text-decoration:none;font-family:Arial,Helvetica,sans-serif;font-size:13px;letter-spacing:2px;text-transform:uppercase;padding:15px 34px;border-radius:40px;">{{ $actionLabel }}</a>
        </p>
      @endif

      @if($footnote)
        <p style="margin:26px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:12.5px;line-height:1.6;color:#8a7880;">{{ $footnote }}</p>
      @endif
    </td></tr>
    <tr><td align="center" style="padding:24px 12px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.7;color:#9a8790;">
      {{ $brand }}@if($phone) · {{ $phone }}@endif @if($contactEmail) · {{ $contactEmail }}@endif<br>
      You received this email because of activity on {{ $brand }}.<br>
      Powered by Devs Team of <a href="{{ config('genbeauty.powered_by.url') }}" style="color:{{ $accent }};text-decoration:none;">{{ config('genbeauty.powered_by.name') }}</a>
    </td></tr>
  </table>
</td></tr>
</table>
</body>
</html>
