<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Backoffice\V1\App;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\Collections\ApplicationArray;

final class ListModelApi extends UdaSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ApplicationArray {
        return self::call(
            method: Methods::GET,
            uri: '/api/backoffice/v1/app/list',
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ApplicationArray::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
