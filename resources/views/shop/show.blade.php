@extends('layouts.app')
@section('title', $product->name . ' | kecils.crochet')
@section('content')
@php($photos = collect([$product->image_url])->merge($product->images->map(fn ($i) => asset('storage/' . $i->path)))->filter()->values())
<div class="grid md:grid-cols-2 gap-10">
  <div>
    <div class="aspect-square rounded-2xl border-2 border-dashed border-moss p-2 bg-bone">
      @if($photos->isNotEmpty())
        <img id="main-photo" src="{{ $photos[0] }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-xl">
      @else
        <div class="w-full h-full rounded-xl bg-moss/10 grid place-items-center font-display text-moss text-2xl">kecils.crochet</div>
      @endif
    </div>
    @if($photos->count() > 1)
    <div class="mt-3 flex gap-3">
      @foreach($photos as $url)
        <button type="button" onclick="document.getElementById('main-photo').src='{{ $url }}'" class="h-20 w-20 rounded-lg overflow-hidden border-2 border-dashed border-moss" aria-label="Lihat foto {{ $loop->iteration }}">
          <img src="{{ $url }}" alt="" class="w-full h-full object-cover">
        </button>
      @endforeach
    </div>
    @endif
  </div>
  <div>
    <h1 class="font-display font-extrabold text-4xl leading-tight">{{ $product->name }}</h1>
    <p class="text-2xl text-moss-dark font-semibold mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    <p class="mt-4 max-w-prose whitespace-pre-line">{{ $product->description }}</p>

    <p class="mt-5 text-sm">
      @if($product->is_preorder) Pre-order: dikerjakan setelah pembayaran diterima. Estimasi pengerjaan kami konfirmasi lewat WhatsApp.
      @else Ready stock, sisa {{ $product->stock }}. @endif
    </p>

    @if($product->is_preorder || $product->stock > 0)
    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-6 flex gap-3">
      @csrf
      <input type="number" name="qty" value="1" min="1" max="20" class="w-20 rounded-full border border-ink/30 bg-bone px-4 py-2.5" aria-label="Jumlah">
      <button class="rounded-full bg-ink text-bone px-7 py-2.5 font-medium hover:bg-moss-dark">Masukkan keranjang</button>
    </form>
    @else
    <p class="mt-6 font-semibold">Stok habis.</p>
    @endif

    <a href="https://wa.me/{{ config('shop.whatsapp') }}?text={{ urlencode('Halo, saya tertarik dengan ' . $product->name) }}" target="_blank" rel="noopener" class="inline-block mt-5 underline">Tanya warna atau ukuran lewat WhatsApp</a>
  </div>
</div>
@endsection
