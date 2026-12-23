<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{CadastralOutput, ErrorDetail};
use \UdaSDK\Query\ReferenceQuery;

final class ApiIntegrationV2CadastralReferenceApi extends UdaSDK
{
    public static function get(
        ReferenceQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CadastralOutput {
        /** @var CadastralOutput $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/integration/v2/cadastral/reference',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => CadastralOutput::class, 404 => ErrorDetail::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
