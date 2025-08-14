<?php
  require '../Database.php';
 
  if (isset($_POST['school_id'])) {
    $stmt = $db->conn->prepare("
    SELECT users.id AS mentor_id, users.fullname 
    FROM users 
    INNER JOIN schools ON users.school_id = schools.id 
    WHERE school_id = ?
  ");

  $stmt->execute([$_POST['school_id']]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
?>
