<?php
declare(strict_types=1);

namespace UdaSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MortgagePreApprovalKpis extends DTO
{
    public ?float $liquidity_4q;

    public AdminValues $output_price_10yoy;

    public AdminValues $output_price_1yoy;

    public AdminValues $output_price_3yoy;

    public AdminValues $output_price_5yoy;
}
