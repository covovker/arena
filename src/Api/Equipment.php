<?php

namespace Dnd\Api;

class Equipment extends Api
{
    public const ENDPOINT = 'equipment';

    protected array $methods = [
        'POST' => [
            'equip'
        ]
    ];

    public function equip(string $item, int $characterId)
    {
        return $this->success(123);
    }
}