<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\{ValuationResultComparables, ValueMap};

final class ValuationResult extends DTO
{
    public ValueMap $asset;

    public float $avm_value;

    public float $avm_value_pm2;

    public ValuationResultComparables $comparables;

    public float $execution_ts;

    public string $method;

    public string $version;
}
