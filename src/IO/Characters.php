<?php

namespace Dnd\IO;

use Dnd\Core\Character;
use Dnd\Core\Items\Item;

class Characters
{
    public function loadCharacter(): Character
    {
        return new Character();
    }

    public function saveCharacter(Character $character): void
    {

    }

    public function buildCharacter(array $data): Character
    {
        $char = new Character();
        $char->setName($data['name']);
        $equipment = json_decode($data['equipment'], true);

        foreach ($equipment['hands'] as $item) {
            $char->equipInHands(Item::deserialize($item));
        }

        return $char;
    }

    public function prepareCharacter(Character $char): array
    {
        return [
            'name' => $char->name,
            'equipment' => $this->serializeEquipment($char)
        ];
    }

    protected function serializeEquipment(Character $char): string
    {
        return json_encode([
            'hands' => array_map(fn(Item $item) => $item->serialize(), $char->itemsInHands)
        ]);
    }
}