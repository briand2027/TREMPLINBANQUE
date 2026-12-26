@extends('emails.layout')

@section('content')
  <p style="margin:0 0 10px;color:#087e63;font-size:12px;font-weight:bold;letter-spacing:1px;">VÉRIFICATION DE VOTRE ADRESSE</p>
  <h1 style="margin:0 0 16px;color:#06283d;font-size:26px;line-height:1.25;">Confirmez votre adresse e-mail</h1>
  <p style="margin:0 0 18px;color:#526b75;font-size:15px;line-height:1.6;">Bonjour, pour poursuivre la création de votre espace, saisissez le code ci-dessous sur la page de vérification.</p>
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td align="center" style="padding:19px;background-color:#e4fbf2;border:1px solid #b7e9d5;border-radius:8px;color:#06283d;font-size:30px;font-weight:bold;letter-spacing:6px;">{{ $code }}</td></tr></table>
  <p style="margin:18px 0 0;color:#526b75;font-size:14px;line-height:1.6;">Ce code est valable 10 minutes. Si vous n’avez pas demandé cette inscription, vous pouvez ignorer ce message.</p>
@endsection
