<?php
include 'db.php'; //disertakan
?>
<html>
    <head>
        <title>Guru Kesayangan</title>
    </head>
    <body>
        <h1>Daftar Guruku tersayang</h1>
        <a href="tambah_guru.php" Tambah></a>
        <?php
        foreach($data as $x){
            echo $x['no'];
            echo $x['mata_pelajaran'];
            echo $x['nama'];
            echo $x['hari'];
        }
        ?>
</body>
</html>