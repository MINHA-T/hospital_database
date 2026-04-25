<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #c3dafe, #e0c3fc);
            min-height: 100vh;
        }

        .container {
            background: white;
            margin: 60px auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .menu a {
            display: block;
            padding: 15px;
            background: #6a5acd;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 18px;
            transition: 0.3s;
        }

        .menu a:hover {
            background: #5a4bb7;
            transform: translateY(-2px);
        }

        .logout {
            background: #ff4d6d !important;
        }

        .logout:hover {
            background: #e63950 !important;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Dashboard</h2>

    <div class="menu">
        <a href="patients.php">Patients</a>
        <a href="doctors.php">Doctors</a>
        <a href="appointments.php">Appointments</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

</body>
</html>