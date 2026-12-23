<?php
include_once __DIR__ . "/db.php";

function createRescueRequest($conn, $user_email, $animal_type, $description, $photo, $share_phone = 0) {
    $user_email = mysqli_real_escape_string($conn, $user_email);
    $animal_type = mysqli_real_escape_string($conn, $animal_type);
    $description = mysqli_real_escape_string($conn, $description);
    $photo = mysqli_real_escape_string($conn, $photo);
    $share_phone = (int)$share_phone;

    $sql = "INSERT INTO rescue_requests (user_email, animal_type, description, photo, share_phone)
            VALUES ('$user_email', '$animal_type', '$description', '$photo', $share_phone)";
    return mysqli_query($conn, $sql);
}

function getAllRescueRequests($conn) {
    $sql = "SELECT rescue_requests.*, general_users.fullname, general_users.phone
            FROM rescue_requests
            LEFT JOIN general_users ON rescue_requests.user_email = general_users.email
            ORDER BY rescue_requests.created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $requests = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $requests[] = $row;
        }
    }
    return $requests;
}

function getRescueRequestsByUser($conn, $user_email) {
    $user_email = mysqli_real_escape_string($conn, $user_email);
    $sql = "SELECT * FROM rescue_requests
            WHERE user_email = '$user_email'
            ORDER BY created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $requests = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $requests[] = $row;
        }
    }
    return $requests;
}

function getRescueRequestById($conn, $id, $user_email) {
    $id = (int)$id;
    $user_email = mysqli_real_escape_string($conn, $user_email);
    $sql = "SELECT * FROM rescue_requests
            WHERE id = $id AND user_email = '$user_email'";
    $sql_runner = mysqli_query($conn, $sql);
    return $sql_runner ? mysqli_fetch_assoc($sql_runner) : null;
}

function updateRescueRequest($conn, $id, $user_email, $animal_type, $description, $photo = null) {
    $id = (int)$id;
    $user_email = mysqli_real_escape_string($conn, $user_email);
    $animal_type = mysqli_real_escape_string($conn, $animal_type);
    $description = mysqli_real_escape_string($conn, $description);

    if ($photo !== null && $photo !== "") {
        $photo = mysqli_real_escape_string($conn, $photo);
        $sql = "UPDATE rescue_requests
                SET animal_type = '$animal_type', description = '$description', photo = '$photo'
                WHERE id = $id AND user_email = '$user_email'";
    } else {
        $sql = "UPDATE rescue_requests
                SET animal_type = '$animal_type', description = '$description'
                WHERE id = $id AND user_email = '$user_email'";
    }
    return mysqli_query($conn, $sql);
}

function deleteRescueRequest($conn, $id, $user_email) {
    $id = (int)$id;
    $user_email = mysqli_real_escape_string($conn, $user_email);
    $sql = "DELETE FROM rescue_requests
            WHERE id = $id AND user_email = '$user_email'";
    return mysqli_query($conn, $sql);
}
?>
