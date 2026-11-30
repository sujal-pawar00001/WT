<?php
$file = 'sample.txt';
if (!file_exists($file)) {
    file_put_contents($file, 'This is a sample file.');
}
echo "File contents:<br>" . nl2br(htmlspecialchars(file_get_contents($file)));
echo "<br>File size: " . filesize($file) . " bytes";
?>