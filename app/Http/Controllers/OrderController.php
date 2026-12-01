<?php
namespace App\Http\Controllers;
use App\Models\{Order, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_name' => 'required|max:100',
            'phone' => 'required|max:20',
            'address' => 'required|max:500',
            'note' => 'nullable|max:500',
        ]);
        $cart = session('cart', []);
        if (!$cart) return redirect()->route('home');

        $order = DB::transaction(function () use ($data, $cart) {
            $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get();
            $order = Order::create($data + ['code' => 'KC-' . strtoupper(Str::random(6)), 'total' => 0]);
            $total = 0;
            foreach ($products as $p) {
                $qty = $cart[$p->id];
                if (!$p->is_preorder) {
                    if ($p->stock < $qty) {
                        throw ValidationException::withMessages(['cart' => "Stok {$p->name} tinggal {$p->stock}."]);
                    }
                    $p->decrement('stock', $qty);
                }
                $order->items()->create(['product_id' => $p->id, 'name' => $p->name, 'price' => $p->price, 'qty' => $qty]);
                $total += $p->price * $qty;
            }
            $order->update(['total' => $total]);
            return $order;
        });

        session()->forget('cart');
        return redirect()->route('order.show', $order->code);
    }

    public function show(string $code)
    {
        $order = Order::with('items')->where('code', $code)->firstOrFail();
        return view('shop.order', compact('order'));
    }
}
