<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:0;background-color:#eef4f2;font-family:Arial,Helvetica,sans-serif;color:#122c36;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#eef4f2;">
    <tr><td align="center" style="padding:28px 12px;">
      <table role="presentation" width="560" cellspacing="0" cellpadding="0" style="width:100%;max-width:560px;background-color:#ffffff;border:1px solid #dce8e6;border-radius:12px;overflow:hidden;">
        <tr><td style="padding:25px 30px;border-bottom:3px solid #00d69a;">
          <img src="{{ $message->embed(public_path('brand/logo-couleur.png')) }}" alt="Tremplin Banque" width="190" style="display:block;width:190px;max-width:100%;height:auto;border:0;">
        </td></tr>
        <tr><td style="padding:30px;">@yield('content')</td></tr>
        <tr><td style="padding:20px 30px;background-color:#06283d;color:#d7e9e7;font-size:12px;line-height:1.6;">
          Tremplin Banque<br>Une question ? <a href="mailto:support@tremplinbanque.com" style="color:#8ce9cc;">support@tremplinbanque.com</a>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
