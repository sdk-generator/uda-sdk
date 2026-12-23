<?php
declare(strict_types=1);

namespace UdaSDK\DTOs\MortgagePreApproval;

use \SDKRuntime\Models\DTO;

final class Cee extends DTO
{
    public ?string $consume_rating;

    public ?string $emissions_rating;

    public bool $flag_cee;
}
