<?php

namespace Dnd\Core\Items;

use Dnd\Core\Items\Traits\Armor;

class Chainmail
{
    use Armor;


    public function getArmor(): int
    {
        return 16;
    }
}