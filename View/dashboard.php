<?php
session_start();
include_once __DIR__ . "/../Model/Rescue.php";
include_once __DIR__ . "/../Model/Veterinarian.php";

if (!isset($_SESSION["user_mail"]) && !isset($_SESSION["user_license"])) {
    header("Location: login.php");
    exit();
}

$is_vet = !empty($_SESSION["user_license"]) && !isset($_SESSION["user_mail"]);
$rescue_requests = getAllRescueRequests($conn);
$awareness_posts = getAllAwarenessPosts($conn);
$emergency_guides = getAllEmergencyGuides($conn);
$medical_guidances = getAllMedicalGuidance($conn);

$feed_items = [];
foreach ($rescue_requests as $row) {
    $row["feed_type"] = "rescue";
    $feed_items[] = $row;
}
foreach ($awareness_posts as $post) {
    $post["feed_type"] = "awareness";
    $feed_items[] = $post;
}
foreach ($emergency_guides as $guide) {
    $guide["feed_type"] = "emergency";
    $feed_items[] = $guide;
}
foreach ($medical_guidances as $guidance) {
    $guidance["feed_type"] = "guidance";
    $feed_items[] = $guidance;
}

usort($feed_items, function ($a, $b) {
    return strtotime($b["created_at"]) - strtotime($a["created_at"]);
});

$msg = $_GET["msg"] ?? "";
$err = $_GET["err"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css?v=<?php echo filemtime('../css/dashboard.css'); ?>">
</head>
<body>

    <table align="center" cellpadding="10">
        <td><a href="dashboard.php">Home</a></td>
        <td><a href="req_submit.php">Submit a rescue request</a></td>
        <td><a href="vet_awareness.php">Vet Care</a></td>
        <td><a href="account_manage.php">Profile</a></td>
        <?php if ($is_vet): ?>
            <td><a href="../Controller/VetController.php?action=vet_logout">Logout</a></td>
        <?php else: ?>
            <td><a href="../Controller/AuthController.php?action=logout">Logout</a></td>
        <?php endif; ?>
    </table>

    <center>
        <h1>Animal Reports</h1>
    </center>

    <?php if ($msg === "mail_sent"): ?>
        <div class="success-msg">Mail sent successfully!</div>
    <?php elseif ($err === "mail_failed"): ?>
        <div class="error-msg">Appointment saved, but mail could not be sent.</div>
    <?php endif; ?>

    <div class="reports-container">
        <?php if (empty($feed_items)): ?>
            <p class="no-reports">No posts submitted yet.</p>
        <?php else: ?>
            <?php foreach ($feed_items as $index => $item): ?>
                <?php if ($item["feed_type"] === "rescue"): ?>
                    <?php
                        $contactEmail = $item["user_email"] ?? "";
                        $rawPhone = preg_replace("/[^0-9]/", "", $item["phone"] ?? "");
                        if (strlen($rawPhone) === 11 && strpos($rawPhone, "0") === 0) {
                            $rawPhone = "88" . $rawPhone;
                        }
                        $showWhatsapp = !empty($item["share_phone"]) && $rawPhone !== "";
                    ?>
                    <div class="report-card">
                        <div class="report-header">
                            <span class="report-author"><?php echo htmlspecialchars($item["fullname"] ?: $item["user_email"]); ?></span>
                            <span class="report-time"><?php echo htmlspecialchars($item["created_at"]); ?></span>
                        </div>
                        <p class="report-animal">Animal: <b><?php echo htmlspecialchars($item["animal_type"]); ?></b></p>
                        <p class="report-desc"><?php echo htmlspecialchars($item["description"]); ?></p>
                        <?php if (!empty($item["photo"])): ?>
                            <img src="<?php echo htmlspecialchars($item["photo"]); ?>" alt="Animal Photo">
                        <?php endif; ?>

                        <div class="contact-section">
                            <button type="button" class="contact-btn" onclick="toggleContact('contact-<?php echo $index; ?>')">Contact</button>
                            <div id="contact-<?php echo $index; ?>" class="contact-options" style="display: none;">
                                <?php if ($contactEmail !== ""): ?>
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo urlencode($contactEmail); ?>&su=<?php echo urlencode("Regarding Animal Rescue Request"); ?>" target="_blank" class="contact-link mail-link">Send Mail</a>
                                <?php endif; ?>
                                <?php if ($showWhatsapp): ?>
                                    <a href="https://wa.me/<?php echo htmlspecialchars($rawPhone); ?>" target="_blank" class="contact-link wa-link">Contact via WhatsApp</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php elseif ($item["feed_type"] === "awareness"): ?>
                    <div class="report-card">
                        <div class="report-header">
                            <span class="report-author"><?php echo htmlspecialchars($item["fullname"] ?: $item["vet_license"]); ?> (Vet)</span>
                            <span class="report-time"><?php echo htmlspecialchars($item["created_at"]); ?></span>
                        </div>
                        <p class="report-awareness">Healthcare Awareness - <b><?php echo htmlspecialchars($item["category"]); ?></b> (<?php echo htmlspecialchars($item["animal_type"]); ?>)</p>
                        <h4 class="awareness-title"><?php echo htmlspecialchars($item["title"]); ?></h4>
                        <p class="report-desc"><?php echo htmlspecialchars($item["details"]); ?></p>

                        <?php if (!empty($item["email"])): ?>
                            <div class="contact-section">
                                <button type="button" class="contact-btn" onclick="toggleContact('contact-<?php echo $index; ?>')">Contact</button>
                                <div id="contact-<?php echo $index; ?>" class="contact-options" style="display: none;">
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo urlencode($item["email"]); ?>&su=<?php echo urlencode("Regarding Healthcare Awareness"); ?>" target="_blank" class="contact-link mail-link">Send Mail</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php elseif ($item["feed_type"] === "emergency"): ?>
                    <div class="report-card">
                        <div class="report-header">
                            <span class="report-author"><?php echo htmlspecialchars($item["fullname"] ?: $item["vet_license"]); ?> (Vet)</span>
                            <span class="report-time"><?php echo htmlspecialchars($item["created_at"]); ?></span>
                        </div>
                        <p class="report-emergency">Emergency Care Guideline</p>
                        <h4 class="awareness-title"><?php echo htmlspecialchars($item["situation"]); ?></h4>
                        <p class="report-desc"><b>Immediate Action:</b> <?php echo htmlspecialchars($item["first_aid"]); ?></p>
                        <p class="report-desc"><b>Medical Attention:</b> <?php echo htmlspecialchars($item["urgent_care"]); ?></p>

                        <?php if (!empty($item["email"])): ?>
                            <div class="contact-section">
                                <button type="button" class="contact-btn" onclick="toggleContact('contact-<?php echo $index; ?>')">Contact</button>
                                <div id="contact-<?php echo $index; ?>" class="contact-options" style="display: none;">
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo urlencode($item["email"]); ?>&su=<?php echo urlencode("Regarding Emergency Care Guideline"); ?>" target="_blank" class="contact-link mail-link">Send Mail</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="report-card">
                        <div class="report-header">
                            <span class="report-author"><?php echo htmlspecialchars($item["fullname"] ?: $item["vet_license"]); ?> (Vet)</span>
                            <span class="report-time"><?php echo htmlspecialchars($item["created_at"]); ?></span>
                        </div>
                        <p class="report-guidance">Medical Guidance - <b><?php echo htmlspecialchars($item["urgency_level"]); ?></b></p>
                        <h4 class="awareness-title"><?php echo htmlspecialchars($item["title"]); ?></h4>
                        <p class="report-desc"><?php echo htmlspecialchars($item["advice"]); ?></p>

                        <?php if (!empty($item["email"])): ?>
                            <div class="contact-section">
                                <button type="button" class="contact-btn" onclick="toggleContact('contact-<?php echo $index; ?>')">Contact</button>
                                <div id="contact-<?php echo $index; ?>" class="contact-options" style="display: none;">
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo urlencode($item["email"]); ?>&su=<?php echo urlencode("Regarding Medical Guidance"); ?>" target="_blank" class="contact-link mail-link">Send Mail</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script>
        function toggleContact(id) {
            var box = document.getElementById(id);
            if (box.style.display === "none") {
                box.style.display = "flex";
            } else {
                box.style.display = "none";
            }
        }
    </script>

</body>
</html>
