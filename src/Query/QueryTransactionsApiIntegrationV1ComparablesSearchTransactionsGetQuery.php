<?php
declare(strict_types=1);

namespace UdaSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class QueryTransactionsApiIntegrationV1ComparablesSearchTransactionsGetQuery extends QueryParams
{
    public ?string $address;

    public ?string $area;

    public int $ascending;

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

    public int $operation_type_id;

    public string $output;

    public ?int $outside;

    public int $page_num;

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
}
