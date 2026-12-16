<?php
include_once __DIR__ . "/db.php";

function getVetByEmail($conn, $email) {
    $stmt = mysqli_prepare($conn, "SELECT email, license_number, password FROM vet_users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $sql_email, $sql_license, $sql_pass);

    $vet = null;
    if (mysqli_stmt_fetch($stmt)) {
        $vet = [
            "email" => $sql_email,
            "license_number" => $sql_license,
            "password" => $sql_pass
        ];
    }

    mysqli_stmt_close($stmt);
    return $vet;
}

function createVet($conn, $name, $email, $phone, $license, $specialization, $clinic_name, $password, $gender) {
    $sql = "INSERT INTO vet_users
    (fullname, email, phone, license_number, specialization, clinic_name, password, gender)
    VALUES
    ('$name', '$email', '$phone', '$license', '$specialization', '$clinic_name', '$password', '$gender')";

    return mysqli_query($conn, $sql);
}
?>
