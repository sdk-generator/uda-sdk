<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;

final class ValidationErrorLoc extends TypedCollection
{
    protected string|int $type;
}
