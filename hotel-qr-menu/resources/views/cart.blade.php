@extends('layout')

@section('content')

<style>
.menu-card {
    display: flex;
    gap: 12px;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #eee;
    background: #fff;
    margin-bottom: 10px;
}

.menu-img {
    width: 90px;
    height: 90px;
    object-fit: cover;
    border-radius: 12px;
    flex-shrink: 0;
}

.menu-body {
    flex: 1;
}

.menu-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.menu-name {
    font-size: 15px;
    font-weight: 600;
}

.menu-price {
    font-size: 14px;
    color: #666;
    margin-top: 4px;
}

.qty-controls {
    display: flex;
    align-items: center;
    border: 1px solid #28a745;
    border-radius: 8px;
    overflow: hidden;
    height: 32px;
}

.qty-controls button {
    width: 32px;
    height: 32px;
    border: none;
    background: #fff;
    color: #28a745;
    font-weight: bold;
}

.qty-controls span {
    width: 28px;
    text-align: center;
    font-size: 14px;
    font-weight: 600;
}

.subtotal {
    font-weight: 600;
    margin-top: 6px;
    text-align: right;
}

.toast-notification {
    position: fixed;
    bottom: 80px; /* above floating cart */
    left: 50%;
    transform: translateX(-50%) translateY(20px);
    background: rgba(40, 167, 69, 0.95);
    color: #fff;
    padding: 10px 18px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s ease;
    z-index: 1200;
}

.toast-notification.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

.toast-notification.remove {
    background: rgba(220, 53, 69, 0.95);
}
</style>

<h4 class="mb-3">Your Cart</h4>

@if(empty($items) || $items->isEmpty())
    <p>Your cart is empty.</p>
    <a href="/menu/{{ session('table_id') }}" class="btn btn-primary">
        Back to Menu
    </a>
@else

@foreach($items as $item)
<div class="menu-card">
    <img src="{{ asset('storage/'.$item->image) }}" class="menu-img">

    <div class="menu-body">
        <div class="menu-row">
            <div>
                <div class="menu-name">{{ $item->name }}</div>
                <div class="menu-price">₹{{ $item->price }}</div>
            </div>

            <div class="qty-controls">
                <button onclick="updateQty({{ $item->id }}, 'minus')">−</button>
                <span id="qty-{{ $item->id }}">{{ $item->qty }}</span>
                <button onclick="updateQty({{ $item->id }}, 'plus')">+</button>
            </div>
        </div>

        <div class="subtotal">
            ₹{{ $item->subtotal }}
        </div>
    </div>
</div>
@endforeach

<hr>

<h5>Total: ₹<span id="cart-total">{{ $total }}</span></h5>

<form method="POST" action="/place-order">
    @csrf
    <button class="btn btn-success w-100 mb-2">
        Place Order
    </button>
</form>

<a href="/menu/{{ session('table_id') }}" class="btn btn-outline-secondary w-100 mb-2">
    Add More Items
</a>

<a href="/my-orders" class="btn btn-outline-dark w-100">
    My Orders
</a>

@endif

<div id="toast" class="toast-notification">
    <span id="toast-message">Item added</span>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// function updateQty(id, action) {
//     $.post('/cart/update/' + id, {
//         _token: '{{ csrf_token() }}',
//         action: action
//     }, function (data) {

//         if (data.totalQty <= 0) {
//             location.reload();
//             return;
//         }

//         if (action === 'plus') {
//             showToast('Item added');
//             vibrate('add');
//         }

//         if (action === 'minus' && data.qty === 0) {
//             showToast('Item removed', 'remove');
//             vibrate('remove');
//         }

//         $('#qty-' + id).text(data.qty);
//         $('#cart-total').text(data.totalAmount);
//     });
// }

function updateQty(id, action) {
    $.post('/cart/update/' + id, {
        _token: '{{ csrf_token() }}',
        action: action
    }, function (data) {

        // 🔔 Toast + Haptic
        if (action === 'plus') {
            showToast('Item added');
            vibrate('add');
        }

        if (action === 'minus' && data.qty === 0) {
            showToast('Item removed', 'remove');
            vibrate('remove');

            // ⏳ Wait for animation then reload
            setTimeout(() => {
                location.reload();
            }, 800);

            return;
        }

        // Update qty & total normally
        $('#qty-' + id).text(data.qty);
        $('#cart-total').text(data.totalAmount); //'₹' +
    });
}


function showToast(message, type = 'add') {
    let toast = $('#toast');
    $('#toast-message').text(message);

    toast.removeClass('remove');

    if (type === 'remove') {
        toast.addClass('remove');
    }

    toast.addClass('show');

    setTimeout(() => {
        toast.removeClass('show');
    }, 1500);
}
function vibrate(type = 'add') {
    if (!navigator.vibrate) return;

    if (type === 'add') {
        navigator.vibrate(30);   // short tap
    }

    if (type === 'remove') {
        navigator.vibrate([20, 40, 20]); // double tap
    }
}
</script>

@endsection




{{-- @extends('layout')

@section('content')
<h4>Cart</h4>

@if($items->isEmpty())
    <p>Your cart is empty.</p>
@else
    @foreach($items as $item)
<div class="card mb-2">
    <div class="row g-0 align-items-center">
        <!-- Image -->
        <div class="col-4">
            <img src="{{ asset('storage/'.$item->image) }}"
                 class="img-fluid rounded"
                 style="height:80px; object-fit:cover;">
        </div>

        <!-- Details -->
        <div class="col-8">
            <div class="card-body p-2">
                <strong>{{ $item->name }}</strong><br>
                Qty: {{ $item->qty }}<br>
                ₹{{ $item->price }} x {{ $item->qty }}
                <span class="float-end fw-bold">
                    ₹{{ $item->subtotal }}
                </span>
            </div>
        </div>
    </div>
</div>
@endforeach


    <h5>Total: ₹{{ $total }}</h5>

    <form method="POST" action="/place-order">
        @csrf
        <button class="btn btn-primary">Place Order</button>
        <a href="/my-orders" class="btn btn-outline-dark btn-sm">
    My Orders
</a>
    </form>
@endif


@endsection --}}
