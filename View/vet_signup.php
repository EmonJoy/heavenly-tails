<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinarian Registration</title>
    <link rel="stylesheet" href="../css/vet_signup.css">
</head>

<body>
    <center>
        <h1>Havenly Tails</h1>
        <h2>Veterinarian Registration</h2>

        <form id="signupForm" action="../Controller/VetController.php" method="post">
            <input type="hidden" name="action" value="vet_signup">
            <table cellpadding="8" cellspacing="5">

                <tr>
                    <td><b>Full Name:</b></td>
                    <td><input type="text" name="fullname" placeholder="Dr. Full Name" size="30" required></td>
                </tr>

                <tr>
                    <td><b>Email:</b></td>
                    <td><input type="email" id="email" name="email" placeholder="Enter your email" size="30" required></td>
                </tr>

                <tr>
                    <td><b>Phone:</b></td>
                    <td><input type="tel" name="phone" id="phone" placeholder="Enter phone number" size="30"></td>
                </tr>

                <tr>
                    <td><b>License ID:</b></td>
                    <td><input type="text" name="license" placeholder="Vet council license number" size="30" required></td>
                </tr>

                <tr>
                    <td><b>Specialization:</b></td>
                    <td>
                        <select name="specialization" required>
                            <option value="">Select specialization</option>
                            <option value="General Pet Care">General Pet Care</option>
                            <option value="Surgery & Emergency">Surgery & Emergency</option>
                            <option value="Vaccination & Preventive Care">Vaccination & Preventive Care</option>
                            <option value="Livestock & Birds">Livestock & Birds</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td><b>Clinic Name:</b></td>
                    <td><input type="text" name="clinic" placeholder="Clinic or hospital name" size="30" required></td>
                </tr>

                <tr>
                    <td><b>Password:</b></td>
                    <td><input type="password" name="password" id="password" placeholder="Create a password" size="30" required></td>
                </tr>

                <tr>
                    <td><b>Confirm Password:</b></td>
                    <td><input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" size="30" required></td>
                </tr>

                <tr>
                    <td><b>Gender:</b></td>
                    <td>
                        <input type="radio" id="male" name="gender" value="male"> Male
                        <input type="radio" id="female" name="gender" value="female"> Female
                        <input type="radio" id="other" name="gender" value="other"> Other
                    </td>
                </tr>

                <tr>
                    <td colspan="2" align="center">
                        <br>
                        <input type="submit" value="Register">
                        <input type="reset" value="Reset">
                    </td>
                </tr>

            </table>
        </form>

        <br>
        <hr>
        <p>Already registered? <a href="vet_login.php">Vet Login here</a></p>
        <p>General User? <a href="signup.php">User Sign Up</a></p>
    </center>
    <script src="../js/vet_signup.js"></script>
</body>

</html>
