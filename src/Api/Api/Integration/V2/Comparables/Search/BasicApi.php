<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Integration\V2\Comparables\Search;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ComparablesResultsBasic, ErrorDetail, HTTPValidationError};
use \UdaSDK\Query\Api\Integration\V2\Comparables\Search\Basic\Get;

final class BasicApi extends UdaSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ComparablesResultsBasic {
        /** @var ComparablesResultsBasic $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/integration/v2/comparables/search/basic',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ComparablesResultsBasic::class, 404 => ErrorDetail::class, 422 => HTTPValidationError::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
