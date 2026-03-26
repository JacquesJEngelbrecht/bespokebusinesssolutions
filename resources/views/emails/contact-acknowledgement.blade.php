<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>We've received your enquiry</title>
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
        </td>
      </tr>

      <!-- Body -->
      <tr>
        <td style="padding:48px 40px;">
          <h1 style="font-family:Georgia,serif;color:#0D1B2A;font-size:1.8rem;margin:0 0 8px;">
            Thank you, {{ $data['name'] }}.
          </h1>
          <div style="width:50px;height:3px;background:#C9A84C;margin:16px 0 24px;"></div>
          <p style="color:#374151;font-size:1rem;line-height:1.8;margin:0 0 20px;">
            We've received your message and one of our developers will review it and come back to you
            within <strong style="color:#0D1B2A;">one business day</strong>.
          </p>
          <p style="color:#374151;font-size:0.95rem;line-height:1.8;margin:0 0 32px;">
            If anything else comes to mind in the meantime — more detail, screenshots, examples — feel free
            to reply to this email or reach us directly at
            <a href="mailto:info@bespokebusinessolutions.com" style="color:#C9A84C;text-decoration:none;font-weight:600;">
              info@bespokebusinessolutions.com
            </a>.
          </p>

          <!-- What to expect -->
          <div style="background:#F9F7F3;border-radius:4px;padding:28px 32px;margin-bottom:32px;">
            <h3 style="font-family:Georgia,serif;color:#0D1B2A;font-size:1.1rem;margin:0 0 20px;">What Happens Next</h3>
            @foreach ([
              ['step' => '01', 'title' => 'We Review Your Message', 'desc' => 'A developer reads through what you\'ve shared and gets a clear picture of the problem.'],
              ['step' => '02', 'title' => 'We Come Back to You', 'desc' => 'We respond within one business day — with honest thoughts and any follow-up questions.'],
              ['step' => '03', 'title' => 'Quick Discovery Chat', 'desc' => 'If it\'s a good fit, we schedule a short call to understand the detail before quoting anything.'],
              ['step' => '04', 'title' => 'Clear Proposal', 'desc' => 'We send you a plain-English proposal — what we\'ll build, how long it takes, and what it costs.'],
            ] as $item)
            <table cellpadding="0" cellspacing="0" style="margin-bottom:16px;width:100%;">
              <tr>
                <td style="width:40px;vertical-align:top;padding-top:2px;">
                  <span style="font-family:Georgia,serif;font-size:1.1rem;font-weight:800;color:#C9A84C;">{{ $item['step'] }}</span>
                </td>
                <td>
                  <strong style="display:block;color:#0D1B2A;font-size:0.9rem;margin-bottom:2px;">{{ $item['title'] }}</strong>
                  <span style="color:#6B7280;font-size:0.85rem;">{{ $item['desc'] }}</span>
                </td>
              </tr>
            </table>
            @endforeach
          </div>

          <p style="color:#6B7280;font-size:0.85rem;font-style:italic;line-height:1.7;margin:0;">
            Everything you share with us is treated with complete confidentiality.
            We look forward to understanding your problem and figuring out how we can solve it.
          </p>
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#0D1B2A;padding:24px 40px;">
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td>
                <p style="color:rgba(255,255,255,0.3);font-size:0.78rem;margin:0;">
                  Bespoke Business Solutions<br>
                  Johannesburg, South Africa<br>
                  <a href="mailto:info@bespokebusinessolutions.com" style="color:#C9A84C;text-decoration:none;">info@bespokebusinessolutions.com</a>
                </p>
              </td>
              <td align="right">
                <p style="color:rgba(255,255,255,0.2);font-size:0.72rem;margin:0;">
                  You received this because<br>you submitted an enquiry on<br>our website.
                </p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </td></tr>
</table>
</body>
</html>

