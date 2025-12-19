<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Cart;

class CartController extends Controller
{
    public function addProduct(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'Login Required'], 401);
        }

        $product = Product::find($request->product_id);

        if (!$product) {
            return response()->json(['status' => 'Product not found'], 404);
        }

        $cartExists = Cart::where('user_id', Auth::id())
            ->where('prod_id', $product->id)
            ->exists();

        if ($cartExists) {
            return response()->json(['status' => $product->name . " already in cart"]);
        }

        Cart::create([
            'user_id' => Auth::id(),
            'prod_id' => $product->id,
            'prod_qty' => $request->product_qty,
        ]);

        return response()->json(['status' => $product->name . " added to cart"]);
    }

    public function viewcart()
    {
        $cartitems = Cart::where('user_id', Auth::id())
            ->with('products')
            ->get();

        return view('frontend.cart', compact('cartitems'));
    }

    public function updatecart(Request $request)
{
    if(Auth::check()) {
        $prod_id = $request->product_id;
        $product_qty = $request->product_qty;

        $cart = Cart::where('prod_id', $prod_id)->where('user_id', Auth::id())->first();
        if($cart){
            $cart->prod_qty = $product_qty;
            $cart->save();
            return response()->json(['status' => 'Quantity Updated']);
        }
    }
    return response()->json(['status' => 'Login Required'], 401);
}


    public function deleteproduct(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => "Login to continue"]);
        }

        $prod_id = $request->product_id;

        $cartItem = Cart::where('prod_id', $prod_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($cartItem) {
            $cartItem->delete();
            return response()->json(['status' => "Product Deleted Successfully"]);
        }

        return response()->json(['status' => "Item not found"]);
    }
}
