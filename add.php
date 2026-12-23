<?php
require 'connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $name = $_POST['petName'];
    


    $sql = "INSERT INTO pets (Name) VALUES (?, ?)";
    $stmt = pdo->prepare(sql);
    

    header("Location: index.php");
    exit;
}
?>


<html>
<head>
    <title>Edit pets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Add pets</h1>


<form method="POST">
    pets Name:
    <input type="text" name="petsName" required>


    <br><br>

    <br><br>


    <button type="submit">Add pets</button>
</form>
