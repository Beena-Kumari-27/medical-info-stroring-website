<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

// Database credentials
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

// Check if file was uploaded
if (isset($_FILES['profilePhoto']) && $_FILES['profilePhoto']['error'] == UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['profilePhoto']['tmp_name'];
    $fileName = $_FILES['profilePhoto']['name'];
    $fileSize = $_FILES['profilePhoto']['size'];
    $fileType = $_FILES['profilePhoto']['type'];

    // Ensure the file is an image
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($fileType, $allowedTypes)) {
        // Sanitize the file name
        $fileName = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $fileName); // Only allow alphanumeric characters, _, ., and -

        // Generate a unique file name
        $uniqueFileName = uniqid("profile_", true) . "_" . $fileName;

        // Define the upload directory
        $uploadDir = 'uploads/profile/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Create the directory if it doesn't exist
        }
        $filePath = $uploadDir . $uniqueFileName;

        // Move the uploaded file to the target directory
        if (move_uploaded_file($fileTmpPath, $filePath)) {
            // Update the user's profile photo in the database
            $userId = $_SESSION['user']['id']; // Get the user ID from session
            $sql = "UPDATE users2 SET profile_photo = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $filePath, $userId);

            if ($stmt->execute()) {
                // Update the session profile photo
                $_SESSION['user']['profile_photo'] = $filePath;

                // Redirect back to the home page
                header("Location: home.php");
                exit();
            } else {
                echo "Error updating profile photo: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error moving uploaded file.";
        }
    } else {
        echo "Invalid file type. Only JPEG, PNG, or GIF files are allowed.";
    }
} else {
    echo "No file uploaded or upload error.";
}

$conn->close();
?>
