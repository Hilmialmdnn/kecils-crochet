@extends('layouts.app')
@section('title', 'Masuk admin')
@section('content')
@php($in = 'w-full rounded-lg border border-ink/30 px-3 py-2 bg-white')
<form method="POST" action="{{ route('login') }}" class="max-w-sm mx-auto space-y-4 rounded-2xl border-2 border-dashed border-moss bg-bone p-6">
  @csrf
  <h1 class="font-display font-extrabold text-3xl">Masuk admin</h1>
  <label class="block text-sm font-medium">Email<input type="email" name="email" value="{{ old('email') }}" class="{{ $in }}" required></label>
  <label class="block text-sm font-medium">Password<input type="password" name="password" class="{{ $in }}" required></label>
  <button class="w-full rounded-full bg-ink text-bone py-3 font-medium hover:bg-moss-dark">Masuk</button>
</form>
@endsection
