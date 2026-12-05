@extends('layouts.app')
@section('title', 'دخول الإدارة | مُينو كاندل')
@section('content')
<div class="container login-wrap">
  <form class="form-card" action="{{ route('admin.login.post') }}" method="POST" style="margin:40px auto">
    @csrf
    <h1 style="font-family:'El Messiri',serif;font-size:24px;margin-bottom:18px;text-align:center">دخول الإدارة</h1>
    <div class="field-g">
      <label>كلمة المرور</label>
      <input type="password" name="password" autofocus>
    </div>
    <button class="btn btn-dark btn-block" type="submit">دخول</button>
  </form>
</div>
@endsection
