<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    
    public function index(){
        $products = Product::all();
        return view('dashboard', compact('products'));
    }

    public function addProduct(){
        return view('add');
    }

    public function createData(Request $request){
        $request->validate([
            'product_name' => 'required',
            'price' => 'required',
            'size' => 'required|array',
            'image' => 'required|file|mimes:jpg,jpeg,png|max:10240',
            'description' => 'required',
        ]);

        $product = new Product();
        $product->product_name = $request->product_name;
        $product->price = $request->price;
        $product->size = implode(',', $request->size);

        if ($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $product->image = $filename;
        }

        $product->description = $request->description;
        $product->save();

        return redirect()->route('dashboard')->with('success', 'Product created successfully');
    }

    public function editView($id){
        $product = Product::findOrFail($id);
        return view('edit', compact('product'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'product_name' => 'required',
            'price'        => 'required',
            'size'         => 'required|array',
            'image'        => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'description'  => 'required',
        ]);

        $product = Product::findOrFail($id);
        $product->product_name = $request->product_name;
        $product->price = $request->price;
        $product->size = implode(',', $request->size);

        if ($request->hasFile('image')){
            // delete old image
            $oldImage = public_path('uploads/products/' . $product->image);
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }

            // upload new image
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $product->image = $filename;
        }

        $product->description = $request->description;
        $product->save();

        return redirect()->route('dashboard')->with('success', 'Product updated successfully');
    }

    public function deleteProduct($id){
        $product = Product::findOrFail($id);

        $imagePath = public_path('uploads/products/' . $product->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Product deleted successfully');
    }
}
