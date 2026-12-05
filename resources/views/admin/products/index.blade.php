@extends('layouts.app')
@section('title', 'المنتجات | لوحة التحكم')
@section('content')
<div class="container">
  <div class="page-head"><h1>المنتجات</h1><p>لوحة تحكم مُينو كاندل — {{ ar_num($products->count()) }} منتجات</p></div>
  @include('admin.nav')
  <p style="margin-bottom:14px"><a class="btn btn-accent" href="{{ route('admin.product.create') }}">+ أضف منتج جديد</a></p>
  @if($products->isEmpty())
    <div class="empty"><div class="big">🕯️</div><p>لسه مفيش منتجات.</p></div>
  @else
  <div class="table-scroll"><table class="admin-table">
    <tr><th>الصورة</th><th>الاسم</th><th>الرائحة</th><th>السعر</th><th>الحالة</th><th></th></tr>
    @foreach($products as $product)
    <tr>
      <td><img src="{{ asset($product->image) }}" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:8px"></td>
      <td>{{ $product->name }}</td>
      <td>{{ $product->scent }}</td>
      <td>{{ ar_price($product->price) }}</td>
      <td><span class="status {{ $product->is_active ? 'done' : 'new' }}">{{ $product->is_active ? 'ظاهر' : 'مخفي' }}</span></td>
      <td style="white-space:nowrap">
        <a href="{{ route('admin.product.edit', $product) }}">تعديل</a>
        <form class="status-form" action="{{ route('admin.product.toggle', $product) }}" method="POST">
          @csrf
          <button type="submit">{{ $product->is_active ? 'إخفاء' : 'إظهار' }}</button>
        </form>
        <form class="status-form" action="{{ route('admin.product.delete', $product) }}" method="POST" onsubmit="return confirm('متأكد إنك عايز تحذف المنتج ده نهائي؟')">
          @csrf
          <button type="submit" style="border-color:var(--danger);color:var(--danger)">حذف</button>
        </form>
      </td>
    </tr>
    @endforeach
  </table></div>
  @endif
</div>
@endsection
