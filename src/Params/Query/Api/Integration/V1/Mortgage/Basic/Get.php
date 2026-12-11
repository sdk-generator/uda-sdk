<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Integration\V1\Mortgage\Basic;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $reference;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $reference = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($reference !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reference = $reference;
        }
        $this->validateLevel('request');
    }
}
