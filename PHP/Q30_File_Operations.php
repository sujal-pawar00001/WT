<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      Filename <input name="filename"><br>
      <button name="op" value="type">File type</button>
      <button name="op" value="access">Last access</button>
      <button name="op" value="size">File size</button>
      <button name="op" value="delete">Delete</button>
    </form>
    <?php
    if (isset($_POST['filename'], $_POST['op'])) {
        $f = $_POST['filename'];
        if (!is_file($f)) {
            echo "File not found";
        } else {
            switch ($_POST['op']) {
                case 'type':
                    echo "Type: " . mime_content_type($f);
                    break;
                case 'access':
                    echo "Last access: " . date('d-m-Y H:i:s', fileatime($f));
                    break;
                case 'size':
                    echo "Size: " . filesize($f) . " bytes";
                    break;
                case 'delete':
                    echo is_writable($f) && unlink($f) ? "File deleted" : "Unable to delete";
                    break;
            }
        }
    }
    ?>
  </body>
</html>