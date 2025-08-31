<?php 
session_start();

// Database connection settings
$servername = "localhost"; // your database host
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "projecct"; // your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
// Initialize variables
$answers = [];
$question_ids = [];
$correct_answers = [];
$score = 0;
$results_displayed = false;

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['question_id'] as $index => $qid) {
        $question_ids[] = (int)$qid;

        $answerKey = 'answer' . $index;
        $answers[$qid] = $_POST[$answerKey] ?? '';  // capture user's answer
    }

    if (!empty($question_ids)) {
        // Fetch correct answers only for submitted question IDs
        $placeholders = implode(',', array_fill(0, count($question_ids), '?'));
        $stmt = $conn->prepare("SELECT Qu_id, Correct FROM tbl_answers WHERE Qu_id IN ($placeholders)");
        $types = str_repeat('i', count($question_ids));
        $stmt->bind_param($types, ...$question_ids);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $correct_answers[$row['Qu_id']] = $row['Correct'];
        }

        foreach ($answers as $question_id => $answer) {
            if (isset($correct_answers[$question_id]) && $correct_answers[$question_id] === $answer) {
                $score++;
            }
        }

        $results_displayed = true;
    }
}


// Only close the connection once all queries have been processed
// Keep the connection open until the last query has been executed.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <title>Quiz Results</title>
    <style>
        /* Styling the form and results */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
        }
        .grid-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 columns */
            grid-gap: 20px;
        }
        .grid-item {
            background-color: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-align: center;
        }
        .question p {
            font-size: 1.2em;
        }
        .answers {
            margin-top: 10px;
        }
        .answers label {
            margin-right: 10px;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 1em;
            border-radius: 5px;
            margin-top: 20px;
            display: block;
            width: 100%;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .correct {
            background-color: #28a745;
            color: white;
        }
        .incorrect {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Quiz Results</h2>

    <?php if ($results_displayed): ?>
        <h3>Results Summary</h3>
        <div class="grid-container">
            <div class="grid-item">
                <p><strong>Number of questions answered:</strong> <?php echo count($answers); ?></p>
            </div>
            <div class="grid-item">
                <p><strong>Correct answers:</strong> <?php echo $score; ?></p>
            </div>
            <div class="grid-item">
                <p><strong>Percentage passed:</strong> <?php echo ($score / count($answers)) * 100; ?>%</p>
            </div>
        </div>

        <h3>Detailed Results</h3>
        <div class="grid-container">
            <?php
            foreach ($answers as $question_id => $user_answer) {
                $correct_answer = $correct_answers[$question_id] ?? '';
                $status = ($user_answer == $correct_answer) ? 'correct' : 'incorrect';
                
                // Fetch question from database for each answer
                $query = "SELECT Questions FROM tbl_questions WHERE Qu_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $question_id);
                $stmt->execute();
                $result = $stmt->get_result();

$question_text = 'Unknown Question';
if ($result && $result->num_rows > 0) {
    $question_row = $result->fetch_assoc();
    $question_text = $question_row['Questions'] ?? 'Unknown Question';
}

echo "<div class='grid-item {$status}'>
        <strong>" . htmlspecialchars($question_text) . "</strong><br>
        Your answer: " . htmlspecialchars($user_answer) . "<br>
        Correct answer: " . htmlspecialchars($correct_answer) . "<br>
      </div>";

            }
            ?>
        </div>

        <button onclick="downloadResultsAsPDF()" class="btn">Download PDF Results</button>

    <?php else: ?>
        <form action="" method="POST">
            <h3>Quiz Questions</h3>
            <?php while ($row = $questions_result->fetch_assoc()): ?>
                <div class="question">
                    <p><strong><?php echo $row['Questions']; ?></strong></p>
                    <div class="answers">
                        <input type="radio" name="answer<?php echo $row['Qu_id']; ?>" value="A" id="A<?php echo $row['Qu_id']; ?>">
                        <label for="A<?php echo $row['Qu_id']; ?>"><?php echo $row['A']; ?></label>

                        <input type="radio" name="answer<?php echo $row['Qu_id']; ?>" value="B" id="B<?php echo $row['Qu_id']; ?>">
                        <label for="B<?php echo $row['Qu_id']; ?>"><?php echo $row['B']; ?></label>

                        <input type="radio" name="answer<?php echo $row['Qu_id']; ?>" value="C" id="C<?php echo $row['Qu_id']; ?>">
                        <label for="C<?php echo $row['Qu_id']; ?>"><?php echo $row['C']; ?></label>

                        <input type="radio" name="answer<?php echo $row['Qu_id']; ?>" value="D" id="D<?php echo $row['Qu_id']; ?>">
                        <label for="D<?php echo $row['Qu_id']; ?>"><?php echo $row['D']; ?></label>
                    </div>
                </div>
            <?php endwhile; ?>

            <button type="submit" class="btn">Get Results</button>
        </form>
    <?php endif; ?>
</div>

</body>
<script>
async function downloadResultsAsPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    let y = 10;

    doc.setFontSize(16);
    doc.text("Quiz Results", 105, y, { align: "center" });
    y += 10;

    // Summary
    const summaryBoxes = document.querySelectorAll('.grid-container:first-of-type .grid-item');
    summaryBoxes.forEach(box => {
        doc.setFontSize(12);
        doc.text(box.innerText.trim(), 10, y);
        y += 10;
    });

    y += 5;
    doc.setFontSize(14);
    doc.text("Detailed Results", 10, y);
    y += 10;

    // Details
    const resultItems = document.querySelectorAll('.grid-container:nth-of-type(2) .grid-item');
    resultItems.forEach(item => {
        const question = item.querySelector('strong')?.innerText || "Question";
        const texts = [...item.childNodes].filter(n => n.nodeType === 3 && n.textContent.trim()).map(n => n.textContent.trim());

        doc.setFontSize(11);
        doc.text(`Q: ${question}`, 10, y);
        y += 6;
        texts.forEach(t => {
            doc.text(`→ ${t}`, 12, y);
            y += 6;
        });

        y += 4;

        // Add new page if needed
        if (y > 270) {
            doc.addPage();
            y = 10;
        }
    });

    doc.save("quiz_results.pdf");
}
</script>

</html>

<?php 
// Now close the database connection after all the queries are completed.
$conn->close();
?>
