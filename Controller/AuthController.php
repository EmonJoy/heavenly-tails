<?php
session_start();
include_once __DIR__ . "/../Model/User.php";

if (isset($_GET["action"]) && $_GET["action"] === "logout") {
    session_unset();
    session_destroy();
    header("Location: ../View/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "login") {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $row = getUserByEmail($conn, $email);
        $sql_pass = $row['password'] ?? "";
        $sql_email = $row['email'] ?? "";

        if ($email == $sql_email && $password == $sql_pass) {
            unset($_SESSION["user_license"]);
            $_SESSION["user_mail"] = $email;
            header("Location: ../View/dashboard.php");
            exit();
        } else {
            echo "password wrong";
        }
    } elseif ($action === "signup") {
        $name = $_POST['fullname'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $password = $_POST['password'];
        $gender = $_POST['gender'];

        $sql_runner = createUser($conn, $name, $email, $phone, $password, $gender);
        if ($sql_runner) {
            echo "Signup Successful!";
        } else {
            echo "Signup Failed: " . mysqli_error($conn);
        }
    }
}
?>
