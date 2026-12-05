@extends('layouts.app')
@section('title', 'تسجيل الدخول | مُينو كاندل')
@section('content')
<div class="container login-wrap">
  <form class="form-card" action="{{ route('login.post') }}" method="POST" style="margin:40px auto">
    @csrf
    <h1 style="font-family:'El Messiri',serif;font-size:24px;margin-bottom:18px;text-align:center">تسجيل الدخول</h1>
    <div class="field-g">
      <label>رقم الموبايل</label>
      <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="01xxxxxxxxx" autofocus>
      @error('phone')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field-g">
      <label>كلمة المرور</label>
      <input type="password" name="password">
      @error('password')<div class="err">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-accent btn-block" type="submit">دخول</button>
    <p style="text-align:center;font-size:13px;margin-top:14px">لسه مفيش حساب؟ <a href="{{ route('register') }}">اعمل حساب جديد</a></p>
  </form>
</div>
@endsection
