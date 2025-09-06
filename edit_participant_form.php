<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Participant Scores</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1 class="mb-4">Edit Scores for <?php echo htmlspecialchars($participant['firstname']) . ' ' . htmlspecialchars($participant['surname']); ?></h1>
            <form action="edit_participant.php" method="POST">
                <!-- Hidden input to send the ID back on submit -->
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($participant['id']); ?>">
                
                <div class="form-group">
                    <label>Firstname</label>
                    <input type="text" class="form-control" name="firstname" disabled value="<?php echo htmlspecialchars($participant['firstname']); ?>">
                </div>
                
                <div class="form-group">
                    <label>Surname</label>
                    <input type="text" class="form-control" name="surname" disabled value="<?php echo htmlspecialchars($participant['surname']); ?>">
                </div>

                <div class="form-group">
                    <label for="kills">Kills</label>
                    <input type="number" class="form-control" id="kills" name="kills" value="<?php echo htmlspecialchars($participant['kills']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="deaths">Deaths</label>
                    <input type="number" class="form-control" id="deaths" name="deaths" value="<?php echo htmlspecialchars($participant['deaths']); ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Player Scores</button>
                <a href="view_participants_edit_delete.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
