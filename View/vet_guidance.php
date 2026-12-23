<?php
session_start();
include_once __DIR__ . "/../Model/Veterinarian.php";

if (!isset($_SESSION["user_mail"]) && !isset($_SESSION["user_license"])) {
    header("Location: login.php");
    exit();
}

$is_vet = !empty($_SESSION["user_license"]) && !isset($_SESSION["user_mail"]);
$guidances = getAllMedicalGuidance($conn);
$edit_id = isset($_GET["edit_id"]) ? (int)$_GET["edit_id"] : 0;
?>
<!DOCTYPE html>
<html>

<head>
    <title>Medical Guidance</title>
    <link rel="stylesheet" href="../css/vet_guidance.css">
</head>

<body>

    <h1>Havenly Tails</h1>

    <h2>Veterinarian &amp; Animal Healthcare</h2>

    <div class="layout">

        <div class="sidebar">
            <a href="vet_awareness.php">Healthcare Awareness</a>
            <a href="vet_consultation.php">Vet Consultation</a>
            <a href="vet_guidance.php">Medical Guidance</a>
            <a href="emergency_care.php">Emergency Care</a>
            <?php if ($is_vet): ?>
                <a href="account_manage.php">My Posts (Profile)</a>
                <a href="../Controller/VetController.php?action=vet_logout">Vet Logout</a>
            <?php else: ?>
                <a href="vet_login.php">Vet Login</a>
            <?php endif; ?>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>

        <div class="container">

            <h3>Publish Medical Guidance</h3>

            <?php if ($is_vet): ?>
                <form action="../Controller/VetController.php" method="POST">
                    <input type="hidden" name="action" value="submit_guidance">

                    <label>Title / Topic:</label>
                    <input type="text" name="title" placeholder="Enter medical guidance title" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid gray; border-radius:5px; box-sizing:border-box;" required>

                    <label>Urgency Level:</label>
                    <select name="urgency_level" required>
                        <option value="Normal Care">Normal Care</option>
                        <option value="Clinic Visit Recommended">Clinic Visit Recommended</option>
                        <option value="Urgent Attention">Urgent Attention</option>
                    </select>

                    <label>Medical Advice:</label>
                    <textarea name="advice" rows="4" placeholder="Write diagnosis notes, care steps, and medication advice" required></textarea>

                    <button type="submit">Post Medical Guidance</button>
                </form>
            <?php else: ?>
                <div class="post">
                    <p>Only licensed veterinarians can post medical guidance. Please <a href="vet_login.php">login as a Veterinarian</a> to post.</p>
                </div>
            <?php endif; ?>

            <h3>Published Medical Guidance</h3>

            <?php if (empty($guidances)): ?>
                <div class="post">
                    <p>No medical guidance posted yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($guidances as $adv): ?>
                    <div class="post">
                        <?php if ($is_vet && $edit_id === (int)$adv["id"] && $adv["vet_license"] === $_SESSION["user_license"]): ?>
                            <form action="../Controller/VetController.php" method="POST">
                                <input type="hidden" name="action" value="edit_guidance">
                                <input type="hidden" name="id" value="<?php echo (int)$adv["id"]; ?>">
                                <input type="hidden" name="redirect_to" value="vet_guidance.php">

                                <label>Title / Topic:</label>
                                <input type="text" name="title" value="<?php echo htmlspecialchars($adv["title"]); ?>" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid gray; border-radius:5px; box-sizing:border-box;" required>

                                <label>Urgency Level:</label>
                                <select name="urgency_level" required>
                                    <option value="Normal Care" <?php if ($adv["urgency_level"] === "Normal Care") echo "selected"; ?>>Normal Care</option>
                                    <option value="Clinic Visit Recommended" <?php if ($adv["urgency_level"] === "Clinic Visit Recommended") echo "selected"; ?>>Clinic Visit Recommended</option>
                                    <option value="Urgent Attention" <?php if ($adv["urgency_level"] === "Urgent Attention") echo "selected"; ?>>Urgent Attention</option>
                                </select>

                                <label>Medical Advice:</label>
                                <textarea name="advice" rows="4" required><?php echo htmlspecialchars($adv["advice"]); ?></textarea>

                                <button type="submit">Save Changes</button>
                                <a href="vet_guidance.php" style="margin-left: 10px; color: #355c4b;">Cancel</a>
                            </form>
                        <?php else: ?>
                            <h4><?php echo htmlspecialchars($adv["title"]); ?></h4>
                            <p><strong>Urgency:</strong> <?php echo htmlspecialchars($adv["urgency_level"]); ?></p>
                            <div class="advice-box">
                                <p><strong>Medical Advice:</strong></p>
                                <p><?php echo htmlspecialchars($adv["advice"]); ?></p>
                            </div>
                            <p><small>Posted by: <?php echo htmlspecialchars($adv["fullname"] ?: $adv["vet_license"]); ?> | <?php echo htmlspecialchars($adv["created_at"]); ?></small></p>

                            <?php if ($is_vet && $adv["vet_license"] === $_SESSION["user_license"]): ?>
                                <div style="margin-top: 10px;">
                                    <a href="vet_guidance.php?edit_id=<?php echo (int)$adv["id"]; ?>" style="color: #355c4b; font-weight: bold; margin-right: 12px;">Edit</a>
                                    <form action="../Controller/VetController.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this medical guidance?');">
                                        <input type="hidden" name="action" value="delete_guidance">
                                        <input type="hidden" name="id" value="<?php echo (int)$adv["id"]; ?>">
                                        <input type="hidden" name="redirect_to" value="vet_guidance.php">
                                        <button type="submit" style="background-color: #c0392b; padding: 6px 12px; margin: 0;">Delete</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

    </div>

</body>
</html>
