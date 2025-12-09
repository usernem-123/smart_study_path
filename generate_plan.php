

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

<?php
require 'vendor/autoload.php';
require 'core/file_handler.php';
require 'core/text_reader.php';
require 'core/study_algorithm.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Upload PDF
    if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        die("Please upload a valid PDF.");
    }

    $pdfPath = FileHandler::saveUploadedPDF($_FILES['pdf']);

    // 2. Extract text
    $text = TextReader::extractPDFText($pdfPath);

    // 3. Save extracted text file (optional)
    $textFile = FileHandler::saveExtractedText($text);

    // 4. Prepare study plan with auto-topic detection & round-robin distribution
    $planHTML = StudyAlgorithm::createPlan(
        $_POST['subject'],
        $_POST['exam_date'],
        $_POST['hours_per_day'],
        $text
    );

    // 5. Save study plan
    $planFile = FileHandler::savePlan($planHTML);

    // 6. Prepare progress tracker JSON
    $daysLeft = ceil((strtotime($_POST['exam_date']) - time()) / 86400);
    $daysLeft = max(1, $daysLeft);

    $progressData = [
        'subject' => $_POST['subject'],
        'exam_date' => $_POST['exam_date'],
        'hours_per_day' => $_POST['hours_per_day'],
        'days' => []
    ];

    for ($i = 1; $i <= $daysLeft; $i++) {
        $progressData['days'][] = [
            'day' => $i,
            'completed' => false
        ];
    }

    $progressFile = 'plans/' . time() . '_progress.json';
    file_put_contents($progressFile, json_encode($progressData));

    header("Location: index.php?plan=" . basename($planFile) . "&progress=" . basename($progressFile) . "&success=1");
    exit;
}
