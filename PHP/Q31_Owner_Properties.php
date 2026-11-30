<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      Owner name <input name="owner">
      <button>Show properties</button>
    </form>
    <?php
    // Tables: Owner(owner_id,oname,address,phone), Property(pno,description,area,owner_id).
    if (isset($_POST['owner'])) {
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=college;charset=utf8mb4', 'root', '');
            $q = $pdo->prepare("SELECT p.pno, p.description, p.area
                                FROM Property p
                                JOIN Owner o ON p.owner_id = o.owner_id
                                WHERE o.oname = ?");
            $q->execute([$_POST['owner']]);
            echo "<table border=1>";
            echo "<tr><th>Property No</th><th>Description</th><th>Area</th></tr>";
            foreach ($q as $r) {
                echo "<tr><td>{$r['pno']}</td><td>" . htmlspecialchars($r['description']) . "</td><td>{$r['area']}</td></tr>";
            }
            echo "</table>";
        } catch (PDOException $e) {
            echo "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
    ?>
  </body>
</html>