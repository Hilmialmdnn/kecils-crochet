<a href="{{ route('product.show', $product) }}" class="group block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 rounded-2xl">
  <div class="aspect-square overflow-hidden rounded-2xl border-2 border-dashed border-moss p-1.5 bg-bone">
    @if($product->image_url)
      <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-xl">
    @else
      <div class="w-full h-full rounded-xl bg-moss/10 grid place-items-center font-display text-moss">kecils.crochet</div>
    @endif
  </div>
  <div class="mt-3 flex items-start justify-between gap-3">
    <div>
      <h3 class="font-medium leading-snug group-hover:underline">{{ $product->name }}</h3>
      <p class="text-moss-dark font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    </div>
    <span class="shrink-0 text-xs font-semibold rounded-full px-2.5 py-1 {{ $product->is_preorder ? 'bg-ink text-bone' : 'bg-moss text-bone' }}">{{ $product->is_preorder ? 'PO' : 'Ready' }}</span>
  </div>
</a>
