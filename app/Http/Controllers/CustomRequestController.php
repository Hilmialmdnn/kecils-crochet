<?php
namespace App\Http\Controllers;
use App\Models\CustomRequest;
use Illuminate\Http\Request;

class CustomRequestController extends Controller
{
    public function create() { return view('shop.custom'); }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:100',
            'phone' => 'required|max:20',
            'description' => 'required|max:2000',
            'budget' => 'nullable|integer|min:0',
            'reference_image' => 'nullable|image|max:4096',
        ]);
        if ($r->hasFile('reference_image')) {
            $d['reference_image'] = $r->file('reference_image')->store('custom', 'public');
        }
        CustomRequest::create($d);
        return redirect()->route('custom.create')->with('ok', 'Permintaan terkirim. Kami hubungi lewat WhatsApp untuk bahas harga dan waktu pengerjaan.');
    }
}
