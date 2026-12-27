<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $line = '|' . str_repeat(' --- |', count($columns));
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $line;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
