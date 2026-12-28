<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;
use \UdaSDK\DTOs\UsageRecord;

final class UsageRecordArray extends TypedCollection
{
    protected UsageRecord $type;
}
