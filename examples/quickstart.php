<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;
use \UdaSDK\Api\Api\Backoffice\V1\CreateTokenApi;

$id = getenv('UDA_CONSUMER_ID') ?: throw new RuntimeException('Set UDA_CONSUMER_ID.');
$secret = getenv('UDA_CONSUMER_SECRET') ?: throw new RuntimeException('Set UDA_CONSUMER_SECRET.');
$connector = new Connector(
    CreateTokenApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security([
        'ConsumerId' => ApiKey::header('x-consumer-id', $id),
        'ConsumerSecret' => ApiKey::header('x-consumer-secret', $secret),
    ]),
);

$token = CreateTokenApi::post(connector: $connector);
echo $token->expires_in, " seconds\n";
