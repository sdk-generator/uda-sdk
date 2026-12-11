<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\Usage;

final class Limits extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/backoffice/v1/usage/limits',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\Collections\\UsageLimitArray',
    ];

    /**
     * Check limits
     *
     * Retrieves the usage limits and quotas configured for the current account or organization.
     */
    public function get(?\UdaSDK\Params\Query\Api\Backoffice\V1\Usage\Limits\Get $query = null): \UdaSDK\Collections\UsageLimitArray
    {
        /** @var \UdaSDK\Collections\UsageLimitArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
