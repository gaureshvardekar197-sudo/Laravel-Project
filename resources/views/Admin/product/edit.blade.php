@extends('layouts.admin')

@section('content')
    <style>
        .form-label {
            font-weight: 600;
        }

        .card-custom {
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-info {
            padding: 10px 25px;
            font-size: 18px;
            border-radius: 8px;
            font-weight: 700;
        }
    </style>

    <div class="container mt-4">

        <div class="card card-custom">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fa fa-plus-circle"></i> Edit Product</h4>

                <a href="{{ route('products.index') }}" class="btn-back  bg-warning float-end text-dark p-1" style="border-radius: 5px; font-weight:bold;">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('update-product', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label">Category</label>
                            <select class="form-control" name="cate_id" required>
                                @foreach ($categories as $cate)
                                    <option value="{{ $cate->id }}"
                                        {{ $cate->id == $product->cate_id ? 'selected' : '' }}>
                                        {{ $cate->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>



                        <!-- Slug -->
                        <div class="col-md-6 mt-2">
                            <label class="form-label">Slug</label>
                            <input type="text" class="form-control" name="slug" value="{{ $product->slug }}"
                                placeholder="Enter slug" required>
                        </div>
                        <!-- Name -->
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" value="{{ $product->name }}" name="name"
                                placeholder="Enter product name" required>
                        </div>

                        <!-- Quantity -->
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" value="{{ $product->qty }}" name="qty"
                                placeholder="Enter quantity" required>
                        </div>

                        <!-- Original Price -->
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Original Price</label>
                            <input type="text" class="form-control" value="{{ $product->original_price }}"
                                name="original_price" placeholder="Original price" required>
                        </div>

                        <!-- Selling Price -->
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Selling Price</label>
                            <input type="text" class="form-control" value="{{ $product->selling_price }}"
                                name="selling_price" placeholder="Selling price" required>
                        </div>

                        <!-- Tax -->
                        <div class="col-md-6">
                            <label class="form-label">Tax</label>
                            <input type="text" class="form-control" value="{{ $product->tax }}" name="tax"
                                placeholder="Tax">
                        </div>

                        <div class="col-md-12 mt-3 d-flex align-items-center ">
                            <div class="form-check">
                                <input type="checkbox" id="status" {{ $product->status == '1' ? 'checked' : '' }}
                                    name="status">
                                <label for="status" style="margin-right: 100px;">Status</label>
                            </div>

                            <div class="form-check">
                                <input type="checkbox" id="trending" {{ $product->trending == '1' ? 'checked' : '' }}
                                    name="trending">
                                <label for="popular">Trending</label>
                            </div>
                        </div>


                        <!-- Small Description -->
                        <div class="col-md-12">
                            <label class="form-label">Short Description</label>
                            <textarea class="form-control" name="small_description" rows="2" placeholder="Short description">{{ $product->small_description }}</textarea>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Full description">{{ $product->description }}</textarea>
                        </div>

                        <!-- Meta Title -->
                        <div class="col-md-12">
                            <label class="form-label">Meta Title</label>
                            <input type="text" class="form-control" value="{{ $product->meta_title }}" name="meta_title"
                                placeholder="SEO meta title">
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-12">
                            <label class="form-label">Meta Keywords</label>
                            <textarea class="form-control" name="meta_keywords" rows="2" placeholder="SEO keywords">{{ $product->description }}</textarea>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-md-12">
                            <label class="form-label">Meta Description</label>
                            <textarea class="form-control" name="meta_description" rows="2" placeholder="SEO meta description">{{ $product->description }}</textarea>
                        </div>

                        <!-- Image -->
                        {{-- <div class="col-md-12">
                            <label class="form-label">Product Image</label>
                            <input type="file" class="form-control" name="image" id="imageInput" required>
                            <img id="previewImg" src="" alt="Preview Image"
                                style="display:none; margin-top:10px; max-height:150px;">
                        </div> --}}
                        <div class="col-md-12">
                            <label class="form-label">Product Image</label>
                            <br>
                            <img src="{{ asset('assets/uploads/products/' . $product->image) }}" id="previewImg"
                                style="max-height:150px; margin-bottom:10px;" alt="Current Image">
                            <input type="file" name="image" class="form-control" id="imageInput">
                        </div>

                        <!-- Submit Button -->
                        <div class="col-md-12 text-center mt-3">
                            <button type="submit" class="btn btn-info btn-lg">
                                <i class="fa fa-save"></i> Update
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        // Image preview
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const reader = new FileReader();
            reader.onload = function() {
                const img = document.getElementById('previewImg');
                img.src = reader.result;
                img.style.display = 'block';
            }
            reader.readAsDataURL(e.target.files[0]);
        });
    </script>
@endsection
