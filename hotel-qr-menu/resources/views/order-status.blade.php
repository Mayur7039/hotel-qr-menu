@extends('layout')

@section('content')

<style>
.progress-container { width: 100%; background: #e0e0e0; border-radius: 50px; height: 10px; margin: 20px 0; }
.progress-bar { height: 10px; background: #28a745; width: 0; border-radius: 50px; transition: width 0.5s ease-in-out; }
.status-labels { display: flex; justify-content: space-between; margin-top: 10px; }
.status-labels span { font-size: 12px; text-align: center; flex: 1; position: relative; }
.status-labels span::before { content: ''; position: absolute; top: -15px; left: 50%; transform: translateX(-50%); width: 20px; height: 20px; border-radius: 50%; background-color: #ddd; z-index: 1; }
.status-labels span.active::before { background-color: #28a745; }
.card { border: 1px solid #ddd; border-radius: 8px; padding: 10px; margin-bottom: 10px; }
</style>

<h4>Order Status</h4>
<p><strong>Order ID:</strong> {{ $order->id }}</p>

<!-- Progress Bar -->
<div class="progress-container">
    <div class="progress-bar" id="progress-bar" style="width:0%"></div>
</div>

<div class="status-labels" id="status-labels">
    @php
        $statusSteps = ['pending' => 'Order Placed', 'preparing' => 'Preparing', 'served' => 'Served'];
    @endphp
    @foreach($statusSteps as $key => $label)
        <span data-status="{{ $key }}">{{ $label }}</span>
    @endforeach
</div>

<h5 class="mt-3">Items:</h5>
<div id="order-items">
    @foreach($order->orderItems as $item)
        {{-- <div class="card">
            <strong>{{ $item->menuItem->name }}</strong>
            x {{ $item->qty }}
            <span class="float-end">₹{{ $item->price * $item->qty }}</span>
        </div> --}}
        <div class="card d-flex flex-row align-items-center gap-2">
            <img src="{{ asset('storage/'.$item->menuItem->image) }}"
                style="width:70px;height:70px;object-fit:cover;border-radius:8px;">

            <div class="flex-grow-1">
                <strong>{{ $item->menuItem->name }}</strong><br>
                Qty: {{ $item->qty }}
            </div>

            <strong>₹{{ $item->price * $item->qty }}</strong>
        </div>

    @endforeach
</div>
<div class="mt-3 text-center">
<a href="/menu/{{ session('table_id') }}" class="btn btn-outline-secondary w-100 mb-2">
    Add More Items
</a>

<a href="/my-orders" class="btn btn-outline-dark w-100">
    My Orders
</a>
</div>
{{-- <a href="/my-orders" class="btn btn-outline-dark btn-sm">
    My Orders
</a> --}}

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function updateOrderStatus() {
    $.ajax({
        url: '/order-status-check/{{ $order->id }}',
        method: 'GET',
        success: function(data) {
            // Update progress bar
            let progress = 0;
            if(data.status == 'pending') progress = 33;
            else if(data.status == 'preparing') progress = 66;
            else if(data.status == 'served') progress = 100;
            $('#progress-bar').css('width', progress + '%');

            // Update status circles
            $('#status-labels span').each(function() {
                let s = $(this).data('status');
                if(data.status == 'pending') $(this).toggleClass('active', s=='pending');
                if(data.status == 'preparing') $(this).toggleClass('active', s=='pending' || s=='preparing');
                if(data.status == 'served') $(this).toggleClass('active', true);
            });

            // Update items (optional, in case kitchen updates quantities)
            let itemsHtml = '';
            data.items.forEach(function(item) {
                itemsHtml += `
                <div class="card d-flex flex-row align-items-center gap-2">
                    <img src="${item.image}"
                        style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
                    <div class="flex-grow-1">
                        <strong>${item.name}</strong><br>
                        Qty: ${item.qty}
                    </div>
                    <strong>₹${item.subtotal}</strong>
                </div>`;
                //itemsHtml += `<div class="card"><strong>${item.name}</strong> x ${item.qty} <span class="float-end">₹${item.subtotal}</span></div>`;
            });
            $('#order-items').html(itemsHtml);
        }
    });
}

// Initial call
updateOrderStatus();

// Poll every 5 seconds
setInterval(updateOrderStatus, 5000);
</script>

@endsection
