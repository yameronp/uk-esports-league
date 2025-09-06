<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: admin_login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Participants</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <a href="admin_menu.php" class="btn btn-secondary mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            Back to Admin Dashboard
        </a>
        <div class="card">
            <div class="card-header">
                <h2>Manage Participants</h2>
            </div>
            <div class="card-body">
                <?php
                include 'dbconnect.php';
                try {
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $stmt = $conn->prepare("SELECT * FROM participant ORDER BY id ASC");
                    $stmt->execute();

                    if ($stmt->rowCount() > 0) {
                        echo '<div class="table-responsive">';
                        echo '<table class="table table-striped table-hover">';
                        echo '<thead class="thead-dark"><tr><th>ID</th><th>Firstname</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th><th class="text-right">Actions</th></tr></thead>';
                        echo '<tbody>';
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['firstname']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['surname']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['kills']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['deaths']) . '</td>';
                            echo '<td class="text-right">';
                            echo '<a href="edit_participant.php?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Edit</a> ';
                            echo '<a href="delete.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm">Delete</a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table></div>';
                    } else {
                        echo '<div class="alert alert-info">No participants found. You can add one from the dashboard.</div>';
                    }
                } catch(PDOException $e) {
                    echo '<div class="alert alert-danger">Error: Could not retrieve participant data.</div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>

