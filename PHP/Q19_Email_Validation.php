<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      Email <input name="email">
      <button>Check</button>
    </form>
    <?php
    if (isset($_POST['email'])) {
        $e = $_POST['email'];
        $p = explode('@', $e);
        $valid = count($p) == 2
            && preg_match('/^[A-Za-z][A-Za-z0-9.]*$/', $p[0])
            && substr_count($p[0], '.') <= 1
            && substr_count($p[1], '.') >= 1
            && substr_count($p[1], '.') <= 2
            && filter_var($e, FILTER_VALIDATE_EMAIL);
        echo $valid ? 'Valid email' : 'Invalid email';
    }
    ?>
  </body>
</html>