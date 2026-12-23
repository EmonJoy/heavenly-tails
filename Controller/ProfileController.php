<?php
session_start();
include_once __DIR__ . "/../Model/User.php";

if (!isset($_SESSION["user_mail"])) {
    header("Location: ../View/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "update_profile") {
        $old_email = $_SESSION["user_mail"];
        $fullname = trim($_POST["fullname"] ?? "");
        $new_email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $gender = $_POST["gender"] ?? "other";

        if ($fullname === "" || $new_email === "") {
            header("Location: ../View/edit_profile.php?err=empty");
            exit();
        }

        if ($new_email !== $old_email && getUserByEmail($conn, $new_email)) {
            header("Location: ../View/edit_profile.php?err=exists");
            exit();
        }

        $sql_runner = updateUserProfile($conn, $old_email, $fullname, $new_email, $phone, $gender);

        if ($sql_runner) {
            $_SESSION["user_mail"] = $new_email;
            header("Location: ../View/edit_profile.php?msg=updated");
            exit();
        } else {
            header("Location: ../View/edit_profile.php?err=failed");
            exit();
        }
    } elseif ($action === "change_password") {
        $email = $_SESSION["user_mail"];
        $current_password = $_POST["current_password"] ?? "";
        $new_password = $_POST["new_password"] ?? "";
        $confirm_password = $_POST["confirm_password"] ?? "";

        if ($current_password === "" || $new_password === "" || $confirm_password === "") {
            header("Location: ../View/change_password.php?err=empty");
            exit();
        }

        $user = getUserByEmail($conn, $email);
        if (!$user || $current_password !== $user["password"]) {
            header("Location: ../View/change_password.php?err=wrong_current");
            exit();
        }

        if ($new_password !== $confirm_password) {
            header("Location: ../View/change_password.php?err=mismatch");
            exit();
        }

        $sql_runner = updateUserPassword($conn, $email, $new_password);

        if ($sql_runner) {
            header("Location: ../View/change_password.php?msg=updated");
            exit();
        } else {
            header("Location: ../View/change_password.php?err=failed");
            exit();
        }
    }
}
?>
