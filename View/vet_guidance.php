<!DOCTYPE html>
<html>

<head>
    <title>Medical Guidance</title>
    <link rel="stylesheet" href="../css/vet_guidance.css">
</head>

<body>

    <h1>Havenly Tails</h1>

    <h2>Veterinarian & Animal Healthcare</h2>

    <div class="layout">

        <div class="sidebar">
            <a href="vet_awareness.php">Healthcare Awareness</a>
            <a href="vet_consultation.php">Vet Consultation</a>
            <a href="pet_problem_share.php">Share Pet Problem</a>
            <a href="vet_guidance.php">Medical Guidance</a>
            <a href="emergency_care.php">Emergency Care</a>
            <a href="../Controller/VetController.php?action=vet_logout">Vet Logout</a>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>

        <div class="container">

            <h3>Review Submitted Problems & Give Medical Advice</h3>

            <div class="post">
                <h4>Case #101: Milo (Cat - 1.5 Years)</h4>
                <img src="../images/adopt_me_cat.gif" alt="Submitted Pet Photo">
                <p><strong>Submitted By:</strong> Nadia Islam</p>
                <p><strong>Symptoms:</strong> Red rash near the left ear, hair loss, and continuous scratching for 3 days.</p>
                <p><strong>Status:</strong> Pending Vet Review</p>

                <form>
                    <label>Urgency Level:</label>
                    <select>
                        <option value="Normal">Normal Care</option>
                        <option value="Clinic Visit">Clinic Visit Recommended</option>
                        <option value="Urgent">Urgent Attention</option>
                    </select>

                    <label>Medical Advice:</label>
                    <textarea rows="3" placeholder="Write diagnosis notes, care steps, and medication advice"></textarea>

                    <button type="button">Submit Medical Advice</button>
                </form>
            </div>

            <div class="post">
                <h4>Case #102: Buddy (Dog - 3 Years)</h4>
                <img src="../images/img2.jpg" alt="Submitted Pet Photo">
                <p><strong>Submitted By:</strong> Karim Hasan</p>
                <p><strong>Symptoms:</strong> Limping on front right paw after running in the park, mild swelling.</p>
                <p><strong>Status:</strong> Reviewed</p>

                <div class="advice-box">
                    <p><strong>Veterinarian Advice (Dr. Tanvir Ahmed):</strong></p>
                    <p>Restrict running and jumping for 48 hours. Apply a cool cloth for 10 minutes twice a day. Visit a clinic for an X-ray if swelling increases.</p>
                </div>
            </div>

        </div>

    </div>

</body>
</html>
