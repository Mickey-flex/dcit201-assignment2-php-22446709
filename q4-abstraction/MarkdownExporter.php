<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 4: ABSTRACTION
class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# " . $this->title . "\n\n"
            . "| " . implode(" | ", $columns) . " |\n"
            . "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}