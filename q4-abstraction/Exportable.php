<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 4: ABSTRACTION
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}