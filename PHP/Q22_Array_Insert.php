<?php
$a = [10, 20, 30, 40, 50];
array_splice($a, 2, 0, [25]);
echo "Array after insertion: ";
print_r($a);
?>