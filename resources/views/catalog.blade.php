@extends('layouts.shop', ['title' => \App\Models\SiteSetting::get()['catalog_title'].' — купити в Україні | '.\App\Models\SiteSetting::get()['brand']])
@php
  $s = \App\Models\SiteSetting::get();
  $q = fn(array $over) => route('catalog', array_filter(array_merge(request()->except('page'), $over), fn($v) => $v !== null && $v !== ''));
  $selTypes = $f['type'] ?? [];
@endphp
@section('main')
<div class="w">
  <nav class="crumbs" aria-label="Навігація"><span><a href="{{ route('home') }}">Головна</a></span><span>{{ $s['catalog_title'] }}</span></nav>
  <div class="sh" style="margin-bottom:18px"><h1>{{ $s['catalog_title'] }}</h1><button class="btn ghost mfbtn" type="button" id="mf">@include('partials.icon',['n'=>'filter'])Фільтри</button></div>
  <div class="cat">
    <form class="filters" id="filters" method="get" action="{{ route('catalog') }}">
      <input type="hidden" name="sort" value="{{ $f['sort'] }}"><input type="hidden" name="view" value="{{ $f['view'] }}">
      <h4>Ціна, грн</h4>
      <div class="range"><input type="number" name="min" inputmode="numeric" placeholder="{{ $priceMin }}" value="{{ $f['min'] ?? '' }}" aria-label="Ціна від"><span>—</span><input type="number" name="max" inputmode="numeric" placeholder="{{ $priceMax }}" value="{{ $f['max'] ?? '' }}" aria-label="Ціна до"></div>
      <h4>Наявність</h4>
      <label><input type="checkbox" name="stock" value="1" @checked(!empty($f['stock']))> В наявності</label>
      <h4>Тип антени</h4>
      @foreach(\App\Models\Product::TYPES as $k => $t)@if($types->get($k))<label><input type="checkbox" name="type[]" value="{{ $k }}" @checked(in_array($k,$selTypes))> {{ $t }} <small>{{ $types->get($k) }}</small></label>@endif @endforeach
      <h4>Частота, МГц</h4>
      <label><input type="radio" name="freq" value="" @checked(empty($f['freq']))> Будь-яка</label>
      @foreach($freqs as $fr => $n)<label><input type="radio" name="freq" value="{{ $fr }}" @checked(($f['freq'] ?? null) == $fr)> {{ $fr }} <small>{{ $n }}</small></label>@endforeach
      <div class="act"><button class="btn" type="submit">Застосувати</button><a class="btn ghost" href="{{ route('catalog') }}">Скинути</a></div>
    </form>
    <div>
      <div class="bar">
        <span class="lbl">Сортування:</span>
        <nav class="seg">@foreach(['popular'=>'за популярністю','cheap'=>'спочатку дешевші','expensive'=>'спочатку дорожчі','name'=>'за назвою'] as $k=>$t)<a href="{{ $q(['sort'=>$k]) }}" class="{{ $f['sort']===$k?'on':'' }}">{{ $t }}</a>@endforeach</nav>
        <div class="views"><a href="{{ $q(['view'=>'grid']) }}" class="{{ $f['view']==='grid'?'on':'' }}" aria-label="Плиткою">@include('partials.icon',['n'=>'grid'])</a><a href="{{ $q(['view'=>'list']) }}" class="{{ $f['view']==='list'?'on':'' }}" aria-label="Списком">@include('partials.icon',['n'=>'list'])</a></div>
      </div>
      @if($products->count())
        <div class="grid {{ $f['view']==='list' ? 'list' : '' }}">@foreach($products as $p)@include('partials.card')@endforeach</div>
      @else
        <div class="empty"><h3>Нічого не знайдено</h3><p>Спробуйте змінити фільтри.</p><a class="btn" href="{{ route('catalog') }}">Скинути фільтри</a></div>
      @endif
      @if(trim($s['catalog_seo'] ?? ''))
      <details class="seo"><summary>{{ $s['catalog_title'] }} {{ $s['brand'] }}</summary><div class="prose">{{ \App\Support\Md::render($s['catalog_seo']) }}</div></details>
      @endif
    </div>
  </div>
</div>
@endsection
