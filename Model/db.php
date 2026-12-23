<?php
$host = "localhost";
$user = "root";
$password = "";
$dbName = "heavenly_tails";

// Connect to MySQL
$conn = mysqli_connect($host, $user, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbName";
if ($conn->query($sql) !== TRUE) {
    die("Error creating database: " . $conn->error);
}

// Select the database
mysqli_select_db($conn, $dbName);


//CREATE general_users TABLE

$generalUsersTable = "CREATE TABLE IF NOT EXISTS general_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    gender ENUM('male','female','other') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($generalUsersTable) !== TRUE) {
    die("Error creating general_users table: " . $conn->error);
}


//CREATE vet_users TABLE

$vetUsersTable = "CREATE TABLE IF NOT EXISTS vet_users (
    vet_id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    qualification VARCHAR(100) NOT NULL DEFAULT '',
    license_number VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    clinic_name VARCHAR(100) DEFAULT NULL
)";

if ($conn->query($vetUsersTable) !== TRUE) {
    die("Error creating vet_users table: " . $conn->error);
}


//CREATE employees TABLE

$employeeTable = "CREATE TABLE IF NOT EXISTS employees (
    employee_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    date_of_birth DATE NOT NULL,
    role VARCHAR(50) NOT NULL,
    department VARCHAR(50) NOT NULL,
    qualification VARCHAR(100),
    phone VARCHAR(15),
    email VARCHAR(100) UNIQUE,
    address TEXT,
    salary DECIMAL(10,2) NOT NULL,
    joining_date DATE NOT NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($employeeTable) !== TRUE) {
    die("Error creating employees table: " . $conn->error);
}


//CREATE registrations TABLE

$registrationTable = "CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'parent', 'teacher', 'professional') NOT NULL,
    track ENUM('creative-coding', 'ui-ux', 'ai-fundamentals', 'foundations') NOT NULL,
    start_date DATE NOT NULL,
    notes TEXT,
    terms_accepted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($registrationTable) !== TRUE) {
    die("Error creating registrations table: " . $conn->error);
}


//INSERT DATA INTO employees




//INSERT DATA INTO registrations


//CREATE rescue_requests TABLE

$rescueTable = "CREATE TABLE IF NOT EXISTS rescue_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_email VARCHAR(150) NOT NULL,
    animal_type VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    photo LONGTEXT NOT NULL,
    share_phone TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($rescueTable) !== TRUE) {
    die("Error creating rescue_requests table: " . $conn->error);
}

$colCheck = $conn->query("SHOW COLUMNS FROM rescue_requests LIKE 'share_phone'");
if ($colCheck && $colCheck->num_rows === 0) {
    $conn->query("ALTER TABLE rescue_requests ADD COLUMN share_phone TINYINT(1) DEFAULT 0");
}

$photoColCheck = $conn->query("SHOW COLUMNS FROM rescue_requests LIKE 'photo'");
if ($photoColCheck && $row = $photoColCheck->fetch_assoc()) {
    if (stripos($row["Type"], "varchar") !== false) {
        $conn->query("ALTER TABLE rescue_requests MODIFY COLUMN photo LONGTEXT NOT NULL");
    }
}


//CREATE awareness_posts TABLE

$awarenessTable = "CREATE TABLE IF NOT EXISTS awareness_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_license VARCHAR(100) NOT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(100) NOT NULL,
    animal_type VARCHAR(50) NOT NULL,
    details TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($awarenessTable) !== TRUE) {
    die("Error creating awareness_posts table: " . $conn->error);
}


//CREATE vet_appointments TABLE

$appointmentTable = "CREATE TABLE IF NOT EXISTS vet_appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_id INT NOT NULL,
    user_email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($appointmentTable) !== TRUE) {
    die("Error creating vet_appointments table: " . $conn->error);
}


//CREATE emergency_guides TABLE

$emergencyTable = "CREATE TABLE IF NOT EXISTS emergency_guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_license VARCHAR(100) NOT NULL,
    situation VARCHAR(200) NOT NULL,
    first_aid TEXT NOT NULL,
    urgent_care TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($emergencyTable) !== TRUE) {
    die("Error creating emergency_guides table: " . $conn->error);
}


//CREATE medical_guidance TABLE

$guidanceTable = "CREATE TABLE IF NOT EXISTS medical_guidance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_license VARCHAR(100) NOT NULL,
    title VARCHAR(200) NOT NULL,
    urgency_level VARCHAR(50) NOT NULL,
    advice TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($guidanceTable) !== TRUE) {
    die("Error creating medical_guidance table: " . $conn->error);
}

?>
