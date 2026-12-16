<!DOCTYPE html>
<html>

<head>
    <title>Pet Image and Problem Sharing</title>
    <link rel="stylesheet" href="../css/pet_problem_share.css">
</head>

<body>

    <h1>Havenly Tails</h1>

    <h2>Veterinarian &amp; Animal Healthcare</h2>

    <div class="layout">

        <div class="sidebar">
            <a href="vet_awareness.php">Healthcare Awareness</a>
            <a href="vet_consultation.php">Vet Consultation</a>
            <a href="pet_problem_share.php">Share Pet Problem</a>
            <a href="vet_guidance.php">Medical Guidance</a>
            <a href="emergency_care.php">Emergency Care</a>
            <a href="vet_login.php">Vet Login / Register</a>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>

        <div class="container">

            <h3>Share Pet Photo &amp; Health Problem</h3>

            <form enctype="multipart/form-data">

                <label>Pet Name:</label>
                <input type="text" placeholder="Enter your pet's name">

                <label>Animal Type:</label>
                <select>
                    <option value="">Select animal type</option>
                    <option value="Dog">Dog</option>
                    <option value="Cat">Cat</option>
                    <option value="Bird">Bird</option>
                    <option value="Other">Other</option>
                </select>

                <label>Pet Age:</label>
                <input type="text" placeholder="Example: 2 years">

                <label>Upload Pet Photo:</label>
                <input type="file" accept="image/*">

                <label>Describe Health Issue or Symptoms:</label>
                <textarea rows="4" placeholder="Describe symptoms, duration, and any changes in behavior"></textarea>

                <button type="button">Submit Problem</button>

            </form>

            <h3>My Recent Submissions</h3>

            <div class="post">
                <h4>Milo (Cat - 1.5 Years)</h4>
                <p>Symptoms: Red rash near the left ear and frequent scratching for 3 days.</p>
                <p>Status: Waiting for Vet Review</p>
            </div>

        </div>

    </div>

</body>
</html>
