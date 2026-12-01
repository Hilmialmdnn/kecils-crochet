@extends('layouts.app')
@section('title', 'Custom order | kecils.crochet')
@section('content')
@php($in = 'w-full rounded-lg border border-ink/30 px-3 py-2 bg-white')
<div class="max-w-xl">
  <h1 class="font-display font-extrabold text-4xl">Custom order</h1>
  <p class="mt-2 mb-6">Ceritakan rajutan yang kamu mau: jenis barang, warna, ukuran, motif. Sertakan gambar referensi kalau ada.</p>
  <form method="POST" action="{{ route('custom.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-2xl border-2 border-dashed border-moss bg-bone p-6">
    @csrf
    <label class="block text-sm font-medium">Nama<input name="name" value="{{ old('name') }}" class="{{ $in }}" required></label>
    <label class="block text-sm font-medium">No. WhatsApp<input name="phone" value="{{ old('phone') }}" class="{{ $in }}" required></label>
    <label class="block text-sm font-medium">Deskripsi pesanan<textarea name="description" rows="5" class="{{ $in }}" required>{{ old('description') }}</textarea></label>
    <label class="block text-sm font-medium">Budget (Rp, opsional)<input type="number" name="budget" value="{{ old('budget') }}" class="{{ $in }}"></label>
    <label class="block text-sm font-medium">Gambar referensi (opsional)<input type="file" name="reference_image" accept="image/*" class="block mt-1 text-sm"></label>
    <button class="rounded-full bg-ink text-bone px-7 py-3 font-medium hover:bg-moss-dark">Kirim permintaan</button>
  </form>
</div>
@endsection
