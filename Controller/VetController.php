<?php
session_start();
include_once __DIR__ . "/../Model/Veterinarian.php";
include_once __DIR__ . "/send_mail.php";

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
            unset($_SESSION["user_mail"]);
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
    } elseif ($action === "publish_awareness") {
        if (empty($_SESSION["user_license"]) || isset($_SESSION["user_mail"])) {
            header("Location: ../View/vet_login.php");
            exit();
        }

        $vet_license = $_SESSION["user_license"];
        $title = trim($_POST["title"] ?? "");
        $category = $_POST["category"] ?? "";
        $animal_type = $_POST["animal_type"] ?? "";
        $details = trim($_POST["details"] ?? "");

        if ($title !== "" && $category !== "" && $animal_type !== "" && $details !== "") {
            createAwarenessPost($conn, $vet_license, $title, $category, $animal_type, $details);
        }

        header("Location: ../View/vet_awareness.php");
        exit();
    } elseif ($action === "send_consultation") {
        if (!isset($_SESSION["user_mail"]) && !isset($_SESSION["user_license"])) {
            header("Location: ../View/login.php");
            exit();
        }

        $vet_id = (int)($_POST["vet_id"] ?? 0);
        $message = trim($_POST["message"] ?? "");
        $sender_email = $_SESSION["user_mail"] ?? ("Vet (" . $_SESSION["user_license"] . ")");

        $vet = getVetById($conn, $vet_id);
        if (!$vet || $message === "") {
            header("Location: ../View/vet_consultation.php");
            exit();
        }

        createVetAppointment($conn, $vet_id, $sender_email, $message);

        $subject = "New Consultation Appointment from Havenly Tails";
        $body = "Hello " . $vet["fullname"] . ",\n\n"
              . "You have received a new consultation message from: " . $sender_email . "\n\n"
              . "Message:\n" . $message . "\n\n"
              . "Regards,\nHavenly Tails";

        $mailSent = sendVetMail($vet["email"], $vet["fullname"], $subject, $body);

        if ($mailSent) {
            header("Location: ../View/dashboard.php?msg=mail_sent");
            exit();
        } else {
            header("Location: ../View/dashboard.php?err=mail_failed");
            exit();
        }
    } elseif ($action === "publish_emergency") {
        if (empty($_SESSION["user_license"]) || isset($_SESSION["user_mail"])) {
            header("Location: ../View/vet_login.php");
            exit();
        }

        $vet_license = $_SESSION["user_license"];
        $situation = trim($_POST["situation"] ?? "");
        $first_aid = trim($_POST["first_aid"] ?? "");
        $urgent_care = trim($_POST["urgent_care"] ?? "");

        if ($situation !== "" && $first_aid !== "" && $urgent_care !== "") {
            createEmergencyGuide($conn, $vet_license, $situation, $first_aid, $urgent_care);
        }

        header("Location: ../View/emergency_care.php");
        exit();
    } elseif ($action === "submit_guidance") {
        if (empty($_SESSION["user_license"]) || isset($_SESSION["user_mail"])) {
            header("Location: ../View/vet_login.php");
            exit();
        }

        $vet_license = $_SESSION["user_license"];
        $title = trim($_POST["title"] ?? "");
        $urgency_level = $_POST["urgency_level"] ?? "";
        $advice = trim($_POST["advice"] ?? "");

        if ($title !== "" && $urgency_level !== "" && $advice !== "") {
            createMedicalGuidance($conn, $vet_license, $title, $urgency_level, $advice);
        }

        header("Location: ../View/vet_guidance.php");
        exit();
    } elseif ($action === "edit_awareness" || $action === "delete_awareness" || $action === "edit_emergency" || $action === "delete_emergency" || $action === "edit_guidance" || $action === "delete_guidance") {
        if (empty($_SESSION["user_license"]) || isset($_SESSION["user_mail"])) {
            header("Location: ../View/vet_login.php");
            exit();
        }

        $vet_license = $_SESSION["user_license"];
        $id = (int)($_POST["id"] ?? 0);
        $allowed = ["account_manage.php", "vet_awareness.php", "emergency_care.php", "vet_guidance.php"];
        $redirect = $_POST["redirect_to"] ?? "account_manage.php";
        if (!in_array($redirect, $allowed, true)) {
            $redirect = "account_manage.php";
        }

        if ($action === "edit_awareness") {
            $title = trim($_POST["title"] ?? "");
            $category = $_POST["category"] ?? "";
            $animal_type = $_POST["animal_type"] ?? "";
            $details = trim($_POST["details"] ?? "");
            if ($title !== "" && $category !== "" && $animal_type !== "" && $details !== "") {
                updateAwarenessPost($conn, $id, $vet_license, $title, $category, $animal_type, $details);
            }
        } elseif ($action === "delete_awareness") {
            deleteAwarenessPost($conn, $id, $vet_license);
        } elseif ($action === "edit_emergency") {
            $situation = trim($_POST["situation"] ?? "");
            $first_aid = trim($_POST["first_aid"] ?? "");
            $urgent_care = trim($_POST["urgent_care"] ?? "");
            if ($situation !== "" && $first_aid !== "" && $urgent_care !== "") {
                updateEmergencyGuide($conn, $id, $vet_license, $situation, $first_aid, $urgent_care);
            }
        } elseif ($action === "delete_emergency") {
            deleteEmergencyGuide($conn, $id, $vet_license);
        } elseif ($action === "edit_guidance") {
            $title = trim($_POST["title"] ?? "");
            $urgency_level = $_POST["urgency_level"] ?? "";
            $advice = trim($_POST["advice"] ?? "");
            if ($title !== "" && $urgency_level !== "" && $advice !== "") {
                updateMedicalGuidance($conn, $id, $vet_license, $title, $urgency_level, $advice);
            }
        } elseif ($action === "delete_guidance") {
            deleteMedicalGuidance($conn, $id, $vet_license);
        }

        header("Location: ../View/" . $redirect);
        exit();
    }
}
?>
