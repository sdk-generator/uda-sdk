<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V2\Cadastral;

final class Advanced extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v2/cadastral/advanced',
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
                'type' => '\\stdClass',
                'schemaNullable' => false,
            ],
            422 => [
                'type' => '\\stdClass',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\stdClass',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\CadastralAdvancedOutput',
    ];

    /**
     * Advanced cadastral search
     *
     * Comprehensive property data for a cadastral reference, including estimated sale and rent valuations.
     */
    public function get(?\UdaSDK\Params\Query\Api\Integration\V2\Cadastral\Advanced\Get $query = null): \UdaSDK\DTOs\CadastralAdvancedOutput
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \UdaSDK\DTOs\CadastralAdvancedOutput $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
