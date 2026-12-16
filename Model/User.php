<?php
include_once __DIR__ . "/db.php";

function getUserByEmail($conn, $email) {
    $sql = "select * from general_users where email='$email'";
    $sql_runner = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($sql_runner);
}

function createUser($conn, $name, $email, $phone, $password, $gender) {
    $sql = "INSERT INTO general_users (fullname, email, phone, password, gender)
            VALUES ('$name', '$email', '$phone', '$password', '$gender')";
    return mysqli_query($conn, $sql);
}
?>
