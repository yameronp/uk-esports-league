<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registration Status</title>
    <!-- Bootstrap CSS for styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
    <?php
    // Include the database connection variables  
    include 'dbconnect.php';

    // Check if the form was submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        // --- Server-Side Validation ---
        // Check if all required fields are filled and the terms checkbox is checked
        if (!empty($_POST['firstname']) && !empty($_POST['surname']) && !empty($_POST['email']) && isset($_POST['terms'])) {
            
            // Sanitize input to prevent issues
            $firstname = htmlspecialchars($_POST['firstname']);
            $surname = htmlspecialchars($_POST['surname']);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $terms = 1; // Storing as a boolean (1 for true)

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // --- Prepared INSERT Query ---
                // Using a prepared statement to prevent SQL injection
                $stmt = $conn->prepare("INSERT INTO merchandise (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)");
                
                // Bind the parameters
                $stmt->bindParam(':firstname', $firstname);
                $stmt->bindParam(':surname', $surname);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':terms', $terms);
                
                // Execute the query
                $stmt->execute();
                
                // --- User Feedback ---
                echo "<div class='alert alert-success'>Thank you, $firstname! Your interest has been registered successfully.</div>";
                echo "<a href='index.html' class='btn btn-secondary'>Go back to Home</a>";

            } catch(PDOException $e) {
                // Display a generic error message to the user
                echo "<div class='alert alert-danger'>Sorry, there was an error processing your request. Please try again later.</div>";
                // --- DEBUGGING LINE ---
                // We've temporarily enabled this to see the actual database error.
                echo "<strong>Error Details:</strong> " . $e->getMessage(); 
            }
            $conn = null; // Close the connection
        } else {
            // --- Validation Failed ---
            echo "<div class='alert alert-warning'>Please fill out all fields and accept the terms and conditions.</div>";
            echo "<a href='register_form.html' class='btn btn-secondary'>Go back and try again</a>";
        }
    } else {
        // Redirect if someone tries to access this page directly without submitting the form
        header('Location: register_form.html');
        exit();
    }
    ?>
    </div>
</body>
</html>

