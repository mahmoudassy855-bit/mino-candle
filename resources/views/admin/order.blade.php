@extends('layouts.app')
@section('title', 'طلب ' . $order->number . ' | لوحة التحكم')
@section('content')
<div class="container">
  <div class="page-head">
    <h1>طلب {{ $order->number }}</h1>
    <p>{{ ar_date($order->created_at) }} — <span class="status {{ $order->status }}">{{ $order->status_label }}</span></p>
  </div>
  <p class="admin-note"><a href="{{ route('admin.orders') }}">← رجوع لكل الطلبات</a></p>

  <div style="margin-bottom:14px">
    @foreach(\App\Models\Order::STATUSES as $key => $label)
      @if($key !== $order->status)
      <form class="status-form" action="{{ route('admin.order.status', $order) }}" method="POST">
        @csrf
        <button type="submit" name="status" value="{{ $key }}">{{ $label }}</button>
      </form>
      @endif
    @endforeach
  </div>

  <div class="kv">
    <span>العميل</span><span>{{ $order->customer_name }}</span>
    <span>الموبايل</span><span>{{ $order->phone }}</span>
    <span>المحافظة</span><span>{{ $order->city ?: '—' }}</span>
    <span>العنوان</span><span>{{ $order->address }}</span>
    <span>ملاحظات</span><span>{{ $order->notes ?: '—' }}</span>
  </div>

  <div class="table-scroll"><table class="admin-table">
    <tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th></tr>
    @foreach($order->items as $item)
    <tr>
      <td>{{ $item->name }}</td>
      <td>{{ ar_price($item->price) }}</td>
      <td>{{ ar_num($item->qty) }}</td>
      <td>{{ ar_price($item->price * $item->qty) }}</td>
    </tr>
    @endforeach
    <tr><td><b>الشحن</b></td><td></td><td></td><td>{{ $order->shipping == 0 ? 'مجاني' : ar_price($order->shipping) }}</td></tr>
    <tr><td><b>الإجمالي</b></td><td></td><td></td><td><b>{{ ar_price($order->total) }}</b></td></tr>
  </table></div>
</div>
@endsection
