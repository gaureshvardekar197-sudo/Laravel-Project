@extends('layouts.front')

@section('title', 'Cart')

@section('content')
<div class="py-3 mb-4 shadow-sm bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-2 fs-6">
            <a href="{{ route('category') }}">
                <span class="badge bg-warning text-dark px-3 py-2">Collection</span>
            </a>
            <a href="/" class="fw-semibold text-dark text-decoration-none">
                <i class="fa fa-home"></i> Home
            </a>
            <span>/</span>
            <a href="{{ route('viewcart') }}" class="fw-semibold text-primary text-decoration-none">
                Cart
            </a>
        </div>
    </div>
</div>

<div class="container my-2">
    <div class="card shadow">
        @if($cartitems->count() > 0)
        <div class="card-body">
            @php $total = 0; @endphp
            @foreach ($cartitems as $item)
                <div class="row mb-4 align-items-center border-bottom pb-3 product_data">

                    <!-- Product Image -->
                    <div class="col-md-2 text-center">
                        <img src="{{ asset('assets/uploads/products/'.$item->products->image) }}" 
                             class="img-fluid rounded" alt="{{ $item->products->name }}" height="100px">
                    </div>

                    <!-- Product Name -->
                    <div class="col-md-4">
                        <h5 class="fw-bold mb-1">{{ $item->products->name }}</h5>
                    </div>

                    <!-- Price -->
                    <div class="col-md-2">
                        <h5 class="text-success fw-bold mb-0 product-price">₹{{ $item->products->selling_price }}</h5>
                        <input type="hidden" class="product-price-value" value="{{ $item->products->selling_price }}">
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-3">
                        <input type="hidden" class="prod_id" value="{{ $item->prod_id }}">
                         @if($item->products->qty > $item->prod_qty)
                        <label class="text-secondary small">Quantity</label>
                        <div class="input-group" style="width: 150px;">
                            <button class="input-group-text decrement-btn bg-light">-</button>
                            <input type="text" class="form-control qty-input text-center border-secondary" value="{{ $item->prod_qty }}">
                            <button class="input-group-text increment-btn bg-light">+</button>
                        </div>
                         @php $total += $item->products->selling_price * $item->prod_qty; @endphp
                        @else
                         <span class="badge bg-primary p-2">✖ Out of Stock</span>
                        @endif
                    </div>

                    <!-- Remove Button -->
                    <div class="col-md-1 text-end">
                        <button class="btn btn-sm btn-danger delete-cart-item">
                            <i class="bi bi-trash-fill"></i> Remove
                        </button>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center">
            <h5>Total Price: <span id="total-price">{{ $total }}</span></h5>
            <a href="{{ route('checkout') }}" class="btn btn-outline-primary">Proceed to Checkout</a>
        </div>
    @else
    {{-- <div class="card-body text-center">
        <h2>Your<i class="fa fa-shopping-cart"></i>Cart is empty</h2>
        <a href="{{ route('category') }}" class="btn btn-outline-primary float-end">Continue Shopping</a>
    </div> --}}
    <div class="card-body text-center py-1">

    <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png"
         alt="Empty Cart"
         class="mb-4"
         style="width: 180px; opacity: .9;">

    <h2 class="fw-bold text-danger mb-3">
        Your Cart is Empty
    </h2>
    <p class="text-muted fs-5 mb-4">
        Looks like you haven’t added anything to your cart yet.
    </p>

    <a href="{{ route('category') }}" class="btn btn-lg btn-primary px-4 mb-5 shadow-sm">
        <i class="fa fa-shopping-bag"></i> Start Shopping
    </a>
</div>
    @endif
    </div>
</div>
@endsection