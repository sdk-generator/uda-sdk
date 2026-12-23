<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;
use \UdaSDK\DTOs\UsageLimit;

final class GetLimitsApiBackofficeV1UsageLimitsGetResponse200 extends TypedCollection
{
    protected UsageLimit $type;
}
