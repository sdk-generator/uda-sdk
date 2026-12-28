<?php
declare(strict_types=1);

namespace UdaSDK\Path\Api\Backoffice\V1\Usage\ByInterval;

use \SDKRuntime\Request\UriParams;
use \UdaSDK\Enums\Api\Backoffice\V1\Usage\ByInterval\ByEntity\PathInterval;

final class ByEntity extends UriParams
{
    public string $entity;

    public PathInterval $interval;
}
