<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\Collections\GetUsageApiBackofficeV1UsageIntervalEntityGetResponse200;
use \UdaSDK\DTOs\ErrorDetail;
use \UdaSDK\Path\GetUsageApiBackofficeV1UsageIntervalEntityGetPath;
use \UdaSDK\Query\GetUsageApiBackofficeV1UsageIntervalEntityGetQuery;

final class ApiBackofficeV1UsageApi extends UdaSDK
{
    public static function getByIntervalAndEntity(
        GetUsageApiBackofficeV1UsageIntervalEntityGetPath $path,
        ?GetUsageApiBackofficeV1UsageIntervalEntityGetQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetUsageApiBackofficeV1UsageIntervalEntityGetResponse200 {
        /** @var GetUsageApiBackofficeV1UsageIntervalEntityGetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/backoffice/v1/usage/{interval}/{entity}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => GetUsageApiBackofficeV1UsageIntervalEntityGetResponse200::class, 400 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
