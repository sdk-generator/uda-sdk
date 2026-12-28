<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Backoffice\V1\Usage;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\Collections\UsageLimitArray;
use \UdaSDK\DTOs\ErrorDetail;
use \UdaSDK\Query\Api\Backoffice\V1\Usage\Limits\Get;

final class LimitsApi extends UdaSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UsageLimitArray {
        /** @var UsageLimitArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/backoffice/v1/usage/limits',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => UsageLimitArray::class, 400 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
