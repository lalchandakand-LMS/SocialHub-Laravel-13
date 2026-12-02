@extends('layouts.app') @section('content')
<h1>{{ ucfirst($role) }} dashboard</h1><div class="grid">
<div class="card"><small>{{ $role === 'admin' ? 'All orders' : 'Your orders' }}</small><h2>{{ $orderCount }}</h2></div>
<div class="card"><small>Active services</small><h2>{{ $serviceCount }}</h2></div>
<div class="card"><small>Account role</small><h2>{{ ucfirst($role) }}</h2></div></div>
<div class="card"><h2>Recent orders</h2><table><tr><th>Order</th><th>Service</th><th>Status</th><th>Charge</th></tr>
@forelse($orders as $order)<tr><td>#{{ $order->id }}</td><td>{{ $order->service?->name }}</td><td>{{ $order->status->value }}</td><td>{{ number_format((float)$order->charge,2) }}</td></tr>@empty<tr><td colspan="4">No orders yet.</td></tr>@endforelse</table></div>
@endsection
