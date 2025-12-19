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
        font-size: 16px;
        border-radius: 8px;
        font-weight: 700;
    }

    .form-check-input {
        transform: scale(1.2);
        margin-left: 10px;
    }
</style>

<div class="container mt-4">

    {{-- @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif --}}

    <div class="card card-custom mx-auto col-md-10">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fa fa-edit"></i> Edit Category</h4>

            <a href="{{ route('categories.index') }}" class="btn-back  bg-warning float-end text-dark p-1" style="border-radius: 5px; font-weight:bold;">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
        </div>
         
        <div class="card-body p-4">
            <form action="{{ url('update-category/'.$category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $category->name }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control" name="slug" value="{{ $category->slug }}" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-control" required>{{ $category->description }}</textarea>
                    </div>

                    <div class="col-md-6 mt-3">
                        <input type="checkbox" name="status"  {{ $category->status == "1" ? 'checked':'' }}>
                        <label class="form-label me-3">Status</label>
                    </div>

                    <div class="col-md-6  mt-3"> 
                        <input type="checkbox" name="popular"  {{ $category->popular == "1" ? 'checked':'' }}>
                         <label class="form-label me-3">Popular</label>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" class="form-control" name="meta_title" value="{{ $category->meta_title }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" class="form-control" name="meta_keywords" value="{{ $category->meta_keywords }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control" name="meta_descrip" rows="2">{{ $category->meta_descrip }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Category Image</label>
                        <br>
                        <img src="{{ asset('assets/uploads/category/'.$category->image) }}" id="previewImg" 
                             style="max-height:150px; margin-bottom:10px;" alt="Current Image">
                        <input type="file" name="image" class="form-control" id="imageInput">
                    </div>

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
        }
        reader.readAsDataURL(e.target.files[0]);
    });
</script>
@endsection
