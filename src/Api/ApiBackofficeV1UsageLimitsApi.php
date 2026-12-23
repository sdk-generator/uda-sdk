<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\Collections\GetLimitsApiBackofficeV1UsageLimitsGetResponse200;
use \UdaSDK\DTOs\ErrorDetail;
use \UdaSDK\Query\GetLimitsApiBackofficeV1UsageLimitsGetQuery;

final class ApiBackofficeV1UsageLimitsApi extends UdaSDK
{
    public static function get(
        ?GetLimitsApiBackofficeV1UsageLimitsGetQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetLimitsApiBackofficeV1UsageLimitsGetResponse200 {
        /** @var GetLimitsApiBackofficeV1UsageLimitsGetResponse200 $result */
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
            responses: [200 => GetLimitsApiBackofficeV1UsageLimitsGetResponse200::class, 400 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
