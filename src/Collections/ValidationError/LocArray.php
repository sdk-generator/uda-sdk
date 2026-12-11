<?php

declare(strict_types=1);

namespace UdaSDK\Collections\ValidationError;

/** @extends \TypedArray\TypedArray<\UdaSDK\DTOs\ValidationError\LocDTO> */
final class LocArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\ValidationError\LocDTO::class;
}
