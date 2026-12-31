<?php

require __DIR__ . "/connect.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    try{
    $petName = $_POST['petName'];
    $species = $_POST['species'];

    $sql  = "INSERT INTO Exam_pets (petNames, species) VALUES(?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$petName,$species]);


    

    }catch (PDOException $e) {
    error_log($e->getMessage()); // the real error, kept private
    // exit('Something went wrong. Please try again.'); // a 
    
}

header('Location: index.php');
exit;


}

$sql = "SELECT * FROM Exam_pets";
$stmt = $pdo->query($sql);
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PET TABLE</title>

    <link rel="stylesheet" href="style.css">
</head>
<h1>Pet Table Management</h1>
<body>
    <form method = "POST">
  <label for="petName">petName:</label><br>
  <input type="text" id="petName" name="petName"><br>

  <label for="species">species:</label><br>
  <input type="text" id="species" name="species">

    <input type="submit">
  <!-- <button type="submit">submit</button> -->

</form>

<div class="cards">
    <?php foreach($pets as $pet): ?>

        <div class="card">
            <h3>petName: <?= htmlspecialchars($pet['petNames'])?></h3>
            <p>species: <?= htmlspecialchars($pet['species'])?></p>

            <a href="update.php?id=<?= $pet['petId'] ?>">Update</a>

            <a href="delete.php?id=<?= $pet['petId'] ?>"
            onclick="return confirm('Are you sure you want to delete this pets?')">
            Delete
            </a>

        </div>

    <?php endforeach; ?>
</div>
</body>
</html>
























