<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ErrorDetail, MortgagePreApproval};
use \UdaSDK\Query\GetMortgageBasicApiIntegrationV1MortgageBasicGetQuery;

final class ApiIntegrationV1MortgageBasicApi extends UdaSDK
{
    public static function get(
        ?GetMortgageBasicApiIntegrationV1MortgageBasicGetQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MortgagePreApproval {
        /** @var MortgagePreApproval $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/integration/v1/mortgage/basic',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => MortgagePreApproval::class, 404 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
