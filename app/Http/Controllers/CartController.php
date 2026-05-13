<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cart;

    public function __construct(CartService $cart)
    {
        $this->cart = $cart;
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $quantity = $request->input('quantity', 1);
        
        $this->cart->add(
            $product->id,
            $product->name,
            $product->price,
            $quantity,
            [
                'size' => $request->input('size'),
                'color' => $request->input('color')
            ]
        );
        
        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function index()
    {
        $cartItems = $this->cart->getContent();
        $total = $this->cart->total();
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function update(Request $request, $productId)
    {
        $this->cart->update($productId, $request->quantity);
        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui');
    }

    public function remove($productId)
    {
        $this->cart->remove($productId);
        return redirect()->route('cart.index')->with('success', 'Item dihapus');
    }
}