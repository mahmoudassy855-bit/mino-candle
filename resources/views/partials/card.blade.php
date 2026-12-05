<div class="card">
  @if($product->badge)<span class="badge">{{ $product->badge }}</span>@endif
  <a href="{{ route('product', $product->slug) }}"><img src="{{ asset($product->image) }}" alt="{{ $product->name }}"></a>
  <div class="body">
    <div class="name"><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></div>
    <div class="scent">{{ $product->scent }}</div>
    <div class="row">
      <span class="price">{{ ar_price($product->price) }}</span>
      <form action="{{ route('cart.add', $product) }}" method="POST" style="display:inline">
        @csrf
        <button class="add" type="submit">أضف للسلة</button>
      </form>
    </div>
  </div>
</div>
