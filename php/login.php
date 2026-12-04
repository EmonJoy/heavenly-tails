<?php
    session_start();
    include_once "db.php";
    $email = $_POST["email"];
    $password = $_POST['password'];

    $sql = "select * from general_users where email='$email'";

    $sql_runner = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($sql_runner);

    $sql_pass = $row['password'];

    $sql_email = $row['email'];

    if($email == $sql_email && $password == $sql_pass){
        $_SESSION["user_mail"]=$email;
        header("Location: ../dashboard.html");
        exit();

    }else{
        echo "password wrong";
    }



?>
