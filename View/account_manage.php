<?php
session_start();
include_once __DIR__ . "/../Model/Rescue.php";
include_once __DIR__ . "/../Model/Veterinarian.php";

if (!isset($_SESSION["user_mail"]) && !isset($_SESSION["user_license"])) {
    header("Location: login.php");
    exit();
}

$is_vet = !empty($_SESSION["user_license"]) && !isset($_SESSION["user_mail"]);
$edit_id = isset($_GET["edit_id"]) ? (int)$_GET["edit_id"] : 0;
$edit_type = $_GET["type"] ?? "";

if ($is_vet) {
    $vet_awareness = getAwarenessPostsByVet($conn, $_SESSION["user_license"]);
    $vet_emergencies = getEmergencyGuidesByVet($conn, $_SESSION["user_license"]);
    $vet_guidances = getMedicalGuidanceByVet($conn, $_SESSION["user_license"]);
} else {
    $my_posts = getRescueRequestsByUser($conn, $_SESSION["user_mail"]);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Account Management</title>
    <link rel="stylesheet" href="../css/account_manage.css?v=<?php echo filemtime('../css/account_manage.css'); ?>">
</head>

<body>

    <h1>Havenly Tails</h1>

    <h2>Account Management</h2>

    <div class="layout">

        <div class="sidebar">
            <a href="account_manage.php">My Posts</a>
            <?php if (!$is_vet): ?>
                <a href="edit_profile.php">View and Edit Profile</a>
                <a href="change_password.php">Change / Reset Password</a>
            <?php else: ?>
                <a href="vet_awareness.php">Healthcare Awareness</a>
                <a href="vet_guidance.php">Medical Guidance</a>
                <a href="emergency_care.php">Emergency Care</a>
            <?php endif; ?>
            <a href="dashboard.php">Back to Dashboard</a>
            <?php if ($is_vet): ?>
                <a href="../Controller/VetController.php?action=vet_logout">Logout</a>
            <?php else: ?>
                <a href="../Controller/AuthController.php?action=logout">Logout</a>
            <?php endif; ?>
        </div>

        <div class="container">

            <?php if ($is_vet): ?>
                <h3>My Healthcare Awareness Posts</h3>

                <?php if (empty($vet_awareness)): ?>
                    <p class="no-posts">You have not published any awareness posts yet.</p>
                <?php else: ?>
                    <?php foreach ($vet_awareness as $post): ?>
                        <div class="post">
                            <?php if ($edit_type === "awareness" && $edit_id === (int)$post["id"]): ?>
                                <form action="../Controller/VetController.php" method="POST" class="edit-form">
                                    <input type="hidden" name="action" value="edit_awareness">
                                    <input type="hidden" name="id" value="<?php echo (int)$post["id"]; ?>">
                                    <input type="hidden" name="redirect_to" value="account_manage.php">

                                    <label>Article Title:</label>
                                    <input type="text" name="title" value="<?php echo htmlspecialchars($post["title"]); ?>" style="width:100%; padding:8px; box-sizing:border-box;" required>

                                    <label>Category:</label>
                                    <select name="category" required>
                                        <option value="Care Tips" <?php if ($post["category"] === "Care Tips") echo "selected"; ?>>Animal Care Tips</option>
                                        <option value="Disease Prevention" <?php if ($post["category"] === "Disease Prevention") echo "selected"; ?>>Disease Prevention</option>
                                        <option value="Vaccination" <?php if ($post["category"] === "Vaccination") echo "selected"; ?>>Vaccination Information</option>
                                        <option value="Safety Guidelines" <?php if ($post["category"] === "Safety Guidelines") echo "selected"; ?>>Safety Guidelines</option>
                                    </select>

                                    <label>Animal Type:</label>
                                    <select name="animal_type" required>
                                        <option value="Dog" <?php if ($post["animal_type"] === "Dog") echo "selected"; ?>>Dog</option>
                                        <option value="Cat" <?php if ($post["animal_type"] === "Cat") echo "selected"; ?>>Cat</option>
                                        <option value="Bird" <?php if ($post["animal_type"] === "Bird") echo "selected"; ?>>Bird</option>
                                        <option value="All Pets" <?php if ($post["animal_type"] === "All Pets") echo "selected"; ?>>All Pets</option>
                                    </select>

                                    <label>Details:</label>
                                    <textarea name="details" rows="4" required><?php echo htmlspecialchars($post["details"]); ?></textarea>

                                    <div class="post-actions">
                                        <button type="submit">Save Changes</button>
                                        <a href="account_manage.php" class="cancel-btn">Cancel</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <h4><?php echo htmlspecialchars($post["title"]); ?></h4>
                                <p>Category: <?php echo htmlspecialchars($post["category"]); ?> | Animal: <?php echo htmlspecialchars($post["animal_type"]); ?></p>
                                <p><?php echo htmlspecialchars($post["details"]); ?></p>
                                <p class="post-time">Posted: <?php echo htmlspecialchars($post["created_at"]); ?></p>

                                <div class="post-actions">
                                    <a href="account_manage.php?type=awareness&edit_id=<?php echo (int)$post["id"]; ?>" class="edit-btn">Edit Post</a>
                                    <form action="../Controller/VetController.php" method="POST" onsubmit="return confirm('Delete this awareness post?');">
                                        <input type="hidden" name="action" value="delete_awareness">
                                        <input type="hidden" name="id" value="<?php echo (int)$post["id"]; ?>">
                                        <input type="hidden" name="redirect_to" value="account_manage.php">
                                        <button type="submit" class="delete-btn">Delete Post</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <h3>My Emergency Care Posts</h3>

                <?php if (empty($vet_emergencies)): ?>
                    <p class="no-posts">You have not published any emergency guidelines yet.</p>
                <?php else: ?>
                    <?php foreach ($vet_emergencies as $guide): ?>
                        <div class="post">
                            <?php if ($edit_type === "emergency" && $edit_id === (int)$guide["id"]): ?>
                                <form action="../Controller/VetController.php" method="POST" class="edit-form">
                                    <input type="hidden" name="action" value="edit_emergency">
                                    <input type="hidden" name="id" value="<?php echo (int)$guide["id"]; ?>">
                                    <input type="hidden" name="redirect_to" value="account_manage.php">

                                    <label>Emergency Situation:</label>
                                    <input type="text" name="situation" value="<?php echo htmlspecialchars($guide["situation"]); ?>" style="width:100%; padding:8px; box-sizing:border-box;" required>

                                    <label>Immediate First-Aid Steps:</label>
                                    <textarea name="first_aid" rows="3" required><?php echo htmlspecialchars($guide["first_aid"]); ?></textarea>

                                    <label>When to Seek Urgent Medical Attention:</label>
                                    <textarea name="urgent_care" rows="3" required><?php echo htmlspecialchars($guide["urgent_care"]); ?></textarea>

                                    <div class="post-actions">
                                        <button type="submit">Save Changes</button>
                                        <a href="account_manage.php" class="cancel-btn">Cancel</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <h4><?php echo htmlspecialchars($guide["situation"]); ?></h4>
                                <p><strong>Immediate Action:</strong> <?php echo htmlspecialchars($guide["first_aid"]); ?></p>
                                <p><strong>Medical Attention:</strong> <?php echo htmlspecialchars($guide["urgent_care"]); ?></p>
                                <p class="post-time">Posted: <?php echo htmlspecialchars($guide["created_at"]); ?></p>

                                <div class="post-actions">
                                    <a href="account_manage.php?type=emergency&edit_id=<?php echo (int)$guide["id"]; ?>" class="edit-btn">Edit Post</a>
                                    <form action="../Controller/VetController.php" method="POST" onsubmit="return confirm('Delete this emergency guide?');">
                                        <input type="hidden" name="action" value="delete_emergency">
                                        <input type="hidden" name="id" value="<?php echo (int)$guide["id"]; ?>">
                                        <input type="hidden" name="redirect_to" value="account_manage.php">
                                        <button type="submit" class="delete-btn">Delete Post</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <h3>My Medical Guidance Posts</h3>

                <?php if (empty($vet_guidances)): ?>
                    <p class="no-posts">You have not posted any medical guidance yet.</p>
                <?php else: ?>
                    <?php foreach ($vet_guidances as $adv): ?>
                        <div class="post">
                            <?php if ($edit_type === "guidance" && $edit_id === (int)$adv["id"]): ?>
                                <form action="../Controller/VetController.php" method="POST" class="edit-form">
                                    <input type="hidden" name="action" value="edit_guidance">
                                    <input type="hidden" name="id" value="<?php echo (int)$adv["id"]; ?>">
                                    <input type="hidden" name="redirect_to" value="account_manage.php">

                                    <label>Title / Topic:</label>
                                    <input type="text" name="title" value="<?php echo htmlspecialchars($adv["title"]); ?>" style="width:100%; padding:8px; box-sizing:border-box;" required>

                                    <label>Urgency Level:</label>
                                    <select name="urgency_level" required>
                                        <option value="Normal Care" <?php if ($adv["urgency_level"] === "Normal Care") echo "selected"; ?>>Normal Care</option>
                                        <option value="Clinic Visit Recommended" <?php if ($adv["urgency_level"] === "Clinic Visit Recommended") echo "selected"; ?>>Clinic Visit Recommended</option>
                                        <option value="Urgent Attention" <?php if ($adv["urgency_level"] === "Urgent Attention") echo "selected"; ?>>Urgent Attention</option>
                                    </select>

                                    <label>Medical Advice:</label>
                                    <textarea name="advice" rows="4" required><?php echo htmlspecialchars($adv["advice"]); ?></textarea>

                                    <div class="post-actions">
                                        <button type="submit">Save Changes</button>
                                        <a href="account_manage.php" class="cancel-btn">Cancel</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <h4><?php echo htmlspecialchars($adv["title"]); ?></h4>
                                <p><strong>Urgency:</strong> <?php echo htmlspecialchars($adv["urgency_level"]); ?></p>
                                <p><?php echo htmlspecialchars($adv["advice"]); ?></p>
                                <p class="post-time">Posted: <?php echo htmlspecialchars($adv["created_at"]); ?></p>

                                <div class="post-actions">
                                    <a href="account_manage.php?type=guidance&edit_id=<?php echo (int)$adv["id"]; ?>" class="edit-btn">Edit Post</a>
                                    <form action="../Controller/VetController.php" method="POST" onsubmit="return confirm('Delete this medical guidance?');">
                                        <input type="hidden" name="action" value="delete_guidance">
                                        <input type="hidden" name="id" value="<?php echo (int)$adv["id"]; ?>">
                                        <input type="hidden" name="redirect_to" value="account_manage.php">
                                        <button type="submit" class="delete-btn">Delete Post</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php else: ?>
                <h3>My Posts</h3>

                <?php if (empty($my_posts)): ?>
                    <p class="no-posts">You have not posted any rescue requests yet.</p>
                <?php else: ?>
                    <?php foreach ($my_posts as $post): ?>
                        <div class="post">
                            <?php if ($edit_id === (int)$post["id"]): ?>
                                <form action="../Controller/RescueController.php" method="POST" enctype="multipart/form-data" class="edit-form">
                                    <input type="hidden" name="action" value="edit_rescue">
                                    <input type="hidden" name="id" value="<?php echo (int)$post["id"]; ?>">

                                    <label>Animal Type:</label>
                                    <select name="animal" required>
                                        <option value="Dog" <?php if ($post["animal_type"] === "Dog") echo "selected"; ?>>Dog</option>
                                        <option value="Cat" <?php if ($post["animal_type"] === "Cat") echo "selected"; ?>>Cat</option>
                                        <option value="Other" <?php if ($post["animal_type"] === "Other") echo "selected"; ?>>Other</option>
                                    </select>

                                    <label>Description:</label>
                                    <textarea name="description" rows="4" required><?php echo htmlspecialchars($post["description"]); ?></textarea>

                                    <label>Change Photo (optional):</label>
                                    <input type="file" name="photo" accept="image/*">

                                    <div class="post-actions">
                                        <button type="submit">Save Changes</button>
                                        <a href="account_manage.php" class="cancel-btn">Cancel</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <?php if (!empty($post["photo"])): ?>
                                    <img src="<?php echo htmlspecialchars($post["photo"]); ?>" alt="Animal Photo" class="post-img">
                                <?php endif; ?>
                                <h4>Animal: <?php echo htmlspecialchars($post["animal_type"]); ?></h4>
                                <p><?php echo htmlspecialchars($post["description"]); ?></p>
                                <p class="post-time">Posted: <?php echo htmlspecialchars($post["created_at"]); ?></p>

                                <div class="post-actions">
                                    <a href="account_manage.php?edit_id=<?php echo (int)$post["id"]; ?>" class="edit-btn">Edit Post</a>

                                    <form action="../Controller/RescueController.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                        <input type="hidden" name="action" value="delete_rescue">
                                        <input type="hidden" name="id" value="<?php echo (int)$post["id"]; ?>">
                                        <button type="submit" class="delete-btn">Delete Post</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>

        </div>

    </div>

</body>
</html>
