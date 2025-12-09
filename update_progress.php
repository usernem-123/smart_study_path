<?php
if (isset($_POST['progress_file'])) {
    $file = $_POST['progress_file'];
    $data = json_decode(file_get_contents($file), true);

    // Reset all days
    foreach ($data['days'] as &$day) {
        $day['completed'] = false;
    }

    // Mark checked days as completed
    if (isset($_POST['completed'])) {
        foreach ($_POST['completed'] as $completedDay) {
            $index = $completedDay - 1;
            if (isset($data['days'][$index])) {
                $data['days'][$index]['completed'] = true;
            }
        }
    }

    // Save updated JSON
    file_put_contents($file, json_encode($data));

    // Redirect back to view_plan.php
    header("Location: view_plan.php?plan=" . str_replace('_progress.json', '.txt', basename($file)) . "&progress=" . basename($file));
    exit;
}
