@extends('layouts.app')
@section('title', 'طلبك وصلنا | مُينو كاندل')
@section('content')
<div class="container"><div class="done-card">
  <div class="tick">✓</div>
  <h1>طلبك وصلنا!</h1>
  <div class="ordnum">رقم الطلب: {{ $order->number }}</div>
  <p>هنتواصل معاك على رقم موبايلك لتأكيد الطلب وموعد التوصيل.</p>
  <p>الإجمالي: {{ ar_price($order->total) }} — الدفع عند الاستلام.</p>
  <br><a class="btn btn-accent" href="{{ route('shop') }}">ارجع للمتجر</a>
</div></div>
@endsection
