<?php

declare(strict_types=1);

namespace UdaSDK\Collections;

/** @extends \TypedArray\TypedArray<\UdaSDK\DTOs\ValidationError> */
final class ValidationErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\ValidationError::class;
}
