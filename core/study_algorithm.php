<?php
class StudyAlgorithm {

    public static function createPlan($subject, $examDate, $hoursPerDay, $content) {
        // Step 0: Validate exam date
        $daysLeft = ceil((strtotime($examDate) - time()) / 86400);
        if ($daysLeft < 1) $daysLeft = 1;

        // Step 1: Split content into lines
        $lines = preg_split("/\r\n|\n|\r/", $content);
        $topics = [];

        // Step 2: Extract topics
        $previousLine = '';
        foreach ($lines as $line) {
            $line = trim($line);
            if (strlen($line) < 4 || strlen($line) > 120) continue;
            if (preg_match("/^\s*Page \d+/i", $line)) continue;
            if (preg_match("/^[\d\s\W]+$/", $line)) continue;
            if (preg_match("/summary|key points|objectives/i", $line)) continue;

            $candidate = $line;
            if ($previousLine && strlen($previousLine) < 50 && self::isHeading($previousLine) && self::isHeading($line)) {
                $candidate = "$previousLine $line";
                $previousLine = '';
            }

            if (self::isHeading($candidate)) {
                $topics[] = $candidate;
            }

            $previousLine = $line;
        }

        // Fallback
        if (empty($topics)) {
            $topics[] = 'General Study';
        }

        // Step 3: Split topics across days
        $daysToShow = min($daysLeft, count($topics));
        $planTopics = array_chunk($topics, ceil(count($topics)/$daysToShow));

        // Step 4: Build HTML without bullets
        $planHtml = '';
        foreach ($planTopics as $dayIndex => $dayTopics) {
            $planHtml .= '<div class="day-card">';
            $planHtml .= '<div class="day-header" onclick="this.nextElementSibling.classList.toggle(\'collapsed\')">Day ' . ($dayIndex + 1) . '</div>';
            $planHtml .= '<div class="day-content collapsed">';
            foreach ($dayTopics as $topic) {
                $planHtml .= '<p>' . htmlspecialchars($topic) . '</p>';
            }
            $planHtml .= '<p><strong>Study for ' . $hoursPerDay . ' hours</strong></p>';
            $planHtml .= '</div></div>';
        }

        // Step 5: Summary at top
        $summaryHtml = '<h2>Study Plan for: ' . htmlspecialchars($subject) . '</h2>';
        $summaryHtml .= '<p>Days Until Exam: ' . $daysLeft . ' | Hours per day: ' . $hoursPerDay . '</p>';

        // Step 6: Add CSS for collapsible cards
        $planHtml .= <<<HTML
<style>
.day-card { border:1px solid #ccc; border-radius:5px; margin:10px 0; }
.day-header { background:#f2f2f2; padding:10px; cursor:pointer; font-weight:bold; }
.day-content { padding:10px; }
.day-content.collapsed { display:none; }
</style>
HTML;

        return $summaryHtml . $planHtml;
    }

    // Heading heuristics
    private static function isHeading($line) {
        $line = trim($line);
        return preg_match("/:$/", $line)
            || ctype_upper(str_replace(' ', '', $line))
            || preg_match("/^\d+(\.\d+)*\s+/", $line)
            || self::isTitleCase($line)
            || str_word_count($line) <= 10;
    }

    private static function isTitleCase($line) {
        $words = explode(' ', $line);
        $titleWords = 0;
        foreach ($words as $w) {
            if (isset($w[0]) && ctype_upper($w[0])) $titleWords++;
        }
        return $titleWords / max(1,count($words)) > 0.5;
    }
}
