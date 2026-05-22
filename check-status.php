<?php
session_start();
require_once "_db.php";

$statusMsg = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $sql = "SELECT * FROM applications WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $app = $result->fetch_assoc();



        if ($app['status'] === 'approved') {
            if ($app['applicant_type'] === 'student') {
                $statusMsg = "<div style='color:green; font-weight:bold'>
                                ✅ Congratulations, {$app['full_name']}!<br>
                                Welcome to GRADIENTHIGH.<br>
                                Your login details:<br>
                                <strong>Matric Number:</strong> {$app['matric_number']}<br>
                                
                              </div>";
            } elseif ($app['applicant_type'] === 'teacher') {
                $statusMsg = "<div style='color:green; font-weight:bold'>
                                ✅ Congratulations, {$app['full_name']}!<br>
                                You have been approved as a teacher.<br>
                                Your login details:<br>
                                <strong>Teacher Code:</strong> {$app['teacher_code']}<br>
                                <strong>Password:</strong> 123456 (default)<br>
                                Please change it after your first login.
                              </div>";
            }
        } elseif ($app['status'] === 'pending') {
            $statusMsg = "<div style='color:orange; font-weight:bold'>
                            ⏳ Dear {$app['full_name']}, your application is still under review. Please check back later.
                          </div>";
        } elseif ($app['status'] === 'rejected') {
            $statusMsg = "<div style='color:red; font-weight:bold'>
                            ❌ Sorry {$app['full_name']}, your application has been rejected.
                          </div>";
        }
    } else {
        $statusMsg = "<div style='color:red; font-weight:bold'>
                        No application found with that email.
                      </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Check Application Status</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f8f9fa;
        padding: 30px;
    }

    .container {
        max-width: 500px;
        margin: auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #1e40af;
    }

    input[type=email] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        padding: 10px 15px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #1e40af;
    }

    .message {
        margin-top: 20px;
        padding: 10px;
        border-radius: 5px;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Check Your Application Status</h2>
        <form method="POST">
            <label for="email">Enter your application email:</label>
            <input type="email" name="email" id="email" required>
            <button type="submit">Check Status</button>
        </form>

        <div class="message">
            <?= $statusMsg ?>
        </div>
    </div>
</body>

</html>