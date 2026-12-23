<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{NullableField, Schema};
use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\ValueMap;

#[Schema('{"properties":{"id":{"anyOf":[{"type":"null"},{"allOf":[{"type":["string","integer","null"]}]}]}}}')]
final class ComparableBasic extends DTO
{
    public ?int $action_id;

    public ?string $action_name;

    public ?string $address;

    public ?string $admin0;

    public ?string $admin1;

    public ?string $admin2;

    public ?string $admin3;

    public ?string $admin4;

    public ?string $admin5;

    public ?string $admin6;

    public ?float $area;

    public ?int $build_status_id;

    public ?string $build_status_name;

    public ?int $cat_area;

    public ?int $category_id;

    public ?int $comparison_type;

    public int|stdClass|null $construction_type_id;

    public string|stdClass|null $construction_type_name;

    public ?int $construction_year;

    public ?string $contact_url;

    public ?int $date_diff;

    public ?string $date_in;

    public ?string $date_out;

    public ?float $distance;

    public ?string $first_date_origin;

    public ?float $first_pm2;

    public ?float $first_price;

    public ?float $floor;

    public ?int $furnished;

    public ?string $geohash7;

    public ?int $has_air_conditioner;

    public ?int $has_common_areas;

    public ?int $has_elevator;

    public ?int $has_garage;

    public ?int $has_garage_in_price;

    public ?int $has_gym;

    public ?int $has_pool;

    public ?int $has_racket_court;

    public ?int $has_security;

    public ?int $has_storage;

    public ?int $has_terrace;

    #[NullableField]
    public string|int|null $id;

    public ?int $id_admin0;

    public ?int $id_admin1;

    public ?int $id_admin2;

    public ?int $id_admin3;

    public ?int $id_admin4;

    public ?int $id_admin5;

    public ?int $id_admin6;

    public ?int $is_accurate_address;

    public ?int $is_active;

    public ?int $is_agency;

    public ?int $is_bank;

    public ?int $is_comparable;

    public ?int $is_coop;

    public ?int $is_exterior;

    public ?int $is_input;

    public ?bool $is_short_rent;

    public ?int $is_vpo;

    public ?float $last_pm2;

    public ?float $last_price;

    public ?float $last_price_pm2_with_correction;

    public ?float $last_price_with_correction;

    public ?float $lat;

    public ?Coordinates $location;

    public ?float $lon;

    public ?int $n_baths;

    public ?int $n_rooms;

    public ?int $operation_type_id;

    public ?string $operation_type_name;

    public ?string $postal_code;

    public ?int $property_type_id;

    public ?string $property_type_name;

    public ?string $retail_listing;

    public ?ValueMap $score;

    public ?int $similarity;

    public ?string $subtypology_name;

    public ?int $subtypology_type_id;

    public ?string $title;

    public ?int $typology_type_id;

    public ?string $typology_type_name;

    public ?string $updated_at;

    public ?string $url;

    public ?int $usage_id;

    public ?string $usage_name;

    public ?string $vendor_asset_id;

    public ?int $vendor_type;
}
