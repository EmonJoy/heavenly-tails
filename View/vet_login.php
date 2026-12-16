<?php
    session_start();

    if(isset($_SESSION["user_license"]))
    {
        header("Location: vet_awareness.php");
        exit();
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinarian Login</title>
    <link rel="stylesheet" href="../css/vet_login.css">
</head>

<body>
    <center>
        <h1>Havenly Tails</h1>
        <h2>Veterinarian Login</h2>

        <form id="loginForm" action="../Controller/VetController.php" method="POST">
            <input type="hidden" name="action" value="vet_login">
            <table cellpadding="8" cellspacing="5">

                <tr>
                    <td><b>Email:</b></td>
                    <td><input type="email" name="email" id="email" placeholder="Enter vet email" size="30"></td>
                </tr>

                <tr>
                    <td><b>License ID:</b></td>
                    <td><input type="text" name="license" id="license" placeholder="Enter vet license number" size="30"></td>
                </tr>

                <tr>
                    <td><b>Password:</b></td>
                    <td><input type="password" name="password" id="password" placeholder="Enter your password" size="30"></td>
                </tr>

                <tr>
                    <td colspan="2" align="center">
                        <br>
                        <input type="submit" id="Login" value="Login">
                        <input type="reset" id="resetBtn" value="Reset">
                        <div id="resetSuccess"></div>
                    </td>
                </tr>

            </table>
        </form>

        <br>
        <hr>
        <p>New Veterinarian? <a href="vet_signup.php">Register here</a></p>
        <p>General User? <a href="login.php">User Login</a></p>

    </center>
    <script src="../js/vet_login.js?v=2"></script>
</body>

</html>
