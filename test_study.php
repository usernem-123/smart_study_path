<?php
require 'core/study_algorithm.php';

$text = "Continuous Integration (CI): Overview
Tools and Setup
Best Practices
Monitoring CI
Deployment Pipeline";

echo StudyAlgorithm::createPlan("CCC181", "2025-12-31", 2, $text);
