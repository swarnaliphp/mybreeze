<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-black-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-10">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
    

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <title>Products</title>
    
  </head>
  <body>

    <div class="container mt-4">

      @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
      @endif

      <h1 class="p-6 text-white">All Products</h1>

      <a href="{{ route('products.add') }}" class="btn btn-info">Add Product</a>
<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-10">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Size</th>
            <th>Image</th>
            <th>Description</th>

            
            <th colspan="2">Action</th>
          </tr>
        </thead>

        <tbody>
          @php $index = 1; @endphp

          @foreach ($products as $product)
          <tr>
            <td>{{ $index++ }}</td>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->size }}</td>

            <td>
              <img src="{{ asset('uploads/products/' . $product->image) }}" 
                   width="100" height="100" alt="Product Image">
            </td>
            <td>{{ $product->description }}</td>
           

            <td>
              <a href="{{ route('products.edit', $product->id) }}" 
                 class="btn btn-success">
                Update
              </a>
            </td>

            <td>
              <form action="{{ route('products.delete', $product->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
               <button type="submit" class="btn btn-danger"
               onclick="return confirm('Are you sure you want to delete this product?');"> Delete</button>
   

              </form>
            </td>
          </tr>
          @endforeach

        </tbody>
      </table>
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