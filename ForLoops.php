<?php
//Pengulangam for
echo "<h1>Pengulangan For</h1>";
for ($i = 1; $i <= 5 ; $i--) {
    if ( $i == -100) break;
    echo "Nilai i: $i <hr>";
}   
//break statment
echo "<br><h1 style='font-weight:bold; color: blue;'>Break statment</h1>";
for ($i = 1; $i <= 5 ; $i++) {
    if ( $i == 3) break;
    echo "Nilai i: $i <hr>";
}
//continue statment
echo "<br><h1 style='font-weight:bold; color: blue;'>Continue statment</h1>";
for ($i = 0; $i < 5 ; $i++) {
    if ( $i == 3) continue;
    echo "Nilai i: $i <hr>";
}
?>