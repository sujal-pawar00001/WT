<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      <input name="str">
      <button>Submit</button>
    </form>
    <?php
    function lengthOwn($s) {
        $n = 0;
        while (isset($s[$n])) {
            $n++;
        }
        return $n;
    }
    function vowels($s) {
        $c = 0;
        for ($i = 0; $i < strlen($s); $i++) {
            if (strpos('aeiou', strtolower($s[$i])) !== false) {
                $c++;
            }
        }
        return $c;
    }
    if (isset($_POST['str'])) {
        $s = $_POST['str'];
        echo "Length: " . lengthOwn($s) . "<br>";
        echo "Vowels: " . vowels($s) . "<br>";
        echo "Title: " . ucwords(strtolower($s)) . "<br>";
        echo "Padding: " . str_pad($s, strlen($s) + 2, '*', STR_PAD_BOTH) . "<br>";
        echo "Trim: " . ltrim($s) . "<br>";
        echo "Reverse: " . strrev($s);
    }
    ?>
  </body>
</html>