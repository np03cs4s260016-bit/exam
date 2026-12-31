<?php
require __DIR__.'/connect.php';

$id = $_GET['id'];
$sql = "DELETE FROM Exam_pets WHERE petId=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header('Location:index.php');
exit;

?>