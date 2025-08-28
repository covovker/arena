<?php

namespace Dnd\Core\Items;
use ReflectionClass;

class Item
{
    public function is(string $className): true
    {
        return array_key_exists($className, class_uses($this));
    }

    public function serialize(): string
    {
        $reflect = new ReflectionClass($this);

        return $reflect->getShortName();
    }

    public static function deserialize(string $name): static
    {
        if (!class_exists('\DnD\Core\Items\\' . $name)) {
            throw new \InvalidArgumentException('unknown item');
        }

        return new ('\Dnd\Core\Items\\' . $name)();
    }
}