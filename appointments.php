<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "
SELECT a.Appointment_ID, p.Name AS Patient, d.Name AS Doctor, a.Date, a.Time
FROM Appointment a
JOIN Patient p ON a.Patient_ID = p.Patient_ID
JOIN Doctor d ON a.Doctor_ID = d.Doctor_ID
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Appointments</title>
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
    max-width: 1000px;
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
}

td {
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f3f3ff;
}

/* Column widths */
th:nth-child(1), td:nth-child(1) { width: 10%; }
th:nth-child(2), td:nth-child(2) { width: 22%; }
th:nth-child(3), td:nth-child(3) { width: 22%; }
th:nth-child(4), td:nth-child(4) { width: 23%; }
th:nth-child(5), td:nth-child(5) { width: 23%; }
</style>
</head>

<body>

<div class="container">
    <div class="header">
        <h2>Appointments</h2>
        <a href="dashboard.php" class="button">← Back</a>
    </div>

    <table>
        <tr>
            <th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $row['Appointment_ID'] ?></td>
            <td><?= $row['Patient'] ?></td>
            <td><?= $row['Doctor'] ?></td>
            <td><?= $row['Date'] ?></td>
            <td><?= $row['Time'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>