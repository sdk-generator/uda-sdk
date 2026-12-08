<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Integration\V1\Comparables\Search\Transactions;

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
            'closing_match_score' => 'closing_match_score',
            'comparison_type' => 'comparison_type',
            'construction_year' => 'construction_year',
            'dates_range' => 'dates_range',
            'distance' => 'distance',
            'distribution_id' => 'distribution_id',
            'flag_potencial_promotion' => 'flag_potencial_promotion',
            'floor' => 'floor',
            'garage' => 'garage',
            'gross_yield_asking_price' => 'gross_yield_asking_price',
            'gross_yield_estimated_price' => 'gross_yield_estimated_price',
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
            'id_admin5' => 'id_admin5',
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
            'price_gap' => 'price_gap',
            'property_type_id' => 'property_type_id',
            'similarity' => 'similarity',
            'sort_by' => 'sort_by',
            'source_id' => 'source_id',
            'target_area' => 'target_area',
            'target_baths' => 'target_baths',
            'target_build_status' => 'target_build_status',
            'target_floor' => 'target_floor',
            'target_has_air_conditioner' => 'target_has_air_conditioner',
            'target_has_elevator' => 'target_has_elevator',
            'target_has_garage' => 'target_has_garage',
            'target_has_pool' => 'target_has_pool',
            'target_has_storage' => 'target_has_storage',
            'target_has_terrace' => 'target_has_terrace',
            'target_is_exterior' => 'target_is_exterior',
            'target_property_type' => 'target_property_type',
            'target_rooms' => 'target_rooms',
            'typology_type_id' => 'typology_type_id',
        ],
    ];

    public ?string $address;
    public ?string $area;
    public ?int $ascending;
    public ?string $asset_id;
    public ?string $build_status_id;
    public ?string $cadastral_ref;
    public ?int $closing_match_score;
    public ?string $comparison_type;
    public ?string $construction_year;
    public ?string $dates_range;
    public ?int $distance;
    public ?string $distribution_id;
    public ?int $flag_potencial_promotion;
    public ?string $floor;
    public ?int $garage;
    public ?string $gross_yield_asking_price;
    public ?string $gross_yield_estimated_price;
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
    public ?int $id_admin5;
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
    public ?string $price_gap;
    public ?string $property_type_id;
    public ?int $similarity;
    public ?string $sort_by;
    public ?string $source_id;
    public ?int $target_area;
    public ?int $target_baths;
    public ?int $target_build_status;
    public ?float $target_floor;
    public ?int $target_has_air_conditioner;
    public ?int $target_has_elevator;
    public ?int $target_has_garage;
    public ?int $target_has_pool;
    public ?int $target_has_storage;
    public ?int $target_has_terrace;
    public ?int $target_is_exterior;
    public ?int $target_property_type;
    public ?int $target_rooms;
    public ?int $typology_type_id;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $address = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $area = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ascending = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $asset_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $build_status_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $cadastral_ref = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $closing_match_score = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $comparison_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $construction_year = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $dates_range = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $distance = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $distribution_id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $flag_potencial_promotion = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $floor = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $garage = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $gross_yield_asking_price = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $gross_yield_estimated_price = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_access_24h = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_air_conditioner = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_automatic_door = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_bathroom = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_elevator = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_facade = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_heating = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_kitchen = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_loading_dock = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_pool = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_security = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_smoke_outlet = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_storage = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_storefront = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_terrace = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $has_warehouse = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $id_admin5 = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $id_uda = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $include_duplicates = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $is_active = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $is_exterior = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lat = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lon = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $n_baths = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $n_rooms = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $operation_type_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $output = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $outside = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_num = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $price = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $price_gap = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $property_type_id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $similarity = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sort_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $source_id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_area = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_baths = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_build_status = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $target_floor = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_has_air_conditioner = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_has_elevator = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_has_garage = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_has_pool = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_has_storage = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_has_terrace = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_is_exterior = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_property_type = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $target_rooms = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $typology_type_id = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($closing_match_score !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->closing_match_score = $closing_match_score;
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
        if ($gross_yield_asking_price !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->gross_yield_asking_price = $gross_yield_asking_price;
        }
        if ($gross_yield_estimated_price !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->gross_yield_estimated_price = $gross_yield_estimated_price;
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
        if ($id_admin5 !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id_admin5 = $id_admin5;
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
        if ($price_gap !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->price_gap = $price_gap;
        }
        if ($property_type_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->property_type_id = $property_type_id;
        }
        if ($similarity !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->similarity = $similarity;
        }
        if ($sort_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_by = $sort_by;
        }
        if ($source_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->source_id = $source_id;
        }
        if ($target_area !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_area = $target_area;
        }
        if ($target_baths !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_baths = $target_baths;
        }
        if ($target_build_status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_build_status = $target_build_status;
        }
        if ($target_floor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_floor = $target_floor;
        }
        if ($target_has_air_conditioner !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_has_air_conditioner = $target_has_air_conditioner;
        }
        if ($target_has_elevator !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_has_elevator = $target_has_elevator;
        }
        if ($target_has_garage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_has_garage = $target_has_garage;
        }
        if ($target_has_pool !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_has_pool = $target_has_pool;
        }
        if ($target_has_storage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_has_storage = $target_has_storage;
        }
        if ($target_has_terrace !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_has_terrace = $target_has_terrace;
        }
        if ($target_is_exterior !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_is_exterior = $target_is_exterior;
        }
        if ($target_property_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_property_type = $target_property_type;
        }
        if ($target_rooms !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target_rooms = $target_rooms;
        }
        if ($typology_type_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->typology_type_id = $typology_type_id;
        }
        $this->validateLevel('request');
    }
}
