<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;
use \UdaSDK\DTOs\ComparableBasic;

final class ComparableBasicArray extends TypedCollection
{
    protected ComparableBasic $type;
}
