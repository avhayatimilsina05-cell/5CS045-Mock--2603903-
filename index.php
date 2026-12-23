<?php
equire 'connect.php';


$sql = "SELECT * FROM exam_pets ORDER BY pet_ID";
$stmt = pdo->query(sql);
$pets = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html>
<head>
    <title>hello</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <h1>Pets</h1>


    <a href="add.php">Add New pets</a>


    <h2>Available pets</h2>


    <table border="1" cellpadding="10">
        <tr>
            <th>PET ID</th>
            <th>PET Name</th>
            <th>SPECIES</th>
    
        </tr>


        <?php foreach ($pets as $pet): ?>
        <tr>
            <td><?php echo ($pets['Pet_ID']); ?></td>
            <td><?php echo ($pets['Name']); ?></td>
            <td><?php echo ($pets['species']); ?></td>


            <td>
                <a href="edit.php?id=<?php echo $pets['pet_ID']; ?>">Edit</a>


                |


                <a href="delete.php?id=<?php echo $pets['pet_ID']; ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>


    </table>


</body>
</html>

