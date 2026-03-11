<?php 

function angka1(){
    echo 17; // echo berfungsi untuk menampilkan
}
function angka2(){
    return 17; // return berfungsi untuk memberikan nilai
}   
function angka3( $data ){
    echo "<br>"; //
    echo "data ku = ", $data;
}

$umur = 17;
if (angka2() >= 17){
    echo "Dapat KTP";
}else{
    echo "Ga Dapat KTP";
}

angka3("to cool");
?>