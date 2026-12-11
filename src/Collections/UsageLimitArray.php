<?php

declare(strict_types=1);

namespace UdaSDK\Collections;

/** @extends \TypedArray\TypedArray<\UdaSDK\DTOs\UsageLimit> */
final class UsageLimitArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\UsageLimit::class;
}
