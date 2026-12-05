@extends('layouts.app')
@section('title', $product->name . ' | مُينو كاندل')
@section('content')
<div class="container"><div class="pd">
  <div class="imgwrap"><img src="{{ asset($product->image) }}" alt="{{ $product->name }}"></div>
  <div>
    <h1>{{ $product->name }}</h1>
    <div class="scent">{{ $product->scent }}</div>
    <span class="price">{{ ar_price($product->price) }}</span>
    <p class="desc">{{ $product->description }}</p>
    <div class="meta">
      <div><span>مدة الاشتعال</span><span>{{ $product->burn_time }}</span></div>
      <div><span>الخامة</span><span>شمع صويا طبيعي ١٠٠٪</span></div>
      <div><span>الفتيل</span><span>قطني خالٍ من الرصاص</span></div>
    </div>
    <form class="buy" action="{{ route('cart.add', $product) }}" method="POST">
      @csrf
      <div class="qty">
        <button type="button" onclick="var i=document.getElementById('pqty');i.value=Math.min(10,parseInt(i.value)+1)">+</button>
        <input id="pqty" name="qty" value="1" readonly>
        <button type="button" onclick="var i=document.getElementById('pqty');i.value=Math.max(1,parseInt(i.value)-1)">−</button>
      </div>
      <button class="btn btn-accent" type="submit">أضف إلى السلة</button>
    </form>
  </div>
</div></div>
@if($related->isNotEmpty())
<section class="section"><div class="container">
  <div class="sechead"><h2>شموع تانية ممكن تعجبك</h2></div>
  <div class="grid">
    @foreach($related as $product)
      @include('partials.card', ['product' => $product])
    @endforeach
  </div>
</div></section>
@endif
@endsection
