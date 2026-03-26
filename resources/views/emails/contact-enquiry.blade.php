<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Business Enquiry</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:'Inter',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;padding:40px 20px;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:4px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

      <!-- Header -->
      <tr>
        <td style="background:#0D1B2A;padding:32px 40px;border-bottom:4px solid #C9A84C;">
          <table cellpadding="0" cellspacing="0">
            <tr>
              <td style="background:#C9A84C;width:44px;height:44px;text-align:center;vertical-align:middle;border-radius:2px;">
                <span style="font-family:Georgia,serif;font-size:1.5rem;font-weight:900;color:#0D1B2A;line-height:44px;">B</span>
              </td>
              <td style="padding-left:12px;">
                <div style="font-family:Georgia,serif;font-weight:700;font-size:1.1rem;color:#ffffff;">Bespoke</div>
                <div style="font-size:0.6rem;letter-spacing:0.14em;text-transform:uppercase;color:#C9A84C;">Business Solutions</div>
              </td>
            </tr>
          </table>
          <p style="color:rgba(255,255,255,0.6);font-size:0.85rem;margin:16px 0 0;">New Business Enquiry Received</p>
        </td>
      </tr>

      <!-- Body -->
      <tr>
        <td style="padding:40px;">
          <h2 style="font-family:Georgia,serif;color:#0D1B2A;font-size:1.5rem;margin:0 0 8px;">
            New Enquiry: {{ $data['name'] }}
          </h2>
          <p style="color:#6B7280;font-size:0.9rem;margin:0 0 32px;">
            Received on {{ now()->format('l, d F Y \a\t H:i') }} — reply directly to get back to them.
          </p>

          <!-- Details Table -->
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#F9F7F3;border-radius:4px;overflow:hidden;margin-bottom:32px;">
            @foreach ([
              ['label' => 'Full Name',      'value' => $data['name']],
              ['label' => 'Email Address',  'value' => $data['email']],
              ['label' => 'Company',        'value' => $data['company'] ?? '—'],
              ['label' => 'Business Size',  'value' => $data['stage']],
              ['label' => 'Type of Work',   'value' => $data['service'] ?? '—'],
            ] as $row)
            <tr>
              <td style="padding:12px 20px;font-size:0.8rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#0D1B2A;width:40%;border-bottom:1px solid rgba(13,27,42,0.07);">
                {{ $row['label'] }}
              </td>
              <td style="padding:12px 20px;font-size:0.9rem;color:#374151;border-bottom:1px solid rgba(13,27,42,0.07);">
                {{ $row['value'] }}
              </td>
            </tr>
            @endforeach
          </table>

          <!-- Message -->
          <h4 style="font-family:Georgia,serif;color:#0D1B2A;font-size:0.8rem;margin:0 0 12px;text-transform:uppercase;letter-spacing:0.08em;">What They Need</h4>
          <div style="background:#F9F7F3;border-left:4px solid #C9A84C;padding:20px 24px;border-radius:0 4px 4px 0;color:#374151;font-size:0.95rem;line-height:1.75;">
            {{ nl2br(e($data['message'])) }}
          </div>

          <!-- CTA -->
          <div style="margin-top:32px;padding-top:24px;border-top:1px solid rgba(13,27,42,0.08);">
            <p style="color:#6B7280;font-size:0.88rem;margin:0 0 16px;">Hit reply to respond directly to {{ $data['name'] }}:</p>
            <a href="mailto:{{ $data['email'] }}?subject=Re: Your Software Enquiry — Bespoke Business Solutions"
               style="display:inline-block;background:#C9A84C;color:#0D1B2A;padding:12px 28px;border-radius:2px;font-weight:700;font-size:0.9rem;text-decoration:none;letter-spacing:0.04em;">
              Reply to {{ $data['name'] }} →
            </a>
          </div>
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#0D1B2A;padding:24px 40px;text-align:center;">
          <p style="color:rgba(255,255,255,0.3);font-size:0.78rem;margin:0;">
            Bespoke Business Solutions · Johannesburg, South Africa<br>
            This email was generated automatically from your website contact form.
          </p>
        </td>
      </tr>
    </table>
  </td></tr>
</table>
</body>
</html>

