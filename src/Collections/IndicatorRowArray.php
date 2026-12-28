<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;
use \UdaSDK\DTOs\IndicatorRow;

final class IndicatorRowArray extends TypedCollection
{
    protected IndicatorRow $type;
}
