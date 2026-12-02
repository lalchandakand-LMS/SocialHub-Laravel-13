@extends('layouts.app')
@section('title','SocialHub — Social Media Services')
@section('content')
<div class="card"><p class="muted">SOCIAL MEDIA GROWTH PLATFORM</p><h1>One workspace for social media services.</h1><p>Manage compliant marketing services, campaigns, orders and analytics from one secure dashboard.</p><a class="btn" href="{{ route('register') }}">Create account</a></div>
<div class="grid">@foreach(['YouTube','Facebook','TikTok','Instagram','Telegram','X','LinkedIn','Pinterest','Snapchat'] as $platform)<div class="card"><h3>{{ $platform }}</h3><p class="muted">Marketing, content and analytics services</p></div>@endforeach</div>
@endsection
