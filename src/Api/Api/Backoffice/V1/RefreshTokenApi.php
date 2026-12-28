<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Backoffice\V1;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ErrorDetail, TokenResponse};

final class RefreshTokenApi extends UdaSDK
{
    public static function post(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TokenResponse {
        /** @var TokenResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/backoffice/v1/refresh-token',
            requirements: [
                [
                    'ConsumerId' => [],
                    'ConsumerSecret' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => TokenResponse::class, 403 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
