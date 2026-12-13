<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $order = Order::create($request->validated());

        $flavor = config("koms.flavors.{$order->flavor}.name");

        return redirect()
            ->to(route('home').'#order')
            ->with('order_success', "Cảm ơn {$order->name}! KOMS đã nhận đơn {$order->quantity} lon {$flavor} và sẽ gọi lại cho bạn sớm.");
    }
}
