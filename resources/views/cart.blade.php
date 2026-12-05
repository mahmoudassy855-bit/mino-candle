@extends('layouts.app')
@section('title', 'سلة التسوق | مُينو كاندل')
@section('content')
<div class="container"><div class="page-head"><h1>سلة التسوق</h1><p>راجع طلبك قبل الإتمام.</p></div>
@if(!$items)
  <div class="empty"><div class="big">🕯️</div><p>سلتك فاضية لسه.</p><a class="btn btn-accent" href="{{ route('shop') }}">ابدأ التسوق</a></div>
@else
<div class="cart-grid">
  <div>
    @foreach($items as $item)
    <div class="cart-row">
      <img src="{{ asset($item['product']->image) }}" alt="{{ $item['product']->name }}">
      <div>
        <div class="nm">{{ $item['product']->name }}</div>
        <div class="sc">{{ $item['product']->scent }}</div>
        <div class="pr">{{ ar_price($item['product']->price) }}</div>
      </div>
      <div class="side">
        <form class="qty" action="{{ route('cart.update', $item['product']) }}" method="POST">
          @csrf
          <button type="submit" name="qty" value="{{ $item['qty'] + 1 }}">+</button>
          <input value="{{ ar_num($item['qty']) }}" readonly>
          <button type="submit" name="qty" value="{{ $item['qty'] - 1 }}">−</button>
        </form>
        <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
          @csrf
          <button class="rm" type="submit">حذف</button>
        </form>
      </div>
    </div>
    @endforeach
  </div>
  <div class="summary">
    <div class="line"><span>المجموع الفرعي</span><span>{{ ar_price($subtotal) }}</span></div>
    <div class="line"><span>الشحن</span><span>{{ $shipping === 0 ? 'مجاني' : ar_price($shipping) }}</span></div>
    <div class="line total"><span>الإجمالي</span><span>{{ ar_price($total) }}</span></div>
    @if($shipping === 0)
      <div class="free-ship">✦ مبروك، وصلت للشحن المجاني</div>
    @else
      <div class="free-ship">✦ فاضل {{ ar_price(500 - $subtotal) }} وتاخد شحن مجاني</div>
    @endif
    <a class="btn btn-accent btn-block" href="{{ route('checkout') }}">إتمام الطلب</a>
  </div>
</div>
@endif
</div>
@endsection
