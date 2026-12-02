<?php
namespace App\Http\Controllers;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('service.platform')->latest()->paginate(20);
        return view('orders.index', compact('orders'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'=>['required','integer','exists:services,id'],
            'target_url'=>['required','url','max:2048'],
            'quantity'=>['required','integer','min:1','max:1000000'],
        ]);
        $service = Service::where('is_active', true)->findOrFail($data['service_id']);
        if ($data['quantity'] < $service->min_quantity || $data['quantity'] > $service->max_quantity) {
            throw ValidationException::withMessages(['quantity'=>'Quantity is outside this service limit.']);
        }
        // Orders are created pending. Payment capture and provider dispatch are separate,
        // idempotent workflows; never fake engagement or artificial watch-time delivery.
        $charge = round(((float)$service->unit_price * $data['quantity']) / 1000, 2);
        $order = Order::create([
            'user_id'=>$request->user()->id, 'service_id'=>$service->id,
            'target_url'=>$data['target_url'], 'quantity'=>$data['quantity'],
            'unit_price'=>$service->unit_price, 'charge'=>$charge,
            'status'=>OrderStatus::AWAITING_PAYMENT,
        ]);
        return redirect()->route('orders.index')->with('status', "Order #{$order->id} created; payment is required.");
    }
}
