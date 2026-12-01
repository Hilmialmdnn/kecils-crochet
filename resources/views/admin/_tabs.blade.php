<div class="flex gap-2 mb-8 text-sm font-medium">
  @foreach(['admin.products.index' => 'Produk', 'admin.orders' => 'Pesanan', 'admin.custom' => 'Custom order'] as $r => $label)
    <a href="{{ route($r) }}" class="rounded-full px-4 py-2 {{ request()->routeIs(str_replace('.index', '.*', $r)) ? 'bg-ink text-bone' : 'bg-bone border border-ink/20' }}">{{ $label }}</a>
  @endforeach
</div>
