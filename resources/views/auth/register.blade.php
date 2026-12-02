@extends('layouts.app') @section('content')
<div class="card" style="max-width:460px;margin:auto"><h1>Create customer account</h1><form method="POST" action="{{ route('register.store') }}">@csrf
<label>Name</label><input name="name" value="{{ old('name') }}" required maxlength="120">
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Password</label><input type="password" name="password" required minlength="12">
<label>Confirm password</label><input type="password" name="password_confirmation" required>
<button>Create account</button></form></div>@endsection
