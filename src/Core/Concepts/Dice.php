<?php

namespace Dnd\Core\Concepts;

enum Dice: int
{
    case D4 = 4;
    case D6 = 6;
    case D8 = 8;
    case D10 = 10;
    case D12 = 12;
    case D20 = 20;
    case D100 = 100;

    public function cast(): int
    {
        return rand(1, $this->value);
    }
}