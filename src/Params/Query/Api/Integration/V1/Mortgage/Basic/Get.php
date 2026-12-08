<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Integration\V1\Mortgage\Basic;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'reference' => 'reference',
        ],
    ];

    public ?string $reference;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $reference = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($reference !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reference = $reference;
        }
        $this->validateLevel('request');
    }
}
