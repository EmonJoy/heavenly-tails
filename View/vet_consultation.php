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
            <a href="pet_problem_share.php">Share Pet Problem</a>
            <a href="vet_guidance.php">Medical Guidance</a>
            <a href="emergency_care.php">Emergency Care</a>
            <a href="../Controller/VetController.php?action=vet_logout">Vet Logout</a>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>

        <div class="container">

            <h3>Veterinary Consultation Messages</h3>

            <div class="post">
                <h4>Available Veterinarians</h4>
                <p>Dr. Sadia Rahman - General Pet Care (Online)</p>
                <p>Dr. Tanvir Ahmed - Surgery & Emergency (Online)</p>
            </div>

            <form>
                <label>Select Veterinarian:</label>
                <select>
                    <option value="">Choose a veterinarian</option>
                    <option value="Dr. Sadia Rahman">Dr. Sadia Rahman</option>
                    <option value="Dr. Tanvir Ahmed">Dr. Tanvir Ahmed</option>
                </select>
            </form>

            <div class="chat-box">

                <div class="user-message">
                    <p><strong>Pet Owner (Rafiq):</strong></p>
                    <p>Hello Doctor, my cat has not been eating properly since yesterday morning and seems very tired.</p>
                </div>

                <div class="vet-message">
                    <p><strong>Dr. Sadia Rahman (Vet):</strong></p>
                    <p>Hello Rafiq. Please check if your cat is drinking water or has a fever. Avoid giving any human medicine.</p>
                </div>

                <div class="user-message">
                    <p><strong>Pet Owner (Rafiq):</strong></p>
                    <p>She drank a little water today, and her nose feels warm.</p>
                </div>

                <div class="vet-message">
                    <p><strong>Dr. Sadia Rahman (Vet):</strong></p>
                    <p>Keep her hydrated and monitor her temperature. If she refuses food for more than 24 hours, please bring her to a clinic.</p>
                </div>

            </div>

            <form>

                <label>Write a Message:</label>
                <textarea rows="3" placeholder="Type your message to the veterinarian or pet owner"></textarea>

                <button type="button">Send Message</button>

            </form>

        </div>

    </div>

</body>
</html>
