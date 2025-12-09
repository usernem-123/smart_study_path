<?php
class FileHandler {
    public static function saveUploadedPDF($file) {
        $targetDir = "uploads/";
        $targetFile = $targetDir . time() . "_" . basename($file['name']);
        move_uploaded_file($file['tmp_name'], $targetFile);
        return $targetFile;
    }

    public static function saveExtractedText($text) {
        $filePath = "extracted/" . time() . "_text.txt";
        file_put_contents($filePath, $text);
        return $filePath;
    }

    public static function savePlan($plan) {
        $filePath = "plans/" . time() . "_plan.txt";
        file_put_contents($filePath, $plan);
        return $filePath;
    }
}
