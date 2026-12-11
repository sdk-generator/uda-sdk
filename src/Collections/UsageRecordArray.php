<?php

declare(strict_types=1);

namespace UdaSDK\Collections;

/** @extends \TypedArray\TypedArray<\UdaSDK\DTOs\UsageRecord> */
final class UsageRecordArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\UsageRecord::class;
}
