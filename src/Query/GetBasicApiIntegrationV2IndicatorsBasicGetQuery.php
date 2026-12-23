<?php
declare(strict_types=1);

namespace UdaSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetBasicApiIntegrationV2IndicatorsBasicGetQuery extends QueryParams
{
    public string $address;

    public int $ascending;

    public int $category;

    public int $construction_type;

    public string $end_date;

    public bool $geometry;

    public float $lat;

    public int $limit;

    public float $lon;

    public int $operation;

    public int $page_num;

    public string $period_code;

    public int $property_type;

    public int $resolution;

    public string $sort_by;

    public string $start_date;

    public int $subtypology_type;

    public int $typology_type;
}
