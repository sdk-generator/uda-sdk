<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Backoffice\V1\App\RotateSecret;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'consumer_id',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $consumer_id;

    public function __construct(string $consumer_id)
    {
        $this->consumer_id = $consumer_id;
        $this->validateLevel('request');
    }
}
