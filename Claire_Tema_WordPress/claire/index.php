<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<linearGradient id="lg1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7a5cff"/><stop offset="1" stop-color="#2fd3c0"/></linearGradient>
<linearGradient id="lg2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#e6e0ff"/></linearGradient>
<symbol id="lg" viewBox="0 0 48 48"><circle cx="24" cy="24" r="23" fill="url(#lg1)"/><ellipse cx="17" cy="11" rx="8" ry="4" fill="#fff" opacity=".28" transform="rotate(-25 17 11)"/>
<path d="M15 21c2-9 16-9 18 0" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/>
<path d="M12 22h24l-3 16c-.3 1.4-1.2 2-2.6 2H17.6c-1.4 0-2.3-.6-2.6-2z" fill="url(#lg2)"/>
<path d="M13.5 26h21" stroke="#7a5cff" stroke-width="1.6" opacity=".45"/>
<circle cx="35" cy="12" r="3.4" fill="none" stroke="#fff" stroke-width="1.6"/><circle cx="40" cy="19" r="1.8" fill="#fff"/>
<path d="M10 11l1.2 2.8L14 15l-2.8 1.2L10 19l-1.2-2.8L6 15l2.8-1.2z" fill="#ffd36e"/></symbol></defs></svg>

<header><div class="nav">
<a class="logo" href="#" aria-label="Claire, beranda"><svg><use href="#lg"/></svg><span><b>claire</b><small>toko perlengkapan rumah</small></span></a>
<nav><a href="#">Beranda</a><a href="#produk">Produk</a><a href="#cara">Cara belanja</a><a href="#" onclick="openTrack();return false">Lacak pesanan</a></nav>
<button class="btn t" onclick="openTrack()">Lacak</button>
<button class="btn p" onclick="openCart()">🛒 Keranjang <span class="cnt" id="cnt">0</span></button>
</div></header>

<main class="w">
<section class="hero">
<div>
<span class="pill"><i>Baru</i> <span><b id="np">0</b> produk pilihan untuk rumahmu</span></span>
<h1>Rumah rapi, hati tenang.<span>Semua ada di Claire.</span></h1>
<p class="d">Ember, sapu, baskom, dan gayung berkualitas dengan harga bersahabat. Bayar pakai QRIS atau COD, barang diantar ke rumah.</p>
<a href="#produk" class="btn p" style="text-decoration:none;display:inline-block;padding:14px 28px">Belanja sekarang</a>
<a href="#cara" class="btn" style="text-decoration:none;display:inline-block;padding:14px 28px;margin-left:8px">Cara belanja</a>
</div>
<div class="col" aria-hidden="true">
<div class="orb"></div>
<div class="ico i1">🪣</div><div class="ico i2">🧹</div><div class="ico i3">🥣</div><div class="ico i4">🥄</div>
<span class="bb" style="width:34px;height:34px;left:14%;bottom:20%"></span><span class="bb" style="width:20px;height:20px;left:30%;bottom:8%"></span><span class="bb" style="width:46px;height:46px;right:12%;top:30%"></span><span class="bb" style="width:14px;height:14px;left:42%;top:3%"></span>
</div>
</section>

<section class="perks">
<div class="pk"><i>🚚</i><div><b>Antar ke rumah</b><span>Praktis, tanpa antre</span></div></div>
<div class="pk"><i>📲</i><div><b>Bayar QRIS</b><span>Scan, langsung beres</span></div></div>
<div class="pk"><i>💵</i><div><b>COD</b><span>Bayar saat barang tiba</span></div></div>
<div class="pk"><i>💬</i><div><b>Chat WhatsApp</b><span>Tanya stok kapan saja</span></div></div>
</section>

<h2 id="produk">Pilihan untuk rumahmu</h2>
<p class="sub">Dari ember sampai gayung, semua kebutuhan bersih-bersih ada di sini.</p>
<div class="tabs" id="tabs"></div>
<div class="grid" id="grid"></div>

<section class="how" id="cara">
<h2>Belanja di Claire itu gampang</h2>
<div class="steps">
<div class="stp"><i>🧺</i><b>Pilih produk</b><span>Tambahkan ember, sapu, baskom, atau gayung ke keranjang.</span></div>
<div class="stp"><i>📝</i><b>Isi data pengiriman</b><span>Nama, nomor WhatsApp, dan alamat lengkap.</span></div>
<div class="stp"><i>💳</i><b>QRIS atau COD</b><span>Scan QRIS sekarang, atau bayar tunai saat barang tiba.</span></div>
</div>
</section>
</main>

<footer><div class="w"><a class="logo" href="#"><svg><use href="#lg"/></svg><span><b>claire</b></span></a><span>Pembayaran QRIS pada demo ini bersifat simulasi.</span></div></footer>

<div class="ov" id="ovCart" onclick="if(event.target===this)closeAll()"><div class="dr" role="dialog" aria-label="Keranjang" id="drCart"></div></div>
<div class="ov" id="ovTrack" onclick="if(event.target===this)closeAll()"><div class="dr" role="dialog" aria-label="Lacak pesanan" id="drTrack"></div></div>
<div class="toast" id="toast"></div>
<?php wp_footer(); ?>
</body>
</html>
