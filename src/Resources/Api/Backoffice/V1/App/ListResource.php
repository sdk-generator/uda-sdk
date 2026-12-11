<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\App;

final class ListResource extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/backoffice/v1/app/list',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'responseType' => '\\UdaSDK\\Collections\\ApplicationArray',
    ];

    /**
     * List (Application)
     */
    public function get(): \UdaSDK\Collections\ApplicationArray
    {
        /** @var \UdaSDK\Collections\ApplicationArray $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
