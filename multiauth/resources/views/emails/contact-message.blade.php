<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f6f7f9;font-family:Arial,Helvetica,sans-serif;color:#15171c">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #e8eaee;border-radius:12px">
    <tr><td style="padding:20px 24px;background:#d7263d;color:#ffffff;border-radius:12px 12px 0 0;font-size:18px;font-weight:bold">New message from the website</td></tr>
    <tr><td style="padding:24px">
      <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.6">
        <tr><td style="color:#6a7180;padding-right:16px">Name</td><td><b>{{ $data['name'] }}</b></td></tr>
        <tr><td style="color:#6a7180;padding-right:16px">Email</td><td><a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></td></tr>
        <tr><td style="color:#6a7180;padding-right:16px">Phone</td><td><a href="tel:{{ preg_replace('/[^0-9+]/', '', $data['phone']) }}">{{ $data['phone'] }}</a></td></tr>
        <tr><td style="color:#6a7180;padding-right:16px">Subject</td><td>{{ $data['subject'] }}</td></tr>
      </table>
      <div style="margin-top:18px;padding:14px 16px;background:#f6f7f9;border-radius:8px;font-size:14px;line-height:1.6;white-space:pre-line">{{ $data['message'] ?: '(no message)' }}</div>
      <p style="margin:18px 0 0;font-size:12px;color:#6a7180">Reply to this email to answer the customer directly. The message is also saved in Admin → Contact Queries.</p>
    </td></tr>
  </table>
</body>
</html>
