<?php
$a = ["Sophia" => "31", "Jacob" => "41", "William" => "39", "Ramesh" => "40"];
$x = $a;
asort($x);
echo "Ascending by value: ";
print_r($x);
$x = $a;
ksort($x);
echo "<br>Ascending by key: ";
print_r($x);
$x = $a;
arsort($x);
echo "<br>Descending by value: ";
print_r($x);
$x = $a;
krsort($x);
echo "<br>Descending by key: ";
print_r($x);
?>