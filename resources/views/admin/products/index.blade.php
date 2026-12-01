@extends('layouts.app')
@section('title', 'Produk | Admin')
@section('content')
@include('admin._tabs')
<div class="flex items-center justify-between mb-4">
  <h1 class="font-display font-extrabold text-3xl">Produk</h1>
  <a href="{{ route('admin.products.create') }}" class="rounded-full bg-moss text-bone px-5 py-2 font-medium hover:bg-moss-dark">Tambah produk</a>
</div>
<div class="overflow-x-auto rounded-xl bg-bone border border-ink/15">
<table class="w-full text-sm">
  <thead class="text-left bg-ink/5"><tr><th class="p-3">Produk</th><th class="p-3">Harga</th><th class="p-3">Tipe</th><th class="p-3">Stok</th><th class="p-3">Tampil</th><th class="p-3"></th></tr></thead>
  <tbody>
  @forelse($products as $p)
    <tr class="border-t border-ink/10">
      <td class="p-3 font-medium">{{ $p->name }}</td>
      <td class="p-3">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
      <td class="p-3">{{ $p->is_preorder ? 'PO' : 'Ready' }}</td>
      <td class="p-3">{{ $p->is_preorder ? '-' : $p->stock }}</td>
      <td class="p-3">{{ $p->is_active ? 'Ya' : 'Tidak' }}</td>
      <td class="p-3 flex gap-3 justify-end">
        <a class="underline" href="{{ route('admin.products.edit', $p) }}">Edit</a>
        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="underline text-red-700">Hapus</button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="6" class="p-6 text-center">Belum ada produk. Tambahkan produk pertamamu.</td></tr>
  @endforelse
  </tbody>
</table></div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
