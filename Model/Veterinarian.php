<?php
include_once __DIR__ . "/db.php";


function getVetByEmail($conn, $email) {

    $stmt = mysqli_prepare($conn, "SELECT email, license_number, password FROM vet_users WHERE email = ?");

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $vet = mysqli_fetch_assoc($result);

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

function createAwarenessPost($conn, $vet_license, $title, $category, $animal_type, $details) {
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $title = mysqli_real_escape_string($conn, $title);
    $category = mysqli_real_escape_string($conn, $category);
    $animal_type = mysqli_real_escape_string($conn, $animal_type);
    $details = mysqli_real_escape_string($conn, $details);

    $sql = "INSERT INTO awareness_posts (vet_license, title, category, animal_type, details)
            VALUES ('$vet_license', '$title', '$category', '$animal_type', '$details')";
    return mysqli_query($conn, $sql);
}

function getAllAwarenessPosts($conn) {
    $sql = "SELECT awareness_posts.*, vet_users.fullname, vet_users.email
            FROM awareness_posts
            LEFT JOIN vet_users ON awareness_posts.vet_license = vet_users.license_number
            ORDER BY awareness_posts.created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $posts = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $posts[] = $row;
        }
    }
    return $posts;
}

function getAllVets($conn) {
    $sql = "SELECT vet_id, fullname, specialization, clinic_name, license_number FROM vet_users ORDER BY vet_id DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $vets = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $vets[] = $row;
        }
    }
    return $vets;
}

function getVetById($conn, $vet_id) {
    $vet_id = (int)$vet_id;
    $sql = "SELECT vet_id, fullname, email, specialization, clinic_name FROM vet_users WHERE vet_id = $vet_id";
    $sql_runner = mysqli_query($conn, $sql);
    return $sql_runner ? mysqli_fetch_assoc($sql_runner) : null;
}

function createVetAppointment($conn, $vet_id, $user_email, $message) {
    $vet_id = (int)$vet_id;
    $user_email = mysqli_real_escape_string($conn, $user_email);
    $message = mysqli_real_escape_string($conn, $message);

    $sql = "INSERT INTO vet_appointments (vet_id, user_email, message)
            VALUES ($vet_id, '$user_email', '$message')";
    return mysqli_query($conn, $sql);
}

function getVetAppointmentCounts($conn) {
    $sql = "SELECT vet_users.vet_id, vet_users.fullname, vet_users.specialization, COUNT(vet_appointments.id) AS total_appointments
            FROM vet_users
            LEFT JOIN vet_appointments ON vet_users.vet_id = vet_appointments.vet_id
            GROUP BY vet_users.vet_id, vet_users.fullname, vet_users.specialization
            ORDER BY vet_users.vet_id DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $counts = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $counts[] = $row;
        }
    }
    return $counts;
}

function getAwarenessPostsByVet($conn, $vet_license) {
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $sql = "SELECT * FROM awareness_posts WHERE vet_license = '$vet_license' ORDER BY created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $posts = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $posts[] = $row;
        }
    }
    return $posts;
}

function updateAwarenessPost($conn, $id, $vet_license, $title, $category, $animal_type, $details) {
    $id = (int)$id;
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $title = mysqli_real_escape_string($conn, $title);
    $category = mysqli_real_escape_string($conn, $category);
    $animal_type = mysqli_real_escape_string($conn, $animal_type);
    $details = mysqli_real_escape_string($conn, $details);

    $sql = "UPDATE awareness_posts
            SET title = '$title', category = '$category', animal_type = '$animal_type', details = '$details'
            WHERE id = $id AND vet_license = '$vet_license'";
    return mysqli_query($conn, $sql);
}

function deleteAwarenessPost($conn, $id, $vet_license) {
    $id = (int)$id;
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $sql = "DELETE FROM awareness_posts WHERE id = $id AND vet_license = '$vet_license'";
    return mysqli_query($conn, $sql);
}

function createEmergencyGuide($conn, $vet_license, $situation, $first_aid, $urgent_care) {
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $situation = mysqli_real_escape_string($conn, $situation);
    $first_aid = mysqli_real_escape_string($conn, $first_aid);
    $urgent_care = mysqli_real_escape_string($conn, $urgent_care);

    $sql = "INSERT INTO emergency_guides (vet_license, situation, first_aid, urgent_care)
            VALUES ('$vet_license', '$situation', '$first_aid', '$urgent_care')";
    return mysqli_query($conn, $sql);
}

function getAllEmergencyGuides($conn) {
    $sql = "SELECT emergency_guides.*, vet_users.fullname, vet_users.email
            FROM emergency_guides
            LEFT JOIN vet_users ON emergency_guides.vet_license = vet_users.license_number
            ORDER BY emergency_guides.created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $guides = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $guides[] = $row;
        }
    }
    return $guides;
}

function getEmergencyGuidesByVet($conn, $vet_license) {
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $sql = "SELECT * FROM emergency_guides WHERE vet_license = '$vet_license' ORDER BY created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $guides = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $guides[] = $row;
        }
    }
    return $guides;
}

function updateEmergencyGuide($conn, $id, $vet_license, $situation, $first_aid, $urgent_care) {
    $id = (int)$id;
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $situation = mysqli_real_escape_string($conn, $situation);
    $first_aid = mysqli_real_escape_string($conn, $first_aid);
    $urgent_care = mysqli_real_escape_string($conn, $urgent_care);

    $sql = "UPDATE emergency_guides
            SET situation = '$situation', first_aid = '$first_aid', urgent_care = '$urgent_care'
            WHERE id = $id AND vet_license = '$vet_license'";
    return mysqli_query($conn, $sql);
}

function deleteEmergencyGuide($conn, $id, $vet_license) {
    $id = (int)$id;
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $sql = "DELETE FROM emergency_guides WHERE id = $id AND vet_license = '$vet_license'";
    return mysqli_query($conn, $sql);
}

function createMedicalGuidance($conn, $vet_license, $title, $urgency_level, $advice) {
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $title = mysqli_real_escape_string($conn, $title);
    $urgency_level = mysqli_real_escape_string($conn, $urgency_level);
    $advice = mysqli_real_escape_string($conn, $advice);

    $sql = "INSERT INTO medical_guidance (vet_license, title, urgency_level, advice)
            VALUES ('$vet_license', '$title', '$urgency_level', '$advice')";
    return mysqli_query($conn, $sql);
}

function getAllMedicalGuidance($conn) {
    $sql = "SELECT medical_guidance.*, vet_users.fullname, vet_users.email
            FROM medical_guidance
            LEFT JOIN vet_users ON medical_guidance.vet_license = vet_users.license_number
            ORDER BY medical_guidance.created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $list = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $list[] = $row;
        }
    }
    return $list;
}

function getMedicalGuidanceByVet($conn, $vet_license) {
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $sql = "SELECT * FROM medical_guidance WHERE vet_license = '$vet_license' ORDER BY created_at DESC";
    $sql_runner = mysqli_query($conn, $sql);

    $list = [];
    if ($sql_runner) {
        while ($row = mysqli_fetch_assoc($sql_runner)) {
            $list[] = $row;
        }
    }
    return $list;
}

function updateMedicalGuidance($conn, $id, $vet_license, $title, $urgency_level, $advice) {
    $id = (int)$id;
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $title = mysqli_real_escape_string($conn, $title);
    $urgency_level = mysqli_real_escape_string($conn, $urgency_level);
    $advice = mysqli_real_escape_string($conn, $advice);

    $sql = "UPDATE medical_guidance
            SET title = '$title', urgency_level = '$urgency_level', advice = '$advice'
            WHERE id = $id AND vet_license = '$vet_license'";
    return mysqli_query($conn, $sql);
}

function deleteMedicalGuidance($conn, $id, $vet_license) {
    $id = (int)$id;
    $vet_license = mysqli_real_escape_string($conn, $vet_license);
    $sql = "DELETE FROM medical_guidance WHERE id = $id AND vet_license = '$vet_license'";
    return mysqli_query($conn, $sql);
}
?>
