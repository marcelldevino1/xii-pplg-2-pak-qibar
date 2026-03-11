<?php
// super global variabel

// buat KKM 78 keatas lulus

// jadi tampilannya
// nama
// lulus/tidak lulus nilainya = xx
function cek_data($data){
    if(isset($_GET[$data]) == true){
        return $_GET[$data];
    }else{
        return "nodata";
    }
}

$kkm = 78;
$nilai = cek_data('nilai');

$hasil = "";
if ($nilai !== "nodata") {
    $hasil = ($nilai >= $kkm) ? "LULUS" : "TIDAK LULUS";
}

?>
<html>
    <head>
        <title>Cek Nilai USK</title>
    </head>
    <body>
        <h1><?php echo cek_data('nama'); ?></h1>
        <h1><?php echo cek_data('nilai'); ?></h1>
        <h1><?php echo $hasil; ?></h1>
        <hr>
        <form action="" method="get">
            <label>Nama</label>
            <input type="text" name="nama">
            <br>
            <label>Nilai</label>
            <input type="number" name="nilai">
            <br>
            <input type="submit" value="Cek Nilai">
        </form>
    </body>
</html>