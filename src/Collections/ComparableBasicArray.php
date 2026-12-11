<?php

declare(strict_types=1);

namespace UdaSDK\Collections;

/** @extends \TypedArray\TypedArray<\UdaSDK\DTOs\ComparableBasic> */
final class ComparableBasicArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\ComparableBasic::class;
}
