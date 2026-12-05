<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'مُينو كاندل')</title>
<link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@400;700&family=El+Messiri:wght@500;600;700&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
</head>
<body>
<div class="announce">شحن مجاني للطلبات فوق ٥٠٠ ج.م ✦ توصيل لكل المحافظات</div>
<header class="site-head"><div class="container">
  <div class="head-row">
    <div class="head-icons">
      <a href="{{ route('shop') }}" aria-label="بحث"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></a>
      <a href="{{ route('cart') }}" aria-label="السلة"><svg viewBox="0 0 24 24"><path d="M6 7h12l1.2 13H4.8L6 7z"/><path d="M9 7a3 3 0 016 0"/></svg>@if($cartCount > 0)<span class="cart-count">{{ ar_num($cartCount) }}</span>@endif</a>
    </div>
    <a class="logo" href="{{ route('home') }}"><span class="ar">مُينو كاندل</span><span class="en">MINO CANDLE</span></a>
    <div class="head-icons" style="justify-content:flex-end"></div>
  </div>
  <nav class="nav-links">
    <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') || request()->routeIs('product') ? 'active' : '' }}">المتجر</a>
    <a href="{{ route('home') }}#story">حكايتنا</a>
    <a href="#footer">تواصل معنا</a>
    @if(session('customer_id'))
    <a href="{{ route('account.orders') }}" class="{{ request()->routeIs('account.orders') ? 'active' : '' }}">حسابي</a>
    @else
    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') || request()->routeIs('register') ? 'active' : '' }}">دخول</a>
    @endif
  </nav>
</div></header>

<div class="container">
  @if(session('success'))<div class="flash ok">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="flash bad">{{ session('error') }}</div>@endif
</div>

@yield('content')

<footer id="footer"><div class="container">
  <div class="flogo"><span class="ar">مُينو كاندل</span><span class="en">MINO CANDLE</span></div>
  <div class="cols">
    <div><h4>تسوق</h4><ul>
      <li><a href="{{ route('shop') }}">كل الشموع</a></li>
      <li><a href="{{ route('shop') }}">أطقم الهدايا</a></li>
      <li><a href="{{ route('shop') }}">تشكيلة الشتاء</a></li>
      <li><a href="{{ route('shop') }}">العروض</a></li>
    </ul></div>
    <div><h4>مساعدة</h4><ul>
      <li><a href="#footer">الشحن والتوصيل</a></li>
      <li><a href="#footer">الاستبدال والاسترجاع</a></li>
      <li><a href="#footer">الأسئلة الشائعة</a></li>
      <li><a href="#footer">تواصل معنا</a></li>
    </ul></div>
    <div><h4>تواصل معنا</h4><ul>
      <li><a href="tel:+201000000000">٠١٠٠٠٠٠٠٠٠٠</a></li>
      <li><a href="https://wa.me/201000000000">واتساب</a></li>
      <li><a href="mailto:hello@minocandle.com">hello@minocandle.com</a></li>
    </ul></div>
  </div>
  <div class="copy">© {{ ar_num(date('Y')) }} مُينو كاندل — كل الحقوق محفوظة</div>
</div></footer>
</body></html>
