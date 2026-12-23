<?php
session_start();

if(!isset($_SESSION["user_mail"])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submit Request</title>

    <link rel="stylesheet" href="../css/req_submit.css">
</head>

<body>


    <table align="center" cellpadding="10">
        <tr>
            <td><a href="dashboard.php">Home</a></td>
            <td><a href="req_submit.php">Submit a Rescue Request</a></td>
            <td><a href="vet_awareness.php">Vet Care</a></td>
            <td><a href="account_manage.php">Profile</a></td>
            <td><a href="../Controller/AuthController.php?action=logout">Logout</a></td>
        </tr>
    </table>

    <main align="center">

        <h1>Submit a Rescue Request</h1>


        <form action="../Controller/RescueController.php" method="POST"
              enctype="multipart/form-data">
            <input type="hidden" name="action" value="submit_rescue">


            <label for="photo-upload">Upload Photo:</label><br>

            <input
                type="file"
                id="photo-upload"
                name="photo"
                accept="image/*"
                required
            ><br><br>


            <label for="animal-select">
                Select Type of Animal:
            </label><br>

            <select id="animal-select" name="animal" required>
                <option value="" disabled selected>
                    -- Please select an option --
                </option>

                <option value="Dog">Dog</option>
                <option value="Cat">Cat</option>
                <option value="Other">Other</option>
            </select><br><br>



            <label for="description">Description:</label><br>

            <textarea
                id="description"
                name="description"
                rows="4"
                cols="50"
                placeholder="Provide details about the animal and the situation..."
                required
            ></textarea><br><br>

            <label for="share-phone">
                <input type="checkbox" id="share-phone" name="share_phone" value="1">
                Want to share your phone number?
            </label><br><br>

            <button type="submit">
                Submit Request
            </button>

        </form>

    </main>

</body>
</html>
