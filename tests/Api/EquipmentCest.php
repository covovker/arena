<?php

declare(strict_types=1);


namespace Tests\Api;

use Tests\Support\ApiTester;

final class EquipmentCest
{
    public function _before(ApiTester $I): void
    {
        // Code here will be executed before each test.
    }

    public function equipItem(ApiTester $I): void
    {
        $response = $this->doAuthenticatedRequest($I, 'equipment/equip', ['longsword']);
    }

    public function unequipItem(ApiTester $I): void
    {

    }

    protected function doAuthenticatedRequest(ApiTester $I, string $endpoint, array $data): array
    {
        $I->amHttpAuthenticated('service_user', '123456');
        $I->haveHttpHeader('Content-Type', 'application/x-www-form-urlencoded');
        $I->sendPost($endpoint . '?XDEBUG_SESSION_START=PHPSTORM', $data);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseContains('{"result":"ok"}');

        return $I->grabResponse();
    }
}
