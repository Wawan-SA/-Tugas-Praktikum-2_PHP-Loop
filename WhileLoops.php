<?php
//Perulangan while 
$a = 1;
while ($a < 5){
    echo $a;
$a++;}
//break
echo "<br><p style='font-weight:bold; color: blue;'>Break statment</p>";
$a =1;
while($a < 5){
    if ($a == 3) break;
    echo  $a;
    $a++;
}
//continue statment
echo "<br><p style='font-weight:bold; color: blue;'>Continue statment</p>";
$a = 0; 
while($a < 5){
    $a++;
    if ($a == 3) continue;
    echo  $a;
}

//Alternative Syntax
echo "<br><p style='font-weight:bold; color: blue;'>Alternative Syntax</p>";
$i = 1;
while ($i <= 5):
    echo $i;
    echo "<br><hr>";
    $i++;
endwhile;
?>  