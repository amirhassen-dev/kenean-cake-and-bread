<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $subject ?? 'SweetBakes · Kenean Cake & Bread' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#FAF7F5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#2A1810;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF7F5;padding:32px 14px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background-color:#FFFFFF;border:1px solid #EFE4DC;border-radius:20px;overflow:hidden;box-shadow:0 8px 24px rgba(42,24,16,0.06);">
          <tr>
            <td style="background:linear-gradient(135deg,#2A1810 0%,#3D2218 100%);padding:26px 28px;text-align:center;">
              <div style="font-size:23px;font-weight:800;letter-spacing:-0.4px;color:#FFFFFF;">
                SweetBakes <span style="color:#FF6B93;font-style:italic;font-weight:600;">· Kenean Bakery</span>
              </div>
              <div style="font-size:11px;letter-spacing:1.8px;text-transform:uppercase;color:#D8C8BE;margin-top:5px;">
                Artisan Cakes &amp; Bread &middot; Dessie, Ethiopia
              </div>
            </td>
          </tr>
          <tr>
            <td style="padding:28px;">
              @yield('content')
            </td>
          </tr>
          <tr>
            <td style="background-color:#FAF5F0;padding:18px 28px;border-top:1px solid #EFE4DC;text-align:center;font-size:11px;color:#786B60;line-height:1.5;">
              <div>Sent securely from <strong>SweetBakes · Kenean Cake &amp; Bread</strong> account security.</div>
              <div style="margin-top:4px;">Fresh Daily Pastries &amp; Custom Cakes &middot; Dessie, Ethiopia</div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
