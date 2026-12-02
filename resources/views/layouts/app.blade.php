<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','SocialHub')</title><style>
*{box-sizing:border-box}body{margin:0;background:#f4f6fb;color:#172033;font:15px system-ui, sans-serif}
nav{background:#111b35;color:white;padding:16px 5%;display:flex;gap:20px;align-items:center}nav a{color:white;text-decoration:none}
main{max-width:1100px;margin:36px auto;padding:0 20px}.card{background:white;border:1px solid #e5e9f2;border-radius:16px;padding:22px;margin:14px 0;box-shadow:0 8px 30px #1720330a}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px}
input,select{width:100%;padding:11px;border:1px solid #ccd4e2;border-radius:9px;margin:6px 0 14px}
button,.btn{background:#4f46e5;color:white;border:0;padding:11px 16px;border-radius:9px;cursor:pointer;text-decoration:none}
small,.muted{color:#667085}.alert{padding:12px;background:#e8f7ee;border-radius:9px}
table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:10px;border-bottom:1px solid #e5e9f2}
</style></head><body><nav><strong>SocialHub</strong><a href="{{ route('home') }}">Home</a>@auth<a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('orders.index') }}">Orders</a><form method="POST" action="{{ route('logout') }}" style="margin-left:auto">@csrf<button>Logout</button></form>@else<a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Register</a>@endauth</nav>
<main>@if(session('status'))<p class="alert">{{ session('status') }}</p>@endif @if($errors->any())<div class="card">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif @yield('content')</main></body></html>
