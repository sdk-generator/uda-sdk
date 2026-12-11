<?php

declare(strict_types=1);

namespace UdaSDK\Collections;

/** @extends \TypedArray\TypedArray<\UdaSDK\DTOs\Application> */
final class ApplicationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\Application::class;
}
