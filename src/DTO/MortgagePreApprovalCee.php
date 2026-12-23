<?php
declare(strict_types=1);

namespace UdaSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MortgagePreApprovalCee extends DTO
{
    public ?string $consume_rating;

    public ?string $emissions_rating;

    public bool $flag_cee;
}
