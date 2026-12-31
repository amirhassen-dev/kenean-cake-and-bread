@extends('emails.layout')

@section('content')
  <h1 style="margin:0 0 10px 0;font-size:21px;font-weight:800;color:#2A1810;">{{ $title }}</h1>
  <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#55463C;">
    Hello {{ $recipientName ?? 'Valued Customer' }},
  </p>
  <div style="background-color:#FAF5F0;border-left:4px solid #DE1B54;border-radius:10px;padding:16px 18px;margin:0 0 22px 0;font-size:14px;line-height:1.6;color:#2A1810;">
    {{ $bodyText }}
  </div>

  @if(!empty($ctaUrl))
  <div style="text-align:center;margin:0 0 18px 0;">
    <a href="{{ $ctaUrl }}" style="display:inline-block;background-color:#DE1B54;color:#FFFFFF;text-decoration:none;font-weight:700;font-size:13px;padding:12px 24px;border-radius:999px;">
      {{ $ctaLabel ?? 'View Details' }} &rarr;
    </a>
  </div>
  @endif
@endsection
