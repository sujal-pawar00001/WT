<?php
$a = ['A' => 11, 'B' => 22, 'C' => 33, 'D' => 44];
$b = ['C' => 33, 'D' => 40, 'F' => 66];
echo "Chunks: ";
print_r(array_chunk($a, 2, true));
$x = $a;
asort($x);
echo "<br>Sorted values: ";
print_r($x);
echo "<br>Odd: ";
print_r(array_filter($a, fn($v) => $v % 2));
echo "<br>Merge: ";
print_r(array_merge($a, $b));
echo "<br>Intersection: ";
print_r(array_intersect_assoc($a, $b));
echo "<br>Union: ";
print_r($a + $b);
echo "<br>Difference: ";
print_r(array_diff_assoc($a, $b));
?>