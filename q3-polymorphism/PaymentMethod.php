<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 3: POLYMORPHISM

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}