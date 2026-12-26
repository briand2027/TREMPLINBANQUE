@extends('emails.layout')

@section('content')
  <p style="margin:0 0 10px;color:#087e63;font-size:12px;font-weight:bold;letter-spacing:1px;">FORMULAIRE DE CONTACT</p>
  <h1 style="margin:0 0 16px;color:#06283d;font-size:24px;line-height:1.25;">{{ $contactMessage->subject }}</h1>
  <p style="margin:0 0 18px;color:#526b75;font-size:14px;line-height:1.6;">De : <strong>{{ $contactMessage->name }}</strong><br>E-mail : {{ $contactMessage->email }}</p>
  <div style="padding:18px;background-color:#f0f7f4;border-left:3px solid #00d69a;color:#122c36;font-size:15px;line-height:1.6;">{!! nl2br(e($contactMessage->body)) !!}</div>
@endsection
