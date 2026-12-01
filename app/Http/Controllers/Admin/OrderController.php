<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.orders', ['orders' => Order::with('items')->latest()->paginate(15)]);
    }

    public function update(Request $r, Order $order)
    {
        $r->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        $order->update(['status' => $r->status]);
        return back()->with('ok', "Status {$order->code} diubah.");
    }
}
