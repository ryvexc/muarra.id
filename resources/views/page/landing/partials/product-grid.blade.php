<div class="grid" id="grid">
  @forelse($products as $product)
    <article class="card">
      <div class="shot">
        @if ($product->image_path)
          <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @else
          <svg viewBox="0 0 64 64" aria-hidden="true">
            <rect x="8" y="14" width="48" height="36" rx="2"/>
            <circle cx="24" cy="27" r="4"/>
            <path d="m8 42 14-12 10 9 8-7 16 14"/>
          </svg>
        @endif
      </div>
      <h3>{{ $product->name }}</h3>
      <p>{{ $product->description ?? "No description." }}</p>
      <div class="row">
        <span class="price">{{ App\Support\Currency::format("IDR", $product->harga_jual) }}</span>
        @if ($showAddButton ?? true)
          <button class="add" data-add="{{ $product->id }}">Tambah</button>
        @endif
      </div>
    </article>
  @empty
    <p class="sub" style="margin: 0; grid-column: 1 / -1; padding: 32px 20px;">{{ $emptyMessage ?? 'Belum ada produk.' }}</p>
  @endforelse
</div>
