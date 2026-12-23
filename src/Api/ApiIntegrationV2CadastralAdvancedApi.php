<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\CadastralAdvancedOutput;
use \UdaSDK\Query\ReferenceQuery;

final class ApiIntegrationV2CadastralAdvancedApi extends UdaSDK
{
    public static function get(
        ReferenceQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CadastralAdvancedOutput {
        /** @var CadastralAdvancedOutput $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/integration/v2/cadastral/advanced',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => CadastralAdvancedOutput::class, 400 => stdClass::class, 422 => stdClass::class, 429 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
