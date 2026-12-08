<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Integration\V2\Comparables\Search\Basic;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'address' => 'address',
            'area' => 'area',
            'ascending' => 'ascending',
            'asset_id' => 'asset_id',
            'build_status_id' => 'build_status_id',
            'cadastral_ref' => 'cadastral_ref',
            'comparison_type' => 'comparison_type',
            'construction_year' => 'construction_year',
            'dates_range' => 'dates_range',
            'distance' => 'distance',
            'distribution_id' => 'distribution_id',
            'flag_potencial_promotion' => 'flag_potencial_promotion',
            'floor' => 'floor',
            'garage' => 'garage',
            'has_access_24h' => 'has_access_24h',
            'has_air_conditioner' => 'has_air_conditioner',
            'has_automatic_door' => 'has_automatic_door',
            'has_bathroom' => 'has_bathroom',
            'has_elevator' => 'has_elevator',
            'has_facade' => 'has_facade',
            'has_heating' => 'has_heating',
            'has_kitchen' => 'has_kitchen',
            'has_loading_dock' => 'has_loading_dock',
            'has_pool' => 'has_pool',
            'has_security' => 'has_security',
            'has_smoke_outlet' => 'has_smoke_outlet',
            'has_storage' => 'has_storage',
            'has_storefront' => 'has_storefront',
            'has_terrace' => 'has_terrace',
            'has_warehouse' => 'has_warehouse',
            'id_uda' => 'id_uda',
            'include_duplicates' => 'include_duplicates',
            'is_active' => 'is_active',
            'is_exterior' => 'is_exterior',
            'lat' => 'lat',
            'lon' => 'lon',
            'n_baths' => 'n_baths',
            'n_rooms' => 'n_rooms',
            'operation_type_id' => 'operation_type_id',
            'output' => 'output',
            'outside' => 'outside',
            'page_num' => 'page_num',
            'price' => 'price',
            'property_type_id' => 'property_type_id',
            'sort_by' => 'sort_by',
            'source_id' => 'source_id',
            'typology_type_id' => 'typology_type_id',
        ],
    ];

    public ?string $address;
    public ?string $area;
    public ?int $ascending;
    public ?int $asset_id;
    public ?string $build_status_id;
    public ?int $cadastral_ref;
    public ?string $comparison_type;
    public ?string $construction_year;
    public ?string $dates_range;
    public ?int $distance;
    public ?string $distribution_id;
    public ?int $flag_potencial_promotion;
    public ?string $floor;
    public ?int $garage;
    public ?int $has_access_24h;
    public ?int $has_air_conditioner;
    public ?int $has_automatic_door;
    public ?int $has_bathroom;
    public ?int $has_elevator;
    public ?int $has_facade;
    public ?int $has_heating;
    public ?int $has_kitchen;
    public ?int $has_loading_dock;
    public ?int $has_pool;
    public ?int $has_security;
    public ?int $has_smoke_outlet;
    public ?int $has_storage;
    public ?int $has_storefront;
    public ?int $has_terrace;
    public ?int $has_warehouse;
    public ?string $id_uda;
    public ?int $include_duplicates;
    public ?int $is_active;
    public ?int $is_exterior;
    public ?float $lat;
    public ?float $lon;
    public ?string $n_baths;
    public ?string $n_rooms;
    public ?int $operation_type_id;
    public ?string $output;
    public ?int $outside;
    public ?int $page_num;
    public ?string $price;
    public ?string $property_type_id;
    public ?string $sort_by;
    public ?string $source_id;
    public ?int $typology_type_id;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $address = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $area = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ascending = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $asset_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $build_status_id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $cadastral_ref = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $comparison_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $construction_year = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $dates_range = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $distance = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $distribution_id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $flag_potencial_promotion = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $floor = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $garage = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_access_24h = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_air_conditioner = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_automatic_door = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_bathroom = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_elevator = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_facade = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_heating = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_kitchen = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_loading_dock = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_pool = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_security = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_smoke_outlet = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_storage = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_storefront = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_terrace = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_warehouse = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $id_uda = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $include_duplicates = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $is_active = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $is_exterior = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lat = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lon = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $n_baths = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $n_rooms = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $operation_type_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $output = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $outside = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_num = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $price = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $property_type_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sort_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $source_id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $typology_type_id = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($address !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->address = $address;
        }
        if ($area !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->area = $area;
        }
        if ($ascending !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ascending = $ascending;
        }
        if ($asset_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->asset_id = $asset_id;
        }
        if ($build_status_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->build_status_id = $build_status_id;
        }
        if ($cadastral_ref !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->cadastral_ref = $cadastral_ref;
        }
        if ($comparison_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->comparison_type = $comparison_type;
        }
        if ($construction_year !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->construction_year = $construction_year;
        }
        if ($dates_range !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->dates_range = $dates_range;
        }
        if ($distance !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->distance = $distance;
        }
        if ($distribution_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->distribution_id = $distribution_id;
        }
        if ($flag_potencial_promotion !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->flag_potencial_promotion = $flag_potencial_promotion;
        }
        if ($floor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->floor = $floor;
        }
        if ($garage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->garage = $garage;
        }
        if ($has_access_24h !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_access_24h = $has_access_24h;
        }
        if ($has_air_conditioner !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_air_conditioner = $has_air_conditioner;
        }
        if ($has_automatic_door !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_automatic_door = $has_automatic_door;
        }
        if ($has_bathroom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_bathroom = $has_bathroom;
        }
        if ($has_elevator !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_elevator = $has_elevator;
        }
        if ($has_facade !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_facade = $has_facade;
        }
        if ($has_heating !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_heating = $has_heating;
        }
        if ($has_kitchen !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_kitchen = $has_kitchen;
        }
        if ($has_loading_dock !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_loading_dock = $has_loading_dock;
        }
        if ($has_pool !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_pool = $has_pool;
        }
        if ($has_security !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_security = $has_security;
        }
        if ($has_smoke_outlet !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_smoke_outlet = $has_smoke_outlet;
        }
        if ($has_storage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_storage = $has_storage;
        }
        if ($has_storefront !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_storefront = $has_storefront;
        }
        if ($has_terrace !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_terrace = $has_terrace;
        }
        if ($has_warehouse !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_warehouse = $has_warehouse;
        }
        if ($id_uda !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id_uda = $id_uda;
        }
        if ($include_duplicates !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_duplicates = $include_duplicates;
        }
        if ($is_active !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->is_active = $is_active;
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
        if ($n_baths !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->n_baths = $n_baths;
        }
        if ($n_rooms !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->n_rooms = $n_rooms;
        }
        if ($operation_type_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->operation_type_id = $operation_type_id;
        }
        if ($output !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->output = $output;
        }
        if ($outside !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->outside = $outside;
        }
        if ($page_num !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_num = $page_num;
        }
        if ($price !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->price = $price;
        }
        if ($property_type_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->property_type_id = $property_type_id;
        }
        if ($sort_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_by = $sort_by;
        }
        if ($source_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->source_id = $source_id;
        }
        if ($typology_type_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->typology_type_id = $typology_type_id;
        }
        $this->validateLevel('request');
    }
}
