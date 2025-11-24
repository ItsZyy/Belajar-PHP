<?php

// membuat array
$hewan = [
    "megalodon",
    "katak",
    "dinoasaurus"
];

// menghapus katak dari array
unset($hewan[1]);

echo $hewan[0]."<br>";
echo $hewan[1]."<br>";
echo $hewan[2]."<br>";

echo "<hr>";

echo "<pre>";
print_r($hewan);
echo "</pre>";