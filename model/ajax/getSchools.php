<?php
require '../Database.php';

if (isset($_POST['lga_id'])) {
    $stmt = $db->conn->prepare("SELECT * FROM schools WHERE lga_id = ?");
    $stmt->execute([$_POST['lga_id']]);
    echo ucwords(json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)));
}