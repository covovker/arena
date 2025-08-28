<?php

namespace Dnd\Core\Items;

use Dnd\Core\Concepts\Dice;
use Dnd\Core\Concepts\Roll;
use Dnd\Core\Items\Traits\CanBeEquipped;

class Longsword extends Weapon
{
    use CanBeEquipped;

    public function getDamageRoll(): Roll
    {
        return new Roll(Dice::D8);
    }
}