@extends('emails.layout')

@section('content')
  <h1 style="margin:0 0 12px 0;font-size:22px;font-weight:800;color:#2A1810;">Verify Your Email Address</h1>
  <p style="margin:0 0 14px 0;font-size:14px;line-height:1.6;color:#55463C;">
    Hello {{ $fullName ?? 'Valued Customer' }},
  </p>
  <p style="margin:0 0 20px 0;font-size:14px;line-height:1.6;color:#55463C;">
    Welcome to <strong>SweetBakes (Kenean Cake &amp; Bread)</strong>! Use the one-time verification code below to confirm your email address and secure your account:
  </p>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 22px 0;">
    <tr>
      <td align="center" style="background-color:#FAF5F0;border:2px solid #DEBE92;border-radius:16px;padding:22px 16px;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.6px;color:#8C5428;margin-bottom:8px;">
          Email Verification OTP Code
        </div>
        <div style="font-family:'Courier New',Courier,monospace;font-size:34px;font-weight:900;color:#DE1B54;letter-spacing:8px;line-height:1.2;">
          {{ $code }}
        </div>
        <div style="font-size:12px;font-weight:600;color:#786B60;margin-top:10px;">
          Expires in {{ $expiresInMinutes }} minutes
        </div>
      </td>
    </tr>
  </table>

  <div style="background-color:#FFF8F6;border:1px solid #F5D5DE;border-radius:12px;padding:12px 14px;font-size:12px;line-height:1.55;color:#6E5D53;">
    <strong style="color:#B81443;">Security Notice:</strong> Never share this verification code with anyone. SweetBakes staff will never ask for your OTP by phone, chat, or email. If you did not create an account, you can safely ignore this message.
  </div>
@endsection
