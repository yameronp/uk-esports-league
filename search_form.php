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
    <title>Search</title>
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

        <h1 class="mb-4">Search for Participants or Teams</h1>

        <div class="card mb-4">
            <div class="card-header">
                <h2>Search for an Individual Participant</h2>
            </div>
            <div class="card-body">
                <form action="search_result.php" method="POST">
                    <div class="form-group">
                        <label for="firstname_surname">Participant Name or Email</label>
                        <input type="text" class="form-control" id="firstname_surname" name="firstname_surname" required placeholder="e.g., Lorette or llamacraft0@census.gov">
                    </div>
                    <!-- This hidden input is CRUCIAL for the logic in search_result.php -->
                    <input type="hidden" name="participant" value="1">
                    <button type="submit" class="btn btn-primary">Search Participant</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Search for a Team</h2>
            </div>
            <div class="card-body">
                <form action="search_result.php" method="POST">
                    <div class="form-group">
                        <label for="team">Team Name</label>
                        <input type="text" class="form-control" id="team" name="team" required placeholder="e.g., NovaCore">
                    </div>
                    <button type="submit" class="btn btn-primary">Search Team</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

