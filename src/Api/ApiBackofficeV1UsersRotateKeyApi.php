<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;

final class ApiBackofficeV1UsersRotateKeyApi extends UdaSDK
{
    public static function post(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): stdClass {
        return self::call(
            method: Methods::POST,
            uri: '/api/backoffice/v1/users/rotate-key',
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
