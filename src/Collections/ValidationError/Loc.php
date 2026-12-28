<?php
declare(strict_types=1);

namespace UdaSDK\Collections\ValidationError;

use \TypedArray\TypedCollection;

final class Loc extends TypedCollection
{
    protected string|int $type;
}
