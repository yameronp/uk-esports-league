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
    <title>Search Results</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <a href="search_form.php" class="btn btn-secondary mb-4">&laquo; Back to Search</a>

    <?php
        include 'dbconnect.php';

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $searchPerformed = false;

            // Check if searching for a participant
            if (isset($_POST['participant']) && $_POST['participant'] == "1" && !empty($_POST['firstname_surname'])) {
                $searchPerformed = true;
                echo "<h1>Participant Search Results</h1>";
                $searchTerm = '%' . trim($_POST['firstname_surname']) . '%';

                $stmt = $conn->prepare("SELECT p.*, t.name as team_name FROM participant p LEFT JOIN team t ON p.team_id = t.id WHERE p.firstname LIKE :term OR p.surname LIKE :term OR p.email LIKE :term");
                $stmt->bindParam(':term', $searchTerm);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    echo '<table class="table table-striped table-bordered">';
                    echo '<thead class="thead-dark"><tr><th>ID</th><th>Firstname</th><th>Surname</th><th>Email</th><th>Team</th><th>Kills</th><th>Deaths</th></tr></thead><tbody>';
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['firstname']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['surname']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['team_name'] ?? 'N/A') . '</td>';
                        echo '<td>' . htmlspecialchars($row['kills']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['deaths']) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                } else {
                    // Participant-specific "not found" message
                    echo '<div class="alert alert-warning mt-4" role="alert">';
                    echo '  <h4 class="alert-heading">No Participants Found</h4>';
                    echo '  <p>Your search did not match any records. Please try again with a different name or email.</p>';
                    echo '</div>';
                }
            } 
            // Check if searching for a team
            elseif (isset($_POST['team']) && !empty($_POST['team'])) {
                $searchPerformed = true;
                echo "<h1>Team Search Results</h1>";
                $searchTerm = '%' . trim($_POST['team']) . '%';

                $stmt = $conn->prepare("SELECT * FROM team WHERE name LIKE :term");
                $stmt->bindParam(':term', $searchTerm);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    $team = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo '<h2>Team: ' . htmlspecialchars($team['name']) . '</h2>';
                    
                    $player_stmt = $conn->prepare("SELECT * FROM participant WHERE team_id = :team_id");
                    $player_stmt->bindParam(':team_id', $team['id']);
                    $player_stmt->execute();

                    $total_kills = 0;
                    $total_deaths = 0;

                    echo '<h3 class="mt-4">Players</h3>';
                    echo '<table class="table table-striped table-bordered">';
                    echo '<thead class="thead-dark"><tr><th>Firstname</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th><th>K/D Ratio</th></tr></thead><tbody>';
                    while ($player = $player_stmt->fetch(PDO::FETCH_ASSOC)) {
                        $total_kills += $player['kills'];
                        $total_deaths += $player['deaths'];
                        $kd_ratio = ($player['deaths'] > 0) ? round($player['kills'] / $player['deaths'], 2) : $player['kills'];
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($player['firstname']) . '</td>';
                        echo '<td>' . htmlspecialchars($player['surname']) . '</td>';
                        echo '<td>' . htmlspecialchars($player['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($player['kills']) . '</td>';
                        echo '<td>' . htmlspecialchars($player['deaths']) . '</td>';
                        echo '<td>' . $kd_ratio . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';

                    $team_kd_ratio = ($total_deaths > 0) ? round($total_kills / $total_deaths, 2) : $total_kills;
                    echo '<div class="card mt-4"><div class="card-header">Team Stats</div><div class="card-body">';
                    echo '<p class="card-text"><strong>Total Kills:</strong> ' . $total_kills . '</p>';
                    echo '<p class="card-text"><strong>Total Deaths:</strong> ' . $total_deaths . '</p>';
                    echo '<p class="card-text"><strong>Team K/D Ratio:</strong> ' . $team_kd_ratio . '</p>';
                    echo '</div></div>';
                } else {
                    // Team-specific "not found" message
                    echo '<div class="alert alert-warning mt-4" role="alert">';
                    echo '  <h4 class="alert-heading">No Teams Found</h4>';
                    echo '  <p>Your search did not match any records. Please try again with a different team name.</p>';
                    echo '</div>';
                }
            }

            if (!$searchPerformed) {
                 echo '<div class="alert alert-info mt-4">Please enter a search term.</div>';
            }

        } catch(PDOException $e) {
            echo '<div class="alert alert-danger mt-4"><strong>Database Error:</strong> Could not process your request. Please check the logs.</div>';
        }
    ?>
    </div>
</body>
</html>

