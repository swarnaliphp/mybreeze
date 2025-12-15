<x-app-layout>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">

    <title>Edit Product</title>

    <style>
        .is-invalid{
            border: 1px solid red;
        }
    </style>
</head>
<body>
  <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-10">   
<div class="container mt-5">
    <h1>Edit Product</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        
        <div class="form-group">
            <label>Product Name</label>
            <input type="text"
                   name="product_name"
                   class="form-control {{ $errors->first('product_name') ? 'is-invalid' : '' }}"
                   value="{{ old('product_name', $product->product_name) }}">
            @error('product_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

       
        <div class="form-group">
            <label>Price</label>
            <input type="number"
                   name="price"
                   class="form-control {{ $errors->first('price') ? 'is-invalid' : '' }}"
                   value="{{ old('price', $product->price) }}">
            @error('price')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="form-group">
            <label>Size</label><br>
            @php
                $sizes = ['S','M','L','XL'];
                $selectedSizes = explode(',', $product->size);
            @endphp
            @foreach ($sizes as $size)
                <label class="mr-2">
                    <input type="checkbox" name="size[]" value="{{ $size }}"
                        {{ in_array($size, $selectedSizes) ? 'checked' : '' }}>
                    {{ $size }}
                </label>
            @endforeach

            @error('size')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        @if ($product->image)
            <div class="mb-2">
                <img src="{{ asset('uploads/products/' . $product->image) }}" width="100" class="rounded shadow">
            </div>
        @endif

       
        <div class="form-group">
            <label>Upload New Image</label>
            <input type="file"
                   name="image"
                   class="form-control {{ $errors->first('image') ? 'is-invalid' : '' }}">
            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="form-group">
            <label>Description</label>
            <textarea
                name="description"
                class="form-control {{ $errors->first('description') ? 'is-invalid' : '' }}"
                rows="3">{{ old('description', $product->description) }}</textarea>

            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>

    </form>
      </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
</x-app-layout>