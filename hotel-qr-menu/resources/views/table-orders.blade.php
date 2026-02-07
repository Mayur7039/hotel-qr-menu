@extends('layout')

@section('content')

<h4 class="mb-3">My Orders</h4>

@foreach($orders as $order)
<div class="card mb-3">
    <div class="card-body">
        <strong>Order #{{ $order->id }}</strong>
        <span class="badge bg-secondary float-end">
            {{ ucfirst($order->status) }}
        </span>

        <ul class="mt-2">
            @foreach($order->orderItems as $item)
                <li>
                    {{ $item->menuItem->name }}
                    × {{ $item->qty }}
                </li>
            @endforeach
        </ul>

        <div class="text-end">
            Total: ₹{{ $order->total }}
        </div>

        <a href="{{ route('order.status', $order->id) }}"
           class="btn btn-sm btn-outline-primary mt-2">
            View Status
        </a>
    </div>
</div>

@endforeach
<div class="mt-3 text-center">
<a href="/menu/{{ session('table_id') }}" class="btn btn-outline-secondary w-100 mb-2">
    Add More Items
</a>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection
