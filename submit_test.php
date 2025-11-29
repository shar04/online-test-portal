<?php
session_start();
include "database.php";

// If student is not logged in, redirect
if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

// Check if answers are submitted
if (!isset($_POST["answer"])) {
    echo "<script>alert('You did not answer any questions!'); window.location='test.php';</script>";
    exit;
}

$answers = $_POST["answer"];
$score = 0;

// Fetch correct answers
$sql = "SELECT id, correct_option FROM questions";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $qid = $row["id"];
    $correct = $row["correct_option"];

    if (isset($answers[$qid]) && $answers[$qid] == $correct) {
        $score++;
    }
}

// Save score in database
$student_id = $_SESSION["student_id"];

$insert = "INSERT INTO results (student_id, score) 
           VALUES ('$student_id', '$score')";

mysqli_query($conn, $insert);

// Redirect to results page
header("Location: result.php?score=$score");
exit;
?>
