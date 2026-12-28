<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;
use \UdaSDK\DTOs\UsageLimit;

final class UsageLimitArray extends TypedCollection
{
    protected UsageLimit $type;
}
