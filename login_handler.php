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

// Start session
session_start();

// Get form data and sanitize it
$input_username = $conn->real_escape_string($_POST['username']);
$input_password = $_POST['password']; // Plain text password

// Prepare and bind
$sql = "SELECT id, first_name, last_name, email, dob, blood_group, password FROM users2 WHERE username = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $input_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify the password
    if (password_verify($input_password, $user['password'])) {
        // Store user data in session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'dob' => $user['dob'],
            'blood_group' => $user['blood_group']
        ];

        // Redirect to home page
        header("Location: home.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }
} else {
    echo "Invalid username or password.";
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
