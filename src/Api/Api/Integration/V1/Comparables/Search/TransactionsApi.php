<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Integration\V1\Comparables\Search;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ComparablesResultsBasic, HTTPValidationError};
use \UdaSDK\Query\Api\Integration\V1\Comparables\Search\Transactions\Get;

final class TransactionsApi extends UdaSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ComparablesResultsBasic {
        /** @var ComparablesResultsBasic $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/integration/v1/comparables/search/transactions',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ComparablesResultsBasic::class, 422 => HTTPValidationError::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
