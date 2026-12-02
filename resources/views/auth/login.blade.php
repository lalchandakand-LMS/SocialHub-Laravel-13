@extends('layouts.app') @section('content')
<div class="card" style="max-width:460px;margin:auto"><h1>Sign in</h1><form method="POST" action="{{ route('login.store') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<label><input type="checkbox" name="remember" value="1" style="width:auto"> Remember me</label><button>Login</button></form></div>@endsection
