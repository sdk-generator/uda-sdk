<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V2\Cadastral;

final class Reference extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v2/cadastral/reference',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errors' => [
            404 => '\\UdaSDK\\DTOs\\ErrorDetail',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\CadastralOutput',
    ];

    /**
     * Cadastral by Reference
     *
     * Detailed information about a cadastral reference.
     */
    public function get(?\UdaSDK\Params\Query\Api\Integration\V2\Cadastral\Reference\Get $query = null): \UdaSDK\DTOs\CadastralOutput
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \UdaSDK\DTOs\CadastralOutput $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
