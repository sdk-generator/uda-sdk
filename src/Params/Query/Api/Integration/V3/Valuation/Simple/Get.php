<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Integration\V3\Valuation\Simple;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'address' => 'address',
            'area' => 'area',
            'build_status' => 'build_status',
            'construction_type' => 'construction_type',
            'country' => 'country',
            'floor' => 'floor',
            'has_air_conditioner' => 'has_air_conditioner',
            'has_elevator' => 'has_elevator',
            'has_garage' => 'has_garage',
            'has_pool' => 'has_pool',
            'has_storage' => 'has_storage',
            'has_terrace' => 'has_terrace',
            'is_exterior' => 'is_exterior',
            'lat' => 'lat',
            'lon' => 'lon',
            'nbaths' => 'nbaths',
            'operation' => 'operation',
            'price_basis' => 'price_basis',
            'property_type' => 'property_type',
            'reference' => 'reference',
            'rooms' => 'rooms',
            'typology_type' => 'typology_type',
        ],
    ];

    public ?string $address;
    public ?float $area;
    public ?int $build_status;
    public ?int $construction_type;
    public ?string $country;
    public ?float $floor;
    public ?int $has_air_conditioner;
    public ?int $has_elevator;
    public ?int $has_garage;
    public ?int $has_pool;
    public ?int $has_storage;
    public ?int $has_terrace;
    public ?int $is_exterior;
    public ?float $lat;
    public ?float $lon;
    public ?int $nbaths;
    public ?int $operation;
    public ?\UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get\Query\PriceBasisEnum $price_basis;
    public ?int $property_type;
    public ?string $reference;
    public ?int $rooms;
    public ?int $typology_type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $address = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $area = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $build_status = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $construction_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $country = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $floor = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_air_conditioner = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_elevator = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_garage = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_pool = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_storage = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_terrace = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $is_exterior = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lat = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lon = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $nbaths = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $operation = \SDKGenerator\Runtime\Omitted::Value, \UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get\Query\PriceBasisEnum|null|\SDKGenerator\Runtime\Omitted $price_basis = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $property_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $reference = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $rooms = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $typology_type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($address !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->address = $address;
        }
        if ($area !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->area = $area;
        }
        if ($build_status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->build_status = $build_status;
        }
        if ($construction_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->construction_type = $construction_type;
        }
        if ($country !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->country = $country;
        }
        if ($floor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->floor = $floor;
        }
        if ($has_air_conditioner !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_air_conditioner = $has_air_conditioner;
        }
        if ($has_elevator !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_elevator = $has_elevator;
        }
        if ($has_garage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_garage = $has_garage;
        }
        if ($has_pool !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_pool = $has_pool;
        }
        if ($has_storage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_storage = $has_storage;
        }
        if ($has_terrace !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_terrace = $has_terrace;
        }
        if ($is_exterior !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->is_exterior = $is_exterior;
        }
        if ($lat !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lat = $lat;
        }
        if ($lon !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lon = $lon;
        }
        if ($nbaths !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nbaths = $nbaths;
        }
        if ($operation !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->operation = $operation;
        }
        if ($price_basis !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->price_basis = $price_basis;
        }
        if ($property_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->property_type = $property_type;
        }
        if ($reference !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reference = $reference;
        }
        if ($rooms !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->rooms = $rooms;
        }
        if ($typology_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->typology_type = $typology_type;
        }
        $this->validateLevel('request');
    }
}
