<?php
session_start();
include_once __DIR__ . "/../Model/Veterinarian.php";

if (!isset($_SESSION["user_mail"]) && !isset($_SESSION["user_license"])) {
    header("Location: login.php");
    exit();
}

$is_vet = isset($_SESSION["user_license"]);
$vets = getAllVets($conn);
$appointment_counts = getVetAppointmentCounts($conn);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Veterinary Consultation</title>
    <link rel="stylesheet" href="../css/vet_consultation.css">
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

            <h3>Veterinary Consultation Messages</h3>

            <div class="post">
                <h4>Available Veterinarians</h4>
                <?php if (empty($vets)): ?>
                    <p>No veterinarians registered yet.</p>
                <?php else: ?>
                    <?php foreach ($vets as $vet): ?>
                        <p>
                            <strong><?php echo htmlspecialchars($vet["fullname"]); ?></strong>
                            <?php if (!empty($vet["specialization"])): ?>
                                - <?php echo htmlspecialchars($vet["specialization"]); ?>
                            <?php endif; ?>
                            <?php if (!empty($vet["clinic_name"])): ?>
                                (<?php echo htmlspecialchars($vet["clinic_name"]); ?>)
                            <?php endif; ?>
                        </p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="chat-box">
                <?php if (empty($appointment_counts)): ?>
                    <p>No consultation messages yet.</p>
                <?php else: ?>
                    <?php foreach ($appointment_counts as $item): ?>
                        <div class="vet-message">
                            <p>
                                <strong><?php echo htmlspecialchars($item["fullname"]); ?></strong>
                                <?php if (!empty($item["specialization"])): ?>
                                    (<?php echo htmlspecialchars($item["specialization"]); ?>)
                                <?php endif; ?>
                                - Appointments: <strong><?php echo (int)$item["total_appointments"]; ?></strong>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form action="../Controller/VetController.php" method="POST">
                <input type="hidden" name="action" value="send_consultation">

                <label>Select Veterinarian:</label>
                <select name="vet_id" required>
                    <option value="">Choose a veterinarian</option>
                    <?php foreach ($vets as $vet): ?>
                        <option value="<?php echo (int)$vet["vet_id"]; ?>">
                            <?php echo htmlspecialchars($vet["fullname"]); ?>
                            <?php if (!empty($vet["specialization"])) echo " - " . htmlspecialchars($vet["specialization"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Write a Message:</label>
                <textarea name="message" rows="3" placeholder="Type your message to the veterinarian" required></textarea>

                <button type="submit">Send Message</button>

            </form>

        </div>

    </div>

</body>
</html>
