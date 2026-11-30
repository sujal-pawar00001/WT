<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      Competition name <input name="competition">
      <button>Search</button>
    </form>
    <?php
    // Tables: Student(stud_id,name,class), Competition(c_no,c_name,type), Student_Competition(stud_id,c_no,rank,year).
    if (isset($_POST['competition'])) {
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=college;charset=utf8mb4', 'root', '');
            $sql = "SELECT s.stud_id, s.name, s.class, sc.rank, sc.year
                    FROM Student s
                    JOIN Student_Competition sc ON s.stud_id = sc.stud_id
                    JOIN Competition c ON c.c_no = sc.c_no
                    WHERE c.c_name = ? AND sc.rank = 1";
            $q = $pdo->prepare($sql);
            $q->execute([$_POST['competition']]);
            echo "<table border=1>";
            echo "<tr><th>ID</th><th>Name</th><th>Class</th><th>Rank</th><th>Year</th></tr>";
            foreach ($q as $r) {
                echo "<tr><td>{$r['stud_id']}</td><td>" . htmlspecialchars($r['name']) . "</td><td>{$r['class']}</td><td>{$r['rank']}</td><td>{$r['year']}</td></tr>";
            }
            echo "</table>";
        } catch (PDOException $e) {
            echo "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
    ?>
  </body>
</html>