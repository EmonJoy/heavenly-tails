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
            <a href="pet_problem_share.php">Share Pet Problem</a>
            <a href="vet_guidance.php">Medical Guidance</a>
            <a href="emergency_care.php">Emergency Care</a>
            <a href="../Controller/VetController.php?action=vet_logout">Vet Logout</a>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>

        <div class="container">

            <h3>Publish Healthcare Awareness</h3>

            <form>

                <label>Article Title:</label>
                <input type="text" placeholder="Enter article title">

                <label>Category:</label>
                <select>
                    <option value="">Select category</option>
                    <option value="Care Tips">Animal Care Tips</option>
                    <option value="Disease Prevention">Disease Prevention</option>
                    <option value="Vaccination">Vaccination Information</option>
                    <option value="Safety Guidelines">Safety Guidelines</option>
                </select>

                <label>Animal Type:</label>
                <select>
                    <option value="">Select animal type</option>
                    <option value="Dog">Dog</option>
                    <option value="Cat">Cat</option>
                    <option value="Bird">Bird</option>
                    <option value="All Pets">All Pets</option>
                </select>

                <label>Details &amp; Guidelines:</label>
                <textarea rows="4" placeholder="Write care tips, prevention steps, or vaccination details"></textarea>

                <button type="button">Publish Post</button>

            </form>

            <h3>Published Awareness Posts</h3>

            <div class="post">
                <h4>Essential Vaccination Schedule for Dogs and Cats</h4>
                <p>Category: Vaccination Information</p>
                <p>Animal Type: Dog, Cat</p>
                <p>Puppies and kittens should start core vaccinations at 6 to 8 weeks of age, including rabies and distemper boosters every year.</p>
            </div>

            <div class="post">
                <h4>Daily Hygiene and Disease Prevention Tips</h4>
                <p>Category: Disease Prevention</p>
                <p>Animal Type: All Pets</p>
                <p>Keep food and water bowls clean, provide fresh drinking water daily, and schedule regular deworming and flea control checkups.</p>
            </div>

            <div class="post">
                <h4>Home Safety Guidelines for Indoor Pets</h4>
                <p>Category: Safety Guidelines</p>
                <p>Animal Type: All Pets</p>
                <p>Keep chocolate, onions, household cleaners, and sharp objects away from pets to prevent accidental poisoning or injury.</p>
            </div>

        </div>

    </div>

</body>
</html>
