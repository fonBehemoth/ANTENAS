@extends('layouts.shop')
@php $s = \App\Models\SiteSetting::get(); $imgs = $featured->map(fn($p)=>$p->imageUrl())->filter()->values(); @endphp
@section('main')
<section class="hero"><div class="w">
  <div>
    <span class="kicker"><i></i>Власне виробництво в Україні</span>
    <h1>{{ $s['hero_title'] }}</h1>
    <p>{{ $s['hero_text'] }}</p>
    <div class="cta"><a class="btn lg" href="{{ route('catalog') }}">{{ $s['hero_button'] }} @include('partials.icon',['n'=>'arrow'])</a>@if(($tel = preg_replace('/[^0-9+]/','',$s['phone'])))<a class="btn lg ghost" href="tel:{{ $tel }}">@include('partials.icon',['n'=>'phone'])Підібрати по телефону</a>@endif</div>
  </div>
  <div class="stage" id="stage" aria-hidden="true">
    <div class="disc"></div>
    <div class="sweep"></div>
    <svg class="rings" viewBox="0 0 100 100"><g fill="none" stroke="#334E68"><circle cx="50" cy="50" r="47" stroke-opacity=".10" stroke-width=".25"/><circle class="spin" cx="50" cy="50" r="41" stroke-opacity=".16" stroke-width=".35" stroke-dasharray=".6 2.2"/><circle class="spin rev" cx="50" cy="50" r="34" stroke-opacity=".10" stroke-width=".25" stroke-dasharray="8 3 1 3"/><circle cx="50" cy="50" r="26" stroke-opacity=".07" stroke-width=".25"/><path d="M3 50h94M50 3v94" stroke-opacity=".06" stroke-width=".2"/></g></svg>
    <div class="nums">@foreach(['433 МГц','2.4 ГГц','13.4 дБі','КСХ 1.1','868 МГц','5.8 ГГц','35°','1.2 ГГц'] as $i => $n)<span style="--i:{{ $i }}">{{ $n }}</span>@endforeach</div>
    @php $orb = $featured->where('type', 'yagi')->map(fn($p)=>$p->imageUrl())->filter()->take(4)->values(); if ($orb->isEmpty()) $orb = $imgs->take(4); @endphp
    <div class="orbit" style="--n:{{ max(1, $orb->count()) }}">@foreach($orb as $i => $src)<img src="{{ $src }}" alt="" style="--k:{{ $i }}" @if($i > 0) loading="lazy" @endif>@endforeach</div>
  </div>
</div></section>

<div class="w benefits"><div class="row">
  @foreach($s['benefits'] ?? [] as $b)<div class="benefit"><span class="ic">@include('partials.icon',['n'=>$b['icon'] ?? 'check'])</span>{{ $b['text'] }}</div>@endforeach
</div></div>

<section class="s"><div class="w">
  <div class="sh"><div><h2>Популярні моделі</h2><p>Кожну модель налаштовуємо на вашу частоту</p></div><a href="{{ route('catalog') }}">Весь каталог @include('partials.icon',['n'=>'arrow'])</a></div>
  <div class="grid">@foreach($featured as $p)@include('partials.card')@endforeach</div>
</div></section>

<section class="s" style="padding-top:0"><div class="w">
  <div class="sh"><h2>Оберіть тип антени</h2></div>
  <div class="types">
    @php $byType = $featured->groupBy('type'); @endphp
    @foreach(['yagi'=>'Максимальна дальність у вузькому секторі. Для FPV, ретрансляторів і стаціонарних точок.','lpda'=>'Широкий діапазон частот однією антеною. Коли обладнання працює на різних каналах.','omni'=>'Сигнал на 360°. Для базових станцій і коротких дистанцій без наведення.'] as $t => $txt)
      <a class="type" href="{{ route('catalog', ['type' => [$t]]) }}"><div><h3>{{ \App\Models\Product::TYPES[$t] }}</h3><p>{{ $txt }}</p><span>Дивитися @include('partials.icon',['n'=>'arrow'])</span></div>@if($byType->get($t)?->first()?->imageUrl())<img src="{{ $byType->get($t)->first()->imageUrl() }}" alt="" loading="lazy">@endif</a>
    @endforeach
  </div>
</div></section>

<section class="s" style="padding-top:0"><div class="w about">
  <div><h2>{{ $s['about_title'] }}</h2><p class="lead">{{ $s['about_text'] }}</p>@if($about = \App\Models\Page::where('slug','pro-nas')->where('is_published',true)->exists())<a class="btn ghost" href="{{ route('page','pro-nas') }}">Більше про нас</a>@endif</div>
  <div class="acards">@foreach($s['about_cards'] ?? [] as $i => $c)<div class="acard"><span class="n">{{ $i + 1 }}</span><div><h3>{{ $c['title'] }}</h3><p>{{ $c['text'] }}</p></div></div>@endforeach</div>
</div></section>

@if($posts->count())
<section class="s" style="padding-top:0"><div class="w">
  <div class="sh"><h2>Блог</h2><a href="{{ route('blog') }}">Усі статті @include('partials.icon',['n'=>'arrow'])</a></div>
  <div class="posts">@foreach($posts as $post)@include('partials.post')@endforeach</div>
</div></section>
@endif

<section class="s" style="padding-top:0"><div class="w"><div class="band">
  <div><h2>Не знаєте, яку антену обрати?</h2><p>Напишіть частоту й обладнання — підберемо модель і роз’єм.</p></div>
  @if($s['telegram'])<a class="btn lg" href="https://t.me/{{ ltrim($s['telegram'],'@') }}" rel="noopener">@include('partials.icon',['n'=>'send'])Написати в Telegram</a>@elseif($tel)<a class="btn lg" href="tel:{{ $tel }}">@include('partials.icon',['n'=>'phone'])Зателефонувати</a>@endif
</div></div></section>
@endsection
