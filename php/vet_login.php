<?php
    session_start();
    include_once "db.php";

    $email = $_POST["email"] ?? "";
    $license = $_POST["license"] ?? "";
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare($conn, "SELECT email, license_number, password FROM vet_users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $sql_email, $sql_license, $sql_pass);

    if (mysqli_stmt_fetch($stmt) && $email === $sql_email && $password === $sql_pass && $license === $sql_license) {
        $_SESSION["user_license"] = $license;
        header("Location: ../vet_awareness.html");
        exit();
    } else {
        echo "password wrong";
    }

    mysqli_stmt_close($stmt);
?>
