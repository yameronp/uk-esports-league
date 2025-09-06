<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: admin_login.html');
    exit();
}

$message = '';
$error = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'dbconnect.php';

    if (empty($_POST['firstname']) || empty($_POST['surname']) || empty($_POST['email']) || empty($_POST['team_id'])) {
        $message = "All fields are required. Please go back and try again.";
        $error = true;
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $message = "The email format is invalid. Please go back and try again.";
        $error = true;
    } else {
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // A new participant should start with 0 kills and 0 deaths
            $sql = "INSERT INTO participant (firstname, surname, email, team_id, kills, deaths) VALUES (:firstname, :surname, :email, :team_id, 0, 0)";
            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':firstname', $_POST['firstname']);
            $stmt->bindParam(':surname', $_POST['surname']);
            $stmt->bindParam(':email', $_POST['email']);
            $stmt->bindParam(':team_id', $_POST['team_id']);

            $stmt->execute();

            $message = "Participant has been created successfully!";
            $error = false;

        } catch (PDOException $e) {
            $message = "A database error occurred. The participant could not be created.";
            // For debugging, you could use: $message = "Error: " . $e->getMessage();
            $error = true;
        }
    }
} else {
    // If someone tries to access this page directly, redirect them
    header('Location: add_participant_form.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creation Status</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .status-icon {
            font-size: 4rem;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card mx-auto" style="max-width: 600px;">
            <div class="card-body text-center p-5">
                <?php if ($error): ?>
                    <!-- Error State -->
                    <div class="status-icon text-danger mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                          <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"/>
                        </svg>
                    </div>
                    <h2 class="card-title">Action Failed</h2>
                <?php else: ?>
                    <!-- Success State -->
                    <div class="status-icon text-success mb-3">
                         <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                          <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg>
                    </div>
                    <h2 class="card-title">Success!</h2>
                <?php endif; ?>

                <p class="lead text-muted mt-3"><?php echo htmlspecialchars($message); ?></p>
                
                <div class="mt-4">
                    <a href="add_participant_form.php" class="btn btn-primary">Add Another Participant</a>
                    <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary">View All Participants</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

