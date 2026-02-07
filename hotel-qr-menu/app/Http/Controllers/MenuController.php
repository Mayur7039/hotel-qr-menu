<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\OrderItem;
use App\Models\Order;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index($table)
    {
        session(['table_id' => $table]);

        $categories = MenuCategory::with('menuItems')->get();

        return view('menu', compact('categories'));
    }

    public function addToCart($id)
    {
        // Get cart from session or empty array
        $cart = session()->get('cart', []);

        // Add item to cart (increase quantity if exists)
        $cart[$id] = ($cart[$id] ?? 0) + 1;

        // Save back to session
        session(['cart' => $cart]);

        // Redirect back to menu
        return redirect()->back();
    }

// public function updateCart($id, Request $request)
// {
//     $cart = session('cart', []);
//     $action = $request->action;

//     if ($action === 'plus') {
//         $cart[$id] = ($cart[$id] ?? 0) + 1;
//     } else {
//         if (isset($cart[$id])) {
//             $cart[$id]--;
//             if ($cart[$id] <= 0) {
//                 unset($cart[$id]);
//             }
//         }
//     }

//     session(['cart' => $cart]);

//     $totalQty = 0;
//     $totalAmount = 0;

//     foreach ($cart as $itemId => $qty) {
//         $item = MenuItem::find($itemId);
//         $totalQty += $qty;
//         $totalAmount += $item->price * $qty;
//     }

//     return response()->json([
//         'qty' => $cart[$id] ?? 0,
//         'itemTotal' => $item->price * ($cart[$id] ?? 0),
//         'totalQty' => $totalQty,
//         'totalAmount' => $totalAmount
//     ]);

// }

public function updateCart(Request $request, $id)
{
    $cart = session()->get('cart', []);

    if ($request->action === 'plus') {
        $cart[$id] = ($cart[$id] ?? 0) + 1;
    }

    if ($request->action === 'minus') {
        if (isset($cart[$id])) {
            $cart[$id]--;

            // ✅ REMOVE ITEM if qty becomes 0
            if ($cart[$id] <= 0) {
                unset($cart[$id]);
            }
        }
    }

    session()->put('cart', $cart);

    // 🔢 Calculate totals
    $totalQty = 0;
    $totalAmount = 0;

    foreach ($cart as $itemId => $qty) {
        $item = MenuItem::find($itemId);
        if ($item) {
            $totalQty += $qty;
            $totalAmount += $item->price * $qty;
        }
    }

    return response()->json([
        'qty' => $cart[$id] ?? 0,
        'totalQty' => $totalQty,
        'totalAmount' => $totalAmount
    ]);
}



    public function cart()
    {
        // Get cart from session
        $cart = session('cart', []);

        if (empty($cart)) {
            // Empty cart view
            return view('cart', [
                'items' => collect(),
                'total' => 0
            ]);
        }

        // Fetch items from database
        $items = \App\Models\MenuItem::whereIn('id', array_keys($cart))->get();

        // Attach quantity from session
        $items->map(function($item) use ($cart) {
            $item->qty = $cart[$item->id];
            $item->subtotal = $item->price * $cart[$item->id];
            return $item;
        });

        // Calculate total
        $total = $items->sum('subtotal');

        return view('cart', compact('items', 'total'));
    }

    public function placeOrder()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        // Calculate total
        $items = \App\Models\MenuItem::whereIn('id', array_keys($cart))->get();
        $total = 0;
        foreach ($items as $item) {
            $total += $item->price * $cart[$item->id];
        }

        // Create order
        $order = \App\Models\Order::create([
            'table_id' => session('table_id'),
            'total' => $total,
            'status' => 'pending', // default status
        ]);

        // Create order items
        foreach ($cart as $id => $qty) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $id,
                'qty' => $qty,
                'price' => $items->firstWhere('id', $id)->price
            ]);
        }

        // Clear cart
        session()->forget('cart');

        // ✅ Redirect to order status page
        return view('success', [
    'orderId' => $order->id
]);


        // return redirect()->route('order.status', ['id' => $order->id])
        //                 ->with('success', 'Order placed successfully! Please wait, your order is being prepared.');
    }

    public function orderStatus($id)
    {
        $order = \App\Models\Order::with('orderItems.menuItem')->findOrFail($id);

        return view('order-status', compact('order'));
    }

    public function tableOrders()
{
    $tableId = session('table_id');

    if (!$tableId) {
        return redirect('/');
    }

    $orders = Order::with('orderItems.menuItem')
        ->where('table_id', $tableId)
        ->latest()
        ->get();

    return view('table-orders', compact('orders'));
}


    // public function orderStatusCheck($id)
    // {
    //     $order = \App\Models\Order::with('orderItems.menuItem')->findOrFail($id);

    //     return response()->json([
    //         'status' => $order->status,
    //         'total' => $order->total,
    //         'items' => $order->orderItems->map(function($item) {
    //             return [
    //                 'name' => $item->menuItem->name,
    //                 'qty' => $item->qty,
    //                 'subtotal' => $item->price * $item->qty
    //             ];
    //         })
    //     ]);
    // }

    public function orderStatusCheck($id)
{
    $order = \App\Models\Order::with('orderItems.menuItem')->findOrFail($id);

    return response()->json([
        'status' => $order->status,
        'items' => $order->orderItems->map(function ($item) {
            return [
                'name' => $item->menuItem->name,
                'qty' => $item->qty,
                'subtotal' => $item->price * $item->qty,
                'image' => asset('storage/'.$item->menuItem->image),
            ];
        })
    ]);
}

public function orderSuccess()
{
    session()->forget('cart'); // IMPORTANT
    return view('order-success');
}







}
