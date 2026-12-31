@extends('emails.layout')

@section('content')
  <h1 style="margin:0 0 12px 0;font-size:22px;font-weight:800;color:#2A1810;">Password Reset OTP Code</h1>
  <p style="margin:0 0 14px 0;font-size:14px;line-height:1.6;color:#55463C;">
    Hello {{ $user->full_name ?? 'Valued Customer' }},
  </p>
  <p style="margin:0 0 20px 0;font-size:14px;line-height:1.6;color:#55463C;">
    We received a request to reset the password for your <strong>SweetBakes (Kenean Cake &amp; Bread)</strong> account. Enter the 6-digit OTP code below on the verification screen to create a new password:
  </p>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 22px 0;">
    <tr>
      <td align="center" style="background-color:#FFF5F7;border:2px dashed #DE1B54;border-radius:16px;padding:22px 16px;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.6px;color:#DE1B54;margin-bottom:8px;">
          One-Time Password (OTP)
        </div>
        <div style="font-family:'Courier New',Courier,monospace;font-size:34px;font-weight:900;color:#2A1810;letter-spacing:8px;line-height:1.2;">
          {{ $otp }}
        </div>
        <div style="font-size:12px;font-weight:600;color:#786B60;margin-top:10px;">
          Valid for {{ $expiresInMinutes }} minutes (until {{ $expiresAtLabel }})
        </div>
      </td>
    </tr>
  </table>

  <div style="background-color:#FAF5F0;border:1px solid #E6DED3;border-radius:12px;padding:12px 14px;font-size:12px;line-height:1.55;color:#55463C;">
    <strong style="color:#DE1B54;">Security Notice:</strong> This code can only be used once and invalidates automatically after failed guesses. Never share this OTP with anyone. If you did not request a password reset, please ignore this email—your current password remains secure and unchanged.
  </div>
@endsection
