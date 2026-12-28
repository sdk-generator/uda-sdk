<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Backoffice\V1\Usage;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\Collections\UsageRecordArray;
use \UdaSDK\DTOs\ErrorDetail;
use \UdaSDK\Path\Api\Backoffice\V1\Usage\ByInterval\ByEntity;
use \UdaSDK\Query\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get;

final class ByIntervalApi extends UdaSDK
{
    public static function getByIntervalAndEntity(
        ByEntity $path,
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UsageRecordArray {
        /** @var UsageRecordArray $result */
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
            responses: [200 => UsageRecordArray::class, 400 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
