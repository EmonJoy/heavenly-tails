<?php
session_start();

if (!isset($_SESSION["user_mail"])) {
    header("Location: login.php");
    exit();
}

$msg = $_GET["msg"] ?? "";
$err = $_GET["err"] ?? "";
?>
<!DOCTYPE html>
<html>

<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="../css/change_password.css?v=<?php echo filemtime('../css/change_password.css'); ?>">
</head>

<body>

    <h1>Havenly Tails</h1>

    <h2>Account Management</h2>

    <div class="container">

        <h3>Change / Reset Password</h3>

        <?php if ($msg === "updated"): ?>
            <p class="success-msg">Password changed successfully!</p>
        <?php elseif ($err === "empty"): ?>
            <p class="error-msg">All password fields are required.</p>
        <?php elseif ($err === "wrong_current"): ?>
            <p class="error-msg">Current password is incorrect.</p>
        <?php elseif ($err === "mismatch"): ?>
            <p class="error-msg">New password and confirm password do not match.</p>
        <?php elseif ($err === "failed"): ?>
            <p class="error-msg">Failed to update password. Please try again.</p>
        <?php endif; ?>

        <form action="../Controller/ProfileController.php" method="POST">
            <input type="hidden" name="action" value="change_password">

            <label>Current Password:</label>
            <input type="password" name="current_password" placeholder="Enter current password" required>

            <label>New Password:</label>
            <input type="password" name="new_password" placeholder="Enter new password" required>

            <label>Confirm New Password:</label>
            <input type="password" name="confirm_password" placeholder="Confirm new password" required>

            <button type="submit">Change Password</button>

        </form>

        <p><a href="account_manage.php">Back to Account Management</a></p>

    </div>

</body>
</html>
