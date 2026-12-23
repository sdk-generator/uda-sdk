<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\{IndicatorsResultResults, Strings, ValueMap};

final class IndicatorsResult extends DTO
{
    public int $code;

    public Strings $features;

    public string $message;

    public Pagination $pagination;

    public ValueMap $query_params;

    public IndicatorsResultResults $results;
}
