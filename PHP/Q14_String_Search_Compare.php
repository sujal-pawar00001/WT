<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      Large string <input name="big"><br>
      Small string <input name="small"><br>
      N <input name="n" type="number" value="3">
      <button>Check</button>
    </form>
    <?php
    if (isset($_POST['big'], $_POST['small'])) {
        $b = $_POST['big'];
        $s = $_POST['small'];
        $p = strpos($b, $s);
        echo "Starts with small string: " . (strpos($b, $s) === 0 ? 'Yes' : 'No') . "<br>";
        echo "Position: " . ($p === false ? 'Not found' : $p) . "<br>";
        echo "First N compare: " . (strncasecmp($b, $s, (int) $_POST['n']) == 0 ? 'Equal' : 'Not equal');
    }
    ?>
  </body>
</html>