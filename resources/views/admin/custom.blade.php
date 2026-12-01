@extends('layouts.app')
@section('title', 'Custom order | Admin')
@section('content')
@include('admin._tabs')
<h1 class="font-display font-extrabold text-3xl mb-4">Custom order</h1>
<div class="space-y-4">
@forelse($requests as $c)
  <div class="rounded-xl bg-bone border border-ink/15 p-5 grid md:grid-cols-[1fr_auto] gap-4">
    <div>
      <p class="font-semibold">{{ $c->name }} <span class="font-normal text-sm">| {{ $c->created_at->format('d M Y H:i') }}</span></p>
      <a class="underline" target="_blank" href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $c->phone)) }}">{{ $c->phone }}</a>
      <p class="mt-2 whitespace-pre-line">{{ $c->description }}</p>
      @if($c->budget)<p class="text-sm mt-1">Budget: Rp {{ number_format($c->budget, 0, ',', '.') }}</p>@endif
      @if($c->reference_image)<a href="{{ asset('storage/' . $c->reference_image) }}" target="_blank"><img src="{{ asset('storage/' . $c->reference_image) }}" alt="Referensi" class="h-28 mt-3 rounded-lg"></a>@endif
    </div>
    <form method="POST" action="{{ route('admin.custom.update', $c) }}" class="flex gap-2 items-start">
      @csrf @method('PATCH')
      <select name="status" class="rounded-lg border border-ink/30 px-3 py-2 bg-white">
        @foreach(\App\Models\CustomRequest::STATUSES as $k => $label)<option value="{{ $k }}" @selected($c->status === $k)>{{ $label }}</option>@endforeach
      </select>
      <button class="rounded-lg bg-ink text-bone px-4 py-2 text-sm">Simpan</button>
    </form>
  </div>
@empty
  <p>Belum ada permintaan custom.</p>
@endforelse
</div>
<div class="mt-6">{{ $requests->links() }}</div>
@endsection
