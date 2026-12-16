<article class="pc" data-type="{{ $p->type }}" data-price="{{ (int) $p->base_price }}" data-stock="{{ $p->in_stock ? 1 : 0 }}" data-freqs="{{ implode(',', array_map('intval', $p->frequencies ?? [])) }}" @if($p->freq_any) data-fmin="{{ $p->freqBounds()[0] }}" data-fmax="{{ $p->freqBounds()[1] }}" @endif data-name="{{ $p->name }}" data-sort="{{ (int) $p->sort }}"@if(isset($matchIds) && ! in_array($p->id, $matchIds)) hidden @endif>
  <button class="fav" type="button" data-fav="{{ $p->slug }}" aria-pressed="false" aria-label="Додати в обране">@include('partials.icon',['n'=>'heart'])</button>
  <a class="ph" href="{{ route('product', $p) }}">
    <span class="stock {{ $p->in_stock ? '' : 'no' }}">{{ $p->in_stock ? 'В наявності' : 'Під замовлення' }}</span>
    @if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" loading="lazy">@endif
  </a>
  <div class="bd">
    <div class="meta"><span>{{ $p->typeLabel() }}</span>@if(($p->reviews_n ?? 0) > 0)<span>@include('partials.stars',['r'=>$p->rating]) {{ $p->reviews_n }}</span>@endif</div>
    <h3><a href="{{ route('product', $p) }}">{{ $p->name }}</a></h3>
    <div class="chips">
      @if($p->elements && $p->type === 'yagi')<span>{{ $p->elements }} ел.</span>@endif
      @if($p->gain)<span>{{ rtrim(rtrim(number_format($p->gain,1,'.',''),'0'),'.') }} дБі</span>@endif
      @if($p->beam)<span>промінь {{ $p->beam }}</span>@endif
      <span>{{ $p->freq_any ? 'будь-яка '.$p->freqRange() : $p->freqRange() }}</span>
    </div>
    <div class="buy">
      <div class="price"><small>від</small>{{ number_format($p->base_price, 0, '', ' ') }} грн @if($p->old_price)<span class="old">{{ number_format($p->old_price, 0, '', ' ') }}</span>@endif</div>
      <a class="btn" href="{{ route('product', $p) }}">Обрати</a>
    </div>
  </div>
</article>
