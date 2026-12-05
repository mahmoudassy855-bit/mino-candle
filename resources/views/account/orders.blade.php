@extends('layouts.app')
@section('title', 'حسابي | مُينو كاندل')
@section('content')
<div class="container">
  <div class="page-head"><h1>حسابي</h1><p>أهلًا {{ $customer->name }} ✦ دي كل طلباتك وحالتها</p></div>
  <form action="{{ route('logout') }}" method="POST" style="margin-bottom:16px">
    @csrf
    <button class="add" type="submit">تسجيل الخروج</button>
  </form>
  @if($orders->isEmpty())
    <div class="empty"><div class="big">🕯️</div><p>لسه مفيش طلبات على حسابك.</p><a class="btn btn-accent" href="{{ route('shop') }}">ابدأ التسوق</a></div>
  @else
    @foreach($orders as $order)
    <div style="background:var(--card);border:1px solid var(--hairline);border-radius:16px;padding:18px;margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
        <div><b>{{ $order->number }}</b> <span style="color:var(--muted);font-size:12px">{{ ar_date($order->created_at) }}</span></div>
        <span class="status {{ $order->status }}">{{ $order->track_label }}</span>
      </div>
      <div style="font-size:13px;color:#5d4a3a;margin-top:6px">
        @foreach($order->items as $item){{ $item->name }} × {{ ar_num($item->qty) }}{{ $loop->last ? '' : ' ، ' }}@endforeach
      </div>
      <div style="font-weight:800;color:var(--accent);margin-top:4px">{{ ar_price($order->total) }}</div>
      @php($step = $order->track_step)
      <div style="display:flex;align-items:center;gap:6px;margin-top:12px">
        @foreach(['قيد التجهيز', 'اتشحن', 'اتسلّم'] as $i => $label)
          @php($n = $i + 1)
          <span style="display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:{{ $n <= $step ? '700' : '400' }};color:{{ $n <= $step ? 'var(--accent)' : 'var(--muted)' }};white-space:nowrap">
            <span style="width:18px;height:18px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;font-size:11px;background:{{ $n <= $step ? 'var(--accent)' : 'var(--sand)' }};color:{{ $n <= $step ? '#fff' : 'var(--muted)' }}">{{ $n < $step ? '✓' : ar_num($n) }}</span>
            {{ $label }}
          </span>
          @if($n < 3)<span style="flex:1;height:2px;background:{{ $n < $step ? 'var(--accent)' : 'var(--hairline)' }}"></span>@endif
        @endforeach
      </div>
    </div>
    @endforeach
  @endif
</div>
@endsection
