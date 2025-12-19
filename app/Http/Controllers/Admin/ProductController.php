<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // Show product list
    // public function index()
    // {
    //     $products = Product::all();
    //     return view('admin.product.index', compact('products'));
    // }
    public function index()
    {
        $products = Product::with('category')->get(); // eager load category
        return view('admin.product.index', compact('products'));
    }


    // Show add-product page
    public function add()
    {
        $category = Category::all();
        return view('admin.product.add', compact('category'));
    }

    // Insert product data
    // public function insert(Request $request)
    // {
    //     $product = new Product();

    //     $product->cate_id = $request->cate_id;
    //     $product->name = $request->name;
    //     $product->slug = $request->slug;
    //     $product->description = $request->description;
    //     $product->status = $request->status == true ? '1' : '0';
    //     $product->popular = $request->popular == true ? '1' : '0';
    //     $product->meta_title = $request->meta_title;
    //     $product->meta_keywords = $request->meta_keywords;
    //     $product->meta_descrip = $request->meta_descrip;

    //     // image upload
    //     if ($request->hasFile('image')) {
    //         $file = $request->file('image');
    //         $filename = time() . '.' . $file->getClientOriginalExtension();
    //         $file->move('uploads/products/', $filename);
    //         $product->image = $filename;
    //     }

    //     $product->save();
    //     return redirect()->route('products.add')->with('status', 'Product added successfully!');
    // }


    // public function edit($id)
    // {
    //     $product = Product::find($id);
    //      $categories = Category::all();  

    //     if (!$product) {
    //         return redirect()->back()->with('error', 'Product not found');
    //     }

    //     return view('admin.product.edit', compact('product','categories'));
    // }
    public function edit($id)
{
    $product = Product::findOrFail($id);
    $categories = Category::all();

    return view('admin.product.edit', compact('product', 'categories'));
}
public function destroy($id)
{
    $product = Product::findOrFail($id);

    $path = 'assets/uploads/products/' . $product->image;
    if (File::exists($path)) {
        File::delete($path);
    }

    $product->delete();

    return redirect()->back()->with('status', 'product deleted successfully');
}




    public function insert(Request $request)
    {
        $product = new Product(); // or Category() if it's a category

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            $file->move('assets/uploads/products/', $filename); // change path if needed
            $product->image = $filename;
        }

        // Assign values from request
        $product->cate_id = $request->input('cate_id');
        $product->name = $request->input('name');
        $product->slug = $request->input('slug');
        $product->small_description = $request->input('small_description');
        $product->description = $request->input('description');
        $product->original_price = $request->input('original_price');
        $product->selling_price = $request->input('selling_price');
        $product->qty = $request->input('qty');
        $product->tax = $request->input('tax');
        $product->status = $request->input('status') == TRUE ? '1' : '0';
        $product->trending = $request->input('trending') == TRUE ? '1' : '0';
        $product->meta_title = $request->input('meta_title');
        $product->meta_keywords = $request->input('meta_keywords');
        $product->meta_description = $request->input('meta_description', '');



        // Save to database
        $product->save();

        return redirect()->route('products.index')->with('status', "Product added successfully");
    }
public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return redirect()->back()->with('error', 'Product not found');
    }

    // Handle image upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $ext = $file->getClientOriginalExtension();
        $filename = time() . '.' . $ext;
        $file->move('assets/uploads/products/', $filename);
        $product->image = $filename;
    }

    // Update product fields
    // $product->cate_id = $request->input('cate_id');
    $product->cate_id = $request->cate_id;
    $product->name = $request->input('name');
    $product->slug = $request->input('slug');
    $product->small_description = $request->input('small_description');
    $product->description = $request->input('description');
    $product->original_price = $request->input('original_price');
    $product->selling_price = $request->input('selling_price');
    $product->qty = $request->input('qty');
    $product->tax = $request->input('tax');
    $product->status = $request->input('status') == TRUE ? '1' : '0';
    $product->trending = $request->input('trending') == TRUE ? '1' : '0';
    $product->meta_title = $request->input('meta_title');
    $product->meta_keywords = $request->input('meta_keywords');
    $product->meta_description = $request->input('meta_description','');

    $product->save();

    return redirect()->route('products.index')->with('status', 'Product updated successfully!');
}


}
