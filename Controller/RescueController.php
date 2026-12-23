<?php
session_start();
include_once __DIR__ . "/../Model/Rescue.php";

if (!isset($_SESSION["user_mail"])) {
    header("Location: ../View/login.php");
    exit();
}

function uploadRescuePhoto($fileInput) {
    if (isset($fileInput) && $fileInput["error"] === 0) {
        $imageData = file_get_contents($fileInput["tmp_name"]);
        if ($imageData !== false) {
            $imageType = !empty($fileInput["type"]) ? $fileInput["type"] : "image/jpeg";
            return "data:" . $imageType . ";base64," . base64_encode($imageData);
        }
    }
    return "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $user_email = $_SESSION["user_mail"];

    if ($action === "submit_rescue") {
        $animal = $_POST["animal"] ?? "";
        $description = $_POST["description"] ?? "";
        $share_phone = isset($_POST["share_phone"]) ? 1 : 0;
        $photoName = "";

        if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === 0) {
            $photoName = uploadRescuePhoto($_FILES["photo"]);
            if ($photoName === "") {
                echo "Failed to upload photo.";
                exit();
            }
        }

        $sql_runner = createRescueRequest($conn, $user_email, $animal, $description, $photoName, $share_phone);

        if ($sql_runner) {
            header("Location: ../View/dashboard.php");
            exit();
        } else {
            echo "Request Failed: " . mysqli_error($conn);
        }
    } elseif ($action === "edit_rescue") {
        $id = (int)($_POST["id"] ?? 0);
        $animal = $_POST["animal"] ?? "";
        $description = $_POST["description"] ?? "";

        $existing = getRescueRequestById($conn, $id, $user_email);
        if (!$existing) {
            header("Location: ../View/account_manage.php");
            exit();
        }

        $newPhoto = null;
        if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === 0) {
            $uploaded = uploadRescuePhoto($_FILES["photo"]);
            if ($uploaded === "") {
                echo "Failed to upload photo.";
                exit();
            }
            $newPhoto = $uploaded;
        }

        $sql_runner = updateRescueRequest($conn, $id, $user_email, $animal, $description, $newPhoto);

        if ($sql_runner) {
            header("Location: ../View/account_manage.php");
            exit();
        } else {
            echo "Update Failed: " . mysqli_error($conn);
        }
    } elseif ($action === "delete_rescue") {
        $id = (int)($_POST["id"] ?? 0);
        $existing = getRescueRequestById($conn, $id, $user_email);

        if ($existing) {
            deleteRescueRequest($conn, $id, $user_email);
        }

        header("Location: ../View/account_manage.php");
        exit();
    }
}
?>
