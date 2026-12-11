<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\Usage;

final class ByInterval extends \UdaSDK\Client
{
    private const array GET_BY_ENTITY = [
        'method' => 'GET',
        'path' => '/api/backoffice/v1/usage/{interval}/{entity}',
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
        'responseType' => '\\UdaSDK\\Collections\\UsageRecordArray',
    ];

    /**
     * Check usage
     *
     * Returns aggregated usage statistics for a given time interval and entity type.
     */
    public function getByEntity(\UdaSDK\PathParams\Api\Backoffice\V1\Usage\ByInterval\ByEntity $identifier, ?\UdaSDK\Params\Query\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get $query = null): \UdaSDK\Collections\UsageRecordArray
    {
        /** @var \UdaSDK\Collections\UsageRecordArray $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ENTITY), path: $identifier, query: $query);
        return $result;
    }
}
