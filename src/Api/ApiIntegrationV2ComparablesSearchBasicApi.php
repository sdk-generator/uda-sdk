<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ComparablesResultsBasic, ErrorDetail, HTTPValidationError};
use \UdaSDK\Query\QueryBasicApiIntegrationV2ComparablesSearchBasicGetQuery;

final class ApiIntegrationV2ComparablesSearchBasicApi extends UdaSDK
{
    public static function get(
        ?QueryBasicApiIntegrationV2ComparablesSearchBasicGetQuery $query = null,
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
