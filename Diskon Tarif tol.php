<?php 
$harga = 0;
$diskon = 0;
$ndiskon = 0;
$total = 0;
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $harga = floatval($_POST['harga']);
    $diskon = floatval($_POST['diskon']);
    }if($harga < 0 ){
        echo "<script>alert('Harga barang Tidak boleh kosong atau Kurang dari 0')</script>";
    }elseif($diskon < 0 || $diskon > 100){
        echo "<script>alert('Diskon tidak boleh lebih kecil dari 0 dan tidak boleh lebih dari 100')</script>";
    }else{
    $ndiskon = $harga * ($diskon/100);
    $total = $harga - $ndiskon;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diskon Tarif Tol</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="bg-slate-100 m-auto w-max p-5 rounded-xl mt-5">
        <h1 class="font-bold text-2xl">Aplikasi Perhitungan Diskon Tarif Tol</h1>
        <br>
        <div class="flex flex-row space-x-2">
            <form action="" method="post" class="flex flex-col space-y-3 font-bold">
                <label for="harga">Harga Tarif Tol</label>
                <input type="number" name="harga" id="harga" placeholder="Masukkan Harga Tarif Tol" class="rounded-md">
                <label for="diskon">Diskon Tarif Tol</label>
                <input type="number" name="diskon" id="diskon" placeholder="Masukkan Diskon Tarif Tol" class="rounded-md">
                <button class="btn btn-primary" type="submit">Hitung</button>
            </form>
            <div>
                <p><b>Harga Barang:</b><br> Rp " <?= number_format($harga, 2, ',', '.') ?> "</p>
                <p><b>Persentase Diskon:</b><br> <?= $diskon ?>% </p>
                <p><b>Nilai Diskon:</b><br> Rp " <?= number_format($ndiskon, 2, ',', '.') ?> "</p>
                <p><b>Total Harga Setelah Diskon:</b><br> Rp " <?= number_format($total, 2, ',', '.') ?> "</p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</body>
</html>
