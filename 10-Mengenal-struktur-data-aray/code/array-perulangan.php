<?php

$barang = ["Buku Tulis", "Penghapus", "Spidol"];

// perulangan foreach
foreach($barang as $isi){
    echo $isi."<br>";
}

echo "<hr>";

// perulangan while
$i = 0;
while($i < count($barang)){
    echo $barang[$i]."<br>";
    $i++;
}