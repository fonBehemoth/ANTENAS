@php $r = (float) ($r ?? 0); @endphp
<span class="stars" aria-label="Рейтинг {{ number_format($r, 1) }} з 5">@for($i = 1; $i <= 5; $i++)<svg viewBox="0 0 24 24" class="{{ $r + 0.25 >= $i ? '' : 'off' }}"><path fill="currentColor" d="m12 3 2.7 5.6 6.1.8-4.5 4.2 1.1 6L12 16.8 6.6 19.6l1.1-6L3.2 9.4l6.1-.8z"/></svg>@endfor</span>
