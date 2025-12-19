<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlest = Wishlest::where('user_id', Auth::id())->get();
        return view('Frontend.wishlist', compact('wishlest'));
    }

    public function add(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => "Login to continue"], 401);
        }

        $prod_id = $request->input('product_id');

        // Check if product exists
        if (!Product::find($prod_id)) {
            return response()->json(['status' => "Product does not exist"], 404);
        }

        // Prevent duplicates
        $existing = Wishlest::where('user_id', Auth::id())
            ->where('prod_id', $prod_id)
            ->first();

        if ($existing) {
            return response()->json(['status' => "Product already in wishlist"], 409);
        }

        // Save wishlist entry
        $wish = new Wishlest();
        $wish->prod_id = $prod_id;
        $wish->user_id = Auth::id();
        $wish->save();

        return response()->json(['status' => "Product added to wishlist"]);
    }
    
    public function destroy(Request $request)
    {
        $wishlist_id = $request->wishlist_id;

        $wish = Wishlest::where('id', $wishlist_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($wish) {
            $wish->delete();
            return response()->json(['status' => 'Item removed from wishlist']);
        }

        return response()->json(['status' => 'Item not found'], 404);
    }
}
