<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Backoffice\V1\Usage\Limits;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $window;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $window = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($window !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->window = $window;
        }
        $this->validateLevel('request');
    }
}
