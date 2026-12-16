<?php
    session_start();
    if(isset($_SESSION["user_mail"])){
        header("Location: dashboard.php");
        exit();
    }

?>


<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link rel="stylesheet" href="../css/login.css">
    </head>

    <body>
        <center>
            <br><br>
            <h1>Login</h1><br>




            <form id="loginForm" action="../Controller/AuthController.php" method="POST">
                <input type="hidden" name="action" value="login">
                <table cellpadding="8" cellspacing="5">

                    <tr>


                        <td><b>Email:</b></td>
                        <td><input type="email" name="email" id="email" placeholder="Enter your email" size="30" ></td>


                    </tr>
                    <tr>

                        <td><b>Password:</b></td>

                        <td><input type="password" name="password" id="password" placeholder="Enter your password" size="30" ></td>
                    </tr>
                    <tr>

                        <td colspan="2" align="center"><br>
                            <input type="submit" id="Login">

                            <input type="reset" id="resetBtn" value="Reset">
                            <div id="resetSuccess" >

                            </div>

                        </td>
                    </tr>
                </table>
            </form>

            <br>

            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
            <p>Are you a Veterinarian? <a href="vet_login.php">Vet Login</a></p>
        </center>
        <script src="../js/login.js"></script>
    </body>

</html>
