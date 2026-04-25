<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM Patient");
?>

<!DOCTYPE html>
<html>
<head>
<title>Patients</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg, #c3dafe, #e0c3fc);
}

.container {
    background: white;
    margin: 50px auto;
    padding: 25px;
    border-radius: 12px;
    width: 90%;
    max-width: 900px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.button {
    padding: 10px 15px;
    background: #6a5acd;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

.button:hover {
    background: #5a4bb7;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #6a5acd;
    color: white;
    padding: 12px;
    text-align: left;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f5f5ff;
}
</style>
</head>

<body>

<div class="container">
    <div class="header">
        <h2>Patients</h2>
        <a href="dashboard.php" class="button">← Back</a>
    </div>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Blood Group</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $row['Patient_ID'] ?></td>
            <td><?= $row['Name'] ?></td>
            <td><?= $row['Age'] ?></td>
            <td><?= $row['Gender'] ?></td>
            <td><?= $row['Blood_Group'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>