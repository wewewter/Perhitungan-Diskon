<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container mb-3">
        <h1>Apk hitung diskon</h1>
        <form action="" method="post" class="fs-2">
            <label for="harga">Masukkan harga barang</label>
            <input type="number" name="harga" id="harga" class="form-control" type="text" placeholder="masukkan harga barang">
            <label for="diskon">Masukkan diskon</label>
            <input type="number" name="diskon" id="diskon" class="form-control mb-3" type="text" placeholder="masukkan diskon">
            <button type="submit" class="btn btn-primary">Hitung</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $harga = floatval ($_POST["harga"]);
    $diskon = floatval ($_POST["diskon"]);
    if($harga <= 0 ) {
        echo "<div class='alert alert'><p><b>Harga tidak boleh kosong</p></b></div>";
    }elseif($diskon < 0 || $diskon > 100){
        echo "<div class='alert alert'><p><b>Diskon harus antara 0-100</p></b></div>";
    }else{
        $ndiskon = $harga * ($diskon/100);
        $total = $harga - $ndiskon;
        echo "<div class = 'alert alert-succes'>";
        echo "<p><b>Harga barang Rp ". number_format($harga, 2,',','.')."</b></p>";
        echo "<p><b>Presentasi diskon : $diskon% </b></p>";
        echo "<p><b>Nilai diskon Rp ". number_format($ndiskon, 2,',','.')."</b></p>";
        echo "<p><b>Total Rp". number_format($total,2,',','.')."</b></p>";
        echo "</div>";
    }
}