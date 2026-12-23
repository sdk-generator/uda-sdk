<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ErrorDetail, IndicatorsResult};
use \UdaSDK\Query\GetBasicApiIntegrationV2IndicatorsBasicGetQuery;

final class ApiIntegrationV2IndicatorsBasicApi extends UdaSDK
{
    public static function get(
        ?GetBasicApiIntegrationV2IndicatorsBasicGetQuery $query = null,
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
