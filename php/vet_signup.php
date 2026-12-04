<?php
include_once "db.php";

$name = $_POST["fullname"];
$email = $_POST["email"];
$phone = $_POST["phone"];
$license = $_POST["license"];
$specialization = $_POST["specialization"];
$clinic_name = $_POST["clinic"];
$password = $_POST["password"];
$gender = $_POST["gender"];

$sql = "INSERT INTO vet_users
(fullname, email, phone, license_number, specialization, clinic_name, password, gender)
VALUES
('$name', '$email', '$phone', '$license', '$specialization', '$clinic_name', '$password', '$gender')";

$sql_runner = mysqli_query($conn, $sql);

if ($sql_runner) {
    echo "Vet Signup Successful!";
} else {
    echo "Signup Failed: " . mysqli_error($conn);
}






?>
