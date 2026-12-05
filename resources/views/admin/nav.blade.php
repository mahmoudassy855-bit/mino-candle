<div style="display:flex;gap:10px;margin-bottom:14px;flex-wrap:wrap;align-items:center">
  <a class="add" href="{{ route('admin.orders') }}">الطلبات</a>
  <a class="add" href="{{ route('admin.products') }}">المنتجات</a>
  <a class="add" href="{{ route('home') }}">المتجر</a>
  <form action="{{ route('admin.logout') }}" method="POST" style="display:inline">
    @csrf
    <button class="add" type="submit">تسجيل الخروج</button>
  </form>
</div>
