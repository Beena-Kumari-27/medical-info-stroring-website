<?php
// Replace these variables with your actual database credentials
$servername = "localhost";
$username = "root";
$password = "rootb";
$dbname = "medlife_db";

// Create connection
$mysqli = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Get current time and time 3 hours from now
$current_time = new DateTime();
$reminder_time = $current_time->add(new DateInterval('PT3H'))->format('Y-m-d H:i:s');

// Query to get appointments in the next 3 hours
$sql = "SELECT a.id, a.date, a.time, a.hospital, u.email 
        FROM appointments a
        JOIN users u ON a.id = u.id
        WHERE CONCAT(a.date, ' ', a.time) BETWEEN ? AND ?";
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    die('Prepare failed: ' . $mysqli->error);
}

$future_time = $current_time->format('Y-m-d H:i:s');
$stmt->bind_param("ss", $future_time, $reminder_time);

if (!$stmt->execute()) {
    die('Execute failed: ' . $stmt->error);
}

$result = $stmt->get_result();

// Process each appointment and send email
while ($appointment = $result->fetch_assoc()) {
    $to = $appointment['email'];
    $subject = "Upcoming Appointment Reminder";
    $message = "Dear User,\n\nThis is a reminder that you have an appointment today at " . $appointment['time'] . " at " . $appointment['hospital'] . ".\n\nBest Regards,\nMedLife Team";
    $headers = "From: no-reply@yourwebsite.com";

    mail($to, $subject, $message, $headers);
}

// Close statement and connection
$stmt->close();
$mysqli->close();
?>
