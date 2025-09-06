<?php
// --- SECURITY CHECK ---
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: admin_login.html');
    exit();
}
// --- END OF SECURITY CHECK ---

include 'dbconnect.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the form has been submitted (POST request)
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // --- UPDATE LOGIC ---
        $kills = $_POST['kills'];
        $deaths = $_POST['deaths'];
        $id = $_POST['id'];

        // Server-side validation
        if (is_numeric($kills) && is_numeric($deaths) && !empty($id)) {
            $stmt = $conn->prepare("UPDATE participant SET kills = :kills, deaths = :deaths WHERE id = :id");
            $stmt->bindParam(':kills', $kills);
            $stmt->bindParam(':deaths', $deaths);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Redirect back to the main list after updating
            header('Location: view_participants_edit_delete.php?status=updated');
            exit();
        } else {
            echo "Invalid input.";
        }

    } else if (isset($_GET['id'])) {
        // --- FETCH LOGIC (GET request) ---
        // Get the participant ID from the URL
        $id = $_GET['id'];

        // Prepare a statement to fetch the participant's data
        $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $participant = $stmt->fetch(PDO::FETCH_ASSOC);
            // Now, include the form and pre-fill it with the data
            include 'edit_participant_form.php';
        } else {
            echo "Participant not found.";
        }
    } else {
        // If no ID is provided, redirect
        header('Location: view_participants_edit_delete.php');
        exit();
    }

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
