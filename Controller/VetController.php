<?php
session_start();
include_once __DIR__ . "/../Model/Veterinarian.php";

if (isset($_GET["action"]) && $_GET["action"] === "vet_logout") {
    session_unset();
    session_destroy();
    header("Location: ../View/vet_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "vet_login") {
        $email = $_POST["email"] ?? "";
        $license = $_POST["license"] ?? "";
        $password = $_POST["password"] ?? "";

        $vet = getVetByEmail($conn, $email);

        if ($vet && $email === $vet["email"] && $password === $vet["password"] && $license === $vet["license_number"]) {
            $_SESSION["user_license"] = $license;
            header("Location: ../View/vet_awareness.php");
            exit();
        } else {
            echo "password wrong";
        }
    } elseif ($action === "vet_signup") {
        $name = $_POST["fullname"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $license = $_POST["license"];
        $specialization = $_POST["specialization"];
        $clinic_name = $_POST["clinic"];
        $password = $_POST["password"];
        $gender = $_POST["gender"];

        $sql_runner = createVet($conn, $name, $email, $phone, $license, $specialization, $clinic_name, $password, $gender);

        if ($sql_runner) {
            echo "Vet Signup Successful!";
        } else {
            echo "Signup Failed: " . mysqli_error($conn);
        }
    }
}
?>
