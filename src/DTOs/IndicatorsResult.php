<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class IndicatorsResult extends \SDKGenerator\Runtime\DTO
{
    public int $code;
    public \TypedArray\StringArray $features;
    public string $message;
    public \UdaSDK\DTOs\Pagination $pagination;
    public \stdClass $query_params;
    public \UdaSDK\Collections\IndicatorRowArray $results;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_int($value) ? $this->code = $value : parent::assignMember($name, $value),
            'features' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->features = $list : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'pagination' => $value instanceof \stdClass ? $this->pagination = new \UdaSDK\DTOs\Pagination($value) : parent::assignMember($name, $value),
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \UdaSDK\Collections\IndicatorRowArray(\SDKGenerator\Runtime\Hydrator::models($value, \UdaSDK\DTOs\IndicatorRow::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
