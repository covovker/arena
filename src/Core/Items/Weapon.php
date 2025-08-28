<?php

namespace Dnd\Core\Items;

use Dnd\Core\Concepts\Roll;

abstract class Weapon extends Item
{
    abstract public function getDamageRoll(): Roll;
}