@extends('layouts.shop', ['title' => 'Блог — антени, КСХ і радіозв’язок | '.\App\Models\SiteSetting::get()['brand']])
@section('main')
<div class="w">
  <nav class="crumbs"><span><a href="{{ route('home') }}">Головна</a></span><span>Блог</span></nav>
  <div class="sh"><h1>Блог</h1></div>
  @if($posts->count())<div class="posts">@foreach($posts as $post)@include('partials.post')@endforeach</div><div style="margin-top:24px">{{ $posts->links() }}</div>
  @else<div class="empty"><h3>Статті скоро з’являться</h3></div>@endif
</div>
@endsection
