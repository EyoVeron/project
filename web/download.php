<?php
require('fpdf.php');
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projecct";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare quiz data
$answers = [];
$correct_answers = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'answer') === 0) {
            $question_id = substr($key, 6);
            $answers[$question_id] = $value;
        }
    }
} else {
    die("No answers provided.");
}

// Fetch correct answers
$question_ids = array_keys($answers);
if (!empty($question_ids)) {
    $placeholders = implode(',', array_fill(0, count($question_ids), '?'));
    $stmt = $conn->prepare("SELECT Qu_id, Correct FROM tbl_answers WHERE Qu_id IN ($placeholders)");
    $types = str_repeat('i', count($question_ids));
    $stmt->bind_param($types, ...$question_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $correct_answers[$row['Qu_id']] = $row['Correct'];
    }
}

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Quiz Results',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);
$pdf->Cell(20,10,'Q.ID',1);
$pdf->Cell(80,10,'Question',1);
$pdf->Cell(30,10,'Your Ans',1);
$pdf->Cell(30,10,'Correct',1);
$pdf->Cell(30,10,'Result',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);

foreach ($answers as $question_id => $user_answer) {
    $correct_answer = $correct_answers[$question_id] ?? 'N/A';
    $result = ($user_answer == $correct_answer) ? 'Correct' : 'Incorrect';

    // Fetch question
    $stmt = $conn->prepare("SELECT Questions FROM tbl_questions WHERE Qu_id = ?");
    $stmt->bind_param("i", $question_id);
    $stmt->execute();
    $question_result = $stmt->get_result();
    $question = $question_result->fetch_assoc();
    $question_text = isset($question['Questions']) ? $question['Questions'] : 'Unknown Question';

    // Add row to PDF
    $pdf->Cell(20,10,$question_id,1);
    $pdf->Cell(80,10,substr($question_text, 0, 40).'...',1); // Truncate long text
    $pdf->Cell(30,10,$user_answer,1);
    $pdf->Cell(30,10,$correct_answer,1);
    $pdf->Cell(30,10,$result,1);
    $pdf->Ln();
}

// Output PDF
$pdf->Output('D', 'quiz_results.pdf');
exit;
?>
