<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM Doctor");
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctors</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg, #c3dafe, #e0c3fc);
}

.container {
    background: white;
    margin: 60px auto;
    padding: 30px;
    border-radius: 14px;
    width: 90%;
    max-width: 950px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.button {
    padding: 10px 16px;
    background: #6a5acd;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
}

.button:hover {
    background: #5a4bb7;
}

/* TABLE FIX */
table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

th, td {
    text-align: center;
    padding: 14px;
}

th {
    background: #6a5acd;
    color: white;
    font-weight: bold;
}

td {
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f3f3ff;
}

/* Column width control */
th:nth-child(1), td:nth-child(1) { width: 10%; }
th:nth-child(2), td:nth-child(2) { width: 30%; }
th:nth-child(3), td:nth-child(3) { width: 30%; }
th:nth-child(4), td:nth-child(4) { width: 30%; }
</style>
</head>

<body>

<div class="container">
    <div class="header">
        <h2>Doctors</h2>
        <a href="dashboard.php" class="button">← Back</a>
    </div>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Specialization</th><th>Schedule</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $row['Doctor_ID'] ?></td>
            <td><?= $row['Name'] ?></td>
            <td><?= $row['Specialization'] ?></td>
            <td><?= $row['Schedule'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>