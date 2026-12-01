@extends('layouts.app')
@section('title', 'Keranjang | kecils.crochet')
@section('content')
<h1 class="font-display font-extrabold text-4xl mb-6">Keranjang</h1>
@if($items->isEmpty())
  <p>Keranjangmu kosong. <a href="{{ route('home') }}" class="underline">Lihat katalog</a>.</p>
@else
<div class="grid lg:grid-cols-[1.4fr_1fr] gap-10">
  <div class="divide-y divide-ink/15 border-y border-ink/15 self-start">
    @foreach($items as $i)
    <div class="py-4 flex items-center justify-between gap-4">
      <div>
        <a href="{{ route('product.show', $i->product) }}" class="font-medium hover:underline">{{ $i->product->name }}</a>
        <p class="text-sm">{{ $i->qty }} x Rp {{ number_format($i->product->price, 0, ',', '.') }}</p>
      </div>
      <div class="flex items-center gap-4">
        <span class="font-semibold">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</span>
        <form method="POST" action="{{ route('cart.remove', $i->product) }}">@csrf @method('DELETE')<button class="text-sm underline">Hapus</button></form>
      </div>
    </div>
    @endforeach
    <div class="py-4 flex justify-between font-display font-extrabold text-xl"><span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
  </div>

  <form method="POST" action="{{ route('order.store') }}" class="space-y-4 rounded-2xl border-2 border-dashed border-moss bg-bone p-6">
    @csrf
    <h2 class="font-display font-extrabold text-2xl">Data pemesan</h2>
    @php($in = 'w-full rounded-lg border border-ink/30 px-3 py-2 bg-white')
    <label class="block text-sm font-medium">Nama<input name="customer_name" value="{{ old('customer_name') }}" class="{{ $in }}" required></label>
    <label class="block text-sm font-medium">No. WhatsApp<input name="phone" value="{{ old('phone') }}" class="{{ $in }}" placeholder="08xxxxxxxxxx" required></label>
    <label class="block text-sm font-medium">Alamat lengkap<textarea name="address" rows="3" class="{{ $in }}" required>{{ old('address') }}</textarea></label>
    <label class="block text-sm font-medium">Catatan (warna, ukuran lingkar kepala)<textarea name="note" rows="2" class="{{ $in }}">{{ old('note') }}</textarea></label>
    <button class="w-full rounded-full bg-ink text-bone py-3 font-medium hover:bg-moss-dark">Buat pesanan</button>
  </form>
</div>
@endif
@endsection
