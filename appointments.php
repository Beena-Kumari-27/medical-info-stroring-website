<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    echo 'User not logged in.';
    exit();
}

// Retrieve user ID from session
$id = $_SESSION['user']['id'];

// Database connection
$mysqli = new mysqli("localhost", "root", "root", "medlife1");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Handle form submission for adding a new appointment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $hospital = $_POST['hospital'];

    $insert_sql = "INSERT INTO appointments (id, date, time, hospital) VALUES (?, ?, ?, ?)";
    $insert_stmt = $mysqli->prepare($insert_sql);
    if (!$insert_stmt) {
        die('Prepare failed: ' . $mysqli->error);
    }

    $insert_stmt->bind_param("isss", $id, $date, $time, $hospital);

    if (!$insert_stmt->execute()) {
        die('Execute failed: ' . $insert_stmt->error);
    }

    $insert_stmt->close();
}

// Initialize $appointments as an empty array to prevent undefined variable errors
$appointments = [];

// Query to get appointments for the logged-in user
$sql = "SELECT date, time, hospital FROM appointments WHERE id = ?";
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    die('Prepare failed: ' . $mysqli->error);
}

$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    die('Execute failed: ' . $stmt->error);
}

$result = $stmt->get_result();

// Fetch appointments into an array
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

// Close the statement and connection
$stmt->close();
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f9ff;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
            animation: fadeIn 1s ease-in-out;
        }

        form {
            display: flex;
            flex-direction: column;
            max-width: 400px;
            margin: 0 auto 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            animation: slideIn 1s ease-in-out;
        }

        form label {
            margin-bottom: 8px;
            color: #555;
        }

        form input[type="date"],
        form input[type="time"],
        form input[type="text"],
        form input[type="submit"] {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            border: 1px solid #ccc;
            width: 100%;
            font-size: 16px;
        }

        form input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form input[type="submit"]:hover {
            background-color: #0056b3;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            margin-top: 20px;
            animation: fadeIn 1.5s ease-in-out;
        }

        table, th, td {
            border: 1px solid #007bff;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        td {
            background-color: #f8fbff;
            color: #333;
        }

        .appointment-section {
            margin-top: 40px;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Hover effect for table rows */
        tr:hover {
            background-color: #e9f1ff;
            transition: background-color 0.3s ease;
        }
    </style>
</head>
<body>

<h2>Add New Appointment</h2>
<form method="POST" action="">
    <label for="date">Date:</label>
    <input type="date" id="date" name="date" required><br>

    <label for="time">Time:</label>
    <input type="time" id="time" name="time" required><br>

    <label for="hospital">Hospital:</label>
    <input type="text" id="hospital" name="hospital" required><br>

    <input type="submit" value="Add Appointment">
</form>

<h2>Previous Appointments</h2>
<div class="appointment-section">
    <?php if (count($appointments) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Hospital</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appointment): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($appointment['date']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['time']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['hospital']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center;">No previous appointments found.</p>
    <?php endif; ?>
</div>

</body>
</html>
