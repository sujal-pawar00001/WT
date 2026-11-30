<?php
$t = [];
for ($i = 0; $i < 30; $i++) {
    $t[] = rand(20, 38);
}
$s = $t;
sort($s);
echo "Temperatures: " . implode(', ', $t) . "<br>";
echo "Average: " . round(array_sum($t) / 30, 2) . "&deg;C<br>";
echo "Five coolest: " . implode(', ', array_slice($s, 0, 5)) . "<br>";
echo "Five warmest: " . implode(', ', array_slice($s, -5));
?>