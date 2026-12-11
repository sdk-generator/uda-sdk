<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class Coordinates extends \SDKGenerator\Runtime\DTO
{
    public ?\TypedArray\FloatArray $coordinates;
    public ?string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'coordinates' => $value === null ? $this->coordinates = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\FloatArray::class, 'float')) !== null ? $this->coordinates = $list : parent::assignMember($name, $value)),
            'type' => $value === null || is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
