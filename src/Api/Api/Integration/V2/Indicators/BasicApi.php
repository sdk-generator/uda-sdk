<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Integration\V2\Indicators;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ErrorDetail, IndicatorsResult};
use \UdaSDK\Query\Api\Integration\V2\Indicators\Basic\Get;

final class BasicApi extends UdaSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IndicatorsResult {
        /** @var IndicatorsResult $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/integration/v2/indicators/basic',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => IndicatorsResult::class, 422 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
