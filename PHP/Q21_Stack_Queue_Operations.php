<?php
session_start();
$_SESSION['stack'] ??= [];
$_SESSION['queue'] ??= [];
if (isset($_POST['op'])) {
    $v = $_POST['value'] ?? '';
    switch ($_POST['op']) {
        case 'push':
            array_push($_SESSION['stack'], $v);
            break;
        case 'pop':
            array_pop($_SESSION['stack']);
            break;
        case 'enqueue':
            array_push($_SESSION['queue'], $v);
            break;
        case 'dequeue':
            array_shift($_SESSION['queue']);
            break;
    }
}
?>
<form method="post">
  <input name="value">
  <button name="op" value="push">Stack Insert</button>
  <button name="op" value="pop">Stack Delete</button>
  <button name="op" value="enqueue">Queue Insert</button>
  <button name="op" value="dequeue">Queue Delete</button>
</form>
Stack: <?php print_r($_SESSION['stack']); ?>
<br>
Queue: <?php print_r($_SESSION['queue']); ?>