<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Home\Item;
use App\Models\Home\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function status(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $items = Item::where('user_id', Auth::id())->where('order_id', $order->id)->get();

        return view('livewire.admin.products.order.edit', compact('items', 'order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request['status'],
        ]);

        return back();
    }
}
