@php
  $s = \App\Models\SiteSetting::get();
  $navPages = \App\Models\Page::where('is_published', true)->orderBy('sort')->get(['title','slug','in_topbar','in_footer']);
  $tel = preg_replace('/[^0-9+]/', '', $s['phone'] ?? '');
@endphp
<!DOCTYPE html>
<html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? $s['meta_title'] }}</title>
<meta name="description" content="{{ $description ?? $s['meta_description'] }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta property="og:title" content="{{ $title ?? $s['meta_title'] }}"><meta property="og:type" content="website">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%23334E68'/%3E%3Cpath d='M7 16h18M10 9v14M14 11v10M18 12v8M22 13v6' stroke='%23fff' stroke-width='2.2' stroke-linecap='round'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}?v={{ filemtime(public_path('css/shop.css')) }}">
</head><body>
<div class="top"><div class="w">
  <nav aria-label="Інформація">@foreach($navPages->where('in_topbar', true) as $np)<a href="{{ route('page', $np->slug) }}">{{ $np->title }}</a>@endforeach<a href="{{ route('custom') }}">Кастомні антени</a><a href="{{ route('blog') }}">Блог</a></nav>
  <div class="ct">@if($tel)<a href="tel:{{ $tel }}">@include('partials.icon',['n'=>'phone']){{ $s['phone'] }}</a>@endif<span>@include('partials.icon',['n'=>'clock']){{ $s['schedule'] }}</span></div>
</div></div>
<header class="h"><div class="w">
  <a class="logo" href="{{ route('home') }}" aria-label="{{ $s['brand'] }} — на головну"><svg viewBox="0 0 34 34" aria-hidden="true"><rect width="34" height="34" rx="8" fill="#334E68"/><path d="M7 17h20M10 9v16M14.5 11v12M19 12.5v9M23.5 14v6" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/><path d="M10 9v16" stroke="#D98F3B" stroke-width="2.3" stroke-linecap="round"/></svg>@php $b = $s['brand']; $half = (int) ceil(mb_strlen($b) / 2); @endphp<span>{{ str_starts_with($b,'IronLink') ? 'Iron' : $b }}@if(str_starts_with($b,'IronLink'))<b>Link</b>@endif</span></a>
  <a class="btn catbtn" href="{{ route('catalog') }}">@include('partials.icon',['n'=>'grid'])<span>Каталог</span></a>
  <form class="search" action="{{ route('search') }}" role="search"><input name="q" value="{{ request('q') }}" placeholder="Пошук антен" aria-label="Пошук антен" maxlength="80"><button aria-label="Шукати">@include('partials.icon',['n'=>'search'])</button></form>
  <div class="hicons">
    <a class="hicon" href="{{ route('favorites') }}">@include('partials.icon',['n'=>'heart'])<span>Обране</span><i class="badge" id="favN"></i></a>
    <a class="hicon" href="{{ route('cart') }}">@include('partials.icon',['n'=>'cart'])<span>Кошик</span><i class="badge" id="cartN"></i></a>
  </div>
</div></header>
<main>@yield('main')</main>
<footer class="f"><div class="w">
  <div><a class="logo" href="{{ route('home') }}">Iron<b>Link</b></a><p>{{ $s['footer_text'] }}</p><p>{{ $s['seller'] }}</p></div>
  <div><h4>Каталог</h4><a href="{{ route('catalog') }}">Усі антени</a>@foreach(\App\Models\Product::TYPES as $k => $t)<a href="{{ route('catalog', ['type' => [$k]]) }}">{{ $t }}</a>@endforeach<a href="{{ route('custom') }}">Кастомні антени</a></div>
  <div><h4>Покупцям</h4>@foreach($navPages->where('in_footer', true) as $np)<a href="{{ route('page', $np->slug) }}">{{ $np->title }}</a>@endforeach<a href="{{ route('blog') }}">Блог</a></div>
  <div><h4>Контакти</h4>
    @if($tel)<a class="ctl" href="tel:{{ $tel }}">@include('partials.icon',['n'=>'phone']){{ $s['phone'] }}</a>@endif
    @if($s['email'])<a class="ctl" href="mailto:{{ $s['email'] }}">@include('partials.icon',['n'=>'mail']){{ $s['email'] }}</a>@endif
    @if($s['telegram'])<a class="ctl" href="https://t.me/{{ ltrim($s['telegram'],'@') }}" rel="noopener">@include('partials.icon',['n'=>'send']){{ $s['telegram'] }}</a>@endif
    <p class="ctl">@include('partials.icon',['n'=>'clock']){{ $s['schedule'] }}</p>
  </div>
</div><div class="copy"><div class="w"><span>© {{ date('Y') }} {{ $s['brand'] }}</span><span>Оплата карткою Visa / Mastercard, Apple Pay, Google Pay</span></div></div></footer>
<div class="toast" id="toast" role="status" aria-live="polite"><span id="toastT"></span><a href="{{ route('cart') }}">До кошика</a></div>
@stack('data')
<script src="{{ asset('js/shop.js') }}?v={{ filemtime(public_path('js/shop.js')) }}"></script>
</body></html>
