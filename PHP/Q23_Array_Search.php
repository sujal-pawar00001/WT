<?php
$a = ['Apple', 'Banana', 'Mango', 'Orange', 'Banana'];
$v = 'Banana';
echo "Array: ";
print_r($a);
echo "<br>Matching indexes: ";
print_r(array_keys($a, $v));
?>