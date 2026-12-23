<?php
declare(strict_types=1);

namespace UdaSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \UdaSDK\Enums\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get\PathInterval;

final class GetUsageApiBackofficeV1UsageIntervalEntityGetPath extends UriParams
{
    #[Required]
    public string $entity;

    #[Required]
    public PathInterval $interval;
}
