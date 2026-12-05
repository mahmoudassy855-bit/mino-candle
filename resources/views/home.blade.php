@extends('layouts.app')
@section('title', 'الرئيسية | مُينو كاندل')
@section('content')
<section class="hero">
  <img class="bg" src="{{ asset('images/hero.jpg') }}" alt="">
  <div class="shade"></div>
  <div class="container"><div class="copy">
    <div class="eyebrow">شموع طبيعية مصنوعة يدويًا</div>
    <h1>إضاءة دافئة لكل لحظة</h1>
    <p>شمع صويا طبيعي وروائح مختارة بعناية، بتتصنع بحب في كل قطعة.</p>
    <div class="btns"><a class="btn btn-accent" href="{{ route('shop') }}">تسوق الآن</a><a class="btn btn-ghost" href="{{ route('shop') }}">اكتشف التشكيلات</a></div>
  </div></div>
</section>
<div class="feats">
  <div class="feat"><span class="mark">✦</span>شمع صويا طبيعي ١٠٠٪</div>
  <div class="feat"><span class="mark">✦</span>صناعة يدوية</div>
  <div class="feat"><span class="mark">✦</span>توصيل سريع</div>
</div>
<section class="section"><div class="container">
  <div class="sechead"><h2>الأكثر مبيعًا</h2><a href="{{ route('shop') }}">كل المنتجات ←</a></div>
  <div class="grid">
    @foreach($best as $product)
      @include('partials.card', ['product' => $product])
    @endforeach
  </div>
</div></section>
<section class="banner">
  <div class="eyebrow">وصل حديثًا</div>
  <h2>تشكيلة الشتاء</h2>
  <p>روائح القرفة والعود والفانيليا، وخصم ٢٠٪ على التشكيلة الجديدة لفترة محدودة.</p>
  <a class="btn btn-light" href="{{ route('shop') }}">اكتشفها الآن</a>
</section>
<section class="about" id="story"><div class="container"><div class="wrap">
  <div>
    <div class="eyebrow">حكايتنا</div>
    <h2>من قلب القاهرة</h2>
    <p>بدأنا من مطبخ صغير بشغف للروائح والإضاءة الدافئة. كل شمعة عندنا بتتصب بإيدينا، بشمع صويا طبيعي وفتيل قطني، عشان توصلك لحظة هدوء تستحقها.</p>
  </div>
  <img src="{{ asset('images/workshop.jpg') }}" alt="صناعة الشموع يدويًا">
</div></div></section>
<div class="container">
  <div class="quote">
    <div class="stars">★★★★★</div>
    <div class="text">"أجمل شموع جربتها، الريحة بتفضل في الأوضة ساعات بعد ما تطفيها. الطلب وصلني مغلف بشكل شيك جدًا."</div>
    <div class="who">سارة م. — القاهرة</div>
  </div>
  <div class="news">
    <h2>خصم ١٠٪ على أول طلب</h2>
    <p>اشترك في نشرتنا واستلم كود الخصم، وأول ما تنزل تشكيلة جديدة هتعرف قبل الكل.</p>
    <form class="field" action="{{ route('newsletter') }}" method="POST">
      @csrf
      <input type="email" name="email" placeholder="بريدك الإلكتروني" value="{{ old('email') }}">
      <button type="submit">اشترك</button>
    </form>
    @error('email')<div class="err">{{ $message }}</div>@enderror
  </div>
</div>
@endsection
