<?php
// Tables: Event(eno,title,date), Committee(cno,name,head,from_time,to_time,status), Event_Committee(eno,cno).
if (isset($_POST['title'])) {
    $pdo = new PDO('mysql:host=localhost;dbname=college;charset=utf8mb4', 'root', '');
    $q = $pdo->prepare("UPDATE Committee c
        JOIN Event_Committee ec ON c.cno = ec.cno
        JOIN Event e ON e.eno = ec.eno
        SET c.status = 'working'
        WHERE e.title = ?");
    $q->execute([$_POST['title']]);
    echo "Updated rows: " . $q->rowCount();
}
?>
<form method="post">
  Event title <input name="title">
  <button>Update status</button>
</form>