<?php
session_start();
include_once __DIR__ . "/../Model/User.php";

if (!isset($_SESSION["user_mail"])) {
    header("Location: login.php");
    exit();
}

$user = getUserByEmail($conn, $_SESSION["user_mail"]);
$msg = $_GET["msg"] ?? "";
$err = $_GET["err"] ?? "";
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../css/edit_profile.css?v=<?php echo filemtime('../css/edit_profile.css'); ?>">
</head>

<body>

    <h1>Havenly Tails</h1>

    <h2>Account Management</h2>

    <div class="container">

        <h3>View and Edit Profile</h3>

        <?php if ($msg === "updated"): ?>
            <p class="success-msg">Profile updated successfully!</p>
        <?php elseif ($err === "exists"): ?>
            <p class="error-msg">This email is already taken by another account.</p>
        <?php elseif ($err === "empty"): ?>
            <p class="error-msg">Name and email cannot be empty.</p>
        <?php elseif ($err === "failed"): ?>
            <p class="error-msg">Failed to update profile. Please try again.</p>
        <?php endif; ?>

        <form action="../Controller/ProfileController.php" method="POST">
            <input type="hidden" name="action" value="update_profile">

            <label>Full Name:</label>
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($user["fullname"] ?? ""); ?>" placeholder="Enter your name" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user["email"] ?? ""); ?>" placeholder="Enter your email" required>

            <label>Phone Number:</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>" placeholder="Enter phone number">

            <label>Gender:</label>
            <select name="gender">
                <option value="male" <?php if (($user["gender"] ?? "") === "male") echo "selected"; ?>>Male</option>
                <option value="female" <?php if (($user["gender"] ?? "") === "female") echo "selected"; ?>>Female</option>
                <option value="other" <?php if (($user["gender"] ?? "") === "other") echo "selected"; ?>>Other</option>
            </select>

            <button type="submit">Update Profile</button>

        </form>

        <p><a href="account_manage.php">Back to Account Management</a></p>

    </div>

</body>
</html>
