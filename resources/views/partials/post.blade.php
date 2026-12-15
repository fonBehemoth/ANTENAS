<a class="post" href="{{ route('post', $post) }}">
  <div class="cv">@if($post->cover)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->cover) }}" alt="" loading="lazy">@else @include('partials.icon',['n'=>'signal'])@endif</div>
  <div class="bd"><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time><h3>{{ $post->title }}</h3>@if($post->excerpt)<p>{{ \Illuminate\Support\Str::limit($post->excerpt, 140) }}</p>@endif</div>
</a>
