<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\Users;

final class RotateKey extends \UdaSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/backoffice/v1/users/rotate-key',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'responseType' => '\\stdClass',
    ];

    /**
     * Rotate Key (User)
     *
     * Generates a new master API Key and invalidates the old one.
     */
    public function post(): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::POST));
        return $result;
    }
}
