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

// Fetch all subjects for dropdown
$subjects_sql = "SELECT * FROM tbl_subject";
$subjects_result = $conn->query($subjects_sql);

// Fetch 12 random questions based on selected subject
$selected_subject = '';
$questions = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subject'])) {
    $selected_subject = $_POST['subject'];

    // Query 12 random questions based on the selected subject
    $question_sql = "SELECT * FROM tbl_questions WHERE Sub_id='$selected_subject' ORDER BY RAND() LIMIT 12";
    $question_result = $conn->query($question_sql);

    if ($question_result->num_rows > 0) {
        while ($row = $question_result->fetch_assoc()) {
            $questions[] = [
                'id' => $row['Qu_id'],  // Store question ID
                'question' => $row['Questions'],
                'answers' => [
                    'A' => $row['A'],
                    'B' => $row['B'],
                    'C' => $row['C'],
                    'D' => $row['D'],
                ]
            ];
        }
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
            flex-direction: column;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 800px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
        }
        select, input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="radio"] {
            margin: 5px;
        }
        label {
            margin-right: 10px;
        }
        .question-container {
            margin-bottom: 20px;
        }
        .question-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 20px;
        }
        .question-item {
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .button-container {
            position: absolute;
            bottom: 20px;
            right: 20px;
        }
        .button-container button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .button-container button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    

    <?php if (!empty($questions)): ?>
        <form action="result.php" method="POST">
            <div class="question-grid">
                <?php foreach ($questions as $index => $q): ?>
                    <div class="question-item">
                        <h3>Question <?php echo $index + 1; ?>: <?php echo $q['question']; ?></h3>
                        <input type="hidden" name="question_id[]" value="<?php echo $q['id']; ?>">
                        <input type="radio" name="answer<?php echo $index; ?>" value="A" id="A<?php echo $index; ?>" required>
                        <label for="A<?php echo $index; ?>"><?php echo $q['answers']['A']; ?></label><br>
                        <input type="radio" name="answer<?php echo $index; ?>" value="B" id="B<?php echo $index; ?>">
                        <label for="B<?php echo $index; ?>"><?php echo $q['answers']['B']; ?></label><br>
                        <input type="radio" name="answer<?php echo $index; ?>" value="C" id="C<?php echo $index; ?>">
                        <label for="C<?php echo $index; ?>"><?php echo $q['answers']['C']; ?></label><br>
                        <input type="radio" name="answer<?php echo $index; ?>" value="D" id="D<?php echo $index; ?>">
                        <label for="D<?php echo $index; ?>"><?php echo $q['answers']['D']; ?></label><br>
                    </div>
                <?php endforeach; ?>
            </div>
            <input type="submit" value="Submit Answers">
        </form>
    <?php endif; ?>
</div>

<div class="button-container">
    <button onclick="window.location.href='index.php'">Go to Home</button>
</div>

</body>
</html>
