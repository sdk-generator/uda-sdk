<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorDetail extends DTO
{
    #[Required]
    public string $detail;
}
