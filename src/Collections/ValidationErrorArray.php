<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;
use \UdaSDK\DTOs\ValidationError;

final class ValidationErrorArray extends TypedCollection
{
    protected ValidationError $type;
}
