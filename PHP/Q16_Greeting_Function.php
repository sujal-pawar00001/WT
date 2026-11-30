<!DOCTYPE html>
<html>
  <body>
    <form method="post">
      <input name="student" placeholder="Student name">
      <input name="college" placeholder="College">
      <input name="greeting" placeholder="Greeting">
      <button>Submit</button>
    </form>
    <?php
    function greet($student = 'Student', $college = 'your college', $message = 'Welcome') {
        return "$message $student from $college!";
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo greet(
            $_POST['student'] ?: 'Student',
            $_POST['college'] ?: 'your college',
            $_POST['greeting'] ?: 'Welcome'
        );
    }
    ?>
  </body>
</html>