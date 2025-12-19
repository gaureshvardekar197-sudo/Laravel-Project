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
            font-size: 36px;
            border-radius: 8px;
            font-weight: 700;
        }
    </style>

    <div class="container mt-4">

        {{-- @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif --}}

        <div class="card card-custom">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fa fa-plus-circle"></i> Add Category</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ url('insert-category') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Category Name</label>
                            <input type="text" class="form-control form-control-lg" name="name"
                                placeholder="Enter category name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Slug</label>
                            <input type="text" class="form-control form-control-lg" name="slug"
                                placeholder="Unique slug name" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="3" class="form-control" placeholder="Write a short description..." required></textarea>
                        </div>

                        {{-- <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <input type="checkbox" name="status" class="form-check-input ms-5">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Popular</label>
                        <input type="checkbox" name="popular" class="form-check-input"> 
                    </div>  --}}
                        <div class="col-md-6 mt-3">
                            <input type="checkbox" name="status">
                            <label class="form-label ">Status</label>

                        </div>

                        <div class="col-md-6 mb-3 mt-3">
                            <input type="checkbox" name="popular">
                            <label class="form-label">Popular</label>

                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Meta Title</label>
                            <input type="text" class="form-control" name="meta_title" placeholder="SEO meta title"
                                required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Meta Keywords</label>
                            <textarea name="meta_keywords" rows="2" class="form-control" placeholder="Add keywords (comma separated)"
                                required></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_descrip" rows="2" class="form-control" placeholder="SEO meta description" required></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Category Image</label>
                            <input type="file" name="image" class="form-control" id="imageInput" required>
                            <img id="previewImg" src="" alt="Preview Image"
                                style="display:none; margin-top:10px; max-height:150px;">
                        </div>

                        <div class="col-md-12 text-center mt-3 ">
                            <button type="submit" class="btn btn-info btn-lg ">
                                <i class="fa fa-save"></i>&nbsp; Submit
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
