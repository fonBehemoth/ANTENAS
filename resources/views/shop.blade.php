<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $s['meta_title'] }}</title>
<meta name="description" content="{{ $s['meta_description'] }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}?v={{ filemtime(public_path('css/shop.css')) }}">
</head><body>
<header><div class="w"><a class="logo" href="#top">{{ $s['brand'] }}</a><nav><a href="#catalog">{{ $s['catalog_title'] }}</a><a href="#config">{{ $s['config_title'] }}</a><a href="#delivery">{{ $s['steps_title'] }}</a></nav><button id="cartBtn">Корзина · <span id="cc">0</span></button></div></header>
<main id="top">
<div class="w hero"><div><h1>{{ $s['hero_title'] }}</h1><p>{{ $s['hero_text'] }}</p>
<a class="btn" style="display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:10px;text-decoration:none" href="#config">{{ $s['hero_button'] }}</a>
<div class="facts">@foreach($s['facts'] ?? [] as $f)<div><b>{{ $f['value'] }}</b>{{ $f['label'] }}</div>@endforeach</div></div>
<svg viewBox="0 0 600 300" role="img" aria-label="Чертёж антенны Яги с диаграммой направленности">
<path class="beam" d="M330 150 L600 40 Q640 150 600 260 Z" fill="#d9481c" opacity=".18"/>
<rect x="40" y="146" width="460" height="8" rx="3" fill="currentColor"/>
<g stroke="currentColor" stroke-width="5" stroke-linecap="round"><line x1="70" y1="40" x2="70" y2="260"/><line x1="190" y1="72" x2="190" y2="228"/><line x1="250" y1="78" x2="250" y2="222"/><line x1="310" y1="84" x2="310" y2="216"/><line x1="370" y1="88" x2="370" y2="212"/><line x1="430" y1="92" x2="430" y2="208"/><line x1="490" y1="95" x2="490" y2="205"/></g>
<line x1="130" y1="60" x2="130" y2="240" stroke="#d9481c" stroke-width="6" stroke-linecap="round"/>
<g font-family="Inter" font-size="13" fill="currentColor"><text x="40" y="285">рефлектор</text><text x="104" y="35" fill="#d9481c">вибратор</text><text x="330" y="285">директоры</text><text x="520" y="155">луч</text></g></svg></div>

<section id="catalog" class="band"><div class="w"><h2>{{ $s['catalog_title'] }}</h2>
<div class="filters" id="flt"></div><div class="grid" id="list"></div>
@if($s['catalog_note'])<p class="note">{{ $s['catalog_note'] }}</p>@endif</div></section>

<section id="config"><div class="w"><h2>{{ $s['config_title'] }}</h2><div class="cfg"><div><div id="opts"></div>@if($s['config_note'])<p class="note">{{ $s['config_note'] }}</p>@endif<p class="desc" id="pDesc"></p></div>
<aside class="sum"><div>Ваша антенна</div><h3 id="sName"></h3><div class="pr" id="sPr"></div><div class="sku" id="sSku"></div><ul id="sList"></ul><button class="btn" id="add" style="width:100%">В корзину</button></aside></div></div></section>

<section id="delivery" class="band"><div class="w"><h2>{{ $s['steps_title'] }}</h2><div class="steps">
@foreach($s['steps'] ?? [] as $st)<div><h3>{{ $st['title'] }}</h3><p>{{ $st['text'] }}</p></div>@endforeach
</div></div></section>
</main>
<footer><div class="w">{{ $s['footer_text'] }}
@if($s['phone']) · <a href="tel:{{ preg_replace('/[^0-9+]/','',$s['phone']) }}">{{ $s['phone'] }}</a>@endif
@if($s['email']) · <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a>@endif
@if($s['telegram']) · <a href="https://t.me/{{ ltrim($s['telegram'],'@') }}" rel="noopener">{{ $s['telegram'] }}</a>@endif
</div></footer>

<dialog id="dlg"><h3>Корзина</h3><div id="cl"></div><p id="tot" style="font-weight:600"></p>
<form id="ord" novalidate>
<label>Имя<input name="name" required maxlength="120" autocomplete="name"></label>
<label>Телефон<input name="phone" type="tel" required maxlength="40" autocomplete="tel"></label>
<label>Город<input name="city" required maxlength="120"></label>
<label>Отделение или почтомат Новой Почты<input name="delivery_point" required maxlength="160"></label>
<label>Комментарий<input name="comment" maxlength="1000"></label>
<input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
<p class="err" id="err"></p>
<div style="display:flex;gap:10px;flex-wrap:wrap"><button class="btn" type="submit" id="send">Оформить</button><button class="ghost" type="button" id="close">Закрыть</button></div></form><p id="ok" style="font-weight:600"></p></dialog>

<script>window.SHOP=@json($shop);</script>
<script src="{{ asset('js/shop.js') }}?v={{ filemtime(public_path('js/shop.js')) }}"></script>
</body></html>
