<?php
// api/submit.php

// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to sanitize input
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $fullName = isset($_POST['fullName']) ? sanitize($_POST['fullName']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize($_POST['phone']) : '';
    $dob = isset($_POST['dob']) ? sanitize($_POST['dob']) : '';
    $gender = isset($_POST['gender']) ? sanitize($_POST['gender']) : '';
    $course = isset($_POST['course']) ? sanitize($_POST['course']) : '';
    $address = isset($_POST['address']) ? sanitize($_POST['address']) : '';

    // Handle File Upload (Image)
    $photoDisplay = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES['photo']['name'];
        $filetype = $_FILES['photo']['type'];
        $filesize = $_FILES['photo']['size'];

        // Verify file extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if(!array_key_exists($ext, $allowed)) die("Error: Please select a valid file format.");

        // Verify file size - 5MB maximum
        $maxsize = 5 * 1024 * 1024;
        if($filesize > $maxsize) die("Error: File size is larger than the allowed limit.");

        // Read file content and convert to base64
        $fileContent = file_get_contents($_FILES['photo']['tmp_name']);
        $base64 = base64_encode($fileContent);
        $photoDisplay = '<img src="data:' . $filetype . ';base64,' . $base64 . '" alt="Student Photo" class="profile-photo">';
    } else {
        $photoDisplay = '<div class="no-photo">No photo uploaded</div>';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <!-- Link to the same stylesheet for consistency -->
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for the success page */
        .success-card {
            text-align: center;
        }
        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-color);
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }
        .no-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--text-muted);
            border: 2px dashed var(--border-color);
        }
        .data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            text-align: left;
            margin-top: 2rem;
            background: rgba(15, 23, 42, 0.4);
            padding: 2rem;
            border-radius: 16px;
        }
        .data-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        .data-label {
            color: var(--text-muted);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .data-value {
            color: var(--text-main);
            font-size: 1.1rem;
            font-weight: 500;
        }
        .success-icon {
            font-size: 3rem;
            color: var(--success-color);
            margin-bottom: 1rem;
        }
        .back-btn {
            display: inline-block;
            margin-top: 2rem;
            text-decoration: none;
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.1);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>
    <div class="background-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="container success-card">
        <div class="success-icon">✓</div>
        <h1>Registration Successful!</h1>
        <p>Thank you for submitting your application.</p>
        
        <div class="data-grid">
            <div class="full-width" style="text-align: center; margin-bottom: 1rem;">
                <?php echo $photoDisplay; ?>
            </div>

            <div class="data-item">
                <span class="data-label">Full Name</span>
                <span class="data-value"><?php echo $fullName; ?></span>
            </div>

            <div class="data-item">
                <span class="data-label">Email Address</span>
                <span class="data-value"><?php echo $email; ?></span>
            </div>

            <div class="data-item">
                <span class="data-label">Phone Number</span>
                <span class="data-value"><?php echo $phone; ?></span>
            </div>

            <div class="data-item">
                <span class="data-label">Date of Birth</span>
                <span class="data-value"><?php echo $dob; ?></span>
            </div>

            <div class="data-item">
                <span class="data-label">Gender</span>
                <span class="data-value"><?php echo $gender; ?></span>
            </div>

            <div class="data-item">
                <span class="data-label">Selected Course</span>
                <span class="data-value"><?php echo $course; ?></span>
            </div>

            <div class="data-item full-width">
                <span class="data-label">Address</span>
                <span class="data-value"><?php echo nl2br($address); ?></span>
            </div>
        </div>

        <a href="../index.html" class="back-btn">Submit Another Response</a>
    </div>
</body>
</html>
<?php
} else {
    // Redirect back to form if accessed directly
    header("Location: ../index.html");
    exit();
}
?>
