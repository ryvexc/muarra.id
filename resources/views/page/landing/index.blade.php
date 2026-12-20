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

  <main class="view" data-v="home">
    <div class="hero">
      <div class="wrap">
        <h1>Lorem Ipsum<br/>Dolor Sit<br />Amet<span class="cursor" aria-hidden="true"></span></h1>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quis velit atque suscipit ea! Asperiores excepturi nam esse inventore ex veniam est maiores, officiis vitae omnis maxime, quis perferendis ea voluptas.</p>
        <a class="btn" href="#produk">Belanja sekarang</a><a class="btn ghost" href="#unggulan">Lihat unggulan</a>
      </div>
    </div>

    <div class="facts">
      <div><b>Lorem Ipsum</b><span>Quis velit atque suscipit ea! Asperiores excepturi nam esse inventore ex veniam est maiores</span></div>
      <div><b>Lorem Ipsum</b><span>Quis velit atque suscipit ea! Asperiores excepturi nam esse inventore ex veniam est maiores</span></div>
      <div><b>Lorem Ipsum</b><span>Quis velit atque suscipit ea! Asperiores excepturi nam esse inventore ex veniam est maiores</span></div>
    </div>

    <section id="produk">
      <div class="wrap">
        <h2>Products</h2>
        <p class="sub">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        <div class="grid" id="grid">
          @foreach($products as $product)
            <article class="card">
              <div class="shot"></div>
              <h3>{{ $product->name }}</h3>
              <p>{{ $product->description ?? "No description." }}</p>
              <div class="row">
                <span class="price">{{ App\Support\Currency::format("IDR", $product->harga_jual) }}</span>
                <button class="add" data-add="${x.n}">Tambah</button>
              </div>
            </article> 
          @endforeach
          
        </div>
      </div>
    </section>

    <section id="unggulan">
      <div class="wrap feature">
        <div class="big"><pre>$ mono keyboard --info

  layout   : 75%
  switch   : linear, 45g
  casing   : aluminium hitam
  koneksi  : USB-C / Bluetooth
  baterai  : 4.000 mAh

  status   : tersedia</pre></div>
        <div>
          <h2>Keyboard K75</h2>
          <p class="sub" style="margin-bottom:0">Keyboard mekanikal 75% dengan bodi aluminium. Tombolnya hitam polos, tanpa lampu warna-warni.</p>
          <ul>
            <li>Harga <span>Rp1.490.000</span></li>
            <li>Bobot <span>840 g</span></li>
            <li>Garansi <span>2 tahun</span></li>
          </ul>
          <button class="btn" data-add="Keyboard K75">Tambah ke keranjang</button>
        </div>
      </div>
    </section>

    <section>
      <div class="wrap">
        <p class="quote">“Setelah pindah ke mono/supply, mejaku akhirnya terlihat rapi. Tidak ada satu pun benda yang berebut perhatian.”</p>
        <div class="who">Raka, backend engineer di Surabaya</div>
      </div>
    </section>

    <section class="cta" id="kontak">
      <div class="wrap">
        <h2>Dapat kabar stok baru</h2>
        <p class="sub">Kirim email, kami kabari tiap ada produk baru. Sebulan sekali, tidak lebih.</p>
        <form id="news" novalidate>
          <input type="email" id="email" placeholder="email@kamu.com" aria-label="Alamat email" required>
          <button type="submit">Berlangganan</button>
        </form>
        <div class="msg" id="msg" role="status"></div>
      </div>
    </section>
  </main>

  <div class="view" data-v="keranjang" hidden><div class="wrap narrow">
    <h2>Keranjang</h2>
    <p class="sub">Cek lagi pesananmu sebelum bayar.</p>
    <div id="cartbox"></div>
  </div></div>

  <div class="view" data-v="profil" hidden><div class="wrap narrow">
    <h2>Profil</h2>
    <p class="sub" id="pmail"></p>
    <form class="form" id="f-prof" novalidate>
      <label>Nama<input id="pname" name="name"></label>
      <div class="err" id="pmsg" role="status"></div>
      <button class="btn" type="submit">Simpan nama</button>
    </form>
    <h3 class="h3">Riwayat pesanan</h3>
    <div id="orders"></div>
    <button class="btn ghost" id="out" style="margin:32px 0 0">Keluar</button>
  </div></div>

  <footer>
    <div class="wrap"><span>© 2026 {{ $tenant->name }}</span><span>Dibuat dengan JetBrains Mono</span></div>
  </footer>

  <script>
    const icons={
    kb:'<svg viewBox="0 0 64 64"><rect x="6" y="18" width="52" height="28"/><path d="M13 26h6M25 26h6M37 26h6M49 26h2M13 33h4M23 33h6M35 33h6M47 33h4M20 40h24"/></svg>',
    mouse:'<svg viewBox="0 0 64 64"><rect x="20" y="10" width="24" height="44" rx="12"/><path d="M32 10v16M20 26h24"/></svg>',
    mat:'<svg viewBox="0 0 64 64"><rect x="6" y="16" width="52" height="32" rx="3"/><path d="M12 22h40"/></svg>',
    lamp:'<svg viewBox="0 0 64 64"><path d="M20 54h24M32 54V30M32 30L18 14h28z"/></svg>',
    stand:'<svg viewBox="0 0 64 64"><rect x="14" y="10" width="36" height="22"/><path d="M32 32v14M20 54h24M32 46v8"/></svg>',
    cable:'<svg viewBox="0 0 64 64"><path d="M10 40c10-24 14 12 24-4s10-18 20-10"/><circle cx="10" cy="40" r="4"/><circle cx="54" cy="26" r="4"/></svg>'
    };
    const items=[
    {n:'Keyboard K75',d:'Mekanikal 75%, bodi aluminium hitam.',p:1490000,i:'kb'},
    {n:'Mouse M1',d:'Ringan 62 g, sensor 26.000 DPI.',p:690000,i:'mouse'},
    {n:'Deskmat Abu',d:'Kain tebal 90×40 cm, dasar karet.',p:290000,i:'mat'},
    {n:'Lampu Meja L2',d:'Cahaya hangat, bisa diredupkan.',p:520000,i:'lamp'},
    {n:'Laptop Stand S3',d:'Aluminium, lipat rata, muat di tas.',p:380000,i:'stand'},
    {n:'Kabel Set C6',d:'USB-C braided hitam, isi tiga.',p:210000,i:'cable'}
    ];
    const rp=v=>'Rp'+v.toLocaleString('id-ID');
    const cart=document.getElementById('cart'),auth=document.getElementById('auth');
    let S={user:null,cart:{},orders:[],acc:{}};
    try{Object.assign(S,JSON.parse(localStorage.getItem('ms')||'{}'))}catch(e){}
    const save=()=>{try{localStorage.setItem('ms',JSON.stringify(S))}catch(e){}};
    const esc=s=>s.replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
    const totals=()=>{let sub=0,n=0;for(const k in S.cart){const it=items.find(x=>x.n===k);if(it){sub+=it.p*S.cart[k];n+=S.cart[k]}}const ship=sub&&sub<500000?20000:0;return{sub,n,ship,total:sub+ship}};
    function nav(){const u=S.user;
      auth.innerHTML=u?'<a href="#profil">'+esc(u.name.split(' ')[0])+'</a>':'<a href="#masuk">Masuk</a><a class="hide" href="#daftar">Daftar</a>';
      cart.textContent='Keranjang ('+totals().n+')'}

    // function add(btn){const k=btn.dataset.add;S.cart[k]=(S.cart[k]||0)+1;save();nav();const t=btn.textContent;btn.classList.add('done');btn.textContent='Ditambahkan';
    //   setTimeout(()=>{btn.classList.remove('done');btn.textContent=t},1200)}
    // document.getElementById('grid').innerHTML=items.map(x=>`
    // <article class="card"><div class="shot">${icons[x.i]}</div>
    // <h3>${x.n}</h3><p>${x.d}</p>
    // <div class="row"><span class="price">${rp(x.p)}</span><button class="add" data-add="${x.n}">Tambah</button></div></article>`).join('');
    // document.addEventListener('click',e=>{const b=e.target.closest('[data-add]');if(b)add(b)});
    // document.getElementById('news').addEventListener('submit',e=>{
    //   e.preventDefault();const v=document.getElementById('email').value.trim(),m=document.getElementById('msg');
    //   m.textContent=/^\S+@\S+\.\S+$/.test(v)?'Terima kasih, kamu sudah terdaftar.':'Masukkan alamat email yang valid.';
    // });
    const V=[...document.querySelectorAll('.view')],HOME=['home','produk','unggulan','kontak'];
    function route(){
      const h=location.hash.slice(1)||'home';let v=HOME.includes(h)?'home':h;
      if(!V.some(e=>e.dataset.v===v))v='home';
      if(v==='profil'&&!S.user){location.hash='masuk';return}
      if((v==='masuk'||v==='daftar')&&S.user){location.hash='profil';return}
      V.forEach(e=>e.hidden=e.dataset.v!==v);nav();
      if(v==='keranjang')drawCart();
      if(v==='profil')drawProfile();
      const el=v==='home'&&h!=='home'?document.getElementById(h):null;
      el?el.scrollIntoView():scrollTo(0,0);
    }
    function drawCart(){
      const rows=Object.keys(S.cart).filter(k=>S.cart[k]>0),box=document.getElementById('cartbox');
      if(!rows.length){box.innerHTML='<p class="mute" style="margin-bottom:24px">Keranjangmu masih kosong.</p><a class="btn" href="#produk">Lihat produk</a>';return}
      const t=totals();
      box.innerHTML=rows.map(k=>{const it=items.find(x=>x.n===k),q=S.cart[k];
        return '<div class="line"><div><b>'+k+'</b><div class="mute">'+rp(it.p)+'</div></div><div class="qty"><button data-q="'+k+'" data-d="-1" aria-label="Kurangi">−</button><span>'+q+'</span><button data-q="'+k+'" data-d="1" aria-label="Tambah">+</button></div><b>'+rp(it.p*q)+'</b></div>'}).join('')
      +'<div class="sum"><div><span>Subtotal</span><span>'+rp(t.sub)+'</span></div><div><span>Ongkir</span><span>'+(t.ship?rp(t.ship):'Gratis')+'</span></div><div class="tot"><span>Total</span><span>'+rp(t.total)+'</span></div></div><button class="btn" id="co">'+(S.user?'Bayar sekarang':'Masuk untuk bayar')+'</button>';
    }
    function drawProfile(){
      const u=S.user,o=S.orders.filter(x=>x.e===u.email);
      document.getElementById('pname').value=u.name;
      document.getElementById('pmail').textContent=u.email;
      document.getElementById('pmsg').textContent='';
      document.getElementById('orders').innerHTML=o.length?o.map(x=>'<div class="line" style="grid-template-columns:1fr auto"><div><b>'+x.id+'</b><div class="mute">'+x.date+', '+x.n+' barang</div></div><b>'+rp(x.total)+'</b></div>').join(''):'<p class="mute">Belum ada pesanan.</p>';
    }
    function checkout(){
      if(!S.user){location.hash='masuk';return}
      const t=totals();
      S.orders.unshift({e:S.user.email,id:'MS-'+String(Date.now()).slice(-6),date:new Date().toLocaleDateString('id-ID'),n:t.n,total:t.total});
      S.cart={};save();location.hash='profil';
    }
    document.addEventListener('click',e=>{
      const q=e.target.closest('[data-q]');
      if(q){const k=q.dataset.q;S.cart[k]=Math.max(0,(S.cart[k]||0)+Number(q.dataset.d));if(!S.cart[k])delete S.cart[k];save();nav();drawCart();return}
      if(e.target.id==='co')checkout();
    });
    const val=(f,n)=>f.elements[n].value.trim(),okMail=v=>/^\S+@\S+\.\S+$/.test(v);
    function signIn(email,name){S.user={email,name:name||email.split('@')[0]};save();location.hash='profil'}
    document.getElementById('f-login').addEventListener('submit',e=>{
      e.preventDefault();const f=e.target,er=f.querySelector('.err'),m=val(f,'email');
      if(!okMail(m))return er.textContent='Masukkan alamat email yang valid.';
      if(f.elements.pw.value.length<6)return er.textContent='Kata sandi minimal 6 karakter.';
      er.textContent='';signIn(m,S.acc[m]);f.reset();
    });
    document.getElementById('f-reg').addEventListener('submit',e=>{
      e.preventDefault();const f=e.target,er=f.querySelector('.err'),n=val(f,'name'),m=val(f,'email');
      if(!n)return er.textContent='Nama wajib diisi.';
      if(!okMail(m))return er.textContent='Masukkan alamat email yang valid.';
      if(f.elements.pw.value.length<6)return er.textContent='Kata sandi minimal 6 karakter.';
      if(f.elements.pw.value!==f.elements.pw2.value)return er.textContent='Konfirmasi kata sandi tidak sama.';
      S.acc[m]=n;er.textContent='';signIn(m,n);f.reset();
    });
    document.getElementById('f-prof').addEventListener('submit',e=>{
      e.preventDefault();const n=val(e.target,'name'),er=document.getElementById('pmsg');
      if(!n)return er.textContent='Nama tidak boleh kosong.';
      S.user.name=n;S.acc[S.user.email]=n;save();nav();er.textContent='Nama disimpan.';
    });
    document.getElementById('out').addEventListener('click',()=>{S.user=null;save();location.hash='home'});
    addEventListener('hashchange',route);route();
    </script>
  </body>
</html>
