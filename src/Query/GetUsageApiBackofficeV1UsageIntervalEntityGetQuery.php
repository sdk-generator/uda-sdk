<?php
declare(strict_types=1);

namespace UdaSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetUsageApiBackofficeV1UsageIntervalEntityGetQuery extends QueryParams
{
    public string $email;

    public string $endpoint;

    public int $success;

    public string $window;
}
