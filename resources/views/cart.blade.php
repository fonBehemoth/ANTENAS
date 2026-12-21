@extends('layouts.shop', ['title' => 'Кошик і оформлення замовлення'])
@section('main')
<div class="w">
  <nav class="crumbs"><span><a href="{{ route('home') }}">Головна</a></span><span>Кошик</span></nav>
  <div class="sh"><h1>Оформлення замовлення</h1></div>
  <div class="cartg" id="cartg">
    <div id="items"></div>
    <form class="checkout form" id="ord" novalidate>
      <h3 style="margin-bottom:14px">Ваші дані</h3>
      <label>Ім’я та прізвище<input name="name" required maxlength="120" autocomplete="name"></label>
      <label>Телефон<input name="phone" type="tel" required maxlength="40" autocomplete="tel" placeholder="+380"></label>
      <label>Місто<input name="city" required maxlength="120" autocomplete="address-level2"></label>
      <label>Відділення або поштомат Нової Пошти<input name="delivery_point" required maxlength="160"></label>
      <label>Коментар<textarea name="comment" rows="2" maxlength="1000"></textarea></label>
      <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="tot"><span>Разом</span><span id="sum">0 грн</span></div>
      <p class="err" id="err" role="alert"></p>
      <button class="btn lg block" type="submit" id="send">Підтвердити замовлення</button>
      <p style="font-size:13px;color:var(--mut)">Після підтвердження ми зателефонуємо та надішлемо посилання на оплату карткою.</p>
    </form>
  </div>
  <div class="empty" id="done" hidden><h2>Замовлення прийнято</h2><p id="doneT"></p><a class="btn" href="{{ route('catalog') }}">Повернутися до каталогу</a></div>
</div>
@endsection
@push('data')<script>window.CATALOG={{ \Illuminate\Support\Js::from($products) }};</script>@endpush
