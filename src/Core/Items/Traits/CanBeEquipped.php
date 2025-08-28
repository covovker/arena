<?php

namespace Dnd\Core\Items\Traits;

use Dnd\Core\Character;

trait CanBeEquipped
{
    public function canBeEquippedBy(Character $character): bool
    {
        return true;
    }
}