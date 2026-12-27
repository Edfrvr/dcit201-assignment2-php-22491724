<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = str_replace('"', '""', $row);
        return '"' . implode('","', $values) . '"';
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
