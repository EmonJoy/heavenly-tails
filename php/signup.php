<?php

 include_once "db.php";

 $name = $_POST['fullname'];
 $email = $_POST['email'];
 $phone = $_POST['phone'];
 $password = $_POST['password'];
 $gender = $_POST['gender'];

 $sql = "INSERT INTO general_users (fullname, email, phone, password, gender)
         VALUES ('$name', '$email', '$phone', '$password', '$gender')";

 $sql_runner = mysqli_query($conn, $sql);
if ($sql_runner) {
    echo "Signup Successful!";
} else {
    echo "Signup Failed: " . mysqli_error($conn);
}

?>
