<?php
declare(strict_types=1);

namespace UdaSDK\Query\Api\Integration\V1\Mortgage\Basic;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $reference;
}
