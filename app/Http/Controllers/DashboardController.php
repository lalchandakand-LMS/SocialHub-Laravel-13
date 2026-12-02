<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Service;
class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $orders = $user->role === UserRole::ADMIN
            ? Order::with(['user','service'])->latest()->limit(10)->get()
            : $user->orders()->with('service')->latest()->limit(10)->get();
        return view('dashboard', [
            'orders'=>$orders,
            'serviceCount'=>Service::where('is_active', true)->count(),
            'orderCount'=>$user->role === UserRole::ADMIN ? Order::count() : $user->orders()->count(),
            'role'=>$user->role->value,
        ]);
    }
}
