<?php
declare(strict_types=1);

namespace UdaSDK\Query\Api\Backoffice\V1\Usage\Limits;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $window;
}
