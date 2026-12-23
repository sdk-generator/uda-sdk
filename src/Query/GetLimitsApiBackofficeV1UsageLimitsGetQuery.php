<?php
declare(strict_types=1);

namespace UdaSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetLimitsApiBackofficeV1UsageLimitsGetQuery extends QueryParams
{
    public string $window;
}
