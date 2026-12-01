<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $items = Product::whereIn('id', array_keys($cart))->get()->map(fn ($p) => (object) [
            'product' => $p, 'qty' => $cart[$p->id], 'subtotal' => $p->price * $cart[$p->id],
        ]);
        return view('shop.cart', ['items' => $items, 'total' => $items->sum('subtotal')]);
    }

    public function add(Request $r, Product $product)
    {
        $qty = max(1, min(20, (int) $r->input('qty', 1)));
        $cart = session('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + $qty;
        session(['cart' => $cart]);
        return redirect()->route('cart')->with('ok', 'Masuk keranjang.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);
        return back();
    }
}
