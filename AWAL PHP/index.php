<?php
// ── CLASS DEFINITIONS ──────────────────────────────────────────

class User {
    public $nama;
    public $noHP;

    public function __construct($nama, $noHP) {
        if (empty($nama)) exit("<h3>PERINGATAN!</h3>Nama tidak boleh kosong");
        if (strlen($noHP) < 10) exit("<h3>PERINGATAN!</h3>Nomor HP minimal 10 digit");
        $this->nama = $nama;
        $this->noHP = $noHP;
    }

    public function getNama() { return ucwords($this->nama); }
    public function getStatus() { return "member"; }
}

class Pelanggan extends User {
    public $poin;

    public function __construct($nama, $noHP, $poin) {
        parent::__construct($nama, $noHP);
        $this->poin = $poin;
    }

    public function getStatus() { return "Member"; }

    public function tambahPoin($point) {
        $this->poin += floor($point / 10000);
    }

    public function getPoin() { return $this->poin; }
}

class Layanan {
    public $layanan;
    public $tarif;

    public function __construct($layanan) {
        $this->layanan = $layanan;
        $tarifs = [
            "GoRide Reguler"  => 2500,
            "GoRide Prioritas"=> 3000,
            "goCar"           => 4500,
            "goCar XL"        => 6000,
            "goFood"          => 2000,
        ];
        $this->tarif = $tarifs[$layanan] ?? 0;
    }

    public function getTarif() { return $this->tarif; }
    public function getJenisLayanan() { return $this->layanan; }
}

class Voucher {
    public $kodeVoucher;
    public $diskonPersen;

    public function __construct($kodeVoucher) {
        $this->kodeVoucher = $kodeVoucher;
        $daftarVoucher = ["HEMAT10" => 0.10, "HEMAT20" => 0.20, "HEMAT30" => 0.30];
        if (isset($daftarVoucher[$kodeVoucher])) {
            $this->diskonPersen = $daftarVoucher[$kodeVoucher];
        } else {
            echo "<p style='color:#fda085;'>Voucher tidak valid.</p>";
            $this->diskonPersen = 0;
        }
    }

    public function hitungDiskon($subtotal) { return $subtotal * $this->diskonPersen; }
}

abstract class Pembayaran {
    abstract public function getMetode();
    abstract public function biayaAdmin();
}

class Ewallet extends Pembayaran {
    public function getMetode() { return "E-Wallet"; }
    public function biayaAdmin() { return 1000; }
}

class TransferBank extends Pembayaran {
    public function getMetode() { return "Transfer Bank"; }
    public function biayaAdmin() { return 2500; }
}

class Cash extends Pembayaran {
    public function getMetode() { return "Cash"; }
    public function biayaAdmin() { return 0; }
}

class Transaksi {
    public $pelanggan;
    public $layanan;
    private $pembayaran;
    private $voucher;
    private $jarakTempuh;
    private static $totalTransaksi = 0;

    public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
        if ($jarakTempuh <= 0) exit("<h3>PERINGATAN!</h3>Jarak harus lebih dari 0");
        $this->pelanggan   = $pelanggan;
        $this->layanan     = $layanan;
        $this->pembayaran  = $pembayaran;
        $this->voucher     = $voucher;
        $this->jarakTempuh = $jarakTempuh;
        self::$totalTransaksi++;
    }

    public function hitungSubTotal()    { return $this->jarakTempuh * $this->layanan->getTarif(); }
    public function hitungDiskon()      { $s = $this->hitungSubTotal(); return ($s > 50000) ? $s * 0.05 : 0; }
    public function hitungDiskonVoucher() {
        return ($this->voucher != null) ? $this->voucher->hitungDiskon($this->hitungSubTotal()) : 0;
    }
    public function hitungBiayaAdmin()  { return $this->pembayaran->biayaAdmin(); }
    public function hitungTotal()       { return $this->hitungSubTotal() - $this->hitungDiskon() - $this->hitungDiskonVoucher() + $this->hitungBiayaAdmin(); }
    public static function getTotalTransaksi() { return self::$totalTransaksi; }
}

// ── PROSES FORM ────────────────────────────────────────────────

$showStruk  = false;
$transaksi  = null;
$pelanggan  = null;
$layanan1   = null;
$pembayaran = null;

if (isset($_POST['kirim'])) {
    $nama       = $_POST['nama'];
    $noHP       = $_POST['nomorHP'];
    $jarak      = (int)$_POST['jarak'];
    $layananVal = $_POST['layanan'];
    $voucherVal = $_POST['voucher'];
    $metodeBayar= $_POST['pembayaran'];

    $pelanggan  = new Pelanggan($nama, $noHP, 0);
    $layanan1   = new Layanan($layananVal);
    $voucher1   = !empty($voucherVal) ? new Voucher($voucherVal) : null;

    if ($metodeBayar == "ewallet")       $pembayaran = new Ewallet();
    elseif ($metodeBayar == "transfer")  $pembayaran = new TransferBank();
    else                                 $pembayaran = new Cash();

    $transaksi = new Transaksi($pelanggan, $layanan1, $pembayaran, $voucher1, $jarak);
    $pelanggan->tambahPoin($transaksi->hitungTotal());
    $showStruk = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Ojek Online</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* ── RESET & BASE ──────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0f0c29 0%, #302b63 55%, #24243e 100%);
      min-height: 100vh;
      padding: 2rem 1.2rem 3rem;
      color: #fff;
      position: relative;
      overflow-x: hidden;
    }

    /* ── BLOB BACKGROUND ───────────────────────────── */
    body::before {
      content: '';
      position: fixed;
      width: 520px; height: 520px;
      background: radial-gradient(circle, rgba(240,147,251,0.32) 0%, transparent 70%);
      border-radius: 50%;
      top: -130px; left: -110px;
      filter: blur(72px);
      pointer-events: none;
      z-index: 0;
      animation: blobDrift 9s ease-in-out infinite alternate;
    }

    body::after {
      content: '';
      position: fixed;
      width: 440px; height: 440px;
      background: radial-gradient(circle, rgba(79,209,197,0.28) 0%, transparent 70%);
      border-radius: 50%;
      bottom: -90px; right: -90px;
      filter: blur(80px);
      pointer-events: none;
      z-index: 0;
      animation: blobDrift 12s ease-in-out infinite alternate-reverse;
    }

    @keyframes blobDrift {
      0%   { transform: translate(0, 0) scale(1); }
      100% { transform: translate(40px, 30px) scale(1.15); }
    }

    /* ── JUDUL ─────────────────────────────────────── */
    .site-title {
      text-align: center;
      font-size: 2rem;
      font-weight: 800;
      background: linear-gradient(90deg, #f093fb, #f5576c, #fda085);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 2rem;
      position: relative;
      z-index: 1;
      animation: floatTitle 3.5s ease-in-out infinite;
    }

    @keyframes floatTitle {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-7px); }
    }

    /* ── BENTO GRID ────────────────────────────────── */
    .bento-wrapper {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      grid-template-areas:
        "hero   hero  stat"
        "form   form  form"
        "struk  struk struk";
      gap: 14px;
      max-width: 860px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    /* ── CARD BASE — GLASSMORPHISM ─────────────────── */
    .bento-card {
      background: rgba(255, 255, 255, 0.07);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 20px;
      padding: 1.5rem 1.4rem;
      transition: transform 0.3s cubic-bezier(.34,1.56,.64,1), box-shadow 0.3s ease;
    }

    .bento-hero  { grid-area: hero; }
    .bento-stat  { grid-area: stat; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; }
    .bento-form  { grid-area: form; }
    .bento-struk { grid-area: struk; }

    .bento-hero:hover {
      transform: translateY(-6px) rotate(-0.8deg);
      box-shadow: 0 16px 40px rgba(240,147,251,0.3), 0 0 0 1px rgba(240,147,251,0.2);
    }

    .bento-stat:hover {
      transform: translateY(-6px) rotate(1.2deg) scale(1.04);
      box-shadow: 0 12px 35px rgba(79,209,197,0.35), 0 0 20px rgba(79,209,197,0.2);
    }

    .bento-form:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 36px rgba(240,147,251,0.2);
    }

    .bento-struk:hover {
      transform: translateY(-4px) rotate(0.4deg);
      box-shadow: 0 14px 36px rgba(253,160,133,0.25);
    }

    /* ── CARD HERO CONTENT ─────────────────────────── */
    .card-badge {
      display: inline-block;
      padding: 3px 12px;
      border-radius: 999px;
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      background: rgba(240,147,251,0.18);
      color: #f093fb;
      border: 1px solid rgba(240,147,251,0.3);
      margin-bottom: 12px;
      box-shadow: 0 0 12px rgba(240,147,251,0.2);
    }

    .card-big {
      font-size: 2rem;
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 8px;
    }

    .card-sub {
      font-size: 0.82rem;
      color: rgba(255,255,255,0.55);
      line-height: 1.6;
    }

    .card-label {
      font-size: 0.65rem;
      font-weight: 600;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.42);
      margin-bottom: 8px;
    }

    /* ── GLOW TEKS ─────────────────────────────────── */
    .glow-pink  { color: #f093fb; text-shadow: 0 0 16px rgba(240,147,251,0.7); }
    .glow-teal  { color: #4fd1c5; text-shadow: 0 0 16px rgba(79,209,197,0.7); }
    .glow-peach { color: #fda085; text-shadow: 0 0 12px rgba(253,160,133,0.6); }

    /* ── FORM 2 KOLOM ──────────────────────────────── */
    .form-2col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .form-2col .full { grid-column: 1 / 3; }

    .form-group { display: flex; flex-direction: column; gap: 5px; }

    .form-group label {
      font-size: 0.68rem;
      font-weight: 600;
      letter-spacing: 0.9px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.45);
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 11px 14px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 12px;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      font-size: 0.85rem;
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
      appearance: none;
      -webkit-appearance: none;
    }

    .form-group input::placeholder { color: rgba(255,255,255,0.25); }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #f093fb;
      background: rgba(255,255,255,0.12);
      box-shadow: 0 0 0 3px rgba(240,147,251,0.2), 0 0 16px rgba(240,147,251,0.15);
    }

    select option { background: #302b63; }

    /* ── TOMBOL SUBMIT ─────────────────────────────── */
    .btn-submit {
      width: 100%;
      padding: 13px;
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #fda085 100%);
      border: none;
      border-radius: 14px;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: 0.3px;
      position: relative;
      overflow: hidden;
      transition: transform 0.3s cubic-bezier(.34,1.56,.64,1), box-shadow 0.3s, filter 0.3s;
      box-shadow: 0 4px 20px rgba(245,87,108,0.4), 0 0 30px rgba(240,147,251,0.15);
    }

    .btn-submit::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(255,255,255,0.18), transparent);
      border-radius: 14px;
      opacity: 0;
      transition: opacity 0.3s;
    }

    .btn-submit:hover {
      transform: translateY(-4px) scale(1.02);
      box-shadow: 0 10px 35px rgba(245,87,108,0.6), 0 0 50px rgba(240,147,251,0.35);
      filter: brightness(1.08);
    }

    .btn-submit:hover::after { opacity: 1; }
    .btn-submit:active       { transform: scale(0.97); }

    /* ── STRUK ─────────────────────────────────────── */
    .struk-anim { animation: slideUp 0.45s cubic-bezier(.34,1.56,.64,1); }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(28px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0)    scale(1); }
    }

    .struk-heading {
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 1.4px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.4);
      margin-bottom: 14px;
    }

    .struk-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.84rem;
      padding: 6px 0;
      border-bottom: 1px solid rgba(255,255,255,0.07);
      color: rgba(255,255,255,0.82);
    }

    .struk-row .lbl { color: rgba(255,255,255,0.42); }

    .struk-total {
      display: flex;
      justify-content: space-between;
      font-size: 1.05rem;
      font-weight: 700;
      padding: 12px 0 0;
    }

    .struk-total .val {
      background: linear-gradient(90deg, #f093fb, #fda085);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      filter: drop-shadow(0 0 8px rgba(240,147,251,0.55));
    }

    .poin-pill {
      display: inline-block;
      margin-top: 14px;
      background: rgba(79,209,197,0.1);
      border: 1px solid rgba(79,209,197,0.3);
      border-radius: 999px;
      padding: 5px 16px;
      font-size: 0.75rem;
      color: #4fd1c5;
      font-weight: 500;
      box-shadow: 0 0 14px rgba(79,209,197,0.2);
    }

    .struk-empty {
      text-align: center;
      color: rgba(255,255,255,0.25);
      font-size: 0.85rem;
      padding: 1.5rem 0;
    }

    /* ── RESPONSIVE ────────────────────────────────── */
    @media (max-width: 600px) {
      .bento-wrapper {
        grid-template-columns: 1fr;
        grid-template-areas: "hero" "stat" "form" "struk";
      }
      .form-2col { grid-template-columns: 1fr; }
      .form-2col .full { grid-column: 1; }
      .card-big { font-size: 1.5rem; }
    }
  </style>
</head>
<body>

  <h1 class="site-title">🛵 Sistem Ojek Online</h1>

  <div class="bento-wrapper">

    <!-- ── CARD HERO ── -->
    <div class="bento-card bento-hero">
      <div class="card-badge">✦ Real-time Fare Calculator</div>
      <div class="card-big">
        Pesan <span class="glow-pink">Ojek</span><br>
        <span class="glow-teal">Sekarang</span>
      </div>
      <p class="card-sub">Isi form di bawah — tarif dihitung otomatis, cepat, jelas, dan transparan. Tersedia 5 jenis layanan dengan berbagai metode pembayaran.</p>
    </div>

    <!-- ── CARD STAT ── -->
    <div class="bento-card bento-stat">
      <div class="card-label">Total Layanan</div>
      <div style="font-size:3.2rem; font-weight:800;" class="glow-teal">5</div>
      <div class="card-sub" style="margin-top:6px;">Jenis<br>Layanan</div>
      <div style="margin-top:12px; font-size:0.7rem; color:rgba(255,255,255,0.35); line-height:1.8;">
        GoRide Reguler<br>GoRide Prioritas<br>goCar · goCar XL<br>goFood
      </div>
    </div>

    <!-- ── CARD FORM ── -->
    <div class="bento-card bento-form">
      <div class="card-label" style="margin-bottom:16px;">📋 Detail Perjalanan</div>
      <form method="POST">
        <div class="form-2col">

          <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso"
              value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">
          </div>

          <div class="form-group">
            <label for="nomorHP">No HP</label>
            <input type="text" id="nomorHP" name="nomorHP" placeholder="08xxxxxxxxxx"
              value="<?= isset($_POST['nomorHP']) ? htmlspecialchars($_POST['nomorHP']) : '' ?>">
          </div>

          <div class="form-group">
            <label for="jarak">Jarak Tempuh (KM)</label>
            <input type="number" id="jarak" name="jarak" placeholder="Contoh: 5" min="1"
              value="<?= isset($_POST['jarak']) ? htmlspecialchars($_POST['jarak']) : '' ?>">
          </div>

          <div class="form-group">
            <label for="layanan">Jenis Layanan</label>
            <select id="layanan" name="layanan">
              <?php
              $layananOpts = ["GoRide Reguler","GoRide Prioritas","goCar","goCar XL","goFood"];
              foreach ($layananOpts as $opt) {
                $sel = (isset($_POST['layanan']) && $_POST['layanan'] === $opt) ? 'selected' : '';
                echo "<option value=\"$opt\" $sel>$opt</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label for="pembayaran">Metode Pembayaran</label>
            <select id="pembayaran" name="pembayaran">
              <?php
              $bayarOpts = ["ewallet" => "E-Wallet", "transfer" => "Transfer Bank", "cash" => "Cash"];
              foreach ($bayarOpts as $val => $label) {
                $sel = (isset($_POST['pembayaran']) && $_POST['pembayaran'] === $val) ? 'selected' : '';
                echo "<option value=\"$val\" $sel>$label</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label for="voucher">Voucher</label>
            <select id="voucher" name="voucher">
              <?php
              $voucherOpts = ["" => "Tidak pakai voucher", "HEMAT10" => "HEMAT10 — 10%", "HEMAT20" => "HEMAT20 — 20%", "HEMAT30" => "HEMAT30 — 30%"];
              foreach ($voucherOpts as $val => $label) {
                $sel = (isset($_POST['voucher']) && $_POST['voucher'] === $val) ? 'selected' : '';
                echo "<option value=\"$val\" $sel>$label</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group full">
            <button type="submit" name="kirim" class="btn-submit">⚡ Hitung Tarif Sekarang</button>
          </div>

        </div>
      </form>
    </div>

    <!-- ── CARD STRUK ── -->
    <div class="bento-card bento-struk <?= $showStruk ? 'struk-anim' : '' ?>">
      <div class="struk-heading">🧾 Struk Pembayaran</div>

      <?php if ($showStruk): ?>
        <div class="struk-row"><span class="lbl">Nama</span>         <span><?= $pelanggan->getNama() ?></span></div>
        <div class="struk-row"><span class="lbl">No. HP</span>        <span><?= htmlspecialchars($pelanggan->noHP) ?></span></div>
        <div class="struk-row"><span class="lbl">Status</span>        <span><?= $pelanggan->getStatus() ?></span></div>
        <div class="struk-row"><span class="lbl">Layanan</span>       <span><?= $layanan1->getJenisLayanan() ?></span></div>
        <div class="struk-row"><span class="lbl">Jarak</span>         <span><?= htmlspecialchars($_POST['jarak']) ?> KM</span></div>
        <div class="struk-row"><span class="lbl">Metode Bayar</span>  <span><?= $pembayaran->getMetode() ?></span></div>
        <div class="struk-row"><span class="lbl">Subtotal</span>      <span>Rp <?= number_format($transaksi->hitungSubTotal(), 0, ',', '.') ?></span></div>
        <div class="struk-row"><span class="lbl">Diskon Member</span> <span>− Rp <?= number_format($transaksi->hitungDiskon(), 0, ',', '.') ?></span></div>
        <div class="struk-row"><span class="lbl">Diskon Voucher</span><span>− Rp <?= number_format($transaksi->hitungDiskonVoucher(), 0, ',', '.') ?></span></div>
        <div class="struk-row"><span class="lbl">Biaya Admin</span>   <span>+ Rp <?= number_format($transaksi->hitungBiayaAdmin(), 0, ',', '.') ?></span></div>
        <div class="struk-total">
          <span>Total Bayar</span>
          <span class="val">Rp <?= number_format($transaksi->hitungTotal(), 0, ',', '.') ?></span>
        </div>
        <div class="poin-pill">✨ <?= $pelanggan->getPoin() ?> poin diperoleh &nbsp;·&nbsp; Transaksi ke-<?= Transaksi::getTotalTransaksi() ?></div>
      <?php else: ?>
        <div class="struk-empty">Struk akan muncul di sini setelah kamu mengisi form dan menekan tombol hitung.</div>
      <?php endif; ?>
    </div>

  </div><!-- end .bento-wrapper -->

</body>
</html>