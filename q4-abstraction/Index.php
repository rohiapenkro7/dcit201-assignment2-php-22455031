<?php

declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

header('Content-Type: text/plain; charset=utf-8');

$rows = [
    ['Index Number' => '22678910', 'Name' => 'Afia Oppong', 'Score' => 84],
    ['Index Number' => '22678911', 'Name' => 'Kwame Asante', 'Score' => 72],
    ['Index Number' => '22678912', 'Name' => 'Esi Boateng', 'Score' => 67],
];

$date = date('Y-m-d');

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', $date),
    new MarkdownExporter('DCIT 201 Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab_scores') . "\n\n";
}

try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
