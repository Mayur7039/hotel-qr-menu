<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function placeOrder()
    {
        $cart = session('cart');
        $tableId = session('table_id');

        if (!$cart || !$tableId) {
            return redirect('/')->with('error', 'Invalid order');
        }

        $total = 0;
        foreach ($cart as $id => $qty) {
            $item = MenuItem::findOrFail($id);
            $total += $item->price * $qty;
        }

        $order = Order::create([
            'table_id' => $tableId,
            'total' => $total,
            'status' => 'pending'
        ]);

        foreach ($cart as $id => $qty) {
            $item = MenuItem::findOrFail($id);
            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $id,
                'qty' => $qty,
                'price' => $item->price
            ]);
        }

        session()->forget('cart');

        return redirect()->route('order.status', $order->id);
    }
}
