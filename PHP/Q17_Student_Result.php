<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      Student: <input name="student"><br>
      Subjects (comma separated): <input name="subjects" placeholder="English,Maths,Science,Java,PHP"><br>
      Marks (comma separated): <input name="marks" placeholder="70,80,75,90,85">
      <button>Result</button>
    </form>
    <?php
    if (isset($_POST['marks'], $_POST['subjects'])) {
        $sub = explode(',', $_POST['subjects']);
        $marks = array_map('intval', explode(',', $_POST['marks']));
        $total = array_sum($marks);
        $per = $total / 5;
        $grade = $per >= 75 ? 'A' : ($per >= 60 ? 'B' : ($per >= 40 ? 'C' : 'Fail'));
        echo "<h3>Result for " . htmlspecialchars($_POST['student']) . "</h3>";
        echo "<table border=1>";
        echo "<tr><th>Sr</th><th>Subject</th><th>Marks</th></tr>";
        for ($i = 0; $i < 5; $i++) {
            echo "<tr><td>" . ($i + 1) . "</td><td>" . htmlspecialchars($sub[$i] ?? 'Subject') . "</td><td>" . ($marks[$i] ?? 0) . "</td></tr>";
        }
        echo "<tr><td colspan=2>Total / Percentage / Grade</td><td>$total / $per% / $grade</td></tr>";
        echo "</table>";
    }
    ?>
  </body>
</html>