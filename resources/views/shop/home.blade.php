@extends('layouts.app')
@section('content')
<section class="grid md:grid-cols-[1.3fr_1fr] gap-8 items-end mb-12">
  <h1 class="font-display font-extrabold text-5xl md:text-7xl leading-[0.95] tracking-tight">Crochet everything.<br>Dibuat satu per satu.</h1>
  <div>
    <p class="max-w-sm mb-5">Beanie dan rajutan lain, dikerjakan setelah kamu pesan. Mau desain sendiri? Kami terima custom apa saja.</p>
    <a href="{{ route('custom.create') }}" class="inline-block bg-ink text-bone rounded-full px-6 py-3 font-medium border-2 border-dashed border-bone outline outline-2 outline-ink hover:bg-moss-dark">Ajukan custom order</a>
  </div>
</section>

<form method="GET" class="mb-8 flex gap-2 max-w-md">
  <input name="q" value="{{ request('q') }}" placeholder="Cari produk" class="flex-1 rounded-full border border-ink/30 bg-bone px-4 py-2.5">
  <button class="rounded-full bg-moss text-bone px-5 font-medium hover:bg-moss-dark">Cari</button>
</form>

@forelse($products as $product) @if($loop->first)<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-5 gap-y-9">@endif
  @include('shop._card', ['product' => $product])
  @if($loop->last)</div>@endif
@empty
  <p class="py-16 text-center">Belum ada produk yang cocok. Coba kata kunci lain, atau <a class="underline" href="{{ route('custom.create') }}">ajukan custom order</a>.</p>
@endforelse

<div class="mt-10">{{ $products->links() }}</div>
@endsection
