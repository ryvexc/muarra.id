<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $tenant->name }}</title>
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
      header{border-bottom:1px solid var(--line)}
      header .wrap{display:flex;align-items:center;justify-content:space-between;height:60px}
      .logo{font-weight:800;text-decoration:none;letter-spacing:-.02em}
      nav{display:flex;gap:22px;align-items:center}
      nav a{text-decoration:none;color:var(--mute)}
      nav a:hover{color:var(--fg)}
      .cartbtn{font:inherit;background:var(--fg);color:var(--bg);border:0;padding:6px 14px;cursor:pointer;font-weight:700}
      .hero{padding:88px 0 72px;border-bottom:1px solid var(--line)}
      h1{font-size:clamp(40px,9vw,104px);line-height:.98;letter-spacing:-.05em;font-weight:800;margin:0 0 32px}
      .cursor{display:inline-block;width:.5em;height:.9em;background:var(--fg);vertical-align:-.06em;margin-left:.08em;animation:blink 1.1s steps(1) infinite}
      @keyframes blink{50%{opacity:0}}
      @media (prefers-reduced-motion:reduce){.cursor{animation:none}}
      .hero p{max-width:56ch;color:var(--mute);margin:0 0 36px;font-size:16px}
      .btn{display:inline-block;font:inherit;font-weight:700;text-decoration:none;padding:14px 26px;border:1px solid var(--fg);cursor:pointer;background:var(--fg);color:var(--bg)}
      .btn.ghost{background:transparent;color:var(--fg);margin-left:10px}
      .btn:hover{background:var(--bg);color:var(--fg)}
      .btn.ghost:hover{background:var(--fg);color:var(--bg)}
      .facts{display:grid;grid-template-columns:repeat(3,1fr);border-bottom:1px solid var(--line)}
      .facts div{padding:22px 24px;border-right:1px solid var(--line)}
      .facts div:last-child{border-right:0}
      .facts b{display:block}
      .facts span{color:var(--mute);font-size:13px}
      section{padding:80px 0;border-bottom:1px solid var(--line)}
      h2{font-size:clamp(26px,4vw,40px);letter-spacing:-.04em;line-height:1.1;margin:0 0 12px}
      .sub{color:var(--mute);margin:0 0 44px;max-width:56ch}
      .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:0;border:1px solid var(--line)}
      .card{padding:20px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);margin:0 -1px -1px 0;display:flex;flex-direction:column}
      .shot{aspect-ratio:1/1;background:var(--panel);display:grid;place-items:center;margin-bottom:18px;overflow:hidden}
      .shot svg{width:62%;height:62%}
      .shot svg *{fill:none;stroke:var(--fg);stroke-width:3}
      .card h3{margin:0 0 4px;font-size:15px}
      .card p{margin:0 0 16px;color:var(--mute);font-size:13px;flex:1}
      .row{display:flex;justify-content:space-between;align-items:center}
      .price{font-weight:700}
      .add{font:inherit;font-size:13px;font-weight:700;border:1px solid var(--fg);background:transparent;color:var(--fg);padding:6px 12px;cursor:pointer}
      .add:hover,.add.done{background:var(--fg);color:var(--bg)}
      .feature{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
      .big{background:var(--inv-bg);color:var(--inv-fg);aspect-ratio:4/3;display:grid;place-items:center;padding:32px}
      .big pre{margin:0;font:inherit;font-size:clamp(11px,1.8vw,15px);line-height:1.5;overflow-x:auto;max-width:100%}
      .feature ul{padding:0;list-style:none;margin:24px 0 32px}
      .feature li{padding:10px 0;border-top:1px solid var(--line);display:flex;justify-content:space-between;gap:16px}
      .feature li span{color:var(--mute)}
      .quote{font-size:clamp(20px,3vw,30px);letter-spacing:-.03em;line-height:1.35;max-width:30ch;margin:0}
      .who{color:var(--mute);margin-top:20px;font-size:13px}
      .cta{background:var(--inv-bg);color:var(--inv-fg);text-align:center;border:0}
      .cta .sub{margin-left:auto;margin-right:auto;color:inherit;opacity:.65}
      .cta form{display:flex;max-width:460px;margin:0 auto;border:1px solid var(--inv-fg)}
      .cta input{flex:1;min-width:0;font:inherit;background:transparent;color:inherit;border:0;padding:14px;outline:0}
      .cta input::placeholder{color:inherit;opacity:.5}
      .cta button{font:inherit;font-weight:700;background:var(--inv-fg);color:var(--inv-bg);border:0;padding:0 22px;cursor:pointer}
      .msg{margin-top:14px;min-height:1.6em;font-size:13px}
      footer{padding:36px 0;color:var(--mute);font-size:13px}
      footer .wrap{display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px}
      @media (max-width:760px){
        .facts{grid-template-columns:1fr}.facts div{border-right:0;border-bottom:1px solid var(--line)}
        .feature{grid-template-columns:1fr;gap:32px}
        nav a.hide{display:none}
        .btn.ghost{margin:12px 0 0}
        section{padding:56px 0}.hero{padding:56px 0 48px}
      }
      .auth{display:flex;gap:22px;align-items:center}
      nav a.cartbtn:hover{color:var(--bg)}
      .view{min-height:60vh}
      .narrow{max-width:520px;padding-top:72px;padding-bottom:88px}
      .form{display:grid;gap:18px;margin-bottom:8px}
      .form label{display:grid;gap:6px;font-weight:500;font-size:13px}
      .form input{font:inherit;font-size:15px;background:transparent;color:var(--fg);border:1px solid var(--fg);padding:12px 14px;border-radius:0}
      .err{min-height:1.4em;font-size:13px;font-weight:700}
      .mute{color:var(--mute);font-size:13px}
      .line{display:grid;grid-template-columns:1fr auto auto;gap:20px;align-items:center;padding:16px 0;border-top:1px solid var(--line)}
      .qty{display:flex;align-items:center;gap:12px}
      .qty button{font:inherit;width:28px;height:28px;border:1px solid var(--fg);background:transparent;color:var(--fg);cursor:pointer}
      .qty button:hover{background:var(--fg);color:var(--bg)}
      .sum{border-top:1px solid var(--fg);margin:8px 0 28px}
      .sum div{display:flex;justify-content:space-between;padding:8px 0}
      .sum .tot{font-weight:800;font-size:18px;border-top:1px solid var(--line);margin-top:6px;padding-top:14px}
      .h3{margin:44px 0 12px;font-size:15px}
    </style>
  </head>
  <body>
    <header>
      <div class="wrap">
        <a class="logo" href="{{ route('landing.home', ['tenant' => $tenant->slug]) }}">{{ $tenant->name }}</a>
        <nav>
          <a class="hide" href="#produk">Produk</a>
          <a class="hide" href="#unggulan">Unggulan</a>
          <a class="hide" href="#kontak">Kabar</a>
          <a class="cartbtn" href="{{ route('customer.auth.signin', ['tenant' => $tenant->slug]) }}" aria-live="polite">Masuk</a>
        </nav>
      </div>
    </header>

    <div class="view" data-v="masuk">
      <div class="wrap narrow">
        <h2>Masuk</h2>
        <p class="sub">Belum punya akun? <a href="#daftar">Daftar di sini</a>.</p>
        <form class="form" id="f-login" novalidate>
          <label>Email<input type="email" name="email" autocomplete="email"></label>
          <label>Kata sandi<input type="password" name="pw" autocomplete="current-password"></label>
          <div class="err" role="alert"></div>
          <button class="btn" type="submit">Masuk</button>
        </form>
      </div>
    </div>

    <footer>
      <div class="wrap"><span>© 2026 {{ $tenant->name }}</span><span>Dibuat dengan JetBrains Mono</span></div>
    </footer>
  </body>
</html>

