<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 4: ABSTRACTION
class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            $row
        ));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}