<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\HTTPValidationError;
use \UdaSDK\Query\ConsumerIdQuery;

final class ApiBackofficeV1AppRotateSecretApi extends UdaSDK
{
    public static function post(
        ConsumerIdQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): string {
        /** @var string $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/backoffice/v1/app/rotate-secret',
            query: $query,
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => 'string', 422 => HTTPValidationError::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
