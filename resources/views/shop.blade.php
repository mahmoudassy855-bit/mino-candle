@extends('layouts.app')
@section('title', 'المتجر | مُينو كاندل')
@section('content')
<div class="container">
  <div class="page-head"><h1>المتجر</h1><p>كل الشموع والتشكيلات — {{ ar_num($products->count()) }} منتجات</p></div>
  @if(request('q'))
    <p class="admin-note">نتائج البحث عن: "{{ request('q') }}" — <a href="{{ route('shop') }}">عرض الكل</a></p>
  @endif
  <section class="section" style="padding-top:20px">
    @if($products->isEmpty())
      <div class="empty"><div class="big">🕯️</div><p>مفيش منتجات مطابقة حاليًا.</p><a class="btn btn-accent" href="{{ route('shop') }}">كل المنتجات</a></div>
    @else
      <div class="grid">
        @foreach($products as $product)
          @include('partials.card', ['product' => $product])
        @endforeach
      </div>
    @endif
  </section>
</div>
@endsection
