<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 4: ABSTRACTION
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}