<?php
session_start();
include_once __DIR__ . "/../Model/Veterinarian.php";

if (!isset($_SESSION["user_mail"]) && !isset($_SESSION["user_license"])) {
    header("Location: login.php");
    exit();
}

$is_vet = !empty($_SESSION["user_license"]) && !isset($_SESSION["user_mail"]);
$emergency_guides = getAllEmergencyGuides($conn);
$edit_id = isset($_GET["edit_id"]) ? (int)$_GET["edit_id"] : 0;
?>
<!DOCTYPE html>
<html>

<head>
    <title>Emergency Care Information</title>
    <link rel="stylesheet" href="../css/emergency_care.css">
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

            <h3>Emergency Care Information</h3>

            <div class="alert-box">
                <h4>24/7 Animal Emergency Helpline</h4>
                <p>Hotline: +880 1700-000000</p>
                <p>Nearest Vet Emergency Center: Central Pet Hospital, Dhanmondi, Dhaka</p>
            </div>

            <?php foreach ($emergency_guides as $guide): ?>
                <div class="post">
                    <?php if ($is_vet && $edit_id === (int)$guide["id"] && $guide["vet_license"] === $_SESSION["user_license"]): ?>
                        <form action="../Controller/VetController.php" method="POST">
                            <input type="hidden" name="action" value="edit_emergency">
                            <input type="hidden" name="id" value="<?php echo (int)$guide["id"]; ?>">
                            <input type="hidden" name="redirect_to" value="emergency_care.php">

                            <label>Emergency Situation:</label>
                            <input type="text" name="situation" value="<?php echo htmlspecialchars($guide["situation"]); ?>" required>

                            <label>Immediate First-Aid Steps:</label>
                            <textarea name="first_aid" rows="3" required><?php echo htmlspecialchars($guide["first_aid"]); ?></textarea>

                            <label>When to Seek Urgent Medical Attention:</label>
                            <textarea name="urgent_care" rows="3" required><?php echo htmlspecialchars($guide["urgent_care"]); ?></textarea>

                            <button type="submit">Save Changes</button>
                            <a href="emergency_care.php" style="margin-left: 10px; color: #355c4b;">Cancel</a>
                        </form>
                    <?php else: ?>
                        <h4><?php echo htmlspecialchars($guide["situation"]); ?></h4>
                        <p><strong>Immediate Action:</strong> <?php echo htmlspecialchars($guide["first_aid"]); ?></p>
                        <p><strong>Medical Attention:</strong> <?php echo htmlspecialchars($guide["urgent_care"]); ?></p>
                        <p><small>Published by: <?php echo htmlspecialchars($guide["fullname"] ?: $guide["vet_license"]); ?> | <?php echo htmlspecialchars($guide["created_at"]); ?></small></p>

                        <?php if ($is_vet && $guide["vet_license"] === $_SESSION["user_license"]): ?>
                            <div style="margin-top: 10px;">
                                <a href="emergency_care.php?edit_id=<?php echo (int)$guide["id"]; ?>" style="color: #355c4b; font-weight: bold; margin-right: 12px;">Edit</a>
                                <form action="../Controller/VetController.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this emergency guide?');">
                                    <input type="hidden" name="action" value="delete_emergency">
                                    <input type="hidden" name="id" value="<?php echo (int)$guide["id"]; ?>">
                                    <input type="hidden" name="redirect_to" value="emergency_care.php">
                                    <button type="submit" style="background-color: #c0392b; padding: 6px 12px; margin: 0;">Delete</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="post">
                <h4>Severe Bleeding or Road Injury</h4>
                <p><strong>Immediate Action:</strong> Press a clean cloth firmly on the bleeding wound for 5 to 10 minutes. Keep the animal calm and warm.</p>
                <p><strong>Medical Attention:</strong> Go to the nearest veterinary clinic immediately. Do not give human painkillers.</p>
            </div>

            <div class="post">
                <h4>Poisoning or Toxic Food Intake</h4>
                <p><strong>Immediate Action:</strong> Remove any remaining harmful item and check what the animal ate. Do not force vomiting unless told by a vet.</p>
                <p><strong>Medical Attention:</strong> Call the emergency helpline immediately if you notice vomiting, drooling, or weakness.</p>
            </div>

            <div class="post">
                <h4>Heatstroke or Breathing Difficulty</h4>
                <p><strong>Immediate Action:</strong> Move the animal to a cool, shaded place and offer small sips of normal water. Wet the paws with cool water.</p>
                <p><strong>Medical Attention:</strong> Seek urgent medical care if heavy panting, blue gums, or collapse occurs.</p>
            </div>

            <h3>Publish New Emergency Guideline</h3>

            <?php if ($is_vet): ?>
                <form action="../Controller/VetController.php" method="POST">
                    <input type="hidden" name="action" value="publish_emergency">

                    <label>Emergency Situation:</label>
                    <input type="text" name="situation" placeholder="Example: Choking or Sudden Seizure" required>

                    <label>Immediate First-Aid Steps:</label>
                    <textarea name="first_aid" rows="3" placeholder="Write immediate steps pet owners should take" required></textarea>

                    <label>When to Seek Urgent Medical Attention:</label>
                    <textarea name="urgent_care" rows="3" placeholder="Describe warning signs and hospital instructions" required></textarea>

                    <button type="submit">Publish Emergency Guide</button>

                </form>
            <?php else: ?>
                <div class="post">
                    <p>Only licensed veterinarians can publish emergency care guidelines. Please <a href="vet_login.php">login as a Veterinarian</a> to publish.</p>
                </div>
            <?php endif; ?>

        </div>

    </div>

</body>
</html>
