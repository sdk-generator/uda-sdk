<?php

declare(strict_types=1);

namespace UdaSDK\PathParams\Api\Backoffice\V1\Usage\ByInterval;

final class ByEntity extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'entity',
        'interval',
    ];

    public string $entity;
    public \UdaSDK\Enums\IntervalEnum $interval;

    public function __construct(string $entity, \UdaSDK\Enums\IntervalEnum $interval)
    {
        $this->entity = $entity;
        $this->interval = $interval;
        $this->validateLevel('request');
    }
}
