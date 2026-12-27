<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

chdir(__DIR__);

require 'Exportable.php';
require 'Timestampable.php';
require 'ReportExporter.php';
require 'CsvExporter.php';
require 'MarkdownExporter.php';
require 'saveReport.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Mensah, Ama', 'Lab Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Boateng, Kofi', 'Lab Score' => 72.5],
    ['Student ID' => '10000003', 'Name' => 'Owusu, Yaw', 'Lab Score' => 64],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-27');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-27');

print "CSV\n";
print $csv->export($rows);

print "\nMarkdown\n";
print $markdown->export($rows);

print "\nSaved files\n";
print saveReport($csv, $rows, 'lab-scores') . "\n";
print saveReport($markdown, $rows, 'lab-scores') . "\n";

print "\nErrors\n";
try {
    $report = new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    print "Abstract class: {$e->getMessage()}\n";
}

try {
    print $csv->export([]);
} catch (InvalidArgumentException $e) {
    print "No rows: {$e->getMessage()}\n";
}
