<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\App;

final class Revoke extends \UdaSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/backoffice/v1/app/revoke',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errors' => [
            422 => '\\UdaSDK\\DTOs\\HTTPValidationError',
        ],
        'errorResponses' => [
            422 => [
                'type' => '\\UdaSDK\\DTOs\\HTTPValidationError',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => 'string',
    ];

    /**
     * Revoke Key (Application)
     */
    public function post(?\UdaSDK\Params\Query\Api\Backoffice\V1\App\Revoke\Post $query = null): string
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var string $result */
        $result = $this->executeInputs(self::operation(self::POST), query: $query);
        return $result;
    }
}
