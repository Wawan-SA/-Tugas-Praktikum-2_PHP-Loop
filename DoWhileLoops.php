<?php
//DoWhileLoop
echo "<br><h1>DoWhileLoop</h1>";
$a = 1.21;

do {
    echo "Jam: $a <hr>";
    $a++;
}while ($a <= 5);
//Break statment
echo "<br><h1 style='font-weight:bold; color: blue;'>Break statment</h1>";
$a = 1;
do {
    if ($a == 3) break;
    echo "Jam: $a <hr>";
    $a++;
} while ($a < 5);
//continue statment
echo "<br><h1 style='font-weight:bold; color: blue;'>Continue statment</h1>";
$a = 0;
do {
    $a++;
    if ($a == 3) continue;
    echo "Jam: $a <hr>";
} while ($a < 5);
//Alternative Syntax
echo "<br><h1 style='font-weight:bold; color: blue;'>Alternative Syntax</h1>";
$i = 1; 
do {
    echo "Jam: $i <hr>";
    $i++;
} while ($i <= 5);
//Step 10
echo "<br><h1 style='font-weight:bold; color: blue;'>Step 10
</h1>";
$i = 0; 
do {
    $i+=10;
    echo "Jam: $i <hr>";
} while ($i < 100);
?>