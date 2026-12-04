<?php
    include_once "db.php";

    $email = $_POST["email"];
    $license = $_POST["license"];
    $password = $_POST["password"];

    $sql= "Select * from vet_users where email='$email'";
    $sql_runner = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($sql_runner);

    $sql_pass = $row["password"];
    $sql_email= &row["email"];
    $sql_license=$row["license"];

    if($email==$sql_email && $password == $sql_pass && $license ==$sql_license){
        header("Location: ../vet_awareness");
        exit();
    }else{
        echo "password wrong";
    }


?>
