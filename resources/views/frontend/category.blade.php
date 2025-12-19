@extends('layouts.front')

@section('title')
    Category
@endsection

@section('content')

{{-- Custom CSS Styling --}}
<style>
    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a237e;
        text-align: center;
        margin-bottom: 30px;
        position: relative;
    }
    .page-title::after {
        content: "";
        display: block;
        width: 80px;
        height: 4px;
        background: #1a237e;
        margin: 10px auto 0;
        border-radius: 5px;
    }

    /* Category Card */
    .category-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: 0.3s ease-in-out;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.10);
        background: #fff;
    }
    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.16);
    }
    .category-card img {
        height: 220px;
        object-fit: cover;
        width: 100%;
    }
    .category-card .card-body {
        text-align: center;
        padding: 18px;
    }
    .category-card h5 {
        font-size: 21px;
        font-weight: 700;
        color: #0d47a1;
    }
    .category-card p {
        font-size: 15px;
        color: #555;
        height: 45px;
        overflow: hidden;
    }

    /* Anchor remove underline */
    .category-link {
        text-decoration: none !important;
    }
</style>


<div class="py-5">
    <div class="container">
        <h2 class="page-title">All Categories</h2>

        <div class="row mt-4">
            @foreach ($category as $cate)
                <div class="col-md-4 col-lg-3 mb-4">
                    <a href="{{ route('viewcategory', $cate->slug) }}" class="category-link">
                        <div class="category-card">
                            <img src="{{ asset('assets/uploads/category/' . $cate->image) }}" alt="Category Image">
                            <div class="card-body">
                                <h5>{{ $cate->name }}</h5>
                                <p>{{ $cate->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</div>

@endsection
