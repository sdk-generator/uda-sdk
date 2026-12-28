<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CadastralAdvancedOutput extends DTO
{
    public ?string $address;

    public ?int $admin1_id;

    public ?string $admin1_name;

    public ?int $admin2_id;

    public ?string $admin2_name;

    public ?int $admin3_id;

    public ?string $admin3_name;

    public ?float $area_almacen;

    public ?float $area_elementos_comunes;

    public ?float $area_otros;

    public ?float $area_parking;

    public ?float $area_total_con_elementos_comunes;

    public ?float $area_uso;

    public ?float $area_vivienda;

    #[Required]
    public string $cadastral_reference;

    public ?float $floor;

    public ?int $has_elevator;

    public ?int $has_pool;

    public ?int $n_baths;

    public ?float $n_floors;

    public ?int $n_rooms;

    public ?float $parcel_area;

    public ?int $perc_access_educational_uni;

    public ?int $perc_access_leisure;

    public ?int $perc_access_sports;

    public ?int $perc_access_transportation;

    public ?int $property_type;

    public ?int $typology_type;

    public ?string $uri_storage;

    public ?float $valuation_rent;

    public ?float $valuation_sale;

    public ?int $year_built;

    public ?int $year_refurbishment;
}
