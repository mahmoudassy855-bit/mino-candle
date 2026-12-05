@extends('layouts.app')
@section('title', 'الطلبات | لوحة التحكم')
@section('content')
<div class="container">
  <div class="page-head">
    <h1>الطلبات</h1>
    <p>لوحة تحكم مُينو كاندل — {{ ar_num($orders->count()) }} طلبات</p>
  </div>
  @include('admin.nav')
  @if($orders->isEmpty())
    <div class="empty"><div class="big">📦</div><p>لسه مفيش طلبات.</p></div>
  @else
  <div class="table-scroll"><table class="admin-table">
    <tr><th>الطلب</th><th>العميل</th><th>الموبايل</th><th>المنتجات</th><th>الإجمالي</th><th>الحالة</th><th>التاريخ</th><th></th></tr>
    @foreach($orders as $order)
    <tr>
      <td>{{ $order->number }}</td>
      <td>{{ $order->customer_name }}</td>
      <td>{{ $order->phone }}</td>
      <td>{{ ar_num($order->items->sum('qty')) }}</td>
      <td>{{ ar_price($order->total) }}</td>
      <td><span class="status {{ $order->status }}">{{ $order->status_label }}</span></td>
      <td>{{ ar_date($order->created_at) }}</td>
      <td><a href="{{ route('admin.order', $order) }}">عرض</a></td>
    </tr>
    @endforeach
  </table></div>
  @endif
</div>
@endsection
