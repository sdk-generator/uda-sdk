<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Integration\V2\Cadastral\Reference;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'reference',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'reference' => 'reference',
        ],
    ];

    public string $reference;

    public function __construct(string $reference)
    {
        $this->reference = $reference;
        $this->validateLevel('request');
    }
}
