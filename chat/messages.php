<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$sql = "SELECT message, response FROM messages WHERE user_id=? ORDER BY created_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
