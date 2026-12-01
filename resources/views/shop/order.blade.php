@extends('layouts.app')
@section('title', 'Pesanan ' . $order->code)
@section('content')
@php($wa = "Halo kecils.crochet, saya sudah memesan dengan kode {$order->code} atas nama {$order->customer_name}. Mohon info pembayarannya.")
<div class="max-w-2xl">
  <h1 class="font-display font-extrabold text-4xl">Pesanan {{ $order->code }}</h1>
  <p class="mt-2">Status: <span class="inline-block rounded-full bg-ink text-bone px-3 py-0.5 text-sm font-semibold">{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</span></p>
  <p class="mt-4">Simpan halaman ini untuk cek status pesananmu. Pesanan diproses setelah pembayaran dikonfirmasi.</p>

  <div class="mt-6 divide-y divide-ink/15 border-y border-ink/15">
    @foreach($order->items as $it)
      <div class="py-3 flex justify-between"><span>{{ $it->name }} x {{ $it->qty }}</span><span>Rp {{ number_format($it->price * $it->qty, 0, ',', '.') }}</span></div>
    @endforeach
    <div class="py-3 flex justify-between font-display font-extrabold text-xl"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
  </div>

  <a href="https://wa.me/{{ config('shop.whatsapp') }}?text={{ urlencode($wa) }}" target="_blank" rel="noopener" class="inline-block mt-6 rounded-full bg-moss text-bone px-7 py-3 font-medium hover:bg-moss-dark">Konfirmasi lewat WhatsApp</a>
</div>
@endsection
