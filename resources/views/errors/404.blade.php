@extends('layouts.shop', ['title' => 'Сторінку не знайдено — IronLink'])
@section('main')
<section class="nf"><div class="w">
  <div class="nf-code" aria-hidden="true"><span>4</span><svg viewBox="0 0 100 100"><g fill="none" stroke="#334E68" stroke-width="3"><circle cx="50" cy="50" r="44" stroke-opacity=".18"/><circle cx="50" cy="50" r="30" stroke-opacity=".3"/><circle cx="50" cy="50" r="16" stroke-opacity=".5"/></g><path d="M50 50 L50 6 A44 44 0 0 1 88 28 Z" fill="#D98F3B" fill-opacity=".22"/><circle cx="50" cy="50" r="5" fill="#334E68"/></svg><span>4</span></div>
  <h1>Сигнал втрачено</h1>
  <p>Такої сторінки немає: можливо, посилання застаріло або в адресі помилка. Антени чекають у каталозі.</p>
  <div class="cta"><a class="btn lg" href="{{ route('catalog') }}">До каталогу @include('partials.icon',['n'=>'arrow'])</a><a class="btn lg ghost" href="{{ route('home') }}">На головну</a></div>
</div></section>
@endsection
