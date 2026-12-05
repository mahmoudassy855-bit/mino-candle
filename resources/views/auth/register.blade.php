@extends('layouts.app')
@section('title', 'حساب جديد | مُينو كاندل')
@section('content')
<div class="container login-wrap">
  <form class="form-card" action="{{ route('register.post') }}" method="POST" style="margin:40px auto">
    @csrf
    <h1 style="font-family:'El Messiri',serif;font-size:24px;margin-bottom:18px;text-align:center">حساب جديد</h1>
    <div class="field-g">
      <label>الاسم</label>
      <input type="text" name="name" value="{{ old('name') }}" placeholder="اسمك بالكامل" autofocus>
      @error('name')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>رقم الموبايل</label>
      <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="01xxxxxxxxx">
      @error('phone')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>كلمة المرور</label>
      <input type="password" name="password" placeholder="٦ حروف على الأقل">
      @error('password')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>تأكيد كلمة المرور</label>
      <input type="password" name="password_confirmation">
    </div>
    <button class="btn btn-accent btn-block" type="submit">اعمل حساب</button>
    <p style="text-align:center;font-size:13px;margin-top:14px">عندك حساب؟ <a href="{{ route('login') }}">سجل الدخول</a></p>
  </form>
</div>
@endsection
