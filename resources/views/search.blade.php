@extends('layouts.shop', ['title' => 'Пошук: '.$term])
@section('main')
<div class="w">
  <nav class="crumbs"><span><a href="{{ route('home') }}">Головна</a></span><span>Пошук</span></nav>
  <div class="sh"><h1>Пошук{{ $term ? ': «'.$term.'»' : '' }}</h1></div>
  @if($products->count())<div class="grid">@foreach($products as $p)@include('partials.card')@endforeach</div>
  @else<div class="empty"><h3>{{ $term ? 'Нічого не знайдено' : 'Введіть запит' }}</h3><p>Спробуйте інше слово або перегляньте весь каталог.</p><a class="btn" href="{{ route('catalog') }}">До каталогу</a></div>@endif
</div>
@endsection
