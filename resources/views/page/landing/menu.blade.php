<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Menu · {{ $tenant->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
      :root{
        --bg:#ffffff;--fg:#0a0a0a;--mute:#6b6b6b;--line:#d4d4d4;--panel:#f1f1f1;--inv-bg:#0a0a0a;--inv-fg:#ffffff;
        --mono:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
        box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px);
      }
      @media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#0a0a0a;--fg:#f5f5f5;--mute:#9a9a9a;--line:#2e2e2e;--panel:#161616;--inv-bg:#f5f5f5;--inv-fg:#0a0a0a;color-scheme:dark}}
      :root[data-theme="dark"]{--bg:#0a0a0a;--fg:#f5f5f5;--mute:#9a9a9a;--line:#2e2e2e;--panel:#161616;--inv-bg:#f5f5f5;--inv-fg:#0a0a0a;color-scheme:dark}
      html{scroll-padding-top:env(safe-area-inset-top,0px);scroll-behavior:smooth}
      *{box-sizing:border-box}
      body{margin:0;background:var(--bg);color:var(--fg);font-family:var(--mono);font-size:15px;line-height:1.65}
      a{color:inherit}
      :focus-visible{outline:2px solid var(--fg);outline-offset:3px}
      .wrap{width:100%;padding:0 24px}
      header{border-bottom:1px solid var(--line);position:sticky;top:0;background:var(--bg);z-index:10}
      header .wrap{display:flex;align-items:center;justify-content:flex-start;min-height:60px;padding-top:10px;padding-bottom:10px}
      .sort-form{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;width:100%}
      .sort-left{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
      .sort-select{font:inherit;font-size:13px;font-weight:700;background:var(--bg);color:var(--fg);border:1px solid var(--fg);padding:6px 12px;border-radius:0;cursor:pointer;min-height:36px}
      .check-btn{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:700;background:var(--bg);color:var(--fg);border:1px solid var(--fg);padding:6px 12px;min-height:36px;cursor:pointer;user-select:none;transition:background .15s,color .15s}
      .check-btn input{position:absolute;opacity:0;width:1px;height:1px;pointer-events:none}
      .check-btn .check-box{width:14px;height:14px;border:1px solid currentColor;display:inline-flex;align-items:center;justify-content:center;font-size:10px;line-height:1}
      .check-btn .check-box svg{width:10px;height:10px;opacity:0;stroke:currentColor;stroke-width:3;fill:none}
      .check-btn:has(input:checked){background:var(--fg);color:var(--bg)}
      .check-btn:has(input:checked) .check-box svg{opacity:1}
      .check-btn:has(input:focus-visible){outline:2px solid var(--fg);outline-offset:3px}
      section{padding:32px 0}
      .sub{color:var(--mute);margin:0 0 44px;max-width:56ch}
      .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:0;border:1px solid var(--line)}
      .card{padding:20px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);margin:0 -1px -1px 0;display:flex;flex-direction:column}
      .shot{aspect-ratio:1/1;background:var(--panel);display:grid;place-items:center;margin-bottom:18px;overflow:hidden}
      .shot img{width:100%;height:100%;object-fit:cover;display:block}
      .shot svg{width:62%;height:62%}
      .shot svg *{fill:none;stroke:var(--fg);stroke-width:3}
      .card h3{margin:0 0 4px;font-size:15px}
      .card p{margin:0 0 16px;color:var(--mute);font-size:13px;flex:1}
      .row{display:flex;justify-content:space-between;align-items:center}
      .price{font-weight:700}
      .promo-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:0;border:1px solid var(--line);margin-bottom:24px}
      .promo-card{padding:20px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);margin:0 -1px -1px 0}
      .promo-card h3{margin:0 0 6px;font-size:15px}
      .promo-card p{margin:0 0 12px;color:var(--mute);font-size:13px}
      .promo-value{font-weight:700}
      .promo-exp{display:block;margin-top:6px;color:var(--mute);font-size:12px}
      @media (max-width:760px){
        section{padding:20px 0}
      }
    </style>
  </head>
  <body>
    <header>
      <div class="wrap">
        <form method="GET" action="{{ route('landing.menu', ['tenant' => $tenant->slug]) }}" class="sort-form" id="menuSortForm">
          <div class="sort-left">
            <select name="category_id" id="menuCategorySelect" class="sort-select" aria-label="Category" onchange="this.form.submit();">
              <option value="">All Categories</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
              @endforeach
            </select>

            <label class="check-btn">
              <input type="checkbox" name="new" value="1" @checked($filterNew) onchange="this.form.submit();">
              <span class="check-box" aria-hidden="true">
                <svg viewBox="0 0 12 12"><path d="M2 6.5 4.8 9.2 10 3"/></svg>
              </span>
              <span>New Menu</span>
            </label>
          </div>

          <label class="check-btn">
            <input type="checkbox" name="promo" value="1" @checked($filterPromo) onchange="this.form.submit();">
            <span class="check-box" aria-hidden="true">
              <svg viewBox="0 0 12 12"><path d="M2 6.5 4.8 9.2 10 3"/></svg>
            </span>
            <span>Promo</span>
          </label>
        </form>
      </div>
    </header>

    <main>
      <section id="menu">
        <div class="wrap">
          @if ($filterPromo && $activePromos->isNotEmpty())
            <div class="promo-list">
              @foreach ($activePromos as $promo)
                <article class="promo-card">
                  <h3>{{ $promo->name }}</h3>
                  <p>{{ $promo->description ?? 'Promo tersedia.' }}</p>
                  <span class="promo-value">
                    @if ($promo->type === 'percentage')
                      {{ $promo->value }}% OFF
                    @else
                      {{ App\Support\Currency::format('IDR', $promo->value) }} OFF
                    @endif
                  </span>
                  @if ($promo->expiry_date)
                    <span class="promo-exp">Berlaku sampai {{ \Carbon\Carbon::parse($promo->expiry_date)->format('d M Y') }}</span>
                  @endif
                </article>
              @endforeach
            </div>
          @endif

          @include('page.landing.partials.product-grid', [
            'products' => $products,
            'showAddButton' => false,
            'emptyMessage' => $emptyMessage,
          ])
        </div>
      </section>
    </main>
  </body>
</html>
