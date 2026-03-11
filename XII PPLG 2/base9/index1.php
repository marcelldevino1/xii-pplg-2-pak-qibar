<?php

function cek_data($data){
    if(isset($_GET[$data]) && $_GET[$data] !== ""){
        return $_GET[$data];
    }else{
        return null;
    }
}
?>

<html>
<head>
    <title>Document</title> 
</head>
<body>
    <h1>Angka 1 = </h1>
    <h1>Angka 2 = </h1>
    <h1>Hasil = </h1>
    
    <form action="" method="get">
        <label>Angka 1</label>
        <input type="number" name="angka1">
        <br>
        <label>Angka 2</label>
        <input type="number" name="angka2">
        <br>
        <input type="submit" value="tambah">
</body>
</html>