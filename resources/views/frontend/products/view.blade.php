@extends('layouts.front')

@section('title', $product->name)

@section('content')
<div class="py-3 mb-4 shadow-sm bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-2 fs-6">
            <a href="{{ route('category') }}" ><span class="badge bg-warning text-dark px-3 py-2">Collection</span></a>
            <a href="/" class="fw-semibold text-dark text-decoration-none">
                <i class="fa fa-home"></i> Home
            </a>
            <span>/</span>
            <a href="{{ route('viewcategory', $product->category->slug) }}" class="fw-semibold text-dark text-decoration-none">
                {{ $product->category->name }}
            </a>
            <span>/</span>
            <span class="text-primary fw-bold">{{ $product->name }}</span>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="card shadow-lg p-4 product_data" style="border-radius: 14px;">
        <div class="row g-4">
            <!-- Product Image -->
            <div class="col-md-5 text-center">
                <div class="border p-2 shadow-sm rounded bg-white">
                    <img src="{{ asset('assets/uploads/products/' . $product->image) }}" class="img-fluid rounded" style="max-height: 380px; object-fit: contain;" alt="{{ $product->name }}">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-7">
                <h2 class="fw-bold">
                    {{ $product->name }}
                    @if ($product->trending == '1')
                        <span class="badge bg-danger ms-2">🔥 Trending</span>
                    @endif
                </h2>
                <hr>

                <h6 class="text-muted">Original Price: <s>Rs {{ number_format($product->original_price) }}</s></h6>
                <h4 class="text-success fw-bold">Selling Price: Rs {{ number_format($product->selling_price) }}</h4>

                <p class="mt-3 text-secondary">{{ $product->small_description }}</p>

                @if ($product->qty > 0)
                    <span class="badge bg-success">✔ In Stock</span>
                @else
                    <span class="badge bg-danger p-3">✖ Out of Stock</span>
                @endif

                <!-- Quantity -->
                <div class="mt-3">
                    <label class="fw-bold">Quantity</label>
                    <input type="hidden" class="prod_id" value="{{ $product->id }}">
                    <div class="input-group mb-3" style="width:150px;">
                        <button type="button" class="btn btn-outline-secondary decrement-btn">−</button>
                        <input type="text" class="form-control qty-input text-center" value="1">
                        <button type="button" class="btn btn-outline-secondary increment-btn">+</button>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-4">
                    @if ($product->qty > 0)
                    <button class="btn btn-primary addToCartBtn  ">
                        <i class="fa fa-shopping-cart me-1"></i> Add to Cart
                    </button>
              
                    
                @endif
                    
                   <input type="hidden" class="prod_id" value="{{ $product->id }}">
<button class="btn btn-outline-danger addToWishlist">
    <i class="fa fa-heart me-1"></i> Add to Wishlist
</button>

                </div>
            </div>
        </div>

        <!-- Description -->
        <p class="text-muted mt-5 fw-bold" style="font-size: 18px;">Description:</p>
        <span>{{ $product->description }}</span>
    </div>
</div>
@endsection

{{-- @section('scripts') --}}
{{-- <script>
$(document).ready(function() {

    // Increment / Decrement
    $('.increment-btn').click(function(e) {
        e.preventDefault();
        let input = $(this).siblings('.qty-input');
        let value = parseInt(input.val()) || 1;
        if(value < 10) input.val(value + 1);
    });

    $('.decrement-btn').click(function(e) {
        e.preventDefault();
        let input = $(this).siblings('.qty-input');
        let value = parseInt(input.val()) || 1;
        if(value > 1) input.val(value - 1);
    });

    // Add to Cart
    $('.addToCartBtn').click(function(e) {
        e.preventDefault();
        let product_id = $(this).closest('.product_data').find('.prod_id').val();
        let product_qty = $(this).closest('.product_data').find('.qty-input').val();

        $.ajaxSetup({
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
        });

        $.ajax({
            method: "POST",
            url: "{{ route('addproduct') }}",
            data: {product_id: product_id, product_qty: product_qty},
            success: function(response) {
                alert(response.status);
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert("Something went wrong!");
            }
        });
    });

});
</script> --}}

{{-- <script src="{{ asset('Fronted/JS/custom.js') }}">
</script> --}}

{{-- @endsection --}}
