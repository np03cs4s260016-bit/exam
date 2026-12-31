<?php
require __DIR__.'/connect.php';

$id = $_GET['id'];
$sql = "SELECT * FROM Exam_pets WHERE petId = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$pets = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pets) {
    exit("Pet not found");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $petName = $_POST['petName'];
    $species = $_POST['species'];

    $sql = "UPDATE Exam_pets 
            SET petNames = ?, species = ? 
            WHERE petId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$petName, $species, $id]);

    header('Location: index.php');
    exit;
}
?>


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<h1>Update Table</h1>
<body>
    <form method = "POST">
  <label for="petName">First name:</label><br>
  <input type="text" id="petName" name="petName"
   value = "<?= htmlspecialchars($pets['petNames']) ?>" required><br>



  <label for="species">Last name:</label><br>
  <input type="text" id="species" name="species"
  value ="<?= htmlspecialchars($pets['species']) ?>" required><br>

  <button type="submit">Update</button>

</form>

</body>
</html>