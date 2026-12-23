<?php
declare(strict_types=1);

namespace UdaSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \UdaSDK\Enums\Interval;

final class EntityIntervalPath extends UriParams
{
    #[Required]
    public string $entity;

    #[Required]
    public Interval $interval;
}
