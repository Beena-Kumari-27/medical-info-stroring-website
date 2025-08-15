<?php
// Replace these variables with your actual database credentials
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "medlife1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$password = $_POST['password']; // Plain text password
$dob = $_POST['dob'];
$bloodGroup = $_POST['bloodGroup'];
$username = $_POST['username']; // Get username from form

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Prepare and bind
$sql = "INSERT INTO users2(username, password, first_name, last_name, email, dob, blood_group) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $username, $hashedPassword, $firstName, $lastName, $email, $dob, $bloodGroup);

// Execute statement
if ($stmt->execute()) {
    // Redirect to login page after successful signup
    header("Location: login.html");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
