@php($editing = isset($product))
@extends('layouts.app')
@section('title', ($editing ? 'تعديل منتج' : 'منتج جديد') . ' | لوحة التحكم')
@section('content')
<div class="container">
  <div class="page-head"><h1>{{ $editing ? 'تعديل: ' . $product->name : 'منتج جديد' }}</h1><p>{{ $editing ? 'غيّر اللي تحتاجه واحفظ.' : 'املأ بيانات المنتج وهيظهر في المتجر.' }}</p></div>
  @include('admin.nav')
  <p class="admin-note"><a href="{{ route('admin.products') }}">← رجوع لكل المنتجات</a></p>
  <form class="form-card" action="{{ $editing ? route('admin.product.update', $product) : route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="field-g">
      <label>اسم المنتج</label>
      <input type="text" name="name" value="{{ old('name', $editing ? $product->name : '') }}" placeholder="مثال: شمعة العنبر الدافئ">
      @error('name')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>الرائحة</label>
      <input type="text" name="scent" value="{{ old('scent', $editing ? $product->scent : '') }}" placeholder="مثال: عنبر وخشب الصندل">
      @error('scent')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>السعر (بالجنيه)</label>
      <input type="number" name="price" min="0" step="1" value="{{ old('price', $editing ? $product->price : '') }}" placeholder="320">
      @error('price')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>مدة الاشتعال (اختياري)</label>
      <input type="text" name="burn_time" value="{{ old('burn_time', $editing ? $product->burn_time : '') }}" placeholder="٤٥ ساعة">
      @error('burn_time')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>الوصف</label>
      <textarea name="description" placeholder="وصف قصير للمنتج">{{ old('description', $editing ? $product->description : '') }}</textarea>
      @error('description')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>علامة مميزة (اختياري)</label>
      <input type="text" name="badge" value="{{ old('badge', $editing ? $product->badge : '') }}" placeholder="مثال: الأكثر مبيعًا — سيبه فاضي لو مش عايز">
      @error('badge')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>الترتيب في المتجر (اختياري، الأصغر يظهر الأول)</label>
      <input type="number" name="sort" min="0" step="1" value="{{ old('sort', $editing ? $product->sort : '') }}" placeholder="1">
      @error('sort')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>صورة المنتج {{ $editing ? '(سيبه فاضي لو مش عايز تغيرها)' : '' }}</label>
      @if($editing && $product->image)
        <div style="margin-bottom:8px"><img src="{{ asset($product->image) }}" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:10px"></div>
      @endif
      <input type="file" name="image" accept="image/*">
      @error('image')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $editing ? $product->is_active : true) ? 'checked' : '' }}>
        ظاهر في المتجر
      </label>
    </div>
    <button class="btn btn-accent btn-block" type="submit">{{ $editing ? 'حفظ التعديلات' : 'أضف المنتج' }}</button>
  </form>
</div>
@endsection
