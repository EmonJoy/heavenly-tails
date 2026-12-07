<?php
session_start();
unset($_SESSION["user_license"]);

if (empty($_SESSION)) {
    session_destroy();
}

header("Location: ../vet_login.php");
exit();
?>
