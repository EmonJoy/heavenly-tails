<?php
session_start();
include_once __DIR__ . "/../Model/Veterinarian.php";

if (!isset($_SESSION["user_mail"]) && !isset($_SESSION["user_license"])) {
    header("Location: login.php");
    exit();
}

$is_vet = !empty($_SESSION["user_license"]) && !isset($_SESSION["user_mail"]);
$awareness_posts = getAllAwarenessPosts($conn);
$edit_id = isset($_GET["edit_id"]) ? (int)$_GET["edit_id"] : 0;
?>
<!DOCTYPE html>
<html>

<head>
    <title>Animal Healthcare Awareness</title>
    <link rel="stylesheet" href="../css/vet_awareness.css">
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

            <h3>Publish Healthcare Awareness</h3>

            <?php if ($is_vet): ?>
                <form action="../Controller/VetController.php" method="POST">
                    <input type="hidden" name="action" value="publish_awareness">

                    <label>Article Title:</label>
                    <input type="text" name="title" placeholder="Enter article title" required>

                    <label>Category:</label>
                    <select name="category" required>
                        <option value="">Select category</option>
                        <option value="Care Tips">Animal Care Tips</option>
                        <option value="Disease Prevention">Disease Prevention</option>
                        <option value="Vaccination">Vaccination Information</option>
                        <option value="Safety Guidelines">Safety Guidelines</option>
                    </select>

                    <label>Animal Type:</label>
                    <select name="animal_type" required>
                        <option value="">Select animal type</option>
                        <option value="Dog">Dog</option>
                        <option value="Cat">Cat</option>
                        <option value="Bird">Bird</option>
                        <option value="All Pets">All Pets</option>
                    </select>

                    <label>Details &amp; Guidelines:</label>
                    <textarea name="details" rows="4" placeholder="Write care tips, prevention steps, or vaccination details" required></textarea>

                    <button type="submit">Publish Post</button>

                </form>
            <?php else: ?>
                <div class="post">
                    <p>Only licensed veterinarians can publish healthcare awareness posts. Please <a href="vet_login.php">login as a Veterinarian</a> to publish.</p>
                </div>
            <?php endif; ?>

            <h3>Published Awareness Posts</h3>

            <?php if (empty($awareness_posts)): ?>
                <div class="post">
                    <p>No awareness posts published yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($awareness_posts as $post): ?>
                    <div class="post">
                        <?php if ($is_vet && $edit_id === (int)$post["id"] && $post["vet_license"] === $_SESSION["user_license"]): ?>
                            <form action="../Controller/VetController.php" method="POST">
                                <input type="hidden" name="action" value="edit_awareness">
                                <input type="hidden" name="id" value="<?php echo (int)$post["id"]; ?>">
                                <input type="hidden" name="redirect_to" value="vet_awareness.php">

                                <label>Article Title:</label>
                                <input type="text" name="title" value="<?php echo htmlspecialchars($post["title"]); ?>" required>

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

                                <label>Details &amp; Guidelines:</label>
                                <textarea name="details" rows="4" required><?php echo htmlspecialchars($post["details"]); ?></textarea>

                                <button type="submit">Save Changes</button>
                                <a href="vet_awareness.php" style="margin-left: 10px; color: #355c4b;">Cancel</a>
                            </form>
                        <?php else: ?>
                            <h4><?php echo htmlspecialchars($post["title"]); ?></h4>
                            <p>Category: <?php echo htmlspecialchars($post["category"]); ?></p>
                            <p>Animal Type: <?php echo htmlspecialchars($post["animal_type"]); ?></p>
                            <p><?php echo htmlspecialchars($post["details"]); ?></p>
                            <p><small>Published by: <?php echo htmlspecialchars($post["fullname"] ?: $post["vet_license"]); ?> | <?php echo htmlspecialchars($post["created_at"]); ?></small></p>

                            <?php if ($is_vet && $post["vet_license"] === $_SESSION["user_license"]): ?>
                                <div style="margin-top: 10px;">
                                    <a href="vet_awareness.php?edit_id=<?php echo (int)$post["id"]; ?>" style="color: #355c4b; font-weight: bold; margin-right: 12px;">Edit</a>
                                    <form action="../Controller/VetController.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this awareness post?');">
                                        <input type="hidden" name="action" value="delete_awareness">
                                        <input type="hidden" name="id" value="<?php echo (int)$post["id"]; ?>">
                                        <input type="hidden" name="redirect_to" value="vet_awareness.php">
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
