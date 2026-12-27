<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 4: ABSTRACTION

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";
require_once __DIR__ . "/ReportExporter.php";
require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $directory = __DIR__ . "/output";

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $filePath = $directory . "/" . $basename . "." . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}

// Student score records
$rows = [
    [
        "Student" => "Kojo",
        "Mathematics" => 85,
        "English" => 78,
        "Science" => 90
    ],
    [
        "Student" => "Ama",
        "Mathematics" => 92,
        "English" => 88,
        "Science" => 84
    ],
    [
        "Student" => "Kofi",
        "Mathematics" => 75,
        "English" => 80,
        "Science" => 79
    ]
];

$title = "Laboratory Student Scores";
$date = date("Y-m-d");

// Create exporters
$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

// Display CSV report
echo "CSV REPORT\n";
echo "==========\n";
echo $csvExporter->export($rows);
echo "\n\n";

// Display Markdown report
echo "MARKDOWN REPORT\n";
echo "===============\n";
echo $markdownExporter->export($rows);
echo "\n\n";

// Save both reports
echo "SAVING REPORTS\n";
echo "==============\n";

$csvPath = saveReport($csvExporter, $rows, "lab_scores");
echo "CSV file saved to: " . $csvPath . "\n";

$markdownPath = saveReport($markdownExporter, $rows, "lab_scores");
echo "Markdown file saved to: " . $markdownPath . "\n";

// Test abstract class instantiation
echo "\nABSTRACT CLASS TEST\n";
echo "===================\n";

try {
    $test = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Caught error: " . $e->getMessage() . "\n";
}