@extends('layouts.front')

@section('title', 'Welcome to E-Commerce')

@section('content')
@include('layouts.inc.slider')

<!-- Featured Products -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Featured Products</h2>
        <div class="owl-carousel owl-theme featured-carousel">
    @foreach ($featured_products as $prod)

        @if(!$prod->category)
            @continue
        @endif

        <a href="{{ route('productview', [optional($prod->category)->slug, $prod->slug]) }}">
            <div class="item">
                <div class="card product-card">
                    <img src="{{ asset('assets/uploads/products/' . $prod->image) }}" alt="Product"
                        class="card-img-top">

                    <div class="card-body text-center">
                        <h5 class="product-name">{{ $prod->name }}</h5>
                        <span class="selling-price">₹{{ $prod->selling_price }}</span>
                        <span class="original-price"><s>₹{{ $prod->original_price }}</s></span>
                    </div>
                </div>
            </div>
        </a>

    @endforeach
</div>

    </div>
</section>

<!-- Trending Categories -->
<section class="section bg-light">
    <div class="container">
        <h2 class="section-title">Trending Categories</h2>
        <div class="owl-carousel owl-theme trending-carousel">
            @foreach ($trending_category as $category)
                <div class="item">
                    <a href="{{ route('viewcategory', $category->slug) }}">
                        <div class="card category-card">
                            <img src="{{ asset('assets/uploads/category/' . $category->image) }}" alt="Category"
                                class="card-img-top">
                            <div class="card-body text-center">
                                <h5 class="category-name">{{ $category->name }}</h5>
                                <p class="category-desc">{{ Str::limit($category->description, 55) }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {

        $('.featured-carousel').owlCarousel({
            loop: true,
            margin: 12,
            nav: true,
            autoplay: true,
            autoplayTimeout: 2000,
            dots: false,
            responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 3 } }
        });

        $('.trending-carousel').owlCarousel({
            loop: true,
            margin: 12,
            nav: true,
            autoplay: true,
            autoplayTimeout: 2000,
            dots: false,
            responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 3 } }
        });

    });
</script>

<style>
    .section {
        padding: 60px 0;
    }
    .bg-light {
        background: #f7f9fc;
    }

    .section-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 35px;
        color: #0a3d62;
        text-transform: uppercase;
        border-left: 6px solid #007bff;
        padding-left: 12px;
    }

    .owl-carousel .item {
        padding: 12px;
    }

    .product-card, .category-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        background: #ffffff;
        transition: 0.4s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        cursor: pointer;
    }

    .product-card:hover, .category-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 26px rgba(0,0,0,0.18);
    }

    /* .card-img-top {
        height: 235px;
        object-fit: cover;
        transition: 0.4s ease;
    } */
     .card-img-top {
    width: 100%;
    height: 260px;
    object-fit: contain; /* show full image */
    background: #fff;
    padding: 8px;
}


    .product-card:hover img,
    .category-card:hover img {
        transform: scale(1.05);
    }

    .product-name, .category-name {
        font-size: 18px;
        font-weight: 600;
        color: #222;
        margin-bottom: 6px;
    }

    .selling-price {
        font-size: 19px;
        font-weight: 700;
        color: #007bff;
        margin-right: 6px;
    }

    .original-price {
        font-size: 16px;
        color: #777;
    }

    .category-desc {
        font-size: 14px;
        color: #606060;
        margin-bottom: 0;
    }

    .owl-nav button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: #007bff !important;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        color: white !important;
        font-size: 18px !important;
        transition: 0.3s ease;
    }

    .owl-nav button:hover {
        background: #0056d6 !important;
    }

    .owl-nav .owl-prev { left: -12px; }
    .owl-nav .owl-next { right: -12px; }

</style>
@endsection
