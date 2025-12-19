@extends('layouts.front')

@section('title')
   {{ $category->name }}
@endsection

@section('content')
<div class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center bg-primary p-3">{{ $category->name }}</h2>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach ($products as $prod)
                <div class="col">
                    <div class="card h-100 border shadow-sm">
                        <a href="{{ route('productview', [$category->slug, $prod->slug]) }}" 
                           class="text-decoration-none text-dark">
                            <!-- Fixed height image container -->
                            <div class="ratio ratio-1x1 bg-light">
                                <img src="{{ asset('assets/uploads/products/' . $prod->image) }}" 
                                     class="card-img-top p-2 object-fit-contain"
                                     alt="{{ $prod->name }}"
                                     loading="lazy">
                            </div>
                            
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title text-truncate">{{ $prod->name }}</h6>
                                
                                <div class="mt-auto">
                                    <div class="d-flex align-items-center mb-2">
                                        <strong class="text-primary fs-5">
                                            ₹{{ number_format($prod->selling_price, 2) }}
                                        </strong>
                                        @if($prod->original_price > $prod->selling_price)
                                            <small class="text-muted text-decoration-line-through ms-2">
                                                ₹{{ number_format($prod->original_price, 2) }}
                                            </small>
                                        @endif
                                    </div>
                                    
                                    <!-- Rating stars (optional) -->
                                    {{-- <div class="mb-2">
                                        <small class="text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </small>
                                        <small class="text-muted">(4.0)</small>
                                    </div> --}}
                                </div>
                            </div>
                            
                            {{-- <div class="card-footer bg-white border-top-0">
                                <button class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                </button>
                            </div> --}}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection