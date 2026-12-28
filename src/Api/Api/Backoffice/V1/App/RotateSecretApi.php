<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Backoffice\V1\App;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\HTTPValidationError;
use \UdaSDK\Query\Api\Backoffice\V1\App\RotateSecret\Post;

final class RotateSecretApi extends UdaSDK
{
    public static function post(
        Post $query,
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
