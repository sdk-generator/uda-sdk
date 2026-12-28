<?php
declare(strict_types=1);

namespace UdaSDK\Collections;

use \TypedArray\TypedCollection;
use \UdaSDK\DTOs\Application;

final class ApplicationArray extends TypedCollection
{
    protected Application $type;
}
