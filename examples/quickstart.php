<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use SDKGenerator\Runtime\Security\SecurityCredentials;
use UdaSDK\Api\Backoffice\V1\CreateToken;
use UdaSDK\Api\Integration\V3\Valuation\Simple as Valuation;
use UdaSDK\Configuration;
use UdaSDK\Params\Query\Api\Integration\V3\Valuation\Simple\Get as ValuationParams;
use UdaSDK\PulseAPISDK;

// 1. Access token from your consumer id and secret (valid about one hour).
$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials([
    'ConsumerId' => getenv('UDA_CONSUMER_ID') ?: '',
    'ConsumerSecret' => getenv('UDA_CONSUMER_SECRET') ?: '',
]);
PulseAPISDK::configure($configuration);
$token = CreateToken::post();

// 2. Value an asset with it.
$configuration->securityCredentials = new SecurityCredentials(['BearerToken' => $token->access_token]);
PulseAPISDK::configure($configuration);

$params = new ValuationParams(address: 'CALLE HUESCA 27, MADRID', area: 100, rooms: 3);
$valuation = Valuation::get($params);

if (isset($valuation->avm_value)) {
    echo $valuation->avm_value, " EUR\n";
}
