<?php

namespace Dnd\Core\Items;

use Dnd\Core\Character;
use Dnd\Core\Items\Traits\ArmorModifier;
use Dnd\Core\Items\Traits\CanBeEquipped;

class Shield extends Item {
    use ArmorModifier;
    use CanBeEquipped;

    public function getArmorModifier(): int
    {
        return 2;
    }

    public function canBeEquippedBy(Character $character): bool
    {
        return true;
    }
}