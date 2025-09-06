<?php
// --- SECURITY CHECK ---
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: admin_login.html');
    exit();
}
// --- END OF SECURITY CHECK ---

include 'dbconnect.php';

$participant_name = "participant"; // Default name
$id = null;
$show_confirmation = false;

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // If the form was submitted to confirm deletion (POST)
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Redirect back to the list
        header('Location: view_participants_edit_delete.php?status=deleted');
        exit();
    } 
    // If it's the first time clicking the delete link (GET)
    else if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("SELECT firstname, surname FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $participant = $stmt->fetch(PDO::FETCH_ASSOC);
            $participant_name = htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']);
            $show_confirmation = true;
        } else {
             // Participant not found, just redirect
            header('Location: view_participants_edit_delete.php');
            exit();
        }
    }

} catch(PDOException $e) {
    $error_message = "Error: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Participant</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .confirm-container {
            max-width: 600px;
            margin: 100px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirm-container">
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <a href="view_participants_edit_delete.php" class="btn btn-secondary">Back to List</a>
            <?php elseif ($show_confirmation): ?>
                <h1 class="mb-4">Confirm Deletion</h1>
                <p>Are you sure you want to delete the participant <strong><?php echo $participant_name; ?></strong>?</p>
                <p>This action cannot be undone.</p>
                <form action="delete.php" method="POST" class="mt-4">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <button type="submit" class="btn btn-danger">Yes, Delete Participant</button>
                    <a href="view_participants_edit_delete.php" class="btn btn-secondary">No, Cancel</a>
                </form>
             <?php else: ?>
                 <div class="alert alert-warning">No participant selected.</div>
                 <a href="view_participants_edit_delete.php" class="btn btn-secondary">Back to List</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
