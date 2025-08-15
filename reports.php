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
    $uploadDir = 'uploads/reports/';

    // Check if the directory exists, create it if not
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);  // Create directory with proper permissions
    }

    // Define the path to save the file
    $filePath = $uploadDir . basename($file['name']);

    // Move the uploaded file to the designated directory
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        // Insert file details into the database
        $userId = $_SESSION['user']['id']; // Get the logged-in user's ID
        $uploadDate = date('Y-m-d'); // Get current date
        
        $sql = "INSERT INTO reports (user_id, file_path, upload_date) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $userId, $filePath, $uploadDate);  // Bind values to the SQL query

        if ($stmt->execute()) {
            echo "Report uploaded and stored successfully!";
        } else {
            echo "Error uploading report: " . $stmt->error;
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
    <title>Reports</title>
    <link rel="stylesheet" href="prescriptions.css"> <!-- Link to your CSS -->
</head>
<body>
    <div class="container">
        <!-- Reports Heading -->
        <header class="page-header">
            <h1>Reports</h1>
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
            <input type="file" id="file-upload" style="display: none;" onchange="uploadFile()" />
        </section>

        <!-- Table of Uploaded Files -->
        <section class="files-section">
            <h2>Uploaded Files</h2>
            <table id="files-table">
                <thead>
                    <tr>
                        <th style="width: 30%;">Date</th>
                        <th style="width: 70%;">File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch and display files from the database
                    $userId = $_SESSION['user']['id'];  // Get the logged-in user's ID
                    
                    $sql = "SELECT * FROM reports WHERE user_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $userId);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['upload_date']) . "</td>";
                        echo "<td><a href='" . htmlspecialchars($row['file_path']) . "' target='_blank'>" . basename($row['file_path']) . "</a></td>";
                        echo "</tr>";
                    }

                    $stmt->close();
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        function uploadFile() {
            const fileInput = document.getElementById('file-upload');
            const table = document.getElementById('files-table').getElementsByTagName('tbody')[0];

            const file = fileInput.files[0];
            if (file) {
                const date = new Date().toISOString().split('T')[0]; // Get current date in YYYY-MM-DD format
                const newRow = table.insertRow(); // Create a new row

                // Create date cell
                const dateCell = newRow.insertCell(0);
                dateCell.textContent = date;

                // Create file cell with link, open button, and remove button
                const fileCell = newRow.insertCell(1);
                const fileContainer = document.createElement('div');
                fileContainer.className = 'file-container';

                const fileLink = document.createElement('a');
                fileLink.href = URL.createObjectURL(file);
                fileLink.textContent = file.name;
                fileLink.target = '_blank';

                const openButton = document.createElement('button');
                openButton.textContent = 'Open';
                openButton.className = 'open-button';
                openButton.onclick = function() {
                    window.open(fileLink.href, '_blank');
                };

                const removeButton = document.createElement('button');
                removeButton.textContent = 'Remove';
                removeButton.className = 'remove-button';
                removeButton.onclick = function() {
                    table.deleteRow(newRow.rowIndex - 1);
                };

                fileContainer.appendChild(fileLink);
                fileContainer.appendChild(openButton);
                fileContainer.appendChild(removeButton);
                fileCell.appendChild(fileContainer);
            }
        }
    </script>
</body>
</html>
