@extends('layouts.front')

@section('title', 'Wishlist')

@section('content')

<style>
    /* ------- Header Banner ------- */
    .wishlist-header {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        padding: 35px;
        border-radius: 12px;
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .wishlist-header h2 {
        font-size: 32px;
        font-weight: 700;
    }

    /* ------- Wishlist Card ------- */
    .wishlist-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 22px;
        border: 1px solid #eaeaea;
        transition: .3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .wishlist-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 22px rgba(0,0,0,0.1);
    }

    .wishlist-img {
        width: 100%;
        height: 130px;
        object-fit: contain;
        transition: .3s ease;
    }

    .wishlist-card:hover .wishlist-img {
        transform: scale(1.05);
    }

    .wishlist-name {
        font-size: 1.25rem;
        font-weight: 600;
        color: #333;
    }

    .price-tag {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2ecc71;
    }

    /* Buttons */
    .btn-custom {
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 14px;
        transition: .3s;
    }

    .btn-add {
        background: #2575fc;
        color: white;
    }

    .btn-add:hover {
        background: #1b5dc9;
    }

    .btn-remove {
        background: #ff4b5c;
        color: white;
    }

    .btn-remove:hover {
        background: #d93645;
    }

    /* Quantity Box */
    .qty-box {
        width: 150px;
    }

    /* ------- Empty Wishlist ------- */
    .empty-box {
        padding: 80px 20px;
        text-align: center;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .empty-box i {
        font-size: 60px;
        color: #a84444;
        animation: heartbeat 1.5s infinite ease-in-out;
    }

    @keyframes heartbeat {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15); }
    }

    .empty-text {
        font-size: 1.6rem;
        font-weight: 700;
        margin-top: 18px;
        color: #444;
    }

    .empty-subtext {
        font-size: 1rem;
        color: #777;
        margin-bottom: 20px;
    }

    .empty-btn {
        padding: 12px 28px;
        background: linear-gradient(135deg, #ff7675, #ff3d3d);
        color: rgb(255, 255, 255);
        border-radius: 8px;
        text-decoration: none;
        font-size: 1rem;
        transition: .3s ease;
    }

    .empty-btn:hover {
        background: linear-gradient(135deg, #ff4b5c, #ff1f1f);
    }

</style>


{{-- <!-- ========== HEADER ========== -->
<div class="container">
    <div class="wishlist-header">
        <h2><i class="bi bi-heart-fill"></i> My Wishlist</h2>
        <p class="mb-0">Your saved favourite products live here ❤️</p>
    </div>
</div> --}}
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
            <a href="{{ route('wishlist') }}" class="fw-semibold text-primary text-decoration-none">
                Wishlist
            </a>
        </div>
    </div>
</div>


<!-- ========== WISHLIST ITEMS ========== -->
<div class="container">
    <div class="card border-0 bg-transparent">

        @if ($wishlest->count() > 0)

            @foreach ($wishlest as $item)
                <div class="wishlist-card product_data row align-items-center">

                    <input type="hidden" class="prod_id" value="{{ $item->products->id }}">
                    <input type="hidden" class="wishlist_id" value="{{ $item->id }}">

                    <!-- Product Image -->
                    <div class="col-md-2 text-center">
                        <img src="{{ asset('assets/uploads/products/' . $item->products->image) }}"
                             class="wishlist-img"
                             alt="{{ $item->products->name }}">
                    </div>

                    <!-- Product Info -->
                    <div class="col-md-4">
                        <h5 class="wishlist-name">{{ $item->products->name }}</h5>
                        <div class="price-tag mt-1">₹{{ $item->products->selling_price }}</div>
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-2">

                        @if ($item->products->qty > 0)
                            <label class="text-secondary small">Quantity</label>
                            <div class="input-group qty-box">
                                <button class="input-group-text decrement-btn">-</button>
                                <input type="text"
                                       class="form-control qty-input text-center"
                                       value="1">
                                <button class="input-group-text increment-btn">+</button>
                            </div>
                        @else
                            <span class="badge bg-danger p-2">
                                <i class="bi bi-x-circle"></i> Out of Stock
                            </span>
                        @endif

                    </div>

                    <!-- Buttons -->
                    <div class="col-md-4 text-end">

                        @if ($item->products->qty > 0)
                            <button class="btn btn-custom btn-add addToCartBtn mb-2">
                                <i class="bi bi-cart-plus-fill"></i> Add to Cart
                            </button>
                        @endif

                        <button class="btn btn-custom btn-remove delete-wishlist-item" style="color: white;">
                            <i class="bi bi-trash-fill"></i> Remove
                        </button>

                    </div>

                </div>
            @endforeach

        @else

            <!-- ========== BEAUTIFUL EMPTY PAGE ========== -->
            <div class="empty-box mt-0">
                <i class="bi bi-heartbreak-fill"></i>

                <div class="empty-text">Your Wishlist is Empty</div>
                <p class="empty-subtext">Looks like you haven’t added anything yet.</p>

                <a href="{{ route('category') }}" class="empty-btn">
                    <i class="bi bi-shop"></i> Start Shopping
                </a>
            </div>

        @endif

    </div>
</div>

@endsection
