<?php

declare(strict_types=1);

namespace UdaSDK\Collections;

/** @extends \TypedArray\TypedArray<\UdaSDK\DTOs\IndicatorRow> */
final class IndicatorRowArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\IndicatorRow::class;
}
