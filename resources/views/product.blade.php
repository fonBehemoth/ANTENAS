@extends('layouts.shop', ['title' => ($p->meta_title ?: $p->name.' — купити | '.\App\Models\SiteSetting::get()['brand']), 'description' => ($p->meta_description ?: $p->short_description)])
@php
  $s = \App\Models\SiteSetting::get();
  $imgs = $p->galleryUrls();
  $specs = array_filter([
    'Тип' => $p->typeLabel(),
    'Кількість елементів' => $p->elements,
    'Підсилення' => $p->gain ? rtrim(rtrim(number_format($p->gain,1,'.',''),'0'),'.').' дБі' : null,
    'Ширина променя' => $p->beam,
    ($p->freq_any ? 'Центральна частота' : 'Частоти') => $p->freq_any ? 'будь-яка від '.$p->freqBounds()[0].' до '.$p->freqBounds()[1].' МГц (виготовляємо під вашу)' : implode(', ', $p->frequencies ?? []).' МГц',
  ]);
  foreach ($p->specs ?? [] as $row) { if (!empty($row['name'])) $specs[$row['name']] = $row['value'] ?? ''; }
@endphp
@section('main')
<div class="w">
  <nav class="crumbs" aria-label="Навігація"><span><a href="{{ route('home') }}">Головна</a></span><span><a href="{{ route('catalog') }}">{{ $s['catalog_title'] }}</a></span><span>{{ $p->name }}</span></nav>
  <div class="pp">
    <div class="gal">
      <div class="main"><button class="fav" type="button" data-fav="{{ $p->slug }}" aria-pressed="false" aria-label="Додати в обране">@include('partials.icon',['n'=>'heart'])</button>@if($imgs)<img id="gmain" src="{{ $imgs[0] }}" alt="{{ $p->name }}">@endif</div>
      @if(count($imgs) > 1)<div class="thumbs">@foreach($imgs as $i => $src)<button type="button" data-src="{{ $src }}" aria-current="{{ $i===0?'true':'false' }}" aria-label="Фото {{ $i+1 }}"><img src="{{ $src }}" alt="" loading="lazy"></button>@endforeach</div>@endif
    </div>
    <div class="info">
      <h1>{{ $p->name }}</h1>
      <div class="line1">
        @if($p->in_stock)<span class="ok">@include('partials.icon',['n'=>'check'])В наявності</span>@else<span>Під замовлення</span>@endif
        <span>Артикул: <b id="sku">—</b></span>
        <a href="#reviews" data-tab="reviews" style="text-decoration:none">@include('partials.stars',['r'=>$p->rating]) {{ $p->reviews_n }} {{ trans_choice("відгук|відгуки|відгуків", $p->reviews_n) }}</a>
      </div>
      @if($p->short_description)<p style="margin-top:0;color:var(--mut)">{{ $p->short_description }}</p>@endif
      <div class="pbox">
        <div class="pr"><div class="price" id="price">{{ number_format($p->base_price,0,'',' ') }} грн</div>@if($p->old_price)<span class="old">{{ number_format($p->old_price,0,'',' ') }} грн</span>@endif
          <button class="favl" type="button" data-fav="{{ $p->slug }}" aria-pressed="false">@include('partials.icon',['n'=>'heart'])<span>В обране</span></button></div>
        <div id="opts"></div>
        <div class="buyrow">
          <div class="qty"><button type="button" id="qm" aria-label="Менше">−</button><output id="qv">1</output><button type="button" id="qp" aria-label="Більше">+</button></div>
          <button class="btn lg" id="buy" type="button">@include('partials.icon',['n'=>'cart'])Купити</button>
        </div>
      </div>
      <div class="perks">
        <div>@include('partials.icon',['n'=>'truck'])<span><b>Доставка Новою Поштою</b>Відправка за 1–2 робочі дні по всій Україні</span></div>
        <div>@include('partials.icon',['n'=>'card'])<span><b>Оплата карткою</b>Visa / Mastercard, Apple Pay, Google Pay після підтвердження</span></div>
        <div>@include('partials.icon',['n'=>'shield'])<span><b>Гарантія виробника</b>Протокол вимірювань КСХ у комплекті</span></div>
      </div>
    </div>
  </div>

  <div class="tabs" id="reviews">
    <div class="tabbar" role="tablist">
      <button role="tab" aria-selected="true" data-t="desc">Опис</button>
      <button role="tab" aria-selected="false" data-t="spec">Характеристики</button>
      <button role="tab" aria-selected="false" data-t="rev">Відгуки ({{ $p->reviews_n }})</button>
    </div>
    <div class="tabpanel" data-p="desc"><div class="prose">@if($p->description){{ \App\Support\Md::render($p->description) }}@else<p>Опис з’явиться найближчим часом.</p>@endif</div></div>
    <div class="tabpanel" data-p="spec" hidden><table class="spec"><tbody>@foreach($specs as $k => $v)<tr><td>{{ $k }}</td><td>{{ $v }}</td></tr>@endforeach</tbody></table></div>
    <div class="tabpanel" data-p="rev" hidden><div class="rv">
      <div>
        @forelse($reviews as $r)
          <div class="rvi"><div class="hd"><b>{{ $r->name }}</b>@include('partials.stars',['r'=>$r->rating])<span>{{ $r->created_at->translatedFormat('j F Y') }}</span></div><p>{{ $r->text }}</p>@if($r->reply)<div class="reply"><b>{{ $s['brand'] }}:</b> {{ $r->reply }}</div>@endif</div>
        @empty
          <p style="color:var(--mut)">Відгуків поки немає. Будьте першим!</p>
        @endforelse
      </div>
      <form class="form" method="post" action="{{ route('review', $p) }}">
        @csrf
        <h3 style="margin-bottom:14px">Залишити відгук</h3>
        @if(session('review_sent'))<p class="notice">Дякуємо! Відгук з’явиться після перевірки.</p>@endif
        @if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
        <label>Ваше ім’я<input name="name" required maxlength="80" value="{{ old('name') }}"></label>
        <label>Оцінка<span class="rate">@for($i=5;$i>=1;$i--)<input type="radio" name="rating" value="{{ $i }}" id="r{{ $i }}" @checked(old('rating',5)==$i)><label for="r{{ $i }}" aria-label="{{ $i }} з 5"><svg viewBox="0 0 24 24"><path d="m12 3 2.7 5.6 6.1.8-4.5 4.2 1.1 6L12 16.8 6.6 19.6l1.1-6L3.2 9.4l6.1-.8z"/></svg></label>@endfor</span></label>
        <label>Відгук<textarea name="text" rows="4" required minlength="10" maxlength="2000">{{ old('text') }}</textarea></label>
        <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn" type="submit">Надіслати</button>
      </form>
    </div></div>
  </div>

  @if($related->count())
  <section class="s" style="padding-bottom:0"><div class="sh"><h2>Схожі моделі</h2></div><div class="grid">@foreach($related as $p2)@include('partials.card',['p'=>$p2])@endforeach</div></section>
  @endif
</div>
@endsection
@push('data')
@php $pdata = ['id' => $p->id, 'slug' => $p->slug, 'name' => $p->name, 'price' => $p->base_price, 'freqs' => array_values(array_map('intval', $p->frequencies ?? [])), 'any' => (bool) $p->freq_any, 'fmin' => $p->freqBounds()[0], 'fmax' => $p->freqBounds()[1], 'img' => $imgs[0] ?? null]; @endphp
<script>window.PRODUCT={{ \Illuminate\Support\Js::from($pdata) }};window.OPTIONS={{ \Illuminate\Support\Js::from($options) }};</script>
@endpush
