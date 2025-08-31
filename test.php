<?php
session_start();

// Database connection settings
$servername = "localhost"; // or your database host
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "projecct"; // your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all subjects for buttons
$subjects_sql = "SELECT * FROM tbl_subject";
$subjects_result = $conn->query($subjects_sql);

// Fetch a random question based on selected subject
$selected_subject = '';
$question = '';
$answers = ['A' => '', 'B' => '', 'C' => '', 'D' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subject'])) {
    $selected_subject = $_POST['subject'];

    // Query a random question based on the selected subject
    $question_sql = "SELECT * FROM tbl_questions WHERE Sub_id='$selected_subject' ORDER BY RAND() LIMIT 1";
    $question_result = $conn->query($question_sql);

    if ($question_result->num_rows > 0) {
        $row = $question_result->fetch_assoc();
        $question = $row['Questions'];
        $answers['A'] = $row['A'];
        $answers['B'] = $row['B'];
        $answers['C'] = $row['C'];
        $answers['D'] = $row['D'];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questionnaire</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            position: relative;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 700px;
            text-align: center;
            margin-bottom: 50px; /* Give some space at the bottom */
        }
        h2 {
            margin-bottom: 20px;
        }
        .button-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }
        .subject-button {
            flex: 0 0 30%; /* This makes each button take up 30% of the container width */
            padding: 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-align: center;
        }
        .subject-button:hover {
            background-color: #45a049;
        }
        /* Styles for the "Go to Home" button fixed at bottom-right corner */
        .go-home-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .go-home-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Select a Subject and View a Question</h2>
    
    <form action="exam.php" method="POST">
        <div class="button-container">
            <?php
            if ($subjects_result->num_rows > 0) {
                while ($row = $subjects_result->fetch_assoc()) {
                    echo "<button type='submit' name='subject' value='" . $row['Sub_id'] . "' class='subject-button'>" . $row['Sub_Name'] . "</button>";
                }
            }
            ?>
        </div>
    </form>
</div>

<!-- Go to Home Button -->
<button class="go-home-btn" onclick="window.location.href='index.php'">Go to Home</button>

</body>
</html>
