@extends('layouts.shop', ['title' => $post->title.' | '.\App\Models\SiteSetting::get()['brand'], 'description' => $post->meta_description ?: $post->excerpt])
@section('main')
<div class="w">
  <nav class="crumbs"><span><a href="{{ route('home') }}">Головна</a></span><span><a href="{{ route('blog') }}">Блог</a></span><span>{{ $post->title }}</span></nav>
  <div class="article">
    <article class="body prose" style="max-width:none">
      <time style="color:var(--mut);font-size:14px">{{ $post->published_at->translatedFormat('j F Y') }}</time>
      <h1 style="margin:8px 0 18px">{{ $post->title }}</h1>
      @if($post->cover)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->cover) }}" alt="" style="border-radius:10px;margin-bottom:20px">@endif
      {{ \App\Support\Md::render($post->body) }}
    </article>
    <aside>
      <div class="band" style="grid-template-columns:1fr;padding:24px"><div><h3>Підібрати антену?</h3><p>Перегляньте каталог або напишіть нам.</p></div><a class="btn" href="{{ route('catalog') }}">До каталогу</a></div>
      @foreach($more as $m)<a class="post" href="{{ route('post',$m) }}"><div class="bd"><time>{{ $m->published_at->translatedFormat('j F Y') }}</time><h3 style="font-size:16px">{{ $m->title }}</h3></div></a>@endforeach
    </aside>
  </div>
</div>
@endsection
