<?php
require 'connect.php';


$id = $_GET['id'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $sql = "DELETE FROM pets WHERE pets_ID = ?";
    $stmt = pdo->prepare(sql);
    stmt->execute([id]);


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


<h1>Delete pets</h1>


<p>Are you sure you want to delete this pet?</p>


<form method="POST">
    <button type="submit">Yes, Delete</button>
</form>


<a href="index.php">Cancel</a>