@extends('layouts.app')
@section('title', 'Pesanan | Admin')
@section('content')
@include('admin._tabs')
<h1 class="font-display font-extrabold text-3xl mb-4">Pesanan</h1>
<div class="space-y-4">
@forelse($orders as $o)
  <div class="rounded-xl bg-bone border border-ink/15 p-5 grid md:grid-cols-[1fr_auto] gap-4">
    <div>
      <p class="font-semibold">{{ $o->code }} <span class="font-normal text-sm">| {{ $o->created_at->format('d M Y H:i') }}</span></p>
      <p>{{ $o->customer_name }}, <a class="underline" target="_blank" href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $o->phone)) }}">{{ $o->phone }}</a></p>
      <p class="text-sm">{{ $o->address }}</p>
      @if($o->note)<p class="text-sm italic">Catatan: {{ $o->note }}</p>@endif
      <ul class="mt-2 text-sm list-disc pl-5">@foreach($o->items as $it)<li>{{ $it->name }} x {{ $it->qty }}</li>@endforeach</ul>
      <p class="mt-2 font-semibold">Rp {{ number_format($o->total, 0, ',', '.') }}</p>
    </div>
    <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="flex gap-2 items-start">
      @csrf @method('PATCH')
      <select name="status" class="rounded-lg border border-ink/30 px-3 py-2 bg-white">
        @foreach(\App\Models\Order::STATUSES as $k => $label)<option value="{{ $k }}" @selected($o->status === $k)>{{ $label }}</option>@endforeach
      </select>
      <button class="rounded-lg bg-ink text-bone px-4 py-2 text-sm">Simpan</button>
    </form>
  </div>
@empty
  <p>Belum ada pesanan.</p>
@endforelse
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
