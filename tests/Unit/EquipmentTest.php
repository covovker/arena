<?php


namespace Tests\Unit;

use Codeception\AssertThrows;
use Dnd\Core\Character;
use Dnd\Core\PublicException;
use Dnd\Core\Items\Longsword;
use Dnd\Core\Items\Shield;
use Tests\Support\UnitTester;

class EquipmentTest extends \Codeception\Test\Unit
{
    use AssertThrows;

    protected UnitTester $tester;

    protected function _before()
    {
    }

    public function testCanEquipWeapon()
    {
        $char = new Character();
        $char->equipInHands(new Longsword());
    }

    public function testCantEquipTooMuchItems()
    {
        $char = new Character();
        $char->equipInHands(new Longsword());
        $char->equipInHands(new Shield());
        $this->assertThrows(PublicException::class, function () use ($char) {
            $char->equipInHands(new Shield());
        });
    }

    public function testUnequip()
    {
        $char = new Character();

        $char->equipInHands($longsword = new Longsword());
        $char->unequip($longsword);

        $this->assertThrows(PublicException::class, function () use ($char) {
            $char->unequip(new Shield());
        });
    }
}
