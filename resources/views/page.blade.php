@extends('layouts.shop', ['title' => ($page->meta_title ?: $page->title.' — '.\App\Models\SiteSetting::get()['brand']), 'description' => $page->meta_description])
@php $s = \App\Models\SiteSetting::get(); $tel = preg_replace('/[^0-9+]/','',$s['phone']); @endphp
@section('main')
<div class="w">
  <nav class="crumbs"><span><a href="{{ route('home') }}">Головна</a></span><span>{{ $page->title }}</span></nav>
  <div class="article">
    <article class="body"><h1 style="margin-bottom:18px">{{ $page->title }}</h1><div class="prose">{{ \App\Support\Md::render($page->body) }}</div></article>
    <aside>
      <div class="pbox"><h3 style="margin-bottom:10px">Контакти</h3>
        @if($tel)<p><a href="tel:{{ $tel }}" style="font-weight:700;text-decoration:none">{{ $s['phone'] }}</a></p>@endif
        @if($s['email'])<p><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></p>@endif
        @if($s['telegram'])<p><a href="https://t.me/{{ ltrim($s['telegram'],'@') }}" rel="noopener">Telegram {{ $s['telegram'] }}</a></p>@endif
        <p style="color:var(--mut)">{{ $s['schedule'] }}</p>
      </div>
    </aside>
  </div>
</div>
@endsection
