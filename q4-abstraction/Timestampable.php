<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
