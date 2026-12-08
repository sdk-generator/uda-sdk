<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Backoffice\V1\Usage\ByInterval\ByEntity;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'email' => 'email',
            'endpoint' => 'endpoint',
            'success' => 'success',
            'window' => 'window',
        ],
    ];

    public ?string $email;
    public ?string $endpoint;
    public ?int $success;
    public ?string $window;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $email = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endpoint = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $success = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $window = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($email !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->email = $email;
        }
        if ($endpoint !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endpoint = $endpoint;
        }
        if ($success !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->success = $success;
        }
        if ($window !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->window = $window;
        }
        $this->validateLevel('request');
    }
}
