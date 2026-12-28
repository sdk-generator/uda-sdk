<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Integration\V3\Valuation;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ErrorDetail, ValuationResult};
use \UdaSDK\Query\Api\Integration\V3\Valuation\Simple\Get;

final class SimpleApi extends UdaSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ValuationResult {
        /** @var ValuationResult $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/integration/v3/valuation/simple',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ValuationResult::class, 400 => ErrorDetail::class, 422 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
