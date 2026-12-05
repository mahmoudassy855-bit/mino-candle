@extends('layouts.app')
@section('title', 'إتمام الطلب | مُينو كاندل')
@section('content')
<div class="container"><div class="page-head"><h1>إتمام الطلب</h1><p>املأ بياناتك وهنتواصل معاك لتأكيد الطلب. الدفع عند الاستلام.</p></div>
<form class="form-card" action="{{ route('checkout.store') }}" method="POST">
  @csrf
  <div class="field-g">
    <label>الاسم بالكامل</label>
    <input type="text" name="name" placeholder="مثال: محمود أحمد" value="{{ old('name') }}">
    @error('name')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="field-g">
    <label>رقم الموبايل</label>
    <input type="tel" name="phone" placeholder="01xxxxxxxxx" value="{{ old('phone') }}">
    @error('phone')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="field-g">
    <label>المحافظة</label>
    <select name="city">
      @foreach(['القاهرة','الجيزة','الإسكندرية','الدقهلية','الشرقية','المنوفية','أسيوط','سوهاج','أخرى'] as $c)
        <option value="{{ $c }}" {{ old('city') === $c ? 'selected' : '' }}>{{ $c }}</option>
      @endforeach
    </select>
  </div>
  <div class="field-g">
    <label>العنوان بالتفصيل</label>
    <textarea name="address" placeholder="الشارع، رقم العمارة، الدور، الشقة، علامة مميزة">{{ old('address') }}</textarea>
    @error('address')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="field-g">
    <label>ملاحظات (اختياري)</label>
    <input type="text" name="notes" placeholder="أي تفاصيل تانية عن الطلب" value="{{ old('notes') }}">
  </div>
  <button class="btn btn-accent btn-block" type="submit">تأكيد الطلب — {{ ar_price($total) }}</button>
</form></div>
@endsection
