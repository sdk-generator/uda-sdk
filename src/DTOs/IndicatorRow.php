<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\ValueMap;

final class IndicatorRow extends DTO
{
    public string $_id;

    public string $boundary_admin;

    public int $boundary_id;

    public string $boundary_name;

    public int $boundary_type;

    public int $category_id;

    public int $construction_type;

    public mixed $geometry;

    public int $operation;

    public ?float $output_absorption;

    public ?float $output_absorption_4q;

    public ?float $output_pricemean;

    public ?float $output_priceunit;

    public ?float $output_priceunit_official;

    public ?float $output_units;

    public string $period_code;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
