<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Integration\V2\Cadastral;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\CadastralAdvancedOutput;
use \UdaSDK\Query\Api\Integration\V2\Cadastral\Advanced\Get;

final class AdvancedApi extends UdaSDK
{
    public static function get(
        Get $query,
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
