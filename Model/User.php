<?php
include_once __DIR__ . "/db.php";

function getUserByEmail($conn, $email) {
    $email = mysqli_real_escape_string($conn, $email);
    $sql = "select * from general_users where email='$email'";
    $sql_runner = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($sql_runner);
}

function createUser($conn, $name, $email, $phone, $password, $gender) {
    $sql = "INSERT INTO general_users (fullname, email, phone, password, gender)
            VALUES ('$name', '$email', '$phone', '$password', '$gender')";
    return mysqli_query($conn, $sql);
}

function updateUserProfile($conn, $old_email, $fullname, $new_email, $phone, $gender) {
    $old_email = mysqli_real_escape_string($conn, $old_email);
    $fullname = mysqli_real_escape_string($conn, $fullname);
    $new_email = mysqli_real_escape_string($conn, $new_email);
    $phone = mysqli_real_escape_string($conn, $phone);
    $gender = mysqli_real_escape_string($conn, $gender);

    $sql = "UPDATE general_users
            SET fullname = '$fullname', email = '$new_email', phone = '$phone', gender = '$gender'
            WHERE email = '$old_email'";
    $updated = mysqli_query($conn, $sql);

    if ($updated && $new_email !== $old_email) {
        $syncPosts = "UPDATE rescue_requests SET user_email = '$new_email' WHERE user_email = '$old_email'";
        mysqli_query($conn, $syncPosts);
    }

    return $updated;
}

function updateUserPassword($conn, $email, $new_password) {
    $email = mysqli_real_escape_string($conn, $email);
    $new_password = mysqli_real_escape_string($conn, $new_password);
    $sql = "UPDATE general_users SET password = '$new_password' WHERE email = '$email'";
    return mysqli_query($conn, $sql);
}
?>
