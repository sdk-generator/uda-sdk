<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\ValueMap;
use \UdaSDK\Collections\ValuationResult\Comparables;

final class ValuationResult extends DTO
{
    public ValueMap $asset;

    public float $avm_value;

    public float $avm_value_pm2;

    public Comparables $comparables;

    public float $execution_ts;

    public string $method;

    public string $version;
}
