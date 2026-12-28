<?php
declare(strict_types=1);

namespace UdaSDK\Api\Api\Backoffice\V1\App;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\DTOs\{ApplicationCreate, ApplicationCreated, HTTPValidationError};

final class CreateApi extends UdaSDK
{
    public static function post(
        ApplicationCreate|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ApplicationCreated {
        /** @var ApplicationCreated $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/backoffice/v1/app/create',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ApplicationCreated::class, 422 => HTTPValidationError::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
