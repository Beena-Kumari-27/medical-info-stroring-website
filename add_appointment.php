<?php
session_start();

// Check if user ID is set in the session
if (!isset($_SESSION['user']['id'])) {
    die('User ID is not set in the session.');
}

// Retrieve user ID from session
$user_id = $_SESSION['user']['id'];

// Connect to the database (make sure to replace with your actual connection details)
$mysqli = new mysqli('localhost', 'root', 'rootb', 'medlife_db');

// Check connection
if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

// Retrieve form data (make sure to validate and sanitize input in production)
$appointment_date = $_POST['date'];
$appointment_time = $_POST['time'];
$hospital = $_POST['hospital'];

// Prepare and execute SQL query
$sql = "INSERT INTO appointments (id, date, time, hospital) VALUES (?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die('Prepare failed: ' . $mysqli->error);
}

$stmt->bind_param("isss", $user_id, $appointment_date, $appointment_time, $hospital);

if (!$stmt->execute()) {
    die('Execute failed: ' . $stmt->error);
}

// Close the statement and connection
$stmt->close();
$mysqli->close();

echo 'Appointment added successfully!';

header('Location: /path/to/appointments.php');
exit;
?>
