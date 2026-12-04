<?php
    session_start();

    if(!isset($_SESSION["user_mail"])){
        header("Location: ../login.html");
        exit();
    }

?>
