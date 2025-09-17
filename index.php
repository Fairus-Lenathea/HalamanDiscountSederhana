<?php
$potongan="";
$hargaAkhir="";

if($_SERVER['REQUEST_METHOD']=='POST'){
    $hargaAwal=$_POST['harga'];
    $persenDisk=$_POST['diskon'];

    if($hargaAwal!="" && is_numeric($hargaAwal) && $persenDisk!="" && is_numeric($persenDisk)){
        $potongan=($hargaAwal*$persenDisk)/100; 
        $hargaAkhir=$hargaAwal-$potongan;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Kalkulator Diskon Sederhana</title>
</head>
<body>
<div class="kotak">
<h2>Kalkulator Diskon</h2>
<form method="post">
<label>Harga Awal (Rp)</label>
<input type="number" name="harga" min="0" step="1" required>
<label>Persentase Diskon (%)</label>
<input type="number" name="diskon" min="0" max="100" step="0.01" required>
<button type="submit" name="hitung">Hitung</button>
</form>
<?php if($potongan!==""){ ?>
<div class="hasil">
Potongan Harga: <strong>Rp <?= number_format($potongan,0,',','.') ?></strong><br>
Harga Akhir: <strong>Rp <?= number_format($hargaAkhir,0,',','.') ?></strong>
</div>
<?php } ?>
</div>
</body>
</html>