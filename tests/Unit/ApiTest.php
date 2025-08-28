<?php


namespace Tests\Unit;

use Codeception\AssertThrows;
use Codeception\Stub;
use Dnd\Api\Api;
use Tests\Support\UnitTester;

class ApiTest extends \Codeception\Test\Unit
{
    use AssertThrows;

    protected UnitTester $tester;

    protected function _before()
    {
    }

    // tests
    public function testEndpoint()
    {
        $stub = Stub::make(Api::class, [
            'methods' => [
                'GET' => [
                    'existingMethod'
                ]
            ],

            'existingMethod' => fn(int $a) => $a + 1
        ]);

        try {
            $stub->call('POST', 'existingMethod', []);
            $stub->call('GET', 'something', []);
            $stub->call('GET', 'existingMethod', ['abc']);
        } catch (\Exception $e) {
            $this->assertFalse($e instanceOf \Dnd\Core\PublicException);
        } catch (\Error $e) {
            $this->assertFalse($e instanceOf \Dnd\Core\PublicException);
        }

        $this->assertDoesNotThrow(null, function () use ($stub) {
            $stub->call('GET', 'existingMethod', [123]);
        });
    }
}
