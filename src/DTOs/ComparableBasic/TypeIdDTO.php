<?php

declare(strict_types=1);

namespace UdaSDK\DTOs\ComparableBasic;

final class TypeIdDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\stdClass::class, 'int', 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
