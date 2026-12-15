@extends('layouts.shop', ['title' => 'Обране'])
@section('main')
<div class="w">
  <nav class="crumbs"><span><a href="{{ route('home') }}">Головна</a></span><span>Обране</span></nav>
  <div class="sh"><h1>Обране</h1></div>
  <div class="grid" id="favs"></div>
  <div class="empty" id="favEmpty" hidden><h3>Тут поки порожньо</h3><p>Натисніть ♡ на картці товару, щоб зберегти його.</p><a class="btn" href="{{ route('catalog') }}">До каталогу</a></div>
</div>
@endsection
@push('data')<script>window.CATALOG={{ \Illuminate\Support\Js::from($products) }};</script>@endpush
