<?php
// item.dat format: code|name|units|rate
if (!file_exists('item.dat')) {
    file_put_contents('item.dat', "101|Pen|5|10\n102|Book|2|50\n103|Pencil|10|5\n104|Eraser|3|8\n105|Scale|2|15\n");
}
$total = 0;
echo "<table border=1>";
echo "<tr><th>Code</th><th>Item</th><th>Units</th><th>Rate</th><th>Amount</th></tr>";
foreach (file('item.dat', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    [$c, $n, $u, $r] = explode('|', $line);
    $amt = $u * $r;
    $total += $amt;
    echo "<tr><td>$c</td><td>" . htmlspecialchars($n) . "</td><td>$u</td><td>$r</td><td>$amt</td></tr>";
}
echo "<tr><th colspan=4>Total</th><th>$total</th></tr>";
echo "</table>";
?>