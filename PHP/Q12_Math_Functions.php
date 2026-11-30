<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      First number: <input name="a" type="number"><br>
      Second number: <input name="b" type="number">
      <button>Calculate</button>
    </form>
    <?php
    function modNum($a, $b) {
        return $b == 0 ? "Cannot divide by zero" : $a % $b;
    }
    function powerNum($a, $b) {
        return pow($a, $b);
    }
    function sumN($n) {
        return $n * ($n + 1) / 2;
    }
    function fact($n) {
        $f = 1;
        for ($i = 1; $i <= $n; $i++) {
            $f *= $i;
        }
        return $f;
    }
    if (isset($_POST['a'], $_POST['b'])) {
        $a = (int) $_POST['a'];
        $b = (int) $_POST['b'];
        echo "Mod: " . modNum($a, $b) . "<br>";
        echo "Power: " . powerNum($a, $b) . "<br>";
        echo "Sum: " . sumN($a) . "<br>";
        echo "Factorial: " . fact($b);
    }
    ?>
  </body>
</html>