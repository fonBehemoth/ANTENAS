@extends('layouts.shop', ['title' => \App\Models\SiteSetting::get()['custom_title'].' під замовлення | '.\App\Models\SiteSetting::get()['brand']])
@php $s = \App\Models\SiteSetting::get(); $tel = preg_replace('/[^0-9+]/', '', $s['phone']); @endphp
@section('main')
<div class="w">
  <nav class="crumbs"><span><a href="{{ route('home') }}">Головна</a></span><span>{{ $s['custom_title'] }}</span></nav>
  <div class="article">
    <article class="body">
      <h1 style="margin-bottom:18px">{{ $s['custom_title'] }}</h1>
      <div class="prose">{{ \App\Support\Md::render($s['custom_text'] ?? '') }}</div>
      <form class="form cform" id="cform" method="post" action="{{ route('custom.request') }}" novalidate>
        <div class="cgrid">
          <label>Ім’я<input name="name" required maxlength="120" autocomplete="name"></label>
          <label>Телефон<input name="phone" type="tel" required maxlength="40" autocomplete="tel" placeholder="+380"></label>
          <label>Частота, МГц<input name="frequency" maxlength="80" placeholder="напр. 1240 або 900–950"></label>
          <label>Роз’єм<input name="connector" maxlength="80" placeholder="SMA, RP-SMA, IPEX…"></label>
          <label>Кабель<input name="cable" maxlength="80" placeholder="RG316, RG402, RG405…"></label>
        </div>
        <label>Опишіть задачу<textarea name="task" rows="5" required maxlength="2000" placeholder="Обладнання, дальність, умови встановлення, габарити, кількість"></textarea></label>
        <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <p class="err" id="cerr" role="alert"></p>
        <button class="btn lg" id="csend" type="submit">@include('partials.icon',['n'=>'send'])Надіслати заявку</button>
      </form>
      <div class="cdone" id="cdone" hidden>@include('partials.icon',['n'=>'check'])<p id="cdoneT"></p></div>
    </article>
    <aside>
      <div class="pbox"><h3 style="margin-bottom:10px">Швидше голосом?</h3>
        @if($tel)<p><a href="tel:{{ $tel }}" style="font-weight:700;text-decoration:none">{{ $s['phone'] }}</a></p>@endif
        @if($s['telegram'])<p><a href="https://t.me/{{ ltrim($s['telegram'],'@') }}" rel="noopener">Telegram {{ $s['telegram'] }}</a></p>@endif
        <p style="color:var(--mut)">{{ $s['schedule'] }}</p>
      </div>
    </aside>
  </div>
</div>
@endsection
