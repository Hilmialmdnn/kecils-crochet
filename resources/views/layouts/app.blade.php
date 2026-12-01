<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'kecils.crochet')</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<script>
tailwind.config = { theme: { extend: {
  fontFamily: { display: ['"Bricolage Grotesque"','sans-serif'], sans: ['"Instrument Sans"','sans-serif'] },
  colors: { sage:'#eef1ea', bone:'#fafaf6', ink:'#171b12', moss:{DEFAULT:'#5f6b2a',dark:'#3d4719'}, slate:'#6f7f99' }
}}}
</script>
</head>
<body class="bg-sage text-ink font-sans antialiased min-h-screen flex flex-col">
<header class="bg-ink text-bone">
  <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
    <a href="{{ route('home') }}" class="font-display font-extrabold text-2xl tracking-tight">kecils.crochet</a>
    <nav class="flex items-center gap-5 text-sm">
      <a href="{{ route('home') }}" class="hover:underline">Katalog</a>
      <a href="{{ route('custom.create') }}" class="hover:underline">Custom order</a>
      @auth @if(auth()->user()->is_admin)<a href="{{ route('admin.products.index') }}" class="hover:underline text-lime-300">Admin</a>@endif @endauth
      <a href="{{ route('cart') }}" class="border-2 border-dashed border-bone/70 rounded-full px-4 py-1.5 hover:bg-bone hover:text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">Keranjang ({{ count(session('cart', [])) }})</a>
    </nav>
  </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-10 w-full flex-1">
  @if(session('ok'))<div class="mb-6 border-2 border-dashed border-moss rounded-xl bg-bone px-4 py-3">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="mb-6 rounded-xl bg-red-50 border border-red-300 text-red-900 px-4 py-3"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>

<footer class="bg-ink text-bone/80 text-sm">
  <div class="max-w-6xl mx-auto px-4 py-6 flex flex-wrap gap-4 justify-between">
    <p>Dirajut tangan, sistem pre-order (PO).</p>
    <div class="flex gap-5">
      <a class="hover:underline" href="https://instagram.com/{{ config('shop.instagram') }}" target="_blank" rel="noopener">Instagram</a>
      <a class="hover:underline" href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>
      @auth <form method="POST" action="{{ route('logout') }}">@csrf<button class="hover:underline">Keluar</button></form>
      @else <a class="hover:underline" href="{{ route('login') }}">Admin</a> @endauth
    </div>
  </div>
</footer>
</body>
</html>
