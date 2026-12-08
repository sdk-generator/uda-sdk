<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V2\Indicators;

final class Basic extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v2/indicators/basic',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errors' => [
            422 => '\\UdaSDK\\DTOs\\ErrorDetail',
        ],
        'errorResponses' => [
            422 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\IndicatorsResult',
    ];

    /**
     * Indicators
     *
     * Returns market indicators by boundary, period (YYYYQQ), operation, area
     * category, typology, subtypology and construction type.
     */
    public function get(?\UdaSDK\Params\Query\Api\Integration\V2\Indicators\Basic\Get $query = null): \UdaSDK\DTOs\IndicatorsResult
    {
        /** @var \UdaSDK\DTOs\IndicatorsResult $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
