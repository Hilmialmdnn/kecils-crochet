<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home(Request $r)
    {
        $products = Product::where('is_active', true)
            ->when($r->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()->paginate(12)->withQueryString();
        return view('shop.home', compact('products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        return view('shop.show', compact('product'));
    }
}
