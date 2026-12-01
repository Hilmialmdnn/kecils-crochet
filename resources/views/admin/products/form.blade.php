@extends('layouts.app')
@section('title', 'Form produk | Admin')
@section('content')
@php($p = $product ?? null)
@php($in = 'w-full rounded-lg border border-ink/30 px-3 py-2 bg-white')
@include('admin._tabs')
<h1 class="font-display font-extrabold text-3xl mb-6">{{ $p ? 'Edit produk' : 'Tambah produk' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $p ? route('admin.products.update', $p) : route('admin.products.store') }}" class="max-w-xl space-y-4 rounded-2xl bg-bone border border-ink/15 p-6">
  @csrf @if($p) @method('PUT') @endif
  <label class="block text-sm font-medium">Nama<input name="name" value="{{ old('name', $p?->name) }}" class="{{ $in }}" required></label>
  <label class="block text-sm font-medium">Deskripsi<textarea name="description" rows="4" class="{{ $in }}">{{ old('description', $p?->description) }}</textarea></label>
  <div class="grid grid-cols-2 gap-4">
    <label class="block text-sm font-medium">Harga (Rp)<input type="number" name="price" value="{{ old('price', $p?->price) }}" class="{{ $in }}" required></label>
    <label class="block text-sm font-medium">Stok (untuk ready stock)<input type="number" name="stock" value="{{ old('stock', $p?->stock ?? 0) }}" class="{{ $in }}" required></label>
  </div>
  <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_preorder" value="1" @checked(old('is_preorder', $p?->is_preorder ?? true))> Pre-order (tanpa batas stok)</label>
  <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p?->is_active ?? true))> Tampilkan di katalog</label>
  <label class="block text-sm font-medium">Foto utama<input type="file" name="image" accept="image/*" class="block mt-1 text-sm"></label>
  @if($p?->image_url)<img src="{{ $p->image_url }}" alt="" class="h-24 rounded-lg">@endif

  <label class="block text-sm font-medium">Foto tambahan (maksimal 5, boleh pilih beberapa sekaligus)<input type="file" name="extra_images[]" accept="image/*" multiple class="block mt-1 text-sm"></label>
  @if($p && $p->images->count())
  <div class="flex flex-wrap gap-3">
    @foreach($p->images as $img)
      <label class="text-xs text-center block">
        <img src="{{ asset('storage/' . $img->path) }}" alt="" class="h-24 rounded-lg mb-1">
        <input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> hapus
      </label>
    @endforeach
  </div>
  @endif
  <div class="flex gap-3">
    <button class="rounded-full bg-ink text-bone px-7 py-2.5 font-medium hover:bg-moss-dark">Simpan</button>
    <a href="{{ route('admin.products.index') }}" class="rounded-full border border-ink/30 px-7 py-2.5">Batal</a>
  </div>
</form>
@endsection
