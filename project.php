<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

if (!isset($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = [];
    $jam = date("H:i:s");
}

class User {
    private $nama;
    private $poinMember;

    public function __construct($nama) {
        $this->nama = $nama;
        $this->poinMember = 0;
    }

    public function getNama() {
        return $this->nama;
    }

    public function tambahPoin($total) {
        $poin = floor($total / 10000);
        $this->poinMember += $poin;
        return $poin;
    }
}

class Menu {
    protected $nama;
    protected $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getHarga() {
        return $this->harga;
    }
}

class Kopi extends Menu {
    private $ukuran;

    public function __construct($nama, $harga, $ukuran) {
        parent::__construct($nama, $harga);
        $this->ukuran = $ukuran;
    }

    public function getUkuran() {
        return $this->ukuran;
    }
}

class NonKopi extends Menu {
    private $rasa;

    public function __construct($nama, $harga, $rasa) {
        parent::__construct($nama, $harga);
        $this->rasa = $rasa;
    }

    public function getRasa() {
        return $this->rasa;
    }
}

class Voucher {
    private $kode;
    private $diskon;

    public function __construct($kode, $diskon) {
        $this->kode = $kode;
        $this->diskon = $diskon;
    }

    public function getDiskon() {
        return $this->diskon;
    }
}

class Pesanan {
    private $items = [];

    public function tambahPesanan($menu) {
        $this->items[] = $menu;
    }

    public function hitungTotal() {

        $total = 0;

        foreach ($this->items as $menu) {

            $harga = $menu->getHarga();

            if ($menu instanceof Kopi) {

                if ($menu->getUkuran() == "M") {
                    $harga += 5000;
                }

                if ($menu->getUkuran() == "L") {
                    $harga += 10000;
                }
            }

            $total += $harga;
        }

        return $total;
    }

    public function gunakanVoucher($voucher) {

        $total = $this->hitungTotal();

        return $total - ($total * $voucher->getDiskon() / 100);
    }
}

$struk = "";

if (isset($_POST['pesan'])) {

    $user = new User($_POST['nama']);

    if ($_POST['menu'] == "Americano") {
        $minuman = new Kopi("Americano", 20000, $_POST['ukuran']);
    }
    elseif ($_POST['menu'] == "Latte") {
        $minuman = new Kopi("Latte", 25000, $_POST['ukuran']);
    }
    else {
        $minuman = new NonKopi("Matcha", 22000, "Original");
    }

    $pesanan = new Pesanan();
    $pesanan->tambahPesanan($minuman);

    $total = $pesanan->hitungTotal();

    $voucherText = "-";

    if ($_POST['voucher'] == "fadlanganteng") {
        $voucher = new Voucher("fadlanganteng", 10);
        $total = $pesanan->gunakanVoucher($voucher);
        $voucherText = "fadlanganteng (10%)";
    }

    $poin = $user->tambahPoin($total);

    $_SESSION['riwayat'][] = [
        "nama" => $user->getNama(),
        "menu" => $minuman->getNama(),
        "total" => $total
    ];

    $struk = "
    <h2>Struk Pesanan</h2>

    <p><b>Nama :</b> {$user->getNama()}</p>

    <p><b>Menu :</b> {$minuman->getNama()}</p>

    <p><b>Voucher :</b> {$voucherText}</p>

    <p><b>Poin :</b> {$poin}</p>

    <hr>

    <h3>Total Bayar</h3>

    <h2>Rp ".number_format($total,0,',','.')."</h2>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>KOPINESIA</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f5f5f5;
    margin:0;
    padding:20px;
}

h1{
    text-align:center;
    color:#444;
    margin-bottom:20px;
}

.container{
    display:flex;
    gap:15px;
}

.left{
    width:35%;
}

.right{
    width:65%;
}

.card{
    background:white;
    padding:15px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-bottom:15px;
}

input, select{
    width:100%;
    padding:8px;
    margin-top:5px;
    margin-bottom:12px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
    background:#795548;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#6d4c41;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ddd;
    padding:8px;
    text-align:left;
}

th{
    background:#f0f0f0;
}

.struk-total{
    font-size:22px;
    color:#444;
    font-weight:bold;
}
</style>
</head>

<body>

<h1>KOPINESIA</h1>

<div class="container">

<div class="left">

<h2>Form Pemesanan</h2>

<form method="post">

<label>Nama Pelanggan</label>
<input type="text" name="nama" required>

<label>Menu</label>
<select name="menu">
    <option>Americano</option>
    <option>Latte</option>
    <option>Matcha</option>
</select>

<label>Ukuran</label>
<select name="ukuran">
    <option value="S">Small</option>
    <option value="M">Medium (+5000)</option>
    <option value="L">Large (+10000)</option>
</select>

<label>Voucher</label>
<input type="text" name="voucher" placeholder="DISKON10">

<button name="pesan">
Pesan Sekarang
</button>

</form>

</div>

<div class="right">

<div class="card">

<?php
echo $struk ?: "<h2>Struk Pesanan</h2><p>Belum ada transaksi.</p>";
?>

</div>

<div class="card">

<h2>Riwayat Transaksi</h2>

<table>

<tr>
    <th>Nama</th>
    <th>Menu</th>
    <th>Total</th>
</tr>

<?php

foreach($_SESSION['riwayat'] as $data){

echo "
<tr>
<td>{$data['nama']}</td>
<td>{$data['menu']}</td>
<td>Rp ".number_format($data['total'],0,',','.')."</td>
</tr>";
}

?>

</table>

</div>

</div>

</div>
</body>
</html>