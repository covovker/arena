<?php

namespace Dnd;

use Dnd\Api\Api;

class App
{
    public function run()
    {
        $api = new Api();
        $api->init();
        $apiCall = $api->getApiCallData($_SERVER);
        if ($apiCall) {
            $result = $apiCall['endpoint']->call(...$apiCall);
            header('Content-Type: application/json');
            echo json_encode($result);
        }
    }
}
