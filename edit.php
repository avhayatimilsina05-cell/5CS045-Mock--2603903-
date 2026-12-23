<?php
require 'connect.php';


$id = $_GET['id'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $name = $_POST['petName'];
    


    $sql = "UPDATE pets SET Name = ?,  = ? WHERE pets_ID = ?";
    $stmt = pdo->prepare(sql);
    

    header("Location: index.php");
    exit;
}


$sql = "SELECT * FROM pets WHERE pets_ID = ?";
$stmt = pdo->prepare(sql);
stmt->execute([id]);
$pets = $stmt->fetch();
?>
<html>
<head>
    <title>Edit pets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Edit pets</h1>


<form method="POST">


    pets Name:
    <input type="text" name="petsName"
    value="<?php echo htmlspecialchars($pets['Name']); ?>" required>


    <br><br>
    <br><br>


    <button type="submit">Update pets</button>


</form>