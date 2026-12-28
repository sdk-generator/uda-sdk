<?php
declare(strict_types=1);

namespace UdaSDK\DTOs\MortgagePreApproval;

use \SDKRuntime\Models\DTO;

final class Avm extends DTO
{
    public int $confidence_score;

    public float $sqm_p0;

    public float $sqm_p10;

    public float $sqm_p100;

    public float $sqm_p20;

    public float $sqm_p30;

    public float $sqm_p40;

    public float $sqm_p50;

    public float $sqm_p60;

    public float $sqm_p70;

    public float $sqm_p80;

    public float $sqm_p90;

    public float $sqm_value;

    public float $ticket_value;
}
