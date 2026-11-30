<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      <input name="str">
      <select name="sep">
        <option>#</option>
        <option>|</option>
        <option>%</option>
      </select>
      <button>Submit</button>
    </form>
    <?php
    if (isset($_POST['str'], $_POST['sep'])) {
        $s = $_POST['str'];
        $sep = $_POST['sep'];
        print_r(explode($sep, $s));
        echo "<br>Replace: " . str_replace($sep, '-', $s);
        echo "<br>Last part: " . strrchr($s, $sep);
    }
    ?>
  </body>
</html>