<?php
require __DIR__ . '/koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah') {
    validasi_csrf();
    $id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
    $jumlah = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
    if (!$id || !$jumlah || $jumlah < 1) {
        $pesan = 'Pilihan produk atau jumlah tidak valid.';
    } else {
        $stmt = $koneksi->prepare('SELECT stok FROM produk WHERE id_produk = ?');
        $stmt->bind_param('i', $id); $stmt->execute(); $produkStok = $stmt->get_result()->fetch_assoc();
        $diKeranjang = (int) ($_SESSION['keranjang'][$id] ?? 0);
        if (!$produkStok) $pesan = 'Produk tidak ditemukan.';
        elseif ($jumlah + $diKeranjang > (int) $produkStok['stok']) $pesan = 'Jumlah melebihi stok yang tersedia.';
        else { $_SESSION['keranjang'][$id] = $diKeranjang + $jumlah; $pesan = 'Produk ditambahkan ke keranjang.'; }
    }
}
$cari = trim((string) ($_GET['cari'] ?? ''));
if ($cari !== '') {
    $stmt = $koneksi->prepare('SELECT * FROM produk WHERE nama_produk LIKE CONCAT("%", ?, "%") OR deskripsi LIKE CONCAT("%", ?, "%") ORDER BY id_produk DESC');
    $stmt->bind_param('ss', $cari, $cari); $stmt->execute(); $daftar = $stmt->get_result();
} else $daftar = $koneksi->query('SELECT * FROM produk ORDER BY id_produk DESC');
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>pesacantikstore — Belanja mudah</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top"><div class="container page-wrap"><a class="navbar-brand fw-bold text-primary" href="index.php">pesacantikstore<span class="text-dark">.</span></a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div id="nav" class="collapse navbar-collapse"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-2"><a class="nav-link" href="index.php">Beranda</a><a class="nav-link" href="admin.php">Admin</a><a class="btn btn-dark btn-sm px-3" href="keranjang.php">Keranjang <span class="badge bg-primary"><?= jumlah_keranjang() ?></span></a></div></div></div></nav>
<main class="container page-wrap py-4 py-lg-5"><section class="hero p-4 p-lg-5 mb-5"><div class="row align-items-center g-4"><div class="col-lg-7"><span class="badge text-bg-primary-subtle text-primary mb-3">PILIHAN HARI INI</span><h1 class="display-5 fw-bold mb-3">Barang sehari-hari,<br>dibuat terasa istimewa.</h1><p class="text-secondary mb-0">Temukan produk pilihan untuk menemani rutinitasmu.</p></div><div class="col-lg-5"><form class="d-flex gap-2" method="get"><input class="form-control form-control-lg" name="cari" value="<?= e($cari) ?>" placeholder="Cari produk..."><button class="btn btn-primary px-4">Cari</button></form></div></div></section>
<?php if ($pesan !== ''): ?><div class="alert alert-info alert-dismissible fade show"><?= e($pesan) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<div class="d-flex align-items-end justify-content-between mb-3"><div><h2 class="h3 fw-bold mb-1">Produk pilihan</h2><p class="text-secondary mb-0">Produk berkualitas untuk kebutuhanmu.</p></div><span class="text-secondary small"><?= $daftar->num_rows ?> produk</span></div>
<div class="row g-4"><?php if ($daftar->num_rows === 0): ?><div class="col-12"><div class="alert alert-light border">Produk tidak ditemukan.</div></div><?php endif; ?><?php while ($p = $daftar->fetch_assoc()): ?><div class="col-sm-6 col-lg-3"><article class="card product-card shadow-sm h-100"><img class="product-image" src="<?= e(url_gambar($p['gambar'])) ?>" alt="<?= e($p['nama_produk']) ?>" loading="lazy"><div class="card-body d-flex flex-column"><h3 class="h6 fw-bold"><?= e($p['nama_produk']) ?></h3><p class="small text-secondary flex-grow-1"><?= e(mb_strimwidth($p['deskripsi'],0,90,'…')) ?></p><div class="fw-bold fs-5 mb-3"><?= rupiah((int)$p['harga']) ?></div><div class="d-flex justify-content-between align-items-center mb-3"><span class="small text-secondary">Stok <?= (int)$p['stok'] ?></span></div><form method="post" class="d-flex gap-2"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="aksi" value="tambah"><input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>"><input class="form-control" type="number" name="jumlah" min="1" max="<?= (int)$p['stok'] ?>" value="1" aria-label="Jumlah" style="max-width:78px" <?= $p['stok'] < 1 ? 'disabled' : '' ?>><button class="btn btn-primary flex-grow-1" <?= $p['stok'] < 1 ? 'disabled' : '' ?>><?= $p['stok'] < 1 ? 'Stok habis' : 'Tambah' ?></button></form></div></article></div><?php endwhile; ?></div></main><footer class="border-top bg-white py-4"><div class="container page-wrap d-flex justify-content-between small text-secondary"><span>© <?= date('Y') ?> pesacantikstore</span><span>Belanja nyaman, setiap hari.</span></div></footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
