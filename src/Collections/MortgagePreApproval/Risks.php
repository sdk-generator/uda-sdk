<?php
declare(strict_types=1);

namespace UdaSDK\Collections\MortgagePreApproval;

use \TypedArray\TypedMap;
use \UdaSDK\Collections\IntegerMap;

final class Risks extends TypedMap
{
    protected IntegerMap $type;
}
