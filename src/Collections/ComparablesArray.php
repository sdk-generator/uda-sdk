<?php

declare(strict_types=1);

namespace UdaSDK\Collections;

/** @extends \TypedArray\TypedArray<\stdClass> */
final class ComparablesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \stdClass::class;
}
