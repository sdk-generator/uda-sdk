<?php
declare(strict_types=1);

namespace UdaSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get\QueryPriceBasis;

final class ValuationSimpleApiIntegrationV3ValuationSimpleGetQuery extends QueryParams
{
    public string $address;

    public float $area;

    public int $build_status;

    public int $construction_type;

    public string $country;

    public float $floor;

    public int $has_air_conditioner;

    public int $has_elevator;

    public int $has_garage;

    public int $has_pool;

    public int $has_storage;

    public int $has_terrace;

    public int $is_exterior;

    public float $lat;

    public float $lon;

    public int $nbaths;

    public int $operation;

    public QueryPriceBasis $price_basis;

    public int $property_type;

    public string $reference;

    public int $rooms;

    public int $typology_type;
}
