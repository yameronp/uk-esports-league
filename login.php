<?php
session_start();
include 'dbconnect.php';

$login_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $login_error = "Username and password are required.";
    } else {
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT * FROM user WHERE username = :username");
            $stmt->bindParam(':username', $_POST['username']);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($_POST['password'] === $user['password']) {
                    $_SESSION['user_logged_in'] = true;
                    header("Location: admin_menu.php");
                    exit();
                } else {
                    $login_error = "Incorrect password.";
                }
            } else {
                $login_error = "No user found with that username.";
            }
        } catch (PDOException $e) {
            $login_error = "Database error. Please try again later.";
            // For debugging: error_log($e->getMessage());
        }
    }
} else {
    // If not a POST request, redirect to the login page
    header('Location: admin_login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Failed</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Light gray background */
            padding-top: 5rem; /* Pushes the card down from the top */
        }
        .card {
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: none;
        }
        .card-header {
            background-color: #dc3545; /* Bootstrap danger red */
            color: #ffffff;
            font-weight: bold;
            border-bottom: 0;
            text-align: center;
            padding: 1.25rem;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        .card-body {
            text-align: center;
            padding: 2rem;
        }
        .error-icon {
            font-size: 3rem;
            color: #dc3545;
        }
        .btn-primary {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card mx-auto" style="max-width: 500px;">
            <div class="card-header">
                <h2>Login Failed</h2>
            </div>
            <div class="card-body">
                <div class="error-icon mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-exclamation-triangle-fill" viewBox="0 0 16 16">
                      <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                    </svg>
                </div>
                <h4 class="card-title">There was a problem</h4>
                <p class="card-text text-muted"><?php echo htmlspecialchars($login_error); ?></p>
                <a href="admin_login.html" class="btn btn-primary btn-block mt-4">Try Again</a>
            </div>
        </div>
    </div>
</body>
</html>

