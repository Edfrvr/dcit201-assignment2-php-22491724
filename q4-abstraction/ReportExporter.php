<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Number of records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        $output = $this->formatHeader(array_keys($rows[0])) . "\n";

        foreach ($rows as $row) {
            $output = $output . $this->formatRow($row) . "\n";
        }

        return $output . "\n" . $this->formatFooter(count($rows)) . "\n";
    }
}
