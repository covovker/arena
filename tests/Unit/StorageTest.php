<?php


namespace Tests\Unit;

use Dnd\Core\Character;
use Dnd\Core\Items\Longsword;
use Dnd\IO\Characters;
use Tests\Support\UnitTester;

class StorageTest extends \Codeception\Test\Unit
{

    protected UnitTester $tester;

    protected function _before()
    {
    }

    // tests
    public function testPrepareCharacterForSaving()
    {
        $char = new Character();
        $char->setName('Roland');
        $char->equipInHands(new Longsword());

        $repo = new Characters();
        $prepared = $repo->prepareCharacter($char);
        $this->assertEquals(['name' => 'Roland', 'equipment' => '{"hands":["Longsword"]}'], $prepared);
    }

    public function testBuildsCharacter()
    {
        $data = [
            'id' => 12345,
            'name' => 'Roland',
            'equipment' => '{"hands":["Longsword"]}',
        ];

        $repo = new Characters();

        $char = $repo->buildCharacter($data);
        $this->assertEquals('Roland', $char->name);
        $this->assertTrue($char->itemsInHands[0] instanceof Longsword);
    }
}
