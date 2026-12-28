<?php
require 'exporters.php';

$rows = [
    ['ID' => '11012345', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '11023456', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '11034567', 'Name' => 'Esi Owusu', 'Score' => 91],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved: " . saveReport($exporter, $rows, 'lab_scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
