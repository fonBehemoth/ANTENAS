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
    <form class="filters" id="filters" method="get" action="{{ route('catalog') }}" data-min="{{ $priceMin }}" data-max="{{ $priceMax }}">
      <input type="hidden" name="sort" value="{{ $f['sort'] }}"><input type="hidden" name="view" value="{{ $f['view'] }}">
      <h4>Ціна, грн</h4>
      <div class="range"><input type="number" name="min" inputmode="numeric" min="{{ $priceMin }}" max="{{ $priceMax }}" step="50" placeholder="від {{ $priceMin }}" value="{{ isset($f['min']) ? max($priceMin, min($priceMax, (int) $f['min'])) : '' }}" aria-label="Ціна від"><span>—</span><input type="number" name="max" inputmode="numeric" min="{{ $priceMin }}" max="{{ $priceMax }}" step="50" placeholder="до {{ $priceMax }}" value="{{ isset($f['max']) ? max($priceMin, min($priceMax, (int) $f['max'])) : '' }}" aria-label="Ціна до"></div>
      <h4>Наявність</h4>
      <label><input type="checkbox" name="stock" value="1" @checked(!empty($f['stock']))> В наявності</label>
      <h4>Тип антени</h4>
      @foreach(\App\Models\Product::TYPES as $k => $t)@if($types->get($k))<label><input type="checkbox" name="type[]" value="{{ $k }}" @checked(in_array($k,$selTypes))> {{ $t }} <small>{{ $types->get($k) }}</small></label>@endif @endforeach
      <h4><label for="freq" style="padding:0;font-size:inherit;cursor:default">Частота, МГц</label></h4>
      <select name="freq" id="freq" class="sel">
        <option value="">Будь-яка</option>
        @foreach($freqs as $fr => $n)<option value="{{ $fr }}" @selected(($f['freq'] ?? null) == $fr)>{{ $fr }} МГц ({{ $n }})</option>@endforeach
      </select>
      <div class="act"><button class="btn nojs" type="submit">Застосувати</button><a class="btn ghost" id="freset" href="{{ route('catalog') }}">Скинути фільтри</a></div>
    </form>
    <div>
      <div class="bar">
        <div class="views">
          <details class="sortdd" id="sortdd"><summary aria-label="Сортування" data-tip="Сортування">@include('partials.icon',['n'=>'sort'])</summary>
            <nav class="sortmenu"><b>Сортування</b>@foreach(['popular'=>'За популярністю','cheap'=>'Спочатку дешевші','expensive'=>'Спочатку дорожчі','name'=>'За назвою'] as $k=>$t)<a href="{{ $q(['sort'=>$k]) }}" data-sort-k="{{ $k }}" class="{{ $f['sort']===$k?'on':'' }}">{{ $t }}</a>@endforeach</nav>
          </details>
          <a href="{{ $q(['view'=>'grid']) }}" data-view-k="grid" class="{{ $f['view']==='grid'?'on':'' }}" aria-label="Плиткою" data-tip="Плиткою">@include('partials.icon',['n'=>'grid'])</a><a href="{{ $q(['view'=>'list']) }}" data-view-k="list" class="{{ $f['view']==='list'?'on':'' }}" aria-label="Списком" data-tip="Списком">@include('partials.icon',['n'=>'list'])</a></div>
      </div>
      <div class="grid {{ $f['view']==='list' ? 'list' : '' }}" id="cgrid">@foreach($products as $p)@include('partials.card')@endforeach</div>
      <div class="empty" id="cempty" @if(count($matchIds)) hidden @endif><h3>Нічого не знайдено</h3><p>Спробуйте змінити фільтри.</p><a class="btn" href="{{ route('catalog') }}" data-reset>Скинути фільтри</a></div>
      @if(trim($s['catalog_seo'] ?? ''))
      <details class="seo"><summary>{{ $s['catalog_title'] }} {{ $s['brand'] }}</summary><div class="prose">{{ \App\Support\Md::render($s['catalog_seo']) }}</div></details>
      @endif
    </div>
  </div>
</div>
@endsection
