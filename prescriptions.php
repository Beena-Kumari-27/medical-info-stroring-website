<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    echo 'User not logged in.';
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "root", "medlife1");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];

    // Define upload directory
    $uploadDir = 'uploads/prescriptions/';
    $filePath = $uploadDir . basename($file['name']);

    // Move the uploaded file to the designated directory
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        // Insert file details into the database
        $userId = $_SESSION['user']['id']; // Get the logged-in user's ID
        $uploadDate = date('Y-m-d'); // Get current date
        
        $sql = "INSERT INTO prescription_images (user_id, image_url, upload_date) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $userId, $filePath, $uploadDate);  // Bind values to the SQL query

        if ($stmt->execute()) {
            echo "File uploaded and stored successfully!";
        } else {
            echo "Error uploading file: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo 'File upload failed.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescriptions</title>
    <link rel="stylesheet" href="prescriptions.css"> <!-- Link to your CSS -->
</head>
<body>
    <div class="container">
        <!-- Prescriptions Heading -->
        <header class="page-header">
            <h1>Prescriptions</h1>
        </header>

        <!-- User Details Frame -->
        <section class="user-details">
            <h2>User Details</h2>
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($_SESSION['user']['first_name']); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($_SESSION['user']['last_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($_SESSION['user']['dob']); ?></p>
            <p><strong>Blood Group:</strong> <?php echo htmlspecialchars($_SESSION['user']['blood_group']); ?></p>
        </section>

        <!-- Upload New Button -->
        <section class="upload-section">
            <button class="upload-button" onclick="document.getElementById('file-upload').click();">Upload New</button>
            <form action="prescriptions.php" method="POST" enctype="multipart/form-data">
                <input type="file" id="file-upload" name="file" style="display: none;" onchange="this.form.submit()" />
            </form>
        </section>

        <!-- Table of Uploaded Files -->
        <section class="files-section">
            <h2>Uploaded Files</h2>
            <table id="files-table">
                <thead>
                    <tr>
                        <th style="width: 30%;">Date</th>
                        <th style="width: 50%;">File</th>
                        <th style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch files from the database for the logged-in user
                    $userId = $_SESSION['user']['id'];

                    $sql = "SELECT * FROM prescription_images WHERE user_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $userId);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Display files in the table
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['upload_date']) . "</td>";
                        echo "<td><a href='" . htmlspecialchars($row['image_url']) . "' target='_blank'>" . basename($row['image_url']) . "</a></td>";
                        echo "<td>";
                        echo "<button class='open-button' onclick=\"window.open('" . htmlspecialchars($row['image_url']) . "', '_blank')\">Open</button>";
                        echo "<button class='remove-button' onclick=\"removeFile(" . $row['id'] . ")\">Remove</button>";
                        echo "</td>";
                        echo "</tr>";
                    }

                    $stmt->close();
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        // JavaScript to handle the file removal from the table
        function removeFile(fileId) {
            if (confirm("Are you sure you want to remove this file?")) {
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "remove_file.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        // Reload the page or update the table
                        location.reload();
                    }
                };
                xhr.send("file_id=" + fileId);
            }
        }
    </script>
</body>
</html>
