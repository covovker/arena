<?php

namespace Dnd\Core;

use Dnd\Core\Items\Item;
use Dnd\Core\Items\Traits\CanBeEquipped;
class Character
{
    public const int MAX_ITEMS_IN_HANDS = 2;

    protected(set) array $itemsInHands = [];

    protected(set) string $name = '';

    public function __construct()
    {

    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function unequip(Item $item): void
    {
        if (!in_array($item, $this->itemsInHands)) {
            throw new PublicException('item is not equipped');
        }
    }

    public function equipInHands(Item $itemToEquip): void
    {
        if (count($this->itemsInHands) > static::MAX_ITEMS_IN_HANDS) {
            throw new PublicException('hands are full');
        }

        if (!$itemToEquip->is(CanBeEquipped::class)) {
            throw new PublicException('item is not equippable');
        }

        if (!$itemToEquip->canBeEquippedBy($this)) {
            throw new PublicException('this character cannot equip this item');
        }

        if (count($this->itemsInHands) === static::MAX_ITEMS_IN_HANDS) {
            throw new PublicException('hands are full');
        }

        $this->itemsInHands[] = $itemToEquip;
    }
}