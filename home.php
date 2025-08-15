<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

// Retrieve user data from session
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <style>
     body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    height: 100vh;
    background-color: #ffffff;
    overflow: hidden; /* Prevent scrollbar */
    display: flex;
    flex-direction: column;
}

.container {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.site-name-bar {
    background-color: #007BFF;
    color: white;
    padding: 10px;
    text-align: center;
    animation: backgroundColorChange 5s infinite alternate; /* Animation for background color change */
}

@keyframes backgroundColorChange {
    0% { background-color: #007BFF; }
    100% { background-color: #0056b3; }
}

.header {
    background-color: #0056b3;
    color: white;
    padding: 10px;
}

.header nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    justify-content: center;
}

.header nav ul li {
    margin: 0 15px;
}

.header nav ul li a {
    color: white;
    text-decoration: none;
}

.main-content {
    display: flex;
    flex: 1;
    margin-top: 10px;
    overflow: hidden;
}

.user-details {
    background-color: #ffffff;
    border: 1px solid #ddd;
    padding: 20px;
    width: 25%;
    box-sizing: border-box;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
    text-align: center;
    margin-right: 10px;
    transform: translateX(-100%); /* Start off-screen */
    animation: slideIn 1s forwards; /* Slide-in animation */
}

@keyframes slideIn {
    to {
        transform: translateX(0);
    }
}

.frames-container {
    display: flex;
    flex-direction: column;
    width: calc(75% - 80px); /* Adjusted to make space for animation and margins */
    box-sizing: border-box;
    transition: width 0.3s ease; /* Smooth transition for width adjustment */
}

.frame {
    background-color: #ffffff;
    border: 1px solid #ddd;
    padding: 20px;
    margin-bottom: 10px; /* Reduced margin to decrease gap between frames */
    text-align: center;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    flex: 1;
    transition: background-color 0.3s ease, transform 0.3s ease; /* Smooth transition for background color and scale effect */
}

.frame:hover {
    background-color: #f0f8ff; /* Light blue background on hover */
    transform: scale(1.02); /* Slightly scale up on hover */
}

.animation-container {
    width: 20%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden; /* Ensure no overflow issue */
    height: 400px; /* Set a fixed height if needed */
    margin-top: 3cm; /* Adjust this value to move the animation down */
    transition: width 0.3s ease; /* Smooth transition for width adjustment */
}

.animation {
    width: 100%;
    height: 100%;
    animation: changeAnimation 9s infinite; /* 3 GIFs, each displayed for 3 seconds */
    background-size: cover; /* Adjusted for better visibility */
    background-repeat: no-repeat;
    background-position: center;
}

@keyframes changeAnimation {
    0%, 33.33% {
        background-image: url('appointment.gif');
    }
    33.34%, 66.66% {
        background-image: url('prescription.gif');
    }
    66.67%, 100% {
        background-image: url('xray.gif');
    }
}

button {
    background-color: #007BFF;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease; /* Smooth transition for button color change */
}

button:hover {
    background-color: #0056b3;
}

.custom-file-upload {
    position: relative;
    display: inline-block;
}

.custom-file-upload label {
    background-color: #007BFF;
    color: white;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    display: inline-block;
    margin-bottom: 10px;
}

.custom-file-upload input[type="file"] {
    display: none;
}

    </style>
</head>
<body>
    <div class="container">
        <!-- Website Name Bar -->
        <header class="site-name-bar">
            <h1>My Medical Website</h1>
        </header>

        <!-- Navigation Bar -->
        <header class="header">
            <nav>
                <ul>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <div class="user-details">
                <h2>User Details</h2>
                <?php if (!empty($_SESSION['user']['profile_photo'])): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['user']['profile_photo']); ?>" alt="Profile Picture" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                <?php else: ?>
                    <img src="http://localhost/project1/images/profile.png" alt="Default Profile Picture" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                <?php endif; ?>

                <form action="upload_profile_photo.php" method="post" enctype="multipart/form-data">
                    <div class="custom-file-upload">
                        <label for="fileUpload">Choose File</label>
                        <input type="file" name="profilePhoto" id="fileUpload" accept="image/*" required>
                    </div>
                    <button type="submit">Upload Photo</button>
                </form>

                <p><strong>First Name:</strong> <?php echo htmlspecialchars($_SESSION['user']['first_name']); ?></p>
                <p><strong>Last Name:</strong> <?php echo htmlspecialchars($_SESSION['user']['last_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>
                <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($_SESSION['user']['dob']); ?></p>
                <p><strong>Blood Group:</strong> <?php echo htmlspecialchars($_SESSION['user']['blood_group']); ?></p>
            </div>

            <div class="frames-container">
                <section class="frame appointments">
                    <h2>Appointments</h2>
                    <a href="appointments.php">
                        <button>View Appointments</button>
                    </a>
                </section>

                <section class="frame prescriptions">
                    <h2>Prescriptions</h2>
                    <a href="prescriptions.php">
                        <button>View Prescriptions</button>
                    </a>
                </section>

                <section class="frame reports">
                    <h2>Reports</h2>
                    <a href="reports.php">
                        <button>View Reports</button>
                    </a>
                </section>
            </div>

            <div class="animation-container">
                <div class="animation"></div>
            </div>
        </main>
    </div>
</body>
</html>