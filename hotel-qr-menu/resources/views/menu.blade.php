@extends('layout')

@section('content')

<style>

.category-wrapper {
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 100;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
    margin-bottom: 10px;
}

.category-scroll {
    display: flex;
    overflow-x: auto;
    white-space: nowrap;
    padding: 0 10px;
}

.category-scroll::-webkit-scrollbar {
    display: none;
}

.category-btn {
    border-radius: 20px;
    font-size: 14px;
    padding: 6px 14px;
}

.category-btn.active {
    background: #0d6efd;
    color: #fff;
}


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
    min-width: 0;
}

.menu-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.menu-name {
    font-size: 15px;
    font-weight: 600;
    line-height: 1.3;
    word-break: break-word;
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
    flex-shrink: 0;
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
    color: #28a745;
}

.floating-cart {
    position: fixed;
    bottom: 10px;
    left: 10px;
    right: 10px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    padding: 12px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 1000;
}

.cart-info {
    display: flex;
    flex-direction: column;
    font-size: 14px;
}

.cart-info span {
    color: #28a745;
    font-weight: 600;
}
body {
    padding-bottom: 90px; /* space for floating cart */
}
.my-orders-btn {
    position: sticky;
    top: 58px; /* below category tabs */
    z-index: 90;
}
body {
    padding-bottom: 90px; /* height of floating cart */
}
#search {
    border-radius: 12px;
    padding-bottom: 10px;
}

.btn-outline-dark {
    border-radius: 12px;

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


<h4 class="mb-3">Menu</h4>

<!-- Search -->
{{-- <input type="text" id="search" class="form-control mb-3" placeholder="Search items..."> --}}

<div class="d-flex align-items-center gap-2 mb-3">
    <input type="text"
           id="search"
           class="form-control"
           placeholder="Search items...">

    <a href="/my-orders"
       class="btn btn-outline-dark btn-sm flex-shrink-0">
        My Orders
    </a>
</div>

<!-- Category Tabs -->
<!-- Sticky Category Tabs -->
<div class="category-wrapper">
    <div class="category-scroll">
        <button class="btn btn-outline-primary me-2 category-btn active" data-category="all">
            All
        </button>

        @foreach($categories as $category)
            <button class="btn btn-outline-primary me-2 category-btn"
                    data-category="{{ $category->id }}">
                {{ $category->name }}
            </button>
        @endforeach
    </div>
</div>

<!-- Menu Items -->
@foreach($categories as $category)
    @foreach($category->menuItems as $item)
@php
    $cart = session('cart', []);
    $qty = $cart[$item->id] ?? 0;
@endphp

<div class="menu-card menu-item"
     data-category="{{ $category->id }}"
     data-name="{{ strtolower($item->name) }}">

    <img src="{{ asset('storage/'.$item->image) }}" class="menu-img">

    <div class="menu-body">
        <div class="menu-row">
            <div>
                <div class="menu-name">{{ $item->name }}</div>
                <div class="menu-price">₹{{ $item->price }}</div>
            </div>

            <!-- Zomato logic -->
            <div id="controls-{{ $item->id }}">
                @if($qty == 0)
                    <button class="btn btn-outline-success btn-sm"
                            onclick="updateQty({{ $item->id }}, 'plus')">
                        ADD
                    </button>
                @else
                    <div class="qty-controls">
                        <button onclick="updateQty({{ $item->id }}, 'minus')">−</button>
                        <span id="qty-{{ $item->id }}">{{ $qty }}</span>
                        <button onclick="updateQty({{ $item->id }}, 'plus')">+</button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>



    @endforeach
@endforeach

<div id="floating-cart" class="floating-cart d-none">
    <div class="cart-info">
        <strong id="cart-count">0 items</strong>
        <span id="cart-total">₹0</span>
    </div>
    <a href="/cart" class="btn btn-success btn-sm">
        View Cart →
    </a>
</div>
<div id="toast" class="toast-notification">
    <span id="toast-message">Item added</span>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// Category filter
$('.category-btn').click(function () {
    $('.category-btn').removeClass('active');
    $(this).addClass('active');

    let category = $(this).data('category');

    if (category === 'all') {
        $('.menu-item').show();
        return;
    }

    $('.menu-item').hide();
    $('.menu-item[data-category="' + category + '"]').show();

    // Smooth scroll to first item
    let firstItem = $('.menu-item[data-category="' + category + '"]').first();
    if (firstItem.length) {
        $('html, body').animate({
            scrollTop: firstItem.offset().top - 80
        }, 300);
    }
});

$(window).on('scroll', function () {
    let scrollPos = $(window).scrollTop();

    $('.menu-item').each(function () {
        let top = $(this).offset().top - 100;
        let category = $(this).data('category');

        if (scrollPos >= top) {
            $('.category-btn').removeClass('active');
            $('.category-btn[data-category="' + category + '"]').addClass('active');
        }
    });
});


// Search filter
$('#search').on('keyup', function(){
    let value = $(this).val().toLowerCase();
    $('.menu-item').filter(function(){
        $(this).toggle($(this).data('name').indexOf(value) > -1)
    });
});

// Add to cart
function addToCart(id) {
    $.post('/add-to-cart/' + id, {
        _token: '{{ csrf_token() }}'
    }, function(){
        alert('Item added to cart');
    });
}

// function updateQty(id, action) {
//     $.post('/cart/update/' + id, {
//         _token: '{{ csrf_token() }}',
//         action: action
//     }, function (data) {

//         // ADD ↔ qty-controls logic
//         if (data.qty <= 0) {
//             $('#controls-' + id).html(`
//                 <button class="btn btn-outline-success btn-sm"
//                         onclick="updateQty(${id}, 'plus')">
//                     ADD
//                 </button>
//             `);
//         } else {
//             $('#controls-' + id).html(`
//                 <div class="qty-controls">
//                     <button onclick="updateQty(${id}, 'minus')">−</button>
//                     <span id="qty-${id}">${data.qty}</span>
//                     <button onclick="updateQty(${id}, 'plus')">+</button>
//                 </div>
//             `);
//         }

//         // Floating cart update
//         if (data.totalQty > 0) {
//             $('#cart-count').text(data.totalQty + ' items');
//             $('#cart-total').text('₹' + data.totalAmount);
//             $('#floating-cart').removeClass('d-none');
//         } else {
//             $('#floating-cart').addClass('d-none');
//         }
//     });
// }


function updateQty(id, action) {
    $.post('/cart/update/' + id, {
        _token: '{{ csrf_token() }}',
        action: action
    }, function (data) {

        // ADD ↔ qty-controls logic
        if (data.qty <= 0) {
            $('#controls-' + id).html(`
                <button class="btn btn-outline-success btn-sm"
                        onclick="updateQty(${id}, 'plus')">
                    ADD
                </button>
            `);
        } else {
            $('#controls-' + id).html(`
                <div class="qty-controls">
                    <button onclick="updateQty(${id}, 'minus')">−</button>
                    <span id="qty-${id}">${data.qty}</span>
                    <button onclick="updateQty(${id}, 'plus')">+</button>
                </div>
            `);
        }

        // 🔔 TOAST HERE (this is the key part)
        if (action === 'plus') {
            showToast('Item added');
            vibrate('add');
        }

        if (action === 'minus' && data.qty === 0) {
            showToast('Item removed', 'remove');
            vibrate('remove');
        }

        // Floating cart update
        if (data.totalQty > 0) {
            $('#cart-count').text(data.totalQty + ' items');
            $('#cart-total').text('₹' + data.totalAmount);
            $('#floating-cart').removeClass('d-none');
        } else {
            $('#floating-cart').addClass('d-none');
        }
    });
}


$(document).ready(function () {
    $.get('/cart-summary', function (data) {
        if (data.totalQty > 0) {
            $('#cart-count').text(data.totalQty + ' items');
            $('#cart-total').text('₹' + data.totalAmount);
            $('#floating-cart').removeClass('d-none');
        }
    });
});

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
