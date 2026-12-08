<?php

declare(strict_types=1);

namespace UdaSDK\Params\Query\Api\Integration\V2\Indicators\Basic;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'address' => 'address',
            'ascending' => 'ascending',
            'category' => 'category',
            'construction_type' => 'construction_type',
            'end_date' => 'end_date',
            'geometry' => 'geometry',
            'lat' => 'lat',
            'limit' => 'limit',
            'lon' => 'lon',
            'operation' => 'operation',
            'page_num' => 'page_num',
            'period_code' => 'period_code',
            'property_type' => 'property_type',
            'resolution' => 'resolution',
            'sort_by' => 'sort_by',
            'start_date' => 'start_date',
            'subtypology_type' => 'subtypology_type',
            'typology_type' => 'typology_type',
        ],
    ];

    public ?string $address;
    public ?int $ascending;
    public ?int $category;
    public ?int $construction_type;
    public ?string $end_date;
    public ?bool $geometry;
    public ?float $lat;
    public ?int $limit;
    public ?float $lon;
    public ?int $operation;
    public ?int $page_num;
    public ?string $period_code;
    public ?int $property_type;
    public ?int $resolution;
    public ?string $sort_by;
    public ?string $start_date;
    public ?int $subtypology_type;
    public ?int $typology_type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $address = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ascending = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $category = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $construction_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $geometry = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lat = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lon = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $operation = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_num = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $period_code = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $property_type = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $resolution = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sort_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $start_date = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $subtypology_type = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $typology_type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($address !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->address = $address;
        }
        if ($ascending !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ascending = $ascending;
        }
        if ($category !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->category = $category;
        }
        if ($construction_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->construction_type = $construction_type;
        }
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        if ($geometry !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->geometry = $geometry;
        }
        if ($lat !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lat = $lat;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($lon !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lon = $lon;
        }
        if ($operation !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->operation = $operation;
        }
        if ($page_num !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_num = $page_num;
        }
        if ($period_code !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->period_code = $period_code;
        }
        if ($property_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->property_type = $property_type;
        }
        if ($resolution !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->resolution = $resolution;
        }
        if ($sort_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_by = $sort_by;
        }
        if ($start_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->start_date = $start_date;
        }
        if ($subtypology_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subtypology_type = $subtypology_type;
        }
        if ($typology_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->typology_type = $typology_type;
        }
        $this->validateLevel('request');
    }
}
