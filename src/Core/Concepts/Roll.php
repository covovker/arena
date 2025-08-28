<?php

namespace Dnd\Core\Concepts;

class Roll
{
    public function __construct(public readonly Dice $die, public readonly int $amount = 1)
    {
        if ($amount < 1) {
            throw new \InvalidArgumentException('Amount must be greater than 0');
        }
    }
}