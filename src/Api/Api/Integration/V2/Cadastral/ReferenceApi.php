<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Integration\V2\Cadastral;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{CadastralOutput, ErrorDetail};
use \UdaSDK\Query\Api\Integration\V2\Cadastral\Reference\Get;

final class ReferenceApi extends UdaSDK
{
    public static function get(
        Get $query,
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
