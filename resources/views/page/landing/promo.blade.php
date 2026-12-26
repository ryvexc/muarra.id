<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Promo · {{ $tenant->name }}</title>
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
      .wrap{max-width:1120px;margin:0 auto;padding:0 24px}
      header{border-bottom:1px solid var(--line);position:sticky;top:0;background:var(--bg);z-index:10}
      header .wrap{display:flex;align-items:center;justify-content:space-between;height:60px;gap:16px}
      .logo{font-weight:800;text-decoration:none;letter-spacing:-.02em}
      nav{display:flex;gap:22px;align-items:center}
      nav a{text-decoration:none;color:var(--mute);font-size:14px}
      nav a:hover,nav a.active{color:var(--fg);font-weight:700}
      main{padding:36px 0 64px}
      .promo-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:24px;flex-wrap:wrap}
      .promo-head h1{margin:0;font-size:clamp(26px,4vw,40px);letter-spacing:-.04em;line-height:1.1;font-weight:800}
      .promo-count{color:var(--mute);font-size:13px;font-weight:700}
      .promo-slider{position:relative;border:1px solid var(--line);background:var(--panel);overflow:hidden}
      .promo-viewport{overflow:hidden;width:100%}
      .promo-track{display:flex;transition:transform .45s cubic-bezier(.22,1,.36,1);will-change:transform}
      @media (prefers-reduced-motion:reduce){.promo-track{transition:none}}
      .promo-slide{flex:0 0 100%;width:100%;aspect-ratio:16/9;max-height:70vh;background:var(--panel);display:flex;align-items:center;justify-content:center;overflow:hidden}
      .promo-slide img{width:100%;height:100%;object-fit:cover;display:block}
      .slider-btn{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border:1px solid var(--fg);background:var(--bg);color:var(--fg);font:inherit;font-size:18px;font-weight:700;cursor:pointer;display:grid;place-items:center;z-index:2;opacity:.92;transition:background .15s,color .15s}
      .slider-btn:hover{background:var(--fg);color:var(--bg)}
      .slider-btn.prev{left:14px}
      .slider-btn.next{right:14px}
      .slider-bar{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:14px 18px;border-top:1px solid var(--line);background:var(--bg)}
      .slider-dots{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
      .slider-dot{width:28px;height:8px;padding:0;border:1px solid var(--fg);background:transparent;cursor:pointer;transition:background .15s,width .15s}
      .slider-dot.active{background:var(--fg);width:42px}
      .empty-box{border:1px solid var(--line);padding:56px 24px;text-align:center}
      .empty-box p{margin:0 0 20px;color:var(--mute)}
      .btn{display:inline-block;font:inherit;font-size:14px;font-weight:700;text-decoration:none;padding:10px 20px;border:1px solid var(--fg);background:var(--fg);color:var(--bg)}
      .btn:hover{background:var(--bg);color:var(--fg)}
      @media (max-width:760px){
        main{padding:24px 0 48px}
        .promo-slide{aspect-ratio:4/3}
        .slider-btn{width:36px;height:36px;font-size:16px}
        .slider-btn.prev{left:8px}
        .slider-btn.next{right:8px}
      }
    </style>
  </head>
  <body>
    <header>
      <div class="wrap">
        <a class="logo" href="{{ route('landing.home', ['tenant' => $tenant->slug]) }}">{{ $tenant->name }}</a>
        <nav>
          <a href="{{ route('landing.menu', ['tenant' => $tenant->slug]) }}">Menu</a>
          <a class="active" href="{{ route('landing.promo', ['tenant' => $tenant->slug]) }}">Promo</a>
        </nav>
      </div>
    </header>

    <main>
      <div class="wrap">
        <div class="promo-head">
          <h1>Promo</h1>
          @if (count($banners) > 1)
            <span class="promo-count" id="promoCounter">1 / {{ count($banners) }}</span>
          @endif
        </div>

        @if (count($banners) > 0)
          <div
            class="promo-slider"
            id="promoSlider"
            role="region"
            aria-roledescription="carousel"
            aria-label="Banner Promo {{ $tenant->name }}"
            tabindex="0"
          >
            <div class="promo-viewport">
              <div class="promo-track" id="promoTrack">
                @foreach ($banners as $index => $bannerPath)
                  <div class="promo-slide" role="group" aria-roledescription="slide" aria-label="Slide {{ $index + 1 }} dari {{ count($banners) }}">
                    <img
                      src="{{ asset('storage/'.$bannerPath) }}"
                      alt="Promo {{ $index + 1 }} · {{ $tenant->name }}"
                      @if ($index > 0) loading="lazy" @endif
                    >
                  </div>
                @endforeach
              </div>
            </div>

            @if (count($banners) > 1)
              <button type="button" class="slider-btn prev" id="promoPrev" aria-label="Slide sebelumnya">&#8592;</button>
              <button type="button" class="slider-btn next" id="promoNext" aria-label="Slide berikutnya">&#8594;</button>

              <div class="slider-bar">
                <div class="slider-dots" id="promoDots" role="tablist" aria-label="Pilih slide promo">
                  @foreach ($banners as $index => $bannerPath)
                    <button
                      type="button"
                      class="slider-dot {{ $index === 0 ? 'active' : '' }}"
                      data-slide="{{ $index }}"
                      aria-label="Lihat slide {{ $index + 1 }}"
                      aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                    ></button>
                  @endforeach
                </div>
                <span class="promo-count" id="promoCounterBar">1 / {{ count($banners) }}</span>
              </div>
            @endif
          </div>
        @else
          <div class="empty-box">
            <p>Belum ada banner promo.</p>
            <a class="btn" href="{{ route('landing.menu', ['tenant' => $tenant->slug]) }}">Lihat Menu</a>
          </div>
        @endif
      </div>
    </main>

    @if (count($banners) > 1)
      <script>
        (function () {
          const slider = document.getElementById('promoSlider');
          const track = document.getElementById('promoTrack');
          const prevBtn = document.getElementById('promoPrev');
          const nextBtn = document.getElementById('promoNext');
          const dots = Array.from(document.querySelectorAll('#promoDots .slider-dot'));
          const counters = [
            document.getElementById('promoCounter'),
            document.getElementById('promoCounterBar'),
          ].filter(Boolean);

          const total = dots.length;
          let current = 0;
          let timer = null;
          let touchStartX = null;
          const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

          function render() {
            track.style.transform = `translateX(-${current * 100}%)`;
            dots.forEach((dot, idx) => {
              const active = idx === current;
              dot.classList.toggle('active', active);
              dot.setAttribute('aria-current', active ? 'true' : 'false');
            });
            counters.forEach((el) => {
              el.textContent = `${current + 1} / ${total}`;
            });
          }

          function goTo(index) {
            current = (index + total) % total;
            render();
          }

          function stopAutoplay() {
            if (timer !== null) {
              clearInterval(timer);
              timer = null;
            }
          }

          function startAutoplay() {
            if (reducedMotion || document.hidden) {
              return;
            }
            stopAutoplay();
            timer = setInterval(() => goTo(current + 1), 5000);
          }

          prevBtn.addEventListener('click', () => {
            goTo(current - 1);
            startAutoplay();
          });

          nextBtn.addEventListener('click', () => {
            goTo(current + 1);
            startAutoplay();
          });

          dots.forEach((dot) => {
            dot.addEventListener('click', () => {
              goTo(Number(dot.dataset.slide));
              startAutoplay();
            });
          });

          slider.addEventListener('mouseenter', stopAutoplay);
          slider.addEventListener('mouseleave', startAutoplay);
          slider.addEventListener('focusin', stopAutoplay);
          slider.addEventListener('focusout', startAutoplay);

          slider.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
              event.preventDefault();
              goTo(current - 1);
              startAutoplay();
            } else if (event.key === 'ArrowRight') {
              event.preventDefault();
              goTo(current + 1);
              startAutoplay();
            }
          });

          slider.addEventListener('touchstart', (event) => {
            touchStartX = event.touches[0].clientX;
            stopAutoplay();
          }, { passive: true });

          slider.addEventListener('touchend', (event) => {
            if (touchStartX === null) {
              return;
            }
            const deltaX = event.changedTouches[0].clientX - touchStartX;
            touchStartX = null;
            if (Math.abs(deltaX) > 40) {
              goTo(deltaX < 0 ? current + 1 : current - 1);
            }
            startAutoplay();
          }, { passive: true });

          document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
              stopAutoplay();
            } else {
              startAutoplay();
            }
          });

          render();
          startAutoplay();
        })();
      </script>
    @endif
  </body>
</html>
