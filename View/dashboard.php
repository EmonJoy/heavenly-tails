<?php
session_start();

if(!isset($_SESSION["user_mail"])){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

    <table align="center" cellpadding="10">
        <td><a href="home.php">Home</a></td>
        <td><a href="req_submit.php">Submit a rescue request</a></td>
        <td><a href="vet_awareness.php">Vet Care</a></td>
        <td><a href="account_manage.php">Profile</a></td>
        <td><a href="../Controller/AuthController.php?action=logout">Logout</a></td>
    </table>

    <center>
        <h1>Animal Reports</h1>
    </center>

</body>
</html>
