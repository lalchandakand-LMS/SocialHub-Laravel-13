@extends('layouts.app') @section('content')
<h1>My orders</h1><div class="card"><table><tr><th>ID</th><th>Service</th><th>Platform</th><th>Quantity</th><th>Charge</th><th>Status</th></tr>
@forelse($orders as $order)<tr><td>#{{ $order->id }}</td><td>{{ $order->service->name }}</td><td>{{ $order->service->platform->name }}</td><td>{{ $order->quantity }}</td><td>{{ number_format((float)$order->charge,2) }}</td><td>{{ $order->status->value }}</td></tr>@empty<tr><td colspan="6">No orders yet.</td></tr>@endforelse</table>{{ $orders->links() }}</div>
@endsection
